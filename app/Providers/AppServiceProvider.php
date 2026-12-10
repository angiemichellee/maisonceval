<?php     

namespace App\Providers;    

use Illuminate\Pagination\Paginator;     
use Illuminate\Support\ServiceProvider;     

class AppServiceProvider extends ServiceProvider     
{    
    /**
     * Register any application services.
     */
    public function register(): void     
    {    
        //
    }    

    /**
     * Bootstrap any application services.
     */
    public function boot(): void    
    {     
        // tombol pagination pakai HTML versi Bootstrap 5 (class .pagination, .page-item, .page-link)
        Paginator::useBootstrapFive();     // pakai tampilan pagination Bootstrap 5, gayanya diatur di maison.css
    }    
}    
