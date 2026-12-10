<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StatsExport implements WithMultipleSheets
{
    public function __construct(private array $data, private bool $granted, private string $breakdown, private int $year) {}

    public function sheets(): array
    {
        $unitContext = ($this->data['unitBy'] ?? 'approver') === 'submitter'
            ? 'Units are based on the proposal submitter’s recorded unit'
            : 'Units are based on approving unit heads’ units (proposals may appear in multiple units)';

        if ($this->breakdown === 'comparison') {
            $context = 'Submission deadlines in '.$this->year.' | Committed includes sent and granted proposals';
            $sheets = [];
            foreach ($this->data['comparisonCharts'] as $title => $chart) {
                $sheetContext = $title === 'DSV units'
                    ? $context.' | '.$unitContext
                    : $context;
                $sheets[] = new StatsChartSheet($title, $chart, $sheetContext, count($sheets) + 1);
            }

            return $sheets;
        }

        $charts = [];
        if ($this->breakdown === 'overview' && isset($this->data['chart'])) {
            $overview = $this->data['chart'];
            if ($this->granted) {
                foreach (['sek', 'eur', 'usd'] as $currency) {
                    $charts['Granted '.strtoupper($currency)] = $overview['researchsubject_granted_'.$currency];
                    $charts['Cofinancing '.strtoupper($currency)] = $overview['researchsubject_promised_'.$currency];
                }
            } else {
                $charts['Proposals by subject'] = $overview['researchsubject_preapproved'];
                $charts['Committed budget'] = $overview['researchsubject_committed_budget'];
                $charts['PhD years'] = $overview['researchsubject_phd'];
                $charts['Funding agency'] = $overview['agency'];
            }
        } elseif ($this->breakdown !== 'overview') {
            $charts['Proposals by group'] = $this->data['chart'];
            foreach (['budgetCharts' => 'Requested budget', 'cofinancingCharts' => 'Cofinancing promised'] as $key => $title) {
                foreach ($this->data[$key] as $chart) {
                    $charts[$title] = $chart;
                }
            }
            $charts['PhD years'] = $this->data['phdChart'];
            $charts['Funding agency'] = $this->data['agencyChart'];
        }
        if (isset($this->data['investigatorChart'])) {
            $charts['Principal investigators'] = $this->data['investigatorChart'];
        }
        if (isset($this->data['coInvestigatorChart'])) {
            $charts['Co-investigators'] = $this->data['coInvestigatorChart'];
        }
        if ($this->breakdown !== 'overview') {
            foreach ($this->data['investigatorBudgetCharts'] as $currency => $chart) {
                $charts['Investigator budget '.strtoupper($currency)] = $chart;
            }
        }

        $context = ($this->granted ? 'Granted' : 'Committed').' proposals | Submission deadlines in '.$this->year.' | '.match ($this->breakdown) {
            'unit' => $unitContext,
            'research_area' => 'Per research subject',
            default => 'Overview',
        };
        $sheets = [];
        foreach ($charts as $title => $chart) {
            $headings = $title === 'Co-investigators' && $this->breakdown !== 'overview'
                ? [$this->breakdown === 'unit' ? 'Unit' : 'Research subject', 'Co-investigator', 'Proposals']
                : null;
            $sheets[] = new StatsChartSheet($title, $chart, $context, count($sheets) + 1, $headings);
        }

        if (isset($this->data['pipelineChart'])) {
            $sheets[] = new StatsChartSheet('Proposal by deadline year', $this->data['pipelineChart'], 'All submission deadline years', count($sheets) + 1);
            $sheets[] = new StatsChartSheet('Funding agency success', $this->data['agencySuccessChart'], 'Submission deadlines in '.$this->year.' | Granted ÷ decided', count($sheets) + 1);
        }

        return $sheets;
    }
}
