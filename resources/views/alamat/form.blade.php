@extends('layouts.app')
@section('title', $alamat ? 'Ubah Alamat' : 'Tambah Alamat')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">{{ $alamat ? 'Ubah Alamat' : 'Tambah Alamat' }}</h5>
                <form method="POST" action="{{ $alamat ? route('alamat.update', $alamat) : route('alamat.store') }}">
                    @csrf
                    @if($alamat) @method('PUT') @endif
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Label (Rumah/Kantor/dll)</label>
                            <input type="text" name="label" class="form-control" value="{{ old('label', $alamat->label ?? 'Rumah') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima', $alamat->nama_penerima ?? '') }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP Penerima</label>
                            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $alamat->no_hp ?? '') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $alamat->kode_pos ?? '') }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="alamat_lengkap" class="form-control" rows="3" required>{{ old('alamat_lengkap', $alamat->alamat_lengkap ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kota" class="form-control" value="{{ old('kota', $alamat->kota ?? '') }}" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_utama" value="1" class="form-check-input" id="utama" @checked(old('is_utama', $alamat->is_utama ?? false))>
                        <label class="form-check-label" for="utama">Jadikan alamat utama</label>
                    </div>
                    <button class="btn btn-cokelat">Simpan</button>
                    <a href="{{ route('alamat.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
