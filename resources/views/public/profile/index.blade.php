@php
    $orcidUrl = $profile?->orcidUrl();
    $scopusUrl = $profile?->scopusUrl();
    $sintaUrl = $profile?->sintaUrl();
    $googleScholarId = $profile?->googleScholarId();
    $googleScholarUrl = $profile?->googleScholarUrl();

    $profileJsonLd = $profile ? array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $profile->display_name,
        'jobTitle' => $profile->t('headline'),
        'affiliation' => filled($profile->t('affiliation')) ? ['@type' => 'Organization', 'name' => $profile->t('affiliation')] : null,
        'url' => route('profile.index'),
    ]) : null;
@endphp

<x-layouts.public
    :title="__('pages.profile.title')"
    :description="$profile?->t('short_bio')"
    :canonical="route('profile.index')"
    :structured-data="$profileJsonLd"
>
    <x-public.page-header
        :title="$profile?->display_name ?: __('pages.profile.title')"
        :description="$profile?->t('headline')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.profile')]]"
    >
        <x-slot:actions>
            @include('public.profile._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-12">
        <x-public.translation-fallback-notice :model="$profile" />

        @if ($profile)
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.profile.biography') }}</h2>
                    @if (filled($profile->t('biography')))
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($profile->t('biography')) !!}
                        </div>
                    @elseif (filled($profile->t('short_bio')))
                        <p class="mt-4 max-w-[65ch] font-display text-lg leading-relaxed text-body">{{ $profile->t('short_bio') }}</p>
                    @else
                        <p class="mt-4 text-sm text-muted">{{ __('pages.profile.empty_description') }}</p>
                    @endif
                </div>

                <aside class="lg:col-span-4">
                    <div class="rounded-md border border-line bg-surface-soft p-6 space-y-4">
                        @if (filled($profile->photo_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->photo_path) }}"
                                alt="{{ __('cv.photo_alt', ['name' => $profile->display_name]) }}"
                                width="360"
                                height="420"
                                class="aspect-[4/4.5] w-full rounded object-cover"
                            >
                        @endif
                        <h3 class="font-display text-base font-medium text-ink">{{ __('pages.profile.academic_ids') }}</h3>
                        <dl class="space-y-2.5 text-sm">
                            @if (filled($profile->t('affiliation')))
                                <div>
                                    <dt class="text-xs text-muted">{{ __('common.institution') }}</dt>
                                    <dd class="font-medium text-ink">{{ $profile->t('affiliation') }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->t('faculty')))
                                <div>
                                    <dt class="text-xs text-muted">Faculty / Fakultas</dt>
                                    <dd class="font-medium text-ink">{{ $profile->t('faculty') }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->t('department')))
                                <div>
                                    <dt class="text-xs text-muted">Department / Program Studi</dt>
                                    <dd class="font-medium text-ink">{{ $profile->t('department') }}</dd>
                                </div>
                            @endif
                            @if (filled($profile->orcid_id))
                                <div>
                                    <dt class="text-xs text-muted">ORCID iD</dt>
                                    <dd class="font-medium text-ink">
                                        @if ($orcidUrl)
                                            <a href="{{ $orcidUrl }}" target="_blank" rel="noopener noreferrer" class="text-brand-800 underline decoration-line underline-offset-4 hover:text-brand-950 hover:decoration-brand-800">
                                                {{ $profile->orcid_id }}
                                            </a>
                                        @else
                                            {{ $profile->orcid_id }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            @if (filled($profile->scopus_id))
                                <div>
                                    <dt class="text-xs text-muted">Scopus ID</dt>
                                    <dd class="font-medium text-ink">
                                        @if ($scopusUrl)
                                            <a href="{{ $scopusUrl }}" target="_blank" rel="noopener noreferrer" class="text-brand-800 underline decoration-line underline-offset-4 hover:text-brand-950 hover:decoration-brand-800">
                                                {{ $profile->scopus_id }}
                                            </a>
                                        @else
                                            {{ $profile->scopus_id }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            @if (filled($profile->sinta_id))
                                <div>
                                    <dt class="text-xs text-muted">SINTA ID</dt>
                                    <dd class="font-medium text-ink">
                                        @if ($sintaUrl)
                                            <a href="{{ $sintaUrl }}" target="_blank" rel="noopener noreferrer" class="text-brand-800 underline decoration-line underline-offset-4 hover:text-brand-950 hover:decoration-brand-800">
                                                {{ $profile->sinta_id }}
                                            </a>
                                        @else
                                            {{ $profile->sinta_id }}
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            @if ($googleScholarUrl)
                                <div>
                                    <dt class="text-xs text-muted">Google Scholar</dt>
                                    <dd class="font-medium text-ink">
                                        <a href="{{ $googleScholarUrl }}" target="_blank" rel="noopener noreferrer" class="text-brand-800 underline decoration-line underline-offset-4 hover:text-brand-950 hover:decoration-brand-800">
                                            {{ $googleScholarId ?: __('cv.profile_label') }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </aside>
            </div>
        @else
            <x-public.empty-state
                :title="__('pages.profile.empty_title')"
                :message="__('pages.profile.empty_description')"
            />
        @endif

        @if ($positions->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.profile.positions') }}</h2>
                    <a href="{{ route('profile.positions') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                <ol class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($positions as $pos)
                        <li class="py-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-display text-base font-medium text-ink">{{ $pos->t('position_title') }}</p>
                                <p class="text-sm text-muted">{{ $pos->t('institution') }}</p>
                            </div>
                            <p class="text-sm font-medium text-ink">
                                {{ __('pages.profile.tmt_date') }} {{ $pos->tmt_date?->translatedFormat('d M Y') }}
                                {{ $pos->is_current ? '('.__('common.present').')' : ($pos->end_date ? '– '.$pos->end_date->translatedFormat('d M Y') : '') }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if ($educations->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">{{ __('pages.profile.educations') }}</h2>
                    <a href="{{ route('profile.educations') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                <ol class="mt-4 space-y-4 border-l-2 border-line pl-5">
                    @foreach ($educations as $edu)
                        <li>
                            <p class="text-xs font-semibold text-brand-800">
                                {{ $edu->degree_level }}
                                @if ($edu->start_year)
                                    ({{ $edu->start_year }} {{ $edu->is_current ? '– '.__('common.present') : ($edu->end_year ? '– '.$edu->end_year : '') }})
                                @endif
                            </p>
                            <p class="mt-0.5 font-display text-base font-semibold text-brand-950">{{ $edu->t('field_of_study') }}</p>
                            <p class="text-sm text-muted">{{ $edu->t('institution') }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if ($experiences->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.profile.experiences') }}</h2>
                    <a href="{{ route('profile.experiences') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                <ul class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($experiences as $exp)
                        <li class="py-4">
                            <p class="font-display text-base font-medium text-ink">{{ $exp->t('title') }}</p>
                            <p class="text-sm text-body">{{ $exp->t('organization') }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($expertises->isNotEmpty())
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.profile.expertises') }}</h2>
                    <a href="{{ route('profile.expertises') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($expertises as $exp)
                        <li class="border-l-2 border-accent-500 pl-3.5">
                            <p class="font-display text-base font-medium text-ink">{{ $exp->t('name') }}</p>
                            @if (filled($exp->t('category')))
                                <p class="mt-0.5 text-xs text-muted">{{ $exp->t('category') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($socialMediaAccounts->isNotEmpty())
            <section aria-labelledby="profile-social-media-heading">
                <h2 id="profile-social-media-heading" class="font-display text-2xl font-medium text-ink">{{ __('pages.profile.social_media') }}</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($socialMediaAccounts as $account)
                        @if ($safeUrl = $account->safeUrl())
                            @php
                                $platformName = $account->platform === \App\Enums\SocialMediaPlatform::Other
                                    ? $account->label
                                    : $account->platform->getLabel();
                                $showSecondaryLabel = $account->platform !== \App\Enums\SocialMediaPlatform::Other
                                    && filled($account->label)
                                    && strcasecmp($account->label, $platformName) !== 0;
                            @endphp
                            <li>
                                <a
                                    href="{{ $safeUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-[44px] items-center gap-3 rounded-lg border border-line bg-surface px-4 py-3 text-ink transition-colors hover:bg-brand-100"
                                >
                                    <x-public.social-media-icon :icon="$account->resolvedIcon()" class="h-5 w-5 shrink-0 text-brand-800" />
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-semibold text-ink">{{ $platformName }}</span>
                                        @if ($showSecondaryLabel)
                                            <span class="block truncate text-xs text-muted">{{ $account->label }}</span>
                                        @endif
                                    </span>
                                    <span class="sr-only">({{ __('nav.open_in_new_tab') }})</span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-layouts.public>
