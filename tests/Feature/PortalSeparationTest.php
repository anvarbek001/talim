<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('a university user is sent to the university section from teacher and student pages', function (string $routeName) {
    $universityUser = User::factory()->forUniversity()->create();

    $this->actingAs($universityUser)
        ->get(route($routeName))
        ->assertRedirect(route('universities.index'));
})->with(['dashboard', 'student_dashboard', 'tests.index', 'student-tests.index', 'books.mine']);

test('a university user can open the university section', function () {
    $universityUser = User::factory()->forUniversity()->create();

    $this->actingAs($universityUser)
        ->get(route('universities.index'))
        ->assertOk();
});

test('teachers and students are sent back to their own section from university pages', function (string $role) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $this->actingAs($user)
        ->get(route('guruhs.index'))
        ->assertRedirect(route('dashboard'));
})->with(['teacher', 'student']);

test('an admin is sent to the admin dashboard from university pages', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)
        ->get(route('universities.index'))
        ->assertRedirect(route('admin.dashboard'));
});

test('a university user logging in is redirected to the university section', function () {
    $universityUser = User::factory()->forUniversity()->create();

    $this->post('/login', [
        'email' => $universityUser->email,
        'password' => 'password',
    ])->assertRedirect(route('universities.index'));
});

test('both sections can open the shared payments page', function () {
    $universityUser = User::factory()->forUniversity()->create();
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($universityUser)->get(route('payments.index'))->assertOk();
    $this->actingAs($student)->get(route('payments.index'))->assertOk();
});

test('teachers can use interesting lessons inside the teacher panel', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)
        ->get(route('interesting.index'))
        ->assertOk()
        ->assertSee('Qiziqarli darslar')
        ->assertSee(route('tests.index'), false);

    $this->actingAs($teacher)->get(route('anagramma.index'))->assertOk();
    $this->actingAs($teacher)->get(route('yesno.index'))->assertOk();
});

test('university users still get interesting lessons in the university panel', function () {
    $universityUser = User::factory()->forUniversity()->create();

    $this->actingAs($universityUser)
        ->get(route('interesting.index'))
        ->assertOk()
        ->assertSee(route('guruhs.index'), false);
});

test('students cannot open interesting lessons management', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($student)
        ->get(route('anagramma.index'))
        ->assertRedirect(route('student_dashboard'));
});

test('teacher and student panels no longer link to the settings page', function (string $role, string $routeName) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertOk()
        ->assertDontSee(route('profile.edit'), false)
        ->assertDontSee('Sozlamalar');
})->with([
    ['teacher', 'dashboard'],
    ['student', 'student_dashboard'],
]);
