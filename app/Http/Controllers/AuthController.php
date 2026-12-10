<?php 

namespace App\Http\Controllers;     

use Illuminate\Http\Request;  
use Illuminate\Support\Facades\Auth;   

class AuthController extends Controller    
{   
    public function login(Request $request)     
    {  
        $credentials = $request->validate([     
            'username' => 'required|string',   
            'password' => 'required',   
        ]);    

        if (Auth::attempt($credentials)) {     // cek ke tabel users: username + password cocok atau tidak
            $request->session()->regenerate();     // kalau cocok, bikin session id baru (biar aman dari session fixation)
            return redirect()->intended('/admin');     // arahkan ke halaman yang tadi mau dibuka, kalau tidak ada ke /admin
        }    

        return back()->withErrors(['username' => 'Username atau password salah.'])     // kalau salah, balik ke form login + pesan error di field username
            ->onlyInput('username');     // isi username tetap diisi lagi di form (password tidak)
    }    





    public function logout(Request $request)    
    {  
        Auth::logout(); 
        $request->session()->invalidate();     // hapus semua data session
        $request->session()->regenerateToken();     // bikin token CSRF baru

        return redirect('/login');    
    }  
}  
