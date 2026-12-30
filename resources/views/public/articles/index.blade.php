<x-layouts.public title="Artikel">
    <x-public.page-header
        title="Artikel"
        description="Tulisan akademik, catatan rekayasa perangkat lunak, dan kajian ilmiah."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Artikel']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('articles.index') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="art-category" class="block text-xs font-semibold text-ink">Kategori</label>
                <select id="art-category" name="category" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $categoryOption)
                        <option value="{{ $categoryOption->slug }}" @selected($categorySlug === $categoryOption->slug)>
                            {{ $categoryOption->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="art-tag" class="block text-xs font-semibold text-ink">Tag</label>
                <select id="art-tag" name="tag" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua tag</option>
                    @foreach ($tags as $tagOption)
                        <option value="{{ $tagOption->slug }}" @selected($tagSlug === $tagOption->slug)>
                            {{ $tagOption->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="art-q" class="block text-xs font-semibold text-ink">Kata Kunci</label>
                <input
                    id="art-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="Judul atau topik artikel..."
                    class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    Cari &amp; Filter
                </button>
                @if ($categorySlug !== '' || $tagSlug !== '' || $keyword !== '')
                    <a href="{{ route('articles.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($articles->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($articles as $article)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                        @if (filled($article->featured_image_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image_path) }}"
                                alt="{{ $article->featured_image_alt ?: $article->title }}"
                                width="400"
                                height="225"
                                loading="lazy"
                                class="aspect-video w-full border-b border-line object-cover"
                            >
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                @if ($article->category)
                                    <span class="font-semibold text-brand-800">{{ $article->category->name }}</span>
                                    <span aria-hidden="true">/</span>
                                @endif
                                <time datetime="{{ $article->published_at?->toDateString() }}">
                                    {{ $article->published_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>

                            <h2 class="mt-2 font-display text-lg font-semibold leading-snug text-brand-950">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $article->title }}
                                </a>
                            </h2>

                            @if (filled($article->excerpt))
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                    {{ \Illuminate\Support\Str::limit($article->excerpt, 140) }}
                                </p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($articles->hasPages())
                <div class="mt-6">{{ $articles->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                title="Belum ada artikel yang sesuai"
                message="Tidak ada artikel yang cocok dengan filter atau belum ada tulisan yang diterbitkan."
                :reset-url="($categorySlug !== '' || $tagSlug !== '' || $keyword !== '') ? route('articles.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
