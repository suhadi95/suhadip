<x-layouts.public :title="__('pages.professional.hki')" :description="__('pages.professional.hki_desc')">
    <x-public.page-header
        :title="__('pages.professional.hki')"
        :description="__('pages.professional.hki_desc')"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.professional'), 'url' => route('professional.index')],
            ['label' => __('pages.professional.hki')],
        ]"
    >
        <x-slot:actions>
            @include('public.professional._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('professional.hki') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-3">
            <div>
                <label for="hki-type" class="block text-xs font-semibold text-ink">{{ __('common.type') }}</label>
                <select id="hki-type" name="ip_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_types') }}</option>
                    @foreach ($ipTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($ipType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="hki-status" class="block text-xs font-semibold text-ink">{{ __('common.status') }}</label>
                <select id="hki-status" name="legal_status" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_statuses') }}</option>
                    @foreach ($legalStatuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($legalStatus === $statusOption->value)>
                            {{ $statusOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($ipType !== '' || $legalStatus !== '')
                    <a href="{{ route('professional.hki') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($intellectualProperties->isNotEmpty())
            <div class="divide-y divide-line border-t border-b border-line">
                @foreach ($intellectualProperties as $ip)
                    <article class="py-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-public.status-badge tone="info">{{ $ip->ip_type->getLabel() }}</x-public.status-badge>
                            <x-public.status-badge :tone="in_array($ip->legal_status->value, ['granted', 'registered'], true) ? 'success' : 'warning'">
                                {{ $ip->legal_status->getLabel() }}
                            </x-public.status-badge>
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $ip->t('title') }}</h2>

                        <p class="mt-1.5 text-sm text-body">
                            {{ __('pages.professional.creator') }}: {{ $ip->creator }}
                            @if (filled($ip->rights_holder))
                                | {{ __('pages.professional.rights_holder') }}: {{ $ip->rights_holder }}
                            @endif
                        </p>

                        <p class="mt-1 text-xs text-muted">
                            {{ collect([
                                filled($ip->certificate_number) ? __('pages.professional.certificate_no').': '.$ip->certificate_number : null,
                                filled($ip->application_number) ? __('pages.professional.application_no').': '.$ip->application_number : null,
                                $ip->grant_date ? $ip->grant_date->translatedFormat('d M Y') : ($ip->application_date ? $ip->application_date->translatedFormat('d M Y') : null),
                            ])->filter()->implode(' | ') }}
                        </p>

                        @if (filled($ip->t('contribution')))
                            <p class="mt-2 text-sm text-muted">{{ $ip->t('contribution') }}</p>
                        @endif

                        @if ($safeOfficialUrl = \App\Support\SafeUrl::httpUrl($ip->official_url))
                            <a href="{{ $safeOfficialUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline underline-offset-4">
                                {{ __('common.official_source') }}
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
                :reset-url="($ipType !== '' || $legalStatus !== '') ? route('professional.hki') : null"
            />
        @endif
    </div>
</x-layouts.public>
