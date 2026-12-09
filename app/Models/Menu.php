<?php     // pembuka file PHP

namespace App\Models;     // alamat (folder) class ini: app/Models

use Illuminate\Database\Eloquent\Factories\HasFactory;     // trait untuk factory (data dummy)
use Illuminate\Database\Eloquent\Model;     // class dasar Eloquent

class Menu extends Model     // model Menu -> tabel "menus" (produk/kue)
{     // awal isi class
    /** @use HasFactory<\Database\Factories\MenuFactory> */
    use HasFactory;     // aktifkan fitur factory

    protected $fillable = [     // kolom tabel menus yang boleh diisi lewat create() / update()
        'catalog_id', 'category_id', 'name', 'slug', 'price', 'description',     // catalog_id & category_id = penghubung ke tabel catalogs dan categories
        'image', 'variants', 'includes', 'is_available',     // variants = JSON varian rasa/harga, is_available = tampil (1) / sembunyi (0)
    ];     // tutup array $fillable



    // yg dimunculin
    public static function visible(){     // static: Menu::visible() = semua menu yang boleh tampil di website
        $catalogs = Catalog::activeData(); // variabel catalog isinya semua catalog yg active
        $result = []; // buat array untuk isi produknya

        foreach (Menu::all() as $menu) {     // cek satu per satu semua menu di database
            if ($menu->is_available && $catalogs->firstWhere('id', $menu->catalog_id)) { // kl menunya tersedia dan cari lalu memastikan kl katalog itu ada sesuai dgn id yg dicari
                $result[] = $menu; // kl sesuai disimpan ke array
            }     // tutup if
        }     // tutup foreach

        return collect($result); // ubah array ke laravel collection (object)
    }     // akhir fungsi visible



    public static function related($menu){     // menu lain dari katalog yang sama (bagian "You may also like"); $menu = menu yang sedang dibuka
        $result = [];     // array kosong untuk menampung menu terkait

        foreach (Menu::visible()->where('catalog_id', $menu->catalog_id) as $other) { // ambil menu yg visible di catalog id yg sama 
            if ($other->id != $menu->id && count($result) < 4) { // kl yg di cek beda dgn yg dishow dan cm 4
                $result[] = $other; // masuk ke array
            }     // tutup if
        }     // tutup foreach

        return collect($result);     // ubah array ke collection supaya bisa pakai ->isNotEmpty() di view
    }     // akhir fungsi related




    public function variantList(){     // ambil daftar varian menu ini dalam bentuk array
        if ($this->variants == null) { // kl ga ada variant kosong
            return [];     // kembalikan array kosong
        }     // tutup if

        return json_decode($this->variants, true);     // kolom variants isinya teks JSON, true = ubah jadi array asosiatif biasa
    }     // akhir fungsi variantList





    public function priceLabel(){     // teks harga yang ditampilkan di kartu produk & halaman detail
        $prices = []; // buat array

        foreach ($this->variantList() as $variant) {     // cek tiap varian
            if (isset($variant['price'])) {     // kalau varian itu punya harga sendiri
                $prices[] = $variant['price'];     // simpan harganya ke array $prices
            }     // tutup if
        }     // tutup foreach

        if (count(array_unique($prices)) > 1) { // array_unique remove duplicate di setiap produk, >1 supaya beda harga semua
            return 'From Rp ' . number_format(min($prices), 0, ',', '.'); // di format supaya tdk ada angka di blkng koma dan komanya, pake titik
        }     // tutup if

        return 'Rp ' . number_format($this->price, 0, ',', '.');     // kalau tidak ada varian dengan harga beda, pakai kolom price biasa (format Rp 185.000)
    }     // akhir fungsi priceLabel
}     // akhir class
