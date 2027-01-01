<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\SocialMediaAccount;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class PublicSiteContext
{
    private ?int $lastRequestId = null;

    private ?Profile $profile = null;

    private bool $profileResolved = false;

    private ?SiteSetting $settings = null;

    private bool $settingsResolved = false;

    private ?Collection $footerLinks = null;

    private ?Collection $socialMediaAccounts = null;

    private function syncRequest(): void
    {
        $requestId = spl_object_id(request());

        if ($this->lastRequestId !== $requestId) {
            $this->lastRequestId = $requestId;
            $this->profile = null;
            $this->profileResolved = false;
            $this->settings = null;
            $this->settingsResolved = false;
            $this->footerLinks = null;
            $this->socialMediaAccounts = null;
        }
    }

    public function primaryProfile(): ?Profile
    {
        $this->syncRequest();

        if (! $this->profileResolved) {
            $this->profile = Profile::published()
                ->withTranslationsForLocale()
                ->orderByDesc('is_primary')
                ->orderByDesc('published_at')
                ->first();
            $this->profileResolved = true;
        }

        return $this->profile;
    }

    public function settings(): ?SiteSetting
    {
        $this->syncRequest();

        if (! $this->settingsResolved) {
            $this->settings = SiteSetting::query()
                ->withTranslationsForLocale()
                ->first();
            $this->settingsResolved = true;
        }

        return $this->settings;
    }

    /**
     * @return Collection<int, SocialLink>
     */
    public function footerLinks(): Collection
    {
        $this->syncRequest();

        if ($this->footerLinks === null) {
            $this->footerLinks = SocialLink::visible()
                ->withTranslationsForLocale()
                ->where('show_in_footer', true)
                ->get();
        }

        return $this->footerLinks;
    }

    /**
     * @return Collection<int, SocialMediaAccount>
     */
    public function socialMediaAccounts(): Collection
    {
        $this->syncRequest();

        if ($this->socialMediaAccounts === null) {
            $profile = $this->primaryProfile();

            $this->socialMediaAccounts = SocialMediaAccount::active()
                ->when(
                    $profile,
                    fn ($query) => $query->where(
                        fn ($subQuery) => $subQuery
                            ->where('profile_id', $profile->id)
                            ->orWhereNull('profile_id')
                    ),
                    fn ($query) => $query->whereNull('profile_id')
                )
                ->get()
                ->filter(fn (SocialMediaAccount $account): bool => $account->safeUrl() !== null)
                ->values();
        }

        return $this->socialMediaAccounts;
    }

    public function siteName(): string
    {
        return $this->settings()?->t('site_name')
            ?: $this->primaryProfile()?->display_name
            ?: __('pages.home.fallback_name');
    }

    public function generatedCvPath(?string $locale = null): ?string
    {
        $targetLocale = $locale ?? app()->getLocale();
        $settings = $this->settings();

        $path = $targetLocale === 'en'
            ? ($settings?->generated_cv_en_path ?: $settings?->generated_cv_id_path)
            : ($settings?->generated_cv_id_path ?: $settings?->generated_cv_en_path);

        if (filled($path) && Storage::disk('public')->exists($path)) {
            return $path;
        }

        return null;
    }

    public function hasPublicCv(?string $locale = null): bool
    {
        return $this->generatedCvPath($locale) !== null;
    }

    public function generatedCvUpdatedAt(): ?Carbon
    {
        if (! $this->hasPublicCv()) {
            return null;
        }

        return $this->settings()?->generated_cv_updated_at;
    }

    public function reset(): void
    {
        $this->profile = null;
        $this->profileResolved = false;
        $this->settings = null;
        $this->settingsResolved = false;
        $this->footerLinks = null;
        $this->socialMediaAccounts = null;
    }
}
