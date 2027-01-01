@php
    $projectTitle = $project->t('title');
    $projectSummary = $project->t('summary');
    $projectDescription = $project->t('description');
    $projectOgImage = filled($project->featured_image_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path)
        : null;
    $projectJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $projectTitle,
        'description' => $projectSummary,
        'applicationCategory' => $project->project_type->getLabel(),
        'operatingSystem' => ! empty($project->platforms) ? implode(', ', $project->platforms) : null,
        'softwareVersion' => $project->version,
        'url' => route('digital-works.show', $project->slug),
    ]);
@endphp

<x-layouts.public
    :title="$projectTitle"
    :description="$projectSummary"
    :canonical="route('digital-works.show', $project->slug)"
    :og-image="$projectOgImage"
    :structured-data="$projectJsonLd"
>
    <x-public.page-header
        :title="$projectTitle"
        :description="$projectSummary"
        :breadcrumbs="[
            ['label' => __('nav.home'), 'url' => route('home')],
            ['label' => __('nav.digital_works'), 'url' => route('digital-works.index')],
            ['label' => \Illuminate\Support\Str::limit($projectTitle, 50)],
        ]"
    >
        @if ($project->canShowOpenAppButton() || filled($project->demo_url) || filled($project->documentation_url) || $project->publicRepositoryUrl())
            <x-slot:actions>
                @if ($project->canShowOpenAppButton() && ($safeAppUrl = \App\Support\SafeUrl::httpUrl($project->app_url)))
                    <a href="{{ $safeAppUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
                        {{ __('common.open_application') }}
                    </a>
                @endif
                @if ($project->isOnlineDeployment() && ($safeDemoUrl = \App\Support\SafeUrl::httpUrl($project->demo_url)))
                    <a href="{{ $safeDemoUrl }}" target="_blank" rel="noopener noreferrer" class="btn-editorial-link">
                        {{ __('common.open_demo') }}
                    </a>
                @endif
                @if ($safeDocUrl = \App\Support\SafeUrl::httpUrl($project->documentation_url))
                    <a href="{{ $safeDocUrl }}" target="_blank" rel="noopener noreferrer" class="btn-editorial-link">
                        {{ __('common.documentation') }}
                    </a>
                @endif
                @if ($safeRepoUrl = \App\Support\SafeUrl::httpUrl($project->publicRepositoryUrl()))
                    <a href="{{ $safeRepoUrl }}" target="_blank" rel="noopener noreferrer" class="btn-editorial-link">
                        {{ __('common.repository') }}
                    </a>
                @endif
            </x-slot:actions>
        @endif
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14">
        <x-public.translation-fallback-notice :model="$project" />

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($project->featured_image_path))
                    <div class="overflow-hidden rounded-md border border-line bg-surface">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                            alt="{{ $projectTitle }}"
                            width="800"
                            height="450"
                            fetchpriority="high"
                            class="aspect-video w-full object-cover"
                        >
                    </div>
                @endif

                @if (filled($projectDescription))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">{{ __('pages.digital_works.about_project') }}</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($projectDescription) !!}
                        </div>
                    </section>
                @endif

                @if ($project->mediaItems->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.digital_works.gallery') }}</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($project->mediaItems as $media)
                                <figure class="overflow-hidden rounded-xl border border-line bg-surface">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        alt="{{ $media->t('alt_text') ?: $projectTitle }}"
                                        width="640"
                                        height="360"
                                        loading="lazy"
                                        class="aspect-video w-full object-cover"
                                    >
                                    @if (filled($media->t('caption')) || filled($media->t('title')))
                                        <figcaption class="p-3 text-xs text-muted">
                                            {{ $media->t('title') ?: $media->t('caption') }}
                                        </figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($project->members->isNotEmpty() || filled($project->t('team_description')))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">{{ __('pages.digital_works.team_members') }}</h2>
                        @if (filled($project->t('team_description')))
                            <p class="mt-2 text-sm leading-relaxed text-body">{{ $project->t('team_description') }}</p>
                        @endif
                        @if ($project->members->isNotEmpty())
                            <ul class="mt-3 divide-y divide-line rounded-xl border border-line bg-surface">
                                @foreach ($project->members as $member)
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
                        @endif
                    </section>
                @endif
            </div>

            <aside class="lg:col-span-4 space-y-6">
                <div class="rounded-md border border-line bg-surface-soft p-6">
                    <h2 class="font-display text-lg font-medium text-ink">{{ __('pages.digital_works.project_info') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.digital_works.project_type') }}</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $project->project_type->getLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.digital_works.deployment') }}</dt>
                            <dd class="mt-1"><x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">{{ $project->deployment_environment->getLabel() }}</x-public.status-badge></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.digital_works.access_mode') }}</dt>
                            <dd class="mt-1"><x-public.status-badge tone="neutral">{{ $project->access_mode->getLabel() }}</x-public.status-badge></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ __('pages.digital_works.development_status') }}</dt>
                            <dd class="font-medium text-ink">{{ $project->development_status->getLabel() }}</dd>
                        </div>
                        @if (filled($project->t('role')))
                            <div>
                                <dt class="text-xs text-muted">{{ __('common.role') }}</dt>
                                <dd class="font-medium text-ink">{{ $project->t('role') }}</dd>
                            </div>
                        @endif
                        @if ($project->release_year || filled($project->version))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.digital_works.release_year') }} / {{ __('pages.digital_works.version') }}</dt>
                                <dd class="font-medium text-ink">
                                    {{ collect([$project->release_year, filled($project->version) ? 'v'.$project->version : null])->filter()->implode(' | ') }}
                                </dd>
                            </div>
                        @endif
                        @if (! empty($project->platforms))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.digital_works.platforms') }}</dt>
                                <dd class="font-medium text-ink">{{ implode(', ', $project->platforms) }}</dd>
                            </div>
                        @endif
                        @if (! empty($project->technology_stack))
                            <div>
                                <dt class="text-xs text-muted">{{ __('pages.digital_works.tech_stack') }}</dt>
                                <dd class="font-medium text-ink">{{ implode(', ', $project->technology_stack) }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
