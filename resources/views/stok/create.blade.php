@extends('layouts.app')
@section('title', 'Tambah Transaksi Stok')

@section('content')
<h4 class="mb-4">➕ Tambah Transaksi Stok</h4>

<div class="card" style="max-width: 500px;">
    <div class="card-body">
        <form action="{{ route('stok.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Produk</label>
                <select name="produk_id" class="form-select @error('produk_id') is-invalid @enderror">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($produks as $p)
                    <option value="{{ $p->id }}" {{ old('produk_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }} (Stok: {{ $p->stok }})
                    </option>
                    @endforeach
                </select>
                @error('produk_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tipe Transaksi</label>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipe" value="masuk"
                               {{ old('tipe', 'masuk') === 'masuk' ? 'checked' : '' }}>
                        <label class="form-check-label text-success">⬆️ Stok Masuk</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="tipe" value="keluar"
                               {{ old('tipe') === 'keluar' ? 'checked' : '' }}>
                        <label class="form-check-label text-danger">⬇️ Stok Keluar</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                       value="{{ old('jumlah') }}" min="1">
                @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan (opsional)</label>
                <input type="text" name="keterangan" class="form-control"
                       value="{{ old('keterangan') }}" placeholder="Contoh: Beli dari supplier">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
                <a href="{{ route('stok.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
