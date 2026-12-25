<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Proposal;
use App\Support\DemoSimulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ClientFeedbackController extends Controller
{
    public function store(Request $request, Proposal $proposal)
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
            'feedbackChoice' => 'required|in:' . implode(',', array_keys(Feedback::CHOICES)),
            'comment' => 'nullable|string|max:1000',
        ]);

        // Mode démo : réponse simulée (session du visiteur), rien n'est enregistré
        if (DemoSimulation::enabled()) {
            DemoSimulation::record($proposal, 'refusé', feedbackChoice: $validated['feedbackChoice']);

            return redirect()->route('client.proposals.show', $proposal);
        }

        Feedback::create([
            'proposal_id'    => $proposal->id,
            'feedbackDate'   => now(),
            'feedbackChoice' => $validated['feedbackChoice'],
            'comment'        => $validated['comment'],
        ]);

        // MAJ du statut de la proposition
        $proposal->update([
            'proposalStatus' => 'refusé',
        ]);

        return redirect()->route('client.proposals.show', $proposal)
            ->with('success', 'Votre feedback a bien été enregistré.');
    }
}
