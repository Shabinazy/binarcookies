<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BinarCookies') — Pre-Order Cookies</title>
    <link href="{{ asset('bakery/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bakery/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('bakery/theme.css') }}?v={{ filemtime(public_path('bakery/theme.css')) }}">
    <link rel="icon" href="{{ asset('bakery/mark.svg') }}">
</head>

<body data-page="{{ Route::currentRouteName() }}">
    <nav class="navbar navbar-expand-xl bg-cokelat sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif><img src="{{ asset('bakery/mark.svg') }}" width="39" height="39" alt=""> BinarCookies</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Menu toko"><i class="bi bi-list"></i></button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#hampers">Hampers</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.index') }}" @if(request()->routeIs('pesanan.*')) aria-current="page" @endif>Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('alamat.index') }}" @if(request()->routeIs('alamat.*')) aria-current="page" @endif>Alamat</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('chat.index') }}" @if(request()->routeIs('chat.*')) aria-current="page" @endif>Pesan</a></li>
                    @endauth
                </ul>
                <ul class="navbar-nav align-items-xl-center gap-md-1">
                    @auth
                        @php
                            $jmlKeranjang = auth()->user()->keranjang()->sum('qty');
                            $jmlNotif = auth()->user()->notifikasi()->where('is_read', false)->count();
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('keranjang.index') }}" @if(request()->routeIs('keranjang.*')) aria-current="page" @endif>
                                <i class="bi bi-cart3"></i> Keranjang
                                @if ($jmlKeranjang)
                                    <span class="badge bg-warning text-dark">{{ $jmlKeranjang }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a aria-label="Notifikasi" class="nav-link position-relative" href="{{ route('notifikasi.index') }}" @if(request()->routeIs('notifikasi.*')) aria-current="page" @endif>
                                <i class="bi bi-bell"></i><span class="d-xl-none"> Notifikasi</span>
                                @if ($jmlNotif)
                                    <span class="badge bg-danger">{{ $jmlNotif }}</span>
                                @endif
                            </a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif><i
                                        class="bi bi-speedometer2"></i> Admin</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('profil') }}" @if(request()->routeIs('profil')) aria-current="page" @endif><i
                                    class="bi bi-person-circle"></i> <span class="user-name">{{ auth()->user()->nama }}</span></a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-link nav-link">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Masuk</a></li>
                        <li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2"
                                href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="alert alert-info small text-center py-2 mb-3">Toko demo · Gunakan data fiktif dan gambar contoh. Pesanan tidak dikirim. Data dapat direset.</div>
        @if (session('sukses'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('sukses') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-cokelat text-white text-center py-3 mt-5">
        <small><i class="bi bi-heart"></i> &nbsp; BinarCookies &nbsp; · &nbsp; Dipanggang khusus untukmu</small>
    </footer>

    <script src="{{ asset('bakery/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
