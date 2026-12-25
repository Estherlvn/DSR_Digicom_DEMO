<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $expectedRole): Response
    {
        // Cas 1 : utilisateur non connecté → redirection vers login
        if (!auth()->check()) {
            return redirect()->route('login')->withErrors([
                'access' => 'Vous devez être connecté pour accéder à cette page.'
            ]);
        }

        $user = auth()->user();

        // Cas 2 : rôle incorrect → redirection vers le bon espace selon son rôle réel
        if ($user->role !== $expectedRole) {
            return match ($user->role) {
                'admin' => redirect()->route('admin.projects.index'),
                'client' => redirect()->route('client.proposals.index'),
                default => abort(403, 'Accès interdit.')
            };
        }

        // Cas 3 : rôle correct → accès autorisé
        return $next($request);
    }
}
