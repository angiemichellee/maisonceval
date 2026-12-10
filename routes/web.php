<?php     

use App\Http\Controllers\AdminCatalogController; 
use App\Http\Controllers\AdminController;     
use App\Http\Controllers\AdminMenuController;   
use App\Http\Controllers\AuthController;     
use App\Http\Controllers\CatalogController;    
use App\Http\Controllers\HomeController;     
use App\Http\Controllers\MenuController;     
use App\Http\Middleware\AdminOnly;    
use Illuminate\Support\Facades\Route;    


Route::get('/', [HomeController::class, 'index']);   

// One catalog and products
Route::get('/catalog/{catalog:slug}', [CatalogController::class, 'show']);   


// Menu: all products, products of one category, and one product
Route::get('/menu', [MenuController::class, 'index']);     // GET /menu -> semua menu (+ ?search= dan ?page=)
Route::get('/menu/category/{category:slug}', [MenuController::class, 'category']); // nampilin perkategori tart, cake
Route::get('/menu/{menu:slug}', [MenuController::class, 'show']); // per produk


// LOGIN & LOGOUT 
Route::view('/login', 'login')->name('login');    
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');     // POST /logout -> proses logout; cuma bisa kalau sudah login

// ================= ADMIN (harus login sebagai admin) =================
Route::middleware(['auth', AdminOnly::class])->group(function () {     // semua route di dalam grup ini wajib login (auth) DAN role admin (AdminOnly)
    // Dashboard
    Route::get('/admin', [AdminController::class, 'index']);     // GET /admin -> dashboard

    // READ: daftar semua menu
    Route::get('/admin/menus', [AdminMenuController::class, 'index']);     // GET /admin/menus -> tabel semua menu
    // CREATE: form tambah, lalu simpan
    Route::get('/admin/menus/create', [AdminMenuController::class, 'create']);     // GET -> tampilkan form tambah menu
    Route::post('/admin/menus', [AdminMenuController::class, 'store']);     // POST -> simpan menu baru
    // UPDATE: form edit, lalu simpan perubahan
    Route::get('/admin/menus/{menu}/edit', [AdminMenuController::class, 'edit']);     // GET -> form edit menu dengan id tsb
    Route::put('/admin/menus/{menu}', [AdminMenuController::class, 'update']);     // PUT -> simpan perubahan menu
    // DELETE: hapus menu
    Route::delete('/admin/menus/{menu}', [AdminMenuController::class, 'destroy']);     // DELETE -> hapus menu

    // CRUD KATALOG (Everyday Menu, Christmas Collection, ...)
    Route::get('/admin/catalogs', [AdminCatalogController::class, 'index']);     // GET -> tabel semua katalog
    Route::get('/admin/catalogs/create', [AdminCatalogController::class, 'create']);     // GET -> form tambah katalog
    Route::post('/admin/catalogs', [AdminCatalogController::class, 'store']);     // POST -> simpan katalog baru
    Route::get('/admin/catalogs/{catalog}/edit', [AdminCatalogController::class, 'edit']);     // GET -> form edit katalog
    Route::put('/admin/catalogs/{catalog}', [AdminCatalogController::class, 'update']);     // PUT -> simpan perubahan katalog
    Route::delete('/admin/catalogs/{catalog}', [AdminCatalogController::class, 'destroy']);     // DELETE -> hapus katalog
});     // tutup grup admin
