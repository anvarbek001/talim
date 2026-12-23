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

test('teachers and students are sent back to their own section from university pages', function (string $role, string $home) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $this->actingAs($user)
        ->get(route('guruhs.index'))
        ->assertRedirect(route($home));
})->with([
    'teacher' => ['teacher', 'dashboard'],
    'student' => ['student', 'student_dashboard'],
]);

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
        ->assertSee("O'quv o'yinlari")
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

test('teacher and student panels reach settings only through the account menu', function (string $role, string $routeName) {
    $user = User::factory()->create();
    $user->assignRole($role);

    $html = $this->actingAs($user)
        ->get(route($routeName))
        ->assertOk()
        ->getContent();

    $menuStart = strpos($html, '<details class="account-menu"');
    $menuEnd = strpos($html, '</details>', (int) $menuStart);
    $withoutMenu = substr($html, 0, (int) $menuStart).substr($html, (int) $menuEnd);

    expect($menuStart)->not->toBeFalse()
        ->and(substr($html, (int) $menuStart, $menuEnd - $menuStart))->toContain(route('profile.edit'))
        ->and(substr_count($withoutMenu, '>'.__('Sozlamalar').'<'))->toBe(0);
})->with([
    ['teacher', 'dashboard'],
    ['student', 'student_dashboard'],
]);
