<?php     

namespace App\Http\Middleware;    

use Closure;     // Closure = "request berikutnya" yang diteruskan kalau lolos cek
use Illuminate\Http\Request;     // Request = data request dari browser
use Symfony\Component\HttpFoundation\Response;     // Response = tipe hasil yang dikembalikan

class AdminOnly    
{   
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response    
    {    
        
        if ($request->user()->role !== 'admin') {     // ambil user yang login, cek kolom role-nya
            abort(403);     // stop di sini, tampilkan halaman 403 (dilarang)
        }    

        return $next($request);     // kalau admin, lanjutkan ke controller
    }     
}     
