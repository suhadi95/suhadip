<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\GlobalSearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request, GlobalSearchService $searchService): View
    {
        $rawQuery = $request->string('q')->toString();
        $category = $request->string('category')->toString();

        $results = $searchService->search($rawQuery, $category, app()->getLocale());

        return view('public.search.index', [
            'query' => $results['query'],
            'activeCategory' => $results['active_category'],
            'totalResults' => $results['total'],
            'counts' => $results['counts'],
            'groups' => $results['groups'],
            'minQueryLength' => GlobalSearchService::MIN_QUERY_LENGTH,
        ]);
    }
}
