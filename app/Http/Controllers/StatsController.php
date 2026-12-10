<?php

namespace App\Http\Controllers;

use App\Exports\StatsExport;
use App\Models\ProjectProposal;
use App\Services\Budget\ProposalUnitStats;
use App\Services\Budget\ReCalcBudget;
use App\Services\Stats\BreakdownCharts;
use App\Services\Stats\OverviewCharts;
use App\Services\Stats\PrincipalInvestigatorCharts;
use App\Services\Stats\ProposalOutcomeCharts;
use App\Services\Stats\StatsChartFactory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Statamic\View\View;

class StatsController extends Controller
{
    public function preapproved(Request $request)
    {
        return $this->show($request, false);
    }

    public function approved(Request $request)
    {
        return $this->show($request, true);
    }

    public function comparison(Request $request, ProposalUnitStats $stats, PrincipalInvestigatorCharts $investigators, StatsChartFactory $charts)
    {
        $validated = $request->validate([
            'download' => ['nullable', 'in:xlsx'],
            'year' => ['nullable', 'integer', 'between:1000,9999'],
            'unit_by' => ['nullable', 'in:approver,submitter'],
        ]);
        $fromYear = (int) ($validated['year'] ?? now()->year);
        $unitBy = $validated['unit_by'] ?? 'approver';
        $committed = ['sent', 'granted'];
        $granted = ['granted'];
        $committedInvestigators = $investigators->counts($fromYear, false);
        $comparisonCharts = [];
        if ($committedInvestigators !== []) {
            $comparisonCharts = [
                'Principal investigators' => $charts->proposalComparison(
                    'comparisonInvestigators',
                    $committedInvestigators,
                    $investigators->counts($fromYear, true),
                ),
                'Research subjects' => $charts->proposalComparison(
                    'comparisonResearchSubjects',
                    $stats->summary($fromYear, $committed, 'research_area')['counts'],
                    $stats->summary($fromYear, $granted, 'research_area')['counts'],
                ),
                'DSV units' => $charts->proposalComparison(
                    'comparisonUnits',
                    $stats->counts($fromYear, $committed, $unitBy === 'submitter'),
                    $stats->counts($fromYear, $granted, $unitBy === 'submitter'),
                ),
            ];
        }

        if (($validated['download'] ?? null) === 'xlsx') {
            abort_unless($comparisonCharts !== [], 404, 'No chart data available for this selection.');

            return Excel::download(
                new StatsExport(['comparisonCharts' => $comparisonCharts, 'unitBy' => $unitBy], false, 'comparison', $fromYear),
                'proposal-stats-committed-and-granted-'.$fromYear.'.xlsx'
            );
        }

        return (new View)->template('stats.proposal_comparison')->layout('mylayout')->with([
            'fromYear' => $fromYear,
            'unitBy' => $unitBy,
            'years' => $this->availableYears($fromYear),
            'breadcrumb' => 'Stats',
            'canViewBudgetSummary' => $this->canViewBudgetSummary($request),
            'title' => 'Committed & Granted',
            'hasChartData' => $comparisonCharts !== [],
            'comparisonCharts' => $comparisonCharts,
        ]);
    }

    public function budget(Request $request, ProposalUnitStats $stats)
    {
        abort_unless($this->canViewBudgetSummary($request), 403);

        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'between:1000,9999'],
            'unit_by' => ['nullable', 'in:approver,submitter'],
        ]);
        $fromYear = (int) ($validated['year'] ?? now()->year);
        $unitBy = $validated['unit_by'] ?? 'approver';
        $committed = $stats->summary($fromYear, ['sent', 'granted'], 'unit', $unitBy === 'submitter');
        $granted = $stats->summary($fromYear, ['granted'], 'unit', $unitBy === 'submitter');

        return (new View)->template('stats.proposal_budgets')->layout('mylayout')->with([
            'fromYear' => $fromYear,
            'unitBy' => $unitBy,
            'years' => $this->availableYears($fromYear),
            'breadcrumb' => 'Stats',
            'canViewBudgetSummary' => true,
            'title' => 'Budget summary',
            'committed' => $committed,
            'granted' => $granted,
        ]);
    }

    public function recalcBudget(bool $redirect = true)
    {
        $calc = new ReCalcBudget;
        $calc->scan();

        if ($redirect) {
            return redirect()->back();
        }

        return null;
    }

    private function show(Request $request, bool $granted)
    {
        $validated = $request->validate([
            'download' => ['nullable', 'in:xlsx'],
            'year' => ['nullable', 'integer', 'between:1000,9999'],
            'unit_by' => ['nullable', 'in:approver,submitter'],
            'breakdown' => ['nullable', 'in:overview,unit,research_area,budget'],
        ]);
        $breakdown = $validated['breakdown'] ?? 'overview';
        $canViewBudgetSummary = $this->canViewBudgetSummary($request);
        $fromYear = (int) ($validated['year'] ?? now()->year);
        $unitBy = $validated['unit_by'] ?? 'approver';
        if ($breakdown === 'budget') {
            abort_unless($canViewBudgetSummary, 403);
            abort_if(($validated['download'] ?? null) === 'xlsx', 404, 'No chart data available for this selection.');

            return redirect()->route('pp.stats.budget', ['year' => $fromYear, 'unit_by' => $unitBy]);
        }

        $years = $this->availableYears($fromYear);
        $data = [
            'fromYear' => $fromYear,
            'unitBy' => $unitBy,
            'years' => $years,
            'breadcrumb' => 'Stats',
            'canViewBudgetSummary' => $canViewBudgetSummary,
        ];

        $download = ($validated['download'] ?? null) === 'xlsx';
        $states = $granted ? ['granted'] : ['sent', 'granted'];

        if ($breakdown === 'overview' && ! $granted) {
            $data += app(ProposalOutcomeCharts::class)->build($fromYear, $download);
        }

        if ($breakdown !== 'overview') {
            // Sent breakdowns include subsequent grants, but not internal approvals.
            $summary = app(ProposalUnitStats::class)->summary($fromYear, $states, $breakdown, $unitBy === 'submitter');
            $data += app(BreakdownCharts::class)->build($summary, $granted, $breakdown);
            $template = 'stats.proposal_units';
        } else {
            $budget = app(ReCalcBudget::class)->scan($fromYear);
            $template = $granted ? 'stats.proposal_approved' : 'stats.proposal_stats';
            if ($budget->preapproved_total <= 0) {
                $template = 'stats.unavailable';
                $data['breadcrumb'] = 'Stats are unavailable';
            } else {
                $data['chart'] = app(OverviewCharts::class)->build($budget, $granted, $download);
            }
        }

        if ($breakdown !== 'overview') {
            $investigators = app(PrincipalInvestigatorCharts::class);
            $data['investigatorChart'] = $investigators->grouped($summary['investigators']);
            $data['coInvestigatorChart'] = $investigators->grouped($summary['co_investigators'], 'barChartCoInvestigatorsGrouped');
            $data['investigatorBudgetCharts'] = $investigators->budgets($summary['investigator_budgets']);
        } elseif ($template !== 'stats.unavailable') {
            $investigators = app(PrincipalInvestigatorCharts::class);
            $data['investigatorChart'] = $investigators->build($fromYear, $granted);
            $data['coInvestigatorChart'] = $investigators->coInvestigators($fromYear, $granted);
        }

        $hasChartData = isset($data['pipelineChart'])
            || ($template !== 'stats.unavailable' && ($breakdown === 'overview' || ! empty($data['counts'])));

        if ($download) {
            abort_unless($hasChartData, 404, 'No chart data available for this selection.');

            return Excel::download(
                new StatsExport($data, $granted, $breakdown, $fromYear),
                'proposal-stats-'.($granted ? 'granted' : 'committed').'-'.$fromYear.'-'.$breakdown.'.xlsx'
            );
        }

        $data['hasChartData'] = $hasChartData;

        return (new View)->template($template)->layout('mylayout')->with($data);
    }

    private function canViewBudgetSummary(Request $request): bool
    {
        $user = $request->user();

        return $user && ($user->isSuperAdmin() || $user->isVice());
    }

    private function availableYears(int $selectedYear): array
    {
        return ProjectProposal::query()
            ->whereNotNull('pp->submission_deadline')
            ->pluck('pp->submission_deadline as submission_deadline')
            ->filter(fn ($deadline) => is_string($deadline) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline))
            ->map(fn ($deadline) => (int) substr($deadline, 0, 4))
            ->push(now()->year, $selectedYear)
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }
}
