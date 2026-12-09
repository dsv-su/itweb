<div x-ref="navigationDropdown" x-show="navigationMenuOpen"
     x-transition:enter="transition ease-out duration-100"
     x-transition:enter-start="opacity-0 scale-90"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-90"
     @keydown.tab="navigationMenuTab($event)"
     @focusin="navigationMenuClearCloseTimeout()"
     @click.outside="if (navigationMenuOpen && !navigationMenuTrigger.contains($event.target)) navigationMenuClose()"
     @mouseover="navigationMenuClearCloseTimeout()" @mouseleave="navigationMenuLeave()"
     class="site-nav__dropdown absolute z-10 hidden md:block" x-cloak>
    <div class="site-nav__panel overflow-y-auto">
        <!-- Dropdown content for "Navigation" -->
        <div id="pp-budget-panel" aria-labelledby="pp-budget-trigger" x-show="navigationMenu == 'getting-started'" class="flex items-stretch justify-center w-full max-w-2xl">

            {{--}}<div class="flex-shrink-0 w-48 rounded pt-28 pb-7 bg-gradient-to-br from-neutral-800 to-black">
                <div class="relative px-7 space-y-1.5 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block size-4 me-1 align-text-bottom">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span class="block font-bold">Budget Templates</span>
                    <span class="block text-sm opacity-60">Resources for Download</span>
                </div>
            </div>{{--}}

            <div class="w-full min-w-0">
                <a href="{{route('budget.template', 'eng')}}" @click="navigationMenuClose(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    <span class="min-w-0">
                        <span class="block font-semibold">{{ __("DSV Standard Budget (English)") }}</span>
                        <span class="site-nav__description mt-0.5 text-xs leading-relaxed">{{__('Template for all project applications')}}</span>
                    </span>
                </a>
                <a href="{{route('budget.template', 'swe')}}" @click="navigationMenuClose(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    <span class="min-w-0">
                        <span class="block font-semibold">{{ __("DSV Standard Budget (Swedish)") }}</span>
                        <span class="site-nav__description mt-0.5 text-xs leading-relaxed">{{__('Template for all project applications')}}</span>
                    </span>
                </a>
                <a href="{{route('budget.template', 'eu')}}" @click="navigationMenuClose(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    <span class="min-w-0">
                        <span class="block font-semibold">{{ __("EU Horizon Standard Budget EU") }}</span>
                        <span class="site-nav__description mt-0.5 text-xs leading-relaxed">{{__('Template for Horizon EU project applications')}}</span>
                    </span>
                </a>
                <a href="{{route('budget.template', 'mcn')}}" @click="navigationMenuClose(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    <span class="min-w-0">
                        <span class="block font-semibold">{{ __("Marie Curie Networks") }}</span>
                        <span class="site-nav__description mt-0.5 text-xs leading-relaxed">{{__('Template for Marie Curie Networks applications')}}</span>
                    </span>
                </a>
            </div>
        </div>
        <!-- Dropdown content for "Help Guides" -->
        <div id="pp-help-panel" aria-labelledby="pp-help-trigger" x-show="navigationMenu == 'learn-more'" class="flex items-stretch justify-center w-full">
            <div class="w-full min-w-0">
                <a href="{{ route('usermanual') }}" @click="navigationMenuClose(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                    <span class="min-w-0">
                        <span class="block font-semibold">User Guide</span>
                        <span class="site-nav__description mt-0.5 text-xs leading-relaxed">Getting started: How to submit a proposal</span>
                    </span>
                </a>
                {{--}}
                <a href="#" @click="navigationMenuClose(true)" class="site-nav__menu-link block">
                    <span class="block mb-1 font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block size-4 me-1 align-text-bottom">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Financial User Guide
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block size-4 me-1 align-text-bottom">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>

                    </span>
                    <span class="block site-nav__description">Guide to Financial Procedures</span>
                </a>
                <a href="#" @click="navigationMenuClose(true)" class="site-nav__menu-link block">
                    <span class="block mb-1 font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block size-4 me-1 align-text-bottom">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Settings Guide
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block size-4 me-1 align-text-bottom">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </span>
                    <span class="block leading-5 opacity-50">Configure Settings</span>
                </a>
                {{--}}
            </div>
        </div>
    </div>
</div>
