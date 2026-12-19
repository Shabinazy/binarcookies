<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\ProdukVarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function index()
    {
        $paket = Paket::with('detail.varian.produk')->get();

        return view('admin.paket.index', compact('paket'));
    }

    public function create()
    {
        return view('admin.paket.form', ['paket' => null, 'varian' => ProdukVarian::with('produk')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($request, $data) {
            $paket = Paket::create($data);
            $this->simpanKomposisi($paket, $request);
        });

        return redirect()->route('admin.paket.index')->with('sukses', 'Paket ditambahkan.');
    }

    public function edit(Paket $paket)
    {
        $paket->load('detail');

        return view('admin.paket.form', ['paket' => $paket, 'varian' => ProdukVarian::with('produk')->get()]);
    }

    public function update(Request $request, Paket $paket)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($request, $paket, $data) {
            $paket->update($data);
            $paket->detail()->delete();
            $this->simpanKomposisi($paket, $request);
        });

        return back()->with('sukses', 'Paket diperbarui.');
    }

    public function destroy(Paket $paket)
    {
        $this->hapusJikaTidakDipakai($paket, 'Paket tidak dapat dihapus karena masih digunakan dalam keranjang atau pesanan.');

        return back()->with('sukses', 'Paket dihapus.');
    }

    private function validasi(Request $request): array
    {
        $request->validate([
            'id_varian' => 'required|array|min:1',
            'id_varian.*' => 'exists:produk_varian,id_varian',
            'qty' => 'required|array',
            'qty.*' => 'integer|min:1',
        ]);

        return $request->validate([
            'nama_paket' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'harga_paket' => 'required|numeric|min:0',
        ]);
    }

    private function simpanKomposisi(Paket $paket, Request $request): void
    {
        foreach ($request->id_varian as $i => $idVarian) {
            $paket->detail()->create([
                'id_varian' => $idVarian,
                'qty' => $request->qty[$i] ?? 1,
            ]);
        }
    }
}
