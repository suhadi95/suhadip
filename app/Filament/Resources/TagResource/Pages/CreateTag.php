<?php

namespace App\Filament\Resources\TagResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = TagResource::class;
}
