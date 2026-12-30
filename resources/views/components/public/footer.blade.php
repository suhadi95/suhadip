@php
    $profile = $siteContext->primaryProfile();
    $settings = $siteContext->settings();
    $footerLinks = $siteContext->footerLinks();
    $publicEmail = $settings?->public_contact_email ?: $profile?->public_email;
    $summary = $settings?->footer_text ?: $profile?->short_bio;
    $ownerName = $profile?->display_name ?: $siteContext->siteName();
@endphp

<footer class="mt-16 border-t border-brand-900 bg-brand-950 text-white">
    <div class="mx-auto max-w-[1200px] px-4.5 py-12 sm:px-6 lg:px-10 lg:py-16">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <p class="font-display text-lg font-bold text-white">{{ $ownerName }}</p>
                @if (filled($profile?->headline))
                    <p class="mt-1 text-sm text-brand-100">{{ $profile->headline }}</p>
                @endif
                @if (filled($summary))
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-brand-100/90">
                        {{ $summary }}
                    </p>
                @endif
                @if (filled($publicEmail))
                    <p class="mt-4 text-sm text-brand-100">
                        Email:
                        <a href="mailto:{{ $publicEmail }}" class="underline underline-offset-4 hover:text-white">
                            {{ $publicEmail }}
                        </a>
                    </p>
                @endif
            </div>

            <div class="md:col-span-4">
                <p class="text-xs font-semibold tracking-wider uppercase text-accent-500">Navigasi</p>
                <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="inline-block py-1 text-brand-100 hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('profile.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Profil</a></li>
                    <li><a href="{{ route('tridarma.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Tridarma</a></li>
                    <li><a href="{{ route('publications.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Publikasi</a></li>
                    <li><a href="{{ route('professional.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Portofolio Profesional</a></li>
                    <li><a href="{{ route('digital-works.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Karya Digital</a></li>
                    <li><a href="{{ route('articles.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Artikel</a></li>
                    <li><a href="{{ route('contact.index') }}" class="inline-block py-1 text-brand-100 hover:text-white">Kontak</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <p class="text-xs font-semibold tracking-wider uppercase text-accent-500">Profil & Kanal</p>
                @if ($footerLinks->isNotEmpty())
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($footerLinks as $link)
                            @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                                <li>
                                    <a
                                        href="{{ $safeUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 py-1 text-brand-100 hover:text-white"
                                    >
                                        <span>{{ $link->label }}</span>
                                        <span class="sr-only">(buka di tab baru)</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-brand-100/80">
                        <a href="{{ route('contact.index') }}" class="underline underline-offset-4 hover:text-white">
                            Lihat informasi kontak
                        </a>
                    </p>
                @endif
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-brand-800 pt-6 text-xs text-brand-100/85 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $ownerName }}.</p>
            @if ($siteContext->hasPublicCv())
                <p>
                    <a href="{{ route('cv.download') }}" class="underline underline-offset-4 hover:text-white">
                        Unduh CV Publik (PDF)
                    </a>
                </p>
            @endif
        </div>
    </div>
</footer>
