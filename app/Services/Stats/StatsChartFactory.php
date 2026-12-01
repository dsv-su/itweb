<?php

namespace App\Services\Stats;

use IcehouseVentures\LaravelChartjs\Builder;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;

/** Shared bar sizing and dataset styling; callers add chart-specific axis options */
class StatsChartFactory
{
    public function proposalComparison(string $name, array $committed, array $granted): Builder
    {
        $labels = array_keys($committed + $granted);
        $height = max(240, count($labels) * 42 + 80);

        return Chartjs::build()
            ->name($name)
            ->type('bar')
            ->size(['width' => 1000, 'height' => $height])
            ->labels(array_map('strval', $labels))
            ->datasets([
                [
                    'label' => 'Committed',
                    'data' => array_map(fn ($label) => $committed[$label] ?? 0, $labels),
                    'backgroundColor' => '#2563eb',
                    'maxBarThickness' => 18,
                ],
                [
                    'label' => 'Granted',
                    'data' => array_map(fn ($label) => $granted[$label] ?? 0, $labels),
                    'backgroundColor' => '#16803c',
                    'maxBarThickness' => 18,
                ],
            ])
            ->options([
                'indexAxis' => 'y',
                'aspectRatio' => 1000 / $height,
                'plugins' => ['legend' => ['position' => 'bottom']],
                'scales' => [
                    'x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
                    'y' => ['ticks' => ['autoSkip' => false]],
                ],
            ]);
    }

    // Labels and data must have matching positions; the name identifies the canvas
    public function bar(string $name, array $labels, string $label, array $data, string $color): Builder
    {
        return Chartjs::build()
            ->name($name)
            ->type('bar')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labels)
            ->datasets([
                [
                    'label' => $label,
                    'backgroundColor' => $color,
                    'borderWidth' => 1,
                    'data' => $data,
                    'categoryPercentage' => 0.6,
                    'barPercentage' => 0.6,
                    'yAxisID' => 'y-left',
                ],
            ]);
    }

    public function currencyBar(string $name, array $labels, array $currencies): Builder
    {
        $colors = ['SEK' => '#16803c', 'EUR' => '#2563eb', 'USD' => '#9333ea'];
        $datasets = [];
        foreach ($currencies as $currency => $values) {
            $hue = fmod(count($datasets) * 137.508, 360);
            $datasets[] = [
                'label' => $currency,
                'data' => $values,
                'backgroundColor' => $colors[$currency] ?? "hsl($hue, 65%, 50%)",
                'yAxisID' => 'y-left',
            ];
        }

        return Chartjs::build()
            ->name($name)
            ->type('bar')
            ->size(['width' => 400, 'height' => 200])
            ->labels($labels)
            ->datasets($datasets)
            ->options(['scales' => ['y-left' => ['beginAtZero' => true]]]);
    }
}
