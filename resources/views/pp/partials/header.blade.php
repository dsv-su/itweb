<nav
    data-proposal-navigation
    x-ref="proposalNavigation"
    x-data="{
      mobileMenuOpen: false,
      activeMobileMenu: '',
      closeMobileMenu(restoreFocus = false) {
          if (restoreFocus) this.$refs.mobileMenuToggle.focus();
          this.mobileMenuOpen = false;
          this.activeMobileMenu = '';
      },
      navigationMenuOpen: false,
      navigationMenu: '',
      navigationMenuTrigger: null,
      navigationMenuShow(menu, trigger, focusFirst = false) {
          this.navigationMenuClearCloseTimeout();
          if (!focusFirst && this.$refs.navigationDropdown.contains(document.activeElement)) return;
          this.navigationMenuTrigger = trigger;
          this.navigationMenu = menu;
          this.navigationMenuOpen = true;
          this.navigationMenuReposition(trigger);
          if (focusFirst) this.$nextTick(() => {
              document.getElementById(trigger.getAttribute('aria-controls')).querySelector('a').focus();
          });
      },
      navigationMenuTab(event) {
          const links = [...document.getElementById(this.navigationMenuTrigger.getAttribute('aria-controls')).querySelectorAll('a')];
          if (event.shiftKey && event.target === links[0]) {
              event.preventDefault();
              this.navigationMenuClose(true);
          } else if (!event.shiftKey && event.target === links[links.length - 1]) {
              event.preventDefault();
              const next = this.navigationMenuTrigger.closest('li').nextElementSibling.querySelector('button, a');
              this.navigationMenuClose();
              next.focus();
          }
      },
      navigationMenuCloseDelay: 200,
      navigationMenuCloseTimeout: null,
      navigationMenuLeave() {
          this.navigationMenuClearCloseTimeout();
          let that = this;
          this.navigationMenuCloseTimeout = setTimeout(() => {
              if (!that.$refs.navigationDropdown.contains(document.activeElement)
                  && document.activeElement !== that.navigationMenuTrigger) that.navigationMenuClose();
          }, this.navigationMenuCloseDelay);
      },
      navigationMenuReposition(navElement) {
          this.navigationMenuClearCloseTimeout();
          const trigger = navElement.getBoundingClientRect();
          const navigation = this.$refs.proposalNavigation.getBoundingClientRect();
          const dropdown = this.$refs.navigationDropdown;
          dropdown.style.setProperty('--dropdown-anchor', (trigger.left - navigation.left) + 'px');
          dropdown.style.top = (trigger.bottom - navigation.top) + 'px';
          dropdown.style.setProperty('--dropdown-max-height', Math.max(100, document.documentElement.clientHeight - trigger.bottom - 16) + 'px');
      },
      navigationMenuClearCloseTimeout(){
          clearTimeout(this.navigationMenuCloseTimeout);
      },
      navigationMenuClose(restoreFocus = false){
          this.navigationMenuClearCloseTimeout();
          if (restoreFocus && this.navigationMenuTrigger) this.navigationMenuTrigger.focus();
          this.navigationMenuOpen = false;
          this.navigationMenu = '';
      }
  }"
    @resize.window="if (navigationMenuOpen) navigationMenuReposition(navigationMenuTrigger)"
    @keydown.escape.window="
      if (mobileMenuOpen) {
          closeMobileMenu($refs.mobileMenu.contains(document.activeElement));
      }
      if (navigationMenuOpen) {
          $event.preventDefault();
          navigationMenuClose($refs.navigationDropdown.contains(document.activeElement));
      }
  "
    @focusout="$nextTick(() => {
        if (navigationMenuOpen && !$refs.navigationDropdown.contains(document.activeElement)
            && document.activeElement !== navigationMenuTrigger) navigationMenuClose();
    })"
    class="site-nav"
    aria-label="Primary navigation"
>
    <!-- Skip link (WCAG 2.4.1) -->
    <a
        href="#after-proposal-navigation"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50
           focus:rounded focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-semibold
           focus:text-gray-900 focus:shadow dark:focus:bg-gray-800 dark:focus:text-white"
    >
        Skip to main content
    </a>

    <!-- Header with Logo, Desktop Nav, and Mobile Toggle -->
    <div class="site-nav__inner">
        <!-- Logo (always left) -->
        @include('navbar.partials.logo')

        <!-- Desktop Navigation -->
        @include('navbar.partials.desktopmenu')
        {{-- @include('navbar.partials.banner') --}}

<!-- Right controls -->
<div class="ml-auto flex items-center gap-2">
    @include('navbar.partials.dark_toggle')

    <!-- Mobile Menu Toggle Button -->
    @include('navbar.partials.mobile_menu_toggle')
</div>
</div>

<!-- Mobile Navigation Menu -->
@include('navbar.partials.mobilemenu')

<!-- Desktop Dropdown Menu -->
@include('navbar.partials.desktop_dropdown')
</nav>

<div id="after-proposal-navigation" tabindex="-1"></div>
