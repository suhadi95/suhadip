@php
    $serviceTitle = $service->t('title');
    $serviceSummary = $service->t('summary');
    $serviceDescription = $service->t('description');
@endphp

<x-layouts.public :title="$serviceTitle" :description="$serviceSummary">
    <x-public.page-header
        :title="$serviceTitle"
        :description="$serviceSummary"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')],
            ['label' => __('pages.tridarma.service'), 'url' => route('tridarma.service.index')],
            ['label' => \Illuminate\Support\Str::limit($serviceTitle, 50)],
        ]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <x-public.translation-fallback-notice :model="$service" />

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($serviceDescription))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">{{ __('pages.tridarma.description_label') }}</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($serviceDescription) !!}
                        </div>
                    </section>
                @endif

                @if (filled($service->t('outputs')))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.tridarma.outputs') }}</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $service->t('outputs') }}</p>
                    </section>
                @endif

                @if ($service->members->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.tridarma.team_members') }}</h2>
                        <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                            @foreach ($service->members as $member)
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
                    <h2 class="font-display text-base font-semibold text-brand-950">{{ __('pages.tridarma.service') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">{{ __('common.role') }}</dt>
                            <dd class="font-medium text-ink">{{ $service->t('role') }}</dd>
                        </div>
                        @if ($service->start_year)
                            <div>
                                <dt class="text-xs text-muted">{{ __('common.period') }}</dt>
                                <dd class="font-medium text-ink">
                                    {{ $service->start_year }}{{ $service->is_ongoing ? ' – '.__('common.present') : ($service->end_year ? ' – '.$service->end_year : '') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($service->t('partner')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.partner') }}</dt>
                                <dd class="font-medium text-ink">{{ $service->t('partner') }}</dd>
                            </div>
                        @endif
                        @if (filled($service->t('location')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.location') }}</dt>
                                <dd class="font-medium text-ink">{{ $service->t('location') }}</dd>
                            </div>
                        @endif
                        @if (filled($service->t('funding_source')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.tridarma.funding_source') }}</dt>
                                <dd class="font-medium text-ink">{{ $service->t('funding_source') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
