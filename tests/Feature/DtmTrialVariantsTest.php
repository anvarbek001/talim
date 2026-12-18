<?php

use App\Console\Commands\SeedDtmTrialVariants;
use App\Models\DtmTest;
use App\Models\Science;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    foreach (['Ona tili', 'Matematika', 'Tarix', 'Fizika', 'Biologiya', 'Kimyo', 'Ingliz tili'] as $title) {
        Science::firstOrCreate(['title' => $title], ['icon' => 'bi-book', 'color' => '#000']);
    }
});

test('every trial variant is a complete 90 question paper with distinct options', function () {
    foreach (SeedDtmTrialVariants::variants() as $variant) {
        expect($variant['block1']['questions'])->toHaveCount(DtmTest::BLOCK1_QUESTION_COUNT)
            ->and($variant['block2']['questions'])->toHaveCount(DtmTest::BLOCK2_QUESTION_COUNT)
            ->and(array_keys($variant['block3']))->toBe(array_keys(DtmTest::MANDATORY_SUBJECTS));

        $questions = [...$variant['block1']['questions'], ...$variant['block2']['questions'], ...array_merge(...array_values($variant['block3']))];
        expect($questions)->toHaveCount(90)
            ->and(array_unique(array_column($questions, 0)))->toHaveCount(90);

        foreach ($questions as $question) {
            expect($question)->toHaveCount(5)
                ->and(array_unique(array_slice($question, 1)))->toHaveCount(4, $question[0]);
        }
    }
});

test('the command publishes free variants once and marks the right answers', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->artisan('dtm:trial-variants')->assertSuccessful();
    $this->artisan('dtm:trial-variants')->assertSuccessful();

    expect(DtmTest::count())->toBe(3)
        ->and(DtmTest::where('price', '>', 0)->exists())->toBeFalse();

    $expected = collect(SeedDtmTrialVariants::variants())
        ->flatMap(fn (array $variant) => [...$variant['block1']['questions'], ...$variant['block2']['questions'], ...array_merge(...array_values($variant['block3']))])
        ->map(fn (array $question) => $question[0].' => '.$question[1]);

    $stored = DtmTest::with('questions.options')->get()->flatMap->questions
        ->map(fn ($question) => $question->question.' => '.$question->options->where('is_correct', true)->sole()->option_text);

    expect($stored->sort()->values()->all())->toBe($expected->sort()->values()->all());

    $this->get(route('dtm-trial'))->assertOk()
        ->assertSee('1-variant: Matematika + Fizika')
        ->assertSee('2-variant: Biologiya + Kimyo')
        ->assertSee('3-variant: Matematika + Ingliz tili');
});

test('the command fails clearly when there is no author', function () {
    $this->artisan('dtm:trial-variants')->assertFailed();

    expect(DtmTest::count())->toBe(0);
});
