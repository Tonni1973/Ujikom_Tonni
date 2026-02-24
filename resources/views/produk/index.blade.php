@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>📦 Daftar Produk</h4>
    <a href="{{ route('produk.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Produk
    </a>
</div>

{{-- Form Search --}}
<form action="{{ route('produk.index') }}" method="GET" class="mb-3">
    <div class="input-group" style="max-width: 400px;">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama, kode, kategori..."
               value="{{ $search }}">
        <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
        </button>
        @if($search)
            <a href="{{ route('produk.index') }}" class="btn btn-outline-danger">
                <i class="bi bi-x"></i>
            </a>
        @endif
    </div>
</form>

{{-- Info hasil search --}}
@if($search)
    <p class="text-muted small">Menampilkan hasil untuk: <strong>"{{ $search }}"</strong> — {{ $produks->total() }} produk ditemukan</p>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Nama</th><th>Kategori</th>
                    <th>Harga</th><th>Stok</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $produk)
                <tr class="{{ $produk->stokMenipis() ? 'table-warning' : '' }}">
                    <td><code>{{ $produk->kode }}</code></td>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->kategori }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>
                        {{ $produk->stok }}
                        @if($produk->stokMenipis())
                            <span class="badge bg-warning text-dark">Menipis!</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        {{ $search ? 'Produk tidak ditemukan' : 'Belum ada produk' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $produks->links() }}</div>
@endsection
