<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukVarian extends Model
{
    protected $table = 'produk_varian';
    protected $primaryKey = 'id_varian';

    protected $fillable = ['id_produk', 'nama_varian', 'ukuran', 'hpp', 'harga_jual'];

    protected function casts(): array
    {
        return [
            'hpp' => 'decimal:2',
            'harga_jual' => 'decimal:2',
        ];
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}
