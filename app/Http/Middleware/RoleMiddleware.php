<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Mendukung satu atau beberapa role sekaligus.
     * Contoh penggunaan di routes/web.php:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin,staf')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengakses halaman tersebut.');
        }

        if (!in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Akses Ditolak: Akun Anda (' . Auth::user()->labelRole() . ') tidak memiliki izin membuka halaman ini.');
        }

        return $next($request);
    }
}
