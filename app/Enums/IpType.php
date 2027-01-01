<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum IpType: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case Copyright = 'copyright';
    case Patent = 'patent';
    case SimplePatent = 'simple_patent';
    case Trademark = 'trademark';
    case IndustrialDesign = 'industrial_design';
    case TradeSecret = 'trade_secret';
    case Other = 'other';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::Copyright => 'Hak Cipta',
            self::Patent => 'Paten',
            self::SimplePatent => 'Paten Sederhana',
            self::Trademark => 'Merek',
            self::IndustrialDesign => 'Desain Industri',
            self::TradeSecret => 'Rahasia Dagang',
            self::Other => 'Lainnya',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Copyright => 'primary',
            self::Patent => 'success',
            self::SimplePatent => 'success',
            self::Trademark => 'info',
            self::IndustrialDesign => 'warning',
            self::TradeSecret => 'gray',
            self::Other => 'gray',
        };
    }
}
