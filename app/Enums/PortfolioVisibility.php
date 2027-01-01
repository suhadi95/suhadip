<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PortfolioVisibility: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Public = 'public';
    case Unlisted = 'unlisted';
    case Private = 'private';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::Public => 'Publik',
            self::Unlisted => 'Tidak Terdaftar (Unlisted)',
            self::Private => 'Privat',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Public => 'success',
            self::Unlisted => 'warning',
            self::Private => 'danger',
        };
    }
}
