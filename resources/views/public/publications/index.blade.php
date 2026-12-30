<x-layouts.public title="Publikasi Ilmiah">
    <x-public.page-header
        title="Publikasi Ilmiah"
        description="Daftar artikel jurnal, prosiding konferensi, buku, dan karya ilmiah terbit."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Publikasi']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('publications.index') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="pub-filter-type" class="block text-xs font-semibold text-ink">Jenis Publikasi</label>
                <select id="pub-filter-type" name="type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua jenis</option>
                    @foreach ($publicationTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($type === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pub-filter-year" class="block text-xs font-semibold text-ink">Tahun Terbit</label>
                <select id="pub-filter-year" name="year" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua tahun</option>
                    @foreach ($availableYears as $availableYear)
                        <option value="{{ $availableYear }}" @selected($year === (int) $availableYear)>
                            {{ $availableYear }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="pub-filter-q" class="block text-xs font-semibold text-ink">Kata Kunci</label>
                <input
                    id="pub-filter-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="Judul, jurnal, DOI, atau penulis..."
                    class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    Cari &amp; Filter
                </button>
                @if ($type !== '' || $year !== null || $keyword !== '')
                    <a href="{{ route('publications.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($publications->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($publications as $publication)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                            <span class="font-semibold text-brand-900">{{ $publication->publication_year }}</span>
                            <span aria-hidden="true">/</span>
                            <span>{{ $publication->publication_type->getLabel() }}</span>
                            @if ($publication->is_indexing_verified && filled($publication->indexing_label))
                                <x-public.status-badge tone="info">{{ $publication->indexing_label }}</x-public.status-badge>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold leading-snug text-brand-950">
                            <a href="{{ route('publications.show', $publication->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $publication->title }}
                            </a>
                        </h2>

                        @if ($publication->authors->isNotEmpty())
                            <p class="mt-1.5 text-sm text-body">{{ $publication->formattedAuthorList() }}</p>
                        @endif

                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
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
                                    class="font-semibold text-brand-800 underline underline-offset-4 hover:text-brand-950"
                                >
                                    Sumber Resmi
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
                title="Belum ada publikasi yang sesuai"
                message="Tidak ditemukan publikasi untuk filter ini atau belum ada publikasi yang diterbitkan."
                :reset-url="($type !== '' || $year !== null || $keyword !== '') ? route('publications.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
