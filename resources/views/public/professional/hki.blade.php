<x-layouts.public title="Hak Kekayaan Intelektual (HKI)">
    <x-public.page-header
        title="Hak Kekayaan Intelektual (HKI)"
        description="Daftar kekayaan intelektual sesuai jenis dan status hukum resmi."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Portofolio Profesional', 'url' => route('professional.index')],
            ['label' => 'HKI'],
        ]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('professional.hki') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-3">
            <div>
                <label for="hki-type" class="block text-xs font-semibold text-ink">Jenis HKI</label>
                <select id="hki-type" name="ip_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua jenis</option>
                    @foreach ($ipTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($ipType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="hki-status" class="block text-xs font-semibold text-ink">Status Hukum</label>
                <select id="hki-status" name="legal_status" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua status</option>
                    @foreach ($legalStatuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($legalStatus === $statusOption->value)>
                            {{ $statusOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    Filter
                </button>
                @if ($ipType !== '' || $legalStatus !== '')
                    <a href="{{ route('professional.hki') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($intellectualProperties->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($intellectualProperties as $ip)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-public.status-badge tone="info">{{ $ip->ip_type->getLabel() }}</x-public.status-badge>
                            <x-public.status-badge :tone="in_array($ip->legal_status->value, ['granted', 'registered'], true) ? 'success' : 'warning'">
                                {{ $ip->legal_status->getLabel() }}
                            </x-public.status-badge>
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $ip->title }}</h2>

                        <p class="mt-1.5 text-sm text-body">
                            Pencipta: {{ $ip->creator }}
                            @if (filled($ip->rights_holder))
                                | Pemegang hak: {{ $ip->rights_holder }}
                            @endif
                        </p>

                        <p class="mt-1 text-xs text-muted">
                            {{ collect([
                                filled($ip->certificate_number) ? 'No. Sertifikat: '.$ip->certificate_number : null,
                                filled($ip->application_number) ? 'No. Permohonan: '.$ip->application_number : null,
                                $ip->grant_date ? 'Tanggal: '.$ip->grant_date->translatedFormat('d M Y') : ($ip->application_date ? 'Diajukan: '.$ip->application_date->translatedFormat('d M Y') : null),
                            ])->filter()->implode(' | ') }}
                        </p>

                        @if (filled($ip->contribution))
                            <p class="mt-2 text-sm text-muted">{{ $ip->contribution }}</p>
                        @endif

                        @if ($safeOfficialUrl = \App\Support\SafeUrl::httpUrl($ip->official_url))
                            <a href="{{ $safeOfficialUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline underline-offset-4">
                                Verifikasi Resmi
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($intellectualProperties->hasPages())
                <div class="mt-6">{{ $intellectualProperties->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                title="Belum ada data HKI yang sesuai"
                :reset-url="($ipType !== '' || $legalStatus !== '') ? route('professional.hki') : null"
            />
        @endif
    </div>
</x-layouts.public>
