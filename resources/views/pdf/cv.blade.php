@php
    $isBrief = (bool) ($isBriefCv ?? false);
    $photoSrc = $pdfPhotoSrc ?? null;
    if (! $photoSrc && filled($profile?->photo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->photo_path)) {
        $photoSrc = \Illuminate\Support\Facades\Storage::disk('public')->path($profile->photo_path);
    }
    $orcidUrl = $profile?->orcidUrl();
    $scopusUrl = $profile?->scopusUrl();
    $sintaUrl = $profile?->sintaUrl();
    $googleScholarId = $profile?->googleScholarId();
    $googleScholarUrl = $profile?->googleScholarUrl();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ $isBrief ? __('cv.brief_title') : __('cv.title') }}{{ $profile ? ' - '.$profile->display_name : '' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 16mm 15mm 16mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #1f242b;
            margin: 0;
            padding: 0;
        }
        a {
            color: #2e4ca3;
            text-decoration: none;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5pt solid #ded8cc;
            padding-bottom: 10pt;
            margin-bottom: 12pt;
        }
        .header-left {
            vertical-align: top;
            padding-right: 12pt;
        }
        .header-right {
            width: 72pt;
            vertical-align: top;
            text-align: right;
        }
        .profile-photo {
            max-width: 68pt;
            max-height: 84pt;
            width: auto;
            height: auto;
            border: 0.75pt solid #ded8cc;
        }
        .name {
            font-family: Times, "Times New Roman", serif;
            font-size: 18pt;
            font-weight: bold;
            color: #111832;
            margin: 0 0 3pt 0;
        }
        .headline {
            font-size: 10.5pt;
            font-weight: bold;
            color: #363e49;
            margin: 0 0 2pt 0;
        }
        .affiliation {
            font-size: 9pt;
            color: #55606e;
            margin: 0 0 6pt 0;
        }
        .meta-line {
            font-size: 8.5pt;
            color: #55606e;
            margin: 0;
        }
        .meta-line span {
            margin-right: 10pt;
        }
        .stats-box {
            border: 0.75pt solid #ded8cc;
            background-color: #faf8f3;
            padding: 8pt 10pt;
            margin-bottom: 12pt;
            page-break-inside: avoid;
        }
        .stats-title {
            font-size: 7.5pt;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #55606e;
            margin: 0 0 6pt 0;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
        }
        .stats-table td {
            width: 25%;
            vertical-align: top;
            padding: 4pt 6pt 2pt 0;
            border-top: 0.5pt solid #ded8cc;
        }
        .stat-num {
            font-family: Times, "Times New Roman", serif;
            font-size: 13pt;
            font-weight: bold;
            color: #1f242b;
            display: block;
        }
        .stat-num-zero {
            color: #7c8591;
        }
        .stat-label {
            font-size: 7.5pt;
            color: #55606e;
            display: block;
        }
        .section {
            margin-bottom: 11pt;
        }
        .section-heading {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #2e4ca3;
            border-bottom: 0.75pt solid #ded8cc;
            padding-bottom: 2.5pt;
            margin: 0 0 6pt 0;
            page-break-after: avoid;
        }
        .entry {
            margin-bottom: 6pt;
            page-break-inside: avoid;
        }
        .entry-table {
            width: 100%;
            border-collapse: collapse;
        }
        .entry-main {
            vertical-align: top;
            padding-right: 8pt;
        }
        .entry-date {
            width: 105pt;
            vertical-align: top;
            text-align: right;
            font-size: 8.5pt;
            color: #55606e;
            white-space: nowrap;
        }
        .entry-title {
            font-weight: bold;
            color: #111832;
            margin: 0;
        }
        .entry-sub {
            color: #363e49;
            margin: 1pt 0 0 0;
        }
        .entry-note {
            font-size: 8.5pt;
            color: #55606e;
            margin: 1.5pt 0 0 0;
        }
        ol.pub-list {
            margin: 0;
            padding-left: 16pt;
        }
        ol.pub-list li {
            margin-bottom: 5pt;
            page-break-inside: avoid;
        }
        .italic {
            font-style: italic;
        }
        .footer-note {
            border-top: 0.75pt solid #ded8cc;
            padding-top: 6pt;
            margin-top: 10pt;
            font-size: 8pt;
            color: #55606e;
        }
    </style>
</head>
<body>
    @if (! $profile)
        <p style="text-align: center; padding: 30pt 0; color: #55606e;">
            {{ __('cv.empty_profile_title') }}
        </p>
    @else
        {{-- A. Identitas --}}
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <h1 class="name">{{ $profile->display_name }}</h1>
                    @if (filled($profile->t('headline')))
                        <p class="headline">{{ $profile->t('headline') }}</p>
                    @endif
                    @php
                        $affiliationParts = array_filter([
                            $profile->t('department'),
                            $profile->t('faculty'),
                            $profile->t('affiliation'),
                        ]);
                    @endphp
                    @if ($affiliationParts !== [])
                        <p class="affiliation">{{ implode(' · ', $affiliationParts) }}</p>
                    @endif
                    <p class="meta-line">
                        @if (filled($profile->public_email))
                            <span>{{ __('common.email') }}: {{ $profile->public_email }}</span>
                        @endif
                        @if (filled($profile->t('office_location')))
                            <span>{{ __('common.office') }}: {{ $profile->t('office_location') }}</span>
                        @endif
                        @if (filled($profile->orcid_id))
                            <span>ORCID: {{ $profile->orcid_id }}</span>
                        @endif
                        @if (filled($profile->scopus_id))
                            <span>Scopus ID: {{ $profile->scopus_id }}</span>
                        @endif
                        @if (filled($profile->sinta_id))
                            <span>SINTA ID: {{ $profile->sinta_id }}</span>
                        @endif
                        @if ($googleScholarUrl)
                            <span>Google Scholar: {{ $googleScholarId ?: $googleScholarUrl }}</span>
                        @endif
                    </p>
                </td>
                @if ($photoSrc)
                    <td class="header-right">
                        <img src="{{ $photoSrc }}" alt="{{ $profile->display_name }}" class="profile-photo">
                    </td>
                @endif
            </tr>
        </table>

        {{-- A2. Ringkasan Aktivitas Akademik --}}
        @if ($hasAcademicStats ?? false)
            <div class="stats-box">
                <p class="stats-title">{{ __('cv.sections.academic_stats') }}</p>
                <table class="stats-table">
                    @foreach (array_chunk($academicStats, 4) as $row)
                        <tr>
                            @foreach ($row as $stat)
                                <td>
                                    <span class="stat-num {{ $stat['count'] === 0 ? 'stat-num-zero' : '' }}">{{ $stat['count'] }}</span>
                                    <span class="stat-label">{{ __('pages.home.stats.'.$stat['key']) }}</span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif

        {{-- B. Ringkasan Profil & Bidang Keahlian --}}
        @if (filled($profile->t('short_bio')) || $expertises->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.summary_expertise') }}</h2>
                @if (filled($profile->t('short_bio')))
                    <p class="entry-sub">{{ $profile->t('short_bio') }}</p>
                @endif
                @if ($expertises->isNotEmpty())
                    <p class="entry-sub" style="margin-top: 4pt;">
                        <strong>{{ __('cv.labels.expertise') }}:</strong>
                        {{ $expertises->map(fn ($exp) => $exp->t('name'))->implode(' · ') }}
                    </p>
                @endif
            </div>
        @endif

        {{-- C. Pendidikan --}}
        @if ($educations->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.education') }}</h2>
                @foreach ($educations as $edu)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $edu->degree_level }} — {{ $edu->t('field_of_study') }}</p>
                                    <p class="entry-sub">{{ $edu->t('institution') }}{{ filled($edu->t('location')) ? ', '.$edu->t('location') : '' }}</p>
                                    @if (filled($edu->t('thesis_title')))
                                        <p class="entry-note">{{ __('cv.labels.thesis') }}: {{ $edu->t('thesis_title') }}</p>
                                    @endif
                                </td>
                                <td class="entry-date">
                                    @if ($edu->start_year || $edu->end_year || $edu->is_current)
                                        {{ $edu->start_year ?? '' }}{{ $edu->start_year && ($edu->is_current || $edu->end_year) ? ' – ' : '' }}{{ $edu->is_current ? __('common.present') : ($edu->end_year ?? '') }}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- D. Jabatan Akademik --}}
        @if ($academicPositions->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.academic_positions') }}</h2>
                @foreach ($academicPositions as $pos)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $pos->t('position_title') }}{{ filled($pos->t('rank_grade')) ? ' ('.$pos->t('rank_grade').')' : '' }}</p>
                                    <p class="entry-sub">{{ $pos->t('institution') }}</p>
                                </td>
                                <td class="entry-date">
                                    {{ __('pages.profile.tmt_date') }} {{ $pos->tmt_date?->translatedFormat('M Y') }}
                                    {{ $pos->is_current ? '– '.__('common.present') : ($pos->end_date ? '– '.$pos->end_date->translatedFormat('M Y') : '') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- E. Pengalaman Akademik & Profesional --}}
        @if ($experiences->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.experiences') }}</h2>
                @foreach ($experiences as $exp)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $exp->t('title') }}</p>
                                    <p class="entry-sub">{{ $exp->t('organization') }}{{ filled($exp->t('location')) ? ', '.$exp->t('location') : '' }}</p>
                                    @if (filled($exp->t('description')))
                                        <p class="entry-note">{{ $exp->t('description') }}</p>
                                    @endif
                                </td>
                                <td class="entry-date">
                                    @if ($exp->start_date || $exp->end_date || $exp->is_current)
                                        {{ $exp->start_date?->translatedFormat('M Y') ?? '' }}{{ $exp->start_date && ($exp->is_current || $exp->end_date) ? ' – ' : '' }}{{ $exp->is_current ? __('common.present') : ($exp->end_date?->translatedFormat('M Y') ?? '') }}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- F. Pengalaman Editor & Reviewer --}}
        @if ($editorialExperiences->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.editorial') }}</h2>
                @foreach ($editorialExperiences as $ed)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $ed->role?->getLabel() ?? 'Reviewer' }} — {{ $ed->journal_name }}</p>
                                    <p class="entry-sub">{{ $ed->publisher }}{{ filled($ed->issn) ? ' · ISSN '.$ed->issn : '' }}</p>
                                </td>
                                <td class="entry-date">
                                    {{ $ed->t('period_label') ?: ($ed->start_year ? $ed->start_year.($ed->is_current ? ' – '.__('common.present') : ($ed->end_year ? ' – '.$ed->end_year : '')) : '') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- G. Pengajaran --}}
        @if ($teachingActivities->isNotEmpty() || $courses->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.teaching') }}</h2>
                @if ($teachingActivities->isNotEmpty())
                    @foreach ($teachingActivities as $teach)
                        @php
                            $semesterLabel = match ($teach->semester) {
                                'ganjil' => __('cv.labels.semester_ganjil'),
                                'genap' => __('cv.labels.semester_genap'),
                                default => $teach->semester,
                            };
                        @endphp
                        <div class="entry">
                            <table class="entry-table">
                                <tr>
                                    <td class="entry-main">
                                        <span class="entry-title">{{ $teach->course?->t('name') ?: $teach->t('course_title') }}</span>
                                        @if (filled($teach->t('program_study')) || filled($teach->t('institution')))
                                            <span class="entry-note"> — {{ implode(', ', array_filter([$teach->t('program_study'), $teach->t('institution')])) }}</span>
                                        @endif
                                    </td>
                                    <td class="entry-date">{{ implode(' · ', array_filter([$semesterLabel, $teach->academic_year])) }}</td>
                                </tr>
                            </table>
                        </div>
                    @endforeach
                @else
                    @foreach ($courses as $course)
                        <div class="entry">
                            <span class="entry-title">{{ $course->t('name') }}</span>
                            @if (filled($course->code) || filled($course->level))
                                <span class="entry-note">({{ implode(' · ', array_filter([$course->code, $course->level])) }})</span>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        @endif

        {{-- H. Penelitian --}}
        @if ($researches->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.research') }}</h2>
                @foreach ($researches as $res)
                    @php
                        $resMeta = array_filter([$res->t('role'), $res->t('scheme'), $res->t('funding_source'), $res->t('partner')]);
                    @endphp
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $res->t('title') }}</p>
                                    @if ($resMeta !== [])
                                        <p class="entry-note">{{ implode(' · ', $resMeta) }}</p>
                                    @endif
                                </td>
                                <td class="entry-date">
                                    @if ($res->start_year || $res->end_year || $res->is_ongoing)
                                        {{ $res->start_year ?? '' }}{{ $res->start_year && ($res->is_ongoing || $res->end_year) ? ' – ' : '' }}{{ $res->is_ongoing ? __('common.present') : ($res->end_year ?? '') }}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- I. Pengabdian kepada Masyarakat --}}
        @if ($communityServices->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.community_service') }}</h2>
                @foreach ($communityServices as $svc)
                    @php
                        $svcMeta = array_filter([$svc->t('role'), $svc->t('scheme'), $svc->t('partner'), $svc->t('location')]);
                    @endphp
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $svc->t('title') }}</p>
                                    @if ($svcMeta !== [])
                                        <p class="entry-note">{{ implode(' · ', $svcMeta) }}</p>
                                    @endif
                                </td>
                                <td class="entry-date">
                                    @if ($svc->start_year || $svc->end_year || $svc->is_ongoing)
                                        {{ $svc->start_year ?? '' }}{{ $svc->start_year && ($svc->is_ongoing || $svc->end_year) ? ' – ' : '' }}{{ $svc->is_ongoing ? __('common.present') : ($svc->end_year ?? '') }}
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- J. Publikasi Ilmiah --}}
        @if ($publications->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.publications') }}</h2>
                <ol class="pub-list">
                    @foreach ($publications as $pub)
                        @php
                            $authors = $pub->formattedAuthorList();
                            $bibParts = array_filter([
                                $pub->journal_or_publisher,
                                filled($pub->volume) ? 'Vol. '.$pub->volume.(filled($pub->issue) ? '('.$pub->issue.')' : '') : null,
                                filled($pub->pages) ? 'pp. '.$pub->pages : null,
                            ]);
                            $translatedTitle = app()->getLocale() !== 'id' ? $pub->t('translated_title') : null;
                        @endphp
                        <li>
                            @if (filled($authors))
                                <span>{{ $authors }}</span>
                            @endif
                            @if ($pub->publication_year)
                                <span>({{ $pub->publication_year }}).</span>
                            @endif
                            <strong>{{ $pub->title }}.</strong>
                            @if (filled($translatedTitle))
                                <span class="entry-note">[{{ __('cv.labels.translated_title') }}: {{ $translatedTitle }}]</span>
                            @endif
                            @if ($bibParts !== [])
                                <span class="italic">{{ implode(', ', $bibParts) }}.</span>
                            @endif
                            @if ($pub->is_indexing_verified && filled($pub->indexing_label))
                                <span class="entry-note">[{{ $pub->indexing_label }}]</span>
                            @endif
                            @if (filled($pub->doi))
                                <span class="entry-note">DOI: {{ $pub->doi }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif

        {{-- K. Hibah & Pendanaan --}}
        @if ($fundingGrants->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.grants') }}</h2>
                @foreach ($fundingGrants as $grant)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $grant->t('title') }}</p>
                                    <p class="entry-note">
                                        {{ implode(' · ', array_filter([
                                            $grant->grant_type?->getLabel(),
                                            $grant->t('funding_agency'),
                                            $grant->t('scheme'),
                                            $grant->t('role'),
                                            $grant->grant_status?->getLabel(),
                                        ])) }}
                                    </p>
                                </td>
                                <td class="entry-date">{{ $grant->award_year ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- L. HKI --}}
        @if ($intellectualProperties->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.ip') }}</h2>
                @foreach ($intellectualProperties as $ip)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $ip->t('title') }}</p>
                                    <p class="entry-note">
                                        {{ implode(' · ', array_filter([
                                            $ip->ip_type?->getLabel(),
                                            $ip->legal_status?->getLabel(),
                                            filled($ip->certificate_number) ? __('cv.labels.certificate_no').': '.$ip->certificate_number : (filled($ip->application_number) ? __('cv.labels.application_no').': '.$ip->application_number : null),
                                        ])) }}
                                    </p>
                                </td>
                                <td class="entry-date">{{ ($ip->grant_date ?: $ip->application_date)?->translatedFormat('Y') ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- M. Sertifikasi & Pelatihan --}}
        @if ($certifications->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.certifications') }}</h2>
                @foreach ($certifications as $cert)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $cert->t('title') }}</p>
                                    <p class="entry-note">
                                        {{ implode(' · ', array_filter([
                                            $cert->record_type?->getLabel(),
                                            $cert->t('issuer'),
                                            filled($cert->credential_number) ? __('cv.labels.credential_no').': '.$cert->credential_number : null,
                                        ])) }}
                                    </p>
                                </td>
                                <td class="entry-date">{{ $cert->issue_date?->translatedFormat('M Y') ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- N. Penghargaan --}}
        @if ($awards->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.awards') }}</h2>
                @foreach ($awards as $award)
                    <div class="entry">
                        <table class="entry-table">
                            <tr>
                                <td class="entry-main">
                                    <p class="entry-title">{{ $award->t('title') }}</p>
                                    <p class="entry-note">{{ implode(' · ', array_filter([$award->t('awarding_body'), $award->t('award_level')])) }}</p>
                                </td>
                                <td class="entry-date">{{ $award->award_year ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- O. Tautan Akademik & Media Sosial --}}
        @if ($academicLinks->isNotEmpty() || $socialMediaAccounts->isNotEmpty())
            <div class="section">
                <h2 class="section-heading">{{ __('cv.sections.links') }}</h2>
                @if ($academicLinks->isNotEmpty())
                    @foreach ($academicLinks as $link)
                        @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                            <p class="entry-note"><strong>{{ $link->t('label') }}:</strong> {{ $safeUrl }}</p>
                        @endif
                    @endforeach
                @endif
                @if ($socialMediaAccounts->isNotEmpty())
                    @foreach ($socialMediaAccounts as $account)
                        @if ($safeUrl = $account->safeUrl())
                            @php
                                $platformName = $account->platform === \App\Enums\SocialMediaPlatform::Other
                                    ? $account->label
                                    : $account->platform->getLabel();
                            @endphp
                            <p class="entry-note"><strong>{{ $platformName }}:</strong> {{ $safeUrl }}</p>
                        @endif
                    @endforeach
                @endif
            </div>
        @endif

        <div class="footer-note">
            @if ($isBrief)
                {{ __('cv.brief_footer_note') }}
            @endif
            @if (isset($generatedAt))
                <span style="float: right;">{{ __('cv.last_updated', ['date' => $generatedAt->translatedFormat('j M Y')]) }}</span>
            @endif
        </div>
    @endif
</body>
</html>
