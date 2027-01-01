<x-layouts.public :title="__('pages.tridarma.teaching')" :description="__('pages.tridarma.teaching_desc')">
    <x-public.page-header
        :title="__('pages.tridarma.teaching')"
        :description="__('pages.tridarma.teaching_desc')"
        :breadcrumbs="[['label' => __('nav.home'), 'url' => route('home')], ['label' => __('nav.tridarma'), 'url' => route('tridarma.index')], ['label' => __('pages.tridarma.teaching')]]"
    >
        <x-slot:actions>
            @include('public.tridarma._tabs')
        </x-slot:actions>
    </x-public.page-header>

    <div class="mx-auto max-w-[1200px] px-5 py-10 sm:px-7 lg:px-10 lg:py-14 space-y-12">
        <section>
            <h2 class="font-display text-2xl font-medium text-ink">{{ __('pages.tridarma.courses') }}</h2>
            @if ($courses->isNotEmpty())
                <div class="mt-4 divide-y divide-line border-t border-b border-line">
                    @foreach ($courses as $course)
                        <article class="py-4 sm:flex sm:items-baseline sm:justify-between sm:gap-6">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                    <span class="font-semibold text-ink">{{ $course->code ?: __('pages.tridarma.courses') }}</span>
                                    @if ($course->credits)
                                        <span>&middot; {{ $course->credits }} {{ __('pages.tridarma.credits') }}</span>
                                    @endif
                                    @if (filled($course->level))
                                        <span>&middot; {{ $course->level }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-1 font-display text-lg font-medium text-ink">{{ $course->t('name') }}</h3>
                                @if (filled($course->t('description')))
                                    <p class="mt-1 max-w-[65ch] text-sm leading-relaxed text-body">{{ $course->t('description') }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4">
                    <x-public.empty-state />
                </div>
            @endif
        </section>

        <section>
            <h2 class="font-display text-2xl font-bold text-brand-950">{{ __('pages.tridarma.teaching_history') }}</h2>
            @if ($activities->isNotEmpty())
                <div class="mt-4 divide-y divide-line rounded-xl border border-line bg-surface">
                    @foreach ($activities as $activity)
                        @php
                            $semesterLabel = match ($activity->semester) {
                                'ganjil' => __('cv.labels.semester_ganjil'),
                                'genap' => __('cv.labels.semester_genap'),
                                default => ucfirst((string) $activity->semester),
                            };
                        @endphp
                        <article class="p-5 sm:flex sm:items-center sm:justify-between sm:gap-6">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-brand-800">
                                    {{ $activity->academic_year }} | {{ $semesterLabel }}
                                </p>
                                <h3 class="mt-1 font-display text-base font-semibold text-brand-950">{{ $activity->course?->t('name') ?: $activity->t('course_title') }}</h3>
                                @if (filled($activity->t('program_study')) || filled($activity->t('institution')))
                                    <p class="mt-1 text-sm text-muted">
                                        {{ collect([$activity->t('program_study'), $activity->t('institution')])->filter()->implode(' | ') }}
                                    </p>
                                @endif
                            </div>
                            <p class="mt-2 text-sm font-medium text-ink sm:mt-0">{{ $activity->t('role') }}</p>
                        </article>
                    @endforeach
                </div>

                @if ($activities->hasPages())
                    <div class="mt-6">{{ $activities->links() }}</div>
                @endif
            @else
                <div class="mt-4">
                    <x-public.empty-state />
                </div>
            @endif
        </section>
    </div>
</x-layouts.public>
