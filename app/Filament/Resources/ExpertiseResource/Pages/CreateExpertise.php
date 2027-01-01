<?php

namespace App\Filament\Resources\ExpertiseResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ExpertiseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExpertise extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ExpertiseResource::class;
}
