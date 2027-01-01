<x-layouts.public :title="__('pages.tridarma.grants')" :description="__('pages.tridarma.grants_desc')">
    <x-public.page-header
        :title="__('pages.tridarma.grants')"
        :description="__('pages.tridarma.grants_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')], ['label' => __('pages.tridarma.grants')]]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('tridarma.grants.index') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="filter-grant-type" class="block text-xs font-semibold text-ink">{{ __('common.type') }}</label>
                <select id="filter-grant-type" name="grant_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_types') }}</option>
                    @foreach ($grantTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($grantType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-grant-status" class="block text-xs font-semibold text-ink">{{ __('common.status') }}</label>
                <select id="filter-grant-status" name="grant_status" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_statuses') }}</option>
                    @foreach ($grantStatuses as $statusOption)
                        <option value="{{ $statusOption->value }}" @selected($grantStatus === $statusOption->value)>
                            {{ $statusOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-year" class="block text-xs font-semibold text-ink">{{ __('common.year') }}</label>
                <select id="filter-year" name="year" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_years') }}</option>
                    @foreach ($availableYears as $availableYear)
                        <option value="{{ $availableYear }}" @selected($year === (int) $availableYear)>
                            {{ $availableYear }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-agency" class="block text-xs font-semibold text-ink">{{ __('pages.tridarma.funding_agency') }}</label>
                <input
                    id="filter-agency"
                    type="text"
                    name="funding_agency"
                    value="{{ $agency }}"
                    placeholder="{{ __('common.search_placeholder') }}"
                    class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($grantType !== '' || $year !== null || $agency !== '' || $grantStatus !== '')
                    <a href="{{ route('tridarma.grants.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($grants->isNotEmpty())
            <div class="divide-y divide-line border-t border-b border-line">
                @foreach ($grants as $grant)
                    <article class="py-6">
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
                                {{ $grant->t('title') }}
                            </a>
                        </h2>

                        <p class="mt-1 text-sm text-body">
                            {{ collect([$grant->t('funding_agency'), $grant->t('scheme'), $grant->t('role')])->filter()->implode(' | ') }}
                        </p>

                        @if ($grant->visibleAmount() !== null)
                            <p class="mt-1.5 text-sm font-semibold text-ink">
                                {{ __('pages.tridarma.grant_amount') }}: {{ $grant->visibleAmount() }}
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
                :reset-url="($grantType !== '' || $year !== null || $agency !== '' || $grantStatus !== '') ? route('tridarma.grants.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
