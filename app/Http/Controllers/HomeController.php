<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use App\Models\Catalog;     // pakai model Catalog
use App\Models\Category;     // pakai model Category
use App\Models\Contact;     // pakai model Contact
use App\Models\Menu;     // pakai model Menu

class HomeController extends Controller     // controller untuk halaman home (/)
{     // awal isi class
    // Home page: hero, catalogs, find your favourite, how to order
    public function index() {     // fungsi index, dipanggil dari route "/"
        return view('home', [ // ke page home.blade
            'title' => 'Maison Céval · Pure Taste. Pure Class.', // variable title bawa data 
            'active' => 'home',     // untuk navbar: menu Home yang aktif
            'catalogs' => Catalog::activeData(), // variable catalog mengambil dan menampilkan data dari model
            'categories' => Category::all(),     // semua kategori, untuk bagian "Find your favourite"
            'menus' => Menu::visible(),     // semua menu yang tampil, untuk foto & jumlah item tiap kategori
            'contact' => Contact::current(),     // info kontak, untuk footer & bagian how to order
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi index
}     // akhir class
