<?php

namespace App\Policies;

use App\Models\Proposal;
use App\Models\User;

class ProposalPolicy
{
    /**
     * Un client ne peut consulter que les propositions qui lui sont adressées.
     */
    public function view(User $user, Proposal $proposal): bool
    {
        return $user->role === 'client'
            && (int) $proposal->reviewed_by === $user->id;
    }

    /**
     * Un client ne peut répondre (accepter / refuser) qu'à ses propres
     * propositions, et une seule fois : tant qu'elles sont "en attente".
     */
    public function respond(User $user, Proposal $proposal): bool
    {
        return $this->view($user, $proposal)
            && $proposal->proposalStatus === 'en attente';
    }
}
