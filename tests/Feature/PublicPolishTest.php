<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\MyTestsService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

/**
 * @return array{0: User, 1: Lesson}
 */
function polishLesson(string $lessonTitle, string $topicTitle, string $videoTitle): array
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    $science = Science::firstOrCreate(['title' => 'Dasturlash'], ['icon' => 'bi-code', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '7-sinf']);
    $owner = ['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id];
    $section = Section::create($owner + ['title' => 'HTML asoslari', 'description' => 'x', 'price' => 0]);
    $topic = Topic::create($owner + ['section_id' => $section->id, 'title' => $topicTitle, 'description' => 'x']);
    $lesson = Lesson::create($owner + ['section_id' => $section->id, 'topic_id' => $topic->id, 'title' => $lessonTitle, 'description' => 'x']);
    LessonFile::create(['lesson_id' => $lesson->id, 'title' => $videoTitle, 'type' => 'youtube', 'lesson_file' => '', 'youtube_id' => 'dQw4w9WgXcQ', 'status' => 'ready']);

    return [$teacher, $lesson];
}

test('a lesson card does not repeat the lesson name as topic and video name', function () {
    [$teacher] = polishLesson('HTMLga kirish', 'HTMLga  Kirish.', '1-dars HTMLga kirish');

    $this->actingAs($teacher)->get(route('lessons.mine'))->assertOk()
        ->assertSee('1-mavzu')
        ->assertDontSee('<span class="lesson-topic-name">', false)
        ->assertDontSee('<div class="lesson-video-single-title">', false);
});

test('a lesson card keeps the topic name when it says something else', function () {
    [$teacher] = polishLesson('Jadval yasash', 'HTML teglari', 'Amaliy mashq');

    $this->actingAs($teacher)->get(route('lessons.mine'))->assertOk()
        ->assertSee('<span class="lesson-topic-name">HTML teglari</span>', false)
        ->assertSee('<div class="lesson-video-single-title">Amaliy mashq</div>', false);
});

test('relative dates are latin in uzbek and russian in russian', function () {
    expect(now()->subDays(2)->diffForHumans())->toBe('2 kun avval');

    app()->setLocale('ru');
    expect(now()->subDays(2)->diffForHumans())->toBe('2 дня назад');

    app()->setLocale('uz');
    expect(now()->subDays(2)->diffForHumans())->toBe('2 kun avval');
});

test('russian counts use the right plural form', function (int $count, string $expected) {
    app()->setLocale('ru');

    expect(trans_choice(':count video dars', $count))->toBe($expected);
})->with([
    [1, '1 видеоурок'], [2, '2 видеоурока'], [5, '5 видеоуроков'], [11, '11 видеоуроков'], [21, '21 видеоурок'], [44, '44 видеоурока'],
]);

test('uzbek counts keep the source text', function () {
    expect(trans_choice(':count ta dars', 44))->toBe('44 ta dars')
        ->and(trans_choice(':count fan', 1200, ['count' => '1 200']))->toBe('1 200 fan');
});

test('every russian plural string has three forms', function () {
    $broken = collect(json_decode(file_get_contents(lang_path('ru.json')), true))
        ->filter(fn (string $value, string $key) => str_contains($value, '|') && ! str_contains($key, '|') && substr_count($value, '|') !== 2);

    expect($broken->all())->toBe([]);
});

test('an unknown address shows our own 404 page with search and a link to sciences', function () {
    $this->get('/yoq-bunday-sahifa')->assertNotFound()
        ->assertSee('Bunday sahifa topilmadi')
        ->assertSee('role="search"', false)
        ->assertSee('href="'.route('catalog.index').'"', false);

    $this->get('/ru/net-takoi')->assertNotFound()->assertSee('Такой страницы нет');
    $this->getJson('/yoq-bunday-sahifa')->assertNotFound()->assertHeader('Content-Type', 'application/json');
});

test('the catalogue can be searched by lesson, teacher and science', function () {
    [$teacher, $lesson] = polishLesson('Jadval yasash', 'HTML teglari', 'Video');

    $this->get(route('catalog.index', ['q' => 'jadval']))->assertOk()
        ->assertSee(route('catalog.lesson', $lesson->publicSlug()), false)
        ->assertSee('noindex, follow', false);
    $this->get(route('catalog.index', ['q' => $teacher->name]))->assertSee(route('catalog.teacher', $teacher->publicSlug()), false);
    $this->get(route('catalog.index', ['q' => '100%_yoq']))->assertOk()->assertSee('Hech narsa topilmadi');
    $this->get(route('catalog.index', ['q' => ['massiv']]))->assertOk();
});

test('cabinet pages have their own titles', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    foreach (['lessons.mine' => 'Mening darslarim', 'tests.index' => 'Testlarim', 'books.mine' => 'Kitoblarim'] as $route => $title) {
        $this->actingAs($teacher)->get(route($route))->assertOk()->assertSee("<title> {$title} — DarsQil </title>", false);
    }
});

test('my tests are paginated without losing the filter', function () {
    [$teacher, $lesson] = polishLesson('Dars', 'Mavzu', 'Video');

    foreach (range(1, MyTestsService::PER_PAGE + 2) as $number) {
        TopicTest::create([
            'user_id' => $teacher->id, 'science_id' => $lesson->science_id, 'grade_id' => $lesson->grade_id,
            'section_id' => $lesson->section_id, 'topic_id' => $lesson->topic_id, 'title' => "Test-{$number}-son", 'duration_minutes' => 20,
        ]);
    }

    $pageName = 'fan_'.$lesson->science_id;
    $first = $this->actingAs($teacher)->get(route('tests.index', ['type' => 'topic']))->assertOk();
    expect(substr_count($first->getContent(), 'data-action="edit-test" data-kind='))->toBe(MyTestsService::PER_PAGE);
    $first->assertSee("type=topic&amp;{$pageName}=2#{$pageName}", false)->assertDontSee('Test-12-son');

    $this->actingAs($teacher)->get(route('tests.index', ['type' => 'topic', $pageName => 2]))->assertSee('Test-12-son')->assertDontSee('Test-1-son');
    // O'chirishdan keyin qolib ketgan katta sahifa raqami bo'sh ro'yxat emas, oxirgi sahifani ochadi.
    $this->actingAs($teacher)->get(route('tests.index', [$pageName => 99]))->assertSee('Test-12-son');
});

test('structured data is valid json with a plain schema.org context', function () {
    [$teacher, $lesson] = polishLesson('Jadval yasash', 'HTML teglari', 'Video');

    $urls = [
        route('welcome'), route('catalog.index'), route('pricing'), route('dtm-trial'),
        route('catalog.science', $lesson->science->slug()),
        route('catalog.teacher', $teacher->publicSlug()),
        route('catalog.lesson', $lesson->publicSlug()),
    ];

    foreach ($urls as $url) {
        $html = $this->get($url)->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);

        expect($blocks[1])->not->toBeEmpty($url);

        foreach ($blocks[1] as $block) {
            $data = json_decode($block, true);
            expect($data['@context'] ?? null)->toBe('https://schema.org', $url);
        }
    }
});
