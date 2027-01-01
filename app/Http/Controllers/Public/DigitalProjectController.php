<?php

namespace App\Http\Controllers\Public;

use App\Enums\DeploymentEnvironment;
use App\Enums\DigitalProjectType;
use App\Http\Controllers\Controller;
use App\Models\DigitalProject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DigitalProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projectType = $request->string('project_type')->toString();
        $deployment = $request->string('deployment')->toString();
        $keyword = trim($request->string('q')->toString());

        $projects = DigitalProject::publiclyListed()
            ->withTranslationsForLocale()
            ->when($projectType !== '', fn ($q) => $q->where('project_type', $projectType))
            ->when($deployment !== '', fn ($q) => $q->where('deployment_environment', $deployment))
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $q->where(function ($inner) use ($keyword): void {
                    $inner->where('title', 'like', "%{$keyword}%")
                        ->orWhere('summary', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('featured')
            ->orderByDesc('release_year')
            ->paginate(9)
            ->withQueryString();

        $projectTypes = DigitalProjectType::cases();
        $deploymentEnvironments = DeploymentEnvironment::cases();

        return view('public.digital-works.index', compact(
            'projects',
            'projectTypes',
            'deploymentEnvironments',
            'projectType',
            'deployment',
            'keyword',
        ));
    }

    public function show(string $slug): View
    {
        $project = DigitalProject::accessibleBySlug()
            ->withTranslationsForLocale()
            ->where('slug', $slug)
            ->with(['members', 'mediaItems' => fn ($q) => $q->withTranslationsForLocale()])
            ->firstOrFail();

        return view('public.digital-works.show', compact('project'));
    }
}
