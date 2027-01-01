@php
    $primaryNavItems = [
        ['label' => __('nav.home'), 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => __('nav.profile'), 'route' => 'profile.index', 'active' => request()->routeIs('profile.*')],
        ['label' => __('nav.tridarma'), 'route' => 'tridarma.index', 'active' => request()->routeIs('tridarma.*')],
        ['label' => __('nav.publications'), 'route' => 'publications.index', 'active' => request()->routeIs('publications.*')],
    ];

    $moreNavItems = [
        ['label' => __('nav.professional'), 'route' => 'professional.index', 'active' => request()->routeIs('professional.*')],
        ['label' => __('nav.digital_works'), 'route' => 'digital-works.index', 'active' => request()->routeIs('digital-works.*')],
        ['label' => __('nav.articles'), 'route' => 'articles.index', 'active' => request()->routeIs('articles.*')],
    ];

    $cvNavItem = ['label' => __('nav.cv'), 'route' => 'cv.show', 'active' => request()->routeIs('cv.show')];
    $contactNavItem = ['label' => __('nav.contact'), 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')];

    $isMoreActive = collect($moreNavItems)->contains(fn (array $item): bool => $item['active']);

    $mobileNavItems = array_merge($primaryNavItems, $moreNavItems, [$cvNavItem, $contactNavItem]);

    $brandLabel = $siteContext->primaryProfile()?->full_name ?: $siteContext->siteName();

    $currentLocale = app()->getLocale();
    $localesConfig = config('localization.locales', []);
    $currentRoute = request()->route();
    $currentRouteName = $currentRoute?->getName();
    $currentRouteParams = $currentRoute?->parameters() ?? [];
    $currentQuery = request()->query();

    $localeUrls = [];
    foreach (config('localization.supported_locales', ['id', 'en']) as $localeKey) {
        if (filled($currentRouteName) && ! str_starts_with($currentRouteName, 'legacy.') && $currentRouteName !== 'cv.download') {
            $baseUrl = route($currentRouteName, array_merge($currentRouteParams, ['locale' => $localeKey]));
            $localeUrls[$localeKey] = $currentQuery !== []
                ? $baseUrl.'?'.http_build_query($currentQuery)
                : $baseUrl;
        } else {
            $localeUrls[$localeKey] = route('home', ['locale' => $localeKey]);
        }
    }

    $activeLocaleMeta = $localesConfig[$currentLocale] ?? ['code' => strtoupper($currentLocale), 'flag' => '🌐', 'name' => strtoupper($currentLocale)];
@endphp

<div class="no-print border-b border-line/70 bg-[var(--palette-header-bg)] print:hidden lg:hidden">
    <div class="mx-auto flex max-w-[1200px] items-center justify-end gap-2 px-4 py-2 sm:px-7">
        <x-public.header-controls
            menu-id="mobile-language-switcher-menu"
            :locale-urls="$localeUrls"
            :locales-config="$localesConfig"
            :current-locale="$currentLocale"
            :active-locale-meta="$activeLocaleMeta"
        />
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-line bg-[var(--palette-header-bg)] backdrop-blur-xs">
    <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between gap-2 px-4 sm:px-7 lg:h-[72px] lg:gap-4 lg:px-10">
        <a
            href="{{ route('home') }}"
            class="min-w-0 truncate font-display text-[1.875rem] leading-tight font-extrabold tracking-tight text-ink hover:text-brand-800 lg:shrink-0 lg:overflow-visible lg:whitespace-nowrap"
        >
            {{ $brandLabel }}
        </a>

        <nav aria-label="{{ __('nav.main_navigation') }}" class="hidden items-center gap-1 lg:flex">
            @foreach ($primaryNavItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="nav-link inline-flex min-h-[44px] items-center whitespace-nowrap rounded-md border-b-2 px-3 text-sm transition-colors duration-150 {{ $item['active']
                        ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                        : 'border-transparent font-medium text-body' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="nav-dropdown relative" data-nav-dropdown data-open="false">
                <button
                    type="button"
                    data-nav-dropdown-trigger
                    aria-expanded="false"
                    aria-haspopup="true"
                    aria-controls="desktop-more-menu"
                    class="nav-link inline-flex min-h-[44px] items-center gap-1 whitespace-nowrap rounded-md border-b-2 px-3 text-sm transition-colors duration-150 {{ $isMoreActive
                        ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                        : 'border-transparent font-medium text-body' }}"
                >
                    <span>{{ __('nav.more') }}</span>
                    <svg aria-hidden="true" class="nav-dropdown-chevron h-4 w-4 transition-transform duration-150" data-nav-dropdown-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div
                    id="desktop-more-menu"
                    data-nav-dropdown-menu
                    class="nav-dropdown-menu absolute left-0 top-full z-50 min-w-[220px] pt-1.5"
                >
                    <div class="rounded-md border border-line bg-surface p-1.5 shadow-lg">
                        @foreach ($moreNavItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="nav-link flex min-h-[40px] items-center whitespace-nowrap rounded px-3 py-2 text-sm transition-colors {{ $item['active']
                                    ? 'bg-brand-100 font-semibold text-brand-900'
                                    : 'font-medium text-body' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <a
                href="{{ route($cvNavItem['route']) }}"
                @if ($cvNavItem['active']) aria-current="page" @endif
                class="nav-link inline-flex min-h-[44px] items-center whitespace-nowrap rounded-md border-b-2 px-3 text-sm transition-colors duration-150 {{ $cvNavItem['active']
                    ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                    : 'border-transparent font-medium text-body' }}"
            >
                {{ $cvNavItem['label'] }}
            </a>

            <a
                href="{{ route($contactNavItem['route']) }}"
                @if ($contactNavItem['active']) aria-current="page" @endif
                class="nav-link inline-flex min-h-[44px] items-center whitespace-nowrap rounded-md border-b-2 px-3 text-sm transition-colors duration-150 {{ $contactNavItem['active']
                    ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                    : 'border-transparent font-medium text-body' }}"
            >
                {{ $contactNavItem['label'] }}
            </a>
        </nav>

        <div class="flex shrink-0 items-center gap-2">
            <div class="relative hidden lg:block" data-header-search>
                <button
                    type="button"
                    data-header-search-toggle
                    aria-expanded="false"
                    aria-controls="desktop-header-search-panel"
                    aria-label="{{ __('nav.search_open') }}"
                    title="{{ __('nav.search') }}"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md border border-line bg-surface-soft text-ink transition-colors hover:bg-brand-100 hover:text-brand-900"
                >
                    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </button>

                <div
                    id="desktop-header-search-panel"
                    data-header-search-panel
                    hidden
                    class="absolute right-0 top-full z-50 mt-2 w-80 rounded-md border border-line bg-surface p-3 shadow-lg"
                >
                    <form method="GET" action="{{ route('search.index') }}" role="search" aria-label="{{ __('pages.search.form_label') }}" class="flex items-center gap-2">
                        <label for="desktop-header-search-input" class="sr-only">{{ __('pages.search.input_label') }}</label>
                        <input
                            id="desktop-header-search-input"
                            data-header-search-input
                            type="search"
                            name="q"
                            maxlength="100"
                            placeholder="{{ __('nav.search_placeholder') }}"
                            class="min-h-[40px] w-full flex-1 rounded-md border border-line bg-canvas px-3 text-sm text-ink placeholder:text-muted focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/25"
                        >
                        <button
                            type="submit"
                            class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-md bg-brand-700 px-3.5 text-sm font-semibold text-white transition-colors hover:bg-brand-800"
                        >
                            {{ __('common.search') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="hidden items-center gap-2 lg:flex">
                <x-public.header-controls
                    menu-id="desktop-language-switcher-menu"
                    :locale-urls="$localeUrls"
                    :locales-config="$localesConfig"
                    :current-locale="$currentLocale"
                    :active-locale-meta="$activeLocaleMeta"
                />
            </div>

            <button
                type="button"
                data-mobile-nav-open
                aria-expanded="false"
                aria-controls="mobile-nav-drawer"
                class="inline-flex min-h-[44px] min-w-[44px] items-center gap-1.5 rounded-md border border-line bg-surface px-3 text-sm font-semibold text-ink hover:bg-brand-100 lg:hidden"
            >
                <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>{{ __('nav.menu') }}</span>
            </button>
        </div>
    </div>

    <dialog
        id="mobile-nav-drawer"
        data-mobile-nav-drawer
        aria-label="{{ __('nav.mobile_navigation') }}"
        class="m-0 ml-auto h-full max-h-full w-full max-w-sm border-l border-line bg-canvas p-0 text-body shadow-xl backdrop:bg-black/50"
    >
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <span class="font-display text-base font-semibold text-ink">{{ $brandLabel }}</span>
                <button
                    type="button"
                    data-mobile-nav-close
                    aria-label="{{ __('nav.close_menu') }}"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md border border-line bg-surface text-ink hover:bg-surface-soft"
                >
                    <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav aria-label="{{ __('nav.mobile_menu_drawer') }}" class="flex-1 overflow-y-auto px-4 py-4">
                <form method="GET" action="{{ route('search.index') }}" role="search" aria-label="{{ __('pages.search.form_label') }}" class="mb-4 flex items-center gap-2">
                    <label for="mobile-drawer-search-input" class="sr-only">{{ __('pages.search.input_label') }}</label>
                    <input
                        id="mobile-drawer-search-input"
                        type="search"
                        name="q"
                        maxlength="100"
                        placeholder="{{ __('nav.search_placeholder') }}"
                        class="min-h-[44px] w-full flex-1 rounded-md border border-line bg-surface px-3 text-sm text-ink placeholder:text-muted focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/25"
                    >
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-md bg-brand-700 px-3.5 text-sm font-semibold text-white hover:bg-brand-800"
                    >
                        {{ __('common.search') }}
                    </button>
                </form>

                <ul class="space-y-1">
                    @foreach ($mobileNavItems as $item)
                        <li>
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="flex min-h-[44px] items-center rounded-md px-3.5 py-2.5 text-base transition-colors {{ $item['active']
                                    ? 'bg-brand-100 font-semibold text-brand-900'
                                    : 'font-medium text-body hover:bg-brand-100/60 hover:text-ink' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                @if ($siteContext->hasPublicCv())
                    <div class="mt-6 border-t border-line pt-4">
                        <a
                            href="{{ route('cv.download') }}"
                            class="flex min-h-[44px] w-full items-center justify-center rounded-md bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-800"
                        >
                            {{ __('pages.home.download_cv') }}
                        </a>
                    </div>
                @endif
            </nav>
        </div>
    </dialog>
</header>
