<?php

namespace App\Services\Ai;

use App\Contracts\AiClient;
use App\Enums\GameType;
use App\Exceptions\AiException;
use Illuminate\Support\Facades\Validator;

/**
 * O'yin to'plamlari uchun elementlarni (savol, juftlik, so'z, tasdiq...) SI orqali tuzadi.
 *
 * "Tur" — GameType qiymatlaridan biri yoki alohida bepul o'yinlar: 'anagramma', 'yesno'.
 * Har bir element o'sha o'yinning odatiy validatsiyasidan o'tkaziladi — yaroqsizlari tashlab yuboriladi.
 */
class AiGameGenerator
{
    public const ANAGRAMMA = 'anagramma';

    public const YES_NO = 'yesno';

    public function __construct(protected AiClient $client) {}

    /**
     * @param  list<string>  $existingCategories  "Guruhlarga ajrating" o'yinidagi mavjud guruhlar
     * @return list<array<string, mixed>>
     *
     * @throws AiException
     */
    public function generate(string $kind, string $topic, int $count, array $existingCategories = []): array
    {
        $fields = $this->fields($kind);

        $system = implode("\n", [
            "Sen O'zbekistondagi tajribali o'qituvchi va ta'limiy o'yinlar muallifisan.",
            "Barcha matnni faqat o'zbek tilida, lotin alifbosida yoz (agar mavzu chet tili bo'lsa — o'sha tildagi so'zlar mumkin).",
            "Faktlar ilmiy jihatdan aniq bo'lsin. Agar sinf ko'rsatilgan bo'lsa — o'sha darajaga moslashtir.",
            'Elementlar bir-birini takrorlamasin.',
            'O\'yin: '.$this->label($kind).'. '.$this->instructions($kind, $existingCategories),
        ]);

        $prompt = implode("\n", [
            "Elementlar soni: {$count}",
            'Mavzu yoki ko\'rsatma:',
            '"""',
            $topic,
            '"""',
        ]);

        $properties = [];
        $required = [];
        foreach ($fields as $name => $field) {
            $properties[$name] = ['type' => $field['type'], 'description' => $field['description']];
            if ($field['required']) {
                $required[] = $name;
            }
        }

        $schema = [
            'type' => 'object',
            'properties' => [
                'items' => [
                    'type' => 'array',
                    'items' => ['type' => 'object', 'properties' => $properties, 'required' => $required],
                ],
            ],
            'required' => ['items'],
        ];

        $result = $this->client->generateJson($system, $prompt, $schema);

        $items = $this->normalize($kind, (array) ($result['items'] ?? []), $existingCategories);

        if ($items === []) {
            throw new AiException("SI yaroqli element qaytarmadi. Mavzuni aniqroq yozib, qayta urinib ko'ring.");
        }

        return array_slice($items, 0, $count);
    }

    public function label(string $kind): string
    {
        return match ($kind) {
            self::ANAGRAMMA => 'Anagramma (aralashtirilgan harflardan so\'z topish)',
            self::YES_NO => "Ha/Yo'q (tasdiq to'g'rimi yoki noto'g'ri)",
            default => GameType::from($kind)->label().' — '.GameType::from($kind)->description(),
        };
    }

    /**
     * Har bir tur uchun maydonlar: nomi => [schema turi, SI uchun tavsif, majburiymi].
     *
     * @return array<string, array{type: string, description: string, required: bool}>
     */
    protected function fields(string $kind): array
    {
        return match ($kind) {
            self::ANAGRAMMA => [
                'word' => ['type' => 'string', 'description' => "Bitta so'z, faqat harflar, 3-14 harf, bo'sh joy va tutuq belgisisiz", 'required' => true],
                'hint' => ['type' => 'string', 'description' => "So'z uchun qisqa maslahat (so'zning o'zini yozma)", 'required' => true],
            ],
            self::YES_NO => [
                'statement' => ['type' => 'string', 'description' => 'Bitta aniq tasdiq (gap), 5-300 belgi', 'required' => true],
                'answer' => ['type' => 'boolean', 'description' => "Tasdiq to'g'ri bo'lsa true, noto'g'ri bo'lsa false", 'required' => true],
                'explanation' => ['type' => 'string', 'description' => '1 gapli izoh: nima uchun shunday', 'required' => true],
            ],
            default => collect(GameType::from($kind)->fields())->mapWithKeys(fn (array $field) => [
                $field['name'] => [
                    'type' => 'string',
                    'description' => trim($field['label'].'. Ko\'pi bilan '.$field['max'].' belgi. '.($field['help'] ?? '')),
                    'required' => $field['required'] || in_array($field['name'], ['wrong2', 'wrong3', 'hint'], true),
                ],
            ])->all(),
        };
    }

    /**
     * @param  list<string>  $existingCategories
     */
    protected function instructions(string $kind, array $existingCategories): string
    {
        if ($kind === self::ANAGRAMMA || $kind === self::YES_NO) {
            return $kind === self::ANAGRAMMA
                ? "Mavzuga oid atamalar tanla; har bir so'z bitta so'zdan iborat bo'lsin."
                : "Tasdiqlarning taxminan yarmi to'g'ri, yarmi noto'g'ri bo'lsin. Noto'g'ri tasdiqlar ishonarli bo'lsin.";
        }

        return match (GameType::from($kind)) {
            GameType::Quiz, GameType::Balloon => "Har bir savolga bitta to'g'ri va 3 ta ishonarli noto'g'ri javob yoz. Javoblar qisqa bo'lsin.",
            GameType::Wheel => "Savollar qisqa, javobi bir-ikki so'zli bo'lsin (o'quvchi javobni o'zi yozadi).",
            GameType::Match => "Atama qisqa, ta'rif 160 belgidan oshmasin.",
            GameType::Memory => "Juftliklar juda qisqa bo'lsin (har biri 40 belgigacha): masalan so'z va tarjima, atama va belgi.",
            GameType::WordSearch, GameType::Hangman => "So'zlar faqat harflardan iborat bitta so'z, 3-14 harf, bo'sh joy, tire va tutuq belgisisiz (masalan: XLOROFILL).",
            GameType::FillBlank => "Har bir gapda tushib qolgan so'z o'rniga aynan ___ (uchta pastki chiziq) yoz, answer — o'sha so'z.",
            GameType::Sentence => "Har bir gap 3 tadan 15 tagacha so'zdan iborat to'liq gap bo'lsin.",
            GameType::Sort => 'Jami 2-4 ta guruh ishlat va har bir guruhga bir nechta element ber. Guruh nomini har safar bir xil yoz.'
                .($existingCategories !== [] ? ' Mavjud guruhlar: '.implode(', ', $existingCategories).' — imkon qadar shularni ishlat.' : ''),
        };
    }

    /**
     * @param  array<int, mixed>  $items
     * @param  list<string>  $existingCategories
     * @return list<array<string, mixed>>
     */
    protected function normalize(string $kind, array $items, array $existingCategories): array
    {
        $clean = [];
        $seen = [];
        $categories = array_map('mb_strtolower', $existingCategories);

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $data = $this->validItem($kind, $item);

            if ($data === null) {
                continue;
            }

            $fingerprint = mb_strtolower((string) reset($data));
            if (isset($seen[$fingerprint])) {
                continue;
            }

            // "Guruhlarga ajrating": ekranga 4 tadan ortiq guruh sig'maydi.
            if ($kind === GameType::Sort->value) {
                $category = mb_strtolower($data['category']);
                if (! in_array($category, $categories, true)) {
                    if (count($categories) >= 4) {
                        continue;
                    }
                    $categories[] = $category;
                }
            }

            $seen[$fingerprint] = true;
            $clean[] = $data;
        }

        return $clean;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>|null
     */
    protected function validItem(string $kind, array $item): ?array
    {
        $item = array_map(fn ($value) => is_string($value) ? trim($value) : $value, $item);

        if ($kind === self::ANAGRAMMA) {
            $validator = Validator::make($item, [
                'word' => ['required', 'string', 'min:3', 'max:30', 'regex:/^\p{L}+$/u'],
                'hint' => ['nullable', 'string', 'max:255'],
            ]);

            return $validator->fails() ? null : ['word' => mb_strtoupper($item['word']), 'hint' => $item['hint'] ?? null];
        }

        if ($kind === self::YES_NO) {
            $validator = Validator::make($item, [
                'statement' => ['required', 'string', 'min:5', 'max:500'],
                'answer' => ['required', 'boolean'],
                'explanation' => ['nullable', 'string', 'max:500'],
            ]);

            return $validator->fails() ? null : [
                'statement' => $item['statement'],
                'answer' => (bool) $item['answer'],
                'explanation' => $item['explanation'] ?? null,
            ];
        }

        $game = GameType::from($kind);

        if (Validator::make($item, $game->rules())->fails()) {
            return null;
        }

        return $game->normalize($item);
    }
}
