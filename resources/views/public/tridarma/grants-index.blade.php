<x-layouts.public title="Hibah & Pendanaan">
    <x-public.page-header
        title="Hibah &amp; Pendanaan"
        description="Catatan pendanaan Tridarma yang memisahkan status pengajuan proposal dari hibah yang telah didanai."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Tridarma', 'url' => route('tridarma.index')], ['label' => 'Hibah']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('tridarma.grants.index') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="filter-grant-type" class="block text-xs font-semibold text-ink">Jenis Hibah</label>
                <select id="filter-grant-type" name="grant_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua jenis</option>
                    @foreach ($grantTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($grantType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-grant-status" class="block text-xs font-semibold text-ink">Status Hibah</label>
                <select id="filter-grant-status" name="grant_status" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua status</option>
                    @foreach ($grantStatuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($grantStatus === $statusOption->value)>
                            {{ $statusOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-year" class="block text-xs font-semibold text-ink">Tahun</label>
                <select id="filter-year" name="year" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua tahun</option>
                    @foreach ($availableYears as $availableYear)
                        <option value="{{ $availableYear }}" @selected($year === (int) $availableYear)>
                            {{ $availableYear }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-agency" class="block text-xs font-semibold text-ink">Pemberi Dana</label>
                <input
                    id="filter-agency"
                    type="text"
                    name="funding_agency"
                    value="{{ $agency }}"
                    placeholder="Cari lembaga..."
                    class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    Terapkan
                </button>
                @if ($grantType !== '' || $year !== null || $agency !== '' || $grantStatus !== '')
                    <a href="{{ route('tridarma.grants.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($grants->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($grants as $grant)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-public.status-badge :tone="$grant->isAwarded() ? 'success' : 'warning'">
                                {{ $grant->grant_status->getLabel() }}
                            </x-public.status-badge>
                            <x-public.status-badge tone="info">
                                {{ $grant->grant_type->getLabel() }}
                            </x-public.status-badge>
                            @if ($grant->award_year)
                                <span class="text-xs font-medium text-muted">{{ $grant->award_year }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">
                            <a href="{{ route('tridarma.grants.show', $grant->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                {{ $grant->title }}
                            </a>
                        </h2>

                        <p class="mt-1 text-sm text-body">
                            {{ collect([$grant->funding_agency, $grant->scheme, $grant->role])->filter()->implode(' | ') }}
                        </p>

                        @if ($grant->visibleAmount() !== null)
                            <p class="mt-1.5 text-sm font-semibold text-ink">
                                Nilai pendanaan: {{ $grant->visibleAmount() }}
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($grants->hasPages())
                <div class="mt-6">{{ $grants->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                title="Belum ada data hibah yang sesuai"
                message="Tidak ada catatan hibah yang cocok dengan kriteria atau belum ada yang dipublikasikan."
                :reset-url="($grantType !== '' || $year !== null || $agency !== '' || $grantStatus !== '') ? route('tridarma.grants.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
