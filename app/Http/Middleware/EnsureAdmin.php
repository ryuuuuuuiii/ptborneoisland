<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan masuk menggunakan akun admin untuk mengakses dashboard.');
        }

        return $next($request);
    }
}

