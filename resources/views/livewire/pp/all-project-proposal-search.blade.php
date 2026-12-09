<div>

    <a
        href="#proposal-list"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50
               focus:rounded focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-semibold
               focus:text-gray-900 focus:shadow dark:focus:bg-gray-800 dark:focus:text-white"
    >
        Skip to proposal results
    </a>

    <main class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5" aria-labelledby="page-title">
        <div class="mx-auto max-w-7xl">

            {{-- Page title for landmark labeling --}}
            <h1 id="page-title" class="sr-only">Proposals</h1>

            {{-- Search --}}
            <section aria-labelledby="proposal-search-title" class="mb-4">
                <h2 id="proposal-search-title" class="sr-only">Search proposals</h2>
                @include('livewire.pp.partials.search')
                {{-- @include('livewire.pp.partials.filter_denied_proposals') --}}
            </section>

            @include('livewire.pp.partials.search-results')

            {{-- Pagination --}}
            @if ($proposals->hasPages())
                <nav aria-label="Proposal pages" class="mt-4">
                    {{ $proposals->links('partials.pagination', ['livewire' => true]) }}
                </nav>
            @endif

        </div>
    </main>
</div>
