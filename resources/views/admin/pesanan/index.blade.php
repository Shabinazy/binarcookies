@extends('layouts.admin')
@section('title', 'Pesanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Kelola Pesanan</h3>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            @foreach(['Menunggu Verifikasi','Sedang Dipanggang','Siap Dikirim','Selesai','Dibatalkan'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>#</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Estimasi Kirim</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($pesanan as $p)
            <tr>
                <td data-label="#">#{{ $p->id_pesanan }}</td>
                <td data-label="Tanggal">{{ $p->tanggal_pesan->translatedFormat('d M Y, H:i') }}</td>
                <td data-label="Pelanggan">{{ $p->user?->nama ?? 'Akun nonaktif' }}</td>
                <td data-label="Total" class="fw-bold">Rp&nbsp;{{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td data-label="Estimasi Kirim">{{ $p->estimasi_kirim ? $p->estimasi_kirim->translatedFormat('d M Y') : '-' }}</td>
                <td data-label="Status">@include('pesanan._badge', ['status' => $p->status])</td>
                <td data-label="" class="text-end"><a href="{{ route('admin.pesanan.detail', $p) }}" class="btn btn-sm btn-outline-primary">Kelola</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-muted text-center">Tidak ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
