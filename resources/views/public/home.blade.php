@php
    $displayName = $profile?->display_name ?: $siteContext->siteName();
    $hasAnyTridarma = array_sum($tridarmaCounts) > 0;
    $personJsonLd = $profile ? array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $displayName,
        'jobTitle' => $profile->headline,
        'affiliation' => filled($profile->affiliation) ? ['@type' => 'Organization', 'name' => $profile->affiliation] : null,
        'url' => route('home'),
    ]) : null;
@endphp

<x-layouts.public
    :title="filled($profile?->display_name) ? $profile->display_name : 'Beranda'"
    :description="$profile?->short_bio"
    :canonical="route('home')"
    :structured-data="$personJsonLd"
>
    {{-- 1. Hero dua kolom: identitas di kiri, potret di kanan --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-4.5 py-12 sm:px-6 lg:grid-cols-12 lg:items-center lg:gap-12 lg:px-10 lg:py-20">
            <div class="lg:col-span-7">
                @if (filled($profile?->affiliation))
                    <p class="text-sm font-semibold tracking-wide text-accent-700">
                        {{ $profile->affiliation }}
                    </p>
                @endif

                <h1 class="mt-2 font-display text-3xl font-bold leading-tight text-brand-950 sm:text-4xl lg:text-[50px] lg:leading-[1.12]">
                    {{ $displayName }}
                </h1>

                @if (filled($profile?->headline))
                    <p class="mt-3 font-display text-lg font-semibold text-brand-800 sm:text-xl">
                        {{ $profile->headline }}
                    </p>
                @endif

                <p class="mt-4 max-w-2xl text-base leading-relaxed text-body sm:text-lg">
                    {{ $profile?->short_bio ?: 'Portofolio akademik pribadi yang merangkum profil profesional, aktivitas Tridarma, publikasi ilmiah, kekayaan intelektual, karya digital, dan tulisan.' }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('profile.index') }}"
                        class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-800"
                    >
                        Lihat Profil
                    </a>
                    <a
                        href="{{ route('publications.index') }}"
                        class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-5 py-2.5 text-sm font-semibold text-brand-950 transition-colors hover:bg-surface-soft"
                    >
                        Jelajahi Publikasi
                    </a>
                    @if ($siteContext->hasPublicCv())
                        <a
                            href="{{ route('cv.download') }}"
                            class="inline-flex min-h-[44px] items-center px-3 py-2.5 text-sm font-semibold text-brand-800 underline underline-offset-4 hover:text-brand-950"
                        >
                            Unduh CV (PDF)
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                @if (filled($profile?->photo_path))
                    <div class="overflow-hidden rounded-xl border border-line bg-surface-soft">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}"
                            alt="Potret profesional {{ $displayName }}"
                            width="480"
                            height="560"
                            fetchpriority="high"
                            class="aspect-[4/4.5] w-full object-cover"
                        >
                    </div>
                @else
                    <div class="flex aspect-[4/4] flex-col justify-between rounded-xl border border-line bg-canvas p-6 sm:p-8">
                        <span class="text-xs font-semibold tracking-wider uppercase text-muted">
                            Identitas Akademik
                        </span>
                        <div>
                            <p class="font-display text-2xl font-bold text-brand-950">{{ $displayName }}</p>
                            @if (filled($profile?->department) || filled($profile?->faculty))
                                <p class="mt-1 text-sm text-body">
                                    {{ collect([$profile?->department, $profile?->faculty])->filter()->implode(', ') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 2. Bidang Keahlian --}}
    @if ($expertises->isNotEmpty())
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Bidang Keahlian</h2>
                        <p class="mt-1 text-sm text-muted">Fokus kajian dan pengajaran akademik.</p>
                    </div>
                    <a href="{{ route('profile.expertises') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Semua keahlian
                    </a>
                </div>

                <ul class="mt-6 grid gap-x-8 gap-y-4 border-t border-line pt-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($expertises as $expertise)
                        <li class="border-l-2 border-accent-500 pl-3.5">
                            <p class="font-display text-base font-semibold text-brand-950">{{ $expertise->name }}</p>
                            @if (filled($expertise->category))
                                <p class="mt-0.5 text-xs text-muted">{{ $expertise->category }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- 3. Ringkasan Tridarma (hanya jika ada data nyata di database) --}}
    @if ($hasAnyTridarma)
        <section class="border-b border-line bg-surface">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Ringkasan Tridarma</h2>
                        <p class="mt-1 text-sm text-muted">Rekapitulasi data publik yang tercatat pada sistem.</p>
                    </div>
                    <a href="{{ route('tridarma.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Jelajahi Tridarma
                    </a>
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-line bg-canvas p-5">
                        <dt class="text-sm font-medium text-muted">Mata Kuliah</dt>
                        <dd class="mt-2 font-display text-3xl font-bold text-brand-950">{{ $tridarmaCounts['courses'] }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-canvas p-5">
                        <dt class="text-sm font-medium text-muted">Penelitian</dt>
                        <dd class="mt-2 font-display text-3xl font-bold text-brand-950">{{ $tridarmaCounts['researches'] }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-canvas p-5">
                        <dt class="text-sm font-medium text-muted">Pengabdian Masyarakat</dt>
                        <dd class="mt-2 font-display text-3xl font-bold text-brand-950">{{ $tridarmaCounts['community_services'] }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-canvas p-5">
                        <dt class="text-sm font-medium text-muted">Hibah Didanai</dt>
                        <dd class="mt-2 font-display text-3xl font-bold text-brand-950">{{ $tridarmaCounts['awarded_grants'] }}</dd>
                    </div>
                </dl>
            </div>
        </section>
    @endif

    {{-- 4. Publikasi Pilihan (Editorial rows) --}}
    <section class="border-b border-line bg-canvas">
        <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Publikasi Pilihan</h2>
                    <p class="mt-1 text-sm text-muted">Karya ilmiah terbit dalam daftar editorial terstruktur.</p>
                </div>
                <a href="{{ route('publications.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                    Lihat semua publikasi
                </a>
            </div>

            @if ($featuredPublications->isNotEmpty())
                <div class="mt-6 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($featuredPublications as $pub)
                        <article class="p-5 sm:p-6">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                <span class="font-semibold text-brand-900">{{ $pub->publication_year }}</span>
                                <span aria-hidden="true">/</span>
                                <span>{{ $pub->publication_type->getLabel() }}</span>
                                @if ($pub->is_indexing_verified && filled($pub->indexing_label))
                                    <x-public.status-badge tone="info">{{ $pub->indexing_label }}</x-public.status-badge>
                                @endif
                            </div>

                            <h3 class="mt-2 font-display text-lg font-semibold leading-snug text-brand-950 sm:text-xl">
                                <a href="{{ route('publications.show', $pub->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $pub->title }}
                                </a>
                            </h3>

                            @if ($pub->authors->isNotEmpty())
                                <p class="mt-1.5 text-sm text-body">{{ $pub->formattedAuthorList() }}</p>
                            @endif

                            @if (filled($pub->journal_or_publisher) || filled($pub->doi))
                                <p class="mt-1 text-sm text-muted">
                                    {{ collect([$pub->journal_or_publisher, filled($pub->doi) ? 'DOI: '.$pub->doi : null])->filter()->implode(' | ') }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-6">
                    <x-public.empty-state
                        title="Belum ada publikasi yang dipublikasikan"
                        message="Daftar publikasi ilmiah akan tampil setelah pengelola menerbitkannya melalui CMS."
                    />
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Penelitian, Pengabdian & Hibah Pilihan --}}
    @if ($featuredResearches->isNotEmpty() || $featuredServices->isNotEmpty() || $featuredGrants->isNotEmpty())
        <section class="border-b border-line bg-surface">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Penelitian, Pengabdian &amp; Hibah</h2>
                        <p class="mt-1 text-sm text-muted">Kegiatan riset, pengabdian kepada masyarakat, dan pendanaan Tridarma.</p>
                    </div>
                    <a href="{{ route('tridarma.grants.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Daftar hibah &amp; pendanaan
                    </a>
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-2">
                    <div class="space-y-4">
                        <h3 class="font-display text-lg font-semibold text-brand-950">Penelitian &amp; Pengabdian</h3>
                        @forelse ($featuredResearches as $item)
                            <article class="border-l-2 border-brand-800 pl-4">
                                <p class="text-xs font-medium text-muted">
                                    Penelitian {{ $item->start_year ? "({$item->start_year})" : '' }} | {{ $item->role }}
                                </p>
                                <h4 class="mt-1 font-display text-base font-semibold text-brand-950">
                                    <a href="{{ route('tridarma.research.show', $item->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $item->title }}
                                    </a>
                                </h4>
                            </article>
                        @empty
                        @endforelse

                        @foreach ($featuredServices as $service)
                            <article class="border-l-2 border-accent-500 pl-4">
                                <p class="text-xs font-medium text-muted">
                                    Pengabdian {{ $service->start_year ? "({$service->start_year})" : '' }} | {{ $service->role }}
                                </p>
                                <h4 class="mt-1 font-display text-base font-semibold text-brand-950">
                                    <a href="{{ route('tridarma.service.show', $service->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $service->title }}
                                    </a>
                                </h4>
                            </article>
                        @endforeach
                    </div>

                    <div class="space-y-4">
                        <h3 class="font-display text-lg font-semibold text-brand-950">Hibah &amp; Pendanaan Terpilih</h3>
                        @forelse ($featuredGrants as $grant)
                            <article class="rounded-lg border border-line bg-canvas p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                                        {{ $grant->grant_status->getLabel() }}
                                    </x-public.status-badge>
                                    @if ($grant->award_year)
                                        <span class="text-xs text-muted">{{ $grant->award_year }}</span>
                                    @endif
                                </div>
                                <h4 class="mt-2 font-display text-base font-semibold text-brand-950">
                                    <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $grant->title }}
                                    </a>
                                </h4>
                                <p class="mt-1 text-sm text-muted">{{ $grant->funding_agency }}</p>
                            </article>
                        @empty
                            <p class="text-sm text-muted">Belum ada catatan hibah yang dipublikasikan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Portofolio Profesional --}}
    @if ($editorialExperiences->isNotEmpty() || $intellectualProperties->isNotEmpty() || $certifications->isNotEmpty() || $awards->isNotEmpty())
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Portofolio Profesional</h2>
                        <p class="mt-1 text-sm text-muted">Rekam jejak editorial, kekayaan intelektual, sertifikasi, dan penghargaan.</p>
                    </div>
                    <a href="{{ route('professional.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Selengkapnya
                    </a>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    <div class="rounded-xl border border-line bg-surface p-5">
                        <h3 class="font-display text-base font-semibold text-brand-950">Editor &amp; Reviewer</h3>
                        <ul class="mt-3 space-y-2.5 text-sm">
                            @forelse ($editorialExperiences as $ed)
                                <li>
                                    <p class="font-medium text-ink">{{ $ed->journal_name }}</p>
                                    <p class="text-xs text-muted">{{ $ed->role->getLabel() }}</p>
                                </li>
                            @empty
                                <li class="text-muted">Belum ada catatan publik.</li>
                            @endforelse
                        </ul>
                        <a href="{{ route('professional.editorial') }}" class="mt-4 inline-block text-xs font-semibold text-brand-800 hover:underline underline-offset-4">
                            Lihat daftar lengkap
                        </a>
                    </div>

                    <div class="rounded-xl border border-line bg-surface p-5">
                        <h3 class="font-display text-base font-semibold text-brand-950">HKI</h3>
                        <ul class="mt-3 space-y-2.5 text-sm">
                            @forelse ($intellectualProperties as $ip)
                                <li>
                                    <p class="font-medium text-ink">{{ $ip->title }}</p>
                                    <p class="text-xs text-muted">{{ $ip->ip_type->getLabel() }} | {{ $ip->legal_status->getLabel() }}</p>
                                </li>
                            @empty
                                <li class="text-muted">Belum ada catatan publik.</li>
                            @endforelse
                        </ul>
                        <a href="{{ route('professional.hki') }}" class="mt-4 inline-block text-xs font-semibold text-brand-800 hover:underline underline-offset-4">
                            Lihat daftar HKI
                        </a>
                    </div>

                    <div class="rounded-xl border border-line bg-surface p-5">
                        <h3 class="font-display text-base font-semibold text-brand-950">Sertifikasi &amp; Penghargaan</h3>
                        <ul class="mt-3 space-y-2.5 text-sm">
                            @foreach ($certifications as $cert)
                                <li>
                                    <p class="font-medium text-ink">{{ $cert->title }}</p>
                                    <p class="text-xs text-muted">{{ $cert->record_type->getLabel() }} | {{ $cert->issuer }}</p>
                                </li>
                            @endforeach
                            @foreach ($awards as $award)
                                <li>
                                    <p class="font-medium text-ink">{{ $award->title }}</p>
                                    <p class="text-xs text-muted">Penghargaan | {{ $award->awarding_body }}</p>
                                </li>
                            @endforeach
                            @if ($certifications->isEmpty() && $awards->isEmpty())
                                <li class="text-muted">Belum ada catatan publik.</li>
                            @endif
                        </ul>
                        <a href="{{ route('professional.certifications') }}" class="mt-4 inline-block text-xs font-semibold text-brand-800 hover:underline underline-offset-4">
                            Lihat sertifikasi
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 7. Karya Digital Unggulan --}}
    @if ($digitalProjects->isNotEmpty())
        <section class="border-b border-line bg-surface">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Karya Digital</h2>
                        <p class="mt-1 text-sm text-muted">Perangkat lunak, sistem, dan prototipe yang dikembangkan.</p>
                    </div>
                    <a href="{{ route('digital-works.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Semua karya digital
                    </a>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($digitalProjects as $project)
                        <article class="flex flex-col overflow-hidden rounded-xl border border-line bg-canvas">
                            @if (filled($project->featured_image_path))
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                                    alt="Tangkapan layar {{ $project->title }}"
                                    width="400"
                                    height="240"
                                    loading="lazy"
                                    class="aspect-video w-full border-b border-line object-cover"
                                >
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-public.status-badge tone="info">{{ $project->project_type->getLabel() }}</x-public.status-badge>
                                    <x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">
                                        {{ $project->deployment_environment->getLabel() }}
                                    </x-public.status-badge>
                                </div>
                                <h3 class="mt-3 font-display text-lg font-semibold text-brand-950">
                                    <a href="{{ route('digital-works.show', $project->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $project->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                    {{ \Illuminate\Support\Str::limit($project->summary, 130) }}
                                </p>
                                <div class="mt-4 pt-3 border-t border-line flex items-center justify-between text-xs text-muted">
                                    <span>{{ $project->access_mode->getLabel() }}</span>
                                    @if ($project->release_year)
                                        <span>{{ $project->release_year }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 8. Artikel Terbaru --}}
    @if ($articles->isNotEmpty())
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-brand-950 sm:text-3xl">Artikel Terbaru</h2>
                        <p class="mt-1 text-sm text-muted">Tulisan, catatan teknis, dan gagasan akademik.</p>
                    </div>
                    <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                        Semua artikel
                    </a>
                </div>

                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <article class="flex flex-col rounded-xl border border-line bg-surface p-5">
                            <div class="flex items-center gap-2 text-xs text-muted">
                                @if ($article->category)
                                    <span class="font-semibold text-brand-800">{{ $article->category->name }}</span>
                                    <span aria-hidden="true">/</span>
                                @endif
                                <time datetime="{{ $article->published_at?->toDateString() }}">
                                    {{ $article->published_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>
                            <h3 class="mt-2 font-display text-lg font-semibold leading-snug text-brand-950">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            @if (filled($article->excerpt))
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                    {{ \Illuminate\Support\Str::limit($article->excerpt, 130) }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 9. Contact CTA --}}
    <section class="bg-canvas">
        <div class="mx-auto max-w-[1200px] px-4.5 pt-12 sm:px-6 lg:px-10 lg:pt-16">
            <div class="flex flex-col gap-6 rounded-xl border border-line bg-surface p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="font-display text-xl font-bold text-brand-950 sm:text-2xl">
                        Korespondensi &amp; Profil Akademik
                    </h2>
                    <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-body">
                        Informasi kanal komunikasi profesional dan tautan profil akademik resmi tersedia pada halaman kontak.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a
                        href="{{ route('contact.index') }}"
                        class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-800"
                    >
                        Buka Halaman Kontak
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
