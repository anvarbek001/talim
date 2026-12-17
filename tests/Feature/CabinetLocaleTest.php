<?php

use App\Http\Middleware\SetPublicLocale;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('teacher cabinet is uzbek by default', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('<html lang="uz"', false)
        ->assertSee('Testlarim')
        ->assertSee('Chiqish');
});

test('teacher cabinet renders in russian when the user prefers russian', function () {
    $teacher = User::factory()->create(['locale' => 'ru']);
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('<html lang="ru"', false)
        ->assertSee('Мои тесты')
        ->assertSee('Выйти')
        ->assertDontSee('Testlarim');
});

test('student cabinet renders in russian when the user prefers russian', function () {
    $student = User::factory()->create(['locale' => 'ru', 'name' => 'Ali Valiyev']);
    $student->assignRole('student');

    $this->actingAs($student)
        ->get(route('student_dashboard'))
        ->assertOk()
        ->assertSee('<html lang="ru"', false)
        ->assertSeeText('Привет, Ali!')
        ->assertSee('Выйти');
});

test('locale switch stores the language on the user and in the session', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)
        ->from(route('dashboard'))
        ->post(route('locale.switch'), ['locale' => 'ru'])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas(SetPublicLocale::SESSION_KEY, 'ru');

    expect($teacher->fresh()->locale)->toBe('ru');

    $this->actingAs($teacher->fresh())
        ->get(route('dashboard'))
        ->assertSee('Мои тесты');
});

test('locale switch rejects unsupported languages', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)
        ->post(route('locale.switch'), ['locale' => 'de'])
        ->assertSessionHasErrors('locale');

    expect($teacher->fresh()->locale)->toBeNull();
});

test('a user registering from the russian site keeps russian as their language', function () {
    $this->get(route('ru.catalog.index'))->assertOk();

    $this->post(route('register'), [
        'name' => 'Test User',
        'email' => 'ru-user@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'student',
    ]);

    expect(User::where('email', 'ru-user@example.com')->value('locale'))->toBe('ru');
});
