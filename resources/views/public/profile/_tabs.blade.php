@php
    $profileTabs = [
        [
            'label' => __('pages.profile.educations'),
            'url' => route('profile.educations'),
            'active' => request()->routeIs('profile.educations'),
        ],
        [
            'label' => __('pages.profile.experiences'),
            'url' => route('profile.experiences'),
            'active' => request()->routeIs('profile.experiences'),
        ],
        [
            'label' => __('pages.profile.positions'),
            'url' => route('profile.positions'),
            'active' => request()->routeIs('profile.positions'),
        ],
        [
            'label' => __('pages.profile.expertises'),
            'url' => route('profile.expertises'),
            'active' => request()->routeIs('profile.expertises'),
        ],
    ];
@endphp

<x-public.subpage-tabs :tabs="$profileTabs" :label="__('nav.profile')">
    @if ($siteContext->hasPublicCv())
        <a href="{{ route('cv.download', ['locale' => app()->getLocale()]) }}" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
            <span>{{ __('pages.home.download_cv') }}</span>
            @if ($cvUpdatedAt = $siteContext->generatedCvUpdatedAt())
                <span class="ml-1.5 text-xs font-normal text-white/80">· {{ $cvUpdatedAt->translatedFormat('j M Y') }}</span>
            @endif
        </a>
    @endif
</x-public.subpage-tabs>
