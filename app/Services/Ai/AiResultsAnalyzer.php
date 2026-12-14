<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Exceptions\AiException;
use App\Models\LanguageExamTestWrittenQuestion;
use App\Models\SertifikatTestWrittenQuestion;
use App\Models\TestAttempt;
use App\Models\TestAttemptAnswer;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Test natijalarini SI orqali tahlil qiladi: o'qituvchi uchun (o'quvchi/guruh tahlili,
 * yozma javobga ball taklifi) va o'quvchi uchun (shaxsiy tahlil, "Nega xato?").
 *
 * Maxfiylik: SI'ga o'quvchining ismi yoki boshqa shaxsiy ma'lumoti yuborilmaydi —
 * faqat test nomlari, savollar va javoblar.
 */
class AiResultsAnalyzer
{
    public const WRITTEN_TYPES = [SertifikatTestWrittenQuestion::class, LanguageExamTestWrittenQuestion::class];

    /** SI'ga yuboriladigan eng ko'p urinishlar va xato savollar soni (limitni tejash uchun). */
    protected const MAX_ATTEMPTS = 15;

    protected const MAX_MISTAKES = 40;

    public function __construct(protected AiClient $client) {}

    /**
     * @param  Collection<int, TestAttempt>  $attempts
     * @return array{summary: string, sections: list<array{title: string, icon: string, items: list<string>}>}
     *
     * @throws AiException
     */
    public function analyze(Collection $attempts, string $audience): array
    {
        $digest = $this->digest($attempts);

        if ($digest === '') {
            throw new AiException("Tahlil uchun hali yetarli natija yo'q. Avval bir nechta test ishlang.");
        }

        $system = implode("\n", [
            "Sen tajribali o'qituvchi-metodist va ta'lim tahlilchisisan.",
            "Faqat o'zbek tilida, lotin alifbosida, qisqa va aniq yoz.",
            match ($audience) {
                'student' => "O'quvchiga to'g'ridan-to'g'ri \"siz\" deb murojaat qil. Ruhlantiruvchi, lekin halol bo'l.",
                'group' => "O'qituvchiga butun guruh (bir nechta o'quvchi) natijalari bo'yicha umumiy xulosa ber.",
                default => "O'qituvchiga bitta o'quvchining natijalari bo'yicha xulosa ber.",
            },
            "Faqat berilgan ma'lumotga tayan: xato javoblardan qaysi mavzu va tushunchalar zaif ekanini aniqla.",
            'summary — 2-3 gapli umumiy xulosa. weak_topics — zaif mavzu/tushunchalar (3-6 ta).',
            "strengths — yaxshi o'zlashtirilgan jihatlar (1-4 ta). recommendations — aniq amaliy tavsiyalar yoki tayyorlanish rejasi qadamlari (3-6 ta).",
        ]);

        $schema = [
            'type' => 'object',
            'properties' => [
                'summary' => ['type' => 'string'],
                'weak_topics' => ['type' => 'array', 'items' => ['type' => 'string']],
                'strengths' => ['type' => 'array', 'items' => ['type' => 'string']],
                'recommendations' => ['type' => 'array', 'items' => ['type' => 'string']],
            ],
            'required' => ['summary', 'weak_topics', 'strengths', 'recommendations'],
        ];

        $result = $this->client->generateJson($system, $digest, $schema);

        $summary = trim((string) ($result['summary'] ?? ''));

        if ($summary === '') {
            throw new AiException("SI tahlilni qaytarmadi. Qayta urinib ko'ring.");
        }

        return [
            'summary' => $summary,
            'sections' => array_values(array_filter([
                ['title' => 'Zaif mavzular', 'icon' => 'bi-exclamation-triangle', 'items' => $this->strings($result['weak_topics'] ?? [])],
                ['title' => 'Yaxshi tomonlar', 'icon' => 'bi-hand-thumbs-up', 'items' => $this->strings($result['strengths'] ?? [])],
                ['title' => $audience === 'student' ? 'Shaxsiy tayyorlanish rejasi' : 'Tavsiyalar', 'icon' => 'bi-signpost-split', 'items' => $this->strings($result['recommendations'] ?? [])],
            ], fn (array $section) => $section['items'] !== [])),
        ];
    }

    /**
     * Bitta xato javob uchun "Nega xato?" izohi.
     *
     * @return array{summary: string, sections: list<array{title: string, icon: string, items: list<string>}>}
     *
     * @throws AiException
     */
    public function explainMistake(TestAttemptAnswer $answer): array
    {
        $question = $answer->questionable;
        $options = $question?->options ?? collect();
        $selected = $options->firstWhere('id', $answer->selected_option_id);
        $correct = $options->firstWhere('is_correct', true);

        if (! $question || ! $correct) {
            throw new AiException("Bu savol uchun izoh tuzib bo'lmaydi.");
        }

        $system = implode("\n", [
            "Sen sabrli va mehribon o'qituvchisan. O'quvchiga \"siz\" deb murojaat qil.",
            "Faqat o'zbek tilida, lotin alifbosida, sodda tilda yoz.",
            "explanation — to'g'ri javob nima uchun to'g'ri ekanini va (agar javob berilgan bo'lsa) o'quvchi tanlagan javob nima uchun noto'g'ri ekanini 2-4 gapda tushuntir.",
            'tip — mavzuni takrorlash uchun bitta qisqa maslahat.',
        ]);

        $prompt = implode("\n", [
            'Savol: '.$question->question,
            'Variantlar: '.$options->pluck('option_text')->implode(' | '),
            "O'quvchi javobi: ".($selected?->option_text ?? 'javob berilmagan'),
            "To'g'ri javob: ".$correct->option_text,
        ]);

        $result = $this->client->generateJson($system, $prompt, [
            'type' => 'object',
            'properties' => ['explanation' => ['type' => 'string'], 'tip' => ['type' => 'string']],
            'required' => ['explanation', 'tip'],
        ]);

        $explanation = trim((string) ($result['explanation'] ?? ''));

        if ($explanation === '') {
            throw new AiException("SI izoh qaytarmadi. Qayta urinib ko'ring.");
        }

        return [
            'summary' => $explanation,
            'sections' => array_values(array_filter([
                ['title' => 'Maslahat', 'icon' => 'bi-lightbulb', 'items' => $this->strings([$result['tip'] ?? ''])],
            ], fn (array $section) => $section['items'] !== [])),
        ];
    }

    /**
     * Yozma javobga ball taklifi — yakuniy qarorni o'qituvchi qiladi.
     *
     * @return array{score: int, summary: string, sections: list<array{title: string, icon: string, items: list<string>}>}
     *
     * @throws AiException
     */
    public function suggestWrittenScore(TestAttemptAnswer $answer): array
    {
        $maxScore = (int) $answer->max_score;
        $answerText = trim((string) $answer->answer_text);

        if ($answerText === '') {
            return ['score' => 0, 'summary' => "O'quvchi javob yozmagan.", 'sections' => []];
        }

        $system = implode("\n", [
            'Sen tajribali va adolatli imtihon tekshiruvchisisan.',
            "Faqat o'zbek tilida, lotin alifbosida yoz.",
            "O'quvchining yozma javobini savol talabiga ko'ra baholab, 0 dan {$maxScore} gacha butun ball taklif qil.",
            'reason — ball nima uchun shunday ekanini 2-3 gapda tushuntir. issues — javobdagi asosiy kamchiliklar (0-4 ta).',
        ]);

        $prompt = implode("\n", [
            'Savol / topshiriq: '.Str::limit((string) $answer->questionable?->question, 3000),
            "Maksimal ball: {$maxScore}",
            "O'quvchi javobi:",
            '"""',
            Str::limit($answerText, 6000),
            '"""',
        ]);

        $result = $this->client->generateJson($system, $prompt, [
            'type' => 'object',
            'properties' => [
                'score' => ['type' => 'integer'],
                'reason' => ['type' => 'string'],
                'issues' => ['type' => 'array', 'items' => ['type' => 'string']],
            ],
            'required' => ['score', 'reason', 'issues'],
        ]);

        if (! is_numeric($result['score'] ?? null)) {
            throw new AiException("SI ball taklif qilmadi. Qayta urinib ko'ring.");
        }

        return [
            'score' => max(0, min($maxScore, (int) round((float) $result['score']))),
            'summary' => trim((string) ($result['reason'] ?? '')),
            'sections' => array_values(array_filter([
                ['title' => 'Kamchiliklar', 'icon' => 'bi-exclamation-circle', 'items' => $this->strings($result['issues'] ?? [])],
            ], fn (array $section) => $section['items'] !== [])),
        ];
    }

    /**
     * Urinishlarni SI uchun qisqa matnga aylantiradi (ismlarsiz).
     *
     * @param  Collection<int, TestAttempt>  $attempts
     */
    public function digest(Collection $attempts): string
    {
        $attempts = EloquentCollection::make($attempts->filter(fn (TestAttempt $attempt) => $attempt->testable !== null)->take(self::MAX_ATTEMPTS)->values()->all());

        if ($attempts->isEmpty()) {
            return '';
        }

        $attempts->loadMissing(['answers.questionable']);

        $lines = ['Test natijalari (eng yangisidan boshlab):'];
        foreach ($attempts as $attempt) {
            $percent = $attempt->max_score > 0 ? round($attempt->score / $attempt->max_score * 100) : 0;
            $lines[] = '- '.$this->testLabel($attempt).": {$attempt->score}/{$attempt->max_score} ({$percent}%)";
        }

        $mistakes = [];
        foreach ($attempts as $attempt) {
            foreach ($attempt->answers as $answer) {
                if (count($mistakes) >= self::MAX_MISTAKES) {
                    break 2;
                }
                if (in_array($answer->questionable_type, self::WRITTEN_TYPES, true) || (float) $answer->score > 0 || ! $answer->questionable) {
                    continue;
                }

                $options = $answer->questionable->options ?? collect();
                $selected = $options->firstWhere('id', $answer->selected_option_id)?->option_text ?? 'javob berilmagan';
                $correct = $options->firstWhere('is_correct', true)?->option_text ?? '?';

                $mistakes[] = '- ['.Str::limit($attempt->testable->title ?? 'Test', 60).'] '
                    .Str::limit((string) $answer->questionable->question, 200)
                    .' | tanlangan: '.Str::limit($selected, 80)
                    .' | to\'g\'ri: '.Str::limit($correct, 80);
            }
        }

        if ($mistakes !== []) {
            $lines[] = '';
            $lines[] = 'Xato javob berilgan savollar:';
            array_push($lines, ...$mistakes);
        }

        return implode("\n", $lines);
    }

    protected function testLabel(TestAttempt $attempt): string
    {
        $testable = $attempt->testable;
        $parts = [$testable->title ?? 'Test'];

        $science = $testable->science->title ?? null;
        $topic = $testable->topic->title ?? null;

        if ($science) {
            $parts[] = "fan: {$science}";
        }
        if ($topic) {
            $parts[] = "mavzu: {$topic}";
        }

        return implode(', ', $parts);
    }

    /**
     * @param  mixed  $values
     * @return list<string>
     */
    protected function strings($values): array
    {
        return array_values(array_filter(array_map(
            fn ($value) => is_string($value) ? trim($value) : '',
            is_array($values) ? $values : []
        )));
    }
}
