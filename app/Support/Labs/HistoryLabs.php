<?php

namespace App\Support\Labs;

/**
 * Tarix fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait HistoryLabs
{
    /**
     * @return Lab
     */
    private static function ulughBegObservatory(): array
    {
        return [
            'controls' => [
                self::range('day', __('Yil kuni'), 1, 365, 1, 80),
                self::toggle('cut', __("Kesib ko'rsatish"), true),
            ],
            'readouts' => [
                'date' => __('Sana'),
                'altitude' => __('Quyoshning tushdagi balandligi'),
                'arc' => __("Yorug' dog'ning yoy ostidan masofasi"),
                'degree' => __('Yoyda 1 gradus uzunligi'),
            ],
            'labels' => [
                'months' => [
                    __('yanvar'),
                    __('fevral'),
                    __('mart'),
                    __('aprel'),
                    __('may'),
                    __('iyun'),
                    __('iyul'),
                    __('avgust'),
                    __('sentabr'),
                    __('oktabr'),
                    __('noyabr'),
                    __('dekabr'),
                ],
            ],
            'theory' => __("Mirzo Ulug'bek rasadxonasi XV asrning 20-yillarida Samarqandda qurilgan. Asosiy asbob — meridian bo'ylab joylashgan, radiusi 40 metrga yaqin ulkan yoy; uning pastki qismi yer ostida bo'lgani uchun bugungacha saqlangan. Quyosh nuri tepadagi tuynukdan o'tib, yoyga tushgan, dog' o'rniga qarab Quyosh balandligi aniqlangan. Asbob qancha katta bo'lsa, gradus shuncha uzun, o'lchash shuncha aniq. Bu yerda 1018 yulduz o'rni yozilgan “Ziji jadidi Ko'ragoniy” tuzilgan. Bino ko'rinishi olimlar taxminiga ko'ra tiklangan."),
            'formula' => __('Tush balandligi: h = 90° − φ + δ'),
            'tasks' => [
                __("22-iyunga yaqin kunni tanlang: Quyosh eng baland chiqqanda dog' yoyning qayerida bo'ladi?"),
                __("Qishki va yozgi balandliklar farqini toping va ikkiga bo'ling: Yer o'qining og'maligi chiqadi."),
                __("Kesimni o'chirib, bino ichida qancha qism ko'rinmay qolganini solishtiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function registan(): array
    {
        return [
            'controls' => [
                self::choice('building', __('Bino'), [
                    'all' => __('Butun maydon'),
                    'ulugbek' => __("Ulug'bek madrasasi"),
                    'sherdor' => __('Sherdor madrasasi'),
                    'tillakori' => __('Tillakori madrasasi'),
                ], 'all'),
                self::range('hour', __('Kun vaqti'), 7, 18, 0.5, 10.5),
            ],
            'readouts' => ['years' => __('Qurilgan yillari'), 'founder' => __('Kim qurdirgan'), 'hour' => __('Soat')],
            'labels' => [
                'buildings' => [
                    'all' => [
                        '1417–1660',
                        __("Ulug'bek va Yalangto'sh Bahodir"),
                        __("Maydonning uch tomonini madrasalar o'raydi, janub tomoni ochiq. “Registon” so'zi qumloq joy degani."),
                    ],
                    'ulugbek' => [
                        '1417–1420',
                        __("Mirzo Ulug'bek"),
                        __("Maydondagi eng qadimgi madrasa. Unda diniy ilmlar bilan birga matematika va astronomiya ham o'qitilgan."),
                    ],
                    'sherdor' => [
                        '1619–1636',
                        __("Yalangto'sh Bahodir"),
                        __("Peshtog'idagi sherga o'xshash hayvon va quyosh tasviri tufayli “Sherdor” deb nomlangan."),
                    ],
                    'tillakori' => [
                        '1646–1660',
                        __("Yalangto'sh Bahodir"),
                        __("Masjid ichi zarhal bezaklar bilan qoplangan: “tillakori” — tilla bilan ishlangan degani. U ham madrasa, ham jome masjidi bo'lgan."),
                    ],
                ],
            ],
            'theory' => __("Registon ikki davr me'morchiligini birlashtiradi: Ulug'bek madrasasi — Temuriylar davri (XV asr), Sherdor va Tillakori — Ashtarxoniylar davri (XVII asr) yodgorligi. Binolar umumiy uslubda: baland peshtoq, ravoqli hujralar, feruza gumbazlar va koshin naqshlar. 2001-yilda Samarqand shahri UNESCOning Butunjahon merosi ro'yxatiga kiritilgan. Model soddalashtirilgan."),
            'formula' => null,
            'tasks' => [
                __('Qaysi madrasa boshqalaridan ikki asr oldin qurilgan?'),
                __("Binolarni bosib, Yalangto'sh Bahodir qurdirganlarini toping."),
                __("Kun vaqtini o'zgartiring: ertalab qaysi madrasa peshtog'i yorug'roq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function minarets(): array
    {
        return [
            'controls' => [
                self::choice('tower', __('Minora'), [
                    'jarqorgon' => __("Jarqo'rg'on"),
                    'kalon' => __('Minorai Kalon'),
                    'vobkent' => __('Vobkent'),
                    'kalta' => __('Kalta Minor'),
                    'islomxoja' => __("Islomxo'ja"),
                ], 'kalon'),
                self::toggle('house', __('9 qavatli uy bilan solishtirish'), false),
                self::button('overview', __("Hammasini ko'rish")),
            ],
            'readouts' => [
                'height' => __('Balandligi'),
                'year' => __('Qurilgan vaqti'),
                'city' => __('Joyi'),
                'floors' => __('Uy qavatlari hisobida'),
            ],
            'labels' => [
                'towers' => [
                    'jarqorgon' => [
                        '21,6',
                        '1108–1109',
                        __('Surxondaryo'),
                        __("Sirti yarim ustunlar bilan o'ralgan, uni Muhammad ibn Ali as-Saraxsiy qurgan. Yuqori qismi saqlanmagan."),
                    ],
                    'kalon' => [
                        '45,6',
                        '1127',
                        __('Buxoro'),
                        __("Qoraxoniy Arslonxon davrida qurilgan. G'isht naqshlari takrorlanmas belbog'lar hosil qiladi."),
                    ],
                    'vobkent' => ['39', '1196–1198', __('Buxoro viloyati'), __("Minorai Kalonga o'xshash, lekin ancha ingichka va nafis.")],
                    'kalta' => [
                        '29',
                        '1852–1855',
                        __('Xiva'),
                        __("Muhammad Aminxon uni juda baland qilmoqchi edi, lekin xon halok bo'lgach qurilish to'xtagan. Sirti to'liq koshinlangan."),
                    ],
                    'islomxoja' => [
                        '56,6',
                        '1908–1910',
                        __('Xiva'),
                        __("O'zbekistondagi eng baland tarixiy minoralardan biri. Bosh vazir Islomxo'ja qurdirgan."),
                    ],
                ],
            ],
            'theory' => __("Minora azon aytish uchun qurilgan, ayni paytda karvonlar uchun yo'l ko'rsatkich, qo'riqchilar uchun kuzatuv joyi bo'lgan. Baland va ingichka bino barqaror turishi uchun tanasi yuqoriga torayib boradi, poydevori chuqur qilinadi. XII asr minoralari g'isht naqshi bilan, XIX–XX asr Xiva minoralari rangli koshin bilan bezatilgan. Balandliklar manbalarda biroz farq qilishi mumkin."),
            'formula' => null,
            'tasks' => [
                __("Minoralarni qurilgan vaqti bo'yicha tartiblang."),
                __('9 qavatli uyni yoqing: qaysi minoralar undan baland?'),
                __('Kalta Minorning eni qolganlardan nega katta?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function silkRoad(): array
    {
        return [
            'controls' => [
                self::choice('track', __('Tarmoq'), ['south' => __('Janubiy tarmoq'), 'north' => __('Shimoliy tarmoq')], 'south'),
                self::range('stage', __('Manzil'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'xian' => __("Sian (Chan'an)"),
                    'dunhuang' => __('Dunxuan'),
                    'kashgar' => __('Qashqar'),
                    'samarqand' => __('Samarqand'),
                    'buxoro' => __('Buxoro'),
                    'marv' => __('Marv'),
                    'bagdod' => __("Bag'dod"),
                    'antakya' => __('Antioxiya'),
                    'konstantinopol' => __('Konstantinopol'),
                    'turfon' => __('Turfon'),
                    'taroz' => __('Taroz'),
                    'otror' => __("O'tror"),
                    'urganch' => __('Urganch'),
                    'saroy' => __('Saroy'),
                ],
                'stages' => [
                    'south' => [
                        [
                            __('Boshlanish'),
                            __("Karvonlar ipak, chinni va choy ortib yo'lga chiqqan. Yo'lga 1877-yilda nemis olimi Rixtgofen “Ipak yo'li” deb nom bergan."),
                        ],
                        [
                            __("Cho'l darvozasi"),
                            __("Shu yerda yo'l ikkiga ajralib, Taklamakon cho'lini shimol va janubdan aylanib o'tgan."),
                        ],
                        [
                            __("Tog' oldi bozori"),
                            __('Tarmoqlar qayta birlashadigan savdo shahri. Bu yerda ot va tuyalar almashtirilgan.'),
                        ],
                        [
                            __("Yo'l markazi"),
                            __("So'g'd savdogarlari Ipak yo'lining asosiy vositachilari bo'lgan. Samarqand qog'ozi butun Sharqqa tarqalgan."),
                        ],
                        [__('Savdo shahri'), __('Karvonsaroy, tim va toqilari bilan mashhur savdo markazi.')],
                        [__('Voha'), __("Qoraqumdagi voha, Eron va Turon yo'llari chorrahasi.")],
                        [__('Xalifalik poytaxti'), __("VIII asrda asos solingan, Ipak yo'lining eng katta bozorlaridan biri.")],
                        [__("Dengiz bo'yi"), __("Mollar shu yerdan kemalarda Rim va Yevropaga jo'natilgan.")],
                    ],
                    'north' => [
                        [__('Boshlanish'), __("Shimoliy tarmoq Tyanshan etaklari va dashtlar orqali o'tgan.")],
                        [__("Cho'l darvozasi"), __("Yaqinidagi Mogao g'orlarida minglab qo'lyozmalar topilgan.")],
                        [__('Botiqdagi voha'), __("Yer osti kanallari — korizlar bilan sug'oriladigan voha.")],
                        [
                            __('Kumush shahri'),
                            __("751-yilda shu yaqinda Talas jangi bo'lgan. Keyin qog'oz ishlab chiqarish g'arbga tarqaldi."),
                        ],
                        [__("Sirdaryo bo'yi"), __("Forobiy tug'ilgan o'lka. Dasht va dehqonchilik vohalari chegarasi.")],
                        [__('Xorazm'), __("Volga bo'yiga boradigan karvonlarning yirik manzili (hozirgi Ko'hna Urganch).")],
                        [__("Volga bo'yi"), __("XIII–XIV asrlarda Oltin O'rda poytaxti, gavjum savdo shahri.")],
                        [__('Yevropa ostonasi'), __("Osiyo mollari shu shahar orqali Yevropaga o'tgan (hozirgi Istanbul).")],
                    ],
                ],
            ],
            'theory' => __("Buyuk Ipak yo'li miloddan avvalgi II asrdan XV–XVI asrlargacha Sharq bilan G'arbni bog'lagan karvon yo'llari tarmog'i. Undan faqat mollar emas, bilim, din, san'at va ixtirolar ham o'tgan. Karvon kuniga taxminan 25–40 km yurgan, butun yo'lni bitta savdogar emas, bir necha vositachi bosib o'tgan. Dengiz yo'llari ochilgach, uning ahamiyati pasaygan. Xaritada yo'l soddalashtirilgan."),
            'formula' => null,
            'tasks' => [
                __("Yo'l uzunligini 30 km ga bo'ling: karvon necha kunda yetib borardi?"),
                __('Ikki tarmoqda ham bor shaharlarni toping.'),
                __("Nega yo'l Taklamakon cho'lini aylanib o'tgan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function timurState(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'samarqand' => __('Samarqand'),
                    'isfahon' => __('Isfahon'),
                    'urganch' => __('Urganch'),
                    'qunduzcha' => __('Qunduzcha'),
                    'terek' => __('Terek'),
                    'dehli' => __('Dehli'),
                    'damashq' => __('Damashq'),
                    'anqara' => __('Anqara'),
                    'otror' => __("O'tror"),
                ],
                'stages' => [
                    'main' => [
                        ['1370', __("Amir Temur hokimiyatni qo'lga olib, Samarqandni poytaxt qildi.")],
                        ['1387', __("Uch va besh yillik yurishlar davomida Eronning yirik shaharlari bo'ysundirildi.")],
                        ['1388', __("Xorazmga so'nggi yurish: viloyat to'liq davlat tarkibiga kirdi.")],
                        ['1391', __("Volga bo'yidagi Qunduzcha jangida Oltin O'rda xoni To'xtamish yengildi.")],
                        ['1395', __("Terek bo'yidagi jangda To'xtamish uzil-kesil mag'lub bo'ldi, Oltin O'rda zaiflashdi.")],
                        ['1398', __('Hindiston yurishi: Dehli egallandi.')],
                        ['1401', __('Yetti yillik yurishda Shom (Suriya) shaharlari egallandi.')],
                        ['1402', __("Anqara jangida Usmonli sultoni Boyazid I mag'lub etildi. Bu Yevropada katta aks-sado berdi.")],
                        [
                            '1405',
                            __("Xitoyga yurish boshida, fevral oyida Amir Temur O'trorda vafot etdi. U Samarqandda, Go'ri Amirda dafn etilgan."),
                        ],
                    ],
                ],
            ],
            'theory' => __("Amir Temur (1336–1405) mo'g'ul hukmronligidan keyin parchalangan Movarounnahrni birlashtirib, markazlashgan davlat tuzdi. Davlat devonlar orqali boshqarilgan, qo'shin o'nlik, yuzlik, minglik va tumanlarga bo'lingan. Samarqand va Shahrisabzda ulkan inshootlar qurilgan, savdo yo'llari tiklangan. Xaritada voqealar joyi ko'rsatilgan, chiziq — haqiqiy yurish yo'li emas, voqealar ketma-ketligi."),
            'formula' => null,
            'tasks' => [
                __("To'xtamishga qarshi ikki jangni xaritadan toping."),
                __("Anqara jangi qaysi davlat bilan bo'lgan?"),
                __("Voqealarni yili bo'yicha yoddan sanab chiqing, keyin xaritada tekshiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function mongolInvasion(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'otror' => __("O'tror"),
                    'buxoro' => __('Buxoro'),
                    'samarqand' => __('Samarqand'),
                    'xojand' => __("Xo'jand"),
                    'urganch' => __('Urganch (Gurganj)'),
                    'parvon' => __('Parvon'),
                    'sind' => __('Sind daryosi'),
                ],
                'stages' => [
                    'main' => [
                        [
                            '1219–1220',
                            __("1218-yilda bu yerda Chingizxon karvoni o'ldirilgan edi. Shahar besh oycha qamalga bardosh berdi."),
                        ],
                        [__('1220-yil fevral'), __("Chingizxon qo'shini shaharni egalladi, u yong'inda vayron bo'ldi.")],
                        [__('1220-yil mart'), __("Xorazmshohlar davlatining yangi poytaxti bir necha kunda taslim bo'ldi.")],
                        [
                            __('1220-yil'),
                            __("Temur Malik oz sonli jangchilari bilan daryodagi orol-qal'ada qahramonona himoyalandi."),
                        ],
                        [
                            __('1221-yil bahori'),
                            __("Uzoq qamaldan so'ng shahar vayron qilindi. Himoyachilar orasida Najmiddin Kubro halok bo'ldi."),
                        ],
                        [__('1221-yil'), __("Jaloliddin Manguberdi mo'g'ul qo'shinini ochiq jangda yengdi.")],
                        [
                            __('1221-yil noyabr'),
                            __("Sind daryosi bo'yidagi jangdan so'ng Jaloliddin ot bilan daryodan suzib o'tdi. U kurashni 1231-yilgacha davom ettirdi."),
                        ],
                    ],
                ],
            ],
            'theory' => __("XIII asr boshida Xorazmshohlar davlati katta, lekin ichki kelishmovchiliklar tufayli zaif edi: Alouddin Muhammad qo'shinni bir joyga to'plamay, shaharlarga bo'lib yubordi. Chingizxon buni hisobga olib, shaharlarni birma-bir egalladi. Jaloliddin Manguberdi, Temur Malik va Najmiddin Kubro vatan himoyachilari sifatida xotirada qolgan. Istilo natijasida sug'orish inshootlari va shaharlar vayron bo'ldi."),
            'formula' => null,
            'tasks' => [
                __("Qo'shinni shaharlarga bo'lib qo'yish nega xato bo'ldi?"),
                __("Qaysi jangda Jaloliddin g'alaba qozongan?"),
                __("O'tror voqeasi istiloga qanday bahona bo'ldi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function turkestanConquest(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'oqmasjid' => __('Oqmasjid'),
                    'chimkent' => __('Chimkent'),
                    'toshkent' => __('Toshkent'),
                    'jizzax' => __('Jizzax'),
                    'samarqand' => __('Samarqand'),
                    'xiva' => __('Xiva'),
                    'qoqon' => __("Qo'qon"),
                    'goktepa' => __("Go'ktepa"),
                    'marv' => __('Marv'),
                ],
                'stages' => [
                    'main' => [
                        ['1853', __("General Perovskiy qo'shini Qo'qon xonligining Sirdaryo bo'yidagi qal'asini egalladi.")],
                        ['1864', __("Chernyayev qo'shini shaharni egallab, Toshkentga yo'l ochdi.")],
                        [
                            __('1865-yil iyun'),
                            __('Shahar egallandi. 1867-yilda u Turkiston general-gubernatorligi markaziga aylantirildi.'),
                        ],
                        [__('1866-yil oktabr'), __("Buxoro amirligi qal'asi qattiq jangdan keyin egallandi.")],
                        [
                            '1868',
                            __("Samarqand egallandi. Shu yili Buxoro amirligi bilan shartnoma tuzilib, u Rossiyaga qaram bo'ldi."),
                        ],
                        ['1873', __("Xiva xonligi Gandimiyon shartnomasiga ko'ra Rossiya protektoratiga aylandi.")],
                        ['1876', __("Xalq qo'zg'oloni bostirilgach, Qo'qon xonligi tugatilib, o'rnida Farg'ona viloyati tuzildi.")],
                        ['1881', __("Turkmanlarning Ko'ktepa (Go'ktepa) qal'asi egallandi.")],
                        ['1884', __('Marv Rossiya tarkibiga kiritildi. Istilo asosan yakunlandi.')],
                    ],
                ],
            ],
            'theory' => __("XIX asr o'rtasida Buxoro amirligi, Xiva va Qo'qon xonliklari o'zaro urushlar tufayli kuchsizlangan edi. Rossiya imperiyasi esa paxta xomashyosi, yangi bozor va Angliya bilan raqobatda ustunlikka intilardi. Natijada Qo'qon xonligi tugatildi, Buxoro va Xiva qaram bo'lib qoldi, qolgan yerlar Turkiston general-gubernatorligi orqali boshqarildi. Chiziq voqealar tartibini ko'rsatadi, aniq yurish yo'lini emas."),
            'formula' => null,
            'tasks' => [
                __('Uch davlatdan qaysi biri butunlay tugatildi?'),
                __('Toshkent nega general-gubernatorlik markazi qilib tanlangan?'),
                __("Voqealarni yili bo'yicha tartiblab, xaritada tekshiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function secondWorldWar(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'varshava' => __('Varshava'),
                    'parij' => __('Parij'),
                    'london' => __('London'),
                    'brest' => __('Brest'),
                    'moskva' => __('Moskva'),
                    'stalingrad' => __('Stalingrad'),
                    'kursk' => __('Kursk'),
                    'normandiya' => __('Normandiya'),
                    'berlin' => __('Berlin'),
                ],
                'stages' => [
                    'main' => [
                        [__('1939-yil 1-sentabr'), __('Germaniya Polshaga hujum qildi — urush boshlandi.')],
                        [__('1940-yil iyun'), __("Nemis qo'shinlari Parijga kirdi, Fransiya taslim bo'ldi.")],
                        [__('1940-yil yozi va kuzi'), __('Britaniya osmonidagi janglar: Germaniya orolga desant tushira olmadi.')],
                        [__('1941-yil 22-iyun'), __("Germaniya SSSRga hujum qildi. Brest qal'asi birinchi zarbani qabul qildi.")],
                        [
                            __('1941-yil dekabr'),
                            __('Moskva ostonasidagi qarshi hujum “yashin tezligidagi urush” rejasini puchga chiqardi.'),
                        ],
                        [__('1943-yil 2-fevral'), __('Stalingrad jangi tugadi — urushda tub burilish boshlandi.')],
                        [__('1943-yil iyul–avgust'), __('Kursk jangi: tarixdagi eng yirik tank janglaridan biri.')],
                        [__('1944-yil 6-iyun'), __('Ittifoqchilar Normandiyaga tushib, ikkinchi frontni ochdi.')],
                        [
                            __('1945-yil may'),
                            __("Berlin olindi, Germaniya so'zsiz taslim bo'ldi. Urush 1945-yil 2-sentabrda Yaponiya taslim bo'lishi bilan tugadi."),
                        ],
                    ],
                ],
            ],
            'theory' => __("Ikkinchi jahon urushi 1939-yil 1-sentabrdan 1945-yil 2-sentabrgacha davom etdi, unda 60 dan ortiq davlat qatnashdi. O'zbekistondan bir yarim millionga yaqin kishi frontga ketgan, yuz minglab yurtdoshimiz qaytmagan. O'zbekiston xalqi front ortida mehnat qildi, minglab ko'chirib keltirilgan bolalarni bag'riga oldi. O'zbekistonda 9-may — Xotira va qadrlash kuni. Chiziq voqealar tartibini ko'rsatadi."),
            'formula' => null,
            'tasks' => [
                __('Qaysi jangdan keyin tub burilish boshlandi?'),
                __('Ikkinchi front qayerda va qachon ochildi?'),
                __('Urush Yevropada va butun dunyoda qachon tugadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ageOfDiscovery(): array
    {
        return [
            'controls' => [
                self::choice('track', __('Sayohatchi'), ['columbus' => __('Kolumb'), 'gama' => __('Vasko da Gama'), 'magellan' => __('Magellan')], 'columbus'),
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'palos' => __('Palos'),
                    'kanar' => __('Kanar orollari'),
                    'sansalvador' => __('San-Salvador'),
                    'kuba' => __('Kuba'),
                    'lissabon' => __('Lissabon'),
                    'umid' => __('Yaxshi Umid burni'),
                    'malindi' => __('Malindi'),
                    'kalikut' => __('Kalikut'),
                    'sanlukar' => __('Sanlukar'),
                    'rio' => __("Rio ko'rfazi"),
                    'bogoz' => __("Magellan bo'g'ozi"),
                    'guam' => __('Guam'),
                    'filippin' => __('Filippin'),
                ],
                'stages' => [
                    'columbus' => [
                        [
                            __('1492-yil 3-avgust'),
                            __("Uch kema — “Santa-Mariya”, “Pinta” va “Ninya” Hindistonni izlab g'arbga suzdi."),
                        ],
                        [__('1492-yil sentabr'), __("Kemalar ta'mirlanib, ochiq okeanga chiqdi.")],
                        [__('1492-yil 12-oktabr'), __("Quruqlik ko'rindi: yevropaliklar uchun Amerika kashf etildi.")],
                        [__('1492-yil oktabr'), __("Kolumb bu yerlarni umrining oxirigacha Hindiston deb o'ylagan.")],
                    ],
                    'gama' => [
                        [__('1497-yil iyul'), __("Portugaliya floti Afrikani aylanib o'tib, Hindistonga yo'l izladi.")],
                        [__('1497-yil noyabr'), __("Afrikaning janubi aylanib o'tildi.")],
                        [__('1498-yil aprel'), __('Bu yerdan tajribali dengizchi kemalarni okean orqali boshlab bordi.')],
                        [__('1498-yil may'), __("Hindistonga dengiz yo'li ochildi. Ipak yo'lining ahamiyati pasaya boshladi.")],
                    ],
                    'magellan' => [
                        [__('1519-yil sentabr'), __("Besh kema va 250 dan ortiq kishi yo'lga chiqdi.")],
                        [__('1519-yil dekabr'), __("Janubiy Amerika qirg'og'ida to'xtab, zaxira to'plandi.")],
                        [
                            __('1520-yil kuzi'),
                            __("Bo'g'oz topildi, u Magellan nomi bilan ataladi. Keyingi okeanga “Tinch” deb nom berildi."),
                        ],
                        [__('1521-yil mart'), __("Uch yarim oylik ochlik va tashnalikdan so'ng quruqlikka yetildi.")],
                        [__('1521-yil aprel'), __("Magellan mahalliy aholi bilan jangda halok bo'ldi. Yo'lni Elkano davom ettirdi.")],
                        [__('1522-yil may'), __("“Viktoriya” kemasi Afrikani aylanib o'tdi.")],
                        [__('1522-yil sentabr'), __('Bitta kema va 18 kishi qaytdi: Yer shar shaklida ekani amalda isbotlandi.')],
                    ],
                ],
            ],
            'theory' => __("XV asr oxiri – XVI asr boshida yevropaliklar yangi dengiz yo'llarini qidirdi: ziravorlar qimmat, quruqlikdagi yo'llar esa Usmonlilar nazoratida edi. Kompas, astrolabiya va yengil karavella kemalari uzoq safarga imkon berdi. Natijada jahon bozori shakllandi, Yangi dunyodan kartoshka, makkajo'xori, pomidor keldi, ammo mustamlakachilik ham boshlandi."),
            'formula' => null,
            'tasks' => [
                __('Uch sayohat uzunligini solishtiring.'),
                __("Nega Kolumb g'arbga, da Gama esa sharqqa suzgan, vaholanki maqsad bitta edi?"),
                __('Magellan safari Yerning shaklini qanday isbotladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function biruniRadius(): array
    {
        return [
            'controls' => [
                self::range('height', __("Tog' balandligi"), 100, 3000, 20, 320, 'm'),
                self::range('error', __("Burchak o'lchashdagi xato"), -2, 2, 0.1, 0, __('minut')),
            ],
            'readouts' => [
                'dip' => __('Ufqning pasayish burchagi α'),
                'horizon' => __('Ufqgacha masofa'),
                'radius' => __('Topilgan Yer radiusi'),
                'miss' => __('Haqiqiydan farqi'),
            ],
            'labels' => [],
            'theory' => __("Abu Rayhon Beruniy (973–1048) Hindistondagi Nandna qal'asi yaqinida tog' balandligini, so'ng tepadan ufq qancha pastda ko'rinishini o'lchagan. Tog' cho'qqisi, ufq nuqtasi va Yer markazi to'g'ri burchakli uchburchak hosil qiladi, shundan radius topiladi. Uning natijasi hozirgi o'lchovda taxminan 6340 km — haqiqiy 6371 km ga juda yaqin. Chizmada tog' va odam ko'rinishi uchun kattalashtirilgan, shuning uchun ekrandagi burchak ham katta."),
            'formula' => 'R = h · cos α / (1 − cos α)',
            'tasks' => [
                __("Tog' balandligini oshiring: burchak qanday o'zgaradi?"),
                __("Xatoni 1 minut qilib, radius necha foiz o'zgarishini ko'ring."),
                __("Baland tog'da xatoning ta'siri nega kamroq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function archaeology(): array
    {
        return [
            'controls' => [
                self::range('depth', __('Qazish chuqurligi'), 0, 6, 0.1, 1.6, 'm'),
                self::button('dig', __('Keyingi qatlamgacha qazish')),
            ],
            'readouts' => [
                'depth' => __('Chuqurlik'),
                'layer' => __('Madaniy qatlam'),
                'age' => __('Davri'),
                'finds' => __('Topilmalar soni'),
            ],
            'labels' => [
                'layers' => [
                    'modern' => [__('Hozirgi qatlam'), __('XX–XXI asrlar'), __("Shisha idish — yaqin o'tmishdan qolgan buyum.")],
                    'temurid' => [__('Temuriylar davri'), __('XIV–XV asrlar'), __('Feruza rangli sirlangan sopol kosa.')],
                    'early' => [
                        __('Somoniylar davri'),
                        __('IX–X asrlar'),
                        __('Kumush tangalar: tangadagi yozuv qatlam yoshini aniq aytib beradi.'),
                    ],
                    'antique' => [__('Qadimgi davr'), __('Milodiy I–III asrlar, Kushonlar'), __("Charxda yasalgan sopol ko'zalar.")],
                    'bronze' => [__('Bronza davri'), __('Miloddan avvalgi II ming yillik'), __("Bronza xanjar va qo'lda yasalgan idish.")],
                ],
            ],
            'theory' => __("Odamlar bir joyda uzoq yashasa, uy qoldiqlari, kul va buyumlar qat-qat to'planib, madaniy qatlam hosil bo'ladi. Odatda pastki qatlam yuqoridagidan qadimiyroq — bu stratigrafiya qoidasi. Topilma yoshi tangalar, sopol turi va radiouglerod usuli bilan aniqlanadi. Shuning uchun arxeolog topilmaning chuqurligini albatta yozib qo'yadi. Bu yerda namunaviy yodgorlik ko'rsatilgan: haqiqiy qatlamlar har joyda har xil."),
            'formula' => null,
            'tasks' => [
                __('Tangalar qaysi chuqurlikda chiqadi va qaysi davrga tegishli?'),
                __("Oxirigacha qazing: nechta topilma bo'ldi?"),
                __('Agar yuqori qatlamdan bronza xanjar chiqsa, buni qanday izohlash mumkin?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function statesTimeline(): array
    {
        return [
            'controls' => [
                self::range('year', __('Yil'), 800, 1920, 1, 1420),
                self::button('play', __('Vaqtni yurgizish')),
            ],
            'readouts' => ['year' => __('Yil'), 'century' => __('Asr'), 'states' => __('Shu paytdagi davlatlar')],
            'labels' => [
                'century' => __(':n asr'),
                'states' => [
                    'somoniylar' => [
                        __('Somoniylar'),
                        '819–999',
                        __('Poytaxti Buxoro. Ismoil Somoniy davlatni markazlashtirgan. Ibn Sino va Rudakiy shu davrda yashagan.'),
                    ],
                    'qoraxoniylar' => [
                        __('Qoraxoniylar'),
                        '999–1212',
                        __("Buxoroni 999-yilda egallagan turkiy sulola. Minorai Kalon shu davrda qurilgan. “Qutadg'u bilig” yozilgan."),
                    ],
                    'gaznaviylar' => [
                        __("G'aznaviylar"),
                        '962–1186',
                        __("Eng kuchaygan davri — Mahmud G'aznaviy hukmronligi. Beruniy uning saroyida ishlagan."),
                    ],
                    'xorazmshohlar' => [
                        __('Xorazmshoh-Anushteginiylar'),
                        '1097–1231',
                        __("Takash va Alouddin Muhammad davrida eng katta davlatlardan biriga aylandi, mo'g'ul istilosida quladi."),
                    ],
                    'chigatoy' => [
                        __("Chig'atoy ulusi"),
                        '1227–1370',
                        __("Mo'g'ul hukmronligi davri. XIV asrda mahalliy bekliklarga parchalangan."),
                    ],
                    'temuriylar' => [__('Temuriylar'), '1370–1507', __("Amir Temur asos solgan. Ulug'bek va Navoiy davri — Uyg'onish davri.")],
                    'shayboniylar' => [__('Shayboniylar'), '1500–1601', __('Muhammad Shayboniyxon asos solgan, Abdullaxon II davrida kuchaygan.')],
                    'ashtarxoniylar' => [
                        __('Ashtarxoniylar'),
                        '1601–1756',
                        __('Joniylar deb ham ataladi. Registondagi Sherdor va Tillakori shu davrda qurilgan.'),
                    ],
                    'mangitlar' => [
                        __("Mang'itlar (Buxoro amirligi)"),
                        '1756–1920',
                        __("Muhammad Rahimxon asos solgan sulola, so'nggi amir — Olimxon."),
                    ],
                    'xiva' => [
                        __('Xiva xonligi'),
                        '1511–1920',
                        __("Elbarsxon asos solgan. 1804-yildan Qo'ng'irotlar sulolasi hukmronlik qilgan."),
                    ],
                    'qoqon' => [__("Qo'qon xonligi"), '1709–1876', __('Shohruxbiy asos solgan Minglar sulolasi. 1876-yilda tugatilgan.')],
                ],
            ],
            'theory' => __("Tarixiy voqealarni yodlash osonroq bo'lishi uchun ularni umumiy vaqt o'qiga joylashtirish foydali: qaysi davlatlar zamondosh, qaysi biri ikkinchisining o'rniga kelgani darhol ko'rinadi. Sariq oyna tanlangan yilni ko'rsatadi, shu yili mavjud davlatlar ko'tarilib, yorishadi. Sulolalar chegaraviy yillari manbalarda biroz farq qilishi mumkin."),
            'formula' => null,
            'tasks' => [
                __("XVIII asrda hududda nechta davlat bo'lgan?"),
                __("1200-yilni qo'ying: qaysi davlatlar zamondosh edi?"),
                __("Temuriylar bilan Shayboniylar chegarasi qaysi yillarga to'g'ri keladi?"),
            ],
        ];
    }
}
