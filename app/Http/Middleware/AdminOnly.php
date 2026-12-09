<?php     // pembuka file PHP

namespace App\Http\Middleware;     // alamat (folder) class ini: app/Http/Middleware

use Closure;     // Closure = "request berikutnya" yang diteruskan kalau lolos cek
use Illuminate\Http\Request;     // Request = data request dari browser
use Symfony\Component\HttpFoundation\Response;     // Response = tipe hasil yang dikembalikan

class AdminOnly     // middleware: penjaga yang dicek sebelum masuk ke halaman admin
{     // awal isi class
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response     // fungsi yang otomatis jalan setiap ada request ke route admin
    {     // awal isi fungsi handle
        // sudah login tapi bukan admin -> 403 Forbidden
        if ($request->user()->role !== 'admin') {     // ambil user yang login, cek kolom role-nya
            abort(403);     // stop di sini, tampilkan halaman 403 (dilarang)
        }     // tutup if

        return $next($request);     // kalau admin, lanjutkan ke controller
    }     // akhir fungsi handle
}     // akhir class
