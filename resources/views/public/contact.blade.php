@php
    $publicEmail = $settings?->public_contact_email ?: $profile?->public_email;
@endphp

<x-layouts.public :title="__('pages.contact.title')">
    <x-public.page-header
        :title="__('pages.contact.title')"
        :description="__('pages.contact.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.contact')]]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <section class="rounded-md border border-line bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-display text-xl font-medium text-ink">{{ __('pages.contact.direct_contact') }}</h2>

                @if (filled($settings?->t('public_contact_note')))
                    <p class="mt-3 text-sm leading-relaxed text-body">
                        {{ $settings->t('public_contact_note') }}
                    </p>
                @endif

                <dl class="mt-6 space-y-4 text-sm">
                    @if (filled($publicEmail))
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.email') }}</dt>
                            <dd class="mt-1 font-medium text-ink">
                                <a href="mailto:{{ $publicEmail }}" class="text-brand-800 underline underline-offset-4 hover:text-brand-950">
                                    {{ $publicEmail }}
                                </a>
                            </dd>
                        </div>
                    @endif

                    @if (filled($profile?->t('affiliation')))
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.institution') }}</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $profile->t('affiliation') }}</dd>
                        </div>
                    @endif

                    @if (filled($profile?->t('office_location')))
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.office') }}</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $profile->t('office_location') }}</dd>
                        </div>
                    @endif
                </dl>

                @if (! filled($publicEmail) && ! filled($profile?->t('office_location')) && ! filled($settings?->t('public_contact_note')))
                    <p class="mt-4 text-sm text-muted">
                        {{ __('pages.contact.no_contact_info') }}
                    </p>
                @endif
            </section>

            <section class="rounded-md border border-line bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-display text-xl font-medium text-ink">{{ __('pages.contact.academic_profiles') }}</h2>

                @if ($contactLinks->isNotEmpty())
                    <ul class="mt-5 divide-y divide-line">
                        @foreach ($contactLinks as $link)
                            @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                                <li class="flex items-center justify-between gap-4 py-3.5">
                                    <div class="min-w-0">
                                        <p class="font-medium text-ink">{{ $link->t('label') }}</p>
                                        <p class="text-xs uppercase tracking-wide text-muted">{{ $link->platform }}</p>
                                    </div>
                                    <a
                                        href="{{ $safeUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] shrink-0 items-center rounded-lg border border-line px-3.5 text-xs font-semibold text-brand-800 hover:bg-surface-soft"
                                    >
                                        {{ __('common.official_source') }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-muted">
                        {{ __('pages.contact.no_contact_info') }}
                    </p>
                @endif
            </section>
        </div>
    </div>
</x-layouts.public>
