<?php     // pembuka file PHP

use App\Http\Controllers\AdminCatalogController;     // import controller CRUD katalog admin
use App\Http\Controllers\AdminController;     // import controller dashboard admin
use App\Http\Controllers\AdminMenuController;     // import controller CRUD menu admin
use App\Http\Controllers\AuthController;     // import controller login/logout
use App\Http\Controllers\CatalogController;     // import controller halaman katalog
use App\Http\Controllers\HomeController;     // import controller halaman home
use App\Http\Controllers\MenuController;     // import controller halaman menu
use App\Http\Middleware\AdminOnly;     // import middleware cek admin
use Illuminate\Support\Facades\Route;     // Route = class untuk mendaftarkan alamat (URL)

// Home page
// kalo alamat "/" ke homecontroller dan panggil function index
Route::get('/', [HomeController::class, 'index']);     // GET / -> HomeController@index

// One catalog and products
// alamat "/catalog/{kayak id tapi dalam huruf}" ke catalog controller panggil function show
Route::get('/catalog/{catalog:slug}', [CatalogController::class, 'show']);     // {catalog:slug} = Laravel cari katalog berdasarkan kolom slug, bukan id

// Menu: all products, products of one category, and one product
Route::get('/menu', [MenuController::class, 'index']);     // GET /menu -> semua menu (+ ?search= dan ?page=)
Route::get('/menu/category/{category:slug}', [MenuController::class, 'category']); // nampilin perkategori tart, cake
Route::get('/menu/{menu:slug}', [MenuController::class, 'show']); // per produk


// ================= LOGIN & LOGOUT =================
Route::view('/login', 'login')->name('login');     // GET /login langsung tampilkan view login.blade.php; diberi nama 'login' supaya middleware auth tahu harus redirect ke sini
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');     // POST /login -> proses login; throttle:5,1 = maksimal 5 percobaan per 1 menit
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
