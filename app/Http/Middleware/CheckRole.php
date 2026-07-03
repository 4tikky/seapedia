<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Cegah user mengakses route role lain.
     * Cara pakai di routes: ->middleware('role:seller')
     * atau multi: ->middleware('role:seller,admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Wajib pilih role aktif dulu (untuk akun multi-role)
        $activeRole = session('active_role');

        if (! $activeRole) {
            return redirect()->route('role.select');
        }

        // Pastikan role aktif memang dimiliki user (cegah manipulasi session)
        if (! $user->hasRole($activeRole)) {
            session()->forget('active_role');
            abort(403, 'Role tidak valid.');
        }

        // Cek apakah role aktif termasuk yang diizinkan untuk route ini
        if (! empty($roles) && ! in_array($activeRole, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
