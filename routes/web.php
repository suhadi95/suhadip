<?php

use App\Http\Controllers\Admin\PrivateFileController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CurriculumVitaeController;
use App\Http\Controllers\Public\CvController;
use App\Http\Controllers\Public\DigitalProjectController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProfessionalPortfolioController;
use App\Http\Controllers\Public\ProfileController;
use App\Http\Controllers\Public\PublicationController;
use App\Http\Controllers\Public\RobotsController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\TridarmaController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SetPublicLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('{locale}')
    ->whereIn('locale', config('localization.supported_locales', ['id', 'en']))
    ->middleware(SetPublicLocale::class)
    ->group(function (): void {
        Route::get('/', HomeController::class)->name('home');

        Route::prefix('profil')->name('profile.')->group(function (): void {
            Route::get('/', [ProfileController::class, 'index'])->name('index');
            Route::get('/pendidikan', [ProfileController::class, 'educations'])->name('educations');
            Route::get('/pengalaman', [ProfileController::class, 'experiences'])->name('experiences');
            Route::get('/jabatan-akademik', [ProfileController::class, 'positions'])->name('positions');
            Route::get('/keahlian', [ProfileController::class, 'expertises'])->name('expertises');
        });

        Route::prefix('tridarma')->name('tridarma.')->group(function (): void {
            Route::get('/', [TridarmaController::class, 'index'])->name('index');
            Route::get('/pengajaran', [TridarmaController::class, 'teaching'])->name('teaching');
            Route::get('/penelitian', [TridarmaController::class, 'researchIndex'])->name('research.index');
            Route::get('/penelitian/{slug}', [TridarmaController::class, 'researchShow'])->name('research.show');
            Route::get('/pengabdian', [TridarmaController::class, 'serviceIndex'])->name('service.index');
            Route::get('/pengabdian/{slug}', [TridarmaController::class, 'serviceShow'])->name('service.show');
            Route::get('/hibah', [TridarmaController::class, 'grantsIndex'])->name('grants.index');
            Route::get('/hibah/{slug}', [TridarmaController::class, 'grantShow'])->name('grants.show');
        });

        Route::prefix('publikasi')->name('publications.')->group(function (): void {
            Route::get('/', [PublicationController::class, 'index'])->name('index');
            Route::get('/{slug}', [PublicationController::class, 'show'])->name('show');
        });

        Route::prefix('portofolio-profesional')->name('professional.')->group(function (): void {
            Route::get('/', [ProfessionalPortfolioController::class, 'index'])->name('index');
            Route::get('/editor-reviewer', [ProfessionalPortfolioController::class, 'editorial'])->name('editorial');
            Route::get('/hki', [ProfessionalPortfolioController::class, 'hki'])->name('hki');
            Route::get('/sertifikasi', [ProfessionalPortfolioController::class, 'certifications'])->name('certifications');
            Route::get('/penghargaan', [ProfessionalPortfolioController::class, 'awards'])->name('awards');
        });

        Route::prefix('karya-digital')->name('digital-works.')->group(function (): void {
            Route::get('/', [DigitalProjectController::class, 'index'])->name('index');
            Route::get('/{slug}', [DigitalProjectController::class, 'show'])->name('show');
        });

        Route::prefix('artikel')->name('articles.')->group(function (): void {
            Route::get('/', [ArticleController::class, 'index'])->name('index');
            Route::get('/{slug}', [ArticleController::class, 'show'])->name('show');
        });

        Route::get('/kontak', ContactController::class)->name('contact.index');
        Route::get('/curriculum-vitae', CurriculumVitaeController::class)->name('cv.show');
        Route::get('/cari', SearchController::class)
            ->middleware('throttle:60,1')
            ->name('search.index');
    });

Route::get('/cv', CvController::class)->name('cv.download');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');

// Legacy unprefixed public URLs: matched so web middleware (HandleSlugRedirects) executes 301 redirects cleanly.
Route::get('/', function (Request $request) {
    $target = '/'.config('localization.default_locale', 'id');
    if (filled($query = $request->getQueryString())) {
        $target .= '?'.$query;
    }

    return redirect()->to($target, 301);
})->name('legacy.home');

Route::get('/{legacyPath}', function (Request $request, string $legacyPath) {
    $target = '/'.config('localization.default_locale', 'id').'/'.$legacyPath;
    if (filled($query = $request->getQueryString())) {
        $target .= '?'.$query;
    }

    return redirect()->to($target, 301);
})
    ->where('legacyPath', '^(profil|tridarma|publikasi|portofolio-profesional|karya-digital|artikel|kontak|curriculum-vitae|cari)(/.*)?$')
    ->name('legacy.redirect');

Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin/private-files')
    ->name('admin.private-files.')
    ->group(function (): void {
        Route::get('/profiles/{profile}/cv', [PrivateFileController::class, 'downloadProfileCv'])
            ->name('profile-cv');
        Route::get('/academic-positions/{academicPosition}/decree', [PrivateFileController::class, 'downloadPositionDecree'])
            ->name('position-decree');
        Route::get('/funding-grants/{fundingGrant}/contract', [PrivateFileController::class, 'downloadGrantContract'])
            ->name('grant-contract');
        Route::get('/editorial-experiences/{editorialExperience}/evidence', [PrivateFileController::class, 'downloadEditorialEvidence'])
            ->name('editorial-evidence');
        Route::get('/intellectual-properties/{intellectualProperty}/certificate', [PrivateFileController::class, 'downloadIpCertificate'])
            ->name('ip-certificate');
        Route::get('/certifications/{certification}/certificate', [PrivateFileController::class, 'downloadCertificationFile'])
            ->name('certification-file');
        Route::get('/awards/{award}/evidence', [PrivateFileController::class, 'downloadAwardEvidence'])
            ->name('award-evidence');
        Route::get('/media/{media}/download', [PrivateFileController::class, 'downloadMedia'])
            ->name('media-download');
    });
