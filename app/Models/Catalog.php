<?php     // pembuka file PHP

namespace App\Models;     // alamat (folder) class ini: app/Models

use Illuminate\Database\Eloquent\Factories\HasFactory;     // trait HasFactory: supaya model bisa bikin data dummy lewat factory
use Illuminate\Database\Eloquent\Model;     // Model = class dasar Eloquent, penghubung class ini ke tabel database

class Catalog extends Model     // model Catalog -> otomatis terhubung ke tabel "catalogs"
{     // awal isi class
    /** @use HasFactory<\Database\Factories\CatalogFactory> */
    use HasFactory;     // aktifkan fitur factory di model ini

    protected $fillable = [     // $fillable = daftar kolom yang boleh diisi sekaligus lewat create() / update()
        'name', 'slug', 'tagline', 'description', 'image', 'color', 'is_seasonal', 'is_active',     // kolom-kolom tabel catalogs yang boleh diisi dari form admin
    ];     // tutup array $fillable

    // kayak allData tp panggil yg active aja
    public static function activeData() {     // static = dipanggil langsung Catalog::activeData() tanpa new Catalog
        return Catalog::all()->where('is_active', 1); // semua row dibuat jd collection, lalu kl is_active 1 jd collection
    }     // akhir fungsi activeData

    // menghitung menu
    public function countMenus(){     // bukan static: dipanggil dari satu object katalog, misal $catalog->countMenus()
        return Menu::visible()->where('catalog_id', $this->id)->count(); // cek dulu di catalog id apa, di count buat muculin di card
    }     // akhir fungsi countMenus
}     // akhir class
