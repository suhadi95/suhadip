<x-layouts.public :title="$research->title" :description="$research->summary">
    <x-public.page-header
        :title="$research->title"
        :description="$research->summary"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Tridarma', 'url' => route('tridarma.index')],
            ['label' => 'Penelitian', 'url' => route('tridarma.research.index')],
            ['label' => \Illuminate\Support\Str::limit($research->title, 50)],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($research->description))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">Uraian Penelitian</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($research->description) !!}
                        </div>
                    </section>
                @endif

                @if (filled($research->outputs))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Luaran</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $research->outputs }}</p>
                    </section>
                @endif

                @if ($research->members->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Anggota Tim</h2>
                        <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                            @foreach ($research->members as $member)
                                <li class="flex flex-wrap items-center justify-between gap-2 p-4 text-sm">
                                    <div>
                                        <p class="font-semibold text-ink">{{ $member->name }}</p>
                                        @if (filled($member->affiliation))
                                            <p class="text-xs text-muted">{{ $member->affiliation }}</p>
                                        @endif
                                    </div>
                                    <span class="text-xs font-medium text-brand-800">{{ $member->role }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">Metadata Penelitian</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Peran</dt>
                            <dd class="font-medium text-ink">{{ $research->role }}</dd>
                        </div>
                        @if ($research->start_year)
                            <div>
                                <dt class="text-xs text-muted">Periode</dt>
                                <dd class="font-medium text-ink">
                                    {{ $research->start_year }}{{ $research->is_ongoing ? ' s.d. Sekarang' : ($research->end_year ? ' s.d. '.$research->end_year : '') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($research->research_type))
                            <div>
                                <dt class="text-xs text-muted">Jenis</dt>
                                <dd class="font-medium text-ink">{{ $research->research_type }}</dd>
                            </div>
                        @endif
                        @if (filled($research->scheme))
                            <div>
                                <dt class="text-xs text-muted">Skema</dt>
                                <dd class="font-medium text-ink">{{ $research->scheme }}</dd>
                            </div>
                        @endif
                        @if (filled($research->funding_source))
                            <div>
                                <dt class="text-xs text-muted">Sumber Dana</dt>
                                <dd class="font-medium text-ink">{{ $research->funding_source }}</dd>
                            </div>
                        @endif
                        @if (filled($research->partner))
                            <div>
                                <dt class="text-xs text-muted">Mitra</dt>
                                <dd class="font-medium text-ink">{{ $research->partner }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($safePublicUrl = \App\Support\SafeUrl::httpUrl($research->public_url))
                        <a
                            href="{{ $safePublicUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-5 inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800"
                        >
                            Buka Tautan Publik
                        </a>
                    @endif
                </div>

                @if ($research->fundingGrants->isNotEmpty())
                    <div class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-base font-semibold text-brand-950">Hibah Terkait</h2>
                        <ul class="mt-3 space-y-3 text-sm">
                            @foreach ($research->fundingGrants as $grant)
                                <li>
                                    <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="font-medium text-brand-800 hover:underline underline-offset-4">
                                        {{ $grant->title }}
                                    </a>
                                    <p class="text-xs text-muted">{{ $grant->grant_status->getLabel() }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts.public>
