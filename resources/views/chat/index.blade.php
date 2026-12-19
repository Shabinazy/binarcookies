@extends('layouts.app')
@section('title', 'Pesan Admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-cokelat text-white">
                <i class="bi bi-chat-heart"></i> Pesan dengan Admin BinarCookies
            </div>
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
                    <p class="text-center text-muted" id="belumAda">Belum ada pesan. Tanya apa saja soal produk kami!</p>
                @endforelse
            </div>
            <div class="card-footer">
                @if($produk)
                    <div class="alert alert-info py-1 small">Menanyakan produk: <strong>{{ $produk->nama_produk }}</strong></div>
                @endif
                <form method="POST" action="{{ route('chat.kirim') }}" class="d-flex gap-2">
                    @csrf
                    @if($produk) <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}"> @endif
                    <input type="text" name="pesan" class="form-control" placeholder="Tulis pesan..." required autocomplete="off">
                    <button class="btn btn-cokelat">Kirim</button>
                </form>
            </div>
        </div>

    </div>
</div>


@endsection
