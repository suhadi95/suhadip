<?php

namespace App\Filament\Widgets;

use App\Models\Profile;
use App\Models\SiteSetting;
use Filament\Facades\Filament;
use Filament\Widgets\Widget;

class AdminOverviewWidget extends Widget
{
    protected static ?int $sort = -2;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    /**
     * @var view-string
     */
    protected string $view = 'filament.widgets.admin-overview-widget';

    public static function canView(): bool
    {
        return Filament::auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $hasAnyProfile = Profile::query()->exists();
        $hasPublishedPrimaryProfile = Profile::published()
            ->where('is_primary', true)
            ->exists();
        $hasSiteSettings = SiteSetting::query()->exists();
        $storageLinked = is_link(public_path('storage')) || is_dir(public_path('storage'));
        $resourceCount = count(Filament::getCurrentOrDefaultPanel()?->getResources() ?? []);

        return [
            'resourceCount' => $resourceCount,
            'hasAnyProfile' => $hasAnyProfile,
            'hasPublishedPrimaryProfile' => $hasPublishedPrimaryProfile,
            'hasSiteSettings' => $hasSiteSettings,
            'storageLinked' => $storageLinked,
        ];
    }
}
