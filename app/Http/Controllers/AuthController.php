<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use Illuminate\Http\Request;     // Request = data dari form login
use Illuminate\Support\Facades\Auth;     // Auth = class bawaan Laravel untuk login / logout

class AuthController extends Controller     // controller untuk login dan logout admin
{     // awal isi class
    // POST /login
    public function login(Request $request)     // fungsi login, dipanggil waktu form login di-submit
    {     // awal isi fungsi login
        $credentials = $request->validate([     // validasi isi form login, hasilnya disimpan di $credentials
            'username' => 'required|string',     // username wajib diisi
            'password' => 'required',     // password wajib diisi
        ]);     // tutup aturan validasi

        if (Auth::attempt($credentials)) {     // cek ke tabel users: username + password cocok atau tidak
            $request->session()->regenerate();     // kalau cocok, bikin session id baru (biar aman dari session fixation)
            return redirect()->intended('/admin');     // arahkan ke halaman yang tadi mau dibuka, kalau tidak ada ke /admin
        }     // tutup if

        return back()->withErrors(['username' => 'Username atau password salah.'])     // kalau salah, balik ke form login + pesan error di field username
            ->onlyInput('username');     // isi username tetap diisi lagi di form (password tidak)
    }     // akhir fungsi login

    // POST /logout
    public function logout(Request $request)     // fungsi logout
    {     // awal isi fungsi logout
        Auth::logout();     // keluarkan user yang sedang login
        $request->session()->invalidate();     // hapus semua data session
        $request->session()->regenerateToken();     // bikin token CSRF baru

        return redirect('/login');     // balik ke halaman login
    }     // akhir fungsi logout
}     // akhir class
