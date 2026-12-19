<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Paket;
use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Katalog produk (bisa difilter kategori & kata kunci)
    public function index(Request $request)
    {
        $produk = Produk::with(['kategori', 'varian'])
            ->when($request->kategori, fn ($q) => $q->where('id_kategori', $request->kategori))
            ->when($request->q, fn ($q) => $q->where('nama_produk', 'like', '%'.$request->q.'%'))
            ->latest()
            ->get();

        $paket = Paket::with('detail.varian.produk')->get();
        $kategori = Kategori::all();

        return view('katalog.index', compact('produk', 'paket', 'kategori'));
    }

    public function detail(Produk $produk)
    {
        $produk->load(['kategori', 'varian']);

        return view('katalog.detail', compact('produk'));
    }
}
