<x-layouts.public :title="__('pages.digital_works.title')" :description="__('pages.digital_works.description')">
    <x-public.page-header
        :title="__('pages.digital_works.title')"
        :description="__('pages.digital_works.description')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.digital_works')]]"
    />

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('digital-works.index') }}" class="grid gap-4 rounded-md border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="dw-type" class="block text-xs font-semibold text-ink">{{ __('pages.digital_works.project_type') }}</label>
                <select id="dw-type" name="project_type" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('pages.tridarma.all_types') }}</option>
                    @foreach ($projectTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($projectType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="dw-deploy" class="block text-xs font-semibold text-ink">{{ __('pages.digital_works.deployment') }}</label>
                <select id="dw-deploy" name="deployment" class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink">
                    <option value="">{{ __('common.all') }}</option>
                    @foreach ($deploymentEnvironments as $envOption)
                        <option value="{{ $envOption->value }}" @selected($deployment === $envOption->value)>
                            {{ $envOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="dw-q" class="block text-xs font-semibold text-ink">{{ __('common.search') }}</label>
                <input
                    id="dw-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="{{ __('pages.digital_works.search_placeholder') }}"
                    class="mt-1.5 w-full min-h-[44px] rounded-md border border-line bg-canvas px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-md bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    {{ __('common.filter') }}
                </button>
                @if ($projectType !== '' || $deployment !== '' || $keyword !== '')
                    <a href="{{ route('digital-works.index') }}" class="inline-flex min-h-[44px] items-center rounded-md border border-line px-3 text-sm font-medium text-body hover:bg-brand-100">
                        {{ __('common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($projects->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    @php $projectTitle = $project->t('title'); @endphp
                    <article class="flex flex-col overflow-hidden rounded-lg border border-line bg-surface">
                        @if (filled($project->featured_image_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                                alt="{{ $projectTitle }}"
                                width="560"
                                height="350"
                                loading="lazy"
                                class="aspect-[16/10] w-full border-b border-line object-cover"
                            >
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            <p class="text-xs font-semibold text-brand-800">
                                {{ $project->project_type->getLabel() }}
                                @if ($project->release_year)
                                    &middot; {{ $project->release_year }}
                                @endif
                            </p>

                            <h2 class="mt-1 font-display text-xl font-medium text-ink">
                                <a href="{{ route('digital-works.show', $project->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $projectTitle }}
                                </a>
                            </h2>

                            <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                {{ \Illuminate\Support\Str::limit($project->t('summary'), 150) }}
                            </p>

                            @if (! empty($project->technology_stack))
                                <p class="mt-3 text-xs text-muted">
                                    {{ __('pages.digital_works.tech_stack') }}: {{ implode(', ', array_slice($project->technology_stack, 0, 5)) }}
                                </p>
                            @endif

                            <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-line pt-4">
                                <x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">
                                    {{ $project->deployment_environment->getLabel() }}
                                </x-public.status-badge>
                                <x-public.status-badge tone="info">
                                    {{ $project->access_mode->getLabel() }}
                                </x-public.status-badge>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                <a href="{{ route('digital-works.show', $project->slug) }}" class="text-sm font-semibold text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                                    {{ __('common.view_detail') }}
                                </a>
                                @if ($project->canShowOpenAppButton() && ($safeAppUrl = \App\Support\SafeUrl::httpUrl($project->app_url)))
                                    <a
                                        href="{{ $safeAppUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] items-center rounded-md bg-brand-700 px-3.5 text-xs font-semibold text-white hover:bg-brand-800"
                                    >
                                        {{ __('common.open_application') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($projects->hasPages())
                <div class="mt-6">{{ $projects->links() }}</div>
            @endif
        @else
            <x-public.empty-state
                :reset-url="($projectType !== '' || $deployment !== '' || $keyword !== '') ? route('digital-works.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
