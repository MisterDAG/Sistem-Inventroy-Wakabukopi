<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{

    protected $table = 'pemesanans';
    protected $fillable = [
        'nama_pemesan',
        'no_hp',
        'tanggal_pemesanan',
        'waktu_ambil',
        'total_harga',
        'metode_pembayaran',
        'status_masak',
        'nama_bank',
        'status',
        'alasan_penolakan',
        'gambar',
    ];

    public function details()
    {
        return $this->hasMany(PemesananDetail::class);
    }
}
