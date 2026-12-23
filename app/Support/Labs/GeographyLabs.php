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
}
