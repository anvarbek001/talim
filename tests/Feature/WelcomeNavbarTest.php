<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('guests see the login and register buttons in the welcome header', function () {
    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('btn btn-outline-navy px-4">Kirish</a>', false)
        ->assertDontSee('aria-label="Profil menyusi"', false);
});

test('a logged in user sees their profile menu instead of login and register', function () {
    $teacher = User::factory()->create(['name' => 'Aziza Karimova']);
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)->get(route('welcome'))
        ->assertOk()
        ->assertSee('aria-label="Profil menyusi"', false)
        ->assertSee('Aziza Karimova')
        ->assertSee('AK')
        ->assertSee("O'qituvchi")
        ->assertSee(route('dashboard'), false)
        ->assertSee(route('profile.edit'), false)
        ->assertSee(route('logout'), false)
        ->assertDontSee('btn btn-outline-navy px-4">Kirish</a>', false);
});

test('the profile menu shows the student role', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($student)->get(route('welcome'))
        ->assertOk()
        ->assertSee("O'quvchi")
        ->assertSee('aria-label="Profil menyusi"', false);
});
