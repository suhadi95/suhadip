@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
    'robots' => null,
    'structuredData' => null,
])

@php
    $currentLocale = app()->getLocale();
    $supportedLocales = config('localization.supported_locales', ['id', 'en']);
    $defaultLocale = config('localization.default_locale', 'id');
    $ogLocale = config("localization.locales.{$currentLocale}.og_locale", 'id_ID');

    $resolvedSiteName = $siteContext->siteName();
    $resolvedTitle = filled($title) ? "{$title} | {$resolvedSiteName}" : $resolvedSiteName;
    $rawDescription = $description
        ?: ($siteContext->settings()?->t('meta_description') ?: $siteContext->primaryProfile()?->t('short_bio'));
    $resolvedDescription = filled($rawDescription)
        ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rawDescription))), 160)
        : null;
    $resolvedCanonical = $canonical ?: url()->current();
    $indexingEnabled = $siteContext->settings()?->robots_index_enabled ?? true;
    $resolvedRobots = $robots ?: (! $indexingEnabled ? 'noindex, nofollow' : (request()->query() !== [] ? 'noindex, follow' : 'index, follow'));
    $rawOgImage = $ogImage ?: (filled($siteContext->primaryProfile()?->photo_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($siteContext->primaryProfile()->photo_path)
        : null);
    $resolvedOgImage = filled($rawOgImage) && str_starts_with($rawOgImage, '/')
        ? url($rawOgImage)
        : $rawOgImage;

    $currentRoute = request()->route();
    $routeName = $currentRoute?->getName();
    $routeParams = $currentRoute?->parameters() ?? [];
    $hreflangUrls = [];
    if (filled($routeName) && ! str_starts_with($routeName, 'legacy.') && $routeName !== 'cv.download') {
        foreach ($supportedLocales as $localeCode) {
            $hreflangUrls[$localeCode] = route($routeName, array_merge($routeParams, ['locale' => $localeCode]));
        }
        $hreflangUrls['x-default'] = $hreflangUrls[$defaultLocale] ?? reset($hreflangUrls);
    }
@endphp

<!DOCTYPE html>
<html lang="{{ $currentLocale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>{{ $resolvedTitle }}</title>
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
    <meta name="robots" content="{{ $resolvedRobots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    @foreach ($hreflangUrls as $hreflang => $href)
        <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
    @endforeach

    @if (filled($resolvedDescription))
        <meta name="description" content="{{ $resolvedDescription }}">
    @endif

    <meta property="og:locale" content="{{ $ogLocale }}">
    @foreach ($supportedLocales as $altLocale)
        @if ($altLocale !== $currentLocale)
            <meta property="og:locale:alternate" content="{{ config("localization.locales.{$altLocale}.og_locale", $altLocale) }}">
        @endif
    @endforeach
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $resolvedSiteName }}">
    <meta property="og:title" content="{{ $resolvedTitle }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    @if (filled($resolvedDescription))
        <meta property="og:description" content="{{ $resolvedDescription }}">
    @endif
    @if (filled($resolvedOgImage))
        <meta property="og:image" content="{{ $resolvedOgImage }}">
    @endif

    <meta name="twitter:card" content="{{ filled($resolvedOgImage) ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $resolvedTitle }}">
    @if (filled($resolvedDescription))
        <meta name="twitter:description" content="{{ $resolvedDescription }}">
    @endif
    @if (filled($resolvedOgImage))
        <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    @endif

    @if (! empty($structuredData))
        <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-body">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-md focus:bg-brand-700 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white"
    >
        {{ __('nav.skip_to_content') }}
    </a>

    <x-public.header />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-public.footer />
</body>
</html>
