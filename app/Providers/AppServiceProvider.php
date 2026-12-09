<?php     // pembuka file PHP

namespace App\Providers;     // alamat (folder) class ini: app/Providers

use Illuminate\Pagination\Paginator;     // Paginator = pengatur tampilan tombol halaman (pagination)
use Illuminate\Support\ServiceProvider;     // class dasar service provider Laravel

class AppServiceProvider extends ServiceProvider     // provider = tempat pengaturan yang jalan setiap aplikasi dinyalakan
{     // awal isi class
    /**
     * Register any application services.
     */
    public function register(): void     // daftarkan service (di project ini belum dipakai)
    {     // awal isi fungsi register
        //
    }     // akhir fungsi register

    /**
     * Bootstrap any application services.
     */
    public function boot(): void     // jalan setelah semua service siap
    {     // awal isi fungsi boot
        // tombol pagination pakai HTML versi Bootstrap 5 (class .pagination, .page-item, .page-link)
        Paginator::useBootstrapFive();     // pakai tampilan pagination Bootstrap 5, gayanya diatur di maison.css
    }     // akhir fungsi boot
}     // akhir class
