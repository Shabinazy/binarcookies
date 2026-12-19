<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel pengguna: users + alamat_pengiriman
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('nama', 100);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->rememberToken();
            $table->string('no_hp', 20)->nullable();
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan');
            $table->enum('status', ['aktif', 'deleted'])->default('aktif');
            $table->softDeletes(); // kolom deleted_at untuk soft delete
            $table->timestamps();
        });

        Schema::create('alamat_pengiriman', function (Blueprint $table) {
            $table->id('id_alamat');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->string('label', 50)->default('Rumah');
            $table->string('nama_penerima', 100);
            $table->string('no_hp', 20);
            $table->text('alamat_lengkap');
            $table->string('kota', 100);
            $table->string('kode_pos', 10)->nullable();
            $table->boolean('is_utama')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat_pengiriman');
        Schema::dropIfExists('users');
    }
};
