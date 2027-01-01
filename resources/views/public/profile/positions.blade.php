<x-layouts.public :title="__('pages.profile.positions')" :description="__('pages.profile.positions_desc')">
    <x-public.page-header
        :title="__('pages.profile.positions')"
        :description="__('pages.profile.positions_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.profile'), 'url' => route('profile.index')], ['label' => __('pages.profile.positions')]]"
    >
        <x-slot:actions>
            @include('public.profile._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($positions->isNotEmpty())
            <ol class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($positions as $pos)
                    <li class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="font-display text-lg font-semibold text-brand-950">{{ $pos->t('position_title') }}</h2>
                                @if ($pos->is_current)
                                    <x-public.status-badge tone="success">{{ __('common.present') }}</x-public.status-badge>
                                @endif
                            </div>
                            <span class="text-sm font-medium text-ink">
                                {{ __('pages.profile.tmt_date') }} {{ $pos->tmt_date?->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-body">
                            {{ collect([$pos->t('institution'), $pos->t('rank_grade')])->filter()->implode(' | ') }}
                        </p>
                        @if (filled($pos->t('notes')))
                            <p class="mt-2 text-sm text-muted">{{ $pos->t('notes') }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @else
            <x-public.empty-state />
        @endif
    </div>
</x-layouts.public>
