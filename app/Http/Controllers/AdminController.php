<?php  

namespace App\Http\Controllers;     

use App\Models\Catalog;     
use App\Models\Category;    
use App\Models\Menu;     

class AdminController extends Controller     
{    
    
    public function index()     // fungsi index, tampilkan halaman dashboard
    {    
        return view('admin.dashboard', [    
            'title' => 'Dashboard · Admin',     // judul tab browser
            'totalMenus' => Menu::all()->count(),     // jumlah semua menu di database
            'shownMenus' => Menu::visible()->count(),     // jumlah menu yang tampil di website (tersedia + katalognya aktif)
            'catalogs' => Catalog::all(),     // semua katalog, untuk tabel katalog di dashboard
            'categories' => Category::all(),     // semua kategori, untuk angka ringkasan
        ]);     
    }   
}    
