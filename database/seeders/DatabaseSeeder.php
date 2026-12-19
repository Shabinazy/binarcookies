<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Kategori;
use App\Models\Paket;
use App\Models\Produk;
use App\Models\ProdukVarian;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin BinarCookies',
            'email' => 'admin@binarcookies.test',
            'password' => Hash::make(env('DEMO_ADMIN_PASSWORD') ?: bin2hex(random_bytes(24))),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Pelanggan Contoh',
            'email' => 'contoh@binarcookies.test',
            'password' => Hash::make(bin2hex(random_bytes(24))),
            'no_hp' => null,
            'role' => 'pelanggan',
        ]);

        $signature = Kategori::create(['nama_kategori' => 'Signature', 'deskripsi' => 'Cookies andalan BinarCookies']);
        $classic = Kategori::create(['nama_kategori' => 'Classic', 'deskripsi' => 'Rasa klasik sepanjang masa']);
        Kategori::create(['nama_kategori' => 'Hampers', 'deskripsi' => 'Paket bingkisan & bundling']);

        $choco = Produk::create([
            'id_kategori' => $signature->id_kategori,
            'nama_produk' => 'Choco Lava Cookies',
            'deskripsi' => 'Cookies cokelat dengan isian lumer.',
        ]);
        $matcha = Produk::create([
            'id_kategori' => $signature->id_kategori,
            'nama_produk' => 'Matcha White Choco',
            'deskripsi' => 'Cookies matcha dengan cokelat putih.',
        ]);
        $butter = Produk::create([
            'id_kategori' => $classic->id_kategori,
            'nama_produk' => 'Butter Classic',
            'deskripsi' => 'Cookies mentega klasik.',
        ]);

        $v1 = ProdukVarian::create(['id_produk' => $choco->id_produk, 'nama_varian' => 'Choco Lava', 'ukuran' => 'Jar 250g', 'hpp' => 32000, 'harga_jual' => 55000]);
        $v2 = ProdukVarian::create(['id_produk' => $choco->id_produk, 'nama_varian' => 'Choco Lava', 'ukuran' => 'Box of 6', 'hpp' => 21000, 'harga_jual' => 38000]);
        $v3 = ProdukVarian::create(['id_produk' => $matcha->id_produk, 'nama_varian' => 'Matcha', 'ukuran' => 'Jar 250g', 'hpp' => 34000, 'harga_jual' => 58000]);
        ProdukVarian::create(['id_produk' => $butter->id_produk, 'nama_varian' => 'Original', 'ukuran' => 'Jar 250g', 'hpp' => 26000, 'harga_jual' => 45000]);

        $paket = Paket::create([
            'nama_paket' => 'Hampers Lebaran',
            'deskripsi' => 'Paket bingkisan isi 2 jar + 1 box.',
            'harga_paket' => 145000,
        ]);
        $paket->detail()->createMany([
            ['id_varian' => $v1->id_varian, 'qty' => 1],
            ['id_varian' => $v3->id_varian, 'qty' => 1],
            ['id_varian' => $v2->id_varian, 'qty' => 1],
        ]);

        Supplier::create(['nama_supplier' => 'Toko Bahan Kue Berkah', 'kontak' => null]);
        Supplier::create(['nama_supplier' => 'Kemasan Jaya', 'kontak' => null]);

        foreach ([
            ['Tepung Terigu', 'gram'],
            ['Mentega', 'gram'],
            ['Cokelat Batang', 'gram'],
            ['Toples Jar 250g', 'pcs'],
            ['Box Kemasan', 'pcs'],
        ] as [$nama, $satuan]) {
            BahanBaku::create(['nama_bahan' => $nama, 'satuan' => $satuan, 'stok' => 0]);
        }
    }
}
