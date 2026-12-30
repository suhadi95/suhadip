<x-layouts.public title="Portofolio Profesional">
    <x-public.page-header
        title="Portofolio Profesional"
        description="Pengalaman editorial jurnal, hak kekayaan intelektual (HKI), sertifikasi dan pelatihan, serta penghargaan."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Portofolio Profesional']]"
    >
        <x-slot:actions>
            <a href="{{ route('professional.editorial') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Editor &amp; Reviewer</a>
            <a href="{{ route('professional.hki') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">HKI</a>
            <a href="{{ route('professional.certifications') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Sertifikasi &amp; Pelatihan</a>
            <a href="{{ route('professional.awards') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">Penghargaan</a>
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-12">
        <section>
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-brand-950">Editor &amp; Reviewer</h2>
                <a href="{{ route('professional.editorial') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
            </div>
            @if ($editorialExperiences->isNotEmpty())
                <div class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($editorialExperiences as $ed)
                        <article class="p-5 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-display text-base font-semibold text-brand-950">{{ $ed->journal_name }}</h3>
                                <p class="text-sm text-muted">{{ $ed->publisher ?: 'Penerbit jurnal' }}</p>
                            </div>
                            <x-public.status-badge tone="info">{{ $ed->role->getLabel() }}</x-public.status-badge>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4"><x-public.empty-state title="Belum ada pengalaman editorial yang dipublikasikan" /></div>
            @endif
        </section>

        <section>
            <div class="flex items-center justify-between">
                <h2 class="font-display text-2xl font-bold text-brand-950">Hak Kekayaan Intelektual (HKI)</h2>
                <a href="{{ route('professional.hki') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
            </div>
            @if ($intellectualProperties->isNotEmpty())
                <div class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($intellectualProperties as $ip)
                        <article class="p-5 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="font-display text-base font-semibold text-brand-950">{{ $ip->title }}</h3>
                                <p class="text-sm text-muted">{{ $ip->ip_type->getLabel() }} | {{ $ip->creator }}</p>
                            </div>
                            <x-public.status-badge tone="success">{{ $ip->legal_status->getLabel() }}</x-public.status-badge>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4"><x-public.empty-state title="Belum ada data HKI yang dipublikasikan" /></div>
            @endif
        </section>

        <div class="grid gap-8 lg:grid-cols-2">
            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Sertifikasi &amp; Pelatihan</h2>
                    <a href="{{ route('professional.certifications') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
                </div>
                @if ($certifications->isNotEmpty())
                    <ul class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                        @foreach ($certifications as $cert)
                            <li class="p-4">
                                <x-public.status-badge tone="neutral">{{ $cert->record_type->getLabel() }}</x-public.status-badge>
                                <p class="mt-1.5 font-display text-base font-semibold text-brand-950">{{ $cert->title }}</p>
                                <p class="text-xs text-muted">{{ $cert->issuer }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4"><x-public.empty-state title="Belum ada sertifikasi yang dipublikasikan" /></div>
                @endif
            </section>

            <section>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-brand-950">Penghargaan</h2>
                    <a href="{{ route('professional.awards') }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">Lihat semua</a>
                </div>
                @if ($awards->isNotEmpty())
                    <ul class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                        @foreach ($awards as $award)
                            <li class="p-4">
                                <p class="font-display text-base font-semibold text-brand-950">{{ $award->title }}</p>
                                <p class="text-xs text-muted">{{ $award->awarding_body }} {{ $award->award_year ? "({$award->award_year})" : '' }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4"><x-public.empty-state title="Belum ada penghargaan yang dipublikasikan" /></div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.public>
