@extends('layouts.admin')
@section('title', 'Chat — '.$user->nama)
@section('content')
<a href="{{ route('admin.chat.index') }}" class="btn btn-link px-0">&larr; Semua chat</a>
<h3 class="fw-bold mb-3">Chat dengan {{ $user->nama }}</h3>

<div class="card shadow-sm">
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

@push('scripts')
<script>
    const kotak = document.getElementById('kotakChat');
    kotak.scrollTop = kotak.scrollHeight;
    let lastId = Math.max(0, ...[...kotak.querySelectorAll('[data-id]')].map(e => +e.dataset.id));

    setInterval(async () => {
        const res = await fetch('{{ route('admin.chat.pesan-baru', $user) }}?last_id=' + lastId);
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
