@extends('layouts.app')
@section('content')
    @nocache('dsvheader')
    @include('pp.partials.header')
    @include('pp.partials.breadcrumb')
    @include('pp.partials.flashmessage')
    @include('stats.partials.tabs')

    <section class="bg-white dark:bg-gray-900">
        <div class="max-w-6xl px-4 py-8 mx-auto lg:py-16">
            @include('stats.partials.heading')

            @if (!$hasChartData)
                <p class="mt-6 text-gray-700 dark:text-gray-300">No matching proposals for {{ $fromYear }}.</p>
            @else
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    Committed includes sent and granted proposals. Granted shows the funded subset.
                </p>

                <div class="mt-8 space-y-6">
                    @foreach ($comparisonCharts as $label => $comparisonChart)
                        @include('stats.partials.unit-chart', [
                            'heading' => $label,
                            'unitChart' => $comparisonChart,
                            'badge' => 'Proposals',
                            'note' => $label === 'DSV units'
                                ? 'Proposals linked to multiple DSV units count once in each linked unit.'
                                : null,
                        ])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
