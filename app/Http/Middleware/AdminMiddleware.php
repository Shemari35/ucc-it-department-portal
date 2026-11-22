<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether the user is logged in and is an administrator.
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403, 'Access denied. Administrators only.');
        }

        return $next($request);
    }
}
