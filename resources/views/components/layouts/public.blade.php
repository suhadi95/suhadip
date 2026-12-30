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
    $resolvedSiteName = $siteContext->siteName();
    $resolvedTitle = filled($title) ? "{$title} | {$resolvedSiteName}" : $resolvedSiteName;
    $rawDescription = $description ?: ($siteContext->settings()?->meta_description ?: $siteContext->primaryProfile()?->short_bio);
    $resolvedDescription = filled($rawDescription)
        ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($rawDescription))), 160)
        : null;
    $resolvedCanonical = $canonical ?: url()->current();
    $indexingEnabled = $siteContext->settings()?->robots_index_enabled ?? true;
    $resolvedRobots = $robots ?: (! $indexingEnabled ? 'noindex, nofollow' : (request()->query() !== [] ? 'noindex, follow' : 'index, follow'));
    $resolvedOgImage = $ogImage ?: (filled($siteContext->primaryProfile()?->photo_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($siteContext->primaryProfile()->photo_path)
        : null);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $resolvedTitle }}</title>
    <meta name="robots" content="{{ $resolvedRobots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    @if (filled($resolvedDescription))
        <meta name="description" content="{{ $resolvedDescription }}">
    @endif

    <meta property="og:locale" content="id_ID">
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-body">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-brand-950 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <x-public.header />

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <x-public.footer />
</body>
</html>
