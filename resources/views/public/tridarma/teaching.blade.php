<x-layouts.public title="Pengajaran">
    <x-public.page-header
        title="Pengajaran"
        description="Mata kuliah yang diampu dan riwayat aktivitas pengajaran."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tridarma', 'url' => route('tridarma.index')], ['label' => 'Pengajaran']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-12">
        <section>
            <h2 class="font-display text-2xl font-bold text-brand-950">Daftar Mata Kuliah</h2>
            @if ($courses->isNotEmpty())
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($courses as $course)
                        <article class="rounded-xl border border-line bg-surface p-5">
                            <div class="flex items-center justify-between gap-2 text-xs text-muted">
                                <span>{{ $course->code ?: 'Mata Kuliah' }}</span>
                                @if ($course->credits)
                                    <span>{{ $course->credits }} SKS</span>
                                @endif
                            </div>
                            <h3 class="mt-1.5 font-display text-lg font-semibold text-brand-950">{{ $course->name }}</h3>
                            @if (filled($course->level))
                                <p class="mt-1 text-xs font-medium text-brand-800">Jenjang {{ $course->level }}</p>
                            @endif
                            @if (filled($course->description))
                                <p class="mt-2 text-sm leading-relaxed text-body">{{ $course->description }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4">
                    <x-public.empty-state title="Belum ada mata kuliah yang dipublikasikan" />
                </div>
            @endif
        </section>

        <section>
            <h2 class="font-display text-2xl font-bold text-brand-950">Riwayat Aktivitas Pengajaran</h2>
            @if ($activities->isNotEmpty())
                <div class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($activities as $activity)
                        <article class="p-5 sm:flex sm:items-center sm:justify-between sm:gap-6">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-brand-800">
                                    {{ $activity->academic_year }} | Semester {{ ucfirst($activity->semester) }}
                                </p>
                                <h3 class="mt-1 font-display text-base font-semibold text-brand-950">{{ $activity->course_title }}</h3>
                                @if (filled($activity->program_study) || filled($activity->institution))
                                    <p class="mt-1 text-sm text-muted">
                                        {{ collect([$activity->program_study, $activity->institution])->filter()->implode(' | ') }}
                                    </p>
                                @endif
                            </div>
                            <p class="mt-2 text-sm font-medium text-ink sm:mt-0">{{ $activity->role }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($activities->hasPages())
                    <div class="mt-6">{{ $activities->links() }}</div>
                @endif
            @else
                <div class="mt-4">
                    <x-public.empty-state title="Belum ada aktivitas pengajaran yang dipublikasikan" />
                </div>
            @endif
        </section>
    </div>
</x-layouts.public>
