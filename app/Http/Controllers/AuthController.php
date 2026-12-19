<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Akun yang sudah di-soft delete otomatis tidak bisa login,
        // karena query User menyingkirkan data terhapus (SoftDeletes).
        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => $data['password'], // otomatis di-hash oleh cast model
            'role' => 'pelanggan',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('sukses', 'Selamat datang di BinarCookies!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function profil()
    {
        return view('auth.profil', ['user' => Auth::user()]);
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
        ]);

        Auth::user()->update($data);

        return back()->with('sukses', 'Profil diperbarui.');
    }

    /**
     * Soft delete akun: data tidak dihapus fisik, hanya ditandai
     * deleted (status + deleted_at) supaya riwayat transaksi aman.
     */
    public function hapusAkun(Request $request)
    {
        $request->validate(['password' => 'required']);

        $user = Auth::user();

        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password konfirmasi salah.']);
        }

        $user->update(['status' => 'deleted']);
        $user->delete(); // SoftDeletes: mengisi deleted_at

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('sukses', 'Akun berhasil dinonaktifkan.');
    }
}
