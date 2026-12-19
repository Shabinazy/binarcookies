<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangMasuk;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Omzet = total pesanan yang sudah Selesai
        $omzet = (float) Pesanan::where('status', 'Selesai')->sum('total_harga');

        // Laba kotor = selisih harga jual vs HPP dari snapshot detail pesanan Selesai
        $labaKotor = (float) DetailPesanan::whereHas('pesanan', fn ($q) => $q->where('status', 'Selesai'))
            ->get()
            ->sum(fn ($d) => ($d->harga_satuan - $d->hpp_satuan) * $d->qty);

        // Total beban belanja barang masuk
        $totalBarangMasuk = (float) BarangMasuk::sum('total_biaya');

        // Laba bersih riil = omzet pesanan Selesai - total barang masuk
        $labaBersih = $omzet - $totalBarangMasuk;

        $menunggu = Pesanan::where('status', 'Menunggu Verifikasi')->count();
        $totalProduk = Produk::count();
        $pesananTerbaru = Pesanan::with('user')->latest()->take(5)->get();

        // Data grafik penjualan 14 hari terakhir (untuk Chart.js)
        $labels = [];
        $data = [];
        for ($i = 13; $i >= 0; $i--) {
            $hari = Carbon::today()->subDays($i);
            $labels[] = $hari->format('d M');
            $data[] = (float) Pesanan::where('status', 'Selesai')
                ->whereDate('tanggal_pesan', $hari)
                ->sum('total_harga');
        }

        return view('admin.dashboard', compact(
            'omzet', 'labaKotor', 'totalBarangMasuk', 'labaBersih',
            'menunggu', 'totalProduk', 'pesananTerbaru', 'labels', 'data'
        ));
    }
}
