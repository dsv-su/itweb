<section class="bg-white dark:bg-gray-900">
    <div class="max-w-6xl px-4 py-4 mx-auto">
        <nav aria-label="Statistics" class="flex flex-wrap gap-1 border-b border-gray-200 dark:border-gray-700">
            <a href="{{ route('pp.stats.committed', ['year' => $fromYear, 'unit_by' => $unitBy, 'breakdown' => request('breakdown', 'overview')]) }}"
               @if (request()->routeIs('pp.stats.committed')) aria-current="page" @endif
               class="-mb-px inline-flex min-h-11 items-center gap-2 rounded-t-lg border px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500
                   {{ request()->routeIs('pp.stats.committed') ? 'border-gray-200 border-b-white bg-white text-blue-700 dark:border-gray-700 dark:border-b-gray-900 dark:bg-gray-900 dark:text-blue-300' : 'border-gray-200 bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                Committed [{{$fromYear}}]
            </a>

            <a href="{{ route('pp.stats.approved', ['year' => $fromYear, 'unit_by' => $unitBy, 'breakdown' => request('breakdown', 'overview')]) }}"
               @if (request()->routeIs('pp.stats.approved')) aria-current="page" @endif
               class="-mb-px inline-flex min-h-11 items-center gap-2 rounded-t-lg border px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500
                   {{ request()->routeIs('pp.stats.approved') ? 'border-gray-200 border-b-white bg-white text-blue-700 dark:border-gray-700 dark:border-b-gray-900 dark:bg-gray-900 dark:text-blue-300' : 'border-gray-200 bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                Granted [{{$fromYear}}]
            </a>
            <a href="{{ route('pp.stats.comparison', ['year' => $fromYear, 'unit_by' => $unitBy]) }}"
               @if (request()->routeIs('pp.stats.comparison')) aria-current="page" @endif
               class="-mb-px inline-flex min-h-11 items-center gap-2 rounded-t-lg border px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500
                   {{ request()->routeIs('pp.stats.comparison') ? 'border-gray-200 border-b-white bg-white text-blue-700 dark:border-gray-700 dark:border-b-gray-900 dark:bg-gray-900 dark:text-blue-300' : 'border-gray-200 bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                Committed &amp; Granted
            </a>
            @if ($canViewBudgetSummary)
                <a href="{{ route('pp.stats.budget', ['year' => $fromYear, 'unit_by' => $unitBy]) }}"
                   @if (request()->routeIs('pp.stats.budget')) aria-current="page" @endif
                   class="-mb-px inline-flex min-h-11 items-center gap-2 rounded-t-lg border px-3 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-blue-500
                       {{ request()->routeIs('pp.stats.budget') ? 'border-gray-200 border-b-white bg-white text-blue-700 dark:border-gray-700 dark:border-b-gray-900 dark:bg-gray-900 dark:text-blue-300' : 'border-gray-200 bg-gray-50 text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white' }}">
                    Budget Summary
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="5" y="10" width="14" height="11" rx="2" />
                        <path d="M8 10V7a4 4 0 1 1 8 0v3" />
                    </svg>
                    <span class="sr-only">(Restricted to vice heads and superusers)</span>
                </a>
            @endif
        </nav>
        @if (request()->routeIs('pp.stats.committed', 'pp.stats.approved'))
            @include('stats.partials.subtabs')
        @endif
        @include('stats.partials.controls')
    </div>
</section>
