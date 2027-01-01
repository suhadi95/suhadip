<x-layouts.public :title="__('pages.tridarma.service')" :description="__('pages.tridarma.service_desc')">
    <x-public.page-header
        :title="__('pages.tridarma.service')"
        :description="__('pages.tridarma.service_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')], ['label' => __('pages.tridarma.service')]]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($services->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($services as $service)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            @if ($service->start_year)
                                <span class="font-semibold text-brand-900">
                                    {{ $service->start_year }}{{ $service->is_ongoing ? ' – '.__('common.present') : ($service->end_year ? ' – '.$service->end_year : '') }}
                                </span>
                                <span aria-hidden="true">/</span>
                            @endif
                            <span>{{ $service->t('role') }}</span>
                            @if (filled($service->t('partner')))
                                <span aria-hidden="true">/</span>
                                <span>{{ __('pages.tridarma.partner') }}: {{ $service->t('partner') }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">
                            <a href="{{ route('tridarma.service.show', $service->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $service->t('title') }}
                            </a>
                        </h2>

                        @if (filled($service->t('summary')))
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-body">{{ $service->t('summary') }}</p>
                        @endif

                        <p class="mt-3 text-xs text-muted">
                            {{ __('pages.tridarma.team_members') }}: {{ $service->members_count }}
                            @if (filled($service->t('location')))
                                | {{ __('pages.tridarma.location') }}: {{ $service->t('location') }}
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>

            @if ($services->hasPages())
                <div class="mt-6">{{ $services->links() }}</div>
            @endif
        @else
            <x-public.empty-state />
        @endif
    </div>
</x-layouts.public>
