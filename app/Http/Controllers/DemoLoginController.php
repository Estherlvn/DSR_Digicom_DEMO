<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Connexion en un clic aux comptes de démo (page de connexion).
 * Disponible uniquement quand le mode démo est activé.
 */
class DemoLoginController extends Controller
{
    /**
     * "Je suis commercial" : connexion directe au compte admin de démo.
     */
    public function admin(Request $request): RedirectResponse
    {
        $admin = User::where('email', config('demo.accounts.admin'))->firstOrFail();

        return $this->loginAs($request, $admin);
    }

    /**
     * "Je suis client" : choix parmi les entreprises clientes de la plateforme.
     */
    public function clients(): View
    {
        $clients = User::where('role', 'client')
            ->withCount([
                'proposalsReviewed',
                'proposalsReviewed as pending_count' => fn ($query) => $query->where('proposalStatus', 'en attente'),
            ])
            ->orderBy('name')
            ->get();

        return view('demo.clients', ['clients' => $clients]);
    }

    /**
     * Connexion au compte du client choisi.
     */
    public function client(Request $request, User $client): RedirectResponse
    {
        abort_unless($client->role === 'client', 404);

        return $this->loginAs($request, $client);
    }

    private function loginAs(Request $request, User $user): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route(
            $user->role === 'admin' ? 'dashboard' : 'client.proposals.index'
        );
    }
}
