@extends('layouts.app')
@section('title', 'Chat Admin')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-cokelat text-white">
                <i class="bi bi-chat-heart"></i> Chat dengan Admin BinarCookies
            </div>
            <div class="card-body" id="kotakChat" style="height:420px;overflow-y:auto;background:#fffaf3">
                @forelse($pesan as $m)
                    <div class="d-flex mb-2 {{ $m->id_pengirim === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}" data-id="{{ $m->id_chat }}">
                        <div class="p-2 px-3 rounded-3 {{ $m->id_pengirim === auth()->id() ? 'bg-warning' : 'bg-white border' }}" style="max-width:75%">
                            @if($m->id_produk && $m->produk)
                                <div class="small text-muted">🍪 tentang: {{ $m->produk->nama_produk }}</div>
                            @endif
                            <div>{{ $m->pesan }}</div>
                            <div class="small text-muted text-end">{{ \Carbon\Carbon::parse($m->created_at)->format('H:i') }}</div>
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
        <small class="text-muted">Pesan baru dari admin muncul otomatis (halaman mengecek tiap 4 detik).</small>
    </div>
</div>

@push('scripts')
<script>
    const kotak = document.getElementById('kotakChat');
    kotak.scrollTop = kotak.scrollHeight;
    let lastId = Math.max(0, ...[...kotak.querySelectorAll('[data-id]')].map(e => +e.dataset.id));

    setInterval(async () => {
        const res = await fetch('{{ route('chat.pesan-baru') }}?last_id=' + lastId);
        const data = await res.json();
        data.forEach(m => {
            lastId = Math.max(lastId, m.id_chat);
            document.getElementById('belumAda')?.remove();
            const wrap = document.createElement('div');
            wrap.className = 'd-flex mb-2 justify-content-start';
            wrap.dataset.id = m.id_chat;
            const bubble = document.createElement('div');
            bubble.className = 'p-2 px-3 rounded-3 bg-white border';
            bubble.style.maxWidth = '75%';
            const teks = document.createElement('div');
            teks.textContent = m.pesan;
            bubble.appendChild(teks);
            wrap.appendChild(bubble);
            kotak.appendChild(wrap);
            kotak.scrollTop = kotak.scrollHeight;
        });
    }, 4000);
</script>
@endpush
@endsection
