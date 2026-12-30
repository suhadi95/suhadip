<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AccessMode: string implements HasColor, HasLabel
{
    case Public = 'public';
    case LoginRequired = 'login_required';
    case Restricted = 'restricted';
    case Internal = 'internal';

    public function getLabel(): string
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
