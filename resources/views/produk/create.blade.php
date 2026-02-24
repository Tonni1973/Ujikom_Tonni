@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<h4 class="mb-4">➕ Tambah Produk Baru</h4>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                       value="{{ old('kode') }}" placeholder="Contoh: JJN001">
                @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Jajanan</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" placeholder="Contoh: Chitato Sapi Panggang">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Snack" {{ old('kategori') === 'Snack' ? 'selected' : '' }}>Snack</option>
                    <option value="Minuman" {{ old('kategori') === 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Permen" {{ old('kategori') === 'Permen' ? 'selected' : '' }}>Permen</option>
                    <option value="Mie Instan" {{ old('kategori') === 'Mie Instan' ? 'selected' : '' }}>Mie Instan</option>
                    <option value="Lainnya" {{ old('kategori') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" min="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Minimum Stok</label>
                    <input type="number" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', 5) }}" min="0">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
