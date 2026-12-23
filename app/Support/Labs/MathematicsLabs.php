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
}
