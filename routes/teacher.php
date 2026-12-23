<?php

/*
| O'qituvchi kabineti sahifalari (role:teacher,inspector).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\AiInsightsController;
use App\Http\Controllers\TeacherAiController;
use App\Http\Controllers\TeacherAiCurriculumController;
use App\Http\Controllers\TeacherPlanController;
use App\Http\Controllers\TeacherStudentController;
use App\Http\Controllers\TeacherSubscriptionController;
use App\Http\Controllers\TeacherWalletController;
use Illuminate\Support\Facades\Route;

Route::controller(TeacherStudentController::class)->group(function () {
    Route::get('/teacher/students', 'index')->middleware(['auth'])->name('teacher-students.index');
    Route::get('/teacher/students/attempts/{attempt}', 'show')->middleware(['auth'])->name('teacher-students.result');
    Route::post('/teacher/students/attempts/{attempt}/answers/{answer}/grade', 'grade')->middleware(['auth'])->name('teacher-students.grade');
});

Route::controller(AiInsightsController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
    Route::post('/teacher/students/ai-analysis', 'teacherAnalysis')->name('teacher-ai.analysis');
    Route::post('/teacher/students/attempts/{attempt}/answers/{answer}/ai-score', 'suggestScore')->name('teacher-ai.score');
});

// O'qituvchi o'z oylik obuna narxini shu yerda belgilaydi.
Route::controller(TeacherSubscriptionController::class)->group(function () {
    Route::get('/teacher/subscription', 'index')->name('teacher-subscription.index');
    Route::put('/teacher/subscription', 'update')->name('teacher-subscription.update');
});

// SI bilan test tuzish — sinov rejimi (config/features.php: ai_enabled).
Route::controller(TeacherAiController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
    Route::get('/teacher/ai/test-generator', 'create')->name('teacher-ai.tests.create');
    Route::post('/teacher/ai/test-generator', 'generate')->name('teacher-ai.tests.generate');
    Route::post('/teacher/ai/test-generator/save', 'save')->name('teacher-ai.tests.save');
});

Route::controller(TeacherAiCurriculumController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
    Route::get('/teacher/ai/curriculum', 'create')->name('teacher-ai.curriculum.create');
    Route::post('/teacher/ai/curriculum', 'generate')->name('teacher-ai.curriculum.generate');
    Route::post('/teacher/ai/curriculum/save', 'save')->name('teacher-ai.curriculum.save');
    Route::post('/teacher/ai/curriculum/discard', 'discard')->name('teacher-ai.curriculum.discard');
});

// O'qituvchi uchun barcha pullik tariflar (Premium paket + alohida tariflar) bitta sahifada.
Route::get('/teacher/plans', [TeacherPlanController::class, 'index'])->middleware('auth')->name('teacher-plans.index');

// O'qituvchi hisobi: balans, to'ldirish, sotuvlardan daromad, berilgan pullar.
Route::get('/teacher/wallet', [TeacherWalletController::class, 'index'])->name('teacher-wallet.index');
Route::post('/teacher/wallet/payout-requests', [TeacherWalletController::class, 'storePayoutRequest'])
    ->middleware('throttle:10,1')
    ->name('teacher-wallet.payout-requests.store');
