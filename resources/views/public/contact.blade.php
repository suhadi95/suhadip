@php
    $publicEmail = $settings?->public_contact_email ?: $profile?->public_email;
@endphp

<x-layouts.public title="Kontak">
    <x-public.page-header
        title="Kontak &amp; Kanal Profesional"
        description="Kanal komunikasi dan tautan profil akademik resmi yang disediakan oleh pemilik portofolio."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('home')], ['label' => 'Kontak']]"
    />

    <div class="mx-auto max-w-[1200px] px-4.5 py-10 sm:px-6 lg:px-10 lg:py-14">
        <div class="grid gap-8 lg:grid-cols-12">
            <section class="rounded-xl border border-line bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-display text-xl font-bold text-brand-950">Korespondensi Resmi</h2>

                @if (filled($settings?->public_contact_note))
                    <p class="mt-3 text-sm leading-relaxed text-body">
                        {{ $settings->public_contact_note }}
                    </p>
                @endif

                <dl class="mt-6 space-y-4 text-sm">
                    @if (filled($publicEmail))
                        <div>
                            <dt class="text-xs text-muted">Email Publik</dt>
                            <dd class="mt-1 font-medium text-ink">
                                <a href="mailto:{{ $publicEmail }}" class="text-brand-800 underline underline-offset-4 hover:text-brand-950">
                                    {{ $publicEmail }}
                                </a>
                            </dd>
                        </div>
                    @endif

                    @if (filled($profile?->affiliation))
                        <div>
                            <dt class="text-xs text-muted">Afiliasi</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $profile->affiliation }}</dd>
                        </div>
                    @endif

                    @if (filled($profile?->office_location))
                        <div>
                            <dt class="text-xs text-muted">Lokasi Kantor / Ruang Kerja</dt>
                            <dd class="mt-1 font-medium text-ink">{{ $profile->office_location }}</dd>
                        </div>
                    @endif
                </dl>

                @if (! filled($publicEmail) && ! filled($profile?->office_location) && ! filled($settings?->public_contact_note))
                    <p class="mt-4 text-sm text-muted">
                        Informasi korespondensi publik belum ditambahkan oleh pengelola.
                    </p>
                @endif
            </section>

            <section class="rounded-xl border border-line bg-surface p-6 sm:p-8 lg:col-span-6">
                <h2 class="font-display text-xl font-bold text-brand-950">Profil Akademik &amp; Tautan Terverifikasi</h2>

                @if ($contactLinks->isNotEmpty())
                    <ul class="mt-5 divide-y divide-line">
                        @foreach ($contactLinks as $link)
                            @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                                <li class="flex items-center justify-between gap-4 py-3.5">
                                    <div class="min-w-0">
                                        <p class="font-medium text-ink">{{ $link->label }}</p>
                                        <p class="text-xs uppercase tracking-wide text-muted">{{ $link->platform }}</p>
                                    </div>
                                    <a
                                        href="{{ $safeUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] shrink-0 items-center rounded-lg border border-line px-3.5 text-xs font-semibold text-brand-800 hover:bg-surface-soft"
                                    >
                                        Kunjungi
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="mt-4 text-sm text-muted">
                        Belum ada tautan profil akademik eksternal yang ditampilkan.
                    </p>
                @endif
            </section>
        </div>
    </div>
</x-layouts.public>
