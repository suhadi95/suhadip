@php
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
    :description="$publication->show_abstract_publicly ? $publication->abstract : null"
    :canonical="route('publications.show', $publication->slug)"
    og-type="article"
    :structured-data="$publicationJsonLd"
>
    <x-public.page-header
        :title="$publication->title"
        :description="$publication->authors->isNotEmpty() ? $publication->formattedAuthorList() : null"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Publikasi', 'url' => route('publications.index')],
            ['label' => \Illuminate\Support\Str::limit($publication->title, 50)],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if ($publication->show_abstract_publicly && filled($publication->abstract))
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-xl font-bold text-brand-950">Abstrak</h2>
                        <p class="mt-3 whitespace-pre-line text-base leading-relaxed text-body">
                            {{ $publication->abstract }}
                        </p>
                    </section>
                @endif

                @if ($publication->authors->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Urutan Penulis</h2>
                        <ol class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                            @foreach ($publication->authors as $author)
                                <li class="flex flex-wrap items-center justify-between gap-2 p-4 text-sm">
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
                                            <x-public.status-badge tone="info">Corresponding</x-public.status-badge>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">Metadata Bibliografis</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Jenis Publikasi</dt>
                            <dd class="font-medium text-ink">{{ $publication->publication_type->getLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Tahun Terbit</dt>
                            <dd class="font-medium text-ink">{{ $publication->publication_year }}</dd>
                        </div>
                        @if (filled($publication->journal_or_publisher))
                            <div>
                                <dt class="text-xs text-muted">Jurnal / Penerbit</dt>
                                <dd class="font-medium text-ink">{{ $publication->journal_or_publisher }}</dd>
                            </div>
                        @endif
                        @if (filled($publication->volume) || filled($publication->issue) || filled($publication->pages))
                            <div>
                                <dt class="text-xs text-muted">Volume / Nomor / Halaman</dt>
                                <dd class="font-medium text-ink">
                                    {{ collect([
                                        filled($publication->volume) ? 'Vol. '.$publication->volume : null,
                                        filled($publication->issue) ? 'No. '.$publication->issue : null,
                                        filled($publication->pages) ? 'hlm. '.$publication->pages : null,
                                    ])->filter()->implode(', ') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($publication->isbn_issn))
                            <div>
                                <dt class="text-xs text-muted">ISSN / ISBN</dt>
                                <dd class="font-medium text-ink">{{ $publication->isbn_issn }}</dd>
                            </div>
                        @endif
                        @if (filled($publication->doi))
                            <div>
                                <dt class="text-xs text-muted">DOI</dt>
                                <dd class="break-words font-medium text-ink">{{ $publication->doi }}</dd>
                            </div>
                        @endif
                        @if ($publication->is_indexing_verified && filled($publication->indexing_label))
                            <div>
                                <dt class="text-xs text-muted">Indeksasi Terverifikasi</dt>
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
                                Menuju Sumber Resmi
                            </a>
                        @endif
                        @if ($safePdfUrl = \App\Support\SafeUrl::httpUrl($publication->pdf_url))
                            <a
                                href="{{ $safePdfUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-semibold text-brand-950 hover:bg-surface-soft"
                            >
                                Unduh Naskah Resmi
                            </a>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
