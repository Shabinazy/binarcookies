<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DeleteInUseTest extends TestCase
{
    use RefreshDatabase;

    public function test_referenced_records_are_kept_and_show_an_explanation(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $customer = User::where('role', 'pelanggan')->firstOrFail();

        DB::table('alamat_pengiriman')->insert([
            'id_user' => $customer->id_user,
            'nama_penerima' => 'Uji',
            'no_hp' => '0800000000',
            'alamat_lengkap' => 'Jl. Melati',
            'kota' => 'Banjarmasin',
        ]);
        DB::table('pesanan')->insert(['id_user' => $customer->id_user, 'id_alamat' => 1]);
        DB::table('detail_pesanan')->insert(['id_pesanan' => 1, 'id_paket' => 1, 'qty' => 1]);
        DB::table('barang_masuk')->insert(['id_supplier' => 1, 'tanggal_masuk' => today()]);
        DB::table('detail_barang_masuk')->insert(['id_masuk' => 1, 'id_bahan' => 1, 'qty' => 1, 'harga_satuan' => 100]);

        foreach ([
            ['/alamat/1', 'alamat_pengiriman', 'id_alamat'],
            ['/admin/kategori/1', 'kategori', 'id_kategori'],
            ['/admin/produk/1', 'produk', 'id_produk'],
            ['/admin/varian/1', 'produk_varian', 'id_varian'],
            ['/admin/paket/1', 'paket', 'id_paket'],
            ['/admin/bahan/1', 'bahan_baku', 'id_bahan'],
            ['/admin/supplier/1', 'suppliers', 'id_supplier'],
        ] as [$url, $table, $key]) {
            $this->actingAs($table === 'alamat_pengiriman' ? $customer : $admin);
            $this->from('/')->delete($url)->assertRedirect('/')->assertSessionHasErrors('hapus');
            $this->deleteJson($url)->assertUnprocessable()->assertJsonValidationErrors('hapus');
            $this->assertDatabaseHas($table, [$key => 1]);
        }
        $this->assertDatabaseCount('detail_paket', 3);
    }

    public function test_unused_category_can_still_be_deleted(): void
    {
        $this->seed();
        $this->actingAs(User::where('role', 'admin')->firstOrFail())
            ->delete('/admin/kategori/3')->assertRedirect()->assertSessionHas('sukses');
        $this->assertDatabaseMissing('kategori', ['id_kategori' => 3]);
    }
}
