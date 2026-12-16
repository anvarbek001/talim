<?php

use App\Exceptions\AiException;
use App\Models\AllAccessPlan;
use App\Models\Purchase;
use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\AiUsageLimiter;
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

function useAiTrial(User $user): void
{
    $user->forceFill(['ai_trial_used_at' => now()])->save();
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

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertSee("SI'ni yoqish");

    $this->actingAs($admin)->put(route('admin.ai.update'), ['enabled' => 1]);
    expect(Setting::aiEnabled())->toBeTrue();
});

test('only admins can toggle ai', function () {
    $this->actingAs(accessUser('teacher'))->put(route('admin.ai.update'), ['enabled' => 0])->assertForbidden();
    expect($this->put(route('admin.ai.update'), ['enabled' => 0])->status())->toBeIn([302, 403]);

    expect(Setting::aiEnabled())->toBeTrue();
});

test('plain users can try ai once for free, then it closes with a premium offer', function () {
    Setting::setAiEnabled(true);

    $teacher = accessUser('teacher');
    $student = accessUser('student');

    expect($teacher->canUseAi())->toBeTrue()
        ->and($teacher->isOnAiTrial())->toBeTrue()
        ->and($student->canUseAi())->toBeTrue();

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee("SI'ni 1 marta bepul sinab ko'rishingiz mumkin.");

    useAiTrial($teacher);
    useAiTrial($student);

    expect($teacher->canUseAi())->toBeFalse()
        ->and($student->canUseAi())->toBeFalse();

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))
        ->assertRedirect(route('teacher-plans.index').'#premium')
        ->assertSessionHas('error');
});

test('the free trial is not offered when the admin switches ai off', function () {
    Setting::setAiEnabled(false);

    $teacher = accessUser('teacher');

    expect($teacher->canUseAi())->toBeFalse();
    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))->assertNotFound();
});

test('the free trial is spent by one ai call and refunded when the call fails', function () {
    $limiter = app(AiUsageLimiter::class);
    $teacher = accessUser('teacher');

    expect(fn () => $limiter->run('tests', $teacher, 100, fn () => throw new AiException('Gemini xatosi')))
        ->toThrow(AiException::class, 'Gemini xatosi');
    expect($teacher->fresh()->ai_trial_used_at)->toBeNull();

    expect($limiter->run('tests', $teacher, 100, fn () => 'natija'))->toBe('natija');
    expect($teacher->fresh()->ai_trial_used_at)->not->toBeNull();

    expect(fn () => $limiter->run('games', $teacher->fresh(), 100, fn () => 'yana'))
        ->toThrow(AiException::class, 'Bepul SI sinovidan foydalandingiz');
});

test('a used trial answers ai json requests with a premium link', function () {
    $student = accessUser('student');
    useAiTrial($student);

    $this->actingAs($student)
        ->postJson(route('student-ai.analysis'))
        ->assertForbidden()
        ->assertJsonPath('upgrade_url', route('student-teachers.index'));
});

test('with ai on a teacher gets it only while the premium package is active', function () {
    Setting::setAiEnabled(true);

    $premium = accessUser('teacher');
    givePremium($premium);
    $expired = accessUser('teacher');
    givePremium($expired, now()->subDay());
    useAiTrial($expired);

    expect($premium->canUseAi())->toBeTrue()
        ->and($expired->canUseAi())->toBeFalse();

    $this->actingAs($premium)->get(route('teacher-ai.tests.create'))->assertOk();
});

test('with ai on a student gets it only while a teacher subscription is active', function () {
    Setting::setAiEnabled(true);
    $teacher = accessUser('teacher');

    $subscriber = accessUser('student');
    giveTeacherSubscription($subscriber, $teacher);
    $expired = accessUser('student');
    giveTeacherSubscription($expired, $teacher, now()->subDay());
    useAiTrial($expired);

    expect($subscriber->canUseAi())->toBeTrue()
        ->and($expired->canUseAi())->toBeFalse();
});

test('switching ai off closes it for subscribers too', function () {
    Setting::setAiEnabled(false);

    $premium = accessUser('teacher');
    givePremium($premium);
    $subscriber = accessUser('student');
    giveTeacherSubscription($subscriber, accessUser('teacher'));

    expect($premium->canUseAi())->toBeFalse()
        ->and($subscriber->canUseAi())->toBeFalse();

    $this->actingAs($premium)->get(route('teacher-ai.tests.create'))->assertNotFound();
});

test('each ai task can be used only a few times a day while ai is in test mode', function () {
    $limiter = app(AiUsageLimiter::class);
    $teacher = accessUser('teacher');
    givePremium($teacher);

    for ($i = 0; $i < AiUsageLimiter::DAILY_LIMIT; $i++) {
        $limiter->hit('tests', $teacher, 100);
    }

    expect($limiter->remainingToday('tests', $teacher))->toBe(0)
        ->and($limiter->remainingToday('games', $teacher))->toBe(AiUsageLimiter::DAILY_LIMIT)
        ->and(fn () => $limiter->hit('tests', $teacher, 100))->toThrow(AiException::class, 'test rejimida');

    $this->travelTo(now()->addDay()->startOfDay()->addMinute());
    expect($limiter->remainingToday('tests', $teacher))->toBe(AiUsageLimiter::DAILY_LIMIT);
});

test('admins have no daily ai limit', function () {
    $limiter = app(AiUsageLimiter::class);
    $admin = accessUser('admin');

    for ($i = 0; $i < 10; $i++) {
        $limiter->hit('tests', $admin, 100);
    }

    expect($limiter->remainingToday('tests', $admin))->toBeNull();
});

test('ai pages show the test mode notice', function () {
    $teacher = accessUser('teacher');
    givePremium($teacher);

    $this->actingAs($teacher)->get(route('teacher-ai.tests.create'))
        ->assertOk()
        ->assertSee('SI test rejimida ishlayapti.');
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

test('the topics page shows the ai teaser when ai is off and the button for premium teachers when on', function () {
    $plain = accessUser('teacher');
    useAiTrial($plain);
    $premium = accessUser('teacher');
    givePremium($premium);

    Setting::setAiEnabled(false);
    $this->actingAs($premium)->get(route('topics.index'))
        ->assertOk()
        ->assertSee('Tez orada')
        ->assertDontSee(route('teacher-ai.curriculum.create'), false);

    Setting::setAiEnabled(true);
    $this->actingAs($premium)->get(route('topics.index'))
        ->assertSee(route('teacher-ai.curriculum.create'), false);

    $this->actingAs($plain)->get(route('topics.index'))
        ->assertSee('Premium obunachilar uchun')
        ->assertSee('Bepul sinovdan foydalandingiz.')
        ->assertSee(route('teacher-plans.index'), false)
        ->assertDontSee(route('teacher-ai.curriculum.create'), false);
});
