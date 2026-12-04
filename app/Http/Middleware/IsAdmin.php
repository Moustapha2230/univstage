<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request; // ✅ LE BON
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        return redirect()->route('accueil');
    }
}






