<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuk = BarangMasuk::with(['supplier', 'detail.bahan'])->latest()->get();

        return view('admin.barang-masuk.index', compact('barangMasuk'));
    }

    public function create()
    {
        return view('admin.barang-masuk.form', [
            'suppliers' => Supplier::all(),
            'bahan' => BahanBaku::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_supplier' => 'required|exists:suppliers,id_supplier',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
            'id_bahan' => 'required|array|min:1',
            'id_bahan.*' => 'exists:bahan_baku,id_bahan',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:0.01|decimal:0,2',
            'harga_satuan' => 'required|array',
            'harga_satuan.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($data) {
            $total = 0;
            foreach ($data['id_bahan'] as $i => $idBahan) {
                $total += $data['qty'][$i] * $data['harga_satuan'][$i];
            }

            $masuk = BarangMasuk::create([
                'id_supplier' => $data['id_supplier'],
                'tanggal_masuk' => $data['tanggal_masuk'],
                'total_biaya' => $total,
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            foreach ($data['id_bahan'] as $i => $idBahan) {
                $masuk->detail()->create([
                    'id_bahan' => $idBahan,
                    'qty' => $data['qty'][$i],
                    'harga_satuan' => $data['harga_satuan'][$i],
                ]);

                // Stok bahan bertambah otomatis
                BahanBaku::where('id_bahan', $idBahan)->increment('stok', $data['qty'][$i]);
            }
        });

        return redirect()->route('admin.barang-masuk.index')->with('sukses', 'Barang masuk dicatat & stok diperbarui.');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        DB::transaction(function () use ($barangMasuk) {
            // Kembalikan stok sebelum faktur dihapus
            foreach ($barangMasuk->detail as $d) {
                BahanBaku::where('id_bahan', $d->id_bahan)->decrement('stok', $d->qty);
            }
            $barangMasuk->delete();
        });

        return back()->with('sukses', 'Data barang masuk dihapus & stok dikembalikan.');
    }
}
