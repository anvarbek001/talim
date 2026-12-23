<?php

namespace App\Http\Controllers;

use App\Models\Baho;
use App\Models\Dars;
use App\Models\Fan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FanController extends Controller
{
    /**
     * Fan joriy foydalanuvchiga tegishli ekanini tekshiradi.
     */
    private function ownFan(Fan $fan): Fan
    {
        abort_unless($fan->user_id === Auth::id(), 403);

        return $fan;
    }

    /**
     * Faqat joriy foydalanuvchining o'z guruhlariga ishora qiluvchi qoida.
     */
    private function ownGuruhRule(): array
    {
        return ['required', Rule::exists('guruhs', 'id')->where('user_id', Auth::id())];
    }

    public function store(Request $request)
    {
        $request->validate([
            'guruh_id' => $this->ownGuruhRule(),
            'title' => 'required',
            'desc' => 'nullable|string',
        ]);

        Fan::create([
            'user_id' => Auth::id(),
            'guruh_id' => $request->guruh_id,
            'title' => $request->title,
            'desc' => $request->desc ?? null,
        ]);

        return back()->with('success', __('Fan qo\'shildi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'guruh_id' => $this->ownGuruhRule(),
            'title' => 'required',
            'desc' => 'nullable|string',
        ]);

        $fan = Fan::where(['id' => $id, 'user_id' => Auth::id()])->first();

        if (! $fan) {
            return back()->with('error', __("Ma'lumot topilmadi"));
        }

        $fan->update([
            'guruh_id' => $request->guruh_id,
            'title' => $request->title,
            'desc' => $request->desc,
        ]);

        return back()->with('success', __('Muvaffaqiyatli tahrirlandi'));
    }

    public function destroy($id)
    {
        if (! $id) {
            return back()->with('error', __('id topilmadi'));
        }

        $fan = Fan::where(['id' => $id, 'user_id' => Auth::id()])->first();

        if (! $fan) {
            return back()->with('error', __("Ma'lumot topilmadi"));
        }

        $fan->delete();

        return back()->with('success', __("Muvaffaqiyatli o'chirildi"));
    }

    public function show(Request $request, Fan $fan)
    {
        $this->ownFan($fan);

        $fan->load(['user', 'guruh.course']);

        $students = $fan->guruh
            ? $fan->guruh->students()->orderBy('name')->get()
            : collect();

        $darslar = Dars::where('fan_id', $fan->id)->orderBy('id')->get();

        $activeDars = $darslar->firstWhere('id', (int) $request->query('dars')) ?? $darslar->last();

        // $matrix[student_id][dars_id] => Baho
        $matrix = Baho::where('fan_id', $fan->id)
            ->get()
            ->groupBy('student_id')
            ->map(fn ($rows) => $rows->keyBy('dars_id'));

        return view('universities.darses.show', compact('fan', 'students', 'darslar', 'activeDars', 'matrix'));
    }

    public function darsQoshish(Request $request, Fan $fan)
    {
        $this->ownFan($fan);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'nullable|string',
        ]);

        abort_if(! $fan->guruh, 404);

        $dars = Dars::create([
            'user_id' => Auth::id(),
            'course_id' => $fan->guruh->course_id,
            'guruh_id' => $fan->guruh_id,
            'fan_id' => $fan->id,
            'title' => $data['title'],
            'desc' => $data['desc'] ?? null,
        ]);

        // yangi dars darrov baholash uchun ochiladi
        return redirect()
            ->route('fans.show', ['fan' => $fan->id, 'dars' => $dars->id])
            ->with('success', __("Dars qo'shildi"));
    }

    public function darsOchirish(Dars $dars)
    {
        abort_unless($dars->fan && $dars->fan->user_id === Auth::id(), 403);

        DB::transaction(function () use ($dars) {
            Baho::where('dars_id', $dars->id)->delete(); // baholar FK sabab avval o'chadi
            $dars->delete();
        });

        return redirect()->route('fans.show', $dars->fan_id)->with('success', __("Dars o'chirildi"));
    }

    public function bahoSaqlash(Request $request, Fan $fan)
    {
        $this->ownFan($fan);

        $data = $request->validate([
            'dars_id' => ['required', Rule::exists('dars', 'id')->where('fan_id', $fan->id)],
            'bahos' => ['nullable', 'array'],
            'bahos.*' => ['nullable', 'integer', 'between:2,5'],
        ]);

        $dars = Dars::where('fan_id', $fan->id)->findOrFail($data['dars_id']);

        if (! $dars->isGradable()) {
            return redirect()
                ->route('fans.show', ['fan' => $fan->id, 'dars' => $dars->id])
                ->withErrors(['dars_id' => "Bu darsga baho qo'yish vaqti tugagan (".$dars->gradingDeadline()->format('d.m.Y H:i').' da yopilgan).']);
        }

        $guruh = $fan->guruh;
        abort_if(! $guruh, 404);

        $studentIds = $guruh->students()->pluck('id')->all();

        // Mavjud baholar bitta so'rovda olinadi; yangilari bitta INSERT bilan,
        // o'chiriladiganlari bitta DELETE bilan — talaba boshiga 2 ta so'rov emas.
        $existing = Baho::where('dars_id', $dars->id)->get()->keyBy('student_id');
        $now = now();
        $attributes = [
            'user_id' => Auth::id(),
            'course_id' => $guruh->course_id,
            'guruh_id' => $guruh->id,
            'fan_id' => $fan->id,
        ];

        DB::transaction(function () use ($data, $studentIds, $existing, $dars, $attributes, $now) {
            $deleteIds = [];
            $insertRows = [];

            foreach ($data['bahos'] ?? [] as $studentId => $value) {
                $studentId = (int) $studentId;

                if (! in_array($studentId, $studentIds, true)) {
                    continue;
                }

                $current = $existing->get($studentId);

                if ($value === null || $value === '') {
                    if ($current) {
                        $deleteIds[] = $current->id;
                    }

                    continue;
                }

                if ($current) {
                    if ((int) $current->baho !== (int) $value) {
                        $current->update($attributes + ['baho' => $value]);
                    }

                    continue;
                }

                $insertRows[] = $attributes + [
                    'dars_id' => $dars->id,
                    'student_id' => $studentId,
                    'baho' => (int) $value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($deleteIds) {
                Baho::whereKey($deleteIds)->delete();
            }

            if ($insertRows) {
                Baho::insert($insertRows);
            }
        });

        return redirect()
            ->route('fans.show', ['fan' => $fan->id, 'dars' => $data['dars_id']])
            ->with('success', __('Baholar saqlandi'));
    }
}
