<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DevelopmentStatus: string implements HasColor, HasLabel
{
    case Planning = 'planning';
    case InDevelopment = 'in_development';
    case Active = 'active';
    case Maintenance = 'maintenance';
    case Completed = 'completed';
    case Archived = 'archived';

    public function getLabel(): string
    {
        return match ($this) {
            self::Planning => 'Perencanaan',
            self::InDevelopment => 'Dalam Pengembangan',
            self::Active => 'Aktif Dikembangkan',
            self::Maintenance => 'Pemeliharaan',
            self::Completed => 'Selesai',
            self::Archived => 'Diarsipkan',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Planning => 'gray',
            self::InDevelopment => 'warning',
            self::Active => 'success',
            self::Maintenance => 'info',
            self::Completed => 'primary',
            self::Archived => 'gray',
        };
    }
}
