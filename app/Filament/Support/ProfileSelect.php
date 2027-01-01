<?php

namespace App\Filament\Support;

use App\Models\Profile;
use Filament\Forms\Components\Select;

class ProfileSelect
{
    public static function defaultProfileId(): ?int
    {
        return Profile::query()
            ->orderByDesc('is_primary')
            ->orderByDesc('published_at')
            ->orderBy('id')
            ->value('id');
    }

    public static function make(bool $required = true, ?string $label = null, ?string $helperText = null): Select
    {
        $select = Select::make('profile_id')
            ->label($label ?? ($required ? 'Profil' : 'Profil (Opsional)'))
            ->relationship('profile', 'full_name')
            ->default(fn (): ?int => self::defaultProfileId())
            ->searchable()
            ->preload();

        if ($required) {
            $select->required();
        } else {
            $select->nullable();
        }

        if ($helperText !== null) {
            $select->helperText($helperText);
        }

        return $select;
    }
}
