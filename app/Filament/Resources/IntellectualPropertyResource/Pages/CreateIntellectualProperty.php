<?php

namespace App\Filament\Resources\IntellectualPropertyResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\IntellectualPropertyResource;
use Filament\Resources\Pages\CreateRecord;

class CreateIntellectualProperty extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = IntellectualPropertyResource::class;
}
