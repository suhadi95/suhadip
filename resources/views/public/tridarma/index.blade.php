<x-layouts.public title="Tridarma Perguruan Tinggi">
    <x-public.page-header
        title="Tridarma Perguruan Tinggi"
        description="Ringkasan aktivitas pengajaran, penelitian, pengabdian kepada masyarakat, serta hibah dan pendanaan."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tridarma']]"
    >
        <x-slot:actions>
            <a href="{{ route('tridarma.teaching') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Pengajaran</a>
            <a href="{{ route('tridarma.research.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Penelitian</a>
            <a href="{{ route('tridarma.service.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Pengabdian</a>
            <a href="{{ route('tridarma.grants.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Hibah &amp; Pendanaan</a>
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-12">
        <div class="grid gap-6 md:grid-cols-3">
            <section class="rounded-xl border border-line bg-surface p-6">
                <h2 class="font-display text-xl font-bold text-brand-950">Pengajaran</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    Daftar mata kuliah dan aktivitas pengajaran per semester yang dipublikasikan.
                </p>
                <p class="mt-4 text-sm font-semibold text-ink">
                    {{ $counts['courses'] }} mata kuliah | {{ $counts['teachings'] }} aktivitas tercatat
                </p>
                <a href="{{ route('tridarma.teaching') }}" class="mt-4 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                    Lihat pengajaran
                </a>
            </section>

            <section class="rounded-xl border border-line bg-surface p-6">
                <h2 class="font-display text-xl font-bold text-brand-950">Penelitian</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    Rekam jejak riset akademik beserta peran tim, periode, sumber dana publik, dan luaran.
                </p>
                <p class="mt-4 text-sm font-semibold text-ink">
                    {{ $counts['researches'] }} kegiatan penelitian
                </p>
                <a href="{{ route('tridarma.research.index') }}" class="mt-4 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                    Lihat penelitian
                </a>
            </section>

            <section class="rounded-xl border border-line bg-surface p-6">
                <h2 class="font-display text-xl font-bold text-brand-950">Pengabdian</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    Kegiatan pengabdian kepada masyarakat bersama mitra dan kontribusi penerapan keilmuan.
                </p>
                <p class="mt-4 text-sm font-semibold text-ink">
                    {{ $counts['services'] }} kegiatan pengabdian
                </p>
                <a href="{{ route('tridarma.service.index') }}" class="mt-4 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                    Lihat pengabdian
                </a>
            </section>
        </div>

        @if ($latestGrants->isNotEmpty())
            <section>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950">Hibah &amp; Pendanaan</h2>
                        <p class="mt-1 text-sm text-muted">
                            {{ $counts['grants_awarded'] }} hibah didanai, {{ $counts['grants_proposal'] }} catatan pengajuan/evaluasi proposal.
                        </p>
                    </div>
                    <a href="{{ route('tridarma.grants.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Semua hibah &amp; filter
                    </a>
                </div>

                <div class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($latestGrants as $grant)
                        <article class="p-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                                        {{ $grant->grant_status->getLabel() }}
                                    </x-public.status-badge>
                                    <span class="text-xs text-muted">{{ $grant->grant_type->getLabel() }}</span>
                                </div>
                                <h3 class="mt-1.5 font-display text-base font-semibold text-brand-950">
                                    <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $grant->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted">{{ $grant->funding_agency }}</p>
                            </div>
                            @if ($grant->award_year)
                                <span class="text-sm font-semibold text-ink">{{ $grant->award_year }}</span>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.public>
