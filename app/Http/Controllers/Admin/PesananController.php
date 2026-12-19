<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Support\EstimasiKirim;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanan = Pesanan::with('user')
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function detail(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'alamat', 'detail.varian.produk', 'detail.paket']);

        return view('admin.pesanan.detail', compact('pesanan'));
    }

    /**
     * Ubah status pesanan. Setiap perubahan:
     * 1. Bila status menjadi "Sedang Dipanggang" (pembayaran terverifikasi),
     *    estimasi kirim dihitung ulang: +2 hari kerja dari hari verifikasi.
     * 2. Pelanggan menerima notifikasi.
     */
    public function ubahStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => 'required|in:Menunggu Verifikasi,Sedang Dipanggang,Siap Dikirim,Selesai,Dibatalkan',
        ]);

        $update = ['status' => $data['status']];

        if ($data['status'] === 'Sedang Dipanggang') {
            $update['estimasi_kirim'] = EstimasiKirim::hitung(now())->toDateString();
        }

        $pesanan->update($update);

        Notifikasi::create([
            'id_user' => $pesanan->id_user,
            'judul' => 'Status pesanan #'.$pesanan->id_pesanan.' berubah',
            'pesan' => 'Pesananmu sekarang berstatus: '.$data['status']
                .($pesanan->estimasi_kirim ? '. Estimasi pengiriman: '.$pesanan->estimasi_kirim->translatedFormat('l, d F Y').'.' : '.'),
        ]);

        return back()->with('sukses', 'Status pesanan diperbarui & notifikasi terkirim ke pelanggan.');
    }
}
