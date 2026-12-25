<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Project;
use Livewire\Component;
use App\Models\Proposal;
use App\Models\Candidate;

class DashboardStats extends Component
{
    public $clientCount;
    public $projectCount;
    public $candidateCount;

    public $totalProposals;
    public $pendingProposals;
    public $acceptedProposals;
    public $refusedProposals;

    public function mount()
    {
        $this->clientCount = User::where('role', 'client')->count();
        $this->projectCount = Project::count();
        $this->candidateCount = Candidate::count();

        $this->totalProposals = Proposal::count();
        $this->pendingProposals = Proposal::where('proposalStatus', 'en attente')->count();
        $this->acceptedProposals = Proposal::where('proposalStatus', 'accepté')->count();
        $this->refusedProposals = Proposal::where('proposalStatus', 'refusé')->count();
    }

    public function render()
    {
        return view('livewire.dashboard-stats');
    }
}
