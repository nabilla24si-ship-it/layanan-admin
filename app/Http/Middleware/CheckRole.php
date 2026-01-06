<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Superadmin bisa akses semua
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Cek semua role yang diizinkan
        foreach ($roles as $role) {
            if ($this->checkUserRole($user, $role)) {
                return $next($request);
            }
        }

        // Jika tidak ada role yang cocok
        return abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
    }

    /**
     * Check if user has the specified role
     */
    private function checkUserRole($user, $role): bool
    {
        switch ($role) {
            case 'superadmin':
                return $user->isSuperAdmin();
            case 'petugas':
                return $user->isPetugas();
            case 'warga':
                return $user->isWarga();
            default:
                return false;
        }
    }
}
