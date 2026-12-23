<?php

use App\Models\Book;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Purchase;
use App\Models\Science;
use App\Models\Section;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\TopicTestService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Js;

beforeEach(function () {
    config(['features.lessons_enabled' => true]);
    Storage::fake('local');
});

function protectedBook(User $teacher, int $price): Book
{
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Himoyalangan kitob', 'price' => $price]);
    $book->files()->create(['file_path' => "books/{$book->id}/kitob.pdf", 'original_name' => 'kitob.pdf']);
    Storage::disk('local')->put("books/{$book->id}/kitob.pdf", '%PDF-1.4 maxfiy');

    return $book;
}

/**
 * @return array{section: Section, topic: Topic, lesson: Lesson}
 */
function protectedCurriculum(User $teacher, int $sectionPrice): array
{
    $science = Science::firstOrCreate(['title' => 'Kimyo'], ['icon' => 'bi-droplet', 'color' => '#000']);
    $grade = Grade::firstOrCreate(['title' => '8-sinf']);
    $section = Section::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'title' => 'Moddalar', 'description' => 'x', 'price' => $sectionPrice,
    ]);
    $topic = Topic::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'title' => 'Atom', 'description' => 'x',
    ]);

    // Bepul ko'rish chegarasidan keyingi dars — bo'lim narxi uni yopadi.
    for ($i = 0; $i < Lesson::FREE_PREVIEW_COUNT; $i++) {
        Lesson::create([
            'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
            'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => "Oldingi {$i}", 'description' => 'x',
        ]);
    }

    $lesson = Lesson::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => 'Pullik dars', 'description' => 'x',
    ]);

    return ['section' => $section, 'topic' => $topic, 'lesson' => $lesson];
}

function grantProtectedPurchase(User $student, object $purchasable): void
{
    Purchase::create([
        'user_id' => $student->id, 'purchasable_type' => $purchasable::class,
        'purchasable_id' => $purchasable->id, 'price' => 10000,
    ]);
}

test('a bought paid book opens with the copy and screenshot guard and the buyer watermark', function () {
    $student = User::factory()->student()->create(['name' => 'Ali Valiyev']);
    $book = protectedBook(User::factory()->create(), 10000);
    grantProtectedPurchase($student, $book);

    $this->actingAs($student)->get(route('books.view', $book))
        ->assertOk()
        ->assertSee('data-cg-watermark', false)
        ->assertSee(Js::from('Ali Valiyev · ID '.$student->id.' · darsqil.uz')->toHtml(), false)
        ->assertSee('X-DarsQil-Viewer', false)
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Cache-Control', 'max-age=0, no-store, private');
});

test('free books and the author see no guard', function () {
    $teacher = User::factory()->teacher()->create();
    $freeBook = protectedBook($teacher, 0);
    $paidBook = protectedBook($teacher, 10000);

    $this->actingAs(User::factory()->create())->get(route('books.view', $freeBook))
        ->assertOk()->assertDontSee('data-cg-watermark', false);

    $this->actingAs($teacher)->get(route('books.view', $paidBook))
        ->assertOk()->assertDontSee('data-cg-watermark', false);
});

test('a paid book pdf cannot be opened or downloaded by its direct link', function () {
    $student = User::factory()->student()->create();
    $book = protectedBook(User::factory()->create(), 10000);
    grantProtectedPurchase($student, $book);
    $url = route('books.stream', [$book, $book->files->first()]);

    $this->actingAs($student)->get($url)->assertForbidden();

    $this->actingAs($student)
        ->withHeaders(['X-DarsQil-Viewer' => '1', 'Sec-Fetch-Dest' => 'document'])
        ->get($url)
        ->assertForbidden();

    $response = $this->actingAs($student)
        ->withHeaders(['X-DarsQil-Viewer' => '1', 'Sec-Fetch-Dest' => 'empty'])
        ->get($url)
        ->assertOk()
        ->assertHeader('Content-Disposition', 'inline');

    expect($response->headers->get('Content-Disposition'))->not->toContain('filename');
});

test('the author can still open their own paid book file directly', function () {
    $teacher = User::factory()->teacher()->create();
    $book = protectedBook($teacher, 10000);

    $this->actingAs($teacher)->get(route('books.stream', [$book, $book->files->first()]))->assertOk();
});

test('a paid lesson is guarded and its pdf is served only to the protected viewer', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create(['name' => 'Laylo']);
    ['section' => $section, 'lesson' => $lesson] = protectedCurriculum($teacher, 15000);
    grantProtectedPurchase($student, $section);
    Storage::disk('local')->put('lessons/x/qollanma.pdf', '%PDF-1.4 maxfiy');
    $file = $lesson->lessonfiles()->create(['type' => 'file', 'lesson_file' => 'lessons/x/qollanma.pdf']);

    $this->actingAs($student)->get(route('student-lessons.show', $lesson))
        ->assertOk()
        ->assertSee('data-cg-watermark', false)
        ->assertSee(Js::from('Laylo · ID '.$student->id.' · darsqil.uz')->toHtml(), false)
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

    $this->actingAs($student)->get(route('lesson-files.stream', $file))->assertForbidden();
    $this->actingAs($student)->withHeader('X-DarsQil-Viewer', '1')
        ->get(route('lesson-files.stream', $file))
        ->assertOk();
});

test('word and powerpoint attachments of a paid lesson are not handed out to students', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    ['section' => $section, 'lesson' => $lesson] = protectedCurriculum($teacher, 15000);
    grantProtectedPurchase($student, $section);
    Storage::disk('local')->put('lessons/x/taqdimot.pptx', 'PK maxfiy');
    $file = $lesson->lessonfiles()->create(['type' => 'file', 'lesson_file' => 'lessons/x/taqdimot.pptx']);

    $this->actingAs($student)->withHeader('X-DarsQil-Viewer', '1')
        ->get(route('lesson-files.stream', $file))
        ->assertForbidden();

    $this->actingAs($student)->get(route('student-lessons.show', $lesson))
        ->assertOk()
        ->assertSee('lesson-file-chip is-locked', false);

    $this->actingAs($teacher)->get(route('lesson-files.stream', $file))->assertOk();
});

test('a paid test is guarded while taking it and on its result page', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    ['section' => $section, 'topic' => $topic] = protectedCurriculum($teacher, 15000);
    $test = app(TopicTestService::class)->create([
        'science_id' => $section->science_id, 'grade_id' => $section->grade_id, 'section_id' => $section->id,
        'topic_id' => $topic->id, 'title' => 'Atom testi', 'duration_minutes' => 20,
        'questions' => [['text' => 'Proton zaryadi?', 'options' => [['text' => '+'], ['text' => '-']], 'correct' => 0]],
    ], $teacher->id);
    grantProtectedPurchase($student, $section);

    $this->actingAs($student)->post(route('student-tests.start', ['topic', $test->id]));
    $attempt = TestAttempt::firstOrFail();

    $this->actingAs($student)->get(route('student-tests.show', $attempt))
        ->assertOk()
        ->assertSee('data-cg-watermark', false)
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
});

test('a free test is not guarded', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    ['section' => $section, 'topic' => $topic] = protectedCurriculum($teacher, 0);
    $test = app(TopicTestService::class)->create([
        'science_id' => $section->science_id, 'grade_id' => $section->grade_id, 'section_id' => $section->id,
        'topic_id' => $topic->id, 'title' => 'Bepul test', 'duration_minutes' => 20,
        'questions' => [['text' => '1 + 1?', 'options' => [['text' => '2'], ['text' => '3']], 'correct' => 0]],
    ], $teacher->id);

    $this->actingAs($student)->post(route('student-tests.start', ['topic', $test->id]));

    $this->actingAs($student)->get(route('student-tests.show', TestAttempt::firstOrFail()))
        ->assertOk()
        ->assertDontSee('data-cg-watermark', false);
});
