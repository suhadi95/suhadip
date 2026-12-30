<x-layouts.public title="Karya Digital">
    <x-public.page-header
        title="Karya Digital"
        description="Perangkat lunak, sistem informasi, tools, dan prototipe beserta status deployment dan mode akses."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Karya Digital']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14 space-y-8">
        <form method="GET" action="{{ route('digital-works.index') }}" class="grid gap-4 rounded-xl border border-line bg-surface p-5 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="dw-type" class="block text-xs font-semibold text-ink">Jenis Karya</label>
                <select id="dw-type" name="project_type" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua jenis</option>
                    @foreach ($projectTypes as $typeOption)
                        <option value="{{ $typeOption->value }}" @selected($projectType === $typeOption->value)>
                            {{ $typeOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="dw-deploy" class="block text-xs font-semibold text-ink">Lingkungan Deployment</label>
                <select id="dw-deploy" name="deployment" class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink">
                    <option value="">Semua lingkungan</option>
                    @foreach ($deploymentEnvironments as $envOption)
                        <option value="{{ $envOption->value }}" @selected($deployment === $envOption->value)>
                            {{ $envOption->getLabel() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="dw-q" class="block text-xs font-semibold text-ink">Kata Kunci</label>
                <input
                    id="dw-q"
                    type="search"
                    name="q"
                    value="{{ $keyword }}"
                    placeholder="Nama atau ringkasan karya..."
                    class="mt-1.5 w-full min-h-[44px] rounded-lg border border-line bg-surface px-3 text-sm text-ink"
                >
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-lg bg-brand-700 px-4 text-sm font-semibold text-white hover:bg-brand-800">
                    Cari &amp; Filter
                </button>
                @if ($projectType !== '' || $deployment !== '' || $keyword !== '')
                    <a href="{{ route('digital-works.index') }}" class="inline-flex min-h-[44px] items-center rounded-lg border border-line px-3 text-sm font-medium text-body hover:bg-surface-soft">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($projects->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-line bg-surface">
                        @if (filled($project->featured_image_path))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->featured_image_path) }}"
                                alt="Tangkapan layar {{ $project->title }}"
                                width="400"
                                height="240"
                                loading="lazy"
                                class="aspect-video w-full border-b border-line object-cover"
                            >
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <x-public.status-badge tone="info">{{ $project->project_type->getLabel() }}</x-public.status-badge>
                                <x-public.status-badge :tone="$project->isOnlineDeployment() ? 'success' : 'neutral'">
                                    {{ $project->deployment_environment->getLabel() }}
                                </x-public.status-badge>
                                <x-public.status-badge tone="neutral">{{ $project->access_mode->getLabel() }}</x-public.status-badge>
                            </div>

                            <h2 class="mt-3 font-display text-lg font-semibold text-brand-950">
                                <a href="{{ route('digital-works.show', $project->slug) }}" class="hover:text-brand-800 hover:underline underline-offset-4">
                                    {{ $project->title }}
                                </a>
                            </h2>

                            <p class="mt-2 flex-1 text-sm leading-relaxed text-body">
                                {{ \Illuminate\Support\Str::limit($project->summary, 140) }}
                            </p>

                            @if (! empty($project->technology_stack))
                                <p class="mt-3 text-xs text-muted">
                                    Teknologi: {{ implode(', ', array_slice($project->technology_stack, 0, 5)) }}
                                </p>
                            @endif

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3">
                                <a href="{{ route('digital-works.show', $project->slug) }}" class="text-sm font-semibold text-brand-800 hover:underline underline-offset-4">
                                    Detail karya
                                </a>
                                @if ($project->canShowOpenAppButton() && ($safeAppUrl = \App\Support\SafeUrl::httpUrl($project->app_url)))
                                    <a
                                        href="{{ $safeAppUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] items-center rounded-lg bg-brand-700 px-3.5 text-xs font-semibold text-white hover:bg-brand-800"
                                    >
                                        Buka Aplikasi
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
                title="Belum ada karya digital yang sesuai"
                message="Tidak ada karya digital yang cocok dengan filter atau belum ada karya yang diterbitkan."
                :reset-url="($projectType !== '' || $deployment !== '' || $keyword !== '') ? route('digital-works.index') : null"
            />
        @endif
    </div>
</x-layouts.public>
