@php
    $articleOgImage = filled($article->featured_image_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path)
        : null;
    $articleJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->excerpt,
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
    :title="$article->title"
    :description="$article->excerpt"
    :canonical="route('articles.show', $article->slug)"
    og-type="article"
    :og-image="$articleOgImage"
    :structured-data="$articleJsonLd"
>
    <article>
        <header class="border-b border-line bg-surface">
            <div class="mx-auto max-w-[820px] px-4.5 py-10 sm:px-6 lg:py-14">
                <nav aria-label="Breadcrumb" class="mb-4 text-sm text-muted">
                    <ol class="flex flex-wrap items-center gap-2">
                        <li><a href="{{ route('home') }}" class="hover:text-brand-800 hover:underline underline-offset-4">Beranda</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-brand-800 hover:underline underline-offset-4">Artikel</a></li>
                        <li aria-hidden="true" class="text-line">/</li>
                        <li aria-current="page" class="font-medium text-ink">{{ \Illuminate\Support\Str::limit($article->title, 45) }}</li>
                    </ol>
                </nav>

                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                    @if ($article->category)
                        <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" class="font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $article->category->name }}
                        </a>
                        <span aria-hidden="true">/</span>
                    @endif
                    <time datetime="{{ $article->published_at?->toDateString() }}">
                        {{ $article->published_at?->translatedFormat('d F Y') }}
                    </time>
                    @if ($article->reading_time_minutes)
                        <span aria-hidden="true">/</span>
                        <span>{{ $article->reading_time_minutes }} menit baca</span>
                    @endif
                </div>

                <h1 class="mt-3 font-display text-3xl font-bold leading-tight text-brand-950 sm:text-4xl">
                    {{ $article->title }}
                </h1>

                @if (filled($article->excerpt))
                    <p class="mt-4 text-base leading-relaxed text-body sm:text-lg">
                        {{ $article->excerpt }}
                    </p>
                @endif
            </div>
        </header>

        <div class="mx-auto max-w-[820px] px-4.5 py-10 sm:px-6 lg:py-12">
            @if (filled($article->featured_image_path))
                <figure class="mb-8 overflow-hidden rounded-xl border border-line bg-surface">
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path) }}"
                        alt="{{ $article->featured_image_alt ?: $article->title }}"
                        width="820"
                        height="460"
                        fetchpriority="high"
                        class="aspect-video w-full object-cover"
                    >
                </figure>
            @endif

            <div class="editorial-prose">
                {!! \App\Support\HtmlSanitizer::clean($article->content) !!}
            </div>

            @if ($article->tags->isNotEmpty())
                <div class="mt-10 border-t border-line pt-6">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Topik Terkait</p>
                    <ul class="mt-2.5 flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <li>
                                <a
                                    href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                                    class="inline-flex min-h-[36px] items-center rounded-md border border-line bg-surface px-3 text-xs font-medium text-ink hover:bg-surface-soft"
                                >
                                    #{{ $tag->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </article>
</x-layouts.public>
