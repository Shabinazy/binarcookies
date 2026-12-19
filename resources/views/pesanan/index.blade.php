@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<h4 class="fw-bold mb-3">Pesanan Saya</h4>

@forelse($pesanan as $p)
    <div class="card shadow-sm mb-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <strong>Pesanan #{{ $p->id_pesanan }}</strong>
                <span class="text-muted small"> — {{ $p->tanggal_pesan->translatedFormat('d F Y, H:i') }}</span><br>
                <small class="text-muted">
                    {{ $p->detail->sum('qty') }} item •
                    Estimasi kirim: {{ $p->estimasi_kirim ? $p->estimasi_kirim->translatedFormat('l, d F Y') : '-' }}
                </small>
            </div>
            <div class="text-end">
                @include('pesanan._badge', ['status' => $p->status])
                <div class="fw-bold mt-1">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</div>
            </div>
            <a href="{{ route('pesanan.detail', $p) }}" class="btn btn-outline-primary btn-sm">Detail</a>
        </div>
    </div>
@empty
    <div class="alert alert-info">Belum ada pesanan. <a href="{{ route('home') }}">Mulai pesan</a></div>
@endforelse
@endsection
