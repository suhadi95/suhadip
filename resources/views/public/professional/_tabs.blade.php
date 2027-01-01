@php
    $professionalTabs = [
        [
            'label' => __('pages.professional.editorial'),
            'url' => route('professional.editorial'),
            'active' => request()->routeIs('professional.editorial'),
        ],
        [
            'label' => __('pages.professional.hki'),
            'url' => route('professional.hki'),
            'active' => request()->routeIs('professional.hki'),
        ],
        [
            'label' => __('pages.professional.certifications'),
            'url' => route('professional.certifications'),
            'active' => request()->routeIs('professional.certifications'),
        ],
        [
            'label' => __('pages.professional.awards'),
            'url' => route('professional.awards'),
            'active' => request()->routeIs('professional.awards'),
        ],
    ];
@endphp

<x-public.subpage-tabs :tabs="$professionalTabs" :label="__('nav.professional')" />
