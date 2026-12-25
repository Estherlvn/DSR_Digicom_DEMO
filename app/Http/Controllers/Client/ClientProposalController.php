<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Support\DemoSimulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ClientProposalController extends Controller
{
    // Afficher les propositions du Client
    public function index()
    {
        $proposals = Proposal::with(['project', 'candidate'])
            ->where('reviewed_by', Auth::id())
            ->get();

        // Mode démo : affiche les réponses simulées du visiteur
        DemoSimulation::apply($proposals);

        $proposalsGroupedByProject = $proposals->groupBy('project.id');

        return view('client.proposals.index', [
            'proposals' => $proposals,
            'proposalsGroupedByProject' => $proposalsGroupedByProject,
        ]);
    }

    public function show(Proposal $proposal)
    {
        // Le client ne peut voir que ses propres propositions (voir ProposalPolicy)
        Gate::authorize('view', $proposal);

        DemoSimulation::apply($proposal);

        return view('client.proposals.show', [
            'proposal' => $proposal,
        ]);
    }

    // Enregistrer une date pour le rdv dans 'appointment'
    public function appointment(Request $request, Proposal $proposal)
    {
        // Ses propres propositions uniquement (sinon 403)
        Gate::authorize('view', $proposal);

        // Une seule réponse par proposition : si elle a déjà été traitée
        // (pour de vrai, ou simulée en mode démo), on revient simplement au détail
        DemoSimulation::apply($proposal);
        if (Gate::denies('respond', $proposal)) {
            return redirect()->route('client.proposals.show', $proposal)
                ->with('info', 'Vous avez déjà répondu à cette proposition.');
        }

        $validated = $request->validate([
            'appointment' => 'required|date|after:now',
        ]);

        // Mode démo : réponse simulée (session du visiteur), rien n'est enregistré
        if (DemoSimulation::enabled()) {
            DemoSimulation::record($proposal, 'accepté', appointment: $validated['appointment']);

            return redirect()->route('client.proposals.show', $proposal);
        }

        $proposal->update([
            'appointment' => $validated['appointment'],
            'proposalStatus' => 'accepté', // mettre à jour le statut de la proposition en même temps
        ]);

        return redirect()->route('client.proposals.show', $proposal)
            ->with('success', 'Le rendez-vous a été fixé avec succès.');
    }
}
