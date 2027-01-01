<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum IpLegalStatus: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Filed = 'filed';
    case Published = 'published';
    case SubstantiveExamination = 'substantive_examination';
    case Registered = 'registered';
    case Granted = 'granted';
    case Rejected = 'rejected';
    case Expired = 'expired';
    case Withdrawn = 'withdrawn';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::Filed => 'Permohonan Diajukan',
            self::Published => 'Masa Pengumuman / Publikasi',
            self::SubstantiveExamination => 'Pemeriksaan Substantif',
            self::Registered => 'Tercatat / Terdaftar',
            self::Granted => 'Diberikan (Granted)',
            self::Rejected => 'Ditolak',
            self::Expired => 'Kedaluwarsa',
            self::Withdrawn => 'Ditarik Kembali',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Filed => 'gray',
            self::Published => 'info',
            self::SubstantiveExamination => 'warning',
            self::Registered => 'success',
            self::Granted => 'success',
            self::Rejected => 'danger',
            self::Expired => 'gray',
            self::Withdrawn => 'danger',
        };
    }
}
