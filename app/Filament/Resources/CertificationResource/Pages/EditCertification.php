<?php

namespace App\Filament\Resources\CertificationResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\CertificationResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditCertification extends EditRecord
{
    use InteractsWithTranslations;

    protected static string $resource = CertificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_private_certificate')
                ->label('Unduh Sertifikat Privat')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.certification-file', ['certification' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->private_certificate_path)),
            DeleteAction::make(),
        ];
    }
}
