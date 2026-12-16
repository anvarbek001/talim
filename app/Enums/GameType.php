<?php

namespace App\Enums;

/**
 * "Qiziqarli darslar" bo'limidagi pullik (obuna orqali ochiladigan) o'yinlar.
 * Anagramma va Ha/Yo'q alohida, bepul o'yinlar — ular bu ro'yxatda yo'q.
 *
 * Har bir o'yin o'qituvchi to'ldiradigan maydonlar ro'yxatini (fields()) va
 * ularning validatsiya qoidalarini (rules()) beradi — shu sababli barcha o'yinlar
 * uchun bitta umumiy yaratish sahifasi va bitta controller ishlatiladi.
 */
enum GameType: string
{
    case Quiz = 'quiz';
    case Match = 'match';
    case Memory = 'memory';
    case WordSearch = 'wordsearch';
    case FillBlank = 'fillblank';
    case Sentence = 'sentence';
    case Sort = 'sort';
    case Hangman = 'hangman';
    case Balloon = 'balloon';
    case Wheel = 'wheel';

    public function label(): string
    {
        return match ($this) {
            self::Quiz => __('Viktorina'),
            self::Match => __('Juftlikni top'),
            self::Memory => __("Xotira o'yini"),
            self::WordSearch => __("So'z qidiruv"),
            self::FillBlank => __("Bo'sh joyni to'ldiring"),
            self::Sentence => __('Gap tuzish'),
            self::Sort => __('Guruhlarga ajrating'),
            self::Hangman => __("So'zni toping"),
            self::Balloon => __('Shar portlatish'),
            self::Wheel => __("Omad g'ildiragi"),
        };
    }

    public function tag(): string
    {
        return match ($this) {
            self::Quiz, self::Balloon => __('Savol-javob'),
            self::Match, self::Memory => __('Juftliklar'),
            self::WordSearch, self::Hangman => __("So'z o'yini"),
            self::FillBlank, self::Sentence => __('Gap bilan ishlash'),
            self::Sort => __('Tasniflash'),
            self::Wheel => __('Sinf o\'yini'),
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Quiz => __("Vaqtga qarshi savollar: to'rtta variantdan to'g'risini tanlang."),
            self::Match => __("Atamani uning ta'rifi bilan juftlang. Xato qancha kam bo'lsa, ball shuncha yuqori."),
            self::Memory => __('Kartalarni ochib, bir-biriga mos juftliklarni eslab qolib toping.'),
            self::WordSearch => __("Harflar to'ridan yashiringan so'zlarni toping — boshi va oxirini bosing."),
            self::FillBlank => __("Gapdagi tushib qolgan so'zni to'g'ri variant bilan to'ldiring."),
            self::Sentence => __("Aralashtirilgan so'zlardan to'g'ri gapni yig'ing."),
            self::Sort => __("Har bir so'z yoki tushunchani o'z guruhiga joylashtiring."),
            self::Hangman => __("Maslahat yordamida so'zni harfma-harf toping, jonlaringizni asrang."),
            self::Balloon => __("Uchib ketayotgan sharlar ichidan to'g'ri javobli sharni portlating."),
            self::Wheel => __("G'ildirakni aylantiring va tushgan savolga javob bering."),
        };
    }

    /** Bootstrap Icons nomi. */
    public function icon(): string
    {
        return match ($this) {
            self::Quiz => 'bi-patch-question-fill',
            self::Match => 'bi-link-45deg',
            self::Memory => 'bi-grid-3x3-gap-fill',
            self::WordSearch => 'bi-search',
            self::FillBlank => 'bi-input-cursor-text',
            self::Sentence => 'bi-text-paragraph',
            self::Sort => 'bi-diagram-3-fill',
            self::Hangman => 'bi-heart-fill',
            self::Balloon => 'bi-balloon-fill',
            self::Wheel => 'bi-bullseye',
        };
    }

    /** Karta muqovasi uchun ikki rangli gradient. */
    public function gradient(): string
    {
        return match ($this) {
            self::Quiz => 'linear-gradient(135deg, #6C5CE7, #A29BFE)',
            self::Match => 'linear-gradient(135deg, #0CA678, #63E6BE)',
            self::Memory => 'linear-gradient(135deg, #F76707, #FFC078)',
            self::WordSearch => 'linear-gradient(135deg, #1C7ED6, #74C0FC)',
            self::FillBlank => 'linear-gradient(135deg, #AE3EC9, #E599F7)',
            self::Sentence => 'linear-gradient(135deg, #2B8A3E, #8CE99A)',
            self::Sort => 'linear-gradient(135deg, #E8590C, #FFA94D)',
            self::Hangman => 'linear-gradient(135deg, #E03131, #FF8787)',
            self::Balloon => 'linear-gradient(135deg, #D6336C, #FAA2C1)',
            self::Wheel => 'linear-gradient(135deg, #F08C00, #FFD43B)',
        };
    }

    /** Bitta element nima deb ataladi (ro'yxat sarlavhasi va tugmalar uchun). */
    public function itemLabel(): string
    {
        return match ($this) {
            self::Quiz, self::Balloon, self::Wheel => 'Savol',
            self::Match, self::Memory => 'Juftlik',
            self::WordSearch, self::Hangman => "So'z",
            self::FillBlank, self::Sentence => 'Gap',
            self::Sort => 'Element',
        };
    }

    /** O'yinni boshlash uchun kerak bo'ladigan eng kam elementlar soni. */
    public function minItems(): int
    {
        return match ($this) {
            self::Match, self::Memory, self::WordSearch => 3,
            self::Sort => 4,
            self::Wheel => 2,
            default => 1,
        };
    }

    /**
     * O'qituvchi to'ldiradigan maydonlar.
     *
     * @return list<array{name: string, label: string, type: 'text'|'textarea', max: int, required: bool, placeholder: string, help?: string, upper?: bool}>
     */
    public function fields(): array
    {
        $question = ['name' => 'question', 'label' => 'Savol', 'type' => 'textarea', 'max' => 255, 'required' => true, 'placeholder' => "O'zbekiston poytaxti qaysi shahar?"];
        $options = [
            ['name' => 'correct', 'label' => "To'g'ri javob", 'type' => 'text', 'max' => 120, 'required' => true, 'placeholder' => 'Toshkent'],
            ['name' => 'wrong1', 'label' => "Noto'g'ri javob 1", 'type' => 'text', 'max' => 120, 'required' => true, 'placeholder' => 'Samarqand'],
            ['name' => 'wrong2', 'label' => "Noto'g'ri javob 2", 'type' => 'text', 'max' => 120, 'required' => false, 'placeholder' => 'Buxoro'],
            ['name' => 'wrong3', 'label' => "Noto'g'ri javob 3", 'type' => 'text', 'max' => 120, 'required' => false, 'placeholder' => 'Xiva'],
        ];
        $word = ['name' => 'word', 'label' => "So'z", 'type' => 'text', 'max' => 14, 'required' => true, 'placeholder' => 'ALGORITM', 'upper' => true, 'help' => "Faqat harflar, 3 dan 14 gacha. Bo'sh joy va tutuq belgisisiz."];
        $hint = ['name' => 'hint', 'label' => 'Maslahat', 'type' => 'textarea', 'max' => 255, 'required' => false, 'placeholder' => 'Masalani yechish uchun qadamlar ketma-ketligi'];

        return match ($this) {
            self::Quiz, self::Balloon => [$question, ...$options],
            self::Match => [
                ['name' => 'term', 'label' => 'Atama', 'type' => 'text', 'max' => 80, 'required' => true, 'placeholder' => 'Fotosintez'],
                ['name' => 'definition', 'label' => "Ta'rif", 'type' => 'textarea', 'max' => 160, 'required' => true, 'placeholder' => "O'simliklarning yorug'likda oziq hosil qilishi"],
            ],
            self::Memory => [
                ['name' => 'term', 'label' => '1-karta', 'type' => 'text', 'max' => 40, 'required' => true, 'placeholder' => 'Apple', 'help' => 'Qisqa yozing — kartaga sig\'ishi kerak.'],
                ['name' => 'pair', 'label' => '2-karta (juftlik)', 'type' => 'text', 'max' => 40, 'required' => true, 'placeholder' => 'Olma'],
            ],
            self::WordSearch => [$word, ['name' => 'hint', 'label' => 'Izoh', 'type' => 'text', 'max' => 120, 'required' => false, 'placeholder' => 'Ixtiyoriy']],
            self::Hangman => [$word, $hint],
            self::FillBlank => [
                ['name' => 'sentence', 'label' => 'Gap', 'type' => 'textarea', 'max' => 255, 'required' => true, 'placeholder' => 'Yer Quyosh atrofida ___ kunda aylanib chiqadi.', 'help' => "Tushib qoladigan so'z o'rniga ___ (uchta pastki chiziq) yozing."],
                ['name' => 'answer', 'label' => "To'g'ri so'z", 'type' => 'text', 'max' => 60, 'required' => true, 'placeholder' => '365'],
            ],
            self::Sentence => [
                ['name' => 'sentence', 'label' => 'Gap', 'type' => 'textarea', 'max' => 200, 'required' => true, 'placeholder' => 'Bilim olish hech qachon kech emas.', 'help' => "3 tadan 15 tagacha so'z. O'yinda so'zlar aralashtirib beriladi."],
                $hint,
            ],
            self::Sort => [
                ['name' => 'item', 'label' => "So'z yoki tushuncha", 'type' => 'text', 'max' => 60, 'required' => true, 'placeholder' => 'Bo\'ri'],
                ['name' => 'category', 'label' => 'Guruh', 'type' => 'text', 'max' => 40, 'required' => true, 'placeholder' => 'Yirtqich hayvonlar', 'help' => "2 tadan 4 tagacha turli guruh bo'lishi kerak. Guruh nomini bir xil yozing."],
            ],
            self::Wheel => [
                $question,
                ['name' => 'answer', 'label' => "To'g'ri javob", 'type' => 'text', 'max' => 120, 'required' => true, 'placeholder' => 'Toshkent', 'help' => "O'quvchi javobni yozadi — katta-kichik harf farqi hisobga olinmaydi."],
            ],
        };
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $rules[$field['name']] = [$field['required'] ? 'required' : 'nullable', 'string', 'max:'.$field['max']];
        }

        return match ($this) {
            self::WordSearch, self::Hangman => array_merge($rules, ['word' => ['required', 'string', 'min:3', 'max:14', 'regex:/^\p{L}+$/u']]),
            self::FillBlank => array_merge($rules, ['sentence' => ['required', 'string', 'max:255', 'regex:/_{3,}/']]),
            self::Sentence => array_merge($rules, ['sentence' => ['required', 'string', 'max:200', 'regex:/^\s*\S+(\s+\S+){2,14}\s*$/u']]),
            default => $rules,
        };
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute maydonini to\'ldiring.',
            'max' => ':attribute juda uzun (ko\'pi bilan :max belgi).',
            'word.min' => "So'z kamida 3 harfdan iborat bo'lsin.",
            'word.regex' => "So'zda faqat harflar bo'lishi kerak (bo'sh joy, raqam va belgilarsiz).",
            'sentence.regex' => $this === self::FillBlank
                ? "Gapda tushib qoladigan so'z o'rniga ___ (uchta pastki chiziq) bo'lishi kerak."
                : "Gap 3 tadan 15 tagacha so'zdan iborat bo'lishi kerak.",
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributeNames(): array
    {
        return collect($this->fields())->mapWithKeys(fn (array $field) => [$field['name'] => $field['label']])->all();
    }

    /**
     * Saqlashdan oldin qiymatlarni tozalaydi (bo'sh ixtiyoriy maydonlar olib
     * tashlanadi, so'zlar katta harfga o'tkaziladi).
     *
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    public function normalize(array $data): array
    {
        $clean = [];

        foreach ($this->fields() as $field) {
            $value = trim((string) ($data[$field['name']] ?? ''));

            if ($value === '') {
                continue;
            }

            $clean[$field['name']] = ($field['upper'] ?? false) ? mb_strtoupper($value) : $value;
        }

        return $clean;
    }

    /** O'qituvchi ro'yxatida ko'rsatiladigan qisqa ko'rinish (asosiy maydon). */
    public function primaryField(): string
    {
        return $this->fields()[0]['name'];
    }
}
