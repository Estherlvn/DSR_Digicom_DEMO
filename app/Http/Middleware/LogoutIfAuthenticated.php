<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogoutIfAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            auth()->logout();
        }

        return $next($request);
    }
}
