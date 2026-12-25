<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Routes réservées au mode démo : renvoie une 404 si DEMO_MODE=false.
 */
class EnsureDemoMode
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('demo.enabled'), 404);

        return $next($request);
    }
}
