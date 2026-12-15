<?php

use App\Jobs\UploadLessonVideoToYoutube;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use App\Services\YoutubeUploadService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    config(['features.lessons_enabled' => true]);
    $this->seed(RolePermissionSeeder::class);
});

function orderSection(User $teacher, Science $science, Grade $grade, string $title): Section
{
    return Section::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'title' => $title,
    ]);
}

function orderTopic(Section $section, string $title): Topic
{
    return Topic::create([
        'user_id' => $section->user_id,
        'science_id' => $section->science_id,
        'grade_id' => $section->grade_id,
        'section_id' => $section->id,
        'title' => $title,
    ]);
}

function orderLesson(Topic $topic, string $title): Lesson
{
    return Lesson::create([
        'user_id' => $topic->user_id,
        'science_id' => $topic->science_id,
        'grade_id' => $topic->grade_id,
        'section_id' => $topic->section_id,
        'topic_id' => $topic->id,
        'title' => $title,
        'description' => 'Tavsif',
    ]);
}

test('my lessons are grouped by section and ordered from the first topic', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $science = new Science(['title' => 'Matematika', 'icon' => 'bi-calculator']);
    $science->color = '#6C5CE7';
    $science->save();
    $grade = Grade::create(['title' => '5-sinf']);

    $algebra = orderSection($teacher, $science, $grade, 'Algebra bolimi');
    $geometry = orderSection($teacher, $science, $grade, 'Geometriya bolimi');

    $topic1 = orderTopic($algebra, 'Natural sonlar');
    $topic2 = orderTopic($algebra, 'Kasrlar');
    $topic3 = orderTopic($algebra, 'Tenglamalar');
    $geoTopic1 = orderTopic($geometry, 'Uchburchaklar');

    // Darslar aralash tartibda joylangan: avval 3-mavzu, keyin geometriya, oxirida 1-mavzu.
    orderLesson($topic3, 'Dars C tenglama');
    orderLesson($geoTopic1, 'Dars D uchburchak');
    orderLesson($topic2, 'Dars B kasr');
    orderLesson($topic1, 'Dars A natural');

    $this->actingAs($teacher)->get(route('lessons.mine', ['section' => 'all']))
        ->assertOk()
        ->assertSeeInOrder([
            'Algebra bolimi',
            '1-mavzu', 'Natural sonlar', 'Dars A natural',
            '2-mavzu', 'Kasrlar', 'Dars B kasr',
            '3-mavzu', 'Tenglamalar', 'Dars C tenglama',
            'Geometriya bolimi',
            '1-mavzu', 'Uchburchaklar', 'Dars D uchburchak',
        ]);
});

test('my lessons search still filters by lesson title', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $science = new Science(['title' => 'Fizika', 'icon' => 'bi-lightning']);
    $science->color = '#000000';
    $science->save();
    $section = orderSection($teacher, $science, Grade::create(['title' => '7-sinf']), 'Mexanika');
    orderLesson(orderTopic($section, 'Tezlik'), 'Tezlik darsi');
    orderLesson(orderTopic($section, 'Kuch'), 'Kuch darsi');

    $this->actingAs($teacher)->get(route('lessons.mine', ['q' => 'Kuch']))
        ->assertOk()
        ->assertSee('Kuch darsi')
        ->assertDontSee('Tezlik darsi');
});

function editSetup(): array
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $science = new Science(['title' => 'Kimyo', 'icon' => 'bi-droplet']);
    $science->color = '#12B886';
    $science->save();
    $grade = Grade::create(['title' => '8-sinf']);
    $section = orderSection($teacher, $science, $grade, 'Organik kimyo');
    $otherSection = orderSection($teacher, $science, $grade, 'Anorganik kimyo');
    $topic = orderTopic($section, 'Uglevodorodlar');
    $otherTopic = orderTopic($otherSection, 'Tuzlar');
    $lesson = orderLesson($topic, 'Eski nom');

    return compact('teacher', 'topic', 'otherTopic', 'lesson', 'otherSection');
}

test('the my lessons page offers an edit button for each lesson', function () {
    ['teacher' => $teacher, 'lesson' => $lesson] = editSetup();

    $this->actingAs($teacher)->get(route('lessons.mine'))
        ->assertOk()
        ->assertSee(route('lessons.update', $lesson), false)
        ->assertSee('id="lessonEditDialog"', false);
});

test('a teacher can edit the title, description and topic of their lesson', function () {
    ['teacher' => $teacher, 'lesson' => $lesson, 'otherTopic' => $otherTopic, 'otherSection' => $otherSection] = editSetup();

    $this->actingAs($teacher)->put(route('lessons.update', $lesson), [
        'title' => 'Yangi nom',
        'description' => 'Yangi tavsif',
        'topic_id' => $otherTopic->id,
    ])->assertRedirect(route('lessons.mine'))->assertSessionHas('success');

    $lesson->refresh();
    expect($lesson->title)->toBe('Yangi nom')
        ->and($lesson->description)->toBe('Yangi tavsif')
        ->and($lesson->topic_id)->toBe($otherTopic->id)
        ->and($lesson->section_id)->toBe($otherSection->id);
});

test('a teacher cannot edit another teachers lesson or move it to a foreign topic', function () {
    ['lesson' => $lesson, 'topic' => $topic] = editSetup();
    ['teacher' => $intruder, 'lesson' => $intruderLesson] = editSetup();

    $this->actingAs($intruder)->put(route('lessons.update', $lesson), [
        'title' => 'Buzilgan', 'topic_id' => $topic->id,
    ])->assertForbidden();

    $this->actingAs($intruder)->put(route('lessons.update', $intruderLesson), [
        'title' => 'Begona mavzuga', 'topic_id' => $topic->id,
    ])->assertSessionHasErrors('topic_id');

    expect($lesson->fresh()->title)->toBe('Eski nom')
        ->and($intruderLesson->fresh()->topic_id)->not->toBe($topic->id);
});

test('editing validates the title', function () {
    ['teacher' => $teacher, 'lesson' => $lesson, 'topic' => $topic] = editSetup();

    $this->actingAs($teacher)->from(route('lessons.mine'))->put(route('lessons.update', $lesson), [
        'title' => 'ab', 'topic_id' => $topic->id, '_lesson_action' => route('lessons.update', $lesson),
    ])->assertSessionHasErrors('title');

    expect($lesson->fresh()->title)->toBe('Eski nom');
});

test('a teacher can replace a video link, add a new one and remove a video while editing', function () {
    ['teacher' => $teacher, 'lesson' => $lesson, 'topic' => $topic] = editSetup();
    $keep = $lesson->lessonfiles()->create(['title' => 'Birinchi', 'type' => 'youtube', 'youtube_id' => 'AAAAAAAAAAA', 'lesson_file' => '', 'status' => 'ready']);
    $drop = $lesson->lessonfiles()->create(['title' => 'Ortiqcha', 'type' => 'youtube', 'youtube_id' => 'BBBBBBBBBBB', 'lesson_file' => '', 'status' => 'ready']);

    $this->actingAs($teacher)->get(route('lessons.mine'))
        ->assertOk()
        ->assertSee('https:\/\/youtu.be\/AAAAAAAAAAA', false)
        ->assertSee("Video qo'shish", false);

    $this->actingAs($teacher)->put(route('lessons.update', $lesson), [
        'title' => 'Eski nom',
        'topic_id' => $topic->id,
        'videos' => [
            ['id' => $keep->id, 'title' => 'Yangilangan', 'url' => 'https://www.youtube.com/watch?v=CCCCCCCCCCC'],
            ['id' => $drop->id, 'title' => 'Ortiqcha', 'url' => 'https://youtu.be/BBBBBBBBBBB'],
            ['title' => 'Qo\'shimcha', 'url' => 'https://youtu.be/DDDDDDDDDDD'],
        ],
        'remove_videos' => [$drop->id],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $videos = $lesson->lessonfiles()->where('type', 'youtube')->orderBy('id')->get();

    expect($videos->pluck('youtube_id')->all())->toBe(['CCCCCCCCCCC', 'DDDDDDDDDDD'])
        ->and($videos->first()->title)->toBe('Yangilangan')
        ->and($videos->last()->title)->toBe("Qo'shimcha");
});

test('a link replaces a video that is still uploading and the upload job then skips it', function () {
    Storage::fake('local');
    ['teacher' => $teacher, 'lesson' => $lesson, 'topic' => $topic] = editSetup();
    Storage::disk('local')->put('lesson-videos/tmp.mp4', 'video');
    $pending = $lesson->lessonfiles()->create(['title' => 'Yuklanmoqda', 'type' => 'youtube', 'youtube_id' => null, 'lesson_file' => 'lesson-videos/tmp.mp4', 'status' => 'pending']);

    $this->actingAs($teacher)->put(route('lessons.update', $lesson), [
        'title' => 'Eski nom',
        'topic_id' => $topic->id,
        'videos' => [['id' => $pending->id, 'title' => 'Yuklanmoqda', 'url' => 'https://youtu.be/EEEEEEEEEEE']],
    ])->assertSessionHasNoErrors();

    $pending->refresh();
    expect($pending->youtube_id)->toBe('EEEEEEEEEEE')
        ->and($pending->status)->toBe('ready');
    Storage::disk('local')->assertMissing('lesson-videos/tmp.mp4');

    $uploader = Mockery::mock(YoutubeUploadService::class);
    $uploader->shouldNotReceive('upload');
    (new UploadLessonVideoToYoutube($pending->id))->handle($uploader);

    expect($pending->fresh()->youtube_id)->toBe('EEEEEEEEEEE');
});

test('an invalid video link is rejected', function () {
    ['teacher' => $teacher, 'lesson' => $lesson, 'topic' => $topic] = editSetup();

    $this->actingAs($teacher)->put(route('lessons.update', $lesson), [
        'title' => 'Eski nom',
        'topic_id' => $topic->id,
        'videos' => [['url' => 'https://example.com/video']],
    ])->assertSessionHasErrors('videos.0.url');

    expect($lesson->lessonfiles()->count())->toBe(0);
});

test('a teacher cannot touch videos of another lesson through the edit form', function () {
    ['teacher' => $teacher, 'lesson' => $lesson, 'topic' => $topic] = editSetup();
    ['lesson' => $foreignLesson] = editSetup();
    $foreignVideo = $foreignLesson->lessonfiles()->create(['title' => 'Begona', 'type' => 'youtube', 'youtube_id' => 'FFFFFFFFFFF', 'lesson_file' => '', 'status' => 'ready']);

    $this->actingAs($teacher)->put(route('lessons.update', $lesson), [
        'title' => 'Eski nom',
        'topic_id' => $topic->id,
        'videos' => [['id' => $foreignVideo->id, 'url' => 'https://youtu.be/GGGGGGGGGGG']],
        'remove_videos' => [$foreignVideo->id],
    ])->assertSessionHasNoErrors();

    expect($foreignVideo->fresh())->not->toBeNull()
        ->and($foreignVideo->fresh()->youtube_id)->toBe('FFFFFFFFFFF')
        ->and($lesson->lessonfiles()->count())->toBe(0);
});

function tabsSetup(): array
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $science = new Science(['title' => 'Tarix', 'icon' => 'bi-hourglass']);
    $science->color = '#F2A93B';
    $science->save();
    $grade = Grade::create(['title' => '6-sinf']);

    $first = orderSection($teacher, $science, $grade, 'Qadimgi dunyo');
    $second = orderSection($teacher, $science, $grade, 'Orta asrlar');
    orderLesson(orderTopic($first, 'Misr'), 'Misr piramidalari darsi');
    orderLesson(orderTopic($second, 'Temuriylar'), 'Amir Temur darsi');

    return compact('teacher', 'first', 'second');
}

test('my lessons shows section tabs and opens the first section by default', function () {
    ['teacher' => $teacher, 'first' => $first, 'second' => $second] = tabsSetup();

    $this->actingAs($teacher)->get(route('lessons.mine'))
        ->assertOk()
        ->assertSee(route('lessons.mine', ['section' => $first->id]), false)
        ->assertSee(route('lessons.mine', ['section' => $second->id]), false)
        ->assertSee(route('lessons.mine', ['section' => 'all']), false)
        ->assertSee('lesson-card-title">Misr piramidalari darsi', false)
        ->assertDontSee('lesson-card-title">Amir Temur darsi', false);
});

test('clicking a section tab loads only that sections lessons', function () {
    ['teacher' => $teacher, 'second' => $second] = tabsSetup();

    $this->actingAs($teacher)->get(route('lessons.mine', ['section' => $second->id]))
        ->assertOk()
        ->assertSee('lesson-card-title">Amir Temur darsi', false)
        ->assertDontSee('lesson-card-title">Misr piramidalari darsi', false);
});

test('the all tab and search look across every section', function () {
    ['teacher' => $teacher] = tabsSetup();

    $this->actingAs($teacher)->get(route('lessons.mine', ['section' => 'all']))
        ->assertSee('lesson-card-title">Misr piramidalari darsi', false)
        ->assertSee('lesson-card-title">Amir Temur darsi', false);

    $this->actingAs($teacher)->get(route('lessons.mine', ['q' => 'Temur']))
        ->assertSee('lesson-card-title">Amir Temur darsi', false)
        ->assertDontSee('lesson-card-title">Misr piramidalari darsi', false);
});

test('a teacher cannot open another teachers section through the tab parameter', function () {
    ['teacher' => $teacher] = tabsSetup();
    ['second' => $foreignSection] = tabsSetup();

    $this->actingAs($teacher)->get(route('lessons.mine', ['section' => $foreignSection->id]))
        ->assertOk()
        ->assertSee('lesson-card-title">Misr piramidalari darsi', false)
        ->assertDontSee(route('lessons.mine', ['section' => $foreignSection->id]), false);
});
