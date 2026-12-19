<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Aturan bisnis pre-order BinarCookies:
 * estimasi pengiriman = maksimal 2 HARI KERJA (Senin–Jumat)
 * dihitung dari tanggal pembayaran diverifikasi.
 * Sabtu/Minggu dilewati (hari libur operasional toko).
 */
class EstimasiKirim
{
    public static function hitung($dariTanggal, int $hariKerja = 2): Carbon
    {
        $tgl = Carbon::parse($dariTanggal)->startOfDay();
        $dihitung = 0;

        while ($dihitung < $hariKerja) {
            $tgl->addDay();
            if ($tgl->isWeekday()) {
                $dihitung++;
            }
        }

        return $tgl;
    }
}
