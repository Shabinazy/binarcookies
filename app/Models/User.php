<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function alamat()
    {
        return $this->hasMany(AlamatPengiriman::class, 'id_user', 'id_user');
    }

    public function alamatUtama()
    {
        return $this->hasOne(AlamatPengiriman::class, 'id_user', 'id_user')->where('is_utama', true);
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_user', 'id_user');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_user', 'id_user');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_user', 'id_user');
    }

    public function chatDikirim()
    {
        return $this->hasMany(Chat::class, 'id_pengirim', 'id_user');
    }

    public function chatDiterima()
    {
        return $this->hasMany(Chat::class, 'id_penerima', 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
