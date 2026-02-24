<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Stok - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
            width: 230px;
            flex-shrink: 0;
        }
        .sidebar .nav-link { color: #ecf0f1; }
        .sidebar .nav-link:hover { background: #34495e; }
        .sidebar .nav-link.active { background: #3498db !important; }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- Sidebar --}}
    <div class="sidebar p-3 d-flex flex-column">
        <h5 class="text-white mb-4">🏪 Warung Stok</h5>
        <nav class="nav flex-column gap-1 flex-grow-1">
            <a href="{{ route('dashboard') }}"
               class="nav-link rounded {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('produk.index') }}"
               class="nav-link rounded {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produk
            </a>
            <a href="{{ route('stok.index') }}"
               class="nav-link rounded {{ request()->routeIs('stok.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Transaksi Stok
            </a>
        </nav>

        {{-- Info user & Logout --}}
        <hr class="border-secondary">
        <div class="text-white-50 small px-2 mb-2">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="nav-link btn btn-link text-start w-100 rounded text-danger p-2">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>

    {{-- Konten Utama --}}
    <div class="flex-grow-1 p-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
