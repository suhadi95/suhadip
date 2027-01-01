@php
    $researchTitle = $research->t('title');
    $researchSummary = $research->t('summary');
    $researchDescription = $research->t('description');
@endphp

<x-layouts.public :title="$researchTitle" :description="$researchSummary">
    <x-public.page-header
        :title="$researchTitle"
        :description="$researchSummary"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')],
            ['label' => __('pages.tridarma.research'), 'url' => route('tridarma.research.index')],
            ['label' => \Illuminate\Support\Str::limit($researchTitle, 50)],
        ]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <x-public.translation-fallback-notice :model="$research" />

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($researchDescription))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">{{ __('pages.tridarma.description_label') }}</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($researchDescription) !!}
                        </div>
                    </section>
                @endif

                @if (filled($research->t('outputs')))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.tridarma.outputs') }}</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $research->t('outputs') }}</p>
                    </section>
                @endif

                @if ($research->members->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.tridarma.team_members') }}</h2>
                        <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                            @foreach ($research->members as $member)
                                <li class="flex flex-wrap items-center justify-between gap-2 p-4 text-sm">
                                    <div>
                                        <p class="font-semibold text-ink">{{ $member->name }}</p>
                                        @if (filled($member->affiliation))
                                            <p class="text-xs text-muted">{{ $member->affiliation }}</p>
                                        @endif
                                    </div>
                                    <span class="text-xs font-medium text-brand-800">{{ $member->role }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">{{ __('pages.tridarma.research') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.role') }}</dt>
                            <dd class="font-medium text-ink">{{ $research->t('role') }}</dd>
                        </div>
                        @if ($research->start_year)
                            <div>
                                <dt class="text-xs text-muted">{{ __('common.period') }}</dt>
                                <dd class="font-medium text-ink">
                                    {{ $research->start_year }}{{ $research->is_ongoing ? ' – '.__('common.present') : ($research->end_year ? ' – '.$research->end_year : '') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($research->t('research_type')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('common.type') }}</dt>
                                <dd class="font-medium text-ink">{{ $research->t('research_type') }}</dd>
                            </div>
                        @endif
                        @if (filled($research->t('scheme')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.scheme') }}</dt>
                                <dd class="font-medium text-ink">{{ $research->t('scheme') }}</dd>
                            </div>
                        @endif
                        @if (filled($research->t('funding_source')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.funding_source') }}</dt>
                                <dd class="font-medium text-ink">{{ $research->t('funding_source') }}</dd>
                            </div>
                        @endif
                        @if (filled($research->t('partner')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.partner') }}</dt>
                                <dd class="font-medium text-ink">{{ $research->t('partner') }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($safePublicUrl = \App\Support\SafeUrl::httpUrl($research->public_url))
                        <a
                            href="{{ $safePublicUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800"
                        >
                            {{ __('common.official_source') }}
                        </a>
                    @endif
                </div>

                @if ($research->fundingGrants->isNotEmpty())
                    <div class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-base font-semibold text-brand-950">{{ __('pages.tridarma.grants') }}</h2>
                        <ul class="mt-3 space-y-3 text-sm">
                            @foreach ($research->fundingGrants as $grant)
                                <li>
                                    <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="font-medium text-brand-800 hover:underline underline-offset-4">
                                        {{ $grant->t('title') }}
                                    </a>
                                    <p class="text-xs text-muted">{{ $grant->grant_status->getLabel() }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts.public>
