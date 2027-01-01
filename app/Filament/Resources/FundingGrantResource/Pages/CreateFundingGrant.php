<?php

namespace App\Filament\Resources\FundingGrantResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\FundingGrantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFundingGrant extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = FundingGrantResource::class;
}
