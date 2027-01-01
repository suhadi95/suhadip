@props([
    'menuId',
    'localeUrls',
    'localesConfig',
    'currentLocale',
    'activeLocaleMeta',
])

{{-- Language Switcher --}}
<div class="nav-dropdown relative" data-nav-dropdown data-open="false">
    <button
        type="button"
        data-nav-dropdown-trigger
        aria-expanded="false"
        aria-haspopup="true"
        aria-controls="{{ $menuId }}"
        aria-label="{{ __('common.language_switcher_label') }}: {{ $activeLocaleMeta['name'] }}"
        title="{{ __('common.language_switcher_label') }}"
        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-full border border-line bg-surface-soft px-3 text-xs font-semibold text-ink transition-colors hover:bg-brand-100 hover:text-brand-900"
    >
        <svg aria-hidden="true" class="h-3.5 w-3.5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a13.5 13.5 0 000 18M12 3a13.5 13.5 0 010 18" />
        </svg>
        <span>{{ $activeLocaleMeta['code'] }}</span>
        <svg aria-hidden="true" class="nav-dropdown-chevron h-3.5 w-3.5 text-muted transition-transform duration-150" data-nav-dropdown-chevron fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div
        id="{{ $menuId }}"
        data-nav-dropdown-menu
        class="nav-dropdown-menu absolute right-0 top-full z-50 min-w-[190px] pt-1.5"
    >
        <div class="rounded-md border border-line bg-surface p-1 shadow-lg">
            @foreach ($localesConfig as $localeKey => $meta)
                @php $isCurrentLocale = $localeKey === $currentLocale; @endphp
                <a
                    href="{{ $localeUrls[$localeKey] ?? route('home', ['locale' => $localeKey]) }}"
                    hreflang="{{ $localeKey }}"
                    @if ($isCurrentLocale) aria-current="true" @endif
                    class="flex min-h-[36px] items-center justify-start gap-2.5 whitespace-nowrap rounded px-2.5 py-1.5 text-xs transition-colors {{ $isCurrentLocale
                        ? 'bg-brand-100 font-semibold text-brand-900'
                        : 'font-medium text-body hover:bg-brand-100/70 hover:text-ink' }}"
                >
                    <span class="inline-flex w-6 shrink-0 font-semibold">{{ $meta['code'] }}</span>
                    <span class="text-left text-xs {{ $isCurrentLocale ? 'text-brand-900' : 'text-muted' }}">{{ $meta['name'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Theme Switcher (Icon-Only) --}}
<div class="theme-switcher" role="group" aria-label="{{ __('common.theme_group_label') }}">
    <button
        type="button"
        data-theme-option="system"
        aria-pressed="false"
        aria-label="{{ __('common.theme_system_label') }}"
        title="{{ __('common.theme_system_title') }}"
        class="theme-switcher-btn"
    >
        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <rect x="3" y="4" width="18" height="12" rx="2" />
            <path stroke-linecap="round" d="M8 20h8M12 16v4" />
        </svg>
    </button>
    <button
        type="button"
        data-theme-option="light"
        aria-pressed="false"
        aria-label="{{ __('common.theme_light_label') }}"
        title="{{ __('common.theme_light_title') }}"
        class="theme-switcher-btn"
    >
        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <circle cx="12" cy="12" r="4" />
            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
        </svg>
    </button>
    <button
        type="button"
        data-theme-option="dark"
        aria-pressed="false"
        aria-label="{{ __('common.theme_dark_label') }}"
        title="{{ __('common.theme_dark_title') }}"
        class="theme-switcher-btn"
    >
        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
    </button>
</div>
