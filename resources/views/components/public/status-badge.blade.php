@props([
    'tone' => 'neutral',
])

@php
    $classes = match ($tone) {
        'success' => 'border-emerald-200 bg-emerald-50 text-[#1D5E43]',
        'warning' => 'border-accent-500/40 bg-accent-100 text-ink',
        'danger' => 'border-red-200 bg-red-50 text-[#962D2B]',
        'info', 'primary' => 'border-brand-800/20 bg-brand-100 text-brand-900',
        default => 'border-line bg-surface-soft text-ink',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $slot }}
</span>
