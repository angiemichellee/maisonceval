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

// Home page
// kalo alamat "/" ke homecontroller dan panggil function index
Route::get('/', [HomeController::class, 'index']);

// One catalog and products
// alamat "/catalog/{kayak id tapi dalam huruf}" ke catalog controller panggil function show
Route::get('/catalog/{catalog:slug}', [CatalogController::class, 'show']);

// Menu: all products, products of one category, and one product
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/category/{category:slug}', [MenuController::class, 'category']); // nampilin perkategori tart, cake
Route::get('/menu/{menu:slug}', [MenuController::class, 'show']); // per produk


// ================= LOGIN & LOGOUT =================
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// ================= ADMIN (harus login sebagai admin) =================
Route::middleware(['auth', AdminOnly::class])->group(function () {
    // Dashboard
    Route::get('/admin', [AdminController::class, 'index']);

    // READ: daftar semua menu
    Route::get('/admin/menus', [AdminMenuController::class, 'index']);
    // CREATE: form tambah, lalu simpan
    Route::get('/admin/menus/create', [AdminMenuController::class, 'create']);
    Route::post('/admin/menus', [AdminMenuController::class, 'store']);
    // UPDATE: form edit, lalu simpan perubahan
    Route::get('/admin/menus/{menu}/edit', [AdminMenuController::class, 'edit']);
    Route::put('/admin/menus/{menu}', [AdminMenuController::class, 'update']);
    // DELETE: hapus menu
    Route::delete('/admin/menus/{menu}', [AdminMenuController::class, 'destroy']);

    // CRUD KATALOG (Everyday Menu, Christmas Collection, ...)
    Route::get('/admin/catalogs', [AdminCatalogController::class, 'index']);
    Route::get('/admin/catalogs/create', [AdminCatalogController::class, 'create']);
    Route::post('/admin/catalogs', [AdminCatalogController::class, 'store']);
    Route::get('/admin/catalogs/{catalog}/edit', [AdminCatalogController::class, 'edit']);
    Route::put('/admin/catalogs/{catalog}', [AdminCatalogController::class, 'update']);
    Route::delete('/admin/catalogs/{catalog}', [AdminCatalogController::class, 'destroy']);
});
