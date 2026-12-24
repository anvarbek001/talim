<?php

use App\Support\Search\SearchWord;

test('cyrillic, latin and apostrophe spellings become the same words', function (string $text, array $words) {
    expect(SearchWord::split($text))->toBe($words);
})->with([
    ["O'qituvchi", ['oqituvchi']],
    ['Oʻqituvchi', ['oqituvchi']],
    ['Ўқитувчи', ['oqituvchi']],
    ['Физика, 7-синф', ['fizika', '7', 'sinf']],
    ['Tarix', ['tarih']],
    ['Тарих', ['tarih']],
    ['Kimyo kimyo', ['kimyo']],
    ['100%_yoq', ['100', 'yoq']],
    ['  !!! ', []],
    ['', []],
]);

test('exact words score above prefixes and prefixes above inner matches', function () {
    expect(SearchWord::directScore('kasr', 'kasr'))->toBeGreaterThan(SearchWord::directScore('kasr', 'kasrlar'))
        ->and(SearchWord::directScore('kasr', 'kasrlar'))->toBeGreaterThan(SearchWord::directScore('kasr', 'onlikasr'))
        ->and(SearchWord::directScore('kasr', 'kvadrat'))->toBe(0);
});

test('typos and suffixes are forgiven', function (string $needle, string $word) {
    expect(SearchWord::fuzzyScore($needle, $word))->toBeGreaterThan(0);
})->with([
    ['kimiyo', 'kimyo'],
    ['kiymo', 'kimyo'],
    ['matemtika', 'matematika'],
    ['tenglma', 'tenglamalar'],
    ['fizikadan', 'fizika'],
]);

test('short, numeric and unrelated words are not guessed', function (string $needle, string $word) {
    expect(SearchWord::fuzzyScore($needle, $word))->toBe(0);
})->with([
    ['kun', 'kuz'],
    ['2024', '2025'],
    ['fizika', 'kimyo'],
    ['algebra', 'geometriya'],
]);
