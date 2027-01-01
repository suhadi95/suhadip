<?php

namespace App\Http\Controllers\Public;

use App\Enums\PublicationType;
use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->toString();
        $year = $request->integer('year') ?: null;
        $keyword = trim($request->string('q')->toString());

        $publications = Publication::published()
            ->withTranslationsForLocale()
            ->with('authors')
            ->when($type !== '', fn ($q) => $q->where('publication_type', $type))
            ->when($year !== null, fn ($q) => $q->where('publication_year', $year))
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $q->where(function ($inner) use ($keyword): void {
                    $inner->where('title', 'like', "%{$keyword}%")
                        ->orWhere('journal_or_publisher', 'like', "%{$keyword}%")
                        ->orWhere('doi', 'like', "%{$keyword}%")
                        ->orWhereHas('authors', fn ($authorQuery) => $authorQuery->where('full_name', 'like', "%{$keyword}%"));
                });
            })
            ->orderByDesc('publication_year')
            ->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();

        $availableYears = Publication::published()
            ->distinct()
            ->orderByDesc('publication_year')
            ->pluck('publication_year');

        $publicationTypes = PublicationType::cases();

        return view('public.publications.index', compact(
            'publications',
            'availableYears',
            'publicationTypes',
            'type',
            'year',
            'keyword',
        ));
    }

    public function show(string $slug): View
    {
        $publication = Publication::published()
            ->withTranslationsForLocale()
            ->where('slug', $slug)
            ->with('authors')
            ->firstOrFail();

        return view('public.publications.show', compact('publication'));
    }
}
