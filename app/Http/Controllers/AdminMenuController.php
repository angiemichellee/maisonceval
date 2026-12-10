<?php   

namespace App\Http\Controllers;    

use App\Models\Catalog;    
use App\Models\Category;   
use App\Models\Menu;     
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;     
class AdminMenuController extends Controller
{    
    
    public function index(Request $request)     // fungsi index; $request = semua data yang dikirim browser
    {     
        $search = $request->query('search', '');     // ambil ?search= dari URL (kata di kotak cari), kalau tidak ada isinya '' (string kosong)

        return view('admin.menus.index', [     // buka view resources/views/admin/menus/index.blade.php + kirim data di array ini
            'title' => 'Kelola Menu · Admin',     // judul tab browser (dipakai di layout sebagai $title)
            'search' => $search,     // kirim kata pencarian ke view, supaya kotak cari tetap terisi
            'menus' => Menu::where('name', 'like', '%' . $search . '%')     // cari menu yang namanya mengandung kata itu (% = boleh ada huruf apa saja di depan/belakang)
                ->orderBy('id')     // urutkan dari id terkecil
                ->paginate(10)     // ambil 10 menu per halaman (otomatis baca ?page= dari URL)
                ->withQueryString(),     // ?search= tetap ikut di link halaman 2, 3, dst
            'catalogs' => Catalog::all(),     // semua katalog (untuk menampilkan nama katalog di tabel)
            'categories' => Category::all(),     // semua kategori (untuk menampilkan nama kategori di tabel)
        ]);     
    }     

    
    public function create()     
    {     
        return view('admin.menus.create', [     // buka form kosong (admin/menus/create.blade.php)
            'title' => 'Tambah Menu · Admin',     // judul tab browser
            'catalogs' => Catalog::all(),     // untuk pilihan dropdown katalog
            'categories' => Category::all(),     // untuk pilihan dropdown kategori
        ]);     
    }    

   
    public function store(Request $request)     
    {    
        $data = $request->validate([     // cek isi form; kalau ada yang salah otomatis balik ke form + pesan error. Kalau lolos, $data = isi form yang sudah dicek saja
            'catalog_id' => 'required|integer',     // wajib, harus angka
            'category_id' => 'required|integer',     // wajib, harus angka
            'name' => 'required|string|max:255',     // wajib, teks, maks 255 karakter
            'slug' => 'required|string|max:255|unique:menus,slug',     // wajib, tidak boleh sama dengan slug lain di kolom slug tabel menus
            'price' => 'required|integer|min:0',     // wajib, angka, tidak boleh minus
            'description' => 'required|string',     // wajib, teks
            'includes' => 'nullable|string|max:255',     // boleh kosong; kalau diisi harus teks maks 255
            'is_available' => 'required|boolean',     // wajib, 1 (tampil) atau 0 (sembunyi)
            'image' => 'required|image|max:2048',     // wajib, harus file gambar, maks 2048 KB (2 MB)
        ]);     

       
        $data['image'] = 'storage/' . $request->file('image')->store('products', 'public');     // store() mengembalikan "products/xxx.jpg", lalu ditambah "storage/" supaya bisa dibuka lewat asset()

        Menu::create($data);     // insert data ke tabel menus (kolomnya harus terdaftar di $fillable model Menu)

        return redirect('/admin/menus')->with('success', 'Menu berhasil ditambahkan.');     // balik ke daftar menu + pesan sukses (disimpan di session, cuma muncul sekali)
    }    

   
    public function edit(Menu $menu)    
    {    
        return view('admin.menus.edit', [     // buka form edit (admin/menus/edit.blade.php)
            'title' => 'Edit Menu · Admin',     // judul tab browser
            'menu' => $menu,     // data lama, untuk mengisi form
            'catalogs' => Catalog::all(),     // untuk dropdown katalog
            'categories' => Category::all(),     // untuk dropdown kategori
        ]);   
    }     


    public function update(Request $request, Menu $menu)    
    {    
        $data = $request->validate([     // validasi sama seperti store, bedanya di slug dan image
            'catalog_id' => 'required|integer',     // wajib, harus angka
            'category_id' => 'required|integer',     // wajib, harus angka
            'name' => 'required|string|max:255',     // wajib, teks, maks 255 karakter
            'slug' => 'required|string|max:255|unique:menus,slug,' . $menu->id,     // unik, kecuali slug milik menu ini sendiri (id-nya dikecualikan)
            'price' => 'required|integer|min:0',     // wajib, angka, tidak boleh minus
            'description' => 'required|string',     // wajib, teks
            'includes' => 'nullable|string|max:255',     // boleh kosong
            'is_available' => 'required|boolean',     // wajib, 1 (tampil) atau 0 (sembunyi)
            'image' => 'nullable|image|max:2048',     // boleh kosong (tidak wajib ganti foto)
        ]);    

        if ($request->hasFile('image')) {    
          
            $old = $menu->image;     // simpan path foto lama dulu (sebelum ditimpa)
            $data['image'] = 'storage/' . $request->file('image')->store('products', 'public');     // simpan foto baru, path-nya masuk ke $data

            if ($old && str_starts_with($old, 'storage/')) {     // kalau foto lama ada DAN hasil upload (diawali "storage/"), bukan foto bawaan
                Storage::disk('public')->delete(str_replace('storage/', '', $old));     // buang awalan "storage/" -> "products/xxx.jpg", lalu hapus file itu dari disk public
            }    
        } else {    
            
            $data['image'] = $menu->image;     // pakai foto lama
        }    

        $menu->update($data);     // update data menu ini di database

        return redirect('/admin/menus')->with('success', 'Menu berhasil diubah.');     // balik ke daftar + pesan sukses
    }    

    
    public function destroy(Menu $menu)     // $menu = menu yang mau dihapus (diambil otomatis dari id di URL)
    {     
       
        if ($menu->image && str_starts_with($menu->image, 'storage/')) {     // kalau fotonya ada dan hasil upload (bukan foto bawaan di public/images)
            Storage::disk('public')->delete(str_replace('storage/', '', $menu->image));     // hapus file fotonya dari storage/app/public
        }  

        $menu->delete();     

        return redirect('/admin/menus')->with('success', 'Menu berhasil dihapus.');     // balik ke daftar + pesan sukses
    }     
}     
