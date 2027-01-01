@php
    $tridarmaTabs = [
        [
            'label' => __('pages.tridarma.teaching'),
            'url' => route('tridarma.teaching'),
            'active' => request()->routeIs('tridarma.teaching'),
        ],
        [
            'label' => __('pages.tridarma.research'),
            'url' => route('tridarma.research.index'),
            'active' => request()->routeIs('tridarma.research.*'),
        ],
        [
            'label' => __('pages.tridarma.service'),
            'url' => route('tridarma.service.index'),
            'active' => request()->routeIs('tridarma.service.*'),
        ],
        [
            'label' => __('pages.tridarma.grants'),
            'url' => route('tridarma.grants.index'),
            'active' => request()->routeIs('tridarma.grants.*'),
        ],
    ];
@endphp

<x-public.subpage-tabs :tabs="$tridarmaTabs" :label="__('nav.tridarma')" />
