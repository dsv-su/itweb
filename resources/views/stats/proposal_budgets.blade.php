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

            @if (!$totals)
                <p class="mt-6 text-gray-700 dark:text-gray-300">No matching proposals for {{ $fromYear }}.</p>
            @else
                @php
                    $columns = [
                        'project' => 'Requested project budget',
                        'dsv' => 'Requested DSV budget',
                        'cofinancing_needed' => 'Cofinancing needed',
                    ];
                    if ($granted) {
                        $columns += [
                            'granted' => 'Granted DSV funding',
                            'cofinanced_promised' => 'Cofinancing promised',
                        ];
                    }
                @endphp
                <div class="mt-8 overflow-x-auto">
                    <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                        <caption class="mb-3 text-left text-lg font-semibold text-gray-900 dark:text-white">Budget totals</caption>
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left">Currency</th>
                                @foreach ($columns as $label)
                                    <th scope="col" class="px-4 py-3 text-right">{{ $label }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($totals as $currency => $amounts)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th scope="row" class="px-4 py-3 text-left">{{ $currency }}</th>
                                    @foreach ($columns as $key => $label)
                                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">{{ number_format($amounts[$key], 2) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8 overflow-x-auto">
                    <table class="w-full text-sm text-gray-700 dark:text-gray-300">
                        <caption class="mb-3 text-left text-lg font-semibold text-gray-900 dark:text-white">Requested DSV budget by unit</caption>
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left">Unit</th>
                                @foreach ($unitBudgets as $currency => $amounts)
                                    <th scope="col" class="px-4 py-3 text-right">{{ $currency }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($units as $unit)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <th scope="row" class="px-4 py-3 text-left">{{ $unit }}</th>
                                    @foreach ($unitBudgets as $amounts)
                                        <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">{{ number_format($amounts[$unit], 2) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    A proposal linked to multiple units contributes its full requested DSV budget to each unit. The budget totals count each proposal once.
                </p>
            @endif
        </div>
    </section>
@endsection
