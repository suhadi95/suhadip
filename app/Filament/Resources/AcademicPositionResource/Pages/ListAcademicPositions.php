<?php

namespace App\Filament\Resources\AcademicPositionResource\Pages;

use App\Filament\Resources\AcademicPositionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicPositions extends ListRecords
{
    protected static string $resource = AcademicPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
