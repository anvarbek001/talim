<?php

/*
| Qiziqarli darslar va o'yinlar (interesting middleware).
| routes/web.php ichidagi guruhga ulanadi — middleware va prefikslar o'sha yerda.
*/

use App\Http\Controllers\AiGameController;
use App\Http\Controllers\AnagrammaController;
use App\Http\Controllers\GameSetController;
use App\Http\Controllers\InterestingLessonController;
use App\Http\Controllers\YesNoController;
use Illuminate\Support\Facades\Route;

Route::controller(InterestingLessonController::class)->group(function () {
    Route::get('/interesting', 'index')->name('interesting.index');
});

Route::controller(AnagrammaController::class)->group(function () {

    // Guruhlar
    Route::get('/anagramma/index', 'index')->name('anagramma.index');
    Route::post('/anagramma/groups', 'storeGroup')->name('anagramma.groups.store');
    Route::delete('/anagramma/groups/{group}', 'destroyGroup')->name('anagramma.groups.destroy');

    // Bitta guruh sahifasi
    Route::get('/anagramma/groups/{group}', 'show')->name('anagramma.show');
    Route::post('/anagramma/groups/{group}/token', 'regenerate')->name('anagramma.regenerate');

    // So'zlar
    Route::post('/anagramma/groups/{group}/store', 'store')->name('anagramma.store');
    Route::put('/anagramma/{anagramma}', 'update')->name('anagramma.update');
    Route::delete('/anagramma/{anagramma}', 'destroy')->name('anagramma.destroy');
});

// Pullik o'yinlar (App\Enums\GameType) — oylik obuna bilan ochiladi.
Route::middleware('games.subscribed')->controller(GameSetController::class)->group(function () {
    Route::get('/games/{game}', 'index')->name('games.index');
    Route::post('/games/{game}/sets', 'store')->name('games.sets.store');
    Route::get('/game-sets/{gameSet}', 'show')->name('games.sets.show');
    Route::delete('/game-sets/{gameSet}', 'destroy')->name('games.sets.destroy');
    Route::post('/game-sets/{gameSet}/token', 'regenerate')->name('games.sets.regenerate');
    Route::post('/game-sets/{gameSet}/items', 'storeItem')->name('games.items.store');
    Route::put('/game-items/{gameItem}', 'updateItem')->name('games.items.update');
    Route::delete('/game-items/{gameItem}', 'destroyItem')->name('games.items.destroy');
});

// SI bilan o'yin to'plamini to'ldirish (config/features.php: ai_enabled).
Route::controller(AiGameController::class)->middleware('ai.enabled')->group(function () {
    Route::post('/game-sets/{gameSet}/ai-fill', 'fillGameSet')->middleware('games.subscribed')->name('games.sets.ai-fill');
    Route::post('/anagramma/groups/{group}/ai-fill', 'fillAnagramma')->name('anagramma.ai-fill');
    Route::post('/yesno/groups/{group}/ai-fill', 'fillYesNo')->name('yesno.ai-fill');
});

Route::controller(YesNoController::class)->group(function () {

    // Guruhlar
    Route::get('/yesno/index', 'index')->name('yesno.index');
    Route::post('/yesno/groups', 'storeGroup')->name('yesno.groups.store');
    Route::delete('/yesno/groups/{group}', 'destroyGroup')->name('yesno.groups.destroy');

    // Bitta guruh sahifasi
    Route::get('/yesno/groups/{group}', 'show')->name('yesno.show');
    Route::post('/yesno/groups/{group}/token', 'regenerate')->name('yesno.regenerate');

    // Savollar
    Route::post('/yesno/groups/{group}/store', 'store')->name('yesno.store');
    Route::put('/yesno/{question}', 'update')->name('yesno.update');
    Route::delete('/yesno/{question}', 'destroy')->name('yesno.destroy');
});
