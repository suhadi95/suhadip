<?php

namespace App\Filament\Resources\EditorialExperienceResource\Pages;

use App\Filament\Resources\EditorialExperienceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEditorialExperiences extends ListRecords
{
    protected static string $resource = EditorialExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
