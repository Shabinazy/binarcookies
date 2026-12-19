@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
<section class="katalog-hero">
    <div class="hero-copy">
        <div class="eyebrow"><i class="bi bi-flower1"></i> BinarCookies &nbsp; · &nbsp; Pre-order</div>
        <h1>Manisnya hari,<br><em>hangatnya cookies.</em></h1>
        <p>Kami panggang setelah kamu pesan. Siap dikirim dalam dua hari kerja setelah pembayaran terverifikasi.</p>
        <a href="#koleksi" class="btn btn-cokelat">Pilih cookies <i class="bi bi-arrow-down ms-2"></i></a>
    </div>
    <div class="hero-photo" role="img" aria-label="Ilustrasi tumpukan cookies berpita merah muda"></div>
</section>
<section id="koleksi" class="collection-head">
    <h2>Pilihan cookies</h2>
<form method="GET" class="filter-box">
    <div class="search-field">
        <label for="cari" class="visually-hidden">Cari cookies</label>
        <input type="text" id="cari" name="q" class="form-control" placeholder="Cari rasa favoritmu…" value="{{ request('q') }}">
    </div>
    <div class="category-field">
        <label for="kategori" class="visually-hidden">Pilih kategori</label>
        <select id="kategori" name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="search-button">
        <button class="btn btn-cokelat w-100"><i class="bi bi-search me-1"></i> Cari</button>
    </div>
</form>
</section>
<div class="row g-4">
    @forelse($produk as $p)
        <div class="col-md-6 col-lg-4">
            <div class="card card-produk h-100 shadow-sm">
                @if($p->gambar)
                    <img src="{{ asset($p->gambar) }}" class="card-img-top" alt="{{ $p->nama_produk }}">
                @else
                    @include('katalog.art', ['item' => $p])
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-light border align-self-start mb-2">{{ $p->kategori->nama_kategori }}</span>
                    <h5 class="card-title">{{ $p->nama_produk }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($p->deskripsi, 90) }}</p>
                    <p class="fw-bold mt-auto">
                        @if($p->varian->count())
                            Mulai Rp {{ number_format($p->varian->min('harga_jual'), 0, ',', '.') }}
                        @else
                            <span class="text-muted">Varian belum tersedia</span>
                        @endif
                    </p>
                    <a href="{{ route('produk.detail', $p) }}" class="btn btn-cokelat">Lihat &amp; pesan <i class="bi bi-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">Produk tidak ditemukan.</p>
    @endforelse
</div>

@if($paket->count())
    <div id="hampers" class="d-flex align-items-center gap-2 mt-5 mb-3">
        <span class="fs-3"><i class="bi bi-gift"></i></span>
        <div>
            <h2 class="h4 fw-bold mb-1">Paket hampers</h2>
            <p class="text-body-secondary mb-0">Pilihan praktis untuk berbagi.</p>
        </div>
    </div>
    <div class="row g-4">
        @foreach($paket as $pk)
            <div class="{{ $paket->count() === 1 ? 'col-12 single-hamper' : 'col-lg-6' }}" >
                @php($lebaran = Str::contains(Str::lower($pk->nama_paket), 'lebaran'))
                <div class="card h-100 shadow-sm hamper {{ $lebaran ? 'with-photo' : '' }}">
                    @if($lebaran)
                        <figure class="hamper-image">
                            <img src="{{ asset('bakery/lebaran.png') }}" alt="Hampers Lebaran berpita pink berisi dua stoples cookies dan satu kotak isi enam" width="1536" height="1024" loading="lazy">
                            <figcaption>Ilustrasi produk</figcaption>
                        </figure>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $pk->nama_paket }}</h5>
                        <p class="text-muted small">{{ $pk->deskripsi }}</p>
                        <ul class="small">
                            @foreach($pk->detail as $d)
                                <li>{{ $d->qty }}× {{ $d->varian->produk->nama_produk }} — {{ $d->varian->nama_varian }} ({{ $d->varian->ukuran }})</li>
                            @endforeach
                        </ul>
                        <div class="hamper-order mt-auto">
                        <p class="fw-bold">Rp {{ number_format($pk->harga_paket, 0, ',', '.') }}</p>
                        @auth
                            <form method="POST" action="{{ route('keranjang.tambah') }}" class="d-flex gap-2">
                                @csrf
                                <input type="hidden" name="id_paket" value="{{ $pk->id_paket }}">
                                <input type="number" name="qty" value="1" min="1" class="form-control" style="width:80px">
                                <button class="btn btn-warning flex-fill">+ Keranjang</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-warning">Masuk untuk Memesan</a>
                        @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection


