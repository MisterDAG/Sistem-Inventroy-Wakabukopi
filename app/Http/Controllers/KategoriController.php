<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kategori::query()->latest(); // query builder, bukan collection

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $kategori = $query->paginate(10);
        return view('kategori.index', compact('kategori'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'required|image|mimes:jpg,jpeg|max:5048',
        ], [
            'nama.required' => 'Nama kategori tidak boleh kosong.',
            'deskripsi.required' => 'Deskripsi kategori tidak boleh kosong.',
            'icon.required' => 'Icon kategori wajib diunggah.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat JPG atau JPEG.',
            'icon.max' => 'Ukuran icon tidak boleh lebih dari 5MB.',
        ]);

        try {
            // Simpan icon ke storage
            $imagePath = $request->file('icon')->store('kategori', 'public');

            Kategori::create([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'],
                'icon' => $imagePath,
            ]);

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan kategori: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        return view('kategori.show', compact('kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'icon' => 'nullable|image|mimes:png|max:3048',
            'is_aktif' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama kategori tidak boleh kosong.',
            'deskripsi.required' => 'Deskripsi kategori tidak boleh kosong.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat PNG.',
            'icon.max' => 'Ukuran icon tidak boleh lebih dari 3MB.',
        ]);

        try {
            // Jika ada icon baru
            if ($request->hasFile('icon')) {
                // Hapus icon lama jika ada
                if ($kategori->icon && Storage::disk('public')->exists($kategori->icon)) {
                    Storage::disk('public')->delete($kategori->icon);
                }

                // Simpan icon baru
                $validated['icon'] = $request->file('icon')->store('kategori', 'public');
            } else {
                $validated['icon'] = $kategori->icon;
            }

            $kategori->update($validated);

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui kategori: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        try {
            // Hapus icon dari storage
            if ($kategori->icon && Storage::disk('public')->exists($kategori->icon)) {
                Storage::disk('public')->delete($kategori->icon);
            }

            $kategori->delete();

            return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
