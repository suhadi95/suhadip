<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CurriculumVitaeService;
use Illuminate\View\View;

class CurriculumVitaeController extends Controller
{
    public function __invoke(CurriculumVitaeService $cvService): View
    {
        return view('public.cv', $cvService->build());
    }
}
