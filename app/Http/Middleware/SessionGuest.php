<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionGuest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('is_logged_in', false)) {
            // Redirect berdasarkan level
            if (session('level') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }

        return $next($request);
    }
}

// <?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;

// class SessionGuest
// {
//     /**
//      * Handle an incoming request.
//      *
//      * @param  \Illuminate\Http\Request  $request
//      * @param  \Closure  $next
//      * @return mixed
//      */
//     public function handle(Request $request, Closure $next)
//     {
//         // Jika user sudah login, redirect ke home
//         if (session('is_logged_in', false)) {
//             return redirect()->route('home')->with('info', 'Anda sudah login.');
//         }

//         return $next($request);
//     }
// }