<?php

use App\Enums\GameType;
use App\Models\GameItem;
use App\Models\GamePlan;
use App\Models\GameResult;
use App\Models\GameSet;
use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function gamesTeacher(int $balance = 0): User
{
    $teacher = User::factory()->create(['balance' => $balance]);
    $teacher->assignRole('teacher');

    return $teacher;
}

function subscribeToGames(User $teacher): void
{
    Purchase::create([
        'user_id' => $teacher->id,
        'purchasable_type' => GamePlan::class,
        'purchasable_id' => GamePlan::current()->id,
        'price' => 15000,
        'expires_at' => now()->addMonth(),
    ]);
}

test('the monthly games plan costs 15 000 som', function () {
    expect(GamePlan::current()->price)->toBe(15000);
});

test('interesting page lists free games and ten locked premium games without subscription', function () {
    $teacher = gamesTeacher();

    $response = $this->actingAs($teacher)->get(route('interesting.index'))->assertOk();

    expect(GameType::cases())->toHaveCount(10);
    $response->assertSee('Bepul')
        ->assertSee('15 000')
        ->assertSee(route('anagramma.index'), false)
        ->assertDontSee(route('games.index', GameType::Quiz), false);

    foreach (GameType::cases() as $game) {
        $response->assertSee($game->label());
    }
});

test('free games stay open without a subscription', function () {
    $teacher = gamesTeacher();

    $this->actingAs($teacher)->get(route('anagramma.index'))->assertOk();
    $this->actingAs($teacher)->get(route('yesno.index'))->assertOk();
});

test('premium games redirect to the subscription block without a subscription', function () {
    $teacher = gamesTeacher();

    $this->actingAs($teacher)
        ->get(route('games.index', GameType::Quiz))
        ->assertRedirect(route('interesting.index').'#obuna');
});

test('an expired subscription locks premium games again', function () {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    Purchase::where('user_id', $teacher->id)->update(['expires_at' => now()->subDay()]);

    $this->actingAs($teacher)
        ->get(route('games.index', GameType::Quiz))
        ->assertRedirect(route('interesting.index').'#obuna');
});

test('teacher buys the games subscription from balance and every game opens', function () {
    $teacher = gamesTeacher(balance: 50000);

    $this->actingAs($teacher)
        ->from(route('interesting.index'))
        ->post(route('student-purchases.store', ['game_plan', GamePlan::current()->id]))
        ->assertRedirect(route('interesting.index'))
        ->assertSessionHas('success');

    expect($teacher->fresh()->balance)->toBe(35000)
        ->and($teacher->fresh()->activeGamesSubscription()->expires_at->isFuture())->toBeTrue();

    foreach (GameType::cases() as $game) {
        $this->actingAs($teacher)->get(route('games.index', $game))->assertOk()->assertSee($game->label());
    }
});

test('purchase fails when the balance is too low', function () {
    $teacher = gamesTeacher(balance: 1000);

    $this->actingAs($teacher)
        ->from(route('interesting.index'))
        ->post(route('student-purchases.store', ['game_plan', GamePlan::current()->id]))
        ->assertSessionHas('error');

    expect($teacher->fresh()->canUsePremiumGames())->toBeFalse();
});

test('subscribed teacher creates a set and adds items for every game type', function (GameType $game, array $item) {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);

    $this->actingAs($teacher)->post(route('games.sets.store', $game), ['name' => '7-A sinf'])->assertRedirect();
    $set = GameSet::where('user_id', $teacher->id)->firstOrFail();

    $this->actingAs($teacher)->post(route('games.items.store', $set), $item)->assertSessionHasNoErrors();

    expect($set->items()->count())->toBe(1);
    $this->actingAs($teacher)->get(route('games.sets.show', $set))->assertOk()->assertSee($set->name);
})->with([
    'quiz' => [GameType::Quiz, ['question' => 'Poytaxt?', 'correct' => 'Toshkent', 'wrong1' => 'Buxoro']],
    'balloon' => [GameType::Balloon, ['question' => '2+2?', 'correct' => '4', 'wrong1' => '5', 'wrong2' => '3']],
    'match' => [GameType::Match, ['term' => 'Fotosintez', 'definition' => 'Yorug\'likda oziq hosil qilish']],
    'memory' => [GameType::Memory, ['term' => 'Apple', 'pair' => 'Olma']],
    'wordsearch' => [GameType::WordSearch, ['word' => 'algoritm']],
    'fillblank' => [GameType::FillBlank, ['sentence' => 'Yil ___ kundan iborat.', 'answer' => '365']],
    'sentence' => [GameType::Sentence, ['sentence' => 'Bilim olish hech qachon kech emas']],
    'sort' => [GameType::Sort, ['item' => 'Bo\'ri', 'category' => 'Yirtqich']],
    'hangman' => [GameType::Hangman, ['word' => 'kitob', 'hint' => 'O\'qiladi']],
    'wheel' => [GameType::Wheel, ['question' => 'Poytaxt?', 'answer' => 'Toshkent']],
]);

test('word games store words in upper case and reject non-letters', function () {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    $set = GameSet::factory()->game(GameType::Hangman)->for($teacher)->create();

    $this->actingAs($teacher)->post(route('games.items.store', $set), ['word' => 'kitob'])->assertSessionHasNoErrors();
    $this->actingAs($teacher)->post(route('games.items.store', $set), ['word' => 'ki tob1'])->assertSessionHasErrors('word');

    expect($set->items()->first()->data['word'])->toBe('KITOB');
});

test('fill the blank sentence must contain a blank marker', function () {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    $set = GameSet::factory()->game(GameType::FillBlank)->for($teacher)->create();

    $this->actingAs($teacher)
        ->post(route('games.items.store', $set), ['sentence' => 'Bo\'sh joy yo\'q', 'answer' => 'x'])
        ->assertSessionHasErrors('sentence');
});

test('sort game allows at most four categories', function () {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    $set = GameSet::factory()->game(GameType::Sort)->for($teacher)->create();

    foreach (['A', 'B', 'C', 'D'] as $category) {
        $set->items()->create(['data' => ['item' => 'x'.$category, 'category' => $category]]);
    }

    $this->actingAs($teacher)
        ->post(route('games.items.store', $set), ['item' => 'y', 'category' => 'E'])
        ->assertSessionHasErrors('category');

    $this->actingAs($teacher)
        ->post(route('games.items.store', $set), ['item' => 'y', 'category' => 'a'])
        ->assertSessionHasNoErrors();
});

test('teachers cannot manage another teachers set', function () {
    $owner = gamesTeacher();
    $other = gamesTeacher();
    subscribeToGames($other);
    $set = GameSet::factory()->for($owner)->create();
    $item = GameItem::create(['game_set_id' => $set->id, 'data' => ['question' => 'q', 'correct' => 'a', 'wrong1' => 'b']]);

    $this->actingAs($other)->get(route('games.sets.show', $set))->assertForbidden();
    $this->actingAs($other)->delete(route('games.items.destroy', $item))->assertForbidden();
});

test('students play by link and the result is saved', function () {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    $set = GameSet::factory()->for($teacher)->create();
    $set->items()->create(['data' => ['question' => 'Poytaxt?', 'correct' => 'Toshkent', 'wrong1' => 'Buxoro']]);

    $this->get(route('games.play', $set->token))
        ->assertOk()
        ->assertSee('Viktorina')
        ->assertSee('window.GamePlayer', false);

    $this->postJson(route('games.finish', $set->token), [
        'player_name' => 'Ali Valiyev',
        'score' => 25,
        'total' => 1,
        'correct' => 0,
        'wrong_answers' => [['prompt' => 'Poytaxt?', 'answer' => 'Buxoro', 'correct' => 'Toshkent']],
    ])->assertOk();

    $result = GameResult::firstOrFail();
    expect($result->player_name)->toBe('Ali Valiyev')
        ->and($result->wrong_answers[0]['correct'])->toBe('Toshkent');

    $this->actingAs($teacher)->get(route('games.sets.show', $set))->assertSee('Ali Valiyev');
});

test('every game player page renders', function (GameType $game) {
    $teacher = gamesTeacher();
    subscribeToGames($teacher);
    $set = GameSet::factory()->game($game)->for($teacher)->create();
    $data = collect($game->fields())->mapWithKeys(fn ($field) => [$field['name'] => 'ABC']);
    foreach (range(1, 4) as $i) {
        $set->items()->create(['data' => $data->merge(['category' => 'G'.($i % 2)])->all()]);
    }

    $this->get(route('games.play', $set->token))->assertOk()->assertSee('window.GamePlayer', false);
})->with(GameType::cases());

test('play link closes when the teachers subscription has ended', function () {
    $teacher = gamesTeacher();
    $set = GameSet::factory()->for($teacher)->create();
    $set->items()->create(['data' => ['question' => 'q', 'correct' => 'a', 'wrong1' => 'b']]);

    $this->get(route('games.play', $set->token))->assertOk()->assertSee('vaqtincha yopiq');
    $this->postJson(route('games.finish', $set->token), [
        'player_name' => 'Ali', 'score' => 1, 'total' => 1, 'correct' => 1,
    ])->assertForbidden();
});
