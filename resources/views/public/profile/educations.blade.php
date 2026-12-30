<x-layouts.public title="Riwayat Pendidikan">
    <x-public.page-header
        title="Riwayat Pendidikan"
        description="Latar belakang pendidikan formal yang telah ditempuh."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil', 'url' => route('profile.index')], ['label' => 'Pendidikan']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($educations->isNotEmpty())
            <ol class="space-y-6 border-l-2 border-brand-800/30 pl-6">
                @foreach ($educations as $edu)
                    <li class="rounded-xl border border-line bg-surface p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            <x-public.status-badge tone="info">{{ $edu->degree_level }}</x-public.status-badge>
                            @if ($edu->start_year)
                                <span>
                                    {{ $edu->start_year }} {{ $edu->is_current ? 's.d. Sekarang' : ($edu->end_year ? 's.d. '.$edu->end_year : '') }}
                                </span>
                            @endif
                        </div>
                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $edu->field_of_study }}</h2>
                        <p class="mt-1 text-sm font-medium text-ink">
                            {{ collect([$edu->institution, $edu->location])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($edu->thesis_title))
                            <p class="mt-2 text-sm text-body">Topik akhir: {{ $edu->thesis_title }}</p>
                        @endif
                        @if (filled($edu->description))
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $edu->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @else
            <x-public.empty-state title="Belum ada data pendidikan yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
