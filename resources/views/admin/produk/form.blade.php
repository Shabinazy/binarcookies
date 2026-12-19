@extends('layouts.admin')
@section('title', $produk ? 'Kelola Produk' : 'Tambah Produk')
@section('content')
<h3 class="fw-bold mb-4">{{ $produk ? 'Kelola Produk' : 'Tambah Produk' }}</h3>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="POST" action="{{ $produk ? route('admin.produk.update', $produk) : route('admin.produk.store') }}" enctype="multipart/form-data">
            @csrf
            @if($produk) @method('PUT') @endif
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $produk->id_kategori ?? null) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                @if($produk?->gambar) <img src="{{ asset($produk->gambar) }}" class="mt-2 rounded" style="height:80px"> @endif
            </div>
            <button class="btn btn-primary">Simpan Produk</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </form>
    </div>
</div>

@if($produk)
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold">Varian (rasa, ukuran, HPP, harga jual)</h5>
            <div class="table-responsive"><table class="stacked table align-middle">
                <thead><tr><th>Rasa</th><th>Ukuran</th><th>HPP</th><th>Harga Jual</th><th style="width:340px">Ubah</th><th></th></tr></thead>
                <tbody>
                @foreach($produk->varian as $v)
                    <tr>
                        <td data-label="Rasa">{{ $v->nama_varian }}</td>
                        <td data-label="Ukuran">{{ $v->ukuran }}</td>
                        <td data-label="HPP">Rp&nbsp;{{ number_format($v->hpp, 0, ',', '.') }}</td>
                        <td data-label="Harga Jual">Rp&nbsp;{{ number_format($v->harga_jual, 0, ',', '.') }}</td>
                        <td data-label="Ubah">
                            <form method="POST" action="{{ route('admin.produk.varian.update', $v) }}" class="d-flex gap-1">
                                @csrf @method('PUT')
                                <input type="text" name="nama_varian" value="{{ $v->nama_varian }}" class="form-control form-control-sm" required>
                                <input type="text" name="ukuran" value="{{ $v->ukuran }}" class="form-control form-control-sm" required>
                                <input type="number" name="hpp" value="{{ (int) $v->hpp }}" class="form-control form-control-sm" required>
                                <input type="number" name="harga_jual" value="{{ (int) $v->harga_jual }}" class="form-control form-control-sm" required>
                                <button class="btn btn-sm btn-outline-primary">OK</button>
                            </form>
                        </td>
                        <td data-label="">
                            <form method="POST" action="{{ route('admin.produk.varian.destroy', $v) }}" onsubmit="return confirm('Hapus varian ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>

            <h6 class="fw-bold mt-4">Tambah Varian</h6>
            <form method="POST" action="{{ route('admin.produk.varian.store', $produk) }}" class="row g-2">
                @csrf
                <div class="col-md-3"><input type="text" name="nama_varian" class="form-control" placeholder="Nama rasa" required></div>
                <div class="col-md-2"><input type="text" name="ukuran" class="form-control" placeholder="Jar 250g / Box of 6" required></div>
                <div class="col-md-3"><input type="number" name="hpp" class="form-control" placeholder="HPP (modal)" required></div>
                <div class="col-md-2"><input type="number" name="harga_jual" class="form-control" placeholder="Harga jual" required></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
            </form>
        </div>
    </div>
@endif
@endsection
