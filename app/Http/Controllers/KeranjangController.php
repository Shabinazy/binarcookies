<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Auth::user()->keranjang()
            ->with(['varian.produk', 'paket.detail.varian'])
            ->get();

        $total = $items->sum(fn ($i) => $i->hargaSatuan() * $i->qty);

        return view('keranjang.index', compact('items', 'total'));
    }

    // Tambah varian ATAU paket ke keranjang
    public function tambah(Request $request)
    {
        $data = $request->validate([
            'id_varian' => 'nullable|exists:produk_varian,id_varian',
            'id_paket' => 'nullable|exists:paket,id_paket',
            'qty' => 'required|integer|min:1|max:99',
            'catatan' => 'nullable|string|max:255',
        ]);

        abort_if(empty($data['id_varian']) && empty($data['id_paket']), 422, 'Pilih varian atau paket.');

        $user = Auth::user();
        $item = $user->keranjang()
            ->when($data['id_varian'] ?? null, fn ($q) => $q->where('id_varian', $data['id_varian']))
            ->when($data['id_paket'] ?? null, fn ($q) => $q->where('id_paket', $data['id_paket']))
            ->first();

        if ($item) {
            $item->increment('qty', $data['qty']);
        } else {
            $user->keranjang()->create([
                'id_varian' => $data['id_varian'] ?? null,
                'id_paket' => $data['id_paket'] ?? null,
                'qty' => $data['qty'],
                'catatan' => $data['catatan'] ?? null,
            ]);
        }

        return redirect()->route('keranjang.index')->with('sukses', 'Masuk keranjang!');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        $this->pastikanMilik($keranjang);

        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:99',
            'catatan' => 'nullable|string|max:255',
        ]);

        $keranjang->update($data);

        return back()->with('sukses', 'Keranjang diperbarui.');
    }

    public function hapus(Keranjang $keranjang)
    {
        $this->pastikanMilik($keranjang);
        $keranjang->delete();

        return back()->with('sukses', 'Item dihapus dari keranjang.');
    }

    private function pastikanMilik(Keranjang $keranjang): void
    {
        abort_if($keranjang->id_user !== Auth::id(), 403);
    }
}
