<?php

namespace App\Livewire\Pp;

use App\Models\ProjectProposal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyProjectProposalSearch extends Component
{
    use FiltersProjectProposals, WithPagination;

    protected $listeners = [
        'pp-update' => '$refresh'
    ];

    public function render()
    {
        $user = Auth::user();
        $search = trim($this->searchProposal);
        $query = ProjectProposal::with(['dashboard', 'submitter'])
            ->when($search === '', fn ($query) => $query->where('user_id', $user->id))
            //Exclude pending
            ->where('status_stage3', '!=', 'pending')
            //Wrap ALL search conditions together
            ->when($search !== '', function($q) use ($search) {
                $q->where(function($q) use ($search) {
                    $q->matchingProposalText($search)
                        ->orWhere('id',   'like', "%{$search}%")
                        ->orWhereHas('dashboard', function($q2) use ($search) {
                            $q2->whereRaw('LOWER(state) LIKE LOWER(?)', ["%{$search}%"]);
                    });
                });
            });

        $proposals = $this->filterProposals($query)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.pp.my-project-proposal-search',
        ['proposals' => $proposals]);
    }
}
