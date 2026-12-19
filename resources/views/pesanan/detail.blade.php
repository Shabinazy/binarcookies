@extends('layouts.app')
@section('title', 'Detail Pesanan #'.$pesanan->id_pesanan)
@section('content')
<a href="{{ route('pesanan.index') }}" class="btn btn-link px-0">&larr; Semua pesanan</a>
<h4 class="fw-bold">Pesanan #{{ $pesanan->id_pesanan }} @include('pesanan._badge', ['status' => $pesanan->status])</h4>

<div class="row mt-3">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Item Pesanan</h6>
                <div class="table-responsive"><table class="stacked table align-middle">
                    <thead><tr><th>Item</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    @foreach($pesanan->detail as $d)
                        <tr>
                            <td data-label="Item">{{ $d->namaItem() }}</td>
                            <td data-label="Harga">Rp&nbsp;{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td data-label="Qty">{{ $d->qty }}</td>
                            <td data-label="Subtotal" class="fw-bold">Rp&nbsp;{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end fw-bold">Total</td>
                        <td class="fw-bold">Rp&nbsp;{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td></tr>
                    </tfoot>
                </table></div>
                @if($pesanan->catatan)
                    <p class="text-muted small mb-0">Catatan: {{ $pesanan->catatan }}</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Pengiriman</h6>
                <p class="mb-1"><strong>{{ $pesanan->alamat->nama_penerima }}</strong> ({{ $pesanan->alamat->no_hp }})</p>
                <p class="text-muted mb-2">{{ $pesanan->alamat->alamat_lengkap }}, {{ $pesanan->alamat->kota }} {{ $pesanan->alamat->kode_pos }}</p>
                <p class="mb-0">📅 Estimasi kirim: <strong>{{ $pesanan->estimasi_kirim ? $pesanan->estimasi_kirim->translatedFormat('l, d F Y') : '-' }}</strong></p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">Bukti Pembayaran</h6>
                @if($pesanan->bukti_bayar)
                    <img src="{{ route('pesanan.lihat-bukti', $pesanan) }}" class="img-fluid rounded mb-2" alt="Bukti bayar">
                @else
                    <p class="text-muted">Belum ada bukti.</p>
                @endif
                @if($pesanan->status === 'Menunggu Verifikasi')
                    <form method="POST" action="{{ route('pesanan.bukti', $pesanan) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <label class="form-label small">Upload ulang bukti</label>
                        <div class="input-group">
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                            <button class="btn btn-cokelat">Kirim</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
