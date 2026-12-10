<?php    

namespace App\Models;     

use Illuminate\Database\Eloquent\Factories\HasFactory;     
use Illuminate\Database\Eloquent\Model;   

class Menu extends Model   
{    
    /** @use HasFactory<\Database\Factories\MenuFactory> */
    use HasFactory;     // aktifkan fitur factory

    protected $fillable = [     // kolom tabel menus yang boleh diisi lewat create() / update()
        'catalog_id', 'category_id', 'name', 'slug', 'price', 'description',     // catalog_id & category_id = penghubung ke tabel catalogs dan categories
        'image', 'variants', 'includes', 'is_available',     // variants = JSON varian rasa/harga, is_available = tampil (1) / sembunyi (0)
    ];    



    
    public static function visible(){     // static: Menu::visible() = semua menu yang boleh tampil di website
        $catalogs = Catalog::activeData(); // variabel catalog isinya semua catalog yg active
        $result = []; // buat array untuk isi produknya

        foreach (Menu::all() as $menu) {     // cek satu per satu semua menu di database
            if ($menu->is_available && $catalogs->firstWhere('id', $menu->catalog_id)) { // kl menunya tersedia dan cari lalu memastikan kl katalog itu ada sesuai dgn id yg dicari
                $result[] = $menu; // kl sesuai disimpan ke array
            }     
        }   

        return collect($result); // ubah array ke laravel collection (object)
    }    



    public static function related($menu){    
        $result = [];     // array kosong untuk menampung menu terkait

        foreach (Menu::visible()->where('catalog_id', $menu->catalog_id) as $other) { // ambil menu yg visible di catalog id yg sama 
            if ($other->id != $menu->id && count($result) < 4) { // kl yg di cek beda dgn yg dishow dan cm 4
                $result[] = $other; // masuk ke array
            }     
        }     

        return collect($result);     // ubah array ke collection supaya bisa pakai ->isNotEmpty() di view
    }     



    public function variantList(){     
        if ($this->variants == null) { // kl ga ada variant kosong
            return [];     // kembalikan array kosong
        }     

        return json_decode($this->variants, true);     // kolom variants isinya teks JSON, true = ubah jadi array asosiatif biasa
    }    





    public function priceLabel(){   
        $prices = []; 

        foreach ($this->variantList() as $variant) {    
            if (isset($variant['price'])) {     // kalau varian itu punya harga sendiri
                $prices[] = $variant['price'];     // simpan harganya ke array $prices
            }    
        }     

        if (count(array_unique($prices)) > 1) { // array_unique remove duplicate di setiap produk, >1 supaya beda harga semua
            return 'From Rp ' . number_format(min($prices), 0, ',', '.'); // di format supaya tdk ada angka di blkng koma dan komanya, pake titik
        }    

        return 'Rp ' . number_format($this->price, 0, ',', '.');     // kalau tidak ada varian dengan harga beda, pakai kolom price biasa (format Rp 185.000)
    }    
}    
