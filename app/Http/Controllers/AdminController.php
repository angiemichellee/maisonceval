<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use App\Models\Catalog;     // pakai model Catalog
use App\Models\Category;     // pakai model Category
use App\Models\Menu;     // pakai model Menu

class AdminController extends Controller     // controller untuk dashboard admin
{     // awal isi class
    // Dashboard admin  ->  GET /admin
    public function index()     // fungsi index, tampilkan halaman dashboard
    {     // awal isi fungsi index
        return view('admin.dashboard', [     // buka view resources/views/admin/dashboard.blade.php + kirim data
            'title' => 'Dashboard · Admin',     // judul tab browser
            'totalMenus' => Menu::all()->count(),     // jumlah semua menu di database
            'shownMenus' => Menu::visible()->count(),     // jumlah menu yang tampil di website (tersedia + katalognya aktif)
            'catalogs' => Catalog::all(),     // semua katalog, untuk tabel katalog di dashboard
            'categories' => Category::all(),     // semua kategori, untuk angka ringkasan
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi index
}     // akhir class
