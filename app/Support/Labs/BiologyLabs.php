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
}
