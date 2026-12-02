<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Middleware ini memastikan user membuka halaman sesuai rolenya.
class PastikanRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Cek apakah akun masih valid.
        $akunValid = false;
        if ($user->role === 'pembimbing') {
            $akunValid = $user->pembimbing !== null;
        } elseif ($user->role === 'siswa') {
            $akunValid = $user->siswa && $user->siswa->aktif;
        } elseif ($user->role === 'admin') {
            $akunValid = true;
        }

        if (! $akunValid) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun tidak aktif. Silakan hubungi pembimbing atau Admin Rayon.']);
        }

        // Jika role tidak sesuai halaman, arahkan ke beranda miliknya.
        if ($user->role !== $role) {
            return redirect()->route($user->berandaRoute());
        }

        return $next($request);
    }
}
