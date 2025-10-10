<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pastikan user sudah login
        if (!$request->user()) {
            return redirect('/login');
        }

        // Ambil role user saat ini
        $userRole = $request->user()->role;

        // Cek apakah role user ada di daftar role yang diizinkan
        if (!in_array($userRole, $roles)) {
            // Kalau tidak, arahkan ke halaman home (bukan 403)
            return redirect('/')->with('error', 'Kamu tidak punya akses ke halaman ini.');
        }

        // Jika lolos, lanjutkan
        return $next($request);
    }
}
