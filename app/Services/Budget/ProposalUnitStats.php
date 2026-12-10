<?php

namespace App\Services\Budget;

use App\Models\Dashboard;
use App\Models\ProjectProposal;
use App\Models\User;
use Illuminate\Support\Arr;

class ProposalUnitStats
{
    public function counts(int $year, array $states, bool $bySubmitter = false): array
    {
        return $this->summary($year, $states, 'unit', $bySubmitter)['counts'];
    }

    public function summary(int $year, array $states, string $breakdown = 'unit', bool $bySubmitter = false): array
    {
        $proposals = ProjectProposal::query()
            ->whereIn('id', Dashboard::query()->select('request_id')->whereIn('state', $states))
            ->where('pp->submission_deadline', '>=', "$year-01-01")
            ->where('pp->submission_deadline', '<=', "$year-12-31")
            ->get(['pp', 'user_id']);

        $units = collect();
        if ($breakdown === 'unit') {
            $userIds = $proposals->flatMap(fn ($proposal) => $this->unitUserIds($proposal, $bySubmitter))
                ->filter()->unique()->values();
            $units = User::query()->whereIn('id', $userIds)->pluck('unit', 'id');
        }
        $counts = [];
        $phdYears = [];
        $budgets = [];
        $budgetTotals = [];
        $cofinancing = [];
        $agencies = [];
        $investigators = [];
        $coInvestigators = [];
        $investigatorBudgets = [];

        foreach ($proposals as $proposal) {
            if ($breakdown === 'research_area') {
                $proposalUnits = collect([trim((string) ($proposal->pp['research_area'] ?? '')) ?: 'Unknown research subject']);
            } else {
                // Count a proposal once per distinct unit.
                $proposalUnits = collect($this->unitUserIds($proposal, $bySubmitter))
                    ->map(fn ($id) => trim((string) ($units[$id] ?? '')) ?: 'Unknown unit')
                    ->unique();
                if ($proposalUnits->isEmpty()) {
                    $proposalUnits->push('Unknown unit');
                }
            }
            $phdAmount = (float) ($proposal->pp['budget_phd'] ?? 0);
            $currency = strtoupper($proposal->pp['currency'] ?? 'sek');
            $amount = (float) ($proposal->pp['budget_dsv'] ?? 0);
            $cofinancingAmount = (float) ($proposal->pp['cofinancing_needed'] ?? 0);
            $budgetTotals[$currency] ??= [
                'project' => 0.0,
                'dsv' => 0.0,
                'cofinancing_needed' => 0.0,
                'granted' => 0.0,
                'cofinanced_promised' => 0.0,
            ];
            $budgetTotals[$currency]['project'] += (float) ($proposal->pp['budget_project'] ?? 0);
            $budgetTotals[$currency]['dsv'] += $amount;
            $budgetTotals[$currency]['cofinancing_needed'] += $cofinancingAmount;
            $budgetTotals[$currency]['granted'] += (float) ($proposal->pp['granted'] ?? 0);
            $budgetTotals[$currency]['cofinanced_promised'] += (float) ($proposal->pp['cofinanced_promised'] ?? 0);
            $agency = trim((string) ($proposal->pp['funding_organization'] ?? '')) ?: 'Unknown funding agency';
            $investigator = trim((string) ($proposal->pp['principal_investigator'] ?? '')) ?: 'Unknown principal investigator';
            $coInvestigatorNames = $proposal->coInvestigatorNames();
            foreach ($proposalUnits as $unit) {
                foreach ($coInvestigatorNames as $name) {
                    $coInvestigators[$unit][$name] = ($coInvestigators[$unit][$name] ?? 0) + 1;
                }
                $investigatorBudgets[$currency][$unit][$investigator] = ($investigatorBudgets[$currency][$unit][$investigator] ?? 0) + $amount;
                $investigators[$unit][$investigator] = ($investigators[$unit][$investigator] ?? 0) + 1;
                $agencies[$agency][$unit] = ($agencies[$agency][$unit] ?? 0) + 1;
                $phdYears[$unit] = ($phdYears[$unit] ?? 0) + $phdAmount;
                $counts[$unit] = ($counts[$unit] ?? 0) + 1;
                $cofinancing[$currency][$unit] = ($cofinancing[$currency][$unit] ?? 0) + $cofinancingAmount;
                $budgets[$currency][$unit] = ($budgets[$currency][$unit] ?? 0) + $amount;
            }
        }

        ksort($counts, SORT_NATURAL | SORT_FLAG_CASE);
        $phdYears = array_replace(array_fill_keys(array_keys($counts), 0.0), $phdYears);

        ksort($budgets);
        ksort($budgetTotals);
        foreach ($budgets as $currency => $amounts) {
            $budgets[$currency] = array_replace(array_fill_keys(array_keys($counts), 0.0), $amounts);
        }

        ksort($cofinancing);
        foreach ($cofinancing as $currency => $amounts) {
            $cofinancing[$currency] = array_replace(array_fill_keys(array_keys($counts), 0.0), $amounts);
        }

        ksort($agencies, SORT_NATURAL | SORT_FLAG_CASE);
        foreach ($agencies as $agency => $unitCounts) {
            $agencies[$agency] = array_replace(array_fill_keys(array_keys($counts), 0), $unitCounts);
        }

        // Group investigators using the same distinct unit membership as other charts.
        $investigators = $this->sortInvestigatorCounts($investigators);
        $coInvestigators = $this->sortInvestigatorCounts($coInvestigators);

        // Align all currencies with the count chart so unit colors and rows stay consistent.
        ksort($investigatorBudgets);
        foreach ($investigatorBudgets as $currency => $amounts) {
            $aligned = [];
            foreach ($investigators as $unit => $names) {
                $aligned[$unit] = array_replace(array_fill_keys(array_keys($names), 0.0), $amounts[$unit] ?? []);
            }
            $investigatorBudgets[$currency] = $aligned;
        }

        return ['counts' => $counts, 'budgets' => $budgets, 'budget_totals' => $budgetTotals, 'agencies' => $agencies, 'cofinancing' => $cofinancing, 'phd_years' => $phdYears, 'investigators' => $investigators, 'investigator_budgets' => $investigatorBudgets, 'co_investigators' => $coInvestigators];
    }

    private function unitUserIds(ProjectProposal $proposal, bool $bySubmitter): array
    {
        return $bySubmitter
            ? Arr::wrap($proposal->user_id)
            : Arr::wrap($proposal->pp['unit_head'] ?? []);
    }

    private function sortInvestigatorCounts(array $groups): array
    {
        ksort($groups, SORT_NATURAL | SORT_FLAG_CASE);
        foreach ($groups as $group => $counts) {
            ksort($counts, SORT_NATURAL | SORT_FLAG_CASE);
            $groups[$group] = $counts;
        }

        return $groups;
    }
}
