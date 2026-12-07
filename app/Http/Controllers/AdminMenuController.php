<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    // READ: tabel semua menu (+ pencarian)  ->  GET /admin/menus?search=cheesecake
    public function index(Request $request)
    {
        $search = $request->query('search', ''); // kata yang diketik di kotak cari

        return view('admin.menus.index', [
            'title' => 'Kelola Menu · Admin',
            'search' => $search,
            'menus' => Menu::where('name', 'like', '%' . $search . '%')
                ->orderBy('id')
                ->paginate(10) // 10 menu per halaman
                ->withQueryString(), // ?search=... tetap ikut saat pindah halaman
            'catalogs' => Catalog::all(),
            'categories' => Category::all(),
        ]);
    }

    // CREATE (1): tampilkan form kosong  ->  GET /admin/menus/create
    public function create()
    {
        return view('admin.menus.create', [
            'title' => 'Tambah Menu · Admin',
            'catalogs' => Catalog::all(),
            'categories' => Category::all(),
        ]);
    }

    // CREATE (2): simpan data dari form  ->  POST /admin/menus
    public function store(Request $request)
    {
        $data = $request->validate([
            'catalog_id' => 'required|integer',
            'category_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug',
            'price' => 'required|integer|min:0',
            'description' => 'required|string',
            'includes' => 'nullable|string|max:255',
            'is_available' => 'required|boolean',
            'image' => 'required|image|max:2048',
        ]);

        // simpan foto ke storage/app/public/products, path-nya disimpan ke database
        $data['image'] = 'storage/' . $request->file('image')->store('products', 'public');

        Menu::create($data);

        return redirect('/admin/menus')->with('success', 'Menu berhasil ditambahkan.');
    }

    // UPDATE (1): tampilkan form berisi data lama  ->  GET /admin/menus/{menu}/edit
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', [
            'title' => 'Edit Menu · Admin',
            'menu' => $menu,
            'catalogs' => Catalog::all(),
            'categories' => Category::all(),
        ]);
    }

    // UPDATE (2): simpan perubahan  ->  PUT /admin/menus/{menu}
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'catalog_id' => 'required|integer',
            'category_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . $menu->id,
            'price' => 'required|integer|min:0',
            'description' => 'required|string',
            'includes' => 'nullable|string|max:255',
            'is_available' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // ada foto baru: simpan yang baru, hapus file foto lama
            $old = $menu->image;
            $data['image'] = 'storage/' . $request->file('image')->store('products', 'public');

            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $old));
            }
        } else {
            // tidak ada foto baru: pakai foto lama
            $data['image'] = $menu->image;
        }

        $menu->update($data);

        return redirect('/admin/menus')->with('success', 'Menu berhasil diubah.');
    }

    // DELETE: hapus menu (dan file fotonya)  ->  DELETE /admin/menus/{menu}
    public function destroy(Menu $menu)
    {
        // hanya foto hasil upload (storage/...) yang dihapus, foto bawaan di public/images tidak
        if ($menu->image && str_starts_with($menu->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $menu->image));
        }

        $menu->delete();

        return redirect('/admin/menus')->with('success', 'Menu berhasil dihapus.');
    }
}
