@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-4">📊 Dashboard</h4>

{{-- Kartu Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6>Total Produk</h6>
                <h2>{{ $totalProduk }}</h2>
                <i class="bi bi-box-seam fs-1 opacity-50 position-absolute end-0 top-0 mt-2 me-3"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h6>Total Transaksi</h6>
                <h2>{{ $totalTransaksi }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h6>Stok Menipis</h6>
                <h2>{{ $stokMenipis->count() }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- POIN 15: Alert Notifikasi Stok Menipis --}}
@if($stokMenipis->count() > 0)
<div class="alert alert-warning">
    <h6><i class="bi bi-exclamation-triangle-fill"></i> ⚠️ Peringatan! Produk dengan stok menipis:</h6>
    <ul class="mb-0">
        @foreach($stokMenipis as $p)
            <li><strong>{{ $p->nama }}</strong> — Sisa stok: <strong>{{ $p->stok }}</strong> (minimum: {{ $p->stok_minimum }})</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Transaksi Terbaru --}}
<div class="card">
    <div class="card-header"><h6 class="mb-0">Transaksi Terbaru</h6></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr>
                    <td>{{ $t->produk->nama }}</td>
                    <td>
                        <span class="badge {{ $t->tipe === 'masuk' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($t->tipe) }}
                        </span>
                    </td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
