<x-layouts.public :title="__('pages.tridarma.research')" :description="__('pages.tridarma.research_desc')">
    <x-public.page-header
        :title="__('pages.tridarma.research')"
        :description="__('pages.tridarma.research_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')], ['label' => __('pages.tridarma.research')]]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($researches->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($researches as $research)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            @if ($research->start_year)
                                <span class="font-semibold text-brand-900">
                                    {{ $research->start_year }}{{ $research->is_ongoing ? ' – '.__('common.present') : ($research->end_year ? ' – '.$research->end_year : '') }}
                                </span>
                                <span aria-hidden="true">/</span>
                            @endif
                            <span>{{ $research->t('role') }}</span>
                            @if (filled($research->t('funding_source')))
                                <span aria-hidden="true">/</span>
                                <span>{{ $research->t('funding_source') }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">
                            <a href="{{ route('tridarma.research.show', $research->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $research->t('title') }}
                            </a>
                        </h2>

                        @if (filled($research->t('summary')))
                            <p class="mt-2 max-w-3xl text-sm leading-relaxed text-body">{{ $research->t('summary') }}</p>
                        @endif

                        <p class="mt-3 text-xs text-muted">
                            {{ __('pages.tridarma.team_members') }}: {{ $research->members_count }}
                            @if (filled($research->t('partner')))
                                | {{ __('pages.tridarma.partner') }}: {{ $research->t('partner') }}
                            @endif
                        </p>
                    </article>
                @endforeach
            </div>

            @if ($researches->hasPages())
                <div class="mt-6">{{ $researches->links() }}</div>
            @endif
        @else
            <x-public.empty-state />
        @endif
    </div>
</x-layouts.public>
