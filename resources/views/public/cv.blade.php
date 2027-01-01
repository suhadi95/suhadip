@php
    $hasPublicPhoto = filled($profile?->photo_path)
        && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->photo_path);
    $orcidUrl = $profile?->orcidUrl();
    $scopusUrl = $profile?->scopusUrl();
    $sintaUrl = $profile?->sintaUrl();
    $googleScholarId = $profile?->googleScholarId();
    $googleScholarUrl = $profile?->googleScholarUrl();
    $isBrief = (bool) ($isBriefCv ?? false);
@endphp

<x-layouts.public
    :title="$isBrief ? __('cv.brief_title') : __('cv.title')"
    :description="$profile?->t('short_bio') ?: __('cv.default_description')"
    :canonical="$isBrief ? route('cv.show', ['mode' => 'brief']) : route('cv.show')"
>
    <div class="cv-page-shell mx-auto max-w-[1200px] px-4 py-8 sm:px-7 lg:px-10 lg:py-10">
        <div class="no-print mx-auto mb-6 max-w-[210mm] border-b border-line pb-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="font-display text-2xl font-semibold text-ink sm:text-3xl">{{ __('cv.title') }}</h1>
                    <p class="mt-1 text-sm text-muted">
                        {{ $isBrief ? __('cv.brief_subtitle') : __('cv.subtitle') }}
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap items-center gap-3 sm:flex-nowrap">
                    <button
                        type="button"
                        onclick="window.print()"
                        class="inline-flex min-h-[44px] items-center gap-2 whitespace-nowrap rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-800"
                    >
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                        </svg>
                        <span>{{ __('cv.print_button') }}</span>
                    </button>

                    @if ($siteContext->hasPublicCv())
                        <a
                            href="{{ route('cv.download', ['locale' => app()->getLocale()]) }}"
                            class="btn-editorial-link whitespace-nowrap"
                        >
                            <span>{{ __('cv.download_pdf_button') }}</span>
                            @if ($cvUpdatedAt = $siteContext->generatedCvUpdatedAt())
                                <span class="ml-1.5 text-xs font-normal text-muted">· {{ $cvUpdatedAt->translatedFormat('j M Y') }}</span>
                            @endif
                        </a>
                    @endif
                </div>
            </div>

            <nav aria-label="{{ __('cv.modes.switcher_label') }}" class="mt-4 flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('cv.show', ['mode' => 'full']) }}"
                    @if (! $isBrief) aria-current="page" @endif
                    class="btn-editorial-link whitespace-nowrap"
                >
                    {{ __('cv.modes.full') }}
                </a>
                <a
                    href="{{ route('cv.show', ['mode' => 'brief']) }}"
                    @if ($isBrief) aria-current="page" @endif
                    class="btn-editorial-link whitespace-nowrap"
                >
                    {{ __('cv.modes.brief') }}
                </a>
            </nav>
        </div>

        <article class="cv-sheet rounded-lg p-5 sm:p-10 lg:px-[16mm] lg:py-[15mm]" aria-label="{{ __('cv.document_aria_label') }}">
            @if (! $profile)
                <div class="py-8 text-center">
                    <h2 class="font-display text-xl font-semibold">{{ __('cv.empty_profile_title') }}</h2>
                    <p class="cv-muted mt-2 text-sm">
                        {{ __('cv.empty_profile_description') }}
                    </p>
                </div>
            @else
                {{-- A. Identitas --}}
                <div class="cv-header cv-divider flex flex-col gap-5 border-b pb-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-2xl font-bold tracking-tight sm:text-[28px]">
                            {{ $profile->display_name }}
                        </h2>
                        @if (filled($profile->t('headline')))
                            <p class="cv-body mt-1 text-base font-medium">{{ $profile->t('headline') }}</p>
                        @endif

                        @php
                            $affiliationParts = array_filter([
                                $profile->t('department'),
                                $profile->t('faculty'),
                                $profile->t('affiliation'),
                            ]);
                        @endphp
                        @if ($affiliationParts !== [])
                            <p class="cv-muted mt-1 text-sm">{{ implode(' · ', $affiliationParts) }}</p>
                        @endif

                        <div class="cv-muted mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs sm:text-[13px]">
                            @if (filled($profile->public_email))
                                <span>
                                    {{ __('common.email') }}:
                                    <a href="mailto:{{ $profile->public_email }}" class="cv-link">{{ $profile->public_email }}</a>
                                </span>
                            @endif
                            @if (filled($profile->t('office_location')))
                                <span>{{ __('common.office') }}: {{ $profile->t('office_location') }}</span>
                            @endif
                            @if (filled($profile->orcid_id))
                                <span>
                                    ORCID:
                                    @if ($orcidUrl)
                                        <a href="{{ $orcidUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $profile->orcid_id }}</a>
                                    @else
                                        {{ $profile->orcid_id }}
                                    @endif
                                </span>
                            @endif
                            @if (filled($profile->scopus_id))
                                <span>
                                    Scopus ID:
                                    @if ($scopusUrl)
                                        <a href="{{ $scopusUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $profile->scopus_id }}</a>
                                    @else
                                        {{ $profile->scopus_id }}
                                    @endif
                                </span>
                            @endif
                            @if (filled($profile->sinta_id))
                                <span>
                                    SINTA ID:
                                    @if ($sintaUrl)
                                        <a href="{{ $sintaUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $profile->sinta_id }}</a>
                                    @else
                                        {{ $profile->sinta_id }}
                                    @endif
                                </span>
                            @endif
                            @if ($googleScholarUrl)
                                <span>
                                    Google Scholar:
                                    @if ($googleScholarId)
                                        <a href="{{ $googleScholarUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $googleScholarId }}</a>
                                    @else
                                        <a href="{{ $googleScholarUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link"><span class="cv-screen-only">{{ __('cv.profile_label') }}</span><span class="cv-print-only">{{ $googleScholarUrl }}</span></a>
                                    @endif
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($hasPublicPhoto)
                        <div class="shrink-0">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}"
                                alt="{{ __('cv.photo_alt', ['name' => $profile->display_name]) }}"
                                width="96"
                                height="112"
                                class="h-28 w-24 rounded border border-[#ded8cc] object-cover"
                            >
                        </div>
                    @endif
                </div>

                <div class="mt-6 space-y-6 text-sm leading-relaxed">
                    {{-- A2. Ringkasan Aktivitas Akademik --}}
                    @if ($hasAcademicStats ?? false)
                        <section aria-labelledby="cv-academic-stats-heading" class="cv-section cv-entry rounded border border-[#ded8cc] bg-[#faf8f3]/75 px-4 py-3.5 print:bg-[#faf8f3]">
                            <h2 id="cv-academic-stats-heading" class="text-[11px] font-semibold tracking-[0.12em] text-[#55606e] uppercase">
                                {{ __('cv.sections.academic_stats') }}
                            </h2>
                            <ul class="mt-2.5 grid grid-cols-2 gap-x-5 gap-y-2.5 sm:grid-cols-4 print:grid-cols-4">
                                @foreach ($academicStats as $stat)
                                    <li class="border-t border-[#ded8cc] pt-1.5">
                                        <a href="{{ route($stat['route'], $stat['params']) }}" class="group block">
                                            <span class="block font-display text-xl font-medium tabular-nums leading-tight {{ $stat['count'] > 0 ? 'text-[#1f242b] group-hover:text-[#2e4ca3]' : 'text-[#55606e]/70' }}">
                                                {{ $stat['count'] }}
                                            </span>
                                            <span class="mt-0.5 block text-[11px] leading-snug text-[#55606e] group-hover:text-[#1f242b]">
                                                {{ __('pages.home.stats.'.$stat['key']) }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- B. Ringkasan Profil & Bidang Keahlian --}}
                    @if (filled($profile->t('short_bio')) || $expertises->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.summary_expertise') }}</h3>
                            @if (filled($profile->t('short_bio')))
                                <p class="cv-body">{{ $profile->t('short_bio') }}</p>
                            @endif
                            @if ($expertises->isNotEmpty())
                                <p class="cv-body mt-2">
                                    <span class="font-semibold">{{ __('cv.labels.expertise') }}:</span>
                                    {{ $expertises->map(fn ($exp) => $exp->t('name'))->implode(' · ') }}
                                </p>
                            @endif
                        </section>
                    @endif

                    {{-- C. Pendidikan --}}
                    @if ($educations->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.education') }}</h3>
                            <ul class="space-y-2.5">
                                @foreach ($educations as $edu)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">
                                                {{ $edu->degree_level }} — {{ $edu->t('field_of_study') }}
                                            </p>
                                            <p class="cv-body">
                                                {{ $edu->t('institution') }}{{ filled($edu->t('location')) ? ', '.$edu->t('location') : '' }}
                                            </p>
                                            @if (filled($edu->t('thesis_title')))
                                                <p class="cv-muted text-xs">{{ __('cv.labels.thesis') }}: {{ $edu->t('thesis_title') }}</p>
                                            @endif
                                        </div>
                                        @if ($edu->start_year || $edu->end_year || $edu->is_current)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $edu->start_year ?? '' }}
                                                @if ($edu->start_year && ($edu->is_current || $edu->end_year))
                                                    –
                                                @endif
                                                {{ $edu->is_current ? __('common.present') : ($edu->end_year ?? '') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- D. Jabatan Akademik --}}
                    @if ($academicPositions->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.academic_positions') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($academicPositions as $pos)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div>
                                            <p class="font-semibold text-[#111832]">
                                                {{ $pos->t('position_title') }}{{ filled($pos->t('rank_grade')) ? ' ('.$pos->t('rank_grade').')' : '' }}
                                            </p>
                                            <p class="cv-body">{{ $pos->t('institution') }}</p>
                                        </div>
                                        <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                            {{ __('pages.profile.tmt_date') }} {{ $pos->tmt_date?->translatedFormat('M Y') }}
                                            {{ $pos->is_current ? '– '.__('common.present') : ($pos->end_date ? '– '.$pos->end_date->translatedFormat('M Y') : '') }}
                                        </p>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- D. Pengalaman Akademik & Profesional --}}
                    @if ($experiences->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.experiences') }}</h3>
                            <ul class="space-y-2.5">
                                @foreach ($experiences as $exp)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $exp->t('title') }}</p>
                                            <p class="cv-body">
                                                {{ $exp->t('organization') }}{{ filled($exp->t('location')) ? ', '.$exp->t('location') : '' }}
                                            </p>
                                            @if (filled($exp->t('description')))
                                                <p class="cv-muted mt-0.5 text-xs leading-relaxed">{{ $exp->t('description') }}</p>
                                            @endif
                                        </div>
                                        @if ($exp->start_date || $exp->end_date || $exp->is_current)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $exp->start_date?->translatedFormat('M Y') ?? '' }}
                                                @if ($exp->start_date && ($exp->is_current || $exp->end_date))
                                                    –
                                                @endif
                                                {{ $exp->is_current ? __('common.present') : ($exp->end_date?->translatedFormat('M Y') ?? '') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- D. Pengalaman Editor & Reviewer --}}
                    @if ($editorialExperiences->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.editorial') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($editorialExperiences as $ed)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div>
                                            <p class="font-semibold text-[#111832]">
                                                {{ $ed->role?->getLabel() ?? 'Reviewer' }} — {{ $ed->journal_name }}
                                            </p>
                                            <p class="cv-body">
                                                {{ $ed->publisher }}{{ filled($ed->issn) ? ' · ISSN '.$ed->issn : '' }}
                                            </p>
                                        </div>
                                        @if (filled($ed->t('period_label')) || $ed->start_year)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $ed->t('period_label') ?: ($ed->start_year.($ed->is_current ? ' – '.__('common.present') : ($ed->end_year ? ' – '.$ed->end_year : ''))) }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- E. Pengajaran --}}
                    @if ($teachingActivities->isNotEmpty() || $courses->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.teaching') }}</h3>
                            @if ($teachingActivities->isNotEmpty())
                                <ul class="space-y-1.5">
                                    @foreach ($teachingActivities as $teach)
                                        @php
                                            $semesterLabel = match ($teach->semester) {
                                                'ganjil' => __('cv.labels.semester_ganjil'),
                                                'genap' => __('cv.labels.semester_genap'),
                                                default => $teach->semester,
                                            };
                                        @endphp
                                        <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                            <div>
                                                <span class="font-semibold text-[#111832]">
                                                    {{ $teach->course?->t('name') ?: $teach->t('course_title') }}
                                                </span>
                                                @if (filled($teach->t('program_study')) || filled($teach->t('institution')))
                                                    <span class="cv-muted">
                                                        — {{ implode(', ', array_filter([$teach->t('program_study'), $teach->t('institution')])) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right">
                                                {{ implode(' · ', array_filter([$semesterLabel, $teach->academic_year])) }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="space-y-1">
                                    @foreach ($courses as $course)
                                        <li class="cv-entry">
                                            <span class="font-semibold text-[#111832]">{{ $course->t('name') }}</span>
                                            @if (filled($course->code) || filled($course->level))
                                                <span class="cv-muted text-xs">
                                                    ({{ implode(' · ', array_filter([$course->code, $course->level])) }})
                                                </span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endif

                    {{-- E. Penelitian --}}
                    @if ($researches->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.research') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($researches as $res)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $res->t('title') }}</p>
                                            @php
                                                $resMeta = array_filter([
                                                    $res->t('role'),
                                                    $res->t('scheme'),
                                                    $res->t('funding_source'),
                                                    $res->t('partner'),
                                                ]);
                                            @endphp
                                            @if ($resMeta !== [])
                                                <p class="cv-muted text-xs">{{ implode(' · ', $resMeta) }}</p>
                                            @endif
                                        </div>
                                        @if ($res->start_year || $res->end_year || $res->is_ongoing)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $res->start_year ?? '' }}
                                                @if ($res->start_year && ($res->is_ongoing || $res->end_year))
                                                    –
                                                @endif
                                                {{ $res->is_ongoing ? __('common.present') : ($res->end_year ?? '') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- E. Pengabdian kepada Masyarakat --}}
                    @if ($communityServices->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.community_service') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($communityServices as $svc)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $svc->t('title') }}</p>
                                            @php
                                                $svcMeta = array_filter([
                                                    $svc->t('role'),
                                                    $svc->t('scheme'),
                                                    $svc->t('partner'),
                                                    $svc->t('location'),
                                                ]);
                                            @endphp
                                            @if ($svcMeta !== [])
                                                <p class="cv-muted text-xs">{{ implode(' · ', $svcMeta) }}</p>
                                            @endif
                                        </div>
                                        @if ($svc->start_year || $svc->end_year || $svc->is_ongoing)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $svc->start_year ?? '' }}
                                                @if ($svc->start_year && ($svc->is_ongoing || $svc->end_year))
                                                    –
                                                @endif
                                                {{ $svc->is_ongoing ? __('common.present') : ($svc->end_year ?? '') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- F. Publikasi Ilmiah (Judul Asli & Metadata Bibliografi Utuh) --}}
                    @if ($publications->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.publications') }}</h3>
                            <ol class="list-decimal space-y-2.5 pl-5">
                                @foreach ($publications as $pub)
                                    <li class="cv-entry pl-1">
                                        @php
                                            $authors = $pub->formattedAuthorList();
                                            $bibParts = array_filter([
                                                $pub->journal_or_publisher,
                                                filled($pub->volume) ? 'Vol. '.$pub->volume.(filled($pub->issue) ? '('.$pub->issue.')' : '') : null,
                                                filled($pub->pages) ? 'pp. '.$pub->pages : null,
                                            ]);
                                            $translatedTitle = app()->getLocale() !== 'id' ? $pub->t('translated_title') : null;
                                        @endphp
                                        <p class="cv-body">
                                            @if (filled($authors))
                                                <span>{{ $authors }}</span>
                                            @endif
                                            @if ($pub->publication_year)
                                                <span>({{ $pub->publication_year }}).</span>
                                            @endif
                                            <span class="font-semibold text-[#111832]">{{ $pub->title }}.</span>
                                            @if (filled($translatedTitle))
                                                <span class="cv-muted text-xs">[{{ __('cv.labels.translated_title') }}: {{ $translatedTitle }}]</span>
                                            @endif
                                            @if ($bibParts !== [])
                                                <span class="italic">{{ implode(', ', $bibParts) }}.</span>
                                            @endif
                                            @if ($pub->is_indexing_verified && filled($pub->indexing_label))
                                                <span class="cv-muted text-xs">[{{ $pub->indexing_label }}]</span>
                                            @endif
                                            @if (filled($pub->doi))
                                                <span class="cv-muted text-xs">DOI: {{ $pub->doi }}</span>
                                            @endif
                                        </p>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endif

                    {{-- G. Hibah & Pendanaan --}}
                    @if ($fundingGrants->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.grants') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($fundingGrants as $grant)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $grant->t('title') }}</p>
                                            <p class="cv-muted text-xs">
                                                {{ implode(' · ', array_filter([
                                                    $grant->grant_type?->getLabel(),
                                                    $grant->t('funding_agency'),
                                                    $grant->t('scheme'),
                                                    $grant->t('role'),
                                                    $grant->grant_status?->getLabel(),
                                                ])) }}
                                            </p>
                                        </div>
                                        @if ($grant->award_year)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $grant->award_year }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- H. Hak Kekayaan Intelektual (HKI) --}}
                    @if ($intellectualProperties->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.ip') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($intellectualProperties as $ip)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $ip->t('title') }}</p>
                                            <p class="cv-muted text-xs">
                                                {{ implode(' · ', array_filter([
                                                    $ip->ip_type?->getLabel(),
                                                    $ip->legal_status?->getLabel(),
                                                    filled($ip->certificate_number) ? __('cv.labels.certificate_no').': '.$ip->certificate_number : (filled($ip->application_number) ? __('cv.labels.application_no').': '.$ip->application_number : null),
                                                ])) }}
                                            </p>
                                        </div>
                                        @if ($ip->grant_date || $ip->application_date)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ ($ip->grant_date ?: $ip->application_date)?->translatedFormat('Y') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- H. Sertifikasi & Pelatihan --}}
                    @if ($certifications->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.certifications') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($certifications as $cert)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $cert->t('title') }}</p>
                                            <p class="cv-muted text-xs">
                                                {{ implode(' · ', array_filter([
                                                    $cert->record_type?->getLabel(),
                                                    $cert->t('issuer'),
                                                    filled($cert->credential_number) ? __('cv.labels.credential_no').': '.$cert->credential_number : null,
                                                ])) }}
                                            </p>
                                        </div>
                                        @if ($cert->issue_date)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $cert->issue_date->translatedFormat('M Y') }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- H. Penghargaan --}}
                    @if ($awards->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.awards') }}</h3>
                            <ul class="space-y-2">
                                @foreach ($awards as $award)
                                    <li class="cv-entry flex flex-col gap-0.5 sm:flex-row sm:justify-between sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[#111832]">{{ $award->t('title') }}</p>
                                            <p class="cv-muted text-xs">
                                                {{ implode(' · ', array_filter([$award->t('awarding_body'), $award->t('award_level')])) }}
                                            </p>
                                        </div>
                                        @if ($award->award_year)
                                            <p class="cv-muted shrink-0 text-xs font-medium sm:text-right sm:text-sm">
                                                {{ $award->award_year }}
                                            </p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- I. Platform Akademik & Media Sosial --}}
                    @if ($academicLinks->isNotEmpty() || $socialMediaAccounts->isNotEmpty())
                        <section class="cv-section">
                            <h3 class="cv-section-heading">{{ __('cv.sections.links') }}</h3>
                            <div class="grid gap-4 sm:grid-cols-2">
                                @if ($academicLinks->isNotEmpty())
                                    <div class="cv-entry">
                                        <p class="text-xs font-semibold tracking-wider uppercase text-[#4d545e]">{{ __('cv.labels.academic_links') }}</p>
                                        <ul class="mt-1.5 space-y-1 text-xs sm:text-[13px]">
                                            @foreach ($academicLinks as $link)
                                                @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                                                    <li class="break-words">
                                                        <span class="font-semibold text-[#111832]">{{ $link->t('label') }}:</span>
                                                        <a href="{{ $safeUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $safeUrl }}</a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if ($socialMediaAccounts->isNotEmpty())
                                    <div class="cv-entry">
                                        <p class="text-xs font-semibold tracking-wider uppercase text-[#4d545e]">{{ __('cv.labels.social_media') }}</p>
                                        <ul class="mt-1.5 space-y-1 text-xs sm:text-[13px]">
                                            @foreach ($socialMediaAccounts as $account)
                                                @if ($safeUrl = $account->safeUrl())
                                                    @php
                                                        $platformName = $account->platform === \App\Enums\SocialMediaPlatform::Other
                                                            ? $account->label
                                                            : $account->platform->getLabel();
                                                    @endphp
                                                    <li class="break-words">
                                                        <span class="font-semibold text-[#111832]">{{ $platformName }}:</span>
                                                        <a href="{{ $safeUrl }}" target="_blank" rel="noopener noreferrer" class="cv-link">{{ $safeUrl }}</a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </section>
                    @endif

                    @if ($isBrief)
                        <footer class="cv-entry cv-divider border-t pt-4 text-xs cv-muted">
                            <p>
                                {{ __('cv.brief_footer_note') }}
                                <a href="{{ route('cv.show', ['mode' => 'full']) }}" class="no-print cv-link ml-1 font-semibold">
                                    {{ __('cv.view_full_cv_link') }}
                                </a>
                            </p>
                        </footer>
                    @endif
                </div>
            @endif
        </article>
    </div>
</x-layouts.public>
