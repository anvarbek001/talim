<?php

use App\Models\Science;
use App\Models\User;
use App\Services\AdminStatisticsService;
use App\Services\ReferenceDataService;
use App\Services\StudentStatisticsService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('reference data sciences are served from cache and refreshed when a science changes', function () {
    $servRef = app(ReferenceDataService::class);

    $science = new Science(['title' => 'Matematika', 'icon' => 'bi-calculator']);
    $science->color = '#000';
    $science->save();

    expect($servRef->sciences())->toHaveCount(1);

    // Takroriy o'qish bazaga murojaat qilmaydi.
    DB::enableQueryLog();
    $servRef->sciences();
    expect(DB::getQueryLog())->toBeEmpty();
    DB::disableQueryLog();

    // Fan qo'shilishi keshni avtomatik tozalaydi (AppServiceProvider).
    $extra = new Science(['title' => 'Fizika', 'icon' => 'bi-lightning-charge']);
    $extra->color = '#000';
    $extra->save();

    expect($servRef->sciences())->toHaveCount(2);

    $extra->delete();

    expect($servRef->sciences())->toHaveCount(1);
});

test('admin overview stats stay cached for the ttl window', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    $stats = app(AdminStatisticsService::class);
    expect($stats->overview()['teachers_count'])->toBe(1);

    $anotherTeacher = User::factory()->create();
    $anotherTeacher->assignRole('teacher');

    // Still cached — the freshly-created teacher isn't reflected yet.
    expect($stats->overview()['teachers_count'])->toBe(1);
});

test('student leaderboard stays cached for the ttl window', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $statsServ = app(StudentStatisticsService::class);
    expect($statsServ->leaderboard())->toHaveCount(1);

    $anotherStudent = User::factory()->create();
    $anotherStudent->assignRole('student');

    expect($statsServ->leaderboard())->toHaveCount(1);
});
