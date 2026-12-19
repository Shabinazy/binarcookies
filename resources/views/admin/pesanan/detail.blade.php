@extends('layouts.admin')
@section('title', 'Pesanan #'.$pesanan->id_pesanan)
@section('content')
<a href="{{ route('admin.pesanan.index') }}" class="btn btn-link px-0">&larr; Semua pesanan</a>
<h3 class="fw-bold">Pesanan #{{ $pesanan->id_pesanan }} @include('pesanan._badge', ['status' => $pesanan->status])</h3>

<div class="row mt-3">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Item & Keuntungan</h6>
                <div class="table-responsive"><table class="stacked table align-middle">
                    <thead><tr><th>Item</th><th>Harga</th><th>HPP</th><th>Qty</th><th>Subtotal</th><th>Laba</th></tr></thead>
                    <tbody>
                    @foreach($pesanan->detail as $d)
                        <tr>
                            <td data-label="Item">{{ $d->namaItem() }}</td>
                            <td data-label="Harga">Rp&nbsp;{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td data-label="HPP">Rp&nbsp;{{ number_format($d->hpp_satuan, 0, ',', '.') }}</td>
                            <td data-label="Qty">{{ $d->qty }}</td>
                            <td data-label="Subtotal">Rp&nbsp;{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            <td data-label="Laba" class="text-success">Rp&nbsp;{{ number_format(($d->harga_satuan - $d->hpp_satuan) * $d->qty, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total / Laba Kotor</td>
                            <td class="fw-bold">Rp&nbsp;{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                            <td class="fw-bold text-success">Rp&nbsp;{{ number_format($pesanan->labaKotor(), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table></div>
                @if($pesanan->catatan) <p class="text-muted small mb-0">Catatan pelanggan: {{ $pesanan->catatan }}</p> @endif
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">Ubah Status Pesanan</h6>
                <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="d-flex gap-2">
                    @csrf @method('PUT')
                    <select name="status" class="form-select">
                        @foreach(['Menunggu Verifikasi','Sedang Dipanggang','Siap Dikirim','Selesai','Dibatalkan'] as $s)
                            <option value="{{ $s }}" @selected($pesanan->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Simpan</button>
                </form>
                <small class="text-muted">
                    Mengubah ke "Sedang Dipanggang" = pembayaran terverifikasi; estimasi kirim dihitung ulang (+2 hari kerja)
                    dan pelanggan menerima notifikasi.
                </small>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Pelanggan & Pengiriman</h6>
                <p class="mb-1"><strong>{{ $pesanan->user?->nama ?? 'Akun nonaktif' }}</strong> ({{ $pesanan->user?->email ?? '—' }})</p>
                <p class="mb-1">{{ $pesanan->alamat->nama_penerima }} — {{ $pesanan->alamat->no_hp }}</p>
                <p class="text-muted mb-2">{{ $pesanan->alamat->alamat_lengkap }}, {{ $pesanan->alamat->kota }} {{ $pesanan->alamat->kode_pos }}</p>
                <p class="mb-0">📅 Estimasi kirim: <strong>{{ $pesanan->estimasi_kirim ? $pesanan->estimasi_kirim->translatedFormat('l, d F Y') : '-' }}</strong></p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">Bukti Pembayaran</h6>
                @if($pesanan->bukti_bayar)
                    <img src="{{ route('pesanan.lihat-bukti', $pesanan) }}" class="img-fluid rounded" alt="Bukti bayar">
                @else
                    <p class="text-muted mb-0">Belum ada bukti.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
