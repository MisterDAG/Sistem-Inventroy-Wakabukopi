<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Barang;
use App\Models\Jenis;
use Illuminate\Support\Facades\Log;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('jenis')->latest();

        // Filter berdasarkan search
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $query->where('kategoris_id', $request->jenis);
        }

        $barangs = $query->paginate(10);
        $jenis = Jenis::all(); // untuk dropdown filter

        return view('stok.index', compact('barangs', 'jenis'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategoris_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string',
            'jumlah' => 'required|integer',
            'min' => 'required|integer',
            'deskripsi' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg|max:3048',
        ]);

        try {
            $imagePath = $request->file('image')->store('barangs', 'public');

            Barang::create([
                'nama_barang' => $validated['nama_barang'],
                'kategoris_id' => $validated['kategoris_id'],
                'satuan' => $validated['satuan'],
                'jumlah' => $validated['jumlah'],
                'min' => $validated['min'],
                'deskripsi' => $validated['deskripsi'],
                'image' => $imagePath,
            ]);

            return redirect()->route('stok.index')->with('success', 'Barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan barang: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Barang $stok)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategoris_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string',
            'jumlah' => 'required|integer',
            'min' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg|max:3048',
        ]);

        try {
            $data = $validated;

            if ($request->hasFile('image')) {
                if ($stok->image && Storage::disk('public')->exists($stok->image)) {
                    Storage::disk('public')->delete($stok->image);
                }
                $data['image'] = $request->file('image')->store('barangs', 'public');
            }

            $stok->update($data);

            return redirect()->route('stok.index')->with('success', 'Barang berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $barang = Barang::findOrFail($id);

            if ($barang->image && Storage::disk('public')->exists($barang->image)) {
                Storage::disk('public')->delete($barang->image);
            }

            $barang->delete();

            return redirect()->route('stok.index')->with('success', 'Barang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}
