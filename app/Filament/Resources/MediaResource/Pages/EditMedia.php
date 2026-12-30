<?php

namespace App\Filament\Resources\MediaResource\Pages;

use App\Filament\Resources\MediaResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditMedia extends EditRecord
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_media')
                ->label('Unduh Berkas')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->url(fn (): string => route('admin.private-files.media-download', ['media' => $this->getRecord()]))
                ->openUrlInNewTab()
                ->visible(fn (): bool => filled($this->getRecord()->file_path)),
            DeleteAction::make(),
        ];
    }
}
