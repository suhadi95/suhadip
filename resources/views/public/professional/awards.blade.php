<x-layouts.public title="Penghargaan">
    <x-public.page-header
        title="Penghargaan"
        description="Apresiasi dan penghargaan akademik maupun profesional."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Portofolio Profesional', 'url' => route('professional.index')],
            ['label' => 'Penghargaan'],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($awards->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($awards as $award)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-muted">
                            <span class="font-semibold text-brand-900">{{ $award->award_year ?: '' }}</span>
                            @if (filled($award->award_level))
                                <x-public.status-badge tone="neutral">{{ ucfirst($award->award_level) }}</x-public.status-badge>
                            @endif
                        </div>
                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $award->title }}</h2>
                        <p class="mt-1 text-sm font-medium text-ink">{{ $award->awarding_body }}</p>
                        @if (filled($award->description))
                            <p class="mt-2 text-sm leading-relaxed text-body">{{ $award->description }}</p>
                        @endif
                        @if ($safeEvidenceUrl = \App\Support\SafeUrl::httpUrl($award->evidence_url))
                            <a href="{{ $safeEvidenceUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline underline-offset-4">
                                Referensi Publik
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($awards->hasPages())
                <div class="mt-6">{{ $awards->links() }}</div>
            @endif
        @else
            <x-public.empty-state title="Belum ada penghargaan yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
