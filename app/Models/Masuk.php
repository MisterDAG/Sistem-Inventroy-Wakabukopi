<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class Masuk extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     *
     * @var string
     */
    protected $table = 'masuks'; // Pastikan ini sesuai dengan nama tabel di database Anda.

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'barang_id',
        'jumlah',
        'tgl_masuk',
        'tgl_kadaluwarsa',
        'supplier',
        'keterangan',
        'gambar',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

}
