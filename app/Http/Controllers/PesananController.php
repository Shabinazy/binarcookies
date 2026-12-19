<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Auth::user()->pesanan()->with('detail')->latest()->get();

        return view('pesanan.index', compact('pesanan'));
    }

    public function detail(Pesanan $pesanan)
    {
        abort_if($pesanan->id_user !== Auth::id(), 403);
        $pesanan->load(['detail.varian.produk', 'detail.paket', 'alamat']);

        return view('pesanan.detail', compact('pesanan'));
    }

    public function bukti(Pesanan $pesanan)
    {
        abort_unless(Auth::user()->isAdmin() || $pesanan->id_user === Auth::id(), 403);
        $path = $pesanan->bukti_bayar;
        $disk = \Illuminate\Support\Facades\Storage::disk('local');
        abort_unless($path && str_starts_with($path, 'bukti/') && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Upload ulang bukti bayar selama masih Menunggu Verifikasi
    public function updateBukti(Request $request, Pesanan $pesanan)
    {
        abort_if($pesanan->id_user !== Auth::id(), 403);
        abort_if($pesanan->status !== 'Menunggu Verifikasi', 422, 'Pesanan sudah diproses.');

        $request->validate(['bukti_bayar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048']);

        $file = $request->file('bukti_bayar');
        $namaFile = $file->store('bukti', 'local');
        abort_unless($namaFile, 503);

        $pesanan->update(['bukti_bayar' => $namaFile]);

        return back()->with('sukses', 'Bukti pembayaran diperbarui.');
    }
}
