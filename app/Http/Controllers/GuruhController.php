<?php

namespace App\Http\Controllers;

use App\Imports\StudentsImport;
use App\Models\Baho;
use App\Models\Course;
use App\Models\Guruh;
use App\Models\Student;
use App\Support\SafeOfficeUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class GuruhController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        // Har guruh kartasida faqat soni va 5 ta avatar ko'rsatiladi — barcha
        // talabalarni yuklash o'rniga soni hisoblanadi va 5 tasi olinadi.
        $guruhs = Guruh::where('user_id', Auth::id())
            ->with(['user', 'course', 'students' => fn ($query) => $query->select(['id', 'guruh_id', 'name', 'photo'])->orderByDesc('id')->limit(5)])
            ->withCount('students')
            ->get();

        return view('universities.guruhs.index', compact('courses', 'guruhs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'title' => 'required',
        ]);

        Guruh::create([
            'user_id' => Auth::id(),
            'course_id' => $request->course_id,
            'title' => $request->title,
        ]);

        return redirect()->route('guruhs.index')->with('success', __("Guruh qo'shildi"));
    }

    public function edit($id)
    {
        if (! $id) {
            return back()->with('error', __('id topilmadi'));
        }

        $guruh = Guruh::where(['user_id' => Auth::id(), 'id' => $id])->first();

        if (! $guruh) {
            return back()->with('error', __('Guruh topilmadi'));
        }

        $courses = Course::all();

        return view('universities.guruhs.edit', compact('guruh', 'courses'));
    }

    public function update(Request $request, Guruh $guruh)
    {
        abort_unless($guruh->user_id === Auth::id(), 403);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
        ]);

        $guruh->update($request->only('course_id', 'title'));

        return redirect()->route('guruhs.index')->with('success', __('Guruh yangilandi'));
    }

    public function destroy($id)
    {
        if (! $id) {
            return back()->with('error', __('id topilmadi'));
        }

        $guruh = Guruh::where(['user_id' => Auth::id(), 'id' => $id])->first();

        if (! $guruh) {
            return back()->with('error', __('Guruh topilmadi'));
        }

        $studentsCount = Student::where('guruh_id', $guruh->id)->count();

        if ($studentsCount > 0) {
            return back()->with('error', "Bu guruhda {$studentsCount} ta o'quvchi bor. Avval ularni boshqa guruhga o'tkazing yoki o'chiring.");
        }

        $guruh->delete();

        return redirect()->route('guruhs.index')->with('success', __('Guruh o\'chirildi'));
    }

    public function showStudents($id)
    {
        if (! $id) {
            return back()->with('error', __('id topilmadi'));
        }

        $guruh = Guruh::where(['user_id' => Auth::id(), 'id' => $id])->with(['course'])->first();

        if (! $guruh) {
            return back()->with('error', __('Guruh topilmadi'));
        }

        $students = Student::where(['user_id' => Auth::id(), 'course_id' => $guruh->course_id, 'guruh_id' => $guruh->id])->with(['course', 'guruh'])->orderBy('id', 'DESC')->paginate(20);

        $gradeData = Baho::with(['fan:id,title', 'dars:id,title,created_at'])
            ->whereIn('student_id', $students->pluck('id'))
            ->whereNotNull('baho')
            ->get()
            ->groupBy('student_id')
            ->map(function ($rows) {
                return [
                    'avg' => round($rows->avg('baho'), 1),
                    'count' => $rows->count(),
                    'fans' => $rows->groupBy('fan_id')->map(function ($items) {
                        return [
                            'fan' => $items->first()->fan->title ?? '—',
                            'avg' => round($items->avg('baho'), 1),
                            'count' => $items->count(),
                            'grades' => $items->sortBy('dars_id')->map(fn ($b) => [
                                'dars' => $b->dars->title ?? '—',
                                'baho' => $b->baho,
                                'date' => optional($b->dars?->created_at)->format('d.m.Y'),
                            ])->values(),
                        ];
                    })->values(),
                ];
            });

        return view('universities.guruhs.showStudents', compact('guruh', 'students', 'gradeData'));
    }

    public function importStudents(Request $request, $guruhId)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        $guruh = Guruh::where(['user_id' => Auth::id(), 'id' => $guruhId])->first();

        if (! $guruh) {
            return back()->with('error', __('Guruh topilmadi'));
        }

        SafeOfficeUpload::ensureSafe($request->file('excel_file'), 'excel_file', ['xlsx', 'xls']);

        try {
            Excel::import(
                new StudentsImport($guruh->id, $guruh->course_id),
                $request->file('excel_file'),
                null,
                SafeOfficeUpload::excelReaderType($request->file('excel_file'))
            );
        } catch (ValidationException $e) {
            $failures = $e->failures();
            $messages = collect($failures)->map(function ($failure) {
                return $failure->row().'-qator: '.implode(', ', $failure->errors());
            })->implode(' | ');

            return back()->with('error', 'Import xatoliklari: '.$messages);
        }

        return back()->with('success', __('O\'quvchilar muvaffaqiyatli import qilindi'));
    }

    public function studentsDestroy(Student $student)
    {
        if (! $student) {
            return back()->with('error', __('Student topilmadi'));
        }

        if ($student->user_id === Auth::id()) {

            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }

            $student->delete();

            return back()->with('success', __('O\'quvchi muvaffaqiyatli o\'chirildi'));
        } else {
            return back()->with('error', __('O\'quvchini o\'chirish huquqiga ega emassiz'));
        }
    }
}
