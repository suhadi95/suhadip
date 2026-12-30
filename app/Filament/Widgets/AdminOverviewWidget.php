<?php

namespace App\Filament\Widgets;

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
}
