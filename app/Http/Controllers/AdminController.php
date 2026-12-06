<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Menu;

class AdminController extends Controller
{
    // Dashboard admin  ->  GET /admin
    public function index()
    {
        return view('admin.dashboard', [
            'title' => 'Dashboard · Admin',
            'totalMenus' => Menu::all()->count(),
            'shownMenus' => Menu::visible()->count(),
            'catalogs' => Catalog::all(),
            'categories' => Category::all(),
        ]);
    }
}
