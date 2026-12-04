<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsHeadOfIt
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isHeadOfIt()) {
            abort(403, 'Halaman ini hanya dapat diakses oleh Kepala Staff IT.');
        }

        return $next($request);
    }
}
