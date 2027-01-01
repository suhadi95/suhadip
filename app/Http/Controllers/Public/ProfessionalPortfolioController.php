<?php

namespace App\Http\Controllers\Public;

use App\Enums\CertificationRecordType;
use App\Enums\IpLegalStatus;
use App\Enums\IpType;
use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Certification;
use App\Models\EditorialExperience;
use App\Models\IntellectualProperty;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfessionalPortfolioController extends Controller
{
    public function index(): View
    {
        $editorialExperiences = EditorialExperience::published()
            ->withTranslationsForLocale()
            ->orderByDesc('is_current')
            ->orderByDesc('start_year')
            ->limit(4)
            ->get();

        $intellectualProperties = IntellectualProperty::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('grant_date')
            ->limit(4)
            ->get();

        $certifications = Certification::published()
            ->withTranslationsForLocale()
            ->orderByDesc('issue_date')
            ->limit(4)
            ->get();

        $awards = Award::published()
            ->withTranslationsForLocale()
            ->orderByDesc('featured')
            ->orderByDesc('award_year')
            ->limit(4)
            ->get();

        return view('public.professional.index', compact(
            'editorialExperiences',
            'intellectualProperties',
            'certifications',
            'awards',
        ));
    }

    public function editorial(): View
    {
        $editorialExperiences = EditorialExperience::published()
            ->withTranslationsForLocale()
            ->orderByDesc('is_current')
            ->orderByDesc('start_year')
            ->paginate(12);

        return view('public.professional.editorial', compact('editorialExperiences'));
    }

    public function hki(Request $request): View
    {
        $ipType = $request->string('ip_type')->toString();
        $legalStatus = $request->string('legal_status')->toString();

        $intellectualProperties = IntellectualProperty::published()
            ->withTranslationsForLocale()
            ->when($ipType !== '', fn ($q) => $q->where('ip_type', $ipType))
            ->when($legalStatus !== '', fn ($q) => $q->where('legal_status', $legalStatus))
            ->orderByDesc('grant_date')
            ->orderByDesc('application_date')
            ->paginate(12)
            ->withQueryString();

        $ipTypes = IpType::cases();
        $legalStatuses = IpLegalStatus::cases();

        return view('public.professional.hki', compact(
            'intellectualProperties',
            'ipTypes',
            'legalStatuses',
            'ipType',
            'legalStatus',
        ));
    }

    public function certifications(Request $request): View
    {
        $recordType = $request->string('record_type')->toString();

        $certifications = Certification::published()
            ->withTranslationsForLocale()
            ->when($recordType !== '', fn ($q) => $q->where('record_type', $recordType))
            ->orderByDesc('issue_date')
            ->paginate(12)
            ->withQueryString();

        $recordTypes = CertificationRecordType::cases();

        return view('public.professional.certifications', compact(
            'certifications',
            'recordTypes',
            'recordType',
        ));
    }

    public function awards(): View
    {
        $awards = Award::published()
            ->withTranslationsForLocale()
            ->orderByDesc('award_year')
            ->orderByDesc('award_date')
            ->paginate(12);

        return view('public.professional.awards', compact('awards'));
    }
}
