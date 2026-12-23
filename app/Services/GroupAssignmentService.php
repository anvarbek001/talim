<?php

namespace App\Services;

use App\Jobs\SendStudentTelegramMessage;
use App\Models\Group;
use App\Models\GroupAssignment;
use App\Models\GroupMember;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * Guruhga muddatli test (uyga vazifa) berish, kim topshirgani va guruh
 * analitikasi (o'rtacha natija, eng ko'p xato qilingan savollar).
 */
class GroupAssignmentService
{
    public function __construct(protected StudentTestService $studentTestServ) {}

    /**
     * O'qituvchining guruhga berish mumkin bo'lgan testlari: "tur:id" => nom.
     *
     * @return Collection<string, string>
     */
    public function assignableTestsFor(User $teacher): Collection
    {
        $labels = [
            'topic' => __('Mavzu testi'),
            'dtm' => __('DTM'),
            'sertifikat' => __('Sertifikat'),
            'language_exam' => __('Til imtihoni'),
        ];

        return collect(StudentTestService::TYPE_MAP)
            ->flatMap(fn (string $class, string $type) => $class::where('user_id', $teacher->id)
                ->latest()
                ->get(['id', 'title'])
                ->mapWithKeys(fn (Model $test) => ["{$type}:{$test->id}" => $labels[$type].' — '.$test->title]));
    }

    public function assign(Group $group, string $testKey, Carbon $dueAt, User $teacher): GroupAssignment
    {
        [$type, $id] = array_pad(explode(':', $testKey, 2), 2, null);
        $class = StudentTestService::TYPE_MAP[$type] ?? null;
        $testable = $class ? $class::find((int) $id) : null;

        if (! $testable || (int) $testable->user_id !== (int) $teacher->id) {
            throw ValidationException::withMessages(['test' => __("Faqat o'zingiz tuzgan testni guruhga bera olasiz.")]);
        }

        $assignment = GroupAssignment::updateOrCreate(
            ['group_id' => $group->id, 'testable_type' => $class, 'testable_id' => $testable->id],
            ['assigned_by' => $teacher->id, 'due_at' => $dueAt, 'reminder_sent_at' => null],
        );

        if ($assignment->wasRecentlyCreated) {
            $this->notifyMembers($group, __("📚 <b>Yangi vazifa</b>\n:group guruhi: «:test»\nMuddat: :due\n\n:url", [
                'group' => TelegramBotService::escape($group->name),
                'test' => TelegramBotService::escape($testable->title),
                'due' => $dueAt->format('d.m.Y H:i'),
                'url' => $this->startUrl($assignment),
            ]));
        }

        return $assignment;
    }

    /**
     * Guruh vazifalari va har biri bo'yicha a'zolarning holati.
     *
     * @return Collection<int, array{assignment: GroupAssignment, submitted: Collection<int, TestAttempt>, pending: Collection<int, User>, averagePercent: ?int}>
     */
    public function progressFor(Group $group): Collection
    {
        $assignments = $group->assignments()->with('testable')->orderBy('due_at')->get()
            ->filter(fn (GroupAssignment $assignment) => $assignment->testable !== null);
        $members = $group->members;
        $attempts = $this->submittedAttempts($assignments, $members->pluck('id'));

        return $assignments->map(function (GroupAssignment $assignment) use ($members, $attempts) {
            $submitted = $attempts->get($this->key($assignment->testable_type, $assignment->testable_id), collect())->keyBy('user_id');
            $percents = $submitted->map(fn (TestAttempt $attempt) => $this->percent($attempt))->filter(fn ($percent) => $percent !== null);

            return [
                'assignment' => $assignment,
                'submitted' => $submitted,
                'pending' => $members->reject(fn (User $member) => $submitted->has($member->id))->values(),
                'averagePercent' => $percents->isEmpty() ? null : (int) round($percents->avg()),
            ];
        })->values();
    }

    /**
     * Har bir a'zo bo'yicha: nechta vazifa topshirilgan va o'rtacha natija.
     *
     * @param  Collection<int, array{assignment: GroupAssignment, submitted: Collection<int, TestAttempt>}>  $progress
     * @return Collection<int, array{member: User, done: int, total: int, averagePercent: ?int}>
     */
    public function memberSummary(Group $group, Collection $progress): Collection
    {
        return $group->members->map(function (User $member) use ($progress) {
            $attempts = $progress->map(fn (array $row) => $row['submitted']->get($member->id))->filter();
            $percents = $attempts->map(fn (TestAttempt $attempt) => $this->percent($attempt))->filter(fn ($percent) => $percent !== null);

            return [
                'member' => $member,
                'done' => $attempts->count(),
                'total' => $progress->count(),
                'averagePercent' => $percents->isEmpty() ? null : (int) round($percents->avg()),
            ];
        })->sortBy(fn (array $row) => $row['averagePercent'] ?? -1)->values();
    }

    /**
     * Guruh a'zolari vazifalarda eng ko'p xato qilgan savollar.
     *
     * @return Collection<int, array{question: Model, test: string, wrong: int, total: int, wrongPercent: int}>
     */
    public function hardestQuestions(Group $group, int $limit = 10): Collection
    {
        $assignments = $group->assignments()->with('testable')->get()
            ->filter(fn (GroupAssignment $assignment) => $assignment->testable !== null);
        $attemptIds = $this->submittedAttempts($assignments, $group->members->pluck('id'))->flatten()->pluck('id');

        if ($attemptIds->isEmpty()) {
            return collect();
        }

        $rows = TestAttemptAnswer::query()
            ->whereIn('test_attempt_id', $attemptIds)
            ->whereIn('questionable_type', ReviewService::QUESTION_TYPES)
            ->selectRaw('questionable_type, questionable_id, COUNT(*) as total, SUM(CASE WHEN score < max_score THEN 1 ELSE 0 END) as wrong')
            ->groupBy('questionable_type', 'questionable_id')
            ->havingRaw('SUM(CASE WHEN score < max_score THEN 1 ELSE 0 END) > 0')
            ->orderByDesc('wrong')
            ->limit($limit)
            ->get();

        $questions = $rows->groupBy('questionable_type')->flatMap(
            fn (Collection $typeRows, string $class) => $class::whereIn('id', $typeRows->pluck('questionable_id'))->get()->keyBy(fn (Model $question) => $class.':'.$question->id)
        );
        $testTitles = $assignments->mapWithKeys(fn (GroupAssignment $assignment) => [$this->key($assignment->testable_type, $assignment->testable_id) => $assignment->testable->title]);

        return $rows->map(function (TestAttemptAnswer $row) use ($questions, $testTitles) {
            $question = $questions->get($row->questionable_type.':'.$row->questionable_id);

            if (! $question) {
                return null;
            }

            [$testClass, $column] = TestQuestionImageService::QUESTION_TABLES[$row->questionable_type];

            return [
                'question' => $question,
                'test' => $testTitles->get($this->key($testClass, (int) $question->{$column}), ''),
                'wrong' => (int) $row->wrong,
                'total' => (int) $row->total,
                'wrongPercent' => (int) round($row->wrong / max(1, $row->total) * 100),
            ];
        })->filter()->values();
    }

    /**
     * O'quvchining ochiq guruhlaridagi vazifalar — o'z natijasi bilan, muddati bo'yicha.
     *
     * @return Collection<int, array{assignment: GroupAssignment, attempt: ?TestAttempt, type: string}>
     */
    public function forStudent(User $student): Collection
    {
        $groupIds = GroupMember::where('user_id', $student->id)->pluck('group_id');

        $assignments = GroupAssignment::whereIn('group_id', $groupIds)
            ->with(['testable', 'group.teacher'])
            ->orderBy('due_at')
            ->get()
            ->filter(fn (GroupAssignment $assignment) => $assignment->testable !== null && ! $assignment->group->isLocked());

        $attempts = $this->submittedAttempts($assignments, collect([$student->id]));

        return $assignments->map(fn (GroupAssignment $assignment) => [
            'assignment' => $assignment,
            'attempt' => $attempts->get($this->key($assignment->testable_type, $assignment->testable_id))?->first(),
            'type' => $this->studentTestServ->typeOf($assignment->testable),
        ])->values();
    }

    /**
     * Guruhga vazifa qilib berilgan test shu guruh a'zosi uchun bepul ochiq.
     */
    public function grantsAccess(User $user, Model $testable): bool
    {
        return GroupAssignment::where('testable_type', $testable::class)
            ->where('testable_id', $testable->id)
            ->whereIn('group_id', GroupMember::where('user_id', $user->id)->select('group_id'))
            ->with('group.teacher')
            ->get()
            ->contains(fn (GroupAssignment $assignment) => ! $assignment->group->isLocked());
    }

    /**
     * Muddati 24 soat ichida tugaydigan vazifalar bo'yicha topshirmaganlarga bir marta eslatma.
     */
    public function sendDueReminders(): int
    {
        $sent = 0;

        GroupAssignment::whereNull('reminder_sent_at')
            ->whereBetween('due_at', [now(), now()->addDay()])
            ->with(['testable', 'group.members', 'group.teacher'])
            ->get()
            ->each(function (GroupAssignment $assignment) use (&$sent) {
                $assignment->update(['reminder_sent_at' => now()]);

                if (! $assignment->testable || $assignment->group->isLocked()) {
                    return;
                }

                $submittedIds = $this->submittedAttempts(collect([$assignment]), $assignment->group->members->pluck('id'))
                    ->flatten()->pluck('user_id');
                $text = __("⏰ <b>Eslatma</b>: «:test» vazifasining muddati :due da tugaydi.\n\n:url", [
                    'test' => TelegramBotService::escape($assignment->testable->title),
                    'due' => $assignment->due_at->format('d.m.Y H:i'),
                    'url' => $this->startUrl($assignment),
                ]);

                $assignment->group->members
                    ->reject(fn (User $member) => $submittedIds->contains($member->id))
                    ->filter(fn (User $member) => $member->telegram_chat_id !== null)
                    ->each(function (User $member) use ($text, &$sent) {
                        SendStudentTelegramMessage::dispatch($member->id, $text);
                        $sent++;
                    });
            });

        return $sent;
    }

    /**
     * Telegram xabaridagi havola: test POST bilan boshlanadi, shuning uchun guruhning vazifalar bo'limiga olib boradi.
     */
    public function startUrl(GroupAssignment $assignment): string
    {
        return route('groups.show', $assignment->group_id).'#vazifalar';
    }

    protected function notifyMembers(Group $group, string $text): void
    {
        $group->members()
            ->whereNotNull('telegram_chat_id')
            ->pluck('users.id')
            ->each(fn (int $userId) => SendStudentTelegramMessage::dispatch($userId, $text)->afterResponse());
    }

    /**
     * @param  Collection<int, GroupAssignment>  $assignments
     * @param  Collection<int, int>  $userIds
     * @return Collection<string, EloquentCollection<int, TestAttempt>>
     */
    protected function submittedAttempts(Collection $assignments, Collection $userIds): Collection
    {
        if ($assignments->isEmpty() || $userIds->isEmpty()) {
            return collect();
        }

        return TestAttempt::whereIn('user_id', $userIds)
            ->where('status', '!=', 'in_progress')
            ->where(function ($query) use ($assignments) {
                foreach ($assignments as $assignment) {
                    $query->orWhere(fn ($q) => $q->where('testable_type', $assignment->testable_type)->where('testable_id', $assignment->testable_id));
                }
            })
            ->get()
            ->groupBy(fn (TestAttempt $attempt) => $this->key($attempt->testable_type, $attempt->testable_id));
    }

    protected function percent(TestAttempt $attempt): ?int
    {
        return $attempt->max_score > 0 ? (int) round($attempt->score / $attempt->max_score * 100) : null;
    }

    protected function key(string $class, int $id): string
    {
        return $class.':'.$id;
    }
}
