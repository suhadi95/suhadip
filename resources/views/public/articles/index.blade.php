<x-layouts.public :title="__('pages.articles.title')" :description="__('pages.articles.description')">
    <x-public.page-header
        :title="__('pages.articles.title')"
        :description="__('pages.articles.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.articles')]]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('articles.index') }}" class="grid gap-4 rounded-md border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="art-category" class="block text-xs font-semibold text-ink">{{ __('common.category') }}</label>
                <select id="art-category" name="category" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('pages.articles.all_categories') }}</option>
                    @foreach ($categories as $categoryOption)
                        <option value="{{ $categoryOption->slug }}" @selected($categorySlug === $categoryOption->slug)>
                            {{ $categoryOption->t('name') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="art-tag" class="block text-xs font-semibold text-ink">{{ __('common.tag') }}</label>
                <select id="art-tag" name="tag" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('pages.articles.all_tags') }}</option>
                    @foreach ($tags as $tagOption)
                        <option value="{{ $tagOption->slug }}" @selected($tagSlug === $tagOption->slug)>
                            {{ $tagOption->t('name') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="art-q" class="block text-xs font-semibold text-ink">{{ __('common.search') }}</label>
                <input
                    id="art-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="{{ __('pages.articles.search_placeholder') }}"
                    class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($categorySlug !== '' || $tagSlug !== '' || $keyword !== '')
                    <a href="{{ route('articles.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($articles->isNotEmpty())
            <div class="max-w-[820px] divide-y divide-line border-t border-b border-line">
                @foreach ($articles as $article)
                    @php
                        $articleTitle = $article->t('title');
                        $articleExcerpt = $article->t('excerpt');
                        $articleAlt = $article->t('featured_image_alt') ?: $articleTitle;
                    @endphp
                    <article class="py-6 sm:flex sm:items-start sm:justify-between sm:gap-6">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                @if ($article->category)
                                    <span class="font-semibold text-brand-800">{{ $article->category->t('name') }}</span>
                                    <span aria-hidden="true">&middot;</span>
                                @endif
                                <time datetime="{{ $article->published_at?->toDateString() }}">
                                    {{ $article->published_at?->translatedFormat('d M Y') }}
                                </time>
                                @if ($article->reading_time_minutes)
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ __('pages.articles.reading_time', ['minutes' => $article->reading_time_minutes]) }}</span>
                                @endif
                            </div>

                            <h2 class="mt-1.5 font-display text-xl font-medium leading-snug text-ink sm:text-[22px]">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $articleTitle }}
                                </a>
                            </h2>

                            @if (filled($articleExcerpt))
                                <p class="mt-2 max-w-[60ch] text-sm leading-relaxed text-body">
                                    {{ \Illuminate\Support\Str::limit($articleExcerpt, 160) }}
                                </p>
                            @endif
                        </div>

                        @if (filled($article->featured_image_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path) }}"
                                alt="{{ $articleAlt }}"
                                width="160"
                                height="100"
                                loading="lazy"
                                class="mt-4 aspect-[16/10] w-full shrink-0 rounded border border-line object-cover sm:mt-0 sm:w-40"
                            >
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($articles->hasPages())
                <div class="mt-6">{{ $articles->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                :reset-url="($categorySlug !== '' || $tagSlug !== '' || $keyword !== '') ? route('articles.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
