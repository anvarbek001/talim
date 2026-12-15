<?php

use App\Models\Grade;
use App\Models\Lesson;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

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

    $this->actingAs($teacher)->get(route('lessons.mine'))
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
