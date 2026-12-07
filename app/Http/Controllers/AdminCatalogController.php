<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCatalogController extends Controller
{
    // READ: daftar semua katalog  ->  GET /admin/catalogs
    public function index()
    {
        return view('admin.catalogs.index', [
            'title' => 'Kelola Katalog · Admin',
            'catalogs' => Catalog::all(),
            'menus' => Menu::all(),
        ]);
    }

    // CREATE (1): form kosong  ->  GET /admin/catalogs/create
    public function create()
    {
        return view('admin.catalogs.create', [
            'title' => 'Tambah Katalog · Admin',
        ]);
    }

    // CREATE (2): simpan katalog baru  ->  POST /admin/catalogs
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:catalogs,slug',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|size:7', // contoh: #64501B
            'is_seasonal' => 'required|boolean',
            'is_active' => 'required|boolean',
            'image' => 'required|image|max:2048',
        ]);

        // foto sampul disimpan di storage/app/public/catalogs
        $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');

        Catalog::create($data);

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil ditambahkan.');
    }

    // UPDATE (1): form berisi data lama  ->  GET /admin/catalogs/{catalog}/edit
    public function edit(Catalog $catalog)
    {
        return view('admin.catalogs.edit', [
            'title' => 'Edit Katalog · Admin',
            'catalog' => $catalog,
        ]);
    }

    // UPDATE (2): simpan perubahan  ->  PUT /admin/catalogs/{catalog}
    public function update(Request $request, Catalog $catalog)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:catalogs,slug,' . $catalog->id,
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|size:7',
            'is_seasonal' => 'required|boolean',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // ada foto baru: simpan yang baru, hapus file foto lama (kalau hasil upload)
            $old = $catalog->image;
            $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');

            if ($old && str_starts_with($old, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $old));
            }
        } else {
            $data['image'] = $catalog->image;
        }

        $catalog->update($data);

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil diubah.');
    }

    // DELETE: hapus katalog  ->  DELETE /admin/catalogs/{catalog}
    public function destroy(Catalog $catalog)
    {
        // katalog yang masih punya menu tidak boleh dihapus
        $jumlahMenu = Menu::all()->where('catalog_id', $catalog->id)->count();

        if ($jumlahMenu > 0) {
            return redirect('/admin/catalogs')->with('error', 'Katalog ' . $catalog->name . ' masih punya ' . $jumlahMenu . ' menu. Hapus atau pindahkan menunya dulu, atau ubah statusnya jadi Disembunyikan.');
        }

        if ($catalog->image && str_starts_with($catalog->image, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $catalog->image));
        }

        $catalog->delete();

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil dihapus.');
    }
}
