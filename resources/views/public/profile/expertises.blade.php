<x-layouts.public title="Bidang Keahlian">
    <x-public.page-header
        title="Bidang Keahlian"
        description="Topik penelitian, pengembangan sistem, dan fokus pengajaran."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil', 'url' => route('profile.index')], ['label' => 'Keahlian']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($expertises->isNotEmpty())
            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($expertises as $expertise)
                    <li class="rounded-xl border border-line bg-surface p-5">
                        @if (filled($expertise->category))
                            <p class="text-xs font-semibold uppercase tracking-wide text-accent-700">{{ $expertise->category }}</p>
                        @endif
                        <h2 class="mt-1 font-display text-lg font-semibold text-brand-950">{{ $expertise->name }}</h2>
                        @if (filled($expertise->description))
                            <p class="mt-2 text-sm leading-relaxed text-body">{{ $expertise->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <x-public.empty-state title="Belum ada data bidang keahlian yang dipublikasikan" />
        @endif
    </div>
</x-layouts.public>
