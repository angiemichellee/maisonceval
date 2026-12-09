<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use App\Models\Catalog;     // pakai model Catalog
use App\Models\Category;     // pakai model Category
use App\Models\Contact;     // pakai model Contact (untuk footer & tombol order)
use App\Models\Menu;     // pakai model Menu

class CatalogController extends Controller     // controller untuk halaman satu katalog
{     // awal isi class
    // /catalog/christmas

    public function show(Catalog $catalog) { // Laravel cari catalog yang slug-nya sama dengan URL
        // katalog yang disembunyikan (is_active = 0) tidak boleh dibuka
        if ($catalog->is_active == 0) {     // kalau katalog ini disembunyikan
            abort(404);     // tampilkan halaman 404 (tidak ditemukan)
        }     // tutup if

        return view('catalog', [     // buka view resources/views/catalog.blade.php + kirim data
            'title' => $catalog->name . ' · Maison Céval',     // judul tab browser, contoh "Christmas Collection · Maison Céval"
            'active' => 'catalog', // navbar activenya di catalog
            'catalog' => $catalog, // semua detail catalog yg sedang dibuka di kirim ke view
            'menus' => Menu::visible()->where('catalog_id', $catalog->id), // kl misal id katalog yg lg dibuka sama kyk id masing-masing menu
            'catalogs' => Catalog::activeData(),     // semua katalog aktif, untuk bagian "Other catalogs" dan kartu produk
            'categories' => Category::all(),     // semua kategori, untuk mengelompokkan produk per kategori
            'contact' => Contact::current(),     // info kontak, untuk footer & tombol order
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi show
}     // akhir class
