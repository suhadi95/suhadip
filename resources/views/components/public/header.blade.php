@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profile.index', 'active' => request()->routeIs('profile.*')],
        ['label' => 'Tridarma', 'route' => 'tridarma.index', 'active' => request()->routeIs('tridarma.*')],
        ['label' => 'Publikasi', 'route' => 'publications.index', 'active' => request()->routeIs('publications.*')],
        ['label' => 'Portofolio Profesional', 'route' => 'professional.index', 'active' => request()->routeIs('professional.*')],
        ['label' => 'Karya Digital', 'route' => 'digital-works.index', 'active' => request()->routeIs('digital-works.*')],
        ['label' => 'Artikel', 'route' => 'articles.index', 'active' => request()->routeIs('articles.*')],
        ['label' => 'Kontak', 'route' => 'contact.index', 'active' => request()->routeIs('contact.*')],
    ];

    $brandLabel = $siteContext->primaryProfile()?->display_name ?: $siteContext->siteName();
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-surface/95 backdrop-blur-xs">
    <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-4.5 sm:px-6 lg:px-10 h-16 lg:h-[72px]">
        <a
            href="{{ route('home') }}"
            class="min-w-0 truncate font-display text-base sm:text-lg font-bold tracking-tight text-brand-950 hover:text-brand-800"
        >
            {{ $brandLabel }}
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="inline-flex min-h-[44px] items-center border-b-2 px-3 text-sm transition-colors duration-150 {{ $item['active']
                        ? 'border-brand-800 font-semibold text-brand-950'
                        : 'border-transparent font-medium text-body hover:border-line hover:text-brand-950' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button
            type="button"
            data-mobile-nav-open
            aria-expanded="false"
            aria-controls="mobile-nav-drawer"
            class="inline-flex lg:hidden min-h-[44px] min-w-[44px] items-center gap-2 rounded-lg border border-line bg-surface px-3.5 text-sm font-semibold text-brand-950 hover:bg-surface-soft"
        >
            <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span>Menu</span>
        </button>
    </div>

    <dialog
        id="mobile-nav-drawer"
        data-mobile-nav-drawer
        aria-label="Menu navigasi seluler"
        class="m-0 ml-auto h-full max-h-full w-full max-w-sm bg-surface p-0 text-body shadow-xl backdrop:bg-brand-950/50"
    >
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <span class="font-display text-base font-bold text-brand-950">{{ $brandLabel }}</span>
                <button
                    type="button"
                    data-mobile-nav-close
                    aria-label="Tutup menu"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg border border-line text-brand-950 hover:bg-surface-soft"
                >
                    <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav aria-label="Navigasi seluler" class="flex-1 overflow-y-auto px-4 py-4">
                <ul class="space-y-1">
                    @foreach ($navItems as $item)
                        <li>
                            <a
                                href="{{ route($item['route']) }}"
                                @if ($item['active']) aria-current="page" @endif
                                class="flex min-h-[44px] items-center rounded-lg px-3.5 py-2.5 text-base transition-colors {{ $item['active']
                                    ? 'bg-brand-100 font-semibold text-brand-950'
                                    : 'font-medium text-body hover:bg-surface-soft hover:text-brand-950' }}"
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
                            class="flex min-h-[44px] w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-800"
                        >
                            Unduh CV (PDF)
                        </a>
                    </div>
                @endif
            </nav>
        </div>
    </dialog>
</header>
