<?php

use App\Jobs\SendStudentTelegramMessage;
use App\Models\DailyActivity;
use App\Models\Grade;
use App\Models\Group;
use App\Models\GroupAssignment;
use App\Models\ReviewItem;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\LearningActivityService;
use App\Services\ReviewService;
use App\Services\TelegramBotService;
use App\Services\TelegramUpdateHandler;
use App\Services\TopicTestService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    config([
        'services.telegram.bot_token' => 'test-token',
        'services.telegram.bot_username' => 'darsqil_test_bot',
    ]);

    Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => []])]);
});

function learnTopicTest(User $teacher, int $price = 0): TopicTest
{
    $science = Science::firstOrCreate(['title' => 'Matematika'], ['icon' => 'bi-calculator', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '5-sinf']);
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Algebra', 'description' => null, 'price' => $price]);
    $topic = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => "Qo'shish", 'description' => null]);

    return app(TopicTestService::class)->create([
        'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'topic_id' => $topic->id,
        'title' => "Qo'shish testi", 'duration_minutes' => 20,
        'questions' => [
            ['text' => '2 + 2 nechchiga teng?', 'options' => [['text' => '3'], ['text' => '4']], 'correct' => 1],
            ['text' => '3 + 3 nechchiga teng?', 'options' => [['text' => '6'], ['text' => '7']], 'correct' => 0],
        ],
    ], $teacher->id);
}

/**
 * 1-savolga to'g'ri, 2-savolga xato javob beradi.
 */
function learnSubmit(User $student, TopicTest $test): TestAttempt
{
    test()->actingAs($student)->post(route('student-tests.start', ['topic', $test->id]))->assertRedirect();
    $attempt = TestAttempt::where('user_id', $student->id)->latest('id')->firstOrFail();
    $questions = $test->questions()->with('options')->get();

    test()->actingAs($student)->post(route('student-tests.submit', $attempt), ['answers' => [
        $questions[0]->id => $questions[0]->options->firstWhere('is_correct', true)->id,
        $questions[1]->id => $questions[1]->options->firstWhere('is_correct', false)->id,
    ]]);

    return $attempt->refresh();
}

function learnGroup(User $teacher, User ...$members): Group
{
    $group = Group::create(['teacher_id' => $teacher->id, 'name' => '7-A']);
    foreach ($members as $member) {
        $group->groupMembers()->create(['user_id' => $member->id, 'joined_at' => now()]);
    }

    return $group;
}

test('submitting a test counts toward the daily goal and queues wrong answers for review', function () {
    $student = User::factory()->student()->create();
    $test = learnTopicTest(User::factory()->teacher()->create());

    learnSubmit($student, $test);

    $wrongQuestion = $test->questions()->orderBy('order')->get()[1];

    expect(DailyActivity::where('user_id', $student->id)->value('questions_count'))->toBe(2)
        ->and(ReviewItem::where('user_id', $student->id)->count())->toBe(1)
        ->and(ReviewItem::where('user_id', $student->id)->first()->questionable_id)->toBe($wrongQuestion->id)
        ->and(ReviewItem::first()->due_at->isTomorrow())->toBeTrue();
});

test('authors previewing their own test do not get review items', function () {
    $teacher = User::factory()->teacher()->create();
    learnSubmit($teacher, learnTopicTest($teacher));

    expect(ReviewItem::count())->toBe(0)->and(DailyActivity::count())->toBe(0);
});

test('review answers move the question between leitner boxes until it is mastered', function () {
    $student = User::factory()->student()->create();
    $test = learnTopicTest(User::factory()->teacher()->create());
    learnSubmit($student, $test);
    $item = ReviewItem::firstOrFail();
    $question = $item->questionable()->with('options')->first();
    $right = $question->options->firstWhere('is_correct', true)->id;
    $wrong = $question->options->firstWhere('is_correct', false)->id;

    $this->travel(1)->days();
    $this->actingAs($student)->get(route('student-review.index'))->assertOk()->assertSee('3 + 3 nechchiga teng?');

    $this->actingAs($student)->post(route('student-review.answer', $item), ['option_id' => $right])->assertRedirect(route('student-review.index'));
    expect($item->refresh()->box)->toBe(2)->and($item->due_at->toDateString())->toBe(now()->addDays(3)->toDateString());

    $this->actingAs($student)->post(route('student-review.answer', $item), ['option_id' => $wrong]);
    expect($item->refresh()->box)->toBe(1)->and($item->wrong_count)->toBe(2);

    foreach (range(1, 5) as $step) {
        $this->actingAs($student)->post(route('student-review.answer', $item), ['option_id' => $right]);
    }

    expect(ReviewItem::find($item->id))->toBeNull();
    $this->actingAs($student)->get(route('student-review.index'))->assertOk()->assertSee(__("Takrorlash uchun savol yo'q"));
});

test('students cannot answer someone else\'s review item', function () {
    $owner = User::factory()->student()->create();
    learnSubmit($owner, learnTopicTest(User::factory()->teacher()->create()));
    $item = ReviewItem::firstOrFail();

    $this->actingAs(User::factory()->student()->create())
        ->post(route('student-review.answer', $item), ['option_id' => 1])
        ->assertForbidden();
});

test('the streak counts consecutive days that reached the daily goal', function () {
    $student = User::factory()->student()->create();
    foreach ([3 => 12, 2 => 10, 1 => 15] as $daysAgo => $count) {
        DailyActivity::create(['user_id' => $student->id, 'activity_date' => today()->subDays($daysAgo), 'questions_count' => $count]);
    }
    DailyActivity::create(['user_id' => $student->id, 'activity_date' => today()->subDays(6), 'questions_count' => 30]);

    $summary = app(LearningActivityService::class)->summary($student->id);

    expect($summary['streak'])->toBe(3)
        ->and($summary['bestStreak'])->toBe(3)
        ->and($summary['today'])->toBe(0)
        ->and($summary['goalReached'])->toBeFalse();

    app(LearningActivityService::class)->record($student->id, LearningActivityService::DAILY_GOAL);

    expect(app(LearningActivityService::class)->summary($student->id)['streak'])->toBe(4);
});

test('the student dashboard shows the daily goal, review queue and pending assignments', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $group = learnGroup($teacher, $student);
    $test = learnTopicTest($teacher);
    GroupAssignment::create(['group_id' => $group->id, 'testable_type' => TopicTest::class, 'testable_id' => $test->id, 'assigned_by' => $teacher->id, 'due_at' => now()->addDay()]);

    $this->actingAs($student)->get(route('student_dashboard'))
        ->assertOk()
        ->assertSee(__('Bugungi maqsad'))
        ->assertSee(__('Xatolar ustida ishlash'))
        ->assertSee(__('Vazifalarim'))
        ->assertSee("Qo'shish testi")
        ->assertSee(__("Telegram'ni ulash"));
});

test('a teacher assigns an own test to a group with a deadline and members are notified on telegram', function () {
    $teacher = User::factory()->teacher()->create();
    $linked = User::factory()->student()->create();
    $linked->forceFill(['telegram_chat_id' => 555])->save();
    $group = learnGroup($teacher, $linked, User::factory()->student()->create());
    $test = learnTopicTest($teacher);
    Bus::fake([SendStudentTelegramMessage::class]);

    $this->actingAs($teacher)->post(route('group-assignments.store', $group), [
        'test' => "topic:{$test->id}",
        'due_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
    ])->assertRedirect()->assertSessionHasNoErrors();

    expect(GroupAssignment::where('group_id', $group->id)->count())->toBe(1);
    Bus::assertDispatchedAfterResponseTimes(SendStudentTelegramMessage::class, 1);
    Bus::assertDispatchedAfterResponse(SendStudentTelegramMessage::class, fn (SendStudentTelegramMessage $job) => $job->userId === $linked->id && str_contains($job->text, "Qo'shish testi"));

    (new SendStudentTelegramMessage($linked->id, 'salom'))->handle(app(TelegramBotService::class));
    Http::assertSent(fn (Request $request) => $request['chat_id'] === 555 && $request['text'] === 'salom');

    $this->actingAs($teacher)->get(route('groups.show', $group))->assertOk()->assertSee(__('Vazifalar'))->assertSee('0/2');
});

test('teachers cannot assign tests they do not own and students cannot assign at all', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $group = learnGroup($teacher, $student);
    $foreignTest = learnTopicTest(User::factory()->teacher()->create());
    $payload = ['test' => "topic:{$foreignTest->id}", 'due_at' => now()->addDay()->format('Y-m-d\TH:i')];

    $this->actingAs($teacher)->post(route('group-assignments.store', $group), $payload)->assertSessionHasErrors('test');
    $this->actingAs($student)->post(route('group-assignments.store', $group), $payload)->assertForbidden();
    $this->actingAs(User::factory()->teacher()->create())->post(route('group-assignments.store', $group), $payload)->assertForbidden();

    expect(GroupAssignment::count())->toBe(0);
});

test('an assignment opens a paid test for group members only', function () {
    $teacher = User::factory()->teacher()->create();
    $member = User::factory()->student()->create();
    $outsider = User::factory()->student()->create();
    $group = learnGroup($teacher, $member);
    $test = learnTopicTest($teacher, price: 50000);

    $this->actingAs($member)->post(route('student-tests.start', ['topic', $test->id]))->assertOk()->assertViewIs('student.partials.locked');

    GroupAssignment::create(['group_id' => $group->id, 'testable_type' => TopicTest::class, 'testable_id' => $test->id, 'assigned_by' => $teacher->id, 'due_at' => now()->addDay()]);

    $this->actingAs($member)->post(route('student-tests.start', ['topic', $test->id]))->assertRedirect();
    $this->actingAs($outsider)->post(route('student-tests.start', ['topic', $test->id]))->assertViewIs('student.partials.locked');
});

test('group analytics shows averages, member results and the most missed questions', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $lazy = User::factory()->student()->create(['name' => 'Topshirmagan Ali']);
    $group = learnGroup($teacher, $student, $lazy);
    $test = learnTopicTest($teacher);
    GroupAssignment::create(['group_id' => $group->id, 'testable_type' => TopicTest::class, 'testable_id' => $test->id, 'assigned_by' => $teacher->id, 'due_at' => now()->addDay()]);

    $test->questions()->update(['image' => 'test-questions/xato.png']);
    learnSubmit($student, $test);

    $this->actingAs($teacher)->get(route('groups.analytics', $group))
        ->assertOk()
        ->assertSee('50%')
        ->assertSee('3 + 3 nechchiga teng?')
        ->assertSee(asset('storage/test-questions/xato.png'), false)
        ->assertSee('Topshirmagan Ali');

    $this->actingAs($teacher)->get(route('groups.show', $group))->assertOk()->assertSee('1/2')->assertSee('Topshirmagan Ali');
    $this->actingAs($student)->get(route('groups.analytics', $group))->assertRedirect(route('student_dashboard'));
});

test('due reminders go once to members who have not submitted yet', function () {
    $teacher = User::factory()->teacher()->create();
    $done = User::factory()->student()->create();
    $pending = User::factory()->student()->create();
    $done->forceFill(['telegram_chat_id' => 101])->save();
    $pending->forceFill(['telegram_chat_id' => 202])->save();
    $group = learnGroup($teacher, $done, $pending);
    $test = learnTopicTest($teacher);
    GroupAssignment::create(['group_id' => $group->id, 'testable_type' => TopicTest::class, 'testable_id' => $test->id, 'assigned_by' => $teacher->id, 'due_at' => now()->addHours(5)]);
    learnSubmit($done, $test);

    $this->artisan('reminders:assignments')->assertSuccessful();
    $this->artisan('reminders:assignments')->assertSuccessful();

    Http::assertSentCount(1);
    Http::assertSent(fn (Request $request) => $request['chat_id'] === 202);
});

test('the daily reminder tells linked students about due reviews and streak risk', function () {
    $student = User::factory()->student()->create();
    $student->forceFill(['telegram_chat_id' => 303])->save();
    User::factory()->student()->create();
    DailyActivity::create(['user_id' => $student->id, 'activity_date' => today()->subDay(), 'questions_count' => 10]);
    learnSubmit($student, learnTopicTest(User::factory()->teacher()->create()));
    ReviewItem::query()->update(['due_at' => now()->subMinute()]);

    $this->artisan('reminders:daily')->assertSuccessful();

    Http::assertSentCount(1);
    Http::assertSent(fn (Request $request) => $request['chat_id'] === 303
        && str_contains($request['text'], 'takrorlashni kutmoqda')
        && str_contains($request['text'], 'seriyangiz'));
});

test('students link and unlink telegram through a one-time bot link', function () {
    $student = User::factory()->student()->create();

    $redirect = $this->actingAs($student)->get(route('telegram-link.redirect'));
    $redirect->assertRedirect();
    $location = $redirect->headers->get('Location');
    expect($location)->toStartWith('https://t.me/darsqil_test_bot?start=link_');

    $handler = app(TelegramUpdateHandler::class);
    $message = fn (string $text) => ['update_id' => 1, 'message' => ['message_id' => 1, 'from' => ['id' => 777], 'chat' => ['id' => 777, 'type' => 'private'], 'text' => $text]];

    $handler->handle($message('/start '.str($location)->after('start=')));
    expect($student->refresh()->telegram_chat_id)->toBe(777);

    // Bir martalik token qayta ishlamaydi.
    $other = User::factory()->student()->create();
    $handler->handle($message('/start '.str($location)->after('start=')));
    expect($other->refresh()->telegram_chat_id)->toBeNull();

    $handler->handle($message('/stop'));
    expect($student->refresh()->telegram_chat_id)->toBeNull();
});

test('the telegram link is hidden when the bot username is not configured', function () {
    config(['services.telegram.bot_username' => null]);

    $this->actingAs(User::factory()->student()->create())->get(route('telegram-link.redirect'))->assertNotFound();
});

test('a review item whose question was deleted is cleaned up', function () {
    $student = User::factory()->student()->create();
    $test = learnTopicTest(User::factory()->teacher()->create());
    learnSubmit($student, $test);
    ReviewItem::query()->update(['due_at' => now()->subMinute()]);
    $test->questions()->delete();

    expect(app(ReviewService::class)->nextDue($student->id))->toBeNull()
        ->and(ReviewItem::count())->toBe(0);
});

test('the assignments panel shows the state of every assignment to the teacher and the student', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    [$anna, $bek] = User::factory()->count(2)->create()->each(fn (User $user) => $user->assignRole('student'));
    $group = learnGroup($teacher, $anna, $bek);
    $tests = collect(range(1, 3))->map(fn () => learnTopicTest($teacher));
    foreach ([now()->addDays(3), now()->subDay(), now()->addDays(5)] as $index => $dueAt) {
        GroupAssignment::create(['group_id' => $group->id, 'testable_type' => TopicTest::class, 'testable_id' => $tests[$index]->id, 'assigned_by' => $teacher->id, 'due_at' => $dueAt]);
    }
    learnSubmit($anna, $tests[0]);
    learnSubmit($bek, $tests[0]);
    learnSubmit($anna, $tests[2]);

    $this->actingAs($teacher)->get(route('groups.show', $group))
        ->assertOk()
        ->assertSee(['task-card is-done', 'task-card is-late', 'task-card is-open'], false)
        ->assertSee(['Hamma topshirdi', "Muddati o'tgan", 'Davom etmoqda', 'Topshirdi: 2/2', 'Topshirdi: 1/2', "O'rtacha: 50%"]);

    $this->actingAs($bek)->get(route('groups.show', $group))
        ->assertOk()
        ->assertSee(['Topshirildi', "Muddati o'tgan", 'Topshirilmagan'])
        ->assertDontSee(['Topshirmaganlar', route('group-assignments.store', $group)]);
});
