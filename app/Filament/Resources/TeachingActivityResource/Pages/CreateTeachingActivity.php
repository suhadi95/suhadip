<?php

namespace App\Filament\Resources\TeachingActivityResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\TeachingActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTeachingActivity extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = TeachingActivityResource::class;
}
