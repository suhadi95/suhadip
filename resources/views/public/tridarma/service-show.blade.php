<x-layouts.public :title="$service->title" :description="$service->summary">
    <x-public.page-header
        :title="$service->title"
        :description="$service->summary"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Tridarma', 'url' => route('tridarma.index')],
            ['label' => 'Pengabdian', 'url' => route('tridarma.service.index')],
            ['label' => \Illuminate\Support\Str::limit($service->title, 50)],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($service->description))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">Uraian Kegiatan</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($service->description) !!}
                        </div>
                    </section>
                @endif

                @if (filled($service->outputs))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Luaran</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $service->outputs }}</p>
                    </section>
                @endif

                @if ($service->members->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Anggota Tim</h2>
                        <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                            @foreach ($service->members as $member)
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
                    <h2 class="font-display text-base font-semibold text-brand-950">Metadata Pengabdian</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Peran</dt>
                            <dd class="font-medium text-ink">{{ $service->role }}</dd>
                        </div>
                        @if ($service->start_year)
                            <div>
                                <dt class="text-xs text-muted">Periode</dt>
                                <dd class="font-medium text-ink">
                                    {{ $service->start_year }}{{ $service->is_ongoing ? ' s.d. Sekarang' : ($service->end_year ? ' s.d. '.$service->end_year : '') }}
                                </dd>
                            </div>
                        @endif
                        @if (filled($service->partner))
                            <div>
                                <dt class="text-xs text-muted">Mitra</dt>
                                <dd class="font-medium text-ink">{{ $service->partner }}</dd>
                            </div>
                        @endif
                        @if (filled($service->location))
                            <div>
                                <dt class="text-xs text-muted">Lokasi</dt>
                                <dd class="font-medium text-ink">{{ $service->location }}</dd>
                            </div>
                        @endif
                        @if (filled($service->funding_source))
                            <div>
                                <dt class="text-xs text-muted">Sumber Dana</dt>
                                <dd class="font-medium text-ink">{{ $service->funding_source }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
