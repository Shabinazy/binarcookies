<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifikasi = $user->notifikasi()->latest('id_notifikasi')->get();

        // Membuka halaman notifikasi = menandai semua sudah dibaca
        $user->notifikasi()->where('is_read', false)->update(['is_read' => true]);

        return view('notifikasi.index', compact('notifikasi'));
    }
}
