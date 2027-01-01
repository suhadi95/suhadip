@php
    $profile = $siteContext->primaryProfile();
    $settings = $siteContext->settings();
    $footerLinks = $siteContext->footerLinks();
    $socialMediaAccounts = $siteContext->socialMediaAccounts();
    $publicEmail = $settings?->public_contact_email ?: $profile?->public_email;
    $summary = $settings?->t('footer_text') ?: $profile?->t('short_bio');
    $ownerName = $profile?->display_name ?: $siteContext->siteName();
@endphp

<footer class="mt-16 border-t border-line bg-surface-soft text-body">
    <div class="mx-auto max-w-[1200px] px-5 py-12 sm:px-7 lg:px-10 lg:py-14">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <p class="font-display text-lg font-semibold text-ink">{{ $ownerName }}</p>
                @if (filled($profile?->t('headline')))
                    <p class="mt-1 text-sm text-muted">{{ $profile->t('headline') }}</p>
                @endif
                @if (filled($summary))
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-body">
                        {{ $summary }}
                    </p>
                @endif
                @if (filled($publicEmail))
                    <p class="mt-4 text-sm text-body">
                        {{ __('common.email') }}:
                        <a href="mailto:{{ $publicEmail }}" class="font-medium text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                            {{ $publicEmail }}
                        </a>
                    </p>
                @endif
                @if ($socialMediaAccounts->isNotEmpty())
                    <ul class="mt-4 flex flex-wrap items-center gap-2" aria-label="{{ __('nav.social_media') }}">
                        @foreach ($socialMediaAccounts as $account)
                            @if ($safeUrl = $account->safeUrl())
                                @php
                                    $platformName = $account->platform === \App\Enums\SocialMediaPlatform::Other
                                        ? $account->label
                                        : $account->platform->getLabel();
                                    $accessibleLabel = $account->platform === \App\Enums\SocialMediaPlatform::Other || strcasecmp($account->label, $platformName) === 0
                                        ? $platformName
                                        : "{$platformName} ({$account->label})";
                                @endphp
                                <li>
                                    <a
                                        href="{{ $safeUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="{{ $accessibleLabel }} ({{ __('nav.open_in_new_tab') }})"
                                        title="{{ $accessibleLabel }}"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line bg-surface text-body transition-colors hover:bg-brand-100 hover:text-brand-800"
                                    >
                                        <x-public.social-media-icon :icon="$account->resolvedIcon()" class="h-4 w-4" />
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="md:col-span-4">
                <p class="text-xs font-semibold tracking-wider uppercase text-muted">{{ __('nav.footer_nav_heading') }}</p>
                <ul class="mt-3 grid grid-cols-2 gap-x-4 gap-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.home') }}</a></li>
                    <li><a href="{{ route('profile.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.profile') }}</a></li>
                    <li><a href="{{ route('tridarma.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.tridarma') }}</a></li>
                    <li><a href="{{ route('publications.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.publications') }}</a></li>
                    <li><a href="{{ route('professional.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.professional') }}</a></li>
                    <li><a href="{{ route('digital-works.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.digital_works') }}</a></li>
                    <li><a href="{{ route('articles.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.articles') }}</a></li>
                    <li><a href="{{ route('contact.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.contact') }}</a></li>
                    <li><a href="{{ route('search.index') }}" class="inline-block py-1 text-body hover:text-brand-800 hover:underline underline-offset-4">{{ __('nav.search') }}</a></li>
                </ul>
            </div>

            <div class="md:col-span-3">
                <p class="text-xs font-semibold tracking-wider uppercase text-muted">{{ __('nav.footer_channels_heading') }}</p>
                @if ($footerLinks->isNotEmpty())
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($footerLinks as $link)
                            @if ($safeUrl = \App\Support\SafeUrl::httpUrl($link->url))
                                <li>
                                    <a
                                        href="{{ $safeUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 py-1 text-body hover:text-brand-800 hover:underline underline-offset-4"
                                    >
                                        <span>{{ $link->t('label') }}</span>
                                        <span class="sr-only">({{ __('nav.open_in_new_tab') }})</span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-muted">
                        <a href="{{ route('contact.index') }}" class="text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                            {{ __('nav.footer_view_contact') }}
                        </a>
                    </p>
                @endif
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-2 border-t border-line pt-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $ownerName }}.</p>
            @if ($siteContext->hasPublicCv())
                <p>
                    <a href="{{ route('cv.download', ['locale' => app()->getLocale()]) }}" class="font-medium text-brand-800 underline decoration-line underline-offset-4 hover:decoration-brand-800">
                        <span>{{ __('nav.footer_download_cv') }}</span>
                        @if ($cvUpdatedAt = $siteContext->generatedCvUpdatedAt())
                            <span class="ml-1 text-xs font-normal text-muted no-underline">· {{ $cvUpdatedAt->translatedFormat('j M Y') }}</span>
                        @endif
                    </a>
                </p>
            @endif
        </div>
    </div>
</footer>
