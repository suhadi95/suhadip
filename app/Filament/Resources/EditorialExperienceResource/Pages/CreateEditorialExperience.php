<?php

namespace App\Filament\Resources\EditorialExperienceResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\EditorialExperienceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEditorialExperience extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = EditorialExperienceResource::class;
}
