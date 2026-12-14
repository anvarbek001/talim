<?php

use App\Models\AllAccessPlan;
use App\Models\Purchase;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.ai_enabled' => true]);
});

function accessUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole($role);

    return $user;
}

function givePremium(User $teacher, ?DateTimeInterface $expiresAt = null): void
{
    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id,
        'price' => 99000,
        'expires_at' => $expiresAt ?? now()->addMonth(),
    ]);
}

function giveTeacherSubscription(User $student, User $teacher, ?DateTimeInterface $expiresAt = null): void
{
    Purchase::create([
        'user_id' => $student->id,
        'purchasable_type' => User::class,
        'purchasable_id' => $teacher->id,
        'price' => 50000,
        'expires_at' => $expiresAt ?? now()->addMonth(),
    ]);
}

test('the admin setting overrides the env flag once it is saved', function () {
    expect(Setting::aiEnabled())->toBeTrue();

    Setting::setAiEnabled(false);
    expect(Setting::aiEnabled())->toBeFalse();

    Setting::setAiEnabled(true);
    expect(Setting::aiEnabled())->toBeTrue();
});

test('an admin can switch ai off and on from the dashboard', function () {
    $admin = accessUser('admin');

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee("SI'ni yopish")
        ->assertSee(route('admin.ai.update'), false);

    $this->actingAs($admin)->put(route('admin.ai.update'), ['enabled' => 0])
        ->assertRedirect()
        ->assertSessionHas('success');
    expect(Setting::aiEnabled())->toBeFalse();

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertSee("SI'ni hamma uchun ochish");

    $this->actingAs($admin)->put(route('admin.ai.update'), ['enabled' => 1]);
    expect(Setting::aiEnabled())->toBeTrue();
});

test('only admins can toggle ai', function () {
    $this->actingAs(accessUser('teacher'))->put(route('admin.ai.update'), ['enabled' => 0])->assertForbidden();
    expect($this->put(route('admin.ai.update'), ['enabled' => 0])->status())->toBeIn([302, 403]);

    expect(Setting::aiEnabled())->toBeTrue();
});

test('when ai is on everyone can use it', function () {
    expect(accessUser('teacher')->canUseAi())->toBeTrue()
        ->and(accessUser('student')->canUseAi())->toBeTrue();
});

test('when ai is off a teacher needs an active premium package', function () {
    Setting::setAiEnabled(false);

    $plain = accessUser('teacher');
    $premium = accessUser('teacher');
    givePremium($premium);
    $expired = accessUser('teacher');
    givePremium($expired, now()->subDay());

    expect($plain->canUseAi())->toBeFalse()
        ->and($premium->canUseAi())->toBeTrue()
        ->and($expired->canUseAi())->toBeFalse();

    $this->actingAs($plain)->get(route('teacher-ai.tests.create'))->assertNotFound();
    $this->actingAs($premium)->get(route('teacher-ai.tests.create'))->assertOk();
});

test('when ai is off a student needs an active subscription to at least one teacher', function () {
    Setting::setAiEnabled(false);
    $teacher = accessUser('teacher');

    $plain = accessUser('student');
    $subscriber = accessUser('student');
    giveTeacherSubscription($subscriber, $teacher);
    $expired = accessUser('student');
    giveTeacherSubscription($expired, $teacher, now()->subDay());

    expect($plain->canUseAi())->toBeFalse()
        ->and($subscriber->canUseAi())->toBeTrue()
        ->and($expired->canUseAi())->toBeFalse();
});

test('admins can always use ai', function () {
    Setting::setAiEnabled(false);

    expect(accessUser('admin')->canUseAi())->toBeTrue();
});

test('the welcome page follows the admin ai switch', function () {
    Setting::setAiEnabled(true);
    $this->get(route('welcome'))->assertOk()->assertSee('Yangi · Ishga tushdi')->assertDontSee('Tez orada · Yangi imkoniyat');

    Setting::setAiEnabled(false);
    $this->get(route('welcome'))->assertOk()->assertSee('Tez orada · Yangi imkoniyat')->assertDontSee('Yangi · Ishga tushdi');
});
