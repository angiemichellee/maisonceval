<?php   

namespace App\Http\Controllers;    

use App\Models\Catalog;    
use App\Models\Menu;    
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Storage; 

class AdminCatalogController extends Controller   
{    

    public function index()     
    {    
        return view('admin.catalogs.index', [    
            'title' => 'Kelola Katalog · Admin',
            'catalogs' => Catalog::all(),     // semua katalog (aktif maupun disembunyikan)
            'menus' => Menu::all(),     // semua menu, dipakai di view untuk hitung jumlah menu tiap katalog
        ]);   
    }     



    public function create()    
    {
        return view('admin.catalogs.create', [     
            'title' => 'Tambah Katalog · Admin',    
        ]);   
    }    



    public function store(Request $request)    
    {   
        $data = $request->validate([     // validasi isi form; kalau gagal otomatis balik ke form + pesan error
            'name' => 'required|string|max:255',     // wajib, teks, maks 255 karakter
            'slug' => 'required|string|max:255|unique:catalogs,slug',     // wajib, tidak boleh sama dengan slug katalog lain
            'tagline' => 'nullable|string|max:255',   
            'description' => 'nullable|string',     
            'color' => 'required|string|size:7', // contoh: #64501B
            'is_seasonal' => 'required|boolean',     // wajib, 1 (seasonal) atau 0 (sepanjang tahun)
            'is_active' => 'required|boolean',     // wajib, 1 (tampil) atau 0 (sembunyi)
            'image' => 'required|image|max:2048',     // wajib upload gambar, maks 2 MB
        ]);  

        $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');     // simpan file foto, path-nya (storage/catalogs/xxx.jpg) masuk ke $data

        Catalog::create($data);     // insert katalog baru ke tabel catalogs

        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil ditambahkan.');     // balik ke daftar katalog + pesan sukses
    }    



    public function edit(Catalog $catalog)     
    {    
        return view('admin.catalogs.edit', [    
            'title' => 'Edit Katalog · Admin',    
            'catalog' => $catalog,     // data katalog lama untuk mengisi form
        ]);    
    }   



    public function update(Request $request, Catalog $catalog)   
    {    
        $data = $request->validate([    
            'name' => 'required|string|max:255',    
            'slug' => 'required|string|max:255|unique:catalogs,slug,' . $catalog->id,     // unik, kecuali slug milik katalog ini sendiri
            'tagline' => 'nullable|string|max:255',  
            'description' => 'nullable|string',     
            'color' => 'required|string|size:7',    
            'is_seasonal' => 'required|boolean',     
            'is_active' => 'required|boolean',  
            'image' => 'nullable|image|max:2048',     
        ]);    

        if ($request->hasFile('image')) {     // kalau admin upload foto baru
            // ada foto baru: simpan yang baru, hapus file foto lama (kalau hasil upload)
            $old = $catalog->image;     // simpan path foto lama dulu sebelum ditimpa
            $data['image'] = 'storage/' . $request->file('image')->store('catalogs', 'public');     // simpan foto baru, path-nya masuk ke $data

            if ($old && str_starts_with($old, 'storage/')) {     // kalau foto lama ada dan hasil upload (bukan foto bawaan)
                Storage::disk('public')->delete(str_replace('storage/', '', $old));     // hapus file foto lama dari storage/app/public
            }   

        } else {     // kalau tidak upload foto baru
            $data['image'] = $catalog->image;     // pakai foto lama
        }    

        $catalog->update($data);     // update data katalog ini di database
        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil diubah.');     // balik ke daftar katalog + pesan sukses
    }    






    public function destroy(Catalog $catalog)  
    {     
        $jumlahMenu = Menu::all()->where('catalog_id', $catalog->id)->count();   

        if ($jumlahMenu > 0) {     // kalau masih ada menu
            return redirect('/admin/catalogs')->with('error', 'Katalog ' . $catalog->name . ' masih punya ' . $jumlahMenu . ' menu. Hapus atau pindahkan menunya dulu, atau ubah statusnya jadi Disembunyikan.');     // batal hapus, balik ke daftar + pesan error
        } 

        if ($catalog->image && str_starts_with($catalog->image, 'storage/')) {     // kalau fotonya hasil upload (diawali storage/)
            Storage::disk('public')->delete(str_replace('storage/', '', $catalog->image));     // hapus file fotonya dari storage
        }    

        $catalog->delete();     // hapus data katalog dari database
        return redirect('/admin/catalogs')->with('success', 'Katalog berhasil dihapus.');     // balik ke daftar katalog + pesan sukses
    }    
}    
