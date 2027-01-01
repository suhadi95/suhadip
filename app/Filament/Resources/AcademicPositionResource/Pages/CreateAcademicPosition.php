<?php

namespace App\Filament\Resources\AcademicPositionResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\AcademicPositionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAcademicPosition extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = AcademicPositionResource::class;
}
