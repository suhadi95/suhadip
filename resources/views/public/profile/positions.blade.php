<x-layouts.public title="Jabatan Akademik">
    <x-public.page-header
        title="Jabatan Akademik"
        description="Riwayat jabatan fungsional akademik beserta TMT."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil', 'url' => route('profile.index')], ['label' => 'Jabatan Akademik']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($positions->isNotEmpty())
            <ol class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($positions as $pos)
                    <li class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="font-display text-lg font-semibold text-brand-950">{{ $pos->position_title }}</h2>
                                @if ($pos->is_current)
                                    <x-public.status-badge tone="success">Aktif</x-public.status-badge>
                                @endif
                            </div>
                            <span class="text-sm font-medium text-ink">
                                TMT {{ $pos->tmt_date?->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-body">
                            {{ collect([$pos->institution, $pos->rank_grade])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($pos->notes))
                            <p class="mt-2 text-sm text-muted">{{ $pos->notes }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @else
            <x-public.empty-state title="Belum ada data jabatan akademik yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
