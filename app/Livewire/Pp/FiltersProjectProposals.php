<?php

namespace App\Livewire\Pp;

use App\Models\FundingOrganization;
use App\Models\ResearchArea;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Session;

trait FiltersProjectProposals
{
    #[Session]
    public string $searchProposal = '';
    #[Session]
    public string $proposalStateFilter = '';
    #[Session]
    public string $fundingOrganization = '';
    #[Session]
    public string $researchSubject = '';
    #[Session]
    public string $coordinator = '';
    #[Session]
    public string $projectType = '';
    #[Session]
    public string $currency = '';
    #[Session]
    public string $createdFrom = '';
    #[Session]
    public string $createdTo = '';

    private const STATE_GROUPS = [
        'awaiting' => ['pending', 'submitted'],
        'processing' => ['complete', 'head_approved', 'fo_approved'],
        'returned' => ['head_returned', 'fo_returned', 'final_returned'],
        'approved' => ['final_approved', 'sent'],
        'granted' => ['granted'],
        'denied' => ['head_denied', 'fo_denied', 'final_denied', 'denied'],
    ];

    #[Computed]
    public function fundingOrganizations()
    {
        return FundingOrganization::query()->orderBy('name')->distinct()->pluck('name');
    }

    #[Computed]
    public function researchSubjects()
    {
        return ResearchArea::query()->orderBy('name')->distinct()->pluck('name');
    }

    #[Computed]
    public function proposalDateErrors(): array
    {
        return Validator::make(
            ['createdFrom' => $this->createdFrom, 'createdTo' => $this->createdTo],
            [
                'createdFrom' => ['nullable', 'date_format:Y-m-d'],
                'createdTo' => array_filter([
                    'nullable',
                    'date_format:Y-m-d',
                    $this->createdFrom !== '' ? 'after_or_equal:createdFrom' : null,
                ]),
            ],
            [],
            ['createdFrom' => 'start date', 'createdTo' => 'end date'],
        )->errors()->all();
    }

    public function updated($property): void
    {
        if (in_array($property, ['searchProposal', 'proposalStateFilter', 'fundingOrganization', 'researchSubject', 'coordinator', 'projectType', 'currency', 'createdFrom', 'createdTo'], true)) {
            $this->resetPage();
        }
    }

    public function clearProposalFilters(): void
    {
        $this->reset('searchProposal', 'proposalStateFilter', 'fundingOrganization', 'researchSubject', 'coordinator', 'projectType', 'currency', 'createdFrom', 'createdTo');
        $this->resetPage();
    }

    private function filterProposals(Builder $query): Builder
    {
        $states = self::STATE_GROUPS[$this->proposalStateFilter] ?? [];

        $query->when($states, fn ($query) => $query->whereHas('dashboard', fn ($dashboard) => $dashboard->whereIn('state', $states)))
            ->when($this->fundingOrganization !== '', fn ($query) => $query->where('pp->funding_organization', $this->fundingOrganization))
            ->when($this->researchSubject !== '', fn ($query) => $query->where('pp->research_area', $this->researchSubject))
            ->when(in_array($this->coordinator, ['yes', 'no'], true), fn ($query) => $query->where('pp->dsvcoordinating', $this->coordinator))
            ->when($this->projectType === 'eu', fn ($query) => $query->where('pp->eu', 'yes'))
            ->when($this->projectType === 'wallenberg', fn ($query) => $query->where('pp->eu_wallenberg', 'yes'))
            ->when(in_array($this->currency, ['sek', 'usd', 'eur'], true), fn ($query) => $query->where('pp->currency', $this->currency));

        if ($this->proposalDateErrors !== []) {
            return $query->whereRaw('1 = 0');
        }

        return $query
            ->when($this->createdFrom !== '', fn ($query) => $query->whereDate('created_at', '>=', $this->createdFrom))
            ->when($this->createdTo !== '', fn ($query) => $query->whereDate('created_at', '<=', $this->createdTo));
    }
}
