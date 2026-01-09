<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsManagerChecker
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isManagerChecker()) {
            abort(403, 'Access denied. Manager Checker role required.');
        }

        return $next($request);
    }
}

