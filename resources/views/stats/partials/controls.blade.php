<form method="GET" action="{{ url()->current() }}"
      class="mt-4 flex flex-wrap items-end gap-x-5 gap-y-3 rounded-xl border border-gray-200 bg-gray-50 p-3 sm:p-4 dark:border-gray-700 dark:bg-gray-800">
    @if (request()->routeIs('pp.stats.committed', 'pp.stats.approved'))
        <input type="hidden" name="breakdown" value="{{ request('breakdown', 'overview') }}">
    @endif

    <div>
        <label for="stats-year" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-200">Year</label>
        <select id="stats-year" name="year" onchange="this.form.requestSubmit()"
                class="h-10 rounded-lg border-gray-300 bg-white text-sm font-medium text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected($year === $fromYear)>{{ $year }}</option>
            @endforeach
        </select>
    </div>

    @if (request()->routeIs('pp.stats.comparison', 'pp.stats.budget') || request('breakdown') === 'unit')
        <div>
            <p class="mb-1 text-sm font-medium text-gray-700 dark:text-gray-200">Group units by</p>
            <label class="relative inline-flex min-h-10 cursor-pointer flex-wrap items-center gap-x-2 gap-y-1">
                <input type="checkbox" role="switch" name="unit_by" value="submitter"
                       aria-label="Group by proposal submitter’s unit" @checked($unitBy === 'submitter')
                       onchange="this.form.requestSubmit()" class="peer sr-only">
                <span aria-hidden="true"
                      class="text-sm font-semibold text-gray-900 peer-checked:font-normal peer-checked:text-gray-600 dark:text-white dark:peer-checked:text-gray-300">
                    Approving unit head
                </span>
                <span aria-hidden="true"
                      class="relative h-6 w-11 shrink-0 rounded-full bg-gray-500 transition
                             after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full
                             after:bg-white after:shadow-sm after:transition-transform after:content-['']
                             peer-checked:bg-blue-700 peer-checked:after:translate-x-5
                             peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500 peer-focus-visible:ring-offset-2
                             dark:peer-checked:bg-blue-600 dark:peer-focus-visible:ring-offset-gray-800"></span>
                <span aria-hidden="true"
                      class="text-sm text-gray-600 peer-checked:font-semibold peer-checked:text-blue-800 dark:text-gray-300 dark:peer-checked:text-blue-200">
                    Proposal submitter
                </span>
            </label>
        </div>
    @else
        <input type="hidden" name="unit_by" value="{{ $unitBy }}">
    @endif

    <div class="flex flex-wrap gap-2 sm:ml-auto">
        <button type="submit"
                class="inline-flex min-h-10 items-center rounded-lg bg-blue-700 px-4 text-sm font-semibold text-white transition hover:bg-blue-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 dark:bg-blue-600 dark:hover:bg-blue-500">
            Recalculate
        </button>
        @if ($hasChartData ?? false)
            <button type="submit" name="download" value="xlsx"
                    class="inline-flex min-h-10 items-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-700">
                Download
            </button>
        @endif
    </div>
</form>
