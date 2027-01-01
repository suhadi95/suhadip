<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CertificationRecordType: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Certification = 'certification';
    case Training = 'training';
    case Workshop = 'workshop';
    case Course = 'course';
    case ProfessionalDevelopment = 'professional_development';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::Certification => 'Sertifikasi',
            self::Training => 'Pelatihan',
            self::Workshop => 'Lokakarya / Workshop',
            self::Course => 'Kursus',
            self::ProfessionalDevelopment => 'Pengembangan Profesional',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Certification => 'primary',
            self::Training => 'info',
            self::Workshop => 'success',
            self::Course => 'warning',
            self::ProfessionalDevelopment => 'gray',
        };
    }
}
