<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Pastikan user sudah login, kalau belum lempar ke login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // 2. Ambil role user yang sedang login dari database
        $userRole = $request->user()->role;

        // 3. LOGIKA: Jika role user sesuai dengan yang diminta rute, izinkan masuk (next)
        if ($userRole === $role) {
            return $next($request);
        }

        // 4. LOGIKA: Jika role TIDAK sesuai, arahkan ke dashboard masing-masing supaya tidak muter-muter
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }
}
