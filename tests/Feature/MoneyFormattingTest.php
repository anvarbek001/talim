<?php

use App\Models\University;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('the top-up minimum in the validation message is shown with thousand separators', function () {
    $this->actingAs(User::factory()->student()->create())
        ->from(route('student-payments.index'))
        ->post(route('click.topup'), ['amount' => 100])
        ->assertSessionHasErrors(['amount' => "Eng kamida 5 000 so'm kiritish kerak."]);
});

test('the university panel shows the balance formatted', function () {
    $user = User::factory()->create(['university_id' => University::factory()->create()->id]);
    $user->forceFill(['balance' => 1250000])->save();

    $this->actingAs($user)->get(route('universities.index'))
        ->assertOk()
        ->assertSee("1 250 000 so'm", false);
});

test('the suggestion button blinks slowly but respects reduced motion', function () {
    $this->actingAs(User::factory()->student()->create())->get(route('student_dashboard'))
        ->assertOk()
        ->assertSee('animation: sg-blink 2.4s ease-in-out infinite', false)
        ->assertSee('prefers-reduced-motion', false);
});

test('every page links a real favicon including google-friendly 48px multiples', function () {
    expect(filesize(public_path('favicon.ico')))->toBeGreaterThan(0);

    foreach (['icons/favicon-48x48.png' => 48, 'icons/favicon-96x96.png' => 96, 'icons/icon-192.png' => 192, 'icons/icon-512.png' => 512, 'icons/apple-touch-icon.png' => 180] as $file => $size) {
        [$width, $height] = getimagesize(public_path($file));
        expect([$width, $height])->toBe([$size, $size]);
    }

    foreach ([route('welcome'), route('login'), route('register')] as $url) {
        $this->get($url)->assertOk()
            ->assertSee('icons/favicon-48x48.png', false)
            ->assertSee('rel="apple-touch-icon"', false);
    }

    $this->get(route('welcome'))->assertSee('"logo":"'.asset('icons/icon-512.png').'"', false);

    $this->actingAs(User::factory()->teacher()->create())->get(route('dashboard'))->assertSee('icons/favicon-48x48.png', false);
});
