@props([
    'title' => null,
    'message' => null,
    'resetUrl' => null,
    'resetLabel' => null,
])

@php
    $resolvedTitle = $title ?? __('common.empty_default_title');
    $resolvedMessage = $message ?? __('common.empty_default_description');
    $resolvedResetLabel = $resetLabel ?? __('common.reset');
@endphp

<div class="border-l-2 border-line py-2 pl-5 text-left">
    <h2 class="font-display text-lg font-medium text-ink">{{ $resolvedTitle }}</h2>
    <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-muted">{{ $resolvedMessage }}</p>

    @if (filled($resetUrl))
        <div class="mt-4">
            <a
                href="{{ $resetUrl }}"
                class="inline-flex min-h-[44px] items-center rounded-md border border-line bg-surface px-4 py-2 text-sm font-semibold text-brand-800 hover:bg-surface-soft"
            >
                {{ $resolvedResetLabel }}
            </a>
        </div>
    @endif
</div>
