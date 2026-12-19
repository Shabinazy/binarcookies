@extends('layouts.admin')
@section('title', 'Pesan — '.$user->nama)
@section('content')
<a href="{{ route('admin.chat.index') }}" class="btn btn-link px-0">&larr; Semua pesan</a>
<h3 class="fw-bold mb-3">Pesan dengan {{ $user->nama }}</h3>

<div class="card shadow-sm">
    <p class="m-2 small">Buka kembali untuk melihat pesan baru. <a href="{{ request()->url() }}">Muat ulang</a></p><div class="card-body" id="kotakChat" style="height:420px;overflow-y:auto;background:#fffaf3">
        @forelse($pesan as $m)
            <div class="d-flex mb-2 {{ $m->id_pengirim === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}" data-id="{{ $m->id_chat }}">
                <div class="p-2 px-3 rounded-3 {{ $m->id_pengirim === auth()->id() ? 'bg-warning' : 'bg-white border' }}" style="max-width:75%">
                    @if($m->id_produk && $m->produk)
                        <div class="small text-muted">🍪 tentang: {{ $m->produk->nama_produk }}</div>
                    @endif
                    <div>{{ $m->pesan }}</div>
                    <div class="small text-muted text-end">{{ (config('database.default') === 'sqlite' ? $m->created_at->copy()->shiftTimezone('UTC')->setTimezone(config('app.timezone')) : $m->created_at)->format('H:i') }}</div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted" id="belumAda">Belum ada pesan.</p>
        @endforelse
    </div>
    <div class="card-footer">
        <form method="POST" action="{{ route('admin.chat.kirim', $user) }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="pesan" class="form-control" placeholder="Tulis balasan..." required autocomplete="off">
            <button class="btn btn-primary">Kirim</button>
        </form>
    </div>
</div>


@endsection
