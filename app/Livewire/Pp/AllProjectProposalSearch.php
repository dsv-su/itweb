<?php

namespace App\Livewire\Pp;

use App\Models\ProjectProposal;
use App\Services\Awaiting\AwaitingDashboard;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class AllProjectProposalSearch extends Component
{
    use FiltersProjectProposals, WithPagination;

    public $review = false;
    public $resume = false;
    public bool $hideDenied = false;
    public bool $hideArchived = true;

    protected $listeners = [
        'pp-update' => '$refresh'
    ];

    public function updatedswitchDenied()
    {
        $this->hideDenied = !$this->hideDenied;
    }

    public function fetchProposals()
    {
        $search = trim($this->searchProposal);

        $query = ProjectProposal::with(['dashboard', 'submitter'])
            ->where('status_stage3', '!=', 'pending')
            ->when($search !== '', fn ($query) => $query->matchingProposalText($search))
            ->when($this->hideDenied, function($query) {
                $query->where('pp->status', '!=', 'denied');
            });

        return $this->filterProposals($query)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function render()
    {
        $user = Auth::user();
        $proposals = $this->fetchProposals();
        $reviewableProposalIds = (new AwaitingDashboard($user))->proposals();
        return view('livewire.pp.all-project-proposal-search',
            ['proposals' => $proposals, 'reviewableProposalIds' => $reviewableProposalIds]);
    }
}
