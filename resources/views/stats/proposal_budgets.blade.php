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

            @if (!$committed['budget_totals'])
                <p class="mt-6 text-gray-700 dark:text-gray-300">No matching proposals for {{ $fromYear }}.</p>
            @else
                @php
                    $metrics = [
                        'project' => 'Requested project budget',
                        'dsv' => 'Requested DSV budget',
                        'cofinancing_needed' => 'Cofinancing needed',
                        'granted' => 'Granted DSV funding',
                        'cofinanced_promised' => 'Cofinancing promised',
                    ];
                @endphp
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    Committed includes sent and granted proposals. Granted shows the subset that received funding.
                </p>

                @foreach ($committed['budget_totals'] as $currency => $amounts)
                    <div class="mt-8 grid gap-6 lg:grid-cols-2">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                <caption class="mb-3 text-left text-lg font-semibold text-gray-900 dark:text-white">Budget totals ({{ $currency }})</caption>
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left">Budget</th>
                                        <th scope="col" class="px-4 py-3 text-right">Committed</th>
                                        <th scope="col" class="px-4 py-3 text-right">Granted</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($metrics as $key => $label)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <th scope="row" class="px-4 py-3 text-left">{{ $label }}</th>
                                            <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                {{ in_array($key, ['granted', 'cofinanced_promised'], true) ? '—' : number_format($amounts[$key], 2) }}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                {{ number_format($granted['budget_totals'][$currency][$key] ?? 0, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                                <caption class="mb-3 text-left text-lg font-semibold text-gray-900 dark:text-white">Requested DSV budget by unit ({{ $currency }})</caption>
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left">Unit</th>
                                        <th scope="col" class="px-4 py-3 text-right">Committed</th>
                                        <th scope="col" class="px-4 py-3 text-right">Granted</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($committed['budgets'][$currency] as $unit => $amount)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <th scope="row" class="px-4 py-3 text-left">{{ $unit }}</th>
                                            <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">{{ number_format($amount, 2) }}</td>
                                            <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                {{ number_format($granted['budgets'][$currency][$unit] ?? 0, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    A proposal linked to multiple units contributes its full requested DSV budget to each unit. The budget totals count each proposal once.
                </p>
            @endif
        </div>
    </section>
@endsection
