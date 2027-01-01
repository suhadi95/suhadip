<x-layouts.public :title="__('pages.profile.experiences')" :description="__('pages.profile.experiences_desc')">
    <x-public.page-header
        :title="__('pages.profile.experiences')"
        :description="__('pages.profile.experiences_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.profile'), 'url' => route('profile.index')], ['label' => __('pages.profile.experiences')]]"
    >
        <x-slot:actions>
            @include('public.profile._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($experiences->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($experiences as $exp)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="font-display text-lg font-semibold text-brand-950">{{ $exp->t('title') }}</h2>
                            <span class="text-xs font-medium text-muted">
                                @if ($exp->start_date)
                                    {{ $exp->start_date->translatedFormat('M Y') }}
                                    {{ $exp->is_current ? '– '.__('common.present') : ($exp->end_date ? '– '.$exp->end_date->translatedFormat('M Y') : '') }}
                                @endif
                            </span>
                        </div>
                        <p class="mt-1 text-sm font-medium text-brand-800">
                            {{ collect([$exp->t('organization'), $exp->t('location')])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($exp->t('description')))
                            <p class="mt-2.5 text-sm leading-relaxed text-body">{{ $exp->t('description') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <x-public.empty-state />
        @endif
    </div>
</x-layouts.public>
