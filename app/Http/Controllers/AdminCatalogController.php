<?php     // pembuka file PHP

namespace App\Http\Controllers;     // alamat (folder) class ini: app/Http/Controllers

use App\Models\Catalog;     // pakai model Catalog (tabel catalogs)
use App\Models\Menu;     // pakai model Menu (tabel menus), untuk hitung menu per katalog
use Illuminate\Http\Request;     // Request = data yang dikirim browser (form, file, URL)
use Illuminate\Support\Facades\Storage;     // Storage = untuk simpan/hapus file foto di folder storage

class AdminCatalogController extends Controller     // controller CRUD katalog di halaman admin
{     // awal isi class
    // READ: daftar semua katalog  ->  GET /admin/catalogs
    public function index()     // fungsi index, tampilkan tabel katalog
    {     // awal isi fungsi index
        return view('admin.catalogs.index', [     // buka view resources/views/admin/catalogs/index.blade.php + kirim data
            'title' => 'Kelola Katalog · Admin',     // judul tab browser
            'catalogs' => Catalog::all(),     // semua katalog (aktif maupun disembunyikan)
            'menus' => Menu::all(),     // semua menu, dipakai di view untuk hitung jumlah menu tiap katalog
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi index

    // CREATE (1): form kosong  ->  GET /admin/catalogs/create
    public function create()     // fungsi create, cuma menampilkan form kosong
    {     // awal isi fungsi create
        return view('admin.catalogs.create', [     // buka form admin/catalogs/create.blade.php
            'title' => 'Tambah Katalog · Admin',     // judul tab browser
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi create

    // CREATE (2): simpan katalog baru  ->  POST /admin/catalogs
    public function store(Request $request)     // fungsi store; $request berisi isi form yang di-submit
    {     // awal isi fungsi store
        $data = $request->validate([     // validasi isi form; kalau gagal otomatis balik ke form + pesan error
            'name' => 'required|string|max:255',     // wajib, teks, maks 255 karakter
            'slug' => 'required|string|max:255|unique:catalogs,slug',     // wajib, tidak boleh sama dengan slug katalog lain
            'tagline' => 'nullable|string|max:255',     // boleh kosong
            'description' => 'nullable|string',     // boleh kosong
            'color' => 'required|string|size:7', // contoh: #64501B
            'is_seasonal' => 'required|boolean',     // wajib, 1 (musiman) atau 0 (sepanjang tahun)
            'is_active' => 'required|boolean',     // wajib, 1 (tampil) atau 0 (sembunyi)
            'image' => 'required|image|max:2048',     // wajib upload gambar, maks 2 MB
        ]);     // tutup aturan validasi

        // foto sampul disimpan di storage/app/public/catalogs
        $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');     // simpan file foto, path-nya (storage/catalogs/xxx.jpg) masuk ke $data

        Catalog::create($data);     // insert katalog baru ke tabel catalogs

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil ditambahkan.');     // balik ke daftar katalog + pesan sukses
    }     // akhir fungsi store

    // UPDATE (1): form berisi data lama  ->  GET /admin/catalogs/{catalog}/edit
    public function edit(Catalog $catalog)     // $catalog otomatis diambil dari id di URL (route model binding)
    {     // awal isi fungsi edit
        return view('admin.catalogs.edit', [     // buka form edit admin/catalogs/edit.blade.php
            'title' => 'Edit Katalog · Admin',     // judul tab browser
            'catalog' => $catalog,     // data katalog lama untuk mengisi form
        ]);     // tutup array data + tutup view()
    }     // akhir fungsi edit

    // UPDATE (2): simpan perubahan  ->  PUT /admin/catalogs/{catalog}
    public function update(Request $request, Catalog $catalog)     // $request = isi form edit, $catalog = katalog yang sedang diedit
    {     // awal isi fungsi update
        $data = $request->validate([     // validasi isi form edit
            'name' => 'required|string|max:255',     // wajib, teks, maks 255 karakter
            'slug' => 'required|string|max:255|unique:catalogs,slug,' . $catalog->id,     // unik, kecuali slug milik katalog ini sendiri
            'tagline' => 'nullable|string|max:255',     // boleh kosong
            'description' => 'nullable|string',     // boleh kosong
            'color' => 'required|string|size:7',     // wajib, kode warna 7 karakter (#RRGGBB)
            'is_seasonal' => 'required|boolean',     // wajib, 1 atau 0
            'is_active' => 'required|boolean',     // wajib, 1 atau 0
            'image' => 'nullable|image|max:2048',     // boleh kosong (tidak wajib ganti foto)
        ]);     // tutup aturan validasi

        if ($request->hasFile('image')) {     // kalau admin upload foto baru
            // ada foto baru: simpan yang baru, hapus file foto lama (kalau hasil upload)
            $old = $catalog->image;     // simpan path foto lama dulu sebelum ditimpa
            $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');     // simpan foto baru, path-nya masuk ke $data

            if ($old && str_starts_with($old, 'storage/')) {     // kalau foto lama ada dan hasil upload (bukan foto bawaan)
                Storage::disk('public')->delete(str_replace('storage/', '', $old));     // hapus file foto lama dari storage/app/public
            }     // tutup if foto lama
        } else {     // kalau tidak upload foto baru
            $data['image'] = $catalog->image;     // pakai foto lama
        }     // tutup if/else foto

        $catalog->update($data);     // update data katalog ini di database

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil diubah.');     // balik ke daftar katalog + pesan sukses
    }     // akhir fungsi update

    // DELETE: hapus katalog  ->  DELETE /admin/catalogs/{catalog}
    public function destroy(Catalog $catalog)     // $catalog = katalog yang mau dihapus (diambil dari id di URL)
    {     // awal isi fungsi destroy
        // katalog yang masih punya menu tidak boleh dihapus
        $jumlahMenu = Menu::all()->where('catalog_id', $catalog->id)->count();     // hitung berapa menu yang masih pakai katalog ini

        if ($jumlahMenu > 0) {     // kalau masih ada menu
            return redirect('/admin/catalogs')->with('error', 'Katalog ' . $catalog->name . ' masih punya ' . $jumlahMenu . ' menu. Hapus atau pindahkan menunya dulu, atau ubah statusnya jadi Disembunyikan.');     // batal hapus, balik ke daftar + pesan error
        }     // tutup if

        if ($catalog->image && str_starts_with($catalog->image, 'storage/')) {     // kalau fotonya hasil upload (diawali storage/)
            Storage::disk('public')->delete(str_replace('storage/', '', $catalog->image));     // hapus file fotonya dari storage
        }     // tutup if

        $catalog->delete();     // hapus data katalog dari database

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil dihapus.');     // balik ke daftar katalog + pesan sukses
    }     // akhir fungsi destroy
}     // akhir class
