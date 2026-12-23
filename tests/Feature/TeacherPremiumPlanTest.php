<?php

use App\Enums\GameType;
use App\Models\AllAccessPlan;
use App\Models\ClickTransaction;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.live_lessons_enabled' => true]);
});

function premiumTeacher(int $balance = 0): User
{
    $teacher = User::factory()->teacher()->create(['balance' => $balance]);
    $teacher->assignRole('teacher');

    return $teacher;
}

test('the premium plan bundles 15 groups and games for 210 000 som', function () {
    $bundle = AllAccessPlan::current();

    expect($bundle->price)->toBe(210000)
        ->and($bundle->max_groups)->toBe(15)
        ->and($bundle->price)->toBeLessThan(GroupPlan::max('price') + GamePlan::current()->price);
});

test('the plans page shows the premium plan and every separate plan with prices', function () {
    $teacher = premiumTeacher();

    $this->actingAs($teacher)->get(route('teacher-plans.index'))
        ->assertOk()
        ->assertSee('Premium paket')
        ->assertSee('210 000')
        ->assertSee('214 000')
        ->assertSee('4 000')
        ->assertSee('15 000')
        ->assertSee('80 000')
        ->assertSee('199 000')
        ->assertSee(route('student-purchases.store', ['all_access', AllAccessPlan::current()->id]), false);
});

test('students cannot open the teacher plans page', function () {
    $student = User::factory()->student()->create();
    $student->assignRole('student');

    $this->actingAs($student)->get(route('teacher-plans.index'))->assertRedirect(route('student_dashboard'));
});

test('buying the premium plan from balance unlocks premium games and the group limit', function () {
    $teacher = premiumTeacher(400000);
    $bundle = AllAccessPlan::current();

    expect($teacher->canUsePremiumGames())->toBeFalse()
        ->and($teacher->groupSlotLimit())->toBe(User::FREE_GROUP_SLOTS);

    $this->actingAs($teacher)
        ->post(route('student-purchases.store', ['all_access', $bundle->id]))
        ->assertSessionHas('success');

    $teacher->refresh();
    expect($teacher->balance)->toEqual(190000)
        ->and($teacher->hasAllAccess())->toBeTrue()
        ->and($teacher->canUsePremiumGames())->toBeTrue()
        ->and($teacher->groupSlotLimit())->toBe(15);

    $this->actingAs($teacher)->get(route('games.index', GameType::Quiz))->assertOk();
});

test('an existing separate group plan keeps working next to the premium plan', function () {
    $teacher = premiumTeacher();
    $smallPlan = GroupPlan::orderBy('max_groups')->first();

    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => GroupPlan::class,
        'purchasable_id' => $smallPlan->id,
        'price' => $smallPlan->price,
        'expires_at' => now()->addMonth(),
    ]);

    expect($teacher->groupSlotLimit())->toBe($smallPlan->max_groups)
        ->and($teacher->canUsePremiumGames())->toBeFalse();

    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id,
        'price' => 210000,
        'expires_at' => now()->addMonth(),
    ]);

    expect($teacher->groupSlotLimit())->toBe(15)
        ->and($teacher->canUsePremiumGames())->toBeTrue();
});

test('an expired premium plan no longer grants access', function () {
    $teacher = premiumTeacher();

    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id,
        'price' => 210000,
        'expires_at' => now()->subDay(),
    ]);

    expect($teacher->hasAllAccess())->toBeFalse()
        ->and($teacher->canUsePremiumGames())->toBeFalse()
        ->and($teacher->groupSlotLimit())->toBe(User::FREE_GROUP_SLOTS);
});

test('the premium plan can be paid with click', function () {
    config(['services.click.service_id' => '1', 'services.click.merchant_id' => '1', 'services.click.secret_key' => 'x']);
    $teacher = premiumTeacher();

    $this->actingAs($teacher)
        ->post(route('click.pay', ['all_access', AllAccessPlan::current()->id]))
        ->assertRedirect();

    expect(ClickTransaction::where('purchasable_type', AllAccessPlan::class)->where('amount', 210000)->exists())->toBeTrue();
});
