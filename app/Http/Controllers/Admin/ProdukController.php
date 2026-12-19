<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\ProdukVarian;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'varian'])->latest()->get();

        return view('admin.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('admin.produk.form', ['produk' => null, 'kategori' => Kategori::all()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['gambar'] = $this->simpanGambar($request);
        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('sukses', 'Produk ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $produk->load('varian');

        return view('admin.produk.form', ['produk' => $produk, 'kategori' => Kategori::all()]);
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request);
        }
        $lama = $produk->gambar;
        $produk->update($data);
        if (isset($data['gambar'])) {
            $this->bersihkanUnggahan($lama);
        }

        return back()->with('sukses', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->hapusJikaTidakDipakai($produk, 'Produk tidak dapat dihapus karena masih memiliki varian.');

        $this->bersihkanUnggahan($produk->gambar);

        return back()->with('sukses', 'Produk dihapus.');
    }

    // --- Varian (rasa/ukuran/HPP) dikelola dari halaman edit produk ---

    public function varianStore(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_varian' => 'required|string|max:100',
            'ukuran' => 'required|string|max:50',
            'hpp' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $produk->varian()->create($data);

        return back()->with('sukses', 'Varian ditambahkan.');
    }

    public function varianUpdate(Request $request, ProdukVarian $varian)
    {
        $data = $request->validate([
            'nama_varian' => 'required|string|max:100',
            'ukuran' => 'required|string|max:50',
            'hpp' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
        ]);

        $varian->update($data);

        return back()->with('sukses', 'Varian diperbarui.');
    }

    public function varianDestroy(ProdukVarian $varian)
    {
        $this->hapusJikaTidakDipakai($varian, 'Varian tidak dapat dihapus karena masih digunakan dalam paket, keranjang, atau pesanan.');

        return back()->with('sukses', 'Varian dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
        ]);
    }

    private function bersihkanUnggahan(?string $gambar): void
    {
        // Hanya kelola foto baru buatan aplikasi, bukan aset atau unggahan lama.
        if ($gambar && preg_match('~^uploads/produk/bc-[a-zA-Z0-9]{40}\.(png|jpe?g|webp)$~D', $gambar)
            && ! Produk::where('gambar', $gambar)->exists()) {
            \Illuminate\Support\Facades\File::delete(public_path($gambar));
        }
    }

    private function simpanGambar(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $file = $request->file('gambar');
        $request->validate(['gambar' => 'image|mimes:jpg,jpeg,png,webp|max:2048']);
        $nama = 'bc-'. $file->hashName();
        $file->move(public_path('uploads/produk'), $nama);

        return 'uploads/produk/'.$nama;
    }
}
