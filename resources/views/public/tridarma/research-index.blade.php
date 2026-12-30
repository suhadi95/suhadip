<x-layouts.public title="Penelitian">
    <x-public.page-header
        title="Penelitian"
        description="Daftar penelitian ilmiah yang telah atau sedang dilaksanakan."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tridarma', 'url' => route('tridarma.index')], ['label' => 'Penelitian']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($researches->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($researches as $research)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            @if ($research->start_year)
                                <span class="font-semibold text-brand-900">
                                    {{ $research->start_year }}{{ $research->is_ongoing ? ' s.d. Sekarang' : ($research->end_year ? ' s.d. '.$research->end_year : '') }}
                                </span>
                                <span aria-hidden="true">/</span>
                            @endif
                            <span>{{ $research->role }}</span>
                            @if (filled($research->funding_source))
                                <span aria-hidden="true">/</span>
                                <span>{{ $research->funding_source }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">
                            <a href="{{ route('tridarma.research.show', $research->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $research->title }}
                            </a>
                        </h2>

                        @if (filled($research->summary))
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-body">{{ $research->summary }}</p>
                        @endif

                        <p class="mt-3 text-xs text-muted">
                            Tim tercatat: {{ $research->members_count }} anggota
                            @if (filled($research->partner))
                                | Mitra: {{ $research->partner }}
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>

            @if ($researches->hasPages())
                <div class="mt-6">{{ $researches->links() }}</div>
            @endif
        @else
            <x-public.empty-state title="Belum ada data penelitian yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
