<?php     // pembuka file PHP

namespace App\Models;     // alamat (folder) class ini: app/Models

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;     // factory untuk bikin user dummy
use Illuminate\Database\Eloquent\Attributes\Fillable;     // attribute #[Fillable]: cara baru menulis $fillable
use Illuminate\Database\Eloquent\Attributes\Hidden;     // attribute #[Hidden]: cara baru menulis $hidden
use Illuminate\Database\Eloquent\Factories\HasFactory;     // trait untuk factory
use Illuminate\Foundation\Auth\User as Authenticatable;     // Authenticatable = model User yang bisa dipakai untuk login (Auth)
use Illuminate\Notifications\Notifiable;     // trait untuk kirim notifikasi (email, dll)

#[Fillable(['name', 'username', 'email', 'password', 'role'])]     // kolom yang boleh diisi; role dipakai untuk cek admin di middleware AdminOnly
#[Hidden(['password', 'remember_token'])]     // kolom yang tidak ikut ditampilkan saat user diubah ke array/JSON (password tetap rahasia)
class User extends Authenticatable     // model User -> tabel "users"
{     // awal isi class
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;     // aktifkan factory dan notifikasi

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array     // casts: ubah tipe data kolom otomatis
    {     // awal isi fungsi casts
        return [     // kembalikan daftar cast
            'email_verified_at' => 'datetime',     // kolom tanggal dibaca sebagai object tanggal (Carbon)
            'password' => 'hashed',     // password otomatis di-hash (dienkripsi) waktu disimpan
        ];     // tutup array
    }     // akhir fungsi casts
}     // akhir class
