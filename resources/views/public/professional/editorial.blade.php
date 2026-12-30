<x-layouts.public title="Editor &amp; Reviewer Jurnal">
    <x-public.page-header
        title="Editor &amp; Reviewer Jurnal"
        description="Pengalaman sebagai editor, dewan editorial, dan mitra bestari jurnal ilmiah."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Portofolio Profesional', 'url' => route('professional.index')],
            ['label' => 'Editor & Reviewer'],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($editorialExperiences->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($editorialExperiences as $item)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <x-public.status-badge tone="info">{{ $item->role->getLabel() }}</x-public.status-badge>
                            <span class="text-xs text-muted">
                                {{ $item->period_label ?: ($item->start_year ? $item->start_year.($item->is_current ? ' s.d. Sekarang' : ($item->end_year ? ' s.d. '.$item->end_year : '')) : '') }}
                            </span>
                        </div>
                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $item->journal_name }}</h2>
                        <p class="mt-1 text-sm text-body">
                            {{ collect([$item->publisher, filled($item->issn) ? 'ISSN: '.$item->issn : null])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($item->description))
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item->description }}</p>
                        @endif
                        @if ($safeJournalUrl = \App\Support\SafeUrl::httpUrl($item->journal_url))
                            <a href="{{ $safeJournalUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline underline-offset-4">
                                Laman Jurnal
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($editorialExperiences->hasPages())
                <div class="mt-6">{{ $editorialExperiences->links() }}</div>
            @endif
        @else
            <x-public.empty-state title="Belum ada pengalaman editorial yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
