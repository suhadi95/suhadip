<x-layouts.public :title="$grant->title">
    <x-public.page-header
        :title="$grant->title"
        :description="$grant->funding_agency . ($grant->scheme ? ' | ' . $grant->scheme : '')"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Tridarma', 'url' => route('tridarma.index')],
            ['label' => 'Hibah', 'url' => route('tridarma.grants.index')],
            ['label' => \Illuminate\Support\Str::limit($grant->title, 50)],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <div class="flex flex-wrap items-center gap-2">
                    <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                        {{ $grant->grant_status->getLabel() }}
                    </x-public.status-badge>
                    <x-public.status-badge tone="info">
                        {{ $grant->grant_type->getLabel() }}
                    </x-public.status-badge>
                </div>

                @if (filled($grant->outputs))
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-xl font-bold text-brand-950">Luaran</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-body">{{ $grant->outputs }}</p>
                    </section>
                @endif

                @if ($grant->research)
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-lg font-semibold text-brand-950">Penelitian Terkait</h2>
                        <a href="{{ route('tridarma.research.show', $grant->research->slug) }}" class="mt-2 inline-block text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $grant->research->title }}
                        </a>
                    </section>
                @endif

                @if ($grant->communityService)
                    <section class="rounded-xl border border-line bg-surface p-6">
                        <h2 class="font-display text-lg font-semibold text-brand-950">Pengabdian Terkait</h2>
                        <a href="{{ route('tridarma.service.show', $grant->communityService->slug) }}" class="mt-2 inline-block text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                            {{ $grant->communityService->title }}
                        </a>
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">Metadata Hibah</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Pemberi Dana</dt>
                            <dd class="font-medium text-ink">{{ $grant->funding_agency }}</dd>
                        </div>
                        @if (filled($grant->scheme))
                            <div>
                                <dt class="text-xs text-muted">Skema</dt>
                                <dd class="font-medium text-ink">{{ $grant->scheme }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs text-muted">Peran</dt>
                            <dd class="font-medium text-ink">{{ $grant->role }}</dd>
                        </div>
                        @if ($grant->award_year)
                            <div>
                                <dt class="text-xs text-muted">Tahun</dt>
                                <dd class="font-medium text-ink">{{ $grant->award_year }}</dd>
                            </div>
                        @endif
                        @if ($grant->proposal_submitted_at)
                            <div>
                                <dt class="text-xs text-muted">Tanggal Pengajuan Proposal</dt>
                                <dd class="font-medium text-ink">{{ $grant->proposal_submitted_at->translatedFormat('d M Y') }}</dd>
                            </div>
                        @endif
                        @if ($grant->isAwarded() && $grant->awarded_at)
                            <div>
                                <dt class="text-xs text-muted">Tanggal Penetapan</dt>
                                <dd class="font-medium text-ink">{{ $grant->awarded_at->translatedFormat('d M Y') }}</dd>
                            </div>
                        @endif
                        @if ($grant->visibleAmount() !== null)
                            <div>
                                <dt class="text-xs text-muted">Nilai Pendanaan</dt>
                                <dd class="font-semibold text-ink">{{ $grant->visibleAmount() }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
