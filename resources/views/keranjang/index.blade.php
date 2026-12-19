@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h4 class="fw-bold mb-3">Keranjang Belanja</h4>

@if($items->isEmpty())
    <div class="alert alert-info">Keranjang kosong. <a href="{{ route('home') }}">Lihat katalog</a></div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="cart-table table align-middle mb-0">
                <thead><tr><th>Item</th><th>Harga</th><th style="width:260px">Qty & Catatan</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach($items as $i)
                    <tr>
                        <td>{{ $i->namaItem() }}</td>
                        <td>Rp {{ number_format($i->hargaSatuan(), 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('keranjang.update', $i) }}" class="d-flex gap-1">
                                @csrf @method('PUT')
                                <input type="number" name="qty" value="{{ $i->qty }}" min="1" class="form-control form-control-sm" style="width:65px">
                                <input type="text" name="catatan" value="{{ $i->catatan }}" class="form-control form-control-sm" placeholder="Catatan khusus">
                                <button class="btn btn-sm btn-outline-primary">OK</button>
                            </form>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($i->hargaSatuan() * $i->qty, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('keranjang.hapus', $i) }}" onsubmit="return confirm('Hapus item ini?')">
                                @csrf @method('DELETE')
                                <button aria-label="Hapus item" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total</td>
                        <td class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="text-end mt-3">
        <a href="{{ route('checkout.index') }}" class="btn btn-cokelat btn-lg">Checkout (Pre-Order) &rarr;</a>
    </div>
@endif
@endsection
