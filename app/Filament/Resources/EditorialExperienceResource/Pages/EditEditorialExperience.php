<?php

namespace App\Filament\Resources\EditorialExperienceResource\Pages;

use App\Filament\Resources\EditorialExperienceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEditorialExperience extends EditRecord
{
    protected static string $resource = EditorialExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
