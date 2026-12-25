<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Membatasi halaman berdasarkan role, contoh: RoleMiddleware::class . ':admin'
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();

            return redirect()->route('login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }

        abort_unless(in_array($user->role, $roles, true), 403, 'Anda tidak memiliki hak akses ke halaman ini.');

        return $next($request);
    }
}
