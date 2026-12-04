<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDewan
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isDewan()) {
            abort(403, 'Halaman ini hanya dapat diakses oleh Dewan (Kepala KSR).');
        }

        return $next($request);
    }
}
