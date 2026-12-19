<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index()
    {
        return view('admin.bahan.index', ['bahan' => BahanBaku::all()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:150',
            'satuan' => 'required|string|max:30',
        ]);

        BahanBaku::create($request->only('nama_bahan', 'satuan'));

        return back()->with('sukses', 'Bahan ditambahkan.');
    }

    public function update(Request $request, BahanBaku $bahan)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:150',
            'satuan' => 'required|string|max:30',
        ]);

        $bahan->update($request->only('nama_bahan', 'satuan'));

        return back()->with('sukses', 'Bahan diperbarui.');
    }

    public function destroy(BahanBaku $bahan)
    {
        $this->hapusJikaTidakDipakai($bahan, 'Bahan tidak dapat dihapus karena tercatat dalam riwayat barang masuk.');

        return back()->with('sukses', 'Bahan dihapus.');
    }
}
