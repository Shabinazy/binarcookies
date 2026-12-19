<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    protected $table = 'keranjang';
    protected $primaryKey = 'id_keranjang';

    protected $fillable = ['id_user', 'id_varian', 'id_paket', 'qty', 'catatan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function varian()
    {
        return $this->belongsTo(ProdukVarian::class, 'id_varian', 'id_varian');
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    // Harga satuan item ini (varian atau paket)
    public function hargaSatuan(): float
    {
        return (float) ($this->id_varian ? $this->varian->harga_jual : $this->paket->harga_paket);
    }

    public function hppSatuan(): float
    {
        return (float) ($this->id_varian ? $this->varian->hpp : $this->paket->totalHpp());
    }

    public function namaItem(): string
    {
        if ($this->id_varian) {
            return $this->varian->produk->nama_produk.' — '.$this->varian->nama_varian.' ('.$this->varian->ukuran.')';
        }

        return 'Paket: '.$this->paket->nama_paket;
    }
}
