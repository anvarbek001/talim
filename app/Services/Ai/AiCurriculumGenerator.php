<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Exceptions\AiException;

/**
 * Fan va sinf bo'yicha bo'limlar va ularning mavzulari rejasini SI orqali tuzadi.
 * Mavjud bo'lim berilsa — faqat shu bo'lim uchun yangi mavzular taklif qiladi.
 */
class AiCurriculumGenerator
{
    public function __construct(protected AiClient $client) {}

    /**
     * @param  list<string>  $existingTopics  Mavjud bo'limdagi mavzular (takrorlanmasligi uchun)
     * @return list<array{title: string, description: string, topics: list<array{title: string, description: string}>}>
     *
     * @throws AiException
     */
    public function generate(
        string $science,
        string $grade,
        int $sectionsCount,
        int $topicsPerSection,
        ?string $note = null,
        ?string $existingSection = null,
        array $existingTopics = [],
    ): array {
        $system = implode("\n", [
            "Sen O'zbekiston maktab va abituriyentlar ta'lim dasturini yaxshi biladigan tajribali metodist o'qituvchisan.",
            "Faqat o'zbek tilida, lotin alifbosida yoz.",
            "Bo'lim — fanning katta qismi (masalan, \"Mexanika\", \"O'simliklar dunyosi\"). Mavzu — bitta dars hajmidagi aniq mavzu.",
            'Mavzular mantiqiy ketma-ketlikda, oddiydan murakkabga qarab joylashsin va bir-birini takrorlamasin.',
            "description — 1-2 gapli qisqa tavsif: o'quvchi nimani o'rganadi.",
            "Sarlavhalar qisqa bo'lsin (ko'pi bilan 80 belgi), raqamlash va qo'shtirnoqsiz.",
        ]);

        $lines = [
            "Fan: {$science}",
            "Sinf: {$grade}",
        ];

        if ($existingSection !== null) {
            $lines[] = "Bo'lim: {$existingSection} — faqat shu bitta bo'lim uchun {$topicsPerSection} ta YANGI mavzu tuz (sections ro'yxatida bitta element, sarlavhasi shu bo'lim nomi).";
            if ($existingTopics !== []) {
                $lines[] = 'Bu bo\'limda allaqachon bor mavzular (ularni takrorlama): '.implode('; ', $existingTopics);
            }
        } else {
            $lines[] = "{$sectionsCount} ta bo'lim tuz, har birida {$topicsPerSection} tadan mavzu bo'lsin.";
        }

        if ($note !== null && trim($note) !== '') {
            $lines[] = "O'qituvchining qo'shimcha talabi: ".trim($note);
        }

        $topicSchema = [
            'type' => 'object',
            'properties' => ['title' => ['type' => 'string'], 'description' => ['type' => 'string']],
            'required' => ['title', 'description'],
        ];

        $result = $this->client->generateJson($system, implode("\n", $lines), [
            'type' => 'object',
            'properties' => [
                'sections' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'title' => ['type' => 'string'],
                            'description' => ['type' => 'string'],
                            'topics' => ['type' => 'array', 'items' => $topicSchema],
                        ],
                        'required' => ['title', 'description', 'topics'],
                    ],
                ],
            ],
            'required' => ['sections'],
        ]);

        $sections = $this->normalize((array) ($result['sections'] ?? []), $topicsPerSection, $existingTopics);

        if ($sections === []) {
            throw new AiException("SI yaroqli reja qaytarmadi. Qo'shimcha talabni aniqroq yozib, qayta urinib ko'ring.");
        }

        return $existingSection !== null ? array_slice($sections, 0, 1) : array_slice($sections, 0, $sectionsCount);
    }

    /**
     * @param  array<int, mixed>  $sections
     * @param  list<string>  $existingTopics
     * @return list<array{title: string, description: string, topics: list<array{title: string, description: string}>}>
     */
    protected function normalize(array $sections, int $topicsPerSection, array $existingTopics): array
    {
        $seen = array_fill_keys(array_map(fn (string $title) => mb_strtolower(trim($title)), $existingTopics), true);
        $clean = [];

        foreach ($sections as $section) {
            if (! is_array($section)) {
                continue;
            }

            $title = $this->text($section['title'] ?? '', 255);
            if (mb_strlen($title) < 3) {
                continue;
            }

            $topics = [];
            foreach ((array) ($section['topics'] ?? []) as $topic) {
                $topicTitle = is_array($topic) ? $this->text($topic['title'] ?? '', 255) : '';
                $key = mb_strtolower($topicTitle);

                if (mb_strlen($topicTitle) < 3 || isset($seen[$key])) {
                    continue;
                }

                $seen[$key] = true;
                $topics[] = ['title' => $topicTitle, 'description' => $this->text($topic['description'] ?? '', 2000)];
            }

            if ($topics === []) {
                continue;
            }

            $clean[] = [
                'title' => $title,
                'description' => $this->text($section['description'] ?? '', 2000),
                'topics' => array_slice($topics, 0, $topicsPerSection),
            ];
        }

        return $clean;
    }

    protected function text(mixed $value, int $max): string
    {
        $text = is_string($value) ? trim(preg_replace('/\s+/u', ' ', $value)) : '';

        return mb_substr(trim($text, " \t\"'«»"), 0, $max);
    }
}
