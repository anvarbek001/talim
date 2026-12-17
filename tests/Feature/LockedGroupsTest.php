<?php

use App\Models\AllAccessPlan;
use App\Models\Group;
use App\Models\LiveSession;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['features.live_lessons_enabled' => true]);
});

/**
 * Premium bilan 4 ta guruh ochgan o'qituvchi (bepul chegara — 2 ta).
 *
 * @return array{teacher: User, groups: list<Group>, premium: Purchase}
 */
function teacherWithPremiumGroups(): array
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    $premium = Purchase::create([
        'user_id' => $teacher->id, 'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id, 'price' => 210000, 'expires_at' => now()->addMonth(),
    ]);

    $groups = [];
    foreach (range(1, 4) as $number) {
        $groups[] = Group::create(['teacher_id' => $teacher->id, 'name' => "Guruh {$number}"]);
    }

    return ['teacher' => $teacher, 'groups' => $groups, 'premium' => $premium];
}

function lockedGroupStudent(Group $group): User
{
    $student = User::factory()->create();
    $student->assignRole('student');
    $group->groupMembers()->create(['user_id' => $student->id]);

    return $student;
}

test('all groups stay open while premium is active', function () {
    ['groups' => $groups] = teacherWithPremiumGroups();

    foreach ($groups as $group) {
        expect($group->fresh()->isLocked())->toBeFalse();
    }
});

test('when premium ends extra groups are locked but never deleted, and reopen after renewal', function () {
    ['teacher' => $teacher, 'groups' => $groups, 'premium' => $premium] = teacherWithPremiumGroups();
    $student = lockedGroupStudent($groups[3]);
    $premium->update(['expires_at' => now()->subDay()]);

    expect(Group::where('teacher_id', $teacher->id)->count())->toBe(4)
        ->and($groups[0]->fresh()->isLocked())->toBeFalse()
        ->and($groups[1]->fresh()->isLocked())->toBeFalse()
        ->and($groups[2]->fresh()->isLocked())->toBeTrue()
        ->and($groups[3]->fresh()->isLocked())->toBeTrue()
        ->and($groups[3]->fresh()->members()->count())->toBe(1);

    $this->actingAs($student)->get(route('groups.show', $groups[3]))
        ->assertRedirect(route('student-groups.index'))
        ->assertSessionHas('error');

    $this->actingAs($teacher)->get(route('groups.show', $groups[3]))
        ->assertOk()
        ->assertSee('Guruh vaqtincha yopiq')
        ->assertDontSee(route('live-sessions.store', $groups[3]), false);

    $this->actingAs($teacher)->get(route('groups.index'))
        ->assertOk()
        ->assertSee('Vaqtincha yopiq');

    $this->actingAs($teacher)
        ->post(route('live-sessions.store', $groups[3]), ['title' => 'Dars'])
        ->assertRedirect(route('groups.index'));

    expect(LiveSession::count())->toBe(0);

    // Obuna yangilandi (to'lov mavjud xaridning muddatini uzaytiradi).
    $premium->update(['expires_at' => now()->addMonth()]);

    expect($groups[3]->fresh()->isLocked())->toBeFalse();

    $this->actingAs($student)->get(route('groups.show', $groups[3]))->assertOk();
});

test('students cannot join a live lesson of a locked group', function () {
    ['groups' => $groups, 'premium' => $premium, 'teacher' => $teacher] = teacherWithPremiumGroups();
    $student = lockedGroupStudent($groups[2]);
    $session = LiveSession::create([
        'group_id' => $groups[2]->id, 'teacher_id' => $teacher->id, 'title' => 'Dars', 'status' => 'live',
    ]);
    $premium->update(['expires_at' => now()->subDay()]);

    $this->actingAs($student)->get(route('live-sessions.room', $session))
        ->assertRedirect(route('student-groups.index'));
});

test('deleting a group frees its slot so the next locked group opens', function () {
    ['teacher' => $teacher, 'groups' => $groups, 'premium' => $premium] = teacherWithPremiumGroups();
    $premium->update(['expires_at' => now()->subDay()]);

    $this->actingAs($teacher)->delete(route('groups.destroy', $groups[0]))->assertRedirect(route('groups.index'));

    expect($groups[2]->fresh()->isLocked())->toBeFalse()
        ->and($groups[3]->fresh()->isLocked())->toBeTrue();
});
