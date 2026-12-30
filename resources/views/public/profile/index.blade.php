@php
    $profileJsonLd = $profile ? array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile->display_name,
        'jobTitle' => $profile->headline,
        'affiliation' => filled($profile->affiliation) ? ['@type' => 'Organization', 'name' => $profile->affiliation] : null,
        'url' => route('profile.index'),
    ]) : null;
@endphp

<x-layouts.public
    title="Profil Akademik"
    :description="$profile?->short_bio"
    :canonical="route('profile.index')"
    :structured-data="$profileJsonLd"
>
    <x-public.page-header
        :title="$profile?->display_name ?: 'Profil Akademik'"
        :description="$profile?->headline"
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Profil']]"
    >
        <x-slot:actions>
            <a href="{{ route('profile.educations') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Pendidikan</a>
            <a href="{{ route('profile.experiences') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Pengalaman</a>
            <a href="{{ route('profile.positions') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Jabatan Akademik</a>
            <a href="{{ route('profile.expertises') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Keahlian</a>
            @if ($siteContext->hasPublicCv())
                <a href="{{ route('cv.download') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">Unduh CV (PDF)</a>
            @endif
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-12">
        @if ($profile)
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Biografi</h2>
                    @if (filled($profile->biography))
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($profile->biography) !!}
                        </div>
                    @elseif (filled($profile->short_bio))
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-body">{{ $profile->short_bio }}</p>
                    @else
                        <p class="mt-4 text-sm text-muted">Biografi lengkap belum ditambahkan.</p>
                    @endif
                </div>

                <aside class="lg:col-span-4">
                    <div class="rounded-xl border border-line bg-surface p-6 space-y-4">
                        @if (filled($profile->photo_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}"
                                alt="Foto {{ $profile->display_name }}"
                                width="360"
                                height="420"
                                class="aspect-[4/4.5] w-full rounded-lg object-cover"
                            >
                        @endif
                        <h3 class="font-display text-base font-semibold text-brand-950">Informasi Afiliasi</h3>
                        <dl class="space-y-2.5 text-sm">
                            @if (filled($profile->affiliation))
                                <div>
                                    <dt class="text-xs text-muted">Institusi</dt>
                                    <dd class="font-medium text-ink">{{ $profile->affiliation }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->faculty))
                                <div>
                                    <dt class="text-xs text-muted">Fakultas</dt>
                                    <dd class="font-medium text-ink">{{ $profile->faculty }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->department))
                                <div>
                                    <dt class="text-xs text-muted">Program Studi</dt>
                                    <dd class="font-medium text-ink">{{ $profile->department }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->orcid_id))
                                <div>
                                    <dt class="text-xs text-muted">ORCID iD</dt>
                                    <dd class="font-medium text-ink">{{ $profile->orcid_id }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->scopus_id))
                                <div>
                                    <dt class="text-xs text-muted">Scopus ID</dt>
                                    <dd class="font-medium text-ink">{{ $profile->scopus_id }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->sinta_id))
                                <div>
                                    <dt class="text-xs text-muted">SINTA ID</dt>
                                    <dd class="font-medium text-ink">{{ $profile->sinta_id }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </aside>
            </div>
        @else
            <x-public.empty-state
                title="Profil akademik belum dipublikasikan"
                message="Data profil utama akan ditampilkan setelah diterbitkan melalui panel admin."
            />
        @endif

        @if ($positions->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Jabatan Akademik</h2>
                    <a href="{{ route('profile.positions') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
                </div>
                <ol class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($positions as $pos)
                        <li class="p-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-display text-base font-semibold text-brand-950">{{ $pos->position_title }}</p>
                                <p class="text-sm text-muted">{{ $pos->institution }}</p>
                            </div>
                            <p class="text-sm font-medium text-ink">
                                TMT {{ $pos->tmt_date?->translatedFormat('d M Y') }}
                                {{ $pos->is_current ? '(Aktif)' : ($pos->end_date ? 's.d. '.$pos->end_date->translatedFormat('d M Y') : '') }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if ($educations->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Riwayat Pendidikan</h2>
                    <a href="{{ route('profile.educations') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
                </div>
                <ol class="mt-4 space-y-4 border-l-2 border-line pl-5">
                    @foreach ($educations as $edu)
                        <li>
                            <p class="text-xs font-semibold text-brand-800">
                                {{ $edu->degree_level }}
                                @if ($edu->start_year)
                                    ({{ $edu->start_year }} {{ $edu->is_current ? 's.d. Sekarang' : ($edu->end_year ? 's.d. '.$edu->end_year : '') }})
                                @endif
                            </p>
                            <p class="mt-0.5 font-display text-base font-semibold text-brand-950">{{ $edu->field_of_study }}</p>
                            <p class="text-sm text-muted">{{ $edu->institution }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if ($experiences->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Pengalaman</h2>
                    <a href="{{ route('profile.experiences') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
                </div>
                <ul class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($experiences as $exp)
                        <li class="p-5">
                            <p class="font-display text-base font-semibold text-brand-950">{{ $exp->title }}</p>
                            <p class="text-sm text-body">{{ $exp->organization }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($expertises->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Bidang Keahlian</h2>
                    <a href="{{ route('profile.expertises') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Detail keahlian</a>
                </div>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($expertises as $exp)
                        <li class="rounded-lg border border-line bg-surface p-4">
                            <p class="font-display text-sm font-semibold text-brand-950">{{ $exp->name }}</p>
                            @if (filled($exp->category))
                                <p class="mt-0.5 text-xs text-muted">{{ $exp->category }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts.public>
