<?php

namespace App\Enums;

use App\Enums\Concerns\HasLocalizedLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PublicationType: string implements HasColor, HasLabel
{
    use HasLocalizedLabel;

    case JournalArticle = 'journal_article';
    case ConferencePaper = 'conference_paper';
    case Book = 'book';
    case BookChapter = 'book_chapter';
    case Monograph = 'monograph';
    case Other = 'other';

    public function fallbackLabel(): string
    {
        return match ($this) {
            self::JournalArticle => 'Artikel Jurnal',
            self::ConferencePaper => 'Prosiding Konferensi',
            self::Book => 'Buku',
            self::BookChapter => 'Bab Buku',
            self::Monograph => 'Monograf',
            self::Other => 'Lainnya',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::JournalArticle => 'primary',
            self::ConferencePaper => 'info',
            self::Book => 'success',
            self::BookChapter => 'warning',
            self::Monograph => 'gray',
            self::Other => 'gray',
        };
    }
}
