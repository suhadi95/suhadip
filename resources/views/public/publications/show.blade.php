@php
    $translatedTitle = app()->getLocale() !== 'id' ? $publication->t('translated_title') : null;
    $resolvedAbstract = $publication->show_abstract_publicly ? $publication->t('abstract') : null;

    $publicationJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ScholarlyArticle',
        'headline' => $publication->title,
        'datePublished' => (string) $publication->publication_year,
        'author' => $publication->authors->map(fn ($author): array => [
            '@type' => 'Person',
            'name' => $author->full_name,
        ])->values()->all(),
        'isPartOf' => filled($publication->journal_or_publisher) ? [
            '@type' => 'Periodical',
            'name' => $publication->journal_or_publisher,
        ] : null,
        'identifier' => filled($publication->doi) ? 'https://doi.org/'.$publication->doi : null,
        'url' => route('publications.show', $publication->slug),
    ]);
@endphp

<x-layouts.public
    :title="$publication->title"
    :description="$resolvedAbstract"
    :canonical="route('publications.show', $publication->slug)"
    og-type="article"
    :structured-data="$publicationJsonLd"
>
    <x-public.page-header
        :title="$publication->title"
        :description="$publication->authors->isNotEmpty() ? $publication->formattedAuthorList() : null"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.publications'), 'url' => route('publications.index')],
            ['label' => \Illuminate\Support\Str::limit($publication->title, 50)],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14">
        <x-public.translation-fallback-notice :model="$publication" />

        @if (filled($translatedTitle) && $translatedTitle !== $publication->title)
            <p class="mb-6 text-sm italic text-muted">
                {{ __('pages.publications.translated_title_label') }}: <span class="text-ink">{{ $translatedTitle }}</span>
            </p>
        @endif

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if ($publication->show_abstract_publicly && filled($resolvedAbstract))
                    <section>
                        <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.publications.abstract') }}</h2>
                        <p class="mt-3 max-w-[65ch] whitespace-pre-line font-display text-lg leading-relaxed text-body">
                            {{ $resolvedAbstract }}
                        </p>
                    </section>
                @endif

                @if ($publication->authors->isNotEmpty())
                    <section>
                        <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.publications.author_order') }}</h2>
                        <ol class="mt-3 divide-y divide-line border-t border-b border-line">
                            @foreach ($publication->authors as $author)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-3.5 text-sm">
                                    <div>
                                        <p class="font-semibold text-ink">
                                            {{ $author->pivot?->author_order }}. {{ $author->full_name }}
                                        </p>
                                        @if (filled($author->affiliation))
                                            <p class="text-xs text-muted">{{ $author->affiliation }}</p>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if (filled($author->pivot?->author_role))
                                            <span class="text-xs text-muted">{{ $author->pivot->author_role }}</span>
                                        @endif
                                        @if ($author->pivot?->is_corresponding)
                                            <x-public.status-badge tone="info">{{ __('common.corresponding') }}</x-public.status-badge>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-md border border-line bg-surface-soft p-6">
                    <h2 class="font-display text-lg font-medium text-ink">{{ __('pages.publications.bibliographic_metadata') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.publications.publication_type') }}</dt>
                            <dd class="font-medium text-ink">{{ $publication->publication_type->getLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.publications.publication_year') }}</dt>
                            <dd class="font-medium text-ink">{{ $publication->publication_year }}</dd>
                        </div>
                        @if (filled($publication->journal_or_publisher))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.publications.journal_or_publisher') }}</dt>
                                <dd class="font-medium text-ink">{{ $publication->journal_or_publisher }}</dd>
                            </div>
                        @endif
                        @if (filled($publication->volume) || filled($publication->issue) || filled($publication->pages))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.publications.volume_issue_pages') }}</dt>
                                <dd class="font-medium text-ink">
                                    {{ collect([
                                        filled($publication->volume) ? 'Vol. '.$publication->volume : null,
                                        filled($publication->issue) ? 'No. '.$publication->issue : null,
                                        filled($publication->pages) ? 'pp. '.$publication->pages : null,
                                    ])->filter()->implode(', ') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($publication->isbn_issn))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.publications.issn_isbn') }}</dt>
                                <dd class="font-medium text-ink">{{ $publication->isbn_issn }}</dd>
                            </div>
                        @endif
                        @if (filled($publication->doi))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.publications.doi') }}</dt>
                                <dd class="break-words font-medium text-ink">{{ $publication->doi }}</dd>
                            </div>
                        @endif
                        @if ($publication->is_indexing_verified && filled($publication->indexing_label))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.publications.verified_indexing') }}</dt>
                                <dd class="mt-1">
                                    <x-public.status-badge tone="info">{{ $publication->indexing_label }}</x-public.status-badge>
                                </dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-6 space-y-2.5">
                        @if ($safeOfficialUrl = \App\Support\SafeUrl::httpUrl($publication->official_url))
                            <a
                                href="{{ $safeOfficialUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800"
                            >
                                {{ __('common.official_source') }}
                            </a>
                        @endif
                        @if ($safePdfUrl = \App\Support\SafeUrl::httpUrl($publication->pdf_url))
                            <a
                                href="{{ $safePdfUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-editorial-link w-full justify-center"
                            >
                                {{ __('common.download_official_manuscript') }}
                            </a>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
