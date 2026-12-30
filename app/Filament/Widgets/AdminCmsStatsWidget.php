<?php

namespace App\Filament\Widgets;

use App\Enums\GrantStatus;
use App\Enums\PortfolioVisibility;
use App\Models\Article;
use App\Models\Award;
use App\Models\Certification;
use App\Models\CommunityService;
use App\Models\Course;
use App\Models\DigitalProject;
use App\Models\EditorialExperience;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Publication;
use App\Models\Research;
use App\Models\SlugRedirect;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminCmsStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = -1;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Ringkasan Data Akademik';

    protected ?string $description = 'Perbandingan data yang tampil di situs publik dengan total entri tersimpan.';

    public static function canView(): bool
    {
        return Filament::auth()->check();
    }

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $pubPublished = Publication::published()->count();
        $pubTotal = Publication::query()->count();

        $researchPublished = Research::published()->count();
        $researchTotal = Research::query()->count();
        $servicePublished = CommunityService::published()->count();
        $serviceTotal = CommunityService::query()->count();
        $courseCount = Course::query()->count();

        $grantAwarded = FundingGrant::query()
            ->where('grant_status', GrantStatus::Awarded)
            ->count();
        $grantTotal = FundingGrant::query()->count();

        $professionalPublished = EditorialExperience::published()->count()
            + IntellectualProperty::published()->count()
            + Certification::published()->count()
            + Award::published()->count();
        $professionalTotal = EditorialExperience::query()->count()
            + IntellectualProperty::query()->count()
            + Certification::query()->count()
            + Award::query()->count();

        $digitalPublic = DigitalProject::published()
            ->where('portfolio_visibility', PortfolioVisibility::Public)
            ->count();
        $digitalTotal = DigitalProject::query()->count();

        $articlePublished = Article::published()->count();
        $articleTotal = Article::query()->count();
        $redirectCount = SlugRedirect::query()->count();

        return [
            Stat::make('Publikasi Ilmiah', "{$pubPublished} / {$pubTotal}")
                ->description('Terbit di situs publik / total tersimpan')
                ->color($pubPublished > 0 ? 'success' : 'gray'),

            Stat::make('Tridarma (Riset & Abdimas)', ($researchPublished + $servicePublished).' / '.($researchTotal + $serviceTotal))
                ->description("Riset {$researchTotal} · Abdimas {$serviceTotal} · Mata Kuliah {$courseCount}")
                ->color(($researchPublished + $servicePublished) > 0 ? 'primary' : 'gray'),

            Stat::make('Hibah & Pendanaan', "{$grantAwarded} / {$grantTotal}")
                ->description('Hibah didanai / total proposal & hibah')
                ->color($grantAwarded > 0 ? 'success' : 'gray'),

            Stat::make('Portofolio Profesional', "{$professionalPublished} / {$professionalTotal}")
                ->description('Editor/Reviewer, HKI, Sertifikasi & Penghargaan')
                ->color($professionalPublished > 0 ? 'primary' : 'gray'),

            Stat::make('Karya Digital', "{$digitalPublic} / {$digitalTotal}")
                ->description('Tampil publik / total aplikasi & proyek')
                ->color($digitalPublic > 0 ? 'success' : 'gray'),

            Stat::make('Artikel & Redirect 301', "{$articlePublished} / {$articleTotal}")
                ->description("Artikel terbit / total · {$redirectCount} redirect slug")
                ->color($articlePublished > 0 ? 'primary' : 'gray'),
        ];
    }
}
