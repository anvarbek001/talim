<?php

use App\Models\Book;
use App\Models\User;
use App\Services\SearchService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** @return list<string> */
function foundBooks(string $term): array
{
    return Book::query()->matching($term, byRelevance: true)->pluck('title')->all();
}

function searchBook(string $title, ?string $description = null, ?User $teacher = null): Book
{
    $book = makeBook($teacher ?? User::factory()->teacher()->create());
    $book->update(['title' => $title, 'description' => $description]);

    return $book;
}

test('a search forgives typos, scripts, apostrophes and suffixes', function (string $term) {
    searchBook("Kimyo o'qituvchisi uchun");
    searchBook('Geometriya masalalari');

    expect(foundBooks($term))->toBe(["Kimyo o'qituvchisi uchun"]);
})->with(['kimyo', 'KIMIYO', 'Кимё', 'кимё ўқитувчиси', 'oqituvchisi', 'oʻqituvchisi kimyo', 'kimyodan']);

test('every word of the query must match', function () {
    searchBook('Kvadrat tenglamalar');
    searchBook('Chiziqli tenglamalar');

    expect(foundBooks('kvadrat tenglama'))->toBe(['Kvadrat tenglamalar'])
        ->and(foundBooks('kvadrat zzzzzz'))->toBe([]);
});

test('the best match comes first', function () {
    searchBook('Umumiy fizika va kasrlar', 'Algebra haqida ham bor');
    searchBook('Algebraik ifodalar');
    searchBook('Algebra');

    expect(foundBooks('algebra'))->toBe(['Algebra', 'Algebraik ifodalar', 'Umumiy fizika va kasrlar']);
});

test('special characters are treated as text', function () {
    searchBook('Foizlar 100% oson');
    searchBook('Foizlar 1000 misol');

    expect(foundBooks('100%'))->toContain('Foizlar 100% oson')
        ->and(foundBooks('%'))->not->toContain('Foizlar 1000 misol')
        ->and(foundBooks('   '))->toHaveCount(2);
});

test('the index follows edits and deletions', function () {
    $book = searchBook('Botanika');
    $book->update(['title' => 'Zoologiya']);

    expect(foundBooks('botanka'))->toBe([])->and(foundBooks('zologiya'))->toBe(['Zoologiya']);

    $book->delete();
    expect(DB::table('search_words')->count())->toBe(0);
});

test('reindexing picks up silent changes and removes orphans', function () {
    $book = searchBook('Botanika');
    DB::table('books')->where('id', $book->id)->update(['title' => 'Astronomiya']);
    DB::table('search_words')->insert(['searchable_type' => 'books', 'searchable_id' => 999, 'word' => 'egasiz', 'weight' => 1]);

    $this->artisan('search:reindex')->assertSuccessful();

    expect(foundBooks('astranomiya'))->toBe(['Astronomiya'])
        ->and(DB::table('search_words')->where('searchable_id', 999)->exists())->toBeFalse();
});

test('titles are still found and saved when the index table is missing', function () {
    searchBook('Botanika');
    Schema::drop('search_words');
    Cache::flush();
    searchBook('Botanika 2');

    expect(foundBooks('botanika'))->toHaveCount(2);
});

test('the books catalogue also finds a misspelled teacher name', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Dilshod Karimov']);
    searchBook('Birinchi kitob', teacher: $teacher);
    searchBook('Ikkinchi kitob', teacher: User::factory()->teacher()->create(['name' => 'Malika Yusupova']));

    $this->actingAs(User::factory()->student()->create())
        ->get(route('student-books.index', ['q' => 'Дилшод Каримоф']))
        ->assertOk()
        ->assertSee('Birinchi kitob')
        ->assertDontSee('Ikkinchi kitob');
});

test('students find teachers and guests find sciences regardless of the script', function () {
    User::factory()->teacher()->create(['name' => "G'ayrat Toʻxtayev"]);
    User::factory()->teacher()->create(['name' => 'Malika Yusupova']);

    $this->actingAs(User::factory()->student()->create())
        ->get(route('student-teachers.index', ['q' => 'gayrat toxtayev']))
        ->assertOk()
        ->assertSee('ayrat')
        ->assertDontSee('Malika Yusupova');

    $sciences = collect(['Matematika', 'Fizika', 'Tarix']);
    expect(app(SearchService::class)->filter($sciences, 'математека', fn (string $title): string => $title)->values()->all())
        ->toBe(['Matematika']);
});
