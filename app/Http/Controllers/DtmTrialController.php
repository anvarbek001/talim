<?php

namespace App\Http\Controllers;

use App\Models\DtmTest;
use App\Services\PublicCatalogService;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Ochiq "DTM sinov testi" sahifasi — bepul (narxi 0) DTM testlari
 * ro'yxati. Mehmon ro'yxatdan o'tib boshlaydi; natija sahifasida fanlar
 * kesimida tahlil (zaif fanlar) chiqadi (qarang: StudentTestService::subjectBreakdown).
 */
class DtmTrialController extends Controller
{
    public function index(): View
    {
        $tests = Cache::remember('catalog:dtm-trial', now()->addMinutes(PublicCatalogService::CACHE_MINUTES), function () {
            return DtmTest::query()
                ->where('price', '<=', 0)
                ->whereHas('questions')
                ->with(['block1Science:id,title', 'block2Science:id,title', 'user:id,name'])
                ->withCount('questions')
                ->latest('id')
                ->get();
        });

        return view('dtm-trial.index', [
            'tests' => $tests,
            'mandatorySubjects' => DtmTest::MANDATORY_SUBJECTS,
        ]);
    }
}
