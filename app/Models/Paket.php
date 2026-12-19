<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'paket';
    protected $primaryKey = 'id_paket';

    protected $fillable = ['nama_paket', 'deskripsi', 'harga_paket', 'gambar'];

    protected function casts(): array
    {
        return ['harga_paket' => 'decimal:2'];
    }

    public function detail()
    {
        return $this->hasMany(DetailPaket::class, 'id_paket', 'id_paket');
    }

    // Total HPP paket = jumlah (hpp varian x qty komposisi)
    public function totalHpp(): float
    {
        return (float) $this->detail->sum(fn ($d) => $d->varian->hpp * $d->qty);
    }
}
