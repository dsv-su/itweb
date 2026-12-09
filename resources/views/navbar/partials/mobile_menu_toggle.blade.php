<div class="md:hidden">
    <button x-ref="mobileMenuToggle" @click="mobileMenuOpen ? closeMobileMenu() : mobileMenuOpen = true" type="button" aria-label="Toggle mobile menu"
            aria-controls="proposal-mobile-menu" :aria-expanded="mobileMenuOpen"
            class="site-nav__link justify-center">
        <svg aria-hidden="true" x-show="!mobileMenuOpen" class="block h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg aria-hidden="true" x-show="mobileMenuOpen" class="block h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
