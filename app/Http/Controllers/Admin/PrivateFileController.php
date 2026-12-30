<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPosition;
use App\Models\Award;
use App\Models\Certification;
use App\Models\EditorialExperience;
use App\Models\FundingGrant;
use App\Models\IntellectualProperty;
use App\Models\Media;
use App\Models\Profile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    public function downloadProfileCv(Profile $profile): StreamedResponse
    {
        Gate::authorize('view', $profile);

        return $this->streamPrivateFile($profile->private_cv_path);
    }

    public function downloadPositionDecree(AcademicPosition $academicPosition): StreamedResponse
    {
        Gate::authorize('view', $academicPosition);

        return $this->streamPrivateFile($academicPosition->private_decree_path);
    }

    public function downloadGrantContract(FundingGrant $fundingGrant): StreamedResponse
    {
        Gate::authorize('view', $fundingGrant);

        return $this->streamPrivateFile($fundingGrant->private_contract_path);
    }

    public function downloadEditorialEvidence(EditorialExperience $editorialExperience): StreamedResponse
    {
        Gate::authorize('view', $editorialExperience);

        return $this->streamPrivateFile($editorialExperience->private_evidence_path);
    }

    public function downloadIpCertificate(IntellectualProperty $intellectualProperty): StreamedResponse
    {
        Gate::authorize('view', $intellectualProperty);

        return $this->streamPrivateFile($intellectualProperty->private_certificate_path);
    }

    public function downloadCertificationFile(Certification $certification): StreamedResponse
    {
        Gate::authorize('view', $certification);

        return $this->streamPrivateFile($certification->private_certificate_path);
    }

    public function downloadAwardEvidence(Award $award): StreamedResponse
    {
        Gate::authorize('view', $award);

        return $this->streamPrivateFile($award->private_evidence_path);
    }

    public function downloadMedia(Media $media): StreamedResponse
    {
        Gate::authorize('view', $media);

        abort_if(blank($media->file_path) || ! Storage::disk($media->disk)->exists($media->file_path), 404);

        return Storage::disk($media->disk)->download($media->file_path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    protected function streamPrivateFile(?string $path): StreamedResponse
    {
        abort_if(blank($path) || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
