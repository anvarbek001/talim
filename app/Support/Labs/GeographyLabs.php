<?php

namespace App\Support\Labs;

/**
 * Geografiya fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait GeographyLabs
{
    /**
     * @return Lab
     */
    private static function solarSystem(): array
    {
        return [
            'controls' => [
                self::choice('planet', __('Sayyora'), [
                    'none' => __('Umumiy ko\'rinish'), 'mercury' => __('Merkuriy'), 'venus' => __('Venera'), 'earth' => __('Yer'), 'mars' => __('Mars'),
                    'jupiter' => __('Yupiter'), 'saturn' => __('Saturn'), 'uranus' => __('Uran'), 'neptune' => __('Neptun'),
                ], 'none'),
                self::range('speed', __('Tezlik'), 1, 200, 1, 20, __('kun/soniya')),
                self::toggle('orbits', __('Orbitalarni ko\'rsatish'), true),
            ],
            'readouts' => [
                'elapsed' => __("O'tgan vaqt"),
                'diameter' => __('Diametri'),
                'distance' => __("Quyoshdan o'rtacha masofa"),
                'year' => __('Bir yili'),
                'day' => __("O'z o'qi atrofida aylanishi"),
                'temperature' => __("O'rtacha harorat"),
            ],
            'labels' => [
                'sun' => __('Quyosh'), 'km' => 'km', 'mln' => __('mln km'), 'days' => __('kun'), 'years' => __('yil'), 'hours' => __('soat'),
            ],
            'theory' => __("Sayyora Quyoshdan qancha uzoq bo'lsa, shuncha sekin va uzoq aylanadi. Harakat vaqtlari haqiqiy nisbatda, o'lchamlar va masofalar esa ekranga sig'ishi uchun qisqartirilgan. Quyoshga yaqin to'rtta sayyora qattiq, qolgan to'rttasi gaz va muzdan iborat."),
            'formula' => null,
            'tasks' => [
                __('Yer bir marta aylanguncha Merkuriy necha marta aylanadi?'),
                __('Venera Quyoshga Merkuriydan uzoqroq, lekin issiqroq. Nega?'),
                __('Qaysi sayyoraning kuni yilidan uzun?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function seasons(): array
    {
        return [
            'controls' => [
                self::range('day', __('Yil kuni'), 1, 365, 1, 172),
                self::toggle('move', __('Yil davomida harakat'), true),
                self::range('tilt', __("Yer o'qi qiyaligi"), 0, 45, 0.5, 23.5, '°'),
                self::choice('view', __("Ko'rinish"), ['orbit' => __('Orbita'), 'earth' => __('Yerga yaqin')], 'orbit'),
            ],
            'readouts' => [
                'date' => __('Sana'),
                'season' => __('Shimoliy yarimsharda'),
                'south' => __('Janubiy yarimsharda'),
                'daylight' => __('Toshkentda kun uzunligi'),
                'altitude' => __('Toshkentda tushki Quyosh balandligi'),
            ],
            'labels' => [
                'months' => [__('yanvar'), __('fevral'), __('mart'), __('aprel'), __('may'), __('iyun'), __('iyul'), __('avgust'), __('sentabr'), __('oktabr'), __('noyabr'), __('dekabr')],
                'seasons' => [__('Bahor'), __('Yoz'), __('Kuz'), __('Qish')], 'same' => __('Fasllar almashmaydi'),
                'hour' => __('soat'), 'minute' => __('daqiqa'), 'tashkent' => __('Toshkent'),
            ],
            'theory' => __("Fasllar Yer Quyoshga yaqinlashgani uchun emas, o'qi qiya bo'lgani uchun almashadi. Yozda shimoliy yarimshar Quyoshga og'adi: nurlar tikroq tushadi va kun uzayadi. O'lchamlar va masofa haqiqiy nisbatda emas."),
            'formula' => null,
            'tasks' => [
                __("Qiyalikni 0° qiling: kun uzunligi yil davomida o'zgaradimi?"),
                __('Toshkentda eng uzun kun qaysi sanaga to\'g\'ri keladi?'),
                __('Bizda yoz bo\'lganda Avstraliyada qaysi fasl?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function volcano(): array
    {
        return [
            'controls' => [
                self::range('gas', __('Magmadagi gaz'), 0, 100, 5, 60, '%'),
                self::range('viscosity', __('Magma quyuqligi'), 0, 100, 5, 60, '%'),
                self::button('erupt', __('Otilishni boshlash')),
                self::toggle('names', __('Nomlarini ko\'rsatish'), true),
            ],
            'readouts' => [
                'type' => __('Otilish turi'),
                'shape' => __('Vulqon shakli'),
                'state' => __('Vulqon holati'),
            ],
            'labels' => [
                'chamber' => __("Magma o'chog'i"), 'vent' => __("Vulqon bo'g'zi"), 'crater' => __('Krater'), 'lava' => __('Lava oqimi'), 'ash' => __('Kul buluti'),
                'calm' => __('Tinch, lava oqib chiqadi'), 'medium' => __("O'rtacha, lava favvorasi"), 'explosive' => __('Portlashli, kul va toshlar otiladi'),
                'shield' => __('Yassi, qalqonsimon'), 'cone' => __('Tik, konussimon'), 'sleeping' => __("Bosim to'planmoqda"), 'erupting' => __('Otilmoqda'),
            ],
            'theory' => __("Magma yuzaga chiqsa, lava deyiladi. Suyuq magmadan gaz oson chiqib ketadi va lava tinch oqadi. Quyuq magmada gaz qamalib qoladi, bosim oshadi va kuchli portlash bo'ladi."),
            'formula' => null,
            'tasks' => [
                __('Suyuq magma va oz gaz bilan otilishni kuzating: Gavayi vulqonlari shunday.'),
                __('Gaz va quyuqlikni eng yuqoriga qo\'ying: nima o\'zgardi?'),
                __('Quyuq lava nega tik tog\' hosil qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function aralSea(): array
    {
        return [
            'controls' => [
                self::range('year', __('Yil'), 1960, 2018, 1, 1960),
                self::toggle('move', __("Yillar o'tsin"), true),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => [
                'area' => __('Maydoni'), 'share' => __('1960-yilga nisbatan'), 'volume' => __('Suv hajmi'),
                'level' => __('Katta Orol sathi'), 'salinity' => __("Katta Orol sho'rligi"), 'small' => __("Kichik Orol sho'rligi"),
            ],
            'labels' => [
                'meter' => __('m'), 'gram' => __('g/l'), 'km2' => __('km²'), 'km3' => __('km³'), 'over' => __(":value g/l dan ko'p"), 'thousand' => __('ming'), 'smallSea' => __('Kichik Orol'), 'largeSea' => __('Katta Orol'),
                'desert' => __('Orolqum'), 'syr' => __('Sirdaryo'), 'amu' => __('Amudaryo'), 'muynak' => __("Mo'ynoq"), 'aralsk' => __('Orolsk'),
                'chart' => __('Maydoni, ming km²'), 'shore' => __("1960-yilgi qirg'oq"),
            ],
            'theory' => __("1960-yillardan Amudaryo va Sirdaryo suvi asosan paxta va sholi dalalariga burildi, dengiz esa quriy boshladi. O'rnida Orolqum cho'li paydo bo'ldi, undan tuzli chang ko'tariladi. 2005-yilgi Ko'karol to'g'oni Kichik Orolni saqlab qoldi. Raqamlar manbasi: Micklin va boshqalar, 2020 (1960, 1971, 1976, 1989, 2009, 2014, 2018-yillar); oraliq yillar taxminiy hisoblangan. Xarita sxematik."),
            'formula' => null,
            'tasks' => [
                __('Dengiz maydoni qaysi yilda ikki marta kamaygan?'),
                __("Suv kamayganda sho'rlik nega ortadi?"),
                __('Orolqumga saksovul ekish nimaga yordam beradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function climate(): array
    {
        return [
            'controls' => [
                self::choice('city', __('Shahar'), ['tashkent' => __('Toshkent'), 'samarkand' => __('Samarqand'), 'fergana' => __("Farg'ona"), 'termez' => __('Termiz'), 'nukus' => __('Nukus')], 'tashkent'),
                self::range('month', __('Oy (raqami)'), 1, 12, 1, 1),
                self::toggle('move', __("Oylar o'tsin"), false),
                self::toggle('compare', __('Barcha shaharlarni solishtirish'), false),
            ],
            'readouts' => [
                'now' => __('Tanlangan oy'), 'temperature' => __("Oylik o'rtacha harorat"), 'rain' => __("Oylik yog'in"),
                'yearTemperature' => __("Yillik o'rtacha harorat"), 'yearRain' => __("Yillik yog'in"), 'range' => __('Yillik harorat farqi'),
            ],
            'labels' => [
                'months' => [__('Yanvar'), __('Fevral'), __('Mart'), __('Aprel'), __('May'), __('Iyun'), __('Iyul'), __('Avgust'), __('Sentabr'), __('Oktabr'), __('Noyabr'), __('Dekabr')],
                'mm' => __('mm'), 'temperature' => __('Harorat, °C'), 'rain' => __("Yog'in, mm"),
            ],
            'theory' => __("Iqlim diagrammasida chiziq oylik haroratni, ustunlar yog'in miqdorini ko'rsatadi. O'zbekiston iqlimi keskin kontinental: yozi issiq va quruq, yog'in asosan qish va bahorda tushadi. Ma'lumotlar 1991–2020-yillar o'rtachasi."),
            'formula' => null,
            'tasks' => [
                __("Qaysi shaharda yog'in eng kam? Nega?"),
                __('Termiz qishda Nukusdan necha daraja iliqroq?'),
                __("Yozda yog'in deyarli yo'q. Dehqonchilik nimaga tayanadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function atmosphere(): array
    {
        return [
            'controls' => [
                self::range('height', __('Balandlik'), 0, 120, 0.5, 0, 'km'),
                self::toggle('move', __("Zond ko'tarilsin"), true),
            ],
            'readouts' => ['layer' => __('Qatlam'), 'temperature' => __('Harorat'), 'pressure' => __('Bosim'), 'share' => __('Yer yuzasidagi bosimga nisbatan')],
            'labels' => [
                'layers' => [
                    [__('Troposfera'), __("Havoning qariyb 80 foizi shu yerda. Bulutlar, yomg'ir va shamol shu qatlamda hosil bo'ladi.")],
                    [__('Stratosfera'), __("Ozon qatlami quyoshning zararli nurlarini yutadi, shuning uchun balandlik bilan harorat ko'tariladi.")],
                    [__('Mezosfera'), __("Eng sovuq qatlam. Meteorlarning ko'pi shu yerda yonib ketadi.")],
                    [__('Termosfera'), __("Havo juda siyrak, qutb yog'dusi shu yerda paydo bo'ladi. Kosmik stansiya bundan ham balandda, 400 km atrofida uchadi.")],
                ],
                'peak' => __('Hazrati Sulton, 4643 m'), 'everest' => __('Everest, 8849 m'), 'plane' => __('Samolyot'), 'ozone' => __('Ozon qatlami'),
                'meteor' => __('Meteorlar'), 'aurora' => __("Qutb yog'dusi"), 'karman' => __('Kosmos chegarasi, 100 km'), 'temperature' => __('Harorat'),
            ],
            'theory' => __("Balandlik oshgan sari havo siyraklashadi va bosim kamayadi. Harorat esa qatlamdan qatlamga goh pasayadi, goh ko'tariladi: qatlamlar aynan shunga qarab ajratilgan. Qiymatlar o'rta kengliklar uchun standart atmosfera modelidan olingan."),
            'formula' => null,
            'tasks' => [
                __("O'zbekistonning eng baland cho'qqisida bosim yer yuzasidagidan necha marta kam?"),
                __('Troposferada har 1 km da harorat qancha pasayadi?'),
                __("Tog'da suv nega 100 °C dan past haroratda qaynaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function plates(): array
    {
        return [
            'controls' => [
                self::choice('boundary', __('Chegara turi'), [
                    'collision' => __("Materiklar to'qnashuvi"), 'subduction' => __("Okean materik ostiga cho'kadi"),
                    'divergent' => __('Plitalar uzoqlashadi'), 'transform' => __('Yonma-yon siljiydi'),
                ], 'collision'),
                self::range('speed', __('Plitalar tezligi'), 1, 10, 0.5, 4.5, __('sm/yil')),
                self::button('restart', __('Qaytadan boshlash')),
            ],
            'readouts' => ['time' => __("O'tgan vaqt"), 'shift' => __('Siljish'), 'result' => __("Nima hosil bo'ladi"), 'example' => __('Misol')],
            'labels' => [
                'million' => __('mln yil'), 'km' => __('km'), 'mantle' => __('Mantiya'), 'continent' => __("Materik po'sti"), 'ocean' => __("Okean po'sti"), 'quake' => __('zilzila'),
                'collision' => [__("baland tog'lar"), __("Himolay tog'lari")],
                'subduction' => [__('chuqur botiq va vulqonlar'), __("And tog'lari")],
                'divergent' => [__("o'rta okean tizmasi, yangi po'st"), __("O'rta Atlantika tizmasi")],
                'transform' => [__("yer yorig'i, kuchli zilzilalar"), __("San-Andreas yorig'i")],
            ],
            'theory' => __("Yer po'sti bir necha katta plitaga bo'lingan, ular yiliga bir necha santimetr siljiydi. Plitalar chegarasida tog'lar, vulqonlar va zilzilalar ko'p. Hindiston plitasi Yevrosiyoni itarishda davom etmoqda: Tyanshan tog'lari ham, 1966-yilgi Toshkent zilzilasi ham shu kuch bilan bog'liq."),
            'formula' => null,
            'tasks' => [
                __("Plita yiliga 5 sm siljisa, 100 km yo'lni qancha vaqtda bosadi?"),
                __("O'zbekistonda nega zilzilalar bo'lib turadi?"),
                __('Atlantika okeani kengayyaptimi yoki torayyaptimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function coordinates(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Joy'), [
                    'tashkent' => __('Toshkent'), 'nukus' => __('Nukus'), 'termez' => __('Termiz'), 'london' => __('London'), 'cairo' => __('Qohira'),
                    'tokyo' => __('Tokio'), 'newyork' => __('Nyu-York'), 'rio' => __('Rio-de-Janeyro'), 'sydney' => __('Sidney'), 'custom' => __("O'zim tanlayman"),
                ], 'tashkent'),
                self::range('latitude', __('Kenglik'), -90, 90, 0.5, 41.5, '°'),
                self::range('longitude', __('Uzunlik'), -180, 180, 0.5, 69.5, '°'),
                self::toggle('grid', __('Meridian va parallellar'), true),
            ],
            'readouts' => ['position' => __('Koordinatalari'), 'hemisphere' => __('Yarimsharlar'), 'equator' => __('Ekvatorgacha masofa'), 'time' => __("Grinvichda 12:00 bo'lganda quyosh vaqti")],
            'labels' => [
                'north' => __('sh.k.'), 'south' => __('j.k.'), 'east' => __('sh.u.'), 'west' => __("g'.u."), 'km' => __('km'),
                'northern' => __('Shimoliy'), 'southern' => __('Janubiy'), 'eastern' => __('Sharqiy'), 'western' => __("G'arbiy"),
                'equator' => __('Ekvator'), 'greenwich' => __('Grinvich meridiani'),
            ],
            'theory' => __("Kenglik ekvatordan shimol yoki janubga, uzunlik Grinvich meridianidan sharq yoki g'arbga qarab o'lchanadi. Kenglikning 1° i taxminan 111 km. Yer 24 soatda 360° aylanadi, shuning uchun har 15° uzunlik 1 soat quyosh vaqtiga teng. Rasmiy vaqt davlat belgilagan mintaqaga qarab farq qilishi mumkin."),
            'formula' => __('15° = 1 soat'),
            'tasks' => [
                __('Toshkent va Nukusda quyosh vaqti necha daqiqa farq qiladi?'),
                __('40° shimoliy kenglikda yana qaysi yirik shaharlar bor?'),
                __("Uzunligi 0°, kengligi 0° bo'lgan nuqta qayerda?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function waterCycle(): array
    {
        return [
            'controls' => [
                self::range('sun', __('Quyosh issiqligi'), 0, 100, 5, 60, '%'),
                self::range('temperature', __("Tog'dagi harorat"), -15, 25, 1, 8, '°C'),
                self::toggle('forest', __("Yonbag'irda o'rmon bor"), true),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['evaporation' => __("Bug'lanish"), 'precipitation' => __("Yog'in"), 'river' => __('Daryo oqimi'), 'ground' => __('Yer ostiga singish')],
            'labels' => [
                'evaporation' => __("Bug'lanish"), 'condensation' => __('Kondensatsiya'), 'precipitation' => __("Yog'in"), 'river' => __('Daryo'), 'groundwater' => __('Yer osti suvi'), 'sea' => __("Dengiz, ko'l"),
                'rain' => __("yomg'ir"), 'snow' => __('qor'), 'none' => __("deyarli yo'q"), 'weak' => __('kuchsiz'), 'middle' => __("o'rta darajada"), 'strong' => __('kuchli'), 'stored' => __("qor bo'lib to'planadi"),
            ],
            'theory' => __("Quyosh isitgan suv bug'lanadi, balandda sovib tomchiga aylanadi va bulut hosil qiladi. Yog'in daryo va yer osti suvlari orqali yana dengizga qaytadi. Qishda tog'da to'plangan qor va muzliklar yozda erib, Amudaryo va Sirdaryoni suv bilan ta'minlaydi."),
            'formula' => null,
            'tasks' => [
                __("Tog'dagi haroratni 0 °C dan pastga tushiring: daryo oqimiga nima bo'ladi?"),
                __("O'rmonni olib tashlang: suv yer ostiga ko'proq singadimi?"),
                __("Tog'dagi muzliklar kamaysa, yozda sug'orish suviga qanday ta'sir qiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function dayNight(): array
    {
        return [
            'controls' => [
                self::range('hour', __('Grinvich vaqti'), 0, 23.5, 0.5, 7, __('soat')),
                self::toggle('move', __('Yer aylanadi'), true),
                self::choice('city', __('Shahar'), [
                    'tashkent' => __('Toshkent'),
                    'london' => __('London'),
                    'newyork' => __('Nyu-York'),
                    'tokyo' => __('Tokio'),
                    'sydney' => __('Sidney'),
                ], 'tashkent'),
                self::choice('season', __('Sana'), ['march' => __('21-mart'), 'june' => __('22-iyun'), 'december' => __('22-dekabr')], 'march'),
            ],
            'readouts' => [
                'time' => __('Shahardagi vaqt'),
                'tashkent' => __('Toshkentda'),
                'sun' => __('Quyosh balandligi'),
                'state' => __('Hozir u yerda'),
                'length' => __('Kun uzunligi'),
                'speed' => __('Aylanish tezligi'),
            ],
            'labels' => ['day' => __('kunduz'), 'night' => __('tun'), 'dusk' => __('tong yoki shom'), 'hours' => __('soat')],
            'theory' => __("Yer g'arbdan sharqqa aylanib, o'z o'qi atrofida 24 soatda to'liq bir marta buriladi. Quyoshga qaragan tomonda kunduz, teskarisida tun. Shuning uchun quyosh sharqdan chiqadi. Qizil o'q 23,4° ga og'gan: shu sababli yozda kun uzun, qishda qisqa. Yozgi vaqtga o'tish hisobga olinmagan."),
            'formula' => '360° : 24 = 15°',
            'tasks' => [
                __('Toshkentda tush payti Nyu-Yorkda soat necha?'),
                __('22-iyun va 22-dekabrda kun uzunligini solishtiring.'),
                __("Yer aylanmasa nima bo'lar edi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function earthInside(): array
    {
        return [
            'controls' => [
                self::range('depth', __('Chuqurlik'), 0, 6371, 1, 1500, 'km'),
            ],
            'readouts' => [
                'layer' => __('Qatlam'),
                'temperature' => __('Harorat'),
                'pressure' => __('Bosim'),
                'state' => __('Hozirgi holati'),
                'thickness' => __('Qalinligi'),
            ],
            'labels' => [
                'layers' => [
                    [
                        __("Yer po'sti"),
                        __('Eng yupqa qobiq: materikda 30–70 km, okean ostida 5–10 km.'),
                        __('qattiq'),
                        __('5–70 km'),
                    ],
                    [
                        __('Mantiya'),
                        __("Yer hajmining 80% dan ortig'i. Moddasi juda sekin oqadi va plitalarni harakatlantiradi."),
                        __('qattiq, lekin sekin oqadi'),
                        __('≈ 2900 km'),
                    ],
                    [
                        __('Tashqi yadro'),
                        __('Suyuq temir va nikel. Uning harakati Yer magnit maydonini hosil qiladi.'),
                        __('suyuq'),
                        __('≈ 2260 km'),
                    ],
                    [
                        __('Ichki yadro'),
                        __('Juda issiq, ammo ulkan bosim sabab qattiq.'),
                        __('juda qattiq'),
                        __('≈ 1220 km (radiusi)'),
                    ],
                ],
            ],
            'theory' => __("Yerning ichki tuzilishini zilzila to'lqinlari orqali bilib olishgan, chunki eng chuqur quduq (Kola, 12,3 km) po'stni ham teshib o'tmagan. Po'stda har 100 m da harorat o'rtacha 3 °C ortadi. Chizmada yer po'sti ko'rinishi uchun qalinroq chizilgan."),
            'formula' => null,
            'tasks' => [
                __('Tashqi yadro nega suyuq, ichkisi qattiq?'),
                __("2 km chuqurlikdagi konda harorat qancha bo'ladi?"),
                __('Yerni tuxum bilan solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function earthquake(): array
    {
        return [
            'controls' => [
                self::range('magnitude', __('Magnituda'), 3, 9, 0.1, 6.5),
                self::range('depth', __("O'choq chuqurligi"), 5, 70, 5, 20, 'km'),
                self::range('distance', __('Epitsentrdan uzoqlik'), 10, 150, 5, 80, 'km'),
                self::toggle('strong', __('Zilzilaga chidamli bino'), false),
                self::button('start', __('Zilzilani boshlash')),
            ],
            'readouts' => [
                'energy' => __('Energiya (M5 ga nisbatan)'),
                'intensity' => __('Shu joyda kuchi'),
                'p' => __("P-to'lqin yetadi"),
                's' => __("S-to'lqin yetadi"),
                'warning' => __('Ogohlantirish vaqti'),
                'damage' => __('Oqibati'),
            ],
            'labels' => [
                'ball' => __('ball'),
                'slight' => __('deyarli sezilmaydi'),
                'fright' => __('seziladi, buyumlar tebranadi'),
                'cracks' => __('devorlarda yoriqlar'),
                'collapse' => __("mustahkam bo'lmagan binolar qulaydi"),
                'focus' => __("o'choq"),
                'epicentre' => __('epitsentr'),
                'record' => __('seysmograf yozuvi'),
            ],
            'theory' => __("Magnituda ajralgan energiyani, ball esa ma'lum joydagi kuchni bildiradi. Magnituda 1 ga ortsa, energiya 32 marta ko'payadi. Ko'k P-to'lqin tez, lekin zaif, qizil S-to'lqin sekinroq va xavfliroq. 1966-yil 26-aprelda Toshkentda magnitudasi 5,2 bo'lgan, o'chog'i juda yaqin (8 km ga yaqin) zilzila 8 ballga yetgan. Ball formulasi taxminiy."),
            'formula' => null,
            'tasks' => [
                __("Chuqurlik 5 km va 70 km bo'lganda ballni solishtiring."),
                __('Zilzila vaqtida nima qilish kerak?'),
                __('M7 zilzila M5 dan necha marta kuchli energiya beradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function mapScale(): array
    {
        return [
            'controls' => [
                self::choice('scale', __('Masshtab'), [
                    '10000000' => '1 : 10 000 000',
                    '5000000' => '1 : 5 000 000',
                    '2500000' => '1 : 2 500 000',
                    '1000000' => '1 : 1 000 000',
                    '200000' => '1 : 200 000',
                    '50000' => '1 : 50 000',
                ], '5000000'),
                self::choice('from', __('Qayerdan'), [
                    'tashkent' => __('Toshkent'),
                    'samarkand' => __('Samarqand'),
                    'bukhara' => __('Buxoro'),
                    'nukus' => __('Nukus'),
                    'termez' => __('Termiz'),
                    'fergana' => __("Farg'ona"),
                    'khiva' => __('Xiva'),
                ], 'tashkent'),
                self::choice('to', __('Qayerga'), [
                    'tashkent' => __('Toshkent'),
                    'samarkand' => __('Samarqand'),
                    'bukhara' => __('Buxoro'),
                    'nukus' => __('Nukus'),
                    'termez' => __('Termiz'),
                    'fergana' => __("Farg'ona"),
                    'khiva' => __('Xiva'),
                ], 'nukus'),
            ],
            'readouts' => [
                'ground' => __('Yerdagi masofa'),
                'map' => __('Xaritadagi masofa'),
                'named' => __('Nomli masshtab'),
                'detail' => __('Xarita turi'),
                'width' => __("O'zbekiston xaritada (g'arb — sharq)"),
            ],
            'labels' => [
                'large' => __('yirik masshtabli, batafsil'),
                'medium' => __("o'rta masshtabli"),
                'small' => __('mayda masshtabli, umumiy'),
                'cities' => [
                    'tashkent' => __('Toshkent'),
                    'samarkand' => __('Samarqand'),
                    'bukhara' => __('Buxoro'),
                    'nukus' => __('Nukus'),
                    'termez' => __('Termiz'),
                    'fergana' => __("Farg'ona"),
                    'khiva' => __('Xiva'),
                ],
            ],
            'theory' => __("Masshtab xaritadagi masofa haqiqiysidan necha marta kichik ekanini bildiradi. 1 : 5 000 000 da 1 cm yerdagi 5 000 000 cm, ya'ni 50 km ga teng. Maxrajdagi son qancha katta bo'lsa, masshtab shuncha mayda. Masofalar to'g'ri chiziq bo'yicha, yo'l bo'yicha uzunroq bo'ladi."),
            'formula' => '1 : 100 000  →  1 cm = 1 km',
            'tasks' => [
                __('Toshkent va Samarqand orasini 1 : 1 000 000 xaritada hisoblang.'),
                __('Shahar rejasi uchun qaysi masshtab qulay?'),
                __('Sinfingizni 1 : 100 masshtabda chizing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function winds(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Shamol turi'), [
                    'breeze' => __('Briz'),
                    'valley' => __("Tog'-vodiy shamoli"),
                    'cyclone' => __('Siklon'),
                    'anticyclone' => __('Antisiklon'),
                    'belts' => __('Doimiy shamollar'),
                ], 'breeze'),
                self::choice('time', __('Vaqt'), ['day' => __('Kunduz'), 'night' => __('Tun')], 'day'),
                self::range('height', __('Balandlik'), 0, 4000, 100, 0, 'm'),
            ],
            'readouts' => [
                'from' => __("Yo'nalishi"),
                'cause' => __('Sababi'),
                'pressure' => __('Shu balandlikda bosim'),
                'air' => __('Shu balandlikda havo'),
            ],
            'labels' => [
                'high' => __('yuqori bosim'),
                'low' => __('past bosim'),
                'highMark' => __('Yu'),
                'lowMark' => __('P'),
                'sea' => __('dengiz'),
                'landName' => __('quruqlik'),
                'valley' => __('vodiy'),
                'scenes' => [
                    'breeze_day' => [
                        __('Kunduzgi briz'),
                        __("Quruqlik tezroq isiydi, iliq havo ko'tariladi, o'rniga dengizdan salqin havo keladi."),
                        __('dengizdan quruqlikka'),
                        __('quruqlik issiqroq'),
                    ],
                    'breeze_night' => [
                        __('Tungi briz'),
                        __('Quruqlik tez soviydi, dengiz iliqligicha qoladi, shamol teskari esadi.'),
                        __('quruqlikdan dengizga'),
                        __('dengiz issiqroq'),
                    ],
                    'valley_day' => [
                        __('Vodiy shamoli'),
                        __("Kunduzi tog' yonbag'irlari qizib, havo yuqoriga ko'tariladi."),
                        __("vodiydan tog'ga"),
                        __("yonbag'ir qiziydi"),
                    ],
                    'valley_night' => [
                        __("Tog' shamoli"),
                        __("Kechasi sovigan og'ir havo pastga oqadi."),
                        __("tog'dan vodiyga"),
                        __("yonbag'ir soviydi"),
                    ],
                    'cyclone' => [
                        __('Siklon'),
                        __("Markazda past bosim: havo markazga yig'ilib ko'tariladi, bulut va yog'in bo'ladi."),
                        __('markazga, soat miliga teskari'),
                        __('markazda past bosim'),
                    ],
                    'anticyclone' => [
                        __('Antisiklon'),
                        __('Markazda yuqori bosim: havo pasayadi, ochiq ob-havo, yozda issiq, qishda sovuq.'),
                        __("markazdan, soat mili bo'yicha"),
                        __('markazda yuqori bosim'),
                    ],
                    'belts' => [
                        __('Doimiy shamollar'),
                        __("Passatlar 30° dan ekvatorga, g'arbiy shamollar 30° dan 60° ga esadi. O'zbekistonga yog'inni g'arbiy shamollar keltiradi."),
                        __('yuqori bosimdan past bosimga'),
                        __('Quyosh Yerni notekis isitadi'),
                    ],
                ],
            ],
            'theory' => __("Shamol havoning yuqori bosimli joydan past bosimli joyga harakati. Bosim farqi katta bo'lsa, shamol kuchli. Yer aylangani uchun shimoliy yarimsharda shamol o'ngga buriladi. Balandlikka chiqqan sari bosim har 10,5 m da taxminan 1 mm ga (pastki qatlamda), harorat har 100 m da 0,6 °C ga kamayadi."),
            'formula' => null,
            'tasks' => [
                __('Kunduzgi va tungi brizni solishtiring.'),
                __('Chimyon (1600 m) da bosim qancha?'),
                __("Qishda antisiklon kelsa, ob-havo qanday bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function precipitation(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Ko'tarilish sababi"), ['mountain' => __("Tog' to'sig'i"), 'heat' => __('Yerning qizishi'), 'front' => __('Sovuq front')], 'mountain'),
                self::range('temperature', __('Yer yaqinida harorat'), -10, 40, 1, 18, '°C'),
                self::range('humidity', __('Nisbiy namlik'), 10, 100, 1, 65, '%'),
            ],
            'readouts' => [
                'vapour' => __("Havodagi suv bug'i"),
                'most' => __("Eng ko'pi (to'yingan)"),
                'dew' => __('Shudring nuqtasi'),
                'base' => __('Bulut chegarasi'),
                'fall' => __("Yog'in"),
            ],
            'labels' => [
                'wet' => __("nam yonbag'ir"),
                'shadow' => __("yomg'ir soyasi"),
                'cold' => __('sovuq havo'),
                'warm' => __('iliq havo'),
                'level' => __('kondensatsiya sathi'),
                'dry' => __("yog'in yo'q, havo quruq"),
                'falls' => ['rain' => __("yomg'ir"), 'snow' => __('qor'), 'hail' => __("jala, do'l bo'lishi mumkin")],
                'kinds' => [
                    'mountain' => [__("Tog' yog'ini"), __("Shamol tog'ga urilib ko'tariladi, bir tomonda yog'in ko'p, narigi tomonda quruq.")],
                    'heat' => [
                        __("Konvektiv yog'in"),
                        __("Qizigan havo tik ko'tariladi, baland to'p-to'p bulut, jala va momaqaldiroq bo'ladi."),
                    ],
                    'front' => [__("Front yog'ini"), __('Sovuq havo iliq havoning ostiga kirib, uni yuqoriga siqib chiqaradi.')],
                ],
            ],
            'theory' => __("Iliq havo ko'proq bug' sig'diradi. Havo ko'tarilib sovisa, shudring nuqtasida bug' suvga aylanadi va bulut paydo bo'ladi. Tomchilar og'irlashgach, yog'in tushadi. G'arbiy Tyanshanning yonbag'irlarida yiliga 800 mm va undan ko'p, Qizilqumda 100 mm atrofida yog'adi. Yog'in turi soddalashtirib aniqlanadi."),
            'formula' => null,
            'tasks' => [
                __('Namlikni 20% qiling: bulut qayerda?'),
                __("Yozda O'zbekistonda nega yog'in kam?"),
                __("Sovuq shishaga nega suv tomchilari yig'iladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function oceanCurrents(): array
    {
        return [
            'controls' => [
                self::choice('current', __('Oqim'), [
                    'gulf' => __('Golfstrim'),
                    'labrador' => __('Labrador'),
                    'canary' => __('Kanar'),
                    'brazil' => __('Braziliya oqimi'),
                    'benguela' => __('Bengela'),
                    'kuroshio' => __('Kurosio'),
                    'oyashio' => __('Oyasio'),
                    'california' => __('Kaliforniya'),
                    'peru' => __('Peru oqimi'),
                    'australia' => __('Sharqiy Avstraliya'),
                    'west' => __("G'arbiy shamollar"),
                ], 'gulf'),
            ],
            'readouts' => ['kind' => __('Oqim turi'), 'speed' => __('Tezligi')],
            'labels' => [
                'warm' => __('iliq oqim'),
                'cold' => __('sovuq oqim'),
                'hint' => __('Xaritadagi oqimga bosing'),
                'currents' => [
                    'gulf' => [
                        __('Golfstrim'),
                        __('Yevropaga issiqlik olib boradi: Murmansk porti qishda muzlamaydi.'),
                        __('9 km/h gacha'),
                    ],
                    'labrador' => [
                        __('Labrador oqimi'),
                        __('Grenlandiyadan aysberglar olib keladi, «Titanik» shunday aysbergga urilgan.'),
                        __('≈ 1–2 km/h'),
                    ],
                    'canary' => [__('Kanar oqimi'), __("Sahroi Kabir qirg'og'ini yanada quruq qiladi."), __('≈ 1 km/h')],
                    'brazil' => [__('Braziliya oqimi'), __('Janubiy Amerika sharqini iliq va nam qiladi.'), __('≈ 2 km/h')],
                    'benguela' => [__('Bengela oqimi'), __("Namib cho'lining paydo bo'lishiga sabab."), __('≈ 1 km/h')],
                    'kuroshio' => [__('Kurosio'), __('Yaponiya janubini isitadi, Tinch okeandagi «Golfstrim».'), __('6 km/h gacha')],
                    'oyashio' => [__('Oyasio'), __("Kurosio bilan uchrashgan joyda baliq juda ko'p."), __('≈ 1–2 km/h')],
                    'california' => [__('Kaliforniya oqimi'), __('San-Fransiskoda yozda ham salqin va tumanli.'), __('≈ 1 km/h')],
                    'peru' => [
                        __('Peru oqimi'),
                        __("Atakama cho'li dunyodagi eng quruq joylardan biri. Oqim kuchsizlansa, El-Ninyo boshlanadi."),
                        __('≈ 1 km/h'),
                    ],
                    'australia' => [__('Sharqiy Avstraliya oqimi'), __("Katta to'siq rifidan janubga iliq suv olib boradi."), __('≈ 3 km/h')],
                    'west' => [__("G'arbiy shamollar oqimi"), __("Eng kuchli oqim, Antarktidani aylanib o'tadi."), __('≈ 1–2 km/h')],
                ],
            ],
            'theory' => __("Oqimlarni asosan doimiy shamollar hosil qiladi, Yer aylanishi ularni buradi. Ekvatordan kelgan oqim iliq, qutbdan kelgani sovuq. Iliq oqim qirg'oqqa issiqlik va yog'in, sovuq oqim quruqlik olib keladi."),
            'formula' => null,
            'tasks' => [
                __("Sovuq oqimlar yonida qaysi cho'llar bor?"),
                __('London va Ostona deyarli bir kenglikda, lekin nega Londonda qish iliqroq?'),
                __('Kristofor Kolumb qaysi oqimdan foydalangan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function naturalZones(): array
    {
        return [
            'controls' => [
                self::range('latitude', __('Shimoliy kenglik'), 0, 90, 1, 28, '°'),
            ],
            'readouts' => [
                'zone' => __('Zona'),
                'temperature' => __("O'rtacha yillik harorat"),
                'rain' => __("Yillik yog'in"),
                'plants' => __("O'simliklari"),
                'animals' => __('Hayvonlari'),
            ],
            'labels' => [
                'zones' => [
                    [
                        __("Ekvatorial o'rmon"),
                        __("Yil bo'yi issiq va nam, o'rmon bir necha qavatli."),
                        __('palma, seyba, liana'),
                        __("maymun, to'tiqush, yaguar"),
                    ],
                    [
                        __('Savanna'),
                        __("Quruq va nam fasl almashinadi, o'tloq orasida yakka daraxtlar."),
                        __("akatsiya, baobab, baland o't"),
                        __('fil, jirafa, sher'),
                    ],
                    [
                        __("Tropik cho'l"),
                        __("Yog'in juda kam, kunduzi issiq, kechasi salqin."),
                        __('kaktus, yantoq, xurmo (vohada)'),
                        __('tuya, echkemar, chayon'),
                    ],
                    [
                        __("Dasht va mo'tadil cho'l"),
                        __("O'zbekiston shu kenglikda (37–46°). Yozi issiq, qishi sovuq."),
                        __('chalov, shuvoq, saksovul'),
                        __("sayg'oq, yumronqoziq, bo'ri"),
                    ],
                    [
                        __("Aralash va keng bargli o'rmon"),
                        __("To'rt fasl aniq, tuprog'i unumdor."),
                        __('eman, qayin, zarang'),
                        __("bug'u, to'ng'iz, tulki"),
                    ],
                    [
                        __('Tayga'),
                        __("Dunyodagi eng katta o'rmon zonasi, qishi uzoq."),
                        __("qoraqarag'ay, tilog'och, pixta"),
                        __("qo'ng'ir ayiq, suvsar, los"),
                    ],
                    [
                        __('Tundra'),
                        __("Tuproq ostida doimiy muzloq, daraxt o'smaydi."),
                        __('mox, lishaynik, pakana qayin'),
                        __("shimol bug'usi, qutb tulkisi"),
                    ],
                    [
                        __("Arktika cho'li"),
                        __('Muz va qor, yarim yil qutb tuni.'),
                        __("deyarli yo'q, suvo'tlar"),
                        __('oq ayiq, tyulen, morj'),
                    ],
                ],
            ],
            'theory' => __("Zonalar ekvatordan qutbga tomon almashadi, chunki Quyosh nurlari tobora qiyaroq tushadi. Yog'in ham muhim: bir kenglikda okean bo'yida o'rmon, materik ichida cho'l bo'lishi mumkin. Tog'larda esa zonalar balandlik bo'yicha almashadi. Harorat va yog'in har zona uchun taxminiy o'rtacha."),
            'formula' => null,
            'tasks' => [
                __("O'zbekiston kengligini toping va zonani tushuntiring."),
                __("Taygada nega ignabargli daraxtlar ko'p?"),
                __("Tuyaning cho'lga moslashishlarini sanang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function river(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['profile' => __('Manbadan quyilishgacha'), 'meander' => __('Daryo buyrilmasi')], 'profile'),
                self::range('place', __("Daryo bo'ylab joy"), 0, 100, 1, 15, '%', ['view' => ['profile']]),
                self::range('water', __('Suv miqdori'), 10, 100, 5, 50, '%'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'part' => __('Daryo qismi'),
                'speed' => __('Oqim tezligi'),
                'work' => __('Daryo ishi'),
                'load' => __('Olib keladi'),
                'years' => __("O'tgan yillar (shartli)"),
            ],
            'labels' => [
                'source' => __('manba'),
                'mouth' => __('quyilish joyi'),
                'section' => __("vodiyning ko'ndalang kesimi"),
                'erosion' => __("tashqi qirg'oq yemiriladi"),
                'deposit' => __("ichki qirg'oqda qum yig'iladi"),
                'lake' => __("eski o'zan ko'li"),
                'uneven' => __('tashqi tomonda tezroq'),
                'parts' => [
                    [
                        __('Yuqori oqim'),
                        __('Nishab katta, oqim tez, vodiysi V shaklida, sharshara va ostonalar bor.'),
                        __("tubini o'yadi"),
                        __('yirik toshlar'),
                    ],
                    [
                        __("O'rta oqim"),
                        __('Nishab kamayadi, daryo yon tomonlarini yuvib, vodiyni kengaytiradi.'),
                        __('yon tomonlarini yuvadi, tashiydi'),
                        __("shag'al va qum"),
                    ],
                    [
                        __('Quyi oqim'),
                        __("Oqim sekin, vodiy keng, cho'kindidan delta hosil bo'ladi. Amudaryo deltasi shunday."),
                        __("cho'kindi yotqizadi"),
                        __('loy va mayin qum'),
                    ],
                ],
                'bends' => [
                    [__("Buyrilma paydo bo'ladi"), __("Tashqi tomonda oqim tez, qirg'oqni yemiradi.")],
                    [__('Buyrilma kattalashadi'), __("Halqa bo'yni torayib boradi.")],
                    [__("Daryo yo'lini to'g'rilaydi"), __("Toshqinda bo'yin yorilib, eski o'zan ko'li qoladi.")],
                ],
            ],
            'theory' => __("Daryo uch ish bajaradi: yemiradi (eroziya), tashiydi va yotqizadi. Tezlik nishab va suv miqdoriga bog'liq. Amudaryo dunyodagi eng loyqa daryolardan: tubi va qirg'oqlarini tez o'zgartiradi, bu hodisa «deygish» deyiladi. Tezliklar taxminiy."),
            'formula' => null,
            'tasks' => [
                __('Qaysi qismda GES qurish qulay?'),
                __('Toshlar quyi oqimda nega yumaloq va mayda?'),
                __('Zarafshon Amudaryoga nega yetib bormaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function rockCycle(): array
    {
        return [
            'controls' => [
                self::choice('rock', __('Jins'), [
                    'igneous' => __('Magmatik'),
                    'sedimentary' => __("Cho'kindi"),
                    'metamorphic' => __('Metamorfik'),
                    'magma' => __('Magma'),
                ], 'igneous'),
            ],
            'readouts' => [
                'origin' => __("Hosil bo'lishi"),
                'sample' => __('Misollar'),
                'uses' => __('Ishlatilishi'),
                'place' => __("O'zbekistonda"),
            ],
            'labels' => [
                'weather' => __("nurash va cho'kish"),
                'press' => __('bosim, issiqlik'),
                'melt' => __('erish'),
                'cool' => __('sovish'),
                'hint' => __('Jinsga bosing'),
                'rocks' => [
                    'igneous' => [
                        __('Magmatik'),
                        __("Magma sovib qotishidan hosil bo'ladi. Chuqurda sekin sovisa, yirik kristalli granit chiqadi."),
                        __('magmaning sovishi'),
                        __('granit, bazalt'),
                        __("qurilish, yo'l, haykal"),
                        __("Nurota, Chotqol tog'lari"),
                    ],
                    'sedimentary' => [
                        __("Cho'kindi"),
                        __('Qatlam-qatlam yotadi, ichida toshga aylangan organizmlar uchraydi.'),
                        __("cho'kindilarning zichlashishi"),
                        __('ohaktosh, qumtosh, gips, tuz'),
                        __('sement, ohak, qurilish'),
                        __("G'ozg'on atrofi, Ustyurt, Boysun"),
                    ],
                    'metamorphic' => [
                        __('Metamorfik'),
                        __("Yuqori bosim va issiqlikda erimasdan o'zgaradi: ohaktosh marmarga aylanadi."),
                        __('bosim va issiqlik'),
                        __('marmar, kvarsit, slanets'),
                        __('bezak toshi, haykal'),
                        __("G'ozg'on marmari"),
                    ],
                    'magma' => [
                        __('Magma'),
                        __('Yer ostidagi erigan modda. Yuzaga chiqsa, lava deyiladi.'),
                        __('jinslarning erishi'),
                        '700–1300 °C',
                        __('metallar va rudalar manbai'),
                        __("hozir faol vulqon yo'q"),
                    ],
                ],
            ],
            'theory' => __("Tog' jinslari millionlab yillar davomida bir-biriga aylanib turadi. Shamol, suv va harorat ularni maydalaydi, daryolar olib ketadi, dengiz tubida cho'kindi yig'iladi. Chuqurga tushgan jins o'zgaradi yoki eriydi, keyin tog' ko'tarilib, aylanish qaytadan boshlanadi."),
            'formula' => null,
            'tasks' => [
                __('Registondagi bezak toshlari qaysi turga kiradi?'),
                __("Ohaktoshga sirka tomizsangiz nima bo'ladi?"),
                __("Ko'chadan uchta tosh topib, turini aniqlang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function groundwater(): array
    {
        return [
            'controls' => [
                self::range('rain', __("Yog'in"), 0, 100, 5, 50, '%'),
                self::range('pump', __('Suv tortib olish'), 0, 100, 5, 30, '%'),
                self::toggle('deep', __('Artezian quduq'), true),
            ],
            'readouts' => [
                'table' => __('Grunt suvi chuqurligi'),
                'well' => __('Quduqda'),
                'artesian' => __('Artezian quduqda'),
                'land' => __('Yer yuzasi'),
            ],
            'labels' => [
                'dry' => __("suv yo'q"),
                'water' => __('suv bor'),
                'flows' => __("suv o'zi otiladi"),
                'none' => __('qazilmagan'),
                'swamp' => __("botqoqlik, sho'rlanish xavfi"),
                'desert' => __('qurib boryapti'),
                'normal' => __("me'yorda"),
                'wellName' => __('quduq'),
                'artesianName' => __('artezian'),
                'sand' => __("qum: suv o'tkazadi"),
                'clay' => __("gil: o'tkazmaydi"),
                'layer' => __('bosimli suv qatlami'),
            ],
            'theory' => __("Suv qum va shag'al orasidan o'tadi, gil qatlamida to'xtaydi. Birinchi suv o'tkazmas qatlam ustidagi suv grunt suvi deyiladi. Ikki gil qatlam orasidagi suv bosim ostida bo'lgani uchun quduqdan o'zi otiladi. Qizilqum chorvadorlari va Toshkent mineral suvi artezian quduqlardan foydalanadi."),
            'formula' => null,
            'tasks' => [
                __("Yog'inni 0, suv olishni 100% qiling: quduq qurydimi?"),
                __("Grunt suvi yuqori bo'lsa, ekinga nega zarar?"),
                __("Hojatxonadan quduqqacha kamida qancha masofa bo'lishi kerakligini bilib oling."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function timeZones(): array
    {
        return [
            'controls' => [
                self::range('hour', __('Toshkent vaqti'), 0, 23.5, 0.5, 9, __('soat')),
                self::toggle('move', __("Vaqt o'tadi"), true),
                self::choice('city', __('Boshqa shahar'), [
                    'london' => __('London'),
                    'moscow' => __('Moskva'),
                    'cairo' => __('Qohira'),
                    'beijing' => __('Pekin'),
                    'tokyo' => __('Tokio'),
                    'sydney' => __('Sidney'),
                    'newyork' => __('Nyu-York'),
                    'losangeles' => __('Los-Anjeles'),
                    'rio' => __('Rio-de-Janeyro'),
                ], 'newyork'),
            ],
            'readouts' => [
                'home' => __('Toshkentda'),
                'there' => __('U yerda'),
                'difference' => __('Farq'),
                'day' => __('Sana u yerda'),
                'zone' => __('Soat mintaqasi'),
            ],
            'labels' => [
                'hours' => __('soat'),
                'yesterday' => __('kecha'),
                'today' => __('bugun'),
                'tomorrow' => __('ertaga'),
                'cities' => [
                    'tashkent' => __('Toshkent'),
                    'london' => __('London'),
                    'moscow' => __('Moskva'),
                    'cairo' => __('Qohira'),
                    'beijing' => __('Pekin'),
                    'tokyo' => __('Tokio'),
                    'sydney' => __('Sidney'),
                    'newyork' => __('Nyu-York'),
                    'losangeles' => __('Los-Anjeles'),
                    'rio' => __('Rio-de-Janeyro'),
                ],
            ],
            'theory' => __("Yer 24 soat mintaqasiga bo'lingan, har biri 15° ga teng. Sharqqa yurilsa soat oldinga, g'arbga yurilsa orqaga suriladi. O'zbekiston UTC+5 vaqtida yashaydi. 180° meridian yaqinidan sana o'zgarish chizig'i o'tadi. Davlatlar chegaraga moslagani uchun haqiqiy mintaqalar bir tekis emas, yozgi vaqt hisobga olinmagan."),
            'formula' => __('15° = 1 soat'),
            'tasks' => [
                __('Toshkentda 08:00. Tokioda soat necha?'),
                __('Samolyot Toshkentdan 10:00 da uchib, 7 soatda Londonga yetdi. U yerda soat necha?'),
                __('Futbol finali Nyu-Yorkda 15:00 da. Toshkentda qachon?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function uzbekistanMap(): array
    {
        return [
            'controls' => [
                self::choice('layer', __('Xarita qatlami'), [
                    'relief' => __('Relyef'),
                    'waters' => __("Daryo va ko'llar"),
                    'minerals' => __('Foydali qazilmalar'),
                    'reserves' => __("Qo'riqxona va bog'lar"),
                    'regions' => __('Iqtisodiy rayonlar'),
                    'neighbours' => __("Qo'shni davlatlar"),
                ], 'relief'),
                self::button('next', __('Keyingi joy')),
                self::button('previous', __('Oldingi joy')),
            ],
            'readouts' => [
                'layer' => __('Xarita qatlami'),
                'object' => __('Tanlangan joy'),
                'count' => __('Xaritada belgilangan'),
                'fact' => __("Umumiy ma'lumot"),
            ],
            'labels' => [
                'hint' => __('Belgiga bosing'),
                'layers' => [
                    'relief' => [__('Relyef'), __("hududning to'rtdan uch qismidan ko'prog'i tekislik")],
                    'waters' => [__("Daryo va ko'llar"), __("asosiy daryolar tog'lardan boshlanadi")],
                    'minerals' => [__('Foydali qazilmalar'), __('oltin, gaz, uran, mis zaxirasi katta')],
                    'reserves' => [__("Qo'riqxona va bog'lar"), __('noyob tabiatni saqlash uchun')],
                    'regions' => [__('Iqtisodiy rayonlar'), __("12 viloyat, Toshkent shahri va Qoraqalpog'iston")],
                    'neighbours' => [__("Qo'shni davlatlar"), __("dengizga chiqish uchun kamida ikki davlatdan o'tiladi")],
                ],
                'places' => [
                    'plateau' => [
                        __('Ustyurt platosi'),
                        __("O'zbekiston shimoli-g'arbidagi tekis qirli yassi balandlik, tik jarlar (chinklar) bilan tugaydi."),
                    ],
                    'kyzylkum' => [__('Qizilqum'), __("Eng katta cho'l. Qumtepalar orasida past tog'lar bor.")],
                    'nurata' => [__("Nurota tog'lari"), __("Cho'l orasidagi tizma, eng baland joyi 2169 m.")],
                    'hazratsultan' => [
                        __("Hazrati Sulton cho'qqisi"),
                        __("Hisor tizmasida, 4643 m — mamlakatning eng baland nuqtasi hisoblab kelingan. 2023-yilda Alpomish cho'qqisi 4668 m deb o'lchandi."),
                    ],
                    'chatkal' => [__('Chotqol va Ugom tizmalari'), __("G'arbiy Tyanshan: Chimyon, Chorvoq shu yerda.")],
                    'fergana' => [__("Farg'ona vodiysi"), __("Tog'lar bilan o'ralgan botiq, aholi eng zich joylashgan hudud.")],
                    'zarafshan' => [__('Zarafshon vodiysi'), __('Samarqand va Buxoro joylashgan qadimiy voha.')],
                    'surkhan' => [__('Surxon vodiysi'), __('Eng issiq joy: Termizda 49–50 °C gacha qayd etilgan.')],
                    'amudarya' => [__('Amudaryo'), __("Markaziy Osiyodagi eng sersuv daryo, Panj va Vaxshdan hosil bo'ladi.")],
                    'syrdarya' => [__('Sirdaryo'), __("Norin va Qoradaryo qo'shilishidan Farg'ona vodiysida hosil bo'ladi.")],
                    'zarafshanriver' => [__('Zarafshon'), __("Suvi sug'orishga sarflanib, Amudaryoga yetib bormaydi.")],
                    'aral' => [__('Orol dengizi'), __("1960-yilgacha dunyodagi to'rtinchi ko'l edi, suvning ko'p qismi yo'qolgan.")],
                    'aydarkul' => [__("Aydarko'l"), __("1969-yilda Sirdaryoning ortiqcha suvi tashlanganidan keyin kengaygan ko'llar tizimi.")],
                    'charvak' => [__('Chorvoq suv ombori'), __("Chirchiq daryosida, GES va sug'orish uchun, sig'imi 2 km³.")],
                    'tuyamuyun' => [__("Tuyamo'yin suv ombori"), __("Amudaryoda, Xorazm va Qoraqalpog'istonni suv bilan ta'minlaydi.")],
                    'muruntau' => [__('Muruntov: oltin'), __('Dunyodagi eng yirik ochiq oltin konlaridan biri.')],
                    'almalyk' => [__('Olmaliq: mis'), __("Mis, qo'rg'oshin, rux va oltin qazib olinadi.")],
                    'shurtan' => [__("Sho'rtan va Muborak: tabiiy gaz"), __('Qashqadaryo gazning asosiy qismini beradi.')],
                    'ustyurtgas' => [__('Ustyurt: gaz'), __('Surgil koni va Ustyurt gaz-kimyo majmuasi.')],
                    'angren' => [__("Angren: qo'ng'ir ko'mir"), __('Ochiq usulda qazib olinadi, issiqlik stansiyalariga yuboriladi.')],
                    'uchkuduk' => [__('Uchquduq: uran'), __('Yer osti usulida eritib olinadi.')],
                    'tyubegatan' => [__("Tepaqo'ton: kaliy tuzi"), __("Dehqonobod zavodida kaliyli o'g'it tayyorlanadi.")],
                    'ghozgon' => [__("G'ozg'on: marmar"), __('Rang-barang marmari bilan mashhur.')],
                    'baysun' => [__("Boysun: ko'mir va tuz"), __("Sharg'un toshko'mir koni shu tumanga yaqin.")],
                    'chatkalreserve' => [__("Chotqol qo'riqxonasi"), __("G'arbiy Tyanshan tabiati, qor qoploni va Menzbir sug'uri. 1947-yildan.")],
                    'zaamin' => [__('Zomin'), __("Archazor o'rmonlari, 1926-yilda tashkil etilgan eng qadimgi qo'riqxona.")],
                    'hisor' => [
                        __("Hisor qo'riqxonasi"),
                        __("Eng katta tog' qo'riqxonasi, qor qoploni va Tyanshan qo'ng'ir ayig'i yashaydi."),
                    ],
                    'kyzylkumreserve' => [__("Qizilqum qo'riqxonasi"), __("Amudaryo bo'yidagi to'qay va cho'l tabiati.")],
                    'ugam' => [__("Ugom-Chotqol milliy bog'i"), __('Dam olish va tabiatni saqlash birga olib boriladi.')],
                    'nuratareserve' => [__("Nurota qo'riqxonasi"), __("Seversov qo'yi va qadimiy yong'oqzorlar.")],
                    'amudaryareserve' => [__('Quyi Amudaryo biosfera rezervati'), __("To'qay o'rmoni va Buxoro bug'usi (xongul).")],
                    'ustyurtreserve' => [
                        __("Ustyurt platosi: sayg'oq"),
                        __("Sayg'oq, jayron va qoraquloq uchun muhofaza hududlari tashkil etilgan."),
                    ],
                    'jeyran' => [__('Jayron ekomarkazi'), __("Buxoro yaqinida jayron, qulon va Prjevalskiy oti ko'paytiriladi.")],
                    'tashkentregion' => [__('Toshkent rayoni'), __('Toshkent shahri va viloyati: mashinasozlik, metallurgiya, energetika.')],
                    'mirzachul' => [__("Mirzacho'l rayoni"), __("Sirdaryo va Jizzax viloyatlari: paxta, g'alla, elektr energiyasi, avtomobil.")],
                    'ferganaregion' => [__("Farg'ona rayoni"), __("Andijon, Namangan, Farg'ona: avtomobil, neft-kimyo, ipak, bog'dorchilik.")],
                    'zarafshanregion' => [__('Zarafshon rayoni'), __('Samarqand, Buxoro, Navoiy: oltin, uran, kimyo, turizm.')],
                    'qashqadaryo' => [__('Qashqadaryo rayoni'), __("Gaz va gaz-kimyo, g'alla, paxta.")],
                    'surxondaryo' => [__('Surxondaryo rayoni'), __('Ingichka tolali paxta, anor, subtropik mevalar.')],
                    'lower' => [__('Quyi Amudaryo rayoni'), __("Qoraqalpog'iston va Xorazm: sholi, paxta, gaz-kimyo, turizm.")],
                    'kazakhstan' => [__("Qozog'iston"), __('Eng uzun chegara — 2300 km dan ortiq. Poytaxti Ostona.')],
                    'kyrgyzstan' => [__("Qirg'iziston"), __("Farg'ona vodiysi bo'ylab murakkab chegara. Poytaxti Bishkek.")],
                    'tajikistan' => [__('Tojikiston'), __('Zarafshon shu yerdan boshlanadi. Poytaxti Dushanbe.')],
                    'afghanistan' => [__("Afg'oniston"), __("Eng qisqa chegara — 140 km ga yaqin, Amudaryo bo'ylab.")],
                    'turkmenistan' => [__('Turkmaniston'), __('Chegara 1600 km dan ortiq. Poytaxti Ashxobod.')],
                ],
            ],
            'theory' => __("O'zbekiston maydoni 448,9 ming km², g'arbdan sharqqa 1425 km, shimoldan janubga 930 km cho'zilgan. Dunyoda ikki marta quruqlik bilan o'ralgan ikki davlatdan biri (ikkinchisi — Lixtenshteyn). Xarita soddalashtirilgan: chegara va belgilar taxminiy joylashtirilgan."),
            'formula' => null,
            'tasks' => [
                __("O'zingiz yashaydigan viloyatni xaritadan toping."),
                __("Qazilmalar va iqtisodiy rayonlarni solishtiring: qanday bog'liqlik bor?"),
                __('Nega aholi asosan daryo vodiylarida yashaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function altitudeZones(): array
    {
        return [
            'controls' => [
                self::range('height', __('Balandlik'), 0, 4600, 50, 300, 'm'),
                self::choice('season', __('Fasl'), ['summer' => __('Yoz (iyul)'), 'winter' => __('Qish (yanvar)')], 'summer'),
            ],
            'readouts' => [
                'zone' => __('Mintaqa'),
                'temperature' => __('Havo harorati'),
                'rain' => __("Yillik yog'in"),
                'soil' => __("Tuprog'i"),
                'plants' => __("O'simliklari"),
                'animals' => __('Hayvonlari'),
            ],
            'labels' => [
                'zones' => [
                    [
                        __("Cho'l"),
                        __("300–400 m gacha. Yozi jazirama, yog'in 80–200 mm."),
                        __("sur-qo'ng'ir, taqir, qumli"),
                        __('saksovul, yantoq, shuvoq'),
                        __('jayron, yumronqoziq, echkemar'),
                    ],
                    [
                        __('Adir'),
                        __('400–1200 m. Lalmi ekin va bahorgi yaylovlar.'),
                        __("bo'z tuproqlar"),
                        __("lola, qo'ng'irbosh, pista"),
                        __('tulki, toshbaqa, kaklik'),
                    ],
                    [
                        __("Tog'"),
                        __("1200–2700 m. Yog'in ko'p, archazor va bargli o'rmonlar."),
                        __("jigarrang va qo'ng'ir tog' tuproqlari"),
                        __("archa, yong'oq, olma, do'lana"),
                        __("ayiq, to'ng'iz, jayra"),
                    ],
                    [
                        __('Yaylov'),
                        __("2700 m dan baland. Yozgi o'tloqlar, tepasida qor va muzliklar."),
                        __("o'tloqi-dasht tuproqlari"),
                        __("betaga, ko'katlar, past butalar"),
                        __("qor qoploni, tog' echkisi, ular"),
                    ],
                ],
            ],
            'theory' => __("Q. Zokirov O'zbekiston tabiatini balandlik bo'yicha to'rt mintaqaga ajratgan: cho'l, adir, tog', yaylov. Har 100 m balandlikda harorat o'rtacha 0,6 °C ga pasayadi, yog'in esa ma'lum balandlikkacha ortadi. Chegaralar joyga qarab o'zgaradi, raqamlar taxminiy."),
            'formula' => null,
            'tasks' => [
                __("Toshkentda 35 °C bo'lsa, 1600 m dagi Chimyonda necha gradus?"),
                __("Cho'ponlar nega yozda yaylovga chiqadi?"),
                __('Archani kesish nega taqiqlangan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function soilSalinity(): array
    {
        return [
            'controls' => [
                self::choice('method', __("Sug'orish usuli"), ['furrow' => __('Egatlab'), 'sprinkler' => __("Yomg'irlatib"), 'drip' => __('Tomchilatib')], 'furrow'),
                self::toggle('drain', __('Zovur bor'), false),
                self::toggle('wash', __("Qishki sho'r yuvish"), false),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'year' => __('Yil'),
                'water' => __('Suv sarfi (mavsumda)'),
                'table' => __('Yer osti suvi chuqurligi'),
                'salt' => __('Tuproqdagi tuz'),
                'harvest' => __('Paxta hosili'),
            ],
            'labels' => [
                'hectare' => __('ga'),
                'unit' => __('s/ga'),
                'clean' => __("sho'rlanmagan"),
                'weak' => __("kuchsiz sho'rlangan"),
                'middle' => __("o'rtacha sho'rlangan"),
                'strong' => __("kuchli sho'rlangan"),
                'ground' => __('yer osti suvi'),
                'drainName' => __('zovur'),
                'yearName' => __('-yil'),
                'saltName' => __('oq nuqtalar — tuz'),
            ],
            'theory' => __("Ortiqcha suv yer osti suvini ko'taradi. Sathi 2 m dan yaqin bo'lsa, suv mayda naychalar orqali yuzaga chiqib bug'lanadi, tuzi esa qoladi. Zovur ortiqcha suvni olib ketadi, qishda yer yuvilib tuzi tushiriladi. O'zbekistonda sug'oriladigan yerning deyarli yarmi turli darajada sho'rlangan. Model soddalashtirilgan, raqamlar taxminiy."),
            'formula' => null,
            'tasks' => [
                __("Zovursiz egatlab sug'orib, 30 yilni kuzating."),
                __("Zovur bo'lmasa, sho'r yuvish yordam beradimi?"),
                __("Tomchilatib sug'orish qancha suv tejaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function populationGrowth(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Hudud'), ['world' => __('Jahon'), 'uzbekistan' => __("O'zbekiston")], 'world'),
                self::range('birth', __("Tug'ilish (1000 kishiga)"), 5, 50, 0.5, 17, '‰'),
                self::range('death', __("O'lim (1000 kishiga)"), 2, 30, 0.1, 8, '‰'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'year' => __('Yil'),
                'people' => __('Aholi'),
                'increase' => __("Tabiiy o'sish"),
                'double' => __('Ikki barobar ortishi'),
                'future' => __("2060-yilda (shu sur'atda)"),
            ],
            'labels' => [
                'billion' => __('mlrd'),
                'million' => __('mln'),
                'years' => __('yil'),
                'never' => __("o'smaydi"),
                'yearAxis' => __('yillar'),
            ],
            'theory' => __("Tabiiy o'sish = tug'ilish − o'lim. Insoniyat 1 milliardga 1804-yil atrofida yetgan, keyingi milliardlar tobora tez qo'shilgan: tibbiyot va oziq-ovqat yaxshilanib, o'lim kamaygan. Punktir chiziq siz tanlagan sur'at o'zgarmasa nima bo'lishini ko'rsatadi, bu prognoz emas. BMT hisobicha, o'sish asta sekinlashib boradi."),
            'formula' => __("T = 70 / o'sish (%)"),
            'tasks' => [
                __("O'sish 2% bo'lsa, aholi necha yilda ikki barobar ortadi?"),
                __("Tug'ilish va o'limni tenglang."),
                __("O'zbekiston aholisi 1950-yillardan beri necha marta ortdi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function populationPyramid(): array
    {
        return [
            'controls' => [
                self::choice('type', __('Piramida turi'), [
                    'young' => __('Juda yosh aholi (Afrika)'),
                    'growing' => __("O'sayotgan (O'zbekistonga o'xshash)"),
                    'old' => __("Keksayayotgan (Yaponiyaga o'xshash)"),
                ], 'growing'),
                self::range('fertility', __('Bir ayolga farzand'), 0.8, 7, 0.1, 3.2),
                self::toggle('run', __("Vaqt o'tadi"), true),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'year' => __('Yil'),
                'children' => __('0–14 yosh'),
                'workers' => __('15–64 yosh'),
                'elders' => __('65 va undan katta'),
                'load' => __("100 ishchiga to'g'ri keladi"),
                'people' => __('Aholi (boshiga nisbatan)'),
            ],
            'labels' => [
                'per' => __('kishi'),
                'men' => __('erkaklar'),
                'women' => __('ayollar'),
                'years' => __('yil'),
                'shapes' => [
                    'young' => __("keng asosli: tez o'sadi"),
                    'growing' => __("o'sadi, yoshlar ko'p"),
                    'old' => __('asosi tor: kamayadi'),
                ],
            ],
            'theory' => __("Piramida har yosh guruhida nechta erkak va ayol borligini ko'rsatadi. Asosi keng bo'lsa, bolalar ko'p va aholi tez o'sadi, tor bo'lsa, jamiyat keksayadi. Avlodlar soni saqlanishi uchun bir ayolga o'rtacha 2,1 farzand kerak. Boshlang'ich shakllar real davlatlarga o'xshatib, yaxlitlab olingan, prognoz emas."),
            'formula' => null,
            'tasks' => [
                __('Farzandlar sonini 2,1 qiling va 100 yilni kuzating.'),
                __("Yoshlar ko'p bo'lsa, davlat nimalarni ko'proq qurishi kerak?"),
                __("Keksalar ulushi ortsa, nafaqalar bilan nima bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function urbanization(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Hudud'), [
                    'world' => __('Jahon'),
                    'uzbekistan' => __("O'zbekiston"),
                    'japan' => __('Yaponiya'),
                    'india' => __('Hindiston'),
                ], 'world'),
                self::range('jobs', __("Shaharda ish o'rinlari"), 0, 100, 5, 70, '%'),
                self::range('school', __("Shaharda ta'lim va tibbiyot"), 0, 100, 5, 50, '%'),
                self::range('comfort', __('Qishloqdagi sharoit'), 0, 100, 5, 30, '%'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'year' => __('Yil'),
                'city' => __('Shahar aholisi'),
                'village' => __('Qishloq aholisi'),
                'flow' => __("Ko'chish oqimi"),
            ],
            'labels' => [
                'toCity' => __('qishloqdan shaharga'),
                'toVillage' => __('shahardan qishloqqa'),
                'even' => __('deyarli teng'),
                'pullTitle' => __("Shahar o'ziga tortadi"),
                'returnTitle' => __('Qishloqqa qaytish'),
                'evenTitle' => __('Teng holat'),
                'factors' => __("Tortuvchi omillar: ish, ta'lim, tibbiyot. Itaruvchi omillar: ish yo'qligi, suv yetishmasligi, yo'l yomonligi."),
                'village' => __('qishloq'),
                'city' => __('shahar'),
                'forecast' => __('BMT prognozi'),
            ],
            'theory' => __("Urbanizatsiya — shaharlar va shahar aholisi ulushining o'sishi. 2007-yil atrofida dunyoda shahar aholisi qishloqnikidan oshdi. Aholisi 10 milliondan ko'p shaharlar megapolis deyiladi: Tokio, Dehli, Shanxay. O'zbekistonda ko'rsatkich 2009-yilda ko'p qishloqlarga shaharcha maqomi berilgani uchun keskin oshgan. Ulushlar yil bo'yicha haqiqiy, slayderlar esa faqat ko'chish oqimini ko'rsatadi."),
            'formula' => null,
            'tasks' => [
                __("Odamlar qishloqda qolishi uchun nimani o'zgartirish kerak?"),
                __('Yaponiya va Hindistonni solishtiring.'),
                __('Megapolislarda qanday muammolar bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function worldResources(): array
    {
        return [
            'controls' => [
                self::choice('resource', __('Resurs'), [
                    'oil' => __('Neft'),
                    'gas' => __('Tabiiy gaz'),
                    'coal' => __("Ko'mir"),
                    'iron' => __('Temir rudasi'),
                    'gold' => __('Oltin'),
                    'uranium' => __('Uran'),
                    'copper' => __('Mis'),
                    'forest' => __("O'rmon"),
                    'water' => __('Daryo suvi'),
                ], 'oil'),
            ],
            'readouts' => [
                'name' => __('Resurs'),
                'leader' => __("Birinchi o'rinda"),
                'kind' => __('Tiklanishi'),
                'uses' => __('Ishlatilishi'),
                'uzbekistan' => __("O'zbekistonda"),
            ],
            'labels' => [
                'countries' => [
                    'venezuela' => __('Venesuela'),
                    'saudi' => __('Saudiya Arabistoni'),
                    'iran' => __('Eron'),
                    'canada' => __('Kanada'),
                    'iraq' => __('Iroq'),
                    'russia' => __('Rossiya'),
                    'qatar' => __('Qatar'),
                    'usa' => __('AQSH'),
                    'turkmenistan' => __('Turkmaniston'),
                    'australia' => __('Avstraliya'),
                    'china' => __('Xitoy'),
                    'india' => __('Hindiston'),
                    'brazil' => __('Braziliya'),
                    'africa' => __('Janubiy Afrika'),
                    'kazakhstan' => __("Qozog'iston"),
                    'chile' => __('Chili'),
                    'peru' => __('Peru'),
                    'congo' => __('Kongo DR'),
                    'indonesia' => __('Indoneziya'),
                    'namibia' => __('Namibiya'),
                ],
                'resources' => [
                    'oil' => [
                        __('Neft'),
                        __('Zaxiraning qariyb yarmi Yaqin Sharqda.'),
                        __('tiklanmaydi'),
                        __("yoqilg'i, plastmassa"),
                        __('kam, bir qismi chetdan olinadi'),
                    ],
                    'gas' => [
                        __('Tabiiy gaz'),
                        __("Eng toza yoqiladigan organik yoqilg'i."),
                        __('tiklanmaydi'),
                        __("isitish, elektr, o'g'it"),
                        __('Qashqadaryo, Buxoro, Ustyurt'),
                    ],
                    'coal' => [
                        __("Ko'mir"),
                        __("Zaxirasi eng ko'p yoqilg'i, lekin havoni ko'p ifloslaydi."),
                        __('tiklanmaydi'),
                        __('elektr, metallurgiya'),
                        __("Angren, Sharg'un, Boysun"),
                    ],
                    'iron' => [
                        __('Temir rudasi'),
                        __("Po'lat ishlab chiqarishning asosi."),
                        __('tiklanmaydi'),
                        __("po'lat, mashinalar"),
                        __("Tebinbuloq koni o'zlashtirilmoqda"),
                    ],
                    'gold' => [
                        __('Oltin'),
                        __("O'zbekiston oltin qazib olishda dunyoda birinchi o'ntalikka kiradi."),
                        __('tiklanmaydi'),
                        __('zaxira, zargarlik, elektronika'),
                        __('Muruntov'),
                    ],
                    'uranium' => [
                        __('Uran'),
                        __("Qazib olishda Qozog'iston birinchi, zaxirada Avstraliya."),
                        __('tiklanmaydi'),
                        __('atom stansiyalari'),
                        __('Navoiy viloyati, eksport qilinadi'),
                    ],
                    'copper' => [
                        __('Mis'),
                        __('Elektr simlari va elektromobillar uchun talab ortmoqda.'),
                        __('tiklanmaydi'),
                        __('sim, elektronika'),
                        __('Olmaliq (Qalmoqqir)'),
                    ],
                    'forest' => [
                        __("O'rmon"),
                        __("Ikki asosiy mintaqa: shimoliy ignabargli va janubiy tropik o'rmonlar."),
                        __('tiklanadi'),
                        __("yog'och, qog'oz, toza havo"),
                        __('hududning 8–9% i atrofida'),
                    ],
                    'water' => [
                        __('Daryo suvi'),
                        __("Chuchuk suv Yerdagi suvning atigi 2,5% i, ko'pi muzliklarda."),
                        __('tiklanadi, lekin cheklangan'),
                        __("ichimlik, sug'orish, GES"),
                        __("ko'p qismi qo'shni davlatlardan keladi"),
                    ],
                ],
            ],
            'theory' => __("Tabiiy resurslar tiklanadigan (o'rmon, suv, shamol) va tiklanmaydigan (neft, ruda) bo'ladi. Xaritada zaxirasi eng katta davlatlar tartib bilan ko'rsatilgan, qizil nuqta O'zbekistonni bildiradi. Tartib manba va yilga qarab biroz o'zgarishi mumkin."),
            'formula' => null,
            'tasks' => [
                __("Rossiya nechta resurs ro'yxatida bor?"),
                __("Resursga boy, lekin kambag'al davlat bo'lishi mumkinmi?"),
                __('Yaponiya resurssiz qanday rivojlangan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function greenhouse(): array
    {
        return [
            'controls' => [
                self::range('co2', __('Havodagi CO₂'), 280, 1000, 10, 420, 'ppm'),
            ],
            'readouts' => [
                'temperature' => __("Yer o'rtacha harorati"),
                'change' => __('Sanoatgacha davrga nisbatan'),
                'without' => __('Issiqxona effektisiz'),
                'age' => __('Qaysi davr'),
                'effect' => __('Oqibati'),
            ],
            'labels' => [
                'before' => __('1850-yilgacha'),
                'now' => __('hozirgi davr'),
                'future' => __("mumkin bo'lgan kelajak"),
                'stable' => __('iqlim barqaror'),
                'some' => __("muzliklar eriydi, qurg'oqchilik ko'payadi"),
                'danger' => __("dengiz sathi ko'tariladi, xavfli jazirama"),
                'light' => __("quyosh yorug'ligi"),
                'heat' => __('yerdan qaytgan issiqlik'),
            ],
            'theory' => __("Quyosh nuri havodan bemalol o'tadi, isigan yer esa issiqlik nurlarini qaytaradi. CO₂, metan va suv bug'i ularning bir qismini ushlab qolib, qaytarib yuboradi. Bu tabiiy hodisa bo'lmasa, Yer −18 °C bo'lar edi. Muammo — gazlarning tez ko'payishida. Hisob: CO₂ ikki barobar ortsa, uzoq muddatda taxminan +3 °C. Hozirgi isish 1,1–1,5 °C atrofida, chunki okean kechikib isiydi."),
            'formula' => 'ΔT ≈ 3 · log₂(CO₂ / 280)',
            'tasks' => [
                __('CO₂ ni 560 ga yetkazing: harorat qancha ortdi?'),
                __("Tog' muzliklari erisa, Amudaryoga nima bo'ladi?"),
                __("O'zingiz CO₂ ni qanday kamaytira olasiz?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function countries(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi davlat'), [
                    'uzbekistan' => __("O'zbekiston"),
                    'china' => __('Xitoy'),
                    'india' => __('Hindiston'),
                    'japan' => __('Yaponiya'),
                    'korea' => __('Koreya Respublikasi'),
                    'turkey' => __('Turkiya'),
                    'russia' => __('Rossiya'),
                    'germany' => __('Germaniya'),
                    'uk' => __('Buyuk Britaniya'),
                    'france' => __('Fransiya'),
                    'usa' => __('AQSH'),
                    'brazil' => __('Braziliya'),
                    'egypt' => __('Misr'),
                    'australia' => __('Avstraliya'),
                ], 'uzbekistan'),
                self::choice('second', __('Ikkinchi davlat'), [
                    'uzbekistan' => __("O'zbekiston"),
                    'china' => __('Xitoy'),
                    'india' => __('Hindiston'),
                    'japan' => __('Yaponiya'),
                    'korea' => __('Koreya Respublikasi'),
                    'turkey' => __('Turkiya'),
                    'russia' => __('Rossiya'),
                    'germany' => __('Germaniya'),
                    'uk' => __('Buyuk Britaniya'),
                    'france' => __('Fransiya'),
                    'usa' => __('AQSH'),
                    'brazil' => __('Braziliya'),
                    'egypt' => __('Misr'),
                    'australia' => __('Avstraliya'),
                ], 'japan'),
            ],
            'readouts' => [
                'area' => __('Maydoni katta'),
                'people' => __("Aholisi ko'p"),
                'gdp' => __('Iqtisodiyoti katta'),
                'perHead' => __('Jon boshiga daromad yuqori'),
            ],
            'labels' => [
                'countries' => [
                    'uzbekistan' => __("O'zbekiston"),
                    'china' => __('Xitoy'),
                    'india' => __('Hindiston'),
                    'japan' => __('Yaponiya'),
                    'korea' => __('Koreya Respublikasi'),
                    'turkey' => __('Turkiya'),
                    'russia' => __('Rossiya'),
                    'germany' => __('Germaniya'),
                    'uk' => __('Buyuk Britaniya'),
                    'france' => __('Fransiya'),
                    'usa' => __('AQSH'),
                    'brazil' => __('Braziliya'),
                    'egypt' => __('Misr'),
                    'australia' => __('Avstraliya'),
                ],
                'names' => [
                    'area' => __('maydoni, ming km²'),
                    'people' => __('aholisi, mln'),
                    'density' => __('zichligi, kishi/km²'),
                    'gdp' => __('YaIM, mlrd $'),
                    'perHead' => __('jon boshiga, $'),
                    'urban' => __('shahar aholisi, %'),
                ],
                'facts' => [
                    'uzbekistan' => __("Paxta, oltin, gaz, avtomobil va turizm. Aholisining yarmidan ko'pi yoshlar."),
                    'china' => __('«Dunyo ustaxonasi»: sanoat mahsulotlari eksportida birinchi.'),
                    'india' => __("Aholisi bo'yicha dunyoda birinchi, dasturiy ta'minot va dori-darmon markazi."),
                    'japan' => __("Resursi kam, ammo avtomobil, elektronika va robotlar bo'yicha yetakchi."),
                    'korea' => __('Kemasozlik, elektronika va avtomobilsozlikda kuchli.'),
                    'turkey' => __("Yevropa va Osiyo chorrahasida, turizm va to'qimachilik."),
                    'russia' => __("Maydoni bo'yicha birinchi, neft, gaz va g'alla eksportchisi."),
                    'germany' => __('Yevropaning eng katta iqtisodiyoti: mashinasozlik va kimyo.'),
                    'uk' => __('Orol davlat, London — jahon moliya markazi.'),
                    'france' => __("Atom energetikasi, aviasozlik, turistlar soni bo'yicha birinchi."),
                    'usa' => __('Dunyodagi eng katta iqtisodiyot, yuqori texnologiya.'),
                    'brazil' => __('Qahva, soya va shakarqamish yetishtirishda yetakchi.'),
                    'egypt' => __("Aholining 95% ga yaqini Nil bo'yida yashaydi."),
                    'australia' => __('Butun bir materikni egallagan davlat, temir rudasi va jun.'),
                ],
            ],
            'theory' => __("Davlatlarni bitta ko'rsatkich bilan baholab bo'lmaydi: Xitoy YaIM bo'yicha ikkinchi, lekin jon boshiga hisoblaganda Yaponiyadan orqada. Zichlik = aholi : maydon. Ma'lumotlar 2023-yil atrofidagi yaxlitlangan qiymatlar (Jahon banki, BMT), aniq raqamlar har yili yangilanadi."),
            'formula' => null,
            'tasks' => [
                __("O'zbekiston va Germaniyani solishtiring: nima eng ko'p farq qiladi?"),
                __('Qaysi davlatda aholi eng zich?'),
                __('Maydoni katta davlat doim boymi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function tradeRoutes(): array
    {
        return [
            'controls' => [
                self::choice('route', __("Yo'nalish"), [
                    'suez' => __('London — Mumbay'),
                    'panama' => __('Nyu-York — San-Fransisko'),
                    'malacca' => __("Fors qo'ltig'i — Yaponiya"),
                    'corridor' => __('Toshkentdan dengizga'),
                ], 'suez'),
                self::range('speed', __('Kema tezligi (tugun)'), 8, 25, 1, 15, '', ['route' => ['suez', 'panama', 'malacca']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'first' => __("Yashil yo'l"),
                'second' => __("Qizil yo'l"),
                'days' => __("Yo'l vaqti"),
                'difference' => __('Uzunlik farqi'),
            ],
            'labels' => [
                'days' => __('kun'),
                'routes' => [
                    'suez' => [
                        __('Suvaysh kanali'),
                        __("1869-yilda ochilgan, jahon savdosining 12% ga yaqini shu yerdan o'tadi."),
                        __('Suvaysh kanali orqali'),
                        __('Afrikani aylanib'),
                    ],
                    'panama' => [
                        __('Panama kanali'),
                        __("1914-yilda ochilgan, kemalar shlyuzlarda 26 m ga ko'tariladi."),
                        __('Panama kanali orqali'),
                        __('Janubiy Amerikani aylanib'),
                    ],
                    'malacca' => [
                        __("Malakka bo'g'ozi"),
                        __("Dunyodagi eng gavjum bo'g'ozlardan biri: Osiyoga neft shu yerdan boradi."),
                        __("Malakka bo'g'ozi orqali"),
                        __('Indoneziya orollarini aylanib'),
                    ],
                    'corridor' => [
                        __("O'zbekistonning yo'llari"),
                        __("Dengizga chiqish yo'q, shuning uchun qo'shni davlatlar temir yo'llari juda muhim. Yo'lak O'rta koridor deb ataladi."),
                        __('Kaspiy va Kavkaz orqali'),
                        __('Bandar-Abbos portigacha'),
                    ],
                ],
            ],
            'theory' => __("Jahon yuklarining 80% dan ko'prog'i dengiz orqali tashiladi, chunki bu eng arzon usul. Kanal va bo'g'ozlar yo'lni ming kilometrlab qisqartiradi. Quruqlik bilan o'ralgan davlatlarda tashish qimmatroq. Masofalar taxminiy, xaritadagi yo'llar sxematik. Quruqlikda yuk kuniga 700 km yuradi deb olingan."),
            'formula' => null,
            'tasks' => [
                __("2021-yilda Suvaysh kanali 6 kun yopilib qolgan. Oqibati qanday bo'lgan?"),
                __('Kema tezligini 10 va 20 tugunda solishtiring.'),
                __("Xitoy — Qirg'iziston — O'zbekiston temir yo'li nima beradi?"),
            ],
        ];
    }
}
