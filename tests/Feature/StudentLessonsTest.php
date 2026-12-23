<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use App\Services\PurchaseService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    // Video darslar hozircha o'chirilgan (config/features.php) — bu fayl
    // o'sha funksiyaning o'zi hali ishlashini tekshiradi.
    config(['features.lessons_enabled' => true]);
});

function makeLessonForBrowsing(User $teacher, string $scienceTitle = 'Matematika', string $lessonTitle = 'Kvadrat tenglamalar'): Lesson
{
    $science = Science::firstOrCreate(['title' => $scienceTitle], ['icon' => 'bi-calculator', 'color' => '#6C5CE7']);
    $grade = Grade::firstOrCreate(['title' => '9-sinf']);

    $section = Section::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'title' => $lessonTitle.' bo\'limi',
        'description' => 'Bo\'lim tavsifi',
    ]);

    $topic = Topic::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'section_id' => $section->id,
        'title' => $lessonTitle,
        'description' => 'Mavzu tavsifi',
    ]);

    $lesson = Lesson::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'section_id' => $section->id,
        'topic_id' => $topic->id,
        'title' => $lessonTitle,
        'description' => 'Video dars tavsifi',
    ]);

    $lesson->lessonfiles()->create([
        'type' => 'youtube',
        'youtube_id' => 'aqz-KE-bpKQ',
        'lesson_file' => '',
    ]);

    return $lesson;
}

test('guests cannot see the student lessons catalog', function () {
    $this->get(route('student-lessons.index'))->assertRedirect(route('welcome'));
});

test('a student sees the sciences grid first', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $response = $this->actingAs($student)->get(route('student-lessons.index'));

    $response->assertOk();
    $response->assertSee($lesson->science->title);
    $response->assertDontSee($lesson->title);
});

test('a student can drill down from science to teacher to lessons', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Ismoil Rahimov']);
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $teachersResponse = $this->actingAs($student)->get(route('student-lessons.teachers', $lesson->science));
    $teachersResponse->assertOk();
    $teachersResponse->assertSee($teacher->name);

    $byTeacherResponse = $this->actingAs($student)->get(route('student-lessons.by-teacher', [$lesson->science, $teacher]));
    $byTeacherResponse->assertOk();
    $byTeacherResponse->assertSee($lesson->title);
    $byTeacherResponse->assertSee($lesson->grade->title);
});

test('the teachers listing shows a subscribe button when the teacher set a subscription price', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Ismoil Rahimov', 'subscription_price' => 30000]);
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $response = $this->actingAs($student)->get(route('student-lessons.teachers', $lesson->science));

    $response->assertOk();
    $response->assertSee('30 000 so');
    $response->assertDontSee('Obuna faol');
});

test('the teachers listing shows "obuna faol" once the student has subscribed to that teacher', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->teacher()->create(['name' => 'Ismoil Rahimov', 'subscription_price' => 30000]);
    $teacher->assignRole('teacher');
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => 30000])->save();
    $lesson = makeLessonForBrowsing($teacher);

    $this->actingAs($student)->post(route('student-purchases.store', ['teacher', $teacher->id]));

    $response = $this->actingAs($student)->get(route('student-lessons.teachers', $lesson->science));

    $response->assertOk();
    $response->assertSee('Obuna faol');
});

test('a student can open a free-preview lesson and watch it', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $response = $this->actingAs($student)->get(route('student-lessons.show', $lesson));

    $response->assertOk();
    $response->assertSee($lesson->title);
    $lessonVideo = $lesson->lessonfiles()->first();
    $response->assertSee('data-video-id="'.$lessonVideo->id.'"', false);
    $this->actingAs($student)->getJson(route('lesson-files.embed', $lessonVideo))
        ->assertOk()
        ->assertJsonFragment(['embedUrl' => $lessonVideo->embedUrl()]);
});

test('the teacher initials are shown as an avatar on the lesson watch page', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Ismoil Rahimov']);
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $response = $this->actingAs($student)->get(route('student-lessons.show', $lesson));

    $response->assertOk();
    $response->assertSee('teacher-chip-avatar', false);
    $response->assertSee('IR'); // teacher initials fallback (no avatar uploaded)
});

test('a priced lesson beyond the free preview limit is locked without a purchase', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();

    $lessons = [];
    for ($i = 1; $i <= Lesson::FREE_PREVIEW_COUNT + 1; $i++) {
        $lessons[] = makeLessonForBrowsing($teacher, lessonTitle: "Dars {$i}");
    }
    $lockedLesson = end($lessons);
    $lockedLesson->section->update(['price' => 15000]);

    $response = $this->actingAs($student)->get(route('student-lessons.show', $lockedLesson));

    $response->assertOk();
    $response->assertSee('Sotib olish');
    $response->assertDontSee('youtube.com/embed', false);
});

test('a student who purchased a priced lesson can watch it beyond the free preview limit', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();

    $lessons = [];
    for ($i = 1; $i <= Lesson::FREE_PREVIEW_COUNT + 1; $i++) {
        $lessons[] = makeLessonForBrowsing($teacher, lessonTitle: "Dars {$i}");
    }
    $lockedLesson = end($lessons);
    $lockedLesson->section->update(['price' => 15000]);
    $student->forceFill(['balance' => 15000])->save();

    app(PurchaseService::class)->purchase($student, $lockedLesson->section);

    $response = $this->actingAs($student)->get(route('student-lessons.show', $lockedLesson));

    $response->assertOk();
    $lockedLessonVideo = $lockedLesson->lessonfiles()->first();
    $response->assertSee('data-video-id="'.$lockedLessonVideo->id.'"', false);
    $this->actingAs($student)->getJson(route('lesson-files.embed', $lockedLessonVideo))
        ->assertOk()
        ->assertJsonFragment(['embedUrl' => $lockedLessonVideo->embedUrl()]);
});

test('a student can save and unsave a lesson', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $save = $this->actingAs($student)->post(route('student-lessons.save', $lesson));
    $save->assertRedirect();
    expect($student->savedLessons()->pluck('lessons.id')->all())->toBe([$lesson->id]);

    $savedIndex = $this->actingAs($student)->get(route('student-lessons.index', ['saved' => 1]));
    $savedIndex->assertOk();
    $savedIndex->assertSee($lesson->title);

    $unsave = $this->actingAs($student)->post(route('student-lessons.save', $lesson));
    $unsave->assertRedirect();
    expect($student->savedLessons()->pluck('lessons.id')->all())->toBe([]);
});

test('saving a lesson does not leak between students', function () {
    $teacher = User::factory()->teacher()->create();
    $studentA = User::factory()->student()->create();
    $studentB = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $this->actingAs($studentA)->post(route('student-lessons.save', $lesson));

    expect($studentA->savedLessons()->pluck('lessons.id')->all())->toBe([$lesson->id]);
    expect($studentB->savedLessons()->pluck('lessons.id')->all())->toBe([]);
});
