<?php

namespace App\Services\Stats;

use App\Models\Dashboard;
use App\Models\ProjectProposal;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

class ProposalOutcomeCharts
{
    public function build(int $year, bool $download): array
    {
        $states = ['sent' => 'Awaiting decision', 'denied' => 'Rejected', 'granted' => 'Granted'];
        // A decision takes precedence over a duplicate submission record.
        $outcomes = Dashboard::query()
            ->whereIn('state', array_keys($states))
            ->select('request_id')
            ->selectRaw("MAX(CASE state WHEN 'granted' THEN 3 WHEN 'denied' THEN 2 ELSE 1 END) as outcome")
            ->groupBy('request_id');

        $proposals = ProjectProposal::query()
            ->joinSub($outcomes, 'outcomes', 'outcomes.request_id', '=', 'project_proposals.id')
            ->get(['pp', 'outcome']);

        $outcomeStates = array_keys($states);
        $pipeline = [];
        $agencies = [];
        foreach ($proposals as $proposal) {
            $deadline = $proposal->pp['submission_deadline'] ?? '';
            if (! is_string($deadline) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/D', $deadline)) {
                continue;
            }

            $deadlineYear = (int) substr($deadline, 0, 4);
            $state = $outcomeStates[(int) $proposal->outcome - 1];
            $pipeline[$deadlineYear][$state] = ($pipeline[$deadlineYear][$state] ?? 0) + 1;

            if ($deadlineYear === $year) {
                $agency = trim((string) ($proposal->pp['funding_organization'] ?? '')) ?: 'Unknown funding agency';
                $agencies[$agency][$state] = ($agencies[$agency][$state] ?? 0) + 1;
            }
        }

        if ($pipeline === []) {
            return [];
        }

        ksort($pipeline);
        ksort($agencies, SORT_NATURAL | SORT_FLAG_CASE);

        $datasets = [];
        $colors = ['sent' => '#64748b', 'denied' => '#b45309', 'granted' => '#047857'];
        foreach ($states as $state => $label) {
            $datasets[] = [
                'label' => $label,
                'data' => array_column(array_map(fn ($counts) => $counts + [$state => 0], $pipeline), $state),
                'backgroundColor' => $colors[$state],
            ];
        }

        $pipelineChart = Chartjs::build()
            ->name('barChartProposalPipeline')
            ->type('bar')
            ->size(['width' => 900, 'height' => 350])
            ->labels(array_map('strval', array_keys($pipeline)))
            ->datasets($datasets)
            ->options([
                'scales' => [
                    'x' => ['stacked' => true],
                    'y' => ['stacked' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0]],
                ],
            ]);

        $labels = [];
        $grants = [];
        $decisions = [];
        $pending = [];
        $rates = [];
        foreach ($agencies as $agency => $counts) {
            $granted = $counts['granted'] ?? 0;
            $decided = $granted + ($counts['denied'] ?? 0);
            $awaiting = $counts['sent'] ?? 0;
            $labels[] = $download ? (string) $agency : "$agency ($granted/$decided granted, $awaiting awaiting)";
            $grants[] = $granted;
            $decisions[] = $decided;
            $pending[] = $awaiting;
            $rates[] = $decided > 0 ? round(100 * $granted / $decided, 1) : null;
        }

        $datasets = [['label' => 'Success rate (%)', 'data' => $rates, 'backgroundColor' => '#047857']];
        if ($download) {
            $datasets[] = ['label' => 'Granted', 'data' => $grants];
            $datasets[] = ['label' => 'Decided', 'data' => $decisions];
            $datasets[] = ['label' => 'Awaiting decision', 'data' => $pending];
        }

        $height = max(280, count($labels) * 34 + 100);
        $agencySuccessChart = Chartjs::build()
            ->name('barChartFundingAgencySuccess')
            ->type('bar')
            ->size(['width' => 1000, 'height' => $height])
            ->labels($labels)
            ->datasets($datasets)
            ->options([
                'indexAxis' => 'y',
                'aspectRatio' => 1000 / $height,
                'plugins' => ['legend' => ['display' => false]],
                'scales' => [
                    'x' => ['min' => 0, 'max' => 100, 'title' => ['display' => true, 'text' => 'Success rate (%)']],
                    'y' => ['ticks' => ['autoSkip' => false]],
                ],
            ]);

        return compact('pipelineChart', 'agencySuccessChart');
    }
}
