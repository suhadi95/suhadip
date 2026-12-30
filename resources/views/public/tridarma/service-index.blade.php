<x-layouts.public title="Pengabdian kepada Masyarakat">
    <x-public.page-header
        title="Pengabdian kepada Masyarakat"
        description="Kegiatan pengabdian, pendampingan, dan kolaborasi mitra masyarakat."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tridarma', 'url' => route('tridarma.index')], ['label' => 'Pengabdian']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($services->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($services as $service)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            @if ($service->start_year)
                                <span class="font-semibold text-brand-900">
                                    {{ $service->start_year }}{{ $service->is_ongoing ? ' s.d. Sekarang' : ($service->end_year ? ' s.d. '.$service->end_year : '') }}
                                </span>
                                <span aria-hidden="true">/</span>
                            @endif
                            <span>{{ $service->role }}</span>
                            @if (filled($service->partner))
                                <span aria-hidden="true">/</span>
                                <span>Mitra: {{ $service->partner }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">
                            <a href="{{ route('tridarma.service.show', $service->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $service->title }}
                            </a>
                        </h2>

                        @if (filled($service->summary))
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-body">{{ $service->summary }}</p>
                        @endif

                        <p class="mt-3 text-xs text-muted">
                            Tim tercatat: {{ $service->members_count }} anggota
                            @if (filled($service->location))
                                | Lokasi: {{ $service->location }}
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>

            @if ($services->hasPages())
                <div class="mt-6">{{ $services->links() }}</div>
            @endif
        @else
            <x-public.empty-state title="Belum ada kegiatan pengabdian yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
