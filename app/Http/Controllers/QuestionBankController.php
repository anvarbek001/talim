<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\TopicTest;
use App\Services\QuestionBankService;
use App\Services\ReferenceDataService;
use App\Services\TopicService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Savollar bazasi — o'qituvchilar bir-birining ochiq mavzu testlaridan nusxa oladi.
 */
class QuestionBankController extends Controller
{
    public function __construct(
        protected QuestionBankService $bankServ,
        protected ReferenceDataService $referenceDataServ,
        protected TopicService $topicServ,
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'q' => (string) $request->query('q', ''),
            'science_id' => (int) $request->query('science_id', 0),
            'grade_id' => (int) $request->query('grade_id', 0),
        ];

        return view('question-bank.index', [
            'tests' => $this->bankServ->sharedTests(Auth::user(), $filters),
            'filters' => $filters,
            'sciences' => $this->referenceDataServ->sciences(),
            'grades' => $this->referenceDataServ->grades(),
        ]);
    }

    public function show(TopicTest $topicTest): View
    {
        abort_unless($topicTest->is_shared || (int) $topicTest->user_id === (int) Auth::id(), 404);

        $topicTest->load(['user:id,name', 'science:id,title', 'grade:id,title', 'questions.options']);

        return view('question-bank.show', [
            'test' => $topicTest,
            'topics' => $this->topicServ->all(),
        ]);
    }

    public function copy(Request $request, TopicTest $topicTest): RedirectResponse
    {
        $topicId = $request->validate(['topic_id' => ['required', 'integer']], [], ['topic_id' => 'mavzu'])['topic_id'];
        $topic = Topic::where('user_id', Auth::id())->findOrFail($topicId);

        try {
            $copy = $this->bankServ->copy($topicTest, $topic, Auth::user());
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        return redirect()->route('tests.index')->with('success', __('«:title» testi :count ta savol bilan nusxalandi.', [
            'title' => $copy->title,
            'count' => $topicTest->questions->count(),
        ]));
    }

    public function toggleShare(TopicTest $topicTest): RedirectResponse
    {
        try {
            $isShared = $this->bankServ->toggleShare($topicTest, Auth::user());
        } catch (Exception $e) {
            abort($e->getCode() ?: 500, $e->getMessage());
        }

        return back()->with('success', $isShared
            ? __("Test savollar bazasida ochiq — boshqa o'qituvchilar undan nusxa ola oladi.")
            : __('Test savollar bazasidan olindi.'));
    }
}
