<?php

use App\Models\AllAccessPlan;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function badgeUser(string $role): User
{
    $user = User::factory()->create(['name' => 'Aziz Karimov']);
    $user->assignRole($role);

    return $user;
}

function badgePurchase(User $user, string $type, int $id, ?DateTimeInterface $expiresAt = null): void
{
    Purchase::create([
        'user_id' => $user->id, 'purchasable_type' => $type, 'purchasable_id' => $id,
        'price' => 1000, 'expires_at' => $expiresAt ?? now()->addMonth(),
    ]);
}

test('a premium teacher gets a golden name with a premium label in the header', function () {
    $teacher = badgeUser('teacher');
    badgePurchase($teacher, AllAccessPlan::class, AllAccessPlan::current()->id);

    expect($teacher->subscriptionBadge())->toMatchArray(['tier' => 'premium', 'label' => 'Premium']);

    $this->actingAs($teacher)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('uname uname--premium', false)
        ->assertSee('uname-badge uname-badge--premium', false);
});

test('group and games plans give their own colour and label', function () {
    $teacher = badgeUser('teacher');
    $plan = GroupPlan::where('max_groups', 10)->firstOrFail();
    badgePurchase($teacher, GroupPlan::class, $plan->id);
    badgePurchase($teacher, GamePlan::class, GamePlan::current()->id);

    expect($teacher->subscriptionBadge())->toMatchArray(['tier' => 'groups-lg', 'label' => "10 guruh · O'yinlar"]);

    $gamesOnly = badgeUser('teacher');
    badgePurchase($gamesOnly, GamePlan::class, GamePlan::current()->id);

    expect($gamesOnly->subscriptionBadge())->toMatchArray(['tier' => 'games', 'label' => "O'yinlar"]);
});

test('a teacher without an active plan keeps the plain name', function () {
    $teacher = badgeUser('teacher');
    badgePurchase($teacher, AllAccessPlan::class, AllAccessPlan::current()->id, now()->subDay());

    expect($teacher->subscriptionBadge())->toBeNull();

    $this->actingAs($teacher)->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('uname-badge uname-badge--', false);
});

test('a student subscribed to teachers is labelled by the number of subscriptions', function () {
    $student = badgeUser('student');

    expect($student->subscriptionBadge())->toBeNull();

    badgePurchase($student, User::class, badgeUser('teacher')->id);

    expect($student->fresh()->subscriptionBadge())->toMatchArray(['tier' => 'student', 'label' => 'Obunachi']);

    badgePurchase($student, User::class, badgeUser('teacher')->id);

    expect($student->fresh()->subscriptionBadge())->toMatchArray(['tier' => 'student-plus', 'label' => '2 ta obuna']);

    $this->actingAs($student->fresh())->get(route('student-statistics.index'))
        ->assertOk()
        ->assertSee('uname uname--student-plus', false)
        ->assertSee('2 ta obuna');
});
