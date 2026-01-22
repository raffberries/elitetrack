<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userRole = Auth::user()->role;

        // 2. Otoritas Spesifik:
        // Super Admin selalu punya akses (God Mode)
        // Role lain harus sesuai dengan parameter yang dikirim di Route
        if ($userRole === 'super_admin' || $userRole === $role) {
            return $next($request);
        }

        // 3. Jika tidak punya akses, berikan error 403 (Forbidden)
        return abort(403, 'AKSES DITOLAK: Akun Anda tidak memiliki otoritas operasional untuk fitur ini.');
    }
}