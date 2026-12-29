<?php

namespace App\Support\Labs;

/**
 * 5–11-sinf matematika darsligidagi qoida, shakl va masalalarga oid laboratoriyalar.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait MathematicsCourseLabs
{
    /**
     * @return Lab
     */
    private static function placeValue(): array
    {
        return [
            'controls' => [
                self::range('number', __('Natural son'), 0, 9999, 1, 2436, ''),
            ],
            'readouts' => ['sum' => __("Xona qo'shiluvchilari"), 'count' => __('Raqamlar soni'), 'next' => __('Keyingi natural son')],
            'labels' => [
                'places' => [__('minglar'), __('yuzlar'), __("o'nlar"), __('birlar')],
                'note' => __("Har 10 ta birlik bitta o'nlikni, 10 ta o'nlik bitta yuzlikni beradi."),
                'zero' => __("Nol natural son emas, u hech narsa yo'qligini bildiradi."),
            ],
            'theory' => __("O'nli sanoq sistemasida o'nta raqam bor. Raqamning qiymati uning xonasiga bog'liq: har bir xona o'ngdagisidan 10 marta katta."),
            'formula' => '3405 = 3·1000 + 4·100 + 0·10 + 5',
            'tasks' => [__("305 sonini yig'ing: nol nimani bildiradi?"), __("999 dan keyin nechta xona o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function segmentTriangle(): array
    {
        return [
            'controls' => [
                self::choice('figure', __('Shakl'), ['segment' => __('Kesma shakli'), 'triangle' => __('Uchburchak')], 'triangle'),
                self::choice('unit', __("O'lchov birligi"), ['cm' => __('Santimetr'), 'mm' => __('Millimetr')], 'cm'),
            ],
            'readouts' => ['sides' => __('Tomonlar uzunligi'), 'total' => __('Umumiy uzunlik')],
            'labels' => [
                'hint' => __('Nuqtalarni suring'),
                'notes' => ['segment' => __('Kesmaning ikki uchi bor: A va B.'), 'triangle' => __("Perimetr — uchta tomon uzunliklarining yig'indisi.")],
            ],
            'theory' => __("Kesma ikki nuqta orasidagi to'g'ri chiziq bo'lagi, uning uzunligi bor. Bir to'g'ri chiziqda yotmagan uch nuqtani kesmalar bilan tutashtirsak, uchburchak hosil bo'ladi."),
            'formula' => 'P = AB + BC + CA',
            'tasks' => [__("Perimetri taxminan 20 cm bo'lgan uchburchak yasang."), __("Bitta tomon qolgan ikkitasi yig'indisidan katta bo'la oladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lineRayPlane(): array
    {
        return [
            'controls' => [
                self::choice('figure', __('Shakl turi'), ['line' => __("To'g'ri chiziq"), 'ray' => __('Nur'), 'segment' => __('Kesma shakli'), 'plane' => __('Yarimtekislik')], 'line'),
                self::range('angle', __('Chiziq qiyaligi'), -60, 60, 5, 15, '°'),
            ],
            'readouts' => ['ends' => __('Kesma uchlari'), 'length' => __('Uzunligi'), 'sign' => __('Belgilanishi')],
            'labels' => [
                'ends' => ['line' => __("yo'q"), 'ray' => __('bitta: A'), 'segment' => __('ikkita: A va B'), 'plane' => __('chegarasi — AB')],
                'finite' => __("o'lchanadi"),
                'infinite' => __('cheksiz uzun'),
                'notes' => [
                    'line' => __("Ikki nuqtadan faqat bitta to'g'ri chiziq o'tadi."),
                    'ray' => __('Nur A nuqtadan boshlanib, bir tomonga cheksiz ketadi.'),
                    'segment' => __("Kesma A va B orasida, uni chizg'ich bilan o'lchash mumkin."),
                    'plane' => __("C va D nuqtalar AB chizig'ining turli tomonlarida yotadi."),
                ],
            ],
            'theory' => __("To'g'ri chiziqning boshi ham, oxiri ham yo'q. Nurning boshi bor, oxiri yo'q. Kesmaning ikkala uchi bor. To'g'ri chiziq tekislikni ikkita yarimtekislikka ajratadi."),
            'formula' => null,
            'tasks' => [__("Ikki nuqta orqali nechta to'g'ri chiziq o'tadi?"), __('C va D nuqtalar bir yarimtekislikdami?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function numberRay(): array
    {
        return [
            'controls' => [
                self::range('point', __("Nuqtaning o'rni"), 0, 50, 1, 17, ''),
                self::choice('step', __('Birlik kesma'), [1 => '1', 5 => '5', 10 => '10', 20 => '20'], '10'),
            ],
            'readouts' => ['point' => __('Nuqta koordinatasi'), 'mark' => __("Bo'linma qiymati"), 'left' => __('Shkala oxirigacha')],
            'labels' => ['note' => __("O'ngroqdagi nuqtaga kattaroq son mos keladi.")],
            'theory' => __("Sonlar nurining boshi O nuqta, unga 0 mos keladi. Birlik kesmani ketma-ket qo'yib, sonlar belgilanadi. Shkalada ikki qo'shni chiziqcha orasi bo'linma qiymati deyiladi."),
            'formula' => 'A(x)',
            'tasks' => [__("Bo'linma qiymatini o'zgartirib, spidometrni o'qing."), __("Nuqta ikki son o'rtasida tursa, qiymatini qanday topasiz?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function numberComparison(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Sonlar turi'), ['natural' => __('Natural'), 'decimal' => __("O'nli kasr")], 'natural'),
                self::range('a', __('Birinchi son (raqamlari)'), 0, 9999, 1, 2475, ''),
                self::range('b', __('Ikkinchi son (raqamlari)'), 0, 9999, 1, 2439, ''),
            ],
            'readouts' => ['answer' => __('Taqqoslash natijasi'), 'gap' => __('Orasidagi farq')],
            'labels' => [
                'same' => __('Hamma xonalar bir xil — sonlar teng.'),
                'notes' => [
                    'natural' => __('Birinchi farq qilgan raqam javobni beradi, keyingilariga qaralmaydi.'),
                    'decimal' => __('Vergul ostiga vergul yozib, xonama-xona solishtiramiz.'),
                ],
            ],
            'theory' => __("Raqamlari ko'p natural son katta. Raqamlar soni teng bo'lsa, chapdan birinchi farq qilgan xona hal qiladi. O'nli kasrlarda avval butun qism, keyin o'ndan, yuzdan birlar solishtiriladi."),
            'formula' => null,
            'tasks' => [__('2 raqam bilan farq qiladigan sonlarni solishtiring.'), __('3.5 va 3.50 tengmi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function additionLaws(): array
    {
        return [
            'controls' => [
                self::choice('law', __("Qo'shish xossasi"), ['swap' => __("O'rin almashtirish qonuni"), 'group' => __('Guruhlash qonuni')], 'swap'),
                self::range('a', __("Birinchi qo'shiluvchi"), 1, 12, 1, 7, ''),
                self::range('b', __("Ikkinchi qo'shiluvchi"), 1, 12, 1, 4, ''),
                self::range('c', __("Uchinchi qo'shiluvchi"), 1, 12, 1, 6, '', ['law' => ['group']]),
            ],
            'readouts' => ['first' => __('Birinchi tartib'), 'second' => __('Ikkinchi tartib')],
            'labels' => [
                'notes' => ['swap' => __("Bo'laklar joyini almashtirdi, umumiy uzunlik esa o'sha."), 'group' => __("Qavs qaysi juftni birinchi qo'shishni ko'rsatadi.")],
            ],
            'theory' => __("Qo'shiluvchilar o'rni almashsa ham, ularni turlicha guruhlasak ham yig'indi o'zgarmaydi. Bu xossalar og'zaki hisobni osonlashtiradi: 27 + 58 + 3 = 30 + 58."),
            'formula' => 'a + b = b + a; (a + b) + c = a + (b + c)',
            'tasks' => [__('7 + 8 + 3 ni qulay usulda hisoblang.'), __("Ayirishda ham o'rin almashtirish mumkinmi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function columnArithmetic(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Arifmetik amal'), ['plus' => __("Qo'shish amali"), 'minus' => __('Ayirish')], 'minus'),
                self::choice('kind', __('Sonlar turi'), ['natural' => __('Natural'), 'decimal' => __("O'nli kasr")], 'natural'),
                self::range('a', __('Birinchi son (raqamlari)'), 0, 9999, 1, 5243, ''),
                self::range('b', __('Ikkinchi son (raqamlari)'), 0, 9999, 1, 1768, ''),
            ],
            'readouts' => ['answer' => __('Hisoblash natijasi'), 'check' => __("Tekshirib ko'rish")],
            'labels' => [
                'decimal' => __("Vergul ostiga vergul qo'yib, natural sonlardek hisoblaymiz."),
                'notes' => ['plus' => __("Qizil 1 — keyingi xonaga o'tgan o'nlik."), 'minus' => __('Qizil nuqta — shu xonadan bitta birlik qarz olingan.')],
            ],
            'theory' => __("Sonlar xonalari bir-birining ostiga yoziladi va o'ngdan boshlab hisoblanadi. Yig'indi 10 dan oshsa, bitta birlik keyingi xonaga o'tadi. Ayirishda yetmasa, keyingi xonadan bitta qarz olinadi. O'nli kasrlarda vergul vergul ostida turadi."),
            'formula' => 'a − b = c, c + b = a',
            'tasks' => [__('1000 − 1 da nechta qarz olinadi?'), __("Ayirishni qo'shish bilan tekshiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function letterExpressions(): array
    {
        return [
            'controls' => [
                self::range('x', __('Harfning qiymati x'), 0, 5, 1, 3, ''),
                self::range('a', __("Ko'paytuvchi a"), 1, 9, 1, 4, ''),
                self::range('b', __("Qo'shiluvchi b"), -9, 9, 1, 5, ''),
            ],
            'readouts' => ['expression' => __('Harfli ifoda'), 'step' => __('Birinchi amal'), 'value' => __('Ifodaning qiymati')],
            'labels' => ['note' => __("Avval ko'paytirish, keyin qo'shish bajariladi.")],
            'theory' => __("Harfli ifodada harf o'rniga turli sonlar qo'yish mumkin. Har bir son uchun ifoda o'z qiymatiga ega bo'ladi. Harflar bilan qoidalar va formulalar qisqa yoziladi."),
            'formula' => 'a · x + b',
            'tasks' => [__("Ifoda qiymati 17 bo'lishi uchun x nechaga teng?"), __("Bitta daftar x so'm bo'lsa, 4 ta daftar va 500 so'mlik ruchka necha so'm?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function multiplicationArray(): array
    {
        return [
            'controls' => [
                self::range('rows', __('Qatorlar soni'), 1, 12, 1, 4, ''),
                self::range('columns', __('Qatordagi nuqtalar'), 1, 12, 1, 7, ''),
            ],
            'readouts' => ['product' => __("Ko'paytma"), 'sum' => __("Yig'indi ko'rinishida"), 'swap' => __("O'rin almashtirilsa")],
            'labels' => ['note' => __("Jadval burilsa ham, nuqtalar soni o'zgarmaydi.")],
            'theory' => __("Ko'paytirish — bir xil qo'shiluvchilarni qo'shish. 4 qatorda 6 tadan nuqta bo'lsa, jami 4 · 6 = 24. Jadvalni bursak, 6 qatorda 4 tadan bo'ladi, soni esa o'zgarmaydi."),
            'formula' => 'a · b = b · a, (a · b) · c = a · (b · c)',
            'tasks' => [__("Ko'paytma 36 bo'ladigan juftliklarni toping."), __("Songa 1 va 0 ni ko'paytirsak nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function distributiveLaw(): array
    {
        return [
            'controls' => [
                self::range('a', __("Umumiy ko'paytuvchi a"), 1, 9, 1, 5, ''),
                self::range('b', __("Birinchi qo'shiluvchi b"), 1, 10, 1, 8, ''),
                self::range('c', __("Ikkinchi qo'shiluvchi c"), 1, 10, 1, 3, ''),
            ],
            'readouts' => ['left' => __('Qavs bilan'), 'right' => __('Qavssiz')],
            'labels' => ['note' => __("Kichik to'rtburchaklar yuzi yig'indisi katta to'rtburchak yuziga teng.")],
            'theory' => __("Sonni yig'indiga ko'paytirish uchun uni har bir qo'shiluvchiga ko'paytirib, natijalarni qo'shish mumkin. Shu tufayli 7 · 12 = 7 · 10 + 7 · 2 deb og'zaki hisoblaymiz."),
            'formula' => 'a · (b + c) = a · b + a · c',
            'tasks' => [__("6 · 14 ni og'zaki hisoblang."), __("8 · 7 + 8 · 3 ni qisqa yo'l bilan toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function divisionSharing(): array
    {
        return [
            'controls' => [
                self::range('total', __('Olmalar soni'), 1, 60, 1, 24, ''),
                self::range('groups', __('Savatlar soni'), 1, 9, 1, 6, ''),
                self::button('again', __('Qayta taqsimlash')),
            ],
            'readouts' => ['quotient' => __("Bo'linma"), 'rest' => __('Qoldiq'), 'check' => __("Tekshirib ko'rish")],
            'labels' => ['word' => __('qoldiq'), 'even' => __("Qoldiqsiz bo'lindi: har bir savatda bir xil."), 'rest' => __('Qizil olmalar yetmadi — ular qoldiq.')],
            'theory' => __("Bo'lish — teng taqsimlash. Hamma narsa teng bo'linmasa, qoldiq qoladi. Qoldiq har doim bo'luvchidan kichik."),
            'formula' => 'a = b · q + r, r < b',
            'tasks' => [__("30 ni qaysi sonlarga qoldiqsiz bo'lish mumkin?"), __("5 ga bo'lganda qanday qoldiqlar chiqishi mumkin?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function likeTerms(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi x li had'), -8, 8, 1, 3, ''),
                self::range('b', __('Ikkinchi x li had'), -8, 8, 1, 4, ''),
                self::range('c', __('Birinchi son'), -8, 8, 1, 5, ''),
                self::range('d', __('Ikkinchi son'), -8, 8, 1, 2, ''),
            ],
            'readouts' => ['before' => __('Berilgan ifoda'), 'after' => __('Soddalashgan ifoda'), 'check' => __('x = 2 da qiymati')],
            'labels' => ['note' => __("Uzun plitka — x, kichigi — 1. Ular har xil, shuning uchun qo'shilmaydi.")],
            'theory' => __("Harfiy qismi bir xil hadlar o'xshash hadlar deyiladi. Ularni ixchamlash uchun koeffitsiyentlar qo'shiladi. Qarama-qarshi ishorali plitkalar bir-birini yo'qotadi."),
            'formula' => 'ax + bx = (a + b)x',
            'tasks' => [__("3x va 3 ni qo'shib 6x deyish mumkinmi?"), __('5x − 5x nimaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function squareCube(): array
    {
        return [
            'controls' => [
                self::choice('power', __("Daraja ko'rsatkichi"), ['square' => __('Kvadrat n²'), 'cube' => __('Kub n³')], 'square'),
                self::range('n', __('Darajaning asosi n'), 1, 7, 1, 5, ''),
            ],
            'readouts' => ['square' => __('Kvadrati'), 'cube' => __('Kubi'), 'sum' => __("Ko'paytma ko'rinishida")],
            'labels' => ['notes' => ['square' => __('n qator, har birida n ta katak.'), 'cube' => __('n qavat, har birida n² ta kubcha.')]],
            'theory' => __("Bir xil ko'paytuvchilar ko'paytmasi daraja deb yoziladi. Ikkinchi daraja kvadrat, uchinchi daraja kub deyiladi, chunki ular shu shakllarning yuzi va hajmini beradi."),
            'formula' => 'n² = n · n, n³ = n · n · n',
            'tasks' => [__("Kvadrati 81 bo'lgan sonni toping."), __('2³ va 3² dan qaysi biri katta?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function operationOrder(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Misol turi'), ['plain' => __('Qavssiz'), 'bracket' => __('Qavsli'), 'power' => __('Darajali')], 'plain'),
                self::range('a', __('Birinchi son'), 1, 12, 1, 8, ''),
                self::range('b', __('Ikkinchi son'), 1, 9, 1, 3, ''),
                self::range('c', __('Uchinchi son'), 1, 9, 1, 4, ''),
                self::range('d', __("To'rtinchi son"), 1, 9, 1, 5, ''),
            ],
            'readouts' => ['value' => __('Misol javobi'), 'actions' => __('Amallar soni')],
            'labels' => [
                'notes' => [
                    'plain' => __("Ko'paytirish qo'shishdan oldin bajariladi."),
                    'bracket' => __('Qavs ichidagi amal har doim birinchi.'),
                    'power' => __("Avval darajaga ko'tariladi, keyin ko'paytiriladi."),
                ],
            ],
            'theory' => __("Avval qavs ichidagi amallar, keyin daraja, so'ng ko'paytirish va bo'lish, oxirida qo'shish va ayirish bajariladi. Bir bosqichdagi amallar chapdan o'ngga bajariladi."),
            'formula' => '( ) → aⁿ → · : → + −',
            'tasks' => [__("Qavs qo'yilsa, javob qanday o'zgaradi?"), __('2 + 2 · 2 nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function protractor(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Burchak kattaligi'), 0, 180, 1, 60, '°'),
                self::toggle('tool', __("Transportirni ko'rsatish"), true),
            ],
            'readouts' => ['angle' => __("O'lchangan burchak"), 'type' => __('Burchak turi'), 'rest' => __('Yoyiq burchakkacha')],
            'labels' => [
                'types' => [__('nol burchak'), __("o'tkir burchak"), __("to'g'ri burchak (90°)"), __("o'tmas burchak"), __('yoyiq burchak')],
                'notes' => [
                    __('Ikki nur ustma-ust tushdi.'),
                    __('90° dan kichik burchak.'),
                    __('Daftar burchagi shunday.'),
                    __('90° dan katta, 180° dan kichik.'),
                    __("Nurlar bitta to'g'ri chiziq hosil qildi."),
                ],
            ],
            'theory' => __("Bir nuqtadan chiqqan ikki nur burchak hosil qiladi. O'tkir burchak 90° dan kichik, to'g'ri burchak 90°, o'tmas burchak 90° bilan 180° orasida, yoyiq burchak 180°. Burchak transportir bilan o'lchanadi."),
            'formula' => '0° < α < 90°',
            'tasks' => [__('Soat 3:00 da millari qanday burchak hosil qiladi?'), __('135° li burchak chizing.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rectangleArea(): array
    {
        return [
            'controls' => [
                self::range('a', __("To'rtburchak bo'yi a"), 1, 12, 1, 8, 'cm'),
                self::range('b', __("To'rtburchak eni b"), 1, 10, 1, 5, 'cm'),
            ],
            'readouts' => ['perimeter' => __('Perimetr'), 'area' => __('Yuza')],
            'labels' => [
                'square' => __('Kvadrat shakli'),
                'rectangle' => __("To'g'ri to'rtburchak"),
                'note' => __("Perimetr santimetrda, yuza kvadrat santimetrda o'lchanadi."),
            ],
            'theory' => __("Perimetr shakl chegarasining uzunligi, yuza esa ichiga sig'gan birlik kvadratlar soni. Kvadratning hamma tomonlari teng: P = 4a, S = a²."),
            'formula' => 'P = 2(a + b), S = a · b',
            'tasks' => [__("Yuzi 24 cm² bo'lgan hamma to'rtburchaklarni toping."), __("Perimetri 20 cm bo'lganlardan qaysi birining yuzi eng katta?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function areaUnits(): array
    {
        return [
            'controls' => [
                self::choice('unit', __("Boshlang'ich birlik"), ['cm' => __('cm²'), 'dm' => __('dm²'), 'm' => __('m²'), 'ar' => __('ar (sotix)'), 'ha' => __('gektar')], 'm'),
            ],
            'readouts' => ['side' => __('Kichik va katta tomon'), 'metres' => __('Kichik kvadrat'), 'inside' => __('Katta kvadratda')],
            'labels' => [
                'units' => [__('cm²'), __('dm²'), __('m²'), __('ar'), __('gektar'), __('km²')],
                'sides' => [__('1 cm → 10 cm'), __('10 cm → 1 m'), __('1 m → 10 m'), __('10 m → 100 m'), __('100 m → 1 km')],
                'notes' => [
                    __('1 cm² — tirnoqdek, 1 dm² — kaftdek joy.'),
                    __("1 m² ga bitta parta sig'adi."),
                    __("1 ar — tomoni 10 m bo'lgan kvadrat, uni sotix ham deyishadi."),
                    __('1 gektar futbol maydonidan biroz kattaroq.'),
                    __("1 km² ga 100 gektar sig'adi."),
                ],
            ],
            'theory' => __("Kvadrat tomoni 10 marta oshsa, yuzi 100 marta oshadi. Yer maydonlari ar (sotix) va gektarda o'lchanadi: 1 ar = 100 m², 1 ha = 100 ar = 10 000 m²."),
            'formula' => '1 ha = 100 ar = 10 000 m²',
            'tasks' => [__('1 gektarda necha kvadrat metr bor?'), __('6 sotix hovli necha m²?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function boxVolume(): array
    {
        return [
            'controls' => [
                self::range('a', __("Quti bo'yi a"), 1, 7, 1, 5, 'cm'),
                self::range('b', __('Quti eni b'), 1, 7, 1, 3, 'cm'),
                self::range('c', __('Quti balandligi c'), 1, 6, 1, 4, 'cm'),
            ],
            'readouts' => ['volume' => __('Jism hajmi'), 'layer' => __('Bir qavatdagi kubchalar'), 'surface' => __('Sirt yuzi')],
            'labels' => ['cube' => __('Kub'), 'box' => __('Parallelepiped'), 'note' => __("Bir qavatdagi kubchalar sonini qavatlar soniga ko'paytiramiz.")],
            'theory' => __("Hajm jism ichiga sig'gan birlik kubchalar soni. Bitta qavatda a · b ta kubcha, c ta qavatda a · b · c ta. Kubda hamma qirralar teng: V = a³."),
            'formula' => 'V = a · b · c',
            'tasks' => [__("Hajmi 24 cm³ bo'lgan qutilarni toping."), __('Hamma qirralar 2 marta oshsa, hajm necha marta oshadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function volumeUnits(): array
    {
        return [
            'controls' => [
                self::range('litres', __('Suv hajmi'), 0.5, 5, 0.5, 1, 'l'),
            ],
            'readouts' => ['dm' => __('Kub detsimetrda'), 'cm' => __('Kub santimetrda'), 'm' => __('Kub metrda')],
            'labels' => ['note' => __('Har bir qavatda 100 ta kubcha, 10 qavatda 1000 ta.')],
            'theory' => __("Qirrasi 1 dm bo'lgan kubga 1000 ta cm³ kubcha yoki 1 litr suv sig'adi. 1 m³ = 1000 dm³ = 1000 litr."),
            'formula' => '1 l = 1 dm³ = 1000 cm³',
            'tasks' => [__('1 m³ li bakka nechta 5 litrli idish ketadi?'), __('250 ml necha cm³?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionParts(): array
    {
        return [
            'controls' => [
                self::range('bottom', __("Teng bo'laklar soni"), 1, 12, 1, 8, ''),
                self::range('top', __("Olingan bo'laklar"), 0, 12, 1, 3, ''),
            ],
            'readouts' => ['fraction' => __('Olingan qism'), 'rest' => __('Qolgan qism'), 'share' => __('Foizda')],
            'labels' => [
                'top' => __("surat: nechta bo'lak olindi"),
                'bottom' => __("maxraj: nechta teng bo'lak"),
                'whole' => __("Hamma bo'lak olindi — bu bitta butun."),
                'note' => __("Bo'laklar albatta teng bo'lishi kerak."),
            ],
            'theory' => __("Butun teng bo'laklarga bo'linganda har biri ulush deyiladi. Kasrning maxraji butun nechta teng bo'lakka bo'linganini, surati nechta bo'lak olinganini ko'rsatadi."),
            'formula' => 'a / b',
            'tasks' => [__("1/2 ga teng bo'lgan boshqa kasrlarni toping."), __("Bo'laklar soni oshsa, bitta bo'lak kattalashadimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function mixedNumbers(): array
    {
        return [
            'controls' => [
                self::range('top', __('Kasrning surati'), 1, 24, 1, 11, ''),
                self::range('bottom', __('Kasrning maxraji'), 1, 10, 1, 4, ''),
            ],
            'readouts' => ['kind' => __('Kasr turi'), 'mixed' => __('Aralash son'), 'division' => __("Suratni maxrajga bo'lish")],
            'labels' => [
                'proper' => __("to'g'ri kasr"),
                'improper' => __("noto'g'ri kasr"),
                'notes' => [
                    __("Kasr 1 dan kichik: bitta doira ham to'lmadi."),
                    __('Yashil doiralar — butun qism, qovoqrangi — kasr qism.'),
                    __("Surat maxrajga qoldiqsiz bo'lindi: natural son."),
                ],
            ],
            'theory' => __("Surati maxrajidan kichik kasr to'g'ri, teng yoki katta bo'lsa noto'g'ri kasr deyiladi. Noto'g'ri kasrdan butun qismini ajratsak, aralash son hosil bo'ladi."),
            'formula' => '11/4 = 2 3/4',
            'tasks' => [__('17/5 ni aralash songa aylantiring.'), __("Qaysi kasrlar natural songa teng bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionComparison(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi surat'), 1, 12, 1, 5, ''),
                self::range('b', __('Birinchi maxraj'), 2, 12, 1, 8, ''),
                self::range('c', __('Ikkinchi surat'), 1, 12, 1, 3, ''),
                self::range('d', __('Ikkinchi maxraj'), 2, 12, 1, 8, ''),
            ],
            'readouts' => ['answer' => __('Taqqoslash natijasi'), 'common' => __('Umumiy maxraj'), 'same' => __('Umumiy maxrajda')],
            'labels' => [
                'sameBottom' => __("Bo'laklar bir xil kattalikda: ko'p olingani katta."),
                'sameTop' => __("Bo'laklar soni teng: yirikroq bo'laklisi katta."),
                'note' => __("Ikkala tasma bir xil mayda bo'laklarga bo'lindi."),
            ],
            'theory' => __("Maxrajlari bir xil kasrlardan surati kattasi katta. Suratlari bir xil bo'lsa, maxraji kichigi katta. Boshqa hollarda kasrlar umumiy maxrajga keltiriladi."),
            'formula' => 'a/b = (a · m) / (b · m)',
            'tasks' => [__('3/4 va 5/6 ni solishtiring.'), __('1/3 va 1/5 dan qaysi biri katta, nega?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionAddition(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Kasrlar ustida amal'), ['plus' => __("Qo'shish amali"), 'minus' => __('Ayirish')], 'plus'),
                self::range('a', __('Birinchi surat'), 1, 12, 1, 3, ''),
                self::range('b', __('Birinchi maxraj'), 2, 12, 1, 8, ''),
                self::range('c', __('Ikkinchi surat'), 1, 12, 1, 2, ''),
                self::range('d', __('Ikkinchi maxraj'), 2, 12, 1, 8, ''),
            ],
            'readouts' => ['common' => __('Umumiy maxraj'), 'steps' => __('Umumiy maxrajda hisob'), 'answer' => __('Qisqartirilgan javob')],
            'labels' => ['same' => __("Bo'laklar bir xil, faqat sonini hisoblaymiz."), 'note' => __("Bo'laklar har xil edi, umumiy maxrajda bir xil bo'ldi.")],
            'theory' => __("Maxrajlari bir xil kasrlarda suratlar qo'shiladi yoki ayiriladi, maxraj o'zgarmaydi. Maxrajlar har xil bo'lsa, avval kasrlar umumiy maxrajga keltiriladi."),
            'formula' => 'a/m ± c/m = (a ± c)/m',
            'tasks' => [__('1/2 + 1/3 ni hisoblang.'), __("Nega maxrajlar qo'shilmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionTimesWhole(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Kasr ustida amal'), ['times' => __("Ko'paytirish"), 'divide' => __("Bo'lish")], 'times'),
                self::range('top', __('Kasrning surati'), 1, 6, 1, 2, ''),
                self::range('bottom', __('Kasrning maxraji'), 2, 10, 1, 7, ''),
                self::range('number', __('Natural son'), 2, 6, 1, 3, ''),
            ],
            'readouts' => ['answer' => __('Hisoblash natijasi'), 'short' => __('Qisqartirilgani')],
            'labels' => [
                'notes' => [
                    'times' => __("Kasr bir necha marta takrorlandi va bitta tasmaga yig'ildi."),
                    'divide' => __("Olingan qism teng bo'laklarga kesildi, bittasi — javob."),
                ],
            ],
            'theory' => __("Kasrni natural songa ko'paytirishda surat shu songa ko'paytiriladi. Bo'lishda maxraj ko'paytiriladi: bo'laklar maydalashadi."),
            'formula' => 'a/b · n = an/b, a/b : n = a/(bn)',
            'tasks' => [__('2/3 · 6 nechaga teng?'), __("Yarim tortni 4 kishiga bo'lsak, har biriga qancha tegadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionOfNumber(): array
    {
        return [
            'controls' => [
                self::choice('task', __('Masala turi'), ['part' => __('Qismini topish'), 'whole' => __('Butunni topish')], 'part'),
                self::range('bottom', __('Kasrning maxraji'), 2, 10, 1, 5, ''),
                self::range('top', __('Kasrning surati'), 1, 10, 1, 3, ''),
                self::range('unit', __('Bitta ulush qiymati'), 1, 20, 1, 6, ''),
            ],
            'readouts' => ['given' => __('Masala sharti'), 'steps' => __("Yechish yo'li"), 'answer' => __('Masala javobi')],
            'labels' => [
                'notes' => [
                    'part' => __('Avval bitta ulushni topamiz, keyin kerakli ulushlarni olamiz.'),
                    'whole' => __("Qismdan bitta ulushni topib, hamma ulushlarni yig'amiz."),
                ],
            ],
            'theory' => __("Sonning kasrini topish uchun son maxrajga bo'linadi va suratga ko'paytiriladi. Kasriga ko'ra sonni topishda aksincha: qism suratga bo'linib, maxrajga ko'paytiriladi."),
            'formula' => 'x · a/b',
            'tasks' => [__("30 o'quvchining 2/5 qismi necha kishi?"), __("Yo'lning 3/4 qismi 60 km. Butun yo'l qancha?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function decimalPlaces(): array
    {
        return [
            'controls' => [
                self::range('value', __('Yuzdan birlar soni'), 0, 300, 1, 135, ''),
            ],
            'readouts' => ['number' => __("O'nli kasr shakli"), 'fraction' => __("Oddiy kasr ko'rinishi"), 'sum' => __("Xonalar yig'indisi")],
            'labels' => ['places' => [__('butun'), __("o'ndan bir"), __('yuzdan bir')], 'note' => __('Bitta ustun — 0.1, bitta katak — 0.01.')],
            'theory' => __("Maxraji 10, 100, 1000 bo'lgan kasrlar o'nli kasr ko'rinishida yoziladi. Verguldan keyingi birinchi xona o'ndan birlar, ikkinchisi yuzdan birlar."),
            'formula' => '1.35 = 1 + 3/10 + 5/100',
            'tasks' => [__('0.7 va 0.07 ni kvadratda solishtiring.'), __("1.35 qanday o'qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function rounding(): array
    {
        return [
            'controls' => [
                self::range('value', __('Son (mingdan birlarda)'), 0, 9999, 1, 3467, ''),
                self::choice('place', __('Qaysi xonagacha'), ['one' => __('Birlar'), 'tenth' => __("O'ndan bir"), 'hundredth' => __('Yuzdan bir')], 'tenth'),
            ],
            'readouts' => ['number' => __('Berilgan son'), 'next' => __('Hal qiluvchi raqam'), 'answer' => __('Yaxlitlangan son')],
            'labels' => ['up' => __('Raqam 5 yoki undan katta — yuqoriga yaxlitlanadi.'), 'down' => __('Raqam 5 dan kichik — pastga yaxlitlanadi.')],
            'theory' => __("Yaxlitlashda kerakli xonadan keyingi raqamga qaraladi. U 0, 1, 2, 3, 4 bo'lsa, xona o'zgarmaydi, 5 va undan katta bo'lsa, bittaga oshadi."),
            'formula' => '3.467 ≈ 3.5',
            'tasks' => [__("3.449 ni o'ndan birgacha yaxlitlang."), __("2.95 ni o'ndan birgacha yaxlitlasak nima chiqadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function decimalProduct(): array
    {
        return [
            'controls' => [
                self::range('a', __("Birinchi son (o'ndan birlarda)"), 1, 20, 1, 12, ''),
                self::range('b', __("Ikkinchi son (o'ndan birlarda)"), 1, 20, 1, 7, ''),
            ],
            'readouts' => ['answer' => __("Ko'paytma"), 'whole' => __('Vergulsiz hisob'), 'places' => __('Verguldan keyingi raqamlar')],
            'labels' => ['small' => __("Ikkala son 1 dan kichik, ko'paytma ulardan ham kichik."), 'note' => __('Katta kvadrat — 1, bitta katak — 0.01.')],
            'theory' => __("O'nli kasrlar verguliga qaramay ko'paytiriladi, keyin ikkala ko'paytuvchida verguldan keyin nechta raqam bo'lsa, ko'paytmada shuncha raqam ajratiladi. 1 dan kichik songa ko'paytirsak, son kichrayadi."),
            'formula' => '0.6 · 0.7 = 0.42',
            'tasks' => [__('0.5 · 0.5 nega 0.25 ga teng?'), __('1.2 · 0.8 ni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function decimalDivision(): array
    {
        return [
            'controls' => [
                self::range('a', __("Bo'linuvchi (o'ndan birlarda)"), 10, 120, 1, 72, ''),
                self::range('b', __("Bo'luvchi (o'ndan birlarda)"), 2, 40, 1, 12, ''),
            ],
            'readouts' => ['shift' => __('Vergul surilgach'), 'answer' => __("Bo'linma"), 'check' => __("Tekshirib ko'rish")],
            'labels' => ['natural' => __("Bo'luvchi natural son: vergul butun qism tugaganda qo'yiladi."), 'note' => __("Ikkala son 10 marta oshdi, bo'linma esa o'sha.")],
            'theory' => __("O'nli kasrga bo'lish uchun bo'linuvchi va bo'luvchida vergul bir xil suriladi, shunda bo'luvchi natural songa aylanadi. Bo'linma o'zgarmaydi."),
            'formula' => '7.2 : 0.6 = 72 : 6',
            'tasks' => [__('6 : 0.5 nega 12 ga teng?'), __("Natural songa bo'lishda vergul qayerga qo'yiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function averageLevel(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi ustun'), 0, 20, 1, 14, ''),
                self::range('b', __('Ikkinchi ustun'), 0, 20, 1, 6, ''),
                self::range('c', __('Uchinchi ustun'), 0, 20, 1, 11, ''),
                self::range('d', __("To'rtinchi ustun"), 0, 20, 1, 9, ''),
            ],
            'readouts' => ['sum' => __("Sonlar yig'indisi"), 'mean' => __("O'rta arifmetik"), 'range' => __('Eng katta va kichik farqi')],
            'labels' => ['note' => __("Ortiqcha qism past ustunlarga o'tdi, umumiy miqdor o'zgarmadi.")],
            'theory' => __("O'rta arifmetik qiymat sonlar yig'indisini ularning soniga bo'lib topiladi. Bu hamma sonlar teng bo'lganda har biriga tegadigan qiymat."),
            'formula' => '(a + b + c + d) : 4',
            'tasks' => [__("Baholaringiz o'rtachasini hisoblang."), __("Bitta sonni 4 ga oshirsak, o'rtacha qanchaga oshadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function percentGrid(): array
    {
        return [
            'controls' => [
                self::choice('task', __('Masala turi'), ['off' => __('Chegirma'), 'add' => __('Ustama')], 'off'),
                self::range('price', __("Boshlang'ich narx (ming so'm)"), 10, 500, 10, 200, ''),
                self::range('percent', __('Foiz miqdori'), 0, 100, 1, 25, '%'),
            ],
            'readouts' => ['one' => __('Narxning 1% i'), 'part' => __('Topilgan qism'), 'result' => __('Yangi narx')],
            'labels' => ['notes' => ['off' => __("Qizil qism — chegirma, yashil ustun — to'laydigan pulingiz."), 'add' => __("Sariq qism — narxga qo'shilgan ustama.")]],
            'theory' => __("Foiz sonning yuzdan bir qismi. Sonning foizini topish uchun uni 100 ga bo'lib, foiz soniga ko'paytiramiz."),
            'formula' => '1% = 1/100',
            'tasks' => [__('25% chegirma qanday kasrga teng?'), __("Narx 10% oshib, keyin 10% tushsa, avvalgisi bo'ladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function dataCharts(): array
    {
        return [
            'controls' => [
                self::choice('view', __('Diagramma turi'), ['bar' => __('Ustunli'), 'pie' => __('Doiraviy')], 'bar'),
                self::range('a', __('Futbolni tanlaganlar'), 0, 20, 1, 12, ''),
                self::range('b', __('Shaxmatni tanlaganlar'), 0, 20, 1, 6, ''),
                self::range('c', __('Suzishni tanlaganlar'), 0, 20, 1, 8, ''),
                self::range('d', __('Kurashni tanlaganlar'), 0, 20, 1, 4, ''),
            ],
            'readouts' => ['total' => __("Jami o'quvchilar"), 'most' => __('Eng ommabop'), 'angle' => __('Futbol sektori burchagi')],
            'labels' => [
                'items' => [__('Futbol'), __('Shaxmat'), __('Suzish'), __('Kurash')],
                'notes' => ['bar' => __("Ustun qancha baland bo'lsa, tanlaganlar shuncha ko'p."), 'pie' => __("Sektor qancha katta bo'lsa, ulush shuncha katta.")],
            ],
            'theory' => __("Ustunli diagramma miqdorlarni taqqoslash uchun, doiraviy diagramma butunning qismlarini ko'rsatish uchun qulay. Doiraviy diagrammada butun 360° ga teng."),
            'formula' => 'α = a / S · 360°',
            'tasks' => [__("Hamma qiymatlarni tenglashtiring: doira qanday bo'linadi?"), __("O'z sinfingiz ma'lumotini kiriting.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function divisorsMultiples(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Nimani ko'ramiz"), ['divisors' => __("Bo'luvchilar"), 'multiples' => __('Karralilar')], 'divisors'),
                self::range('number', __('Natural son'), 1, 36, 1, 12, ''),
            ],
            'readouts' => ['divisors' => __("Bo'luvchilari"), 'count' => __("Bo'luvchilar soni"), 'multiples' => __('Karralilari')],
            'labels' => [
                'titles' => [__("Bo'luvchilar"), __('Karralilar')],
                'notes' => ['divisors' => __("Har bir to'rtburchak tomoni sonning bo'luvchisi."), 'multiples' => __('Har bir sakrash bitta karralini beradi.')],
            ],
            'theory' => __("Son qoldiqsiz bo'linadigan natural sonlar uning bo'luvchilari deyiladi. Berilgan songa qoldiqsiz bo'linadigan sonlar uning karralilari. Bo'luvchilar soni chekli, karralilar esa cheksiz ko'p."),
            'formula' => 'a = b · q',
            'tasks' => [__("24 ning hamma bo'luvchilarini toping."), __("Har bir sonning eng kichik bo'luvchisi qaysi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function divisibilityRules(): array
    {
        return [
            'controls' => [
                self::choice('divisor', __('Qaysi songa'), [2 => '2', 5 => '5', 10 => '10', 3 => '3', 9 => '9'], '2'),
                self::range('number', __('Tekshiriladigan son'), 10, 9999, 1, 2745, ''),
            ],
            'readouts' => ['answer' => __('Natija'), 'sign' => __('Alomat'), 'division' => __("Bo'lib tekshirish")],
            'labels' => [
                'yes' => __("bo'linadi"),
                'no' => __("bo'linmaydi"),
                'last' => __('oxirgi raqam: :digit'),
                'rules' => [
                    2 => __("Oxirgi raqam 0, 2, 4, 6 yoki 8 bo'lishi kerak."),
                    5 => __("Oxirgi raqam 0 yoki 5 bo'lishi kerak."),
                    10 => __("Oxirgi raqam 0 bo'lishi kerak."),
                    3 => __("Raqamlar yig'indisi 3 ga bo'linishi kerak."),
                    9 => __("Raqamlar yig'indisi 9 ga bo'linishi kerak."),
                ],
            ],
            'theory' => __("Son 2 ga oxirgi raqami juft bo'lsa, 5 ga 0 yoki 5 bilan tugasa, 10 ga 0 bilan tugasa bo'linadi. 3 va 9 ga bo'linish raqamlar yig'indisidan bilinadi."),
            'formula' => 'a + b + c ⋮ 3 ⇒ abc ⋮ 3',
            'tasks' => [__("Ham 2 ga, ham 3 ga bo'linadigan son topiling."), __("9 ga bo'lingan son 3 ga ham bo'linadimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function primeSieve(): array
    {
        return [
            'controls' => [
                self::range('number', __('Tekshiriladigan son'), 1, 100, 1, 29, ''),
                self::button('again', __('Qaytadan elash')),
            ],
            'readouts' => ['kind' => __('Son turi'), 'divisors' => __("Bo'luvchilari"), 'count' => __('Shu songacha tub sonlar')],
            'labels' => [
                'one' => __('alohida son'),
                'prime' => __('tub'),
                'composite' => __('murakkab'),
                'found' => __('ta tub son'),
                'note' => __("Avval 2 ning, keyin 3, 5 va 7 ning karralilari o'chiriladi."),
            ],
            'theory' => __("Faqat 1 ga va o'ziga bo'linadigan son tub, bo'luvchilari ikkitadan ko'p son murakkab deyiladi. 1 tub ham, murakkab ham emas. Karralilarni o'chirib chiqsak, faqat tub sonlar qoladi."),
            'formula' => null,
            'tasks' => [__('Juft tub son nechta?'), __('91 tubmi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function factorTree(): array
    {
        return [
            'controls' => [
                self::range('number', __('Ajratiladigan son'), 2, 360, 1, 60, ''),
            ],
            'readouts' => ['product' => __("Tub ko'paytuvchilar"), 'powers' => __('Darajalar bilan'), 'count' => __("Ko'paytuvchilar soni")],
            'labels' => ['prime' => __("Bu tub son, uni ajratib bo'lmaydi."), 'note' => __("Yashil doiralar — tub sonlar, ular boshqa bo'linmaydi.")],
            'theory' => __("Har bir murakkab sonni tub sonlar ko'paytmasi ko'rinishida yozish mumkin va bu yoyilma yagona. Sonni eng kichik tub bo'luvchisiga ketma-ket bo'lib boriladi."),
            'formula' => '60 = 2² · 3 · 5',
            'tasks' => [__('360 ni ajrating.'), __("Yoyilmasida faqat 2 lar bo'lgan sonlarni toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function gcdTiles(): array
    {
        return [
            'controls' => [
                self::range('a', __("To'rtburchak bo'yi"), 2, 48, 1, 24, ''),
                self::range('b', __("To'rtburchak eni"), 2, 36, 1, 18, ''),
            ],
            'readouts' => ['gcd' => __('EKUB'), 'steps' => __('Evklid usuli'), 'fraction' => __('Kasrni qisqartirish')],
            'labels' => [
                'name' => __('EKUB'),
                'cutting' => __('Eng katta kvadratlarni kesamiz'),
                'coprime' => __("Umumiy bo'luvchisi faqat 1: sonlar o'zaro tub."),
                'note' => __("Yashil plitalar ikkala tomonga ham qoldiqsiz sig'adi."),
            ],
            'theory' => __("Ikki sonning umumiy bo'luvchilari ichida eng kattasi EKUB deyiladi. Evklid usulida to'rtburchakdan ketma-ket kvadratlar kesiladi, oxirgi kvadrat tomoni EKUB bo'ladi."),
            'formula' => 'a : b (r₁) → b : r₁ (r₂) → …',
            'tasks' => [__("18 va 24 o'quvchini teng qatorlarga qanday terish mumkin?"), __("O'zaro tub sonlarga misol toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lcmGears(): array
    {
        return [
            'controls' => [
                self::range('a', __("Birinchi g'ildirak tishlari"), 4, 16, 1, 8, ''),
                self::range('b', __("Ikkinchi g'ildirak tishlari"), 4, 16, 1, 12, ''),
            ],
            'readouts' => ['lcm' => __('EKUK'), 'turns' => __('Aylanishlar soni'), 'gcd' => __('EKUB')],
            'labels' => ['name' => __('EKUK'), 'note' => __("Har ikki g'ildirak butun marta aylanganda qizil belgilar uchrashadi.")],
            'theory' => __("Ikkala songa ham bo'linadigan eng kichik natural son EKUK deyiladi. Kasrlarni umumiy maxrajga keltirishda aynan u kerak bo'ladi. a · b = EKUB · EKUK."),
            'formula' => 'a · b = d · m',
            'tasks' => [__("8 va 12 tishli g'ildiraklar necha tishdan keyin uchrashadi?"), __("Qachon EKUK sonlar ko'paytmasiga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function equalFractions(): array
    {
        return [
            'controls' => [
                self::range('top', __('Kasrning surati'), 1, 12, 1, 2, ''),
                self::range('bottom', __('Kasrning maxraji'), 2, 12, 1, 3, ''),
                self::range('factor', __("Ko'paytuvchi n"), 2, 6, 1, 4, ''),
            ],
            'readouts' => ['expanded' => __('Kengaytirilgan kasr'), 'reduced' => __('Qisqarmas kasr'), 'gcd' => __('Surat va maxraj EKUBi')],
            'labels' => ['reducible' => __('Berilgan kasrni yana qisqartirish mumkin.'), 'simple' => __('Berilgan kasr qisqarmas.')],
            'theory' => __("Kasrning surat va maxrajini noldan farqli bir xil songa ko'paytirsak yoki bo'lsak, kasr qiymati o'zgarmaydi. EKUB ga bo'lsak, kasr qisqarmas bo'ladi."),
            'formula' => 'a/b = (a · n)/(b · n)',
            'tasks' => [__('18/24 ni qisqartiring.'), __("2/3 ni maxraji 12 bo'lgan kasrga aylantiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function mixedAddition(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Aralash sonlar amali'), ['plus' => __("Qo'shish amali"), 'minus' => __('Ayirish')], 'plus'),
                self::range('bottom', __('Umumiy maxraj'), 2, 10, 1, 4, ''),
                self::range('a', __('Birinchi butun qism'), 0, 4, 1, 2, ''),
                self::range('b', __('Birinchi surat'), 0, 9, 1, 3, ''),
                self::range('c', __('Ikkinchi butun qism'), 0, 4, 1, 1, ''),
                self::range('d', __('Ikkinchi surat'), 0, 9, 1, 2, ''),
            ],
            'readouts' => ['given' => __('Berilgan misol'), 'answer' => __('Misol javobi'), 'improper' => __("Noto'g'ri kasrlarda")],
            'labels' => [
                'carry' => ['plus' => __("Bo'laklardan yangi butun yig'ildi."), 'minus' => __("Bo'laklar yetmadi: bitta butun maydalandi.")],
                'note' => __("Butunlar va bo'laklar alohida hisoblandi."),
            ],
            'theory' => __("Aralash sonlarni qo'shganda butun va kasr qismlar alohida qo'shiladi. Kasrlar yig'indisi 1 dan oshsa, undan butun ajraladi. Ayirishda kasr yetmasa, bitta butun bo'laklarga maydalanadi."),
            'formula' => null,
            'tasks' => [__('2 3/4 + 1 3/4 ni toping.'), __('4 − 1 2/5 da nechta butun maydalanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionProduct(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi surat'), 1, 8, 1, 2, ''),
                self::range('b', __('Birinchi maxraj'), 2, 8, 1, 3, ''),
                self::range('c', __('Ikkinchi surat'), 1, 8, 1, 3, ''),
                self::range('d', __('Ikkinchi maxraj'), 2, 8, 1, 4, ''),
            ],
            'readouts' => ['rule' => __("Qoida bo'yicha"), 'answer' => __("Ko'paytma"), 'short' => __('Qisqartirilgani')],
            'labels' => ['note' => __('Yashil kataklar — ikkala qismga ham tegishli joy.')],
            'theory' => __("Kasrni kasrga ko'paytirishda suratlar ko'paytmasi suratga, maxrajlar ko'paytmasi maxrajga yoziladi. a/b · c/d — bu c/d ning a/b qismi."),
            'formula' => 'a/b · c/d = ac/(bd)',
            'tasks' => [__('Yarimning yarmi nechaga teng?'), __("Ko'paytirishdan oldin qisqartirish qulaymi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function reciprocalNumbers(): array
    {
        return [
            'controls' => [
                self::range('top', __('Kasrning surati'), 1, 6, 1, 3, ''),
                self::range('bottom', __('Kasrning maxraji'), 1, 6, 1, 2, ''),
            ],
            'readouts' => ['inverse' => __('Teskari son'), 'product' => __("Ko'paytmasi"), 'values' => __("O'nli qiymatlari")],
            'labels' => ['one' => __('1 ga teskari son yana 1.'), 'note' => __("Bir tomoni uzaysa, ikkinchisi qisqaradi, yuza esa 1 bo'lib qoladi.")],
            'theory' => __("Ko'paytmasi 1 ga teng ikki son o'zaro teskari deyiladi. Kasrga teskari sonni topish uchun surat va maxraj o'rni almashtiriladi. Nolga teskari son yo'q."),
            'formula' => 'a/b · b/a = 1',
            'tasks' => [__('5 ga teskari son qaysi?'), __('0.25 ga teskari sonni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fractionDivision(): array
    {
        return [
            'controls' => [
                self::range('a', __("Bo'linuvchi surati"), 1, 9, 1, 3, ''),
                self::range('b', __("Bo'linuvchi maxraji"), 1, 8, 1, 4, ''),
                self::range('c', __("Bo'luvchi surati"), 1, 6, 1, 1, ''),
                self::range('d', __("Bo'luvchi maxraji"), 2, 8, 1, 8, ''),
            ],
            'readouts' => ['rule' => __("Ko'paytirishga almashtirsak"), 'answer' => __("Bo'linma"), 'decimal' => __("O'nli kasrda")],
            'labels' => ['note' => __("Qovoqrangi bo'laklar soni — bo'linma.")],
            'theory' => __("Kasrni kasrga bo'lish uchun bo'linuvchini bo'luvchiga teskari kasrga ko'paytiramiz. Bo'lish — bo'luvchi necha marta sig'ishini topish."),
            'formula' => 'a/b : c/d = a/b · d/c',
            'tasks' => [__('3/4 : 1/8 nega 6 ga teng?'), __("1/2 litrdan nechta stakan chiqadi, agar stakan 1/5 l bo'lsa?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function periodicDecimals(): array
    {
        return [
            'controls' => [
                self::range('top', __('Kasrning surati'), 1, 20, 1, 1, ''),
                self::range('bottom', __('Kasrning maxraji'), 2, 17, 1, 7, ''),
            ],
            'readouts' => ['decimal' => __("O'nli kasr shakli"), 'kind' => __('Kasr turi'), 'period' => __('Davr uzunligi')],
            'labels' => [
                'finite' => __('chekli'),
                'periodic' => __('davriy'),
                'rests' => __('qoldiqlar'),
                'notes' => [__("Qoldiq 0 bo'ldi va bo'lish tugadi."), __('Avvalgi qoldiq qaytdi, demak raqamlar ham takrorlanadi.')],
            ],
            'theory' => __("Suratni maxrajga bo'lsak, oddiy kasr o'nli kasrga aylanadi. Qisqarmas kasr maxrajida faqat 2 va 5 bo'lsa, kasr chekli, aks holda raqamlar takrorlanib davriy kasr hosil bo'ladi."),
            'formula' => '1/3 = 0.(3)',
            'tasks' => [__('1/7 davri nechta raqamdan iborat?'), __('Qaysi maxrajlarda kasr chekli chiqadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function ratioMix(): array
    {
        return [
            'controls' => [
                self::range('a', __("Sariq bo'yoq qismi"), 1, 9, 1, 2, ''),
                self::range('b', __("Ko'k bo'yoq qismi"), 1, 9, 1, 3, ''),
            ],
            'readouts' => ['ratio' => __('Nisbat'), 'times' => __('Nisbat qiymati'), 'share' => __('Aralashmadagi ulushi')],
            'labels' => ['parts' => __('qism'), 'times' => __('Bir miqdor ikkinchisidan butun son marta katta.'), 'note' => __("Rang miqdorga emas, nisbatga bog'liq.")],
            'theory' => __("Ikki sonning nisbati ularning bo'linmasi. U bir son ikkinchisidan necha marta katta yoki uning qanday qismi ekanini ko'rsatadi. Nisbatning ikkala hadini bir songa ko'paytirsak, u o'zgarmaydi."),
            'formula' => 'a : b = a / b',
            'tasks' => [__('2 : 3 va 4 : 6 aralashmalarning rangi bir xilmi?'), __("Sinfdagi o'g'il va qiz bolalar nisbatini toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function proportionCross(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi massa'), 1, 12, 1, 3, 'kg'),
                self::range('b', __("Birinchi narx (ming so'm)"), 2, 60, 1, 24, ''),
                self::range('c', __('Ikkinchi massa'), 1, 12, 1, 5, 'kg'),
            ],
            'readouts' => ['answer' => __("Noma'lum had"), 'outer' => __("Chetki hadlar ko'paytmasi"), 'inner' => __("O'rta hadlar ko'paytmasi")],
            'labels' => ['money' => __("ming so'm"), 'note' => __("Ko'k strelka — chetki hadlar, qovoqrangi — o'rta hadlar.")],
            'theory' => __("Ikki nisbat tengligi proporsiya deyiladi. To'g'ri proporsiyada chetki hadlar ko'paytmasi o'rta hadlar ko'paytmasiga teng. Shu xossa bilan noma'lum had topiladi."),
            'formula' => 'a : b = c : d ⇒ a · d = b · c',
            'tasks' => [__("3 kg olma 24 ming so'm. 5 kg qancha turadi?"), __("Proporsiyada o'rta hadlarni almashtirsa bo'ladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function directInverseProportion(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Proporsionallik turi'), ['direct' => __("To'g'ri: daftarlar"), 'inverse' => __('Teskari: ishchilar')], 'direct'),
                self::range('x', __('Daftar yoki ishchilar soni x'), 1, 12, 1, 4, ''),
                self::range('k', __('Koeffitsiyent k'), 1, 5, 1, 3, ''),
            ],
            'readouts' => ['formula' => __("Bog'lanish formulasi"), 'value' => __('y ning qiymati'), 'double' => __('x 2 marta oshsa')],
            'labels' => [
                'money' => __("ming so'm"),
                'days' => __('kun'),
                'notes' => ['direct' => __("Grafik — koordinata boshidan chiquvchi to'g'ri chiziq."), 'inverse' => __("Ishchi qancha ko'p bo'lsa, ish shuncha tez tugaydi.")],
            ],
            'theory' => __("To'g'ri proporsional miqdorlarda biri necha marta oshsa, ikkinchisi ham shuncha marta oshadi. Teskari proporsionalda biri oshsa, ikkinchisi shuncha marta kamayadi."),
            'formula' => 'y = kx; y = k/x',
            'tasks' => [__("Ishchilar 2 marta ko'paysa, muddat qanday o'zgaradi?"), __("Tezlik va vaqt qanday bog'langan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function mapDistance(): array
    {
        return [
            'controls' => [
                self::choice('scale', __('Xarita masshtabi'), [10000 => '1 : 10 000', 50000 => '1 : 50 000', 100000 => '1 : 100 000', 1000000 => '1 : 1 000 000'], '100000'),
                self::range('map', __('Xaritadagi masofa'), 1, 11, 0.5, 7, 'cm'),
            ],
            'readouts' => ['scale' => __('Masshtab'), 'one' => __('Bir santimetr'), 'real' => __('Yerdagi masofa')],
            'labels' => ['note' => __("Xaritadagi masofani masshtab maxrajiga ko'paytiramiz.")],
            'theory' => __('Masshtab xaritadagi masofaning yerdagi masofaga nisbati. 1 : 100 000 masshtabda xaritadagi 1 cm yerda 1 km ga teng.'),
            'formula' => 'm = l / L',
            'tasks' => [__('Ikki shahar orasi 300 km. 1 : 5 000 000 xaritada necha cm?'), __('Qaysi masshtabda xarita batafsilroq?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function signedNumbers(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Misol'), ['heat' => __('Termometr'), 'sea' => __('Dengiz sathi')], 'heat'),
                self::range('value', __('Sonning qiymati'), -10, 10, 1, -4, ''),
            ],
            'readouts' => ['sign' => __('Son turi'), 'distance' => __('Noldan uzoqligi'), 'life' => __('Hayotda')],
            'labels' => [
                'positive' => __('musbat son'),
                'negative' => __('manfiy son'),
                'zero' => __('nol'),
                'places' => ['heat' => __('noldan :value gradus farq'), 'sea' => __('dengiz sathidan :value metr')],
                'up' => __('Son noldan yuqorida, u musbat.'),
                'down' => __('Son noldan pastda, u manfiy.'),
                'zeroNote' => __('Nol — sanoq boshi.'),
            ],
            'theory' => __("Noldan katta sonlar musbat, kichiklari manfiy. Nol musbat ham, manfiy ham emas. Sanoq boshi, birlik kesma va yo'nalishga ega to'g'ri chiziq koordinata to'g'ri chizig'i deyiladi."),
            'formula' => '−a < 0 < a',
            'tasks' => [__('−3 °C dan 5 °C gacha necha gradus isigan?'), __('Manfiy sonlar yana qayerda uchraydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function oppositeNumbers(): array
    {
        return [
            'controls' => [
                self::range('value', __('Berilgan son a'), -10, 10, 0.5, 6, ''),
            ],
            'readouts' => ['opposite' => __('Qarama-qarshi son'), 'modulus' => __('Sonning moduli'), 'sum' => __("Yig'indisi")],
            'labels' => ['zero' => __("Nol o'ziga qarama-qarshi."), 'note' => __('Ikkala strelka uzunligi bir xil — bu modul.')],
            'theory' => __("Noldan bir xil uzoqlikda, lekin turli tomonda turgan sonlar qarama-qarshi deyiladi. Sonning moduli — noldan shu songacha masofa, u manfiy bo'lmaydi."),
            'formula' => '|a| = |−a|',
            'tasks' => [__("Moduli 5 bo'lgan nechta son bor?"), __('−(−7) nimaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rationalComparison(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi son a'), -6, 6, 0.25, -3.5, ''),
                self::range('b', __('Ikkinchi son b'), -6, 6, 0.25, -1.25, ''),
            ],
            'readouts' => ['answer' => __('Taqqoslash natijasi'), 'modulus' => __('Sonlar moduli'), 'distance' => __('Orasidagi masofa')],
            'labels' => [
                'bigger' => __('kattaroq'),
                'grows' => __("sonlar o'sadi"),
                'same' => __('Sonlar teng, nuqtalar ustma-ust tushdi.'),
                'negative' => __('Ikkalasi manfiy: nolga yaqini katta.'),
                'mixed' => __('Musbat son har doim manfiydan katta.'),
                'positive' => __("Noldan uzoqrog'i katta."),
            ],
            'theory' => __("Koordinata to'g'ri chizig'ida o'ngda turgan son katta. Har qanday musbat son manfiydan katta. Ikki manfiy sondan moduli kichigi katta."),
            'formula' => '|a| < |b|, a, b < 0 ⇒ a > b',
            'tasks' => [__('−2.5 va −2.75 ni solishtiring.'), __('Eng katta manfiy butun son qaysi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function signedAddition(): array
    {
        return [
            'controls' => [
                self::choice('operation', __('Sonlar ustida amal'), ['plus' => __("Qo'shish amali"), 'minus' => __('Ayirish')], 'plus'),
                self::range('a', __('Birinchi son a'), -10, 10, 1, -4, ''),
                self::range('b', __('Ikkinchi son b'), -10, 10, 1, 9, ''),
            ],
            'readouts' => ['answer' => __('Misol javobi'), 'same' => __("Qo'shish ko'rinishida"), 'way' => __("Yurish yo'nalishi")],
            'labels' => [
                'right' => __("o'ngga"),
                'left' => __('chapga'),
                'stay' => __('joyida'),
                'minus' => __("Ayirish — qarama-qarshi sonni qo'shish."),
                'different' => __('Ishoralar har xil: katta moduldan kichigi ayiriladi.'),
                'same' => __("Ishoralar bir xil: modullar qo'shiladi."),
            ],
            'theory' => __("Musbat sonni qo'shsak, o'ngga, manfiyni qo'shsak, chapga yuramiz. Ayirish qarama-qarshi sonni qo'shish bilan bir xil: a − b = a + (−b)."),
            'formula' => 'a − b = a + (−b)',
            'tasks' => [__('−7 + 7 nechaga teng?'), __('3 − (−5) nega 8 ga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function signedProduct(): array
    {
        return [
            'controls' => [
                self::range('a', __('Tezlik a'), -5, 5, 1, -3, ''),
                self::range('b', __('Vaqt b'), -5, 5, 1, -4, ''),
            ],
            'readouts' => ['product' => __("Ko'paytma"), 'sign' => __('Ishoralar qoidasi'), 'division' => __("Bo'lib tekshirish")],
            'labels' => [
                'never' => __("0 ga bo'lib bo'lmaydi"),
                'zero' => __("Ko'paytuvchilardan biri 0 — ko'paytma ham 0."),
                'right' => __("Mashina o'ngga yuryapti,"),
                'left' => __('Mashina chapga yuryapti,'),
                'after' => __("kelajakdagi o'rnini qidiramiz."),
                'before' => __("o'tmishdagi o'rnini qidiramiz."),
                'past' => __("o'tmish"),
                'future' => __('kelajak'),
            ],
            'theory' => __("Ishoralari bir xil sonlar ko'paytmasi musbat, har xil bo'lsa manfiy. Bo'lishda ham shu qoida. Tezlik chapga manfiy, o'tgan vaqt ham manfiy deb olinsa, qoida oydin bo'ladi."),
            'formula' => '(−a) · (−b) = ab',
            'tasks' => [__('(−3) · (−4) nega musbat?'), __("Uchta manfiy son ko'paytmasining ishorasi qanday?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function parallelPerpendicular(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Chiziqlar joylashuvi'), ['parallel' => __('Parallel chiziqlar'), 'perpendicular' => __('Perpendikulyar chiziqlar')], 'parallel'),
                self::range('angle', __('Chizma qiyaligi'), -30, 30, 5, 0, '°'),
                self::range('distance', __("Chiziqlar oralig'i"), 3, 10, 1, 7, '', ['kind' => ['parallel']]),
            ],
            'readouts' => ['angle' => __('Orasidagi burchak'), 'sign' => __('Belgilanishi'), 'points' => __('Umumiy nuqtalar')],
            'labels' => [
                'none' => __("yo'q"),
                'one' => __('bitta'),
                'steps' => [__("Go'niyani suramiz"), __("Chiziq o'tkazamiz")],
                'notes' => [
                    'parallel' => __("Yashil kesmalar teng: chiziqlar orasidagi masofa o'zgarmaydi."),
                    'perpendicular' => __("Go'niyaning to'g'ri burchagi 90° ni beradi."),
                ],
            ],
            'theory' => __("Bir tekislikda yotib kesishmaydigan to'g'ri chiziqlar parallel deyiladi. To'g'ri burchak ostida kesishgan chiziqlar perpendikulyar."),
            'formula' => 'a ∥ b, a ⊥ b',
            'tasks' => [__('Xonangizdan parallel va perpendikulyar qirralarni toping.'), __("Bir chiziqqa perpendikulyar ikki chiziq o'zaro qanday?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function coordinatePlane(): array
    {
        return [
            'controls' => [
                self::range('x', __('Abssissa x'), -6, 6, 1, 4, ''),
                self::range('y', __('Ordinata y'), -6, 6, 1, 3, ''),
            ],
            'readouts' => ['point' => __('Nuqta koordinatalari'), 'quarter' => __('Chorak'), 'mirror' => __("O'qlarga simmetrik nuqtalar")],
            'labels' => [
                'quarters' => [__("o'qda yotadi"), __('I chorak'), __('II chorak'), __('III chorak'), __('IV chorak')],
                'note' => __("Avval x bo'ylab, keyin y bo'ylab yuramiz."),
                'axis' => __("Koordinatalardan biri 0, shuning uchun nuqta o'qda."),
            ],
            'theory' => __("Koordinata boshida kesishgan ikki perpendikulyar o'q koordinata tekisligini hosil qiladi. Nuqtaning birinchi koordinatasi abssissa (x), ikkinchisi ordinata (y). O'qlar tekislikni to'rtta chorakka bo'ladi."),
            'formula' => 'A(x; y)',
            'tasks' => [__('A(3; −2) nuqtani belgilang.'), __("Ordinatasi 0 bo'lgan nuqtalar qayerda yotadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function equationRoots(): array
    {
        return [
            'controls' => [
                self::range('x', __('Sinaladigan qiymat x'), -6, 6, 1, 1, ''),
                self::range('a', __('Chapdagi koeffitsiyent a'), -5, 5, 1, 3, ''),
                self::range('b', __('Chapdagi son b'), -9, 9, 1, -2, ''),
                self::range('c', __("O'ngdagi koeffitsiyent c"), -5, 5, 1, 1, ''),
                self::range('d', __("O'ngdagi son d"), -9, 9, 1, 4, ''),
            ],
            'readouts' => ['equation' => __('Berilgan tenglama'), 'sides' => __("Chap va o'ng qism"), 'root' => __('Tenglama ildizi')],
            'labels' => [
                'every' => __('istalgan son'),
                'none' => __("ildizi yo'q"),
                'yes' => __('Ikkala qism teng: bu son — ildiz.'),
                'no' => __("Qismlar teng emas, boshqa sonni sinab ko'ring."),
                'good' => __('Muvozanat: ildiz topildi'),
                'bad' => __("Muvozanat yo'q"),
            ],
            'theory' => __("Noma'lum qatnashgan tenglik tenglama deyiladi. Noma'lumning tenglamani to'g'ri tenglikka aylantiradigan qiymati uning ildizi. Tenglamaning bitta, cheksiz ko'p ildizi bo'lishi yoki ildizi bo'lmasligi mumkin."),
            'formula' => 'ax + b = cx + d',
            'tasks' => [__("Ildizi 3 bo'lgan tenglama tuzing."), __('2x + 1 = 2x + 5 ning ildizi bormi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function monomials(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi koeffitsiyent'), -6, 6, 1, 3, ''),
                self::range('m', __('Birinchida x darajasi'), 0, 4, 1, 2, ''),
                self::range('n', __('Birinchida y darajasi'), 0, 3, 1, 1, ''),
                self::range('b', __('Ikkinchi koeffitsiyent'), -6, 6, 1, 2, ''),
                self::range('p', __('Ikkinchida x darajasi'), 0, 4, 1, 1, ''),
                self::range('q', __('Ikkinchida y darajasi'), 0, 3, 1, 2, ''),
            ],
            'readouts' => ['product' => __("Ko'paytma"), 'degree' => __('Birhad darajasi'), 'square' => __('Birinchisining kvadrati')],
            'labels' => ['note' => __("Bir xil harflar yonma-yon keldi, ularning soni — ko'rsatkich.")],
            'theory' => __("Sonlar, harflar va ularning natural darajalari ko'paytmasi birhad deyiladi. Son ko'paytuvchi — koeffitsiyent. Ko'paytirishda koeffitsiyentlar ko'paytiriladi, bir xil harflarning ko'rsatkichlari qo'shiladi."),
            'formula' => 'axᵐ · bxⁿ = ab · xᵐ⁺ⁿ',
            'tasks' => [__("Darajasi 5 bo'lgan birhad yozing."), __('(2x²y)² ni hisoblang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function polynomialTiles(): array
    {
        return [
            'controls' => [
                self::choice('operation', __("Ko'phadlar ustida amal"), ['plus' => __("Qo'shish amali"), 'minus' => __('Ayirish')], 'plus'),
                self::range('a', __('Birinchida x² soni'), -3, 3, 1, 2, ''),
                self::range('b', __('Birinchida x soni'), -4, 4, 1, 3, ''),
                self::range('c', __('Birinchida ozod had'), -4, 4, 1, -1, ''),
                self::range('d', __('Ikkinchida x² soni'), -3, 3, 1, 1, ''),
                self::range('e', __('Ikkinchida x soni'), -4, 4, 1, -2, ''),
                self::range('f', __('Ikkinchida ozod had'), -4, 4, 1, 4, ''),
            ],
            'readouts' => ['given' => __('Berilgan misol'), 'open' => __('Qavslar ochilgach'), 'answer' => __("Ixcham ko'rinishi")],
            'labels' => [
                'notes' => [
                    'plus' => __("Qizil plitkalar manfiy: rangli va qizil juftlik yo'qoladi."),
                    'minus' => __('Ayirilayotgan plitkalarning hammasi ishorasini almashtirdi.'),
                ],
            ],
            'theory' => __("Birhadlarning algebraik yig'indisi ko'phad deyiladi. Ko'phadlar qo'shilganda o'xshash hadlar ixchamlanadi. Ayirishda ikkinchi ko'phad hadlarining ishorasi almashadi."),
            'formula' => '(P) − (Q) = P + (−Q)',
            'tasks' => [__("Yig'indisi 0 bo'ladigan ikki ko'phad tuzing."), __("Qavs oldida minus tursa, nima o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function polynomialProduct(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Ko'paytirish turi"), ['mono' => __("Birhad × ko'phad"), 'poly' => __("Ko'phad × ko'phad")], 'poly'),
                self::range('a', __('Birinchida x oldidagi son'), 1, 5, 1, 1, ''),
                self::range('b', __('Birinchida ozod had'), -9, 9, 1, 3, '', ['kind' => ['poly']]),
                self::range('c', __('Ikkinchida x oldidagi son'), 1, 5, 1, 2, ''),
                self::range('d', __('Ikkinchida ozod had'), -9, 9, 1, 5, ''),
            ],
            'readouts' => ['terms' => __("Hosil bo'lgan hadlar"), 'answer' => __("Ko'paytma"), 'check' => __("Son qo'yib tekshirish")],
            'labels' => [
                'notes' => ['mono' => __("Umumiy balandlik — birhad, asosi esa ko'phad hadlari."), 'poly' => __("To'rtta to'rtburchak yuzi — ko'paytmaning to'rtta hadi.")],
            ],
            'theory' => __("Birhadni ko'phadga ko'paytirishda u har bir hadga ko'paytiriladi. Ko'phadni ko'phadga ko'paytirishda birining har bir hadi ikkinchisining har bir hadiga ko'paytirilib, natijalar qo'shiladi."),
            'formula' => '(a + b)(c + d) = ac + ad + bc + bd',
            'tasks' => [__('(x + 3)(x + 2) ni jadvalsiz hisoblang.'), __('Nega x li hadlar ikkita chiqadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function cubeDifference(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Formula turi'), ['minus' => __('Kublar ayirmasi'), 'plus' => __("Kublar yig'indisi")], 'minus'),
                self::range('a', __('Katta kub qirrasi a'), 2, 8, 1, 5, ''),
                self::range('b', __('Kichik kub qirrasi b'), 1, 7, 1, 2, ''),
            ],
            'readouts' => ['cubes' => __('Kublar bilan'), 'first' => __('Birinchi qavs'), 'second' => __('Ikkinchi qavs')],
            'labels' => ['notes' => ['minus' => __("Uchala bo'lakning qalinligi bir xil: a − b."), 'plus' => __("Kubchalar yig'indisi a + b ta teng guruhga bo'linadi.")]],
            'theory' => __("Kublar ayirmasi (a − b)(a² + ab + b²) ga, yig'indisi (a + b)(a² − ab + b²) ga teng. Kub ichidan kichik kub olib tashlansa, qolgan qism qalinligi a − b bo'lgan uch bo'lakka ajraladi."),
            'formula' => 'a³ − b³ = (a − b)(a² + ab + b²)',
            'tasks' => [__("x³ − 8 ni ko'paytuvchilarga ajrating."), __("99³ + 1 qaysi songa aniq bo'linadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function factoring(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Ajratish usuli'), ['common' => __('Qavsdan chiqarish'), 'group' => __('Guruhlash usuli')], 'common'),
                self::range('a', __("Umumiy ko'paytuvchi a"), 2, 6, 1, 4, ''),
                self::range('b', __('Birinchi son b'), 1, 5, 1, 3, ''),
                self::range('c', __('Ikkinchi son c'), 1, 5, 1, 2, '', ['way' => ['common']]),
            ],
            'readouts' => ['given' => __("Berilgan ko'phad"), 'middle' => __('Oraliq qadam'), 'answer' => __("Ko'paytma ko'rinishi")],
            'labels' => [
                'notes' => [
                    'common' => __("Balandligi bir xil to'rtburchaklar bittaga birlashdi."),
                    'group' => __('Avval qatorlar, keyin ustunlar umumiy tomon bilan birlashdi.'),
                ],
            ],
            'theory' => __("Ko'phadni ko'paytma ko'rinishiga keltirish uni ko'paytuvchilarga ajratish deyiladi. Hamma hadlarda bir xil ko'paytuvchi bo'lsa, u qavsdan chiqariladi. Bo'lmasa, hadlar guruhlanadi."),
            'formula' => 'ax + ay = a(x + y)',
            'tasks' => [__('12x + 18y ni ajrating.'), __('Javobni qavslarni ochib tekshiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function functionMachine(): array
    {
        return [
            'controls' => [
                self::choice('rule', __('Mashina qoidasi'), ['double' => 'y = 2x', 'plus' => 'y = x + 3', 'square' => 'y = x²', 'half' => 'y = x / 2'], 'double'),
                self::range('x', __('Argument x'), -2, 3, 1, 2, ''),
            ],
            'readouts' => ['formula' => __('Funksiya formulasi'), 'value' => __('Funksiya qiymati'), 'same' => __('Bir xil qiymatlar')],
            'labels' => ['square' => __('Ikki x bitta y ga borishi mumkin, bu baribir funksiya.'), 'note' => __('Har bir x dan faqat bitta strelka chiqadi.')],
            'theory' => __("Har bir x qiymatga bitta y qiymat mos qo'yilsa, y ning x ga bog'lanishi funksiya deyiladi. x — argument, y — funksiya qiymati. Funksiyani formula, jadval, grafik yoki sxema bilan berish mumkin."),
            'formula' => 'y = f(x)',
            'tasks' => [__('y = x² da qaysi x lar bir xil y beradi?'), __('Bitta x dan ikkita y chiqsa, bu funksiyami?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function twoVariableEquation(): array
    {
        return [
            'controls' => [
                self::range('a', __('x oldidagi koeffitsiyent a'), -4, 4, 1, 2, ''),
                self::range('b', __('y oldidagi koeffitsiyent b'), 1, 5, 1, 3, ''),
                self::range('c', __('Ozod had c'), -12, 12, 1, 6, ''),
                self::range('x', __('Tanlangan x'), -6, 6, 0.5, 3, ''),
            ],
            'readouts' => ['equation' => __('Berilgan tenglama'), 'solution' => __('Yechimlardan biri'), 'express' => __('y ni ifodalash')],
            'labels' => ['note' => __("Yashil nuqtalar — yechimlar, ular to'g'ri chiziqqa terildi.")],
            'theory' => __("ax + by = c tenglamani to'g'ri tenglikka aylantiradigan (x; y) juftliklar uning yechimi. Yechimlar cheksiz ko'p va hammasi bitta to'g'ri chiziqda yotadi."),
            'formula' => 'ax + by = c',
            'tasks' => [__("Ikkala koordinatasi butun bo'lgan yechimlarni toping."), __("Grafik o'qlarni qayerda kesadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function systemMethods(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Yechish usuli'), ['put' => __("O'rniga qo'yish"), 'add' => __("Qo'shish amali")], 'put'),
                self::range('k', __('Koeffitsiyent k'), 1, 5, 1, 2, ''),
                self::range('x', __('Yashirin yechim x'), -6, 9, 1, 4, ''),
                self::range('y', __('Yashirin yechim y'), -6, 9, 1, 3, ''),
            ],
            'readouts' => ['system' => __('Tenglamalar sistemasi'), 'answer' => __('Sistema yechimi'), 'check' => __('Ikkinchi tenglamada tekshirish')],
            'labels' => ['notes' => ['put' => __("y ni birinchi tenglamadan topib, ikkinchisiga qo'yamiz."), 'add' => __("+y va −y qo'shilib yo'qoladi, faqat x qoladi.")]],
            'theory' => __("O'rniga qo'yishda bitta noma'lum ikkinchisi orqali ifodalanib, boshqa tenglamaga qo'yiladi. Qo'shish usulida tenglamalar hadma-had qo'shilib, bitta noma'lum yo'qotiladi."),
            'formula' => 'x + y = s, kx − y = t',
            'tasks' => [__("Yechimni o'zgartirib, sistema qanday o'zgarishini ko'ring."), __("Qaysi usul qulay bo'lishini qanday bilasiz?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function algebraicFractions(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Kasr misoli'), ['squares' => __('Kvadratlar ayirmasi'), 'common' => __("Umumiy ko'paytuvchi"), 'pole' => __('Qisqarmaydigan')], 'squares'),
                self::range('a', __('Son a'), 1, 4, 1, 2, ''),
                self::range('b', __('Son b'), -4, 4, 1, 1, '', ['kind' => ['common', 'pole']]),
                self::range('x', __('x ning qiymati'), -6, 6, 0.5, 3, ''),
            ],
            'readouts' => ['short' => __('Qisqartirish'), 'domain' => __('Aniqlanish sharti'), 'value' => __('Kasr qiymati')],
            'labels' => [
                'simple' => __("umumiy ko'paytuvchi yo'q"),
                'undefined' => __('qiymati aniqlanmagan'),
                'stop' => __("Maxraj 0 bo'lib qoldi, bo'lish mumkin emas."),
                'notes' => [
                    'squares' => __("Grafik to'g'ri chiziq, faqat bitta nuqtasi yo'q."),
                    'common' => __("Qisqargach, kasr o'zgarmas son bo'ldi."),
                    'pole' => __('Taqiqlangan qiymatga yaqinlashganda kasr juda kattalashadi.'),
                ],
            ],
            'theory' => __("Surat va maxraji ko'phad bo'lgan kasr algebraik kasr deyiladi. Maxraj nolga aylanadigan qiymatlarda u aniqlanmagan. Surat va maxrajdagi umumiy ko'paytuvchi qisqartiriladi."),
            'formula' => '(x² − a²)/(x − a) = x + a, x ≠ a',
            'tasks' => [__("Qaysi x da kasr ma'noga ega emas?"), __('Qisqartirgandan keyin ham taqiqlangan qiymat qoladimi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function identityCheck(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Tenglik misoli'), ['square' => '(x + 2)² = x² + 4x + 4', 'factor' => 'x² − 9 = (x − 3)(x + 3)', 'wrong' => '(x + 2)² = x² + 4', 'equation' => '3x + 1 = x + 5'], 'square'),
                self::range('x', __("Qo'yiladigan son x"), -3, 3, 1, 1, ''),
            ],
            'readouts' => ['left' => __('Chap qism'), 'right' => __("O'ng qism"), 'verdict' => __('Xulosa')],
            'labels' => [
                'identity' => __('ayniyat'),
                'not' => __('ayniyat emas'),
                'note' => __("Grafiklar to'liq ustma-ust tushdi."),
                'counter' => __("Hech bo'lmasa bitta x da qiymatlar farq qiladi."),
            ],
            'theory' => __("Harflarning barcha joiz qiymatlarida to'g'ri bo'lgan tenglik ayniyat deyiladi. Ifodani unga aynan teng ifoda bilan almashtirish ayniy almashtirish. Bitta mos kelmagan qiymat tenglik ayniyat emasligini isbotlaydi."),
            'formula' => 'A(x) ≡ B(x)',
            'tasks' => [__('(x + 2)² = x² + 4 ayniyatmi?'), __("3x + 1 = x + 5 qaysi x da to'g'ri?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function isoscelesTriangle(): array
    {
        return [
            'controls' => [
                self::range('top', __('Uchidagi burchak'), 20, 140, 2, 50, '°'),
            ],
            'readouts' => ['angles' => __('Asosdagi burchaklar'), 'median' => __('BD va AC orasidagi burchak'), 'kind' => __('Uchburchak turi')],
            'labels' => [
                'equal' => __('teng tomonli'),
                'acute' => __("o'tkir burchakli"),
                'right' => __("to'g'ri burchakli"),
                'obtuse' => __("o'tmas burchakli"),
                'equalNote' => __('Hamma burchaklar 60°, hamma tomonlar teng.'),
                'note' => __('Buklaganda C nuqta A ustiga tushadi.'),
            ],
            'theory' => __("Ikki tomoni teng uchburchak teng yonli deyiladi. Uning asosidagi burchaklari teng, asosga tushirilgan mediana ham bissektrisa, ham balandlik bo'ladi."),
            'formula' => 'AB = BC ⇒ ∠A = ∠C',
            'tasks' => [__("Uchidagi burchak 40° bo'lsa, qolganlari nechaga teng?"), __("Qachon uchburchak teng tomonli bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function rightTriangleCongruence(): array
    {
        return [
            'controls' => [
                self::choice('sign', __('Tenglik alomati'), ['legs' => __('Ikki katet'), 'leg' => __('Katet va burchak'), 'hypotenuse' => __('Gipotenuza va burchak'), 'side' => __('Gipotenuza va katet')], 'legs'),
                self::range('a', __('Katet a'), 2, 8, 1, 4, ''),
                self::range('b', __('Katet b'), 2, 8, 1, 6, ''),
            ],
            'readouts' => ['given' => __('Teng elementlar'), 'hypotenuse' => __('Gipotenuza'), 'angles' => __("O'tkir burchaklar")],
            'labels' => [
                'moving' => __("Ustma-ust qo'yamiz"),
                'notes' => [
                    'legs' => __("To'g'ri burchak ikki katet orasida turibdi."),
                    'leg' => __("Katet va unga yopishgan o'tkir burchak teng."),
                    'hypotenuse' => __("Ikkinchi o'tkir burchak ham o'z-o'zidan teng chiqadi."),
                    'side' => __('Ikkinchi katet Pifagor teoremasidan bir xil chiqadi.'),
                ],
            ],
            'theory' => __("To'g'ri burchaklar teng bo'lgani uchun yana ikkita element kifoya: ikki katet; katet va o'tkir burchak; gipotenuza va o'tkir burchak; gipotenuza va katet. O'tkir burchaklar yig'indisi 90°."),
            'formula' => '∠A + ∠B = 90°',
            'tasks' => [__("Ikki o'tkir burchak teng bo'lsa, uchburchaklar teng bo'ladimi?"), __('30° qarshisidagi katet gipotenuzaning qaysi qismi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function circleChord(): array
    {
        return [
            'controls' => [
                self::range('distance', __('Markazdan chiziqqacha masofa'), 0, 7, 0.25, 3, ''),
            ],
            'readouts' => ['points' => __('Umumiy nuqtalar soni'), 'chord' => __('Vatar uzunligi'), 'compare' => __('Masofa va radius')],
            'labels' => [
                'names' => [__('Kesuvchi'), __('Urinma'), __('Kesishmaydi')],
                'notes' => [
                    __("Radius vatarga perpendikulyar bo'lsa, uni teng ikkiga bo'ladi."),
                    __('Urinma urinish nuqtasidagi radiusga perpendikulyar.'),
                    __("Masofa radiusdan katta: umumiy nuqta yo'q."),
                ],
                'diameter' => __("Chiziq markazdan o'tdi, vatar — diametr."),
            ],
            'theory' => __("Aylana — markazdan bir xil uzoqlikdagi nuqtalar to'plami. Uning ikki nuqtasini tutashtiruvchi kesma vatar, markazdan o'tgani diametr. Aylana bilan bitta umumiy nuqtasi bor chiziq urinma, u radiusga perpendikulyar."),
            'formula' => 'd < R, d = R, d > R',
            'tasks' => [__('Eng uzun vatar qaysi?'), __('Teng vatarlar markazdan qanday uzoqlikda?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function inscribedCircles(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Qaysi aylana'), ['inner' => __('Ichki'), 'outer' => __('Tashqi'), 'both' => __('Ikkalasi')], 'both'),
            ],
            'readouts' => ['inner' => __('Ichki aylana radiusi'), 'outer' => __('Tashqi aylana radiusi'), 'sides' => __('Uchburchak tomonlari')],
            'labels' => [
                'hint' => __('Sariq uchlarni suring'),
                'notes' => [
                    'inner' => __('Bissektrisadagi nuqta ikkala tomondan teng uzoqlikda.'),
                    'outer' => __("O'rta perpendikulyardagi nuqta ikkala uchdan teng uzoqlikda."),
                    'both' => __('Yashil — ichki, qovoqrangi — tashqi aylana.'),
                ],
            ],
            'theory' => __("Uchburchakka ichki chizilgan aylana uchala tomonga urinadi, markazi bissektrisalar kesishgan nuqta. Tashqi chizilgan aylana uchala uchdan o'tadi, markazi o'rta perpendikulyarlar kesishgan nuqta."),
            'formula' => 'r = 2S / P, R = abc / 4S',
            'tasks' => [__("Tashqi aylana markazi qachon uchburchakdan tashqarida bo'ladi?"), __('Teng tomonli uchburchakda markazlar qayerda?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function numericInequality(): array
    {
        return [
            'controls' => [
                self::choice('action', __('Qanday amal'), ['add' => __("Son qo'shish"), 'times' => __("Ko'paytirish amali")], 'times'),
                self::range('a', __('Kichik son a'), -8, 8, 1, -2, ''),
                self::range('b', __('Katta son b'), -8, 8, 1, 5, ''),
                self::range('c', __('Amaldagi son c'), -5, 5, 1, -2, ''),
            ],
            'readouts' => ['before' => __("Boshlang'ich tengsizlik"), 'after' => __('Amaldan keyin'), 'values' => __('Natijasi')],
            'labels' => [
                'add' => __('Ikkala nuqta bir xil siljidi, tartib saqlandi.'),
                'positive' => __('Nuqtalar uzoqlashdi, ammo tartib saqlandi.'),
                'negative' => __("Chiziqlar kesishdi: tartib almashdi, belgi teskari bo'ldi."),
                'zero' => __("0 ga ko'paytirsak, tengsizlik 0 = 0 tenglikka aylanadi."),
            ],
            'theory' => __("Tengsizlikning ikkala qismiga bir xil son qo'shilsa yoki musbat songa ko'paytirilsa, belgi saqlanadi. Manfiy songa ko'paytirilsa yoki bo'linsa, belgi teskarisiga almashadi."),
            'formula' => 'a < b, c < 0 ⇒ ac > bc',
            'tasks' => [__("−2x < 6 ni yeching: belgi nima bo'ladi?"), __("0 ga ko'paytirsak nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function numberIntervals(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Oraliq turi'), ['closed' => __('Kesma [a; b]'), 'open' => __('Interval (a; b)'), 'half' => __('Yarim interval [a; b)'), 'ray' => __('Nur [a; +∞)')], 'closed'),
                self::range('a', __('Chap chegara a'), -9, 8, 1, -3, ''),
                self::range('b', __("O'ng chegara b"), -8, 9, 1, 5, '', ['kind' => ['closed', 'open', 'half']]),
            ],
            'readouts' => ['interval' => __('Oraliq yozuvi'), 'inequality' => __("Tengsizlik ko'rinishi"), 'whole' => __('Butun yechimlar')],
            'labels' => [
                'none' => __("yo'q"),
                'inside' => __('Nuqta oraliqda'),
                'outside' => __('Nuqta tashqarida'),
                'notes' => [
                    'closed' => __("To'la nuqtalar: ikkala chegara ham kiradi."),
                    'open' => __("Bo'sh nuqtalar: chegaralar kirmaydi."),
                    'half' => __("Chap chegara kiradi, o'ngi kirmaydi."),
                    'ray' => __("O'ng tomoni cheksiz davom etadi."),
                ],
            ],
            'theory' => __('Chetki sonlar kirsa, oraliq kesma deyiladi va kvadrat qavs bilan yoziladi. Kirmasa, interval va yumaloq qavs. Cheksizlik yonida har doim yumaloq qavs turadi.'),
            'formula' => 'a ≤ x ≤ b ⇔ x ∈ [a; b]',
            'tasks' => [__('[2; 5) oraliqdagi butun sonlarni yozing.'), __('x ≥ −3 ni oraliq bilan yozing.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rootProperties(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Ildiz ostidagi amal'), ['product' => __("Ko'paytma"), 'quotient' => __("Bo'linma"), 'sum' => __("Yig'indi")], 'product'),
                self::range('a', __('Birinchi son a'), 1, 36, 1, 9, ''),
                self::range('b', __('Ikkinchi son b'), 1, 36, 1, 4, ''),
            ],
            'readouts' => ['left' => __('Avval amal, keyin ildiz'), 'right' => __('Avval ildiz, keyin amal'), 'verdict' => __('Qiymatlarni solishtirish')],
            'labels' => [
                'equal' => __("o'zaro teng"),
                'different' => __('teng emas'),
                'notes' => [
                    'product' => __("Tomonlari √a va √b bo'lgan to'rtburchak yuzi √(ab)."),
                    'quotient' => __("√b kesmasi √a kesmasiga necha marta sig'sa, bo'linma shu."),
                    'sum' => __("Gipotenuza katetlar yig'indisidan qisqa."),
                ],
            ],
            'theory' => __("Manfiy bo'lmagan sonlar uchun ko'paytmaning ildizi ildizlar ko'paytmasiga, bo'linmaning ildizi ildizlar bo'linmasiga teng. Yig'indi uchun bunday qoida yo'q."),
            'formula' => '√(ab) = √a · √b',
            'tasks' => [__('√2 · √8 ni hisoblang.'), __('√(9 + 16) va √9 + √16 ni solishtiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rootFactor(): array
    {
        return [
            'controls' => [
                self::range('number', __('Ildiz ostidagi son'), 2, 200, 1, 72, ''),
            ],
            'readouts' => ['factors' => __("Ko'paytuvchilarga ajratish"), 'answer' => __('Soddalashtirilgan'), 'value' => __('Taqribiy qiymat')],
            'labels' => [
                'square' => __("Son to'la kvadrat, ildiz butun chiqdi."),
                'simple' => __("Kvadrat ko'paytuvchi yo'q, ildiz soddalashmaydi."),
                'note' => __('Katta tomon bir nechta teng qisqa ildizdan tuzildi.'),
            ],
            'theory' => __("Ildiz ostidagi sonni to'la kvadrat va boshqa ko'paytuvchiga ajratsak, to'la kvadratning ildizi tashqariga chiqadi. Ildiz ostiga kiritishda son kvadratga ko'tariladi."),
            'formula' => '√(a² · b) = a√b, a ≥ 0',
            'tasks' => [__('√72 ni soddalashtiring.'), __('5√3 va 6√2 dan qaysi biri katta?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rationalizing(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Maxraj ko'rinishi"), ['root' => '√b', 'plus' => '√b + c', 'minus' => '√b − c'], 'root'),
                self::range('a', __('Surat a'), 1, 12, 1, 6, ''),
                self::range('b', __('Ildiz ostidagi b'), 2, 15, 1, 3, ''),
                self::range('c', __("Qo'shiluvchi c"), 1, 4, 1, 1, '', ['kind' => ['plus', 'minus']]),
            ],
            'readouts' => ['multiplier' => __("Ko'paytiriladigan ifoda"), 'answer' => __('Ildizsiz maxraj bilan'), 'value' => __('Taqribiy qiymat')],
            'labels' => [
                'never' => __('√b = c, maxraj 0 ga aylanadi'),
                'zero' => __("Bu qiymatlarda qo'shma ifoda nol beradi, boshqa son tanlang."),
                'notes' => ['root' => __("Kasr 1 ga teng kasrga ko'paytirildi, qiymati o'zgarmadi."), 'pair' => __("Kvadratlar ayirmasi formulasi ildizni yo'qotdi.")],
            ],
            'theory' => __("Maxrajda ildiz bo'lsa, surat va maxrajni bir xil ifodaga ko'paytirib undan qutulamiz. √b uchun yana √b, √b + c uchun esa qo'shmasi √b − c olinadi: (√b + c)(√b − c) = b − c²."),
            'formula' => 'a/√b = a√b / b',
            'tasks' => [__('1/√2 ni shakl almashtiring.'), __("Nega kasr qiymati o'zgarmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function vietaTheorem(): array
    {
        return [
            'controls' => [
                self::range('m', __('Birinchi ildiz x₁'), -7, 7, 1, 3, ''),
                self::range('n', __('Ikkinchi ildiz x₂'), -7, 7, 1, -2, ''),
            ],
            'readouts' => ['equation' => __("Hosil bo'lgan tenglama"), 'sum' => __("Ildizlar yig'indisi"), 'product' => __("Ildizlar ko'paytmasi")],
            'labels' => [
                'different' => __('q manfiy: ildizlar ishorasi har xil.'),
                'same' => __('q musbat: ildizlar ishorasi bir xil.'),
                'zero' => __('q = 0: ildizlardan biri nol.'),
            ],
            'theory' => __("Keltirilgan x² + px + q = 0 tenglamada ildizlar yig'indisi −p ga, ko'paytmasi q ga teng. Shu xossa bilan ildizlarni og'zaki topish mumkin."),
            'formula' => 'x₁ + x₂ = −p, x₁ · x₂ = q',
            'tasks' => [__("x² − 7x + 12 = 0 ni og'zaki yeching."), __("Ildizlari 2 va −5 bo'lgan tenglama tuzing.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function quadraticFactoring(): array
    {
        return [
            'controls' => [
                self::range('m', __("Birinchi qo'shiluvchi m"), 1, 6, 1, 2, ''),
                self::range('n', __("Ikkinchi qo'shiluvchi n"), 1, 6, 1, 3, ''),
            ],
            'readouts' => ['trinomial' => __('Kvadrat uchhad'), 'roots' => __('Uchhad ildizlari'), 'answer' => __("Ko'paytma ko'rinishi")],
            'labels' => ['square' => __("Plitkalar kvadrat hosil qildi: to'la kvadrat."), 'note' => __("To'rtburchak tomonlari — ko'paytuvchilar.")],
            'theory' => __("Kvadrat uchhadning ildizlari x₁ va x₂ bo'lsa, u a(x − x₁)(x − x₂) ko'rinishida ajraladi. Diskriminant manfiy bo'lsa, haqiqiy ko'paytuvchilarga ajralmaydi."),
            'formula' => 'ax² + bx + c = a(x − x₁)(x − x₂)',
            'tasks' => [__("x² + 6x + 9 qanday to'rtburchak beradi?"), __('x² + 7x + 10 ni ajrating.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function biquadraticEquation(): array
    {
        return [
            'controls' => [
                self::range('p', __('Birinchi qiymat t₁'), -5, 9, 1, 1, ''),
                self::range('q', __('Ikkinchi qiymat t₂'), -5, 9, 1, 4, ''),
            ],
            'readouts' => ['swap' => __('Almashtirilgan tenglama'), 'middle' => __('t ning qiymatlari'), 'roots' => __('x ning qiymatlari')],
            'labels' => [
                'none' => __("ildizi yo'q"),
                'negative' => __('Manfiy t dan haqiqiy ildiz chiqmaydi.'),
                'note' => __("Grafik y o'qiga nisbatan simmetrik, ildizlar juft-juft."),
            ],
            'theory' => __("ax⁴ + bx² + c = 0 ko'rinishdagi tenglama bikvadrat deyiladi. x² = t almashtirish uni kvadrat tenglamaga keltiradi. Musbat t ikkita, nol bitta ildiz beradi, manfiy t ildiz bermaydi."),
            'formula' => 'x² = t ⇒ at² + bt + c = 0',
            'tasks' => [__("To'rtta ildiz qachon chiqadi?"), __('x⁴ − 5x² + 4 = 0 ni yeching.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function midline(): array
    {
        return [
            'controls' => [
                self::range('bottom', __('Pastki asos a'), 4, 12, 1, 10, ''),
                self::range('top', __('Yuqori asos b'), 0, 10, 1, 4, ''),
                self::range('height', __('Shakl balandligi h'), 3, 8, 1, 5, ''),
            ],
            'readouts' => ['middle' => __("O'rta chiziq"), 'area' => __('Shakl yuzi'), 'kind' => __('Shakl turi')],
            'labels' => [
                'triangle' => __('uchburchak'),
                'parallelogram' => __('parallelogramm'),
                'trapezoid' => __('trapetsiya'),
                'note' => __('Ikkita teng trapetsiya parallelogramm hosil qiladi, uning tomoni a + b.'),
                'triangleNote' => __("Yuqori asos 0: o'rta chiziq asosning yarmi."),
            ],
            'theory' => __("Uchburchak o'rta chizig'i uchinchi tomonga parallel va uning yarmiga teng. Trapetsiya o'rta chizig'i asoslarga parallel va ular yig'indisining yarmiga teng. Yuzi o'rta chiziq bilan balandlik ko'paytmasi."),
            'formula' => 'm = (a + b) / 2, S = m · h',
            'tasks' => [__('Kichik asosni 0 qiling: qanday shakl chiqadi?'), __("O'rta chizig'i 9, bitta asosi 6. Ikkinchisi qancha?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function heronFormula(): array
    {
        return [
            'controls' => [
                self::range('a', __('Tomon a'), 2, 15, 1, 5, ''),
                self::range('b', __('Tomon b'), 2, 15, 1, 6, ''),
                self::range('c', __('Tomon c'), 2, 15, 1, 7, ''),
            ],
            'readouts' => ['half' => __('Yarim perimetr p'), 'area' => __('Uchburchak yuzi'), 'height' => __('c ga tushirilgan balandlik')],
            'labels' => [
                'never' => __("Bunday uchburchak yo'q"),
                'rule' => __("Ikki tomon yig'indisi uchinchisidan katta bo'lishi kerak."),
                'note' => __('Birlik kvadratlar formulani taqriban tasdiqlaydi.'),
            ],
            'theory' => __("Uchburchakning uch tomoni ma'lum bo'lsa, yuzini balandliksiz topish mumkin. Avval yarim perimetr p, keyin p(p − a)(p − b)(p − c) ning kvadrat ildizi hisoblanadi."),
            'formula' => 'S = √(p(p − a)(p − b)(p − c))',
            'tasks' => [__('13, 14, 15 tomonli uchburchak yuzini toping.'), __('3, 4, 8 tomonli uchburchak bormi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function trigRatios(): array
    {
        return [
            'controls' => [
                self::range('angle', __("O'tkir burchak α"), 10, 80, 1, 35, '°'),
            ],
            'readouts' => ['sin' => __('Sinus'), 'cos' => __('Kosinus'), 'tan' => __('Tangens')],
            'labels' => [
                'equal' => __('Katetlar teng: tg 45° = 1.'),
                'half' => __('30° qarshisidagi katet gipotenuzaning yarmi.'),
                'note' => __("Barcha o'lchamlarda nisbat bir xil, chunki uchburchaklar o'xshash."),
            ],
            'theory' => __("To'g'ri burchakli uchburchakda sinus — qarshi katetning gipotenuzaga, kosinus — yopishgan katetning gipotenuzaga, tangens — qarshi katetning yopishganiga nisbati. Ular faqat burchakka bog'liq."),
            'formula' => 'sin α = a/c, cos α = b/c, tg α = a/b',
            'tasks' => [__('30° da sinusni aniqlang.'), __('Qaysi burchakda sinus va kosinus teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function similarTriangles(): array
    {
        return [
            'controls' => [
                self::choice('sign', __("O'xshashlik alomati"), ['angles' => __('Ikki burchak'), 'both' => __('Ikki tomon va burchak'), 'sides' => __('Uch tomon')], 'angles'),
                self::range('k', __("O'xshashlik koeffitsiyenti k"), 0.5, 3, 0.25, 1.75, ''),
            ],
            'readouts' => ['sides' => __('Tomonlar nisbati'), 'angles' => __('Teng burchaklar'), 'perimeters' => __('Perimetrlar nisbati')],
            'labels' => [
                'notes' => [
                    'angles' => __("Ikki burchak teng bo'lsa, uchinchisi ham teng."),
                    'both' => __("Bir xil burchakni o'rab turgan tomonlar bir xil marta oshgan."),
                    'sides' => __("Uchala nisbat teng, burchaklar o'z-o'zidan teng chiqadi."),
                ],
            ],
            'theory' => __("Uchburchaklar o'xshash bo'lishi uchun ikki burchagi teng; ikki tomoni proporsional va orasidagi burchagi teng; yoki uch tomoni proporsional bo'lishi yetarli."),
            'formula' => 'a₁/a = b₁/b = c₁/c = k',
            'tasks' => [__("Hamma teng tomonli uchburchaklar o'xshashmi?"), __("k = 1 bo'lsa, uchburchaklar qanday?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function similarAreas(): array
    {
        return [
            'controls' => [
                self::choice('figure', __('Shakl'), ['triangle' => __('Uchburchak'), 'square' => __('Kvadrat shakli')], 'triangle'),
                self::range('k', __('Kattalashtirish k'), 1, 7, 1, 3, ''),
            ],
            'readouts' => ['sides' => __('Tomonlar nisbati'), 'perimeters' => __('Perimetrlar nisbati'), 'areas' => __('Yuzalar nisbati')],
            'labels' => ['notes' => ['triangle' => __('Qatorlarda 1, 3, 5, … ta uchburchak, jami k².'), 'square' => __('k qatorda k tadan kvadrat.')]],
            'theory' => __("O'xshash shakllar perimetrlari nisbati k ga, yuzalari nisbati k² ga teng. Tomon 3 marta oshsa, yuza 9 marta oshadi."),
            'formula' => 'S₁ : S = k²',
            'tasks' => [__("Pitsa diametri 2 marta oshsa, u necha marta ko'p?"), __("Yuzalar nisbati 25 bo'lsa, tomonlar nisbati qancha?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function rightTriangleMetric(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Nimani ko'ramiz"), ['similar' => __("O'xshash uchburchaklar"), 'areas' => __('Yuzalar tengligi')], 'areas'),
                self::range('m', __("Gipotenuza bo'lagi m"), 1, 9, 1, 4, ''),
                self::range('n', __("Gipotenuza bo'lagi n"), 1, 9, 1, 9, ''),
            ],
            'readouts' => ['height' => __('Balandlik h'), 'legs' => __('Katetlar'), 'check' => __('Pifagor bilan tekshirish')],
            'labels' => [
                'notes' => [
                    'similar' => __("Ko'k va qovoqrangi uchburchaklar burchaklari bir xil."),
                    'areas' => __("m × n to'rtburchak va tomoni h bo'lgan kvadrat yuzasi teng."),
                ],
            ],
            'theory' => __("To'g'ri burchak uchidan tushirilgan balandlik uchburchakni o'ziga va bir-biriga o'xshash ikki uchburchakka bo'ladi. Balandlik kvadrati gipotenuza bo'laklari ko'paytmasiga teng."),
            'formula' => 'h² = m · n, a² = c · n, b² = c · m',
            'tasks' => [__('m = 4, n = 9 da balandlik qancha?'), __("Qachon balandlik eng katta bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function chordProducts(): array
    {
        return [
            'controls' => [
                self::range('place', __('Markazdan P gacha masofa d'), 0, 9, 0.5, 2.5, ''),
                self::range('first', __('Birinchi chiziq burchagi'), -30, 30, 5, 20, '°'),
                self::range('second', __('Ikkinchi chiziq burchagi'), -80, 80, 5, -25, '°'),
            ],
            'readouts' => ['first' => __("Birinchi ko'paytma"), 'second' => __("Ikkinchi ko'paytma"), 'power' => __('Nuqta darajasi')],
            'labels' => [
                'miss' => __('aylanani kesmaydi'),
                'inside' => __('Nuqta aylana ichida: vatarlar kesishadi.'),
                'on' => __("Nuqta aylanada: bitta bo'lak nolga teng."),
                'outside' => __('Nuqta tashqarida: kesuvchilar chiqadi.'),
            ],
            'theory' => __("Aylana ichida kesishgan ikki vatar bo'laklari ko'paytmasi teng: AP · PB = CP · PD. Tashqaridagi nuqtadan o'tkazilgan kesuvchilar uchun ham kesmalar ko'paytmasi o'zgarmas va urinma kvadratiga teng."),
            'formula' => 'AP · PB = CP · PD = |d² − R²|',
            'tasks' => [__("P markazda bo'lsa, ko'paytma nechaga teng?"), __("Burchakni o'zgartiring: ko'paytma o'zgaradimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function powerFunction(): array
    {
        return [
            'controls' => [
                self::range('n', __("Ko'rsatkich n"), -3, 6, 1, 3, ''),
                self::range('x', __('Argument x'), -3, 3, 0.25, 1.25, ''),
            ],
            'readouts' => ['parity' => __('Juft yoki toqligi'), 'domain' => __('Aniqlanish sohasi'), 'value' => __('Tanlangan nuqtada')],
            'labels' => [
                'even' => __('juft funksiya'),
                'odd' => __('toq funksiya'),
                'zero' => __("Nolinchi daraja: y = 1 to'g'ri chiziq (x ≠ 0)."),
                'notes' => [
                    __('Juft: x va −x da qiymatlar bir xil.'),
                    __('Toq: x va −x da qiymatlar qarama-qarshi.'),
                    __("Manfiy ko'rsatkich: grafik ikki bo'lakdan iborat, o'qlarga yaqinlashadi."),
                ],
            ],
            'theory' => __("y = xⁿ funksiya n juft bo'lsa juft, toq bo'lsa toq. Juft funksiya grafigi y o'qiga, toq funksiyaniki koordinata boshiga nisbatan simmetrik. n manfiy bo'lsa, x = 0 da aniqlanmagan."),
            'formula' => 'y = xⁿ',
            'tasks' => [__('0 < x < 1 da x² va x³ dan qaysi biri katta?'), __("y = x⁻² qiymatlari manfiy bo'ladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function negativePowers(): array
    {
        return [
            'controls' => [
                self::range('a', __('Daraja asosi a'), 2, 10, 1, 2, ''),
                self::range('n', __("Daraja ko'rsatkichi n"), -4, 4, 1, -3, ''),
            ],
            'readouts' => ['value' => __('Daraja qiymati'), 'decimal' => __("O'nli ko'rinishi"), 'pair' => __("Qarama-qarshi ko'rsatkichlar")],
            'labels' => [
                'positive' => __("Musbat ko'rsatkich: asos bir necha marta ko'paytiriladi."),
                'zero' => __('Har qanday nolmas sonning 0-darajasi 1.'),
                'negative' => __("Manfiy ko'rsatkich: teskari son darajasi."),
            ],
            'theory' => __("Ko'rsatkich 1 ga kamaysa, daraja asosga bo'linadi. Shuning uchun a⁰ = 1, a⁻ⁿ = 1/aⁿ (a ≠ 0). Natural ko'rsatkichli daraja xossalari butun ko'rsatkichda ham o'rinli."),
            'formula' => 'a⁻ⁿ = 1/aⁿ, a⁰ = 1',
            'tasks' => [__('2⁻³ ni kasr qilib yozing.'), __('10⁻² nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function standardForm(): array
    {
        return [
            'controls' => [
                self::range('a', __("Ko'paytuvchi a"), 1, 9.9, 0.1, 6.4, ''),
                self::range('n', __('Son tartibi n'), -10, 11, 1, 6, ''),
            ],
            'readouts' => ['standard' => __('Standart shakl'), 'usual' => __('Oddiy yozuv'), 'shift' => __('Vergul suriladi')],
            'labels' => [
                'right' => __("xona o'ngga"),
                'left' => __('xona chapga'),
                'near' => __("Shunga yaqin o'lcham (metrda):"),
                'things' => [
                    -10 => __('atom'),
                    -5 => __('qon hujayrasi'),
                    -3 => __('chumoli'),
                    0 => __("bola bo'yi"),
                    3 => __("tog' balandligi"),
                    7 => __('Yer diametri'),
                    9 => __('Quyosh diametri'),
                    11 => __('Yerdan Quyoshgacha masofa'),
                ],
            ],
            'theory' => __("Sonni a · 10ⁿ ko'rinishida yozish (1 ≤ a < 10) uning standart shakli deyiladi, n — son tartibi. Juda katta va juda kichik sonlar shunday qulay yoziladi."),
            'formula' => 'x = a · 10ⁿ, 1 ≤ a < 10',
            'tasks' => [__('Yer radiusi 6 400 000 m. Standart shaklda yozing.'), __('0.00035 ning tartibi qancha?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function numberSequences(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Ketma-ketlik turi'), ['squares' => __('Kvadrat sonlar'), 'triangles' => __('Uchburchak sonlar'), 'fibonacci' => __('Fibonachchi'), 'inverse' => __('Teskari sonlar 1/n')], 'fibonacci'),
                self::range('n', __('Hadlar soni n'), 1, 10, 1, 7, ''),
            ],
            'readouts' => ['formula' => __('Qoidasi'), 'member' => __('Tanlangan had'), 'terms' => __('Birinchi hadlar')],
            'labels' => [
                'notes' => [
                    'squares' => __("Har qadamda toq sondagi nuqtalar qo'shiladi."),
                    'triangles' => __("Har qatorda bitta nuqta ko'proq."),
                    'fibonacci' => __("Har bir had oldingi ikkitasining yig'indisi."),
                    'inverse' => __('Hadlar kamayib, nolga yaqinlashadi.'),
                ],
            ],
            'theory' => __('Natural sonlar bilan raqamlab chiqilgan sonlar qatori ketma-ketlik deyiladi. Uni n-had formulasi yoki avvalgi hadlar orqali (rekurrent) berish mumkin.'),
            'formula' => 'aₙ = f(n)',
            'tasks' => [__("Ikki qo'shni uchburchak son yig'indisi qanday son?"), __('Fibonachchi qatorini davom ettiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function infiniteProgression(): array
    {
        return [
            'controls' => [
                self::range('q', __('Maxraj q (foizda)'), 10, 90, 5, 50, '%'),
            ],
            'readouts' => ['sum' => __("Cheksiz yig'indi"), 'partial' => __("Dastlabki yig'indilar"), 'rest' => __('Qolgan farq')],
            'labels' => [
                'half' => __("Har bo'lak qolgan joyning yarmini egallaydi: to'rtburchak yuzi 2."),
                'note' => __("Sakrashlar maydalashib, yashil chiziqdan o'tmaydi."),
            ],
            'theory' => __("|q| < 1 bo'lsa, geometrik progressiya hadlari nolga yaqinlashadi va cheksiz yig'indi S = b₁/(1 − q) songa intiladi. Davriy kasrlar shunday yig'indilar."),
            'formula' => 'S = b₁ / (1 − q), |q| < 1',
            'tasks' => [__('1 + 1/2 + 1/4 + … nechaga teng?'), __('0.(9) = 1 ni progressiya bilan tushuntiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function trigIdentity(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Burchak α'), 0, 360, 5, 40, '°'),
            ],
            'readouts' => ['squares' => __("Kvadratlar yig'indisi"), 'tan' => __('Tangens orqali'), 'values' => __('Sinus va kosinus')],
            'labels' => ['axis' => __("Nuqta o'qda: biri 1, ikkinchisi 0."), 'note' => __('Biri kamaysa, ikkinchisi shuncha ortadi.')],
            'theory' => __("Birlik aylanada sin α va cos α — gipotenuzasi 1 bo'lgan uchburchak katetlari, shuning uchun kvadratlari yig'indisi 1. Undan 1 + tg²α = 1/cos²α kelib chiqadi."),
            'formula' => 'sin²α + cos²α = 1',
            'tasks' => [__("sin α = 0.6 bo'lsa, cos α ni toping."), __('Qaysi burchakda ikkala qism teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function reductionFormulas(): array
    {
        return [
            'controls' => [
                self::choice('base', __('Asosiy burchak'), [90 => 'π/2', 180 => 'π', 270 => '3π/2', 360 => '2π'], '180'),
                self::choice('sign', __('Burchak ishorasi'), ['minus' => '− α', 'plus' => '+ α'], 'minus'),
                self::range('angle', __("O'tkir burchak α"), 10, 80, 5, 30, '°'),
            ],
            'readouts' => ['sin' => __('Sinus uchun'), 'cos' => __('Kosinus uchun'), 'tan' => __('Tangens uchun')],
            'labels' => ['change' => __("Vertikal o'qdan hisoblandi: sinus kosinusga almashadi."), 'keep' => __("Gorizontal o'qdan hisoblandi: funksiya nomi saqlanadi.")],
            'theory' => __("Keltirish formulalari har qanday burchakni o'tkir burchakka keltiradi. π va 2π dan hisoblaganda funksiya nomi saqlanadi, π/2 va 3π/2 dan hisoblaganda almashadi. Ishora boshlang'ich funksiyaning chorakdagi ishorasi bo'yicha qo'yiladi."),
            'formula' => 'sin(π − α) = sin α',
            'tasks' => [__('sin 150° ni toping.'), __('cos 210° nega manfiy?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sineTheorem(): array
    {
        return [
            'controls' => [
                self::range('A', __('Burchak A'), 20, 85, 5, 50, '°'),
                self::range('B', __('Burchak B'), 20, 85, 5, 70, '°'),
                self::range('R', __('Tashqi aylana radiusi R'), 2, 8, 0.5, 5, ''),
            ],
            'readouts' => ['sides' => __('Uchburchak tomonlari'), 'ratio' => __('Umumiy nisbat'), 'third' => __('Uchinchi burchak')],
            'labels' => ['right' => __("To'g'ri burchak qarshisidagi tomon — diametr."), 'note' => __('Uchala nisbat ham 2R ga teng.')],
            'theory' => __("Uchburchak tomonlari qarshisidagi burchak sinuslariga proporsional, nisbat tashqi chizilgan aylana diametriga teng. Bir tomon va ikki burchak ma'lum bo'lsa, qolgan tomonlar shundan topiladi."),
            'formula' => 'a/sin A = b/sin B = c/sin C = 2R',
            'tasks' => [__('Eng katta burchak qarshisida qaysi tomon yotadi?'), __('a = 10, A = 30°. Diametr nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function cosineTheorem(): array
    {
        return [
            'controls' => [
                self::range('a', __('Tomon a'), 3, 9, 1, 5, ''),
                self::range('b', __('Tomon b'), 3, 9, 1, 7, ''),
                self::range('angle', __('Oradagi burchak γ'), 10, 170, 5, 60, '°'),
            ],
            'readouts' => ['side' => __('Uchinchi tomon'), 'squares' => __("Kvadratlar yig'indisi"), 'extra' => __('Tuzatma had')],
            'labels' => [
                'right' => __("To'g'ri burchak: tuzatma 0, Pifagor teoremasi."),
                'acute' => __("O'tkir burchak: c² kvadratlar yig'indisidan kichik."),
                'obtuse' => __("O'tmas burchak: c² kvadratlar yig'indisidan katta."),
            ],
            'theory' => __("Uchburchak tomonining kvadrati qolgan ikki tomon kvadratlari yig'indisidan ular ko'paytmasining ikkilanganini burchak kosinusiga ko'paytirib ayirilganiga teng. 90° da Pifagor teoremasi chiqadi."),
            'formula' => 'c² = a² + b² − 2ab cos γ',
            'tasks' => [__("Tomonlari 5, 6, 7 bo'lgan uchburchak burchagini toping."), __('60° da formula qanday soddalashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function triangleAreaFormulas(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Hisoblash usuli'), ['sine' => __('Ikki tomon va burchak'), 'height' => __('Asos va balandlik'), 'inner' => __('Ichki aylana'), 'outer' => __('Tashqi aylana')], 'sine'),
                self::range('a', __('Tomon a'), 3, 9, 1, 6, ''),
                self::range('b', __('Tomon b'), 3, 9, 1, 8, ''),
                self::range('angle', __('Oradagi burchak γ'), 20, 150, 5, 55, '°'),
            ],
            'readouts' => ['area' => __('Uchburchak yuzi'), 'steps' => __("Hisoblash yo'li"), 'radii' => __('Aylanalar radiuslari')],
            'labels' => [
                'notes' => [
                    'sine' => __("Balandlik h = a · sin γ, shuning uchun sinus paydo bo'ladi."),
                    'height' => __("Uchburchak shu asosli to'rtburchakning yarmi."),
                    'inner' => __("Yuz uchta kichik uchburchakdan yig'iladi, balandligi r."),
                    'outer' => __('Sinuslar teoremasidan sin γ = c/2R.'),
                ],
            ],
            'theory' => __('Uchburchak yuzini asos va balandlik, ikki tomon va orasidagi burchak, yarim perimetr va ichki aylana radiusi, uch tomon va tashqi aylana radiusi orqali topish mumkin.'),
            'formula' => 'S = ½ab sin γ = pr = abc/4R',
            'tasks' => [__("Qaysi burchakda yuz eng katta bo'ladi?"), __('Hamma usul bir xil javob beradimi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function nthRoot(): array
    {
        return [
            'controls' => [
                self::range('n', __('Ildiz darajasi n'), 2, 6, 1, 3, ''),
                self::range('a', __('Ildiz ostidagi son a'), -64, 64, 1, 27, ''),
            ],
            'readouts' => ['root' => __('Arifmetik ildiz'), 'check' => __("Darajaga ko'tarib tekshirish"), 'count' => __('xⁿ = a ildizlari soni')],
            'labels' => [
                'none' => __("haqiqiy ildizi yo'q"),
                'odd' => __('Toq daraja: gorizontal chiziq grafikni bir marta kesadi.'),
                'even' => __('Juft daraja: ikkita kesishish, arifmetik ildiz — musbati.'),
                'negative' => __("Juft daraja manfiy bo'lmaydi, kesishish yo'q."),
            ],
            'theory' => __("a sonning n-darajali ildizi deb n-darajasi a ga teng songa aytiladi. Juft n da manfiy sonning haqiqiy ildizi yo'q, arifmetik ildiz esa manfiy bo'lmagan ildiz. Toq n da ildiz har doim bitta."),
            'formula' => '(ⁿ√a)ⁿ = a',
            'tasks' => [__('³√(−27) ni toping.'), __('⁴√16 va ⁴√(−16) ni solishtiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rationalPowers(): array
    {
        return [
            'controls' => [
                self::range('a', __('Asos a'), 2, 64, 1, 8, ''),
                self::range('m', __("Ko'rsatkich surati m"), -4, 5, 1, 2, ''),
                self::range('n', __("Ko'rsatkich maxraji n"), 2, 6, 1, 3, ''),
            ],
            'readouts' => ['radical' => __("Ildiz ko'rinishida"), 'steps' => __('Hisoblash qadamlari'), 'value' => __('Daraja qiymati')],
            'labels' => [
                'whole' => __("Ko'rsatkich butun songa teng, ildiz kerak emas."),
                'negative' => __("Manfiy ko'rsatkich teskari sonni beradi."),
                'note' => __("Kulrang nuqtalar kasr ko'rsatkichlar, ular bitta silliq egri chiziqda."),
            ],
            'theory' => __("Musbat a uchun aᵐᐟⁿ = ⁿ√(aᵐ). Maxraj ildiz darajasini, surat esa oddiy darajani bildiradi. Daraja xossalari ratsional ko'rsatkichda ham saqlanadi."),
            'formula' => 'aᵐᐟⁿ = ⁿ√(aᵐ), a > 0',
            'tasks' => [__("8²ᐟ³ ni og'zaki hisoblang."), __('16⁻³ᐟ⁴ nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function hornerScheme(): array
    {
        return [
            'controls' => [
                self::range('a', __('x³ oldidagi son'), 1, 5, 1, 1, ''),
                self::range('b', __('x² oldidagi son'), -9, 9, 1, -6, ''),
                self::range('c', __('x oldidagi son'), -15, 15, 1, 11, ''),
                self::range('d', __('Ozod son'), -20, 20, 1, -6, ''),
                self::range('x', __("Bo'luvchidagi c"), -4, 4, 1, 2, ''),
            ],
            'readouts' => ['given' => __("Berilgan ko'phad"), 'quotient' => __("Bo'linma Q(x)"), 'rest' => __('Qoldiq')],
            'labels' => [
                'quotient' => __("Bo'linma"),
                'rest' => __('Qoldiq'),
                'root' => __("Qoldiq 0: c ko'phadning ildizi."),
                'note' => __("Oxirgi katak — qoldiq, qolganlari bo'linma koeffitsiyentlari."),
            ],
            'theory' => __("P(x) ni (x − c) ga bo'lganda qoldiq P(c) ga teng — bu Bezu teoremasi. Gorner sxemasida har bir yangi son: yuqoridagi koeffitsiyent + avvalgi son · c. Qoldiq 0 bo'lsa, c — ildiz."),
            'formula' => 'P(x) = (x − c) · Q(x) + P(c)',
            'tasks' => [__("Qaysi c da qoldiq 0 bo'ladi?"), __("x³ − 8 ni x − 2 ga bo'ling.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function exponentialEquation(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Masala turi'), ['equal' => __('Tenglama ='), 'greater' => __('Tengsizlik >'), 'less' => __('Tengsizlik <')], 'equal'),
                self::choice('base', __('Daraja asosi'), [2 => '2', 3 => '3', '0.5' => '0.5'], '2'),
                self::range('c', __("O'ng tomondagi son"), 0.5, 16, 0.5, 8, ''),
            ],
            'readouts' => ['task' => __('Berilgan masala'), 'answer' => __('Yechimi'), 'logarithm' => __('Logarifm orqali')],
            'labels' => [
                'equal' => __('Funksiya monoton, shuning uchun kesishish nuqtasi bitta.'),
                'grows' => __("Asos 1 dan katta: funksiya o'sadi, belgi saqlanadi."),
                'falls' => __('Asos 1 dan kichik: funksiya kamayadi, belgi almashadi.'),
            ],
            'theory' => __("aˣ = b tenglama b > 0 da yagona yechimga ega. Ikkala qismni bir xil asosga keltirsak, ko'rsatkichlar tenglashtiriladi. Tengsizlikda a > 1 bo'lsa belgi saqlanadi, 0 < a < 1 bo'lsa almashadi."),
            'formula' => 'aˣ = aᵇ ⇒ x = b',
            'tasks' => [__('2ˣ = 8 ni yeching.'), __('0.5ˣ > 4 da belgi nega almashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function logarithmMeaning(): array
    {
        return [
            'controls' => [
                self::range('a', __('Logarifm asosi a'), 2, 5, 1, 2, ''),
                self::range('n', __('Logarifm qiymati'), -3, 6, 1, 3, ''),
                self::range('m', __('Ikkinchi logarifm'), -2, 3, 1, 2, ''),
            ],
            'readouts' => ['log' => __('Logarifm'), 'power' => __("Daraja ko'rinishida"), 'sum' => __("Ko'paytma logarifmi")],
            'labels' => [
                'numbers' => __("sonlar (ko'paytiriladi)"),
                'powers' => __("logarifmlar (qo'shiladi)"),
                'zero' => __('1 ning logarifmi har doim 0.'),
                'negative' => __('1 dan kichik son: logarifm manfiy.'),
                'note' => __("Yuqorida ko'paytirish, pastda qo'shish: logarifm ularni bog'laydi."),
            ],
            'theory' => __("b sonning a asosga ko'ra logarifmi — b ni hosil qilish uchun a ni ko'tarish kerak bo'lgan daraja. Ko'paytma logarifmi logarifmlar yig'indisiga, bo'linmaniki ayirmasiga teng."),
            'formula' => 'aˣ = b ⇔ x = logₐ b',
            'tasks' => [__('log₂ 32 nechaga teng?'), __('log₃ (1/9) ni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function naturalLogarithm(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Logarifm turi'), ['decimal' => __("O'nli lg"), 'natural' => __('Natural ln')], 'decimal'),
                self::range('a', __('Sonning boshidagi raqam'), 1, 9, 1, 5, '', ['kind' => ['decimal']]),
                self::range('k', __('Nollar soni'), 0, 4, 1, 3, '', ['kind' => ['decimal']]),
                self::range('n', __('Yiliga necha marta foiz'), 1, 365, 1, 4, '', ['kind' => ['natural']]),
            ],
            'readouts' => ['decimal' => __("O'nli logarifm"), 'natural' => __('Natural logarifm'), 'number' => __('e ga yaqinlashish')],
            'labels' => [
                'bank' => __("1 so'm yiliga 100% bilan qo'yildi, foiz n marta qo'shiladi"),
                'notes' => ['decimal' => __('Har 10 marta kattalashganda logarifm 1 ga oshadi.'), 'natural' => __("Foiz qancha tez-tez qo'shilsa ham, e dan oshmaydi.")],
            ],
            'theory' => __("Asosi 10 bo'lgan logarifm o'nli (lg), asosi e ≈ 2.718 bo'lgani natural (ln) deyiladi. (1 + 1/n)ⁿ ifoda n oshganda e soniga yaqinlashadi."),
            'formula' => 'lg x = log₁₀ x, ln x = logₑ x',
            'tasks' => [__('lg 1000 va lg 0.01 ni toping.'), __("n ni 365 qiling: foiz har kuni qo'shilsa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function logarithmEquation(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Masala turi'), ['equal' => __('Tenglama ='), 'greater' => __('Tengsizlik >'), 'less' => __('Tengsizlik <')], 'less'),
                self::choice('base', __('Logarifm asosi'), [2 => '2', 3 => '3', '0.5' => '0.5'], '2'),
                self::range('shift', __('Siljish: x − s'), -2, 4, 1, 1, ''),
                self::range('c', __("O'ng tomondagi son"), -3, 3, 0.5, 2, ''),
            ],
            'readouts' => ['task' => __('Berilgan masala'), 'domain' => __('Aniqlanish sohasi'), 'answer' => __('Yechimi')],
            'labels' => [
                'closed' => __('taqiqlangan'),
                'equal' => __('Bitta yechim va u aniqlanish sohasida yotadi.'),
                'grows' => __('Asos 1 dan katta: belgi saqlanadi.'),
                'falls' => __('Asos 1 dan kichik: belgi almashadi.'),
            ],
            'theory' => __("Logarifm ostidagi ifoda musbat bo'lishi shart — bu aniqlanish sohasi. logₐ x = c dan x = aᶜ. Tengsizlikda asos 1 dan kichik bo'lsa, belgi almashadi."),
            'formula' => 'logₐ x = c ⇔ x = aᶜ, x > 0',
            'tasks' => [__('log₂(x − 1) = 3 ni yeching.'), __('Qizil sohadagi x nega javobga kirmaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function additionFormulas(): array
    {
        return [
            'controls' => [
                self::range('a', __('Birinchi burchak α'), 10, 70, 5, 35, '°'),
                self::range('b', __('Ikkinchi burchak β'), 10, 70, 5, 30, '°'),
            ],
            'readouts' => ['sin' => __("Yig'indi sinusi"), 'cos' => __("Yig'indi kosinusi"), 'wrong' => __('Xato usul')],
            'labels' => ['right' => __("Yig'indi 90°: sinusi 1, kosinusi 0."), 'note' => __("P nuqta balandligi ikki kesma yig'indisi.")],
            'theory' => __("Yig'indi sinusi sinuslar yig'indisiga teng emas: sin(α + β) = sin α cos β + cos α sin β. Kosinus uchun cos(α + β) = cos α cos β − sin α sin β. Bu formulalardan qolganlari kelib chiqadi."),
            'formula' => 'sin(α + β) = sin α cos β + cos α sin β',
            'tasks' => [__('sin 75° ni 45° + 30° orqali toping.'), __("α + β = 90° bo'lsa nima chiqadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function doubleAngle(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Burchak α'), 5, 85, 5, 30, '°'),
            ],
            'readouts' => ['sin' => __('Ikkilangan burchak sinusi'), 'cos' => __('Ikkilangan burchak kosinusi'), 'half' => __('Darajani pasaytirish')],
            'labels' => ['top' => __('2α = 90°: sin 2α eng katta qiymatga yetdi.'), 'note' => __('Binafsha uchburchakda aylanaga tiralgan burchak α, markaziysi 2α.')],
            'theory' => __("Qo'shish formulasida β = α desak, sin 2α = 2 sin α cos α va cos 2α = cos²α − sin²α chiqadi. Ulardan yarim burchak va darajani pasaytirish formulalari olinadi."),
            'formula' => 'sin 2α = 2 sin α cos α, cos 2α = 2cos²α − 1',
            'tasks' => [__("sin 2α eng katta bo'ladigan α ni toping."), __('cos 2α qachon manfiy?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sumToProduct(): array
    {
        return [
            'controls' => [
                self::range('a', __("Birinchi to'lqin a"), 1, 10, 1, 7, ''),
                self::range('b', __("Ikkinchi to'lqin b"), 1, 10, 1, 6, ''),
            ],
            'readouts' => ['formula' => __("Ko'paytma ko'rinishi"), 'middle' => __("O'rtacha chastota"), 'beat' => __('Qobiq chastotasi')],
            'labels' => ['same' => __("Bir xil to'lqinlar: balandlik ikki barobar."), 'note' => __("Binafsha qobiq — kosinus ko'paytuvchisi.")],
            'theory' => __("sin a + sin b = 2 sin((a + b)/2) cos((a − b)/2). Yig'indini ko'paytmaga aylantirish tenglama yechishni osonlashtiradi. Tovushda bu formula ikki yaqin nota zarbini tushuntiradi."),
            'formula' => 'sin a + sin b = 2 sin((a+b)/2) cos((a−b)/2)',
            'tasks' => [__("a va b ni yaqinlashtiring: zarb qanday o'zgaradi?"), __('sin 75° + sin 15° ni hisoblang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function inverseTrig(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Teskari funksiya'), ['arcsin' => __('Arksinus'), 'arccos' => __('Arkkosinus'), 'arctg' => __('Arktangens')], 'arcsin'),
                self::range('value', __('Berilgan qiymat'), -1, 1, 0.05, 0.5, ''),
            ],
            'readouts' => ['angle' => __('Topilgan burchak'), 'radian' => __('Radianda'), 'range' => __('Qiymatlar sohasi')],
            'labels' => [
                'notes' => [
                    'arcsin' => __('Yashil yoy — arksinus burchaklari yotadigan soha.'),
                    'arccos' => __('Arkkosinus faqat yuqori yarim aylanadan olinadi.'),
                    'arctg' => __("Qiymat 3 marta kattalashtirildi: tangens istalgan son bo'lishi mumkin."),
                ],
            ],
            'theory' => __("arcsin a — sinusi a ga teng, [−π/2; π/2] oraliqdagi burchak. arccos a oralig'i [0; π], arctg a oralig'i (−π/2; π/2). Oraliq cheklangani uchun javob yagona."),
            'formula' => 'arcsin a + arccos a = π/2',
            'tasks' => [__('arcsin 0.5 va arccos 0.5 ni solishtiring.'), __('arccos(−1) nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function stereometryAxioms(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Nima berilgan'), [
                    'points' => __('Uch nuqta'),
                    'point' => __('Chiziq va nuqta'),
                    'cross' => __('Kesishgan chiziqlar'),
                    'line' => __('Bitta chiziq'),
                    'meet' => __('Ikki tekislik'),
                ], 'points'),
            ],
            'readouts' => ['given' => __('Berilganlar'), 'planes' => __("O'tadigan tekisliklar")],
            'labels' => [
                'word' => __('Tekisliklar soni'),
                'many' => __("cheksiz ko'p"),
                'given' => [
                    'points' => __('A, B, C bir chiziqda emas'),
                    'point' => __('chiziq va undan tashqari A'),
                    'cross' => __('O nuqtada kesishgan chiziqlar'),
                    'line' => __('A va B orqali chiziq'),
                    'meet' => __('umumiy M nuqta'),
                ],
                'notes' => [
                    'points' => __('Uch nuqta tekislikni bir qiymatli aniqlaydi.'),
                    'point' => __("Chiziqda ikki nuqta olsak, yana uch nuqta bo'ladi."),
                    'cross' => __('Kesishgan ikki chiziq bitta tekislikda yotadi.'),
                    'line' => __('Tekisliklar kitob varaqlaridek chiziq atrofida aylanadi.'),
                    'meet' => __("Umumiy nuqta bo'lsa, umumiy chiziq ham bor."),
                ],
            ],
            'theory' => __("Bir to'g'ri chiziqda yotmagan uch nuqta orqali yagona tekislik o'tadi. Ikki tekislikning umumiy nuqtasi bo'lsa, ular to'g'ri chiziq bo'ylab kesishadi."),
            'formula' => null,
            'tasks' => [__('Uch oyoqli stol nega qimirlamaydi?'), __('Ikki parallel chiziq tekislikni aniqlaydimi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function spaceLines(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Chiziqlar joylashuvi'), ['cross' => __('Kesishadi'), 'parallel' => __('Parallel chiziqlar juftligi'), 'skew' => __('Ayqash, 90°'), 'diagonal' => __('Ayqash, 45°')], 'skew'),
            ],
            'readouts' => ['lines' => __('Tanlangan chiziqlar'), 'angle' => __('Orasidagi burchak'), 'plane' => __('Umumiy tekislik')],
            'labels' => [
                'one' => __('mavjud'),
                'none' => __("yo'q"),
                'notes' => [
                    'cross' => __('Umumiy nuqta bor, ikkalasi yashil tekislikda yotadi.'),
                    'parallel' => __("Umumiy nuqta yo'q, lekin bitta tekislikda yotadi."),
                    'skew' => __("Punktir — parallel ko'chirilgan chiziq, burchak shundan topiladi."),
                    'diagonal' => __("Yoq diagonalini ko'chirsak, AB bilan 45° hosil bo'ladi."),
                ],
            ],
            'theory' => __("Fazoda ikki to'g'ri chiziq kesishishi, parallel bo'lishi yoki bitta tekislikda yotmasligi — ayqash bo'lishi mumkin. Ayqash chiziqlar orasidagi burchak birini parallel ko'chirib topiladi."),
            'formula' => '∠(AB, CC₁) = ∠(AB, BB₁) = 90°',
            'tasks' => [__('AB ga ayqash hamma qirralarni sanang.'), __("Ko'prik va uning ostidagi yo'l qanday joylashgan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function linePlane(): array
    {
        return [
            'controls' => [
                self::range('height', __('Chiziq balandligi'), 0, 5, 1, 3, ''),
                self::range('angle', __("Tekislikka og'ish"), -60, 60, 5, 0, '°'),
            ],
            'readouts' => ['state' => __('Joylashuvi'), 'points' => __('Umumiy nuqtalar'), 'distance' => __('Oradagi masofa')],
            'labels' => [
                'infinite' => __("cheksiz ko'p"),
                'states' => ['cuts' => __('kesadi'), 'lies' => __('yotadi'), 'parallel' => __('tekislikka parallel')],
                'notes' => [
                    'cuts' => __("Chiziq tekislikni faqat bitta M nuqtada teshib o'tadi."),
                    'lies' => __('Chiziqning hamma nuqtalari tekislikda.'),
                    'parallel' => __("Sariq kesmalar teng: masofa o'zgarmaydi."),
                ],
            ],
            'theory' => __("To'g'ri chiziq tekislikda yotishi, uni bitta nuqtada kesishi yoki unga parallel bo'lishi mumkin. Tekislikdan tashqaridagi chiziq undagi biror chiziqqa parallel bo'lsa, tekislikka ham parallel."),
            'formula' => 'a ∥ b, b ⊂ α ⇒ a ∥ α',
            'tasks' => [__('Balandlikni 0 qiling: chiziq qayerda?'), __('Elektr simi yer tekisligiga qanday joylashgan?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function parallelPlanes(): array
    {
        return [
            'controls' => [
                self::range('gap', __("Tekisliklar oralig'i"), 3, 8, 1, 6, ''),
                self::range('tilt', __("Yuqori tekislik og'ishi"), 0, 20, 5, 0, '°'),
                self::toggle('cutter', __('Kesuvchi tekislik'), true),
            ],
            'readouts' => ['state' => __('Joylashuvi'), 'lines' => __('Kesimdagi chiziqlar'), 'distance' => __('Oradagi masofa')],
            'labels' => [
                'cross' => __('kesishadi'),
                'meet' => __('davomi kesishadi'),
                'notes' => [__('Parallel tekisliklar orasidagi parallel kesmalar teng.'), __("Og'gan tekislik davom ettirilsa, ikkinchisini kesadi.")],
            ],
            'theory' => __("Umumiy nuqtasi yo'q tekisliklar parallel. Bir tekislikdagi kesishuvchi ikki chiziq ikkinchi tekislikdagi ikki chiziqqa mos parallel bo'lsa, tekisliklar parallel. Uchinchi tekislik ularni parallel chiziqlar bo'ylab kesadi."),
            'formula' => 'α ∥ β, γ ∩ α = a, γ ∩ β = b ⇒ a ∥ b',
            'tasks' => [__("Tekislikni og'diring: a va b parallel qoladimi?"), __('Xonadagi parallel tekisliklarni sanang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function linePlanePerpendicular(): array
    {
        return [
            'controls' => [
                self::range('tilt', __("Chiziqning og'ishi"), 0, 50, 5, 0, '°'),
                self::range('line', __('Tekislikdagi m chiziq burchagi'), 0, 90, 5, 40, '°'),
            ],
            'readouts' => ['first' => __('a va b orasida'), 'second' => __('a va c orasida'), 'any' => __('a va m orasida')],
            'labels' => [
                'not' => __('Perpendikulyar emas'),
                'notes' => [__('Tekislikdagi istalgan chiziq bilan burchak 90°.'), __("c bilan burchak 90° bo'lib qoldi, b bilan esa yo'q: bitta chiziq yetarli emas.")],
            ],
            'theory' => __("Tekislikdagi har qanday chiziqqa perpendikulyar bo'lgan to'g'ri chiziq tekislikka perpendikulyar deyiladi. Buning uchun ikkita kesishuvchi chiziqqa perpendikulyar bo'lishi yetarli."),
            'formula' => 'a ⊥ b, a ⊥ c, b ∩ c ⇒ a ⊥ α',
            'tasks' => [__('Bitta chiziqqa perpendikulyarlik yetarlimi?'), __('Ustun tikligini ikki tomondan nega tekshirishadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function dotProduct(): array
    {
        return [
            'controls' => [
                self::range('a', __('a vektor abssissasi'), -6, 6, 1, 5, ''),
                self::range('b', __('a vektor ordinatasi'), -5, 5, 1, 1, ''),
                self::range('c', __('b vektor abssissasi'), -6, 6, 1, 2, ''),
                self::range('d', __('b vektor ordinatasi'), -5, 5, 1, 4, ''),
            ],
            'readouts' => ['dot' => __("Skalyar ko'paytma"), 'angle' => __('Vektorlar orasidagi burchak'), 'lengths' => __('Vektorlar uzunligi')],
            'labels' => [
                'right' => __("Ko'paytma 0: vektorlar perpendikulyar."),
                'acute' => __("Musbat: burchak o'tkir, yashil proyeksiya a bilan bir tomonda."),
                'obtuse' => __("Manfiy: burchak o'tmas, qizil proyeksiya teskari tomonda."),
            ],
            'theory' => __("Skalyar ko'paytma vektorlar uzunliklari va orasidagi burchak kosinusi ko'paytmasiga teng. Koordinatalarda a · b = x₁x₂ + y₁y₂ (fazoda + z₁z₂). Nol bo'lsa, vektorlar perpendikulyar."),
            'formula' => 'a · b = |a||b| cos φ = x₁x₂ + y₁y₂',
            'tasks' => [__('a(3; 2) ga perpendikulyar vektor toping.'), __("Fizikada ish nega shu ko'paytmaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function planeEquation(): array
    {
        return [
            'controls' => [
                self::range('a', __("x o'qidagi kesma"), 1, 5, 1, 4, ''),
                self::range('b', __("y o'qidagi kesma"), 1, 5, 1, 3, ''),
                self::range('c', __("z o'qidagi kesma"), 1, 5, 1, 4, ''),
                self::range('r', __('Sfera radiusi R'), 1, 3, 0.25, 2.5, ''),
            ],
            'readouts' => ['plane' => __('Tekislik tenglamasi'), 'sphere' => __('Sfera tenglamasi'), 'distance' => __('Markazdan tekislikkacha')],
            'labels' => ['cuts' => __("Tekislik sferani yashil aylana bo'ylab kesadi."), 'apart' => __('Tekislik sferaga tegmaydi: masofa radiusdan katta.')],
            'theory' => __("Ax + By + Cz + D = 0 tenglama fazoda tekislikni beradi, (A; B; C) — unga perpendikulyar normal vektor. Markazi koordinata boshida, radiusi R bo'lgan sfera x² + y² + z² = R²."),
            'formula' => 'x/a + y/b + z/c = 1',
            'tasks' => [__('Tekislik sferaga qachon urinadi?'), __('z = 0 tenglama qaysi tekislik?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sequenceLimit(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Ketma-ketlik'), ['inverse' => '1/n', 'sign' => '(−1)ⁿ/n', 'ratio' => '(2n + 1)/(n + 1)', 'euler' => '(1 + 1/n)ⁿ', 'none' => '(−1)ⁿ'], 'sign'),
                self::range('eps', __("Yo'lak yarim kengligi ε"), 0.05, 0.5, 0.01, 0.15, ''),
            ],
            'readouts' => ['limit' => __('Limiti'), 'number' => __("Yo'lakka kirish hadi N"), 'term' => __('Yuzinchi had')],
            'labels' => [
                'none' => __("yo'q"),
                'jumps' => __('Hadlar 1 va −1 orasida sakraydi, bitta songa yaqinlashmaydi.'),
                'note' => __("Sariq nuqtalar yo'lak ichida, qovoqranglar tashqarida."),
            ],
            'theory' => __("a soni ketma-ketlik limiti bo'lsa, har qanday kichik ε uchun shunday N topiladiki, undan keyingi barcha hadlar a dan ε dan kam farq qiladi."),
            'formula' => '|aₙ − a| < ε, n ≥ N',
            'tasks' => [__("ε ni ikki marta kichraytiring: N qanday o'zgaradi?"), __('(−1)ⁿ nega limitga ega emas?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function functionLimit(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Funksiya turi'), ['hole' => '(x² − 4)/(x − 2)', 'sine' => 'sin x / x', 'jump' => __('Sakrash bor'), 'infinite' => '1/x²'], 'hole'),
                self::range('gap', __('Nuqtagacha masofa'), 0.01, 1, 0.01, 0.1, ''),
            ],
            'readouts' => ['left' => __('Chapdan'), 'right' => __("O'ngdan"), 'limit' => __('Limit qiymati')],
            'labels' => [
                'none' => __('mavjud emas'),
                'notes' => [
                    'hole' => __('x = 2 da funksiya aniqlanmagan, lekin limiti bor.'),
                    'sine' => __("Birinchi ajoyib limit: 0/0 ko'rinishi 1 ga teng chiqadi."),
                    'jump' => __("Chapdan 2 ga, o'ngdan 4 ga yaqinlashadi."),
                    'infinite' => __("Ikki tomonda ham qiymat cheksiz o'sadi."),
                ],
            ],
            'theory' => __("Funksiyaning a nuqtadagi limiti — x son a ga yaqinlashganda f(x) yaqinlashadigan son. Funksiya a nuqtaning o'zida aniqlanmagan bo'lishi ham mumkin. Chap va o'ng limitlar teng bo'lmasa, limit yo'q."),
            'formula' => 'lim f(x) = A, x → a',
            'tasks' => [__('sin x / x limiti nega 0 emas?'), __("Masofani 0.01 ga tushirib qiymatni o'qing.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function functionContinuity(): array
    {
        return [
            'controls' => [
                self::range('lift', __("O'ng qismni ko'tarish"), -2, 2, 0.5, 1.5, ''),
                self::choice('point', __('x = 2 dagi nuqta'), ['on' => __('Nuqta mavjud'), 'off' => __("Yo'q")], 'on'),
            ],
            'readouts' => ['left' => __('Chap limit'), 'right' => __("O'ng limit"), 'value' => __('f(2) qiymati'), 'state' => __('Xulosa')],
            'labels' => [
                'empty' => __('qiymati aniqlanmagan'),
                'whole' => __('uzluksiz'),
                'jump' => __('sakrash bor'),
                'hole' => __('teshik bor'),
                'notes' => [__('Uch shart ham bajarildi: qalam uzilmaydi.'), __("Chap va o'ng limitlar turlicha, qalam sakraydi."), __("Limit bor, ammo nuqtaning o'zi yo'q.")],
            ],
            'theory' => __("Funksiya nuqtada uzluksiz bo'lishi uchun u shu nuqtada aniqlangan, limiti bor va limit funksiya qiymatiga teng bo'lishi kerak. Aks holda uzilish — teshik yoki sakrash bor."),
            'formula' => 'lim f(x) = f(a), x → a',
            'tasks' => [__("O'ng qismni suring va uzilishni yo'qoting."), __('Taksi narxi grafigi uzluksizmi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function derivativeTable(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Funksiyani tanlang'), ['square' => 'x²', 'cube' => 'x³/3', 'sine' => 'sin x', 'cosine' => 'cos x', 'exp' => 'eˣ', 'log' => 'ln x'], 'sine'),
                self::range('place', __("Nuqtaning o'rni"), 0, 100, 1, 64, '%'),
            ],
            'readouts' => ['rule' => __('Jadvaldagi qoida'), 'value' => __('Funksiya qiymati'), 'slope' => __('Urinma qiyaligi')],
            'labels' => [
                'flat' => __('Urinma gorizontal, hosila nolga teng.'),
                'up' => __("Hosila musbat: funksiya o'smoqda."),
                'down' => __('Hosila manfiy: funksiya kamaymoqda.'),
            ],
            'theory' => __("Hosila har bir nuqtada urinma qiyaligini beradi. Shu qiyaliklarni yangi grafikka qo'ysak, hosila funksiyasi hosil bo'ladi: (xⁿ)′ = n·xⁿ⁻¹, (sin x)′ = cos x, (eˣ)′ = eˣ, (ln x)′ = 1/x."),
            'formula' => '(xⁿ)′ = n · xⁿ⁻¹',
            'tasks' => [__("Qaysi funksiya o'z hosilasiga teng?"), __("sin x cho'qqisida hosila nechaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function derivativeRules(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Qoidani tanlang'), ['sum' => __("Yig'indi"), 'product' => __("Ko'paytma"), 'chain' => __('Murakkab funksiya')], 'product'),
                self::range('x', __('x qiymati'), 0.5, 2.5, 0.1, 1.5, ''),
                self::range('k', __("Ko'paytuvchi k"), 1, 4, 1, 2, '', ['kind' => ['sum', 'chain']]),
            ],
            'readouts' => ['rule' => __('Qoida'), 'parts' => __('Son bilan'), 'value' => __('Hosila qiymati')],
            'labels' => [
                'notes' => [
                    'sum' => __("Qiyaliklar qo'shiladi."),
                    'product' => __('Qizil burchak juda kichik, u hisobga olinmaydi.'),
                    'chain' => __("Ichki funksiya k marta tez aylanadi, tezliklar ko'paytiriladi."),
                ],
            ],
            'theory' => __("Yig'indi hosilasi hosilalar yig'indisiga teng. Ko'paytma uchun (uv)′ = u′v + uv′. Murakkab funksiyada tashqi hosila ichki hosilaga ko'paytiriladi."),
            'formula' => '(uv)′ = u′v + uv′, (f(g))′ = f′(g) · g′',
            'tasks' => [__('Nega (uv)′ ≠ u′v′? Rasmga qarang.'), __('sin 3x hosilasini toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function functionStudy(): array
    {
        return [
            'controls' => [
                self::range('k', __('x oldidagi k'), -2, 6, 0.5, 4, ''),
                self::range('c', __('Yuqoriga siljitish'), -3, 3, 0.5, 0, ''),
            ],
            'readouts' => ['derivative' => __('Hosila'), 'up' => __("O'sish oralig'i"), 'down' => __("Kamayish oralig'i"), 'points' => __('Ekstremumlar')],
            'labels' => [
                'none' => __("yo'q"),
                'always' => __("Hosila ishorasini almashtirmaydi: funksiya doim o'sadi."),
                'note' => __("Yashil qism o'sadi, qizil qism kamayadi."),
            ],
            'theory' => __("Hosila musbat oraliqda funksiya o'sadi, manfiy oraliqda kamayadi. Hosila + dan − ga o'tsa — maksimum, − dan + ga o'tsa — minimum."),
            'formula' => 'y′ > 0 — ↗, y′ < 0 — ↘',
            'tasks' => [__('k ni manfiy qiling: ekstremumlar qayerga ketdi?'), __("k = 0 da nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function segmentExtremes(): array
    {
        return [
            'controls' => [
                self::range('a', __('Kesma boshi a'), -3, 3, 0.5, -2, ''),
                self::range('b', __('Kesma oxiri b'), 2, 5, 0.5, 4, ''),
            ],
            'readouts' => ['critical' => __('Ichki statsionar nuqtalar'), 'table' => __('Qiymatlarni solishtirish'), 'result' => __('Eng katta va eng kichik')],
            'labels' => ['none' => __("yo'q"), 'note' => __('Avval chetlar va statsionar nuqtalar, keyin tanlash.')],
            'theory' => __('Uzluksiz funksiya kesmada eng katta va eng kichik qiymatiga ega. Ularni topish uchun kesma chetlaridagi va hosila nolga teng ichki nuqtalardagi qiymatlar solishtiriladi.'),
            'formula' => 'y = x³/3 − x² − 3x + 4',
            'tasks' => [__("Kesmani shunday tanlangki, maksimum chetda bo'lsin."), __('Hosilasi nol nuqtalar qaysilar?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function antiderivative(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Berilgan f(x)'), ['constant' => 'f = 1', 'linear' => 'f = x', 'square' => 'f = x²', 'cosine' => 'f = cos x'], 'linear'),
                self::range('c', __("O'zgarmas C"), -4, 4, 0.5, 1, ''),
                self::range('x', __('Nuqta x'), -2.5, 2.5, 0.1, 1, ''),
            ],
            'readouts' => ['family' => __("Hamma boshlang'ichlar"), 'chosen' => __('Tanlangani'), 'slope' => __("Tekshirib ko'rish")],
            'labels' => ['note' => __('Bitta vertikalda barcha urinmalar parallel.')],
            'theory' => __("F′(x) = f(x) bo'lsa, F funksiya f uchun boshlang'ich funksiya deyiladi. O'zgarmas C qo'shilsa ham hosila o'zgarmaydi, shuning uchun ∫f(x)dx = F(x) + C."),
            'formula' => '∫ f(x) dx = F(x) + C',
            'tasks' => [__("Grafik (0; 2) dan o'tishi uchun C nechaga teng?"), __('Hamma urinmalar nega parallel?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function integralRules(): array
    {
        return [
            'controls' => [
                self::range('k', __("Ko'paytuvchi k"), 1, 4, 1, 2, ''),
                self::range('b', __('Yuqori chegara b'), 0.5, 4, 0.1, 3, ''),
            ],
            'readouts' => ['first' => __('f ning integrali'), 'second' => __('kg ning integrali'), 'sum' => __("Yig'indi integrali")],
            'labels' => ['note' => __("Qovoqrang qatlam ko'k yuza ustiga chiqadi, yuzasi o'zgarmaydi.")],
            'theory' => __("Yig'indining integrali integrallar yig'indisiga teng, o'zgarmas ko'paytuvchi integral belgisidan tashqariga chiqadi. ∫xⁿdx = xⁿ⁺¹/(n + 1) + C, n ≠ −1."),
            'formula' => '∫(f + kg)dx = ∫f dx + k∫g dx',
            'tasks' => [__("k ni ikki marta oshiring: qovoqrang yuza necha marta o'sadi?"), __('∫(3x² + 2)dx ni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function curveArea(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Shaklni tanlang'), ['line' => 'x + 2; x²', 'cap' => '4 − x²; 0', 'root' => '√x; x²', 'sine' => 'sin x; 0'], 'line'),
                self::range('parts', __('Tasmalar soni'), 3, 80, 1, 12, ''),
            ],
            'readouts' => ['bounds' => __('Integrallash chegaralari'), 'approx' => __("Tasmalar yig'indisi"), 'exact' => __('Integral qiymati')],
            'labels' => ['note' => __('Tasma balandligi — yuqori va quyi chiziq ayirmasi.')],
            'theory' => __('Ikki egri chiziq orasidagi yuza ularning ayirmasidan olingan integralga teng. Chegaralar — kesishish nuqtalari.'),
            'formula' => 'S = ∫(f(x) − g(x))dx',
            'tasks' => [__('Tasmalar sonini oshiring: xato qanday kamayadi?'), __("sin x ning bitta yarim to'lqini yuzasi nechaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function complexNumbers(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Amalni tanlang'), ['sum' => __("Qo'shish amali"), 'product' => __("Ko'paytirish")], 'product'),
                self::range('a', __('z₁ haqiqiy qismi'), -4, 4, 1, 3, ''),
                self::range('b', __('z₁ mavhum qismi'), -4, 4, 1, 1, ''),
                self::range('c', __('z₂ haqiqiy qismi'), -4, 4, 1, 1, ''),
                self::range('d', __('z₂ mavhum qismi'), -4, 4, 1, 2, ''),
            ],
            'readouts' => ['result' => __('Hisoblash natijasi'), 'modulus' => __('Modullar'), 'angles' => __('Argumentlar z₁; z₂; z')],
            'labels' => ['notes' => ['sum' => __("Yig'indi — parallelogramm diagonali."), 'product' => __("z₁ vektor z₂ argumentiga burilib, |z₂| marta cho'ziladi.")]],
            'theory' => __("Kompleks son z = a + bi, bu yerda i² = −1. U tekislikda (a; b) nuqta bilan tasvirlanadi. Qo'shishda koordinatalar qo'shiladi, ko'paytirishda modullar ko'paytirilib, argumentlar qo'shiladi."),
            'formula' => 'i² = −1, |z| = √(a² + b²)',
            'tasks' => [__("z₂ = i qilib ko'paytiring: necha gradus burildi?"), __('(1 + i)² ni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function binomialTheorem(): array
    {
        return [
            'controls' => [
                self::range('n', __('Daraja n'), 1, 8, 1, 4, ''),
                self::range('k', __('Had tartibi k'), 0, 8, 1, 2, ''),
            ],
            'readouts' => ['expand' => __('Yoyilma'), 'member' => __('Tanlangan had'), 'total' => __("Koeffitsiyentlar yig'indisi")],
            'labels' => ['note' => __("Sariq son yuqoridagi qovoqrang qo'shnilar yig'indisi.")],
            'theory' => __("(a + b)ⁿ yoyilmasining koeffitsiyentlari Paskal uchburchagining n-qatoridagi sonlar. Har bir son yuqoridagi ikki qo'shnisining yig'indisi va C(n, k) guruhlashlar soniga teng."),
            'formula' => '(a + b)ⁿ = Σ C(n, k) aⁿ⁻ᵏbᵏ',
            'tasks' => [__('(a + b)⁵ da a³b² oldidagi sonni toping.'), __("Qator yig'indisi nega 2ⁿ?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function prismTypes(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Ko'pyoq turi"), ['right' => __("To'g'ri prizma"), 'oblique' => __("Og'ma prizma"), 'pyramid' => __('Piramida')], 'right'),
                self::range('n', __('Asos tomonlari soni'), 3, 8, 1, 6, ''),
            ],
            'readouts' => ['corners' => __('Uchlari'), 'edges' => __('Qirralari'), 'faces' => __('Yoqlari'), 'euler' => __('Eyler tengligi')],
            'labels' => [
                'notes' => [
                    'right' => __("Yon yoqlari to'g'ri to'rtburchak."),
                    'oblique' => __('Yon yoqlari parallelogramm, balandlik qirradan qisqa.'),
                    'pyramid' => __('Yon yoqlari umumiy uchli uchburchaklar.'),
                ],
            ],
            'theory' => __("To'g'ri prizmaning yon qirralari asosga perpendikulyar, og'ma prizmaniki qiya. Asosi muntazam ko'pburchak bo'lgan to'g'ri prizma muntazam deyiladi. Har qanday qavariq ko'pyoq uchun U − Q + Y = 2."),
            'formula' => 'U − Q + Y = 2',
            'tasks' => [__('Yettiburchakli prizmada nechta qirra bor?'), __("Og'ma prizmada balandlik qayerga tushadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function boxDiagonal(): array
    {
        return [
            'controls' => [
                self::range('a', __("Bo'yi a"), 1, 8, 1, 6, ''),
                self::range('b', __('Eni b'), 1, 8, 1, 3, ''),
                self::range('c', __('Balandligi c'), 1, 6, 1, 4, ''),
            ],
            'readouts' => ['floor' => __('Asos diagonali'), 'diagonal' => __('Fazoviy diagonal'), 'surface' => __("To'la sirt yuzi")],
            'labels' => ['cube' => __("Uch o'lchov teng: bu kub, d = a√3."), 'note' => __("Avval qovoqrang, keyin yashil to'g'ri burchakli uchburchak.")],
            'theory' => __("To'g'ri burchakli parallelepiped diagonali kvadrati uch o'lchovi kvadratlari yig'indisiga teng. Kub uchun d = a√3."),
            'formula' => 'd² = a² + b² + c²',
            'tasks' => [__("Uzunligi 7 bo'lgan tayoq 6 × 2 × 3 qutiga sig'adimi?"), __("Kub qirrasi 2 bo'lsa, diagonali nechaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function surfaceUnroll(): array
    {
        return [
            'controls' => [
                self::choice('shape', __('Jismni tanlang'), ['cylinder' => __('Silindr'), 'cone' => __('Konus'), 'frustum' => __('Kesik konus')], 'cylinder'),
                self::range('r', __('Asos radiusi R'), 2, 5, 0.5, 3, ''),
                self::range('q', __('Ustki radius r'), 0.5, 4, 0.5, 1.5, '', ['shape' => ['frustum']]),
                self::range('h', __('Jism balandligi H'), 3, 8, 0.5, 5, ''),
            ],
            'readouts' => ['slant' => __('Yasovchi l'), 'side' => __('Yon sirt yuzi'), 'full' => __("To'la sirt")],
            'labels' => [
                'notes' => [
                    'cylinder' => __("To'rtburchak eni asos aylanasi uzunligiga teng."),
                    'cone' => __('Sektor radiusi — yasovchi, yoyi — asos aylanasi.'),
                    'frustum' => __('Katta sektordan kichigi kesib olingan.'),
                ],
            ],
            'theory' => __("Silindr yon sirti yoyilganda tomonlari 2πR va H bo'lgan to'g'ri to'rtburchak, konusniki sektor, kesik konusniki halqa bo'lagi bo'ladi. S(konus) = πRl, S(kesik) = π(R + r)l."),
            'formula' => 'S = 2πRH, S = πRl, S = π(R + r)l',
            'tasks' => [__("Konus qalpoq yasash uchun qanday bo'lak kerak?"), __("R ni ikki marta oshiring: S qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function sphereTangent(): array
    {
        return [
            'controls' => [
                self::range('r', __('Sfera radiusi'), 1.5, 4, 0.5, 3, ''),
                self::range('d', __('Tekislikkacha masofa d'), 0, 5, 0.5, 2, ''),
            ],
            'readouts' => ['state' => __("O'zaro joylashuv"), 'radius' => __('Kesim radiusi'), 'surface' => __('Sfera yuzi')],
            'labels' => [
                'states' => ['cuts' => __('kesadi'), 'touch' => __('urinadi'), 'apart' => __("umumiy nuqtasi yo'q")],
                'notes' => [
                    'cuts' => __('Kesim har doim aylana.'),
                    'touch' => __('Bitta umumiy nuqta, radius tekislikka perpendikulyar.'),
                    'apart' => __('Masofa radiusdan katta.'),
                ],
            ],
            'theory' => __("Markazdan tekislikkacha masofa d < R bo'lsa, kesimda radiusi √(R² − d²) bo'lgan aylana hosil bo'ladi. d = R da tekislik urinadi va urinish nuqtasidagi radiusga perpendikulyar bo'ladi."),
            'formula' => 'r = √(R² − d²), S = 4πR²',
            'tasks' => [__("Eng katta kesim qachon hosil bo'ladi?"), __('Sfera yuzi katta doira yuzidan necha marta katta?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function prismVolume(): array
    {
        return [
            'controls' => [
                self::range('n', __('Asos tomonlari n'), 3, 12, 1, 6, ''),
                self::range('r', __('Asos markazidan uchgacha'), 1, 3, 0.5, 2, ''),
                self::range('h', __('Prizma balandligi H'), 2, 8, 1, 5, ''),
                self::range('lean', __('Qatlamlarni surish'), 0, 10, 1, 0, ''),
            ],
            'readouts' => ['base' => __('Asos yuzi S'), 'volume' => __('Prizma hajmi'), 'slanted' => __("Og'dirilgandagi hajm")],
            'labels' => ['lean' => __("Qatlamlar surildi, lekin soni va yuzasi o'sha: hajm teng."), 'note' => __('Har bir qatlam yuzasi asosga teng.')],
            'theory' => __("Prizma hajmi asos yuzasining balandlikka ko'paytmasiga teng. Qatlamlar surilsa ham hajm o'zgarmaydi, shuning uchun formula og'ma prizma uchun ham to'g'ri."),
            'formula' => 'V = S · H',
            'tasks' => [__("Og'ishni oshiring: hajm o'zgaradimi?"), __("n oshganda prizma qaysi jismga o'xshaydi?")],
        ];
    }
}
