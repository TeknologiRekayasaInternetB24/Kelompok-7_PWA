<?php

namespace App\Http\Middleware\Asrama;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Pembatas akses: `penghuni` (Pengguna) atau `pengurus` (SPV). */
class EnsureRole
{
    public static function homeFor(?string $role): string
    {
        return match ($role) {
            'pengurus' => '/spv',
            'admin' => '/admin',
            default => '/app',
        };
    }

    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['username' => 'Akun Anda dinonaktifkan.']);
        }

        if ($user->role !== $role) {
            return redirect(self::homeFor($user->role));
        }

        return $next($request);
    }
}
