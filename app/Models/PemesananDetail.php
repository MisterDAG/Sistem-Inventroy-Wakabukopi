<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemesananDetail extends Model
{

    protected $table = 'pemesanan_details';
    protected $fillable = [
        'pemesanan_id',
        'menu_id',
        'jumlah',
        'harga',
        'status_masak'
    ];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
