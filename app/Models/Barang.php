<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class Barang extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     *
     * @var string
     */
    protected $table = 'barangs'; // Pastikan ini sesuai dengan nama tabel di database Anda.

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'nama_barang',
        'kategoris_id',
        'satuan',
        'jumlah',
        'min',
        'deskripsi',
        'image',
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'kategoris_id');
    }

}
