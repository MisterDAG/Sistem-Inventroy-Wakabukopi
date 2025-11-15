<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Barang;
use App\Models\Keluar;

class KeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = Keluar::with('barang')->latest();

        if ($request->filled('search')) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%');
            });
        }

        $barangKeluars = $query->paginate(10); // paginate langsung dari query builder
        $barangs = Barang::all(); // Ini tetap boleh

        return view('keluars.index', compact('barangKeluars', 'barangs'));
    }




    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_keluar' => 'required|date',
            'tujuan' => 'required|string',
            'stuff' => 'required|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpg,jpeg|max:2048',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->jumlah < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi.'])->withInput();
        }

        DB::transaction(function () use ($request, $barang) {
            // Simpan file gambar
            $imagePath = $request->file('gambar')->store('keluars', 'public');

            // Simpan data keluar
            $keluar = new Keluar($request->all());
            $keluar->gambar = $imagePath;
            $keluar->save();

            // Kurangi stok
            $barang->jumlah -= $request->jumlah;
            $barang->save();
        });

        return redirect()->route('keluars.index')->with('success', 'Data barang keluar berhasil disimpan.');
    }

    public function edit($id)
    {
        $keluar = Keluar::findOrFail($id);
        $barangs = Barang::all();
        return view('keluars.edit', compact('keluar', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_keluar' => 'required|date',
            'tujuan' => 'required|string',
            'stuff' => 'required|string',
            'keterangan' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        $keluar = Keluar::findOrFail($id);
        $oldBarang = Barang::findOrFail($keluar->barang_id);
        $newBarang = Barang::findOrFail($request->barang_id);

        DB::transaction(function () use ($request, $keluar, $oldBarang, $newBarang) {
            // Kembalikan stok lama
            $oldBarang->jumlah += $keluar->jumlah;
            $oldBarang->save();

            // Cek apakah barang_id berubah
            if ($request->barang_id != $keluar->barang_id) {
                if ($newBarang->jumlah < $request->jumlah) {
                    throw new \Exception('Stok barang baru tidak mencukupi.');
                }
                $newBarang->jumlah -= $request->jumlah;
                $newBarang->save();
            } else {
                $selisih = $request->jumlah - $keluar->jumlah;
                if ($newBarang->jumlah < $selisih) {
                    throw new \Exception('Stok tidak mencukupi setelah perubahan jumlah.');
                }
                $newBarang->jumlah -= $selisih;
                $newBarang->save();
            }

            // Jika ada gambar baru, simpan
            if ($request->hasFile('gambar')) {
                if ($keluar->gambar && Storage::disk('public')->exists($keluar->gambar)) {
                    Storage::disk('public')->delete($keluar->gambar);
                }
                $imagePath = $request->file('gambar')->store('keluars', 'public');
                $keluar->gambar = $imagePath;
            }

            $keluar->update($request->except('gambar'));
        });

        return redirect()->route('keluars.index')->with('success', 'Data barang keluar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keluar = Keluar::findOrFail($id);
        $barang = Barang::findOrFail($keluar->barang_id);

        DB::transaction(function () use ($keluar, $barang) {
            // Kembalikan stok
            $barang->jumlah += $keluar->jumlah;
            $barang->save();

            // Hapus gambar jika ada
            if ($keluar->gambar && Storage::disk('public')->exists($keluar->gambar)) {
                Storage::disk('public')->delete($keluar->gambar);
            }

            // Hapus data
            $keluar->delete();
        });

        return redirect()->route('keluars.index')->with('success', 'Data barang keluar berhasil dihapus.');
    }
}
