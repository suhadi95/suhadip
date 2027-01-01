<?php

namespace App\Filament\Resources\ResearchResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ResearchResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResearch extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ResearchResource::class;
}
