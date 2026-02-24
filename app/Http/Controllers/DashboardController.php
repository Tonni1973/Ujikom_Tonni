<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\TransaksiStok;

class DashboardController extends Controller
{
    public function index(){
        $stokMenipis = Produk::whereColumn('stok', '<=', 'stok_minimum')->get();

        $totalProduk = Produk::count();
        $totalTransaksi = TransaksiStok::count();
        $transaksiTerbaru = TransaksiStok::with('produk')->latest()->take(5)->get();

        return view('dashboard', compact(
            'stokMenipis', 'totalProduk', 'totalTransaksi', 'transaksiTerbaru'
        ));
    }
}
