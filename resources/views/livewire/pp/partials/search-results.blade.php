<section id="proposal-list" aria-labelledby="proposal-results-title" class="mb-4 space-y-4">
    <h2 id="proposal-results-title" class="sr-only">Proposal results</h2>

    @if (trim($searchProposal) !== '')
        @php
            $userId = (string) auth()->id();
            [$myProposals, $otherProposals] = $proposals->getCollection()->partition(
                fn ($proposal) => (string) $proposal->user_id === $userId
            );

            $groups = [
                'my' => ['My proposals', $myProposals, 'No matching proposals of yours on this page.'],
                'all' => ['All proposals', $otherProposals, 'No matching proposals from other users on this page.'],
            ];
        @endphp

        @foreach ($groups as $group => [$heading, $matches, $emptyMessage])
            <section
                wire:key="proposal-results-{{ $group }}"
                aria-labelledby="proposal-results-{{ $group }}-title"
                class="overflow-hidden rounded-2xl border border-susecondary bg-white dark:bg-gray-800"
            >
                <h3 id="proposal-results-{{ $group }}-title" class="border-b border-susecondary px-3 py-2.5 text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $heading }}
                </h3>

                @include('livewire.pp.partials.pp-list', [
                    'proposals' => $matches,
                    'accordionInstructionsId' => "accordion-instructions-{$group}",
                    'emptyMessage' => $emptyMessage,
                ])
            </section>
        @endforeach
    @else
        <div wire:key="proposal-results-unfiltered" class="overflow-hidden rounded-2xl border border-susecondary bg-white dark:bg-gray-800">
            @include('livewire.pp.partials.pp-list')
        </div>
    @endif
</section>
