<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // POST /login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin');
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])
            ->onlyInput('username');
    }

    // POST /logout
    public function logout(Request $request)
    {
        Auth::logout(); // keluarkan user
        $request->session()->invalidate(); //hapus session
        $request->session()->regenerateToken(); // regenerate token csrf baru

        return redirect('/login'); 
    }
}
