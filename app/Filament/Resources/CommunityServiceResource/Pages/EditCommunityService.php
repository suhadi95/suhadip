<?php

namespace App\Filament\Resources\CommunityServiceResource\Pages;

use App\Filament\Resources\CommunityServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommunityService extends EditRecord
{
    protected static string $resource = CommunityServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
