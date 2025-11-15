<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Kategori;

class MenuUserController extends Controller
{
    public function index(Request $request)
    {
        // Get all categories for dropdown/filter
        $kategori = Kategori::all();

        // Get filter and search parameters from request
        $kategoriId = $request->get('kategori');
        $search = $request->get('search');

        // Query menu with search and category filter conditions
        $menu = Menu::with('kategori')
            ->where('tersedia', '>', 0)
            ->when($kategoriId && $kategoriId !== 'all', function ($query) use ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('menuser.index', compact('kategori', 'menu', 'kategoriId', 'search'));
    }
}