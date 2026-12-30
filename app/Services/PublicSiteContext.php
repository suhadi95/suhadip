<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\SocialLink;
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
        }
    }

    public function primaryProfile(): ?Profile
    {
        $this->syncRequest();

        if (! $this->profileResolved) {
            $this->profile = Profile::published()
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
            $this->settings = SiteSetting::query()->first();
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
                ->where('show_in_footer', true)
                ->get();
        }

        return $this->footerLinks;
    }

    public function siteName(): string
    {
        return $this->settings()?->site_name
            ?: $this->primaryProfile()?->display_name
            ?: 'Portofolio Akademik';
    }

    public function hasPublicCv(): bool
    {
        $path = $this->primaryProfile()?->public_cv_path;

        return filled($path) && Storage::disk('public')->exists($path);
    }
}
