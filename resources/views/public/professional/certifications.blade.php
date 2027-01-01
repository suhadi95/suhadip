<x-layouts.public :title="__('pages.professional.certifications')" :description="__('pages.professional.certifications_desc')">
    <x-public.page-header
        :title="__('pages.professional.certifications')"
        :description="__('pages.professional.certifications_desc')"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.professional'), 'url' => route('professional.index')],
            ['label' => __('pages.professional.certifications')],
        ]"
    >
        <x-slot:actions>
            @include('public.professional._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('professional.certifications') }}" class="flex flex-wrap items-end gap-4 rounded-xl border border-line bg-surface p-5">
            <div class="min-w-[220px] flex-1">
                <label for="cert-record-type" class="block text-xs font-semibold text-ink">{{ __('common.type') }}</label>
                <select id="cert-record-type" name="record_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_types') }}</option>
                    @foreach ($recordTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($recordType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-5 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($recordType !== '')
                    <a href="{{ route('professional.certifications') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-4 text-sm font-medium text-body hover:bg-surface-soft">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($certifications->isNotEmpty())
            <div class="divide-y divide-line rounded-xl border border-line bg-surface">
                @foreach ($certifications as $cert)
                    <article class="p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <x-public.status-badge tone="info">{{ $cert->record_type->getLabel() }}</x-public.status-badge>
                            @if ($cert->issue_date)
                                <span class="text-xs text-muted">
                                    {{ __('cv.labels.issued') }} {{ $cert->issue_date->translatedFormat('d M Y') }}
                                    @if (! $cert->does_not_expire && $cert->expiry_date)
                                        | {{ __('cv.labels.expires') }} {{ $cert->expiry_date->translatedFormat('d M Y') }}
                                    @endif
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-2 font-display text-xl font-semibold text-brand-950">{{ $cert->t('title') }}</h2>
                        <p class="mt-1 text-sm font-medium text-ink">{{ $cert->t('issuer') }}</p>

                        @if (filled($cert->credential_number))
                            <p class="mt-1 text-xs text-muted">{{ __('pages.professional.credential_no') }}: {{ $cert->credential_number }}</p>
                        @endif
                        @if (filled($cert->t('description')))
                            <p class="mt-2 text-sm text-body">{{ $cert->t('description') }}</p>
                        @endif
                        @if ($safeCredentialUrl = \App\Support\SafeUrl::httpUrl($cert->credential_url))
                            <a href="{{ $safeCredentialUrl }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-brand-800 underline underline-offset-4">
                                {{ __('common.official_source') }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($certifications->hasPages())
                <div class="mt-6">{{ $certifications->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                :reset-url="$recordType !== '' ? route('professional.certifications') : null"
            />
        @endif
    </div>
</x-layouts.public>
