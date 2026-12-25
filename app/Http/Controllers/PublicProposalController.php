<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Proposal;
use Illuminate\Http\Request;
use App\Models\ProposalVisit;
use App\Support\DemoSimulation;

class PublicProposalController extends Controller
{
    public function show(Request $request, string $token)
    {
        // Cherche la proposition avec son token haché
        $proposal = DemoSimulation::apply($this->findByToken($token, ['candidate', 'project', 'feedback']));

        // Si email non encore validé pour cette session, dirigé vers enter-email (vue blade)
        if (! $this->emailIsValidated($request, $token)) {
            return view('client.proposals.enter-email', [
                'proposalToken' => $token,
            ]);
        }

        // Sinon : affiche la proposition
        return view('client.proposals.public-show', [
            'proposal' => $proposal,
            'client' => $proposal->reviewedBy,
            'proposalToken' => $token, // on renvoie le token clair à la vue
        ]);
    }

    // VALIDATION et Enregistement EMAIL pour acces proposition
    public function validateEmail(Request $request, string $token)
    {
        $request->validate([
            'visit_email' => 'required|email|max:255',
        ]);

        $proposal = $this->findByToken($token);

        // Enregistrement de la visite (jamais en mode démo : on ne stocke pas l'e-mail des visiteurs)
        if (! config('demo.enabled')) {
            ProposalVisit::create([
                'proposal_id' => $proposal->id,
                'visitEmail' => $request->input('visit_email'),
                'visitDate' => now(),
            ]);
        }

        // Stockage temporaire dans la session pour éviter une double saisie
        $request->session()->put($this->sessionKey($token), true);

        return redirect()->route('client.proposals.public', $token);
    }

    // REFUSER UNE PROPOSITION
    public function refuse(Request $request, string $token)
    {
        $proposal = $this->findRespondableProposal($request, $token);

        // Valider le feedback
        $validated = $request->validate([
            'feedbackChoice' => 'required|in:' . implode(',', array_keys(Feedback::CHOICES)),
            'comment' => 'nullable|string|max:1000',
        ]);

        // Mode démo : réponse simulée (session du visiteur), rien n'est enregistré
        if (DemoSimulation::enabled()) {
            DemoSimulation::record($proposal, 'refusé', feedbackChoice: $validated['feedbackChoice']);

            return redirect()->route('client.proposals.public', $token);
        }

        // Met à jour le statut
        $proposal->update(['proposalStatus' => 'refusé']);

        // Crée un feedback associé
        Feedback::create([
            'proposal_id' => $proposal->id,
            'feedbackDate' => now(),
            'feedbackChoice' => $validated['feedbackChoice'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('client.proposals.public', $token)
            ->with('success', 'Merci pour votre retour.');
    }

    // ACCEPTER UNE PROPOSITION
    public function accept(Request $request, string $token)
    {
        $proposal = $this->findRespondableProposal($request, $token);

        // Valider la date/heure de rendez-vous
        $validated = $request->validate([
            'appointment' => 'required|date_format:Y-m-d\TH:i|after:now',
        ]);

        // Mode démo : réponse simulée (session du visiteur), rien n'est enregistré
        if (DemoSimulation::enabled()) {
            DemoSimulation::record($proposal, 'accepté', appointment: $validated['appointment']);

            return redirect()->route('client.proposals.public', $token);
        }

        // Met à jour le statut + rdv
        $proposal->update([
            'proposalStatus' => 'accepté',
            'appointment' => $validated['appointment'],
        ]);

        return redirect()->route('client.proposals.public', $token)
            ->with('success', 'Merci pour votre réponse. Nous avons bien enregistré le rendez-vous.');
    }

    /**
     * Retrouve une proposition à partir du token clair (stocké haché en base).
     */
    private function findByToken(string $token, array $with = []): Proposal
    {
        return Proposal::with($with)
            ->where('proposalToken', hash('sha256', $token))
            ->firstOrFail();
    }

    /**
     * Retrouve une proposition à laquelle on peut encore répondre :
     * e-mail validé dans la session ET proposition toujours "en attente".
     */
    private function findRespondableProposal(Request $request, string $token): Proposal
    {
        // Sans e-mail validé, on ne peut pas répondre (accès direct au POST bloqué)
        abort_unless($this->emailIsValidated($request, $token), 403);

        $proposal = DemoSimulation::apply($this->findByToken($token));

        // Empêche une double réponse (ex : double clic, retour arrière du navigateur)
        abort_unless($proposal->proposalStatus === 'en attente', 409, 'Cette proposition a déjà reçu une réponse.');

        return $proposal;
    }

    private function emailIsValidated(Request $request, string $token): bool
    {
        return $request->session()->has($this->sessionKey($token));
    }

    // Clé de session personnalisée
    private function sessionKey(string $token): string
    {
        return 'proposal_email_validated_' . $token;
    }
}
