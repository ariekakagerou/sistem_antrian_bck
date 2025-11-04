<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        $userRole = $user->role;
        
        // Jika user adalah admin, selalu izinkan
        if ($userRole === 'admin') {
            return $next($request);
        }
        
        // Cek apakah role user ada dalam daftar roles yang diizinkan
        $allowedRoles = [];
        foreach ($roles as $role) {
            $allowedRoles = array_merge($allowedRoles, explode(',', $role));
        }
        
        if (!in_array($userRole, $allowedRoles)) {
            // Redirect ke halaman yang sesuai berdasarkan role
            if ($userRole === 'pasien') {
                return redirect()->route('pasien.dashboard');
            } elseif ($userRole === 'petugas') {
                return redirect()->route('petugas.index');
            }
            
            // Default untuk role yang tidak dikenal
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}

