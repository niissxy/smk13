<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckLevelAkses
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $requiredLevel)
    {
        if (Auth::check() && Auth::user()->level_akses >= $requiredLevel) {
            return $next($request);
        }

        return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}