<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel katalog: kategori, produk, produk_varian, paket, detail_paket
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_kategori')->constrained('kategori', 'id_kategori')->restrictOnDelete();
            $table->string('nama_produk', 150);
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('produk_varian', function (Blueprint $table) {
            $table->id('id_varian');
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->restrictOnDelete();
            $table->string('nama_varian', 100);
            $table->string('ukuran', 50); // contoh: Jar 250g, Box of 6
            $table->decimal('hpp', 12, 2)->default(0);        // Harga Pokok Penjualan
            $table->decimal('harga_jual', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('paket', function (Blueprint $table) {
            $table->id('id_paket');
            $table->string('nama_paket', 150);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_paket', 12, 2)->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_paket', function (Blueprint $table) {
            $table->id('id_detail_paket');
            $table->foreignId('id_paket')->constrained('paket', 'id_paket')->cascadeOnDelete();
            $table->foreignId('id_varian')->constrained('produk_varian', 'id_varian')->restrictOnDelete();
            $table->integer('qty')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_paket');
        Schema::dropIfExists('paket');
        Schema::dropIfExists('produk_varian');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
    }
};
