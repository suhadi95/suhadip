<x-layouts.public :title="__('pages.publications.title')" :description="__('pages.publications.description')">
    <x-public.page-header
        :title="__('pages.publications.title')"
        :description="__('pages.publications.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.publications')]]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('publications.index') }}" class="grid gap-4 rounded-md border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="pub-filter-type" class="block text-xs font-semibold text-ink">{{ __('pages.publications.publication_type') }}</label>
                <select id="pub-filter-type" name="type" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_types') }}</option>
                    @foreach ($publicationTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($type === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pub-filter-year" class="block text-xs font-semibold text-ink">{{ __('pages.publications.publication_year') }}</label>
                <select id="pub-filter-year" name="year" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_years') }}</option>
                    @foreach ($availableYears as $availableYear)
                        <option value="{{ $availableYear }}" @selected($year === (int) $availableYear)>
                            {{ $availableYear }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pub-filter-q" class="block text-xs font-semibold text-ink">{{ __('common.search') }}</label>
                <input
                    id="pub-filter-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="{{ __('pages.publications.search_placeholder') }}"
                    class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($type !== '' || $year !== null || $keyword !== '')
                    <a href="{{ route('publications.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($publications->isNotEmpty())
            <div class="divide-y divide-line border-t border-b border-line">
                @foreach ($publications as $publication)
                    @php
                        $translatedTitle = app()->getLocale() !== 'id' ? $publication->t('translated_title') : null;
                    @endphp
                    <article class="py-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            <span class="font-semibold text-ink">{{ $publication->publication_year }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ $publication->publication_type->getLabel() }}</span>
                            @if ($publication->is_indexing_verified && filled($publication->indexing_label))
                                <x-public.status-badge tone="info">{{ $publication->indexing_label }}</x-public.status-badge>
                            @endif
                        </div>

                        <h2 class="mt-1.5 font-display text-xl font-medium leading-snug text-ink sm:text-[22px]">
                            <a href="{{ route('publications.show', $publication->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $publication->title }}
                            </a>
                        </h2>

                        @if (filled($translatedTitle) && $translatedTitle !== $publication->title)
                            <p class="mt-1 text-sm italic text-muted">
                                {{ __('pages.publications.translated_title_label') }}: {{ $translatedTitle }}
                            </p>
                        @endif

                        @if ($publication->authors->isNotEmpty())
                            <p class="mt-1.5 text-sm text-body">{{ $publication->formattedAuthorList() }}</p>
                        @endif

                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 break-words text-sm text-muted">
                            @if (filled($publication->journal_or_publisher))
                                <span>{{ $publication->journal_or_publisher }}</span>
                            @endif
                            @if (filled($publication->doi))
                                <span>DOI: {{ $publication->doi }}</span>
                            @endif
                            @if ($safeOfficialUrl = \App\Support\SafeUrl::httpUrl($publication->official_url))
                                <a
                                    href="{{ $safeOfficialUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800"
                                >
                                    {{ __('common.official_source') }}
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($publications->hasPages())
                <div class="mt-6">{{ $publications->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                :reset-url="($type !== '' || $year !== null || $keyword !== '') ? route('publications.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
