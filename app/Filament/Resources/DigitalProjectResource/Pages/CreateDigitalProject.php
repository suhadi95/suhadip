<?php

namespace App\Filament\Resources\DigitalProjectResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\DigitalProjectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDigitalProject extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = DigitalProjectResource::class;
}
