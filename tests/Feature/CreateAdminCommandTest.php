<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('it creates a new admin with the typed password', function () {
    $this->artisan('admin:create', ['email' => 'Boss@Example.com', '--name' => 'Bosh Admin'])
        ->expectsQuestion('Parol (kamida 8 belgi)', 'super-secret-1')
        ->expectsQuestion('Parolni takrorlang', 'super-secret-1')
        ->assertSuccessful();

    $admin = User::where('email', 'boss@example.com')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->name)->toBe('Bosh Admin')
        ->and($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->email_verified_at)->not->toBeNull()
        ->and(Hash::check('super-secret-1', $admin->password))->toBeTrue();
});

test('it promotes an existing user and resets the password', function () {
    $user = User::factory()->create(['email' => 'old@example.com']);
    $user->assignRole('teacher');

    $this->artisan('admin:create', ['email' => 'old@example.com'])
        ->expectsConfirmation('old@example.com allaqachon mavjud. Unga admin roli va yangi parol berilsinmi?', 'yes')
        ->expectsQuestion('Parol (kamida 8 belgi)', 'new-password-9')
        ->expectsQuestion('Parolni takrorlang', 'new-password-9')
        ->assertSuccessful();

    $user->refresh();
    expect($user->hasRole('admin'))->toBeTrue()
        ->and(Hash::check('new-password-9', $user->password))->toBeTrue();
});

test('it rejects mismatched or short passwords', function () {
    $this->artisan('admin:create', ['email' => 'a@example.com'])
        ->expectsQuestion('Parol (kamida 8 belgi)', 'short')
        ->assertFailed();

    $this->artisan('admin:create', ['email' => 'a@example.com'])
        ->expectsQuestion('Parol (kamida 8 belgi)', 'long-enough-1')
        ->expectsQuestion('Parolni takrorlang', 'different-2')
        ->assertFailed();

    expect(User::where('email', 'a@example.com')->exists())->toBeFalse();
});
