<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProfile extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ProfileResource::class;
}
