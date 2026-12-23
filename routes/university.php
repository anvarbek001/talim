<?php

/*
| OTMlar bo'limi (university middleware).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\DarsController;
use App\Http\Controllers\FanController;
use App\Http\Controllers\GuruhController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityStydentsController;
use Illuminate\Support\Facades\Route;

Route::controller(UniversityController::class)->group(function () {
    Route::get('/universities', 'index')->name('universities.index');
    Route::get('/university', 'show')->name('university.show');
});

Route::controller(GuruhController::class)->group(function () {
    Route::get('/guruhs', 'index')->name('guruhs.index');
    Route::get('/guruhs/{id}/showStudents', 'showStudents')->name('guruhs.showStudents');
    Route::get('/guruhs/{id}/edit', 'edit')->name('guruhs.edit');
    Route::post('/guruhs/store', 'store')->name('guruhs.store');
    Route::put('/guruhs/{guruh}', 'update')->name('guruhs.update');
    Route::post('/guruhs/{id}/students/import', 'importStudents')->name('students.import');
    Route::delete('/guruhs/{id}/destroy', 'destroy')->name('guruhs.destroy');
    Route::delete('/students/{student}/destroy', 'studentsDestroy')->name('students.destroy');
});

Route::controller(UniversityStydentsController::class)->group(function () {
    Route::post('/students/{id}/store', 'store')->name('students.store');
    Route::put('/students/update/{id}', 'update')->name('students.update');
});

Route::controller(DarsController::class)->group(function () {
    Route::get('/darses', 'index')->name('darses.index');
});

Route::controller(FanController::class)->group(function () {
    Route::post('/fans', 'store')->name('fans.store');
    Route::put('/fans/update/{id}', 'update')->name('fans.update');
    Route::delete('/fans/destroy/{id}', 'destroy')->name('fans.destroy');
    Route::get('/fans/{fan}', 'show')->name('fans.show');
    Route::post('/fans/{fan}/darslar', 'darsQoshish')->name('fans.darslar.store');
    Route::delete('/darslar/{dars}', 'darsOchirish')->name('darslar.destroy');
    Route::post('/fans/{fan}/bahos', 'bahoSaqlash')->name('fans.bahos.store');
});
