<x-layouts.public title="Riwayat Pengalaman">
    <x-public.page-header
        title="Riwayat Pengalaman"
        description="Pengalaman akademik, struktural, dan profesional."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil', 'url' => route('profile.index')], ['label' => 'Pengalaman']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($experiences->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($experiences as $exp)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-display text-lg font-semibold text-brand-950">{{ $exp->title }}</h2>
                            <span class="text-xs font-medium text-muted">
                                @if ($exp->start_date)
                                    {{ $exp->start_date->translatedFormat('M Y') }}
                                    {{ $exp->is_current ? 's.d. Sekarang' : ($exp->end_date ? 's.d. '.$exp->end_date->translatedFormat('M Y') : '') }}
                                @endif
                            </span>
                        </div>
                        <p class="mt-1 text-sm font-medium text-brand-800">
                            {{ collect([$exp->organization, $exp->location])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($exp->description))
                            <p class="mt-2.5 text-sm leading-relaxed text-body">{{ $exp->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <x-public.empty-state title="Belum ada data pengalaman yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
