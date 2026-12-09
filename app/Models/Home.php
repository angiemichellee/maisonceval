<?php     // pembuka file PHP

namespace App\Models;     // alamat (folder) class ini: app/Models

use Illuminate\Database\Eloquent\Factories\HasFactory;     // trait untuk factory (data dummy)
use Illuminate\Database\Eloquent\Model;     // class dasar Eloquent

class Home extends Model     // model Home -> tabel "homes" (belum dipakai di controller, halaman home masih ambil data dari model lain)
{     // awal isi class
    /** @use HasFactory<\Database\Factories\HomeFactory> */
    use HasFactory;     // aktifkan fitur factory
}     // akhir class
