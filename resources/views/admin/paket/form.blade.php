@extends('layouts.admin')
@section('title', $paket ? 'Ubah Paket' : 'Tambah Paket')
@section('content')
<h3 class="fw-bold mb-4">{{ $paket ? 'Ubah Paket' : 'Tambah Paket' }}</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $paket ? route('admin.paket.update', $paket) : route('admin.paket.store') }}">
            @csrf
            @if($paket) @method('PUT') @endif
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Paket</label>
                    <input type="text" name="nama_paket" class="form-control" value="{{ old('nama_paket', $paket->nama_paket ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Paket</label>
                    <input type="number" name="harga_paket" class="form-control" value="{{ old('harga_paket', isset($paket) ? (int) $paket->harga_paket : '') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $paket->deskripsi ?? '') }}</textarea>
            </div>

            <h6 class="fw-bold">Komposisi Paket</h6>
            <div id="barisKomposisi">
                @php $komposisi = $paket ? $paket->detail : collect([null]); @endphp
                @foreach($komposisi as $d)
                    <div class="row g-2 mb-2 baris">
                        <div class="col-md-8">
                            <select name="id_varian[]" class="form-select" required>
                                @foreach($varian as $v)
                                    <option value="{{ $v->id_varian }}" @selected($d && $d->id_varian == $v->id_varian)>
                                        {{ $v->produk->nama_produk }} — {{ $v->nama_varian }} ({{ $v->ukuran }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="qty[]" class="form-control" value="{{ $d->qty ?? 1 }}" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger w-100" onclick="if(this.closest('.baris').parentElement.querySelectorAll('.baris').length > 1) this.closest('.baris').remove()">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm mb-3" id="tambahBaris">+ Tambah Varian</button>
            <br>
            <button class="btn btn-primary">Simpan Paket</button>
            <a href="{{ route('admin.paket.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('tambahBaris').addEventListener('click', () => {
        const wadah = document.getElementById('barisKomposisi');
        const baru = wadah.querySelector('.baris').cloneNode(true);
        baru.querySelectorAll('input').forEach(input => input.value = '1');
        baru.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        wadah.appendChild(baru);
    });
</script>
@endpush
@endsection
