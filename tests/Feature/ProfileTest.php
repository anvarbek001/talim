<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('a teacher sees the avatar upload and delete-account sections on the settings page', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $response = $this->actingAs($teacher)->get(route('profile.edit'));

    $response->assertOk();
    $response->assertSee('Profil rasmi');
    $response->assertSee("Hisobni o'chirish");
    $response->assertSee("Parolni o'zgartirish");
});

test('a teacher can set their monthly subscription price', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->create(['subscription_price' => 0]);
    $teacher->assignRole('teacher');

    $response = $this->actingAs($teacher)->patch(route('profile.subscription-price'), [
        'subscription_price' => 45000,
    ]);

    $response->assertRedirect(route('profile.edit'));
    expect($teacher->fresh()->subscription_price)->toBe(45000);
});

test('a student cannot set a subscription price', function () {
    $this->seed(RolePermissionSeeder::class);
    $student = User::factory()->create();
    $student->assignRole('student');

    $response = $this->actingAs($student)->patch(route('profile.subscription-price'), [
        'subscription_price' => 45000,
    ]);

    $response->assertForbidden();
});

test('a student only sees the password and theme sections on the settings page', function () {
    $this->seed(RolePermissionSeeder::class);
    $student = User::factory()->create();
    $student->assignRole('student');

    $response = $this->actingAs($student)->get(route('profile.edit'));

    $response->assertOk();
    $response->assertSee("Parolni o'zgartirish");
    $response->assertSee("Ko'rinish rejimi");
    $response->assertDontSee('Profil rasmi');
    $response->assertDontSee("Hisobni o'chirish");
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('the theme is switched in the settings instead of the navbar', function (string $role) {
    $user = User::factory()->{$role}()->create();

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertSuccessful()
        ->assertSee('id="settingsThemeToggle"', false)
        ->assertDontSee('id="themeToggle"', false);
})->with(['teacher', 'student']);
