<?php

use App\Models\Sale;
use App\Models\User;
use App\Services\AdminStatisticsService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('monthly revenue splits gross revenue into the platform cut and teacher payouts per month', function () {
    Sale::factory()->create(['price' => 10000]);
    Sale::factory()->create(['price' => 20000, 'created_at' => now()->startOfMonth()->subMonth()]);

    $rows = app(AdminStatisticsService::class)->monthlyRevenue(3)->keyBy('month');

    $thisMonth = $rows->get(now()->format('Y-m'));
    expect($thisMonth['gross_revenue'])->toBe(10000);
    expect($thisMonth['click_fee'] + $thisMonth['tax'])->toBe(300);
    expect($thisMonth['teacher_payouts'])->toBe(9700);
    expect($thisMonth['purchases_count'])->toBe(1);

    $lastMonth = $rows->get(now()->startOfMonth()->subMonth()->format('Y-m'));
    expect($lastMonth['gross_revenue'])->toBe(20000);
    expect($lastMonth['platform_profit'])->toBe(0);
    expect($lastMonth['teacher_payouts'])->toBe(19400);
});

test('months with no purchases show zero, not missing rows', function () {
    $rows = app(AdminStatisticsService::class)->monthlyRevenue(6);

    expect($rows)->toHaveCount(6);
    expect($rows->every(fn (array $row) => $row['gross_revenue'] === 0))->toBeTrue();
});

test('monthly revenue rows are ordered oldest to newest', function () {
    $rows = app(AdminStatisticsService::class)->monthlyRevenue(4)->pluck('month')->values()->all();

    $expected = collect(range(3, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i)->format('Y-m'))->all();

    expect($rows)->toBe($expected);
});

test('the admin dashboard renders the monthly statistics chart and table', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk();
    $response->assertSee('Oylik statistika');
    $response->assertSee('Platforma foydasi');
    $response->assertSee("O'qituvchilarga to'langan", false);
});
