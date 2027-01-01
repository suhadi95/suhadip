<?php

namespace App\Filament\Resources\IntellectualPropertyResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\IntellectualPropertyResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditIntellectualProperty extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = IntellectualPropertyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_certificate')
                ->label('Unduh Sertifikat HKI')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.ip-certificate', ['intellectualProperty' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_certificate_path)),
            DeleteAction::make(),
        ];
    }
}
