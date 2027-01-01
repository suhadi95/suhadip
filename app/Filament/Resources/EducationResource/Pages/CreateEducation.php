<?php

namespace App\Filament\Resources\EducationResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\EducationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEducation extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = EducationResource::class;
}
