<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('the teacher mobile navigation exposes every section through the more sheet', function () {
    config(['features.lessons_enabled' => true, 'features.live_lessons_enabled' => true]);

    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $response = $this->actingAs($teacher)->get(route('dashboard'));

    $response->assertOk();
    $response->assertSee('id="moreBtn"', false);
    $response->assertSee('id="bottomSheet"', false);
    $response->assertSee(route('interesting.index'), false);
    $response->assertSee(route('groups.index'), false);
    $response->assertSee(route('teacher-wallet.index'), false);
    $response->assertSee(route('profile.edit'), false);
});

test('the admin layout renders a mobile bottom navigation with all sections', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('class="bottom-nav"', false);
    $response->assertSee('id="moreBtn"', false);
    $response->assertSee(route('admin.feedback.index'), false);
    $response->assertSee(route('admin.transactions.index'), false);
    $response->assertSee(route('admin.tests.index'), false);
});
