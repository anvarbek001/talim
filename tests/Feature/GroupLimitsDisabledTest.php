<?php

use App\Models\Group;
use App\Models\LiveSession;
use App\Models\LiveUsage;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config([
        'features.live_lessons_enabled' => true,
        'features.group_limits_enabled' => false,
        'livekit.free_monthly_minutes' => 1000,
    ]);

    $this->teacher = User::factory()->create();
    $this->teacher->assignRole('teacher');
    foreach (range(1, 4) as $number) {
        $this->lastGroup = Group::create(['teacher_id' => $this->teacher->id, 'name' => "Guruh {$number}"]);
    }
});

test('a teacher without a subscription can open any number of groups', function () {
    $this->actingAs($this->teacher)->get(route('groups.create'))->assertOk();
    $this->post(route('groups.store'), ['name' => 'Beshinchi guruh'])->assertSessionHasNoErrors();

    expect(Group::where('teacher_id', $this->teacher->id)->count())->toBe(5)
        ->and($this->lastGroup->fresh()->isLocked())->toBeFalse();

    $this->get(route('groups.index'))
        ->assertOk()
        ->assertSee(route('groups.create'), false)
        ->assertDontSee('guruh ishlatilgan')
        ->assertDontSee('Vaqtincha yopiq');
});

test('live lessons start even when the monthly minutes were already spent', function () {
    LiveUsage::create(['teacher_id' => $this->teacher->id, 'month' => now()->format('Y-m'), 'seconds' => 60_000]);

    $this->actingAs($this->teacher)
        ->post(route('live-sessions.store', $this->lastGroup), ['title' => 'Dars'])
        ->assertSessionMissing('error');

    $this->get(route('live-sessions.room', LiveSession::sole()))->assertOk();
    $this->get(route('groups.show', $this->lastGroup))->assertOk()->assertDontSee('Bu oy qolgan bepul limit');
});

test('group plans are not offered while they give nothing', function () {
    $this->get(route('pricing'))
        ->assertOk()
        ->assertSee('Cheklanmagan guruh va jonli darslar')
        ->assertDontSee('ishtirokchi-daqiqa');

    $this->actingAs($this->teacher)->get(route('teacher-plans.index'))
        ->assertOk()
        ->assertSee('Cheklanmagan guruh va jonli darslar')
        ->assertDontSee('Guruh tarifi:');
    $this->get(route('group-plans.index'))->assertRedirect(route('groups.index'));
});

test('an admin turns the limits on and off from the dashboard', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Cheklovni yoqish')->assertDontSee('groupLimitsEnabled');
    $this->put(route('admin.group-limits.update'), ['enabled' => 1])->assertSessionHas('success');

    expect(Setting::groupLimitsEnabled())->toBeTrue()
        ->and($this->lastGroup->fresh()->isLocked())->toBeTrue();

    $this->get(route('admin.dashboard'))->assertOk()->assertSee("Cheklovni o'chirish")->assertSee('va oyiga 1 000 ishtirokchi-daqiqa');
    $this->put(route('admin.group-limits.update'), ['enabled' => 0])->assertSessionHas('success');

    expect(Setting::groupLimitsEnabled())->toBeFalse()
        ->and($this->lastGroup->fresh()->isLocked())->toBeFalse();
});

test('only an admin can change the limits', function () {
    $this->actingAs($this->teacher)->put(route('admin.group-limits.update'), ['enabled' => 1]);

    expect(Setting::groupLimitsEnabled())->toBeFalse();
});
