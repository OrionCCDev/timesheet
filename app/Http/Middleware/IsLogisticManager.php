<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsLogisticManager
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!auth()->check() || (!$user->isLogisticManager() && !$user->isManagerChecker())) {
            abort(403, 'Access denied. Logistic Manager or Manager Checker role required.');
        }

        return $next($request);
    }
}

