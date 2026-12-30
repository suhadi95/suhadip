@props([
    'title' => 'Belum ada data yang dipublikasikan',
    'message' => 'Konten pada bagian ini akan ditampilkan setelah dipublikasikan oleh pengelola.',
    'resetUrl' => null,
    'resetLabel' => 'Atur ulang filter',
])

<div class="rounded-xl border border-line bg-surface p-8 text-left">
    <h2 class="font-display text-lg font-semibold text-brand-950">{{ $title }}</h2>
    <p class="mt-2 max-w-xl text-sm leading-relaxed text-muted">{{ $message }}</p>

    @if (filled($resetUrl))
        <div class="mt-4">
            <a
                href="{{ $resetUrl }}"
                class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-semibold text-brand-800 hover:bg-surface-soft"
            >
                {{ $resetLabel }}
            </a>
        </div>
    @endif
</div>
