<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel transaksi & pendukung:
// keranjang, pesanan, detail_pesanan, suppliers, bahan_baku,
// barang_masuk, detail_barang_masuk, chat, notifikasi
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id('id_keranjang');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_varian')->nullable()->constrained('produk_varian', 'id_varian')->restrictOnDelete();
            $table->foreignId('id_paket')->nullable()->constrained('paket', 'id_paket')->restrictOnDelete();
            $table->integer('qty')->default(1);
            $table->string('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_alamat')->constrained('alamat_pengiriman', 'id_alamat')->restrictOnDelete();
            $table->dateTime('tanggal_pesan')->useCurrent();
            $table->date('estimasi_kirim')->nullable();
            $table->enum('status', ['Menunggu Verifikasi', 'Sedang Dipanggang', 'Siap Dikirim', 'Selesai', 'Dibatalkan'])
                  ->default('Menunggu Verifikasi');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->string('bukti_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->cascadeOnDelete();
            $table->foreignId('id_varian')->nullable()->constrained('produk_varian', 'id_varian')->restrictOnDelete();
            $table->foreignId('id_paket')->nullable()->constrained('paket', 'id_paket')->restrictOnDelete();
            $table->integer('qty')->default(1);
            // Snapshot harga saat transaksi: laporan laba tidak berubah
            // walaupun harga produk diubah belakangan.
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->decimal('hpp_satuan', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier', 150);
            $table->string('kontak', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('nama_bahan', 150);
            $table->string('satuan', 30)->default('gram');
            $table->decimal('stok', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->id('id_masuk');
            $table->foreignId('id_supplier')->constrained('suppliers', 'id_supplier')->restrictOnDelete();
            $table->date('tanggal_masuk');
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_barang_masuk', function (Blueprint $table) {
            $table->id('id_detail_masuk');
            $table->foreignId('id_masuk')->constrained('barang_masuk', 'id_masuk')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('qty', 12, 2)->default(0);
            $table->decimal('harga_satuan', 12, 2)->default(0);
        });

        Schema::create('chat', function (Blueprint $table) {
            $table->id('id_chat');
            $table->foreignId('id_pengirim')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_penerima')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_produk')->nullable()->constrained('produk', 'id_produk')->nullOnDelete();
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_user')->constrained('users', 'id_user')->restrictOnDelete();
            $table->string('judul', 150);
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('chat');
        Schema::dropIfExists('detail_barang_masuk');
        Schema::dropIfExists('barang_masuk');
        Schema::dropIfExists('bahan_baku');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('detail_pesanan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('keranjang');
    }
};
