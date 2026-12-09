<a
    {{--}}href="{{ config('app.url') }}"{{--}}
    href="{{ route('pp.show', 'my') }}"
    class="site-nav__brand
         focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2
         dark:focus-visible:ring-blue-300 dark:focus-visible:ring-offset-gray-800 rounded"
    aria-label="DSV ProjectProposals — go to My Proposals"
>
    <div class="flex items-center">
    <span
        class="site-nav__monogram"
        aria-hidden="true"
    >
      DSV
    </span>

        <span class="site-nav__brand-label whitespace-nowrap">
      {{ __("ProjectProposals") }}
    </span>

        <span class="sr-only">Home</span>
    </div>
</a>
