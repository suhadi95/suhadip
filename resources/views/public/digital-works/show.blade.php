@php
    $projectOgImage = filled($project->featured_image_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path)
        : null;
    $projectJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $project->title,
        'description' => $project->summary,
        'applicationCategory' => $project->project_type->getLabel(),
        'operatingSystem' => ! empty($project->platforms) ? implode(', ', $project->platforms) : null,
        'softwareVersion' => $project->version,
        'url' => route('digital-works.show', $project->slug),
    ]);
@endphp

<x-layouts.public
    :title="$project->title"
    :description="$project->summary"
    :canonical="route('digital-works.show', $project->slug)"
    :og-image="$projectOgImage"
    :structured-data="$projectJsonLd"
>
    <x-public.page-header
        :title="$project->title"
        :description="$project->summary"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Karya Digital', 'url' => route('digital-works.index')],
            ['label' => \Illuminate\Support\Str::limit($project->title, 50)],
        ]"
    >
        @if ($project->canShowOpenAppButton() || filled($project->demo_url) || filled($project->documentation_url) || $project->publicRepositoryUrl())
            <x-slot:actions>
                @if ($project->canShowOpenAppButton() && ($safeAppUrl = \App\Support\SafeUrl::httpUrl($project->app_url)))
                    <a href="{{ $safeAppUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-800">
                        Buka Aplikasi
                    </a>
                @endif
                @if ($project->isOnlineDeployment() && ($safeDemoUrl = \App\Support\SafeUrl::httpUrl($project->demo_url)))
                    <a href="{{ $safeDemoUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-semibold text-brand-950 hover:bg-surface-soft">
                        Lihat Demo
                    </a>
                @endif
                @if ($safeDocUrl = \App\Support\SafeUrl::httpUrl($project->documentation_url))
                    <a href="{{ $safeDocUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">
                        Dokumentasi
                    </a>
                @endif
                @if ($safeRepoUrl = \App\Support\SafeUrl::httpUrl($project->publicRepositoryUrl()))
                    <a href="{{ $safeRepoUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-brand-950 hover:bg-surface-soft">
                        Repository Publik
                    </a>
                @endif
            </x-slot:actions>
        @endif
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-8 lg:col-span-8">
                @if (filled($project->featured_image_path))
                    <div class="overflow-hidden rounded-xl border border-line bg-surface">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                            alt="Tangkapan layar utama {{ $project->title }}"
                            width="800"
                            height="450"
                            fetchpriority="high"
                            class="aspect-video w-full object-cover"
                        >
                    </div>
                @endif

                @if (filled($project->description))
                    <section>
                        <h2 class="font-display text-2xl font-bold text-brand-950">Deskripsi &amp; Fitur</h2>
                        <div class="editorial-prose mt-4">
                            {!! \App\Support\HtmlSanitizer::clean($project->description) !!}
                        </div>
                    </section>
                @endif

                @if ($project->mediaItems->isNotEmpty())
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Galeri Screenshot</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($project->mediaItems as $media)
                                <figure class="overflow-hidden rounded-xl border border-line bg-surface">
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path) }}"
                                        alt="{{ $media->alt_text ?: $project->title }}"
                                        width="640"
                                        height="360"
                                        loading="lazy"
                                        class="aspect-video w-full object-cover"
                                    >
                                    @if (filled($media->caption) || filled($media->title))
                                        <figcaption class="p-3 text-xs text-muted">
                                            {{ $media->title ?: $media->caption }}
                                        </figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if ($project->members->isNotEmpty() || filled($project->team_description))
                    <section>
                        <h2 class="font-display text-xl font-bold text-brand-950">Tim &amp; Kolaborasi</h2>
                        @if (filled($project->team_description))
                            <p class="mt-2 text-sm leading-relaxed text-body">{{ $project->team_description }}</p>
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
                <div class="rounded-xl border border-line bg-surface p-6">
                    <h2 class="font-display text-base font-semibold text-brand-950">Status &amp; Spesifikasi</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Visibilitas Portofolio</dt>
                            <dd class="mt-1"><x-public.status-badge tone="info">{{ $project->portfolio_visibility->getLabel() }}</x-public.status-badge></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Lingkungan Deployment</dt>
                            <dd class="mt-1"><x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">{{ $project->deployment_environment->getLabel() }}</x-public.status-badge></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Mode Akses</dt>
                            <dd class="mt-1"><x-public.status-badge tone="neutral">{{ $project->access_mode->getLabel() }}</x-public.status-badge></dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Status Pengembangan</dt>
                            <dd class="font-medium text-ink">{{ $project->development_status->getLabel() }}</dd>
                        </div>
                        @if (filled($project->role))
                            <div>
                                <dt class="text-xs text-muted">Peran</dt>
                                <dd class="font-medium text-ink">{{ $project->role }}</dd>
                            </div>
                        @endif
                        @if ($project->release_year || filled($project->version))
                            <div>
                                <dt class="text-xs text-muted">Rilis / Versi</dt>
                                <dd class="font-medium text-ink">
                                    {{ collect([$project->release_year, filled($project->version) ? 'v'.$project->version : null])->filter()->implode(' | ') }}
                                </dd>
                            </div>
                        @endif
                        @if (! empty($project->platforms))
                            <div>
                                <dt class="text-xs text-muted">Platform</dt>
                                <dd class="font-medium text-ink">{{ implode(', ', $project->platforms) }}</dd>
                            </div>
                        @endif
                        @if (! empty($project->technology_stack))
                            <div>
                                <dt class="text-xs text-muted">Tech Stack</dt>
                                <dd class="font-medium text-ink">{{ implode(', ', $project->technology_stack) }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.public>
