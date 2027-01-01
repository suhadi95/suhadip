<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AccessMode: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Public = 'public';
    case LoginRequired = 'login_required';
    case Restricted = 'restricted';
    case Internal = 'internal';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::Public => 'Publik',
            self::LoginRequired => 'Login Diperlukan',
            self::Restricted => 'Terbatas',
            self::Internal => 'Internal',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Public => 'success',
            self::LoginRequired => 'info',
            self::Restricted => 'warning',
            self::Internal => 'danger',
        };
    }
}
