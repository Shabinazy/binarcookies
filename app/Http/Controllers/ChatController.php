<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Halaman chat pelanggan <-> admin.
    // Konteks produk bisa dibawa dari tombol "Tanya Penjual": ?produk=<id>
    public function index(Request $request)
    {
        $admin = $this->admin();
        $produk = $request->produk ? Produk::find($request->produk) : null;

        $pesan = $this->percakapan(Auth::user(), $admin);
        $this->tandaiDibaca(Auth::user(), $admin);

        return view('chat.index', compact('pesan', 'admin', 'produk'));
    }

    public function kirim(Request $request)
    {
        $data = $request->validate([
            'pesan' => 'required|string|max:1000',
            'id_produk' => 'nullable|exists:produk,id_produk',
        ]);

        Chat::create([
            'id_pengirim' => Auth::id(),
            'id_penerima' => $this->admin()->id_user,
            'id_produk' => $data['id_produk'] ?? null,
            'pesan' => $data['pesan'],
        ]);

        return back();
    }

    // Endpoint polling: halaman chat mengecek pesan baru tiap beberapa detik
    public function pesanBaru(Request $request)
    {
        $admin = $this->admin();
        $lastId = (int) $request->query('last_id', 0);

        $baru = Chat::with('produk')
            ->where('id_pengirim', $admin->id_user)
            ->where('id_penerima', Auth::id())
            ->where('id_chat', '>', $lastId)
            ->orderBy('id_chat')
            ->get();

        $this->tandaiDibaca(Auth::user(), $admin);

        return response()->json($baru);
    }

    private function admin(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    private function percakapan(User $a, User $b)
    {
        return Chat::with('produk')
            ->where(fn ($q) => $q->where('id_pengirim', $a->id_user)->where('id_penerima', $b->id_user))
            ->orWhere(fn ($q) => $q->where('id_pengirim', $b->id_user)->where('id_penerima', $a->id_user))
            ->orderBy('id_chat')
            ->get();
    }

    private function tandaiDibaca(User $penerima, User $pengirim): void
    {
        Chat::where('id_penerima', $penerima->id_user)
            ->where('id_pengirim', $pengirim->id_user)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
