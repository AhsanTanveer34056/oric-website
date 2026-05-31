<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check() || ! auth()->user()->hasRole($roles)) {
            abort(403, 'Unauthorized. Insufficient permissions.');
        }

        return $next($request);
    }
}
