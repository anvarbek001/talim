<?php

namespace App\Console\Commands;

use App\Models\DtmTest;
use App\Models\Science;
use App\Models\User;
use App\Services\DtmTestService;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

/**
 * /dtm-sinov sahifasini tayyor bepul variantlar bilan to'ldiradi
 * (database/data/dtm-trial/*.php). Qayta ishga tushirish xavfsiz: shu nomli
 * test bor bo'lsa, o'tkazib yuboriladi.
 */
class SeedDtmTrialVariants extends Command
{
    protected $signature = 'dtm:trial-variants {--email= : Testlar kimning nomidan joylanadi (standart: birinchi admin)}';

    protected $description = "Bepul DTM sinov variantlarini (90 savoldan) bazaga qo'shadi";

    public function handle(DtmTestService $dtmTests): int
    {
        $email = $this->option('email');
        $author = $email
            ? User::where('email', $email)->first()
            : User::role('admin')->oldest('id')->first();

        if (! $author) {
            $this->error('Muallif topilmadi. --email= orqali mavjud foydalanuvchini kiriting.');

            return self::FAILURE;
        }

        foreach (self::variants() as $variant) {
            if (DtmTest::where('title', $variant['title'])->exists()) {
                $this->line("O'tkazildi (allaqachon bor): {$variant['title']}");

                continue;
            }

            $dtmTests->create($this->testData($variant, $dtmTests->mandatoryScienceIds()), $author->id);
            $this->info("Qo'shildi: {$variant['title']}");
        }

        Cache::forget('catalog:dtm-trial');

        return self::SUCCESS;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function variants(): array
    {
        return array_map(fn (string $file): array => require $file, [
            database_path('data/dtm-trial/matematika-fizika.php'),
            database_path('data/dtm-trial/biologiya-kimyo.php'),
            database_path('data/dtm-trial/matematika-ingliz-tili.php'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $variant
     * @param  array<string, int>  $mandatoryScienceIds
     * @return array<string, mixed>
     */
    protected function testData(array $variant, array $mandatoryScienceIds): array
    {
        $block1 = Science::where('title', $variant['block1']['science'])->firstOrFail()->id;
        $block2 = Science::where('title', $variant['block2']['science'])->firstOrFail()->id;

        $questions = [
            ...$this->questions(1, $block1, $variant['block1']['questions']),
            ...$this->questions(2, $block2, $variant['block2']['questions']),
        ];

        foreach ($variant['block3'] as $subject => $subjectQuestions) {
            array_push($questions, ...$this->questions(3, $mandatoryScienceIds[$subject], $subjectQuestions));
        }

        return [
            'block1_science_id' => $block1,
            'block2_science_id' => $block2,
            'title' => $variant['title'],
            'description' => $variant['description'],
            'duration_minutes' => 180,
            'price' => 0,
            'questions' => $questions,
        ];
    }

    /**
     * @param  list<array{0: string, 1: string, 2: string, 3: string, 4: string}>  $rows
     * @return list<array{block: int, science_id: int, text: string, options: list<array{text: string}>, correct: int}>
     */
    protected function questions(int $block, int $scienceId, array $rows): array
    {
        return array_map(function (array $row) use ($block, $scienceId): array {
            [$text, $correct] = $row;
            $options = Arr::shuffle(array_slice($row, 1));

            return [
                'block' => $block,
                'science_id' => $scienceId,
                'text' => $text,
                'options' => array_map(fn (string $option): array => ['text' => $option], $options),
                'correct' => array_search($correct, $options, true),
            ];
        }, $rows);
    }
}
