<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\ReferenceDataService;
use App\Services\TeacherStudentService;
use App\Services\TopicTestService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('lazy loading is prevented outside production so N+1 queries fail the tests', function () {
    expect(Model::preventsLazyLoading())->toBeTrue();
});

test('test attempts have composite indexes for student statistics and teacher results', function () {
    $indexes = collect(Schema::getIndexes('test_attempts'))->pluck('columns', 'name');

    expect($indexes['test_attempts_user_status_submitted_index'] ?? null)->toBe(['user_id', 'status', 'submitted_at'])
        ->and($indexes['test_attempts_testable_status_index'] ?? null)->toBe(['testable_type', 'testable_id', 'status']);
});

test('bootstrap, icons and fonts are served locally instead of from a CDN', function (string $file) {
    expect(public_path('vendor/'.$file))->toBeFile();
})->with([
    'bootstrap-5.3.3/bootstrap.min.css',
    'bootstrap-5.3.3/bootstrap.bundle.min.js',
    'bootstrap-icons-1.11.3/bootstrap-icons.min.css',
    'bootstrap-icons-1.11.3/fonts/bootstrap-icons.woff2',
    'fonts/fonts.css',
]);

test('every layout uses the same bootstrap version', function () {
    foreach (glob(resource_path('views/**/*.blade.php')) ?: [] as $view) {
        preg_match_all('#vendor/bootstrap-(\d+\.\d+\.\d+)/#', file_get_contents($view), $matches);
        expect(array_unique($matches[1]))->each->toBe('5.3.3');
    }
    expect(public_path('vendor/bootstrap-5.0.2'))->not->toBeDirectory();
});

test('panel layouts map bootstrap colors to their light/dark theme right after bootstrap', function (string $layout) {
    $source = file_get_contents(resource_path("views/layouts/{$layout}.blade.php"));
    $bootstrapAt = strpos($source, 'vendor/bootstrap-5.3.3/bootstrap.min.css');
    $bridgeAt = strpos($source, "asset('css/bootstrap-theme.css')");
    $themeAt = strpos($source, "asset('css/layouts/{$layout}.css')");

    expect($bootstrapAt)->toBeInt()
        ->and($bridgeAt)->toBeGreaterThan($bootstrapAt)
        ->and($themeAt)->toBeGreaterThan($bridgeAt)
        ->and(file_get_contents(public_path('css/bootstrap-theme.css')))
        ->toContain('--bs-body-color: var(--text)')
        ->toContain('--bs-secondary-color: var(--muted)');
})->with(['teacher', 'admin', 'university']);

test('large page styles and scripts are served as cacheable static files', function (string $view, array $assets) {
    $source = file_get_contents(resource_path("views/{$view}.blade.php"));

    foreach ($assets as $asset) {
        expect(public_path($asset))->toBeFile()
            ->and($source)->toContain("asset('{$asset}')");
    }
    expect(substr_count($source, "\n"))->toBeLessThan(900);
})->with([
    'teacher layout' => ['layouts/teacher', ['css/layouts/teacher.css', 'js/layouts/teacher.js']],
    'student layout' => ['layouts/student', ['css/layouts/student.css', 'js/layouts/student.js']],
    'admin layout' => ['layouts/admin', ['css/layouts/admin.css', 'js/layouts/admin.js']],
    'university layout' => ['layouts/university', ['css/layouts/university.css', 'js/layouts/university.js']],
    'welcome page' => ['welcome', ['css/pages/welcome.css', 'js/pages/welcome.js']],
    'tests page' => ['tests/index', ['css/pages/tests-index.css', 'js/pages/tests-index.js']],
    'topics page' => ['topics/index', ['css/pages/topics-index.css', 'js/pages/topics-index.js', 'js/pages/topics-index-2.js']],
]);

test('every font file referenced by the local font stylesheet exists', function () {
    preg_match_all('/url\(([^)]+\.woff2)\)/', file_get_contents(public_path('vendor/fonts/fonts.css')), $matches);

    expect($matches[1])->not->toBeEmpty();
    foreach (array_unique($matches[1]) as $font) {
        expect(public_path('vendor/fonts/'.$font))->toBeFile();
    }
});

test('the welcome page and teacher panel load bootstrap and fonts from local files', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->teacher()->create();
    $teacher->assignRole('teacher');

    foreach ([$this->get(route('welcome')), $this->actingAs($teacher)->get(route('dashboard'))] as $response) {
        $response->assertOk()
            ->assertSee('vendor/fonts/fonts.css', false)
            ->assertSee('bootstrap-icons.min.css', false)
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/bootstrap', false)
            ->assertDontSee('popper.min.js', false);
    }
});

/**
 * Bitta fan/sinf/bo'lim/mavzu ostida $count ta dars (har biri videoli) yaratadi.
 *
 * @return array{science: Science, topic: Topic, lessons: list<Lesson>}
 */
function perfLessons(User $teacher, int $count, string $titlePrefix = 'Dars', int $price = 10000): array
{
    $science = Science::firstOrCreate(['title' => 'Fizika'], ['icon' => 'bi-book', 'color' => '#000000']);
    $grade = Grade::firstOrCreate(['title' => '8-sinf']);
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Mexanika', 'price' => $price]);
    $topic = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Harakat']);

    $lessons = [];
    for ($i = 1; $i <= $count; $i++) {
        $lesson = Lesson::create([
            'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
            'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => "{$titlePrefix} {$i}", 'description' => 'x',
        ]);
        Lesson::query()->whereKey($lesson->id)->update(['created_at' => now()->addSeconds($i)]);
        $lesson->lessonfiles()->create(['type' => 'youtube', 'youtube_id' => "vid{$i}", 'status' => 'ready', 'lesson_file' => '']);
        $lessons[] = $lesson->fresh();
    }

    return ['science' => $science, 'topic' => $topic, 'lessons' => $lessons];
}

function perfQueryCount(callable $callback): int
{
    DB::flushQueryLog();
    DB::enableQueryLog();
    $callback();
    $count = count(DB::getQueryLog());
    DB::disableQueryLog();

    return $count;
}

test('the teacher lessons page runs the same number of queries regardless of lesson count', function () {
    config(['features.lessons_enabled' => true]);
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();

    $data = perfLessons($teacher, 4);
    $url = route('student-lessons.by-teacher', [$data['science'], $teacher]);
    $this->actingAs($student)->get($url)->assertOk(); // kesh isishi uchun
    $few = perfQueryCount(fn () => $this->actingAs($student)->get($url)->assertOk());

    perfLessons($teacher, 12, 'Keyingi');
    $many = perfQueryCount(fn () => $this->actingAs($student)->get($url)->assertOk());

    expect($many)->toBe($few);
});

test('only the first free-preview lessons of a science are shown unlocked on the teacher page', function () {
    config(['features.lessons_enabled' => true]);
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $data = perfLessons($teacher, Lesson::FREE_PREVIEW_COUNT + 2);

    $html = $this->actingAs($student)->get(route('student-lessons.by-teacher', [$data['science'], $teacher]))->assertOk()->getContent();

    expect(substr_count($html, 'class="lesson-lock"'))->toBe(2);
    expect(Lesson::freePreviewIds([$data['science']->id]))
        ->toBe(collect($data['lessons'])->take(Lesson::FREE_PREVIEW_COUNT)->pluck('id')->all());
});

test('the teacher lessons page search is applied in the database query', function () {
    config(['features.lessons_enabled' => true]);
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $data = perfLessons($teacher, 3, 'Qizilolma');
    $data['lessons'][1]->update(['title' => 'Nyuton ikkinchi qonuni']);

    $this->actingAs($student)->get(route('student-lessons.by-teacher', [$data['science'], $teacher, 'q' => 'nyuton ikkinchi']))
        ->assertOk()
        ->assertSee('Nyuton ikkinchi qonuni')
        ->assertDontSee('Qizilolma 1')
        ->assertDontSee('Qizilolma 3');
});

test('the teacher student count is a single distinct count matching the full student list', function () {
    $teacher = User::factory()->teacher()->create();
    $data = perfLessons($teacher, 1);
    $test = TopicTest::create([
        'user_id' => $teacher->id, 'science_id' => $data['science']->id, 'grade_id' => $data['topic']->grade_id,
        'section_id' => $data['topic']->section_id, 'topic_id' => $data['topic']->id, 'title' => 'Test', 'duration_minutes' => 10,
    ]);

    foreach ([User::factory()->create(), User::factory()->create()] as $index => $student) {
        foreach (range(0, $index) as $attemptNumber) {
            TestAttempt::create([
                'user_id' => $student->id, 'testable_type' => TopicTest::class, 'testable_id' => $test->id,
                'status' => 'submitted', 'started_at' => now(), 'submitted_at' => now()->addMinutes($attemptNumber), 'score' => 1, 'max_score' => 1,
            ]);
        }
    }

    $service = app(TeacherStudentService::class);

    expect(perfQueryCount(fn () => expect($service->studentsCountForTeacher($teacher->id))->toBe(2)))->toBe(1);
    expect($service->studentsForTeacher($teacher->id)->count())->toBe(2);
});

test('submitting a test writes all answers with a single insert', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $data = perfLessons($teacher, 1, price: 0);

    $questions = collect(range(1, 10))->map(fn (int $i) => [
        'text' => "{$i} + 1 nechchiga teng?",
        'options' => [['text' => (string) ($i + 1)], ['text' => '0']],
        'correct' => 0,
    ])->all();

    $test = app(TopicTestService::class)->create([
        'science_id' => $data['science']->id, 'grade_id' => $data['topic']->grade_id, 'section_id' => $data['topic']->section_id,
        'topic_id' => $data['topic']->id, 'title' => 'Katta test', 'duration_minutes' => 20, 'questions' => $questions,
    ], $teacher->id);

    $this->actingAs($student)->post(route('student-tests.start', ['topic', $test->id]));
    $attempt = TestAttempt::firstOrFail();
    $answers = $test->questions()->with('options')->get()
        ->mapWithKeys(fn ($question) => [$question->id => $question->options->firstWhere('is_correct', true)->id])
        ->all();

    DB::enableQueryLog();
    $this->actingAs($student)->post(route('student-tests.submit', $attempt), ['answers' => $answers])->assertRedirect();
    $inserts = collect(DB::getQueryLog())
        ->filter(fn (array $query) => str_starts_with(strtolower($query['query']), 'insert into "test_attempt_answers"'))
        ->count();

    expect($inserts)->toBe(1);
    expect($attempt->answers()->count())->toBe(10);
    expect($attempt->fresh()->score)->toBe(10.0);
});

test('lessons have a composite index for free-preview lookups', function () {
    $indexes = collect(Schema::getIndexes('lessons'))->map(fn (array $index) => $index['columns']);

    expect($indexes)->toContain(['science_id', 'created_at', 'id']);
});

test('changing a science clears the cached reference lists', function () {
    $service = app(ReferenceDataService::class);
    expect($service->sciences()->pluck('title'))->not->toContain('Astronomiya');

    Science::create(['title' => 'Astronomiya', 'icon' => 'bi-stars', 'color' => '#111111']);

    expect($service->sciences()->pluck('title'))->toContain('Astronomiya');
});
