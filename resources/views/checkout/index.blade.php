@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h4 class="fw-bold mb-3">Checkout Pre-Order</h4>

<form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold">Alamat Pengiriman</h6>
                    @foreach($alamat as $a)
                        <div class="form-check border rounded p-3 mb-2 ms-1">
                            <input class="form-check-input" type="radio" name="id_alamat" value="{{ $a->id_alamat }}" id="al{{ $a->id_alamat }}" @checked($a->is_utama) required>
                            <label class="form-check-label" for="al{{ $a->id_alamat }}">
                                <strong>{{ $a->label }}</strong> — {{ $a->nama_penerima }} ({{ $a->no_hp }})<br>
                                <span class="text-muted">{{ $a->alamat_lengkap }}, {{ $a->kota }} {{ $a->kode_pos }}</span>
                            </label>
                        </div>
                    @endforeach
                    <a href="{{ route('alamat.create') }}" class="small">+ Tambah alamat baru</a>
                </div>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold">Pembayaran</h6>
                    <p class="text-muted small mb-2">
                        <strong>Simulasi saja. Jangan transfer uang.</strong> Unggah gambar contoh tanpa informasi pribadi.
                        Pesanan dipanggang setelah pembayaran diverifikasi admin.
                    </p>
                    <label class="form-label">Upload Bukti Transfer (gambar, maks 2 MB)</label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                    <div class="mt-3">
                        <label class="form-label">Catatan Pesanan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: less sugar, kirim sore hari..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold">Ringkasan</h6>
                    <ul class="list-group list-group-flush mb-3">
                        @foreach($items as $i)
                            <li class="list-group-item d-flex justify-content-between gap-3 px-0 flex-nowrap">
                                <span>{{ $i->namaItem() }} × {{ $i->qty }}</span>
                                <span class="text-nowrap">Rp {{ number_format($i->hargaSatuan() * $i->qty, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-nowrap">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="alert alert-warning mt-3 small">
                        ⏱️ Estimasi pengiriman: <strong>{{ $estimasi }}</strong><br>
                        (maksimal 2 hari kerja setelah pembayaran terverifikasi)
                    </div>
                    <button class="btn btn-cokelat w-100 btn-lg">Buat Pesanan</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
