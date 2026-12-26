<?php

namespace App\Support\Labs;

/**
 * Matematika fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait MathematicsLabs
{
    /**
     * @return Lab
     */
    private static function functionGraph(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Funksiya'), [
                    'linear' => __('Chiziqli'), 'quadratic' => __('Kvadrat'), 'modulus' => __('Modul'),
                    'hyperbola' => __('Giperbola'), 'sine' => __('Sinus'),
                ], 'quadratic'),
                self::range('a', 'a', -5, 5, 0.5, 1),
                self::range('b', 'b', -8, 8, 0.5, -2),
                self::range('c', 'c', -8, 8, 0.5, -3, showIf: ['kind' => ['quadratic', 'modulus', 'hyperbola', 'sine']]),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'roots' => __('Nollari (Ox bilan kesishishi)'),
                'feature' => __('Muhim nuqta'),
                'point' => __('Grafikdagi nuqta'),
            ],
            'labels' => [
                'vertex' => __('Uchi'), 'none' => __("yo'q"), 'all' => __('barcha x'), 'slope' => __('Burchak koeffitsiyenti'),
                'asymptotes' => __('Asimptotalar'), 'period' => __('Davri'), 'constant' => __("O'zgarmas funksiya"),
            ],
            'theory' => __("Koeffitsiyentlar grafikning shakli va joyini belgilaydi: a grafikni cho'zadi yoki ag'daradi, qolganlari uni suradi. Grafik ustida sichqoncha yoki barmoqni yurgizsangiz, nuqta koordinatasi ko'rinadi."),
            'formula' => null,
            'tasks' => [
                __("Kvadrat funksiyada a ishorasini o'zgartiring: tarmoqlar qayoqqa qaraydi?"),
                __("Parabola Ox o'qiga faqat tegib turadigan koeffitsiyentlarni toping."),
                __('Sinusda b ni oshiring: to\'lqinlar zichlashadimi yoki siyraklashadimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function solids(): array
    {
        return [
            'controls' => [
                self::choice('shape', __('Jism'), [
                    'cube' => __('Kub'), 'box' => __('Parallelepiped'), 'cylinder' => __('Silindr'),
                    'cone' => __('Konus'), 'sphere' => __('Shar'), 'pyramid' => __('Piramida'),
                ], 'cylinder'),
                self::range('a', __('Asos tomoni a'), 1, 6, 0.5, 3, 'cm', ['shape' => ['cube', 'box', 'pyramid']]),
                self::range('b', __('Asos tomoni b'), 1, 6, 0.5, 4, 'cm', ['shape' => ['box']]),
                self::range('r', __('Radius r'), 0.5, 3, 0.25, 2, 'cm', ['shape' => ['cylinder', 'cone', 'sphere']]),
                self::range('h', __('Balandlik h'), 1, 6, 0.5, 4, 'cm', ['shape' => ['box', 'cylinder', 'cone', 'pyramid']]),
                self::toggle('transparent', __("Shaffof ko'rinish"), true),
            ],
            'readouts' => [
                'volumeFormula' => __('Hajm formulasi'),
                'volume' => __('Hajmi'),
                'areaFormula' => __("To'la sirt formulasi"),
                'area' => __("To'la sirti"),
            ],
            'labels' => [],
            'theory' => __("Hajm jism egallagan joyni, to'la sirt esa uni qoplash uchun kerak bo'lgan yuzani bildiradi. l — konus yasovchisi yoki piramida yon yog'ining balandligi (apofema). Piramida asosi kvadrat. Jismni aylantirib, har tomondan ko'ring."),
            'formula' => null,
            'tasks' => [
                __('Bir xil r va h da konus hajmi silindrnikidan necha marta kichik?'),
                __('Kub tomonini 2 marta oshiring: hajmi necha marta ortadi?'),
                __("Shar radiusi 3 bo'lganda hajm va sirt sonlari nega teng chiqadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function unitCircle(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Burchak α'), 0, 360, 1, 30, '°'),
                self::toggle('spin', __('Aylantirish'), true),
                self::toggle('tangent', __("Tangensni ko'rsatish"), false),
            ],
            'readouts' => ['radians' => __('Radianda'), 'sin' => 'sin α', 'cos' => 'cos α', 'tan' => 'tg α', 'quarter' => __('Chorak')],
            'labels' => ['undefined' => __('aniqlanmagan'), 'axis' => __("o'qda")],
            'theory' => __("Radiusi 1 bo'lgan aylanadagi nuqtaning x koordinatasi — burchak kosinusi, y koordinatasi — sinusi. Nuqta aylanganda uning balandligi sinus to'lqinini chizadi. Nuqtani o'zingiz ham surishingiz mumkin."),
            'formula' => 'sin²α + cos²α = 1',
            'tasks' => [
                __("Qaysi choraklarda sinus manfiy bo'ladi?"),
                __('Sinus va kosinus qaysi burchaklarda teng?'),
                __('90° da tangens nega aniqlanmagan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pythagoras(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['squares' => __('Tomonlardagi kvadratlar'), 'proof' => __('Isbot')], 'squares'),
                self::range('a', __('Katet a'), 1, 12, 0.5, 3, 'cm'),
                self::range('b', __('Katet b'), 1, 12, 0.5, 4, 'cm'),
                self::range('move', __('Uchburchaklarni surish'), 0, 100, 1, 0, '%', ['view' => ['proof']]),
            ],
            'readouts' => ['a2' => 'a²', 'b2' => 'b²', 'c2' => 'c² = a² + b²', 'c' => __('Gipotenuza c'), 'area' => __('Uchburchak yuzi')],
            'labels' => [],
            'theory' => __("To'g'ri burchakli uchburchakda gipotenuza kvadrati katetlar kvadratlari yig'indisiga teng. Isbot: tomoni a + b bo'lgan kvadrat ichida to'rtta bir xil uchburchakni surganda bo'sh qolgan yuza o'zgarmaydi. Boshida u c², oxirida a² + b²."),
            'formula' => 'a² + b² = c²',
            'tasks' => [
                __('Gipotenuzasi butun son chiqadigan yana ikkita uchburchak toping.'),
                __("Isbot ko'rinishida uchburchaklarni suring: bo'sh yuza qanday shaklga o'tadi?"),
                __('5 m narvon devordan 3 m narida turibdi. U qancha balandlikka yetadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function vectors(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Amal'), ['sum' => 'a + b', 'difference' => 'a − b'], 'sum'),
                self::range('ax', 'a (x)', -6, 6, 0.5, 4), self::range('ay', 'a (y)', -6, 6, 0.5, 1),
                self::range('bx', 'b (x)', -6, 6, 0.5, 1), self::range('by', 'b (y)', -6, 6, 0.5, 3),
                self::toggle('parallelogram', __('Yordamchi chiziqlar'), true),
            ],
            'readouts' => ['result' => __('Natija'), 'length' => __('Natija uzunligi'), 'lengths' => '|a|, |b|', 'dot' => __("Skalyar ko'paytma a · b"), 'angle' => __('Vektorlar orasidagi burchak')],
            'labels' => ['undefined' => __('aniqlanmagan')],
            'theory' => __("Vektorlarni qo'shish uchun mos koordinatalari qo'shiladi: chizmada bu parallelogramm diagonali yoki uchburchak qoidasi bilan ko'rinadi. a − b vektor b ning uchidan a ning uchiga yo'nalgan. Skalyar ko'paytma nol bo'lsa, vektorlar perpendikulyar. Vektor uchini barmoq yoki sichqoncha bilan surish mumkin."),
            'formula' => 'a · b = |a| · |b| · cos φ',
            'tasks' => [
                __("Shunday b tanlangki, a + b nol vektor bo'lsin."),
                __("a ga perpendikulyar vektor toping: skalyar ko'paytma nechaga teng?"),
                __("Qayiq Amudaryoni kesib o'tyapti. Oqim uning yo'lini qanday o'zgartiradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function derivative(): array
    {
        return [
            'controls' => [
                self::choice('function', __('Funksiya'), ['square' => 'x²', 'cubic' => 'x³ − 3x', 'sine' => 'sin x', 'root' => '√x'], 'square'),
                self::range('x', 'x₀', -3, 3, 0.1, 1),
                self::range('h', __('Orttirma Δx'), 0, 2, 0.05, 1.5),
                self::toggle('curve', __("Hosila grafigini ko'rsatish"), false),
            ],
            'readouts' => ['value' => 'f(x₀)', 'secant' => __('Kesuvchi qiyaligi Δy / Δx'), 'derivative' => __('Hosila f′(x₀)'), 'rule' => 'f′(x)', 'behaviour' => __('Funksiya bu yerda')],
            'labels' => ['up' => __("o'sadi"), 'down' => __('kamayadi'), 'still' => __("ekstremum bo'lishi mumkin"), 'undefined' => __('mavjud emas'), 'tangent' => __('urinma'), 'secantLine' => __('kesuvchi')],
            'theory' => __("Hosila funksiyaning shu nuqtadagi o'zgarish tezligini bildiradi va urinmaning burchak koeffitsiyentiga teng. Δx ni nolga yaqinlashtirsangiz, kesuvchi urinmaga aylanadi. Hosila musbat bo'lsa funksiya o'sadi, manfiy bo'lsa kamayadi."),
            'formula' => 'f′(x₀) = lim Δy / Δx,  Δx → 0',
            'tasks' => [
                __('Δx ni nolgacha kamaytiring: kesuvchi qiyaligi qaysi songa yaqinlashadi?'),
                __('x³ − 3x funksiyaning hosilasi qayerda nolga teng?'),
                __("Mashina spidometri qaysi kattalikning hosilasini ko'rsatadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function probability(): array
    {
        return [
            'controls' => [
                self::choice('experiment', __('Tajriba'), ['coin' => __('Tanga'), 'die' => __('Bitta kubik'), 'dice' => __("Ikki kubik yig'indisi")], 'die'),
                self::button('one', __('1 marta tashlash')),
                self::button('hundred', __('100 marta tashlash')),
                self::toggle('auto', __("To'xtovsiz tashlash"), false),
                self::button('clear', __('Tozalash')),
            ],
            'readouts' => ['trials' => __('Tajribalar soni'), 'event' => __('Kuzatilayotgan hodisa'), 'frequency' => __('Nisbiy chastota'), 'theory' => __('Nazariy ehtimollik')],
            'labels' => ['heads' => __('gerb'), 'tails' => __('raqam'), 'six' => __('6 ochko tushishi'), 'seven' => __("yig'indi 7"), 'expected' => __('nazariy qiymat')],
            'theory' => __("Ehtimollik qulay natijalar sonining barcha teng imkoniyatli natijalar soniga nisbatiga teng. Oz tajribada chastota tasodifan farq qiladi, tajribalar ko'paygan sari nazariy ehtimollikka yaqinlashadi: bu katta sonlar qonuni."),
            'formula' => 'P(A) = m / n',
            'tasks' => [
                __('10 va 1000 ta tajribadan keyin ustunlarni solishtiring.'),
                __("Ikki kubikda nega 7 eng ko'p, 2 va 12 eng kam tushadi?"),
                __('Ketma-ket 5 marta gerb tushdi. Oltinchi marta gerb ehtimoli qancha?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function triangles(): array
    {
        $sides = ['view' => ['inequality']];

        return [
            'controls' => [
                self::choice('view', __('Mavzu'), ['angles' => __("Burchaklar yig'indisi"), 'inequality' => __('Uchburchak tengsizligi')], 'angles'),
                self::toggle('parallel', __("Isbot chizig'i"), true) + ['showIf' => ['view' => ['angles']]],
                self::range('a', __('Tomon a'), 1, 10, 0.5, 5, 'cm', $sides),
                self::range('b', __('Tomon b'), 1, 10, 0.5, 6, 'cm', $sides),
                self::range('c', __('Tomon c'), 1, 10, 0.5, 8, 'cm', $sides),
            ],
            'readouts' => ['angles' => '∠A, ∠B, ∠C', 'sum' => __("Burchaklar yig'indisi"), 'byAngles' => __("Burchagiga ko'ra"), 'bySides' => __("Tomoniga ko'ra")],
            'labels' => [
                'acute' => __("o'tkir burchakli"), 'right' => __("to'g'ri burchakli"), 'obtuse' => __("o'tmas burchakli"),
                'equilateral' => __('teng tomonli'), 'isosceles' => __('teng yonli'), 'scalene' => __('turli tomonli'),
                'impossible' => __("bunday uchburchak yo'q"), 'hint' => __('Uchlarini suring'),
            ],
            'theory' => __("Har qanday uchburchakda burchaklar yig'indisi 180°. Isboti: C uchidan AB ga parallel chiziq o'tkazilsa, ichki almashinuvchi burchaklar teng bo'ladi va uchta burchak yoyiq burchak hosil qiladi. Uchburchak yasash uchun har bir tomon qolgan ikkitasi yig'indisidan kichik bo'lishi shart."),
            'formula' => '∠A + ∠B + ∠C = 180°',
            'tasks' => [
                __("Ikkita o'tmas burchakli uchburchak chizib bo'ladimi?"),
                __("Tomonlari 3, 4 va 8 cm bo'lgan uchburchak nega yasalmaydi?"),
                __('Uchlarini surib, teng yonli uchburchak hosil qiling.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function integral(): array
    {
        return [
            'controls' => [
                self::choice('function', __('Funksiya'), ['square' => 'x²', 'linear' => 'x + 1', 'sine' => 'sin x', 'root' => '√x'], 'square'),
                self::range('from', __('Quyi chegara a'), 0, 6, 0.1, 0),
                self::range('to', __('Yuqori chegara b'), 0, 6, 0.1, 3),
                self::range('parts', __("To'rtburchaklar soni n"), 1, 100, 1, 6),
            ],
            'readouts' => ['sum' => __("To'rtburchaklar yuzi"), 'exact' => __('Aniq integral'), 'error' => __('Farqi'), 'antiderivative' => __("Boshlang'ich funksiya F(x)")],
            'labels' => [],
            'theory' => __("Egri chiziq ostidagi yuzani ingichka to'rtburchaklarga bo'lib hisoblash mumkin. Ular qancha ko'p bo'lsa, yig'indi haqiqiy yuzaga shuncha yaqinlashadi: aniq integral shu limitdir. Nyuton–Leybnis formulasi uni boshlang'ich funksiya orqali darhol topadi. Ox ostidagi yuza manfiy olinadi."),
            'formula' => '∫ f(x) dx = F(b) − F(a)',
            'tasks' => [
                __("n ni 1 dan 100 gacha oshiring: farq qanday o'zgaradi?"),
                __('sin x uchun 0 dan 3.1 gacha oling: yuza qaysi songa yaqin?'),
                __('Tezlik grafigi ostidagi yuza nimani bildiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function shortMultiplication(): array
    {
        return [
            'controls' => [
                self::choice('formula', __('Formula'), ['sum' => '(a + b)²', 'difference' => '(a − b)²', 'squares' => 'a² − b²'], 'sum'),
                self::range('a', __('a tomon'), 2, 8, 0.5, 5),
                self::range('b', __('b tomon'), 1, 6, 0.5, 2),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['formula' => __('Formula'), 'parts' => __("Bo'laklar"), 'result' => __('Yuza'), 'sides' => __('Tomonlar')],
            'labels' => [
                'sum' => __("katta kvadrat = 4 bo'lak"),
                'difference' => __('a² − ikki tasma + b²'),
                'squares' => __("bo'lak burilib to'g'ri to'rtburchak bo'ladi"),
            ],
            'theory' => __("Tomoni a + b bo'lgan kvadrat ikki kvadrat va ikkita bir xil to'g'ri to'rtburchakdan iborat, shuning uchun 2ab hadi paydo bo'ladi. (a − b)² da ikkala ab tasma ayirilganda b² ikki marta ketadi va bir marta qaytarib qo'shiladi. Bu ikkisida b doim a dan kichik olinadi."),
            'formula' => null,
            'tasks' => [
                __("51² ni formula bilan og'zaki hisoblang."),
                __('98 · 102 ni a² − b² orqali toping.'),
                __("a = b bo'lsa, (a + b)² nechta a² ga teng?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function angles(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['adjacent' => __("Qo'shni"), 'vertical' => __('Vertikal'), 'parallel' => __('Parallel chiziqlar')], 'parallel'),
                self::range('angle', __('Burchak'), 20, 160, 1, 60, '°'),
            ],
            'readouts' => [
                'first' => __('Sariq burchak'),
                'second' => __("Ko'k burchak"),
                'rule' => __('Qoida'),
                'kind' => __('Sariq burchak turi'),
            ],
            'labels' => [
                'adjacent' => __("yig'indisi 180°"),
                'vertical' => __('qarama-qarshilari teng'),
                'parallel' => __('mos va almashinuvchilar teng'),
                'acute' => __("o'tkir"),
                'obtuse' => __("o'tmas"),
                'right' => __("to'g'ri burchak"),
            ],
            'theory' => __("Qo'shni burchaklar yig'indisi 180°, vertikal burchaklar teng. Ikki parallel to'g'ri chiziqni uchinchisi kesganda mos va ichki almashinuvchi burchaklar teng, ichki bir tomonli burchaklar yig'indisi 180° bo'ladi. Chiziqni sahnada surib ko'ring."),
            'formula' => 'α + β = 180°',
            'tasks' => [
                __("Burchaklardan biri 90° bo'lsa, qolganlari qancha?"),
                __("Qo'shni burchaklardan biri ikkinchisidan 2 marta katta. Ularni toping."),
                __('Parallel ekanini burchak yordamida qanday isbotlaysiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function linearEquation(): array
    {
        return [
            'controls' => [
                self::button('next', __('Keyingi qadam')),
                self::range('a', __('Chapdagi x lar soni'), 0, 6, 1, 3),
                self::range('b', __('Chapdagi son'), 0, 12, 1, 2),
                self::range('c', __("O'ngdagi x lar soni"), 0, 6, 1, 1),
                self::range('d', __("O'ngdagi son"), 0, 12, 1, 8),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['equation' => __('Tenglama'), 'root' => __('Ildiz'), 'check' => __('Tekshiruv'), 'step' => __('Qadam')],
            'labels' => ['any' => __('x istalgan son'), 'none' => __("ildiz yo'q"), 'next' => __('«Keyingi qadam» tugmasini bosing')],
            'theory' => __("Tenglamaning ikki tomoniga bir xil sonni qo'shish, ayirish yoki ikkalasini noldan farqli bir xil songa bo'lish mumkin, tenglik saqlanadi. x lar va sonlar ikki tomonga ajratiladi, keyin x oldidagi songa bo'linadi. Ildiz manfiy chiqsa ham hisoblash usuli xuddi shu."),
            'formula' => 'ax + b = cx + d',
            'tasks' => [
                __('3x + 2 = x + 8 tenglamani qadamma-qadam yeching.'),
                __("Qachon tenglamaning ildizi bo'lmaydi?"),
                __('Ildizi 4 ga teng tenglama tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function powers(): array
    {
        return [
            'controls' => [
                self::choice('rule', __('Xossa'), ['multiply' => __("Ko'paytirish"), 'divide' => __("Bo'lish"), 'power' => __('Darajaning darajasi')], 'multiply'),
                self::range('base', __('Asos a'), 2, 5, 1, 2),
                self::range('m', __("m ko'rsatkich"), 1, 5, 1, 3),
                self::range('n', __("n ko'rsatkich"), 1, 5, 1, 2),
            ],
            'readouts' => ['rule' => __('Qoida'), 'example' => __('Misol'), 'value' => __('Qiymati'), 'note' => __('Tushuntirish')],
            'labels' => [
                'factors' => __("Ko'paytuvchilar"),
                'zero' => 'a⁰ = 1',
                'negative' => 'a⁻ⁿ = 1/aⁿ',
                'positive' => __("ko'rsatkich — ko'paytuvchilar soni"),
            ],
            'theory' => __("Daraja bir xil ko'paytuvchilar ko'paytmasini qisqa yozadi. Ko'paytirishda ko'paytuvchilar soni qo'shiladi, bo'lishda qisqaradi. Shundan a⁰ = 1 va manfiy ko'rsatkich ma'nosi kelib chiqadi. Ustunlar daraja qanchalik tez o'sishini ko'rsatadi."),
            'formula' => null,
            'tasks' => [
                __("m = n bo'lganda bo'linma nechaga teng?"),
                __('2¹⁰ taxminan qaysi yaxlit songa yaqin?'),
                __("Shaxmat taxtasidagi bug'doy masalasini eslang: oxirgi katakda nechta don?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function congruence(): array
    {
        return [
            'controls' => [
                self::choice('sign', __('Alomat'), [
                    'sas' => __('1: ikki tomon va orasidagi burchak'),
                    'asa' => __('2: tomon va ikki burchak'),
                    'sss' => __('3: uch tomon'),
                ], 'sas'),
                self::range('a', __('a tomon'), 2, 10, 0.5, 6, '', ['sign' => ['sss']]),
                self::range('b', __('b tomon'), 2, 10, 0.5, 5, '', ['sign' => ['sas', 'sss']]),
                self::range('c', __('c tomon'), 2, 10, 0.5, 7),
                self::range('A', __('A burchak'), 20, 140, 1, 55, '°', ['sign' => ['sas', 'asa']]),
                self::range('B', __('B burchak'), 20, 140, 1, 50, '°', ['sign' => ['asa']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['sign' => __('Berilgan'), 'sides' => __('Tomonlar'), 'angles' => __('Burchaklar'), 'area' => __('Yuza')],
            'labels' => [
                'sas' => __('2 tomon, 1 burchak'),
                'asa' => __('1 tomon, 2 burchak'),
                'sss' => __('3 tomon'),
                'impossible' => __("Bunday uchburchak yo'q"),
                'match' => __("To'liq ustma-ust tushdi: teng"),
                'moving' => __("ustma-ust qo'yilmoqda"),
            ],
            'theory' => __("Tenglikni bilish uchun oltita elementni tekshirish shart emas, uchtasi yetadi, lekin ulardan kamida bittasi tomon bo'lishi kerak. Uchta burchak teng bo'lsa, uchburchaklar faqat o'xshash bo'ladi. Uch tomonda har biri qolgan ikkitasi yig'indisidan kichik bo'lishi shart."),
            'formula' => null,
            'tasks' => [
                __('Uch tomonni 2, 3 va 6 qiling: nega uchburchak chiqmaydi?'),
                __('Teng yonli uchburchakni qaysi qiymatlar beradi?'),
                __("Nega «ikki tomon va orasida bo'lmagan burchak» alomat emas?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function constructions(): array
    {
        return [
            'controls' => [
                self::choice('task', __('Nimani yasaymiz'), [
                    'middle' => __("Kesmaning o'rtasi"),
                    'bisector' => __('Bissektrisa'),
                    'perpendicular' => __('Perpendikulyar'),
                    'triangle' => __('Uch tomondan uchburchak'),
                ], 'middle'),
                self::range('a', __('a tomon'), 2, 10, 0.5, 6, '', ['task' => ['triangle']]),
                self::range('b', __('b tomon'), 2, 10, 0.5, 5, '', ['task' => ['triangle']]),
                self::range('c', __('c tomon'), 2, 10, 0.5, 7, '', ['task' => ['triangle']]),
                self::range('speed', __('Tezlik'), 0.4, 2, 0.2, 1),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['task' => __('Masala'), 'step' => __('Qadam')],
            'labels' => [
                'names' => [
                    'middle' => __("Kesmaning o'rtasi"),
                    'bisector' => __('Bissektrisa'),
                    'perpendicular' => __('Perpendikulyar'),
                    'triangle' => __('Uch tomondan uchburchak'),
                ],
                'steps' => [
                    'middle' => [
                        __('A nuqtadan kesma yarmidan katta radiusda yoy chizamiz.'),
                        __('Xuddi shu radiusda B nuqtadan yoy chizamiz.'),
                        __("Yoylar kesishgan nuqtalarni tutashtiramiz: bu o'rta perpendikulyar, u kesmani M da teng ikkiga bo'ladi."),
                    ],
                    'bisector' => [
                        __('Burchak uchidan yoy chizib, tomonlarda ikki nuqta belgilaymiz.'),
                        __('Shu nuqtalardan bir xil radiusli ikki yoy chizamiz.'),
                        __('Yoylar kesishgan nuqtani uch bilan tutashtiramiz: bu bissektrisa.'),
                    ],
                    'triangle' => [
                        __("Chizg'ich bilan c tomonni chizamiz."),
                        __('A dan b radiusli, B dan a radiusli yoy chizamiz.'),
                        __('Kesishgan C nuqtani A va B bilan tutashtiramiz.'),
                    ],
                    'perpendicular' => [
                        __("M nuqtadan to'g'ri chiziqni ikki joyda kesadigan yoy chizamiz."),
                        __('Kesishgan nuqtalardan bir xil radiusli ikki yoy chizamiz.'),
                        __('Yoylar kesishgan nuqtani M bilan tutashtiramiz: bu perpendikulyar.'),
                    ],
                ],
                'impossible' => __("Yoylar kesishmaydi: bunday uchburchak yo'q"),
            ],
            'theory' => __("Yasashda uzunlik o'lchanmaydi: sirkul teng masofalarni ko'chiradi, chizg'ich faqat to'g'ri chiziq chizadi. To'g'riligi uchburchaklar tengligining uchinchi alomati bilan isbotlanadi."),
            'formula' => null,
            'tasks' => [
                __("Yasashni daftarda takrorlang va chizg'ich bilan tekshiring."),
                __('60° li burchakni sirkul bilan qanday yasaysiz?'),
                __("Kesmani 4 ta teng bo'lakka qanday bo'lasiz?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function quadraticEquation(): array
    {
        return [
            'controls' => [
                self::range('a', __('a koeffitsiyent'), -3, 3, 1, 1),
                self::range('b', __('b koeffitsiyent'), -8, 8, 1, -2),
                self::range('c', __('c koeffitsiyent'), -8, 8, 1, -3),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'discriminant' => __('Diskriminant'),
                'roots' => __('Ildizlar'),
                'vieta' => __('Viyet teoremasi'),
            ],
            'labels' => ['none' => __("haqiqiy ildiz yo'q")],
            'theory' => __("Ildizlar — parabolaning x o'qi bilan kesishgan nuqtalari. D > 0 bo'lsa ikkita, D = 0 bo'lsa bitta (ikki karrali) ildiz bor, D < 0 bo'lsa haqiqiy ildiz yo'q. Punktir — parabola simmetriya o'qi. a = 0 da tenglama kvadrat bo'lmaydi, shuning uchun u holda a = 1 olinadi."),
            'formula' => 'D = b² − 4ac;  x = (−b ± √D) / 2a',
            'tasks' => [
                __('x² − 5x + 6 = 0 ildizlarini Viyet bilan toping va tekshiring.'),
                __("c ni o'zgartirib, D = 0 bo'ladigan holatni toping."),
                __("Ildizlari 2 va −4 bo'lgan tenglamani tuzing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function equationSystem(): array
    {
        return [
            'controls' => [
                self::range('a1', __('1-tenglama: x oldida'), -5, 5, 1, 1),
                self::range('b1', __('1-tenglama: y oldida'), -5, 5, 1, 1),
                self::range('c1', __("1-tenglama: o'ng tomon"), -10, 10, 1, 5),
                self::range('a2', __('2-tenglama: x oldida'), -5, 5, 1, 2),
                self::range('b2', __('2-tenglama: y oldida'), -5, 5, 1, -1),
                self::range('c2', __("2-tenglama: o'ng tomon"), -10, 10, 1, 1),
            ],
            'readouts' => [
                'first' => __('Birinchi tenglama'),
                'second' => __('Ikkinchi tenglama'),
                'solution' => __('Yechim'),
                'lines' => __("To'g'ri chiziqlar"),
            ],
            'labels' => [
                'many' => __("cheksiz ko'p"),
                'none' => __("yechim yo'q"),
                'cross' => __('kesishadi'),
                'same' => __('ustma-ust'),
                'parallel' => __('parallel'),
            ],
            'theory' => __("Har bir tenglamaning yechimlari to'g'ri chiziq hosil qiladi. Ikkalasini ham qanoatlantiradigan juftlik — kesishgan nuqta. Koeffitsiyentlar proporsional bo'lsa, chiziqlar parallel yoki ustma-ust bo'ladi. O'rniga qo'yish va qo'shish usullari shu nuqtani hisoblab topadi."),
            'formula' => 'a₁x + b₁y = c₁;  a₂x + b₂y = c₂',
            'tasks' => [
                __("Yechimi yo'q sistema tuzing."),
                __("x + y = 5 va 2x − y = 1 ni qo'shish usuli bilan yeching."),
                __('3 ta daftar va 1 ta ruchka narxiga doir masala tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function inequalities(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Masala turi'), ['quadratic' => __('Kvadrat tengsizlik'), 'system' => __('Tengsizliklar sistemasi')], 'quadratic'),
                self::range('p', __('Birinchi son'), -7, 7, 1, -2),
                self::range('q', __('Ikkinchi son'), -7, 7, 1, 3),
                self::choice('sign', __('Belgi'), ['more' => '> 0', 'less' => '< 0', 'atleast' => '≥ 0', 'atmost' => '≤ 0'], 'more'),
                self::toggle('down', __('Oldida minus (tarmoqlar pastga)'), false),
            ],
            'readouts' => ['inequality' => __('Tengsizlik'), 'answer' => __('Javob'), 'dots' => __('Chetki nuqtalar')],
            'labels' => ['open' => __("kirmaydi (qat'iy)"), 'closed' => __("kiradi (noqat'iy)")],
            'theory' => __("Kvadrat tengsizlikni yechish uchun ildizlar son o'qiga qo'yiladi, ular o'qni oraliqlarga bo'ladi va har oraliqda ishora o'zgarmaydi. Sistemada ikkala shart ham bajariladigan umumiy qism olinadi. Javob yashil rangda."),
            'formula' => null,
            'tasks' => [
                __('(x + 2)(x − 3) < 0 ni yeching.'),
                __("Sonlar teng bo'lsa, javob qanday o'zgaradi?"),
                __("Sistemada qachon yechim bo'lmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function quadrilaterals(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Shakl'), [
                    'parallelogram' => __('Parallelogramm'),
                    'rhombus' => __('Romb'),
                    'rectangle' => __("To'g'ri to'rtburchak"),
                    'square' => __('Kvadrat shakl'),
                    'trapezoid' => __('Trapetsiya'),
                ], 'parallelogram'),
                self::range('a', __('a tomon (katta asos)'), 2, 8, 0.5, 6),
                self::range('b', __('b tomon (kichik asos)'), 1, 7, 0.5, 4, '', ['kind' => ['parallelogram', 'rectangle', 'trapezoid']]),
                self::range('angle', __('Burchak'), 30, 150, 1, 65, '°', ['kind' => ['parallelogram', 'rhombus', 'trapezoid']]),
                self::toggle('diagonals', __('Diagonallar'), true),
            ],
            'readouts' => [
                'perimeter' => __('Perimetr'),
                'area' => __('Yuza'),
                'diagonals' => __('Diagonallar'),
                'property' => __('Asosiy xossa'),
            ],
            'labels' => [
                'properties' => [
                    'parallelogram' => __("diagonallar kesishib teng ikkiga bo'linadi"),
                    'rhombus' => __('diagonallar perpendikulyar'),
                    'rectangle' => __('diagonallar teng'),
                    'square' => __('diagonallar teng va perpendikulyar'),
                    'trapezoid' => __('asoslari parallel'),
                ],
            ],
            'theory' => __("Har qanday to'rtburchak burchaklari yig'indisi 360°. Kvadrat bir vaqtda romb ham, to'g'ri to'rtburchak ham, ularning hammasi esa parallelogramm. Trapetsiyada faqat bir juft tomon parallel. Bu yerda teng yonli trapetsiya ko'rsatilgan, burchak uning balandligini o'zgartiradi."),
            'formula' => null,
            'tasks' => [
                __("Rombda burchakni 90° qiling: qaysi shakl hosil bo'ldi?"),
                __('Qaysi shakllarning diagonallari teng?'),
                __('Parallelogrammning qarama-qarshi burchaklari qanday?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function areas(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Shakl'), ['parallelogram' => __('Parallelogramm'), 'triangle' => __('Uchburchak'), 'trapezoid' => __('Trapetsiya')], 'parallelogram'),
                self::range('a', __('a asos'), 3, 8, 0.5, 6, 'cm'),
                self::range('b', __('b asos'), 1, 6, 0.5, 3, 'cm', ['kind' => ['trapezoid']]),
                self::range('h', __('Balandlik'), 2, 6, 0.5, 4, 'cm'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['formula' => __('Formula'), 'area' => __('Yuza'), 'idea' => __("G'oya")],
            'labels' => [
                'parallelogram' => __("kesilgan bo'lak ko'chirilib, to'g'ri to'rtburchak hosil bo'ladi"),
                'triangle' => __('ikkita uchburchak — bitta parallelogramm'),
                'trapezoid' => __("ikkita trapetsiya — asosi a + b bo'lgan parallelogramm"),
                'same' => __("ko'k va sariq qismlar"),
            ],
            'theory' => __("Shaklni kesib, bo'laklarini ko'chirganda yuza o'zgarmaydi. Shu usulda parallelogramm to'g'ri to'rtburchakka, ikki teng uchburchak yoki trapetsiya esa parallelogrammga keltiriladi. Balandlik — asosga tushirilgan perpendikulyar, yon tomon emas."),
            'formula' => null,
            'tasks' => [
                __('Asosi va balandligi teng uchburchaklar yuzasi nega teng?'),
                __("b = a bo'lsa, trapetsiya formulasi nimaga aylanadi?"),
                __('Sinfingiz polining yuzasini toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function similarity(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['thales' => __('Fales teoremasi'), 'shadow' => __("Soya bo'yicha o'lchash")], 'thales'),
                self::range('part', __("D nuqta o'rni (AD : AB)"), 0.1, 0.9, 0.05, 0.5, '', ['mode' => ['thales']]),
                self::range('stick', __('Tayoq balandligi'), 0.5, 2, 0.1, 1, 'm', ['mode' => ['shadow']]),
                self::range('small', __('Tayoq soyasi'), 0.5, 3, 0.1, 1.5, 'm', ['mode' => ['shadow']]),
                self::range('shadow', __('Daraxt soyasi'), 3, 15, 0.5, 9, 'm', ['mode' => ['shadow']]),
            ],
            'readouts' => [
                'ratio' => __('Nisbat'),
                'first' => __('Proporsiya'),
                'second' => __('Topildi'),
                'conclusion' => __('Xulosa'),
            ],
            'labels' => [
                'midline' => __("DE — o'rta chiziq, BC ning yarmi"),
                'thales' => __("parallel chiziq tomonlarni proporsional bo'ladi"),
                'shadow' => __("ikki uchburchak o'xshash"),
            ],
            'theory' => __("Uchburchak tomoniga parallel chiziq qolgan ikki tomonni proporsional kesmalarga bo'ladi va kichik o'xshash uchburchak hosil qiladi. Quyosh nurlari parallel bo'lgani uchun tayoq va daraxt soyalari bilan o'xshash uchburchaklar yasaydi. Rivoyatga ko'ra, Fales piramidani shu usulda o'lchagan."),
            'formula' => 'AD / DB = AE / EC',
            'tasks' => [
                __("D ni o'rtaga qo'ying: DE va BC qanday bog'langan?"),
                __("Maktab binosi balandligini soyasidan o'lchang."),
                __("O'xshashlik koeffitsiyenti 3 bo'lsa, yuzalar nisbati qancha?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function squareRoot(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['square' => __('Kvadrat yuzasi'), 'spiral' => __('Ildizlar spirali')], 'square'),
                self::range('value', __('Son'), 1, 100, 1, 12),
            ],
            'readouts' => [
                'root' => __('Ildiz'),
                'between' => __('Qaysi sonlar orasida'),
                'kind' => __('Son turi'),
                'simplified' => __('Soddalashtirish'),
            ],
            'labels' => [
                'exact' => __('butun son'),
                'rational' => __('ratsional'),
                'irrational' => __('irratsional'),
                'cannot' => __('soddalashmaydi'),
                'limit' => __("Spiral 17 gacha ko'rsatiladi"),
            ],
            'theory' => __("Arifmetik kvadrat ildiz — kvadrati berilgan songa teng nomanfiy son, ya'ni yuzasi a bo'lgan kvadratning tomoni. To'liq kvadrat bo'lmagan natural sonning ildizi irratsional: o'nli yozuvi cheksiz va davriy emas. Spiralda har bir uchburchakning tashqi kateti 1 ga teng."),
            'formula' => '(√a)² = a',
            'tasks' => [
                __('√50 qaysi butun sonlar orasida?'),
                __('√12 ni soddalashtiring.'),
                __("Spiralda √5 dan √6 qanday hosil bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function progressions(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Progressiya'), ['arithmetic' => __('Arifmetik'), 'geometric' => __('Geometrik')], 'arithmetic'),
                self::range('first', __('Birinchi had'), 1, 10, 1, 2),
                self::range('difference', __('Ayirma d'), -3, 5, 0.5, 3, '', ['kind' => ['arithmetic']]),
                self::range('ratio', __('Maxraj q'), 0.2, 2, 0.1, 1.5, '', ['kind' => ['geometric']]),
                self::range('count', __('Hadlar soni n'), 3, 15, 1, 8),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'terms' => __('Hadlar'),
                'last' => __('n-had'),
                'sum' => __("n ta had yig'indisi"),
                'formula' => __('Formula'),
                'limit' => __("Cheksiz yig'indi"),
            ],
            'labels' => ['none' => __("yo'q")],
            'theory' => __("Arifmetik progressiyada har bir had oldingisidan bir xil songa farq qiladi, nuqtalar to'g'ri chiziqda yotadi. Geometrik progressiyada bir xil songa ko'payadi, nuqtalar ko'rsatkichli egri chiziqda. q ning moduli 1 dan kichik bo'lsa, cheksiz ko'p hadlar yig'indisi ham chekli bo'ladi."),
            'formula' => null,
            'tasks' => [
                __("1 dan 100 gacha sonlar yig'indisini formula bilan toping."),
                __("q = 0,5 qiling: yig'indi qaysi songa yaqinlashadi?"),
                __("Bankdagi omonat qaysi progressiya bo'yicha o'sadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function circleMeasure(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['roll' => __('Aylanani yoyish'), 'cut' => __('Doirani kesish'), 'sector' => __('Yoy va sektor')], 'roll'),
                self::range('radius', __('Radius'), 1, 10, 0.5, 5, 'cm'),
                self::range('angle', __('Markaziy burchak'), 10, 350, 5, 90, '°', ['mode' => ['sector']]),
                self::range('parts', __("Bo'laklar soni"), 6, 48, 2, 16, '', ['mode' => ['cut']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'length' => __('Aylana uzunligi'),
                'area' => __('Doira yuzi'),
                'arc' => __('Yoy uzunligi'),
                'sector' => __('Sektor yuzi'),
            ],
            'labels' => [
                'roll' => __('uzunlik diametrdan ≈ 3,14 marta katta'),
                'cut' => __("bo'laklar ko'paysa, to'rtburchakka yaqin"),
                'sector' => __('sariq — yoy va sektor'),
            ],
            'theory' => __("Har qanday aylana uzunligining diametriga nisbati bir xil: π ≈ 3,14159. Doira juda ko'p sektorga bo'linib, navbatma-navbat terilsa, tomonlari πr va r bo'lgan to'g'ri to'rtburchakka yaqin shakl hosil bo'ladi, shundan S = πr²."),
            'formula' => 'C = 2πr;  S = πr²',
            'tasks' => [
                __('Radius 2 marta ortsa, uzunlik va yuza necha marta ortadi?'),
                __("Velosiped g'ildiragi 1 km da necha marta aylanadi?"),
                __('60 cm li va 30 cm li pitsa: yuzalari necha marta farq qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function circleAngles(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['inscribed' => __('Ichki chizilgan burchak'), 'tangent' => __('Urinmalar')], 'inscribed'),
                self::range('arc', __('Yoy'), 20, 320, 5, 110, '°'),
                self::range('point', __("Nuqta o'rni"), 3, 97, 1, 40, '%', ['mode' => ['inscribed']]),
            ],
            'readouts' => [
                'arc' => __('AB yoy'),
                'central' => __('Markaziy burchak'),
                'inscribed' => __('Ichki chizilgan burchak'),
                'rule' => __('Qoida'),
            ],
            'labels' => [
                'half' => __("yoyning yarmi, nuqta o'rniga bog'liq emas"),
                'right' => __('diametrga tiralgan burchak 90°'),
                'tangent' => __('urinma radiusga perpendikulyar, PA = PB'),
            ],
            'theory' => __("Ichki chizilgan burchak o'zi tiralgan yoyning yarmiga teng. Yashil nuqtani aylana bo'ylab suring: burchak o'zgarmaydi. Diametrga tiralgan burchak doim to'g'ri. Bir nuqtadan o'tkazilgan ikki urinma kesmalari teng (chizmada yoy 140° dan oshmaydi)."),
            'formula' => '∠ACB = ½ · ∠AOB',
            'tasks' => [
                __('Yoyni 180° qiling: burchak qancha?'),
                __("Aylana markazini burchakli chizg'ich bilan qanday topasiz?"),
                __("Ichki chizilgan to'rtburchakning qarama-qarshi burchaklari yig'indisi qancha?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function regularPolygons(): array
    {
        return [
            'controls' => [
                self::range('sides', __('Tomonlar soni'), 3, 40, 1, 6),
                self::range('side', __('Tomon uzunligi'), 1, 10, 0.5, 4),
                self::toggle('circles', __('Ichki va tashqi aylana'), true),
                self::toggle('turn', __('Aylantirish'), false),
            ],
            'readouts' => [
                'inner' => __('Ichki burchak'),
                'central' => __('Markaziy burchak'),
                'radius' => __('Radiuslar'),
                'area' => __('Yuza'),
                'pi' => __('Perimetr : diametr (→ π)'),
                'tiles' => __("Tekislikni to'ldiradi"),
            ],
            'labels' => ['yes' => __('ha'), 'no' => __("yo'q")],
            'theory' => __("Muntazam ko'pburchakning hamma tomoni va burchaklari teng. Uni markazdan n ta teng uchburchakka bo'lish mumkin. Arximed 96 burchak yordamida π ni taxminan hisoblagan. Tekislikni bir xil muntazam ko'pburchaklar bilan faqat 3, 4 va 6 burchaklilar to'ldiradi."),
            'formula' => 'α = 180° · (n − 2) / n',
            'tasks' => [
                __('Asalari uyasi nega olti burchakli?'),
                __("Oltiburchak tomoni va R qanday bog'langan?"),
                __("Samarqand naqshlaridan muntazam ko'pburchaklarni toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function statistics(): array
    {
        return [
            'controls' => [
                self::choice('data', __("Ma'lumotlar"), ['marks' => __('Baholar'), 'heat' => __('Iyul harorati, °C'), 'salary' => __("Oylik, mln so'm")], 'marks'),
                self::toggle('sort', __('Tartiblash'), false),
                self::button('reset', __('Asl holiga qaytarish')),
            ],
            'readouts' => [
                'mean' => __("O'rtacha qiymat"),
                'median' => __('Mediana'),
                'mode' => __('Moda'),
                'range' => __('Eng katta farq (qamrov)'),
                'deviation' => __("O'rtacha kvadratik chetlanish"),
            ],
            'labels' => [
                'none' => __("yo'q"),
                'mean' => __("o'rtacha qiymat"),
                'median' => __('mediana'),
                'hint' => __('Ustunni barmoq bilan suring'),
            ],
            'theory' => __("O'rtacha qiymat hamma sonlar yig'indisini ularning soniga bo'lib topiladi. Mediana tartiblangan qatorning o'rtasi, moda eng ko'p uchragan qiymat. Bitta juda katta son o'rtachani keskin o'zgartiradi, medianaga esa deyarli ta'sir qilmaydi. Ma'lumotlar o'quv misoli."),
            'formula' => null,
            'tasks' => [
                __("Oyliklarda o'rtacha va mediana nega juda farq qiladi?"),
                __("Tartiblang va medianani o'zingiz toping."),
                __("Sinfingiz baholari uchun shu ko'rsatkichlarni hisoblang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sets(): array
    {
        return [
            'controls' => [
                self::choice('operation', __("To'plam amali"), [
                    'union' => __('Birlashma'),
                    'intersection' => __('Kesishma'),
                    'difference' => __('Ayirma'),
                    'symmetric' => __('Simmetrik ayirma'),
                    'complement' => __("A ning to'ldiruvchisi"),
                ], 'intersection'),
                self::choice('first', __("A to'plam"), [
                    'even' => __('juft sonlar'),
                    'three' => __('3 ga karrali'),
                    'prime' => __('tub sonlar'),
                    'small' => __('6 dan kichik'),
                    'odd' => __('toq sonlar'),
                ], 'even'),
                self::choice('second', __("B to'plam"), [
                    'even' => __('juft sonlar'),
                    'three' => __('3 ga karrali'),
                    'prime' => __('tub sonlar'),
                    'small' => __('6 dan kichik'),
                    'odd' => __('toq sonlar'),
                ], 'three'),
            ],
            'readouts' => ['first' => 'A', 'second' => 'B', 'result' => __('Natija'), 'count' => __('Elementlar soni')],
            'labels' => [],
            'theory' => __("Universal to'plam — 1 dan 12 gacha natural sonlar. Birlashmaga hech bo'lmaganda bittasiga kirgan, kesishmaga ikkalasiga ham kirgan elementlar olinadi. Birlashma elementlari soni: n(A) + n(B) − n(A∩B), chunki umumiylari ikki marta sanaladi."),
            'formula' => 'n(A∪B) = n(A) + n(B) − n(A∩B)',
            'tasks' => [
                __('Juft va toq sonlar kesishmasi nimaga teng?'),
                __('A \\ B va B \\ A tengmi?'),
                __("30 o'quvchidan 18 tasi ingliz, 15 tasi rus tilini biladi, 8 tasi ikkalasini. Nechtasi hech birini bilmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function inverseFunction(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Funksiyalar'), [
                    'exponent' => __("Ko'rsatkichli va logarifm"),
                    'square' => __('Kvadrat va ildiz'),
                    'cube' => __('Kub va kub ildiz'),
                    'linear' => __('Chiziqli funksiyalar'),
                ], 'exponent'),
                self::range('base', __('Asos a'), 0.2, 4, 0.1, 2, '', ['kind' => ['exponent']]),
                self::range('x', __('Nuqta x'), -2, 2, 0.1, 1),
            ],
            'readouts' => [
                'direct' => __('Funksiya'),
                'inverse' => __('Teskarisi'),
                'point' => __('Nuqta va uning aksi'),
                'growth' => __("O'zgarishi"),
                'domain' => __('Aniqlanish sohalari'),
            ],
            'labels' => ['up' => __("o'sadi"), 'down' => __('kamayadi')],
            'theory' => __("Teskari funksiya x va y ning o'rnini almashtiradi: aˣ = b bo'lsa, logₐ b = x. a > 1 da ko'rsatkichli funksiya o'sadi, 0 < a < 1 da kamayadi. Logarifm faqat musbat sonlar uchun aniqlangan. a = 1 da logarifm yo'q, shuning uchun bu yerda 1 o'rniga 1,1 olinadi."),
            'formula' => 'aˣ = b  ⇔  x = logₐ b',
            'tasks' => [
                __('log₂ 8 ni grafikdan toping.'),
                __('y = x² ga nega faqat x ≥ 0 da teskari funksiya bor?'),
                __("a ni 0,5 qiling: ikkala grafik qanday o'zgardi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function trigEquation(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Tenglama'), ['sin' => 'sin x = a', 'cos' => 'cos x = a', 'tan' => 'tg x = a'], 'sin'),
                self::range('value', __('a qiymati (tangensda ikki barobar)'), -1, 1, 0.05, 0.5),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'formula' => __('Umumiy yechim'),
                'roots' => __('Bir davrdagi ildizlar'),
                'degrees' => __('Gradusda'),
            ],
            'labels' => ['roots' => __('yashil nuqtalar — ildizlar')],
            'theory' => __("Birlik aylanada sinus — nuqtaning y, kosinus — x koordinatasi. Gorizontal yoki vertikal chiziq aylanani ikki nuqtada kesadi, har to'liq aylanishda yechimlar takrorlanadi. Tangens davri π ga teng. Sinus va kosinus uchun a ning moduli 1 dan katta bo'lsa, yechim yo'q."),
            'formula' => null,
            'tasks' => [
                __('sin x = 0,5 ning [0; 2π] dagi ildizlarini yozing.'),
                __("a = 1 bo'lganda ildizlar soni nega kamayadi?"),
                __('cos x = −1 ni yeching.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function spacePlanes(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), [
                    'slant' => __("Og'ma va proyeksiya"),
                    'dihedral' => __('Ikki yoqli burchak'),
                    'parallel' => __('Parallel tekisliklar'),
                ], 'slant'),
                self::range('angle', __('Burchak'), 20, 90, 1, 50, '°'),
            ],
            'readouts' => ['first' => __('Birinchi natija'), 'second' => __('Ikkinchi natija'), 'rule' => __('Qoida')],
            'labels' => [
                'slant' => __("og'ma va uning proyeksiyasi orasidagi burchak"),
                'perpendicular' => __("to'g'ri chiziq tekislikka perpendikulyar"),
                'dihedral' => __('qirraga perpendikulyar ikki nur orasidagi burchak'),
                'right' => __('tekisliklar perpendikulyar'),
                'equal' => __('yashil kesmalar teng'),
                'parallel' => __('parallel chiziqlarning tekisliklar orasidagi kesmalari teng'),
            ],
            'theory' => __("To'g'ri chiziq va tekislik orasidagi burchak deb chiziq va uning tekislikdagi proyeksiyasi orasidagi burchakka aytiladi. Ikki yoqli burchak uning chiziqli burchagi bilan o'lchanadi. AB = 5 deb olingan. Rasmni barmoq bilan aylantirib, har tomondan ko'ring."),
            'formula' => null,
            'tasks' => [
                __('Xonangizdan parallel va perpendikulyar tekisliklarni toping.'),
                __("Burchak 90° bo'lsa, proyeksiya nimaga teng?"),
                __('Ayqash chiziqlarga misol keltiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function combinatorics(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Tanlash turi'), [
                    'permutation' => __("O'rin almashtirish"),
                    'arrangement' => __("O'rinlashtirish"),
                    'combination' => __('Guruhlash'),
                ], 'combination'),
                self::range('n', __('Elementlar soni n'), 2, 5, 1, 4),
                self::range('k', __('Tanlanadi k'), 1, 5, 1, 2, '', ['kind' => ['arrangement', 'combination']]),
            ],
            'readouts' => [
                'count' => __('Variantlar soni'),
                'formula' => __('Formula'),
                'order' => __('Tartib'),
                'example' => __('Misol'),
            ],
            'labels' => [
                'order' => __('muhim'),
                'noOrder' => __('muhim emas'),
                'examples' => [
                    'permutation' => __('kitoblarni tokchaga terish'),
                    'arrangement' => __('kapitan va yordamchini tanlash'),
                    'combination' => __('navbatchi juftlikni tanlash'),
                ],
            ],
            'theory' => __("O'rin almashtirishda hamma elementlar tartiblanadi. O'rinlashtirishda n tadan k tasi olinadi va tartib muhim. Guruhlashda tartib muhim emas, shuning uchun har guruh k! marta kam sanaladi. k soni n dan katta bo'lsa, n ga tenglashtiriladi."),
            'formula' => 'C = n! / (k!(n − k)!)',
            'tasks' => [
                __('5 kishidan 2 navbatchini necha usulda tanlash mumkin?'),
                __('Nega A va C soni k! marta farq qiladi?'),
                __('4 xonali PIN-kod (raqamlar takrorlanmaydi) nechta?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function extremum(): array
    {
        return [
            'controls' => [
                self::range('cut', __('Kesma x (varaq yarmidan)'), 1, 99, 0.5, 15, '%'),
                self::range('sheet', __('Varaq tomoni a'), 12, 60, 6, 30, 'cm'),
                self::button('best', __("Eng yaxshisini ko'rsatish")),
            ],
            'readouts' => [
                'cut' => __('Kesma'),
                'volume' => __('Quti hajmi'),
                'derivative' => __('Hosila'),
                'behavior' => __('Hajm'),
                'best' => __('Eng katta hajm'),
            ],
            'labels' => ['max' => __('eng katta qiymatida'), 'up' => __("o'smoqda"), 'down' => __('kamaymoqda')],
            'theory' => __("Quti hajmi V(x) = x(a − 2x)². Hosila musbat bo'lsa, hajm o'sadi, manfiy bo'lsa kamayadi, V′(x) = 0 bo'lgan x = a/6 da eng katta bo'ladi. Shu usul bilan eng kam material yoki eng ko'p foyda topiladi."),
            'formula' => 'V = x(a − 2x)²;  V′ = 0',
            'tasks' => [
                __('Tugmasiz, faqat urinmaga qarab eng katta hajmni toping.'),
                __("V′(x) ni o'zingiz hisoblab, nollarini toping."),
                __("Perimetri 40 m bo'lgan eng katta yuzali yer qanday shaklda?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function revolution(): array
    {
        return [
            'controls' => [
                self::choice('shape', __('Aylanadigan shakl'), [
                    'cylinder' => __("To'g'ri to'rtburchak"),
                    'cone' => __("To'g'ri burchakli uchburchak"),
                    'frustum' => __("To'g'ri burchakli trapetsiya"),
                    'sphere' => __('Yarim doira'),
                    'parabola' => __("Parabola bo'lagi"),
                ], 'cone'),
                self::range('r', __('Radius'), 1, 3, 0.1, 2, 'cm'),
                self::range('h', __('Balandlik'), 1, 5, 0.1, 4, 'cm', ['shape' => ['cylinder', 'cone', 'frustum', 'parabola']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'figure' => __("Hosil bo'ladi"),
                'formula' => __('Hajm formulasi'),
                'volume' => __('Hajm'),
                'turn' => __('Aylandi'),
            ],
            'labels' => [
                'cylinder' => __('silindr'),
                'cone' => __('konus'),
                'frustum' => __('kesik konus'),
                'sphere' => __('shar'),
                'parabola' => __('paraboloid'),
            ],
            'theory' => __("Aylanish jismi tekis shaklni o'z tomonidagi o'q atrofida 360° burishdan hosil bo'ladi. Uning hajmi integral bilan topiladi: V = π∫r²dh. Konus hajmi asosi va balandligi teng silindrnikidan uch marta, paraboloidniki ikki marta kichik. Kesik konusda yuqori radius pastkisining yarmi."),
            'formula' => 'V = π ∫ r² dh',
            'tasks' => [
                __("Kulolchilik charxida ko'za qanday yasaladi?"),
                __("To'g'ri to'rtburchakni boshqa tomoni atrofida aylantirsa, hajm o'zgaradimi?"),
                __('r va h ni teng qiling: konus va silindr hajmini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function spaceCoordinates(): array
    {
        return [
            'controls' => [
                self::range('x', 'a: x', -4, 4, 1, 3),
                self::range('y', 'a: y', -4, 4, 1, 4),
                self::range('z', 'a: z', -4, 4, 1, 2),
                self::toggle('second', __('Ikkinchi vektor'), true),
                self::range('p', 'b: x', -4, 4, 1, -2),
                self::range('q', 'b: y', -4, 4, 1, 3),
                self::range('r', 'b: z', -4, 4, 1, 3),
                self::toggle('turn', __('Aylantirish'), true),
            ],
            'readouts' => [
                'length' => __('Vektor uzunligi'),
                'distance' => __('Uchlari orasidagi masofa'),
                'dot' => __("Skalyar ko'paytma"),
                'angle' => __('Orasidagi burchak'),
            ],
            'labels' => ['right' => __('perpendikulyar')],
            'theory' => __("Fazoda nuqta o'rni uchta son bilan beriladi. Uzunlik formulasi Pifagor teoremasini ikki marta qo'llashdan chiqadi. Skalyar ko'paytma nol bo'lsa, vektorlar perpendikulyar. Punktirlar koordinatalarni qanday topishni ko'rsatadi."),
            'formula' => '|a| = √(x² + y² + z²)',
            'tasks' => [
                __("Skalyar ko'paytmasi 0 bo'lgan ikki vektorni toping."),
                __('a(1; 2; 2) uzunligini hisoblang.'),
                __('Dron qanday uch koordinata bilan boshqariladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function nets(): array
    {
        return [
            'controls' => [
                self::choice('shape', __("Ko'pyoq"), [
                    'cube' => __('Kub'),
                    'prism' => __("To'rtburchakli prizma"),
                    'triangle' => __('Uchburchakli prizma'),
                    'hexagon' => __('Oltiburchakli prizma'),
                    'pyramid' => __("To'rtburchakli piramida"),
                    'tetrahedron' => __('Tetraedr'),
                ], 'cube'),
                self::range('a', __('Asos tomoni'), 1, 3, 0.1, 2, 'cm'),
                self::range('h', __('Balandlik'), 1, 4, 0.1, 3, 'cm', ['shape' => ['prism', 'triangle', 'hexagon', 'pyramid']]),
                self::toggle('repeat', __('Takrorlab ochib-yopish'), true),
                self::button('toggle', __("Yoyish yoki yig'ish")),
            ],
            'readouts' => [
                'faces' => __('Yoqlar soni'),
                'side' => __('Yon sirt'),
                'full' => __("To'la sirt"),
                'volume' => __('Hajm'),
                'state' => __('Hozirgi holati'),
            ],
            'labels' => ['open' => __('yoyilgan'), 'closed' => __("yig'ilgan"), 'fold' => __("yig'ilmoqda")],
            'theory' => __("Yoyilma — ko'pyoqning hamma yoqlari bitta tekislikda. Shuning uchun to'la sirt yoyilma yuzasiga teng. Prizmaning ikki asosi teng va parallel, yon yoqlari to'g'ri to'rtburchak. Piramidaning yon yoqlari uchburchak bo'lib, bitta uchda birlashadi."),
            'formula' => __('U + Y − Q = 2'),
            'tasks' => [
                __('Kubning nechta har xil yoyilmasi bor?'),
                __("Yoyilmani qog'ozga chizib, qutini yig'ing."),
                __('Har bir jismda uchlar + yoqlar − qirralar ni hisoblang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function platonicSolids(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Muntazam jism'), ['tetrahedron' => __('Tetraedr'), 'cube' => __('Kub'), 'octahedron' => __('Oktaedr'), 'dodecahedron' => __('Dodekaedr'), 'icosahedron' => __('Ikosaedr')], 'cube'),
                self::range('open', __('Yoqlarni ochish'), 0, 100, 1, 0, '%'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['vertices' => __('Uchlari'), 'edges' => __('Qirralari'), 'faces' => __('Yoqlari'), 'euler' => __('U − Q + Y')],
            'labels' => [
                'notes' => [
                    'tetrahedron' => __('4 ta teng tomonli uchburchak. Har bir uchida 3 ta yoq uchrashadi.'),
                    'cube' => __("6 ta kvadrat (geksaedr). Oktaedr unga ikkiyoqlama jism: yoqlari markazi oktaedr uchlari bo'ladi."),
                    'octahedron' => __('8 ta uchburchak, har bir uchida 4 ta yoq.'),
                    'dodecahedron' => __('12 ta muntazam beshburchak.'),
                    'icosahedron' => __("20 ta uchburchak, har bir uchida 5 ta yoq. Ko'p viruslar qobig'i shu shaklda."),
                ],
            ],
            'theory' => __("Muntazam ko'pyoqda hamma yoqlar bir xil muntazam ko'pburchak va har bir uchida bir xil sonda yoq uchrashadi. Bunday jismlar faqat beshta: bir uchdagi yassi burchaklar yig'indisi 360° dan kichik bo'lishi shart."),
            'formula' => __('U − Q + Y = 2'),
            'tasks' => [
                __('Kub va oktaedr sonlarini solishtiring: nimani payqadingiz?'),
                __("Nega oltiburchaklardan muntazam ko'pyoq yasab bo'lmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function conicSections(): array
    {
        return [
            'controls' => [
                self::range('tilt', __('Tekislik qiyaligi'), 0, 85, 1, 25, '°'),
                self::range('height', __('Tekislik balandligi'), -2, 2, 0.1, 1.2),
            ],
            'readouts' => ['kind' => __('Kesim turi'), 'eccentricity' => __('Ekssentrisitet'), 'equation' => __('Kanonik tenglama')],
            'labels' => [
                'kinds' => ['circle' => __('Aylana'), 'ellipse' => __('Ellips'), 'parabola' => __('Parabola'), 'hyperbola' => __('Giperbola'), 'point' => __("Uchidan o'tuvchi kesim")],
                'notes' => [
                    'circle' => __("Tekislik konus o'qiga perpendikulyar."),
                    'ellipse' => __("Qiyalik yasovchi qiyaligidan (55°) kichik: egri chiziq yopiq. Sayyoralar shunday orbita bo'ylab aylanadi."),
                    'parabola' => __('Tekislik yasovchiga aniq parallel (55°). Projektor va antenna shu egri chiziqdan foydalanadi.'),
                    'hyperbola' => __('Tekislik konusning ikkala pallasini kesadi: ikkita tarmoq.'),
                    'point' => __("Konus uchida kesim nuqta yoki to'g'ri chiziqlarga aylanadi."),
                ],
            ],
            'theory' => __("Ikki pallali konusni tekislik bilan kesganda ikkinchi tartibli egri chiziqlar hosil bo'ladi. Ular tekislikning qiyaligi bilan farqlanadi: ekssentrisitet aylanada 0, ellipsda 1 dan kichik, parabolada 1, giperbolada 1 dan katta."),
            'formula' => 'e = sin α / sin β',
            'tasks' => [
                __('Parabola aynan qaysi qiyalikda chiqadi?'),
                __("Fonarni devorga har xil burchakda tutib, shu shakllarni ko'ring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function polyhedronSections(): array
    {
        return [
            'controls' => [
                self::choice('solid', __('Jism'), ['cube' => __('Kub'), 'tetrahedron' => __('Tetraedr'), 'pyramid' => __('Piramida'), 'prism' => __('Olti burchakli prizma')], 'cube'),
                self::range('tilt', __("Og'ish burchagi"), 0, 90, 1, 55, '°'),
                self::range('turn', __('Burilish'), 0, 180, 1, 45, '°'),
                self::range('shift', __('Markazdan siljish'), -2.5, 2.5, 0.1, 0),
            ],
            'readouts' => ['shape' => __('Kesim shakli'), 'sides' => __('Tomonlari soni'), 'area' => __('Kesim yuzi')],
            'labels' => [
                'shapes' => [
                    0 => __('Kesishmaydi'),
                    3 => __('Uchburchak'),
                    4 => __("To'rtburchak"),
                    5 => __('Beshburchak'),
                    6 => __('Oltiburchak'),
                    7 => __('Yettiburchak'),
                    8 => __('Sakkizburchak'),
                ],
                'notes' => [
                    'cube' => __("Kubning 6 ta yog'i bor, shuning uchun kesim ko'pi bilan oltiburchak bo'ladi."),
                    'tetrahedron' => __("Tetraedr kesimi faqat uchburchak yoki to'rtburchak."),
                    'pyramid' => __("Asosga parallel kesim asosga o'xshash bo'ladi."),
                    'prism' => __("Prizmaning 8 ta yog'i bor: sakkizburchakli kesimni topib ko'ring."),
                ],
            ],
            'theory' => __("Kesim uchlari tekislikning qirralar bilan kesishish nuqtalari, tomonlari esa yoqlar bilan kesishish kesmalaridir. Kesim tomonlari soni jism yoqlari sonidan oshmaydi. Parallel yoqlardagi kesim tomonlari ham parallel bo'ladi."),
            'formula' => null,
            'tasks' => [
                __("Kubda muntazam oltiburchakli kesim hosil qiling (og'ish ≈ 55°)."),
                __("Kubning beshburchakli kesimini toping. Nega u muntazam bo'la olmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function threePerpendiculars(): array
    {
        return [
            'controls' => [
                self::range('height', __('Perpendikulyar AO'), 1, 4, 0.1, 3),
                self::range('distance', __('Proyeksiya OB'), 1, 5, 0.1, 4),
                self::range('turn', __('a chiziqni burish'), -60, 60, 5, 0, '°'),
            ],
            'readouts' => ['slant' => __("Og'ma AB"), 'projection' => __('Proyeksiya OB'), 'flat' => __('OB va a orasidagi burchak'), 'steep' => __('AB va a orasidagi burchak')],
            'labels' => [
                'title' => __("To'g'ri chiziq va og'ma"),
                'notes' => [
                    'right' => __('a ⊥ OB, demak a ⊥ AB ham bajariladi: ikkala burchak 90°.'),
                    'other' => __("a chiziq proyeksiyaga perpendikulyar emas — og'maga ham perpendikulyar emas."),
                ],
            ],
            'theory' => __("Tekislikda og'maning asosidan uning proyeksiyasiga perpendikulyar o'tkazilgan to'g'ri chiziq og'maning o'ziga ham perpendikulyar bo'ladi. Teskarisi ham to'g'ri. Teorema fazoda masofalarni topishda ishlatiladi."),
            'formula' => 'AB² = AO² + OB²',
            'tasks' => [
                __('AO = 3, OB = 4 da AB ni hisoblang va tekshiring.'),
                __('a chiziqni 30° ga buring: AB bilan burchak ham 60° ga tengmi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function dihedralAngle(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Ikki yoqli burchak'), 5, 180, 5, 60, '°'),
                self::range('place', __("P nuqtaning qirradagi o'rni"), -2.2, 2.2, 0.1, 0.5),
            ],
            'readouts' => ['linear' => __('Chiziqli burchak APB'), 'kind' => __('Burchak turi'), 'shadow' => __('10 birlik yuzaning proyeksiyasi')],
            'labels' => [
                'kinds' => ['sharp' => __("O'tkir"), 'right' => __("To'g'ri (tekisliklar perpendikulyar)"), 'blunt' => __("O'tmas"), 'flat' => __('Yoyiq')],
                'title' => __('Chiziqli burchak'),
                'note' => __("PA va PB qirraga perpendikulyar. P nuqtani qirra bo'ylab suring: burchak o'zgarmaydi."),
            ],
            'theory' => __("Umumiy qirradan chiqqan ikki yarim tekislik ikki yoqli burchak hosil qiladi. U chiziqli burchak bilan o'lchanadi: qirraning istalgan nuqtasidan ikkala yoqda unga perpendikulyar nurlar o'tkaziladi."),
            'formula' => 'S′ = S · cos φ',
            'tasks' => [
                __("P nuqtani suring: qaysi kattalik o'zgarmaydi?"),
                __('60° da 10 birlik yuzaning proyeksiyasi nega 5?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pyramidVolume(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Jism'), ['cube' => __('Kub'), 'prism' => __('Uchburchakli prizma')], 'cube'),
                self::range('base', __('Asos tomoni a'), 1.5, 3.5, 0.1, 3),
                self::range('height', __('Balandlik h'), 1.5, 4, 0.1, 3, '', ['model' => ['prism']]),
                self::range('open', __("Bo'laklarga ajratish"), 0, 100, 1, 60, '%'),
                self::button('toggle', __("Yig'ish / ajratish")),
            ],
            'readouts' => ['area' => __('Asos yuzi'), 'prism' => __('Prizma hajmi'), 'pyramid' => __('Bitta piramida hajmi')],
            'labels' => [
                'notes' => [
                    'cube' => __("Kub umumiy uchi bitta burchakda bo'lgan uchta bir xil piramidaga ajraladi."),
                    'prism' => __('Uchta tetraedr shakli har xil, lekin asos va balandliklari teng, shuning uchun hajmlari ham teng.'),
                ],
            ],
            'theory' => __('Asosi va balandligi teng piramidalar hajmi teng (Kavalyeri prinsipi). Uchburchakli prizma aynan uchta shunday piramidadan iborat, demak piramida hajmi prizmaning uchdan biri. Konus va silindrda ham nisbat shunday.'),
            'formula' => 'V = ⅓ · S · h',
            'tasks' => [
                __("Bo'laklarni yig'ing va orasida bo'shliq qolmasligini tekshiring."),
                __('Xufu ehromi asosi 230 m, balandligi 147 m. Hajmini toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function binomialCube(): array
    {
        return [
            'controls' => [
                self::range('a', 'a', 1, 5, 0.5, 3),
                self::range('b', 'b', 1, 5, 0.5, 2),
                self::range('open', __("Bo'laklarga ajratish"), 0, 100, 1, 50, '%'),
                self::button('toggle', __("Yig'ish / ajratish")),
            ],
            'readouts' => ['cube' => 'a³', 'first' => '3a²b', 'second' => '3ab²', 'last' => 'b³', 'sum' => '(a + b)³'],
            'labels' => ['note' => __("Ko'k bo'lak — a³, yashillari — uchta a²b, sariqlari — uchta ab², qizili — b³.")],
            'theory' => __("Qirrasi a + b bo'lgan kub uch yo'nalishda bo'linadi. Har bir bo'lakning o'lchamlari a yoki b: 2 · 2 · 2 = 8 ta bo'lak chiqadi. Bir xil hajmlilarini jamlasak, qisqa ko'paytirish formulasi hosil bo'ladi."),
            'formula' => '(a + b)³ = a³ + 3a²b + 3ab² + b³',
            'tasks' => [
                __("a = b qilib qo'ying: bo'laklar qanday bo'ladi?"),
                __("Nega (a + b)³ ≠ a³ + b³? Qaysi bo'laklar yetishmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function galtonBoard(): array
    {
        return [
            'controls' => [
                self::range('chance', __("O'ngga burilish ehtimoli"), 10, 90, 5, 50, '%'),
                self::range('count', __('Sharchalar soni'), 50, 600, 50, 300),
                self::button('restart', __('Yana tashlash')),
            ],
            'readouts' => ['fallen' => __('Tushgan sharchalar'), 'mean' => __("O'rtacha katak"), 'expected' => __("Nazariy o'rtacha n·p"), 'spread' => __("O'rtacha kvadratik chetlanish")],
            'labels' => ['title' => __('Binomial taqsimot'), 'note' => __("Qizil chiziq — nazariy taqsimot. Har bir sharcha 10 marta chapga yoki o'ngga buriladi.")],
            'theory' => __("Bitta sharchaning yo'lini oldindan aytib bo'lmaydi, lekin ko'p sharchaning taqsimotini aytish mumkin. O'rtadagi katakka olib boradigan yo'llar soni eng ko'p (Paskal uchburchagi). Qadamlar soni ortsa, taqsimot normal taqsimotga yaqinlashadi."),
            'formula' => 'P(k) = C(n, k) · pᵏ · (1 − p)ⁿ⁻ᵏ',
            'tasks' => [
                __('50 ta va 600 ta sharcha bilan solishtiring: qaysi biri chiziqqa yaqinroq?'),
                __("Ehtimolni 70% qiling: cho'qqi qaysi katakka suriladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function parabolaTransforms(): array
    {
        return [
            'controls' => [
                self::range('a', 'a', -2, 2, 0.1, 1),
                self::range('b', 'b', -5, 5, 0.5, -2),
                self::range('c', 'c', -5, 5, 0.5, -3),
            ],
            'readouts' => ['disc' => __('Diskriminant'), 'top' => __('Uchi'), 'roots' => __('Ildizlar')],
            'labels' => [
                'top' => __('uchi'),
                'none' => __("haqiqiy ildiz yo'q"),
                'line' => __("a = 0: to'g'ri chiziq"),
                'title' => __('Parabola'),
                'up' => __('a > 0: tarmoqlari yuqoriga, uchida eng kichik qiymat.'),
                'down' => __('a < 0: tarmoqlari pastga, uchida eng katta qiymat.'),
            ],
            'theory' => __("Parabola uchi x₀ = −b / 2a nuqtada, grafik shu vertikalga nisbatan simmetrik. Diskriminant D = b² − 4ac ildizlar sonini aytadi: D > 0 — ikkita, D = 0 — bitta, D < 0 — yo'q."),
            'formula' => 'x₀ = −b / 2a,  D = b² − 4ac',
            'tasks' => [
                __("D = 0 bo'ladigan holatni toping."),
                __("c nimani o'zgartiradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function quadraticInequality(): array
    {
        return [
            'controls' => [
                self::choice('sign', __('Tengsizlik'), ['gt' => 'a(x − x₁)(x − x₂) > 0', 'lt' => 'a(x − x₁)(x − x₂) < 0'], 'gt'),
                self::range('p', 'x₁', -5, 5, 0.5, -2),
                self::range('q', 'x₂', -5, 5, 0.5, 3),
                self::toggle('flip', __('a < 0 (parabola teskari)'), false),
            ],
            'readouts' => ['answer' => __('Yechim')],
            'labels' => [
                'none' => __("yechim yo'q"),
                'title' => __('Intervallar usuli'),
                'note' => __("Ildizlar o'qni oraliqlarga bo'ladi. Har oraliqda ishora o'zgarmaydi, yechim — kerakli ishorali oraliqlar."),
            ],
            'theory' => __("Avval ildizlarni toping, ularni o'qqa qo'ying va har oraliqda ishorani aniqlang. a > 0 bo'lsa, “> 0” yechimi ildizlardan tashqarida, “< 0” yechimi ular orasida."),
            'formula' => 'x < x₁ ∪ x > x₂',
            'tasks' => [
                __("Ildizlarni tenglashtiring: yechim nima bo'ladi?"),
                __("“≥” bo'lsa, javob qanday yoziladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function exponentialFunction(): array
    {
        return [
            'controls' => [
                self::range('a', __('Asos a'), 0.2, 4, 0.1, 2),
                self::range('level', __("To'g'ri chiziq y = b"), 0.2, 8, 0.1, 4),
            ],
            'readouts' => ['kind' => __('Xossasi'), 'root' => __('aˣ = b ildizi')],
            'labels' => [
                'up' => __("o'suvchi"),
                'down' => __('kamayuvchi'),
                'flat' => __("o'zgarmas"),
                'title' => 'y = aˣ',
                'note' => __("Grafik doim (0; 1) nuqtadan o'tadi va x o'qini kesmaydi: aˣ > 0."),
            ],
            'theory' => __("a > 1 da funksiya o'sadi, 0 < a < 1 da kamayadi. Tengsizlikda a < 1 bo'lsa, ishora teskarisiga almashadi. Bakteriyalar, bank foizi va radioaktiv yemirilish shu qonun bilan o'zgaradi."),
            'formula' => 'aˣ = b  ⇔  x = logₐ b',
            'tasks' => [
                __('2ˣ = 8 ni grafikdan yeching.'),
                __("a = 1 da tenglama nega yechimga ega bo'lmasligi mumkin?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function logarithmFunction(): array
    {
        return [
            'controls' => [
                self::range('a', __('Asos a'), 0.2, 5, 0.1, 2),
                self::range('x', __('x qiymati'), 0.1, 8, 0.1, 4),
                self::toggle('mirror', __("y = aˣ va y = x ni ko'rsatish"), true),
            ],
            'readouts' => ['value' => 'logₐ x', 'check' => __('Tekshiruv')],
            'labels' => [
                'title' => __("Logarifm — daraja ko'rsatkichi"),
                'note' => __("logₐ x — a ni qaysi darajaga ko'tarsak x chiqishini aytadi. Faqat x > 0 da mavjud."),
                'one' => __("Asos 1 bo'la olmaydi."),
            ],
            'theory' => __("Logarifm ko'paytirishni qo'shishga aylantiradi: logₐ(xy) = logₐ x + logₐ y. Zilzila kuchi, tovush va kislotalilik (pH) logarifmik shkalada o'lchanadi."),
            'formula' => 'logₐ b = c  ⇔  aᶜ = b',
            'tasks' => [
                __('log₂ 8 va log₂ 1 ni toping.'),
                __("a < 1 bo'lsa, grafik qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function graphTransforms(): array
    {
        return [
            'controls' => [
                self::choice('base', __('Asosiy funksiya'), ['square' => 'x²', 'root' => '√x', 'modul' => '|x|', 'sine' => 'sin x', 'cube' => 'x³', 'back' => '1/x'], 'square'),
                self::range('m', __("O'ngga surish m"), -4, 4, 0.5, 1),
                self::range('n', __('Yuqoriga surish n'), -4, 4, 0.5, 1),
                self::range('k', __("Cho'zish A"), -3, 3, 0.25, 1),
            ],
            'readouts' => ['rule' => __('Funksiya')],
            'labels' => ['title' => __('Kulrang — asl grafik'), 'note' => __("m o'ngga-chapga, n yuqoriga-pastga suradi, |A| > 1 cho'zadi, A < 0 esa x o'qiga nisbatan ag'daradi.")],
            'theory' => __("Qavs ichidagi o'zgarish grafikni gorizontal va teskari yo'nalishda suradi: f(x − 2) o'ngga. Tashqaridagi son vertikal ta'sir qiladi."),
            'formula' => 'y = A·f(x − m) + n',
            'tasks' => [
                __("|x| dan uchi (−2; 3) da bo'lgan grafikni hosil qiling."),
                __('sin x amplitudasini ikki baravar oshiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function modulusFunction(): array
    {
        return [
            'controls' => [
                self::range('a', 'a', -4, 4, 0.5, 1),
                self::range('b', 'b', -2, 5, 0.5, 3),
                self::choice('sign', __('Masala'), ['eq' => '|x − a| = b', 'lt' => '|x − a| < b', 'gt' => '|x − a| > b'], 'lt'),
            ],
            'readouts' => ['answer' => __('Yechim')],
            'labels' => [
                'none' => __("yechim yo'q"),
                'all' => __('barcha sonlar'),
                'title' => __('|x − a| — masofa'),
                'note' => __("|x − a| — son o'qida x dan a gacha masofa. Masofa manfiy bo'lmaydi."),
            ],
            'theory' => __("|x − a| < b tengsizlik a − b < x < a + b qo'sh tengsizlikka teng. “>” bo'lsa, yechim ikki tashqi nurdir. b < 0 da |x − a| = b tenglama yechimga ega emas."),
            'formula' => '|x − a| < b  ⇔  a − b < x < a + b',
            'tasks' => [
                __('|x − 2| = 3 ni yeching.'),
                __('b = −1 da uchala masalaning javobini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function hyperbola(): array
    {
        return [
            'controls' => [
                self::range('k', 'k', -8, 8, 1, 4),
                self::range('x', 'x', 0.5, 6, 0.1, 2),
            ],
            'readouts' => ['value' => __('y qiymati'), 'area' => __("To'rtburchak yuzi")],
            'labels' => ['title' => __('Giperbola'), 'note' => __("x ni o'zgartiring: to'rtburchak shakli o'zgaradi, yuzi |k| ga teng bo'lib qoladi."), 'zero' => __("k = 0 da giperbola yo'q.")],
            'theory' => __("x necha marta oshsa, y shuncha marta kamayadi. k > 0 da tarmoqlar I va III chorakda, k < 0 da II va IV chorakda. x = 0 da funksiya aniqlanmagan: o'qlar — asimptotalar."),
            'formula' => 'y = k / x,  x·y = k',
            'tasks' => [
                __("Tezlik 2 marta oshsa, vaqt qanday o'zgaradi?"),
                __('k = 4 da butun koordinatali nuqtalarni toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function trigGraphs(): array
    {
        return [
            'controls' => [
                self::choice('fn', __('Funksiya'), ['sin' => 'sin', 'cos' => 'cos', 'tan' => 'tg', 'cot' => 'ctg', 'asin' => __('Arksinus'), 'atan' => __('Arktangens')], 'sin'),
                self::range('k', 'A', 0.5, 3, 0.25, 1.5),
                self::range('w', 'ω', 0.5, 3, 0.25, 1),
                self::range('p', 'φ', -3, 3, 0.1, 0),
            ],
            'readouts' => ['period' => __('Davri'), 'range' => __('Qiymatlar sohasi'), 'even' => __('Juft-toqligi (φ = 0)')],
            'labels' => [
                'odd' => __('toq'),
                'even' => __('juft'),
                'no' => __('davriy emas'),
                'title' => __('Davriy jarayon'),
                'note' => __("ω oshsa, to'lqin siqiladi; A balandlikni, φ surilishni belgilaydi."),
                'inv' => __('Teskari funksiya: qiymatdan burchakni topadi, davriy emas.'),
            ],
            'theory' => __("sin va cos davri 2π/ω, tg va ctg davri π/ω. Kosinus — chapga π/2 ga surilgan sinus. Tovush, o'zgaruvchan tok, yil davomidagi kun uzunligi shunday o'zgaradi."),
            'formula' => 'y = A·sin(ωx + φ),  T = 2π / ω',
            'tasks' => [
                __('cos x ni sin x dan hosil qiling.'),
                __('tg x qayerda aniqlanmagan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function functionProperties(): array
    {
        return [
            'controls' => [
                self::choice('fn', __('Funksiya'), ['sq' => 'x² − 4', 'cu' => 'x³ − 3x', 'ro' => '√(x + 4)', 'fr' => '1/(x² − 4)', 'ev' => '|x| − 2', 'li' => 'x/2 + 1'], 'cu'),
                self::range('x', 'x', -6, 6, 0.1, 2),
                self::toggle('mirror', __('−x dagi nuqta'), true),
            ],
            'readouts' => ['value' => 'f(x)', 'back' => 'f(−x)', 'domain' => __('Aniqlanish sohasi'), 'even' => __('Juft-toqligi'), 'grow' => __("O'suvchi")],
            'labels' => [
                'names' => ['odd' => __('toq: f(−x) = −f(x)'), 'even' => __('juft: f(−x) = f(x)'), 'none' => __('juft ham, toq ham emas')],
                'all' => __('barcha x lar'),
                'out' => __('aniqlanmagan'),
                'title' => __("Yashil — o'sish oralig'i"),
                'note' => __("Juft funksiya grafigi y o'qiga, toq funksiyaniki koordinata boshiga nisbatan simmetrik."),
            ],
            'theory' => __("Maxraj nolga teng bo'lmasin, ildiz ostida manfiy son bo'lmasin — aniqlanish sohasi shundan topiladi."),
            'formula' => null,
            'tasks' => [
                __('f(2) va f(−2) ni har funksiya uchun solishtiring.'),
                __('x³ − 3x qayerda kamayadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function compoundInterest(): array
    {
        return [
            'controls' => [
                self::range('rate', __('Yillik foiz'), 1, 30, 1, 20, '%'),
                self::range('years', __('Yil'), 0, 20, 1, 10),
                self::toggle('fall', __('Kamayish (eskirish)'), false),
            ],
            'readouts' => ['compound' => __('Murakkab foiz'), 'simple' => __('Oddiy foiz'), 'double' => __("Ikki baravar bo'lish vaqti")],
            'labels' => [
                'title' => __('100 birlik puldan boshlaymiz'),
                'note' => __("Sariq — murakkab, ko'k — oddiy foiz. Vaqt o'tgani sari farq kattalashadi."),
                'yr' => __('yil'),
                'half' => __("Kamayishda qiymat nolga yaqinlashadi, lekin nol bo'lmaydi."),
            ],
            'theory' => __("Murakkab foizda har yil yangi summadan foiz olinadi — bu geometrik progressiya. Taxminiy qoida: 70 ni foizga bo'lsangiz, ikki baravar bo'lish vaqti chiqadi."),
            'formula' => 'S = P·(1 + r/100)ⁿ',
            'tasks' => [
                __("20 % da pul necha yilda 2 baravar bo'ladi?"),
                __('Qarz oluvchiga qaysi foiz foydali?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function circleEquation(): array
    {
        return [
            'controls' => [
                self::range('a', __('Markaz a'), -4, 4, 0.5, 1),
                self::range('b', __('Markaz b'), -3, 3, 0.5, 1),
                self::range('r', __('Radius r'), 0.5, 4, 0.5, 3),
                self::range('k', __("To'g'ri chiziq y = k"), -5, 5, 0.5, 2),
            ],
            'readouts' => ['rule' => __('Tenglama'), 'common' => __('Umumiy nuqtalar')],
            'labels' => [
                'title' => __('Aylana'),
                'two' => __('Kesuvchi: ikkita umumiy nuqta (d < r).'),
                'one' => __('Urinma: bitta umumiy nuqta (d = r), radiusga perpendikulyar.'),
                'none' => __("Umumiy nuqta yo'q (d > r)."),
            ],
            'theory' => __('Aylana — markazdan bir xil masofadagi nuqtalar. Ikki nuqta orasidagi masofa Pifagor teoremasidan chiqadi, aylana tenglamasi esa shu masofaning r ga tengligidir.'),
            'formula' => '(x − a)² + (y − b)² = r²',
            'tasks' => [
                __("To'g'ri chiziqni urinmaga aylantiring."),
                __('(0; 0) nuqta aylana ichidami? Hisoblang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function irrationalEquation(): array
    {
        return [
            'controls' => [
                self::range('a', 'a', -3, 6, 1, 3),
                self::range('b', 'b', -4, 4, 1, -3),
                self::toggle('shadow', __('Kvadratga oshirilgan tenglama: −√(x + a)'), true),
            ],
            'readouts' => ['real' => __('Haqiqiy ildiz'), 'fake' => __('Chet ildiz')],
            'labels' => [
                'title' => __('Nega tekshirish shart?'),
                'note' => __("Kvadratga oshirganda −√ shoxi ham qo'shiladi: qizg'ish chiziq bilan kesishish chet ildizdir."),
                'none' => __("yo'q"),
            ],
            'theory' => __("Ildizdan qutulish uchun ikki tomon kvadratga oshiriladi, lekin bunda yangi ildizlar paydo bo'lishi mumkin. Shuning uchun topilgan har bir ildiz dastlabki tenglamaga qo'yib tekshiriladi."),
            'formula' => '√f(x) = g(x)  ⇔  f(x) = g²(x),  g(x) ≥ 0',
            'tasks' => [
                __('√(x + 3) = x − 3 ni yeching.'),
                __("Qaysi a, b da yechim yo'q?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function parallelLines(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Kesuvchi burchagi'), 25, 155, 1, 60, '°'),
                self::range('tilt', __("Ikkinchi chiziq og'ishi"), -20, 20, 1, 0, '°'),
            ],
            'readouts' => ['first' => __('1-burchak'), 'second' => __('Mos burchak'), 'sum' => __("Ichki bir tomonli burchaklar yig'indisi"), 'state' => __('Xulosa')],
            'labels' => [
                'title' => __('Bir xil rang — teng burchaklar'),
                'notes' => ['main' => __("Og'ish 0° bo'lsa, mos burchaklar teng, bir tomonli burchaklar yig'indisi 180°. Og'dirsangiz, tenglik buziladi — chiziqlar parallel emas.")],
                'parts' => [],
                'yes' => __('parallel'),
                'no' => __('parallel emas'),
            ],
            'theory' => __("Parallellik alomatlari: mos burchaklar teng, yoki ichki almashinuvchi burchaklar teng, yoki ichki bir tomonli burchaklar yig'indisi 180° bo'lsa, to'g'ri chiziqlar parallel."),
            'formula' => '∠1 = ∠5,  ∠4 + ∠5 = 180°',
            'tasks' => [
                __("Ichki almashinuvchi burchaklarni ko'rsating."),
                __("Bitta burchak 70° bo'lsa, qolgan yettitasini toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function triangleCenters(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Chiziqlar'), ['median' => __('Medianalar'), 'bisector' => __('Bissektrisalar'), 'height' => __('Balandliklar'), 'middle' => __("O'rta perpendikulyarlar")], 'median'),
                self::range('x', __("C uchi: chap-o'ng"), -4, 4, 0.1, 0.8),
                self::range('y', __('C uchi: balandlik'), 1.5, 5, 0.1, 4),
            ],
            'readouts' => ['type' => __('Uchburchak turi'), 'where' => __('Nuqta joylashuvi')],
            'labels' => [
                'title' => __('Uchta chiziq — bitta nuqta'),
                'notes' => ['main' => __("C uchini suring: kesishish nuqtasi doim bitta bo'lib qoladi.")],
                'parts' => [],
                'types' => [__("o'tkir burchakli"), __("to'g'ri burchakli"), __("o'tmas burchakli")],
                'in' => __('ichkarida'),
                'out' => __('tashqarisida'),
                'on' => __('chegarasida'),
            ],
            'theory' => __("Medianalar nuqtasi — og'irlik markazi, medianani uchidan boshlab 2 : 1 nisbatda bo'ladi. Bissektrisalar nuqtasi — ichki aylana markazi, o'rta perpendikulyarlarniki — tashqi aylana markazi. Balandliklar kesishgan nuqta — ortomarkaz."),
            'formula' => null,
            'tasks' => [
                __('Qaysi nuqtalar uchburchak tashqarisiga chiqa oladi?'),
                __('Karton uchburchakni barmoqda muvozanatlang: qaysi nuqta?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function polygonAngles(): array
    {
        return [
            'controls' => [
                self::range('n', __('Tomonlar soni n'), 3, 12, 1, 6),
                self::toggle('outer', __('Tashqi burchaklar'), true),
            ],
            'readouts' => [
                'parts' => __('Uchburchaklar'),
                'inner' => __("Ichki burchaklar yig'indisi"),
                'one' => __('Bitta ichki burchak (muntazam)'),
                'outerSum' => __("Tashqi burchaklar yig'indisi"),
            ],
            'labels' => [
                'title' => __('n − 2 ta uchburchak'),
                'notes' => ['main' => __("Bitta uchidan chiqqan diagonallar qavariq n-burchakni n − 2 ta uchburchakka bo'ladi, har birida 180°.")],
                'parts' => [],
            ],
            'theory' => __("Tashqi burchaklar yig'indisi tomonlar soniga bog'liq emas — doim 360°: ko'pburchak bo'ylab aylanib chiqsangiz, bir marta to'liq burilasiz."),
            'formula' => 'S = 180°·(n − 2)',
            'tasks' => [
                __("Ichki burchagi 150° bo'lgan muntazam ko'pburchakning nechta tomoni bor?"),
                __("Nega polni muntazam beshburchak bilan qoplab bo'lmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sphereParts(): array
    {
        return [
            'controls' => [
                self::choice('piece', __("Bo'lak"), ['segment' => __('Shar segmenti'), 'sector' => __('Shar sektori'), 'ball' => __('Butun shar')], 'segment'),
                self::range('r', __('Radius R'), 1.5, 3, 0.1, 3),
                self::range('part', __('Segment balandligi, R dan %'), 20, 180, 5, 70, '%'),
            ],
            'readouts' => ['volume' => __("Bo'lak hajmi"), 'whole' => __('Shar hajmi'), 'cut' => __('Kesim radiusi'), 'area' => __('Sfera yuzi')],
            'labels' => ['title' => __('Sharning har qanday kesimi — doira'), 'notes' => ['main' => __("Markazdan o'tgan kesim (h = R) eng katta doira bo'ladi.")], 'parts' => []],
            'theory' => __('Arximed sharning hajmi unga tashqi chizilgan silindr hajmining 2/3 qismi ekanini isbotlagan. Sfera yuzi katta doira yuzidan 4 marta katta.'),
            'formula' => 'V = 4/3·πR³,  S = 4πR²,  Vₛ = πh²(R − h/3)',
            'tasks' => [
                __('h = R da segment hajmi sharning qancha qismi?'),
                __('Radius 2 marta oshsa, hajm necha marta oshadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function truncatedPyramid(): array
    {
        return [
            'controls' => [
                self::range('n', __('Asos tomonlari (24 — konus)'), 3, 24, 1, 4),
                self::range('low', __('Pastki radius R'), 1, 3, 0.1, 2.5),
                self::range('top', __('Yuqori radius r'), 0, 3, 0.1, 1.2),
                self::range('h', __('Balandlik h'), 1, 5, 0.1, 3),
            ],
            'readouts' => ['volume' => __('Hajm'), 'slant' => __('Apofema (yasovchi)'), 'side' => __('Yon sirt yuzi')],
            'labels' => [
                'title' => __('r = 0 — piramida, r = R — prizma'),
                'notes' => ['main' => __('Shaffof qism — kesib tashlangan uch. Bitta formula uch jismni ham qamrab oladi.')],
                'parts' => [],
            ],
            'theory' => __("Kesik piramida hajmi butun piramidadan kesilgan kichik piramida ayirmasiga teng. Asoslar o'xshash ko'pburchaklar, shuning uchun ularning yuzi nisbat kvadratiga proporsional."),
            'formula' => 'V = h/3·(S₁ + √(S₁S₂) + S₂)',
            'tasks' => [
                __('r = 0 da formula nimaga aylanadi?'),
                __('Chelak hajmini shu formula bilan hisoblang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function geometricTransforms(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Almashtirish turi'), ['shift' => __("Parallel ko'chirish"), 'turn' => __('Burish'), 'axis' => __("O'q simmetriyasi"), 'point' => __('Markaziy simmetriya'), 'scale' => __('Gomotetiya')], 'turn'),
                self::range('amount', __('Miqdori'), 0, 100, 1, 60, '%'),
            ],
            'readouts' => ['rule' => __('Qoida'), 'same' => __('Masofa saqlanadimi'), 'facing' => __("Aylanish yo'nalishi")],
            'labels' => [
                'title' => __("Ko'k — asl, sariq — natija"),
                'notes' => ['main' => __("Harakatda shakl teng shaklga o'tadi, gomotetiyada esa o'xshash shaklga.")],
                'parts' => [],
                'yes' => __('ha: harakat'),
                'no' => __("yo'q: o'xshashlik"),
                'keep' => __('saqlanadi'),
                'flip' => __("ko'zgudagidek almashadi"),
            ],
            'theory' => __("Harakat masofani saqlaydi: ko'chirish, burish va simmetriyalar. Markaziy simmetriya — 180° ga burish. Gomotetiya burchaklarni saqlaydi, uzunliklarni k marta o'zgartiradi."),
            'formula' => 'X′ = O + k·OX',
            'tasks' => [
                __("Ikki o'q simmetriyasini ketma-ket bajarsangiz nima chiqadi?"),
                __('Registon naqshlarida qaysi simmetriyalar bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function radianMeasure(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Burchak'), 5, 360, 1, 57, '°'),
                self::range('r', __('Radius'), 1, 3, 0.1, 2.4),
            ],
            'readouts' => ['rad' => __('Radianda'), 'pi' => __('π orqali'), 'arc' => __('Yoy uzunligi'), 'area' => __('Sektor yuzi')],
            'labels' => [
                'title' => __('1 radian — yoyi radiusga teng burchak'),
                'notes' => ['main' => __("Har rangli bo'lak uzunligi bitta radius. To'liq aylanaga 2π ≈ 6,28 tasi sig'adi.")],
                'parts' => [],
            ],
            'theory' => __("Radian radiusga bog'liq emas: r oshsa, yoy ham shuncha oshadi. Radianda yoy va sektor formulalari sodda bo'ladi."),
            'formula' => 'l = r·α,  S = r²α / 2,  180° = π',
            'tasks' => [
                __('90°, 60°, 45° ni radianga aylantiring.'),
                __('1 radian necha gradus?'),
            ],
        ];
    }
}
