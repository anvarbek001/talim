<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Exceptions\AiException;

/**
 * Mavzu matnidan bir variantli (4 ta javobli) test savollarini SI orqali tuzadi.
 * Natija bazaga yozilmaydi — o'qituvchi ko'rib chiqadi.
 */
class AiTestGenerator
{
    public const DIFFICULTIES = [
        'easy' => 'Oson',
        'medium' => "O'rta",
        'hard' => 'Qiyin',
    ];

    public function __construct(protected AiClient $client) {}

    /**
     * @return list<array{question: string, options: list<string>, correct_index: int, explanation: string}>
     *
     * @throws AiException
     */
    public function generate(string $topicText, int $count, string $difficulty, ?string $subject = null): array
    {
        $difficultyLabel = self::DIFFICULTIES[$difficulty] ?? self::DIFFICULTIES['medium'];

        $system = implode("\n", [
            "Sen O'zbekistondagi tajribali o'qituvchi va test tuzuvchisan.",
            "Barcha matnni faqat o'zbek tilida, lotin alifbosida yoz.",
            "Agar foydalanuvchi o'quv materiali (darslik matni, konspekt) bergan bo'lsa — savollar faqat shu matnga asoslansin, matnda yo'q faktlarni qo'shma.",
            "Agar u faqat mavzu nomi yoki ko'rsatma bergan bo'lsa (masalan, \"5-sinf uchun Ildizpoyali o'simliklar\") — shu mavzu bo'yicha O'zbekiston maktab dasturiga mos, ilmiy jihatdan aniq savollar tuz va ko'rsatilgan sinf darajasiga moslashtir.",
            "Har bir savolda aynan 4 ta javob varianti bo'lsin va faqat bittasi to'g'ri bo'lsin.",
            "Noto'g'ri variantlar ishonarli, lekin aniq noto'g'ri bo'lsin. \"Barchasi to'g'ri\" kabi variantlardan foydalanma.",
            "To'g'ri javob o'rni savoldan savolga turlicha bo'lsin.",
            "explanation — to'g'ri javob nima uchun to'g'ri ekanini 1-2 gapda tushuntirsin.",
        ]);

        $prompt = implode("\n", array_filter([
            $subject ? "Fan: {$subject}" : null,
            "Qiyinlik darajasi: {$difficultyLabel}",
            "Savollar soni: {$count}",
            '',
            'Mavzu matni yoki ko\'rsatma:',
            '"""',
            $topicText,
            '"""',
        ], fn (?string $line) => $line !== null));

        $schema = [
            'type' => 'object',
            'properties' => [
                'questions' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'question' => ['type' => 'string'],
                            'options' => ['type' => 'array', 'items' => ['type' => 'string']],
                            'correct_index' => ['type' => 'integer'],
                            'explanation' => ['type' => 'string'],
                        ],
                        'required' => ['question', 'options', 'correct_index', 'explanation'],
                    ],
                ],
            ],
            'required' => ['questions'],
        ];

        $result = $this->client->generateJson($system, $prompt, $schema);

        $questions = $this->normalize((array) ($result['questions'] ?? []));

        if ($questions === []) {
            throw new AiException("SI yaroqli savol qaytarmadi. Mavzu matnini kengroq yozib, qayta urinib ko'ring.");
        }

        return array_slice($questions, 0, $count);
    }

    /**
     * Noto'g'ri tuzilgan savollarni (4 ta variant emas, to'g'ri javob indeksi
     * chegaradan tashqarida) tashlab yuboradi.
     *
     * @param  array<int, mixed>  $raw
     * @return list<array{question: string, options: list<string>, correct_index: int, explanation: string}>
     */
    protected function normalize(array $raw): array
    {
        $questions = [];

        foreach ($raw as $item) {
            if (! is_array($item)) {
                continue;
            }

            $question = trim((string) ($item['question'] ?? ''));
            $options = array_values(array_filter(array_map(
                fn ($option) => trim((string) $option),
                (array) ($item['options'] ?? []),
            ), fn (string $option) => $option !== ''));
            $correctIndex = $item['correct_index'] ?? null;

            if ($question === '' || count($options) !== 4 || ! is_numeric($correctIndex) || (int) $correctIndex < 0 || (int) $correctIndex > 3) {
                continue;
            }

            $questions[] = [
                'question' => $question,
                'options' => $options,
                'correct_index' => (int) $correctIndex,
                'explanation' => trim((string) ($item['explanation'] ?? '')),
            ];
        }

        return $questions;
    }
}
