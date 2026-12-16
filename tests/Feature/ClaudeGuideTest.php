<?php

use App\Models\AllAccessPlan;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function guideUser(string $role): User
{
    $user = User::factory()->create();
    $user->assignRole($role);

    return $user;
}

test('the floating button on the dashboard leads to the claude guide', function () {
    $this->actingAs(guideUser('teacher'))
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('class="claude-fab"', false)
        ->assertSee(route('claude-guide'), false);
});

test('a teacher without premium sees who can connect and a premium offer', function () {
    $this->actingAs(guideUser('teacher'))
        ->get(route('claude-guide'))
        ->assertOk()
        ->assertSee('Kimlar ulay oladi')
        ->assertSee('Claude konnektori Premium obunachilar uchun')
        ->assertSee(route('teacher-plans.index'), false)
        ->assertSee(url('/mcp'))
        ->assertDontSee('class="claude-fab"', false);
});

test('a premium teacher is told they can connect', function () {
    $teacher = guideUser('teacher');
    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => AllAccessPlan::class,
        'purchasable_id' => AllAccessPlan::current()->id,
        'price' => 99000,
        'expires_at' => now()->addMonth(),
    ]);

    $this->actingAs($teacher)
        ->get(route('claude-guide'))
        ->assertOk()
        ->assertSee('Siz Claude ulay olasiz')
        ->assertDontSee('Claude konnektori Premium obunachilar uchun');
});

test('a student without a subscription is pointed to teacher subscriptions', function () {
    $this->actingAs(guideUser('student'))
        ->get(route('claude-guide'))
        ->assertOk()
        ->assertSee(route('student-teachers.index'), false)
        ->assertSee('Test natijalaringiz va xato javoblaringizni ko&#039;radi', false);
});

test('the claude guide is shown in russian for russian users', function () {
    $student = guideUser('student');
    $student->forceFill(['locale' => 'ru'])->save();

    $this->actingAs($student)
        ->get(route('claude-guide'))
        ->assertOk()
        ->assertSee('Кто может подключить');
});

test('guests cannot open the claude guide', function () {
    $this->get(route('claude-guide'))->assertRedirect();
});
