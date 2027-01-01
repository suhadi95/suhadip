<?php

namespace App\Filament\Resources\PublicationResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\PublicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePublication extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = PublicationResource::class;
}
