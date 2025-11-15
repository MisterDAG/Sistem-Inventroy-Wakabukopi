<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Menu;
use App\Models\Pemesanan;
use App\Models\PemesananDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // pastikan ada ini di atas file

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemesanan::with('details.menu')->latest();

        // Filter berdasarkan status (terima / tolak)
        if ($request->has('status') && in_array($request->status, ['terima', 'tolak'])) {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nama_pemesan atau nomor_pesanan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemesan', 'like', "%{$search}%");
            });
        }

        // Ubah get() menjadi paginate()
        $pemesanans = $query->paginate(10); // 10 item per halaman

        return view('pemesanan.index', compact('pemesanans'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'menu' => 'required|array|min:1',
            'menu.*.id' => 'required|exists:menus,id',
            'menu.*.jumlah' => 'required|integer|min:1',
            'waktu_ambil' => 'required|date_format:H:i',
            'metode_pembayaran' => 'required|in:qris,transfer',
            'nama_bank' => 'required_if:metode_pembayaran,transfer|string|max:50',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // Process image first
            $gambarPath = $request->file('gambar')->store('bukti_pembayaran', 'public');

            // Combine today's date with pickup time
            $waktu_ambil = Carbon::createFromFormat('Y-m-d H:i', Carbon::today()->format('Y-m-d') . ' ' . $request->waktu_ambil);

            // Create order with image
            $pemesanan = Pemesanan::create([
                'nama_pemesan' => $request->nama_pemesan,
                'no_hp' => $request->no_hp,
                'waktu_ambil' => $waktu_ambil,
                'total_harga' => 0, // Will be updated later
                'status_masak' => 'pending',
                'status' => 'menunggu', // ✅ tambahkan ini
                'metode_pembayaran' => $request->metode_pembayaran,
                'nama_bank' => $request->metode_pembayaran === 'transfer' ? $request->nama_bank : null,
                'gambar' => $gambarPath,
            ]);
            // Get menu items and calculate total
            $menuIds = collect($request->menu)->pluck('id');
            $menuList = Menu::with('kategori')->whereIn('id', $menuIds)->get()->keyBy('id');

            $totalHarga = 0;

            foreach ($request->menu as $item) {
                $menu = $menuList[$item['id']];

                // Check availability
                if ($item['jumlah'] > $menu->tersedia) {
                    // Delete the uploaded image if stock is insufficient
                    Storage::disk('public')->delete($gambarPath);

                    return response()->json([
                        'success' => false,
                        'message' => 'Stok ' . $menu->name . ' tidak mencukupi'
                    ], 422);
                }

                if ($menu->batasan_pemesanan && $item['jumlah'] > $menu->batasan_pemesanan) {
                    return response()->json([
                        'success' => false,
                        'message' => "Maksimal pemesanan untuk menu {$menu->name} adalah {$menu->batasan_pemesanan}.",
                    ], 400);
                }

                // Calculate subtotal
                $subtotal = $menu->harga * $item['jumlah'];
                PemesananDetail::create([
                    'pemesanan_id' => $pemesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'harga' => $subtotal,
                    'status_masak' => 'pending',
                ]);

                $totalHarga += $subtotal;
            }

            // Update total price
            $pemesanan->update(['total_harga' => $totalHarga]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pemesanan berhasil dikirim',
                'redirect' => route('menuser.index') . '?success=true'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error saat pemesanan: ' . $e->getMessage());

            if (isset($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }

    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with('details.menu')->findOrFail($id);
        return view('pemesanan.show', compact('pemesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:terima,tolak',
            'alasan_penolakan' => 'required_if:status,tolak|string|nullable',
        ]);

        $pemesanan = Pemesanan::with('details.menu')->findOrFail($id);

        // Jika status berubah ke "terima", cek stok
        if ($pemesanan->status !== 'terima' && $request->status === 'terima') {
            foreach ($pemesanan->details as $detail) {
                $menu = $detail->menu;

                if ($menu->tersedia < $detail->jumlah) {
                    return redirect()->back()->with('error', "Stok menu '{$menu->name}' tidak mencukupi.");
                }

                $menu->tersedia -= $detail->jumlah;
                $menu->save();
            }
        }

        $pemesanan->status = $request->status;

        if ($request->status === 'tolak') {
            $pemesanan->alasan_penolakan = $request->alasan_penolakan;
        }

        $pemesanan->save();

        return redirect()->back()->with('success', 'Status diperbarui.');
    }




    // PemesananController.php
    public function updateStatusMasak(Request $request, $id)
    {
        $request->validate([
            'status_masak' => 'required|in:pending,proses,selesai'
        ]);

        $pemesanan = Pemesanan::findOrFail($id);

        // Cek apakah status sudah "terima"
        if ($pemesanan->status !== 'terima') {
            $message = 'Status masak tidak dapat diperbarui sebelum pemesanan diterima.';

            // JSON response untuk API / AJAX
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message
                ], 403);
            }

            // Redirect untuk form biasa
            return redirect()->back()->with('error', $message);
        }

        // Jika sudah "terima", lanjut update status masak
        $pemesanan->status_masak = $request->status_masak;
        $pemesanan->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status masak diperbarui.'
            ]);
        }

        return redirect()->back()->with('success', 'Status masak diperbarui.');
    }

    public function userOrders(Request $request)
    {
        $no_hp = $request->query('no_hp'); // Contoh: ?no_hp=089123xxxx


        if (!$no_hp) {
            return redirect()->back()->with('error', 'No HP wajib disertakan.');
        }

        $orders = Pemesanan::with('details.menu')
            ->where('no_hp', $no_hp)
            ->latest()
            ->paginate(10);

        return view('order.index', compact('orders', 'no_hp'));
    }

    public function verifyOrder(Request $request, $id)
    {
        $request->validate([
            'no_hp' => 'required|string'
        ]);

        $pemesanan = Pemesanan::find($id);

        if (!$pemesanan) {
            return response()->json([
                'success' => false,
                'message' => 'Pemesanan tidak ditemukan.'
            ]);
        }

        if ($pemesanan->no_hp !== $request->no_hp) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP tidak cocok.'
            ]);
        }

        // Generate token akses (sederhana)
        $token = md5($pemesanan->id . $pemesanan->no_hp);

        return response()->json([
            'success' => true,
            'token' => $token
        ]);
    }

    public function detailWithToken(Request $request, $id)
    {
        $pemesanan = Pemesanan::with('details.menu')->findOrFail($id);

        $expectedToken = md5($pemesanan->id . $pemesanan->no_hp);
        $accessToken = $request->query('access_key');

        if ($accessToken !== $expectedToken) {
            abort(403, 'Akses ditolak.');
        }

        return view('order.detail', compact('pemesanan'));
    }


}