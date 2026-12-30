<?php

namespace App\Filament\Resources\DigitalProjectResource\Pages;

use App\Filament\Resources\DigitalProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDigitalProjects extends ListRecords
{
    protected static string $resource = DigitalProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
