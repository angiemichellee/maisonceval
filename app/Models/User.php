<?php   

namespace App\Models;  


use Database\Factories\UserFactory;    
use Illuminate\Database\Eloquent\Attributes\Fillable;  
use Illuminate\Database\Eloquent\Attributes\Hidden;   
use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Foundation\Auth\User as Authenticatable;    
use Illuminate\Notifications\Notifiable;    

#[Fillable(['name', 'username', 'email', 'password', 'role'])]     // kolom yang boleh diisi; role dipakai untuk cek admin di middleware AdminOnly
#[Hidden(['password', 'remember_token'])]     // kolom yang tidak ikut ditampilkan saat user diubah ke array/JSON (password tetap rahasia)


class User extends Authenticatable    
{    
    use HasFactory, Notifiable;     
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected function casts(): array     // casts: ubah tipe data kolom otomatis
    {    
        return [     // kembalikan daftar cast
            'email_verified_at' => 'datetime',     // kolom tanggal dibaca sebagai object tanggal (Carbon)
            'password' => 'hashed',     // password otomatis di-hash (dienkripsi) waktu disimpan
        ];  
    }     
}   
