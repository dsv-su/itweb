<?php

namespace App\Services\Proposal;

use App\Models\ProjectProposal;
use App\Models\ResearchArea;
use App\Models\SettingsVice;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ProjectProposalPrepare
{
    public function prepareProjectProposalData(?string $id = null)
    {
        $unitheads = User::whereIn('id', SettingsVice::unitHeadIds(SettingsVice::first()))
            ->orderBy('unit')
            ->orderBy('name')
            ->get();
        $research_areas = ResearchArea::all();

        $proposal = $id
            ? ProjectProposal::firstOrNew(['id' => $id])
            : new ProjectProposal();

        $userId = Auth::id();

        if (! $proposal->exists) {
            $proposal->fill([
                'user_id' => $userId,
                'name' => '',
                'created' => now()->startOfDay()->timestamp,
                'status_stage1' => 'pending',
                'status_stage2' => 'pending',
                'status_stage3' => 'pending',
                'files' => [],
            ]);
            $proposal->save();
        }

        $previousUnitHeads = User::whereIn('id', Arr::wrap($proposal->pp['unit_head'] ?? []))
            ->whereNotIn('id', $unitheads->modelKeys())
            ->get()
            ->keyBy('id');

        return compact('unitheads', 'previousUnitHeads', 'research_areas', 'proposal');
    }
}
