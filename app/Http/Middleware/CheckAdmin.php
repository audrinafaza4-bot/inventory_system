<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek contoh login user admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/'); // kalau bukan admin redirect ke dashboard
        }

        return $next($request);
    }
}
