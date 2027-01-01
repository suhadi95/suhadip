<?php

namespace App\Services;

use App\Models\Profile;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CvPdfGeneratorService
{
    public function __construct(
        private readonly CurriculumVitaeService $cvService,
        private readonly PublicSiteContext $siteContext,
    ) {}

    /**
     * Generate and store bilingual CV PDFs (id and en) for /cv downloads.
     */
    public function sync(?string $mode = null): SiteSetting
    {
        $settings = SiteSetting::query()->first()
            ?? SiteSetting::query()->create(['site_name' => 'Academic Portfolio']);

        $candidateMode = $mode ?? $settings->download_cv_mode;
        $targetMode = in_array($candidateMode, [CurriculumVitaeService::MODE_BRIEF, CurriculumVitaeService::MODE_FULL], true)
            ? $candidateMode
            : CurriculumVitaeService::MODE_FULL;

        $originalLocale = app()->getLocale();
        $generatedPaths = [];
        $generatedAt = now();

        try {
            foreach (['id', 'en'] as $locale) {
                app()->setLocale($locale);
                $this->siteContext->reset();

                $data = $this->cvService->build($targetMode);
                $data['generatedAt'] = $generatedAt;
                $data['pdfPhotoSrc'] = $this->optimizedPhotoDataUri($data['profile'] ?? null);

                $pdf = Pdf::loadView('pdf.cv', $data)
                    ->setPaper('a4', 'portrait')
                    ->setOption('isFontSubsettingEnabled', true)
                    ->setOption('dpi', 150);

                $path = "profiles/cv-generated/cv-{$locale}.pdf";
                Storage::disk('public')->put($path, $pdf->output());
                $generatedPaths[$locale] = $path;
            }
        } finally {
            app()->setLocale($originalLocale);
            $this->siteContext->reset();
        }

        $settings->forceFill([
            'download_cv_mode' => $targetMode,
            'generated_cv_id_path' => $generatedPaths['id'] ?? null,
            'generated_cv_en_path' => $generatedPaths['en'] ?? null,
            'generated_cv_updated_at' => $generatedAt,
        ])->save();

        $this->siteContext->reset();

        return $settings->refresh();
    }

    /**
     * Downscale the public profile photo to ~240x300 JPEG so embedded PDF size stays tiny yet crisp.
     */
    private function optimizedPhotoDataUri(?Profile $profile): ?string
    {
        if (! $profile || blank($profile->photo_path) || ! Storage::disk('public')->exists($profile->photo_path)) {
            return null;
        }

        if (! extension_loaded('gd')) {
            return Storage::disk('public')->path($profile->photo_path);
        }

        $raw = Storage::disk('public')->get($profile->photo_path);
        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return Storage::disk('public')->path($profile->photo_path);
        }

        $srcW = imagesx($source);
        $srcH = imagesy($source);
        $maxW = 240;
        $maxH = 300;
        $scale = min($maxW / max($srcW, 1), $maxH / max($srcH, 1), 1.0);
        $dstW = max(1, (int) round($srcW * $scale));
        $dstH = max(1, (int) round($srcH * $scale));

        $canvas = imagecreatetruecolor($dstW, $dstH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        ob_start();
        imagejpeg($canvas, null, 82);
        $jpeg = ob_get_clean();

        imagedestroy($canvas);
        imagedestroy($source);

        if (! is_string($jpeg) || $jpeg === '') {
            return Storage::disk('public')->path($profile->photo_path);
        }

        return 'data:image/jpeg;base64,'.base64_encode($jpeg);
    }
}
