<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
{
    // Check karein ke user login hai aur uska role 'admin' hai
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request);
    }

    // Agar admin nahi hai, to unauthorized error ya home page par bhej dein
    abort(403, 'Unauthorized Action.');
}
}
