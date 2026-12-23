<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    config([
        'services.google.client_id' => 'test-client-id',
        'services.google.client_secret' => 'test-client-secret',
        'services.google.redirect' => 'http://wrong-host.test/auth/google/callback',
    ]);

    foreach (['student', 'teacher'] as $role) {
        Role::findOrCreate($role, 'web');
    }
});

function fakeGoogleUser(string $email = 'yangi@gmail.com'): void
{
    Socialite::fake('google', (new SocialiteUser)->map([
        'id' => 'google-123',
        'name' => 'Google Foydalanuvchi',
        'email' => $email,
    ])->setRaw(['email_verified' => true]));
}

test('login and register pages show the google buttons', function () {
    $this->get(route('login'))->assertOk()->assertSee(route('google.redirect'), false);
    $this->get(route('register'))->assertOk()->assertSee('googleSignupBtn', false);
});

test('the welcome navbar no longer links to the university login', function () {
    $this->get(route('welcome'))->assertOk()->assertDontSee(route('loginUniversity'), false);
});

test('the callback url follows the current site address, not APP_URL', function () {
    $driver = (new ReflectionMethod(GoogleAuthController::class, 'googleDriver'));

    $provider = $driver->invoke(app(GoogleAuthController::class));

    $redirectUrl = (new ReflectionProperty($provider, 'redirectUrl'))->getValue($provider);
    expect($redirectUrl)->toBe(route('google.callback'));
});

test('signing up with google from the register page creates the account with the chosen role', function () {
    fakeGoogleUser();

    $this->get(route('google.redirect', ['role' => 'teacher']))->assertRedirect();
    $this->get(route('google.callback'))->assertRedirect();

    $user = User::where('email', 'yangi@gmail.com')->firstOrFail();
    expect($user->google_id)->toBe('google-123')
        ->and($user->hasRole('teacher'))->toBeTrue()
        ->and($user->email_verified_at)->not->toBeNull();
    $this->assertAuthenticatedAs($user);
});

test('a new google user coming from the login page chooses a role first', function () {
    fakeGoogleUser();

    $this->get(route('google.redirect'));
    $this->get(route('google.callback'))->assertRedirect(route('google.choose-role'));
    $this->assertGuest();

    $this->get(route('google.choose-role'))->assertOk();
    $this->post(route('google.complete'), ['role' => 'student'])->assertRedirect();

    expect(User::where('email', 'yangi@gmail.com')->firstOrFail()->hasRole('student'))->toBeTrue();
    $this->assertAuthenticated();
});

test('an existing account with the same email is logged in and linked to google', function () {
    $existing = User::factory()->create(['email' => 'bor@gmail.com', 'google_id' => null]);
    $existing->assignRole('student');
    fakeGoogleUser('bor@gmail.com');

    $this->get(route('google.redirect'));
    $this->get(route('google.callback'))->assertRedirect();

    $this->assertAuthenticatedAs($existing);
    expect($existing->fresh()->google_id)->toBe('google-123')
        ->and(User::where('email', 'bor@gmail.com')->count())->toBe(1);
});

test('an existing account without a role is asked to choose one when signing in with google', function () {
    $user = User::factory()->create(['email' => 'rolsiz@gmail.com']);
    fakeGoogleUser('rolsiz@gmail.com');

    $this->get(route('google.callback'))->assertRedirect(route('google.choose-role'));
    $this->assertGuest();

    $this->get(route('google.choose-role'))->assertOk();

    $this->post(route('google.complete'), ['role' => 'teacher'])->assertRedirect();

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->hasRole('teacher'))->toBeTrue()
        ->and(User::count())->toBe(1);
});

test('an existing account without a role gets the role chosen on the register page', function () {
    $user = User::factory()->create(['email' => 'rolsiz@gmail.com']);
    fakeGoogleUser('rolsiz@gmail.com');

    $this->get(route('google.redirect', ['role' => 'student']));
    $this->get(route('google.callback'))->assertRedirect();

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->hasRole('student'))->toBeTrue();
});

test('an existing account that already has a role is signed in without being asked', function () {
    $user = User::factory()->create(['email' => 'bor@gmail.com']);
    $user->assignRole('teacher');
    fakeGoogleUser('bor@gmail.com');

    $this->get(route('google.callback'))->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->getRoleNames()->all())->toBe(['teacher']);
});
