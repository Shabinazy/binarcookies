@extends('layouts.admin')
@section('title', 'Catat Barang Masuk')
@section('content')
<h3 class="fw-bold mb-4">Catat Barang Masuk</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.barang-masuk.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Supplier</label>
                    <select name="id_supplier" class="form-select" required>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id_supplier }}">{{ $s->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: belanja mingguan">
                </div>
            </div>

            <h6 class="fw-bold">Rincian Bahan</h6>
            <div id="barisBahan">
                <div class="row g-2 mb-2 baris">
                    <div class="col-md-5">
                        <select name="id_bahan[]" class="form-select" required>
                            @foreach($bahan as $b)
                                <option value="{{ $b->id_bahan }}">{{ $b->nama_bahan }} ({{ $b->satuan }}) — stok: {{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" min="0.01" step="0.01" name="qty[]" class="form-control" placeholder="Qty" required></div>
                    <div class="col-md-3"><input type="number" min="0" name="harga_satuan[]" class="form-control" placeholder="Harga satuan (Rp)" required></div>
                    <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" onclick="if(this.closest('.baris').parentElement.querySelectorAll('.baris').length > 1) this.closest('.baris').remove()">Hapus</button></div>
                </div>
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm mb-3" id="tambahBaris">+ Tambah Bahan</button>
            <br>
            <button class="btn btn-primary">Simpan (stok bertambah otomatis)</button>
            <a href="{{ route('admin.barang-masuk.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('tambahBaris').addEventListener('click', () => {
        const wadah = document.getElementById('barisBahan');
        const baru = wadah.querySelector('.baris').cloneNode(true);
        baru.querySelectorAll('input').forEach(input => input.value = '');
        baru.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        wadah.appendChild(baru);
    });
</script>
@endpush
@endsection
