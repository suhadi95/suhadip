<?php

namespace App\Filament\Resources\FundingGrantResource\Pages;

use App\Filament\Resources\FundingGrantResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFundingGrant extends EditRecord
{
    protected static string $resource = FundingGrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
