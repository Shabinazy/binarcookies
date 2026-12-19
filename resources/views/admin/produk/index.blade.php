@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Produk & Varian</h3>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>Produk</th><th>Kategori</th><th>Varian</th><th>Kisaran Harga</th><th></th></tr></thead>
        <tbody>
        @forelse($produk as $p)
            <tr>
                <td data-label="Produk" class="fw-bold">{{ $p->nama_produk }}</td>
                <td data-label="Kategori">{{ $p->kategori->nama_kategori }}</td>
                <td data-label="Varian">{{ $p->varian->count() }} varian</td>
                <td data-label="Kisaran Harga">
                    @if($p->varian->count())
                        Rp {{ number_format($p->varian->min('harga_jual'), 0, ',', '.') }} – {{ number_format($p->varian->max('harga_jual'), 0, ',', '.') }}
                    @else — @endif
                </td>
                <td data-label="" class="text-end">
                    <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                    <form method="POST" action="{{ route('admin.produk.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted text-center">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
