@extends('layouts.app')
@section('title', 'Buku Alamat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Buku Alamat Pengiriman</h4>
    <a href="{{ route('alamat.create') }}" class="btn btn-cokelat">+ Tambah Alamat</a>
</div>

<div class="row">
    @forelse($alamat as $a)
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm {{ $a->is_utama ? 'border-warning' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $a->label }}</strong>
                        @if($a->is_utama) <span class="badge bg-warning text-dark">Alamat Utama</span> @endif
                    </div>
                    <p class="mb-1">{{ $a->nama_penerima }} — {{ $a->no_hp }}</p>
                    <p class="text-muted mb-3">{{ $a->alamat_lengkap }}, {{ $a->kota }} {{ $a->kode_pos }}</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('alamat.edit', $a) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        @unless($a->is_utama)
                            <form method="POST" action="{{ route('alamat.utama', $a) }}">
                                @csrf
                                <button class="btn btn-sm btn-outline-warning">Jadikan Utama</button>
                            </form>
                        @endunless
                        <form method="POST" action="{{ route('alamat.destroy', $a) }}" onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada alamat. Tambahkan alamat pertamamu.</p>
    @endforelse
</div>
@endsection
