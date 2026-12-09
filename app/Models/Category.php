<?php     // pembuka file PHP

namespace App\Models;     // alamat (folder) class ini: app/Models

use Illuminate\Database\Eloquent\Factories\HasFactory;     // trait untuk factory (data dummy)
use Illuminate\Database\Eloquent\Model;     // class dasar Eloquent

class Category extends Model     // model Category -> otomatis terhubung ke tabel "categories"
{     // awal isi class
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;     // aktifkan fitur factory

    protected $fillable = ['name', 'slug', 'description'];  //supaya bisa create
}     // akhir class
