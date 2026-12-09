@php
    $livewire = $livewire ?? false;

    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';

    $buttonClass = 'inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-gray-200 bg-white px-3 text-xs font-medium text-gray-600 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:border-blue-500/60 dark:hover:bg-blue-500/10 dark:hover:text-blue-300 dark:focus:ring-offset-gray-900';
    $activeClass = 'inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-blue-800 bg-blue-800 px-3 text-sm font-bold text-white shadow-sm dark:border-blue-200 dark:bg-blue-200 dark:text-blue-950';
    $disabledClass = 'inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-gray-200 bg-gray-50 px-3 text-xs font-medium text-gray-400 dark:border-gray-700 dark:bg-gray-800/70 dark:text-gray-500';
@endphp

@if ($paginator->hasPages())
    <nav aria-label="Pagination" class="flex flex-col gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
            Showing {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} of {{ $paginator->total() }} results
        </p>

        <div class="flex items-center flex-wrap gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="{{ $disabledClass }}">Previous</span>
            @elseif ($livewire)
                <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="{{ $buttonClass }}">Previous</button>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $buttonClass }}">Previous</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="{{ $disabledClass }}">
                        {{ $element }}
                    </span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $activeClass }}">
                                {{ $page }}
                            </span>
                        @elseif ($livewire)
                            <button type="button" wire:key="pagination-{{ $paginator->getPageName() }}-page-{{ $page }}" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="{{ $buttonClass }}" aria-label="Go to page {{ $page }}">
                                {{ $page }}
                            </button>
                        @else
                            <a href="{{ $url }}" class="{{ $buttonClass }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if (! $paginator->hasMorePages())
                <span aria-disabled="true" class="{{ $disabledClass }}">Next</span>
            @elseif ($livewire)
                <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:loading.attr="disabled" class="{{ $buttonClass }}">Next</button>
            @else
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $buttonClass }}">Next</a>
            @endif
        </div>
    </nav>
@endif
