@extends('layouts.admin')
@section('title', 'Bahan Baku')
@section('content')
<h3 class="fw-bold mb-4">Bahan Baku & Kemasan</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold">Tambah Bahan</h6>
        <form method="POST" action="{{ route('admin.bahan.store') }}" class="row g-2">
            @csrf
            <div class="col-md-5"><input type="text" name="nama_bahan" class="form-control" placeholder="Nama bahan" required></div>
            <div class="col-md-4"><input type="text" name="satuan" class="form-control" placeholder="Satuan (gram / pcs / liter)" required></div>
            <div class="col-md-3"><button class="btn btn-primary w-100">Tambah</button></div>
        </form>
        <small class="text-muted">Stok tidak diisi di sini — stok bertambah otomatis dari menu Barang Masuk.</small>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>Bahan</th><th>Satuan</th><th>Stok Saat Ini</th><th style="width:280px">Ubah</th><th></th></tr></thead>
        <tbody>
        @foreach($bahan as $b)
            <tr>
                <td data-label="Bahan" class="fw-bold">{{ $b->nama_bahan }}</td>
                <td data-label="Satuan">{{ $b->satuan }}</td>
                <td data-label="Stok Saat Ini">{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }}</td>
                <td data-label="Ubah">
                    <form method="POST" action="{{ route('admin.bahan.update', $b) }}" class="d-flex gap-1">
                        @csrf @method('PUT')
                        <input type="text" name="nama_bahan" value="{{ $b->nama_bahan }}" class="form-control form-control-sm" required>
                        <input type="text" name="satuan" value="{{ $b->satuan }}" class="form-control form-control-sm" required>
                        <button class="btn btn-sm btn-outline-primary">OK</button>
                    </form>
                </td>
                <td data-label="">
                    <form method="POST" action="{{ route('admin.bahan.destroy', $b) }}" onsubmit="return confirm('Hapus bahan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
</div>
@endsection
