@php
    $articleTitle = $article->t('title');
    $articleExcerpt = $article->t('excerpt');
    $articleContent = $article->t('content');
    $articleAlt = $article->t('featured_image_alt') ?: $articleTitle;
    $articleOgImage = filled($article->featured_image_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path)
        : null;
    $articleJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $articleTitle,
        'description' => $articleExcerpt,
        'datePublished' => $article->published_at?->toAtomString(),
        'dateModified' => $article->updated_at?->toAtomString(),
        'author' => $article->profile ? [
            '@type' => 'Person',
            'name' => $article->profile->display_name,
        ] : null,
        'image' => $articleOgImage,
        'url' => route('articles.show', $article->slug),
    ]);
@endphp

<x-layouts.public
    :title="$articleTitle"
    :description="$articleExcerpt"
    :canonical="route('articles.show', $article->slug)"
    og-type="article"
    :og-image="$articleOgImage"
    :structured-data="$articleJsonLd"
>
    <article>
        <header class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[820px] px-5 py-10 sm:px-7 lg:py-14">
                <nav aria-label="{{ __('nav.breadcrumb') }}" class="mb-4 text-sm text-muted">
                    <ol class="flex flex-wrap items-center gap-2">
                        <li><a href="{{ route('home') }}" class="hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.home') }}</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.articles') }}</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li aria-current="page" class="font-medium text-ink">{{ \Illuminate\Support\Str::limit($articleTitle, 45) }}</li>
                    </ol>
                </nav>

                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                    @if ($article->category)
                        <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" class="font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $article->category->t('name') }}
                        </a>
                        <span aria-hidden="true">/</span>
                    @endif
                    <time datetime="{{ $article->published_at?->toDateString() }}">
                        {{ $article->published_at?->translatedFormat('d F Y') }}
                    </time>
                    @if ($article->reading_time_minutes)
                        <span aria-hidden="true">/</span>
                        <span>{{ __('pages.articles.reading_time', ['minutes' => $article->reading_time_minutes]) }}</span>
                    @endif
                </div>

                <h1 class="mt-3 font-display text-3xl font-medium leading-tight text-ink sm:text-4xl">
                    {{ $articleTitle }}
                </h1>

                @if (filled($articleExcerpt))
                    <p class="mt-4 max-w-[65ch] text-base leading-relaxed text-body sm:text-lg">
                        {{ $articleExcerpt }}
                    </p>
                @endif
            </div>
        </header>

        <div class="mx-auto max-w-[820px] px-5 py-10 sm:px-7 lg:py-12">
            <x-public.translation-fallback-notice :model="$article" />

            @if (filled($article->featured_image_path))
                <figure class="mb-8 overflow-hidden rounded-md border border-line bg-surface">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path) }}"
                        alt="{{ $articleAlt }}"
                        width="820"
                        height="460"
                        fetchpriority="high"
                        class="aspect-video w-full object-cover"
                    >
                </figure>
            @endif

            <div class="editorial-prose">
                {!! \App\Support\HtmlSanitizer::clean($articleContent) !!}
            </div>

            @if ($article->tags->isNotEmpty())
                <div class="mt-10 border-t border-line pt-6">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('pages.articles.tags') }}</p>
                    <ul class="mt-2.5 flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <li>
                                <a
                                    href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                                    class="inline-flex min-h-[36px] items-center rounded-md border border-line bg-surface px-3 text-xs font-medium text-ink hover:bg-surface-soft"
                                >
                                    #{{ $tag->t('name') }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </article>
</x-layouts.public>
