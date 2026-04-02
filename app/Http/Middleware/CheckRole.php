<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
{
    // Cek apakah level user yang login ada di dalam daftar $roles (petugas atau admin)
    if (in_array($request->user()->level, $roles)) {
        return $next($request);
    }

    // Jika tidak punya akses, lempar ke dashboard
    return redirect('/dashboard')->with('error', 'Akses ditolak.');
}
}
