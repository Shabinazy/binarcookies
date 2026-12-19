@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<h4 class="fw-bold mb-3"><i class="bi bi-bell"></i> Notifikasi</h4>

@forelse($notifikasi as $n)
    <div class="card shadow-sm mb-2">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between">
                <strong>{{ $n->judul }}</strong>
                <small class="text-muted">{{ (config('database.default') === 'sqlite' ? $n->created_at->copy()->shiftTimezone('UTC')->setTimezone(config('app.timezone')) : $n->created_at)->translatedFormat('d F Y, H:i') }}</small>
            </div>
            <p class="mb-0 text-muted">{{ $n->pesan }}</p>
        </div>
    </div>
@empty
    <div class="alert alert-info">Belum ada notifikasi.</div>
@endforelse
@endsection
