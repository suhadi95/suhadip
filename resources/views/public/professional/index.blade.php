<x-layouts.public :title="__('pages.professional.title')" :description="__('pages.professional.description')">
    <x-public.page-header
        :title="__('pages.professional.title')"
        :description="__('pages.professional.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.professional')]]"
    >
        <x-slot:actions>
            @include('public.professional._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-12">
        <section>
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.professional.editorial') }}</h2>
                <a href="{{ route('professional.editorial') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
            </div>
            @if ($editorialExperiences->isNotEmpty())
                <div class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($editorialExperiences as $ed)
                        <article class="py-4 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-display text-lg font-medium text-ink">{{ $ed->journal_name }}</h3>
                                <p class="text-sm text-muted">{{ $ed->publisher }}</p>
                            </div>
                            <x-public.status-badge tone="info">{{ $ed->role->getLabel() }}</x-public.status-badge>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4"><x-public.empty-state /></div>
            @endif
        </section>

        <section>
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.professional.hki') }}</h2>
                <a href="{{ route('professional.hki') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
            </div>
            @if ($intellectualProperties->isNotEmpty())
                <div class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($intellectualProperties as $ip)
                        <article class="py-4 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-display text-lg font-medium text-ink">{{ $ip->t('title') }}</h3>
                                <p class="text-sm text-muted">{{ $ip->ip_type->getLabel() }} &middot; {{ $ip->creator }}</p>
                            </div>
                            <x-public.status-badge tone="success">{{ $ip->legal_status->getLabel() }}</x-public.status-badge>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4"><x-public.empty-state /></div>
            @endif
        </section>

        <div class="grid gap-10 lg:grid-cols-2">
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.professional.certifications') }}</h2>
                    <a href="{{ route('professional.certifications') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                @if ($certifications->isNotEmpty())
                    <ul class="mt-4 divide-y divide-line border-t border-b border-line">
                        @foreach ($certifications as $cert)
                            <li class="py-4">
                                <x-public.status-badge tone="neutral">{{ $cert->record_type->getLabel() }}</x-public.status-badge>
                                <p class="mt-1.5 font-display text-base font-medium text-ink">{{ $cert->t('title') }}</p>
                                <p class="text-xs text-muted">{{ $cert->t('issuer') }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4"><x-public.empty-state /></div>
                @endif
            </section>

            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.professional.awards') }}</h2>
                    <a href="{{ route('professional.awards') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">{{ __('common.view_all') }}</a>
                </div>
                @if ($awards->isNotEmpty())
                    <ul class="mt-4 divide-y divide-line border-t border-b border-line">
                        @foreach ($awards as $award)
                            <li class="py-4">
                                <p class="font-display text-base font-medium text-ink">{{ $award->t('title') }}</p>
                                <p class="text-xs text-muted">{{ $award->t('awarding_body') }} {{ $award->award_year ? "({$award->award_year})" : '' }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4"><x-public.empty-state /></div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.public>
