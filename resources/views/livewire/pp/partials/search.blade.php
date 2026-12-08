@php
    $fieldClass = 'block min-h-10 w-full rounded-lg border border-susecondary bg-gray-50 px-3 py-2 text-sm text-gray-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 dark:bg-gray-700 dark:text-white dark:focus-visible:ring-blue-400';
    $labelClass = 'mb-1 block text-sm font-semibold text-gray-900 dark:text-white';
@endphp

<div class="rounded-2xl border border-susecondary bg-white p-4 shadow-sm sm:p-5 dark:bg-gray-800"
     x-data="{ filtersOpen: $persist(true).as('pp-proposal-filters-open') }"
     role="search" aria-label="Search proposals">
    <div class="flex items-start justify-between gap-4">
        <div>
            <label for="proposal-search" class="{{ $labelClass }}">Search proposals</label>
            <p id="proposal-search-hint" class="text-sm text-gray-600 dark:text-gray-300">
                {{ $searchHint ?? 'Type to filter the list of proposals.' }}
            </p>
        </div>
        <button type="button" wire:click="clearProposalFilters"
                class="shrink-0 rounded-lg px-2 py-1 text-sm font-semibold text-blue-800 hover:bg-blue-50 focus-visible:ring-2 focus-visible:ring-blue-600 dark:text-blue-300 dark:hover:bg-gray-700">
            Clear filters
        </button>
    </div>

    <input wire:model.live.debounce.300ms="searchProposal" type="search" id="proposal-search"
           autocomplete="off" aria-describedby="proposal-search-hint" class="{{ $fieldClass }} mt-2">

    <button type="button" x-on:click="filtersOpen = !filtersOpen"
            aria-controls="proposal-filters" aria-expanded="true" x-bind:aria-expanded="filtersOpen.toString()"
            class="mt-3 inline-flex min-h-8 min-w-28 items-center justify-between gap-1.5 rounded-lg border px-2.5 py-1 text-xs font-semibold focus-visible:ring-2 focus-visible:ring-blue-600"
            x-bind:class="filtersOpen
                ? 'border-blue-200 bg-blue-50 text-blue-900 hover:bg-blue-100 dark:border-blue-800 dark:bg-blue-950 dark:text-blue-200 dark:hover:bg-blue-900'
                : 'border-susecondary bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700'">
        <span x-text="filtersOpen ? 'Hide filters' : 'Show filters'">Hide filters</span>
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"
             class="h-3.5 w-3.5 motion-safe:transition-transform" x-bind:class="{ 'rotate-180': filtersOpen }"
             aria-hidden="true">
            <path d="m4 6 4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div id="proposal-filters" x-show="filtersOpen"
         class="mt-3 grid gap-4 border-t border-susecondary pt-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="proposal-state" class="{{ $labelClass }}">Status</label>
            <select wire:model.live="proposalStateFilter" id="proposal-state" class="{{ $fieldClass }}">
                <option value="">All statuses</option>
                <option value="awaiting">Awaiting</option>
                <option value="processing">Processing</option>
                <option value="returned">Returned</option>
                <option value="approved">Approved</option>
                <option value="granted">Granted</option>
                <option value="denied">Rejected</option>
            </select>
        </div>
        <div>
            <label for="proposal-funding" class="{{ $labelClass }}">Funding organization</label>
            <select wire:model.live="fundingOrganization" id="proposal-funding" class="{{ $fieldClass }}">
                <option value="">All organizations</option>
                @foreach ($this->fundingOrganizations as $organization)
                    <option value="{{ $organization }}">{{ $organization }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="proposal-research-subject" class="{{ $labelClass }}">Research subject</label>
            <select wire:model.live="researchSubject" id="proposal-research-subject" class="{{ $fieldClass }}">
                <option value="">All research subjects</option>
                @foreach ($this->researchSubjects as $subject)
                    <option value="{{ $subject }}">{{ $subject }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="proposal-coordinator" class="{{ $labelClass }}">Coordinator</label>
            <select wire:model.live="coordinator" id="proposal-coordinator" class="{{ $fieldClass }}">
                <option value="">All coordinators</option>
                <option value="yes">DSV coordinating</option>
                <option value="no">Other coordinator</option>
            </select>
        </div>
        <div>
            <label for="proposal-project-type" class="{{ $labelClass }}">Project type</label>
            <select wire:model.live="projectType" id="proposal-project-type" class="{{ $fieldClass }}">
                <option value="">All projects</option>
                <option value="eu">EU project</option>
                <option value="wallenberg">Wallenberg project</option>
            </select>
        </div>
        <div>
            <label for="proposal-currency" class="{{ $labelClass }}">Currency</label>
            <select wire:model.live="currency" id="proposal-currency" class="{{ $fieldClass }}">
                <option value="">All currencies</option>
                <option value="sek">SEK</option>
                <option value="usd">USD ($)</option>
                <option value="eur">EUR (€)</option>
            </select>
        </div>
        <div>
            <label for="proposal-created-from" class="{{ $labelClass }}">Created from</label>
            <input wire:model.change="createdFrom" type="text" id="proposal-created-from" class="{{ $fieldClass }}"
                   data-proposal-datepicker placeholder="yyyy-mm-dd" maxlength="10" autocomplete="off"
                   x-data x-on:change-date.camel="if ($el.value !== $wire.createdFrom) $el.dispatchEvent(new Event('change', { bubbles: true }))"
                   x-effect="if (!$wire.createdFrom) $nextTick(() => { if (!$el.value) $el.datepicker?.update() })"
                   aria-describedby="proposal-date-format proposal-date-errors">
        </div>
        <div>
            <label for="proposal-created-to" class="{{ $labelClass }}">Created through</label>
            <input wire:model.change="createdTo" type="text" id="proposal-created-to" class="{{ $fieldClass }}"
                   data-proposal-datepicker placeholder="yyyy-mm-dd" maxlength="10" autocomplete="off"
                   x-data x-on:change-date.camel="if ($el.value !== $wire.createdTo) $el.dispatchEvent(new Event('change', { bubbles: true }))"
                   x-effect="if (!$wire.createdTo) $nextTick(() => { if (!$el.value) $el.datepicker?.update() })"
                   aria-describedby="proposal-date-format proposal-date-errors">
        </div>
    </div>

    <div id="proposal-date-errors" aria-live="polite">
        @foreach ($this->proposalDateErrors as $error)
            <p class="mt-2 text-sm text-red-700 dark:text-red-300">{{ $error }}</p>
        @endforeach
    </div>

    <p class="mt-3 text-sm text-gray-600 dark:text-gray-300" role="status">
        {{ $proposals->total() }} {{ Str::plural('proposal', $proposals->total()) }}
    </p>
</div>
