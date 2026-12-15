<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config(['features.lessons_enabled' => true]);
    $this->seed(RolePermissionSeeder::class);
});

/**
 * @return array{0: User, 1: Science, 2: Grade}
 */
function speedTeacherSetup(): array
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    $science = new Science(['title' => 'Dasturlash', 'icon' => 'bi-code-slash']);
    $science->color = '#000000';
    $science->save();

    return [$teacher, $science, Grade::create(['title' => 'boshqa'])];
}

function speedTopic(Section $section, string $title): Topic
{
    return Topic::create([
        'user_id' => $section->user_id,
        'science_id' => $section->science_id,
        'grade_id' => $section->grade_id,
        'section_id' => $section->id,
        'title' => $title,
    ]);
}

test('topics page lists sections and topics in creation order, not alphabetically', function () {
    [$teacher, $science, $grade] = speedTeacherSetup();

    $html = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'HTML darslari']);
    $css = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'CSS darslari']);
    speedTopic($css, 'CSS kirish');
    speedTopic($html, 'Zeta teglar');
    speedTopic($html, 'Alfa atributlar');

    $this->actingAs($teacher)
        ->get(route('topics.index'))
        ->assertOk()
        ->assertSeeInOrder([
            'section-block-title"><i class="bi bi-folder2"></i> HTML darslari',
            'Zeta teglar',
            'Alfa atributlar',
            'section-block-title"><i class="bi bi-folder2"></i> CSS darslari',
            'CSS kirish',
        ], false);
});

test('youtube thumbnails are fetched once and then served from the cache', function () {
    Http::fake(['img.youtube.com/*' => Http::response('jpeg-bytes', 200)]);

    [$teacher, $science, $grade] = speedTeacherSetup();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'HTML']);
    $topic = speedTopic($section, 'Kirish');
    $lesson = Lesson::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => 'Dars', 'description' => 'x',
    ]);
    $video = LessonFile::create([
        'lesson_id' => $lesson->id, 'type' => 'youtube', 'youtube_id' => 'dQw4w9WgXcQ', 'status' => 'ready', 'lesson_file' => '',
    ]);

    $this->actingAs($teacher)->get(route('lesson-files.thumbnail', $video))->assertOk()->assertContent('jpeg-bytes');
    $this->actingAs($teacher)->get(route('lesson-files.thumbnail', $video))->assertOk()->assertContent('jpeg-bytes');

    Http::assertSentCount(1);
});

test('my lessons page shows a click-to-play poster instead of loading youtube players upfront', function () {
    [$teacher, $science, $grade] = speedTeacherSetup();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'HTML']);
    $topic = speedTopic($section, 'Kirish');
    $lesson = Lesson::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => 'Dars', 'description' => 'x',
    ]);
    LessonFile::create([
        'lesson_id' => $lesson->id, 'type' => 'youtube', 'youtube_id' => 'dQw4w9WgXcQ', 'status' => 'ready', 'lesson_file' => '',
    ]);

    $this->actingAs($teacher)
        ->get(route('lessons.mine'))
        ->assertOk()
        ->assertSee('data-video-version="'.substr(md5('dQw4w9WgXcQ'), 0, 8).'"', false)
        ->assertSee('renderVideoPoster(el.dataset.videoId', false)
        ->assertDontSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
});

test('welcome page data is cached and refreshed once a day', function () {
    [$teacher, $science, $grade] = speedTeacherSetup();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'HTML']);
    $topic = speedTopic($section, 'Kirish');
    $makeLesson = fn () => Lesson::create([
        'user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id,
        'section_id' => $section->id, 'topic_id' => $topic->id, 'title' => 'Dars', 'description' => 'x',
    ]);

    $makeLesson();
    expect($this->get(route('welcome'))->assertOk()->viewData('overview')['lessons_count'])->toBe(1);

    $makeLesson();
    expect($this->get(route('welcome'))->viewData('overview')['lessons_count'])->toBe(1);

    $this->travel(25)->hours();
    expect($this->get(route('welcome'))->viewData('overview')['lessons_count'])->toBe(2);
});
