@php
    use Filament\Support\Icons\Heroicon;
    use Filament\View\PanelsIconAlias;

    $modes = [
        'light' => [
            'icon' => Heroicon::Sun,
            'alias' => PanelsIconAlias::THEME_SWITCHER_LIGHT_BUTTON,
            'label' => __('filament-panels::layout.actions.theme_switcher.light.label'),
        ],
        'dark' => [
            'icon' => Heroicon::Moon,
            'alias' => PanelsIconAlias::THEME_SWITCHER_DARK_BUTTON,
            'label' => __('filament-panels::layout.actions.theme_switcher.dark.label'),
        ],
        'system' => [
            'icon' => Heroicon::ComputerDesktop,
            'alias' => PanelsIconAlias::THEME_SWITCHER_SYSTEM_BUTTON,
            'label' => __('filament-panels::layout.actions.theme_switcher.system.label'),
        ],
    ];
@endphp

@if (filament()->hasDarkMode() && (! filament()->isDarkModeForced()) && filament()->hasThemeSwitcher())
    <div
        x-data="{ theme: localStorage.getItem('filament:theme:mode') || @js(filament()->getDefaultThemeMode()->value) }"
        x-on:theme-changed.window="theme = $event.detail"
        role="group"
        aria-label="{{ __('filament-panels::layout.actions.theme_switcher.label') }}"
        data-admin-theme-switcher
        class="fi-theme-switcher rounded-lg border border-gray-200 bg-white/80 p-0.5 dark:border-white/10 dark:bg-gray-900/80"
    >
        @foreach ($modes as $mode => $config)
            <button
                type="button"
                aria-label="{{ $config['label'] }}"
                data-theme-option="{{ $mode }}"
                x-on:click="if (theme !== @js($mode)) { theme = @js($mode); $dispatch('theme-changed', theme); }"
                x-tooltip="{
                    content: @js($config['label']),
                    theme: $store.theme,
                }"
                x-bind:aria-pressed="theme === @js($mode) ? 'true' : 'false'"
                x-bind:class="{ 'fi-active': theme === @js($mode) }"
                class="fi-theme-switcher-btn"
            >
                {{ \Filament\Support\generate_icon_html($config['icon'], alias: $config['alias']) }}
            </button>
        @endforeach
    </div>
@endif
