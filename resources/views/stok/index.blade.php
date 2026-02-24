@extends('layouts.app')
@section('title', 'Transaksi Stok')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>🔄 Transaksi Stok</h4>
    <a href="{{ route('stok.create') }}" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Transaksi
    </a>
</div>

{{-- Form Search & Filter --}}
<form action="{{ route('stok.index') }}" method="GET" class="mb-3">
    <div class="d-flex gap-2" style="max-width: 600px;">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama produk, keterangan..."
               value="{{ $search }}">

        <select name="filter" class="form-select" style="width: 160px;">
            <option value="">Semua Tipe</option>
            <option value="masuk" {{ $filter === 'masuk' ? 'selected' : '' }}>⬆️ Masuk</option>
            <option value="keluar" {{ $filter === 'keluar' ? 'selected' : '' }}>⬇️ Keluar</option>
        </select>

        <button class="btn btn-outline-secondary" type="submit">
            <i class="bi bi-search"></i>
        </button>

        @if($search || $filter)
            <a href="{{ route('stok.index') }}" class="btn btn-outline-danger">
                <i class="bi bi-x"></i>
            </a>
        @endif
    </div>
</form>

{{-- Info hasil search --}}
@if($search || $filter)
    <p class="text-muted small">
        {{ $transaksis->total() }} transaksi ditemukan
        @if($search) untuk <strong>"{{ $search }}"</strong> @endif
        @if($filter) tipe <strong>{{ $filter }}</strong> @endif
    </p>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td>{{ $t->produk->nama }}</td>
                    <td>
                        <span class="badge {{ $t->tipe === 'masuk' ? 'bg-success' : 'bg-danger' }}">
                            {{ $t->tipe === 'masuk' ? '⬆️ MASUK' : '⬇️ KELUAR' }}
                        </span>
                    </td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->keterangan ?? '-' }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        {{ $search || $filter ? 'Transaksi tidak ditemukan' : 'Belum ada transaksi' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $transaksis->links() }}</div>
@endsection
