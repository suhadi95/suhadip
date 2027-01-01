<x-layouts.public
    :title="$query !== '' ? __('pages.search.title_with_query', ['query' => $query]) : __('pages.search.title')"
    :description="__('pages.search.description')"
    robots="noindex, follow"
>
    <x-public.page-header
        :title="__('pages.search.title')"
        :description="__('pages.search.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.search')]]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('search.index') }}" role="search" aria-label="{{ __('pages.search.form_label') }}" class="rounded-md border border-line bg-surface p-5 sm:p-6">
            <label for="global-search-input" class="block text-sm font-semibold text-ink">
                {{ __('pages.search.input_label') }}
            </label>

            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-stretch">
                <input
                    id="global-search-input"
                    type="search"
                    name="q"
                    value="{{ $query }}"
                    maxlength="100"
                    placeholder="{{ __('pages.search.placeholder') }}"
                    class="min-h-[44px] w-full flex-1 rounded-md border border-line bg-canvas px-3.5 text-base text-ink placeholder:text-muted focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/25"
                >

                @if ($activeCategory !== 'all')
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                <div class="flex items-center gap-2 sm:shrink-0">
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md bg-brand-700 px-5 text-sm font-semibold text-white transition-colors hover:bg-brand-800 sm:flex-initial"
                    >
                        {{ __('common.search') }}
                    </button>

                    @if ($query !== '' || $activeCategory !== 'all')
                        <a
                            href="{{ route('search.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-md border border-line bg-canvas px-4 text-sm font-medium text-body transition-colors hover:bg-surface-soft"
                        >
                            {{ __('common.reset') }}
                        </a>
                    @endif
                </div>
            </div>

            <p class="mt-2 text-xs text-muted">
                {{ __('pages.search.helper_text') }}
            </p>
        </form>

        @if ($query !== '' && mb_strlen($query) < $minQueryLength)
            <div class="rounded-md border border-line bg-surface-soft px-5 py-6 text-sm text-body">
                {{ __('pages.search.min_length_notice', ['min' => $minQueryLength]) }}
            </div>
        @elseif ($query !== '')
            <div class="space-y-6">
                <div class="flex flex-col gap-3 border-b border-line pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-body" role="status" aria-live="polite">
                        {!! __('pages.search.summary_count', ['count' => '<strong class="font-semibold text-ink">'.$totalResults.'</strong>', 'query' => '<span class="font-semibold text-ink">'.e($query).'</span>']) !!}
                    </p>
                </div>

                @if ($totalResults > 0 || $activeCategory !== 'all')
                    <nav aria-label="{{ __('pages.search.category_filter_label') }}" class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('search.index', ['q' => $query]) }}"
                            @if ($activeCategory === 'all') aria-current="page" @endif
                            class="inline-flex min-h-[40px] items-center rounded-md border px-3.5 text-sm transition-colors {{ $activeCategory === 'all'
                                ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                                : 'border-line bg-surface font-medium text-body hover:bg-surface-soft' }}"
                        >
                            {{ __('common.all') }} ({{ $totalResults }})
                        </a>

                        @foreach ($counts as $categoryKey => $categoryCount)
                            @if ($categoryCount > 0 || $activeCategory === $categoryKey)
                                <a
                                    href="{{ route('search.index', ['q' => $query, 'category' => $categoryKey]) }}"
                                    @if ($activeCategory === $categoryKey) aria-current="page" @endif
                                    class="inline-flex min-h-[40px] items-center rounded-md border px-3.5 text-sm transition-colors {{ $activeCategory === $categoryKey
                                        ? 'border-brand-700 bg-brand-100 font-semibold text-brand-900'
                                        : 'border-line bg-surface font-medium text-body hover:bg-surface-soft' }}"
                                >
                                    {{ __('pages.search.categories.'.$categoryKey) }} ({{ $categoryCount }})
                                </a>
                            @endif
                        @endforeach
                    </nav>
                @endif

                @php
                    $hasDisplayedItems = collect($groups)->flatten(1)->isNotEmpty();
                @endphp

                @if ($hasDisplayedItems)
                    <div class="space-y-10">
                        @foreach ($groups as $categoryKey => $items)
                            @if (! empty($items))
                                <section aria-labelledby="search-group-{{ $categoryKey }}">
                                    <div class="flex items-baseline justify-between border-b border-line pb-2.5">
                                        <h2 id="search-group-{{ $categoryKey }}" class="font-display text-2xl font-medium text-ink">
                                            {{ __('pages.search.categories.'.$categoryKey) }}
                                        </h2>
                                        <span class="text-xs font-semibold text-muted">
                                            {{ count($items) }}
                                        </span>
                                    </div>

                                    <div class="divide-y divide-line border-b border-line">
                                        @foreach ($items as $item)
                                            <article class="py-5">
                                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                                    <span class="font-semibold text-ink">{{ $item['type_label'] }}</span>
                                                    @if (filled($item['meta']))
                                                        <span aria-hidden="true">&middot;</span>
                                                        <span>{{ $item['meta'] }}</span>
                                                    @endif
                                                    @if (! empty($item['badge']))
                                                        <x-public.status-badge :tone="$item['badge']['tone']">
                                                            {{ $item['badge']['label'] }}
                                                        </x-public.status-badge>
                                                    @endif
                                                </div>

                                                <h3 class="mt-1.5 font-display text-lg font-medium leading-snug text-ink sm:text-xl">
                                                    <a href="{{ $item['url'] }}" class="break-words hover:text-brand-800 hover:underline underline-offset-4">
                                                        {{ $item['title'] }}
                                                    </a>
                                                </h3>

                                                @if (filled($item['snippet']))
                                                    <p class="mt-1.5 max-w-[75ch] text-sm leading-relaxed text-body">
                                                        {{ $item['snippet'] }}
                                                    </p>
                                                @endif
                                            </article>
                                        @endforeach
                                    </div>
                                </section>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="rounded-md border border-line bg-surface-soft px-6 py-8">
                        <h2 class="font-display text-xl font-medium text-ink">
                            {{ __('pages.search.no_results_title') }}
                        </h2>
                        <p class="mt-2 max-w-[65ch] text-sm leading-relaxed text-body">
                            {{ __('pages.search.no_results_description', ['query' => $query]) }}
                        </p>
                    </div>
                @endif
            </div>
        @else
            <div class="rounded-md border border-line bg-surface-soft px-6 py-8">
                <h2 class="font-display text-xl font-medium text-ink">
                    {{ __('pages.search.initial_title') }}
                </h2>
                <p class="mt-2 max-w-[65ch] text-sm leading-relaxed text-body">
                    {{ __('pages.search.initial_description') }}
                </p>
            </div>
        @endif
    </div>
</x-layouts.public>
