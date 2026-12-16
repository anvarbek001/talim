<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Services\ReferenceDataService;
use App\Services\SectionService;
use App\Services\TopicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function __construct(
        protected TopicService $topicServ,
        protected SectionService $sectionServ,
        protected ReferenceDataService $referenceDataServ,
    ) {}

    /**
     * "Bo'lim va mavzular" sahifasi: yaratish formasi va fanlar bo'yicha guruhlangan ro'yxat.
     */
    public function index(): View
    {
        return view('topics.index', [
            'sciences' => $this->referenceDataServ->sciences(),
            'grades' => $this->referenceDataServ->grades(),
            'sections' => $this->sectionServ->all(),
            'topics' => $this->topicServ->all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all());
        $this->topicServ->update($request->all(), $id);

        return redirect()->route('topics.index')->with('success', __('Mavzu tahrirlandi'));
    }

    public function delete(Topic $topic)
    {
        $this->topicServ->delete($topic);

        return redirect()->route('topics.index')->with('success', __("Mavzu o'chirildi"));
    }
}
