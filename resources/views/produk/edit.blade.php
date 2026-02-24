@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<h4 class="mb-4">✏️ Edit Produk</h4>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('produk.update', $produk) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" class="form-control" value="{{ $produk->kode }}" disabled>
                <small class="text-muted">Kode produk tidak bisa diubah</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jajanan</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $produk->nama) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    @foreach(['Snack', 'Minuman', 'Permen', 'Mie Instan', 'Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ $produk->kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Minimum Stok (Batas peringatan)</label>
                    <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', $produk->stok_minimum) }}">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">💾 Update</button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
