<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_user',
        'id_alamat',
        'tanggal_pesan',
        'estimasi_kirim',
        'status',
        'total_harga',
        'bukti_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'datetime',
            'estimasi_kirim' => 'date',
            'total_harga' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function alamat()
    {
        return $this->belongsTo(AlamatPengiriman::class, 'id_alamat', 'id_alamat');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    // Laba kotor pesanan ini dari snapshot detail
    public function labaKotor(): float
    {
        return (float) $this->detail->sum(fn ($d) => ($d->harga_satuan - $d->hpp_satuan) * $d->qty);
    }
}
