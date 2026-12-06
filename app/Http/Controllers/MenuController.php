<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Menu;


class MenuController extends Controller {
    // SEMUA MENU
    public function index() {
        $catalogIds = Catalog::activeData()->pluck('id'); // id semua katalog yang aktif

        return view('menu', [
            'title' => 'Menu · Maison Céval',
            'active' => 'menu',
            'selected' => null,
            'menus' => Menu::where('is_available', 1)
                ->whereIn('catalog_id', $catalogIds)
                ->orderBy('catalog_id')
                ->orderBy('id')
                ->paginate(8), // 8 produk per halaman
            'catalogs' => Catalog::activeData(),
            'categories' => Category::all(),
            'contact' => Contact::current(),
        ]);
    }




    // MENU PER KATEGORI /menu/category/tarts
    public function category(Category $category) { // Laravel cari category yang slug-nya sama dengan URL
        $catalogIds = Catalog::activeData()->pluck('id');

        return view('menu', [
            'title' => $category->name . ' · Menu · Maison Céval',
            'active' => 'menu',
            'selected' => $category,
            'menus' => Menu::where('is_available', 1)
                ->whereIn('catalog_id', $catalogIds)
                ->where('category_id', $category->id)
                ->orderBy('catalog_id')
                ->orderBy('id')
                ->paginate(8),
            'catalogs' => Catalog::activeData(),
            'categories' => Category::all(),
            'contact' => Contact::current(),
        ]);
    }




    // SATU MENU /menu/lemon-pie-tart
    public function show(Menu $menu) { // Laravel cari menu yang slug-nya sama dengan URL
        // produk yang disembunyikan / katalognya tidak aktif tidak boleh dibuka
        if (Menu::visible()->firstWhere('id', $menu->id) == null) {
            abort(404);
        }

        return view('showmenu', [
            'title' => $menu->name . ' · Maison Céval',
            'active' => 'menu',
            'menu' => $menu,
            'catalog' => Catalog::all()->firstWhere('id', $menu->catalog_id),
            'category' => Category::all()->firstWhere('id', $menu->category_id),
            'related' => Menu::related($menu), // yg you may also like
            'catalogs' => Catalog::activeData(),
            'categories' => Category::all(),
            'contact' => Contact::current(),
        ]);
    }
}
