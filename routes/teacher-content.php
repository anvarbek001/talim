<?php

/*
| O'qituvchi kontenti: bo'limlar, mavzular va testlar (role:teacher,inspector).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\DtmTestController;
use App\Http\Controllers\LanguageExamTestController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SertifikatTestController;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\TopicTestController;
use Illuminate\Support\Facades\Route;

Route::controller(SectionController::class)->group(function () {
    Route::post('/section', 'store')->name('sections.store');
    Route::post('/section/find', 'find')->name('section.find');
    Route::put('/section/{section}', 'update')->name('sections.update');
});

Route::controller(TopicController::class)->group(function () {
    Route::get('/topics', 'index')->name('topics.index');
    Route::put('/topic/update/{id}', 'update')->name('topic.update');
    Route::delete('/topic/delete/{topic}', 'delete')->name('topic.delete');
});

Route::controller(TopicTestController::class)->group(function () {
    Route::get('/tests', 'index')->name('tests.index');
    Route::get('/tests/questions-template', 'questionsTemplate')->name('tests.questions-template');
    Route::get('/tests/questions-template-word', 'questionsTemplateWord')->name('tests.questions-template-word');
    Route::post('/tests/topic', 'store')->name('topic-tests.store');
    Route::put('/tests/topic/{topicTest}', 'update')->name('topic-tests.update');
    Route::delete('/tests/topic/{topicTest}', 'destroy')->name('topic-tests.destroy');
});

// Savollar bazasi: o'qituvchilar ochiq qilgan mavzu testlaridan nusxa olish.
Route::controller(QuestionBankController::class)->group(function () {
    Route::get('/question-bank', 'index')->name('question-bank.index');
    Route::get('/question-bank/{topicTest}', 'show')->name('question-bank.show');
    Route::post('/question-bank/{topicTest}/copy', 'copy')->middleware('throttle:20,1')->name('question-bank.copy');
    Route::patch('/tests/topic/{topicTest}/share', 'toggleShare')->name('topic-tests.share');
});

Route::controller(DtmTestController::class)->group(function () {
    Route::post('/tests/dtm', 'store')->name('dtm-tests.store');
    Route::put('/tests/dtm/{dtmTest}', 'update')->name('dtm-tests.update');
    Route::delete('/tests/dtm/{dtmTest}', 'destroy')->name('dtm-tests.destroy');
});

Route::controller(SertifikatTestController::class)->group(function () {
    Route::post('/tests/sertifikat', 'store')->name('sertifikat-tests.store');
    Route::put('/tests/sertifikat/{sertifikatTest}', 'update')->name('sertifikat-tests.update');
    Route::delete('/tests/sertifikat/{sertifikatTest}', 'destroy')->name('sertifikat-tests.destroy');
});

Route::controller(LanguageExamTestController::class)->group(function () {
    Route::post('/tests/language-exam', 'store')->name('language-exam-tests.store');
    Route::put('/tests/language-exam/{languageExamTest}', 'update')->name('language-exam-tests.update');
    Route::delete('/tests/language-exam/{languageExamTest}', 'destroy')->name('language-exam-tests.destroy');
});
