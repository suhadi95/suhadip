@php
    $displayName = $profile?->display_name ?: $siteContext->siteName();
    $hasTridarmaItems = $featuredResearches->isNotEmpty()
        || $featuredServices->isNotEmpty()
        || $featuredGrants->isNotEmpty()
        || ($tridarmaCounts['courses'] ?? 0) > 0;
    $hasProfessionalItems = $editorialExperiences->isNotEmpty()
        || $intellectualProperties->isNotEmpty()
        || $certifications->isNotEmpty()
        || $awards->isNotEmpty();

    $personJsonLd = $profile ? array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $displayName,
        'jobTitle' => $profile->t('headline'),
        'affiliation' => filled($profile->t('affiliation')) ? ['@type' => 'Organization', 'name' => $profile->t('affiliation')] : null,
        'url' => route('home'),
    ]) : null;
@endphp

<x-layouts.public
    :title="filled($profile?->display_name) ? $profile->display_name : __('pages.home.title')"
    :description="$profile?->t('short_bio')"
    :canonical="route('home')"
    :structured-data="$personJsonLd"
>
    {{-- 1. Identitas Akademik --}}
    <section class="border-b border-line bg-canvas">
        <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-12 sm:px-7 lg:grid-cols-12 lg:items-center lg:gap-12 lg:px-10 lg:py-20">
            <div class="lg:col-span-7">
                @if (filled($profile?->t('affiliation')))
                    <p class="text-sm font-semibold tracking-wide text-accent-700">
                        {{ $profile->t('affiliation') }}
                        @if (filled($profile?->t('department')) || filled($profile?->t('faculty')))
                            &middot; {{ collect([$profile?->t('department'), $profile?->t('faculty')])->filter()->implode(' (').(filled($profile?->t('department')) && filled($profile?->t('faculty')) ? ')' : '') }}
                        @endif
                    </p>
                @endif

                <h1 class="mt-2 font-display text-4xl font-medium leading-[1.14] tracking-tight text-ink sm:text-[44px] lg:text-[50px]">
                    {{ $displayName }}
                </h1>

                @if (filled($profile?->t('headline')))
                    <p class="mt-3 text-lg font-medium text-brand-800 sm:text-xl">
                        {{ $profile->t('headline') }}
                    </p>
                @endif

                <p class="mt-4 max-w-[60ch] text-base leading-relaxed text-body sm:text-lg">
                    {{ $profile?->t('short_bio') ?: __('pages.home.empty_profile') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('profile.index') }}"
                        class="inline-flex min-h-[44px] items-center rounded-md bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-800"
                    >
                        {{ __('pages.home.view_profile') }}
                    </a>
                    <a
                        href="{{ route('publications.index') }}"
                        class="btn-editorial-link"
                    >
                        {{ __('nav.publications') }}
                    </a>
                    @if ($siteContext->hasPublicCv())
                        <a
                            href="{{ route('cv.download', ['locale' => app()->getLocale()]) }}"
                            class="inline-flex min-h-[44px] items-center px-3 py-2.5 text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800"
                        >
                            <span>{{ __('pages.home.download_cv') }}</span>
                            @if ($cvUpdatedAt = $siteContext->generatedCvUpdatedAt())
                                <span class="ml-1.5 text-xs font-normal text-muted no-underline">· {{ $cvUpdatedAt->translatedFormat('j M Y') }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-5">
                @if (filled($profile?->photo_path))
                    <div class="overflow-hidden rounded-md border border-line bg-surface-soft">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}"
                            alt="{{ __('cv.photo_alt', ['name' => $displayName]) }}"
                            width="480"
                            height="540"
                            fetchpriority="high"
                            class="aspect-[4/4.5] w-full object-cover"
                        >
                    </div>
                @else
                    <div class="flex aspect-[4/4] flex-col justify-between rounded-md border border-line bg-surface-soft p-6 sm:p-8">
                        <span class="text-xs font-semibold tracking-wider uppercase text-muted">
                            {{ __('pages.home.eyebrow') }}
                        </span>
                        <div>
                            <p class="font-display text-2xl font-medium text-ink">{{ $displayName }}</p>
                            @if (filled($profile?->t('department')) || filled($profile?->t('faculty')))
                                <p class="mt-1 text-sm text-body">
                                    {{ collect([$profile?->t('department'), $profile?->t('faculty')])->filter()->implode(', ') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 1b. Statistik Aktivitas Akademik --}}
    @if ($hasAcademicStats)
        <section aria-labelledby="home-stats-heading" class="border-b border-line bg-surface-soft/45">
            <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-12">
                <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-line pb-4">
                    <h2 id="home-stats-heading" class="font-display text-2xl font-medium text-ink sm:text-[28px]">
                        {{ __('pages.home.stats_heading') }}
                    </h2>
                    <p class="text-sm text-muted">
                        {{ __('pages.home.stats_description') }}
                    </p>
                </div>

                <ul class="mt-7 grid grid-cols-2 gap-x-8 gap-y-6 md:grid-cols-4">
                    @foreach ($academicStats as $stat)
                        @php
                            $isNonZero = $stat['count'] > 0;
                        @endphp
                        <li>
                            <a
                                href="{{ route($stat['route'], $stat['params']) }}"
                                class="group block border-t-2 pt-3.5 transition-colors duration-150 {{ $isNonZero ? 'border-brand-700/45 hover:border-brand-700' : 'border-line hover:border-brand-700/50' }}"
                            >
                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="font-display text-3xl font-medium tabular-nums tracking-tight transition-colors duration-150 sm:text-[38px] {{ $isNonZero ? 'text-ink group-hover:text-brand-800' : 'text-muted/65 group-hover:text-ink' }}">
                                        {{ $stat['count'] }}
                                    </span>
                                    <span aria-hidden="true" class="text-xs text-muted opacity-0 transition-opacity duration-150 group-hover:opacity-100 group-hover:text-brand-800">
                                        &rarr;
                                    </span>
                                </div>
                                <span class="mt-1.5 block text-sm font-medium leading-snug transition-colors duration-150 {{ $isNonZero ? 'text-ink/85 group-hover:text-brand-800' : 'text-muted group-hover:text-ink' }}">
                                    {{ __('pages.home.stats.'.$stat['key']) }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- 2. Fokus Keahlian --}}
    @if ($expertises->isNotEmpty())
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto grid max-w-[1200px] gap-6 px-5 py-12 sm:px-7 lg:grid-cols-12 lg:gap-10 lg:px-10 lg:py-14">
                <div class="lg:col-span-4">
                    <h2 class="font-display text-2xl font-medium text-ink sm:text-[28px]">{{ __('pages.home.expertise_heading') }}</h2>
                    <p class="mt-1.5 text-sm text-muted">{{ __('pages.profile.expertises_desc') }}</p>
                    <a href="{{ route('profile.expertises') }}" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                        {{ __('common.view_all') }}
                    </a>
                </div>

                <ul class="grid gap-x-8 gap-y-4 sm:grid-cols-2 lg:col-span-8">
                    @foreach ($expertises as $expertise)
                        <li class="border-l-2 border-accent-500 pl-3.5">
                            <p class="font-display text-base font-medium text-ink">{{ $expertise->t('name') }}</p>
                            @if (filled($expertise->t('category')))
                                <p class="mt-0.5 text-xs text-muted">{{ $expertise->t('category') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- 3. Sorotan Tridarma --}}
    @if ($hasTridarmaItems)
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-7 lg:px-10 lg:py-16">
                <div class="flex flex-wrap items-baseline justify-between gap-3">
                    <div>
                        <h2 class="font-display text-2xl font-medium text-ink sm:text-[30px]">{{ __('pages.home.tridarma_heading') }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ __('pages.tridarma.description') }}</p>
                    </div>
                    <a href="{{ route('tridarma.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                        {{ __('common.view_more') }}
                    </a>
                </div>

                <div class="mt-6 grid gap-8 border-t border-line pt-6 lg:grid-cols-3">
                    <div>
                        <p class="text-xs font-semibold tracking-wider uppercase text-muted">{{ __('pages.tridarma.teaching') }}</p>
                        @if (($tridarmaCounts['courses'] ?? 0) > 0)
                            <p class="mt-2 font-display text-lg font-medium text-ink">
                                {{ $tridarmaCounts['courses'] }} {{ __('pages.home.courses_count') }}
                            </p>
                        @else
                            <p class="mt-2 text-sm text-muted">{{ __('pages.tridarma.teaching_desc') }}</p>
                        @endif
                        <a href="{{ route('tridarma.teaching') }}" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                            {{ __('common.view_more') }}
                        </a>
                    </div>

                    <div class="lg:border-l lg:border-line lg:pl-6">
                        <p class="text-xs font-semibold tracking-wider uppercase text-muted">{{ __('pages.home.research_service_heading') }}</p>
                        <ul class="mt-2 space-y-3">
                            @foreach ($featuredResearches->take(2) as $item)
                                <li>
                                    <p class="text-xs text-muted">{{ __('pages.tridarma.research') }} {{ $item->start_year ? "({$item->start_year})" : '' }} &middot; {{ $item->t('role') }}</p>
                                    <a href="{{ route('tridarma.research.show', $item->slug) }}" class="font-display text-base font-medium text-ink hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $item->t('title') }}
                                    </a>
                                </li>
                            @endforeach
                            @foreach ($featuredServices->take(1) as $service)
                                <li>
                                    <p class="text-xs text-muted">{{ __('pages.tridarma.service') }} {{ $service->start_year ? "({$service->start_year})" : '' }} &middot; {{ $service->t('role') }}</p>
                                    <a href="{{ route('tridarma.service.show', $service->slug) }}" class="font-display text-base font-medium text-ink hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $service->t('title') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="lg:border-l lg:border-line lg:pl-6">
                        <p class="text-xs font-semibold tracking-wider uppercase text-muted">{{ __('pages.home.grants_heading') }}</p>
                        @if ($featuredGrants->isNotEmpty())
                            <ul class="mt-2 space-y-3">
                                @foreach ($featuredGrants->take(2) as $grant)
                                    <li>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                                                {{ $grant->grant_status->getLabel() }}
                                            </x-public.status-badge>
                                            @if ($grant->award_year)
                                                <span class="text-xs text-muted">{{ $grant->award_year }}</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="mt-1 block font-display text-base font-medium text-ink hover:text-brand-800 hover:underline underline-offset-4">
                                            {{ $grant->t('title') }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-2 text-sm text-muted">{{ __('pages.tridarma.grants_desc') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Publikasi Pilihan --}}
    <section class="border-b border-line bg-canvas">
        <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-7 lg:px-10 lg:py-16">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl font-medium text-ink sm:text-[30px]">{{ __('pages.home.publications_heading') }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ __('pages.publications.description') }}</p>
                </div>
                <a href="{{ route('publications.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                    {{ __('common.view_all') }}
                </a>
            </div>

            @if ($featuredPublications->isNotEmpty())
                <div class="mt-6 divide-y divide-line border-t border-b border-line">
                    @foreach ($featuredPublications->take(4) as $pub)
                        @php $translatedTitle = app()->getLocale() !== 'id' ? $pub->t('translated_title') : null; @endphp
                        <article class="py-5">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                <span class="font-semibold text-ink">{{ $pub->publication_year }}</span>
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $pub->publication_type->getLabel() }}</span>
                                @if ($pub->is_indexing_verified && filled($pub->indexing_label))
                                    <x-public.status-badge tone="info">{{ $pub->indexing_label }}</x-public.status-badge>
                                @endif
                            </div>

                            <h3 class="mt-1.5 font-display text-xl font-medium leading-snug text-ink">
                                <a href="{{ route('publications.show', $pub->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $pub->title }}
                                </a>
                            </h3>

                            @if (filled($translatedTitle) && $translatedTitle !== $pub->title)
                                <p class="mt-1 text-xs italic text-muted">
                                    {{ __('pages.publications.translated_title_label') }}: {{ $translatedTitle }}
                                </p>
                            @endif

                            @if ($pub->authors->isNotEmpty())
                                <p class="mt-1 text-sm text-body">{{ $pub->formattedAuthorList() }}</p>
                            @endif

                            @if (filled($pub->journal_or_publisher) || filled($pub->doi))
                                <p class="mt-1 break-words text-sm text-muted">
                                    {{ collect([$pub->journal_or_publisher, filled($pub->doi) ? 'DOI: '.$pub->doi : null])->filter()->implode(' · ') }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-6">
                    <x-public.empty-state />
                </div>
            @endif
        </div>
    </section>

    {{-- 5. Karya Digital Unggulan --}}
    @if ($digitalProjects->isNotEmpty())
        <section class="border-b border-line bg-canvas">
            <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-7 lg:px-10 lg:py-16">
                <div class="flex flex-wrap items-baseline justify-between gap-3">
                    <div>
                        <h2 class="font-display text-2xl font-medium text-ink sm:text-[30px]">{{ __('pages.home.digital_works_heading') }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ __('pages.digital_works.description') }}</p>
                    </div>
                    <a href="{{ route('digital-works.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                        {{ __('common.view_all') }}
                    </a>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($digitalProjects->take(3) as $project)
                        @php $projectTitle = $project->t('title'); @endphp
                        <article class="flex flex-col overflow-hidden rounded-lg border border-line bg-surface">
                            @if (filled($project->featured_image_path))
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                                    alt="{{ $projectTitle }}"
                                    width="560"
                                    height="350"
                                    loading="lazy"
                                    class="aspect-[16/10] w-full border-b border-line object-cover"
                                >
                            @endif
                            <div class="flex flex-1 flex-col p-5">
                                <p class="text-xs font-semibold text-brand-800">
                                    {{ $project->project_type->getLabel() }}
                                    @if ($project->release_year)
                                        &middot; {{ $project->release_year }}
                                    @endif
                                </p>
                                <h3 class="mt-1 font-display text-xl font-medium text-ink">
                                    <a href="{{ route('digital-works.show', $project->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $projectTitle }}
                                    </a>
                                </h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                    {{ \Illuminate\Support\Str::limit($project->t('summary'), 140) }}
                                </p>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-3.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">
                                            {{ $project->deployment_environment->getLabel() }}
                                        </x-public.status-badge>
                                        <x-public.status-badge tone="info">
                                            {{ $project->access_mode->getLabel() }}
                                        </x-public.status-badge>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('digital-works.show', $project->slug) }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                                            {{ __('common.view_detail') }}
                                        </a>
                                        @if ($project->canShowOpenAppButton() && ($safeAppUrl = \App\Support\SafeUrl::httpUrl($project->app_url)))
                                            <a
                                                href="{{ $safeAppUrl }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex min-h-[36px] items-center rounded-md bg-brand-700 px-3 text-xs font-semibold text-white hover:bg-brand-800"
                                            >
                                                {{ __('common.open_application') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 6. Portofolio Profesional & Artikel Terbaru --}}
    @if ($hasProfessionalItems || $articles->isNotEmpty())
        <section class="bg-canvas">
            <div class="mx-auto grid max-w-[1200px] gap-12 px-5 py-12 sm:px-7 lg:grid-cols-2 lg:px-10 lg:py-16">
                <div>
                    <div class="flex flex-wrap items-baseline justify-between gap-3">
                        <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.home.professional_heading') }}</h2>
                        <a href="{{ route('professional.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                            {{ __('common.view_more') }}
                        </a>
                    </div>

                    @if ($hasProfessionalItems)
                        <ul class="mt-4 divide-y divide-line border-t border-b border-line">
                            @foreach ($editorialExperiences->take(2) as $ed)
                                <li class="py-3.5">
                                    <p class="text-xs font-medium text-muted">{{ $ed->role->getLabel() }}</p>
                                    <p class="font-display text-base font-medium text-ink">{{ $ed->journal_name }}</p>
                                </li>
                            @endforeach
                            @foreach ($intellectualProperties->take(2) as $ip)
                                <li class="py-3.5">
                                    <p class="text-xs font-medium text-muted">{{ $ip->ip_type->getLabel() }} &middot; {{ $ip->legal_status->getLabel() }}</p>
                                    <p class="font-display text-base font-medium text-ink">{{ $ip->t('title') }}</p>
                                </li>
                            @endforeach
                            @foreach ($certifications->take(1) as $cert)
                                <li class="py-3.5">
                                    <p class="text-xs font-medium text-muted">{{ $cert->record_type->getLabel() }} &middot; {{ $cert->t('issuer') }}</p>
                                    <p class="font-display text-base font-medium text-ink">{{ $cert->t('title') }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="mt-4">
                            <x-public.empty-state />
                        </div>
                    @endif
                </div>

                <div>
                    <div class="flex flex-wrap items-baseline justify-between gap-3">
                        <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.home.articles_heading') }}</h2>
                        <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                            {{ __('common.view_all') }}
                        </a>
                    </div>

                    @if ($articles->isNotEmpty())
                        <ul class="mt-4 divide-y divide-line border-t border-b border-line">
                            @foreach ($articles->take(3) as $article)
                                <li class="py-4">
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                        <time datetime="{{ $article->published_at?->toDateString() }}">
                                            {{ $article->published_at?->translatedFormat('d M Y') }}
                                        </time>
                                        @if ($article->category)
                                            <span aria-hidden="true">&middot;</span>
                                            <span class="font-semibold text-brand-800">{{ $article->category->t('name') }}</span>
                                        @endif
                                    </div>
                                    <h3 class="mt-1 font-display text-lg font-medium leading-snug text-ink">
                                        <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                            {{ $article->t('title') }}
                                        </a>
                                    </h3>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="mt-4">
                            <x-public.empty-state />
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>
