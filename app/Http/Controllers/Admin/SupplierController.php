<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        return view('admin.supplier.index', ['suppliers' => Supplier::all()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
        ]);

        Supplier::create($request->only('nama_supplier', 'kontak', 'alamat'));

        return back()->with('sukses', 'Supplier ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
        ]);

        $supplier->update($request->only('nama_supplier', 'kontak', 'alamat'));

        return back()->with('sukses', 'Supplier diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $this->hapusJikaTidakDipakai($supplier, 'Supplier tidak dapat dihapus karena tercatat dalam riwayat barang masuk.');

        return back()->with('sukses', 'Supplier dihapus.');
    }
}
