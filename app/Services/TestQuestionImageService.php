<?php

namespace App\Services;

use App\Models\DtmTest;
use App\Models\DtmTestQuestion;
use App\Models\LanguageExamTest;
use App\Models\LanguageExamTestQuestion;
use App\Models\SertifikatTest;
use App\Models\SertifikatTestQuestion;
use App\Models\TopicTest;
use App\Models\TopicTestQuestion;
use App\Support\ImportedQuestionImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Rasmli test savollari — barcha test turlari (Mavzu, DTM, Sertifikat, Til
 * imtihoni) uchun savol rasmlarini saqlash va o'chirish.
 *
 * Testni tahrirlashda savollar o'chirilib qayta yoziladi, shuning uchun
 * o'zgarmagan rasm formadan `existing_image` sifatida qaytib keladi. Faqat shu
 * testning o'ziga tegishli rasm yo'llari qabul qilinadi — boshqa fayl yo'lini
 * yuborib, uni o'zlashtirib bo'lmaydi.
 */
class TestQuestionImageService
{
    public const DISK = 'public';

    public const DIRECTORY = 'test-questions';

    /**
     * Savol modeli => [test modeli, savoldagi test ustuni].
     *
     * @var array<class-string<Model>, array{0: class-string<Model>, 1: string}>
     */
    public const QUESTION_TABLES = [
        TopicTestQuestion::class => [TopicTest::class, 'topic_test_id'],
        DtmTestQuestion::class => [DtmTest::class, 'dtm_test_id'],
        SertifikatTestQuestion::class => [SertifikatTest::class, 'sertifikat_test_id'],
        LanguageExamTestQuestion::class => [LanguageExamTest::class, 'language_exam_test_id'],
    ];

    /**
     * @return list<string>
     */
    public function imagesOf(HasMany $questions): array
    {
        return $questions->whereNotNull('image')->pluck('image')->all();
    }

    /**
     * Har bir savolning `image` kalitini saqlangan fayl yo'liga (yoki null)
     * aylantiradi: yangi yuklangan rasm saqlanadi, aks holda ruxsat etilgan
     * mavjud rasm saqlanib qoladi.
     *
     * @param  array<int, array<string, mixed>>  $questions
     * @param  list<string>  $reusableImages
     * @return array<int, array<string, mixed>>
     */
    public function resolve(array $questions, array $reusableImages = []): array
    {
        return collect($questions)->map(function (array $question) use ($reusableImages) {
            $upload = $question['image'] ?? null;
            $existing = $question['existing_image'] ?? null;

            $question['image'] = match (true) {
                $upload instanceof UploadedFile => $upload->store(self::DIRECTORY, self::DISK),
                $upload instanceof ImportedQuestionImage => $this->storeImported($upload),
                in_array($existing, $reusableImages, true) => $existing,
                default => null,
            };

            unset($question['existing_image']);

            return $question;
        })->all();
    }

    protected function storeImported(ImportedQuestionImage $image): string
    {
        $path = self::DIRECTORY.'/'.Str::random(40).'.'.$image->extension;
        Storage::disk(self::DISK)->put($path, $image->contents);

        return $path;
    }

    /**
     * Testni saqlaydi; saqlashda xato chiqsa, shu so'rovda yangi yuklangan rasmlar
     * diskda egasiz qolib ketmasligi uchun o'chiriladi va xato qayta tashlanadi.
     *
     * @template TResult
     *
     * @param  array<int, array<string, mixed>>  $resolvedQuestions
     * @param  list<string>  $previousImages
     * @param  callable(): TResult  $save
     * @return TResult
     */
    public function cleanupOnFailure(array $resolvedQuestions, array $previousImages, callable $save): mixed
    {
        try {
            return $save();
        } catch (\Throwable $e) {
            $newUploads = collect($resolvedQuestions)->pluck('image')->filter()->diff($previousImages)->values()->all();
            $this->delete($newUploads);

            throw $e;
        }
    }

    /**
     * Tahrirlashdan keyin endi hech bir savolda ishlatilmayotgan eski rasmlarni o'chiradi.
     *
     * @param  list<string>  $previousImages
     * @param  array<int, array<string, mixed>>  $questions
     */
    public function deleteUnused(array $previousImages, array $questions): void
    {
        $kept = collect($questions)->pluck('image')->filter()->all();

        $this->delete(array_values(array_diff($previousImages, $kept)));
    }

    /**
     * Berilgan ustun bo'yicha tanlangan testlarning (masalan `user_id` yoki
     * `topic_id`) barcha savol rasmlari. Mavzu yoki foydalanuvchi o'chirilganda
     * testlar baza darajasida (cascade) o'chadi, shuning uchun rasmlar oldindan
     * shu metod bilan yig'ib olinadi.
     *
     * @return list<string>
     */
    public function imagesOfTestsWhere(string $column, int $value): array
    {
        return collect(self::QUESTION_TABLES)
            ->filter(fn (array $test) => $column === 'user_id' || $test[0] === TopicTest::class)
            ->flatMap(fn (array $test, string $questionModel) => $questionModel::whereNotNull('image')
                ->whereIn($test[1], $test[0]::where($column, $value)->select('id'))
                ->pluck('image'))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  list<string>  $images
     */
    public function delete(array $images): void
    {
        if ($images !== []) {
            Storage::disk(self::DISK)->delete($images);
        }
    }
}
