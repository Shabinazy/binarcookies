@extends('layouts.admin')
@section('title', 'Supplier')
@section('content')
<h3 class="fw-bold mb-4">Supplier</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold">Tambah Supplier</h6>
        <form method="POST" action="{{ route('admin.supplier.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="nama_supplier" class="form-control" placeholder="Nama supplier" required></div>
            <div class="col-md-3"><input type="text" name="kontak" class="form-control" placeholder="Kontak / WA"></div>
            <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Kontak</th><th>Alamat</th><th style="width:330px">Ubah</th><th></th></tr></thead>
        <tbody>
        @foreach($suppliers as $s)
            <tr>
                <td data-label="Nama" class="fw-bold">{{ $s->nama_supplier }}</td>
                <td data-label="Kontak">{{ $s->kontak }}</td>
                <td data-label="Alamat">{{ $s->alamat }}</td>
                <td data-label="Ubah">
                    <form method="POST" action="{{ route('admin.supplier.update', $s) }}" class="d-flex gap-1">
                        @csrf @method('PUT')
                        <input type="text" name="nama_supplier" value="{{ $s->nama_supplier }}" class="form-control form-control-sm" required>
                        <input type="text" name="kontak" value="{{ $s->kontak }}" class="form-control form-control-sm">
                        <input type="text" name="alamat" value="{{ $s->alamat }}" class="form-control form-control-sm">
                        <button class="btn btn-sm btn-outline-primary">OK</button>
                    </form>
                </td>
                <td data-label="">
                    <form method="POST" action="{{ route('admin.supplier.destroy', $s) }}" onsubmit="return confirm('Hapus supplier ini?')">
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
