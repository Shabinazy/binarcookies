@extends('layouts.app')
@section('title', $produk->nama_produk)
@section('content')
<a href="{{ route('home') }}" class="btn btn-link px-0">&larr; Kembali ke katalog</a>
<div class="row g-4">
    <div class="col-md-5">
        @if($produk->gambar)
            <img src="{{ asset($produk->gambar) }}" class="img-fluid rounded shadow-sm" alt="{{ $produk->nama_produk }}">
        @else
            @include('katalog.art', ['item' => $produk])
        @endif
    </div>
    <div class="col-md-7">
        <span class="badge bg-secondary">{{ $produk->kategori->nama_kategori }}</span>
        <h3 class="fw-bold mt-2">{{ $produk->nama_produk }}</h3>
        <p class="text-muted">{{ $produk->deskripsi }}</p>

        @auth
            <a href="{{ route('chat.index', ['produk' => $produk->id_produk]) }}" class="btn btn-outline-success mb-4">
                <i class="bi bi-chat-dots"></i> Tanya Penjual tentang produk ini
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-success mb-4">
                <i class="bi bi-chat-dots"></i> Tanya Penjual (masuk dulu)
            </a>
        @endauth

        <h5 class="fw-bold">Pilih Varian</h5>
        <div class="table-responsive">
            <table class="stacked table align-middle">
                <thead><tr><th>Rasa</th><th>Ukuran</th><th>Harga</th><th style="width:220px">Pesan</th></tr></thead>
                <tbody>
                @forelse($produk->varian as $v)
                    <tr>
                        <td data-label="Rasa">{{ $v->nama_varian }}</td>
                        <td data-label="Ukuran">{{ $v->ukuran }}</td>
                        <td data-label="Harga" class="fw-bold">Rp&nbsp;{{ number_format($v->harga_jual, 0, ',', '.') }}</td>
                        <td data-label="Pesan">
                            @auth
                                <form method="POST" action="{{ route('keranjang.tambah') }}" class="d-flex gap-1">
                                    @csrf
                                    <input type="hidden" name="id_varian" value="{{ $v->id_varian }}">
                                    <input type="number" name="qty" value="1" min="1" class="form-control form-control-sm" style="width:65px">
                                    <button class="btn btn-cokelat btn-sm">+ Keranjang</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-cokelat btn-sm">Masuk untuk Memesan</a>
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Varian belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <small class="text-muted">Sistem pre-order: cookies dipanggang setelah pembayaran terverifikasi, estimasi kirim maksimal 2 hari kerja.</small>
    </div>
</div>
@endsection
