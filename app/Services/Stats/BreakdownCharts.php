<?php

namespace App\Services\Stats;

use IcehouseVentures\LaravelChartjs\Builder;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

/** Chart presentation shared by the unit and research subject breakdowns */
class BreakdownCharts
{
    public function __construct(private StatsChartFactory $charts) {}

    public function build(array $summary, bool $granted, string $breakdown): array
    {
        // ProposalUnitStats supplies totals already filtered by year/state and grouped
        $groupLabel = $breakdown === 'research_area' ? 'research subject' : 'unit';
        $counts = $summary['counts'];
        $budgetCharts = $this->currencyCharts($summary['budgets'], 'barChartUnitBudget', array_keys($counts));
        $cofinancingCharts = $this->currencyCharts($summary['cofinancing'], 'barChartUnitCofinancing', array_keys($counts));
        $phdChart = $this->charts->bar(
            'barChartUnitPhdYears',
            array_keys($summary['phd_years']),
            'Committed PhD student years',
            array_values($summary['phd_years']),
            'rgba(234, 88, 12, 1)'
        )->options(['scales' => ['y-left' => ['beginAtZero' => true]]]);
        $agencyChart = $this->agencyChart($summary['agencies'], array_keys($counts));
        $title = ($granted ? 'Granted proposals per ' : 'Submitted proposals per ').$groupLabel;
        $description = $granted ? 'Proposals granted by the funder.' : 'Proposals sent to the funder, including those subsequently granted.';
        // Proposal counts use whole-number ticks; PhD years can be fractional.
        $chart = $this->charts->bar('barChartUnits', array_keys($counts), $granted ? 'Granted proposals' : 'Submitted proposals', array_values($counts), 'rgba(0, 123, 255, 1)')
            ->options(['scales' => ['y-left' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]]]);

        // These keys are the variables used by stats.proposal_units.
        return compact('counts', 'title', 'groupLabel', 'description', 'chart', 'budgetCharts', 'cofinancingCharts', 'phdChart', 'agencyChart');
    }

    private function currencyCharts(array $currencies, string $name, array $labels): array
    {
        if ($currencies === []) {
            return [];
        }

        $values = array_map(
            fn (array $amounts) => array_map(fn ($group) => $amounts[$group] ?? 0, $labels),
            $currencies
        );

        return [implode(' / ', array_keys($currencies)) => $this->charts->currencyBar($name, $labels, $values)];
    }

    private function agencyChart(array $agencies, array $labels): Builder
    {
        // Each agency becomes one colored segment in each groups stacked bar
        $agencyDatasets = [];
        foreach ($agencies as $agency => $unitCounts) {
            // Spread successive colors around as agencies are added
            $hue = fmod(count($agencyDatasets) * 137.508, 360);
            $agencyDatasets[] = [
                'label' => $agency,
                'data' => array_values($unitCounts),
                'backgroundColor' => "hsl($hue, 65%, 50%)",
                'yAxisID' => 'y-left',
            ];
        }

        return Chartjs::build()
            ->name('barChartUnitAgencies')
            ->type('bar')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labels)
            ->datasets($agencyDatasets)
            ->options(['scales' => [
                'x' => ['stacked' => true],
                'y-left' => ['stacked' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ]]);
    }
}
