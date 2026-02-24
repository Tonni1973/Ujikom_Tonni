<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\TransaksiStok;

class StokController extends Controller
{
    public function index(Request $request){
        $search = $request->input('search');
        $filter = $request->input('filter'); // filter masuk/keluar

        $transaksis = TransaksiStok::with('produk')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('produk', function ($q) use ($search) {
                    $q->where('nama', 'like', "%$search%")
                    ->orWhere('kode', 'like', "%$search%");
                })->orWhere('keterangan', 'like', "%$search%");
        })
            ->when($filter, function ($query) use ($filter) {
                $query->where('tipe', $filter);
        })
            ->latest()
            ->paginate(15)
            ->withQueryString();

         return view('stok.index', compact('transaksis', 'search', 'filter'));
    }

    public function create(){
        $produks = Produk::all();
        return view('stok.create', compact('produks'));
    }

    public function store(Request $request){
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if($request->tipe === 'masuk'){
            $produk->stok += $request->jumlah;
        } else {
            if ($produk->stok < $request->jumlah) {
                return back()->with('error', 'Stok tidak mencukupi!');
            }
            $produk->stok -= $request->jumlah;
        }


        $produk->save();

        TransaksiStok::create($request->all());

        return redirect()->route('stok.index')->with('success', 'Transaksi stok berhasil disimpan!');
    }
}
