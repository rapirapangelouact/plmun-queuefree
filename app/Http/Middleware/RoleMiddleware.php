<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Only lets a user in if their role matches, e.g. RoleMiddleware::class.':admin'
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if ($request->user()->role !== $role) {
            abort(403, 'You are not allowed to open this page.');
        }

        return $next($request);
    }
}
