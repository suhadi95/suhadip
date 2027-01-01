@props([
    'tone' => 'neutral',
])

@php
    $style = match ($tone) {
        'success' => 'background-color: var(--status-success-bg); border-color: var(--status-success-border); color: var(--status-success-text);',
        'warning' => 'background-color: var(--status-warning-bg); border-color: var(--status-warning-border); color: var(--status-warning-text);',
        'danger' => 'background-color: var(--status-danger-bg); border-color: var(--status-danger-border); color: var(--status-danger-text);',
        'info', 'primary' => 'background-color: var(--status-info-bg); border-color: var(--status-info-border); color: var(--status-info-text);',
        default => 'background-color: var(--status-neutral-bg); border-color: var(--status-neutral-border); color: var(--status-neutral-text);',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded border px-2.5 py-0.5 text-xs font-medium', 'style' => $style]) }}>
    {{ $slot }}
</span>
