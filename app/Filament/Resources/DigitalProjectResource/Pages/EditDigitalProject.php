<?php

namespace App\Filament\Resources\DigitalProjectResource\Pages;

use App\Filament\Resources\DigitalProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDigitalProject extends EditRecord
{
    protected static string $resource = DigitalProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
