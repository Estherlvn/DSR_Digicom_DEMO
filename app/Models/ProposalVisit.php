<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProposalVisit extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_proposalVisit';

    public $timestamps = false; // car on utilise un champ personnalisé `visitDate`

    protected $fillable = [
        'proposal_id',
        'visitEmail',
        'visitDate',
    ];

    // Relation avec Proposal
    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }
}
