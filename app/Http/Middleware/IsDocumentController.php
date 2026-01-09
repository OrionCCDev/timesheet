<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsDocumentController
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isDocumentController()) {
            abort(403, 'Access denied. Document Controller role required.');
        }

        return $next($request);
    }
}

