<?php

namespace App\Filament\Resources\AwardResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\AwardResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAward extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = AwardResource::class;
}
