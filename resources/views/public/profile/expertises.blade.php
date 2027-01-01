<x-layouts.public :title="__('pages.profile.expertises')" :description="__('pages.profile.expertises_desc')">
    <x-public.page-header
        :title="__('pages.profile.expertises')"
        :description="__('pages.profile.expertises_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.profile'), 'url' => route('profile.index')], ['label' => __('pages.profile.expertises')]]"
    >
        <x-slot:actions>
            @include('public.profile._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        @if ($expertises->isNotEmpty())
            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($expertises as $expertise)
                    <li class="rounded-xl border border-line bg-surface p-5">
                        @if (filled($expertise->t('category')))
                            <p class="text-xs font-semibold uppercase tracking-wide text-accent-700">{{ $expertise->t('category') }}</p>
                        @endif
                        <h2 class="mt-1 font-display text-lg font-semibold text-brand-950">{{ $expertise->t('name') }}</h2>
                        @if (filled($expertise->t('description')))
                            <p class="mt-2 text-sm leading-relaxed text-body">{{ $expertise->t('description') }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <x-public.empty-state />
        @endif
    </div>
</x-layouts.public>
