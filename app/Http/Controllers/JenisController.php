<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jenis;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class JenisController extends Controller
{
    public function index(Request $request)
    {
        $query = Jenis::query()->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $jenis = $query->paginate(10);
        return view('jenis.index', compact('jenis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'icon' => 'required|image|mimes:png|max:3048',
        ], [
            'name.required' => 'Nama kategori tidak boleh kosong.',
            'deskripsi.required' => 'Deskripsi kategori tidak boleh kosong.',
            'icon.required' => 'Icon kategori wajib diunggah.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat PNG.',
            'icon.max' => 'Ukuran icon tidak boleh lebih dari 3MB.',
        ]);

        try {
            $imagePath = $request->file('icon')->store('jenis', 'public');

            Jenis::create([
                'name' => $validated['name'],
                'keterangan' => $validated['keterangan'],
                'icon' => $imagePath,
            ]);


            return redirect()->route('jenis.index')->with('success', 'Kategori berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan kategori: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Jenis $jenis)
    {
        Log::info('Masuk ke update', [
            'request' => $request->all(),
            'jenis_id' => $jenis->id,
            'exists' => $jenis->exists,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'icon' => 'nullable|image|mimes:png|max:3048'
        ], [
            'name.required' => 'Nama kategori tidak boleh kosong.',
            'keterangan.required' => 'Deskripsi kategori tidak boleh kosong.',
            'icon.image' => 'File icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat PNG.',
            'icon.max' => 'Ukuran icon tidak boleh lebih dari 3MB.',
        ]);

        try {
            // Jika ada file icon baru diunggah
            if ($request->hasFile('icon')) {
                if ($jenis->icon && Storage::disk('public')->exists($jenis->icon)) {
                    Storage::disk('public')->delete($jenis->icon);
                    Log::info('Icon lama berhasil dihapus.', ['path' => $jenis->icon]);
                }

                // Simpan file icon baru
                $validated['icon'] = $request->file('icon')->store('kategoris', 'public');
                Log::info('Icon baru berhasil diunggah.', ['path' => $validated['icon']]);
            } else {
                $validated['icon'] = $jenis->icon; // Tetap gunakan icon lama jika tidak ada yang baru
            }

            // Lakukan update data
            $jenis->update($validated);

            // Ambil ulang data dari database setelah update
            $refreshedJenis = $jenis->fresh();

            if ($refreshedJenis) {
                Log::info('Kategori berhasil diperbarui', ['jenis_after_update' => $refreshedJenis->toArray()]);
            } else {
                Log::warning('Kategori tidak ditemukan setelah update.', ['jenis_id' => $jenis->id]);
            }

            return redirect()->route('jenis.index')->with('success', 'Kategori berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Gagal update kategori', ['error' => $e->getMessage()]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui kategori: ' . $e->getMessage());
        }
    }



    public function destroy(Jenis $jenis)
    {
        if ($jenis->icon && Storage::disk('public')->exists($jenis->icon)) {
            Storage::disk('public')->delete($jenis->icon);
        }

        $jenis->delete();

        return redirect()->route('jenis.index')->with('success', 'Kategori deleted successfully.');
    }
}
