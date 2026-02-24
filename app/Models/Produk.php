<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama', 'kode', 'kategori', 'stok', 'stok_minimum', 'harga'
    ];


    public function transaksiStoks(){
        return $this->hasMany(TransaksiStok::class);
    }

    public function stokMenipis(): bool{
        return $this->stok <= $this->stok_minimum;
    }
}
