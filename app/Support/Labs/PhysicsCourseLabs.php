<?php

namespace App\Support\Labs;

/**
 * 7–11-sinf fizika darsligidagi hodisa, qonun va asboblarga oid laboratoriyalar.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait PhysicsCourseLabs
{
    /**
     * @return Lab
     */
    private static function physicsPhenomena(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Hodisa turi'), [
                    'mechanical' => __('Mexanik hodisa'),
                    'heat' => __('Issiqlik hodisasi'),
                    'electric' => __('Elektr hodisasi'),
                    'light' => __("Yorug'lik hodisasi"),
                    'sound' => __('Tovush hodisasi'),
                    'magnetic' => __('Magnit hodisasi'),
                ], 'mechanical'),
            ],
            'readouts' => ['branch' => __("Fizika bo'limi"), 'quantity' => __('Asosiy kattalik')],
            'labels' => [
                'branches' => [
                    'mechanical' => __('mexanika'),
                    'heat' => __('issiqlik fizikasi'),
                    'electric' => __('elektrodinamika'),
                    'light' => __('optika'),
                    'sound' => __('akustika'),
                    'magnetic' => __('magnetizm'),
                ],
                'quantities' => [
                    'mechanical' => __('tezlik, kuch'),
                    'heat' => __('temperatura'),
                    'electric' => __('zaryad, tok kuchi'),
                    'light' => __("yorug'lik tezligi"),
                    'sound' => __('chastota'),
                    'magnetic' => __('magnit induksiya'),
                ],
                'notes' => [
                    'mechanical' => __('Jismlar harakatlanadi: koptok sakraydi, mashina yuradi, daryo oqadi.'),
                    'heat' => __("Suv isiydi, qaynaydi va bug'lanadi: jismning issiqlik holati o'zgaradi."),
                    'electric' => __('Chaqmoq — bulut va yer orasidagi kuchli elektr zaryadsizlanishi.'),
                    'light' => __("Quyosh nuri yomg'ir tomchilarida ranglarga ajraladi va kamalak hosil bo'ladi."),
                    'sound' => __("Karnay havoni tebratadi, tebranish to'lqin bo'lib tarqaladi."),
                    'magnetic' => __("Magnit temir mixlarni tegmasdan o'ziga tortadi."),
                ],
            ],
            'theory' => __("Fizika — tabiat hodisalarining sabablari va qonunlarini o'rganuvchi fan. Hodisalar mexanik, issiqlik, elektr, magnit, yorug'lik va tovush hodisalariga ajratiladi."),
            'formula' => null,
            'tasks' => [__('Atrofingizdan har bir turga bittadan hodisa toping.'), __('Chaqmoqda qaysi hodisalar birga kuzatiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function siUnits(): array
    {
        return [
            'controls' => [
                self::choice('quantity', __('Fizik kattalik'), ['length' => __('Kesma uzunligi'), 'mass' => __('Massa'), 'time' => __('Vaqt')], 'length'),
                self::range('power', __("Old qo'shimcha darajasi"), -9, 9, 3, 3, ''),
                self::range('value', __('Son qiymati'), 1, 100, 1, 5, ''),
            ],
            'readouts' => ['shown' => __('Berilgan qiymat'), 'si' => __('SI birligida'), 'prefix' => __("Old qo'shimcha")],
            'labels' => [
                'prefixes' => [__('nano'), __('mikro'), __('milli'), __('asosiy birlik'), __('kilo'), __('mega'), __('giga')],
                'examples' => [
                    'length' => [
                        __('Molekula kattaligi'),
                        __('Bakteriya uzunligi'),
                        __('Qum donasi'),
                        __('Bolaning qadami'),
                        __('Mahalla uzunligi'),
                        __("Tog' tizmasi"),
                        __('Oygacha masofaning bir qismi'),
                    ],
                    'mass' => [
                        __('Hujayra massasi'),
                        __('Chang zarrasi'),
                        __('Qum zarrasining massasi'),
                        __("Qog'oz qisqich"),
                        __('Bir litr suv'),
                        __('Yengil avtomobil'),
                        __('Katta kema'),
                    ],
                    'time' => [
                        __("Yorug'lik 30 cm yo'l bosadi"),
                        __('Kamera chaqnashi'),
                        __('Pashsha qanot qoqishi'),
                        __('Yurakning bir urishi'),
                        __('17 daqiqa'),
                        __('11 yarim kun'),
                        __('32 yil'),
                    ],
                ],
            ],
            'theory' => __("Fizik kattalikni o'lchash — uni birlik bilan taqqoslash demakdir. SI tizimida uzunlik metrda, massa kilogrammda, vaqt sekundda o'lchanadi. Old qo'shimcha birlikni 10 ning darajasiga ko'paytiradi."),
            'formula' => '1 km = 10³ m, 1 mm = 10⁻³ m',
            'tasks' => [__('5 km necha metr ekanini toping va tekshiring.'), __('Nega gramm emas, kilogramm asosiy birlik hisoblanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function lengthAreaVolume(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("Nimani o'lchaymiz"), ['length' => __('Kesma uzunligi'), 'area' => __('Yuza'), 'volume' => __('Hajm')], 'length'),
                self::range('a', __('Uzunligi'), 1, 12, 0.1, 7.4, 'cm', ['mode' => ['length', 'area']]),
                self::range('b', __('Eni'), 1, 8, 1, 4, 'cm', ['mode' => ['area']]),
                self::range('stone', __('Tosh hajmi'), 10, 90, 10, 40, 'cm³', ['mode' => ['volume']]),
            ],
            'readouts' => ['result' => __("O'lchash natijasi"), 'tool' => __("O'lchov asbobi"), 'division' => __("Bo'linma qiymati")],
            'labels' => [
                'tools' => ['length' => __("chizg'ich"), 'area' => __('katakcha usuli'), 'volume' => __('menzurka')],
                'notes' => [
                    'length' => __("Jism uchini nol bo'linmaga qo'yib, ikkinchi uchi to'g'risidagi sonni o'qiymiz."),
                    'area' => __("Yuza — shaklga sig'adigan birlik kvadratlar soni."),
                    'volume' => __("Jism o'z hajmiga teng suvni siqib chiqaradi."),
                ],
            ],
            'theory' => __("Uzunlik chizg'ich bilan, to'g'ri to'rtburchak yuzasi tomonlar ko'paytmasi bilan topiladi. Noto'g'ri shaklli jism hajmi u siqib chiqargan suv hajmiga teng."),
            'formula' => 'S = a · b, V = V₂ − V₁',
            'tasks' => [__("Tosh suvga botganda sath necha bo'linmaga ko'tarildi?"), __("Tomonini ikki marta oshirib, yuza qanday o'zgarishini kuzating.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function timeErrors(): array
    {
        return [
            'controls' => [
                self::range('swings', __('Tebranishlar soni'), 1, 20, 1, 1, ''),
                self::button('again', __("Yana o'lchash")),
            ],
            'readouts' => ['last' => __("Oxirgi o'lchash"), 'mean' => __("O'rtacha davr"), 'error' => __("O'rtacha xatolik")],
            'labels' => [
                'good' => __("Ko'p tebranish sanalganda qo'l reaksiyasining xatosi bo'linib ketadi."),
                'poor' => __("Kam tebranishda qo'l reaksiyasi natijani sezilarli buzadi."),
            ],
            'theory' => __("Har qanday o'lchashda xatolik bo'ladi. Uni kamaytirish uchun ko'p tebranish vaqtini o'lchab, tebranishlar soniga bo'linadi va o'lchash bir necha marta takrorlanadi."),
            'formula' => 'T = t / N',
            'tasks' => [__('1 va 20 ta tebranishda nuqtalar tarqoqligini solishtiring.'), __("Nega yashil chiziq atrofida nuqtalar to'planadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function physicsExperiment(): array
    {
        return [
            'controls' => [
                self::choice('test', __('Laboratoriya ishi'), ['spring' => __("Prujina cho'zilishi"), 'pendulum' => __('Mayatnik davri'), 'heating' => __('Suvni isitish')], 'spring'),
                self::range('stage', __('Tajriba bosqichi'), 1, 5, 1, 1, ''),
                self::button('next', __('Keyingi bosqich')),
            ],
            'readouts' => ['stage' => __('Bajarilgan bosqich'), 'points' => __("O'lchangan nuqtalar")],
            'labels' => [
                'stages' => [__('Savol'), __('Faraz'), __("O'lchash"), __('Grafik chizish'), __('Xulosa')],
                'notes' => [
                    'spring' => [
                        __("Prujina uzayishi kuchga qanday bog'liq?"),
                        __('Kuch necha marta ortsa, uzayish ham shuncha marta ortadi.'),
                        __('Yuklarni birma-bir osib, uzayishni yozamiz.'),
                        __("Nuqtalar orqali to'g'ri chiziq o'tdi."),
                        __("Uzayish kuchga to'g'ri proporsional."),
                    ],
                    'pendulum' => [
                        __("Mayatnik davri ip uzunligiga bog'liqmi?"),
                        __("Ip uzunroq bo'lsa, mayatnik sekinroq tebranadi."),
                        __("Ip uzunligini o'zgartirib, davrni o'lchaymiz."),
                        __('Nuqtalar egri chiziq hosil qildi.'),
                        __('Ip 4 marta uzaysa, davr 2 marta ortadi.'),
                    ],
                    'heating' => [
                        __("Suv temperaturasi vaqt bo'yicha qanday o'zgaradi?"),
                        __('Bir xil alangada suv bir tekis isiydi.'),
                        __("Har daqiqada termometrni o'qiymiz."),
                        __("Grafik — qiya to'g'ri chiziq."),
                        __('Isish vaqtga proporsional, qaynashgacha.'),
                    ],
                ],
            ],
            'theory' => __("Tajriba savoldan boshlanadi. Keyin faraz aytiladi, o'lchashlar bajariladi, natijalar grafikka tushiriladi va xulosa chiqariladi."),
            'formula' => null,
            'tasks' => [__('Uchala tajribada grafik shaklini solishtiring.'), __('Nega nuqtalar chiziqqa aniq tushmaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function referenceFrame(): array
    {
        return [
            'controls' => [
                self::choice('frame', __('Sanoq jismi'), ['ground' => __('Yer'), 'train' => __('Vagon')], 'ground'),
                self::range('train', __('Poyezd tezligi'), 0, 20, 1, 8, 'm/s'),
                self::range('person', __('Odam tezligi'), -3, 3, 0.5, 1.5, 'm/s'),
            ],
            'readouts' => ['train' => __('Vagonga nisbatan'), 'ground' => __('Yerga nisbatan')],
            'labels' => [
                'notes' => [
                    'ground' => __("Yerdagi kuzatuvchi uchun poyezd va odam tezliklari qo'shiladi."),
                    'train' => __("Vagondagi yo'lovchi uchun vagon tinch, tashqaridagi daraxtlar harakatda."),
                ],
            ],
            'theory' => __("Mexanik harakat — jism vaziyatining boshqa jismga nisbatan o'zgarishi. Sanoq jismi, unga bog'langan koordinatalar va soat sanoq sistemasini tashkil qiladi."),
            'formula' => 'v = v₁ + v₂',
            'tasks' => [__('Odam yerga nisbatan tinch turishi uchun qanday yurishi kerak?'), __('Vagondan qaraganda daraxtlar qayoqqa harakat qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function pathDisplacement(): array
    {
        return [
            'controls' => [
                self::choice('route', __('Trayektoriya'), ['line' => __("To'g'ri chiziq"), 'corner' => __('Burilish'), 'zigzag' => __('Siniq chiziq'), 'circle' => __('Aylana')], 'corner'),
                self::range('progress', __('Harakat bosqichi'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi harakatlansin"), true),
            ],
            'readouts' => ['path' => __("Bosib o'tilgan yo'l"), 'shift' => __("Ko'chish moduli")],
            'labels' => [
                'path' => __("yo'l"),
                'shift' => __("ko'chish"),
                'notes' => [
                    'line' => __("Bir yo'nalishdagi to'g'ri chiziqli harakatda yo'l va ko'chish teng."),
                    'corner' => __("60 m va 80 m yurildi: yo'l 140 m, ko'chish esa 100 m."),
                    'zigzag' => __("Siniq yo'l ko'chishdan ancha uzun."),
                    'circle' => __("Aylana bo'ylab bir marta aylanib qaytgan jismning ko'chishi nolga teng."),
                ],
            ],
            'theory' => __("O'lchamlari hisobga olinmaydigan jism moddiy nuqta deyiladi. Trayektoriya — harakat chizig'i, yo'l — uning uzunligi, ko'chish — boshlang'ich va oxirgi vaziyatni tutashtiruvchi vektor."),
            'formula' => 's ≤ l',
            'tasks' => [__("Aylana to'liq o'tilganda ko'chish nechaga teng?"), __("Qachon yo'l ko'chishga teng bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function motionGraphs(): array
    {
        return [
            'controls' => [
                self::range('v1', __('1-bosqich tezligi'), -3, 6, 0.5, 3, 'm/s'),
                self::range('v2', __('2-bosqich tezligi'), -3, 6, 0.5, 0, 'm/s'),
                self::range('v3', __('3-bosqich tezligi'), -3, 6, 0.5, 5, 'm/s'),
                self::button('restart', __('Boshidan')),
            ],
            'readouts' => ['position' => __('Koordinata'), 'path' => __("Bosib o'tilgan yo'l"), 'average' => __("O'rtacha tezlik")],
            'labels' => [
                'stage' => __("Yo'l bosqichi"),
                'forward' => __("Jism oldinga ketmoqda: koordinata grafigi ko'tariladi."),
                'back' => __('Jism orqaga qaytmoqda: koordinata grafigi pasayadi.'),
                'stand' => __("Jism to'xtab turibdi: koordinata grafigi yotiq chiziq."),
            ],
            'theory' => __("Koordinata grafigining qiyaligi tezlikni ko'rsatadi: tik chiziq — katta tezlik, yotiq chiziq — to'xtash. Tezlik grafigi ostidagi yuza bosib o'tilgan yo'lga teng. O'rtacha tezlik butun yo'lning butun vaqtga nisbatidir."),
            'formula' => 'v = l / t',
            'tasks' => [__("Ikkinchi bosqich tezligini nol qilib, grafikni o'qing."), __("Manfiy tezlikda koordinata grafigi qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function angularVelocity(): array
    {
        return [
            'controls' => [
                self::range('radius', __('Nuqta radiusi'), 5, 45, 1, 25, 'cm'),
                self::range('frequency', __('Aylanish chastotasi'), 0.1, 1.5, 0.05, 0.3, 'Hz'),
            ],
            'readouts' => ['omega' => __('Burchak tezlik'), 'period' => __('Davr'), 'inner' => __('Yashil nuqta tezligi'), 'edge' => __('Chetki nuqta tezligi')],
            'labels' => ['note' => __("Ikkala nuqta bir vaqtda bir aylana chizadi, lekin chetdagisi uzunroq yo'l bosadi.")],
            'theory' => __("Diskning hamma nuqtalari bir xil burchak tezlik bilan aylanadi. Chiziqli tezlik esa markazdan uzoqlashgan sari ortadi va aylanaga urinma bo'ylab yo'naladi."),
            'formula' => 'v = ω · r, ω = 2π / T',
            'tasks' => [__("Nuqtani markazga yaqinlashtiring: qaysi tezlik o'zgarmaydi?"), __("Chastota ikki marta oshsa, davr qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function balanceScale(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Tortiladigan jism'), ['apple' => __('Olma'), 'book' => __('Kitob'), 'phone' => __('Telefon'), 'stone' => __('Tosh')], 'apple'),
                self::range('weights', __('Toshlar massasi'), 0, 1000, 10, 100, 'g'),
            ],
            'readouts' => ['weights' => __("Qo'yilgan toshlar"), 'state' => __('Tarozi holati'), 'mass' => __('Jism massasi')],
            'labels' => [
                'states' => [__("jism og'irroq"), __("toshlar og'irroq"), __('muvozanat')],
                'hint' => __("Pallalar tenglashguncha toshlar massasini o'zgartiring."),
                'done' => __('Muvozanat: jism massasi toshlar massasiga teng.'),
            ],
            'theory' => __("Massa — jism inertligining va tortishishining o'lchovi, SI da kilogrammda o'lchanadi. Tarozi muvozanatga kelganda jism massasi toshlar massasi yig'indisiga teng."),
            'formula' => 'm = m₁ + m₂ + …',
            'tasks' => [__('Har bir jismning massasini toping.'), __("Oyda shu tarozi boshqa natija ko'rsatadimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function forceAddition(): array
    {
        return [
            'controls' => [
                self::range('f1', __('Birinchi kuch'), 0, 10, 1, 6, 'N'),
                self::range('f2', __('Ikkinchi kuch'), 0, 10, 1, 4, 'N'),
                self::range('angle', __('Kuchlar orasidagi burchak'), 0, 180, 5, 0, '°'),
            ],
            'readouts' => ['result' => __("Teng ta'sir etuvchi"), 'direction' => __('F₁ ga nisbatan burchagi')],
            'labels' => [
                'same' => __("Bir tomonga yo'nalgan kuchlar qo'shiladi."),
                'opposite' => __("Qarama-qarshi kuchlar ayriladi, natija katta kuch tomonga yo'naladi."),
                'angled' => __("Teng ta'sir etuvchi — parallelogramm diagonali."),
            ],
            'theory' => __("Kuch — vektor kattalik: u son qiymati, yo'nalishi va qo'yilish nuqtasi bilan aniqlanadi. Bir nuqtaga qo'yilgan kuchlar parallelogramm qoidasi bo'yicha qo'shiladi."),
            'formula' => 'R² = F₁² + F₂² + 2F₁F₂cos α',
            'tasks' => [__("Qaysi burchakda teng ta'sir etuvchi eng katta bo'ladi?"), __("3 N va 4 N kuchlarni 90° burchakda qo'shing.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function gravityForce(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Osmon jismi'), ['earth' => __('Yer'), 'moon' => __('Oy'), 'mars' => __('Mars'), 'jupiter' => __('Yupiter')], 'earth'),
                self::range('mass', __('Yuk massasi'), 0.5, 10, 0.5, 5, 'kg'),
            ],
            'readouts' => ['g' => __('Erkin tushish tezlanishi'), 'force' => __("Og'irlik kuchi"), 'mass' => __('Jism massasi')],
            'labels' => [
                'notes' => [
                    'earth' => __("Yerda 1 kg massali jismga taxminan 9.8 N kuch ta'sir qiladi."),
                    'moon' => __('Oy Yerdan yengil, shuning uchun tortishi 6 marta kuchsiz.'),
                    'mars' => __('Marsda jismlar Yerdagidan 2.6 marta kuchsizroq tortiladi.'),
                    'jupiter' => __('Yupiterning massasi juda katta, tortishi Yerdagidan 2.5 marta kuchli.'),
                ],
            ],
            'theory' => __("Og'irlik kuchi — sayyoraning jismni o'ziga tortish kuchi. U jism massasiga va erkin tushish tezlanishiga proporsional. Massa hamma joyda bir xil, og'irlik kuchi esa turlicha."),
            'formula' => 'F = m · g',
            'tasks' => [__("Oyda og'irlik kuchi Yerdagidan necha marta kichik?"), __('Qaysi joyda sharcha eng tez tushadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function atmosphericPressure(): array
    {
        return [
            'controls' => [
                self::range('altitude', __('Dengiz sathidan balandlik'), 0, 9, 0.1, 0, 'km'),
                self::choice('liquid', __('Naychadagi suyuqlik'), ['mercury' => __('Simob'), 'water' => __('Suv')], 'mercury'),
            ],
            'readouts' => ['pressure' => __('Atmosfera bosimi'), 'mercury' => __("Simob ustuni bo'yicha"), 'column' => __('Ustun balandligi')],
            'labels' => [
                'altitude' => __('Balandlik'),
                'water' => __("Suv simobdan 13.6 marta yengil, shuning uchun ustun 10 metrga yaqin bo'ladi."),
                'high' => __('Balandda havo siyrak: nafas olish qiyin, suv past temperaturada qaynaydi.'),
                'sea' => __("Naycha tepasidagi bo'shliqda havo yo'q — Torrichelli bo'shlig'i."),
            ],
            'theory' => __("Havoning og'irligi atmosfera bosimini hosil qiladi. Torrichelli naychasida simob ustuni og'irligi havo bosimi bilan muvozanatlashadi: dengiz sathida u 760 mm."),
            'formula' => 'p = ρ · g · h',
            'tasks' => [__('Qaysi balandlikda bosim ikki marta kamayadi?'), __("Suv olinsa, naycha necha metr bo'lishi kerak?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function manometerPump(): array
    {
        return [
            'controls' => [
                self::choice('device', __('Qurilma'), ['manometer' => __('Manometr'), 'pump' => __('Nasos')], 'manometer'),
                self::range('pressure', __('Ortiqcha bosim'), -4, 5, 0.1, 2, 'kPa', ['device' => ['manometer']]),
                self::range('pace', __('Ish tezligi'), 0.3, 2, 0.1, 1, '×', ['device' => ['pump']]),
            ],
            'readouts' => ['main' => __('Bosim'), 'second' => __('Sathlar farqi yoki suv')],
            'labels' => [
                'over' => __('Balondagi bosim atmosfera bosimidan katta: suyuqlik ochiq tirsakka siqib chiqarildi.'),
                'under' => __('Balonda siyraklanish: atmosfera suyuqlikni balon tomonga itaradi.'),
                'equal' => __('Bosimlar teng, sathlar bir xil.'),
                'up' => __("Porshen ko'tarilmoqda: pastki klapan ochiq, suv silindrga kiradi."),
                'down' => __("Porshen tushmoqda: pastki klapan yopiq, suv porshen ustiga o'tadi."),
            ],
            'theory' => __("Suyuqlikli manometr tirsaklaridagi sathlar farqi bosimlar farqini ko'rsatadi. Porshenli nasosda porshen ko'tarilganda ostida bosim kamayadi va suvni atmosfera bosimi yuqoriga haydaydi."),
            'formula' => 'Δp = ρ · g · h',
            'tasks' => [__("Bosim 2 kPa oshsa, sathlar farqi necha santimetr bo'ladi?"), __('Porshen tushayotganda qaysi klapan ochiq?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function mechanicalWork(): array
    {
        return [
            'controls' => [
                self::range('force', __('Kuch'), 10, 100, 5, 50, 'N'),
                self::range('distance', __("Ko'chish masofasi"), 1, 10, 0.5, 6, 'm'),
                self::range('angle', __("Kuch va ko'chish burchagi"), 0, 180, 5, 30, '°'),
            ],
            'readouts' => ['work' => __('Bajarilgan ish'), 'part' => __("Harakat yo'nalishidagi kuch"), 'sign' => __('Ish ishorasi')],
            'labels' => [
                'signs' => [__('musbat'), __('nolga teng'), __('manfiy')],
                'notes' => [
                    __('Kuch harakatga yordam bermoqda.'),
                    __("Kuch ko'chishga perpendikulyar: ish bajarilmaydi."),
                    __('Kuch harakatga qarshi, masalan ishqalanish kuchi.'),
                ],
            ],
            'theory' => __("Mexanik ish kuch, ko'chish va ular orasidagi burchak kosinusi ko'paytmasiga teng. Harakatga yordam bergan kuch musbat, to'sqinlik qilgani manfiy ish bajaradi."),
            'formula' => 'A = F · s · cos α',
            'tasks' => [__('Qaysi burchakda kuch ish bajarmaydi?'), __("50 N kuch 4 m yo'lda qancha ish bajaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function powerCranes(): array
    {
        return [
            'controls' => [
                self::range('mass', __("Ko'tarilayotgan yuk"), 50, 500, 50, 200, 'kg'),
                self::range('height', __("Ko'tarish balandligi"), 5, 30, 1, 15, 'm'),
                self::range('time1', __('1-kran vaqti'), 5, 40, 1, 10, 's'),
                self::range('time2', __('2-kran vaqti'), 5, 40, 1, 25, 's'),
            ],
            'readouts' => ['work' => __('Har bir kran ishi'), 'first' => __('1-kran quvvati'), 'second' => __('2-kran quvvati')],
            'labels' => [
                'same' => __('Vaqt bir xil — quvvat ham bir xil.'),
                'first' => __('1-kran shu ishni tezroq bajardi, demak u quvvatliroq.'),
                'second' => __('2-kran shu ishni tezroq bajardi, demak u quvvatliroq.'),
            ],
            'theory' => __("Quvvat ishning bajarilish tezligini ko'rsatadi va bajarilgan ishning vaqtga nisbatiga teng. Birligi — vatt: 1 W = 1 J/s."),
            'formula' => 'N = A / t',
            'tasks' => [__("Vaqtni ikki marta kamaytiring: quvvat qanday o'zgaradi?"), __('Ikkala kran bajargan ish farq qiladimi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function kineticPotential(): array
    {
        return [
            'controls' => [
                self::range('mass', __('Dron massasi'), 0.5, 8, 0.5, 3, 'kg'),
                self::range('height', __('Uchish balandligi'), 0, 50, 1, 25, 'm'),
                self::range('speed', __('Uchish tezligi'), 0, 25, 1, 12, 'm/s'),
            ],
            'readouts' => ['potential' => __('Potensial energiya'), 'kinetic' => __('Kinetik energiya'), 'total' => __("To'liq mexanik energiya")],
            'labels' => [
                'titles' => [__('Potensial energiya kattaroq'), __('Kinetik energiya kattaroq')],
                'still' => __('Dron osilib turibdi: kinetik energiya nolga teng.'),
                'note' => __("Potensial energiya balandlikka, kinetik energiya tezlik kvadratiga bog'liq."),
            ],
            'theory' => __("Harakatlanayotgan jism kinetik energiyaga, Yerdan ko'tarilgan jism potensial energiyaga ega. Tezlik ikki marta oshsa, kinetik energiya to'rt marta ortadi."),
            'formula' => 'Eₖ = mv² / 2, Eₚ = mgh',
            'tasks' => [__('Tezlikni ikki marta oshirib, energiya ustunini kuzating.'), __('Qaysi balandlik va tezlikda energiyalar tenglashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function matterParticles(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Sharcha metali'), ['steel' => __("Po'lat"), 'copper' => __('Mis'), 'aluminium' => __('Alyuminiy')], 'steel'),
                self::range('temperature', __('Sharcha temperaturasi'), 20, 600, 10, 20, '°C'),
            ],
            'readouts' => ['diameter' => __('Sharcha diametri'), 'ring' => __('Halqa diametri'), 'passes' => __("Halqadan o'tadimi")],
            'labels' => [
                'yes' => __("o'tadi"),
                'no' => __("o'tmaydi"),
                'cold' => __("Sharcha halqadan o'tmoqda"),
                'hot' => __('Sharcha kengaydi'),
                'note' => __('Lupada: temperatura oshsa, zarrachalar kuchliroq tebranadi va oralari kengayadi.'),
            ],
            'theory' => __("Hamma moddalar atom va molekulalardan tuzilgan. Zarrachalar orasida bo'shliq bor, ular to'xtovsiz harakat qiladi. Qizdirilganda zarrachalarning o'zi emas, ular orasidagi masofa ortadi."),
            'formula' => 'Δd = d₀ · α · Δt',
            'tasks' => [__("Qaysi metall birinchi bo'lib halqadan o'tmay qoladi?"), __("Sharcha soviganda nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function thermometer(): array
    {
        return [
            'controls' => [
                self::range('celsius', __("Selsiy bo'yicha temperatura"), -273, 200, 1, 20, '°C'),
            ],
            'readouts' => ['celsius' => __('Selsiy'), 'kelvin' => __('Kelvin'), 'fahrenheit' => __('Farangeyt')],
            'labels' => [
                'marks' => [
                    __("Absolyut nol: molekulalarning issiqlik harakati to'xtaydi."),
                    __('Suyuq azot qaynaydi.'),
                    __('Yerdagi eng past temperatura (Antarktida).'),
                    __('Muz eriydi.'),
                    __("Sog'lom odam tanasi."),
                    __('Suv qaynaydi.'),
                    __('Pech ichidagi non.'),
                ],
            ],
            'theory' => __("Temperatura jismning isitilganlik darajasini ko'rsatadi. Selsiy shkalasida muz 0 °C da eriydi, suv 100 °C da qaynaydi. Kelvin shkalasi absolyut noldan boshlanadi."),
            'formula' => 'T = t + 273, t°F = 1.8 · t + 32',
            'tasks' => [__('Tana temperaturasini uch shkalada yozing.'), __('Qaysi temperaturada Selsiy va Farangeyt sonlari teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function internalEnergyWays(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Usul'), ['heat' => __('Alangada isitish'), 'hammer' => __("Bolg'alash"), 'rub' => __('Ishqalash'), 'bend' => __('Egib-bukish')], 'heat'),
                self::range('mass', __('Jism massasi'), 0.1, 1, 0.05, 0.3, 'kg'),
                self::button('act', __("Ta'sir qilish")),
            ],
            'readouts' => ['temperature' => __('Jism temperaturasi'), 'growth' => __('Ichki energiya ortishi'), 'way' => __('Tenglama')],
            'labels' => [
                'notes' => [
                    'heat' => __('Alanga molekulalari jismga issiqlik beradi — bu issiqlik uzatish.'),
                    'hammer' => __("Bolg'aning mexanik energiyasi molekulalar harakatiga aylanadi."),
                    'rub' => __('Ishqalanish kuchi ish bajaradi va sirtni isitadi.'),
                    'bend' => __('Simni qayta-qayta egsangiz, egilgan joyi qiziydi.'),
                ],
            ],
            'theory' => __("Ichki energiya — jism molekulalarining kinetik va o'zaro ta'sir energiyalari yig'indisi. Uni ikki usulda oshirish mumkin: issiqlik berish yoki jism ustida ish bajarish."),
            'formula' => 'ΔU = Q, ΔU = A',
            'tasks' => [__('Sovuqda kaftlar nega ishqalanadi?'), __("Massani oshiring: isish tezligi qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function specificHeat(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi modda'), ['water' => __('Suv'), 'oil' => __("Yog'"), 'aluminium' => __('Alyuminiy'), 'iron' => __('Temir'), 'lead' => __("Qo'rg'oshin")], 'water'),
                self::choice('second', __('Ikkinchi modda'), ['water' => __('Suv'), 'oil' => __("Yog'"), 'aluminium' => __('Alyuminiy'), 'iron' => __('Temir'), 'lead' => __("Qo'rg'oshin")], 'iron'),
                self::range('mass', __('Har birining massasi'), 0.1, 2, 0.1, 0.5, 'kg'),
            ],
            'readouts' => ['energy' => __('Har biriga berilgan issiqlik'), 'one' => __('1-modda temperaturasi'), 'two' => __('2-modda temperaturasi')],
            'labels' => ['same' => __('Bir xil moddalar bir xil isiydi.'), 'note' => __("Sig'imi kichik modda shu issiqlikdan ko'proq isiydi.")],
            'theory' => __("Solishtirma issiqlik sig'imi 1 kg moddani 1 °C ga isitish uchun kerak bo'lgan issiqlikni ko'rsatadi. Suvning sig'imi juda katta — 4200 J/(kg·°C), shuning uchun u sekin isiydi va sekin soviydi."),
            'formula' => 'Q = c · m · (t₂ − t₁)',
            'tasks' => [__('Suv va temirni solishtiring: qaysi biri necha marta tez isiydi?'), __('Nega isitish quvurlarida suv ishlatiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fuelHeat(): array
    {
        return [
            'controls' => [
                self::choice('fuel', __("Yoqilg'i turi"), ['wood' => __("O'tin"), 'coal' => __("Ko'mir"), 'petrol' => __('Benzin'), 'gas' => __('Tabiiy gaz'), 'hydrogen' => __('Vodorod')], 'wood'),
                self::range('mass', __("Yoqilg'i massasi"), 5, 200, 5, 50, 'g'),
                self::range('water', __('Suv massasi'), 1, 5, 0.5, 2, 'kg'),
                self::range('share', __('Foydali ulush'), 10, 100, 5, 50, '%'),
            ],
            'readouts' => ['heat' => __('Ajralgan issiqlik'), 'useful' => __('Suvga berilgan qismi'), 'water' => __('Suvning oxirgi temperaturasi')],
            'labels' => [
                'short' => ['wood' => __("O'tin"), 'coal' => __("Ko'mir"), 'petrol' => __('Benzin'), 'gas' => __('Gaz'), 'hydrogen' => 'H₂'],
                'boils' => __('Issiqlik yetarli: suv qaynadi.'),
                'note' => __('Ajralgan issiqlikning bir qismi atrofga tarqaldi.'),
            ],
            'theory' => __("Solishtirma yonish issiqligi 1 kg yoqilg'i to'la yonganda ajraladigan issiqlikni ko'rsatadi. Issiqlikning bir qismi foydali ishga, qolgani idish va havoni isitishga ketadi."),
            'formula' => 'Q = q · m',
            'tasks' => [__("2 litr suvni qaynatish uchun qancha o'tin kerak?"), __("Qaysi yoqilg'i eng ko'p issiqlik beradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function crystalAmorphous(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Jism'), ['salt' => __('Osh tuzi'), 'ice' => __('Muz'), 'glass' => __('Shisha'), 'resin' => __('Smola')], 'salt'),
                self::range('temperature', __('Jism temperaturasi'), -40, 1000, 10, 20, '°C'),
            ],
            'readouts' => ['order' => __('Zarrachalar joylashuvi'), 'melting' => __('Erish temperaturasi'), 'state' => __('Jismning holati')],
            'labels' => [
                'ordered' => __('tartibli'),
                'chaotic' => __('tartibsiz'),
                'absent' => __("aniq qiymat yo'q"),
                'liquid' => __('suyuq'),
                'soft' => __('yumshagan'),
                'solid' => __('qattiq jism'),
                'crystal' => __('Kristall erish nuqtasigacha qattiq qoladi, keyin panjara buziladi.'),
                'amorphous' => __('Amorf jism qizdirilganda asta-sekin yumshab, suyuqlanadi.'),
            ],
            'theory' => __('Kristallda zarrachalar tartibli panjara hosil qiladi va aniq erish temperaturasi bor. Amorf jismda zarrachalar tartibsiz joylashgan, u aniq erish nuqtasiga ega emas.'),
            'formula' => null,
            'tasks' => [__('Tuz va shisha grafiklarini solishtiring.'), __("Muz 0 °C dan yuqorida qanday ko'rinadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function meltingFreezing(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Modda'), ['ice' => __('Muz'), 'tin' => __('Qalay'), 'lead' => __("Qo'rg'oshin"), 'iron' => __('Temir')], 'ice'),
                self::range('mass', __('Modda massasi'), 0.5, 5, 0.5, 1, 'kg'),
                self::range('progress', __('Jarayon bosqichi'), 0, 100, 1, 0, '%'),
                self::toggle('cooling', __('Sovitish (qotish)'), false),
            ],
            'readouts' => ['temperature' => __('Modda temperaturasi'), 'liquid' => __('Suyuq qismi'), 'fusion' => __('Erishga ketgan issiqlik')],
            'labels' => [
                'solid' => __('Qattiq holat: issiqlik temperaturani oshiradi.'),
                'melting' => __("Erish: temperatura o'zgarmaydi, panjara buziladi."),
                'freezing' => __("Qotish: temperatura o'zgarmaydi, issiqlik ajraladi."),
                'liquid' => __("Hammasi suyuq: temperatura yana o'zgaradi."),
            ],
            'theory' => __("Kristall jism eriyotganda temperaturasi o'zgarmaydi: berilgan issiqlik panjarani buzishga sarflanadi. 1 kg moddani eritish uchun ketgan issiqlik solishtirma erish issiqligi deyiladi. Qotishda shuncha issiqlik ajraladi."),
            'formula' => 'Q = λ · m',
            'tasks' => [__('Grafikning yotiq qismida modda qanday holatda?'), __("Qaysi moddani eritish uchun eng ko'p issiqlik kerak?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function evaporation(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Suyuqlik temperaturasi'), 0, 90, 1, 25, '°C'),
                self::range('wind', __('Shamol'), 0, 3, 1, 0, '', ['closed' => [false]]),
                self::toggle('closed', __("Idish qopqog'i yopiq"), false),
            ],
            'readouts' => ['rate' => __("Bug'lanish tezligi"), 'vapor' => __("Suv ustidagi bug'"), 'left' => __('Qolgan suyuqlik')],
            'labels' => [
                'balance' => __('muvozanat'),
                'saturated' => __("to'yingan"),
                'unsaturated' => __("to'yinmagan"),
                'openTitle' => __('Ochiq idish'),
                'closedTitle' => __('Yopiq idish'),
                'open' => __('Molekulalar uchib ketadi: suyuqlik kamayadi va soviydi.'),
                'closed' => __("Bug'lanish va kondensatsiya tenglashganda bug' to'yingan bo'ladi."),
            ],
            'theory' => __("Bug'lanish suyuqlik sirtidan har qanday temperaturada bo'ladi: eng tez molekulalar uchib chiqadi. Yopiq idishda qancha molekula chiqsa, shuncha qaytadigan muvozanat o'rnatiladi — bug' to'yinadi."),
            'formula' => 'Q = r · m',
            'tasks' => [__('Kir qachon tez quriydi? Uch omilni ayting.'), __("Yopiq idishni isiting: bug' miqdori qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function boiling(): array
    {
        return [
            'controls' => [
                self::range('pressure', __('Tashqi bosim'), 20, 300, 5, 100, 'kPa'),
                self::range('power', __('Isitish quvvati'), 200, 2000, 100, 1000, 'W'),
                self::button('again', __('Sovuq suv quyish')),
            ],
            'readouts' => ['boiling' => __('Qaynash temperaturasi'), 'temperature' => __('Suv temperaturasi'), 'steam' => __("Bug'ga aylangan suv")],
            'labels' => [
                'mountain' => __("Tog'dagidek past bosim: suv 100 °C dan pastda qaynaydi."),
                'cooker' => __('Bosim qozonidagidek yuqori bosim: suv 100 °C dan yuqorida qaynaydi.'),
                'normal' => __('Odatdagi atmosfera bosimida suv 100 °C ga yaqin qaynaydi.'),
            ],
            'theory' => __("Qaynashda bug' pufakchalari suyuqlikning butun hajmida hosil bo'ladi. Qaynash boshlanishi uchun to'yingan bug' bosimi tashqi bosimga teng bo'lishi kerak. Qaynash paytida temperatura o'zgarmaydi."),
            'formula' => 'Q = r · m, r = 2.26 MJ/kg',
            'tasks' => [__("Tog'da go'sht nega uzoq pishadi?"), __("Quvvatni oshirsangiz, qaynayotgan suv issiqroq bo'ladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function electroscope(): array
    {
        return [
            'controls' => [
                self::choice('rod', __('Tayoqcha'), ['glass' => __('Shisha (ipakka ishqalangan)'), 'ebonite' => __('Ebonit (junga ishqalangan)')], 'glass'),
                self::choice('mode', __('Tajriba usuli'), ['near' => __('Tayoqchani yaqinlashtirish'), 'touch' => __('Tekkizish')], 'near'),
                self::range('charge', __('Tayoqcha zaryadi'), 1, 10, 1, 6, 'nC'),
                self::button('ground', __('Yerga ulash')),
            ],
            'readouts' => ['rod' => __('Tayoqcha zaryadi'), 'left' => __('Elektroskopda qolgan zaryad'), 'leaves' => __('Barglar')],
            'labels' => [
                'open' => __('ochilgan'),
                'closed' => __('osilib turibdi'),
                'touchTitle' => __('Tekkizib elektrlash'),
                'nearTitle' => __("Ta'sir orqali elektrlash"),
                'notes' => [
                    'near' => __("Zaryad o'tmaydi: elektronlar faqat siljiydi, tayoqcha ketsa barglar yopiladi."),
                    'touch' => __("Zaryadning bir qismi elektroskopga o'tadi va unda qoladi."),
                ],
            ],
            'theory' => __("Ishqalanganda elektronlar bir jismdan ikkinchisiga o'tadi: biri musbat, ikkinchisi manfiy zaryadlanadi. Elektroskop barglari bir xil zaryadlanib, bir-biridan itariladi."),
            'formula' => null,
            'tasks' => [__('Tayoqcha uzoqlashganda barglar qaysi rejimda ochiq qoladi?'), __("Zaryadni oshirsangiz, barglar burchagi qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function conductorsInsulators(): array
    {
        return [
            'controls' => [
                self::choice('material', __('Tekshirilayotgan modda'), [
                    'copper' => __('Mis'),
                    'iron' => __('Temir'),
                    'graphite' => __('Grafit'),
                    'water' => __('Tuzli suv'),
                    'glass' => __('Shisha'),
                    'rubber' => __('Rezina'),
                    'wood' => __("Quruq yog'och"),
                ], 'copper'),
                self::range('voltage', __('Batareya kuchlanishi'), 1, 12, 1, 9, 'V'),
            ],
            'readouts' => ['type' => __('Modda turi'), 'lamp' => __('Lampochka'), 'carriers' => __('Erkin zaryadlar')],
            'labels' => [
                'conductor' => __("o'tkazgich"),
                'insulator' => __('dielektrik'),
                'on' => __('yonadi'),
                'off' => __('yonmaydi'),
                'carriers' => [
                    'copper' => __('elektronlar'),
                    'iron' => __('elektronlar'),
                    'graphite' => __('elektronlar'),
                    'water' => __('ionlar'),
                    'glass' => __("yo'q"),
                    'rubber' => __("yo'q"),
                    'wood' => __("deyarli yo'q"),
                ],
                'notes' => [
                    'copper' => __("Mis — eng yaxshi o'tkazgichlardan biri, simlar undan yasaladi."),
                    'iron' => __("Temir tokni misdan bir necha marta yomonroq o'tkazadi."),
                    'graphite' => __("Qalam grafiti metall emas, lekin tokni o'tkazadi."),
                    'water' => __('Tuzli suvda tokni ionlar tashiydi.'),
                    'glass' => __('Shishadan izolyatorlar yasaladi.'),
                    'rubber' => __("Rezina simlarni qoplash va qo'lqop uchun ishlatiladi."),
                    'wood' => __("Quruq yog'och tok o'tkazmaydi, ho'li esa o'tkazishi mumkin."),
                ],
            ],
            'theory' => __("O'tkazgichda erkin zaryadlar bor va ular maydon ta'sirida ko'chadi. Dielektrikda elektronlar atomlarga bog'langan, shuning uchun tok o'tmaydi."),
            'formula' => null,
            'tasks' => [__("Uch o'tkazgich va uch dielektrikni ajrating."), __('Nega sim rezina bilan qoplanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electricCurrent(): array
    {
        return [
            'controls' => [
                self::choice('source', __('Tok manbai'), ['battery' => __('Batareya'), 'solar' => __('Quyosh paneli'), 'generator' => __('Generator'), 'thermo' => __('Termoelement')], 'battery'),
                self::range('voltage', __('Manba kuchlanishi'), 0, 12, 1, 6, 'V'),
                self::toggle('closed', __('Kalit ulangan'), true),
            ],
            'readouts' => ['state' => __('Zanjirda tok'), 'drift' => __('Elektronlar siljish tezligi'), 'energy' => __('Energiya aylanishi')],
            'labels' => [
                'flowing' => __('tok bor'),
                'none' => __("yo'q"),
                'energy' => [
                    'battery' => __('kimyoviy → elektr'),
                    'solar' => __("yorug'lik → elektr"),
                    'generator' => __('mexanik → elektr'),
                    'thermo' => __('issiqlik → elektr'),
                ],
                'notes' => [
                    'battery' => __('Batareyada kimyoviy reaksiya zaryadlarni qutblarga ajratadi.'),
                    'solar' => __("Quyosh nuri yarimo'tkazgichda zaryadlarni ajratadi."),
                    'generator' => __("Generator rotorini suv, bug' yoki shamol aylantiradi."),
                    'thermo' => __("Ikki xil metall kavshari qizdirilganda tok hosil bo'ladi."),
                ],
            ],
            'theory' => __("Elektr toki — zaryadlangan zarralarning tartibli harakati. Tok bo'lishi uchun erkin zaryadlar, elektr maydon va berk zanjir kerak. Maydonni tok manbai hosil qiladi. Tok yo'nalishi musbat zaryad harakati yo'nalishi deb olinadi."),
            'formula' => 'I = q / t',
            'tasks' => [__("Kalit uzilganda elektronlar to'xtaydimi?"), __('Har bir manbada qaysi energiya elektr energiyasiga aylanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function circuitElements(): array
    {
        return [
            'controls' => [
                self::choice('element', __('Zanjir elementi'), [
                    'battery' => __('Tok manbai'),
                    'key' => __('Kalit'),
                    'lamp' => __('Lampochka'),
                    'resistor' => __('Rezistor'),
                    'bell' => __("Qo'ng'iroq"),
                    'fuse' => __('Saqlagich'),
                ], 'battery'),
                self::toggle('closed', __('Zanjir ulangan'), true),
            ],
            'readouts' => ['name' => __('Tanlangan element'), 'use' => __('Vazifasi'), 'state' => __('Zanjir holati')],
            'labels' => [
                'on' => __('berk, tok bor'),
                'off' => __("ochiq, tok yo'q"),
                'uses' => [
                    'battery' => __('maydon hosil qiladi'),
                    'key' => __('zanjirni ulaydi va uzadi'),
                    'lamp' => __("yorug'lik beradi"),
                    'resistor' => __('tokni cheklaydi'),
                    'bell' => __('tovush chiqaradi'),
                    'fuse' => __('zanjirni himoyalaydi'),
                ],
                'notes' => [
                    'battery' => __("Uzun ingichka chiziq — musbat, qisqa yo'g'on chiziq — manfiy qutb."),
                    'key' => __("Kalit ochiq bo'lsa, zanjirda tok bo'lmaydi."),
                    'lamp' => __('Tok lampochka tolasini qizdiradi va u nur sochadi.'),
                    'resistor' => __("Rezistor ma'lum qarshilikka ega."),
                    'bell' => __("Elektromagnit bolg'achani tortib, qo'ng'iroqni chaladi."),
                    'fuse' => __('Tok haddan oshsa, saqlagich simi erib, zanjirni uzadi.'),
                ],
            ],
            'theory' => __("Elektr zanjiri tok manbai, iste'molchi, kalit va ulovchi simlardan iborat. Sxemada har bir element shartli belgi bilan ko'rsatiladi. Zanjir berk bo'lgandagina tok o'tadi."),
            'formula' => null,
            'tasks' => [__('Belgilarni daftarga chizing.'), __("Saqlagich kuysa, zanjirda nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function ammeterVoltmeter(): array
    {
        return [
            'controls' => [
                self::choice('meter', __("O'lchov asbobi"), ['ammeter' => __('Ampermetr'), 'voltmeter' => __('Voltmetr')], 'ammeter'),
                self::range('voltage', __('Manba kuchlanishi'), 0, 15, 0.5, 6, 'V'),
                self::range('resistance', __('Zanjir qarshiligi'), 5, 50, 1, 5, 'Ω'),
            ],
            'readouts' => ['current' => __('Tok kuchi'), 'voltage' => __('Kuchlanish'), 'charge' => __("1 daqiqada o'tgan zaryad")],
            'labels' => [
                'notes' => [
                    'ammeter' => __("Ampermetr orqali butun tok o'tadi, uning qarshiligi juda kichik."),
                    'voltmeter' => __("Voltmetr qarshiligi juda katta, u orqali deyarli tok o'tmaydi."),
                ],
            ],
            'theory' => __("Tok kuchi 1 sekundda o'tgan zaryadni ko'rsatadi va ampermetr bilan o'lchanadi: u ketma-ket ulanadi. Kuchlanish 1 C zaryadni ko'chirishda bajarilgan ishni ko'rsatadi va voltmetr bilan o'lchanadi: u parallel ulanadi."),
            'formula' => 'I = q / t, U = A / q',
            'tasks' => [__("Bir daqiqada qancha zaryad o'tishini toping."), __("Ampermetrni batareyaga to'g'ridan-to'g'ri ulasa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function wireResistance(): array
    {
        return [
            'controls' => [
                self::choice('material', __('Sim materiali'), ['copper' => __('Mis'), 'aluminium' => __('Alyuminiy'), 'iron' => __('Temir'), 'nichrome' => __('Nixrom')], 'nichrome'),
                self::range('length', __('Sim uzunligi'), 1, 100, 1, 20, 'm'),
                self::range('area', __('Kesim yuzasi'), 0.1, 4, 0.1, 1, 'mm²'),
            ],
            'readouts' => ['resistance' => __('Sim qarshiligi'), 'rho' => __('Solishtirma qarshilik'), 'current' => __('Lampadagi tok')],
            'labels' => ['note' => __("Uzun va ingichka simda elektronlar ionlarga ko'proq uriladi, qarshilik ortadi.")],
            'theory' => __("O'tkazgich qarshiligi uning uzunligiga to'g'ri, ko'ndalang kesim yuzasiga teskari proporsional va materialiga bog'liq. Reostat ishlaydigan sim uzunligini o'zgartirib, tok kuchini rostlaydi."),
            'formula' => 'R = ρ · l / S',
            'tasks' => [__('Uzunlikni 2 marta, kesimni ham 2 marta oshiring.'), __('Nega isitgich spirali nixromdan yasaladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function ohmLaw(): array
    {
        return [
            'controls' => [
                self::range('voltage', __('Zanjir qismidagi kuchlanish'), 0, 24, 0.5, 12, 'V'),
                self::range('resistance', __('Zanjir qismi qarshiligi'), 5, 50, 1, 10, 'Ω'),
            ],
            'readouts' => ['current' => __('Tok kuchi'), 'voltage' => __('Kuchlanish'), 'resistance' => __('Qarshilik')],
            'labels' => ['note' => __("Kuchlanish elektronlarni haydaydi, tor joy — qarshilik ularga to'sqinlik qiladi.")],
            'theory' => __("Zanjir qismidagi tok kuchi uning uchlaridagi kuchlanishga to'g'ri, qarshiligiga teskari proporsional. Grafikning qiyaligi qarshilik kichik bo'lganda tikroq."),
            'formula' => 'I = U / R',
            'tasks' => [__("12 V va 4 A bo'lsa, qarshilik nechaga teng?"), __('Kuchlanishni 2 marta oshirib, tokni tekshiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electricSafety(): array
    {
        return [
            'controls' => [
                self::choice('hand', __('Himoya holati'), ['dry' => __("Quruq qo'l"), 'wet' => __("Ho'l qo'l"), 'boots' => __("Rezina etik va qo'lqop")], 'dry'),
                self::range('voltage', __('Tarmoq kuchlanishi'), 5, 380, 5, 220, 'V'),
                self::toggle('guard', __("Himoya o'chirgichi bor"), false),
            ],
            'readouts' => ['resistance' => __('Tana qarshiligi'), 'current' => __("Tanadan o'tadigan tok"), 'danger' => __('Xavf darajasi')],
            'labels' => [
                'cut' => __('uzildi'),
                'guard' => __("Himoya o'chirgichi"),
                'levels' => [__('sezilmaydi'), __('sezilarli'), __('xavfli'), __('hayot uchun xavfli')],
                'saved' => __('Himoya qurilmasi zanjirni soniyaning ulushida uzdi.'),
                'notes' => [
                    __('Tok juda kichik, tana uni sezmaydi.'),
                    __("Sanchiq seziladi: qo'lni darhol torting."),
                    __("Mushaklar tortishib, simni qo'yib yubora olmaslik mumkin."),
                    __("Yurak va nafas to'xtashi mumkin. Avval tokni uzing, keyin yordam chaqiring."),
                ],
            ],
            'theory' => __("Odam uchun 10 mA dan katta tok xavfli, 50 mA dan kattasi o'limga olib kelishi mumkin. Ho'l teri qarshiligi quruq teridan o'n martadan ko'proq kichik. Himoya qurilmasi sizish tokini sezib, zanjirni darhol uzadi."),
            'formula' => 'I = U / R',
            'tasks' => [__("Nega 220 V da ho'l qo'l bilan ishlash taqiqlanadi?"), __('Tok urgan odamga yordam berishdan oldin nima qilish kerak?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function permanentMagnets(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Tajriba'), ['attract' => __('Har xil qutblar'), 'repel' => __('Bir xil qutblar'), 'cut' => __("Magnitni bo'lish")], 'attract'),
                self::range('gap', __('Magnitlar orasi'), 2, 10, 0.5, 4, 'cm', ['mode' => ['attract', 'repel']]),
            ],
            'readouts' => ['action' => __("O'zaro ta'sir"), 'force' => __("Ta'sir kuchi (2 cm da 100%)")],
            'labels' => [
                'actions' => ['attract' => __('tortishish'), 'repel' => __('itarishish'), 'cut' => __('ikkita yangi magnit')],
                'notes' => [
                    'attract' => __('Maydon chiziqlari bir magnitning N qutbidan ikkinchisining S qutbiga kiradi.'),
                    'repel' => __('Bir xil qutblar orasida chiziqlar bir-biridan qochadi.'),
                    'cut' => __("Har bir bo'lakda yana N va S qutblar bor."),
                ],
            ],
            'theory' => __("Magnitning ikki qutbi bor: shimoliy (N) va janubiy (S). Bir xil qutblar itarishadi, har xil qutblar tortishadi. Magnit bo'linganda yana ikki qutbli magnitlar hosil bo'ladi — bitta qutbni ajratib bo'lmaydi."),
            'formula' => null,
            'tasks' => [__('Masofani 2 marta kamaytirib, kuchni kuzating.'), __('Kompas strelkasining N uchi qayerga qaraydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electromagnet(): array
    {
        return [
            'controls' => [
                self::range('current', __("G'altakdagi tok"), 0, 5, 0.1, 3, 'A'),
                self::range('turns', __("O'ramlar soni"), 50, 500, 10, 300, ''),
                self::toggle('core', __("Temir o'zak bor"), true),
            ],
            'readouts' => ['field' => __("Tok va o'ramlar ko'paytmasi"), 'force' => __('Magnit tortish kuchi'), 'lifted' => __("Ko'tarilgan mixlar")],
            'labels' => [
                'coreTitle' => __("Temir o'zakli g'altak"),
                'airTitle' => __("O'zaksiz g'altak"),
                'core' => __("Temir o'zak magnitlanib, maydonni yuzlab marta kuchaytiradi."),
                'air' => __("O'zaksiz maydon juda kuchsiz, mixlar ko'tarilmaydi."),
                'off' => __("Tok yo'q — magnit maydon ham yo'q."),
            ],
            'theory' => __("Elektromagnit — temir o'zakli tokli g'altak. Uning maydoni tok kuchi va o'ramlar soniga bog'liq, tok uzilganda esa yo'qoladi. Kran, qo'ng'iroq va relelarda ishlatiladi."),
            'formula' => __('B'),
            'tasks' => [__("O'zaksiz g'altak nechta mix ko'taradi?"), __("Tokni nol qiling: mixlar nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lenzRule(): array
    {
        return [
            'controls' => [
                self::choice('pole', __('Halqaga qaragan qutb'), ['N' => __('N qutb'), 'S' => __('S qutb')], 'N'),
                self::range('pace', __('Magnit harakati tezligi'), 0, 3, 0.1, 1.2, ''),
                self::toggle('cut', __('Halqa kesilgan'), false),
            ],
            'readouts' => ['flux' => __('Halqadagi magnit oqim'), 'current' => __('Induksion tok'), 'action' => __('Halqa magnitdan')],
            'labels' => [
                'grows' => __('ortmoqda'),
                'falls' => __('kichraymoqda'),
                'against' => __('soat miliga qarshi'),
                'along' => __("soat mili bo'yicha"),
                'none' => __("yo'q"),
                'repels' => __('itariladi'),
                'attracts' => __('tortiladi'),
                'cutTitle' => __('Kesilgan halqa'),
                'inTitle' => __('Magnit yaqinlashmoqda'),
                'outTitle' => __('Magnit uzoqlashmoqda'),
                'cut' => __("Zanjir berk emas: induksion tok oqmaydi va kuch ham yo'q."),
                'in' => __('Halqa oqim ortishiga qarshilik qilib, magnitga bir xil qutb bilan qaraydi.'),
                'out' => __('Halqa oqim kamayishiga qarshilik qilib, magnitga har xil qutb bilan qaraydi.'),
            ],
            'theory' => __("Induksion tok shunday yo'naladiki, uning magnit maydoni tokni hosil qilgan o'zgarishga qarshilik qiladi. Magnit yaqinlashsa halqa itariladi, uzoqlashsa — ergashadi."),
            'formula' => 'ε = −ΔΦ / Δt',
            'tasks' => [__('Kesilgan halqa nega qimirlamaydi?'), __("Qutbni almashtiring: tok yo'nalishi o'zgaradimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function selfInduction(): array
    {
        return [
            'controls' => [
                self::range('inductance', __("G'altak induktivligi"), 0.5, 20, 0.5, 8, 'H'),
                self::range('resistance', __('Har bir shox qarshiligi'), 2, 20, 1, 6, 'Ω'),
                self::toggle('closed', __('Kalit ulangan'), true),
            ],
            'readouts' => ['current' => __("G'altakdagi tok"), 'tau' => __('Kechikish vaqti L/R'), 'energy' => __('Magnit maydon energiyasi')],
            'labels' => [
                'onTitle' => __('Kalit ulandi'),
                'offTitle' => __('Kalit uzildi'),
                'on' => __("Yuqoridagi lampa darhol, g'altakli pastki lampa esa asta yonadi."),
                'off' => __("G'altak tokni birdan to'xtatmaydi: maydon energiyasi lampani bir oz yoqib turadi."),
            ],
            'theory' => __("G'altakdagi tok o'zgarganda uning o'z magnit oqimi ham o'zgaradi va EYK hosil bo'ladi. Bu EYK tok o'zgarishiga qarshilik qiladi. Induktivlik katta bo'lsa, kechikish ham katta."),
            'formula' => 'ε = −L · ΔI / Δt, W = LI² / 2',
            'tasks' => [__("Induktivlikni oshiring: grafik qanday o'zgaradi?"), __("Kalit uzilganda g'altak energiyasi qayerga ketadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function oscillationBasics(): array
    {
        return [
            'controls' => [
                self::range('amplitude', __('Tebranish amplitudasi'), 2, 20, 1, 12, 'cm'),
                self::range('period', __('Tebranish davri'), 0.5, 5, 0.1, 2, 's'),
            ],
            'readouts' => ['position' => __('Siljish'), 'frequency' => __('Chastota'), 'omega' => __('Siklik chastota'), 'speed' => __('Eng katta tezlik')],
            'labels' => ['note' => __("Yuk harakatini vaqt bo'yicha yoysak, sinusoida hosil bo'ladi.")],
            'theory' => __("Teng vaqt oralig'ida takrorlanadigan harakat tebranish deyiladi. Amplituda — muvozanatdan eng katta siljish, davr — bitta tebranish vaqti, chastota — 1 sekunddagi tebranishlar soni."),
            'formula' => 'ν = 1 / T, x = A · cos ωt',
            'tasks' => [__("Davrni 2 marta oshirsangiz, chastota qanday o'zgaradi?"), __('Qaysi nuqtada tezlik eng katta?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function echoResonance(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Hodisa'), ['echo' => __('Aks-sado'), 'resonance' => __('Akustik rezonans')], 'echo'),
                self::range('distance', __('Qoyagacha masofa'), 5, 200, 5, 100, 'm', ['mode' => ['echo']]),
                self::range('fork', __('Ikkinchi kamerton chastotasi'), 400, 480, 5, 440, 'Hz', ['mode' => ['resonance']]),
                self::button('again', __('Takrorlash')),
            ],
            'readouts' => ['main' => __('Qaytish vaqti yoki chastotalar'), 'second' => __('Natija')],
            'labels' => [
                'shout' => __('Ho-o!'),
                'heard' => __('alohida eshitiladi'),
                'merged' => __("tovushga qo'shilib ketadi"),
                'echo' => __("Tovush qoyagacha borib qaytadi, shuning uchun yo'l ikki barobar."),
                'near' => __("To'siq yaqin: qaytgan tovush asl tovush bilan qo'shilib ketadi."),
                'sings' => __('jaranglaydi'),
                'weak' => __('kuchsiz tebranadi'),
                'silent' => __('jim'),
                'resonance' => __('440 Hz li kamerton havo orqali ikkinchisini tebratadi.'),
            ],
            'theory' => __("Aks-sado — to'siqdan qaytgan tovush. Uni alohida eshitish uchun to'siq 17 m dan uzoqda bo'lishi kerak. Akustik rezonans — chastotalar teng bo'lganda bir jismning tovushi ikkinchisini tebratishi."),
            'formula' => 's = v · t / 2',
            'tasks' => [__('Aks-sado 1 s da qaytsa, qoyagacha masofa qancha?'), __('Ikkinchi kamerton qaysi chastotada jaranglaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function shadowPenumbra(): array
    {
        return [
            'controls' => [
                self::range('source', __('Manba kattaligi'), 1, 40, 1, 14, 'cm'),
                self::range('object', __('Sharning manbadan masofasi'), 25, 80, 1, 45, 'cm'),
            ],
            'readouts' => ['shadow' => __("To'liq soya eni"), 'penumbra' => __('Yarim soya eni'), 'source' => __('Manba turi')],
            'labels' => [
                'point' => __('nuqtaviy'),
                'wide' => __('katta'),
                'sharpTitle' => __('Keskin soya'),
                'softTitle' => __('Soya va yarim soya'),
                'shadow' => __('soya'),
                'sharp' => __("Nuqtaviy manbada soya chegarasi aniq bo'ladi."),
                'soft' => __("O'rtada to'liq soya, chetlarida yarim soya."),
                'ring' => __("Manba jismdan katta: ekranga to'liq soya yetib bormaydi, halqasimon tutilish kabi."),
            ],
            'theory' => __("Yorug'lik bir jinsli muhitda to'g'ri chiziq bo'ylab tarqaladi. Nuqtaviy manba keskin soya beradi. Katta manba atrofida yarim soya hosil bo'ladi: u yerga manbaning faqat bir qismidan nur tushadi."),
            'formula' => null,
            'tasks' => [__('Quyosh tutilishida soya va yarim soya qayerda?'), __("To'liq soya yo'qoladigan holatni toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function opticalDevices(): array
    {
        return [
            'controls' => [
                self::choice('device', __('Optik asbob'), ['eye' => __("Ko'z"), 'magnifier' => __('Lupa'), 'microscope' => __('Mikroskop'), 'telescope' => __('Teleskop')], 'eye'),
                self::range('focus', __('Lupa yoki okulyar fokusi'), 2, 12, 0.5, 5, 'cm', ['device' => ['magnifier', 'microscope', 'telescope']]),
                self::range('objective', __("Obyektiv ko'rsatkichi"), 5, 100, 5, 20, '', ['device' => ['microscope', 'telescope']]),
            ],
            'readouts' => ['power' => __('Kattalashtirish'), 'image' => __('Tasvir'), 'use' => __("Qo'llanilishi")],
            'labels' => [
                'objective' => __('obyektiv'),
                'eyepiece' => __('okulyar'),
                'images' => ['eye' => __('haqiqiy, teskari'), 'magnifier' => __("mavhum, to'g'ri"), 'microscope' => __('mavhum, teskari'), 'telescope' => __('mavhum, teskari')],
                'uses' => ['eye' => __("ko'rish"), 'magnifier' => __('mayda matn'), 'microscope' => __('hujayralar'), 'telescope' => __('osmon jismlari')],
                'notes' => [
                    'eye' => __("Miya to'r pardadagi teskari tasvirni to'g'rilab qabul qiladi."),
                    'magnifier' => __("Buyum fokus ichida turganda kattalashgan mavhum tasvir ko'rinadi."),
                    'microscope' => __('Obyektiv fokusi qisqa: u yaqin mayda buyumni kattalashtiradi.'),
                    'telescope' => __("Obyektiv fokusi uzun: u uzoq yulduzdan kelgan nurni yig'adi."),
                ],
            ],
            'theory' => __("Ko'z gavhari to'r pardada kichraygan teskari tasvir hosil qiladi. Lupa buyumni kattalashtirib ko'rsatadi. Mikroskop va teleskop ikki linzadan iborat: obyektiv tasvir beradi, okulyar uni kattalashtiradi."),
            'formula' => __('Γ = 25 cm / F'),
            'tasks' => [__("Lupa fokusini kamaytiring: kattalashtirish qanday o'zgaradi?"), __('Mikroskop va teleskop obyektivlari nimasi bilan farq qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function radiationTypes(): array
    {
        return [
            'controls' => [
                self::choice('shield', __("To'siq"), ['none' => __("Yo'q"), 'paper' => __("Qog'oz"), 'aluminium' => __('Alyuminiy'), 'lead' => __("Qo'rg'oshin")], 'none'),
                self::range('field', __('Magnit maydon'), 0, 1, 0.1, 0.6, 'T'),
            ],
            'readouts' => ['alpha' => __('α-nurlar'), 'beta' => __('β-nurlar'), 'gamma' => __('γ-nurlar')],
            'labels' => [
                'stopped' => __("to'sildi"),
                'passed' => __("o'tdi"),
                'weakened' => __('susaydi'),
                'notes' => [
                    'none' => __("Maydonda α va β qarama-qarshi tomonga og'adi: zaryadlari har xil ishorali."),
                    'paper' => __("Og'ir α-zarralar bir varaq qog'ozdan ham o'ta olmaydi."),
                    'aluminium' => __("Bir necha millimetr alyuminiy β-zarralarni to'xtatadi."),
                    'lead' => __("Qalin qo'rg'oshin γ-nurlarni kuchli susaytiradi, lekin butunlay to'xtatmaydi."),
                ],
            ],
            'theory' => __("Radioaktiv moddalar uch xil nur chiqaradi. α — geliy yadrolari, qog'oz to'sadi. β — tez elektronlar, alyuminiy to'sadi. γ — qisqa elektromagnit to'lqin, uni qalin qo'rg'oshin susaytiradi."),
            'formula' => null,
            'tasks' => [__("Magnit maydonda qaysi nur og'maydi? Nega?"), __("Rentgen xonasi devoriga nega qo'rg'oshin qo'yiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function galileanRelativity(): array
    {
        return [
            'controls' => [
                self::choice('frame', __('Kuzatuvchi'), ['ship' => __('Kemada'), 'shore' => __("Qirg'oqda")], 'ship'),
                self::range('speed', __('Kema tezligi'), 0, 10, 1, 5, 'm/s'),
                self::range('height', __('Machta balandligi'), 5, 18, 1, 12, 'm'),
                self::button('again', __('Qayta tashlash')),
            ],
            'readouts' => ['time' => __('Tushish vaqti'), 'ship' => __("Machtadan og'ishi"), 'shore' => __("Qirg'oqqa nisbatan siljish")],
            'labels' => [
                'line' => __("trayektoriya — to'g'ri chiziq"),
                'parabola' => __('trayektoriya — parabola'),
                'notes' => [
                    'ship' => __("Kemadagi odam sharcha tik tushayotganini ko'radi, xuddi kema tinch turgandek."),
                    'shore' => __("Sharcha kema tezligini saqlab qoladi, shuning uchun qirg'oqdan parabola ko'rinadi."),
                ],
            ],
            'theory' => __("Hamma inersial sanoq sistemalarida mexanik hodisalar bir xil kechadi. Bir tekis suzayotgan kema ichida tajriba qilib, uning harakatini bilib bo'lmaydi. Trayektoriya va tezlik esa sanoq sistemasiga bog'liq."),
            'formula' => "v = v' + u",
            'tasks' => [__('Kema tezligini oshiring: sharcha machtadan orqada qoladimi?'), __('Qaysi kattalik ikkala sistemada bir xil?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function displacementEquation(): array
    {
        return [
            'controls' => [
                self::range('v0', __("Boshlang'ich tezlik"), -10, 20, 1, 4, 'm/s'),
                self::range('a', __('Harakat tezlanishi'), -4, 4, 0.5, 2, 'm/s²'),
                self::range('time', __('Harakat vaqti'), 1, 8, 0.5, 5, 's'),
            ],
            'readouts' => ['speed' => __('Oxirgi tezlik'), 'shift' => __("Jism ko'chishi"), 'check' => '(v² − v₀²)/2 = a·s'],
            'labels' => [
                'faster' => __('Tezlanish musbat: tezlik har sekundda bir xil qiymatga ortadi.'),
                'slower' => __('Tezlanish manfiy: jism sekinlashadi, keyin orqaga qaytishi mumkin.'),
                'even' => __("Tezlanish yo'q: tekis harakat, yuza — to'g'ri to'rtburchak."),
            ],
            'theory' => __("Tekis o'zgaruvchan harakatda tezlik vaqtga chiziqli bog'liq. Ko'chish tezlik grafigi ostidagi yuzaga teng, vaqt noma'lum bo'lsa tezliklar kvadratlari ayirmasidan topiladi."),
            'formula' => 's = v₀t + at² / 2, v² − v₀² = 2as',
            'tasks' => [__("Mashina 10 m/s dan −2 m/s² bilan qancha yo'lda to'xtaydi?"), __("Yuza manfiy bo'lsa, bu nimani bildiradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function verticalThrow(): array
    {
        return [
            'controls' => [
                self::range('v0', __('Otish tezligi'), 5, 30, 1, 20, 'm/s'),
                self::button('again', __('Qayta otish')),
            ],
            'readouts' => ['height' => __('Eng katta balandlik'), 'up' => __("Ko'tarilish vaqti"), 'time' => __('Umumiy uchish vaqti')],
            'labels' => [
                'notes' => [
                    __("Ko'tarilmoqda: tezlik yuqoriga, tezlanish pastga yo'nalgan."),
                    __('Eng yuqori nuqta: tezlik nol, tezlanish esa g.'),
                    __('Tushmoqda: tezlik har sekundda 9.8 m/s ga ortadi.'),
                ],
            ],
            'theory' => __("Yuqoriga otilgan jism g tezlanish bilan sekinlashadi, eng yuqori nuqtada tezligi nolga teng bo'ladi, keyin erkin tushadi. Ko'tarilish va tushish vaqtlari teng."),
            'formula' => 'h = v₀² / 2g, v = v₀ − gt',
            'tasks' => [__('Tezlikni 2 marta oshiring: balandlik necha marta ortadi?'), __('Eng yuqori nuqtada tezlanish nechaga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function universalGravitation(): array
    {
        return [
            'controls' => [
                self::range('m1', __('Birinchi massa (10²⁴)'), 0.5, 10, 0.5, 6, 'kg'),
                self::range('m2', __('Ikkinchi massa (10²⁴)'), 0.5, 10, 0.5, 2, 'kg'),
                self::range('r', __('Markazlar orasidagi masofa'), 2, 10, 0.5, 4, ''),
            ],
            'readouts' => ['force' => __('Tortishish kuchi'), 'change' => __('4·10⁸ m dagiga nisbatan'), 'g' => __('Gravitatsion doimiy')],
            'labels' => ['note' => __("Kuch ikkala jismga ham bir xil ta'sir qiladi, hatto massalari turlicha bo'lsa ham.")],
            'theory' => __("Ikki jism massalari ko'paytmasiga to'g'ri, orasidagi masofa kvadratiga teskari proporsional kuch bilan tortishadi. Kuchlar teng va qarama-qarshi yo'nalgan. Gravitatsion doimiyni Kavendish o'lchagan."),
            'formula' => 'F = G · m₁m₂ / r²',
            'tasks' => [__('Masofani 2 marta oshirsangiz, kuch necha marta kamayadi?'), __('Nega parta va daftarning tortishishini sezmaymiz?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function elevatorWeight(): array
    {
        return [
            'controls' => [
                self::range('mass', __('Odam massasi'), 30, 100, 5, 60, 'kg'),
                self::range('a', __('Lift tezlanishi (yuqoriga +)'), -9.81, 9.81, 0.01, 0, 'm/s²'),
            ],
            'readouts' => ['weight' => __('Vazn (tarozi)'), 'gravity' => __("Og'irlik kuchi"), 'load' => __('Yuklanish P/mg')],
            'labels' => [
                'titles' => [__('Vaznsizlik'), __('Vazn kamaydi'), __('Oddiy vazn'), __('Ortiqcha yuklanish')],
                'notes' => [
                    __('Arqon uzilgandek: lift va odam birga erkin tushadi, tayanchga kuch tushmaydi.'),
                    __("Tezlanish pastga yo'nalgan, tayanch odamni kuchsizroq itaradi."),
                    __("Lift tinch yoki tekis harakatda: vazn og'irlik kuchiga teng."),
                    __("Tezlanish yuqoriga yo'nalgan, tayanch odamni kuchliroq itaradi."),
                ],
            ],
            'theory' => __("Vazn — jismning tayanchga yoki osmaga ta'sir kuchi. Lift yuqoriga tezlansa, vazn ortadi (yuklanish), pastga tezlansa kamayadi. Erkin tushishda vazn nolga teng — vaznsizlik."),
            'formula' => 'P = m(g + a)',
            'tasks' => [__("Qaysi tezlanishda tarozi 0 ni ko'rsatadi?"), __("Raketa 30 m/s² bilan ko'tarilsa, yuklanish qancha?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function frictionGraph(): array
    {
        return [
            'controls' => [
                self::choice('pair', __('Tegib turgan sirtlar'), ['wood' => __("Yog'och — yog'och"), 'steel' => __("Po'lat — po'lat"), 'rubber' => __('Rezina — asfalt'), 'ice' => __("Po'lat — muz")], 'wood'),
                self::range('mass', __('Yashik massasi'), 2, 15, 1, 10, 'kg'),
                self::range('force', __('Tortish kuchi'), 0, 150, 1, 30, 'N'),
            ],
            'readouts' => ['friction' => __('Ishqalanish kuchi'), 'limit' => __('Eng katta tinch ishqalanish'), 'a' => __('Yashik tezlanishi')],
            'labels' => [
                'axis' => __('F ishq, N'),
                'restTitle' => __('Yashik tinch turibdi'),
                'movingTitle' => __('Yashik sirpanmoqda'),
                'rest' => __('Tinch ishqalanish kuchi tortish kuchini aniq muvozanatlaydi.'),
                'moving' => __("Sirpanish ishqalanishi tortish kuchiga bog'liq emas, ortiqcha kuch tezlanish beradi."),
            ],
            'theory' => __("Jism qo'zg'almaguncha tinch ishqalanish kuchi tortish kuchiga teng bo'ladi va maksimal qiymatgacha o'sadi. Jism siljigach, u biroz kichikroq sirpanish ishqalanishiga almashadi."),
            'formula' => 'F ≤ μ₀N, F = μN',
            'tasks' => [__('Grafikdagi keskin tushish nimani bildiradi?'), __("Tormozda g'ildiraklar qulflanib qolsa, nega yo'l uzayadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function connectedBodies(): array
    {
        return [
            'controls' => [
                self::range('m1', __('Tekislikdagi yuk'), 1, 10, 1, 5, 'kg'),
                self::range('m2', __('Osilgan yuk'), 1, 10, 1, 3, 'kg'),
                self::range('angle', __('Tekislik qiyaligi'), 0, 50, 5, 0, '°'),
                self::range('friction', __('Ishqalanish koeffitsiyenti'), 0, 0.6, 0.05, 0.1, ''),
            ],
            'readouts' => ['a' => __('Jismlar tezlanishi'), 'tension' => __('Ip tarangligi'), 'way' => __("Harakat yo'nalishi")],
            'labels' => [
                'ways' => [__('osilgan yuk tushadi'), __("osilgan yuk ko'tariladi"), __('tinch')],
                'flatTitle' => __('Gorizontal tekislik'),
                'slopeTitle' => __('Qiya tekislik'),
                'note' => __('Ip ikkala jismni bir xil kuch bilan tortadi.'),
                'rest' => __('Ishqalanish kuchi yuklar farqini ushlab turibdi.'),
            ],
            'theory' => __("Cho'zilmas ip bilan bog'langan jismlar bir xil tezlanish bilan harakatlanadi. Har bir jism uchun Nyutonning II qonuni yoziladi va tenglamalar birga yechiladi."),
            'formula' => 'a = (m₂g − m₁g·sin α − F) / (m₁ + m₂)',
            'tasks' => [__('Sistema muvozanatda turadigan massalarni toping.'), __("Ip tarangligi osilgan yuk og'irligidan katta bo'lishi mumkinmi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function kineticEnergyTheorem(): array
    {
        return [
            'controls' => [
                self::range('speed', __('Mashina tezligi'), 20, 120, 5, 60, 'km/h'),
                self::range('mass', __('Mashina massasi'), 1, 5, 0.5, 1.5, 't'),
                self::choice('road', __("Yo'l holati"), ['dry' => __('Quruq'), 'wet' => __("Ho'l"), 'ice' => __('Muzlagan')], 'dry'),
                self::button('again', __('Qayta tormozlash')),
            ],
            'readouts' => ['energy' => __("Boshlang'ich kinetik energiya"), 'force' => __('Tormozlash kuchi'), 'path' => __("Tormoz yo'li")],
            'labels' => ['note' => __("Tezlik 2 marta oshsa, tormoz yo'li 4 marta uzayadi."), 'ice' => __("Muzda tormozlash kuchi 7 marta kichik, yo'l esa 7 marta uzun.")],
            'theory' => __("Teng ta'sir etuvchi kuch ishi kinetik energiya o'zgarishiga teng. Tormozlashda ishqalanish kuchi manfiy ish bajaradi va butun kinetik energiya issiqlikka aylanadi."),
            'formula' => 'A = mv² / 2 − mv₀² / 2',
            'tasks' => [__("60 va 120 km/h dagi tormoz yo'llarini solishtiring."), __("Mashina massasi yo'lga ta'sir qiladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function conservativeForces(): array
    {
        return [
            'controls' => [
                self::choice('path', __("Yo'l shakli"), ['direct' => __("To'g'ri yo'l"), 'stairs' => __('Zinapoya'), 'loop' => __('Egri-bugri'), 'closed' => __("Berk yo'l")], 'direct'),
                self::range('mass', __('Yuk massasi'), 1, 10, 1, 4, 'kg'),
                self::range('rub', __('Ishqalanish kuchi'), 0, 20, 1, 8, 'N'),
            ],
            'readouts' => ['gravity' => __("Og'irlik kuchi ishi A₀"), 'friction' => __('Ishqalanish ishi Aᵢ'), 'path' => __("Bosib o'tilgan yo'l")],
            'labels' => [
                'open' => __("Og'irlik kuchining ishi faqat balandliklar farqiga bog'liq."),
                'closed' => __("Boshlang'ich nuqtaga qaytganda og'irlik kuchi ishi nol, ishqalanishniki esa nol emas."),
            ],
            'theory' => __("Og'irlik, elastiklik va elektrostatik kuchlarning ishi yo'l shakliga bog'liq emas, berk yo'lda nolga teng — ular konservativ. Ishqalanish kuchining ishi yo'l uzunligiga bog'liq — u nokonservativ."),
            'formula' => 'A = −mgh',
            'tasks' => [__("Uch yo'lda og'irlik kuchining ishini solishtiring."), __("Berk yo'lda qaysi kuchning ishi nolga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function collisionTypes(): array
    {
        return [
            'controls' => [
                self::range('e', __('Tiklanish koeffitsiyenti'), 0, 1, 0.05, 0.75, ''),
                self::range('height', __('Tashlash balandligi'), 0.5, 3, 0.1, 2.5, 'm'),
                self::button('again', __('Qayta tashlash')),
            ],
            'readouts' => ['keep' => __('Saqlangan energiya'), 'rebound' => __('Birinchi sakrash balandligi'), 'heat' => __('Issiqlikka aylandi')],
            'labels' => [
                'kinds' => [__('absolyut elastik'), __("tanlangan to'p"), __('absolyut noelastik')],
                'elastic' => __("Energiya to'liq saqlanadi: to'p avvalgi balandlikka qaytadi."),
                'sticky' => __("To'p yerga yopishib qoldi: hamma energiya issiqlikka aylandi."),
                'partial' => __("Haqiqiy to'plar har urilishda energiyaning bir qismini yo'qotadi."),
            ],
            'theory' => __("Absolyut elastik to'qnashuvda mexanik energiya saqlanadi. Absolyut noelastik to'qnashuvda jismlar yopishib qoladi va yo'qolgan energiya issiqlikka aylanadi. Impuls esa ikkala holda ham saqlanadi."),
            'formula' => "h' = e² · h",
            'tasks' => [__("e = 0.5 bo'lsa, to'p qancha balandlikka sakraydi?"), __("Plastilin to'p nega sakramaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function continuityEquation(): array
    {
        return [
            'controls' => [
                self::range('v1', __('Keng qismdagi tezlik'), 0.5, 3, 0.1, 1, 'm/s'),
                self::range('s1', __('Quvur kesimi S₁'), 10, 40, 1, 30, 'cm²'),
                self::range('s2', __("O'rta qism kesimi S₂"), 5, 40, 1, 10, 'cm²'),
            ],
            'readouts' => ['v2' => __("O'rta qismdagi tezlik"), 'flow' => __('Suyuqlik sarfi'), 'ratio' => __('Kesimlar nisbati')],
            'labels' => [
                'narrow' => __('Tor joyda suyuqlik tezroq oqadi.'),
                'wide' => __('Keng joyda oqim sekinlashadi.'),
                'same' => __("Kesim bir xil — tezlik ham o'zgarmaydi."),
            ],
            'theory' => __("Ideal suyuqlik siqilmaydi va ichki ishqalanishga ega emas. Quvurning har qanday kesimidan vaqt birligida bir xil hajm o'tadi, shuning uchun tor joyda oqim tezlashadi."),
            'formula' => 'S₁v₁ = S₂v₂',
            'tasks' => [__('Kesim 4 marta kichraysa, tezlik necha marta ortadi?'), __('Shlang uchini barmoq bilan bekitsangiz, nega suv uzoqqa otiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasPressureTheory(): array
    {
        return [
            'controls' => [
                self::range('count', __('Molekulalar soni'), 10, 80, 5, 40, ''),
                self::range('speed', __("O'rtacha kvadratik tezlik"), 200, 900, 50, 500, 'm/s'),
                self::range('mass', __('Molekula massasi (nisbiy)'), 0.5, 3, 0.1, 1, ''),
                self::range('volume', __('Idish hajmi (nisbiy)'), 0.5, 2, 0.1, 1, ''),
            ],
            'readouts' => ['pressure' => __('Gaz bosimi'), 'energy' => __('Molekula energiyasi'), 'density' => __('Konsentratsiya')],
            'labels' => ['note' => __('Sariq chaqnash — molekulaning porshenga urilishi.')],
            'theory' => __("Ideal gaz molekulalari moddiy nuqtalar bo'lib, faqat to'qnashganda ta'sirlashadi. Bosim ularning devorga urilishlaridan hosil bo'ladi va konsentratsiya, massa hamda tezlik kvadratiga proporsional."),
            'formula' => 'p = ⅓ m₀nv² = ⅔ nE',
            'tasks' => [__('Tezlikni 2 marta oshirsangiz, bosim necha marta ortadi?'), __("Hajmni kamaytiring: urilishlar nega tez-tez bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function molecularSpeeds(): array
    {
        return [
            'controls' => [
                self::choice('gas', __('Gaz'), ['hydrogen' => __('Vodorod'), 'helium' => __('Geliy'), 'nitrogen' => __('Azot'), 'oxygen' => __('Kislorod')], 'nitrogen'),
                self::range('temperature', __('Absolyut temperatura'), 0, 1000, 10, 300, 'K'),
            ],
            'readouts' => ['kelvin' => __('Temperatura'), 'energy' => __("O'rtacha kinetik energiya"), 'speed' => __("O'rtacha kvadratik tezlik")],
            'labels' => [
                'share' => __('ulush'),
                'zero' => __("Absolyut nolga yaqin: molekulalarning issiqlik harakati to'xtaydi."),
                'note' => __("Kulrang chiziq — 300 K dagi taqsimot. Qizdirilganda egri chiziq o'ngga siljiydi va yoyiladi."),
            ],
            'theory' => __("Absolyut temperatura molekulalar o'rtacha kinetik energiyasining o'lchovi. Bir xil temperaturada hamma gazlar molekulalarining o'rtacha energiyasi teng, lekin yengil molekulalar tezroq harakatlanadi."),
            'formula' => 'E = 3/2 kT, v = √(3RT / M)',
            'tasks' => [__('Bir temperaturada vodorod va kislorod tezligini solishtiring.'), __('Temperatura 4 marta oshsa, tezlik necha marta ortadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function idealGasEquation(): array
    {
        return [
            'controls' => [
                self::range('amount', __('Modda miqdori'), 0.1, 3, 0.1, 1, 'mol'),
                self::range('temperature', __('Gaz temperaturasi'), 100, 800, 10, 300, 'K'),
                self::range('volume', __('Gaz hajmi'), 5, 50, 1, 25, 'l'),
            ],
            'readouts' => ['pressure' => __('Gaz bosimi'), 'atm' => __('Atmosferada'), 'molecules' => __('Molekulalar soni')],
            'labels' => ['note' => __("Tenglamaning ikki tomoni doim teng: birini o'zgartirsangiz, boshqasi moslashadi.")],
            'theory' => __("Klapeyron–Mendeleyev tenglamasi gazning bosimi, hajmi, miqdori va absolyut temperaturasini bog'laydi. Temperatura albatta Kelvinda olinadi. R = 8.31 J/(mol·K)."),
            'formula' => 'pV = νRT',
            'tasks' => [__('1 mol gaz 273 K va 22.4 l da qanday bosim beradi?'), __("Shina yozda nega qattiqroq bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function airHumidity(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Havo temperaturasi'), 5, 40, 1, 22, '°C'),
                self::range('humidity', __('Nisbiy namlik'), 10, 100, 1, 50, '%'),
            ],
            'readouts' => ['wet' => __("Ho'l termometr"), 'dew' => __('Shudring nuqtasi'), 'partial' => __("Atmosfera = quruq havo + bug'")],
            'labels' => [
                'dryBulb' => __('quruq termometr'),
                'wetBulb' => __("ho'l termometr"),
                'full' => __("Bug' to'yingan: shudring tushadi, tuman hosil bo'ladi."),
                'dry' => __("Havo quruq: ho'l mato tez bug'lanadi va termometrni kuchli sovitadi."),
                'good' => __('Odam uchun qulay namlik — 40–60%.'),
                'damp' => __("Havo nam: bug'lanish sekin, termometrlar farqi kichik."),
            ],
            'theory' => __("Dalton qonuniga ko'ra gazlar aralashmasining bosimi parsial bosimlar yig'indisiga teng. Nisbiy namlik — suv bug'i parsial bosimining to'yingan bug' bosimiga nisbati. Shudring nuqtasida bug' to'yinadi."),
            'formula' => 'φ = p / p₀ · 100%, p = p₁ + p₂ + …',
            'tasks' => [__("Namlik 100% bo'lganda termometrlar nega bir xil?"), __("Ko'zoynak nega qishda uyga kirganda xiralashadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasInternalEnergy(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Molekula tuzilishi'), [3 => __('Bir atomli (He)'), 5 => __('Ikki atomli (N₂)'), 6 => __("Ko'p atomli (H₂O)")], '3'),
                self::range('amount', __('Modda miqdori'), 0.5, 3, 0.1, 1, 'mol'),
                self::range('temperature', __('Gaz temperaturasi'), 50, 1000, 10, 300, 'K'),
            ],
            'readouts' => ['energy' => __('Ichki energiya'), 'one' => __('Bitta molekula energiyasi'), 'degrees' => __('Erkinlik darajalari')],
            'labels' => [
                'notes' => [
                    3 => __('Bir atomli molekula faqat ilgarilanma harakat qiladi.'),
                    5 => __("Ikki atomli molekula ilgarilanma harakatdan tashqari ikki o'q atrofida aylanadi."),
                    6 => __("Ko'p atomli molekula uch o'q atrofida aylanadi."),
                ],
            ],
            'theory' => __("Ideal gaz molekulalari o'zaro ta'sirlashmaydi, shuning uchun ichki energiya faqat ularning kinetik energiyasidan iborat va temperaturaga proporsional. Bir atomli gazda 3 ta, ikki atomlida 5 ta erkinlik darajasi bor."),
            'formula' => 'U = 3/2 νRT',
            'tasks' => [__('1 mol geliyning 300 K dagi energiyasini hisoblang.'), __('Nega ikki atomli gaz energiyasi kattaroq?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasWork(): array
    {
        return [
            'engine' => 'piston',
            'controls' => [
                self::choice('process', __('Gaz jarayoni'), ['isobar' => __('Izobar (p = const)'), 'isotherm' => __('Izotermik (T = const)'), 'isochor' => __('Izoxor (V = const)')], 'isobar'),
                self::range('progress', __('Siqish (−) yoki kengayish (+)'), -100, 100, 5, 60, '%'),
            ],
            'readouts' => [
                'work' => __('Gaz bajargan ish A'),
                'inner' => __("Ichki energiya o'zgarishi ΔU"),
                'heat' => __('Olingan issiqlik Q'),
                'temperature' => __('Gaz temperaturasi'),
            ],
            'labels' => [
                'notes' => [
                    'isobar' => __('Issiqlikning bir qismi ishga, qolgani ichki energiyaga ketadi.'),
                    'isotherm' => __("Temperatura o'zgarmaydi, hamma issiqlik ishga aylanadi."),
                    'isochor' => __('Porshen qimirlamaydi, ish nolga teng: issiqlik faqat ichki energiyani oshiradi.'),
                ],
            ],
            'data' => ['compare' => false],
            'theory' => __("Gaz kengayganda porshenni itarib musbat ish bajaradi, siqilganda gazning ishi manfiy. Ish pV grafik ostidagi yuzaga teng. Hajm o'zgarmasa, ish bajarilmaydi."),
            'formula' => 'A = p · ΔV',
            'tasks' => [__('Bir xil kengayishda qaysi jarayonda ish katta?'), __('Siqishda yuza nega qizil rangda?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function firstLawThermodynamics(): array
    {
        return [
            'engine' => 'piston',
            'controls' => [
                self::choice('process', __('Gaz jarayoni'), [
                    'isobar' => __('Izobar (p = const)'),
                    'isotherm' => __('Izotermik (T = const)'),
                    'isochor' => __('Izoxor (V = const)'),
                    'adiabat' => __('Adiabatik (Q = 0)'),
                ], 'isochor'),
                self::range('progress', __('Siqish (−) yoki kengayish (+)'), -100, 100, 5, 60, '%'),
            ],
            'readouts' => [
                'work' => __('Gaz bajargan ish A'),
                'inner' => __("Ichki energiya o'zgarishi ΔU"),
                'heat' => __('Olingan issiqlik Q'),
                'temperature' => __('Gaz temperaturasi'),
            ],
            'labels' => [
                'notes' => [
                    'isobar' => __('Issiqlikning bir qismi ishga, qolgani ichki energiyaga ketadi.'),
                    'isotherm' => __("Temperatura o'zgarmaydi, hamma issiqlik ishga aylanadi."),
                    'isochor' => __('Porshen qimirlamaydi, ish nolga teng: issiqlik faqat ichki energiyani oshiradi.'),
                    'adiabat' => __("Issiqlik almashinuvi yo'q: gaz ishni ichki energiyasi hisobiga bajaradi."),
                ],
            ],
            'data' => ['compare' => false],
            'theory' => __("Gazga berilgan issiqlik uning ichki energiyasini oshirishga va ish bajarishiga sarflanadi. Bu — energiyaning saqlanish qonuni. Demak, energiyasiz ishlaydigan abadiy dvigatel yasab bo'lmaydi."),
            'formula' => 'Q = ΔU + A',
            'tasks' => [__('Har bir jarayonda Q, ΔU, A dan qaysi biri nolga teng?'), __('Gaz 500 J oldi va 200 J ish bajardi. ΔU ni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function adiabaticProcess(): array
    {
        return [
            'engine' => 'piston',
            'controls' => [
                self::choice('process', __('Gaz jarayoni'), ['isotherm' => __('Izotermik (T = const)'), 'adiabat' => __('Adiabatik (Q = 0)')], 'adiabat'),
                self::range('progress', __('Siqish (−) yoki kengayish (+)'), -100, 100, 5, 60, '%'),
            ],
            'readouts' => [
                'work' => __('Gaz bajargan ish A'),
                'inner' => __("Ichki energiya o'zgarishi ΔU"),
                'heat' => __('Olingan issiqlik Q'),
                'temperature' => __('Gaz temperaturasi'),
            ],
            'labels' => [
                'notes' => [
                    'isotherm' => __("Temperatura o'zgarmaydi, hamma issiqlik ishga aylanadi."),
                    'adiabat' => __("Issiqlik almashinuvi yo'q: gaz ishni ichki energiyasi hisobiga bajaradi."),
                ],
            ],
            'data' => ['compare' => true],
            'theory' => __("Issiqlik almashinuvisiz jarayon adiabatik deyiladi. Kengayganda gaz soviydi, siqilganda qiziydi. Adiabata grafigi izotermadan tikroq. Dizel dvigatelida yonilg'i aynan siqilishdan qizigan havoda yonadi."),
            'formula' => 'Q = 0, A = −ΔU, pVᵞ = const',
            'tasks' => [__("Adiabata va ko'k izotermani solishtiring."), __('Velosiped nasosi nega qiziydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function carnotCycle(): array
    {
        return [
            'controls' => [
                self::range('hot', __('Isitgich temperaturasi'), 450, 1000, 10, 600, 'K'),
                self::range('cold', __('Sovitgich temperaturasi'), 250, 400, 10, 300, 'K'),
                self::range('pace', __('Sikl tezligi'), 0.3, 3, 0.1, 1, '×'),
            ],
            'readouts' => ['eta' => __('FIK'), 'work' => __('1000 J dan olingan ish'), 'lost' => __('Sovitgichga berildi')],
            'labels' => [
                'stages' => [__('Izotermik kengayish'), __('Adiabatik kengayish'), __('Izotermik siqish'), __('Adiabatik siqish')],
                'notes' => [
                    __('Gaz isitgichdan issiqlik oladi va ish bajaradi.'),
                    __("Issiqlik almashinuvi yo'q, gaz sovitgich temperaturasigacha soviydi."),
                    __('Gaz siqiladi va sovitgichga issiqlik beradi.'),
                    __('Gaz siqilib, yana isitgich temperaturasigacha qiziydi.'),
                ],
            ],
            'theory' => __("Termodinamikaning II qonuni: issiqlik o'z-o'zidan sovuq jismdan issiq jismga o'tmaydi va olingan issiqlikni to'liq ishga aylantirib bo'lmaydi. Eng katta FIK Karno siklida va u faqat isitgich hamda sovitgich temperaturalariga bog'liq."),
            'formula' => 'η = (T₁ − T₂) / T₁',
            'tasks' => [__('FIK ni 60% ga yetkazing.'), __("FIK 100% bo'lishi uchun sovitgich qanday bo'lishi kerak?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function surfaceTension(): array
    {
        return [
            'controls' => [
                self::choice('liquid', __('Suyuqlik'), ['water' => __('Suv'), 'alcohol' => __('Spirt'), 'mercury' => __('Simob')], 'water'),
                self::range('radius', __('Birinchi naycha radiusi'), 0.2, 2, 0.1, 0.3, 'mm'),
            ],
            'readouts' => ['height' => __("Ko'tarilish balandligi"), 'sigma' => __('Sirt taranglik koeffitsiyenti'), 'wetting' => __("Shishani ho'llaydimi")],
            'labels' => [
                'wets' => __("ho'llaydi"),
                'not' => __("ho'llamaydi"),
                'surface' => __('Sirtdagi molekula ichkariga tortiladi'),
                'notes' => [
                    'water' => __("Suv shishaga yopishadi va naycha bo'ylab ko'tariladi."),
                    'alcohol' => __("Spirtning sirt tarangligi kichik, u pastroq ko'tariladi."),
                    'mercury' => __("Simob shishani ho'llamaydi: naychada sathi pasayadi, sirti qavariq."),
                ],
            ],
            'theory' => __("Sirtdagi molekulalar suyuqlik ichkarisiga tortiladi, shuning uchun sirt tarang pardaga o'xshaydi. Ho'llovchi suyuqlik ingichka naychada ko'tariladi, ho'llamaydigani pasayadi."),
            'formula' => 'h = 2σ / (ρgr)',
            'tasks' => [__("Radius 2 marta kichraysa, balandlik qanday o'zgaradi?"), __("O'simlik suvni ildizdan bargga qanday ko'taradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function deformationTypes(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Deformatsiya turi'), [
                    'stretch' => __("Cho'zilish deformatsiyasi"),
                    'press' => __('Siqilish'),
                    'shear' => __('Siljish deformatsiyasi'),
                    'bend' => __('Egilish'),
                    'twist' => __('Buralish'),
                ], 'stretch'),
                self::range('force', __("Qo'yilgan kuch"), 0, 50, 1, 30, 'kN'),
                self::range('area', __('Sterjen kesimi'), 100, 400, 10, 200, 'mm²'),
            ],
            'readouts' => ['stress' => __('Mexanik kuchlanish'), 'strain' => __('Nisbiy deformatsiya'), 'kind' => __('Deformatsiya')],
            'labels' => [
                'notes' => [
                    'stretch' => __("Arqon va tros cho'zilishga ishlaydi."),
                    'press' => __('Ustun va poydevor siqilishga ishlaydi.'),
                    'shear' => __("Qaychi qog'ozni, bolt esa detallarni siljishda ushlaydi."),
                    'bend' => __("Ko'prik to'sini egiladi: tepasi siqiladi, pasti cho'ziladi."),
                    'twist' => __('Kalit va motor vali buraladi.'),
                ],
            ],
            'theory' => __("Tashqi kuch ta'sirida jism shakli yoki o'lchami o'zgaradi — bu deformatsiya. Mexanik kuchlanish kuchning kesim yuzasiga nisbatiga teng. Bir xil kuch ingichka sterjenda katta kuchlanish hosil qiladi."),
            'formula' => 'σ = F / S, ε = Δl / l₀',
            'tasks' => [__("Egilganda qaysi tomon cho'ziladi, qaysi biri siqiladi?"), __('Kundalik hayotdan har bir deformatsiyaga misol toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function youngModulus(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Namuna materiali'), ['steel' => __("Po'lat"), 'copper' => __('Mis'), 'glass' => __('Shisha'), 'rubber' => __('Rezina')], 'steel'),
                self::range('load', __("Qo'yilgan yuk"), 0, 100, 1, 30, '%'),
            ],
            'readouts' => ['stress' => __('Mexanik kuchlanish'), 'strain' => __('Nisbiy uzayish'), 'modulus' => __('Yung moduli')],
            'labels' => [
                'elastic' => __('elastiklik chegarasi'),
                'zones' => [__('Elastik soha'), __('Plastik soha'), __('Namuna uzildi')],
                'notes' => [
                    __('Yuk olinsa, namuna asl uzunligiga qaytadi.'),
                    __("Yuk olinsa ham, namuna cho'zilganicha qoladi."),
                    __('Kuchlanish mustahkamlik chegarasidan oshdi.'),
                ],
            ],
            'theory' => __('Kichik deformatsiyada kuchlanish nisbiy uzayishga proporsional — Guk qonuni, koeffitsiyenti Yung moduli. Elastiklik chegarasidan keyin jism asliga qaytmaydi — plastiklik. Mustahkamlik chegarasida jism uziladi.'),
            'formula' => 'σ = E · ε',
            'tasks' => [__('Qaysi material plastik sohasiz birdan sinadi?'), __("Po'lat va rezinaning Yung modullarini solishtiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function chargeConservation(): array
    {
        return [
            'controls' => [
                self::range('q1', __('1-sharcha zaryadi'), -10, 10, 1, 8, 'nC'),
                self::range('q2', __('2-sharcha zaryadi'), -10, 10, 1, -2, 'nC'),
                self::range('distance', __('Sharchalar orasi'), 5, 30, 1, 20, 'cm'),
                self::button('again', __('Qayta tekkizish')),
            ],
            'readouts' => ['charges' => __('Hozirgi zaryadlar'), 'sum' => __("Zaryadlar yig'indisi"), 'force' => __('Kulon kuchi')],
            'labels' => [
                'beforeTitle' => __('Tekkizishdan oldin'),
                'afterTitle' => __('Tekkizishdan keyin'),
                'before' => __('Har xil ishorali zaryadlar tortishadi, bir xil ishoralilar itarishadi.'),
                'after' => __("Elektronlar bir sharchadan ikkinchisiga o'tdi: zaryadlar tenglashdi, yig'indi o'zgarmadi."),
            ],
            'theory' => __("Yopiq sistemada zaryadlarning algebraik yig'indisi o'zgarmaydi. Bir xil sharchalar tekkanda umumiy zaryad teng bo'linadi. Ular orasidagi kuch Kulon qonuni bilan topiladi."),
            'formula' => 'q₁ + q₂ = const, F = k|q₁q₂| / r²',
            'tasks' => [__('+8 nC va −2 nC sharchalar tekkandan keyin qanday zaryadlanadi?'), __('Qachon sharchalar tekkandan keyin butunlay zaryadsizlanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fieldLines(): array
    {
        return [
            'controls' => [
                self::choice('set', __('Zaryadlar sistemasi'), [
                    'plus' => __('Musbat zaryad'),
                    'minus' => __('Manfiy zaryad'),
                    'dipole' => __('Dipol (+ va −)'),
                    'same' => __('Ikki musbat zaryad'),
                    'plates' => __('Ikki plastina'),
                ], 'dipole'),
                self::range('charge', __('Zaryad kattaligi'), 1, 5, 1, 3, ''),
            ],
            'readouts' => ['kind' => __('Maydon turi'), 'start' => __("Chiziqlar yo'nalishi"), 'strength' => __('Maydon kuchlanganligi')],
            'labels' => [
                'varies' => __("nuqtaga bog'liq"),
                'kinds' => [
                    'plus' => __('bir jinsli emas'),
                    'minus' => __('bir jinsli emas'),
                    'dipole' => __('bir jinsli emas'),
                    'same' => __('bir jinsli emas'),
                    'plates' => __('bir jinsli'),
                ],
                'starts' => [
                    'plus' => __('zaryaddan tashqariga'),
                    'minus' => __('zaryadga qarab'),
                    'dipole' => __('+ dan − ga'),
                    'same' => __('ikkalasidan tashqariga'),
                    'plates' => __('+ dan − ga, parallel'),
                ],
                'notes' => [
                    'plus' => __('Zaryaddan uzoqlashgan sari chiziqlar siyraklashadi, maydon susayadi.'),
                    'minus' => __('Musbat sinov zaryadi manfiy zaryadga tortiladi.'),
                    'dipole' => __('Chiziqlar musbat zaryaddan chiqib, manfiysiga egilib kiradi.'),
                    'same' => __("O'rtada maydonlar bir-birini yo'qotadi."),
                    'plates' => __("Plastinalar o'rtasida kuch hamma nuqtada bir xil."),
                ],
            ],
            'theory' => __('Kuch chiziqlari musbat zaryaddan chiqib, manfiy zaryadda tugaydi va hech qachon kesishmaydi. Chiziqlar zich joyda maydon kuchli. Ikki parallel plastina orasida maydon bir jinsli: chiziqlar parallel va bir xil zichlikda.'),
            'formula' => 'E = F / q',
            'tasks' => [__("Bir xil ishorali zaryadlar o'rtasida maydon nechaga teng?"), __('Nega chiziqlar kesishmaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electricFieldWork(): array
    {
        return [
            'controls' => [
                self::choice('way', __("Ko'chirish yo'li"), ['straight' => __("To'g'ri yo'l"), 'arc' => __('Yoy'), 'steps' => __('Siniq')], 'straight'),
                self::range('voltage', __('Plastinalar kuchlanishi'), 100, 1000, 50, 500, 'V'),
                self::range('charge', __("Ko'chirilayotgan zaryad"), 1, 10, 1, 4, 'nC'),
            ],
            'readouts' => [
                'potential' => __('Turgan nuqta potensiali'),
                'difference' => __('Potensiallar farqi'),
                'work' => __('Maydon bajargan ish'),
                'field' => __('Kuchlanganlik'),
            ],
            'labels' => ['note' => __("Kuch faqat maydon bo'ylab ish bajaradi, ko'ndalang siljishda ish nolga teng.")],
            'theory' => __("Elektrostatik maydon ishi yo'l shakliga bog'liq emas, faqat boshlang'ich va oxirgi nuqtalar potensiallari farqiga bog'liq. Potensial — birlik zaryadning maydondagi potensial energiyasi, volt bilan o'lchanadi."),
            'formula' => 'A = q(φ₁ − φ₂) = qEd',
            'tasks' => [__("Uch yo'lda bajarilgan ishni solishtiring."), __("Zaryad 1-nuqtaga qaytsa, to'la ish nechaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function equipotentialSurfaces(): array
    {
        return [
            'controls' => [
                self::choice('set', __('Maydon manbai'), ['point' => __('Nuqtaviy zaryad'), 'dipole' => __('Dipol (+ va −)'), 'same' => __('Ikki musbat zaryad'), 'plates' => __('Ikki plastina')], 'point'),
                self::range('charge', __('Zaryad kattaligi'), 1, 5, 1, 3, ''),
            ],
            'readouts' => ['potential' => __('Nuqta potensiali'), 'field' => __('Maydon kuchlanganligi'), 'move' => __("Sirt bo'ylab ko'chirish ishi")],
            'labels' => [
                'hint' => __('Oq nuqtani suring'),
                'notes' => [
                    'point' => __("Ekvipotensial sirtlar — markazi zaryadda bo'lgan sferalar."),
                    'dipole' => __("O'rtadagi oq chiziqda potensial nolga teng."),
                    'same' => __("Zaryadlardan uzoqda chiziqlar bitta umumiy zaryadnikiga o'xshaydi."),
                    'plates' => __('Bir jinsli maydonda sirtlar plastinalarga parallel va teng oraliqda.'),
                ],
            ],
            'theory' => __("Potensiali bir xil nuqtalar ekvipotensial sirt hosil qiladi. Kuch chiziqlari unga perpendikulyar. Sirt bo'ylab zaryadni ko'chirishda ish bajarilmaydi. Kuchlanganlik potensial kamayadigan tomonga yo'nalgan."),
            'formula' => 'E = (φ₁ − φ₂) / d',
            'tasks' => [__('Chiziqlar zich joyda kuchlanganlik qanday?'), __("Dipol o'rtasida potensial nechaga teng?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function dielectricPolarization(): array
    {
        return [
            'controls' => [
                self::choice('medium', __('Plastinalar orasidagi muhit'), ['vacuum' => __('Vakuum'), 'paraffin' => __('Parafin'), 'glass' => __('Shisha'), 'water' => __('Toza suv')], 'glass'),
                self::range('field', __('Tashqi maydon E₀'), 10, 100, 5, 60, 'kV/m'),
            ],
            'readouts' => ['outer' => __('Tashqi maydon'), 'inner' => __('Dielektrik ichidagi maydon'), 'eps' => __('Dielektrik singdiruvchanlik ε')],
            'labels' => [
                'notes' => [
                    'vacuum' => __("Vakuumda qutblanadigan narsa yo'q, maydon o'zgarmaydi."),
                    'paraffin' => __('Parafin molekulalari qutbsiz: maydon ularda zaryadlarni biroz siljitadi.'),
                    'glass' => __('Shisha maydonni taxminan 7 marta susaytiradi.'),
                    'water' => __('Suv molekulasi — kuchli dipol, shuning uchun ε = 81.'),
                ],
            ],
            'theory' => __("Tashqi maydonda dielektrik molekulalari maydon bo'ylab buriladi — qutblanish. Sirtdagi bog'langan zaryadlar qarama-qarshi maydon hosil qiladi va natijaviy maydon ε marta kamayadi."),
            'formula' => 'E = E₀ / ε',
            'tasks' => [__('Suvda maydon necha marta susayadi?'), __('Tuz nega suvda oson eriydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function capacitorCircuits(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Ulash usuli'), ['parallel' => __('Parallel'), 'series' => __('Ketma-ket')], 'parallel'),
                self::range('c1', __("Birinchi sig'im"), 1, 10, 1, 4, 'µF'),
                self::range('c2', __("Ikkinchi sig'im"), 1, 10, 1, 6, 'µF'),
                self::range('voltage', __('Batareya kuchlanishi'), 1, 24, 1, 12, 'V'),
            ],
            'readouts' => ['total' => __("Umumiy sig'im"), 'charges' => __('Zaryadlar'), 'voltages' => __('Kuchlanishlar'), 'energy' => __("To'plangan energiya")],
            'labels' => [
                'notes' => ['parallel' => __("Plastinalar yuzasi go'yo qo'shiladi, sig'im ortadi."), 'series' => __("Umumiy sig'im eng kichik sig'imdan ham kichik bo'ladi.")],
            ],
            'theory' => __("Parallel ulashda sig'imlar qo'shiladi, kuchlanish bir xil. Ketma-ket ulashda teskari sig'imlar qo'shiladi, zaryad bir xil. Zaryadlangan kondensator maydonida energiya to'planadi."),
            'formula' => 'C = C₁ + C₂; 1/C = 1/C₁ + 1/C₂; W = CU² / 2',
            'tasks' => [__("Bir xil ikki kondensatorni ikki usulda ulab, sig'imni solishtiring."), __("Qaysi ulashda energiya ko'proq to'planadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function fullCircuitOhm(): array
    {
        return [
            'controls' => [
                self::range('emf', __('Manba EYK'), 1.5, 24, 0.5, 12, 'V'),
                self::range('inner', __('Ichki qarshilik r'), 0.5, 5, 0.1, 1, 'Ω'),
                self::range('resistance', __('Tashqi qarshilik R'), 1, 50, 1, 5, 'Ω'),
                self::toggle('short', __('Qisqa tutashuv'), false),
            ],
            'readouts' => ['current' => __('Zanjirdagi tok'), 'voltage' => __('Tashqi zanjir kuchlanishi'), 'lost' => __('Manba ichidagi tushuv')],
            'labels' => [
                'note' => __("EYK ikki qismga bo'linadi: tashqi zanjirda va manba ichida."),
                'short' => __("Tashqi qarshilik deyarli nol: tok eng katta, simlar qiziydi, yong'in xavfi bor."),
            ],
            'theory' => __("EYK — tok manbaining birlik zaryadni ko'chirishda bajargan ishi. To'liq zanjirda tok EYK ga to'g'ri, tashqi va ichki qarshiliklar yig'indisiga teskari proporsional. Qisqa tutashuvda tok xavfli darajada ortadi."),
            'formula' => 'I = ε / (R + r)',
            'tasks' => [__('Eski batareya kuchlanishi yuklamada nega pasayadi?'), __('Qisqa tutashuv tokini toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sourcePower(): array
    {
        return [
            'controls' => [
                self::range('emf', __('Manba EYK'), 3, 24, 1, 12, 'V'),
                self::range('inner', __('Ichki qarshilik r'), 1, 8, 0.5, 4, 'Ω'),
                self::range('resistance', __('Tashqi qarshilik R'), 0.5, 20, 0.5, 10, 'Ω'),
            ],
            'readouts' => ['useful' => __('Foydali quvvat'), 'full' => __("To'liq quvvat"), 'eta' => __('Manba FIK'), 'work' => __('1 daqiqadagi foydali ish')],
            'labels' => [
                'bestTitle' => __('Eng katta foydali quvvat'),
                'best' => __("R = r: lampa eng yorqin, lekin energiyaning yarmi manba ichida yo'qoladi."),
                'big' => __('Tashqi qarshilik katta: FIK yuqori, tok esa kichik.'),
                'small' => __("Tashqi qarshilik kichik: energiyaning ko'pi manbani qizdiradi."),
            ],
            'theory' => __("Tokning ishi A = IUt, quvvati P = IU. Foydali quvvat tashqi qarshilik ichki qarshilikka teng bo'lganda eng katta bo'ladi, lekin bunda FIK faqat 50%. Tashqi qarshilik ortsa, FIK oshadi."),
            'formula' => 'P = I²R, η = R / (R + r)',
            'tasks' => [__("R = r bo'lganda FIK ni toping."), __('Elektr stansiya uchun nima muhimroq: katta quvvatmi yoki FIK?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function currentInMedia(): array
    {
        return [
            'controls' => [
                self::choice('medium', __('Muhit'), ['metal' => __("Metall o'tkazgich"), 'liquid' => __('Elektrolit'), 'gas' => __('Gaz'), 'vacuum' => __('Vakuum')], 'metal'),
                self::range('voltage', __('Kuchlanish (nisbiy)'), 0, 100, 5, 50, '%'),
                self::toggle('heat', __('Katod qizdirilgan'), true) + ['showIf' => ['medium' => ['vacuum']]],
            ],
            'readouts' => ['carriers' => __('Zaryad tashuvchilar'), 'current' => __('Tok kuchi (nisbiy)'), 'temperature' => __('Qizdirilsa')],
            'labels' => [
                'carriers' => ['metal' => __('elektronlar'), 'liquid' => __('ionlar'), 'gas' => __('ionlar va elektronlar'), 'vacuum' => __('katoddan chiqqan elektronlar')],
                'warm' => ['metal' => __('qarshilik ortadi'), 'liquid' => __('qarshilik kamayadi'), 'gas' => __('ionlanish osonlashadi'), 'vacuum' => __('tok ortadi')],
                'notes' => [
                    'metal' => __('Elektronlar panjara ionlari orasidan musbat qutbga siljiydi.'),
                    'liquid' => __('Musbat ionlar katodga, manfiylari anodga boradi va modda ajraladi.'),
                    'gas' => __('Oddiy gaz — dielektrik. Kuchli maydonda atomlar ionlanadi va razryad boshlanadi: chaqmoq, neon lampa.'),
                    'vacuum' => __('Qizigan katod elektron chiqaradi — termoelektron emissiya.'),
                ],
            ],
            'theory' => __("Metallda tokni erkin elektronlar, elektrolitda musbat va manfiy ionlar, gazda ionlar va elektronlar tashiydi. Vakuumda zaryad yo'q, tok uchun katodni qizdirib elektron chiqarish kerak."),
            'formula' => null,
            'tasks' => [__('Gazda qaysi kuchlanishda razryad boshlanadi?'), __("Vakuumda katod sovuq bo'lsa, tok bormi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function magneticMaterials(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Modda turi'), ['dia' => __('Diamagnetik (mis)'), 'para' => __('Paramagnetik (alyuminiy)'), 'ferro' => __('Ferromagnetik (temir)')], 'ferro'),
                self::range('field', __('Tashqi magnit maydon'), 0, 100, 5, 0, '%'),
                self::range('temperature', __('Namuna temperaturasi'), 20, 1000, 10, 20, '°C'),
            ],
            'readouts' => ['mu' => __('Magnit singdiruvchanlik μ'), 'action' => __('Magnitga munosabati'), 'own' => __('Qoldiq magnitlanish')],
            'labels' => [
                'actions' => [__('kuchsiz itariladi'), __('kuchsiz tortiladi'), __('kuchli tortiladi')],
                'stays' => __('saqlandi'),
                'gone' => __("yo'q"),
                'curie' => __("Kyuri nuqtasidan yuqori: issiqlik harakati domenlarni buzdi, temir paramagnetik bo'ldi."),
                'notes' => [
                    'dia' => __("Atomlarda tashqi maydonga qarshi kichik toklar hosil bo'ladi."),
                    'para' => __('Atomlar kichik magnitchalar, lekin issiqlik harakati ularni tartibsizlaydi.'),
                    'ferro' => __("Domenlar tashqi maydon bo'ylab buriladi va maydon olingandan keyin ham qisman shunday qoladi."),
                ],
            ],
            'theory' => __("Diamagnetik (mis, suv) maydonni biroz susaytiradi, paramagnetik (alyuminiy) biroz kuchaytiradi. Ferromagnetikda (temir) domenlar buriladi va maydon minglab marta kuchayadi. Kyuri temperaturasidan yuqorida ferromagnitlik yo'qoladi."),
            'formula' => 'B = μ · B₀',
            'tasks' => [__("Temirni magnitlab, maydonni o'chiring: nima qoldi?"), __('Temirni 770 °C dan yuqori qizdiring.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function magneticFlux(): array
    {
        return [
            'controls' => [
                self::range('field', __('Magnit induksiya'), 0.1, 1, 0.1, 0.5, 'T'),
                self::range('area', __('Ramka yuzi'), 20, 200, 10, 100, 'cm²'),
                self::range('turns', __("O'ramlar soni"), 1, 100, 1, 50, ''),
                self::range('spin', __('Aylanish burchak tezligi'), 0, 6, 0.5, 2, 'rad/s'),
                self::range('angle', __('Normal burchagi'), 0, 180, 5, 0, '°'),
            ],
            'readouts' => ['flux' => __('Magnit oqim'), 'emf' => __('Induksiya EYK'), 'angle' => __('Hozirgi burchak')],
            'labels' => [
                'spins' => __("Ramka aylanmoqda: oqim o'zgaradi va o'zgaruvchan EYK hosil bo'ladi."),
                'still' => __("Ramka tinch: oqim bor, lekin o'zgarmaydi, shuning uchun EYK yo'q."),
            ],
            'theory' => __("Magnit oqim maydon induksiyasi, yuza va normal bilan orasidagi burchak kosinusi ko'paytmasiga teng. Induksiya EYK magnit oqimning o'zgarish tezligiga proporsional: oqim eng tez o'zgarganda EYK eng katta."),
            'formula' => 'Φ = BS cos α, ε = −N · ΔΦ / Δt',
            'tasks' => [__("Oqim maksimal bo'lganda EYK nechaga teng?"), __("Ramka to'xtatilsa, EYK nega yo'qoladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function acResistances(): array
    {
        return [
            'controls' => [
                self::choice('element', __('Zanjirdagi element'), ['active' => __('Rezistor'), 'coil' => __("G'altak"), 'capacitor' => __('Kondensator')], 'active'),
                self::range('frequency', __('Tok chastotasi'), 10, 200, 5, 50, 'Hz'),
                self::range('resistance', __('Aktiv qarshilik'), 5, 100, 5, 40, 'Ω', ['element' => ['active']]),
                self::range('inductance', __("G'altak induktivligi"), 20, 500, 10, 100, 'mH', ['element' => ['coil']]),
                self::range('capacity', __("Kondensator sig'imi"), 10, 500, 10, 100, 'µF', ['element' => ['capacitor']]),
            ],
            'readouts' => ['value' => __('Element qarshiligi'), 'current' => __('20 V dagi tok amplitudasi'), 'phase' => __('Tokning fazasi')],
            'labels' => [
                'phases' => ['active' => __('bir xil'), 'coil' => __('90° orqada'), 'capacitor' => __('90° oldinda')],
                'notes' => [
                    'active' => __('Aktiv qarshilikda elektr energiyasi issiqlikka aylanadi.'),
                    'coil' => __("G'altakdagi o'zinduksiya tokning o'zgarishini kechiktiradi."),
                    'capacitor' => __('Tok kondensatorni zaryadlaydi, kuchlanish undan keyin ortadi.'),
                ],
            ],
            'theory' => __("Rezistorda tok va kuchlanish bir fazada. G'altakda tok kuchlanishdan chorak davr orqada qoladi, kondensatorda esa oldinda yuradi. Induktiv qarshilik chastota bilan ortadi, sig'imli qarshilik kamayadi."),
            'formula' => 'Xₗ = ωL, X꜀ = 1 / (ωC)',
            'tasks' => [__('Chastotani 2 marta oshirib, uch qarshilikni solishtiring.'), __("Kondensator o'zgarmas tokni nega o'tkazmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function acPowerFactor(): array
    {
        return [
            'controls' => [
                self::range('resistance', __('Aktiv qarshilik'), 10, 100, 5, 40, 'Ω'),
                self::range('inductance', __("G'altak induktivligi"), 20, 500, 10, 200, 'mH'),
                self::range('capacity', __("Kondensator sig'imi"), 10, 300, 5, 100, 'µF'),
                self::range('frequency', __('Tok chastotasi'), 20, 100, 1, 50, 'Hz'),
            ],
            'readouts' => ['z' => __("To'la qarshilik"), 'current' => __('220 V dagi tok'), 'cos' => __('Quvvat koeffitsiyenti cos φ'), 'power' => __('Aktiv quvvat')],
            'labels' => [
                'resonance' => __("Rezonans: induktiv va sig'imli qarshiliklar bir-birini yo'qotdi."),
                'coil' => __('Induktiv qarshilik katta: tok kuchlanishdan orqada.'),
                'capacitor' => __("Sig'imli qarshilik katta: tok kuchlanishdan oldinda."),
            ],
            'theory' => __("Ketma-ket RLC zanjirda qarshiliklar vektor kabi qo'shiladi. Quvvat koeffitsiyenti cos φ energiyaning qancha qismi foydali ishlatilishini ko'rsatadi. Xₗ = X꜀ bo'lganda rezonans yuz beradi: tok eng katta, cos φ = 1."),
            'formula' => 'I = U / Z, P = IU cos φ',
            'tasks' => [__("Chastotani o'zgartirib rezonansni toping."), __('Zavodlarda cos φ ni nega oshirishadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function radioModulation(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Modulyatsiya turi'), ['am' => __('AM (amplituda)'), 'fm' => __('FM (chastota)')], 'am'),
                self::range('carrier', __('Tashuvchi chastotasi'), 30, 150, 5, 100, 'MHz'),
                self::range('sound', __('Tovush chastotasi (nisbiy)'), 0.5, 3, 0.1, 1.2, ''),
                self::toggle('tuned', __('Qabul qilgich sozlangan'), true),
            ],
            'readouts' => ['wave' => __("To'lqin uzunligi"), 'kind' => __('Modulyatsiya'), 'received' => __('Karnayda')],
            'labels' => [
                'clear' => __('aniq tovush'),
                'noise' => __('shovqin'),
                'titles' => [__('Signal qabul qilindi'), __('Boshqa chastota')],
                'rows' => [__('Tovush signali'), __("Tashuvchi to'lqin"), __("Uzatiladigan to'lqin"), __('Qabul qilingan signal')],
                'off' => __("Kontur stansiya chastotasiga sozlanmagan, rezonans yo'q."),
                'notes' => [
                    'am' => __("Tashuvchi to'lqin amplitudasi tovushga mos o'zgaradi."),
                    'fm' => __("Amplituda o'zgarmaydi, chastota tovushga mos ortib-kamayadi, shovqin kam."),
                ],
            ],
            'theory' => __("Tovush chastotasi past, uni antenna uzoqqa tarqata olmaydi. Shuning uchun yuqori chastotali tashuvchi to'lqin tovush signali bilan o'zgartiriladi — modulyatsiya. Qabul qilgich kerakli chastotaga sozlanadi va tovushni ajratib oladi — detektorlash."),
            'formula' => 'λ = c / ν',
            'tasks' => [__('AM va FM signallarining farqini toping.'), __("100 MHz to'lqin uzunligi necha metr?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function thermalRadiation(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Jism temperaturasi'), 1000, 10000, 100, 3000, 'K'),
                self::toggle('classic', __("Klassik nazariyani ko'rsatish"), false),
            ],
            'readouts' => ['peak' => __("Maksimum to'lqin uzunligi"), 'power' => __('1 m² dan quvvat'), 'quantum' => __("Shu to'lqin kvanti")],
            'labels' => [
                'axis' => __('yorqinlik'),
                'titles' => [__("To'q qizil cho'g'"), __('Sariq-qizil nur'), __('Oq nur'), __("Ko'kish-oq nur")],
                'note' => __("Temperatura ortishi bilan maksimum chapga, qisqa to'lqinlarga siljiydi."),
                'classic' => __("Qizil chiziq — klassik nazariya: qisqa to'lqinlarda cheksiz ketadi (ultrabinafsha halokat)."),
            ],
            'theory' => __("Qizigan jism nur chiqaradi. Temperatura oshsa, nurlanish kuchayadi va spektr maksimumi qisqa to'lqinlarga siljiydi. Klassik fizika buni tushuntira olmadi. Plank energiya alohida porsiyalar — kvantlar bilan chiqariladi, deb taxmin qildi."),
            'formula' => 'E = hν, λₘ = b / T',
            'tasks' => [__("Quyosh (5800 K) maksimumi qaysi rangga to'g'ri keladi?"), __("Klassik nazariya chizig'i qayerda xato qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function comptonEffect(): array
    {
        return [
            'controls' => [
                self::range('wave', __("Foton to'lqin uzunligi"), 2, 12, 0.5, 5, 'pm'),
                self::range('angle', __('Sochilish burchagi'), 0, 180, 5, 90, '°'),
            ],
            'readouts' => ['shift' => __("To'lqin uzunligi siljishi"), 'out' => __("Sochilgan foton to'lqini"), 'energy' => __('Elektron olgan energiya')],
            'labels' => [
                'zero' => __("Foton og'madi: energiya berilmadi."),
                'back' => __('Foton orqaga qaytdi: elektronga eng katta energiya berildi.'),
                'note' => __("To'qnashuvda energiya va impuls saqlanadi."),
            ],
            'theory' => __("Rentgen fotoni elektronga urilganda unga energiya va impulsining bir qismini beradi. Sochilgan fotonning to'lqin uzunligi ortadi. Bu fotonning zarra kabi impulsi borligini isbotlaydi. Yorug'likning kimyoviy ta'siri (fotosintez, fotografiya) ham kvantlar bilan tushuntiriladi."),
            'formula' => 'Δλ = h / (mc) · (1 − cos θ)',
            'tasks' => [__('Qaysi burchakda siljish eng katta?'), __("Ko'rinadigan yorug'likda bu effekt nega sezilmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function deBroglieWaves(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Zarra'), ['electron' => __('Elektron'), 'proton' => __('Proton'), 'ball' => __("Tennis to'pi")], 'electron'),
                self::range('voltage', __('Tezlatuvchi kuchlanish'), 20, 500, 10, 100, 'V', ['body' => ['electron', 'proton']]),
                self::range('rate', __('Bir sekundda uchgan zarralar'), 5, 200, 5, 60, ''),
                self::toggle('watch', __('Tirqishni kuzatish'), false) + ['showIf' => ['body' => ['electron']]],
                self::button('again', __('Ekranni tozalash')),
            ],
            'readouts' => ['length' => __("To'lqin uzunligi"), 'count' => __('Ekranga tushgan zarralar'), 'picture' => __('Ekrandagi manzara')],
            'labels' => [
                'stripes' => [__("interferensiya yo'llari"), __("yo'l-yo'l emas")],
                'watched' => __("Elektron qaysi tirqishdan o'tgani aniqlansa, interferensiya yo'qoladi."),
                'notes' => [
                    'electron' => __("Har bir elektron bitta nuqta qoldiradi, ko'p nuqta esa to'lqin manzarasini beradi."),
                    'proton' => __("Proton 1836 marta og'ir: to'lqini juda qisqa, bu tirqishlarda yo'llar ko'rinmaydi."),
                    'ball' => __("To'pning to'lqin uzunligi atomdan milliard-milliard marta kichik: u oddiy jism kabi uchadi."),
                ],
            ],
            'theory' => __("Yorug'lik ham to'lqin, ham zarra xossasiga ega. De Broyl bu ikkiyoqlamalik hamma zarralarga xosligini aytdi. Elektronlar ikki tirqishdan o'tganda interferensiya manzarasi hosil bo'ladi. Og'ir jismlarda to'lqin uzunligi juda kichik."),
            'formula' => 'λ = h / (mv)',
            'tasks' => [__("Kuchlanishni oshiring: yo'llar oralig'i qanday o'zgaradi?"), __("Tirqish yonida kuzatuvchi tursa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function rutherfordScattering(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Atom modeli'), ['nucleus' => __('Rezerford (yadroli)'), 'pudding' => __('Tomson («mayizli puding»)')], 'nucleus'),
                self::range('energy', __('α-zarra energiyasi'), 2, 10, 0.5, 5, 'MeV'),
                self::range('charge', __('Yadro zaryadi'), 13, 92, 1, 79, '', ['model' => ['nucleus']]),
                self::range('rate', __('Zarralar oqimi'), 2, 20, 1, 8, ''),
                self::button('again', __('Qayta sanash')),
            ],
            'readouts' => ['straight' => __("To'g'ri o'tdi"), 'bent' => __("Og'di"), 'back' => __('Orqaga qaytdi')],
            'labels' => [
                'notes' => [
                    'nucleus' => __("Yadroga yaqin o'tgan zarra kuchli itariladi. Rasmda yadro juda kattalashtirilgan."),
                    'pudding' => __("Musbat zaryad butun atomga yoyilgan: maydon kuchsiz, zarralar deyarli og'maydi."),
                ],
            ],
            'theory' => __("Rezerford yupqa oltin varaqni α-zarralar bilan nurlantirdi. Ko'pchiligi to'g'ri o'tdi, ba'zilari og'di, juda ozi orqaga qaytdi. Demak, atomning musbat zaryadi va deyarli butun massasi kichkina yadroda to'plangan."),
            'formula' => null,
            'tasks' => [__('Tomson modelida orqaga qaytgan zarralar bormi?'), __("Yadro zaryadini kamaytirsangiz, nima o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function laserLab(): array
    {
        return [
            'controls' => [
                self::range('pump', __('Damlash quvvati'), 0, 100, 5, 70, '%'),
                self::choice('wave', __('Nur rangi'), [633 => __('Qizil (633 nm)'), 532 => __('Yashil (532 nm)'), 450 => __("Ko'k (450 nm)")], '633'),
            ],
            'readouts' => ['excited' => __("Uyg'ongan atomlar"), 'beam' => __('Lazer nuri'), 'wave' => __("To'lqin uzunligi")],
            'labels' => [
                'on' => __('nur bor'),
                'off' => __("yo'q"),
                'workTitle' => __('Majburiy nurlanish'),
                'weakTitle' => __('Damlash yetarli emas'),
                'work' => __("Uyg'ongan atomlar ko'p: fotonlar ko'zgular orasida ko'payib, bir qismi tashqariga chiqadi."),
                'weak' => __("Uyg'ongan atomlar kam: fotonlar tasodifiy yo'nalishda tarqaladi."),
            ],
            'theory' => __("Lazerda damlash atomlarni uyg'ongan holatga o'tkazadi. Uchib o'tgan foton uyg'ongan atomdan aynan o'ziga o'xshash fotonni chiqaradi — majburiy nurlanish. Nur bir rangli, bir yo'nalishli va kogerent bo'ladi. Tibbiyot, aloqa va metall kesishda ishlatiladi."),
            'formula' => 'hν = E₂ − E₁',
            'tasks' => [__("Qaysi damlashda nur paydo bo'ladi?"), __('Lazer nuriga nega tik qarash mumkin emas?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function bindingEnergy(): array
    {
        return [
            'controls' => [
                self::choice('nucleus', __('Atom yadrosi'), ['deuterium' => __('Deyteriy'), 'helium' => __('Geliy-4'), 'carbon' => __('Uglerod-12'), 'iron' => __('Temir-56'), 'uranium' => __('Uran-235')], 'helium'),
                self::button('again', __('Qayta birlashtirish')),
            ],
            'readouts' => ['energy' => __("Bog'lanish energiyasi"), 'defect' => __('Massa defekti'), 'per' => __('Bitta nuklonga')],
            'labels' => [
                'axis' => __('E/A, MeV'),
                'notes' => [
                    'deuterium' => __("Eng oddiy murakkab yadro, bog'lanishi kuchsiz."),
                    'helium' => __("Yengil yadrolar ichida juda mustahkam, shuning uchun α-zarra bo'lib uchib chiqadi."),
                    'carbon' => __('Uglerod-12 massasi atom birligi uchun asos qilib olingan.'),
                    'iron' => __('Eng mustahkam yadrolardan biri: 8.8 MeV.'),
                    'uranium' => __("Og'ir yadroda protonlar itarishishi bog'lanishni susaytiradi."),
                ],
            ],
            'theory' => __("Yadro massasi uni tashkil etgan nuklonlar massasi yig'indisidan kichik. Bu farq massa defekti deyiladi va bog'lanish energiyasiga mos keladi. Solishtirma bog'lanish energiyasi temir atrofida eng katta, shuning uchun yengil yadrolar qo'shilganda ham, og'irlari bo'linganda ham energiya ajraladi."),
            'formula' => 'E = Δm · c², Δm = Zmₚ + Nmₙ − M',
            'tasks' => [__('Qaysi yadro eng mustahkam?'), __("Uran bo'linganda nega energiya ajraladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function nuclearReactions(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Reaksiya turi'), ['fission' => __("Uran bo'linishi"), 'fusion' => __('Termoyadro sintezi')], 'fission'),
                self::range('temperature', __('Plazma temperaturasi (mln K)'), 1, 150, 1, 100, '', ['kind' => ['fusion']]),
                self::button('again', __('Qaytadan boshlash')),
            ],
            'readouts' => ['energy' => __('Ajralgan energiya'), 'per' => __('Bitta nuklonga energiya'), 'sum' => __('Massa sonlari')],
            'labels' => [
                'fission' => __("Sekin neytron yadroni beqaror qiladi, bo'laklar katta tezlikda uchadi."),
                'fusion' => __('Yadrolar yetarlicha yaqinlashdi, yadro kuchlari ularni birlashtirdi.'),
                'cold' => __('Temperatura past: musbat yadrolar bir-biridan itarilib qaytadi.'),
            ],
            'theory' => __("Og'ir yadro neytron yutib ikkiga bo'linadi va 2–3 ta yangi neytron chiqaradi. Yengil yadrolar qo'shilishi uchun o'n millionlab gradus kerak: faqat shunda ular itarishish kuchini yengadi. Quyoshda aynan sintez ketadi."),
            'formula' => 'E = Δm · c²',
            'tasks' => [__('Zaryad va massa sonlari saqlanishini tekshiring.'), __("1 kg yoqilg'idan qaysi reaksiya ko'proq energiya beradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function elementaryParticles(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rsatiladigan bo'lim"), ['body' => __('Zarralar'), 'force' => __("O'zaro ta'sirlar")], 'body'),
                self::choice('body', __('Elementar zarra'), [
                    'proton' => __('Proton'),
                    'neutron' => __('Neytron'),
                    'electron' => __('Elektron'),
                    'pion' => __('Pi-mezon'),
                    'photon' => __('Foton'),
                    'neutrino' => __('Neytrino'),
                ], 'proton') + ['showIf' => ['view' => ['body']]],
                self::choice('force', __("O'zaro ta'sir turi"), ['strong' => __('Kuchli'), 'electromagnetic' => __('Elektromagnit'), 'weak' => __('Kuchsiz'), 'gravity' => __('Gravitatsion')], 'strong') + ['showIf' => ['view' => ['force']]],
            ],
            'readouts' => ['charge' => __('Zaryad yoki nisbiy kuch'), 'mass' => __("Massa yoki ta'sir radiusi"), 'group' => __('Turi yoki tashuvchisi')],
            'labels' => [
                'bodies' => [
                    'proton' => ['+1', __('938 MeV'), __('adron (uud)'), __('Ikki u va bitta d kvarkdan iborat, barqaror zarra.')],
                    'neutron' => ['0', __('940 MeV'), __('adron (udd)'), __('Erkin neytron 15 daqiqada yemiriladi, yadroda esa barqaror.')],
                    'electron' => ['−1', __('0.511 MeV'), __('lepton'), __('Ichki tuzilishi topilmagan, haqiqiy elementar zarra.')],
                    'pion' => ['+1', __('140 MeV'), __('mezon (u va anti-d)'), __('Kvark va antikvarkdan iborat, juda tez yemiriladi.')],
                    'photon' => ['0', '0', __('kvant'), __("Elektromagnit maydon kvanti, doim yorug'lik tezligida harakatlanadi.")],
                    'neutrino' => ['0', __('deyarli 0'), __('lepton'), __("Modda bilan deyarli ta'sirlashmaydi va Yerdan bemalol o'tib ketadi.")],
                ],
                'forces' => [
                    'strong' => ['1', __('10⁻¹⁵ m'), __('glyuon'), __('Kvarklarni proton va neytron ichida, nuklonlarni yadroda ushlab turadi.')],
                    'electromagnetic' => ['10⁻²', __('cheksiz'), __('foton'), __("Atom, molekula va hamma kimyoviy bog'lanishlarni belgilaydi.")],
                    'weak' => ['10⁻⁶', __('10⁻¹⁸ m'), __('W va Z bozonlar'), __('Beta-yemirilishni keltirib chiqaradi: neytron protonga aylanadi.')],
                    'gravity' => ['10⁻³⁸', __('cheksiz'), __('graviton (faraz)'), __('Sayyora va yulduzlar harakatini boshqaradi, zarralar olamida sezilmaydi.')],
                ],
            ],
            'theory' => __("Zarralar leptonlar (elektron, neytrino), adronlar (proton, neytron) va o'zaro ta'sir tashuvchilariga bo'linadi. Adronlar kvarklardan tuzilgan. Tabiatda to'rtta fundamental o'zaro ta'sir bor: kuchli, elektromagnit, kuchsiz va gravitatsion."),
            'formula' => 'u: +⅔, d: −⅓',
            'tasks' => [__('Kvarklar zaryadidan proton va neytron zaryadini hisoblang.'), __('Qaysi kuch atom yadrosini ushlab turadi?')],
        ];
    }
}
