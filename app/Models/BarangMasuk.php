<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';
    protected $primaryKey = 'id_masuk';

    protected $fillable = ['id_supplier', 'tanggal_masuk', 'total_biaya', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'total_biaya' => 'decimal:2',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function detail()
    {
        return $this->hasMany(DetailBarangMasuk::class, 'id_masuk', 'id_masuk');
    }
}
