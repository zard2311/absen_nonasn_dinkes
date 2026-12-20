<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if (!$user || (int)($user->level ?? 0) !== 1) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Fitur ini hanya dapat diakses oleh Super Admin.');
        }

        return $next($request);
    }
}
