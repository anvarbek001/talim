<?php

use App\Models\University;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('students are sent to their own dashboard from teacher pages', function (string $routeName) {
    $this->actingAs(User::factory()->student()->create())
        ->get(route($routeName))
        ->assertRedirect(route('student_dashboard'));
})->with(['dashboard', 'book', 'books.mine', 'tests.index', 'topics.index', 'teacher-students.index', 'tests.questions-template']);

test('students cannot create teacher content', function () {
    $student = User::factory()->student()->create();

    $this->actingAs($student)->post(route('topic-tests.store'), ['title' => 'X'])->assertForbidden();
    $this->actingAs($student)->post(route('sections.store'), ['title' => 'X'])->assertForbidden();
    $this->actingAs($student)->post(route('books.store'), ['title' => 'X'])->assertForbidden();
});

test('teachers are sent to their own dashboard from student pages', function (string $routeName) {
    $this->actingAs(User::factory()->teacher()->create())
        ->get(route($routeName))
        ->assertRedirect(route('dashboard'));
})->with(['student_dashboard', 'student-books.index', 'student-statistics.index', 'student-payments.index', 'student-teachers.index']);

test('admins can open teacher content pages', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->get(route('tests.index'))->assertOk();
});

test('the lesson upload page requires login', function () {
    config(['features.lessons_enabled' => true]);

    $this->get(route('lesson'))->assertRedirect();
    $this->assertGuest();
});

test('an account without a role must choose one before using either cabinet', function () {
    $user = User::factory()->create();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('role.choose'));

    $this->get(route('dashboard'))->assertRedirect(route('role.choose'));
    $this->get(route('student_dashboard'))->assertRedirect(route('role.choose'));
    $this->get(route('role.choose'))->assertOk()->assertSee($user->email);

    $this->post(route('role.store'), ['role' => 'student'])
        ->assertRedirect(route('student_dashboard', absolute: false));

    expect($user->fresh()->getRoleNames()->all())->toBe(['student']);
});

test('a role cannot be changed again through the choose role page', function () {
    $student = User::factory()->student()->create();

    $this->actingAs($student)->get(route('role.choose'))->assertRedirect(route('student_dashboard'));
    $this->actingAs($student)->post(route('role.store'), ['role' => 'teacher']);

    expect($student->fresh()->hasRole('teacher'))->toBeFalse();
});

test('university registration requires an existing university', function () {
    $payload = [
        'name' => 'OTM',
        'email' => 'otm@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    $this->post(route('registerUniversity'), $payload)->assertSessionHasErrors('university_id');
    $this->post(route('registerUniversity'), $payload + ['university_id' => 999])->assertSessionHasErrors('university_id');
    $this->assertGuest();

    $university = University::factory()->create();
    $this->post(route('registerUniversity'), $payload + ['university_id' => $university->id])
        ->assertRedirect(route('universities.index'));

    expect(auth()->user()->isUniversityUser())->toBeTrue();
});

test('google sign in with an unverified email does not take over an existing account', function () {
    config(['services.google.client_id' => 'id', 'services.google.client_secret' => 'secret']);
    $victim = User::factory()->teacher()->create(['email' => 'qurbon@gmail.com']);

    Socialite::fake('google', (new SocialiteUser)->map([
        'id' => 'attacker-google-id',
        'name' => 'Hujumchi',
        'email' => 'qurbon@gmail.com',
    ])->setRaw(['email_verified' => false]));

    $this->get(route('google.callback'))->assertRedirect(route('login'));

    $this->assertGuest();
    expect($victim->fresh()->google_id)->toBeNull();
});

test('an admin cannot remove their own admin role', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->put(route('admin.users.update', $admin), [
        'name' => $admin->name,
        'email' => $admin->email,
        'role' => 'student',
    ])->assertSessionHasErrors('role');

    expect($admin->fresh()->hasRole('admin'))->toBeTrue();
});
