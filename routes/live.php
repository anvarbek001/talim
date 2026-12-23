<?php

/*
| Guruhlar va jonli darslar (live.enabled).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\GroupAssignmentController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupPlanController;
use App\Http\Controllers\LiveSessionController;
use App\Http\Controllers\StudentGroupController;
use Illuminate\Support\Facades\Route;

Route::controller(GroupController::class)->group(function () {
    Route::middleware('role:teacher,inspector')->group(function () {
        Route::get('/groups', 'index')->name('groups.index');
        Route::get('/groups/create', 'create')->name('groups.create');
        Route::post('/groups', 'store')->name('groups.store');
        Route::post('/groups/{group}/members', 'addMember')->name('groups.members.add');
        Route::delete('/groups/{group}/members/{member}', 'removeMember')->name('groups.members.remove');
        Route::delete('/groups/{group}', 'destroy')->name('groups.destroy');
    });
    // Guruh sahifasini o'qituvchi ham, a'zo o'quvchi ham ochadi (tekshiruv controllerda).
    Route::get('/groups/{group}', 'show')->name('groups.show');
});

// Guruhga muddatli vazifa (test) berish va guruh analitikasi — guruh o'qituvchisi.
Route::controller(GroupAssignmentController::class)->middleware('role:teacher,inspector')->group(function () {
    Route::post('/groups/{group}/assignments', 'store')->name('group-assignments.store');
    Route::delete('/group-assignments/{assignment}', 'destroy')->name('group-assignments.destroy');
    Route::get('/groups/{group}/analytics', 'analytics')->name('groups.analytics');
});

Route::get('/student/groups', [StudentGroupController::class, 'index'])->middleware('role:student')->name('student-groups.index');

Route::get('/teacher/group-plans', [GroupPlanController::class, 'index'])->middleware('role:teacher,inspector')->name('group-plans.index');

Route::controller(LiveSessionController::class)->group(function () {
    Route::post('/groups/{group}/sessions', 'store')->name('live-sessions.store');
    Route::post('/live-sessions/{liveSession}/start', 'start')->name('live-sessions.start');
    Route::post('/live-sessions/{liveSession}/end', 'end')->name('live-sessions.end');
    Route::post('/live-sessions/{liveSession}/cancel', 'cancel')->name('live-sessions.cancel');
    Route::get('/live-sessions/{liveSession}/room', 'room')->name('live-sessions.room');
    Route::post('/live-sessions/{liveSession}/join', 'join')->name('live-sessions.join');
    Route::post('/live-sessions/{liveSession}/leave', 'leave')->name('live-sessions.leave');
    Route::get('/live-sessions/{liveSession}/status', 'status')->name('live-sessions.status');
});
