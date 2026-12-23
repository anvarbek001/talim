<?php

namespace App\Http\Controllers;

use App\Models\ReviewItem;
use App\Services\ContentProtection;
use App\Services\LearningActivityService;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

/**
 * "Xatolar ustida ishlash": muddati kelgan xato savollar birma-bir qayta beriladi.
 */
class StudentReviewController extends Controller
{
    public function __construct(
        protected ReviewService $reviewServ,
        protected LearningActivityService $activityServ,
        protected ContentProtection $protection,
    ) {}

    public function index(): Response
    {
        $userId = Auth::id();

        return response()
            ->view('student.review.index', [
                'item' => $this->reviewServ->nextDue($userId),
                'dueCount' => $this->reviewServ->dueCount($userId),
                'totalCount' => $this->reviewServ->totalCount($userId),
                'upcoming' => $this->reviewServ->nextUpcoming($userId),
                'activity' => $this->activityServ->summary($userId),
                'lastResult' => session('review_result'),
                'isProtected' => true,
                'watermark' => $this->protection->watermarkFor(Auth::user()),
            ])
            ->withHeaders($this->protection->responseHeaders());
    }

    public function answer(Request $request, ReviewItem $reviewItem): RedirectResponse
    {
        abort_unless((int) $reviewItem->user_id === (int) Auth::id(), 403);

        $optionId = (int) $request->validate(['option_id' => ['required', 'integer']])['option_id'];

        $reviewItem->load('questionable.options');

        if (! $reviewItem->questionable) {
            $reviewItem->delete();

            return redirect()->route('student-review.index');
        }

        $question = $reviewItem->questionable;
        abort_unless($question->options->contains('id', $optionId), 422);

        $result = $this->reviewServ->answer($reviewItem, $optionId);

        return redirect()->route('student-review.index')->with('review_result', [
            'correct' => $result['correct'],
            'mastered' => $result['mastered'],
            'question' => $question->question,
            'chosen' => $question->options->firstWhere('id', $optionId)?->option_text,
            'answer' => $question->options->firstWhere('id', $result['correctOptionId'])?->option_text,
            'nextDueAt' => $result['nextDueAt']?->toIso8601String(),
        ]);
    }
}
