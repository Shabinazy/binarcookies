@extends('layouts.admin')
@section('title', 'Pesan Pelanggan')
@section('content')
<h3 class="fw-bold mb-4">Pesan Pelanggan</h3>

<div class="card shadow-sm">
    <div class="list-group list-group-flush">
        @forelse($pelanggan as $u)
            <a href="{{ route('admin.chat.show', $u) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-circle"></i> {{ $u->nama }} <small class="text-muted">({{ $u->email }})</small></span>
                @if($u->belum_dibaca) <span class="badge bg-danger">{{ $u->belum_dibaca }} pesan baru</span> @endif
            </a>
        @empty
            <div class="list-group-item text-muted">Belum ada pelanggan yang mengirim pesan.</div>
        @endforelse
    </div>
</div>
@endsection
