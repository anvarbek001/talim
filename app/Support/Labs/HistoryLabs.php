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

    /**
     * @return Lab
     */
    private static function arabConquest(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'marv' => __('Marv'),
                    'poykend' => __('Poykend'),
                    'buxoro' => __('Buxoro'),
                    'xorazm' => __('Xorazm'),
                    'samarqand' => __('Samarqand'),
                    'shosh' => __('Shosh'),
                    'panjikent' => __('Panjikent'),
                    'talas' => __('Talas'),
                ],
                'stages' => [
                    'main' => [
                        [__('651-yil'), __('Arablar Marvni egalladi: shahar Xuroson noibining tayanchiga aylandi.')],
                        [__('706-yil'), __("Qutayba ibn Muslim savdogarlar shahri Poykendni uzoq qamaldan so'ng oldi.")],
                        [__('709-yil'), __("Bir necha yurishdan keyin Buxoro bo'ysundirildi.")],
                        [__('712-yil'), __("Ichki nizodan foydalanib, Xorazm egallandi. Beruniy ilm ahli va yozma manbalar yo'q qilinganini yozgan.")],
                        [__('712-yil'), __("Ixshid G'urak himoya qilgan Samarqand sulh tuzishga majbur bo'ldi.")],
                        [__('713–714-yillar'), __("Yurishlar Shosh va Farg'onagacha yetdi.")],
                        [__('722-yil'), __("Panjikent hokimi Divashtich qo'zg'oloni bostirildi. Uning arxivi Mug' tog'idan topilgan.")],
                        [__('751-yil'), __("Talas jangida Xitoy qo'shini yengildi: Xitoyning mintaqaga ta'siri to'xtadi.")],
                    ],
                ],
            ],
            'theory' => __("VIII asr boshida Movarounnahr mayda hokimliklarga bo'lingan edi, bu istilochilarga qo'l keldi. Islom dini va arab yozuvi tarqaldi, soliqlar esa qo'zg'olonlarga sabab bo'ldi: Divashtich va G'urak kurashi, 776–783-yillardagi Muqanna qo'zg'oloni. Keyinchalik bu yer islom ilm-fanining markazlaridan biriga aylandi."),
            'formula' => null,
            'tasks' => [
                __("Tarqoqlik mamlakat himoyasiga qanday ta'sir qildi?"),
                __("Mug' tog'i hujjatlari nega muhim?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function baburCampaigns(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 5, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => ['andijon' => __('Andijon'), 'samarqand' => __('Samarqand'), 'kobul' => __('Kobul'), 'panipat' => __('Panipat'), 'agra' => __('Agra')],
                'stages' => [
                    'main' => [
                        [__('1494-yil'), __("Otasi vafotidan so'ng 12 yoshli (qamariy hisobda) Bobur Farg'ona taxtiga chiqdi.")],
                        [__('1497–1501-yillar'), __("Samarqandni qo'lga kiritdi, lekin Shayboniyxonga boy berdi.")],
                        [__('1504-yil'), __('Hindukushdan oshib, Kobulni egalladi va yangi davlatiga asos soldi.')],
                        [__('1526-yil 21-aprel'), __("Panipat jangida Ibrohim Lodi qo'shinini to'plar va harbiy san'at bilan yengdi.")],
                        [__('1530-yil'), __("Agrada vafot etdi. Keyinchalik jasadi vasiyatiga ko'ra Kobulga ko'chirilgan.")],
                    ],
                ],
            ],
            'theory' => __("Bobur (1483–1530) — davlat arbobi, sarkarda, shoir va olim. U asos solgan Boburiylar davlati Hindistonda uch asrdan ko'proq hukm surdi. “Boburnoma” O'rta Osiyo, Afg'oniston va Hindiston tabiati, tarixi hamda xalqlari haqida qimmatli manbadir."),
            'formula' => null,
            'tasks' => [
                __('Bobur nega Samarqandni saqlab qola olmadi?'),
                __("Panipat jangida nima g'alabani ta'minladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function napoleonicWars(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'paris' => __('Parij'),
                    'austerlitz' => __('Austerlits'),
                    'jena' => __('Yena'),
                    'borodino' => __('Borodino'),
                    'moscow' => __('Moskva'),
                    'leipzig' => __('Leypsig'),
                    'elba' => __('Elba'),
                    'waterloo' => __('Vaterlo'),
                ],
                'stages' => [
                    'main' => [
                        [__('1804-yil'), __("Napoleon Bonapart Fransiya imperatori deb e'lon qilindi.")],
                        [__('1805-yil 2-dekabr'), __("“Uch imperator jangi”: Avstriya va Rossiya qo'shinlari yengildi.")],
                        [__('1806-yil 14-oktabr'), __('Prussiya armiyasi tor-mor etildi, Napoleon Berlinga kirdi.')],
                        [__('1812-yil 7-sentabr'), __("Rossiyaga yurishning eng qonli jangi, aniq g'olib bo'lmadi.")],
                        [__('1812-yil sentabr'), __("Bo'sh va yonayotgan Moskvaga kirildi. Ochlik va sovuqda chekinish armiyani yo'q qildi.")],
                        [__('1813-yil oktabr'), __('“Xalqlar jangi”: ittifoqchilar Napoleonni yengdi.')],
                        [__('1814-yil'), __('Taxtdan voz kechdi va Elba oroliga surgun qilindi.')],
                        [__('1815-yil 18-iyun'), __("Yuz kunlik hukmronlikdan so'ng uzil-kesil mag'lubiyat va Muqaddas Yelena oroliga surgun.")],
                    ],
                ],
            ],
            'theory' => __("Napoleon urushlari (1803–1815) Yevropa xaritasini o'zgartirdi. Fuqarolik kodeksi, qonun oldida tenglik g'oyalari tarqaldi, bosib olingan xalqlarda milliy ozodlik harakati kuchaydi. Vena kongressi (1814–1815) yangi chegaralarni belgiladi."),
            'formula' => null,
            'tasks' => [
                __("Rossiyaga yurish nega mag'lubiyat bilan tugadi?"),
                __("Fransuz qo'shini kuchining siri nimada edi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function firstWorldWar(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'sarajevo' => __('Sarayevo'),
                    'marne' => __('Marna'),
                    'gallipoli' => __('Gallipoli'),
                    'verdun' => __('Verden'),
                    'somme' => __('Somma'),
                    'petrograd' => __('Petrograd'),
                    'brest' => __('Brest-Litovsk'),
                    'compiegne' => __('Kompyen'),
                ],
                'stages' => [
                    'main' => [
                        [__('1914-yil 28-iyun'), __("Avstriya-Vengriya taxt vorisi Frans Ferdinand o'ldirildi. Bir oydan so'ng urush boshlandi.")],
                        [__('1914-yil sentabr'), __("Germaniyaning tez g'alaba rejasi barbod bo'ldi, xandaq urushi boshlandi.")],
                        [__('1915-yil'), __("Antanta desanti Usmonli imperiyasi mudofaasini yorib o'ta olmadi.")],
                        [__('1916-yil fevral–dekabr'), __("10 oy davom etgan “go'sht qiymalagich”: yuz minglab qurbon, front deyarli siljimadi.")],
                        [__('1916-yil sentabr'), __('Tarixda birinchi marta tanklar jangga kirdi.')],
                        [__('1917-yil'), __("Rossiyada ikki inqilob bo'ldi. Shu yili AQSh Antanta tomonida urushga kirdi.")],
                        [__('1918-yil 3-mart'), __('Sovet Rossiyasi alohida sulh tuzib, urushdan chiqdi.')],
                        [__('1918-yil 11-noyabr'), __('Germaniya sulh bitimini imzoladi: urush tugadi.')],
                    ],
                ],
            ],
            'theory' => __("Urushda 38 davlat qatnashdi, taxminan 10 million askar halok bo'ldi. Germaniya, Avstriya-Vengriya, Rossiya va Usmonli imperiyalari quladi. 1916-yilda front orti ishlariga safarbarlik Turkistonda katta qo'zg'olonga sabab bo'ldi. Versal shartnomasi (1919) yangi ziddiyatlarni keltirib chiqardi."),
            'formula' => null,
            'tasks' => [
                __("Bitta o'q nega butun Yevropani urushga tortdi?"),
                __("1916-yil qo'zg'oloni urush bilan qanday bog'liq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ichanQala(): array
    {
        return [
            'controls' => [
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __("Ichan qal'a"),
                'notes' => ['city' => __("Ichki shahar 26 gektarni egallaydi. 1990-yilda O'zbekistonda birinchi bo'lib YUNESKO ro'yxatiga kirgan. Obidalarni bosing.")],
                'parts' => [
                    'wall' => [__("Qal'a devori"), __("Uzunligi taxminan 2,2 km, balandligi 8–10 m, xom g'ishtdan qurilgan.")],
                    'gate' => [__('Darvozalar'), __("To'rt tomonga to'rt darvoza: Ota, Polvon, Bog'cha va Tosh darvoza.")],
                    'kalta' => [__('Kalta minor'), __("1851–1855-yillarda Muhammad Aminxon qurdirgan. Xon vafotidan so'ng qurilish 29 m da to'xtagan.")],
                    'khoja' => [__("Islomxo'ja minorasi"), __('1908–1910-yillarda qurilgan, taxminan 45–57 m (manbalarda turlicha), Xivadagi eng baland minora.')],
                    'pahlavon' => [__('Pahlavon Mahmud maqbarasi'), __('Shoir, polvon va shahar piri (1247–1326). Yashil-feruza gumbazi shaharning ramzi.')],
                    'juma' => [__('Juma masjidi'), __("Tomini ikki yuzdan ortiq o'ymakor yog'och ustun ko'tarib turadi, ayrimlari X–XI asrlarga oid.")],
                    'ark' => [__("Ko'hna Ark"), __('Xonlar qarorgohi: taxt xonasi, zarbxona va masjid.')],
                ],
            ],
            'theory' => __("Xiva Buyuk Ipak yo'lidagi to'xtash joyidan Xorazm davlati poytaxtiga aylangan (XVI–XVII asrlar). Shahar ikki qismdan iborat edi: Ichan qal'a — hokimiyat va diniy markaz, Dishan qal'a — hunarmandlar shahri. Ichan qal'a rejasi soddalashtirib ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __("Kalta minor nega bunchalik yo'g'on?"),
                __('Devor nega pastdan keng qilib qurilgan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function caravanserai(): array
    {
        return [
            'controls' => [
                self::toggle('open', __('Tomini ochish'), false),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __('Karvonsaroy'),
                'notes' => ['inn' => __('Karvon bir kunda 25–40 km yurgan: karvonsaroylar shu oraliqda qurilgan. Qismlarini bosing.')],
                'parts' => [
                    'cells' => [__('Hujralar'), __("Savdogarlar tunaydigan xonalar. Yuk va hayvonlar uchun alohida joy bo'lgan.")],
                    'wall' => [__('Qalin devor'), __("Tashqarida deraza yo'q: qaroqchilardan va issiqdan himoya.")],
                    'portal' => [__('Peshtoq'), __('Yagona darvoza kechasi berkitilgan. Raboti Malik peshtoqi (XI asr) hozirgacha saqlangan.')],
                    'well' => [__('Sardoba'), __('Gumbazli suv ombori: suv yozda ham sovuq turgan.')],
                    'goods' => [__('Mollar'), __("Ipak, ziravor, qog'oz, chinni, shisha va teri.")],
                    'camels' => [__('Karvon tuyalari'), __("Baqtriya tuyasi 200 kg dan ortiq yukni cho'ldan olib o'tadi.")],
                ],
            ],
            'theory' => __("Karvonsaroylar savdo, xabar va madaniyat almashinuvi markazi edi: bu yerda turli til va dindagi odamlar uchrashgan. Hukmdorlar va boylar ularni savdoni rivojlantirish uchun qurdirgan. Abdullaxon II davrida (XVI asr) Buxoro xonligida ko'plab karvonsaroy va sardobalar bunyod etilgan."),
            'formula' => null,
            'tasks' => [
                __('Tomni oching va hujralarni sanang.'),
                __("1000 km yo'lda nechta karvonsaroy kerak bo'lgan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function medievalCastle(): array
    {
        return [
            'controls' => [
                self::toggle('bridge', __("Ko'prik tushirilgan"), true),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __('Qasr'),
                'notes' => ['castle' => __("Ko'prikni ko'taring: panjara tushadi va qasr yopiladi. Qismlarini bosing.")],
                'parts' => [
                    'moat' => [__('Xandaq'), __('Devorga narvon va qamal minorasi keltirishga xalaqit bergan.')],
                    'wall' => [__("Qal'a devori"), __("Tishlari orasidan kamonchilar o'q uzgan.")],
                    'tower' => [__('Burjlar'), __("Yumaloq burj zarbaga chidamli va o'q yetmaydigan burchak qoldirmaydi.")],
                    'keep' => [__('Donjon'), __('Asosiy minora: feodal yashagan va oxirgi himoya joyi.')],
                    'gate' => [__('Darvoza va panjara'), __('Panjara bir necha soniyada tushirilgan.')],
                    'bridge' => [__("Ko'tarma ko'prik"), __("Zanjir yordamida ko'tarilib, darvozani yopgan.")],
                    'chapel' => [__('Ibodatxona'), __("Ritsarlikka bag'ishlash marosimi ham shu yerda o'tgan.")],
                    'yard' => [__('Otxona va ustaxona'), __('Temirchi, novvoy va xizmatkorlar ishlagan.')],
                ],
            ],
            'theory' => __("Qasrlar G'arbiy Yevropada IX–X asrlardan, feodal tarqoqlik davrida ko'paydi. Feodal yerni vassallariga xizmat evaziga bergan, dehqonlar esa hosilning bir qismini to'lagan. XV asrda to'plar paydo bo'lgach, baland devorlar o'z ahamiyatini yo'qotdi."),
            'formula' => null,
            'tasks' => [
                __("Qasrni qamal qilayotganda qanday to'siqlarga duch kelasiz?"),
                __('Qasr va karvonsaroyni solishtiring: vazifasi qanday farq qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function steamEngine(): array
    {
        return [
            'controls' => [
                self::range('steam', __("Bug' bosimi"), 0, 100, 5, 60, '%'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => ['speed' => __('Daqiqadagi aylanishlar'), 'power' => __('Quvvat, ot kuchi'), 'stroke' => __('Porshen yurishlari')],
            'labels' => [
                'title' => __('Uatt mashinasi'),
                'notes' => ['engine' => __("Bug' porshenni goh yuqoriga, goh pastga itaradi. Qismlarini bosing.")],
                'parts' => [
                    'boiler' => [__('Qozon'), __("Ko'mir yonib, suvni bug'ga aylantiradi.")],
                    'cylinder' => [__('Silindr'), __("Bug' porshenning ikkala tomoniga navbat bilan kiradi.")],
                    'piston' => [__('Porshen'), __("Bug' bosimini harakatga aylantiradi.")],
                    'condenser' => [__('Alohida kondensator'), __("Uattning asosiy ixtirosi (1769-yil patenti): silindr har safar sovimaydi, ko'mir sarfi keskin kamaydi.")],
                    'beam' => [__('Balansir'), __('Porshen harakatini ikkinchi tomonga uzatadi.')],
                    'crank' => [__('Shatun'), __("Tebranma harakatni aylanma harakatga aylantiradi. Uatt patent sababli o'rniga maxsus tishli uzatma ham qo'llagan.")],
                    'wheel' => [__('Maxovik'), __("Og'ir g'ildirak aylanishni bir tekis qiladi.")],
                    'governor' => [__('Markazdan qochma rostlagich'), __("Tezlik oshsa, sharlar ko'tarilib, bug'ni kamaytiradi.")],
                ],
            ],
            'theory' => __("XVIII asrning ikkinchi yarmida Angliyada qo'l mehnatidan mashinaga o'tish boshlandi. Bug' mashinasi fabrikalarni daryo bo'yiga bog'liqlikdan xalos qildi, keyin parovoz (1804) va paroxod (1807) paydo bo'ldi. Shaharlar o'sdi, sanoatchilar va ishchilar sinfi shakllandi."),
            'formula' => null,
            'tasks' => [
                __('Tebranma harakat qaysi qismda aylanma harakatga aylanadi?'),
                __("Bug' mashinasi oddiy odamlar hayotini qanday o'zgartirdi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function jadids(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1884', __('Yangi usul maktabi'), __("Ismoil Gasprinskiy Boqchasaroyda tovush usulida o'qitadigan maktab ochdi. Jadid (yangi) so'zi shundan.")],
                    ['1901', __('Toshkentda jadid maktabi'), __('Munavvarqori Abdurashidxonov yangi usul maktabini ochdi va darsliklar yozdi.')],
                    ['1906', __('“Taraqqiy” gazetasi'), __("Ismoil Obidiy muharrirligida o'zbek tilidagi birinchi jadid gazetasi chiqdi: 27-iyun — matbuot kuni.")],
                    ['1911', __('“Padarkush”'), __("Mahmudxo'ja Behbudiy birinchi o'zbek dramasini yozdi: ilmsizlik fojiasi haqida.")],
                    ['1914', __('Birinchi spektakl'), __("“Padarkush” Samarqandda, so'ng Toshkentda sahnalashtirildi: o'zbek teatri tug'ildi.")],
                    ['1917', __('Turkiston Muxtoriyati'), __("Noyabr oyida Qo'qonda e'lon qilindi: xalqning o'z davlatini tuzish yo'lidagi urinishi.")],
                    ['1918', __('Muxtoriyat tugatildi'), __("Fevral oyida bolsheviklar Qo'qonni to'pga tutib, hukumatni tarqatib yubordi.")],
                    ['1938', __("Qatag'on"), __("4-oktabrda Abdulla Qodiriy, Cho'lpon va Fitrat otib tashlandi. Ularning nomi keyin oqlandi.")],
                ],
            ],
            'theory' => __("Jadidlar xalqni ma'rifat orqali uyg'otmoqchi bo'ldi: maktab, gazeta, teatr, nashriyot va chet elda o'qitish. Behbudiy: “Haq olinur, berilmas” degan. Ular dunyoviy va diniy bilimni birga o'rgatishni yoqlagan."),
            'formula' => null,
            'tasks' => [
                __('Jadidlar nega ishni maktabdan boshladi?'),
                __("Bugungi matbuot kuni qaysi voqea bilan bog'liq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function independenceYears(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1989', __('Davlat tili'), __("21-oktabrda o'zbek tiliga davlat tili maqomi berildi.")],
                    ['1990', __('Mustaqillik deklaratsiyasi'), __('20-iyunda Oliy Kengash Mustaqillik deklaratsiyasini qabul qildi.')],
                    ['1991', __('Mustaqillik'), __("31-avgustda davlat mustaqilligi e'lon qilindi, 1-sentabr — bayram kuni. 18-noyabrda Davlat bayrog'i tasdiqlandi.")],
                    ['1992', __('Konstitutsiya va BMT'), __("2-martda O'zbekiston BMTga a'zo bo'ldi, 8-dekabrda Konstitutsiya qabul qilindi.")],
                    ['1994', __("So'm"), __("1-iyulda milliy valyuta — so'm muomalaga kiritildi.")],
                    ['2001', __('ShHT'), __("O'zbekiston Shanxay hamkorlik tashkilotining ta'sischilaridan biri bo'ldi.")],
                    ['2017', __('Harakatlar strategiyasi'), __("2017–2021-yillarga mo'ljallangan beshta ustuvor yo'nalishdagi islohotlar boshlandi, valyuta erkinlashtirildi.")],
                    ['2023', __('Yangi tahrirdagi Konstitutsiya'), __("30-aprelda referendumda ma'qullandi va 1-maydan kuchga kirdi.")],
                ],
            ],
            'theory' => __("Mustaqillikdan keyin O'zbekiston o'z ramzlari, armiyasi, valyutasi va tashqi siyosatiga ega bo'ldi, bozor iqtisodiyotiga o'tish boshlandi. Yangi tahrirdagi Konstitutsiyada O'zbekiston — ijtimoiy davlat deb belgilangan."),
            'formula' => null,
            'tasks' => [
                __('Til haqidagi qonun nega mustaqillikdan oldin qabul qilindi?'),
                __("Har bir sanani bugungi bayramlar bilan bog'lang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function hephthalitesTurks(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['456', __('Eftaliylar elchiligi'), __('Eftaliylar Xitoyga ilk elchi yubordi; davlat Sharqiy Turkistondan Kaspiygacha kengaydi.')],
                    ['484', __("Peroz ustidan g'alaba"), __("Eftaliylar sosoniy shoh Perozni yengdi, Eron ularga o'lpon to'ladi.")],
                    ['552', __('Turk xoqonligi'), __("Bumin Oltoyda turkiy qabilalarni birlashtirib, xoqon deb e'lon qilindi.")],
                    ['563', __('Eftaliylarning tugashi'), __("563–567-yillarda Istami xoqon Eron bilan ittifoqda eftaliylarni yengdi, chegara Amudaryodan o'tdi.")],
                    ['585', __("Abruy qo'zg'oloni"), __("Buxoroda kambag'allar qo'zg'oloni (585–586-yillar) bostirildi.")],
                    ['603', __('Ikki xoqonlik'), __("Xoqonlik Sharqiy va G'arbiy qismlarga bo'linib ketdi.")],
                    ['682', __('Ikkinchi xoqonlik'), __('Eltarish xoqon davlatni tikladi; Kultegin va Bilga xoqon bitiktoshlari shu davrdan.')],
                ],
            ],
            'theory' => __("Eftaliylar davrida yirik yer egalari — dehqonlar va ozod jamoachilar — kashovarzlar bor edi. Xoqonlik mahalliy hokimliklarni saqlab, o'lpon olgan va Ipak yo'lini nazorat qilgan."),
            'formula' => null,
            'tasks' => [
                __("O'rxun bitiktoshlari nima uchun muhim?"),
                __("Xoqonlik nega ikkiga bo'lindi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function samanidsKarakhanids(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['821', __('Tohiriylar'), __('Tohir ibn Husayn Xurosonni xalifalikdan amalda mustaqil boshqara boshladi.')],
                    ['892', __('Ismoil Somoniy'), __('Movarounnahr birlashdi, poytaxt — Buxoro.')],
                    ['900', __("Xuroson qo'shildi"), __('Ismoil Amr ibn Laysni yengib, Xurosonni egalladi.')],
                    ['999', __('Buxoro olindi'), __('Qoraxoniy Nasr Buxoroni egalladi, Somoniylar davlati tugadi.')],
                    ['1017', __("Mahmud G'aznaviy Xorazmda"), __("Xorazm bosib olindi, Beruniy va boshqa olimlar G'aznaga olib ketildi.")],
                    ['1040', __('Dandanaqon jangi'), __("Saljuqiylar G'aznaviylarni yengib, Xurosonni oldi.")],
                    ['1069', __("“Qutadg'u bilig”"), __('Yusuf Xos Hojib turkiy tildagi birinchi yirik dostonni yozdi (1069–1070).')],
                    ['1127', __('Minorai Kalon'), __('Qoraxoniy Arslonxon Buxoroda baland minora qurdirdi.')],
                ],
            ],
            'theory' => __("Somoniylarda markaziy boshqaruv devonlarga bo'lingan edi. Qoraxoniylarda yerlar iqto sifatida xizmat evaziga berilgan. Shu davrda fan va turkiy adabiyot yuksaldi."),
            'formula' => null,
            'tasks' => [
                __('Devon va iqto nima?'),
                __('Buxorodagi Somoniylar maqbarasi nimadan qurilgan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function khwarazmshahs(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1097', __('Qutbiddin Muhammad'), __('Anushtegin avlodi xorazmshoh unvonini oldi.')],
                    ['1127', __('Otsiz'), __('Mustaqillik uchun saljuqiy Sulton Sanjar bilan kurashdi.')],
                    ['1172', __('Takash'), __('Davlatni mustahkamladi; 1194-yilda Iroq saljuqiylarini yengdi.')],
                    ['1200', __('Alouddin Muhammad'), __('Davlat eng katta hududga yetdi: Sirdaryodan Iroqqacha.')],
                    ['1218', __("O'tror voqeasi"), __("Mo'g'ul savdo karvoni talandi — urushga bahona.")],
                    ['1219', __('Bosqin'), __("Chingizxon qo'shini O'trorni qamal qildi; 1220-yilda Buxoro va Samarqand olindi.")],
                    ['1221', __('Gurganj mudofaasi'), __("Najmiddin Kubro shahar himoyasida halok bo'ldi.")],
                ],
            ],
            'theory' => __("Katta, lekin tarqoq davlat: qo'shin shaharlarga bo'lib qo'yildi, saroyda Turkon xotun guruhi bilan kelishmovchilik bor edi. Bu bosqin oldidan davlatni zaiflashtirdi."),
            'formula' => null,
            'tasks' => [
                __("Muhammad Xorazmshoh qaysi xatolarga yo'l qo'ydi?"),
                __('Otsiz va Takash siyosatini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function jalaluddin(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => [
                    'gurganj' => __('Gurganj'),
                    'niso' => __('Niso'),
                    'parvon' => __('Parvon'),
                    'sind' => __('Sind daryosi'),
                    'tabriz' => __('Tabriz'),
                    'garni' => __('Garni'),
                    'silvan' => __('Mayyofariqin'),
                ],
                'stages' => [
                    'main' => [
                        ['1220', __('Otasi uni valiahd qildi. Turkon xotun tarafdorlari fitnasi sabab shahardan chiqdi.')],
                        ['1221', __("300 otliq bilan 700 mo'g'ul askarini yengdi — birinchi g'alaba.")],
                        ['1221', __("Shiki Xutuxu qo'shinini tor-mor qildi.")],
                        [__('1221, noyabr'), __("Chingizxonga qarshi jang. Ot bilan daryoga sakrab, narigi qirg'oqqa o'tdi.")],
                        ['1225', __('Ozarbayjonda yangi davlat tuzdi.')],
                        ['1225', __("Gruziya qo'shinini yengdi.")],
                        ['1231', __("Mo'g'ullardan chekinib, kurd tog'larida halok bo'ldi.")],
                    ],
                ],
            ],
            'theory' => __("Jaloliddin 11 yil mo'g'ullarga qarshi kurashdi. Uning tarixini kotibi Shihobiddin Nasaviy yozib qoldirgan. Yo'l xaritada soddalashtirib ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __("Sind bo'yidagi jang nega afsonaga aylandi?"),
                __('Nega u boshqa hukmdorlar bilan ittifoq tuza olmadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function greatScholars(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['783', __('Muhammad al-Xorazmiy'), __("“Algebra” so'zi uning kitobidan, “algoritm” esa ismidan kelib chiqqan (taxminan 783–850).")],
                    ['861', __("Ahmad al-Farg'oniy"), __("Qohira yaqinidagi Ravzo orolida Nil suvini o'lchaydigan inshootni qurdi.")],
                    ['873', __('Abu Nasr Forobiy'), __('“Fozil odamlar shahri” muallifi; Sharqda “Ikkinchi muallim” deb atalgan.')],
                    ['973', __('Abu Rayhon Beruniy'), __("Yer radiusini tog' cho'qqisidan ufqni o'lchab hisobladi.")],
                    ['980', __('Abu Ali ibn Sino'), __("“Tib qonunlari” Yevropada asrlar davomida asosiy tibbiyot darsligi bo'ldi.")],
                    ['1394', __("Mirzo Ulug'bek"), __('1018 yulduz jadvalini tuzdi, yil uzunligini bir daqiqacha xato bilan aniqladi.')],
                    ['1403', __('Ali Qushchi'), __("Ulug'bek jadvalini Istanbulga olib borib, dunyoga tanitdi.")],
                ],
            ],
            'theory' => __("Yillar — olimning tug'ilgan yili (Farg'oniyda — inshoot qurilgan yil). Bag'doddagi “Bayt ul-hikma” va Xorazmdagi Ma'mun akademiyasi olimlarni birlashtirgan."),
            'formula' => null,
            'tasks' => [
                __("“Algoritm” so'zi qanday paydo bo'lgan?"),
                __("Qaysi olimning ishi bugun ham qo'llanadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function timurids(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1405', __('Amir Temur vafoti'), __("18-fevralda O'trorda. Taxt uchun kurash boshlandi.")],
                    ['1409', __("Shohruh va Ulug'bek"), __("Poytaxt — Hirot; Samarqand Ulug'bekka berildi.")],
                    ['1420', __("Ulug'bek madrasasi"), __('Registonda madrasa ishga tushdi, keyin rasadxona qurildi.')],
                    ['1428', __('Pul islohoti'), __("Ulug'bek mis tangalarni almashtirib, savdoni tartibga soldi.")],
                    ['1449', __("Ulug'bekning o'ldirilishi"), __("27-oktabrda o'g'li Abdullatif tarafdorlari tomonidan.")],
                    ['1451', __('Abu Said'), __('Movarounnahr va Xurosonni birlashtirdi (1458-yildan Hirot).')],
                    ['1469', __('Husayn Boyqaro'), __('Hirot — Navoiy, Behzod, Mirxond shahri.')],
                    ['1507', __('Davlatning tugashi'), __('Shayboniyxon Hirotni egalladi.')],
                ],
            ],
            'theory' => __("Ikkinchi Renessans: rasadxona, madrasalar, kitobat va miniatyura maktabi. Suyurg'ol — yerni merosga o'tadigan qilib berish — mahalliy hokimlarni kuchaytirib, davlatni bo'lib yubordi."),
            'formula' => null,
            'tasks' => [
                __("Suyurg'ol markaziy hokimiyatga qanday ta'sir qildi?"),
                __('Hirot va Samarqand maktablarini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function shaybanidsAshtarkhanids(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1501', __('Shayboniyxon Samarqandda'), __('Sarpul jangida Boburni yengdi.')],
                    ['1512', __("G'ijduvon jangi"), __('Ubaydulla Sulton Bobur va safaviylarni yengdi.')],
                    ['1557', __('Abdullaxon II'), __("Buxoroni egallab, mamlakatni birlashtirdi; 1583-yildan xon. Ko'prik, sardoba, karvonsaroylar qurdirdi.")],
                    ['1601', __('Ashtarxoniylar'), __('Boqi Muhammad sulolani boshladi.')],
                    ['1619', __('Sherdor madrasasi'), __("Yalangto'shbiy Registonda Sherdor (1619–1636), so'ng Tillakorini qurdirdi.")],
                    ['1711', __("Ubaydullaxonning o'ldirilishi"), __('Pul islohoti norozilikka olib keldi, xonlik zaiflashdi.')],
                    ['1740', __('Nodirshoh'), __("Buxoro Eron hukmdoriga bo'ysundi.")],
                    ['1756', __("Mang'itlar"), __("Muhammad Rahimbiy o'zini amir deb e'lon qildi: Buxoro amirligi.")],
                ],
            ],
            'theory' => __("XVI asrdan poytaxt Buxoroga ko'chdi. Otaliq, qo'shbegi, devonbegi eng muhim mansablar edi. Dengiz yo'llari ochilishi Ipak yo'li savdosini kamaytirdi."),
            'formula' => null,
            'tasks' => [
                __("Dengiz savdosi Buxoroga qanday ta'sir qildi?"),
                __("Abdullaxon II nima uchun ko'p sardoba qurdirgan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function threeKhanates(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1511', __('Xiva xonligi'), __('Elbarsxon Xorazmda mustaqil davlat tuzdi.')],
                    ['1643', __("Abulg'ozixon"), __("“Shajarayi turk” muallifi; qabilalarni to'rt guruhga birlashtirdi.")],
                    ['1709', __("Qo'qon xonligi"), __('Shohruhbiy Minglar sulolasini boshladi.')],
                    ['1804', __("Qo'ng'irotlar"), __("Eltuzar Xivada o'zini xon deb e'lon qildi.")],
                    ['1809', __("Toshkent Qo'qonda"), __("Olimxon Toshkentni qo'shib oldi.")],
                    ['1810', __('Umarxon'), __("Amiriy taxallusi bilan she'r yozdi; Nodira, Uvaysiy — Qo'qon adabiy muhiti.")],
                    ['1842', __("Nasrullo Qo'qonda"), __('Buxoro amiri Nodira va Madalixonni qatl ettirdi.')],
                    ['1868', __('Mustaqillikning tugashi'), __("Buxoro 1868, Xiva 1873-yilda vassal bo'ldi; Qo'qon 1876-yilda tugatildi.")],
                ],
            ],
            'theory' => __("O'zaro urushlar, yagona bozor va qo'shinning yo'qligi uch davlatni zaiflashtirdi. Shunga qaramay, sug'orish, me'morlik va adabiyot rivojlandi."),
            'formula' => null,
            'tasks' => [
                __("Bo'linish bosqinni qanday osonlashtirdi?"),
                __('Uch sulola nomini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function uprising1916(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 6, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1916', __('Mardikorlikka qarshi'), __("4-iyulda Xo'jandda boshlangan qo'zg'olon butun Turkistonga yoyildi.")],
                    ['1917', __('Turkiston Muxtoriyati'), __("28-noyabrda Qo'qonda e'lon qilindi, atigi uch oy yashadi.")],
                    ['1918', __('Muxtoriyatning bostirilishi'), __("Fevralda Qo'qon to'pga tutildi. Qurolli qarshilik boshlandi.")],
                    ['1920', __('Xiva va Buxoro'), __('Xorazm va Buxoro Xalq Sovet Respublikalari tuzildi.')],
                    ['1922', __('Anvar Poshsho'), __("Qarshilik harakatiga boshchilik qildi, avgustda halok bo'ldi.")],
                    ['1924', __('Hududiy chegaralanish'), __("27-oktabrda O'zbekiston SSR tuzildi.")],
                ],
            ],
            'theory' => __("1916-yil 25-iyundagi farmon 19–43 yoshli erkaklarni front ortidagi ishlarga olishni buyurdi. Qo'zg'olondan so'ng yosh chegarasi va tartib yumshatildi, lekin safarbarlik davom etdi."),
            'formula' => null,
            'tasks' => [
                __('Muxtoriyat hukumatining maqsadi nima edi?'),
                __("Chegaralanish xalqlar hayotiga qanday ta'sir qildi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sovietUzbekistan(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1927', __('Hujum'), __("Ayollarni paranjidan chiqarish kampaniyasi; minglab ayollar qurbon bo'ldi.")],
                    ['1929', __('Kollektivlashtirish'), __('Dehqonlar majburan kolxozlarga birlashtirildi, paxta yakkahokimligi kuchaydi.')],
                    ['1937', __("Katta qatag'on"), __('1937–1938-yillarda minglab ziyolilar qamaldi va otildi.')],
                    ['1939', __("Katta Farg'ona kanali"), __('160 ming kishi 45 kunda 270 km kanal qazidi.')],
                    ['1941', __('Urush yillari'), __("Taxminan 1,5–2 million o'zbekistonlik frontga ketdi; 1 millionga yaqin ko'chirib keltirilganlar qabul qilindi.")],
                    ['1966', __('Toshkent zilzilasi'), __("26-aprelda shahar markazi vayron bo'ldi va qayta qurildi.")],
                    ['1983', __('“Paxta ishi”'), __('Ommaviy tergov va adolatsiz ayblovlar.')],
                    ['1989', __('Davlat tili'), __("21-oktabrda o'zbek tiliga davlat tili maqomi berildi.")],
                    ['1991', __('Mustaqillik'), __("31-avgustda e'lon qilindi, 1-sentabr — bayram.")],
                ],
            ],
            'theory' => __("Sanoat va savodxonlik o'sdi, ammo mamlakat xomashyo yetkazib beruvchiga aylandi, milliy ziyolilar qatag'on qilindi, Orol quridi."),
            'formula' => null,
            'tasks' => [
                __("Paxta yakkahokimligi Orolga qanday ta'sir qildi?"),
                __('Oilangizda urush yillari haqida qanday xotiralar bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function byzantium(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['476', __("G'arbiy Rimning qulashi"), __('Odoakr oxirgi imperatorni taxtdan tushirdi.')],
                    ['486', __('Franklar davlati'), __('Xlodvig Galliyani egalladi.')],
                    ['529', __('Yustinian qonunlari'), __("Vizantiyada Rim huquqi bir to'plamga jamlandi; 537-yilda Ayo Sofiya qurildi.")],
                    ['732', __('Puatye jangi'), __("Karl Martell arablar yurishini to'xtatdi.")],
                    ['800', __('Buyuk Karl'), __('Rimda imperator toji kiydirildi.')],
                    ['843', __('Verden shartnomasi'), __("Imperiya uchga bo'lindi: kelajakdagi Fransiya, Germaniya, Italiya.")],
                    ['962', __('Muqaddas Rim imperiyasi'), __("Otton I imperator bo'ldi.")],
                    ['1054', __("Cherkov bo'linishi"), __('Katolik va pravoslav cherkovlari ajraldi.')],
                ],
            ],
            'theory' => __('Feodalizm: yer egasi — senyor, xizmat evaziga yer olgan — vassal. Hayot markazi qasr, qishloq va cherkov edi.'),
            'formula' => null,
            'tasks' => [
                __("Verden bo'linishi xaritaga qanday ta'sir qildi?"),
                __("Vizantiya nega G'arbiy Rimdan uzoqroq yashadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function crusades(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 5, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['date' => __('Sana'), 'place' => __('Joy'), 'distance' => __("Yo'l uzunligi (xaritada)")],
            'labels' => [
                'places' => ['klermon' => __('Klermon'), 'konst' => __('Konstantinopol'), 'nikeya' => __('Nikeya'), 'antioxiya' => __('Antioxiya'), 'quddus' => __('Quddus')],
                'stages' => [
                    'main' => [
                        ['1095', __('Papa Urban II yurishga chaqirdi.')],
                        ['1097', __("Qo'shinlar Vizantiya poytaxtida to'plandi.")],
                        [__('1097, iyun'), __('Saljuqiylardan olindi va Vizantiyaga topshirildi.')],
                        ['1098', __("Sakkiz oylik qamaldan so'ng olindi.")],
                        [__('1099, iyul'), __("Shahar olindi, aholi qirg'in qilindi. Quddus qirolligi tuzildi.")],
                    ],
                ],
            ],
            'theory' => __("1096–1270-yillarda sakkizta yirik yurish bo'ldi. 1187-yilda Salohiddin Ayyubiy Quddusni qaytarib oldi, 1291-yilda oxirgi qal'a — Akka quladi. Yurishlar savdo va bilim almashinuvini kuchaytirdi."),
            'formula' => null,
            'tasks' => [
                __('Yurishlarning diniy va iqtisodiy sabablarini ajrating.'),
                __("Yevropa Sharqdan nimalarni o'rgandi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function hundredYearsWar(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1337', __('Urush boshlanishi'), __("Eduard III Fransiya taxtiga da'vo qildi.")],
                    ['1346', __('Kresi jangi'), __('Ingliz kamonchilari ritsarlarni yengdi.')],
                    ['1356', __('Puatye'), __('Fransiya qiroli asir olindi.')],
                    ['1358', __('Jakeriya'), __("Fransuz dehqonlari qo'zg'oloni.")],
                    ['1415', __('Azenkur'), __("Inglizlarning yirik g'alabasi.")],
                    ['1429', __("Janna d'Ark"), __("Orlean qamaldan ozod qilindi; 1431-yilda Janna yoqib o'ldirildi.")],
                    ['1453', __('Urush tugadi'), __("Inglizlar qo'lida faqat Kale qoldi.")],
                ],
            ],
            'theory' => __("Urush ritsarlik qo'shinidan yollanma piyoda va to'pga o'tishni tezlashtirdi, ikki mamlakatda milliy ong va markaziy hokimiyatni kuchaytirdi."),
            'formula' => null,
            'tasks' => [
                __('Nega “yuz yillik” deyiladi, aslida necha yil?'),
                __("Kamon va to'p urush usulini qanday o'zgartirdi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ottomanEmpire(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1299', __('Usmon I'), __("Anado'lida mustaqil beylik.")],
                    ['1389', __('Kosovo jangi'), __('Bolqonda hukmronlik mustahkamlandi.')],
                    ['1402', __('Anqara jangi'), __('Amir Temur Boyazid I ni yengdi.')],
                    ['1453', __('Konstantinopol fathi'), __("Mehmed II Vizantiyani tugatdi, Istanbul poytaxt bo'ldi.")],
                    ['1520', __('Sulton Sulaymon'), __("Qonuniy davri (1520–1566): eng yuksak cho'qqi.")],
                    ['1683', __("Vena mag'lubiyati"), __("Kengayish to'xtadi, chekinish boshlandi.")],
                    ['1839', __('Tanzimat'), __('Yevropacha islohotlar davri.')],
                    ['1923', __('Turkiya Respublikasi'), __("Mustafo Kamol Otaturk respublika e'lon qildi.")],
                ],
            ],
            'theory' => __("Yangicharlar — doimiy piyoda qo'shin, timor — xizmat evaziga yer. Millet tizimi turli din jamoalariga ichki boshqaruvni qoldirgan."),
            'formula' => null,
            'tasks' => [
                __("1453-yil nega o'rta asrlar oxiri deb ham olinadi?"),
                __("Tanzimat islohotlari nimani o'zgartirmoqchi edi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function renaissanceReformation(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1436', __('Florensiya gumbazi'), __("Brunelleski ulkan gumbazni havozasiz ko'tardi.")],
                    ['1455', __('Gutenberg bosmasi'), __("Ko'chma harflar kitobni arzonlashtirdi.")],
                    ['1503', __('“Mona Liza”'), __('Leonardo da Vinchi portret ustida ishlay boshladi.')],
                    ['1517', __('Lyuter tezislari'), __('95 tezis: indulgensiya savdosiga qarshi.')],
                    ['1534', __('Anglikan cherkovi'), __("Genrix VIII cherkov boshlig'i deb e'lon qilindi.")],
                    ['1543', __('Kopernik'), __('Yer Quyosh atrofida aylanishi haqida kitob chiqdi.')],
                    ['1572', __('Varfolomey kechasi'), __("Parijda gugenotlar qirg'ini.")],
                    ['1598', __('Nant edikti'), __("Gugenotlarga e'tiqod erkinligi berildi.")],
                ],
            ],
            'theory' => __("Gumanizm insonning aqli va qadrini ulug'ladi. Bosma kitob g'oyalarni tez tarqatdi, Reformatsiya katolik cherkovi yakkahokimligini sindirdi."),
            'formula' => null,
            'tasks' => [
                __('Bosma dastgoh Reformatsiyaga qanday yordam berdi?'),
                __("Sharq va G'arb Uyg'onishini solishtiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function frenchRevolution(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 6, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1789', __('Bastiliya'), __('14-iyulda qamoqxona olindi; avgustda Inson huquqlari deklaratsiyasi qabul qilindi.')],
                    ['1791', __('Konstitutsiya'), __("Mutlaq monarxiya o'rnida konstitutsiyaviy monarxiya.")],
                    ['1792', __('Respublika'), __('21-sentabrda monarxiya bekor qilindi.')],
                    ['1793', __('Yakobinchilar diktaturasi'), __('Lyudovik XVI qatl etildi, terror boshlandi.')],
                    ['1794', __('Termidor'), __("Robespyer ag'darildi.")],
                    ['1799', __("Bonapart to'ntarishi"), __('9-noyabr (18-bryumer): inqilob tugadi.')],
                ],
            ],
            'theory' => __("Sabablari: uch tabaqa tengsizligi, soliq yuki, xazina taqchilligi, ma'rifatparvarlik g'oyalari. Shiori — ozodlik, tenglik, birodarlik."),
            'formula' => null,
            'tasks' => [
                __("Terrorni oqlab bo'ladimi? Dalil keltiring."),
                __("Deklaratsiyaning qaysi g'oyasi bugungi konstitutsiyalarda bor?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function americanHistory(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1773', __("Boston choyxo'rligi"), __('Soliqqa qarshi choy dengizga tashlandi.')],
                    ['1776', __('Mustaqillik deklaratsiyasi'), __('4-iyul, asosiy muallifi Tomas Jefferson.')],
                    ['1787', __('Konstitutsiya'), __("Hokimiyat uch tarmoqqa bo'lindi.")],
                    ['1803', __('Luiziana'), __('Fransiyadan sotib olindi, hudud ikki baravar oshdi.')],
                    ['1861', __('Fuqarolar urushi'), __('Shimol va quldor Janub.')],
                    ['1863', __("Ozodlik e'loni"), __("Linkoln isyonkor shtatlardagi qullarni ozod deb e'lon qildi.")],
                    ['1865', __('13-tuzatish'), __('Urush tugadi, qullik butunlay bekor qilindi.')],
                ],
            ],
            'theory' => __("Shimolda sanoat, Janubda qul mehnatiga asoslangan paxta plantatsiyalari edi. Urushda 600 mingdan ortiq kishi halok bo'ldi."),
            'formula' => null,
            'tasks' => [
                __("Hokimiyat bo'linishi nima uchun kerak?"),
                __('Shimolning ustunligi nimada edi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function asianReforms(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1840', __('Birinchi afyun urushi'), __('Britaniya Xitoyni bozorini ochishga majbur qildi.')],
                    ['1850', __("Taypinlar qo'zg'oloni"), __('14 yil davom etdi, millionlab qurbon.')],
                    ['1857', __("Sipohiylar qo'zg'oloni"), __("Hindiston 1858-yilda bevosita Britaniya tojiga o'tdi.")],
                    ['1868', __('Meydzi islohotlari'), __('Yaponiyada syogunlik tugadi, zamonaviy sanoat va maktab.')],
                    ['1894', __('Yaponiya–Xitoy urushi'), __("Yaponiya g'alabasi: Osiyoda yangi kuch.")],
                    ['1905', __('Yaponiya Rossiyani yengdi'), __("Osiyo davlatining Yevropa davlati ustidan g'alabasi.")],
                    ['1911', __('Sinxay inqilobi'), __("Sin sulolasi ag'darildi, 1912-yilda respublika.")],
                ],
            ],
            'theory' => __("Uch mamlakat uch yo'l: Yaponiya yuqoridan islohot qildi, Xitoy yarim mustamlakaga aylandi, Hindiston to'liq mustamlaka bo'ldi."),
            'formula' => null,
            'tasks' => [
                __("Yaponiya nega mustamlaka bo'lmadi?"),
                __('Meydzi va Tanzimatni solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function interwarYears(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1919', __('Versal shartnomasi'), __("Germaniya hudud, qo'shin va katta tovon yo'qotdi.")],
                    ['1920', __('Millatlar Ligasi'), __('Tinchlikni saqlash uchun birinchi xalqaro tashkilot.')],
                    ['1922', __('Mussolini'), __('Italiyada fashistlar hokimiyatga keldi.')],
                    ['1929', __('Buyuk depressiya'), __("Nyu-York birjasi quladi, AQShda har to'rtinchi ishchi ishsiz.")],
                    ['1933', __('Gitler va Ruzvelt'), __("Germaniyada natsistlar; AQShda “Yangi yo'l”.")],
                    ['1936', __('Ispaniya urushi'), __('Yaqinlashayotgan jahon urushining sinovi.')],
                    ['1938', __('Myunxen bitimi'), __("Chexoslovakiya bo'lagi Germaniyaga berildi.")],
                    ['1939', __('Urush boshlandi'), __('1-sentabrda Germaniya Polshaga hujum qildi.')],
                ],
            ],
            'theory' => __("Iqtisodiy inqirozga ikki javob bo'ldi: demokratik islohot (AQSh, Britaniya) va totalitar diktatura (Germaniya, Italiya, SSSR)."),
            'formula' => null,
            'tasks' => [
                __('Versal shartnomasi urushga qanday zamin yaratdi?'),
                __('Totalitar tuzumning belgilarini sanang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function coldWar(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1946', __('Fulton nutqi'), __('Cherchill “temir parda” haqida gapirdi.')],
                    ['1949', __('NATO'), __('1955-yilda SSSR Varshava shartnomasini tuzdi.')],
                    ['1957', __("Birinchi yo'ldosh"), __('Kosmik poyga: 1961 — Gagarin, 1969 — Oyga qadam.')],
                    ['1961', __('Berlin devori'), __("Shahar 28 yilga ikkiga bo'lindi.")],
                    ['1962', __('Karib inqirozi'), __('Dunyo yadro urushi yoqasida 13 kun.')],
                    ['1985', __('Qayta qurish'), __("Gorbachyov oshkoralik va islohot e'lon qildi.")],
                    ['1989', __('Devor quladi'), __('Sharqiy Yevropada inqiloblar; 1990 — Germaniya birlashdi.')],
                    ['1991', __('SSSR tugadi'), __("15 mustaqil davlat paydo bo'ldi.")],
                ],
            ],
            'theory' => __("Ikki blok to'g'ridan to'g'ri jang qilmadi, lekin qurol, kosmos, mafkura va Koreya, Vyetnam, Afg'onistondagi urushlarda raqobatlashdi."),
            'formula' => null,
            'tasks' => [
                __('Yadro quroli urushni qanday cheklab turdi?'),
                __('SSSR parchalanishining uchta sababini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function decolonizationWorld(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1947', __('Hindiston va Pokiston'), __("Mahatma Gandi kuch ishlatmaslik yo'li bilan kurashgan.")],
                    ['1949', __('Xitoy Xalq Respublikasi'), __("Fuqarolar urushida kommunistlar g'alaba qildi.")],
                    ['1956', __('Suvaysh inqirozi'), __('Misr kanalni milliylashtirdi.')],
                    ['1960', __('Afrika yili'), __("17 davlat mustaqil bo'ldi.")],
                    ['1962', __('Jazoir'), __("Sakkiz yillik urushdan so'ng mustaqillik.")],
                    ['1975', __('Vyetnam'), __('Urush tugadi, mamlakat 1976-yilda birlashdi.')],
                    ['1994', __('Aparteid tugadi'), __("Nelson Mandela Janubiy Afrika prezidenti bo'ldi.")],
                ],
            ],
            'theory' => __("Ikkinchi jahon urushi mustamlakachi davlatlarni zaiflashtirdi. Sun'iy chegaralar va bir turdagi eksportga qaramlik yangi davlatlarda ko'p muammo qoldirdi."),
            'formula' => null,
            'tasks' => [
                __('Gandi va Mandela kurash usullarini solishtiring.'),
                __("“Osiyo yo'lbarslari” qanday rivojlandi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function globalWorld(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1992', __("O'zbekiston BMTda"), __("2-martda BMTga a'zo bo'ldi, 8-dekabrda Konstitutsiya qabul qilindi.")],
                    ['1993', __('Yevropa Ittifoqi'), __('Maastrixt shartnomasi kuchga kirdi; yevro 2002-yilda muomalada.')],
                    ['2001', __('11-sentabr va SHHT'), __('AQShda terror hujumi; Shanxay hamkorlik tashkiloti tuzildi.')],
                    ['2008', __('Moliyaviy inqiroz'), __('AQSh ipoteka bozoridan butun dunyoga yoyildi.')],
                    ['2015', __('Parij bitimi'), __('Isishni 2 °C dan past ushlash kelishuvi.')],
                    ['2016', __('Harakatlar strategiyasi arafasi'), __("O'zbekistonda yangi islohotlar davri; 2017-yildan Harakatlar strategiyasi.")],
                    ['2020', __('Pandemiya'), __("COVID-19 dunyo iqtisodi va ta'limini o'zgartirdi.")],
                    ['2023', __('Yangi tahrirdagi Konstitutsiya'), __("30-aprel referendumi: O'zbekiston — ijtimoiy davlat.")],
                ],
            ],
            'theory' => __("Globallashuv davlatlarni iqtisod, axborot va texnologiya orqali bog'laydi. U imkoniyat ham, xavf ham keltiradi: inqiroz, terror va iqlim o'zgarishi chegara bilmaydi."),
            'formula' => null,
            'tasks' => [
                __('Globallashuvning uchta foyda va zararini yozing.'),
                __("O'zbekiston qaysi xalqaro tashkilotlarga a'zo?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function timuridArmy(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Tuzilma'), ['seven' => __("Jangda: yetti qo'l"), 'ten' => __("O'nlik"), 'hundred' => __('Yuzlik')], 'seven'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'seven' => __("Qanotlarning old va yon himoyasi bor: dushman aylanib o'ta olmaydi. Ibn Arabshoh va Yazdiy bu tartibni tasvirlagan."),
                    'ten' => __("10 jangchi, boshlig'i — o'nboshi."),
                    'hundred' => __("10 ta o'nlik = 100 jangchi, boshlig'i — yuzboshi. Har o'nlik bitta qator."),
                ],
                'parts' => [
                    'hirovul' => [__('Hirovul'), __('Oldingi qism: jangni boshlaydi.')],
                    'qol' => [__("Qo'l (markaz)"), __("Asosiy kuch va qo'mondon bayrog'i.")],
                    'barongor' => [__("Barong'or"), __("O'ng qanot.")],
                    'juvongor' => [__("Juvong'or"), __('Chap qanot.')],
                    'qanbul' => [__('Qanbul'), __('Qanotni yon tomondan himoya qiladi.')],
                    'zaxira' => [__('Zaxira'), __('Hal qiluvchi paytda kiritiladi.')],
                    'boshi' => [__('Boshliq'), __('Bayroqli jangchi.')],
                ],
            ],
            'theory' => __("Qo'shin o'nlik tizimiga asoslangan: o'nlik, yuzlik, minglik (hazora), tuman (10 000 gacha). Amir Temur tartibga qanbul, ya'ni yon himoyani qo'shib, qanotlarni kuchaytirgan."),
            'formula' => null,
            'tasks' => [
                __('Nega zaxira alohida turadi?'),
                __('Bitta tumanda nechta yuzlik bor?'),
            ],
        ];
    }
}
