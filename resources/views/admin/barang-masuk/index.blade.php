@extends('layouts.admin')
@section('title', 'Barang Masuk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Barang Masuk dari Supplier</h3>
    <a href="{{ route('admin.barang-masuk.create') }}" class="btn btn-primary">+ Catat Barang Masuk</a>
</div>

@forelse($barangMasuk as $bm)
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <strong>Faktur #{{ $bm->id_masuk }}</strong> — {{ $bm->supplier->nama_supplier }}<br>
                    <small class="text-muted">{{ $bm->tanggal_masuk->translatedFormat('d F Y') }} {{ $bm->keterangan ? '• '.$bm->keterangan : '' }}</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">Total: Rp {{ number_format($bm->total_biaya, 0, ',', '.') }}</div>
                    <form method="POST" action="{{ route('admin.barang-masuk.destroy', $bm) }}" onsubmit="return confirm('Hapus faktur ini? Stok bahan akan dikembalikan.')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </div>
            </div>
            <div class="table-responsive"><table class="stacked table table-sm mt-2 mb-0">
                <thead><tr><th>Bahan</th><th>Qty</th><th>Harga Satuan</th><th>Subtotal</th></tr></thead>
                <tbody>
                @foreach($bm->detail as $d)
                    <tr>
                        <td data-label="Bahan">{{ $d->bahan->nama_bahan }}</td>
                        <td data-label="Qty">{{ rtrim(rtrim(number_format($d->qty, 2, ',', '.'), '0'), ',') }} {{ $d->bahan->satuan }}</td>
                        <td data-label="Harga Satuan">Rp&nbsp;{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td data-label="Subtotal">Rp&nbsp;{{ number_format($d->qty * $d->harga_satuan, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
@empty
    <div class="alert alert-info">Belum ada catatan barang masuk.</div>
@endforelse
@endsection
