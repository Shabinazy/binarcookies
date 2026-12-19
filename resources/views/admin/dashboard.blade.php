@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h3 class="fw-bold mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-success">
            <div class="card-body">
                <div class="text-muted small">Omzet (Pesanan Selesai)</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Laba Kotor</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
                <small class="text-muted">dari selisih harga jual vs HPP</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-danger">
            <div class="card-body">
                <div class="text-muted small">Total Belanja Barang Masuk</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($totalBarangMasuk, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-primary">
            <div class="card-body">
                <div class="text-muted small">Laba Bersih Riil</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($labaBersih, 0, ',', '.') }}</div>
                <small class="text-muted">omzet − barang masuk</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">Grafik Penjualan — 14 Hari Terakhir (pesanan Selesai)</h6>
                <canvas id="grafikJual" height="140"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body text-center">
                <div class="fs-2 fw-bold text-warning">{{ $menunggu }}</div>
                <div class="text-muted">pesanan menunggu verifikasi</div>
                <a href="{{ route('admin.pesanan.index', ['status' => 'Menunggu Verifikasi']) }}" class="btn btn-warning btn-sm mt-2">Periksa</a>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold">Pesanan Terbaru</h6>
                <ul class="list-group list-group-flush">
                    @forelse($pesananTerbaru as $p)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>#{{ $p->id_pesanan }} — {{ $p->user?->nama ?? 'Akun nonaktif' }}</span>
                            @include('pesanan._badge', ['status' => $p->status])
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted">Belum ada pesanan.</li>
                    @endforelse
                </ul>
                <small class="text-muted">Total produk aktif: {{ $totalProduk }}</small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('bakery/chart.umd.min.js') }}"></script>
<script>
    new Chart(document.getElementById('grafikJual'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Omzet (Rp)',
                data: @json($data),
                backgroundColor: '#a16b76', borderRadius: 7
            }]
        },
        options: { scales: { y: { beginAtZero: true, suggestedMax: 10000, ticks: { precision: 0 } } } }
    });
</script>
@endpush
@endsection
