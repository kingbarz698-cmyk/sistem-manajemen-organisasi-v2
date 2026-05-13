<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Kegiatan;
use Symfony\Component\HttpFoundation\Response;

class CheckKegiatanOwner
{
    /**
     * Admin bisa akses semua. Pengurus hanya bisa akses kegiatan miliknya.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Admin selalu lolos
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Ambil kegiatan dari route parameter
        $kegiatan = $request->route('kegiatan');

        if ($kegiatan instanceof Kegiatan) {
            if ($kegiatan->created_by !== $user->id) {
                abort(403, 'Anda hanya dapat mengelola kegiatan yang Anda buat.');
            }
        }

        return $next($request);
    }
}
