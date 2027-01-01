@php
    $grantTitle = $grant->t('title');
    $grantAgency = $grant->t('funding_agency');
    $grantScheme = $grant->t('scheme');
@endphp

<x-layouts.public :title="$grantTitle">
    <x-public.page-header
        :title="$grantTitle"
        :description="$grantAgency . ($grantScheme ? ' | ' . $grantScheme : '')"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')],
            ['label' => __('pages.tridarma.grants'), 'url' => route('tridarma.grants.index')],
            ['label' => \Illuminate\Support\Str::limit($grantTitle, 50)],
        ]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <x-public.translation-fallback-notice :model="$grant" />

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2">
                    <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                        {{ $grant->grant_status->getLabel() }}
                    </x-public.status-badge>
                    <x-public.status-badge tone="info">
                        {{ $grant->grant_type->getLabel() }}
                    </x-public.status-badge>
                </div>

                @if (filled($grant->t('outputs')))
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.tridarma.outputs') }}</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $grant->t('outputs') }}</p>
                    </section>
                @endif

                @if ($grant->research)
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-lg font-semibold text-brand-950">{{ __('pages.tridarma.related_research') }}</h2>
                        <a href="{{ route('tridarma.research.show', $grant->research->slug) }}" class="mt-2 inline-block text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $grant->research->t('title') }}
                        </a>
                    </section>
                @endif

                @if ($grant->communityService)
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-lg font-semibold text-brand-950">{{ __('pages.tridarma.related_service') }}</h2>
                        <a href="{{ route('tridarma.service.show', $grant->communityService->slug) }}" class="mt-2 inline-block text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $grant->communityService->t('title') }}
                        </a>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">{{ __('pages.tridarma.grants') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.tridarma.funding_agency') }}</dt>
                            <dd class="font-medium text-ink">{{ $grantAgency }}</dd>
                        </div>
                        @if (filled($grantScheme))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.scheme') }}</dt>
                                <dd class="font-medium text-ink">{{ $grantScheme }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.role') }}</dt>
                            <dd class="font-medium text-ink">{{ $grant->t('role') }}</dd>
                        </div>
                        @if ($grant->award_year)
                            <div>
                                <dt class="text-xs text-muted">{{ __('common.year') }}</dt>
                                <dd class="font-medium text-ink">{{ $grant->award_year }}</dd>
                            </div>
                        @endif
                        @if ($grant->proposal_submitted_at)
                            <div>
                                <dt class="text-xs text-muted">Proposal Submitted</dt>
                                <dd class="font-medium text-ink">{{ $grant->proposal_submitted_at->translatedFormat('d M Y') }}</dd>
                            </div>
                        @endif
                        @if ($grant->isAwarded() && $grant->awarded_at)
                            <div>
                                <dt class="text-xs text-muted">Awarded Date</dt>
                                <dd class="font-medium text-ink">{{ $grant->awarded_at->translatedFormat('d M Y') }}</dd>
                            </div>
                        @endif
                        @if ($grant->visibleAmount() !== null)
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.grant_amount') }}</dt>
                                <dd class="font-semibold text-ink">{{ $grant->visibleAmount() }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
