<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = SiteSettingResource::class;
}
