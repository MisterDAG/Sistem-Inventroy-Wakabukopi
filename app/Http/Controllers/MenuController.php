<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Menu::with('kategori');

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        // Search menu
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $menu = $query->paginate(10);
        $kategori = Kategori::all(); // dipakai untuk dropdown di modal tambah menu

        return view('menu.index', compact('menu', 'kategori'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'harga' => 'required|integer',
            'kategori_id' => 'required|exists:kategori,id',
            'batasan_pemesanan' => 'nullable|integer',
            'tersedia' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        try {
            $data = $request->all();

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('menu', 'public');
            }

            Menu::create($data);

            return redirect()->route('menus.index')->with('success', 'Menu berhasil dibuat.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required',
            'harga' => 'required|integer',
            'kategori_id' => 'required|exists:kategori,id',
            'batasan_pemesanan' => 'nullable|integer',
            'tersedia' => 'required|integer|min:0',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg|max:2048',
        ]);

        try {
            $data = $request->all();

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('menu/images', 'public');
            }

            $menu->update($data);

            return redirect()->route('menus.index')->with('success', 'Menu berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui menu: ' . $e->getMessage());
        }
    }


    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
