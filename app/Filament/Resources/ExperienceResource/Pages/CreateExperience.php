<?php

namespace App\Filament\Resources\ExperienceResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ExperienceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExperience extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ExperienceResource::class;
}
