@props([
    'tabs' => [],
    'label' => null,
])

<nav @if (filled($label)) aria-label="{{ $label }}" @endif class="flex flex-wrap items-center gap-2 sm:gap-3">
    @foreach ($tabs as $tab)
        <a
            href="{{ $tab['url'] }}"
            @if (! empty($tab['active'])) aria-current="page" @endif
            class="btn-editorial-link"
        >
            {{ $tab['label'] }}
        </a>
    @endforeach
    {{ $slot }}
</nav>
