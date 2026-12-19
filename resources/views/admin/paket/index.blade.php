@extends('layouts.admin')
@section('title', 'Paket Hampers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Paket Hampers</h3>
    <a href="{{ route('admin.paket.create') }}" class="btn btn-primary">+ Tambah Paket</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>Paket</th><th>Komposisi</th><th>HPP Total</th><th>Harga Paket</th><th></th></tr></thead>
        <tbody>
        @forelse($paket as $pk)
            <tr>
                <td data-label="Paket" class="fw-bold">{{ $pk->nama_paket }}</td>
                <td data-label="Komposisi">
                    <ul class="mb-0 small">
                        @foreach($pk->detail as $d)
                            <li>{{ $d->qty }}× {{ $d->varian->produk->nama_produk }} — {{ $d->varian->nama_varian }} ({{ $d->varian->ukuran }})</li>
                        @endforeach
                    </ul>
                </td>
                <td data-label="HPP Total">Rp&nbsp;{{ number_format($pk->totalHpp(), 0, ',', '.') }}</td>
                <td data-label="Harga Paket">Rp&nbsp;{{ number_format($pk->harga_paket, 0, ',', '.') }}</td>
                <td data-label="" class="text-end">
                    <a href="{{ route('admin.paket.edit', $pk) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                    <form method="POST" action="{{ route('admin.paket.destroy', $pk) }}" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">Belum ada paket.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
