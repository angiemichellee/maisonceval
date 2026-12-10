<?php  

namespace App\Http\Controllers;    
use App\Models\Catalog;     
use App\Models\Category;     
use App\Models\Contact;    
use App\Models\Menu;     

class CatalogController extends Controller     
{    

    public function show(Catalog $catalog) { // Laravel cari catalog yang slug-nya sama dengan URL
       
        if ($catalog->is_active == 0) {     // kalau katalog ini disembunyikan
            abort(404);     // tampilkan halaman 404 (tidak ditemukan)
        }   

        return view('catalog', [    
            'title' => $catalog->name . ' · Maison Céval',     // judul tab browser, contoh "Christmas Collection · Maison Céval"
            'active' => 'catalog', // navbar activenya di catalog
            'catalog' => $catalog, // semua detail catalog yg sedang dibuka di kirim ke view
            'menus' => Menu::visible()->where('catalog_id', $catalog->id), // kl misal id katalog yg lg dibuka sama kyk id masing-masing menu
            'catalogs' => Catalog::activeData(),     // semua katalog aktif, untuk bagian "Other catalogs" dan kartu produk
            'categories' => Category::all(),     // semua kategori, untuk mengelompokkan produk per kategori
            'contact' => Contact::current(),     // info kontak, untuk footer & tombol order
        ]);    
    }    
}    
