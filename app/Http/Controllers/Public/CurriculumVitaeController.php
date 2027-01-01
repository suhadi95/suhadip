<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CurriculumVitaeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurriculumVitaeController extends Controller
{
    public function __invoke(Request $request, CurriculumVitaeService $cvService): View
    {
        $requestedMode = $request->query('mode');
        $mode = $cvService->resolveMode(is_string($requestedMode) ? $requestedMode : null);

        return view('public.cv', $cvService->build($mode));
    }
}
