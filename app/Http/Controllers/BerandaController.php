<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class BerandaController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::where('is_aktif', true)->get();
        return view('beranda.index', compact('kategoris'));
    }
}
