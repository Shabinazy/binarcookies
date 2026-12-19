<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlamatController extends Controller
{
    public function index()
    {
        $alamat = Auth::user()->alamat()->orderByDesc('is_utama')->get();

        return view('alamat.index', compact('alamat'));
    }

    public function create()
    {
        return view('alamat.form', ['alamat' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $user = Auth::user();

        // Alamat pertama otomatis jadi alamat utama
        $data['is_utama'] = $user->alamat()->count() === 0 || $request->boolean('is_utama');
        if ($data['is_utama']) {
            $user->alamat()->update(['is_utama' => false]);
        }

        $user->alamat()->create($data);

        return redirect()->route('alamat.index')->with('sukses', 'Alamat ditambahkan.');
    }

    public function edit(AlamatPengiriman $alamat)
    {
        $this->pastikanMilik($alamat);

        return view('alamat.form', compact('alamat'));
    }

    public function update(Request $request, AlamatPengiriman $alamat)
    {
        $this->pastikanMilik($alamat);
        $data = $this->validasi($request);
        $data['is_utama'] = $alamat->is_utama || $request->boolean('is_utama');

        if ($data['is_utama']) {
            Auth::user()->alamat()->where('id_alamat', '!=', $alamat->id_alamat)->update(['is_utama' => false]);
        }

        $alamat->update($data);

        return redirect()->route('alamat.index')->with('sukses', 'Alamat diperbarui.');
    }

    public function destroy(AlamatPengiriman $alamat)
    {
        $this->pastikanMilik($alamat);
        $this->hapusJikaTidakDipakai($alamat, 'Alamat tidak dapat dihapus karena tercatat dalam pesanan. Tambahkan alamat baru untuk pengiriman berikutnya.');

        return back()->with('sukses', 'Alamat dihapus.');
    }

    public function setUtama(AlamatPengiriman $alamat)
    {
        $this->pastikanMilik($alamat);
        Auth::user()->alamat()->update(['is_utama' => false]);
        $alamat->update(['is_utama' => true]);

        return back()->with('sukses', 'Alamat utama diganti.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'label' => 'required|string|max:50',
            'nama_penerima' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat_lengkap' => 'required|string',
            'kota' => 'required|string|max:100',
            'kode_pos' => 'nullable|string|max:10',
        ]);
    }

    private function pastikanMilik(AlamatPengiriman $alamat): void
    {
        abort_if($alamat->id_user !== Auth::id(), 403);
    }
}
