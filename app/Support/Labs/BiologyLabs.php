<?php

namespace App\Support\Labs;

/**
 * Biologiya fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait BiologyLabs
{
    /**
     * @return Lab
     */
    private static function cell(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Hujayra turi'), ['animal' => __('Hayvon'), 'plant' => __("O'simlik")], 'animal'),
                self::choice('part', __('Organoid'), [
                    'nucleus' => __('Yadro'), 'mitochondria' => __('Mitoxondriya'), 'ribosome' => __('Ribosoma'),
                    'er' => __("Endoplazmatik to'r"), 'golgi' => __('Golji majmuasi'), 'membrane' => __('Membrana'),
                    'lysosome' => __('Lizosoma'), 'chloroplast' => __('Xloroplast'), 'vacuole' => __('Vakuol'), 'wall' => __('Hujayra devori'),
                ], 'nucleus', optionsIf: [
                    'lysosome' => ['kind' => ['animal']], 'chloroplast' => ['kind' => ['plant']],
                    'vacuole' => ['kind' => ['plant']], 'wall' => ['kind' => ['plant']],
                ]),
            ],
            'readouts' => [],
            'labels' => ['info' => [
                'nucleus' => __('Irsiy axborotni (DNKni) saqlaydi va hujayra faoliyatini boshqaradi.'),
                'mitochondria' => __('Hujayraning "energiya stansiyasi": nafas olish jarayonida ATP hosil qiladi.'),
                'ribosome' => __('Aminokislotalardan oqsil sintez qiladi. Eng mayda organoidlardan biri.'),
                'er' => __("Moddalarni hujayra ichida tashiydi. Donador turida ribosomalar joylashgan, silliq turi yog'larni sintez qiladi."),
                'golgi' => __("Moddalarni to'playdi, qayta ishlaydi va pufakchalarda kerakli joyga jo'natadi."),
                'membrane' => __("Hujayrani o'rab turadi va moddalarni tanlab o'tkazadi."),
                'lysosome' => __('Fermentlar yordamida oziq moddalar va eskirgan qismlarni parchalaydi.'),
                'chloroplast' => __("Yorug'lik energiyasi yordamida fotosintezni amalga oshiradi. Yashil rangi xlorofilldan."),
                'vacuole' => __("Hujayra shirasini saqlaydi va hujayraning tarangligini ta'minlaydi."),
                'wall' => __('Sellyulozadan tuzilgan mustahkam qobiq: shakl beradi va himoya qiladi.'),
            ]],
            'theory' => __("Model sxematik: ranglar va o'lchamlar tushunish oson bo'lishi uchun tanlangan. Organoidni tugmadan yoki modelning o'zidan bosib tanlash mumkin."),
            'formula' => null,
            'tasks' => [
                __("Faqat o'simlik hujayrasida bo'ladigan uchta qismni toping."),
                __("Mushak hujayrasida qaysi organoid ko'p bo'lishi kerak? Nega?"),
                __('Ribosoma va yadro bir-biri bilan qanday bog\'liq?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function dna(): array
    {
        return [
            'controls' => [
                self::range('unzip', __('Zanjirlarni ajratish'), 0, 100, 1, 0, '%'),
                self::choice('focus', __('Asoslarni ajratib ko\'rsatish'), ['all' => __('Hammasi'), 'at' => 'A–T', 'gc' => 'G–'.__('S')], 'all'),
                self::button('shuffle', __('Yangi ketma-ketlik')),
            ],
            'readouts' => [
                'strand1' => __('1-zanjir'),
                'strand2' => __('2-zanjir'),
                'pairs' => __('Juftlar'),
                'bonds' => __("Vodorod bog'lari"),
            ],
            'labels' => ['bases' => ['A' => __('Adenin'), 'T' => __('Timin'), 'G' => __('Guanin'), 'C' => __('Sitozin')], 'c' => __('S')],
            'theory' => __("DNK ikki zanjirdan iborat bo'lib, ular komplementar asoslar orqali bog'lanadi: adenin timin bilan 2 ta, guanin sitozin bilan 3 ta vodorod bog'i hosil qiladi. Hujayra bo'linishidan oldin zanjirlar ajraladi va har biri yangi zanjir uchun qolip bo'ladi."),
            'formula' => 'A = T,  G ≡ '.__('S'),
            'tasks' => [
                __("Birinchi zanjirga qarab ikkinchisini o'zingiz yozing va tekshiring."),
                __('Qaysi juftni ajratish qiyinroq: A–T yoki G–S?'),
                __("DNKda adenin 30% bo'lsa, sitozin necha foiz?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function heart(): array
    {
        return [
            'controls' => [
                self::range('rate', __('Yurak urishi'), 40, 180, 5, 70, __('marta/daq')),
                self::range('slow', __('Ko\'rsatish tezligi'), 10, 100, 10, 40, '%'),
                self::toggle('cut', __("Kesib ko'rsatish"), true),
                self::toggle('names', __('Nomlarini ko\'rsatish'), true),
            ],
            'readouts' => [
                'phase' => __('Bosqich'),
                'cycle' => __('Bitta sikl'),
                'output' => __('Bir daqiqada haydalgan qon (taxminan)'),
            ],
            'labels' => [
                'ra' => __("O'ng bo'lmacha"), 'rv' => __("O'ng qorincha"), 'la' => __("Chap bo'lmacha"), 'lv' => __('Chap qorincha'),
                'aorta' => __('Aorta'), 'pulmonary' => __("O'pka arteriyasi"), 'vein' => __("O'pka venasi"), 'cava' => __('Kovak vena'),
                'atria' => __("Bo'lmachalar qisqaradi"), 'ventricles' => __('Qorinchalar qisqaradi'), 'rest' => __("Yurak bo'shashadi"),
                'litre' => __('litr'), 'second' => __('soniya'), 'ecg' => __('EKG'),
            ],
            'theory' => __("Ko'k rang — kislorodi kam, qizil rang — kislorodga boy qon. Yurakning o'ng tomoni qonni o'pkaga, chap tomoni butun tanaga haydaydi. Rasmda yurak sizga qarab turgan odamnikidek: uning o'ng tomoni sizga chapda ko'rinadi."),
            'formula' => null,
            'tasks' => [
                __('Qorinchalar qisqarganda qaysi klapanlar yopiladi?'),
                __('Chap qorincha devori nega qalinroq?'),
                __("Urishni 150 ga oshiring: yurak dam oladigan vaqt qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function photosynthesis(): array
    {
        return [
            'controls' => [
                self::range('light', __("Yorug'lik"), 0, 100, 5, 60, '%'),
                self::range('carbon', __('Havodagi CO₂'), 0, 0.12, 0.01, 0.04, '%'),
                self::range('temperature', __('Harorat'), 0, 50, 1, 25, '°C'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['rate' => __('Fotosintez tezligi'), 'limit' => __('Nima cheklayapti'), 'oxygen' => __('Kislorod ajralishi')],
            'labels' => [
                'light' => __("yorug'lik kam"), 'carbon' => __('CO₂ kam'), 'cold' => __('juda sovuq'), 'hot' => __('juda issiq'),
                'none' => __('sharoit yaxshi'), 'stopped' => __("to'xtagan"), 'weak' => __('kuchsiz'), 'medium' => __("o'rta darajada"), 'strong' => __('kuchli'),
                'water' => __('Suv'), 'glucose' => __('Glyukoza'), 'leaf' => __('Barg'), 'root' => __('Ildiz'), 'now' => __('hozir'),
            ],
            'theory' => __("Yashil bargdagi xloroplastlar yorug'lik energiyasi yordamida suv va karbonat angidriddan glyukoza hosil qiladi, kislorod esa havoga chiqadi. Tezlikni eng yetishmayotgan omil cheklaydi: yorug'lik yetarli bo'lsa ham CO₂ kam bo'lsa, tezlik oshmaydi. Model soddalashtirilgan, foizlar nisbiy."),
            'formula' => '6CO₂ + 6H₂O → C₆H₁₂O₆ + 6O₂',
            'tasks' => [
                __("Yorug'likni 100% qiling: tezlik nega cheksiz oshmaydi?"),
                __("Issiqxonada CO₂ ni ko'paytirish hosilga qanday ta'sir qiladi?"),
                __("Saratonda, 45 °C issiqda g'o'zada fotosintez nega susayadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function cellDivision(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Bo'linish turi"), ['mitosis' => __('Mitoz'), 'meiosis' => __('Meyoz')], 'mitosis'),
                self::range('progress', __("Bo'linish jarayoni"), 0, 100, 1, 0, '%'),
                self::toggle('move', __("O'zi davom etsin"), true),
            ],
            'readouts' => ['phase' => __('Bosqich'), 'cells' => __('Hujayralar soni'), 'chromosomes' => __('Har bir hujayrada xromosomalar')],
            'labels' => [
                'mitosis' => [
                    [__('Interfaza'), __("DNK ikki hissa ko'payadi, xromosomalar hali ingichka iplar holida.")],
                    [__('Profaza'), __("Xromosomalar yo'g'onlashadi, har biri ikki xromatidadan iborat. Yadro qobig'i yo'qoladi.")],
                    [__('Metafaza'), __("Xromosomalar hujayra o'rtasida bir qatorga tiziladi.")],
                    [__('Anafaza'), __('Xromatidalar ajralib, qarama-qarshi qutblarga tortiladi.')],
                    [__('Telofaza'), __("Ikkita yadro hosil bo'ladi va hujayra ikkiga bo'linadi. Ikkala hujayra ham ona hujayra bilan bir xil.")],
                ],
                'meiosis' => [
                    [__('Interfaza'), __("DNK ikki hissa ko'payadi, xromosomalar hali ingichka iplar holida.")],
                    [__('Profaza I'), __('Ota va onadan kelgan juft xromosomalar yaqinlashadi va qismlarini almashtirishi mumkin (krossingover).')],
                    [__('Metafaza I'), __("Juft xromosomalar o'rtada juft-juft bo'lib tiziladi.")],
                    [__('Anafaza I'), __('Juftlar ajraladi: har bir qutbga butun xromosoma ketadi. Xromosomalar soni ikki marta kamayadi.')],
                    [__('Telofaza I'), __("Ikkita hujayra hosil bo'ladi. Ikkinchi bo'linishdan oldin DNK ko'paymaydi.")],
                    [__('Metafaza II'), __("Har ikki hujayrada xromosomalar yana o'rtaga tiziladi.")],
                    [__('Anafaza II'), __('Endi xromatidalar ajraladi.')],
                    [__('Telofaza II'), __("Xromosomalar soni ikki marta kam bo'lgan to'rtta hujayra hosil bo'ladi. Jinsiy hujayralar shunday paydo bo'ladi.")],
                ],
            ],
            'theory' => __("Mitoz tana hujayralarini ko'paytiradi: o'sish va yaralarning bitishi shunga bog'liq. Meyozda ketma-ket ikki bo'linish bo'lib, jinsiy hujayralar hosil bo'ladi. Rasmda 4 ta xromosomali shartli hujayra ko'rsatilgan: qizil — onadan, ko'k — otadan. Odamda xromosomalar 46 ta."),
            'formula' => null,
            'tasks' => [
                __('Mitoz va meyoz oxiridagi xromosomalar sonini solishtiring.'),
                __('Odamning jinsiy hujayrasida nechta xromosoma bor? Nega?'),
                __('Anafaza va anafaza I bir-biridan nimasi bilan farq qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function mendel(): array
    {
        $first = ['AA' => 'AA', 'Aa' => 'Aa', 'aa' => 'aa'];
        $second = ['BB' => 'BB', 'Bb' => 'Bb', 'bb' => 'bb'];

        return [
            'controls' => [
                self::choice('mode', __('Chatishtirish'), ['mono' => __('Monoduragay'), 'di' => __('Diduragay')], 'mono'),
                self::choice('motherA', __('Ona: rang'), $first, 'Aa'),
                self::choice('fatherA', __('Ota: rang'), $first, 'Aa'),
                self::choice('motherB', __('Ona: shakl'), $second, 'Bb') + ['showIf' => ['mode' => ['di']]],
                self::choice('fatherB', __('Ota: shakl'), $second, 'Bb') + ['showIf' => ['mode' => ['di']]],
                self::button('grow', __("100 ta no'xat o'stirish")),
                self::button('clear', __('Tozalash')),
            ],
            'readouts' => ['genotype' => __('Genotiplar nisbati'), 'phenotype' => __('Fenotiplar (nazariy)'), 'grown' => __("O'stirilgan no'xatlar")],
            'labels' => [
                'yellow' => __('sariq'), 'green' => __('yashil'), 'smooth' => __('silliq'), 'wrinkled' => __('burishgan'),
                'mother' => __('Ona gametalari'), 'father' => __('Ota gametalari'),
            ],
            'theory' => __("A — sariq rang (dominant), a — yashil (retsessiv); B — silliq, b — burishgan shakl. Retsessiv belgi faqat ikkala gen ham retsessiv bo'lganda ko'rinadi. Jadval har bir gameta uchrashishini ko'rsatadi, haqiqiy avlodda esa sonlar tasodif tufayli biroz farq qiladi."),
            'formula' => 'Aa × Aa → 1 AA : 2 Aa : 1 aa',
            'tasks' => [
                __('AA va aa ni chatishtiring: birinchi avlod qanday rangda?'),
                __("Ikkita sariq no'xatdan yashil avlod chiqishi mumkinmi?"),
                __('Diduragay chatishtirishda AaBb × AaBb nisbati 9 : 3 : 3 : 1 chiqishini tekshiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function digestion(): array
    {
        return [
            'controls' => [
                self::choice('organ', __("A'zo"), [
                    'mouth' => __("Og'iz bo'shlig'i"), 'esophagus' => __("Qizilo'ngach"), 'stomach' => __('Oshqozon'), 'liver' => __('Jigar'),
                    'pancreas' => __('Oshqozon osti bezi'), 'small' => __('Ingichka ichak'), 'large' => __("Yo'g'on ichak"),
                ], 'mouth'),
                self::toggle('move', __('Ovqat harakatlansin'), true),
            ],
            'readouts' => ['time' => __('Ovqat turadigan vaqt'), 'ph' => __('Muhit'), 'digests' => __('Nima parchalanadi')],
            'labels' => [
                'mouth' => [__('1 daqiqagacha'), 'pH 6.5–7.5', __('kraxmal (qisman)'), __("Tishlar ovqatni maydalaydi, so'lakdagi amilaza fermenti kraxmalni parchalay boshlaydi.")],
                'esophagus' => [__('5–10 soniya'), __('pH 7 atrofida'), __('hech narsa'), __("Devoridagi mushaklar to'lqinsimon qisqarib, luqmani oshqozonga suradi.")],
                'stomach' => [__('2–4 soat'), __('pH 1.5–3.5, kislotali'), __('oqsillar'), __("Xlorid kislota mikroblarni o'ldiradi, pepsin fermenti oqsillarni parchalaydi.")],
                'liver' => [__('ovqat kirmaydi'), __("o't suyuqligi, kuchsiz ishqoriy"), __("yog'larni maydalaydi"), __("O't suyuqligi ishlab chiqaradi: u yog'larni mayda tomchilarga ajratadi. Qondagi zararli moddalarni ham zararsizlantiradi.")],
                'pancreas' => [__('ovqat kirmaydi'), __('pH 8 atrofida'), __("oqsil, yog' va uglevodlar"), __('Shirasi tripsin, lipaza va amilaza fermentlariga boy. Qonga insulin ham ajratadi.')],
                'small' => [__('3–5 soat'), __('pH 7–8, kuchsiz ishqoriy'), __("oqsil, yog' va uglevodlar"), __("Hazm shu yerda tugaydi. Devoridagi vorsinkalar oziq moddalarni qonga va limfaga so'radi.")],
                'large' => [__("12–24 soat va undan ko'p"), 'pH 5.5–7', __('kletchatka (bakteriyalar yordamida)'), __("Suv qayta so'riladi. Foydali bakteriyalar kletchatkani parchalaydi va ayrim vitaminlarni hosil qiladi.")],
            ],
            'theory' => __("Hazm paytida oqsillar aminokislotalarga, uglevodlar glyukozaga, yog'lar glitserin va yog' kislotalariga parchalanadi. Shundan keyingina ular qonga so'riladi. Rasm sxematik, vaqtlar taxminiy. A'zoni rasmning o'zidan bosib ham tanlash mumkin."),
            'formula' => null,
            'tasks' => [
                __("Nonni uzoq chaynasangiz nega shirin ta'm paydo bo'ladi?"),
                __("Osh tarkibidagi guruch, go'sht va yog' qaysi a'zolarda parchalanadi?"),
                __('Ingichka ichak uzunligi taxminan 6 m. Bu nimaga kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function silkworm(): array
    {
        return [
            'controls' => [
                self::range('day', __('Kun'), 0, 60, 1, 0),
                self::toggle('move', __("Kunlar o'tsin"), true),
            ],
            'readouts' => ['stage' => __('Bosqich'), 'length' => __('Uzunligi (taxminan)'), 'food' => __('Oziqlanishi')],
            'labels' => [
                'egg' => [__('Tuxum'), __('oziqlanmaydi'), __('Tuxumlar 24–25 °C issiqlikda 10–12 kunda qurt chiqaradi.')],
                'larva' => [__('Lichinka (qurt)'), __('tut bargi'), __("Qurt 25–30 kun tut bargini yeydi, 4 marta po'st tashlaydi va massasi minglab marta ortadi.")],
                'cocoon' => [__("Pilla o'rash"), __('oziqlanmaydi'), __("Qurt 3–4 kunda uzunligi 1000 m dan oshadigan bitta ipak tolasidan pilla o'raydi.")],
                'pupa' => [__("G'umbak"), __('oziqlanmaydi'), __("Pilla ichida qurt tanasi qayta tuzilib, kapalakka aylanadi. Ipak olish uchun pilla shu paytda yig'iladi.")],
                'moth' => [__('Kapalak'), __('oziqlanmaydi'), __("Kapalak ucha olmaydi, bir necha kun yashaydi va 500 ga yaqin tuxum qo'yadi.")],
                'molt' => __("po'st tashlash"), 'day' => __(':day-kun'),
            ],
            'theory' => __("Tut ipak qurti to'liq o'zgarish bilan rivojlanadi: tuxum, lichinka, g'umbak va kapalak bir-biriga umuman o'xshamaydi. Chigirtka va suvarak esa to'liqsiz o'zgarish bilan rivojlanadi, ularda g'umbak davri yo'q. O'zbekistonda pillachilik qadimiy soha. Muddatlar harorat va zotga qarab o'zgaradi."),
            'formula' => null,
            'tasks' => [
                __('Qurt qaysi bosqichda oziqlanadi va bu nega muhim?'),
                __("Pilla nega kapalak chiqmasdan oldin yig'iladi?"),
                __("To'liqsiz o'zgarish bilan rivojlanadigan uchta hasharotni ayting."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ecosystem(): array
    {
        return [
            'controls' => [
                self::range('hares', __("Boshlang'ich quyonlar"), 0, 200, 10, 80),
                self::range('wolves', __("Boshlang'ich bo'rilar"), 0, 40, 1, 8),
                self::range('grass', __("O't-o'lan (oziq) miqdori"), 20, 100, 5, 70, '%'),
                self::button('restart', __('Qaytadan boshlash')),
            ],
            'readouts' => ['year' => __("O'tgan yillar"), 'haresNow' => __('Quyonlar'), 'wolvesNow' => __("Bo'rilar"), 'state' => __("Nima bo'lyapti")],
            'labels' => [
                'hares' => __('Quyonlar'), 'wolves' => __("Bo'rilar"), 'more' => __("quyonlar ko'paymoqda"), 'less' => __('quyonlar kamaymoqda'),
                'steady' => __('muvozanat'), 'extinct' => __("populyatsiya yo'qoldi"),
            ],
            'theory' => __("Oziq zanjirida o'simlik → quyon → bo'ri bir-biriga bog'liq. Quyon ko'paysa, bo'riga oziq ko'payadi va bo'rilar soni ortadi; keyin quyonlar kamayadi va bo'rilar ham kamayadi. Shunday to'lqinlar tabiatda ham kuzatiladi. Model soddalashtirilgan, sonlar shartli."),
            'formula' => null,
            'tasks' => [
                __("Bo'rilarni 0 qiling: quyonlar cheksiz ko'payadimi?"),
                __("O't-o'lanni kamaytiring: bo'rilarga qanday ta'sir qiladi?"),
                __('Qizilqumdagi biror oziq zanjirini tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function microscope(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Preparat'), [
                    'onion' => __("Piyoz po'sti"),
                    'blood' => __('Odam qoni'),
                    'infusoria' => __('Hovuz suvi'),
                    'bacteria' => __('Bakteriyalar'),
                ], 'onion'),
                self::choice('eyepiece', __('Okulyar'), ['10' => '10×', '15' => '15×'], '10'),
                self::choice('objective', __('Obyektiv'), ['4' => '4×', '10' => '10×', '40' => '40×'], '10'),
                self::range('focus', __('Fokus vinti'), 0, 100, 1, 35),
                self::button('auto', __("Aniq ko'rinishni topish")),
            ],
            'readouts' => [
                'zoom' => __('Umumiy kattalashtirish'),
                'field' => __("Ko'rish maydoni"),
                'size' => __("Obyekt o'lchami"),
                'image' => __('Tasvir'),
            ],
            'labels' => [
                'micro' => __('μm'),
                'sharp' => __('aniq'),
                'blurry' => __('xira, vintni buring'),
                'samples' => [
                    'onion' => [__("Piyoz po'sti"), __("Zich joylashgan cho'ziq hujayralar, qobig'i va yadrosi ko'rinadi.")],
                    'blood' => [__('Odam qoni'), __("Qizil hujayralar yadrosiz, oq hujayralarda yadro bo'yalib ko'rinadi.")],
                    'infusoria' => [__('Infuzoriya'), __('Hovuz suvida tez suzadigan bir hujayrali hayvon.')],
                    'bacteria' => [__('Bakteriyalar'), __("Juda mayda: 400 marta kattalashtirishda ham tayoqchalar arang ko'rinadi.")],
                ],
            ],
            'theory' => __("Umumiy kattalashtirish okulyar va obyektiv kattalashtirishlari ko'paytmasiga teng. Kattalashtirish ortsa, ko'rish maydoni kichrayadi, shuning uchun ish kichik obyektivdan boshlanadi. Hujayralar bo'yalgan holda ko'rsatilgan, 40× obyektivdagi manzara haqiqiy nisbatlarda."),
            'formula' => __('okulyar × obyektiv'),
            'tasks' => [
                __('Piyoz hujayrasini 40× da toping va fokuslang.'),
                __('Qon hujayrasi piyoz hujayrasidan necha marta kichik?'),
                __("Buyum oynasiga nega qoplag'ich oyna qo'yiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function microorganisms(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Organizm'), [
                    'bacteria' => __('Bakteriya'),
                    'fungus' => __("Zamburug'"),
                    'algae' => __("Suvo'tlar"),
                    'lichen' => __('Lishaynik'),
                ], 'bacteria'),
                self::range('temperature', __('Harorat'), 0, 80, 1, 37, '°C', ['kind' => ['bacteria']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'time' => __("O'tgan vaqt"),
                'doubling' => __("Ikki marta ko'payish vaqti"),
                'number' => __('Bakteriyalar soni'),
                'food' => __('Oziqlanishi'),
            ],
            'labels' => [
                'thousand' => __('ming'),
                'million' => __('mln'),
                'hours' => __('soat'),
                'dying' => __("nobud bo'lmoqda"),
                'sleeping' => __("ko'paymayapti"),
                'log' => __('soni'),
                'mycelium' => __('mitseliy (ildiz emas!)'),
                'spores' => __('sporalar'),
                'chlamydomonas' => __('xlamidomonada'),
                'spirogyra' => __('spirogira'),
                'algaeCell' => __("suvo't hujayralari"),
                'fungusThread' => __("zamburug' iplari"),
                'sugar' => __('organik modda beradi'),
                'water' => __('suv va mineral tuz beradi'),
                'stone' => __('tosh'),
                'food' => [
                    'bacteria' => __("ko'pi tayyor organik modda bilan"),
                    'fungus' => __('tayyor organik modda bilan'),
                    'algae' => __('fotosintez'),
                    'lichen' => __('birgalikda, fotosintez orqali'),
                ],
                'kinds' => [
                    'bacteria' => [
                        __('Bakteriya'),
                        __("Yadrosi yo'q bir hujayrali organizm. Qulay sharoitda taxminan 20 daqiqada ikkiga bo'linadi."),
                    ],
                    'fungus' => [
                        __("Zamburug'"),
                        __('Asosiy tanasi yer ostidagi mitseliy, biz teradigan qismi esa spora hosil qiluvchi meva tanasi.'),
                    ],
                    'algae' => [__("Suvo'tlar"), __("Ildizi, poyasi va bargi yo'q. Suvda fotosintez qilib, kislorod ajratadi.")],
                    'lichen' => [
                        __('Lishaynik'),
                        __("Zamburug' va suvo'tning birgalikdagi hayoti (simbioz). Toza havo belgisi hisoblanadi."),
                    ],
                ],
            ],
            'theory' => __("Bakteriyalar soni geometrik progressiya bilan ortadi, keyin oziq tugashi sabab to'xtaydi. Sovuq ularni o'ldirmaydi, faqat sekinlashtiradi, qaynatish esa ko'pini nobud qiladi. Foydali turlari qatiq va ichaklarda, zararlilari kasallik keltirib chiqaradi. O'sish modeli taxminiy."),
            'formula' => null,
            'tasks' => [
                __("4 °C va 37 °C dagi o'sishni solishtiring: muzlatgich nega kerak?"),
                __("Bitta bakteriyadan 5 soatda nechta bo'ladi?"),
                __("Zamburug' nega o'simlik emas?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function flower(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['parts' => __('Gul qismlari'), 'process' => __('Changlanish jarayoni')], 'process'),
                self::choice('part', __('Qism'), [
                    'petal' => __('Gultoj'),
                    'sepal' => __('Kosacha'),
                    'stamen' => __('Changchi'),
                    'pistil' => __("Urug'chi"),
                    'ovary' => __('Tuguncha'),
                ], 'stamen'),
                self::choice('way', __('Changlanish'), ['insect' => __('Hasharot bilan'), 'wind' => __('Shamol bilan'), 'self' => __("O'zidan")], 'insect'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['stage' => __('Rivojlanish bosqichi'), 'way' => __('Usulga misol'), 'result' => __('Natija')],
            'labels' => [
                'fruit' => __("tugunchadan meva, urug'kurtakdan urug'"),
                'ways' => [
                    'insect' => __("olma, g'o'za, beda"),
                    'wind' => __("makkajo'xori, terak, yong'oq"),
                    'self' => __("bug'doy, no'xat"),
                ],
                'parts' => [
                    'petal' => [__('Gultoj'), __('Yorqin rangi va hidi hasharotlarni jalb qiladi.')],
                    'sepal' => [__('Kosacha'), __("G'unchani ochilguncha himoya qiladi.")],
                    'stamen' => [__('Changchi'), __("Changdonida chang donachalari yetiladi, ichida erkak jinsiy hujayralar hosil bo'ladi.")],
                    'pistil' => [__("Urug'chi"), __('Tumshuqcha, ustuncha va tugunchadan iborat.')],
                    'ovary' => [__('Tuguncha'), __("Ichida urug'kurtak bor, urug'lanishdan keyin mevaga aylanadi.")],
                ],
                'stages' => [
                    [__('Changlanish'), __("Chang donachasi urug'chi tumshuqchasiga tushadi.")],
                    [
                        __('Chang nayi'),
                        __("Chang donachasi unib, nay ustuncha orqali tugunchaga o'sadi. Nayda ikki sperm hujayra bor."),
                    ],
                    [__("Qo'sh urug'lanish"), __("Bir sperm tuxum hujayra bilan, ikkinchisi markaziy hujayra bilan qo'shiladi.")],
                    [__("Meva va urug'"), __("Gultoj quriydi, tuguncha mevaga, urug'kurtak urug'ga aylanadi.")],
                ],
            ],
            'theory' => __("Changlanish va urug'lanish ikki xil jarayon: avval chang tumshuqchaga tushadi, keyin jinsiy hujayralar qo'shiladi. Qo'sh urug'lanish faqat gulli o'simliklarga xos: undan murtak va oziq zaxirasi (endosperm) hosil bo'ladi. Uni 1898-yilda S. Navashin kashf etgan."),
            'formula' => null,
            'tasks' => [
                __('Shamol bilan changlanadigan gullar nega xira va hidsiz?'),
                __("Asalarilar yo'qolsa, hosil bilan nima bo'ladi?"),
                __("Olma mevasining danagi va eti gulning qaysi qismidan hosil bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function germination(): array
    {
        return [
            'controls' => [
                self::range('water', __('Tuproq namligi'), 0, 100, 5, 60, '%'),
                self::range('temperature', __('Harorat'), 0, 45, 1, 24, '°C'),
                self::toggle('air', __('Tuproqda havo bor'), true),
                self::toggle('light', __("Yorug'lik tushishi"), true),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'day' => __('Kun'),
                'stage' => __('Rivojlanish bosqichi'),
                'speed' => __("O'sish tezligi"),
                'light' => __('Rangi'),
            ],
            'labels' => [
                'green' => __("yashil, xlorofill hosil bo'ladi"),
                'pale' => __("oqish, fotosintez yo'q"),
                'day' => __('-kun'),
                'reasons' => [
                    'dry' => __('suv yetishmaydi'),
                    'flood' => __("suv ko'p, urug' nafas ololmaydi"),
                    'air' => __("havo (kislorod) yo'q"),
                    'cold' => __('juda sovuq'),
                    'hot' => __('juda issiq'),
                ],
                'stages' => [
                    [__("Urug' bo'kadi"), __("Suv shimib kattalashadi, po'sti yoriladi, fermentlar ishga tushadi.")],
                    [__('Ildizcha chiqadi'), __("Birinchi bo'lib ildizcha o'sadi va suv shima boshlaydi.")],
                    [__("Poyacha ko'tariladi"), __('Egilgan poyacha tuproqni yorib chiqadi.')],
                    [__("Urug'pallalar ochiladi"), __("Nihol hali urug'dagi zaxira hisobiga yashaydi.")],
                    [__('Chin barglar'), __("Yorug'likda fotosintez boshlanadi, nihol mustaqil oziqlanadi.")],
                ],
            ],
            'theory' => __("Unish uchun suv, kislorod va mos harorat kerak. Yorug'lik ko'pchilik urug'larga unish uchun shart emas, lekin keyin fotosintez uchun zarur. Rasmda loviya ko'rsatilgan, muddatlar taxminiy."),
            'formula' => null,
            'tasks' => [
                __("Yorug'likni o'chirib unib ko'ring: nihol qanday bo'ldi?"),
                __('Dehqonlar ekishdan keyin qatqaloqni nega yumshatadi?'),
                __('Chigit necha gradusda ekiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function stomata(): array
    {
        return [
            'controls' => [
                self::range('light', __("Yorug'lik tushishi"), 0, 100, 5, 80, '%'),
                self::range('water', __('Tuproqdagi suv'), 0, 100, 5, 70, '%'),
                self::range('heat', __('Harorat'), 5, 50, 1, 25, '°C'),
                self::range('humidity', __('Havo namligi'), 10, 100, 5, 40, '%'),
                self::range('wind', __('Shamol'), 0, 15, 1, 3, 'm/s'),
            ],
            'readouts' => [
                'stomata' => __("Og'izchalar"),
                'water' => __("Bug'lanish"),
                'gas' => __('CO₂ kirishi'),
                'state' => __("O'simlik holati"),
            ],
            'labels' => [
                'closed' => __('yopiq'),
                'open' => __('ochiq'),
                'unit' => __('g/(m²·soat)'),
                'stops' => __("to'xtab qolgan"),
                'goes' => __('davom etmoqda'),
                'wilts' => __("so'lmoqda"),
                'normal' => __('yaxshi holatda'),
            ],
            'theory' => __("Og'izchani ikki yopuvchi hujayra ochib-yopadi: suvga to'lsa egilib, tirqish ochiladi. U orqali CO₂ kiradi, kislorod va suv bug'i chiqadi. Bug'lanish suvni naylar bo'ylab yuqoriga tortadi va bargni sovitadi. Suv kam bo'lsa, og'izchalar yopiladi, fotosintez ham sekinlashadi. Raqamlar taxminiy."),
            'formula' => null,
            'tasks' => [
                __("Eng ko'p bug'lanish bo'ladigan sharoitni tanlang."),
                __('Saksovul bargi nega juda mayda?'),
                __("Jazirama tushda og'izchalar nega yopiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function protozoa(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Hayvon turi'), ['amoeba' => __('Amyoba'), 'paramecium' => __('Tufelka'), 'euglena' => __('Yashil evglena')], 'amoeba'),
                self::choice('light', __("Yorug'lik qayerdan"), ['left' => __('Chapdan'), 'right' => __("O'ngdan")], 'right'),
                self::button('split', __("Bo'linib ko'payish")),
            ],
            'readouts' => [
                'movement' => __("Harakat a'zosi"),
                'feeding' => __('Oziqlanishi'),
                'size' => __("O'lchami"),
                'eaten' => __('Yedi'),
            ],
            'labels' => [
                'split' => __("hujayra ikkiga bo'linadi"),
                'kinds' => [
                    'amoeba' => [
                        __('soxta oyoqlar'),
                        __("bakteriya va suvo'tlarni qamrab oladi"),
                        __('0,2–0,5 mm'),
                        __('Amyoba'),
                        __("Doimiy shakli yo'q. Oziqni soxta oyoqlari bilan o'rab, hazm vakuolasida hazm qiladi."),
                    ],
                    'paramecium' => [
                        __('kipriklar'),
                        __('bakteriyalarni kiprikchalar bilan haydaydi'),
                        __('0,1–0,3 mm'),
                        __('Tufelka'),
                        __('Ikki yadrosi va ikki qisqaruvchi vakuolasi bor, ortiqcha suvni chiqaradi.'),
                    ],
                    'euglena' => [
                        __('xivchin'),
                        __("yorug'da fotosintez, qorong'ida tayyor modda"),
                        __('≈ 0,05 mm'),
                        __('Yashil evglena'),
                        __("Qizil ko'zchasi bilan yorug'likni sezib, unga tomon suzadi."),
                    ],
                ],
            ],
            'theory' => __("Bir hujayrali organizmda barcha hayotiy jarayonni bitta hujayra bajaradi: harakatlanadi, oziqlanadi, nafas oladi va ko'payadi. Qisqaruvchi vakuola ortiqcha suvni haydaydi. Noqulay sharoitda ko'pchiligi sista hosil qiladi. Bezgak plazmodiysi va ichburug' amyobasi kasallik qo'zg'atadi."),
            'formula' => null,
            'tasks' => [
                __("Evglenaga yorug'likni boshqa tomondan bering."),
                __("Evglena nega ham o'simlikka, ham hayvonga o'xshaydi?"),
                __('Ariq suvini nega qaynatib ichish kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function vertebrateHearts(): array
    {
        return [
            'controls' => [
                self::choice('animal', __('Hayvon turi'), [
                    'fish' => __('Baliq'),
                    'frog' => __('Baqa'),
                    'reptile' => __('Kaltakesak'),
                    'bird' => __('Qush'),
                    'mammal' => __('Sutemizuvchi'),
                ], 'fish'),
                self::range('speed', __('Yurak urishi'), 20, 200, 10, 70, __('1/min')),
            ],
            'readouts' => [
                'chambers' => __('Yurak kameralari'),
                'circles' => __('Qon aylanish doiralari'),
                'blood' => __('Tanaga boradigan qon'),
                'warm' => __('Tana harorati'),
            ],
            'labels' => [
                'atrium' => __("bo'lmacha"),
                'ventricle' => __('qorincha'),
                'gills' => __('jabra'),
                'lungs' => __("o'pka"),
                'lungsSkin' => __("o'pka va teri"),
                'body' => __('tana'),
                'view' => __("old tomondan ko'rinish, sxema"),
                'animals' => [
                    'fish' => [
                        __('Baliq'),
                        __("arterial (jabradan o'tgan)"),
                        __("o'zgaruvchan"),
                        __('Yurak faqat venoz qonni haydaydi: jabra, keyin darrov tana.'),
                    ],
                    'frog' => [
                        __('Baqa'),
                        __('aralash qon'),
                        __("o'zgaruvchan"),
                        __("Ikki doira paydo bo'ladi, lekin bitta qorinchada qon aralashadi. Teri orqali ham nafas oladi."),
                    ],
                    'reptile' => [
                        __('Kaltakesak'),
                        __('qisman aralash'),
                        __("o'zgaruvchan"),
                        __("Qorinchada chala to'siq bor. Timsohda to'siq to'liq, yurak 4 kamerali."),
                    ],
                    'bird' => [
                        __('Qush'),
                        __('arterial'),
                        __('doimiy, 40–42 °C'),
                        __("Qon aralashmaydi, to'qimalarga ko'p kislorod boradi, uchish uchun energiya yetarli."),
                    ],
                    'mammal' => [
                        __('Sutemizuvchi'),
                        __('arterial'),
                        __('doimiy, 36–39 °C'),
                        __("To'rt kamerali yurak, ikki to'liq ajralgan doira. Odamda ham shunday."),
                    ],
                ],
            ],
            'theory' => __("Umurtqalilar quruqlikka chiqqani sari yurak kameralari ko'payadi va kislorodli qon kislorodsizidan ajraladi. Qushlar va sutemizuvchilarda qon aralashmaydi, moddalar almashinuvi jadal, shuning uchun tana harorati doimiy. Qizil — kislorodga boy, ko'k — kam, binafsha — aralash qon."),
            'formula' => null,
            'tasks' => [
                __('Baqa va qush qonidagi farqni toping.'),
                __('Kaltakesak nega ertalab oftobda isinadi?'),
                __("Baliq yuragidan qanday qon o'tadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function metamorphosis(): array
    {
        return [
            'controls' => [
                self::choice('animal', __('Hayvon turi'), ['frog' => __('Baqa'), 'butterfly' => __('Kapalak'), 'locust' => __('Chigirtka')], 'frog'),
                self::range('stage', __('Rivojlanish bosqichi'), 1, 5, 1, 1),
                self::toggle('play', __("Avtomatik o'tish"), true),
            ],
            'readouts' => [
                'stage' => __('Rivojlanish bosqichi'),
                'breathing' => __('Nafas olishi'),
                'days' => __('Davomiyligi'),
                'type' => __('Rivojlanish turi'),
            ],
            'labels' => [
                'types' => ['frog' => __('metamorfoz bilan'), 'butterfly' => __("to'liq o'zgarish"), 'locust' => __("chala o'zgarish")],
                'stages' => [
                    'frog' => [
                        [__('Tuxum (uvildiriq)'), __("Suvga qo'yiladi, shilimshiq qobiq himoya qiladi."), '—', __('1–2 hafta')],
                        [
                            __('Itbaliq'),
                            __("Baliqqa o'xshaydi: dumi, tashqi jabralari bor, yuragi 2 kamerali."),
                            __('jabra'),
                            __('3–5 hafta'),
                        ],
                        [
                            __('Orqa oyoqlar chiqadi'),
                            __("Jabralari yopiladi, o'pka rivojlana boshlaydi."),
                            __("jabra, keyin o'pka"),
                            __('3–4 hafta'),
                        ],
                        [__('Old oyoqlar, dum qisqaradi'), __('Quruqlikka chiqa boshlaydi.'), __("o'pka va teri"), __('1–2 hafta')],
                        [
                            __('Voyaga yetgan baqa'),
                            __('3 kamerali yurak, hasharotlar bilan oziqlanadi.'),
                            __("o'pka va teri"),
                            __('bir necha yil'),
                        ],
                    ],
                    'butterfly' => [
                        [__('Tuxum'), __("Barg ostiga qo'yiladi."), '—', __('4–10 kun')],
                        [
                            __('Qurt (lichinka)'),
                            __("Ko'p yeydi, bir necha marta po'st tashlaydi. Ekinlarga zarar yetkazishi mumkin."),
                            __('traxeya'),
                            __('2–5 hafta'),
                        ],
                        [__("G'umbak"), __('Harakatsiz, ichida tana butunlay qayta quriladi.'), __('traxeya'), __('1–3 hafta')],
                        [
                            __('Voyaga yetgan kapalak'),
                            __('Gul sharbati bilan oziqlanadi, gullarni changlatadi.'),
                            __('traxeya'),
                            __('2–4 hafta'),
                        ],
                    ],
                    'locust' => [
                        [__('Tuxumlar'), __("Ko'zachada, tuproqda qishlaydi."), '—', __('bir necha oy')],
                        [__('Kichik lichinka'), __("Voyaga yetganiga o'xshaydi, lekin qanotsiz."), __('traxeya'), __('1–2 hafta')],
                        [
                            __('Katta lichinka'),
                            __("Har po'st tashlaganda kattalashadi, qanot boshlang'ichlari ko'rinadi."),
                            __('traxeya'),
                            __('2–3 hafta'),
                        ],
                        [
                            __('Voyaga yetgan chigirtka'),
                            __("Qanotli, to'da bo'lib uchib, ekinlarga katta zarar yetkazadi."),
                            __('traxeya'),
                            __('1–2 oy'),
                        ],
                    ],
                ],
            ],
            'theory' => __("To'liq o'zgarishda (kapalak, pashsha, qo'ng'iz) g'umbak bosqichi bor va lichinka voyaga yetganiga o'xshamaydi. Chala o'zgarishda (chigirtka, suvarak) g'umbak bo'lmaydi. Baqaning itbalig'i ajdodlari suvda yashaganini eslatadi. Muddatlar tur va haroratga bog'liq."),
            'formula' => null,
            'tasks' => [
                __('Ipak qurti qaysi turga kiradi?'),
                __("G'umbak bosqichi nega foydali?"),
                __('Itbaliq va baqa nega bir-biri bilan oziq uchun raqobat qilmaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function muscles(): array
    {
        return [
            'controls' => [
                self::toggle('move', __("Qo'lni harakatlantirish"), true),
                self::range('angle', __('Bukilish burchagi'), 0, 140, 5, 60, '°'),
                self::range('load', __("Qo'ldagi yuk"), 0, 12, 1, 3, 'kg'),
                self::button('rest', __('Dam olish')),
            ],
            'readouts' => [
                'biceps' => __('Ikki boshli muskul'),
                'triceps' => __('Uch boshli muskul'),
                'load' => __("Yuk og'irligi"),
                'force' => __('Muskul kuchi'),
                'fatigue' => __('Charchash'),
            ],
            'labels' => [
                'contracted' => __('qisqargan'),
                'relaxed' => __("bo'shashgan"),
                'bicepsName' => __('ikki boshli (bukuvchi)'),
                'tricepsName' => __('uch boshli (yozuvchi)'),
                'elbow' => __("tirsak bo'g'imi"),
            ],
            'theory' => __("Muskul faqat torta oladi, itara olmaydi, shuning uchun bo'g'imda ikki qarama-qarshi muskul ishlaydi. Muskul tirsakka juda yaqin birikkan, shu sabab u yuk og'irligidan taxminan 8 marta katta kuch beradi, lekin qo'l tez va keng harakat qiladi. Hisobda yelka 32 cm, birikish joyi 4 cm deb olingan."),
            'formula' => 'F · 4 cm = P · 32 cm',
            'tasks' => [
                __('5 kg yukda muskul qancha kuch beradi?'),
                __("Qaysi muskul qo'lni yozadi?"),
                __('Charchagan muskulga nega dam kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function blood(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['cells' => __('Qon tarkibi'), 'group' => __('Qon quyish')], 'cells'),
                self::choice('part', __('Qism'), [
                    'red' => __('Eritrotsitlar'),
                    'white' => __('Leykotsitlar'),
                    'plate' => __('Trombotsitlar'),
                    'plasma' => __('Plazma'),
                ], 'red'),
                self::choice('donor', __('Donor'), ['O' => 'I (0)', 'A' => 'II (A)', 'B' => 'III (B)', 'AB' => 'IV (AB)'], 'A'),
                self::choice('donorRh', __('Donor rezusi'), ['plus' => 'Rh+', 'minus' => 'Rh−'], 'plus'),
                self::choice('patient', __('Bemor'), ['O' => 'I (0)', 'A' => 'II (A)', 'B' => 'III (B)', 'AB' => 'IV (AB)'], 'AB'),
                self::choice('patientRh', __('Bemor rezusi'), ['plus' => 'Rh+', 'minus' => 'Rh−'], 'plus'),
            ],
            'readouts' => [
                'donor' => __('Donor qoni'),
                'patient' => __('Bemor qoni'),
                'antibodies' => __('Bemor plazmasidagi antitanalar'),
                'result' => __('Eritrotsit quyish'),
            ],
            'labels' => [
                'none' => __("yo'q"),
                'yes' => __('mumkin'),
                'no' => __('mumkin emas'),
                'donorTitle' => __('donor'),
                'patientTitle' => __('bemor'),
                'goodTitle' => __('Mos'),
                'goodText' => __("Bemorda donor eritrotsitlariga qarshi antitana yo'q."),
                'badTitle' => __('Mos emas'),
                'badText' => __('Antitanalar eritrotsitlarni bir-biriga yopishtiradi (agglutinatsiya), bu hayot uchun xavfli.'),
                'parts' => [
                    'red' => [
                        __('Eritrotsitlar'),
                        __("Gemoglobin yordamida kislorod tashiydi. 1 mm³ da 4–5 mln, 120 kun yashaydi, yadrosi yo'q."),
                    ],
                    'white' => [__('Leykotsitlar'), __('Mikroblardan himoya qiladi. 1 mm³ da 4–9 ming, yadrosi bor.')],
                    'plate' => [__('Trombotsitlar'), __("Qon ivishini ta'minlaydi, yarani berkitadi.")],
                    'plasma' => [__('Plazma'), __('Qonning suyuq qismi (55%): 90% suv, oqsil, tuz, glukoza.')],
                ],
            ],
            'theory' => __("Eritrotsitda A (uchburchak) va B (kvadrat) antigenlari bo'lishi mumkin. Plazmada esa o'zida yo'q antigenga qarshi antitana (α yoki β) bor. Uchrashsa, eritrotsitlar yopishadi. I (0) Rh− eritrotsitlarini hammaga, IV (AB) Rh+ odamga hammadan quyish mumkin deb hisoblanadi, lekin shifoxonada avval bir xil guruh tanlanadi va albatta sinov o'tkaziladi."),
            'formula' => null,
            'tasks' => [
                __('II (A) Rh− bemorga kimlar qon bera oladi?'),
                __('I (0) Rh− ni donor qilib, hamma bemorni tekshiring.'),
                __("O'z qon guruhingizni nega bilish kerak?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function breathing(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['chest' => __("Ko'krak qafasi"), 'alveoli' => __('Alveola')], 'chest'),
                self::choice('activity', __('Organizm holati'), ['rest' => __('Tinch'), 'walk' => __('Yurish'), 'run' => __('Yugurish')], 'rest'),
            ],
            'readouts' => [
                'phase' => __('Hozir'),
                'rate' => __('Nafas tezligi'),
                'volume' => __("O'pkadagi havo"),
                'minute' => __("1 daqiqada o'tadigan havo"),
                'air' => __('Havo tarkibi'),
            ],
            'labels' => [
                'inhale' => __('nafas olish'),
                'exhale' => __('nafas chiqarish'),
                'perMinute' => __('marta/min'),
                'diaphragm' => __('diafragma'),
                'capillary' => __('kapillyar: venoz qon → arterial qon'),
            ],
            'theory' => __("O'pkaning o'z muskuli yo'q. Diafragma pastga tushib, qovurg'alar ko'tarilganda ko'krak hajmi ortadi, bosim pasayadi va havo kiradi. Alveola devori bir qavat hujayradan iborat, gazlar diffuziya bilan o'tadi: kislorod qonga, karbonat angidrid havoga. Raqamlar o'rtacha."),
            'formula' => null,
            'tasks' => [
                __('Yugurishda bir daqiqalik havo necha marta ortadi?'),
                __('1 daqiqada nechta nafas olishingizni sanang.'),
                __("Chekish alveolalarga qanday ta'sir qiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function kidney(): array
    {
        return [
            'controls' => [
                self::range('water', __('Kuniga ichilgan suv'), 0.5, 6, 0.5, 2, 'l'),
                self::range('sweat', __('Terlash'), 0, 3, 0.5, 0.5, 'l'),
            ],
            'readouts' => [
                'filtrate' => __('Sutkada filtrlanadi'),
                'returned' => __('Qonga qaytadi'),
                'urine' => __('Siydik'),
                'colour' => __('Rangi'),
                'hormone' => __('Suvni ushlovchi gormon'),
            ],
            'labels' => [
                'dark' => __("to'q sariq, suv iching"),
                'clear' => __('deyarli rangsiz'),
                'normal' => __('och sariq'),
                'more' => __("ko'p ajraladi"),
                'less' => __('kam ajraladi'),
                'middle' => __("me'yorda"),
                'water' => __('suv'),
                'sugar' => __('glukoza'),
                'urea' => __('mochevina'),
                'salt' => __('tuzlar'),
                'glomerulus' => __('kapillyar koptokcha'),
                'tubule' => __('nefron kanalchasi'),
            ],
            'theory' => __("Har buyrakda 1 mln ga yaqin nefron bor. Koptokchada qon bosim ostida filtrlanadi: suv, glukoza, tuz va mochevina o'tadi, hujayra va oqsillar qoladi. Kanalchada glukozaning hammasi va suvning 99% i qonga qaytadi, mochevina esa chiqarib yuboriladi. Siydik hajmi soddalashtirib hisoblangan."),
            'formula' => null,
            'tasks' => [
                __('Issiq kunda siydik nega kamayadi?'),
                __('Siydikda glukoza topilsa, bu nimani bildiradi?'),
                __('Buyraklarni asrash uchun nima qilish kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function skin(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Havo harorati'), -10, 45, 1, 38, '°C'),
                self::range('sport', __('Jismoniy yuklama'), 0, 3, 1, 0),
            ],
            'readouts' => [
                'vessels' => __('Teri qon tomirlari'),
                'sweat' => __('Terlash miqdori'),
                'hair' => __('Tuklar'),
                'body' => __('Tana harorati'),
                'loss' => __('Issiqlik'),
            ],
            'labels' => [
                'wide' => __('kengaygan, teri qizaradi'),
                'narrow' => __('toraygan, teri oqaradi'),
                'normal' => __('odatdagi kenglikda'),
                'hour' => __('soat'),
                'little' => __("deyarli yo'q"),
                'raised' => __('tik turibdi'),
                'flat' => __('yotiq'),
                'lose' => __("ko'proq chiqariladi"),
                'save' => __('tejaladi'),
                'balance' => __('muvozanatda'),
                'epidermis' => __('epidermis'),
                'dermis' => __('derma'),
                'fat' => __("yog' qavati"),
            ],
            'theory' => __("Tana harorati doimiy — taxminan 36,6 °C. Issiqda teri tomirlari kengayib, issiqlikni chiqaradi, ter bug'lanib sovitadi. Sovuqda tomirlar torayadi, tuklar ko'tariladi, muskullar titrab issiqlik hosil qiladi. Havo 40 °C atrofida va nam bo'lsa, ter bug'lanmaydi va issiq urishi mumkin."),
            'formula' => null,
            'tasks' => [
                __("Haroratni −5 °C qiling va uch o'zgarishni toping."),
                __("Saratonda nega ko'proq suv ichish kerak?"),
                __('Issiq urganda birinchi yordam qanday?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function reflex(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Harakat'), ['knee' => __('Tizza refleksi'), 'hot' => __('Issiq buyum'), 'conscious' => __('Ongli harakat')], 'hot'),
                self::range('slow', __("Ko'rsatish tezligi"), 0.5, 2, 0.1, 1, '×'),
                self::button('start', __("Qo'zg'atish")),
            ],
            'readouts' => [
                'step' => __('Rivojlanish bosqichi'),
                'time' => __('Haqiqiy vaqt'),
                'center' => __('Markaz'),
                'speed' => __('Impuls tezligi'),
            ],
            'labels' => [
                'wait' => __('kutilmoqda'),
                'cord' => __('orqa miya'),
                'brain' => __('bosh miya'),
                'fast' => __('120 m/s gacha'),
                'sense' => __('sezuvchi neyron'),
                'inter' => __('oraliq neyron, markaz'),
                'motor' => __('harakatlantiruvchi neyron'),
                'start' => [
                    'knee' => [__('Tizza refleksi'), __("Pay urilganda boldir oldinga ko'tariladi. Bunda oraliq neyron qatnashmaydi.")],
                    'hot' => [__('Issiqdan tortish'), __("Og'riq sezilishidan oldinroq qo'l tortiladi.")],
                    'conscious' => [__('Ongli harakat'), __("To'pni ko'rib ushlash uchun signal bosh miyaga boradi, shuning uchun sekinroq.")],
                ],
                'steps' => [
                    [__('Retseptor'), __("Ta'sirni sezib, uni nerv impulsiga aylantiradi.")],
                    [__('Sezuvchi neyron'), __('Impulsni markazga olib boradi.')],
                    [__('Nerv markazi'), __('Signal qayta ishlanadi va buyruq beriladi.')],
                    [__('Harakatlantiruvchi neyron'), __('Buyruqni muskulga yetkazadi.')],
                    [__("Ishchi a'zo"), __('Muskul qisqaradi.')],
                ],
            ],
            'theory' => __("Refleks — nerv tizimi ishtirokida ta'sirga javob. Yoy besh qismdan iborat: retseptor, sezuvchi neyron, markaz, harakatlantiruvchi neyron, ishchi a'zo. Bittasi uzilsa, refleks yo'qoladi. Himoya reflekslari orqa miya orqali o'tadi, miya haqida xabarni keyinroq oladi."),
            'formula' => null,
            'tasks' => [
                __('Issiq buyum va ongli harakat vaqtini solishtiring.'),
                __("Shifokor nega tizzaga bolg'acha bilan uradi?"),
                __("Chizg'ich tashlab, o'z reaksiyangizni o'lchang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function eye(): array
    {
        return [
            'controls' => [
                self::choice('sight', __("Ko'rish qobiliyati"), ['normal' => __("Normal ko'rish"), 'near' => __("Yaqindan ko'rish"), 'far' => __("Uzoqdan ko'rish")], 'normal'),
                self::toggle('glasses', __("Ko'zoynak"), false),
                self::range('distance', __('Buyumgacha masofa'), 0.3, 10, 0.1, 5, 'm'),
                self::range('light', __("Yorug'lik"), 0, 100, 5, 50, '%'),
            ],
            'readouts' => [
                'image' => __('Tasvir'),
                'pupil' => __('Qorachiq'),
                'lens' => __('Gavhar'),
                'glasses' => __('Kerakli linza'),
                'flip' => __("To'r pardada"),
            ],
            'labels' => [
                'sharp' => __("to'r pardada, aniq"),
                'before' => __("to'r parda oldida, xira"),
                'behind' => __("to'r parda orqasida, xira"),
                'thick' => __('qavariqroq'),
                'thin' => __('yassiroq'),
                'none' => __('kerak emas'),
                'concave' => __('sochuvchi (−)'),
                'convex' => __("yig'uvchi (+)"),
                'flip' => __('teskari va kichraygan'),
                'retina' => __("to'r parda"),
                'lensName' => __('gavhar'),
            ],
            'theory' => __("Yorug'lik shox parda va gavharda sinib, to'r pardada teskari tasvir hosil qiladi, miya uni to'g'rilab qabul qiladi. Yaqin buyumga qaraganda gavhar qavariqlashadi (akkomodatsiya). Yaqindan ko'radigan ko'z cho'ziqroq, uzoqdan ko'radigan kaltaroq bo'ladi. Qorachiq yorug'da torayadi."),
            'formula' => null,
            'tasks' => [
                __("Yaqindan ko'rishni tanlab, ko'zoynak taqing."),
                __("Oynaga qarab, chiroqni yoqing: qorachiq qanday o'zgardi?"),
                __('Telefonga qancha masofadan qarash kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ear(): array
    {
        return [
            'controls' => [
                self::range('pitch', __('Tovush balandligi (past → yuqori)'), 0, 9, 1, 5),
                self::range('loud', __('Tovush qattiqligi'), 10, 130, 5, 60, 'dB'),
            ],
            'readouts' => [
                'frequency' => __('Chastota'),
                'place' => __("Chig'anoqda sezadigan joy"),
                'loudness' => __("Quloqqa ta'siri"),
                'time' => __('Xavfsiz vaqt'),
            ],
            'labels' => [
                'tip' => __('uchida'),
                'middle' => __("o'rtasida"),
                'base' => __('asosida'),
                'pain' => __("og'riq, parda yirtilishi mumkin"),
                'harm' => __('eshitishga zarar'),
                'quiet' => __('past tovush'),
                'safe' => __('xavfsiz'),
                'never' => __('mumkin emas'),
                'hour' => __('soat'),
                'any' => __('cheklanmagan'),
                'outer' => __('tashqi quloq'),
                'middleEar' => __("o'rta quloq"),
                'inner' => __('ichki quloq'),
            ],
            'theory' => __("Tovush quloq pardasini tebratadi, uchta eshitish suyakchasi (bolg'acha, sandon, uzangi) tebranishni kuchaytirib, chig'anoqqa uzatadi. Suyuqlikdagi to'lqin tukli hujayralarni qo'zg'atadi, ular nerv impulsi hosil qiladi. Bu hujayralar qayta tiklanmaydi. Odam 20 Hz dan 20 000 Hz gacha eshitadi."),
            'formula' => null,
            'tasks' => [
                __('Naushnikda 100 dB ni qancha tinglash mumkin?'),
                __("Past va yuqori tovush chig'anoqning qayerida seziladi?"),
                __('Samolyotda quloq nega bitadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function immunity(): array
    {
        return [
            'controls' => [
                self::choice('scene', __('Vaziyat'), [
                    'first' => __('Birinchi marta yuqish'),
                    'again' => __('Qayta yuqish (30-kun)'),
                    'vaccine' => __('Emlash, keyin yuqish'),
                ], 'first'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'day' => __('Kun'),
                'virus' => __('Viruslar'),
                'antibody' => __('Antitanalar'),
                'health' => __('Odam ahvoli'),
            ],
            'labels' => [
                'many' => __("ko'p"),
                'few' => __('kam'),
                'none' => __("yo'q"),
                'ill' => __('kasal'),
                'well' => __('yaxshi'),
                'dayAxis' => __('kunlar'),
                'virusName' => __('virus miqdori'),
                'antibodyName' => __('antitana miqdori'),
                'scenes' => [
                    'first' => [__('Birinchi uchrashuv'), __("Antitana 5–7 kunda paydo bo'ladi, virus bungacha ko'payib ulguradi.")],
                    'again' => [
                        __('Xotira ishlaydi'),
                        __("Xotira hujayralari 1–2 kunda ko'p antitana ishlab chiqaradi. Birinchi kasallik ko'rsatilmagan."),
                    ],
                    'vaccine' => [__('Emlash'), __('Zararsizlantirilgan mikrob (kulrang) kasal qilmaydi, lekin xotira hosil qiladi.')],
                ],
            ],
            'theory' => __("Leykotsitlar mikroblarni yutadi (fagotsitoz, I. Mechnikov kashf etgan). Limfotsitlar esa har bir mikrobga mos antitana ishlab chiqaradi. Xotira hujayralari yillab saqlanadi, emlash shunga asoslangan. Egri chiziqlar jarayonni taxminiy ko'rsatadi, kasallikka qarab farq qiladi."),
            'formula' => null,
            'tasks' => [
                __('Birinchi va qayta yuqishda virus miqdorini solishtiring.'),
                __('Gripp emlashi nega har yili kerak?'),
                __('Zardob va vaksina nima bilan farq qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function insulin(): array
    {
        return [
            'controls' => [
                self::choice('state', __('Organizm'), ['healthy' => __("Sog'lom"), 'type1' => __('1-tur diabet'), 'type2' => __('2-tur diabet')], 'healthy'),
                self::button('eat', __('Shirinlik yeyish')),
                self::toggle('shot', __('Insulin ukoli (1-tur)'), false),
                self::toggle('sport', __('Jismoniy harakat'), false),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'sugar' => __('Qondagi glukoza'),
                'insulin' => __('Insulin'),
                'glucagon' => __('Glukagon'),
                'state' => __('Qand darajasi'),
            ],
            'labels' => [
                'none' => __("yo'q"),
                'high' => __("ko'p"),
                'low' => __('kam'),
                'veryHigh' => __('juda yuqori'),
                'above' => __("me'yordan yuqori"),
                'below' => __("me'yordan past"),
                'normal' => __("me'yorda"),
                'blood' => __('qon'),
                'pancreas' => __('oshqozon osti bezi'),
                'liver' => __('jigar (glikogen)'),
                'cells' => __('muskul hujayralari'),
                'hours' => __('soat'),
                'glucose' => __('glukoza'),
                'insulinName' => __('insulin'),
            ],
            'theory' => __("Insulin hujayralarga glukozani o'tkazadigan «kalit»: qand ortsa ajraladi va uni pasaytiradi. Qand kamaysa, glukagon jigardagi glikogenni parchalatadi. 1-tur diabetda insulin ishlab chiqarilmaydi, 2-turda hujayralar uni yomon sezadi. Bu soddalashtirilgan o'quv modeli, davolash bo'yicha maslahat emas."),
            'formula' => null,
            'tasks' => [
                __("Sog'lom va 1-tur holatda shirinlik yeb ko'ring."),
                __("Jismoniy harakat egri chiziqni qanday o'zgartiradi?"),
                __('Boshqa qaysi gormonlarni bilasiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function proteinSynthesis(): array
    {
        return [
            'controls' => [
                self::toggle('mutation', __('DNKda mutatsiya'), false),
                self::range('speed', __("Ko'rsatish tezligi"), 0.5, 2, 0.1, 1, '×'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'phase' => __('Rivojlanish bosqichi'),
                'codon' => __('Kodon (iRNK)'),
                'amino' => __('Aminokislota'),
                'protein' => __('Oqsil zanjiri'),
            ],
            'labels' => [
                'stop' => __('stop-kodon'),
                'nucleus' => __('yadro'),
                'polymerase' => __('RNK-polimeraza'),
                'dna' => __('DNK'),
                'rna' => __('iRNK'),
                'ribosome' => __('ribosoma'),
                'trna' => __('tRNK aminokislota olib keladi'),
                'phases' => [
                    [__('Transkripsiya'), __("Yadroda DNKning bir zanjiridan iRNK nusxa olinadi. RNKda T o'rniga U bo'ladi.")],
                    [
                        __('Translyatsiya'),
                        __("Ribosoma iRNKni uchtadan harf (kodon) qilib o'qiydi, tRNK mos aminokislotani keltiradi."),
                    ],
                    [__('Tayyor oqsil'), __("Stop-kodonda zanjir ajraladi va o'z shakliga buraladi.")],
                ],
            ],
            'theory' => __("Genetik kod uch harfli: har uch nukleotid bitta aminokislotani bildiradi. Hammasi bo'lib 64 kodon, 20 aminokislota bor, shuning uchun bir aminokislotaga bir necha kodon to'g'ri keladi. Kod deyarli barcha tirik mavjudotlarda bir xil. DNKdagi bitta o'zgarish oqsilni o'zgartirishi mumkin."),
            'formula' => __('DNK → iRNK → oqsil'),
            'tasks' => [
                __('DNK: TAC–GGA. iRNK va antikodonlarni yozing.'),
                __("Mutatsiyani yoqing: qaysi aminokislota o'zgardi?"),
                __('300 nukleotidli gen nechta aminokislotani kodlaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function enzymes(): array
    {
        return [
            'controls' => [
                self::choice('enzyme', __('Ferment'), [
                    'amylase' => __("Amilaza (so'lak)"),
                    'pepsin' => __('Pepsin (oshqozon)'),
                    'catalase' => __('Katalaza (jigar)'),
                ], 'amylase'),
                self::range('temperature', __('Harorat'), 0, 80, 1, 37, '°C'),
                self::range('ph', __('Muhit pH'), 0, 14, 0.1, 6.8),
                self::range('amount', __('Substrat miqdori'), 1, 30, 1, 12),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'speed' => __('Reaksiya tezligi'),
                'state' => __('Ferment holati'),
                'reaction' => __('Reaksiya'),
                'best' => __('Eng qulay sharoit'),
                'made' => __('Parchalangan molekulalar'),
            ],
            'labels' => [
                'broken' => __('denaturatsiya, shakli buzilgan'),
                'slow' => __('sekin, lekin buzilmagan'),
                'works' => __('ishlayapti'),
                'curve' => __("tezlikning harorat va pH ga bog'liqligi"),
                'reactions' => [
                    'amylase' => __('kraxmal → maltoza'),
                    'pepsin' => __('oqsil → peptidlar'),
                    'catalase' => '2H₂O₂ → 2H₂O + O₂',
                ],
            ],
            'theory' => __('Ferment — biologik katalizator, asosan oqsil. Substrat uning faol markaziga kalit qulfga tushgandek mos keladi. Ferment reaksiyada sarflanmaydi. Yuqori haroratda oqsil shakli buziladi (denaturatsiya) va tiklanmaydi, sovuqda esa faqat sekinlashadi. Egri chiziqlar soddalashtirilgan.'),
            'formula' => null,
            'tasks' => [
                __('Pepsinni pH 7 da sinang: nima uchun ishlamaydi?'),
                __("Nonni uzoq chaynasangiz, nega shirin bo'ladi?"),
                __('Kir yuvish kukunidagi fermentlar nega 40 °C da ishlatiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function osmosis(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['cell' => __('Hujayra eritmada'), 'membrane' => __('Membrana')], 'cell'),
                self::choice('cell', __('Hujayra'), ['animal' => __('Eritrotsit'), 'plant' => __("O'simlik hujayrasi")], 'animal'),
                self::range('outside', __('Tashqi eritmada tuz'), 0, 2, 0.1, 0.9, '%'),
            ],
            'readouts' => [
                'solution' => __('Eritma'),
                'water' => __('Suv harakati'),
                'cell' => __('Hujayra holati'),
                'energy' => __('Energiya (ATF)'),
            ],
            'labels' => [
                'hyper' => __('gipertonik'),
                'hypo' => __('gipotonik'),
                'iso' => __('izotonik'),
                'burst' => __('yorildi (gemoliz)'),
                'no' => __('sarflanmaydi'),
                'energies' => __('faqat faol tashishda'),
                'waterName' => __('suv molekulalari'),
                'saltName' => __('tuz ionlari'),
                'simple' => __('diffuziya'),
                'channel' => __('kanal orqali'),
                'active' => __('faol tashish'),
                'flow' => ['hyper' => __('hujayradan chiqadi'), 'hypo' => __('hujayraga kiradi'), 'iso' => __('ikki tomonga teng')],
                'plant' => ['hyper' => __("plazmoliz, so'liydi"), 'hypo' => __('taranglashgan (turgor)'), 'iso' => __('deyarli tarang')],
                'animal' => ['hyper' => __('burishib qolgan'), 'hypo' => __('shishgan'), 'iso' => __('odatdagi shaklda')],
            ],
            'theory' => __("Osmos — suvning yarim o'tkazgich membrana orqali tuzi ko'p tomonga o'tishi. Qon plazmasida tuz 0,9%, shuning uchun vena ichiga aynan shunday fiziologik eritma quyiladi. O'simlik hujayrasini qattiq devor yorilishdan saqlaydi. Moddani kam joydan ko'p joyga o'tkazish (faol tashish) uchun ATF kerak."),
            'formula' => null,
            'tasks' => [
                __('Tuzni 0% va 2% qilib solishtiring.'),
                __('Achchiq-chuchukka tuz sepilsa, nega suv chiqadi?'),
                __("Sho'rlangan yerda g'o'za nega so'liydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function cellRespiration(): array
    {
        return [
            'controls' => [
                self::toggle('oxygen', __('Kislorod bor'), true),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'stage' => __('Rivojlanish bosqichi'),
                'atp' => __("Hosil bo'lgan ATF"),
                'place' => __('Joyi'),
                'waste' => __('Oxirgi mahsulot'),
                'part' => __('Energiyadan foydalanish'),
            ],
            'labels' => [
                'lactic' => __('sut kislota'),
                'cytoplasm' => __('sitoplazma'),
                'glucose' => __('glukoza (6C)'),
                'pyruvate' => __('2 ta piruvat (3C)'),
                'krebs' => __('Krebs sikli'),
                'chain' => __('elektron zanjiri'),
                'mitochondrion' => __('mitoxondriya'),
                'noOxygen' => __("kislorod yo'q"),
                'stages' => [
                    [
                        __('Tayyorgarlik'),
                        __("Kraxmal glukozagacha parchalanadi, energiya issiqlik bo'lib chiqadi."),
                        __("hazm a'zolari"),
                    ],
                    [
                        __('Glikoliz'),
                        __("Glukoza ikkita piruvatga bo'linadi, 2 ATF hosil bo'ladi. Kislorod kerak emas."),
                        __('sitoplazma'),
                    ],
                    [
                        __('Krebs sikli'),
                        __("CO₂ ajraladi, vodorod tashuvchilarga o'tadi, yana 2 ATF."),
                        __('mitoxondriya matriksi'),
                    ],
                    [
                        __('Elektron tashish zanjiri'),
                        __('Vodorod kislorod bilan birikib suv hosil qiladi, 34 ATF chiqadi.'),
                        __('mitoxondriya ichki membranasi'),
                    ],
                ],
                'without' => [
                    [
                        __('Tayyorgarlik'),
                        __("Kraxmal glukozagacha parchalanadi, energiya issiqlik bo'lib chiqadi."),
                        __("hazm a'zolari"),
                    ],
                    [
                        __('Glikoliz'),
                        __("Glukoza ikkita piruvatga bo'linadi, 2 ATF hosil bo'ladi. Kislorod kerak emas."),
                        __('sitoplazma'),
                    ],
                    [
                        __("Bijg'ish"),
                        __('Muskulda piruvat sut kislotaga aylanadi, xamirturushda esa spirt va CO₂ ga.'),
                        __('sitoplazma'),
                    ],
                ],
            ],
            'theory' => __("Hujayra glukozani bosqichma-bosqich parchalab, energiyasini ATFga yig'adi. Darslikdagi umumiy hisob — 38 ATF: 2 + 2 + 34. Zamonaviy o'lchovlar bo'yicha haqiqatda 30–32 ga yaqin. Kislorod yetishmasa, faqat glikoliz ishlaydi va sut kislota yig'iladi."),
            'formula' => __('C₆H₁₂O₆ + 6O₂ → 6CO₂ + 6H₂O + 38 ATF'),
            'tasks' => [
                __("Kislorodni o'chiring: ATF necha marta kamaydi?"),
                __("Yurak muskulida nega mitoxondriya juda ko'p?"),
                __("Xamir nega ko'tariladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function cellTypes(): array
    {
        return [
            'controls' => [
                self::choice('cell', __("Ob'ekt"), [
                    'bacterium' => __('Bakteriya'),
                    'fungus' => __("Zamburug'"),
                    'plant' => __("O'simlik hujayrasi"),
                    'animal' => __('Hayvon hujayrasi'),
                    'virus' => __('Virus'),
                ], 'bacterium'),
            ],
            'readouts' => [
                'nucleus' => __('Yadro'),
                'size' => __("O'lchami"),
                'dna' => __('Irsiy material'),
                'wall' => __('Hujayra devori'),
                'example' => __('Misol'),
            ],
            'labels' => [
                'nucleoid' => __('nukleoid (DNK)'),
                'plasmid' => __('plazmida'),
                'wall' => __('hujayra devori'),
                'flagellum' => __('xivchin'),
                'rna' => __('RNK yoki DNK'),
                'capsid' => __('oqsil qobiq (kapsid)'),
                'spike' => __('tikansimon oqsil'),
                'nucleusName' => __('yadro'),
                'mitochondrion' => __('mitoxondriya'),
                'chloroplast' => __('xloroplast'),
                'vacuole' => __('vakuola'),
                'chitin' => __('xitin devor'),
                'cells' => [
                    'bacterium' => [
                        __('Prokariot'),
                        __("Yadro va membranali organoidlari yo'q, ribosomasi mayda."),
                        __("yo'q"),
                        __('1–10 μm'),
                        __('halqasimon DNK, plazmidalar'),
                        __('murein'),
                        __('ichak tayoqchasi, sil bakteriyasi'),
                    ],
                    'fungus' => [
                        __("Eukariot: zamburug'"),
                        __("Tayyor organik modda bilan oziqlanadi, xloroplasti yo'q."),
                        __('yadrosi bor'),
                        __('10–50 μm'),
                        __('xromosomalar'),
                        __('xitin'),
                        __("xamirturush, qo'ziqorin"),
                    ],
                    'plant' => [
                        __("Eukariot: o'simlik"),
                        __('Xloroplasti va katta vakuolasi bor.'),
                        __('yadrosi bor'),
                        __('10–100 μm'),
                        __('xromosomalar'),
                        __('sellyuloza'),
                        __('barg hujayrasi'),
                    ],
                    'animal' => [
                        __('Eukariot: hayvon'),
                        __("Devori yo'q, shaklini o'zgartira oladi."),
                        __('yadrosi bor'),
                        __('10–30 μm'),
                        __('xromosomalar'),
                        __("yo'q"),
                        __('teri, qon hujayrasi'),
                    ],
                    'virus' => [
                        __('Virus — hujayra emas'),
                        __("Faqat tirik hujayra ichida ko'payadi."),
                        __("yo'q"),
                        __('0,02–0,3 μm'),
                        __('RNK yoki DNK'),
                        __("yo'q"),
                        __('gripp, koronavirus'),
                    ],
                ],
            ],
            'theory' => __("Prokariotlarda yadro yo'q, DNKsi sitoplazmada yotadi. Eukariotlarda DNK yadroda, membranali organoidlar bor. Virus hujayra tuzilishiga ega emas: u oqsil qobiq ichidagi irsiy materialdan iborat. Antibiotiklar bakteriyaga ta'sir qiladi, virusga ta'sir qilmaydi. Rasmlar bir xil masshtabda emas."),
            'formula' => null,
            'tasks' => [
                __("O'simlik va hayvon hujayrasining uch farqini toping."),
                __('Grippda antibiotik nega yordam bermaydi?'),
                __("Mitoxondriyaning o'z DNKsi borligi nimani ko'rsatadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function tissues(): array
    {
        return [
            'controls' => [
                self::choice('tissue', __("To'qima"), [
                    'epithelial' => __('Epiteliy'),
                    'connective' => __('Biriktiruvchi (suyak)'),
                    'muscle' => __('Muskul'),
                    'nerve' => __('Nerv'),
                    'cover' => __("Qoplovchi (o'simlik)"),
                    'conducting' => __("O'tkazuvchi (o'simlik)"),
                ], 'epithelial'),
            ],
            'readouts' => ['job' => __('Bajaradigan ishi'), 'where' => __('Joylashgan yeri'), 'cells' => __('Hujayralari')],
            'labels' => [
                'dendrite' => __('dendritlar'),
                'axon' => __('akson'),
                'xylem' => __('naylar: suv ↑'),
                'phloem' => __('elaksimon naylar: shakar ↓'),
                'tissues' => [
                    'epithelial' => [
                        __("Epiteliy to'qima"),
                        __("Rasmda nafas yo'lidagi kiprikli epiteliy: changni tashqariga haydaydi."),
                        __("himoya, so'rish, ajratish"),
                        __('teri usti, ichak, bezlar'),
                        __('zich joylashgan'),
                    ],
                    'connective' => [
                        __("Biriktiruvchi to'qima"),
                        __("Rasmda suyak to'qimasi: qattiq modda halqalari orasida tirik hujayralar."),
                        __('tayanch, tashish, zaxira'),
                        __("suyak, tog'ay, qon, yog'"),
                        __("oraliq modda ko'p"),
                    ],
                    'muscle' => [
                        __("Muskul to'qimasi"),
                        __("Rasmda ko'ndalang-targ'il muskul: ixtiyoriy qisqaradi."),
                        __('qisqarish, harakat'),
                        __('skelet muskullari, yurak, ichak'),
                        __("uzun, ko'p yadroli tolalar"),
                    ],
                    'nerve' => [
                        __("Nerv to'qimasi"),
                        __('Impuls dendritdan akson oxiriga qarab yuradi.'),
                        __("qo'zg'alish va o'tkazish"),
                        __('miya, nervlar'),
                        __('neyronlar'),
                    ],
                    'cover' => [
                        __("Qoplovchi to'qima"),
                        __("Barg po'stida og'izchalar bor."),
                        __('himoya, gaz almashinuvi'),
                        __("barg po'sti, po'kak"),
                        __('tiniq, zich'),
                    ],
                    'conducting' => [
                        __("O'tkazuvchi to'qima"),
                        __('Suv ildizdan bargga, organik moddalar bargdan boshqa qismlarga boradi.'),
                        __('moddalarni tashish'),
                        __('poya, ildiz, barg tomirlari'),
                        __("naylar o'lik, elaksimon naylar tirik"),
                    ],
                ],
            ],
            'theory' => __("To'qima — tuzilishi, kelib chiqishi va vazifasi o'xshash hujayralar hamda oraliq modda majmuasi. To'qimalardan a'zolar, a'zolardan tizimlar tuziladi. Har bir to'qima hujayrasining shakli vazifasiga mos."),
            'formula' => null,
            'tasks' => [
                __("Yurakda qaysi to'rt to'qima bor?"),
                __("Qon nega biriktiruvchi to'qima hisoblanadi?"),
                __("Daraxt po'stlog'i halqa qilib kesilsa, nima bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function naturalSelection(): array
    {
        return [
            'controls' => [
                self::choice('tree', __("Daraxt po'stlog'i"), ['clean' => __('Toza, och'), 'smoky' => __('Qurum bosgan, qora')], 'smoky'),
                self::range('start', __('Boshida qora kapalaklar'), 0, 100, 5, 10, '%'),
                self::range('speed', __('Model tezligi'), 1, 8, 1, 4, '×'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'generation' => __('Avlod'),
                'dark' => __('Qoralari'),
                'light' => __('Ochlari'),
                'better' => __('Kim yaxshi yashirinadi'),
            ],
            'labels' => [
                'lightBetter' => __('och kapalaklar'),
                'darkBetter' => __('qora kapalaklar'),
                'axis' => __('avlod'),
                'darkName' => __('qoralar ulushi'),
                'lightName' => __('ochlar ulushi'),
            ],
            'theory' => __("Angliyada sanoat rivojlangach, qayin kapalaklarining qora turi ko'paygan, havo tozalangach yana kamaygan. Kapalak o'zi rangini o'zgartirmaydi: moslashganlari ko'proq tirik qoladi va nasl qoldiradi. Tanlanish uchun xilma-xillik, irsiyat va yashash uchun kurash kerak. Model tasodifiy, har safar biroz boshqacha chiqadi."),
            'formula' => null,
            'tasks' => [
                __("10-avloddan keyin daraxtni «toza» qiling. Nima bo'ladi?"),
                __("Boshida qora kapalak 0% bo'lsa, ular paydo bo'ladimi?"),
                __("Bakteriyalar antibiotikka qanday chidamli bo'lib qoladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sexLinked(): array
    {
        return [
            'controls' => [
                self::choice('trait', __('Irsiy belgi'), ['none' => __('Faqat jins'), 'hemophilia' => __('Gemofiliya'), 'colour' => __('Daltonizm')], 'hemophilia'),
                self::choice('mother', __('Ona'), ['healthy' => __("Sog'lom ona"), 'carrier' => __('Tashuvchi'), 'ill' => __('Kasal ona')], 'carrier'),
                self::choice('father', __('Ota'), ['healthy' => __("Sog'lom ota"), 'ill' => __('Kasal ota')], 'healthy'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'sex' => __("Qiz / o'g'il ehtimoli"),
                'sons' => __("Kasal o'g'illar"),
                'daughters' => __('Kasal qizlar'),
                'carriers' => __('Tashuvchi qizlar'),
                'born' => __("Tug'ildi (qiz / o'g'il)"),
            ],
            'labels' => [
                'mother' => __('ona'),
                'father' => __('ota'),
                'girl' => __('qiz'),
                'boy' => __("o'g'il"),
                'ill' => __('kasal'),
                'carrier' => __('tashuvchi'),
                'healthy' => __("sog'lom"),
                'children' => __('tasodifiy bolalar:'),
            ],
            'theory' => __("Ayolda ikkita X, erkakda X va Y xromosoma bor. Bolaning jinsini otadan kelgan xromosoma belgilaydi. Gemofiliya va daltonizm geni X xromosomada, retsessiv. Erkakda X bitta bo'lgani uchun kasallik darhol namoyon bo'ladi, ayol esa tashuvchi bo'lishi mumkin. Doira — ayol, kvadrat — erkak."),
            'formula' => null,
            'tasks' => [
                __("Sog'lom ona va kasal ota: o'g'illar kasal bo'ladimi?"),
                __("Qiz kasal tug'ilishi uchun ota-ona qanday bo'lishi kerak?"),
                __("Nega o'g'il va qizlar deyarli teng tug'iladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function population(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Model'), ['pair' => __("Yirtqich va o'lja"), 'limited' => __('Oziq cheklangan'), 'free' => __("Cheklovsiz o'sish")], 'pair'),
                self::range('growth', __("Quyonlarning ko'payishi"), 0.4, 1.2, 0.1, 0.7),
                self::range('capacity', __("Muhit sig'imi"), 20, 200, 10, 80, '', ['mode' => ['limited']]),
                self::button('hunt', __('Tulkilarni ovlash')),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'year' => __('Yil'),
                'prey' => __('Quyonlar'),
                'predator' => __('Tulkilar'),
                'state' => __('Hozirgi holati'),
            ],
            'labels' => [
                'manyPrey' => __("oziq ko'p, tulkilar ko'payadi"),
                'fewPrey' => __('oziq kam, tulkilar kamayadi'),
                'free' => __('geometrik progressiya'),
                'full' => __('muvozanat'),
                'grows' => __("o'sib boryapti"),
                'years' => __('yillar'),
                'preyName' => __('quyonlar'),
                'predatorName' => __('tulkilar'),
                'limit' => __("muhit sig'imi"),
            ],
            'theory' => __("Populyatsiya — bir hududda yashaydigan bir tur vakillari. Cheklov bo'lmasa, soni tezlashib o'sadi, tabiatda esa oziq, joy va kasalliklar uni cheklaydi. Yirtqichlar soni o'ljanikidan kechikib o'zgaradi. Bu Lotka — Volterra modeli, tabiatda manzara murakkabroq."),
            'formula' => null,
            'tasks' => [
                __("Tulkilarni ovlang: quyonlar bilan nima bo'ladi?"),
                __("Nega yirtqichlarni butunlay yo'q qilib bo'lmaydi?"),
                __("Odamlar soni qaysi egri chiziqqa o'xshaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbonCycle(): array
    {
        return [
            'controls' => [
                self::range('forest', __("O'rmonlar"), 0, 100, 5, 80, '%'),
                self::range('factory', __("Yoqilg'i yoqish"), 0, 100, 5, 30, '%'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'ppm' => __('Havodagi CO₂'),
                'year' => __('Yil'),
                'fuel' => __("Yoqilg'idan uglerod"),
                'balance' => __('Muvozanat'),
            ],
            'labels' => [
                'unit' => __('mlrd t/yil'),
                'grows' => __('CO₂ ortib boryapti'),
                'even' => __('saqlanmoqda'),
                'photosynthesis' => __('fotosintez'),
                'breath' => __('hayvonlar nafasi'),
                'soil' => __('tuproq, chirish'),
                'coal' => __("ko'mir, neft, gaz"),
                'ocean' => __('okean'),
            ],
            'theory' => __("O'simliklar CO₂ ni yutadi, nafas olish va chirish uni qaytaradi — bu ikki oqim qadimdan muvozanatda. Yoqilg'i yoqilganda millionlab yil yer ostida yotgan uglerod havoga chiqadi. CO₂ miqdori 1850-yildagi taxminan 285 ppm dan 2024-yilda 420 ppm dan oshdi. Model juda sodda, prognoz emas."),
            'formula' => null,
            'tasks' => [
                __("Yoqilg'ini 0 qiling: CO₂ o'zgaradimi?"),
                __("O'rmonlarni kesib tashlasangiz nima bo'ladi?"),
                __('Vernadskiy «biosfera» deganda nimani tushungan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function geneTech(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Ko'rinish"), ['mutation' => __('Gen mutatsiyalari'), 'engineering' => __('Gen muhandisligi')], 'engineering'),
                self::choice('mutation', __('Mutatsiya'), [
                    'none' => __("Yo'q"),
                    'replace' => __('Almashinish'),
                    'delete' => __('Tushib qolish'),
                    'insert' => __("Qo'shilib qolish"),
                ], 'replace'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['step' => __('Qadam'), 'effect' => __("Nima bo'ladi"), 'result' => __('Natija')],
            'labels' => [
                'before' => __('oldin'),
                'after' => __('mutatsiyadan keyin'),
                'amino' => __('doiralar — aminokislotalar'),
                'human' => __('odam DNKsi'),
                'plasmid' => __('plazmida'),
                'bacterium' => __('bakteriya'),
                'insulin' => __('odam insulini'),
                'effects' => [
                    'none' => __("o'zgarish yo'q"),
                    'replace' => __('bitta harf almashdi'),
                    'delete' => __("o'qish chegarasi surildi"),
                    'insert' => __("o'qish chegarasi surildi"),
                ],
                'results' => [
                    'none' => __('oqsil odatdagidek'),
                    'replace' => __("bitta aminokislota boshqa bo'lishi mumkin"),
                    'delete' => __("keyingi hamma aminokislota o'zgaradi"),
                    'insert' => __("keyingi hamma aminokislota o'zgaradi"),
                ],
                'kinds' => [
                    'none' => [__('Mutatsiyasiz gen'), __('Har uch harf bitta aminokislotani bildiradi.')],
                    'replace' => [__('Almashinish'), __("O'roqsimon hujayrali kamqonlik bitta harf almashishidan kelib chiqadi.")],
                    'delete' => [__('Tushib qolish'), __('Harf tushib qolsa, keyingi uchliklar surilib ketadi.')],
                    'insert' => [__("Qo'shilib qolish"), __('Ortiqcha harf ham uchliklarni suradi.')],
                ],
                'steps' => [
                    [__('Gen topiladi'), __('Odam DNKsidan insulin geni (qizil) aniqlanadi.')],
                    [__('Kesish'), __('Restriktaza fermenti genni va bakteriya plazmidasini kesadi.')],
                    [__('Ulash'), __('Ligaza genni plazmidaga ulaydi.')],
                    [__('Bakteriyaga kiritish'), __("Plazmida bakteriya hujayrasiga o'tadi.")],
                    [__("Bakteriyani ko'paytirish"), __("Bakteriyalar ko'payib, odam insulinini ishlab chiqaradi.")],
                ],
            ],
            'theory' => __("Mutatsiya — irsiy materialning tasodifiy o'zgarishi: u foydali, zararli yoki betaraf bo'lishi mumkin. Radiatsiya, ayrim kimyoviy moddalar uni ko'paytiradi. Gen muhandisligi genni bir organizmdan boshqasiga o'tkazadi. Diabet bilan og'riganlar uchun insulin 1982-yildan shu usulda olinadi."),
            'formula' => null,
            'tasks' => [
                __('Almashinish va tushib qolishni solishtiring: qaysi biri xavfliroq?'),
                __('Nega aynan bakteriya tanlangan?'),
                __("O'zbekistonda yaratilgan g'o'za navlari haqida ma'lumot toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function skeleton(): array
    {
        return [
            'controls' => [
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('walk', __('Yurish'), false),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __('Skelet'),
                'notes' => ['body' => __('Katta odamda odatda 206 ta suyak bor. Istalgan suyakni bosing.')],
                'parts' => [
                    'skull' => [__('Bosh suyagi'), __("22 ta suyakdan iborat. Miyani himoya qiladi; faqat pastki jag' harakatlanadi.")],
                    'spine' => [__("Umurtqa pog'onasi"), __("33–34 ta umurtqa: 7 bo'yin, 12 ko'krak, 5 bel, 5 dumg'aza va 4–5 dum. S shaklidagi egriliklar yurganda zarbni yumshatadi.")],
                    'ribs' => [__("Ko'krak qafasi"), __("12 juft qovurg'a va to'sh suyagi yurak hamda o'pkani himoya qiladi.")],
                    'shoulder' => [__('Yelka kamari'), __("Kurak va o'mrov suyaklari qo'lni gavdaga bog'laydi.")],
                    'arm' => [__('Yelka va bilak'), __('Yelka suyagi, tirsak va bilak suyaklari. Bilak suyagi tirsak suyagi atrofida aylanadi — kaftni buramiz.')],
                    'hand' => [__("Qo'l panjasi"), __('27 ta suyak: aniq va nozik harakatlar uchun.')],
                    'pelvis' => [__('Tos suyagi'), __("Gavda og'irligini oyoqlarga uzatadi va ichki a'zolarni tutib turadi.")],
                    'thigh' => [__('Son suyagi'), __('Tanadagi eng uzun va mustahkam suyak.')],
                    'shin' => [__('Boldir suyaklari'), __('Katta va kichik boldir suyaklari.')],
                    'foot' => [__('Oyoq panjasi'), __('26 ta suyak gumbaz hosil qiladi: yurganda prujinadek ishlaydi.')],
                ],
            ],
            'theory' => __("Skelet tayanch, himoya va harakat vazifasini bajaradi, suyak ko'migida qon hujayralari hosil bo'ladi. Suyakning qattiqligini mineral tuzlar, egiluvchanligini oqsillar beradi. Yangi tug'ilgan chaqaloqda suyaklar soni ko'proq: keyinchalik ba'zilari qo'shilib ketadi."),
            'formula' => null,
            'tasks' => [
                __("Bosh suyagidan oyoq panjasigacha bo'limlarni aytib chiqing."),
                __("Yurganda qo'l va oyoq nega qarama-qarshi harakatlanadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function brain(): array
    {
        return [
            'controls' => [
                self::choice('task', __('Nima qilyapsiz?'), [
                    'frontal' => __("O'ylash, gapirish"),
                    'parietal' => __('Teginish'),
                    'temporal' => __('Musiqa eshitish'),
                    'occipital' => __("Rasm ko'rish"),
                    'cerebellum' => __('Muvozanat saqlash'),
                    'stem' => __('Nafas olish'),
                ], 'frontal'),
                self::toggle('open', __('Yarimsharlarni ajratish'), false),
                self::toggle('colors', __("Bo'laklarni ranglash"), true),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __('Bosh miya'),
                'notes' => ['brain' => __('Massasi 1,3–1,4 kg, lekin tanadagi energiyaning taxminan 20% ini sarflaydi.')],
                'parts' => [
                    'frontal' => [__("Peshana bo'lagi"), __('Fikrlash, reja tuzish, nutq va ixtiyoriy harakatlar.')],
                    'parietal' => [__("Tepa bo'lagi"), __("Teri va muskul sezgisi: og'riq, harorat, teginish.")],
                    'temporal' => [__("Chakka bo'lagi"), __('Eshitish, xotira va nutqni tushunish.')],
                    'occipital' => [__("Ensa bo'lagi"), __("Ko'rish markazi: ko'zdan kelgan signal shu yerda tasvirga aylanadi.")],
                    'cerebellum' => [__('Miyacha'), __("Harakatlar uyg'unligi va muvozanat.")],
                    'stem' => [__('Miya ustuni'), __('Nafas olish, yurak urishi va yutinishni boshqaradi.')],
                ],
            ],
            'theory' => __("Katta yarimsharlar po'stlog'i kulrang moddadan iborat: burmalar uning yuzasini taxminan 2200 cm² gacha oshiradi. Chap yarimshar tananing o'ng tomonini, o'ng yarimshar chap tomonini boshqaradi. Ko'p ishlarda miyaning bir nechta sohasi birga ishlaydi."),
            'formula' => null,
            'tasks' => [
                __("Kitobni ovoz chiqarib o'qiganda qaysi bo'laklar ishlaydi?"),
                __('Miyacha shikastlansa, odamda nima buziladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function virusStructure(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Virus'), ['corona' => __('Koronavirus'), 'phage' => __('Bakteriofag'), 'adeno' => __('Adenovirus'), 'mosaic' => __('Tamaki mozaikasi')], 'corona'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['size' => __("O'lchami"), 'genome' => __('Irsiy material'), 'host' => __('Kimni zararlaydi')],
            'labels' => [
                'facts' => [
                    'corona' => ['size' => __('≈ 100 nm'), 'genome' => __('RNK'), 'host' => __('Odam va hayvonlar')],
                    'phage' => ['size' => __('≈ 200 nm'), 'genome' => __('DNK'), 'host' => __('Bakteriyalar')],
                    'adeno' => ['size' => __('≈ 90 nm'), 'genome' => __('DNK'), 'host' => __("Odam nafas yo'llari")],
                    'mosaic' => ['size' => __('300 × 18 nm'), 'genome' => __('RNK'), 'host' => __('Tamaki, pomidor')],
                ],
                'notes' => [
                    'corona' => __('Tikansimon oqsillar toj hosil qiladi: ular hujayra retseptoriga kalitdek mos keladi.'),
                    'phage' => __("Bakteriya ustiga qo'nadi va DNKsini ichkariga yuboradi."),
                    'adeno' => __("Qobig'i ikosaedr shaklida: 20 ta uchburchak yoq."),
                    'mosaic' => __("Birinchi kashf etilgan virus: Ivanovskiy, 1892-yil. Oqsillari RNK atrofida spiral bo'lib joylashgan."),
                ],
                'parts' => [
                    'envelope' => [__('Lipid qobiq'), __('Hujayradan chiqayotganda uning membranasidan olinadi. Sovun uni parchalaydi.')],
                    'spike' => [__('Tikansimon oqsil'), __("Hujayraga yopishish uchun kerak. Vaksinalar immunitetni shu oqsilni tanishga o'rgatadi.")],
                    'genome' => [__('Nuklein kislota'), __("Virusning irsiy axboroti: DNK yoki RNK, ikkalasi birga bo'lmaydi.")],
                    'capsid' => [__('Kapsid'), __('Oqsil qobiq irsiy materialni himoya qiladi.')],
                    'tail' => [__('Dumcha'), __('Qisqarib, DNKni bakteriyaga yuboradi.')],
                    'fibres' => [__('Tolalar'), __('Mos hujayrani topib, unga yopishadi.')],
                    'host' => [__('Bakteriya yuzasi'), __("Fag faqat o'ziga mos bakteriyani zararlaydi.")],
                ],
            ],
            'theory' => __("Viruslar hujayrasiz: o'zicha oziqlanmaydi, o'smaydi va ko'paymaydi. Ular hujayraga kirib, uni yangi viruslar ishlab chiqarishga majbur qiladi. Antibiotiklar viruslarga ta'sir qilmaydi; emlash va gigiyena himoya qiladi."),
            'formula' => null,
            'tasks' => [
                __("To'rt virusda umumiy bo'lgan qismlarni toping."),
                __("Nega qo'lni sovun bilan yuvish koronavirusga qarshi yordam beradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function neuron(): array
    {
        return [
            'controls' => [
                self::toggle('myelin', __('Miyelin qobiq'), true),
                self::button('fire', __('Impuls yuborish')),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['speed' => __('Impuls tezligi (taxminan)'), 'time' => __("1 m yo'l uchun vaqt")],
            'labels' => [
                'title' => __('Nerv impulsi'),
                'speeds' => [
                    'fast' => __("Impuls miyelin orasidagi ochiq joylardan (Ranvye bo'g'imlaridan) sakrab o'tadi."),
                    'slow' => __("Miyelinsiz aksonda impuls har bir nuqtadan ketma-ket o'tadi va ancha sekin."),
                ],
                'parts' => [
                    'soma' => [__('Hujayra tanasi'), __('Signallarni jamlaydi va impuls yuborish-yubormaslikni hal qiladi.')],
                    'nucleus' => [__('Yadro'), __('Irsiy axborot saqlanadi.')],
                    'dendrite' => [__('Dendritlar'), __("Qisqa shoxlangan o'simtalar: boshqa neyronlardan signal qabul qiladi.")],
                    'axon' => [__('Akson'), __("Uzun o'simta: impulsni tanadan uzoqqa olib boradi, uzunligi 1 m gacha yetadi.")],
                    'myelin' => [__('Miyelin qobiq'), __("Yog'simon izolyatsiya: impulsni tezlashtiradi.")],
                    'synapse' => [__('Sinaps'), __("Neyronlar tutashgan joy. Signal yashil pufakchalardagi kimyoviy modda — mediator orqali o'tadi.")],
                    'target' => [__('Qabul qiluvchi hujayra'), __('Keyingi neyron, muskul yoki bez.')],
                ],
            ],
            'theory' => __("Nerv impulsi — akson membranasi bo'ylab tarqaladigan elektr o'zgarish. Sinapsda u kimyoviy signalga aylanadi, shuning uchun impuls faqat bir tomonga o'tadi. Odam miyasida taxminan 86 milliard neyron bor."),
            'formula' => null,
            'tasks' => [
                __("Miyelinni o'chirib, impuls vaqtini solishtiring."),
                __('Impuls nega sinapsdan orqaga qaytmaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function toothStructure(): array
    {
        return [
            'controls' => [
                self::range('decay', __('Kariyes bosqichi'), 0, 3, 1, 0),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['stage' => __('Tish holati'), 'pain' => __("Og'riq")],
            'labels' => [
                'stages' => [
                    [__("Sog'lom tish"), __("Yo'q"), __('Emal butun. Kuniga ikki marta tish yuvish uni saqlaydi.')],
                    [__('Emal kariyesi'), __("Yo'q"), __('Bakteriyalar shakardan kislota hosil qiladi, kislota emalni eritadi.')],
                    [__('Dentin kariyesi'), __('Shirin va sovuqdan'), __("Dentin yumshoqroq: bo'shliq tez kattalashadi. Shifokorga borish vaqti.")],
                    [__('Pulpit'), __("Kuchli, to'xtovsiz"), __("Yallig'lanish nerv va tomirlarga yetdi. Kechiktirib bo'lmaydi.")],
                ],
                'parts' => [
                    'enamel' => [__('Emal'), __("Tanadagi eng qattiq to'qima, lekin o'zi tiklanmaydi.")],
                    'dentine' => [__('Dentin'), __("Tishning asosiy qismi, suyakka o'xshaydi.")],
                    'pulp' => [__('Pulpa'), __("Yumshoq to'qima: qon tomirlari va nervlar shu yerda.")],
                    'cement' => [__('Sement'), __("Ildizni qoplab, uni jag'ga mahkamlaydi.")],
                    'nerve' => [__('Nerv va tomirlar'), __('Tishni oziqlantiradi va sezgi beradi.')],
                    'gum' => [__('Tish milki'), __("Tish bo'ynini himoya qiladi.")],
                    'jaw' => [__("Jag' suyagi"), __('Ildiz shu yerdagi chuqurchada turadi.')],
                ],
            ],
            'theory' => __("Tish toj, bo'yin va ildizdan iborat. Katta odamda 32 ta doimiy, bolada 20 ta sut tishi bo'ladi. Kariyes shakarli ovqatdan keyin bakteriyalar chiqargan kislotadan boshlanadi."),
            'formula' => null,
            'tasks' => [
                __("Kariyes nega avval og'rimaydi?"),
                __('Kesuvchi, qoziq va oziq tishlar vazifasini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function leafStructure(): array
    {
        return [
            'controls' => [
                self::toggle('open', __("Og'izcha ochiq"), true),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __('Barg kesimi'),
                'notes' => ['leaf' => __("Kulrang nuqtalar — CO₂ kiradi, qizillari — kislorod, havoranglari — suv bug'i chiqadi.")],
                'parts' => [
                    'cuticle' => [__('Kutikula'), __("Mumsimon parda suv bug'lanishini kamaytiradi.")],
                    'upper' => [__('Yuqori epidermis'), __("Shaffof himoya qatlami: yorug'likni o'tkazadi.")],
                    'palisade' => [__("Ustunsimon to'qima"), __("Xloroplastlar eng ko'p: fotosintezning asosiy qismi shu yerda ketadi.")],
                    'spongy' => [__("Bulutsimon to'qima"), __("Hujayralar orasidagi bo'shliqlarda gazlar erkin harakatlanadi.")],
                    'vein' => [__('Barg tomiri'), __("Ko'k naylar (ksilema) suv olib keladi, to'q sariq naylar (floema) shakarni olib ketadi.")],
                    'lower' => [__('Pastki epidermis'), __("Og'izchalar asosan shu tomonda.")],
                    'stoma' => [__("Og'izcha"), __('Ikki tutashtiruvchi hujayra teshikni ochadi va yopadi.')],
                    'co2' => [__('Karbonat angidrid'), __('Fotosintez uchun havodan olinadi.')],
                    'oxygen' => [__('Kislorod'), __('Fotosintez mahsuloti.')],
                    'steam' => [__("Suv bug'i"), __('Transpiratsiya bargni sovitadi va suvni ildizdan yuqoriga tortadi.')],
                ],
            ],
            'theory' => __("Barg tuzilishi vazifasiga mos: tepasi yorug'lik tutadi, pastida gaz almashinuvi boradi. Issiq va quruq paytda og'izchalar yopiladi: suv tejaladi, lekin fotosintez ham sekinlashadi."),
            'formula' => '6CO₂ + 6H₂O → C₆H₁₂O₆ + 6O₂',
            'tasks' => [
                __("Og'izchani yoping: qaysi jarayonlar to'xtaydi?"),
                __("Suvda suzuvchi nilufarda og'izchalar bargning qaysi tomonida bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function meiosis(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Meyoz bosqichi'), 1, 7, 1, 1),
                self::button('next', __('Meyozning keyingi bosqichi')),
                self::toggle('cross', __('Krossingover'), true),
                self::toggle('mix', __('Ikkinchi juftni almashtirish'), false),
            ],
            'readouts' => ['phase' => __('Faza'), 'set' => __("Xromosomalar to'plami"), 'cells' => __('Hujayralar soni')],
            'labels' => [
                'stages' => [
                    [__('Interfaza'), '2n 4c', __("DNK ikki hissa ortgan: har bir xromosoma ikki xromatidali. Qizil — onadan, ko'k — otadan.")],
                    [__('Profaza I'), '2n 4c', __('Gomologik xromosomalar juftlashadi va qismlar almashadi — krossingover.')],
                    [__('Metafaza I'), '2n 4c', __("Juftlar ekvatorda tasodifiy joylashadi: ikkinchi juftni almashtirib ko'ring.")],
                    [__('Anafaza I'), '2n 4c', __('Butun xromosomalar qutblarga ajraladi: xromatidalar hali birga.')],
                    [__('Telofaza I'), 'n 2c', __('Ikkita hujayra: xromosomalar soni ikki marta kamaydi.')],
                    [__('Anafaza II'), '2n 2c', __("Endi xromatidalar ajraladi — mitozga o'xshaydi.")],
                    [__('Telofaza II'), 'n c', __("To'rtta gaploid hujayra: hammasi genetik jihatdan har xil.")],
                ],
            ],
            'theory' => __("Meyoz jinsiy hujayralar hosil bo'lishida xromosomalar sonini 46 tadan 23 taga kamaytiradi; urug'lanishda juft to'plam tiklanadi. Krossingover va mustaqil taqsimlanish tufayli aka-ukalar bir-biridan farq qiladi."),
            'formula' => '2n → n + n + n + n',
            'tasks' => [
                __('Mitoz va meyoz natijasini solishtiring.'),
                __("Krossingoverni o'chirsangiz, necha xil hujayra hosil bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function chromosome(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Taxlanish darajasi'), ['helix' => __("Qo'sh spiral"), 'nucleosome' => __('Nukleosomalar'), 'fibre' => __('Xromatin ipi'), 'chromosome' => __('Xromosoma')], 'helix'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => ['width' => __("Yo'g'onligi"), 'pack' => __('Qisqarishi')],
            'labels' => [
                'facts' => [
                    'helix' => ['width' => __('2 nm'), 'pack' => '×1'],
                    'nucleosome' => ['width' => __('11 nm'), 'pack' => '×6'],
                    'fibre' => ['width' => __('30 nm'), 'pack' => '×40'],
                    'chromosome' => ['width' => __('1400 nm'), 'pack' => '×10 000'],
                ],
                'notes' => [
                    'helix' => __("Ikki zanjir azotli asoslar juftlari bilan bog'langan: A–T, G–S."),
                    'nucleosome' => __("DNK giston oqsillari g'altagiga o'raladi — “ipdagi munchoqlar”."),
                    'fibre' => __("Munchoqli ip yana spiralga o'raladi."),
                    'chromosome' => __("Bo'linish oldidan eng zich holat: xromosoma yorug'lik mikroskopida ko'rinadi."),
                ],
                'parts' => [
                    'backbone' => [__('Shakar-fosfat zanjiri'), __('Spiralning tashqi mustahkam qismi.')],
                    'bases' => [__('Azotli asoslar'), __('Ularning ketma-ketligi irsiy axborotni yozadi.')],
                    'histone' => [__('Giston oqsillari'), __("Sakkizta oqsil g'altak hosil qiladi.")],
                    'thread' => [__('DNK ipi'), __("Har bir g'altakka taxminan 1,65 marta o'raladi.")],
                    'fibre' => [__('Xromatin'), __('DNK va oqsillar birikmasi.')],
                    'chromatid' => [__('Xromatida'), __('Ikki xromatida bir xil DNK nusxalaridan iborat.')],
                    'centromere' => [__('Sentromera'), __("Xromatidalar tutashgan joy: bo'linish iplari shu yerga birikadi.")],
                    'telomere' => [__('Telomeralar'), __("Uchlarini himoya qiladi, yosh o'tgan sari qisqaradi.")],
                ],
            ],
            'theory' => __("Odamning har bir hujayrasida taxminan 2 m DNK bor, yadro esa atigi 6 mikrometr. Oqsillar DNKni ixcham taxlaydi. Oddiy paytda DNK yoyilgan bo'ladi, aks holda genlarni o'qib bo'lmaydi."),
            'formula' => null,
            'tasks' => [
                __("Nega xromosomalar faqat bo'linish paytida ko'rinadi?"),
                __('Odam hujayralaridagi DNKlarni ulasak, Quyoshgacha yetadimi? Hisoblang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function lifeEras(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    [__('4,5 mlrd'), __("Yer paydo bo'ldi"), __("Issiq sayyora, atmosferada kislorod yo'q.")],
                    [__('3,5 mlrd'), __('Arxey: prokariotlar'), __('Birinchi bakteriyalar; fotosintez boshlandi.')],
                    [__('1,8 mlrd'), __('Proterozoy: eukariotlar'), __("Yadroli hujayra, so'ng ko'p hujayralilar.")],
                    [__('539 mln'), __('Paleozoy: kembriy portlashi'), __("Trilobitlar, baliqlar, keyin quruqlikka chiqish va paporotnik o'rmonlari.")],
                    [__('252 mln'), __('Mezozoy: dinozavrlar'), __("Trias, yura, bo'r; birinchi sutemizuvchi, qush va gulli o'simliklar.")],
                    [__('66 mln'), __('Kaynozoy: sutemizuvchilar'), __("Asteroid zarbasidan so'ng dinozavrlar qirildi.")],
                    [__('0,3 mln'), __('Homo sapiens'), __("Zamonaviy odam Afrikada paydo bo'ldi.")],
                ],
            ],
            'theory' => __("Agar butun tarix 24 soat bo'lsa, odam oxirgi 6 soniyada paydo bo'ladi. Eralar chegarasi ko'pincha ommaviy qirilish bilan belgilanadi."),
            'formula' => null,
            'tasks' => [
                __("Kislorod to'planishi hayotni qanday o'zgartirdi?"),
                __('Arxeopteriks nimani isbotlaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function humanEvolution(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 6, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    [__('4 mln'), __('Avstralopitek'), __('Ikki oyoqda yurgan, miyasi 450 cm³.')],
                    [__('2,5 mln'), __('Homo habilis'), __('Birinchi tosh qurollar, miyasi 650 cm³.')],
                    [__('1,9 mln'), __('Homo erectus'), __('Olovdan foydalangan, Osiyoga tarqalgan, miyasi 1000 cm³.')],
                    [__('400 ming'), __('Neandertal'), __("Sovuqqa moslashgan; Teshiktosh g'oridan (Surxondaryo) bola qoldig'i topilgan.")],
                    [__('300 ming'), __('Homo sapiens'), __("Miyasi 1400 cm³ atrofida, nutq va san'at.")],
                    [__('10 ming'), __('Dehqonchilik'), __("Neolit inqilobi: ijtimoiy omillar yetakchi bo'ldi.")],
                ],
            ],
            'theory' => __('Odam maymundan emas, umumiy ajdoddan kelib chiqqan. Biologik omillar (mutatsiya, tanlanish) bilan birga ijtimoiy omillar (mehnat, nutq, jamoa) harakatlantirgan. Bosqichlar ketma-ket zanjir emas, shoxlangan daraxtdir.'),
            'formula' => null,
            'tasks' => [
                __('Ikki oyoqda yurishning foydasi va zarari nimada?'),
                __('Teshiktosh topilmasi nega muhim?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function evolutionIdeas(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1665', __('Hujayra'), __("Robert Huk po'kak kesmasida katakchalarni ko'rdi.")],
                    ['1735', __('Tasnif'), __('Karl Linney “Tabiat tizimi”ni chiqardi.')],
                    ['1809', __('Lamark'), __("Birinchi yaxlit evolutsion nazariya; orttirilgan belgilar irsiylanishi noto'g'ri chiqdi.")],
                    ['1859', __('Darvin'), __('“Turlarning kelib chiqishi”: tabiiy tanlanish.')],
                    ['1865', __('Mendel'), __("No'xatda irsiyat qonunlari.")],
                    ['1928', __('Penitsillin'), __("Aleksandr Fleming mog'or bakteriyani o'ldirishini payqadi.")],
                    ['1953', __("DNK qo'sh spirali"), __('Uotson va Krik, Rozalind Franklin suratlari asosida.')],
                    ['2003', __('Odam genomi'), __('Loyiha yakunlandi: 3 mlrd ga yaqin juft asos.')],
                ],
            ],
            'theory' => __("Sintetik nazariya Darvin tanlanishini Mendel genetikasi bilan birlashtirdi: evolutsiya — populatsiyada gen chastotasining o'zgarishi."),
            'formula' => null,
            'tasks' => [
                __("Lamark va Darvin jirafa bo'ynini qanday tushuntiradi?"),
                __('Evolutsiyaning uch xil dalilini keltiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function endocrineGlands(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), ['body' => __('Odam tanasi')], 'body'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => ['body' => __("Bezlar gormonni to'g'ridan to'g'ri qonga chiqaradi. Har bezni bosib, vazifasini o'qing.")],
                'parts' => [
                    'gipofiz' => [__('Gipofiz'), __("Miya ostida, no'xatdek. O'sish gormoni; boshqa bezlarni boshqaradi.")],
                    'epifiz' => [__('Epifiz'), __("Melatonin: uyqu va uyg'onish maromi.")],
                    'qalqon' => [__('Qalqonsimon bez'), __("Tiroksin: moddalar almashinuvi. Yod yetishmasa, buqoq bo'ladi.")],
                    'ayri' => [__('Ayrisimon bez'), __('Bolalikda T-limfotsitlar yetiladi.')],
                    'buyrak' => [__('Buyrakusti bezi'), __('Adrenalin: xavf paytida yurak tezlashadi.')],
                    'oshqozon' => [__('Oshqozonosti bezi'), __('Insulin va glukagon: qonda qand miqdori.')],
                    'jinsiy' => [__('Jinsiy bezlar'), __("Balog'at davri belgilari va ko'payish.")],
                ],
            ],
            'theory' => __("Gumoral boshqarilish — qon orqali, sekin, lekin uzoq; nerv orqali boshqarish — tez va qisqa. Gipotalamus ikkalasini bog'laydi."),
            'formula' => null,
            'tasks' => [
                __('Yodlangan tuz nima uchun kerak?'),
                __('Imtihon oldidan yurak nega tez uradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function boneStructure(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), ['bone' => __('Naysimon suyak'), 'joint' => __("Tizza bo'g'imi (soddalashtirilgan)")], 'bone'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'bone' => __("Naysimon tuzilish yengil va mustahkam. Uzunasiga tog'ay hisobiga, eniga suyak pardasi hisobiga o'sadi."),
                    'joint' => __("Tog'ay va bo'g'im suyuqligi ishqalanishni kamaytiradi, paylar suyaklarni ushlab turadi."),
                ],
                'parts' => [
                    'parda' => [__('Suyak pardasi'), __('Qon tomir va nervlar bor, singanda suyakni bitiradi.')],
                    'zich' => [__('Zich modda'), __('Mustahkam devor: kalsiy va fosfor tuzlari.')],
                    'govak' => [__("G'ovak modda"), __("Kuch yo'nalishi bo'ylab joylashgan to'siqchalar, qizil ilik.")],
                    'ilik' => [__('Sariq ilik'), __("Yog' to'qimasi — energiya zaxirasi.")],
                    'togay' => [__("Tog'ay"), __('Silliq, qayishqoq.')],
                    'son' => [__('Son suyagi'), __('Tanadagi eng uzun suyak.')],
                    'boldir' => [__('Katta boldir suyagi'), __("Tana og'irligini oyoq panjasiga uzatadi.")],
                    'pay' => [__('Paylar'), __("Suyaklarni bir-biriga bog'laydi.")],
                ],
            ],
            'theory' => __("Suyakda organik modda qayishqoqlik, mineral modda qattiqlik beradi. Bolalar suyagi qayishqoqroq, qariganda mo'rtlashadi. Odamda 200 dan ortiq suyak bor."),
            'formula' => null,
            'tasks' => [
                __("Suyakni kislotada ushlasak, nima bo'ladi?"),
                __('Singanda birinchi yordam bosqichlarini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantMetamorphosis(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), ['carrot' => __('Sabzi: ildizmeva'), 'potato' => __('Kartoshka: tugunak'), 'onion' => __('Piyoz: piyozbosh'), 'cactus' => __('Kaktus: suv saqlovchi poya')], 'carrot'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'carrot' => __("Asosiy ildizda shakar va karotin to'planadi. Bargi ildiz ustidagi qisqa poyadan chiqadi."),
                    'potato' => __("Yer osti novdasi: “ko'zlari” — kurtak, undan yangi novda o'sadi. Yorug'da yashillashadi."),
                    'onion' => __("Yassi poya (donacha) va suv to'plangan qalin barglar."),
                    'cactus' => __("Barglar tikanga aylangan: bug'lanish kamayadi, poya fotosintez qiladi."),
                ],
                'parts' => [
                    'ildiz' => [__('Ildiz'), __('Suv va mineral tuzlarni shimadi.')],
                    'kurtak' => [__("Kurtak (ko'zcha)"), __('Yangi novda boshlanadigan joy.')],
                    'barg' => [__('Barg'), __("Fotosintez va bug'lanish organi.")],
                    'donacha' => [__('Donacha (poya)'), __('Barglar shu qisqa poyaga birikkan.')],
                    'tikan' => [__('Tikan (barg)'), __('Himoya qiladi va suvni tejaydi.')],
                    'poya' => [__('Poya'), __('Suv va oziq zaxirasi.')],
                ],
            ],
            'theory' => __("Metamorfoz — organning yangi vazifaga moslashib o'zgarishi. Organ kelib chiqishini kurtak va barg izidan aniqlaymiz: kurtak bo'lsa — bu novda."),
            'formula' => null,
            'tasks' => [
                __("Lavlagi, zanjabil va no'xat gajagi qaysi organdan?"),
                __('Kartoshkani qaysi qismi bilan ekiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function fungiWorld(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), ['cap' => __("Qalpoqli zamburug'"), 'mold' => __("Mog'or: mukor"), 'yeast' => __('Achitqi')], 'cap'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'cap' => __('Biz terib oladigan qism — meva tana. Asosiy tanasi — yer ostidagi mitseliy.'),
                    'mold' => __("Nonda o'sadi. Boshchalarda minglab spora yetiladi."),
                    'yeast' => __("Bir hujayrali, kurtaklanib ko'payadi. Shakarni spirt va CO₂ ga aylantirib, xamirni ko'taradi."),
                ],
                'parts' => [
                    'qalpoq' => [__('Qalpoqcha'), __('Ostidagi plastinkalarda spora yetiladi.')],
                    'oyoq' => [__('Oyoqcha'), __("Qalpoqni ko'tarib, sporani shamolga beradi.")],
                    'mitseliy' => [__('Mitseliy'), __('Ingichka gifalar organik moddani shimadi.')],
                    'spora' => [__('Sporangiy'), __('Yorilganda sporalar sochiladi.')],
                    'kurtak' => [__('Kurtak'), __('Ajralib, yangi hujayraga aylanadi.')],
                ],
            ],
            'theory' => __("Zamburug' o'simlik ham, hayvon ham emas: xlorofilli yo'q, hujayra devori xitindan. U o'lik organikani parchalab, moddalar aylanishini ta'minlaydi. Notanish zamburug'ni yemang!"),
            'formula' => null,
            'tasks' => [
                __("Zamburug'ning o'simlik va hayvonga o'xshash belgilarini ayting."),
                __("Penitsillin qaysi zamburug'dan olingan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function invertebrates(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), [
                    'hydra' => __("Gidra: bo'shliqichlilar"),
                    'worm' => __("Yomg'ir chuvalchangi: halqalilar"),
                    'spider' => __("O'rgimchak: o'rgimchaksimonlar"),
                    'ant' => __('Chumoli: hasharotlar'),
                ], 'hydra'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'hydra' => __("Nur simmetriyali. Otuvchi hujayralari bilan o'lja tutadi, kesilgan qismi qayta tiklanadi."),
                    'worm' => __('Halqalar, yopiq qon aylanish. Tuproqni yumshatadi.'),
                    'spider' => __("8 oyoq, 2 bo'lim: boshko'krak va qorin. Mo'ylovi yo'q."),
                    'ant' => __("6 oyoq, 3 bo'lim: bosh, ko'krak, qorin; bir juft mo'ylov."),
                ],
                'parts' => [
                    'paypaslagich' => [__('Paypaslagich'), __("O'ljani tutib, og'izga olib boradi.")],
                    'belbog' => [__("Belbog'"), __("Ko'payish davrida pilla hosil qiladi.")],
                    'halqa' => [__('Halqa'), __("Tana bir xil bo'g'imlardan tuzilgan.")],
                    'bosh' => [__('Bosh qismi'), __("Ko'z, mo'ylov, og'iz.")],
                    'kokrak' => [__("Ko'krak"), __('Hamma oyoqlar shu yerga birikadi.')],
                    'qorin' => [__('Qorin'), __("Hazm va nafas a'zolari.")],
                    'boshkokrak' => [__("Boshko'krak"), __("Bosh va ko'krak qo'shilib ketgan.")],
                ],
            ],
            'theory' => __("Hayvon turlarining 95 % dan ortig'i umurtqasiz. Bo'g'imoyoqlilar eng ko'p: ularning tashqi skeleti xitindan, o'sish uchun po'st tashlaydi."),
            'formula' => null,
            'tasks' => [
                __("O'rgimchak nega hasharot emas? Ikki dalil."),
                __("Yomg'irdan keyin chuvalchang nega chiqadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function embryoStages(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Bosqich'), [
                    'zygote' => __('Zigota'),
                    'two' => __('2 blastomer'),
                    'four' => __('4 blastomer'),
                    'eight' => __('8 blastomer'),
                    'morula' => __('Morula'),
                    'blastula' => __('Blastula'),
                    'gastrula' => __('Gastrula'),
                ], 'zygote'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'zygote' => __("Tuxum hujayra va spermatozoid qo'shildi: 2n xromosoma."),
                    'two' => __("Maydalanish: hujayralar bo'linadi, lekin o'smaydi."),
                    'four' => __("Ikkinchi bo'linish birinchisiga perpendikulyar."),
                    'eight' => __("Uchinchi bo'linish ko'ndalang o'tadi."),
                    'morula' => __("Tutga o'xshash zich hujayralar to'plami."),
                    'blastula' => __("Bir qavatli ichi bo'sh shar, ichida blastotsel."),
                    'gastrula' => __("Devor ichkariga botib, ikki qavat hosil bo'ladi; keyin o'rtada mezoderma paydo bo'ladi."),
                ],
                'parts' => [
                    'ekto' => [__('Ektoderma'), __("Teri epidermisi, nerv sistemasi, sezgi a'zolari.")],
                    'ento' => [__('Entoderma'), __("Ichak, jigar, o'pka epiteliysi.")],
                    'mezo' => [__('Mezoderma'), __('Muskul, suyak, qon, buyrak.')],
                    'ogiz' => [__("Birlamchi og'iz"), __("Gastrula bo'shlig'iga kirish.")],
                ],
            ],
            'theory' => __("Rasm lansetnik misolida soddalashtirilgan. Biogenetik qonun: turli umurtqalilar embrionlari dastlab bir-biriga o'xshaydi. Alkogol, tutun va ba'zi dorilar embrionga zarar yetkazadi."),
            'formula' => null,
            'tasks' => [
                __('Maydalanishda embrion hajmi nega oshmaydi?'),
                __("Yurak va miya qaysi qavatdan hosil bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ecologicalPyramid(): array
    {
        return [
            'controls' => [
                self::range('base', __("O'simliklar energiyasi, kJ"), 1000, 20000, 1000, 10000),
                self::range('rate', __("Keyingi pog'onaga o'tishi"), 5, 20, 1, 10, '%'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['first' => __("O'simlikxo'rlarga"), 'second' => __('Yirtqichlarga'), 'third' => __('Yirik yirtqichga')],
            'labels' => [
                'title' => __("Energiya pog'onama-pog'ona kamayadi"),
                'notes' => ['main' => __("Energiyaning 90 % i nafas olish va issiqlikka sarflanadi, shuning uchun oziq zanjiri odatda 4–5 bo'g'indan oshmaydi.")],
                'parts' => [
                    'plant' => [__("O'simliklar: produtsent"), __('Quyosh energiyasini organik moddaga aylantiradi.')],
                    'grass' => [__('Chigirtka: 1-konsument'), __("O'simlik bilan oziqlanadi.")],
                    'frog' => [__('Kaltakesak: 2-konsument'), __('Hasharotlarni yeydi.')],
                    'eagle' => [__('Burgut: 3-konsument'), __("Zanjir cho'qqisi, soni eng kam.")],
                ],
            ],
            'theory' => __("Redutsentlar (bakteriya, zamburug') har pog'onadagi qoldiqni parchalab, moddani tuproqqa qaytaradi. Modda aylanadi, energiya esa bir tomonga oqadi."),
            'formula' => 'Eₙ₊₁ ≈ 0,1·Eₙ',
            'tasks' => [
                __('10 000 kJ dan burgutga qancha yetadi?'),
                __("Kaltakesaklar yo'qolsa, zanjirda nima bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function homologousLimbs(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Hayvon turi'), ['human' => __("Odam qo'li"), 'bat' => __("Ko'rshapalak qanoti"), 'whale' => __('Kit suzgichi'), 'horse' => __("Ot oyog'i")], 'human'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'human' => __('Ushlash uchun: bosh barmoq qarama-qarshi turadi.'),
                    'bat' => __('Barmoqlar juda uzaygan, ular orasida teri parda.'),
                    'whale' => __("Yelka va bilak kaltargan, barmoq bo'g'imlari ko'paygan."),
                    'horse' => __("Faqat o'rta barmoq qolgan, uchi — tuyoq."),
                ],
                'parts' => [
                    'yelka' => [__('Yelka suyagi'), __('Bitta suyak.')],
                    'bilak' => [__('Bilak va tirsak'), __('Ikki suyak.')],
                    'kaft' => [__('Kaft usti va kaft'), __('Mayda suyaklar guruhi.')],
                    'barmoq' => [__('Barmoqlar'), __("Eng ko'p o'zgargan qism.")],
                ],
            ],
            'theory' => __("Gomologik organlarning kelib chiqishi bir, vazifasi har xil: umumiy ajdod dalili. Analogik organlarda (kapalak va qush qanoti) vazifa bir, kelib chiqish boshqa. Rudiment — yo'qolib borayotgan organ."),
            'formula' => null,
            'tasks' => [
                __("To'rt modelda bir xil rangli suyaklarni solishtiring."),
                __('Odamda qanday rudimentlar bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function brainEvolution(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Sinf'), ['fish' => __('Baliq'), 'frog' => __('Baqa'), 'lizard' => __('Kaltakesak'), 'bird' => __('Qush'), 'mammal' => __('Sutemizuvchi')], 'fish'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'fish' => __("Ko'ruv bo'laklari (o'rta miya) katta, oldingi miya kichik."),
                    'frog' => __("Oldingi miya ikki yarimsharga bo'lingan, miyacha juda kichik."),
                    'lizard' => __("Po'stloq kurtaklari paydo bo'ladi."),
                    'bird' => __('Miyacha katta: uchishda muvozanat va harakat.'),
                    'mammal' => __("Yarimsharlar po'stlog'i burmali, boshqa bo'limlarni yopib turadi."),
                ],
                'parts' => [
                    'oldingi' => [__('Oldingi miya'), __('Hid, xotira, sutemizuvchida — tafakkur.')],
                    'orta' => [__("O'rta miya"), __("Ko'rish va eshitish reflekslari.")],
                    'miyacha' => [__('Miyacha'), __("Muvozanat va harakat uyg'unligi.")],
                    'uzunchoq' => [__('Uzunchoq miya'), __('Nafas va yurak markazi.')],
                ],
            ],
            'theory' => __("Umurtqalilar miyasi besh bo'limdan iborat (oraliq miya modelda ko'rsatilmagan). Evolutsiyada oldingi miya kattalashib, boshqaruv o'rta miyadan po'stloqqa o'tgan."),
            'formula' => null,
            'tasks' => [
                __("Uchadigan va suzadigan hayvonda qaysi bo'lim katta?"),
                __('Burmalar nima uchun kerak?'),
            ],
        ];
    }
}
