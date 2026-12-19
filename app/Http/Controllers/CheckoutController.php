<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\EstimasiKirim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $items = $user->keranjang()->with(['varian.produk', 'paket.detail.varian'])->get();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index')->with('sukses', 'Keranjang masih kosong.');
        }

        if ($user->alamat()->count() === 0) {
            return redirect()->route('alamat.create')->with('sukses', 'Tambahkan alamat pengiriman dulu ya.');
        }

        $total = $items->sum(fn ($i) => $i->hargaSatuan() * $i->qty);
        $alamat = $user->alamat()->orderByDesc('is_utama')->get();
        $estimasi = EstimasiKirim::hitung(now())->translatedFormat('l, d F Y');

        return view('checkout.index', compact('items', 'total', 'alamat', 'estimasi'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'id_alamat' => 'required|exists:alamat_pengiriman,id_alamat',
            'catatan' => 'nullable|string',
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', // wajib upload bukti transfer
        ]);

        abort_if($user->alamat()->where('id_alamat', $data['id_alamat'])->doesntExist(), 403);

        $items = $user->keranjang()->with(['varian.produk', 'paket.detail.varian'])->get();
        abort_if($items->isEmpty(), 422, 'Keranjang kosong.');

        // Bukti hanya bisa dibaca melalui rute yang memeriksa hak akses.
        $file = $request->file('bukti_bayar');
        $namaFile = $file->store('bukti', 'local');
        abort_unless($namaFile, 503);

        $pesanan = DB::transaction(function () use ($user, $items, $data, $namaFile) {
            $total = $items->sum(fn ($i) => $i->hargaSatuan() * $i->qty);

            $pesanan = Pesanan::create([
                'id_user' => $user->id_user,
                'id_alamat' => $data['id_alamat'],
                'tanggal_pesan' => now(),
                // Estimasi awal dari tanggal pesan; dihitung ulang
                // oleh admin saat pembayaran diverifikasi.
                'estimasi_kirim' => EstimasiKirim::hitung(now())->toDateString(),
                'status' => 'Menunggu Verifikasi',
                'total_harga' => $total,
                'bukti_bayar' => $namaFile,
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($items as $item) {
                $pesanan->detail()->create([
                    'id_varian' => $item->id_varian,
                    'id_paket' => $item->id_paket,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->hargaSatuan(),
                    'hpp_satuan' => $item->hppSatuan(),
                    'subtotal' => $item->hargaSatuan() * $item->qty,
                ]);
            }

            $user->keranjang()->delete();

            return $pesanan;
        });

        return redirect()->route('pesanan.detail', $pesanan)
            ->with('sukses', 'Pesanan dibuat! Admin akan memverifikasi pembayaranmu.');
    }
}
