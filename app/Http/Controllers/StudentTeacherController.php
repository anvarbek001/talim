<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\User;
use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * O'quvchi paneli → "O'qituvchilar": o'qituvchilar ro'yxati va oylik obunani shu yerdan sotib olish.
 */
class StudentTeacherController extends Controller
{
    public function index(Request $request, SearchService $searchServ): View
    {
        $search = trim((string) $request->query('q', ''));

        $teachers = User::role('teacher')
            ->whereNull('university_id')
            ->when($search !== '', fn ($query) => $query->whereIn('id', $searchServ->filter(
                User::role('teacher')->whereNull('university_id')->pluck('name', 'id'),
                $search,
                fn (string $name): string => $name,
            )->keys()))
            ->withCount(['sections', 'books', 'topicTests'])
            ->orderByDesc('subscription_price')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $subscriptions = Purchase::where('user_id', $request->user()->id)
            ->where('purchasable_type', User::class)
            ->whereIn('purchasable_id', $teachers->pluck('id'))
            ->get()
            ->keyBy('purchasable_id');

        return view('student.teachers.index', [
            'teachers' => $teachers,
            'subscriptions' => $subscriptions,
            'balance' => (int) $request->user()->balance,
            'search' => $search,
        ]);
    }
}
