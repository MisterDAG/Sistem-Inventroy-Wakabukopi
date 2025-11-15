<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Barang;
use App\Models\Masuk;

class MasukController extends Controller
{
    public function index(Request $request)
    {
        $query = Masuk::with('barang')->latest();

        // Search berdasarkan nama_barang dari relasi barang
        if ($request->filled('search')) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%');
            });
        }

        $barangMasuks = $query->paginate(10); // atau ->paginate(10) jika pakai pagination
        $barangs = Barang::all(); // untuk kebutuhan modal tambah

        return view('masuks.index', compact('barangMasuks', 'barangs'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_masuk' => 'required|date',
            'tgl_kadaluwarsa' => 'required|date',
            'supplier' => 'required|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg|max:2048',
        ]);

        DB::transaction(function () use ($request) {
            // Simpan gambar
            $imagePath = $request->file('gambar')->store('masuks', 'public');

            // Simpan data
            $masuk = new Masuk($request->all());
            $masuk->gambar = $imagePath;
            $masuk->save();

            // Tambah stok barang
            $barang = Barang::findOrFail($request->barang_id);
            $barang->jumlah += $request->jumlah;
            $barang->save();
        });

        return redirect()->route('masuks.index')->with('success', 'Data barang masuk berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_masuk' => 'required|date',
            'tgl_kadaluwarsa' => 'required|date',
            'supplier' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        DB::transaction(function () use ($request, $id) {
            $masuk = Masuk::findOrFail($id);
            $oldBarang = Barang::findOrFail($masuk->barang_id);
            $newBarang = Barang::findOrFail($request->barang_id);

            // Kembalikan stok lama
            $oldBarang->jumlah -= $masuk->jumlah;
            if ($oldBarang->jumlah < 0) {
                throw new \Exception('Stok tidak boleh negatif.');
            }
            $oldBarang->save();

            // Perbarui data masuk
            if ($request->hasFile('gambar')) {
                if ($masuk->gambar && Storage::disk('public')->exists($masuk->gambar)) {
                    Storage::disk('public')->delete($masuk->gambar);
                }
                $imagePath = $request->file('gambar')->store('masuks', 'public');
                $masuk->gambar = $imagePath;
            }

            $masuk->update($request->except('gambar'));

            // Tambah stok baru
            $newBarang->jumlah += $request->jumlah;
            $newBarang->save();
        });

        return redirect()->route('masuks.index')->with('success', 'Data barang masuk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $masuk = Masuk::findOrFail($id);
            $barang = Barang::findOrFail($masuk->barang_id);

            // Kurangi stok
            $barang->jumlah -= $masuk->jumlah;
            if ($barang->jumlah < 0) {
                throw new \Exception('Stok tidak boleh negatif.');
            }
            $barang->save();

            // Hapus gambar
            if ($masuk->gambar && Storage::disk('public')->exists($masuk->gambar)) {
                Storage::disk('public')->delete($masuk->gambar);
            }

            $masuk->delete();
        });

        return redirect()->route('masuks.index')->with('success', 'Data barang masuk berhasil dihapus.');
    }
}
