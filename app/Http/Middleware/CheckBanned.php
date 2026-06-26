<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBanned
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Cari sanksi ban yang masih aktif
        $ban = $user->sanctions()
            ->whereIn('type', ['ban_temporary', 'ban_permanent'])
            ->where('is_active', true)
            ->latest()
            ->first();

        if ($ban) {
            // Kalau ban sementara sudah lewat waktunya, otomatis non-aktifkan
            if ($ban->type === 'ban_temporary' && $ban->isExpired()) {
                $ban->update(['is_active' => false]);
                return $next($request);
            }

            // Kalau halaman yang diminta sudah halaman "banned", biarkan lewat
            if ($request->routeIs('banned.show')) {
                return $next($request);
            }

            // Selain itu, redirect ke halaman banned
            return redirect()->route('banned.show');
        }

        return $next($request);
    }
}