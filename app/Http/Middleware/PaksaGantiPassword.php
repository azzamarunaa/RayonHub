<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Kalau siswa masih pakai password awal, arahkan ke halaman ganti password.
class PaksaGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password) {
            return redirect()->route('siswa.password');
        }

        return $next($request);
    }
}
