<?php

use App\Models\AllAccessPlan;
use App\Models\Group;
use App\Models\LiveSession;
use App\Models\LiveUsage;
use App\Models\Purchase;
use App\Models\User;
use App\Services\LiveLimitService;
use App\Services\LiveSessionService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.live_lessons_enabled' => true, 'livekit.free_monthly_minutes' => 1000]);
    $this->travelTo('2026-12-10 10:00:00');

    $this->teacher = User::factory()->create();
    $this->teacher->assignRole('teacher');
    $this->group = Group::create(['teacher_id' => $this->teacher->id, 'name' => 'Matematika']);
    $this->student = User::factory()->create();
    $this->student->assignRole('student');
    $this->group->groupMembers()->create(['user_id' => $this->student->id]);
});

function limitLesson(Group $group, string $status = 'live'): LiveSession
{
    return LiveSession::create([
        'group_id' => $group->id, 'teacher_id' => $group->teacher_id, 'title' => 'Dars',
        'status' => $status, 'started_at' => $status === 'live' ? now() : null,
    ]);
}

function spendLimit(User $teacher, int $minutes = 1000): void
{
    LiveUsage::create(['teacher_id' => $teacher->id, 'month' => now()->format('Y-m'), 'seconds' => $minutes * 60]);
}

test('every participant minute in the room is counted for the teacher', function () {
    $lesson = limitLesson($this->group);
    $service = app(LiveSessionService::class);
    $service->recordJoin($lesson, $this->teacher);
    $service->recordJoin($lesson, $this->student);

    foreach (range(1, 10) as $minute) {
        $this->travel(1)->minutes();
        $this->actingAs($this->teacher)->getJson(route('live-sessions.status', $lesson))->assertOk()->assertJson(['status' => 'live']);
        $this->actingAs($this->student)->getJson(route('live-sessions.status', $lesson))->assertOk();
    }
    $this->travel(30)->seconds();
    $this->actingAs($this->student)->postJson(route('live-sessions.leave', $lesson))->assertOk();

    expect(LiveUsage::sole()->seconds)->toBe(2 * 600 + 30)
        ->and(app(LiveLimitService::class)->summary($this->teacher))->toBe(['limit' => 1000, 'used' => 20, 'remaining' => 980]);
});

test('time after a browser disappears is not counted', function () {
    $lesson = limitLesson($this->group);
    $service = app(LiveSessionService::class);
    $service->recordJoin($lesson, $this->student);
    $this->travel(1)->minutes();
    app(LiveLimitService::class)->touch($lesson, $this->student);

    $this->travel(5)->hours();
    $service->recordJoin($lesson, $this->student);

    expect(LiveUsage::sole()->seconds)->toBe(60)
        ->and($lesson->participants()->whereNull('left_at')->count())->toBe(1);
});

test('people outside the room add nothing', function () {
    $lesson = limitLesson($this->group);
    $this->actingAs($this->student)->getJson(route('live-sessions.status', $lesson))->assertOk();

    expect(LiveUsage::count())->toBe(0);
});

test('a teacher without a subscription cannot start a new lesson once the limit is spent', function () {
    spendLimit($this->teacher);
    $scheduled = limitLesson($this->group, 'scheduled');

    $this->actingAs($this->teacher);
    $this->post(route('live-sessions.store', $this->group), ['title' => 'Yangi'])->assertRedirect(route('groups.show', $this->group))->assertSessionHas('error');
    $this->post(route('live-sessions.start', $scheduled))->assertRedirect(route('groups.show', $this->group));
    $this->get(route('live-sessions.room', $scheduled))->assertRedirect(route('groups.show', $this->group));
    $this->postJson(route('live-sessions.join', $scheduled))->assertForbidden()->assertJson(['upgrade_url' => route('teacher-plans.index')]);
    $this->actingAs($this->student)->postJson(route('live-sessions.join', $scheduled))->assertForbidden()->assertJson(['upgrade_url' => null]);

    expect(LiveSession::count())->toBe(1)->and($scheduled->fresh()->status)->toBe('scheduled');

    $this->actingAs($this->teacher)
        ->post(route('live-sessions.store', $this->group), ['title' => 'Keyingi oy', 'scheduled_at' => '2027-01-05 10:00'])
        ->assertSessionHas('success');
});

test('a running lesson is not interrupted but an abandoned one cannot be reused', function () {
    $lesson = limitLesson($this->group);
    app(LiveSessionService::class)->recordJoin($lesson, $this->teacher);
    spendLimit($this->teacher);

    $this->actingAs($this->student)->get(route('live-sessions.room', $lesson))->assertOk();

    $this->travel(1)->hours();
    $this->actingAs($this->teacher)->get(route('live-sessions.room', $lesson))->assertRedirect(route('groups.show', $this->group));
});

test('the limit is renewed on the first day of the month', function () {
    spendLimit($this->teacher);
    expect(app(LiveLimitService::class)->isExhausted($this->teacher))->toBeTrue();

    $this->travelTo('2027-01-01 00:00:01');
    expect(app(LiveLimitService::class)->summary($this->teacher)['remaining'])->toBe(1000);
});

test('a subscribed teacher has no limit and spends nothing', function () {
    spendLimit($this->teacher);
    Purchase::create([
        'user_id' => $this->teacher->id, 'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id, 'price' => 210000, 'expires_at' => now()->addMonth(),
    ]);
    $lesson = limitLesson($this->group);
    app(LiveSessionService::class)->recordJoin($lesson, $this->teacher);
    $this->travel(1)->minutes();

    $this->actingAs($this->teacher)->getJson(route('live-sessions.status', $lesson))->assertOk();
    $this->get(route('groups.show', $this->group))->assertOk()->assertDontSee('Bu oy qolgan bepul limit');
    $this->get(route('live-sessions.room', $lesson))->assertOk();

    expect(LiveUsage::sole()->seconds)->toBe(60_000);
});

test('deleting a group does not give the minutes back', function () {
    spendLimit($this->teacher);
    $this->group->delete();

    expect(app(LiveLimitService::class)->isExhausted($this->teacher))->toBeTrue();
});

test('zero in the config turns the limit off', function () {
    config(['livekit.free_monthly_minutes' => 0]);
    spendLimit($this->teacher);

    expect(app(LiveLimitService::class)->isExhausted($this->teacher))->toBeFalse();
});

test('only the teacher sees the remaining minutes on the group page', function () {
    spendLimit($this->teacher, 200);

    $this->actingAs($this->teacher)->get(route('groups.show', $this->group))
        ->assertOk()
        ->assertSee('Bu oy qolgan bepul limit')
        ->assertSee('800 / 1 000')
        ->assertSee('taxminan 400 daqiqa');

    $this->actingAs($this->student)->get(route('groups.show', $this->group))->assertOk()->assertDontSee('Bu oy qolgan bepul limit');
});

test('the public pricing page states the free monthly minutes', function () {
    $this->get(route('pricing'))->assertOk()->assertSee('Oyiga 1 000 ishtirokchi-daqiqa jonli dars');
});
