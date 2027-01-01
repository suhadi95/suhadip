<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasLabel;

enum SocialMediaPlatform: string implements HasLabel
{
    use HasLocalizedLabel;
    case LinkedIn = 'linkedin';
    case Instagram = 'instagram';
    case Facebook = 'facebook';
    case X = 'x';
    case Threads = 'threads';
    case TikTok = 'tiktok';
    case YouTube = 'youtube';
    case GitHub = 'github';
    case Other = 'other';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::LinkedIn => 'LinkedIn',
            self::Instagram => 'Instagram',
            self::Facebook => 'Facebook',
            self::X => 'X (Twitter)',
            self::Threads => 'Threads',
            self::TikTok => 'TikTok',
            self::YouTube => 'YouTube',
            self::GitHub => 'GitHub',
            self::Other => 'Other',
        };
    }

    public function defaultIcon(): string
    {
        return match ($this) {
            self::LinkedIn => 'linkedin',
            self::Instagram => 'instagram',
            self::Facebook => 'facebook',
            self::X => 'x',
            self::Threads => 'threads',
            self::TikTok => 'tiktok',
            self::YouTube => 'youtube',
            self::GitHub => 'github',
            self::Other => 'globe',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function otherIconOptions(): array
    {
        return [
            'globe' => 'Website / Globe',
            'link' => 'Tautan Umum',
            'rss' => 'Blog / RSS',
            'share' => 'Media Sosial Lainnya',
            'code' => 'Repositori / Kode',
            'video' => 'Video / Kanal',
        ];
    }
}
