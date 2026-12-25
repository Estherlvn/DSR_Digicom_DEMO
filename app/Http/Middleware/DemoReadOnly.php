<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mode démo : site en lecture seule.
 *
 * Toutes les requêtes qui modifient des données (POST, PUT, PATCH, DELETE)
 * sont bloquées, sauf celles listées dans config('demo.allowed_routes').
 * Sur ces routes autorisées, les champs de texte libre sont vidés.
 */
class DemoReadOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // Mode démo désactivé, ou simple consultation (GET / HEAD) : rien à faire
        if (! config('demo.enabled') || $request->isMethodSafe()) {
            return $next($request);
        }

        // Action autorisée (connexion, réponse à une proposition...) sans texte libre
        if ($request->routeIs(...config('demo.allowed_routes'))) {
            $request->merge(array_fill_keys(config('demo.stripped_fields'), null));

            return $next($request);
        }

        // Toute autre modification est bloquée
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Action désactivée en mode démo.'], 403);
        }

        return back()->withInput()->with('demo_blocked', true);
    }
}
