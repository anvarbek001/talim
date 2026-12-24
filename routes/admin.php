<?php

/*
| Admin paneli (prefix admin, admin middleware).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\Admin\AiSettingController as AdminAiSettingController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\GroupLimitSettingController as AdminGroupLimitSettingController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\PlatformProfitController as AdminPlatformProfitController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\SuggestionController as AdminSuggestionController;
use App\Http\Controllers\Admin\TeacherPayoutController as AdminTeacherPayoutController;
use App\Http\Controllers\Admin\TestController as AdminTestController;
use App\Http\Controllers\Admin\TrafficController as AdminTrafficController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('dashboard');
Route::get('/trafik', AdminTrafficController::class)->name('traffic');
Route::get('/foyda', AdminPlatformProfitController::class)->name('profit');

// Sun'iy intellektni hamma uchun yoqish/o'chirish.
Route::put('/ai', [AdminAiSettingController::class, 'update'])->name('ai.update');
Route::put('/group-limits', [AdminGroupLimitSettingController::class, 'update'])->name('group-limits.update');

Route::controller(AdminUserController::class)->prefix('users')->name('users.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{user}', 'update')->name('update');
    Route::delete('/{user}', 'destroy')->name('destroy');
});

Route::controller(AdminBookController::class)->prefix('books')->name('books.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::put('/{book}', 'update')->name('update');
    Route::delete('/{book}', 'destroy')->name('destroy');
});

// Video darslar — feature-flag orqali boshqariladi (config/features.php: lessons_enabled).
Route::controller(AdminLessonController::class)->middleware('lessons.enabled')->prefix('lessons')->name('lessons.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::put('/{lesson}', 'update')->name('update');
    Route::delete('/{lesson}', 'destroy')->name('destroy');
});

Route::controller(AdminTestController::class)->prefix('tests')->name('tests.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::delete('/topic/{topicTest}', 'destroyTopic')->name('topic.destroy');
    Route::delete('/dtm/{dtmTest}', 'destroyDtm')->name('dtm.destroy');
    Route::delete('/sertifikat/{sertifikatTest}', 'destroySertifikat')->name('sertifikat.destroy');
    Route::delete('/language-exam/{languageExamTest}', 'destroyLanguageExam')->name('language-exam.destroy');
});

Route::controller(AdminPurchaseController::class)->prefix('purchases')->name('purchases.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::delete('/{purchase}', 'destroy')->name('destroy');
});

Route::controller(AdminTransactionController::class)->prefix('transactions')->name('transactions.')->group(function () {
    Route::get('/', 'index')->name('index');
});

// Bosh sahifadagi fikr-mulohazalar moderatsiyasi.
Route::controller(AdminFeedbackController::class)->prefix('feedback')->name('feedback.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::put('/{feedback}', 'update')->name('update');
    Route::patch('/{feedback}/status', 'updateStatus')->name('status');
    Route::delete('/{feedback}', 'destroy')->name('destroy');
});

// Foydalanuvchilar panelidan kelgan taklif va kamchiliklar.
Route::controller(AdminSuggestionController::class)->prefix('suggestions')->name('suggestions.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::patch('/{suggestion}/status', 'updateStatus')->name('status');
    Route::delete('/{suggestion}', 'destroy')->name('destroy');
});

// O'qituvchi daromadlari va ularga berilgan pullar.
Route::controller(AdminTeacherPayoutController::class)->prefix('teacher-payouts')->name('payouts.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/{teacher}', 'store')->name('store');
    Route::patch('/requests/{payoutRequest}/paid', 'markRequestPaid')->name('requests.paid');
    Route::patch('/requests/{payoutRequest}/reject', 'rejectRequest')->name('requests.reject');
});
