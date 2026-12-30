<?php

namespace App\Filament\Resources\FundingGrantResource\Pages;

use App\Filament\Resources\FundingGrantResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFundingGrants extends ListRecords
{
    protected static string $resource = FundingGrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
