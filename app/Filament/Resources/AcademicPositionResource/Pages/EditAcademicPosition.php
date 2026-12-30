<?php

namespace App\Filament\Resources\AcademicPositionResource\Pages;

use App\Filament\Resources\AcademicPositionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicPosition extends EditRecord
{
    protected static string $resource = AcademicPositionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
