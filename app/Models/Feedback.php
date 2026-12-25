<?php

namespace App\Models;

use App\Models\Proposal;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    /**
     * Raisons de refus possibles (valeur en base => libellé affiché).
     * Source unique utilisée pour la validation et l'affichage.
     */
    public const CHOICES = [
        'disponibilite_incompatible' => 'Disponibilité incompatible',
        'competence_inadequate' => 'Compétences techniques inadéquates',
        'trop_cher' => 'Candidat trop cher',
        'poste_pourvu' => 'Le poste a déjà été pourvu',
        'autre' => 'Autre raison',
    ];

    protected $fillable = [
        'proposal_id',
        'feedbackDate',
        'feedbackChoice',
        'comment',
    ];

    // Relation avec Proposal
    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    // Traduire les choix "feedbacks" en chaine de caractere lisible
    public function getReadableChoiceAttribute(): string
    {
        return self::CHOICES[$this->feedbackChoice] ?? ucfirst($this->feedbackChoice);
    }
}
