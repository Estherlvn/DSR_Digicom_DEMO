<?php
namespace App\Models;

use App\Models\Candidate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'project_id',
        'submitted_by',
        'reviewed_by',
        'proposalDate',
        'proposalStatus',
        'appointment',
        'proposalToken',
        'need'
    ];


    // Relations avec Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Relation avec Candidate
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    // Relation avec Feedback
    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }

    // Visites, acces à la proposition avec Email
    public function visits()
    {
        return $this->hasMany(ProposalVisit::class);
    }


}
