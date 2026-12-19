@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Profil Saya</h5>
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ $user->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ $user->no_hp }}">
                    </div>
                    <button class="btn btn-cokelat">Simpan</button>
                    <a href="{{ route('alamat.index') }}" class="btn btn-outline-secondary">Buku Alamat</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-danger shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold text-danger">Nonaktifkan Akun</h5>
                <p class="text-muted">
                    Akun dinonaktifkan dengan metode <em>soft delete</em>: data akun ditandai terhapus,
                    tetapi riwayat transaksimu tetap tersimpan aman. Akun yang dinonaktifkan tidak bisa login lagi.
                </p>
                <form method="POST" action="{{ route('profil.hapus-akun') }}" onsubmit="return confirm('Yakin menonaktifkan akun?')">
                    @csrf @method('DELETE')
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-danger">Nonaktifkan Akun Saya</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
