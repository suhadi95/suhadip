<?php

namespace App\Filament\Resources\CommunityServiceResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CommunityServiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCommunityService extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CommunityServiceResource::class;
}
