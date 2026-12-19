<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminChatController extends Controller
{
    // Daftar pelanggan yang pernah chat, dengan jumlah pesan belum dibaca
    public function index()
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->where(function ($q) {
                $q->whereHas('chatDikirim')->orWhereHas('chatDiterima');
            })
            ->get()
            ->map(function ($u) {
                $u->belum_dibaca = Chat::where('id_pengirim', $u->id_user)
                    ->where('id_penerima', Auth::id())
                    ->where('is_read', false)
                    ->count();

                return $u;
            });

        return view('admin.chat.index', compact('pelanggan'));
    }

    public function show(User $user)
    {
        $pesan = $this->percakapan($user);
        $this->tandaiDibaca($user);

        return view('admin.chat.show', compact('pesan', 'user'));
    }

    public function kirim(Request $request, User $user)
    {
        $data = $request->validate(['pesan' => 'required|string|max:1000']);

        Chat::create([
            'id_pengirim' => Auth::id(),
            'id_penerima' => $user->id_user,
            'pesan' => $data['pesan'],
        ]);

        return back();
    }

    public function pesanBaru(Request $request, User $user)
    {
        $baru = Chat::with('produk')
            ->where('id_pengirim', $user->id_user)
            ->where('id_penerima', Auth::id())
            ->where('id_chat', '>', (int) $request->query('last_id', 0))
            ->orderBy('id_chat')
            ->get();

        $this->tandaiDibaca($user);

        return response()->json($baru);
    }

    private function percakapan(User $pelanggan)
    {
        return Chat::with('produk')
            ->where(fn ($q) => $q->where('id_pengirim', $pelanggan->id_user)->where('id_penerima', Auth::id()))
            ->orWhere(fn ($q) => $q->where('id_pengirim', Auth::id())->where('id_penerima', $pelanggan->id_user))
            ->orderBy('id_chat')
            ->get();
    }

    private function tandaiDibaca(User $pengirim): void
    {
        Chat::where('id_pengirim', $pengirim->id_user)
            ->where('id_penerima', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
