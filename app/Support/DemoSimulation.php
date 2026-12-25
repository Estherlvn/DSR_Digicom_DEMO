<?php

namespace App\Support;

use App\Models\Feedback;
use App\Models\Proposal;
use Illuminate\Support\Collection;

/**
 * Mode démo : réponses aux propositions "simulées".
 *
 * Quand un visiteur accepte ou refuse une proposition en démo, rien n'est
 * enregistré en base : la réponse est gardée dans SA session uniquement,
 * puis appliquée à l'affichage. Les autres visiteurs voient toujours
 * la proposition "en attente", et la base reste intacte.
 */
class DemoSimulation
{
    private const SESSION_KEY = 'demo_responses';

    public static function enabled(): bool
    {
        return (bool) config('demo.enabled');
    }

    /**
     * Mémorise la réponse du visiteur dans sa session.
     */
    public static function record(Proposal $proposal, string $status, ?string $appointment = null, ?string $feedbackChoice = null): void
    {
        session()->put(self::SESSION_KEY . '.' . $proposal->id, [
            'status' => $status,
            'appointment' => $appointment,
            'feedbackChoice' => $feedbackChoice,
            'date' => now()->toDateString(),
        ]);

        session()->flash('demo_simulated', true);
    }

    /**
     * Applique les réponses simulées à une proposition ou à une liste de propositions
     * (en mémoire seulement : les modèles ne sont jamais sauvegardés).
     */
    public static function apply(Proposal|Collection $proposals): Proposal|Collection
    {
        if (! self::enabled()) {
            return $proposals;
        }

        $responses = session(self::SESSION_KEY, []);

        $items = $proposals instanceof Proposal ? collect([$proposals]) : $proposals;

        foreach ($items as $proposal) {
            $response = $responses[$proposal->id] ?? null;

            if (! $response) {
                continue;
            }

            $proposal->proposalStatus = $response['status'];
            $proposal->appointment = $response['appointment'];

            if ($response['feedbackChoice']) {
                $proposal->setRelation('feedback', new Feedback([
                    'feedbackChoice' => $response['feedbackChoice'],
                    'feedbackDate' => $response['date'],
                    'comment' => null,
                ]));
            }
        }

        return $proposals;
    }
}
