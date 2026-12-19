@extends('layouts.admin')
@section('title', 'Kategori')
@section('content')
<h3 class="fw-bold mb-4">Kategori Produk</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold">Tambah Kategori</h6>
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="row g-2">
            @csrf
            <div class="col-md-4"><input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" required></div>
            <div class="col-md-6"><input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi (opsional)"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive"><table class="stacked table align-middle mb-0">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Produk</th><th style="width:280px">Ubah</th><th></th></tr></thead>
        <tbody>
        @foreach($kategori as $k)
            <tr>
                <td data-label="Nama" class="fw-bold">{{ $k->nama_kategori }}</td>
                <td data-label="Deskripsi">{{ $k->deskripsi }}</td>
                <td data-label="Jumlah Produk">{{ $k->produk_count }}</td>
                <td data-label="Ubah">
                    <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="d-flex gap-1">
                        @csrf @method('PUT')
                        <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" class="form-control form-control-sm" required>
                        <input type="text" name="deskripsi" value="{{ $k->deskripsi }}" class="form-control form-control-sm" placeholder="Deskripsi">
                        <button class="btn btn-sm btn-outline-primary">Simpan</button>
                    </form>
                </td>
                <td data-label="">
                    <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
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
