<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan user sudah login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Cek role user
        if (! $request->user()->hasRole($role)) {
            // Kalau bukan role yang sesuai, arahkan ke dashboard umum
            return redirect()->route('dashboard')
                ->with('error', 'Kamu tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
