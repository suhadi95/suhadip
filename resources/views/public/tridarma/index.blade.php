<x-layouts.public :title="__('pages.tridarma.title')" :description="__('pages.tridarma.description')">
    <x-public.page-header
        :title="__('pages.tridarma.title')"
        :description="__('pages.tridarma.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.tridarma')]]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-12">
        <div class="grid gap-8 border-b border-line pb-10 md:grid-cols-3">
            <section>
                <h2 class="font-display text-xl font-medium text-ink">{{ __('pages.tridarma.teaching') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    {{ __('pages.tridarma.teaching_desc') }}
                </p>
                <p class="mt-3 text-sm font-semibold text-ink">
                    {{ $counts['courses'] }} {{ __('pages.tridarma.courses') }} &middot; {{ $counts['teachings'] }} {{ __('pages.tridarma.teaching_history') }}
                </p>
                <a href="{{ route('tridarma.teaching') }}" class="mt-3 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                    {{ __('common.view_more') }}
                </a>
            </section>

            <section class="md:border-l md:border-line md:pl-6">
                <h2 class="font-display text-xl font-medium text-ink">{{ __('pages.tridarma.research') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    {{ __('pages.tridarma.research_desc') }}
                </p>
                <p class="mt-3 text-sm font-semibold text-ink">
                    {{ $counts['researches'] }} {{ __('pages.home.researches_count') }}
                </p>
                <a href="{{ route('tridarma.research.index') }}" class="mt-3 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                    {{ __('common.view_more') }}
                </a>
            </section>

            <section class="md:border-l md:border-line md:pl-6">
                <h2 class="font-display text-xl font-medium text-ink">{{ __('pages.tridarma.service') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-body">
                    {{ __('pages.tridarma.service_desc') }}
                </p>
                <p class="mt-3 text-sm font-semibold text-ink">
                    {{ $counts['services'] }} {{ __('pages.home.services_count') }}
                </p>
                <a href="{{ route('tridarma.service.index') }}" class="mt-3 inline-flex min-h-[44px] items-center text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                    {{ __('common.view_more') }}
                </a>
            </section>
        </div>

        @if ($latestGrants->isNotEmpty())
            <section>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.tridarma.grants') }}</h2>
                        <p class="mt-1 text-sm text-muted">
                            {{ $counts['grants_awarded'] }} {{ __('pages.home.grants_count') }} &middot; {{ $counts['grants_proposal'] }}
                        </p>
                    </div>
                    <a href="{{ route('tridarma.grants.index') }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                        {{ __('common.view_all') }}
                    </a>
                </div>

                <div class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($latestGrants as $grant)
                        <article class="py-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                                        {{ $grant->grant_status->getLabel() }}
                                    </x-public.status-badge>
                                    <span class="text-xs text-muted">{{ $grant->grant_type->getLabel() }}</span>
                                </div>
                                <h3 class="mt-1.5 font-display text-lg font-medium text-ink">
                                    <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                        {{ $grant->t('title') }}
                                    </a>
                                </h3>
                                <p class="text-sm text-muted">{{ $grant->t('funding_agency') }}</p>
                            </div>
                            @if ($grant->award_year)
                                <span class="text-sm font-semibold text-ink">{{ $grant->award_year }}</span>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.public>
