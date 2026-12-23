<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Science;
use App\Models\Section;
use App\Models\Setting;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\User;
use App\Services\Ai\AiTestGenerator;
use App\Services\DtmTestService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    config(['features.lessons_enabled' => true]);
    $this->seed(RolePermissionSeeder::class);
    Cache::flush();
});

function catalogScience(string $title): Science
{
    $science = new Science(['title' => $title, 'icon' => 'bi-book']);
    $science->color = '#000000';
    $science->save();

    return $science;
}

/**
 * Bitta o'qituvchi, "Dasturlash" fani, bepul va pullik bo'lim, har birida
 * dars + video. Bepul dars — narxi 0 bo'lgan bo'limdagi dars; pullik
 * bo'limdagi dars FREE_PREVIEW_COUNT dan keyin yaratiladi.
 *
 * @return array{teacher: User, science: Science, freeLesson: Lesson, paidLesson: Lesson, freeVideo: LessonFile, paidVideo: LessonFile}
 */
function catalogSetup(): array
{
    $teacher = User::factory()->create(['name' => 'Anvarbek Ergashev']);
    $teacher->assignRole('teacher');
    $science = catalogScience('Dasturlash');
    $grade = Grade::create(['title' => '9-sinf']);

    $freeSection = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'HTML asoslari', 'price' => 0]);
    $paidSection = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Laravel kursi', 'price' => 50000]);

    $topic = fn (Section $section) => Topic::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'title' => "{$section->title} mavzusi",
    ]);
    $topics = [$freeSection->id => $topic($freeSection), $paidSection->id => $topic($paidSection)];

    $lesson = fn (Section $section, string $title) => Lesson::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'topic_id' => $topics[$section->id]->id,
        'title' => $title, 'description' => "{$title} tavsifi",
    ]);

    $freeLesson = $lesson($freeSection, 'Teglar bilan tanishuv');
    foreach (range(1, Lesson::FREE_PREVIEW_COUNT) as $index) {
        $lesson($paidSection, "Oldingi dars {$index}");
    }
    $paidLesson = $lesson($paidSection, 'Eloquent sirlari');
    Lesson::query()->whereKey($paidLesson->id)->update(['created_at' => now()->addMinute()]);

    $video = fn (Lesson $lesson, string $youtubeId) => LessonFile::create([
        'lesson_id' => $lesson->id, 'type' => 'youtube', 'youtube_id' => $youtubeId, 'status' => 'ready', 'lesson_file' => '',
    ]);

    return [
        'teacher' => $teacher,
        'science' => $science,
        'freeLesson' => $freeLesson,
        'paidLesson' => $paidLesson->fresh(),
        'freeVideo' => $video($freeLesson, 'freeVideo01'),
        'paidVideo' => $video($paidLesson, 'paidVideo01'),
    ];
}

test('catalog lists subjects with content and marks empty ones as coming soon', function () {
    catalogSetup();
    catalogScience('Astronomiya');

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertSee(route('catalog.science', 'dasturlash'))
        ->assertSee('Tez kunda')
        ->assertSee('Astronomiya')
        ->assertDontSee(route('catalog.science', 'astronomiya'))
        ->assertSee('Anvarbek Ergashev');
});

test('science page shows sections, free and locked lessons and course structured data', function () {
    $data = catalogSetup();

    $this->get(route('catalog.science', 'dasturlash'))
        ->assertOk()
        ->assertSee('HTML asoslari')
        ->assertSee('Laravel kursi')
        ->assertSee(route('catalog.lesson', $data['freeLesson']->publicSlug()))
        ->assertSee('bi-lock-fill', false)
        ->assertSee('"@type":"Course"', false)
        ->assertSee('"priceCurrency":"UZS"', false)
        ->assertSee('hreflang="ru"', false);

    $this->get(route('catalog.science', 'mavjud-emas'))->assertNotFound();
});

test('russian version of public pages is translated and points back with hreflang', function () {
    catalogSetup();

    $this->get(route('ru.catalog.science', 'dasturlash'))
        ->assertOk()
        ->assertSee('<html lang="ru">', false)
        ->assertSee('Бесплатно')
        ->assertSee('hreflang="uz" href="'.route('catalog.science', 'dasturlash').'"', false);

    $this->get(route('ru.welcome'))
        ->assertOk()
        ->assertSee('Предметы')
        ->assertSee('hreflang="x-default"', false);
});

test('free lesson page plays the video for guests while a paid lesson stays locked', function () {
    $data = catalogSetup();

    $this->get(route('catalog.lesson', $data['freeLesson']->publicSlug()))
        ->assertOk()
        ->assertSee(route('lesson-files.embed', $data['freeVideo']))
        ->assertSee('"@type":"VideoObject"', false)
        ->assertDontSee('youtube-nocookie.com/embed/freeVideo01', false);

    $this->get(route('catalog.lesson', $data['paidLesson']->publicSlug()))
        ->assertOk()
        ->assertDontSee(route('lesson-files.embed', $data['paidVideo']))
        ->assertSee(route('register'))
        ->assertSee('"isAccessibleForFree":false', false);

    $this->getJson(route('lesson-files.embed', $data['freeVideo']))
        ->assertOk()
        ->assertJsonFragment(['embedUrl' => $data['freeVideo']->embedUrl()]);
    $this->getJson(route('lesson-files.embed', $data['paidVideo']))->assertForbidden();
});

test('lesson and teacher pages redirect to their canonical slug', function () {
    $data = catalogSetup();

    $this->get(route('catalog.lesson', $data['freeLesson']->id))
        ->assertRedirect(route('catalog.lesson', $data['freeLesson']->publicSlug()))
        ->assertStatus(301);

    $this->get(route('catalog.teacher', $data['teacher']->id.'-eski-nom'))
        ->assertRedirect(route('catalog.teacher', $data['teacher']->publicSlug()))
        ->assertStatus(301);
});

test('teacher page shows person structured data and hides non-teachers', function () {
    $data = catalogSetup();
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->get(route('catalog.teacher', $data['teacher']->publicSlug()))
        ->assertOk()
        ->assertSee('"@type":"Person"', false)
        ->assertSee('Anvarbek Ergashev')
        ->assertSee('Teglar bilan tanishuv')
        ->assertSee('Laravel kursi');

    $this->get(route('catalog.teacher', $student->publicSlug()))->assertNotFound();
});

test('pricing page explains what is free and what is paid', function () {
    $this->get(route('pricing'))
        ->assertOk()
        ->assertSee("O'quvchilar uchun")
        ->assertSee("O'qituvchilar uchun")
        ->assertSee('Ommaviy oferta');
});

test('pricing page shows the lowered plan prices with the premium discount', function () {
    $this->get(route('pricing'))
        ->assertOk()
        ->assertSee('<s>214 000 so&#039;m</s>', false)
        ->assertSee("chegirma 4 000 so'm")
        ->assertSee("210 000 so'm")
        ->assertSee("15 000 so'm")
        ->assertSee("80 000 so'm")
        ->assertSee("150 000 so'm")
        ->assertSee("199 000 so'm");
});

test('dtm trial page lists only free dtm tests', function () {
    $teacher = User::factory()->create();
    $block1 = catalogScience('Matematika');
    $block2 = catalogScience('Fizika');
    $make = fn (string $title, int $price) => tap(app(DtmTestService::class)->create([
        'block1_science_id' => $block1->id,
        'block2_science_id' => $block2->id,
        'title' => $title,
        'duration_minutes' => 30,
        'questions' => [[
            'block' => 1, 'science_id' => $block1->id, 'text' => 'Savol',
            'options' => [['text' => 'A'], ['text' => 'B']], 'correct' => 0,
        ]],
    ], $teacher->id), fn ($test) => $test->update(['price' => $price]));

    $make('Bepul sinov DTM', 0);
    $make('Pullik DTM', 20000);

    $this->get(route('dtm-trial'))
        ->assertOk()
        ->assertSee('Bepul sinov DTM')
        ->assertDontSee('Pullik DTM')
        ->assertSee(route('register'));
});

test('dtm result shows a per-subject breakdown with weak subjects', function () {
    $teacher = User::factory()->create();
    $student = User::factory()->create();
    $math = catalogScience('Matematika');
    $physics = catalogScience('Fizika');
    $question = fn (int $block, Science $science, string $text) => [
        'block' => $block, 'science_id' => $science->id, 'text' => $text,
        'options' => [['text' => "To'g'ri"], ['text' => "Noto'g'ri"]], 'correct' => 0,
    ];

    $dtmTest = app(DtmTestService::class)->create([
        'block1_science_id' => $math->id,
        'block2_science_id' => $physics->id,
        'title' => 'Sinov DTM',
        'duration_minutes' => 30,
        'questions' => [$question(1, $math, 'Matematika savoli'), $question(2, $physics, 'Fizika savoli')],
    ], $teacher->id);

    $this->actingAs($student)->post(route('student-tests.start', ['dtm', $dtmTest->id]));
    $attempt = TestAttempt::first();
    $questions = $dtmTest->questions()->with('options')->get();

    $this->actingAs($student)->post(route('student-tests.submit', $attempt), [
        'answers' => [
            $questions->firstWhere('block', 1)->id => $questions->firstWhere('block', 1)->options->firstWhere('is_correct', true)->id,
            $questions->firstWhere('block', 2)->id => $questions->firstWhere('block', 2)->options->firstWhere('is_correct', false)->id,
        ],
    ]);

    $this->actingAs($student)->get(route('student-tests.result', $attempt))
        ->assertOk()
        ->assertSee("Fanlar bo'yicha tahlil")
        ->assertSeeInOrder(['Fizika', '0%', 'Matematika', '100%'])
        ->assertSee('Kuchaytirish kerak: <strong>Fizika</strong>', false);
});

test('guests can try the ai test generator a limited number of times', function () {
    Setting::setAiEnabled(true);
    config(['features.guest_ai_trial_per_ip' => 2]);

    $this->mock(AiTestGenerator::class)
        ->shouldReceive('generate')
        ->twice()
        ->andReturn([
            ['question' => 'Savol 1', 'options' => ['A', 'B', 'C', 'D'], 'correct_index' => 0, 'explanation' => 'Izoh'],
        ]);

    $this->postJson(route('guest-ai-trial'), ['topic' => 'Pifagor teoremasi'])
        ->assertOk()
        ->assertJsonPath('questions.0.question', 'Savol 1')
        ->assertJsonPath('remaining', 1);
    $this->postJson(route('guest-ai-trial'), ['topic' => 'Pifagor teoremasi'])->assertOk();
    $this->postJson(route('guest-ai-trial'), ['topic' => 'Pifagor teoremasi'])
        ->assertStatus(429)
        ->assertJsonPath('register', route('register'));
});

test('guest ai trial is closed when the admin turns ai off', function () {
    Setting::setAiEnabled(false);

    $this->postJson(route('guest-ai-trial'), ['topic' => 'Pifagor teoremasi'])->assertNotFound();
    $this->get(route('welcome'))->assertOk()->assertDontSee('guestAiForm', false);
});

test('welcome page links subjects and teachers to their public pages', function () {
    $data = catalogSetup();
    catalogScience('Astronomiya');

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee(route('catalog.science', 'dasturlash'))
        ->assertSee(route('catalog.teacher', $data['teacher']->publicSlug()))
        ->assertSee('upcoming-chip', false)
        ->assertSee(route('pricing'))
        ->assertSee(route('dtm-trial'));
});

test('sitemap lists public catalog pages in both languages', function () {
    $data = catalogSetup();

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('catalog.science', 'dasturlash'), false)
        ->assertSee(route('ru.catalog.science', 'dasturlash'), false)
        ->assertSee(route('catalog.teacher', $data['teacher']->publicSlug()), false)
        ->assertSee(route('catalog.lesson', $data['paidLesson']->publicSlug()), false)
        ->assertSee(route('pricing'), false);
});

test('lesson titles cannot break out of the json-ld script tag', function () {
    $data = catalogSetup();
    $data['freeLesson']->update(['title' => 'Dars</script><script>alert(1)</script>']);

    $this->get(route('catalog.lesson', $data['freeLesson']->fresh()->publicSlug()))
        ->assertOk()
        ->assertDontSee('</script><script>alert(1)', false)
        ->assertSee('</script>', false);
});
