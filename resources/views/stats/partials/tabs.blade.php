<section class="bg-white dark:bg-gray-900">
    <div class="max-w-6xl px-4 py-4 mx-auto">
        <div class="flex flex-col gap-3 border-b border-gray-200 dark:border-neutral-700 md:flex-row md:items-end md:justify-between">
            <nav aria-label="Statistics" class="flex flex-wrap gap-x-2">
                <a href="{{ route('pp.stats.committed', ['year' => $fromYear, 'breakdown' => request('breakdown', 'overview')]) }}"
                   class="{{ request()->routeIs('pp.stats.committed') ? 'text-blue-600 border-b-transparent' : 'text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-300' }}
                       -mb-px py-3 px-4 inline-flex items-center gap-2 bg-white text-sm font-medium text-center
                       border border-gray-200 rounded-t-lg dark:bg-neutral-800 dark:border-neutral-700">
                    Committed [{{$fromYear}}]
                </a>

                <a href="{{ route('pp.stats.approved', ['year' => $fromYear, 'breakdown' => request('breakdown', 'overview')]) }}"
                   class="{{ request()->routeIs('pp.stats.approved') ? 'text-blue-600 border-b-transparent' : 'text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-300' }}
                       -mb-px py-3 px-4 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center
                       border border-gray-200 rounded-t-lg dark:bg-neutral-700 dark:border-neutral-700">
                    Granted [{{$fromYear}}]
                </a>
                <a href="{{ route('pp.stats.comparison', ['year' => $fromYear]) }}"
                   @if (request()->routeIs('pp.stats.comparison')) aria-current="page" @endif
                   class="{{ request()->routeIs('pp.stats.comparison') ? 'text-blue-600 border-b-transparent' : 'text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-300' }}
                       -mb-px py-3 px-4 inline-flex items-center bg-gray-50 text-sm font-medium text-center
                       border border-gray-200 rounded-t-lg dark:bg-neutral-700 dark:border-neutral-700">
                    Committed &amp; Granted
                </a>
                @if ($canViewBudgetSummary)
                    <a href="{{ route('pp.stats.budget', ['year' => $fromYear]) }}"
                       @if (request()->routeIs('pp.stats.budget')) aria-current="page" @endif
                       class="{{ request()->routeIs('pp.stats.budget') ? 'text-blue-600 border-b-transparent' : 'text-gray-500 hover:text-gray-700 dark:text-neutral-400 dark:hover:text-neutral-300' }}
                           -mb-px py-3 px-4 inline-flex items-center gap-2 bg-gray-50 text-sm font-medium text-center
                           border border-gray-200 rounded-t-lg dark:bg-neutral-700 dark:border-neutral-700">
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
            @include('stats.partials.controls')
        </div>
        @if (request()->routeIs('pp.stats.committed', 'pp.stats.approved'))
            @include('stats.partials.subtabs')
        @endif
    </div>
</section>


