<?php

namespace App\Filament\Resources\TeachingActivityResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\TeachingActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeachingActivity extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = TeachingActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
