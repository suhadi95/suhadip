@php
    $path = ltrim(request()->path(), '/');
    $supportedLocales = config('localization.supported_locales', ['id', 'en']);
    $defaultLocale = config('localization.default_locale', 'id');
    $firstSegment = explode('/', $path)[0] ?? '';
    $errorLocale = in_array($firstSegment, $supportedLocales, true)
        ? $firstSegment
        : (in_array(app()->getLocale(), $supportedLocales, true) ? app()->getLocale() : $defaultLocale);

    $code = __("errors.{$errorKey}.code", [], $errorLocale);
    $label = __("errors.{$errorKey}.label", [], $errorLocale);
    $heading = __("errors.{$errorKey}.title", [], $errorLocale);
    $description = __("errors.{$errorKey}.description", [], $errorLocale);

    $homeUrl = url('/'.$errorLocale);
    $searchUrl = url('/'.$errorLocale.'/cari');
@endphp
<!DOCTYPE html>
<html lang="{{ $errorLocale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $code }} — {{ $label }} | {{ __('errors.app_name', [], $errorLocale) }}</title>
    <script>
        (function () {
            try {
                var pref = localStorage.getItem('theme_preference');
                if (pref !== 'light' && pref !== 'dark' && pref !== 'system') {
                    pref = 'system';
                }
                var isDark = pref === 'dark' || (pref === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
                document.documentElement.dataset.themePreference = pref;
            } catch (e) {
                document.documentElement.dataset.theme = 'light';
                document.documentElement.dataset.themePreference = 'system';
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-body antialiased">
    <header class="border-b border-line">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between px-4.5 py-4 sm:px-6 lg:px-10">
            <a href="{{ $homeUrl }}" class="font-serif text-lg font-semibold tracking-tight text-ink hover:text-brand-800">
                {{ __('errors.app_name', [], $errorLocale) }}
            </a>
            <span class="text-xs font-medium uppercase tracking-widest text-muted">
                HTTP {{ $code }}
            </span>
        </div>
    </header>

    <main id="main-content" class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-[1200px] px-4.5 py-14 sm:px-6 lg:px-10 lg:py-20">
            <div class="max-w-2xl border-l-2 border-accent-700 pl-6 sm:pl-8">
                <p class="text-xs font-semibold uppercase tracking-widest text-accent-700">
                    {{ $code }} · {{ $label }}
                </p>
                <h1 class="mt-3 font-serif text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                    {{ $heading }}
                </h1>
                <p class="mt-4 text-base leading-relaxed text-body">
                    {{ $description }}
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($errorKey === '404')
                        <a
                            href="{{ $homeUrl }}"
                            class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
                        >
                            {{ __('errors.actions.back_home', [], $errorLocale) }}
                        </a>
                        <a
                            href="{{ $searchUrl }}"
                            class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-soft focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
                        >
                            {{ __('errors.actions.search_portfolio', [], $errorLocale) }}
                        </a>
                    @elseif ($errorKey === '500')
                        <a
                            href="{{ $homeUrl }}"
                            class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
                        >
                            {{ __('errors.actions.back_home', [], $errorLocale) }}
                        </a>
                        <button
                            type="button"
                            onclick="window.location.reload()"
                            class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-surface-soft focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
                        >
                            {{ __('errors.actions.retry', [], $errorLocale) }}
                        </button>
                    @else
                        <button
                            type="button"
                            onclick="window.location.reload()"
                            class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-700 focus:ring-offset-2"
                        >
                            {{ __('errors.actions.retry', [], $errorLocale) }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-line bg-surface-soft">
        <div class="mx-auto max-w-[1200px] px-4.5 py-5 text-xs text-muted sm:px-6 lg:px-10">
            &copy; {{ date('Y') }} {{ __('errors.app_name', [], $errorLocale) }}
        </div>
    </footer>
</body>
</html>
