<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika belum login
        if (!session('is_logged_in')) {
            return redirect()->route('login');
        }

        // Jika bukan admin
        if (session('level') !== 'admin') {
            // Arahkan ke halaman user yang PASTI aman
            return redirect()->route('home')
                ->with('error', 'Halaman ini hanya untuk Admin.');
        }

        return $next($request);
    }
}
