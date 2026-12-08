<div
    x-data="{
        activeAccordion: '',
        setActiveAccordion(id) {
            this.activeAccordion = (this.activeAccordion === id) ? '' : id
        }
    }"
    class="relative w-full mx-auto overflow-hidden text-sm font-normal bg-white divide-y divide-susecondary dark:divide-susecondary dark:bg-gray-800 dark:text-white"
>
    <p class="sr-only" id="{{ $accordionInstructionsId ?? 'accordion-instructions' }}">
        Accordion list. Use Enter or Space to expand a proposal. Press Escape to collapse.
    </p>

    @php
        $unitBadgeColors = [
            'ACT' => 'bg-[#dbeafe] text-[#1e3a8a] dark:bg-[#1e3a8a] dark:text-[#dbeafe]',
            'IDEAL' => 'bg-[#ede9fe] text-[#4c1d95] dark:bg-[#4c1d95] dark:text-[#ede9fe]',
            'IS' => 'bg-[#ccfbf1] text-[#134e4a] dark:bg-[#134e4a] dark:text-[#ccfbf1]',
            'MIDAS' => 'bg-[#fef3c7] text-[#78350f] dark:bg-[#78350f] dark:text-[#fef3c7]',
            'SAS' => 'bg-[#fce7f3] text-[#831843] dark:bg-[#831843] dark:text-[#fce7f3]',
            'SPIDER' => 'bg-[#dcfce7] text-[#14532d] dark:bg-[#14532d] dark:text-[#dcfce7]',
        ];
    @endphp

    @forelse($proposals as $proposal)
        <div wire:key="{{ $proposal->id }}">
            <div x-data="{ id: $id('accordion') }" class="group">

                @php
                    $btnId   = 'acc-btn-' . $proposal->id;
                    $panelId = 'acc-panel-' . $proposal->id;
                @endphp

                <div class="px-3 py-2.5">
                    <!-- Flex container with responsive adjustments and smaller md sizes -->
                    <div class="flex flex-wrap justify-between items-center w-full min-w-0">
                        <!-- Left side content (Main Researcher and Title) -->
                        <div class="w-full min-w-0 pr-3">
                            <!-- Title of the Proposal -->
                            <p class="text-sm font-semibold text-gray-900 dark:text-white leading-tight">
                                {{ $proposal->pp['title'] }}
                            </p>

                            <!-- Progress and status -->
                            <div class="mt-1.5 flex flex-col gap-1 md:flex-row md:items-center md:gap-3">
                                <div class="w-full min-w-0 md:flex-1 md:max-w-3xl">
                                    @nocache('livewire.pp.partials.progress3')
                                </div>
                                <div class="ml-auto flex shrink-0 items-center justify-end gap-2">
                                    @nocache('livewire.pp.partials.state')
                                </div>
                            </div>

                            <!-- Main Researcher and other details -->
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1
                                        text-xs leading-normal text-gray-800 dark:text-neutral-200">
                                <span class="inline-flex flex-wrap items-center gap-x-1.5 gap-y-0.5">
                                    <span class="text-gray-500 dark:text-neutral-400">Principal Investigator:</span>
                                    <span class="inline-flex min-w-0 items-center gap-1 rounded-md bg-gray-100 px-1.5 py-0.5 dark:bg-neutral-800">
                                        <span class="font-semibold">{{ $proposal->pp['principal_investigator'] }}</span>
                                        @if(filled($unit = $proposal->submitter?->unit))
                                            <span class="shrink-0 rounded border border-current px-1 text-[0.65rem] font-semibold {{ $unitBadgeColors[strtoupper(trim($unit))] ?? 'bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100' }}">
                                                {{ $unit }}
                                            </span>
                                        @endif
                                    </span>
                                </span>

                                <span class="inline-flex flex-wrap items-baseline gap-x-1">
                                    <span class="text-gray-500 dark:text-neutral-400">Submission deadline:</span>
                                    <span class="font-semibold">{{ $proposal->pp['submission_deadline'] ?? '' }}</span>
                                </span>

                                <span class="inline-flex flex-wrap items-baseline gap-x-1">
                                    <span class="text-gray-500 dark:text-neutral-400">Funding organization:</span>
                                    <span class="font-semibold">{{ Str::limit($proposal->pp['funding_organization'], 30) ?? 'N/A' }}</span>
                                </span>

                                <span class="inline-flex items-center gap-x-1">
                                    <span class="text-gray-500 dark:text-neutral-400">Economy:</span>
                                    <livewire:pp.fo.assign :proposal="$proposal" :wire:key="$proposal->id"/>
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="mt-2 flex flex-wrap items-center justify-end gap-2 pt-1.5">
                        @if($review ?? false)
                            <a
                                href="{{ route('pp.review.show', $proposal->id) }}"
                                class="inline-flex min-h-8 items-center justify-center gap-2 rounded-lg border border-green-700 bg-white px-2.5 py-1 text-xs font-semibold text-green-800 shadow-sm transition-colors hover:bg-green-700 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 dark:border-green-400 dark:bg-transparent dark:text-green-300 dark:hover:bg-green-700 dark:hover:text-white dark:focus-visible:ring-offset-gray-800"
                            >
                                Review
                            </a>
                        @endif
                        @nocache('livewire.pp.partials.pp-buttons-complete-view')
                        <button
                            type="button"
                            id="{{ $btnId }}"
                            class="inline-flex min-h-8 items-center gap-2 rounded-lg border border-susecondary bg-white px-2.5 py-1 text-xs font-semibold text-gray-700 shadow-sm transition-colors hover:border-blue-500 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2 dark:border-susecondary dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700 dark:focus-visible:ring-offset-gray-800"
                            @click="setActiveAccordion(id)"
                            @keydown.escape.prevent="activeAccordion = ''"
                            :aria-expanded="activeAccordion === id"
                            aria-controls="{{ $panelId }}"
                            aria-describedby="{{ $accordionInstructionsId ?? 'accordion-instructions' }}"
                        >
                            <span x-text="activeAccordion === id ? 'Hide details' : 'View details'">View details</span>
                            <span class="sr-only">for {{ $proposal->pp['title'] }}</span>
                            <svg class="size-4 transition-transform motion-reduce:transition-none" :class="{ 'rotate-180': activeAccordion === id }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div
                    id="{{ $panelId }}"
                    role="region"
                    aria-labelledby="{{ $btnId }}"
                    x-show="activeAccordion === id"
                    x-collapse
                    x-cloak
                    @keydown.escape.prevent="activeAccordion = ''; document.getElementById('{{ $btnId }}').focus()"
                    class="border-t border-susecondary bg-gray-50/70 motion-reduce:transition-none dark:border-susecondary dark:bg-gray-900/40"
                >
                    <div class="p-4 pt-0 text-gray-800 dark:text-neutral-200">
                        <!-- Proposal Details (Responsive Grid) -->
                        <div class="flex flex-col md:flex-row justify-between items-start w-full mt-4">

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 w-full">
                                <!-- DSV coordination -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Is DSV coordinating:</span><br>
                                    @if($proposal->pp['dsvcoordinating'] == 'yes') Yes @else No @endif
                                </p>

                                <!-- Other coordination -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Other coordinator:</span><br>
                                    {{ $proposal->pp['other_coordination'] ?? '' }}
                                </p>

                                <!-- Co-Applicants -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Co-applicants:</span><br>
                                    @if($proposal->pp['co_investigator_name'] ?? false)
                                        @foreach($proposal->pp['co_investigator_name'] as $co)
                                            {{ $co }}@if(!$loop->last), @endif
                                        @endforeach
                                    @endif
                                </p>

                                <!-- Program/Call/Target -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Program/Call/Target:</span><br>

                                    @php
                                        $program = $proposal->pp['program'] ?? 'N/A';
                                    @endphp

                                    @if (filter_var($program, FILTER_VALIDATE_URL))
                                        <a
                                            href="{{ $program }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-blue-600 hover:text-blue-700 hover:underline dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                        {{ \Illuminate\Support\Str::limit($program, 24) }}
                                    </a>
                                    @else
                                        {{ \Illuminate\Support\Str::limit($program, 24) }}
                                    @endif

                                </p>

                                <!-- Co-financing -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Co-financing needed:</span><br>
                                    @php
                                        $needRaw = $proposal->pp['cofinancing_needed'] ?? null;
                                        $cur     = strtoupper($proposal->pp['currency'] ?? '');

                                        $need = ($needRaw !== null && (float) $needRaw != 0.0)
                                            ? number_format((float) $needRaw, 0, ',', ' ')
                                            : null;
                                    @endphp

                                    {{ $need ? trim($need . ' ' . $cur) : 'No' }}
                                </p>

                                <!-- OH -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">OH cost covered:</span><br>
                                    {{ $proposal->pp['oh_cost'] ?? 'N/A' }} %
                                </p>

                                <!-- Project duration -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Project duration:</span><br>
                                    {{ $proposal->pp['project_duration'] ?? '' }} (months)
                                </p>

                                <!-- Budget -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Budget for project:</span><br>
                                    @php
                                        $needRaw = $proposal->pp['budget_project'] ?? null;
                                        $cur     = strtoupper($proposal->pp['currency'] ?? '');

                                        $need = ($needRaw !== null && (float) $needRaw != 0.0)
                                            ? number_format((float) $needRaw, 0, ',', ' ')
                                            : null;
                                    @endphp

                                    {{ $need ? trim($need . ' ' . $cur) : 'No' }}
                                </p>

                                <!-- Budget DSV -->
                                <p class="text-sm text-gray-700 dark:text-neutral-300">
                                    <span class="font-semibold">Budget for DSV:</span><br>
                                    @php
                                        $needRaw = $proposal->pp['budget_dsv'] ?? null;
                                        $cur     = strtoupper($proposal->pp['currency'] ?? '');

                                        $need = ($needRaw !== null && (float) $needRaw != 0.0)
                                            ? number_format((float) $needRaw, 0, ',', ' ')
                                            : null;
                                    @endphp

                                    {{ $need ? trim($need . ' ' . $cur) : 'No' }}
                                </p>

                                <!-- Button group -->
                                <div class="inline-flex flex-wrap gap-2 rounded-md" role="group" aria-label="Proposal actions">
                                    @if(($review ?? false) || (isset($reviewableProposalIds) && $reviewableProposalIds->contains($proposal->id)))
                                        <a
                                            href="{{ route('pp.review.show', $proposal->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Review
                                        </a>
                                    @endif
                                    @if($proposal->allowResume() ?? false)
                                        <a
                                            href="{{ route('pp.resume', $proposal->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Resume
                                        </a>
                                    @endif
                                    @if($proposal->allowView())
                                        <a
                                            href="{{ route('pp.review.view', $proposal->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            View
                                        </a>
                                    @endif
                                    @if($proposal->allowEdit())
                                        <a
                                            href="{{ route('pp.edit', $proposal->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 text-xs font-semibold text-gray-900 bg-transparent border border-susecondary rounded-md
                                                   hover:bg-gray-900 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-gray-700
                                                   dark:border-white dark:text-white dark:hover:bg-gray-700"
                                        >
                                            Edit
                                        </a>
                                    @endif

                                    @if($proposal->allowContinue())
                                        <a
                                            href="{{ route('pp.continue', $proposal->id) }}"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Continue
                                        </a>
                                    @endif

                                    @if($proposal->allowComplete())
                                        <a
                                            href="{{ route('pp.complete', $proposal->id) }}#proposal-attachments"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Complete
                                        </a>
                                    @endif

                                    @if($proposal->allowUpload())
                                        <a
                                            href="{{ route('pp.upload', $proposal->id) }}#proposal-attachments"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Upload
                                        </a>
                                    @endif

                                    @if($proposal->allowSend())
                                        <a
                                            href="{{ route('pp.sent', $proposal->id) }}#sent"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Report: Sent
                                        </a>
                                    @endif

                                    @if($proposal->allowGrant())
                                        <a
                                            href="{{ route('pp.granted', $proposal->id) }}#granted"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-green-700 text-green-800 rounded-md font-semibold text-xs
                                                   hover:bg-green-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-green-700
                                                   dark:bg-transparent dark:text-green-300 dark:border-green-400 dark:hover:bg-green-700 dark:hover:text-white"
                                        >
                                            Report: Granted
                                        </a>
                                    @endif

                                    @if($proposal->allowReject())
                                        <a
                                            href="{{ route('pp.rejected', $proposal->id) }}#rejected"
                                            class="inline-flex items-center px-2 py-1.5 bg-white border border-red-700 text-red-800 rounded-md font-semibold text-xs
                                                   hover:bg-red-700 hover:text-white
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-red-700
                                                   dark:bg-transparent dark:text-red-300 dark:border-red-400 dark:hover:bg-red-700 dark:hover:text-white"
                                        >
                                            Rejected
                                        </a>
                                    @endif
                                    @if($proposal->allowDelete())
                                        <livewire:pp.delete-proposal :proposal-id="$proposal->id" :wire:key="'delete-proposal-'.$proposal->id" />
                                    @endif
                                </div>
                                <!-- End button group -->
                            </div>

                            <!-- Right aligned content -->
                            {{--}}
                            <div class="flex flex-col items-end mt-4 md:mt-0 w-full md:w-1/4">

                                <!-- Uncomplete proposal -->
                                @if(in_array((string) $proposal->dashboard?->state, ['submitted', 'head_approved', 'fo_approved', 'final_approved']) && (count($proposal->files ?? []) <= 1))
                                    <p class="text-xs text-gray-600 dark:text-neutral-400 text-right">
                                        <span class="font-semibold">Upload files:</span>
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-yellow-700 dark:text-yellow-400 border border-yellow-400">Waiting</span>
                                    </p>
                                @endif
                                <!-- UH -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">

                                    @if(is_array($proposal['pp']['unit_head'] ?? []) && ($UnitHeads = count($proposal['pp']['unit_head'] ?? [])) > 1)
                                        <span class="font-semibold">Unit heads({{$UnitHeads}}):</span>
                                    @else
                                        <span class="font-semibold">Unit head:</span>
                                    @endif


                                    @if(in_array((string) $proposal->dashboard?->state, ['head_approved', 'fo_returned', 'fo_approved', 'final_returned', 'final_approved', 'sent', 'granted']))
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-green-400 border border-green-400">Approved</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_denied', 'fo_denied', 'final_denied', 'denied']))
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-red-700 dark:text-red-400 border border-red-400">Denied</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_returned']))
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-yellow-700 dark:text-yellow-400 border border-yellow-400">Returned</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['complete']) && (count($proposal->files ?? []) > 1))
                                        <span class="bg-blue-100 text-blue-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-blue-700 dark:text-blue-400 border border-blue-500">Processing</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Waiting</span>
                                    @endif
                                </p>

                                <!-- DSV economy -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Economy:</span>
                                    @if(in_array((string) $proposal->dashboard?->state, ['fo_approved', 'final_returned', 'final_approved','sent', 'granted']))
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-green-400 border border-green-400">Approved</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_denied', 'fo_denied', 'final_denied', 'denied']))
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-red-700 dark:text-red-400 border border-red-400">Denied</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['fo_returned']))
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-yellow-700 dark:text-yellow-400 border border-yellow-400">Returned</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_returned']))
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Pending</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_approved']))
                                        <span class="bg-blue-100 text-blue-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-blue-700 dark:text-blue-400 border border-blue-500">Processing</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['submitted', 'complete']))
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Waiting</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Waiting</span>
                                    @endif
                                </p>
                                <!-- Final approval -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Final approval:</span>
                                    @if(in_array((string) $proposal->dashboard?->state, ['final_approved','sent', 'granted']))
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-green-400 border border-green-400">Approved</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_denied', 'fo_denied', 'final_denied', 'denied']))
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-red-700 dark:text-red-400 border border-red-400">Denied</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['final_returned']))
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-yellow-700 dark:text-yellow-400 border border-yellow-400">Returned</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['head_returned']))
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Pending</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['fo_approved']))
                                        <span class="bg-blue-100 text-blue-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-blue-700 dark:text-blue-400 border border-blue-500">Processing</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['submitted', 'complete', 'head_approved']))
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Waiting</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Waiting</span>
                                    @endif
                                </p>
                                <!-- Final submission -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Final submission:</span>
                                    @if(in_array((string) $proposal->dashboard?->state, ['sent', 'granted']))
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-green-400 border border-green-400">Sent</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['denied']))
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-red-700 dark:text-red-400 border border-red-400">Denied</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">
                                    &nbsp;&nbsp;Not sent&nbsp;&nbsp;
                                </span>
                                    @endif
                                </p>
                                <!-- Decision expected -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Decision expected:</span>
                                    <span class="me-1.5 px-1 text-xs text-black dark:text-neutral-400">{{$proposal->pp['decision_exp'] ?? 'N/A'}}</span>
                                </p>
                                <!-- Start date expected -->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Start date expected:</span>
                                    <span class="me-1.5 px-1 text-xs text-black dark:text-neutral-400">{{$proposal->pp['start_date'] ?? 'N/A'}}</span>
                                </p>
                                <!-- Final funding granted-->
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Funding granted:</span>
                                    @if(in_array((string) $proposal->dashboard?->state, ['granted']))
                                        <span class="bg-green-100 text-green-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-green-400 border border-green-400">Yes</span>
                                    @elseif(in_array((string) $proposal->dashboard?->state, ['denied']))
                                        <span class="bg-red-100 text-red-800 text-xs font-medium me-1.5 px-2 py-0.5 rounded dark:bg-gray-700 dark:text-red-400 border border-red-400">Denied</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-800 text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-gray-700 dark:text-gray-400 border border-susecondary">Not reported</span>
                                    @endif
                                </p>
                                <p class="mt-2 text-xs text-gray-600 dark:text-neutral-400 text-right">
                                    <span class="font-semibold">Uploaded files:</span>
                                    <span class="@if(count($proposal->files ?? []) > 0) bg-blue-100  text-blue-800 border border-blue-500 @else bg-grey-100 text-gray-800 border border-grey-500 @endif
                                             text-xs font-medium me-1.5 px-1 py-0.5 rounded dark:bg-blue-700 dark:text-blue-400">
                                {{count($proposal->files ?? [])}}
                                </span>
                                </p>

                            </div>
                            {{--}}
                            @include('livewire.pp.partials.right_aligned_content')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="px-6 py-4 text-sm dark:bg-gray-800 dark:text-white" role="status" aria-live="polite">
            @if($review ?? false)
                No Awaiting proposals
            @else
                {{ $emptyMessage ?? 'No Proposals were found.' }}
            @endif
        </div>
    @endforelse
</div>
