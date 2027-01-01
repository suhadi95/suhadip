<x-layouts.public :title="__('cv.unavailable.title')" robots="noindex, nofollow">
    <x-public.page-header
        :title="__('cv.unavailable.heading')"
        :description="__('cv.unavailable.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.cv')]]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="rounded-xl border border-line bg-surface p-6 sm:p-8 max-w-2xl">
            <p class="text-sm leading-relaxed text-body">
                {{ __('cv.unavailable.description') }}
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('cv.show') }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('cv.unavailable.view_online_cv') }}
                </a>
                <a href="{{ route('profile.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-4 py-2 text-sm font-semibold text-brand-950 hover:bg-surface-soft">
                    {{ __('cv.unavailable.back_to_profile') }}
                </a>
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-4 py-2 text-sm font-semibold text-brand-950 hover:bg-surface-soft">
                    {{ __('cv.unavailable.back_to_home') }}
                </a>
            </div>
        </div>
    </div>
</x-layouts.public>
