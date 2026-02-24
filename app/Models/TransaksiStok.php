<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiStok extends Model
{
    protected $fillable = [
        'produk_id', 'tipe', 'jumlah', 'keterangan'
    ];

    public function produk(){
        return $this->belongsTo(Produk::class);
    }
}
