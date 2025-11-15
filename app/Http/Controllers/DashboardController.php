<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Masuk;
use App\Models\Keluar;
use App\Models\Pemesanan;
use App\Models\Barang;
use App\Models\Menu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total stok barang
        $totalStok = Barang::sum('jumlah');

        // Jumlah total menu dan menu yang hampir habis
        $totalMenu = Menu::count();
        $menuHampirHabis = Menu::whereBetween('tersedia', [1, 5])->count();

        // Barang yang kadaluwarsa
        $jumlahKadaluwarsa = Masuk::where('tgl_kadaluwarsa', '<', Carbon::today())->count();

        // Stok yang mau habis (jumlah <= nilai minimum)
        $stokMauHabis = Barang::whereColumn('jumlah', '<=', 'min')->count();

        // Ambil waktu awal dan akhir hari ini
        $startOfDay = Carbon::today(); // 00:00:00
        $endOfDay = Carbon::today()->endOfDay(); // 23:59:59

        // Pemesanan hari ini
        $pemesananHariIni = Pemesanan::with('details.menu')
            ->whereBetween('created_at', [$startOfDay, $endOfDay])
            ->latest()
            ->get();

        $jumlahPemesananHariIni = $pemesananHariIni->count();

        // Total barang masuk dan keluar
        $totalBarangMasuk = Masuk::sum('jumlah');
        $totalBarangKeluar = Keluar::sum('jumlah');

        return view('dashboard', compact(
            'totalStok',
            'jumlahKadaluwarsa',
            'stokMauHabis',
            'jumlahPemesananHariIni',
            'pemesananHariIni',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'totalMenu',
            'menuHampirHabis'
        ));
    }
}
