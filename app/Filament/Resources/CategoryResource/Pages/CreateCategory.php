<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CategoryResource::class;
}
