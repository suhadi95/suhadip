<?php

namespace App\Filament\Resources\DigitalProjectResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\DigitalProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDigitalProject extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = DigitalProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
