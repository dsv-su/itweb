<div id="proposal-mobile-menu" x-ref="mobileMenu" x-show="mobileMenuOpen" x-cloak class="site-nav__panel mx-auto mt-2 max-h-[70dvh] overflow-y-auto md:hidden">
    <ul class="space-y-1">
        <li>
            <button @click="activeMobileMenu = activeMobileMenu === 'getting-started' ? '' : 'getting-started'" type="button" aria-controls="proposal-mobile-budget" :aria-expanded="activeMobileMenu === 'getting-started'" class="site-nav__link">
                {{ __("Budget Templates") }}
                <svg :class="{ 'rotate-180': activeMobileMenu === 'getting-started' }" aria-hidden="true" class="inline-block h-4 w-4 ml-2 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div id="proposal-mobile-budget" x-show="activeMobileMenu === 'getting-started'" class="ms-3 ps-2 space-y-1 site-nav__sublist" x-transition>
                <a href="{{ route('budget.template', 'eng') }}" @click="closeMobileMenu(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 shrink-0" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    {{ __("DSV Standard Budget (English)") }}
                </a>
                <a href="{{ route('budget.template', 'swe') }}" @click="closeMobileMenu(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 shrink-0" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    {{ __("DSV Standard Budget (Swedish)") }}
                </a>
                <a href="{{ route('budget.template', 'eu') }}" @click="closeMobileMenu(true)" class="site-nav__menu-link site-nav__dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 shrink-0" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    {{ __("DSV Standard Budget EU") }}
                </a>
            </div>
        </li>
        <li>
            <a href="{{ route('usermanual') }}" @click="closeMobileMenu(true)" class="site-nav__menu-link">
                {{ __('User Guide') }}
            </a>
        </li>
        <li>
            <a href="{{ route('pp.stats.committed') }}" class="site-nav__menu-link">
                {{ __("Stats") }}
            </a>
        </li>
        <li>
            <a href="{{ route('pp.create') }}"
               class="inline-flex items-center justify-center h-9 px-3 rounded-md font-medium text-sm
            bg-suprimary text-white shadow-sm
            hover:bg-blue-700
            focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2
            dark:bg-blue-700 dark:hover:bg-blue-800 dark:text-white
            dark:focus-visible:ring-blue-400 dark:focus-visible:ring-offset-neutral-900">
                {{ __("Create New Proposal") }}
            </a>
        </li>
        @if(auth()->user()->isVice() || auth()->user()->isSuperAdmin())
            <li>
                <a href="{{ route('vice_settings.index') }}" class="site-nav__menu-link">
                    {{ __("Settings") }}
                </a>
            </li>
        @endif
        @if(auth()->user()->isSuperAdmin())
            <li>
                <a href="{{ route('admin.pp.index') }}" class="site-nav__menu-link">
                    {{ __("Admin") }}
                </a>
            </li>
        @endif
        <li>
            <a href="{{ url('/') }}" class="site-nav__menu-link">
                {{ __("itWebb") }}
            </a>
        </li>
    </ul>
</div>

