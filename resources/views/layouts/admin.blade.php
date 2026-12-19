<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — BinarCookies</title>
    <link href="{{ asset('bakery/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bakery/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('bakery/theme.css') }}?v={{ filemtime(public_path('bakery/theme.css')) }}">
    <link rel="icon" href="{{ asset('bakery/mark.svg') }}">
</head>
<body data-page="{{ Route::currentRouteName() }}">
<div class="container-fluid px-0 admin-layout">
    <div class="row">
        <aside class="sidebar p-3">
            <div class="d-flex align-items-center gap-2 text-white mb-4">
                <span class="fs-4"><img src="{{ asset('bakery/mark.svg') }}" width="39" height="39" alt=""></span>
                <div>
                    <div class="fw-bold">BinarCookies</div>
                    <small class="text-white-50">Panel admin</small>
                </div>
                <button class="btn btn-outline-light ms-auto d-lg-none" data-bs-target="#sideMenu" data-bs-toggle="collapse" aria-controls="sideMenu" aria-expanded="false" aria-label="Menu admin"><i class="bi bi-list"></i></button>
            </div>
            <nav class="collapse d-lg-block" id="sideMenu">
            <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('admin.pesanan.index') }}" @if(request()->routeIs('admin.pesanan.*')) aria-current="page" @endif><i class="bi bi-receipt"></i> Pesanan</a>
            <a href="{{ route('admin.produk.index') }}" @if(request()->routeIs('admin.produk.*')) aria-current="page" @endif><i class="bi bi-box-seam"></i> Produk & Varian</a>
            <a href="{{ route('admin.kategori.index') }}" @if(request()->routeIs('admin.kategori.*')) aria-current="page" @endif><i class="bi bi-tags"></i> Kategori</a>
            <a href="{{ route('admin.paket.index') }}" @if(request()->routeIs('admin.paket.*')) aria-current="page" @endif><i class="bi bi-gift"></i> Paket Hampers</a>
            <a href="{{ route('admin.barang-masuk.index') }}"><i class="bi bi-truck"></i> Barang Masuk</a>
            <a href="{{ route('admin.supplier.index') }}" @if(request()->routeIs('admin.supplier.*')) aria-current="page" @endif><i class="bi bi-shop"></i> Supplier</a>
            <a href="{{ route('admin.bahan.index') }}" @if(request()->routeIs('admin.bahan.*')) aria-current="page" @endif><i class="bi bi-basket"></i> Bahan Baku</a>
            <a href="{{ route('admin.chat.index') }}" @if(request()->routeIs('admin.chat.*')) aria-current="page" @endif><i class="bi bi-chat-dots"></i> Pesan Pelanggan</a>
            <hr class="text-white">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif><i class="bi bi-eye"></i> Lihat Toko</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100">Keluar</button>
            </form>
        </nav>
        </aside>
        <main class="p-3 p-lg-4 admin-content">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('sukses') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('bakery/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
