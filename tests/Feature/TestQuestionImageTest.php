<?php

use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\TestAttempt;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\TopicTestQuestion;
use App\Models\User;
use App\Services\DtmTestService;
use App\Services\LanguageExamTestService;
use App\Services\TestQuestionImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

beforeEach(function () {
    Storage::fake(TestQuestionImageService::DISK);
});

function imageTestScience(string $title = 'Geometriya'): Science
{
    $science = new Science(['title' => $title, 'icon' => 'bi-triangle']);
    $science->color = '#000000';
    $science->save();

    return $science;
}

function imageTestTopic(User $user): Topic
{
    $science = imageTestScience();
    $grade = Grade::create(['title' => '7-sinf']);
    $section = Section::create([
        'user_id' => $user->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'title' => 'Uchburchaklar',
        'description' => 'Bo\'lim',
    ]);

    return Topic::create([
        'user_id' => $user->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'section_id' => $section->id,
        'title' => 'Uchburchak yuzi',
        'description' => 'Mavzu',
    ]);
}

/**
 * @param  array<int, array<string, mixed>>  $questions
 * @return array<string, mixed>
 */
function imageTopicTestPayload(Topic $topic, array $questions): array
{
    return [
        'science_id' => $topic->science_id,
        'grade_id' => $topic->grade_id,
        'section_id' => $topic->section_id,
        'topic_id' => $topic->id,
        'title' => 'Rasmli test',
        'duration_minutes' => 15,
        'questions' => $questions,
    ];
}

/**
 * @param  array<string, mixed>  $extra
 * @return array<string, mixed>
 */
function imageQuestion(array $extra = []): array
{
    return [
        'text' => 'Rasmdagi uchburchak yuzini toping',
        'options' => [['text' => '12'], ['text' => '24']],
        'correct' => 0,
        ...$extra,
    ];
}

test('a teacher can attach an image to a topic test question', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)
        ->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
            imageQuestion(['image' => UploadedFile::fake()->image('uchburchak.png')]),
            imageQuestion(),
        ]))
        ->assertRedirect(route('tests.index'))
        ->assertSessionHasNoErrors();

    $questions = TopicTest::first()->questions()->orderBy('order')->get();

    expect($questions[0]->image)->toStartWith(TestQuestionImageService::DIRECTORY.'/')
        ->and($questions[1]->image)->toBeNull();
    Storage::disk(TestQuestionImageService::DISK)->assertExists($questions[0]->image);
});

test('a question image must be an image file', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)
        ->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
            imageQuestion(['image' => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf')]),
        ]))
        ->assertSessionHasErrors('questions.0.image');

    expect(TopicTest::count())->toBe(0);
});

test('editing a test keeps an unchanged image and deletes a removed one', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('a.png')]),
        imageQuestion(['image' => UploadedFile::fake()->image('b.png')]),
    ]));

    $topicTest = TopicTest::first();
    [$keptImage, $removedImage] = $topicTest->questions()->orderBy('order')->pluck('image')->all();

    $this->actingAs($teacher)
        ->put(route('topic-tests.update', $topicTest), imageTopicTestPayload($topic, [
            imageQuestion(['existing_image' => $keptImage]),
            imageQuestion(),
        ]))
        ->assertSessionHasNoErrors();

    expect($topicTest->questions()->orderBy('order')->pluck('image')->all())->toBe([$keptImage, null]);
    Storage::disk(TestQuestionImageService::DISK)->assertExists($keptImage);
    Storage::disk(TestQuestionImageService::DISK)->assertMissing($removedImage);
});

test('replacing an image uploads the new file and deletes the old one', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('old.png')]),
    ]));

    $topicTest = TopicTest::first();
    $oldImage = $topicTest->questions()->value('image');

    $this->actingAs($teacher)->put(route('topic-tests.update', $topicTest), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('new.png'), 'existing_image' => $oldImage]),
    ]));

    $newImage = $topicTest->questions()->value('image');

    expect($newImage)->not->toBe($oldImage);
    Storage::disk(TestQuestionImageService::DISK)->assertExists($newImage);
    Storage::disk(TestQuestionImageService::DISK)->assertMissing($oldImage);
});

test('an image path that does not belong to the test cannot be reused', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);
    Storage::disk(TestQuestionImageService::DISK)->put('avatars/someone-else.png', 'x');

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['existing_image' => 'avatars/someone-else.png']),
    ]));

    expect(TopicTest::first()->questions()->value('image'))->toBeNull();
});

test('deleting a test deletes its question images', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('a.png')]),
    ]));

    $topicTest = TopicTest::first();
    $image = $topicTest->questions()->value('image');

    $this->actingAs($teacher)->delete(route('topic-tests.destroy', $topicTest));

    expect(TopicTest::count())->toBe(0);
    Storage::disk(TestQuestionImageService::DISK)->assertMissing($image);
});

test('a sertifikat test question can have an image too', function () {
    $teacher = User::factory()->teacher()->create();
    $science = imageTestScience('Ingliz tili');

    $this->actingAs($teacher)
        ->post(route('sertifikat-tests.store'), [
            'science_id' => $science->id,
            'level' => 'B1',
            'title' => 'Rasmli sertifikat',
            'duration_minutes' => 30,
            'price' => 0,
            'questions' => [imageQuestion(['image' => UploadedFile::fake()->image('picture.jpg')])],
        ])
        ->assertSessionHasNoErrors();

    $image = SertifikatTest::first()->questions()->value('image');

    expect($image)->not->toBeNull();
    Storage::disk(TestQuestionImageService::DISK)->assertExists($image);
});

test('the tests page shows existing question images for editing', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('a.png')]),
    ]));

    $image = TopicTest::first()->questions()->value('image');

    $this->actingAs($teacher)
        ->get(route('tests.index'))
        ->assertOk()
        ->assertSee('qb-image-input', false)
        ->assertSee(str_replace('/', '\/', $image), false);
});

test('a question image may be at most 2 MB', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)
        ->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
            imageQuestion(['image' => UploadedFile::fake()->image('katta.png')->size(2049)]),
        ]))
        ->assertSessionHasErrors(['questions.0.image' => 'Savol rasmi hajmi 2 MB dan oshmasligi kerak.']);

    expect(TopicTest::count())->toBe(0);

    $this->actingAs($teacher)
        ->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
            imageQuestion(['image' => UploadedFile::fake()->image('chegarada.png')->size(2048)]),
        ]))
        ->assertSessionHasNoErrors();

    expect(TopicTest::first()->questions()->value('image'))->not->toBeNull();
});

test('the image url follows the address the site is opened from, not APP_URL', function () {
    config(['filesystems.disks.public.url' => 'http://wrong-host/storage']);
    URL::forceRootUrl('http://localhost/talim/public');

    $question = new TopicTestQuestion(['image' => 'test-questions/rasm.png']);

    expect($question->imageUrl())->toBe('http://localhost/talim/public/storage/test-questions/rasm.png');
});

test('students see the question image on the take page', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('a.png')]),
    ]));
    $topicTest = TopicTest::first();

    $this->actingAs($student)->post(route('student-tests.start', ['topic', $topicTest->id]));

    $this->actingAs($student)
        ->get(route('student-tests.show', TestAttempt::first()))
        ->assertOk()
        ->assertSee('class="question-image"', false)
        ->assertSee(asset('storage/'.$topicTest->questions()->value('image')), false);
});

test('dtm and language exam tests store, replace and delete question images', function () {
    $teacher = User::factory()->teacher()->create();
    $this->actingAs($teacher);
    $science = imageTestScience('Ingliz tili');
    $disk = Storage::disk(TestQuestionImageService::DISK);

    $dtmService = app(DtmTestService::class);
    $dtm = $dtmService->create([
        'block1_science_id' => $science->id, 'block2_science_id' => $science->id,
        'title' => 'Rasmli DTM', 'duration_minutes' => 60,
        'questions' => [imageQuestion(['block' => 1, 'science_id' => $science->id, 'image' => UploadedFile::fake()->image('d1.png')])],
    ], $teacher->id);
    $oldDtmImage = $dtm->questions()->value('image');

    $dtmService->update($dtm, [
        'block1_science_id' => $science->id, 'block2_science_id' => $science->id,
        'title' => 'Rasmli DTM', 'duration_minutes' => 60,
        'questions' => [imageQuestion(['block' => 1, 'science_id' => $science->id, 'image' => UploadedFile::fake()->image('d2.png')])],
    ]);
    $newDtmImage = $dtm->questions()->value('image');

    $disk->assertMissing($oldDtmImage);
    $disk->assertExists($newDtmImage);

    $dtmService->delete($dtm->fresh());
    $disk->assertMissing($newDtmImage);

    $examService = app(LanguageExamTestService::class);
    $exam = $examService->create([
        'science_id' => $science->id, 'exam_type' => 'ielts', 'title' => 'Rasmli IELTS', 'duration_minutes' => 60,
        'questions' => [imageQuestion(['image' => UploadedFile::fake()->image('e1.png')])],
    ], $teacher->id);
    $examImage = $exam->questions()->value('image');

    $examService->update($exam, [
        'science_id' => $science->id, 'exam_type' => 'ielts', 'title' => 'Rasmli IELTS', 'duration_minutes' => 60,
        'questions' => [imageQuestion(['existing_image' => $examImage])],
    ]);
    expect($exam->questions()->value('image'))->toBe($examImage);
    $disk->assertExists($examImage);

    $examService->delete($exam->fresh());
    $disk->assertMissing($examImage);
});

test('deleting a topic also deletes the images of its tests', function () {
    $teacher = User::factory()->teacher()->create();
    $topic = imageTestTopic($teacher);

    $this->actingAs($teacher)->post(route('topic-tests.store'), imageTopicTestPayload($topic, [
        imageQuestion(['image' => UploadedFile::fake()->image('a.png')]),
    ]));
    $image = TopicTest::first()->questions()->value('image');

    $topic->delete();

    expect(TopicTest::count())->toBe(0);
    Storage::disk(TestQuestionImageService::DISK)->assertMissing($image);
});

test('deleting a teacher deletes only their own test images', function () {
    $teacher = User::factory()->teacher()->create();
    $otherTeacher = User::factory()->teacher()->create();
    $science = imageTestScience('Ingliz tili');
    $disk = Storage::disk(TestQuestionImageService::DISK);

    $payload = fn (string $file) => [
        'science_id' => $science->id, 'level' => 'B1', 'title' => 'Rasmli sertifikat', 'duration_minutes' => 30, 'price' => 0,
        'questions' => [imageQuestion(['image' => UploadedFile::fake()->image($file)])],
    ];
    $this->actingAs($teacher)->post(route('sertifikat-tests.store'), $payload('mine.png'));
    $this->actingAs($otherTeacher)->post(route('sertifikat-tests.store'), $payload('other.png'));

    $teacherImage = SertifikatTest::where('user_id', $teacher->id)->first()->questions()->value('image');
    $otherImage = SertifikatTest::where('user_id', $otherTeacher->id)->first()->questions()->value('image');

    $teacher->delete();

    $disk->assertMissing($teacherImage);
    $disk->assertExists($otherImage);
});

test('newly uploaded images are removed when saving the test fails', function () {
    $service = app(TestQuestionImageService::class);
    $disk = Storage::disk(TestQuestionImageService::DISK);
    $disk->put('test-questions/old.png', 'old');

    $questions = $service->resolve([
        imageQuestion(['image' => UploadedFile::fake()->image('new.png')]),
        imageQuestion(['existing_image' => 'test-questions/old.png']),
    ], ['test-questions/old.png']);
    $newImage = $questions[0]['image'];

    expect(fn () => $service->cleanupOnFailure($questions, ['test-questions/old.png'], fn () => throw new RuntimeException('DB xatosi')))
        ->toThrow(RuntimeException::class);

    $disk->assertMissing($newImage);
    $disk->assertExists('test-questions/old.png');
});
