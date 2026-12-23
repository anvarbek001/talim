<?php

/*
| O'quvchi kabineti sahifalari (role:student).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\AiInsightsController;
use App\Http\Controllers\StudentBookController;
use App\Http\Controllers\StudentLessonController;
use App\Http\Controllers\StudentPaymentController;
use App\Http\Controllers\StudentReviewController;
use App\Http\Controllers\StudentStatisticsController;
use Illuminate\Support\Facades\Route;

// Video darslar — feature-flag orqali boshqariladi (config/features.php: lessons_enabled).
Route::controller(StudentLessonController::class)->middleware('lessons.enabled')->group(function () {
    Route::get('/student/lessons', 'index')->name('student-lessons.index');
    Route::get('/student/lessons/science/{science}', 'teachers')->name('student-lessons.teachers');
    Route::get('/student/lessons/science/{science}/teacher/{teacher}', 'byTeacher')->name('student-lessons.by-teacher');
    Route::get('/student/lessons/watch/{lesson}', 'show')->name('student-lessons.show');
    Route::post('/student/lessons/watch/{lesson}/save', 'toggleSave')->name('student-lessons.save');
});

Route::controller(StudentBookController::class)->group(function () {
    Route::get('/student/books', 'index')->name('student-books.index');
});

// "Xatolar ustida ishlash" — oraliq takrorlash (spaced repetition).
Route::controller(StudentReviewController::class)->group(function () {
    Route::get('/student/review', 'index')->name('student-review.index');
    Route::post('/student/review/{reviewItem}', 'answer')->middleware('throttle:60,1')->name('student-review.answer');
});

Route::controller(StudentStatisticsController::class)->group(function () {
    Route::get('/student/statistics', 'index')->name('student-statistics.index');
});

// SI: o'quvchining shaxsiy tahlili va "Nega xato?" izohlari (config/features.php: ai_enabled).
Route::controller(AiInsightsController::class)->middleware(['auth', 'ai.enabled'])->group(function () {
    Route::post('/student/statistics/ai-analysis', 'studentAnalysis')->name('student-ai.analysis');
    Route::post('/student/tests/attempts/{attempt}/answers/{answer}/ai-explain', 'explainMistake')->name('student-ai.explain');
});

Route::controller(StudentPaymentController::class)->middleware('auth')->group(function () {
    Route::get('/student/payments', 'index')->name('student-payments.index');
});
