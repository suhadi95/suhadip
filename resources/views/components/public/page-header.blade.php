@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<section class="border-b border-line bg-canvas">
    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-12">
        @if (! empty($breadcrumbs))
            <nav aria-label="{{ __('nav.breadcrumb') }}" class="mb-4 text-sm text-muted">
                <ol class="flex flex-wrap items-center gap-2">
                    @foreach ($breadcrumbs as $crumb)
                        @if (! $loop->last && isset($crumb['url']))
                            <li>
                                <a href="{{ $crumb['url'] }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $crumb['label'] }}
                                </a>
                            </li>
                            <li aria-hidden="true" class="text-line">/</li>
                        @else
                            <li aria-current="page" class="font-medium text-ink">{{ $crumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        <h1 class="font-display text-3xl font-medium leading-tight text-ink sm:text-4xl lg:text-[40px]">
            {{ $title }}
        </h1>

        @if (filled($description))
            <p class="mt-3 max-w-[65ch] text-base leading-relaxed text-body sm:text-lg">
                {{ $description }}
            </p>
        @endif

        @if (isset($actions))
            <div class="mt-6 flex flex-wrap items-center gap-3">
                {{ $actions }}
            </div>
        @endif
    </div>
</section>
