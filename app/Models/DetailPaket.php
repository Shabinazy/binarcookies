<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPaket extends Model
{
    protected $table = 'detail_paket';
    protected $primaryKey = 'id_detail_paket';
    public $timestamps = false;

    protected $fillable = ['id_paket', 'id_varian', 'qty'];

    public function paket()
    {
        return $this->belongsTo(Paket::class, 'id_paket', 'id_paket');
    }

    public function varian()
    {
        return $this->belongsTo(ProdukVarian::class, 'id_varian', 'id_varian');
    }
}
