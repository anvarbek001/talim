<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Str;

beforeEach(function () {
    // Video darslar hozircha o'chirilgan (config/features.php) — bu test
    // o'sha funksiyaning o'zi hali ishlashini tekshiradi.
    config(['features.lessons_enabled' => true]);
});

test('the student dashboard shows a subjects section linking to lessons and tests', function () {
    $teacher = User::factory()->teacher()->create();
    $student = User::factory()->student()->create();
    $lesson = makeLessonForBrowsing($teacher);

    $response = $this->actingAs($student)->get(route('student_dashboard'));

    $response->assertOk();
    $response->assertSee('Fanlar');
    $response->assertSee($lesson->science->title);
    $response->assertSee(route('student-lessons.teachers', $lesson->science), false);
    $response->assertSee(route('student-tests.index', ['science' => $lesson->science->id]), false);
});

test('the dashboard outputs its own page styles', function () {
    $this->seed(RolePermissionSeeder::class);

    $html = $this->actingAs(User::factory()->student()->create())
        ->get(route('student_dashboard'))
        ->assertSuccessful()
        ->getContent();

    expect(Str::before($html, '</head>'))->toContain('.stats-grid {')
        ->and(file_get_contents(public_path('css/layouts/student.css')))->not->toContain('@yield');
});
