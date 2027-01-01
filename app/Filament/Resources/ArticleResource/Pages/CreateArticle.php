<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Pages\Concerns\InteractsWithTranslations;
use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    use InteractsWithTranslations;

    protected static string $resource = ArticleResource::class;
}
