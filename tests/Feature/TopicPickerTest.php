<?php

use App\Models\Section;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.ai_enabled' => true]);
});

/**
 * @return array{0: User, 1: Topic}
 */
function topicPickerTeacherWithTopic(): array
{
    $teacher = curriculumTeacher();
    [$science, $grade] = curriculumReference();
    $section = Section::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'title' => 'Mexanika', 'description' => null, 'price' => 0]);
    $topic = Topic::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'title' => 'Tezlik', 'description' => null]);

    return [$teacher, $topic];
}

test('the test page groups topics like the lesson page and offers live search', function () {
    [$teacher, $topic] = topicPickerTeacherWithTopic();

    $html = $this->actingAs($teacher)->get(route('tests.index'))
        ->assertOk()
        ->assertSee('<optgroup label="Fizika · 7-sinf · Mexanika">', false)
        ->assertSee('id="topic_test_topic_id"', false)
        ->assertSee('id="edit_topic_test_topic_id"', false)
        ->assertSee('data-science="'.$topic->science_id.'"', false)
        ->assertSee('window.TopicPicker', false)
        ->assertDontSee('Fizika | 7-sinf', false)
        ->getContent();

    expect(substr_count($html, 'data-topic-picker-search'))->toBeGreaterThanOrEqual(2)
        ->and(substr_count($html, 'window.TopicPicker = '))->toBe(1);
});

test('the lesson page and the ai test generator use the searchable topic picker', function () {
    [$teacher] = topicPickerTeacherWithTopic();

    $this->actingAs($teacher)->get(route('lesson'))
        ->assertOk()
        ->assertSee('id="lessonTopic"', false)
        ->assertSee('data-topic-picker-search', false)
        ->assertSee('<optgroup label="Fizika · 7-sinf · Mexanika">', false);

    $this->actingAs($teacher)
        ->withSession(['ai_questions' => [['question' => 'Savol?', 'options' => ['a', 'b', 'c', 'd'], 'correct_index' => 0, 'explanation' => '']]])
        ->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee('id="save_topic_id"', false)
        ->assertSee('data-topic-picker-search', false)
        ->assertSee('<optgroup label="Fizika · 7-sinf · Mexanika">', false);
});

test('the topic picker keeps the previously chosen topic after a validation error', function () {
    [$teacher, $topic] = topicPickerTeacherWithTopic();

    $this->actingAs($teacher)
        ->withSession(['_old_input' => ['topic_id' => (string) $topic->id]])
        ->get(route('tests.index'))
        ->assertSee('<option value="'.$topic->id.'" selected', false);
});
