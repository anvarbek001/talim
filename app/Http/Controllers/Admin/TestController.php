<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\DtmTestService;
use App\Services\LanguageExamTestService;
use App\Services\SertifikatTestService;
use App\Services\TopicTestService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class TestController extends Controller implements HasMiddleware
{
    public function __construct(
        protected TopicTestService $topicTestServ,
        protected DtmTestService $dtmTestServ,
        protected SertifikatTestService $sertifikatTestServ,
        protected LanguageExamTestService $languageExamTestServ,
    ) {}

    public static function middleware(): array
    {
        return ['auth', 'admin'];
    }

    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'teacher_id' => $request->query('teacher'),
        ];

        $topicTests = $this->topicTestServ->all($filters + ['page_name' => 'topic_page']);
        $dtmTests = $this->dtmTestServ->all($filters + ['page_name' => 'dtm_page']);
        $sertifikatTests = $this->sertifikatTestServ->all($filters + ['page_name' => 'sertifikat_page']);
        $languageExamTests = $this->languageExamTestServ->all($filters + ['page_name' => 'language_exam_page']);

        $teachers = User::where(fn ($query) => $query
            ->whereHas('topicTests')
            ->orWhereHas('dtmTests')
            ->orWhereHas('sertifikatTests')
            ->orWhereHas('languageExamTests')
        )->orderBy('name')->get(['id', 'name']);

        $lists = ['topic' => $topicTests, 'dtm' => $dtmTests, 'sertifikat' => $sertifikatTests, 'language-exam' => $languageExamTests];
        $type = $request->query('type');

        // Tur tanlanmagan bo'lsa, natijasi bor birinchi tur ochiladi (masalan, qidiruvda).
        if (! is_string($type) || ! isset($lists[$type])) {
            $type = collect($lists)->search(fn (LengthAwarePaginator $tests) => $tests->total() > 0) ?: 'topic';
        }

        return view('admin.tests.index', compact('lists', 'type', 'teachers'));
    }

    public function destroyTopic(TopicTest $topicTest): RedirectResponse
    {
        try {
            $this->topicTestServ->delete($topicTest);
        } catch (Exception $e) {
            return back(fallback: route('admin.tests.index'))->with('error', $e->getMessage());
        }

        return back(fallback: route('admin.tests.index'))->with('success', __("Mavzu testi o'chirildi"));
    }

    public function destroyDtm(DtmTest $dtmTest): RedirectResponse
    {
        try {
            $this->dtmTestServ->delete($dtmTest);
        } catch (Exception $e) {
            return back(fallback: route('admin.tests.index'))->with('error', $e->getMessage());
        }

        return back(fallback: route('admin.tests.index'))->with('success', __("DTM testi o'chirildi"));
    }

    public function destroySertifikat(SertifikatTest $sertifikatTest): RedirectResponse
    {
        try {
            $this->sertifikatTestServ->delete($sertifikatTest);
        } catch (Exception $e) {
            return back(fallback: route('admin.tests.index'))->with('error', $e->getMessage());
        }

        return back(fallback: route('admin.tests.index'))->with('success', __("Sertifikat testi o'chirildi"));
    }

    public function destroyLanguageExam(LanguageExamTest $languageExamTest): RedirectResponse
    {
        try {
            $this->languageExamTestServ->delete($languageExamTest);
        } catch (Exception $e) {
            return back(fallback: route('admin.tests.index'))->with('error', $e->getMessage());
        }

        return back(fallback: route('admin.tests.index'))->with('success', __("Til imtihoni o'chirildi"));
    }
}
