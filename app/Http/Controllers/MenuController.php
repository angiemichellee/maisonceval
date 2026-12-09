<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use App\Models\Catalog;     // pakai model Catalog
use App\Models\Category;     // pakai model Category
use App\Models\Contact;     // pakai model Contact
use App\Models\Menu;     // pakai model Menu
use Illuminate\Http\Request;     // Request = data dari URL, misal ?search=


class MenuController extends Controller {     // controller untuk halaman menu (semua menu, per kategori, satu menu)
    // SEMUA MENU (+ pencarian)  /menu?search=matcha
    public function index(Request $request) {     // fungsi index, dipanggil dari route /menu
        $search = $request->query('search', ''); // kata yang diketik di kotak cari
        $catalogIds = Catalog::activeData()->pluck('id'); // id semua katalog yang aktif

        return view('menu', [     // buka view resources/views/menu.blade.php + kirim data
            'title' => 'Menu · Maison Céval',     // judul tab browser
            'active' => 'menu',     // untuk navbar: menu Menu yang aktif
            'selected' => null,     // null = tidak ada kategori yang dipilih, tombol filter "All" yang aktif
            'search' => $search,     // kirim kata pencarian ke view supaya kotak cari tetap terisi
            'menus' => Menu::where('is_available', 1)     // ambil menu yang tersedia (is_available = 1)
                ->whereIn('catalog_id', $catalogIds)     // dan katalognya aktif
                ->where('name', 'like', '%' . $search . '%')     // dan namanya mengandung kata yang dicari
                ->orderBy('catalog_id')     // urutkan per katalog dulu
                ->orderBy('id')     // lalu per id
                ->paginate(8) // 8 produk per halaman
                ->withQueryString(), // ?search=... tetap ikut saat pindah halaman
            'catalogs' => Catalog::activeData(),     // semua katalog aktif, untuk judul grup di halaman menu
            'categories' => Category::all(),     // semua kategori, untuk tombol filter
            'contact' => Contact::current(),     // info kontak, untuk footer & tombol order
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi index




    // MENU PER KATEGORI /menu/category/tarts
    public function category(Category $category) { // Laravel cari category yang slug-nya sama dengan URL
        $catalogIds = Catalog::activeData()->pluck('id');     // id semua katalog yang aktif

        return view('menu', [     // pakai view yang sama dengan index (menu.blade.php)
            'title' => $category->name . ' · Menu · Maison Céval',     // judul tab browser, contoh "Tarts · Menu · Maison Céval"
            'active' => 'menu',     // untuk navbar: menu Menu yang aktif
            'selected' => $category,     // kategori yang dipilih, supaya tombol filternya aktif + judul halaman berubah
            'search' => '',     // tidak ada pencarian di halaman kategori
            'menus' => Menu::where('is_available', 1)     // ambil menu yang tersedia
                ->whereIn('catalog_id', $catalogIds)     // dan katalognya aktif
                ->where('category_id', $category->id)     // dan kategorinya sama dengan kategori di URL
                ->orderBy('catalog_id')     // urutkan per katalog dulu
                ->orderBy('id')     // lalu per id
                ->paginate(8),     // 8 produk per halaman
            'catalogs' => Catalog::activeData(),     // semua katalog aktif
            'categories' => Category::all(),     // semua kategori, untuk tombol filter
            'contact' => Contact::current(),     // info kontak
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi category




    // SATU MENU /menu/lemon-pie-tart
    public function show(Menu $menu) { // Laravel cari menu yang slug-nya sama dengan URL
        // produk yang disembunyikan / katalognya tidak aktif tidak boleh dibuka
        if (Menu::visible()->firstWhere('id', $menu->id) == null) {     // kalau menu ini tidak ada di daftar menu yang tampil
            abort(404);     // tampilkan halaman 404
        }     // tutup if

        return view('showmenu', [     // buka view resources/views/showmenu.blade.php + kirim data
            'title' => $menu->name . ' · Maison Céval',     // judul tab browser, contoh "Lemon Pie Tart · Maison Céval"
            'active' => 'menu',     // untuk navbar: menu Menu yang aktif
            'menu' => $menu,     // data menu yang sedang dibuka
            'catalog' => Catalog::all()->firstWhere('id', $menu->catalog_id),     // katalog milik menu ini (untuk warna, nama katalog, tombol back)
            'category' => Category::all()->firstWhere('id', $menu->category_id),     // kategori milik menu ini (untuk teks kecil di atas nama)
            'related' => Menu::related($menu), // yg you may also like
            'catalogs' => Catalog::activeData(),     // semua katalog aktif, dipakai kartu produk
            'categories' => Category::all(),     // semua kategori, dipakai kartu produk
            'contact' => Contact::current(),     // info kontak, untuk tombol order
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi show
}     // akhir class
