<?php

namespace App\Support\Labs;

/**
 * Fizika fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait PhysicsLabs
{
    /**
     * @return Lab
     */
    private static function pendulum(): array
    {
        return [
            'controls' => [
                self::range('length', __('Ip uzunligi'), 0.2, 3, 0.1, 1.5, 'm'),
                self::range('angle', __("Boshlang'ich burchak"), 5, 60, 1, 25, '°'),
                self::range('mass', __('Yuk massasi'), 0.1, 5, 0.1, 1, 'kg'),
                self::gravity(),
            ],
            'readouts' => [
                'formulaPeriod' => __('Davr (kichik burchak formulasi)'),
                'period' => __('Davr (aniq hisob)'),
                'frequency' => __('Chastota'),
                'speed' => __('Hozirgi tezlik'),
            ],
            'labels' => ['kinetic' => __('Kinetik'), 'potential' => __('Potensial')],
            'theory' => __("Mayatnikning tebranish davri ip uzunligi va erkin tushish tezlanishiga bog'liq, yuk massasiga esa bog'liq emas. Formula kichik burchaklar uchun aniq ishlaydi, katta burchakda haqiqiy davr biroz uzunroq bo'ladi."),
            'formula' => 'T = 2π√(l / g)',
            'tasks' => [
                __("Massani o'zgartiring: davr o'zgaradimi?"),
                __('Ip uzunligini 4 marta oshiring: davr necha marta ortadi?'),
                __("Oyga o'ting: mayatnik tezlashadimi yoki sekinlashadimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function projectile(): array
    {
        return [
            'controls' => [
                self::range('speed', __("Boshlang'ich tezlik"), 5, 50, 1, 25, 'm/s'),
                self::range('angle', __('Otish burchagi'), 5, 85, 1, 45, '°'),
                self::range('height', __("Boshlang'ich balandlik"), 0, 20, 1, 0, 'm'),
                self::gravity(),
                self::button('launch', __('Otish')),
                self::button('clear', __("Izlarni o'chirish")),
            ],
            'readouts' => [
                'distance' => __('Uchish uzoqligi'),
                'maxHeight' => __('Eng katta balandlik'),
                'time' => __('Uchish vaqti'),
                'now' => __('Hozirgi tezlik'),
            ],
            'labels' => [],
            'theory' => __("Jism gorizontal yo'nalishda tekis, vertikal yo'nalishda esa erkin tushish tezlanishi bilan harakatlanadi. Ikkala harakat qo'shilib parabola hosil qiladi. Havo qarshiligi hisobga olinmagan."),
            'formula' => 'L = v₀² · sin 2α / g',
            'tasks' => [
                __('30° va 60° burchakda oting: uzoqliklarni solishtiring.'),
                __('Qaysi burchakda jism eng uzoqqa boradi?'),
                __("Balandlikni 20 m qiling: eng yaxshi burchak o'zgaradimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function circuit(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Ulash turi'), ['series' => __('Ketma-ket'), 'parallel' => __('Parallel')], 'series'),
                self::toggle('closed', __('Kalit ulangan'), true),
                self::range('voltage', __('Kuchlanish'), 1, 24, 1, 12, 'V'),
                self::range('r1', __('1-lampa qarshiligi'), 2, 50, 1, 10, 'Ω'),
                self::range('r2', __('2-lampa qarshiligi'), 2, 50, 1, 20, 'Ω'),
            ],
            'readouts' => [
                'resistance' => __('Umumiy qarshilik'),
                'current' => __('Umumiy tok kuchi'),
                'lamp1' => __('1-lampa'),
                'lamp2' => __('2-lampa'),
                'power' => __('Umumiy quvvat'),
            ],
            'labels' => ['electrons' => __("Ko'k nuqtalar — elektronlar: ular \"−\" dan \"+\" ga harakatlanadi")],
            'theory' => __("Ketma-ket ulashda tok kuchi hamma joyda bir xil, kuchlanish esa bo'linadi. Parallel ulashda kuchlanish bir xil, tok tarmoqlanadi. Uydagi asboblar parallel ulanadi: biri o'chsa, qolganlari ishlayveradi."),
            'formula' => 'I = U / R,  P = U · I',
            'tasks' => [
                __('Ketma-ket ulashda qaysi lampa yorqinroq yonadi: qarshiligi katta yoki kichik?'),
                __("Parallel ulashga o'ting: endi qaysi biri yorqinroq?"),
                __('Qaysi ulashda umumiy qarshilik kichikroq?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function lens(): array
    {
        return [
            'controls' => [
                self::choice('type', __('Linza turi'), ['converging' => __("Yig'uvchi"), 'diverging' => __('Sochuvchi')], 'converging'),
                self::range('focus', __('Fokus masofasi'), 5, 25, 1, 15, 'cm'),
                self::range('distance', __('Buyumdan linzagacha'), 4, 60, 1, 40, 'cm'),
                self::range('size', __('Buyum balandligi'), 4, 16, 1, 10, 'cm'),
            ],
            'readouts' => [
                'image' => __('Linzadan tasvirgacha'),
                'zoom' => __('Kattalashtirish'),
                'kind' => __('Tasvir'),
            ],
            'labels' => [
                'object' => __('Buyum'), 'image' => __('Tasvir'), 'none' => __("Hosil bo'lmaydi (nurlar parallel)"),
                'real' => __('haqiqiy'), 'virtual' => __('mavhum'), 'upright' => __("to'g'ri"), 'inverted' => __('teskari'),
                'bigger' => __('kattalashgan'), 'smaller' => __('kichiklashgan'), 'equal' => __('teng'),
            ],
            'theory' => __("Bosh o'qqa parallel nur linzadan o'tgach fokusdan o'tadi, linza markazidan o'tgan nur esa yo'nalishini o'zgartirmaydi. Nurlar kesishgan joyda tasvir hosil bo'ladi. Buyumni sichqoncha yoki barmoq bilan surish mumkin."),
            'formula' => '1/F = 1/d + 1/f',
            'tasks' => [
                __('Buyumni fokus va linza orasiga qo\'ying: lupa shunday ishlaydi.'),
                __("Buyumni ikki fokus masofasiga qo'ying: tasvir o'lchami qanday?"),
                __("Sochuvchi linzada haqiqiy tasvir hosil qilib bo'ladimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasLaws(): array
    {
        return [
            'controls' => [
                self::choice('process', __('Jarayon'), ['isothermal' => __('Izotermik'), 'isobaric' => __('Izobarik'), 'isochoric' => __('Izoxorik')], 'isothermal'),
                self::range('volume', __('Hajm'), 2, 10, 0.1, 5, 'l', ['process' => ['isothermal']]),
                self::range('temperature', __('Harorat'), 150, 600, 10, 300, 'K', ['process' => ['isobaric', 'isochoric']]),
            ],
            'readouts' => ['pressure' => __('Bosim'), 'volumeNow' => __('Hajm'), 'temperatureNow' => __('Harorat'), 'law' => __("O'zgarmas miqdor")],
            'labels' => ['pressure' => 'p, kPa', 'volume' => 'V, l', 'temperature' => 'T, K'],
            'theory' => __("Gaz bosimi molekulalarning idish devoriga urilishidan hosil bo'ladi. Izotermik jarayonda harorat o'zgarmaydi: hajm kamaysa, urilishlar ko'payib bosim ortadi. Izobarik jarayonda bosim, izoxorik jarayonda hajm o'zgarmaydi. Hisob 0.2 mol ideal gaz uchun."),
            'formula' => 'pV = nRT',
            'tasks' => [
                __("Izotermik jarayonda hajmni 2 marta kamaytiring: bosim qanday o'zgaradi?"),
                __('Izoxorik jarayonda haroratni 300 dan 600 K ga oshiring.'),
                __("Yozda mashina g'ildiragidagi bosim nega ortadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function inclinedPlane(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Qiyalik burchagi'), 0, 60, 1, 30, '°'),
                self::range('mass', __('Jism massasi'), 1, 10, 0.5, 2, 'kg'),
                self::range('friction', __('Ishqalanish koeffitsiyenti'), 0, 1, 0.05, 0.3),
                self::toggle('components', __("Og'irlik kuchini tashkil etuvchilarga ajratish"), true),
                self::button('restart', __("Qaytadan qo'yib yuborish")),
            ],
            'readouts' => [
                'state' => __('Jism holati'), 'normal' => __('Tayanch reaksiya kuchi N'), 'frictionForce' => __('Ishqalanish kuchi F'),
                'acceleration' => __('Tezlanish'), 'critical' => __('Sirpana boshlaydigan burchak'),
            ],
            'labels' => ['rest' => __('Tinch turibdi'), 'slides' => __('Sirpanadi')],
            'theory' => __("Og'irlik kuchining qiyalik bo'ylab tashkil etuvchisi jismni pastga tortadi, ishqalanish kuchi esa ushlab turadi. Qiyalik burchagining tangensi ishqalanish koeffitsiyentidan oshganda jism sirpana boshlaydi. Tinch va sirpanish ishqalanishi teng deb olingan."),
            'formula' => 'a = g (sin α − μ cos α)',
            'tasks' => [
                __("Massani o'zgartiring: tezlanish o'zgaradimi?"),
                __('μ = 0.5 da jism qaysi burchakdan sirpana boshlaydi?'),
                __("Qamchiq dovonida yo'l nega ilonizi qilib qurilgan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function waves(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("To'lqin turi"), ['transverse' => __("Ko'ndalang"), 'longitudinal' => __("Bo'ylama (tovush)")], 'transverse'),
                self::range('frequency', __('Chastota'), 0.2, 2, 0.1, 0.5, 'Hz'),
                self::range('speed', __("To'lqin tezligi"), 1, 4, 0.5, 2, 'm/s'),
                self::range('amplitude', __('Amplituda'), 0.1, 0.5, 0.05, 0.3, 'm'),
            ],
            'readouts' => ['wavelength' => __("To'lqin uzunligi λ"), 'period' => __('Davr'), 'displacement' => __('Qizil zarrachaning siljishi')],
            'labels' => ['dense' => __('zichlashgan'), 'rare' => __('siyraklashgan')],
            'theory' => __("To'lqin moddani emas, energiyani ko'chiradi: har bir zarracha faqat o'z joyi atrofida tebranadi. Ko'ndalang to'lqinda zarrachalar tarqalish yo'nalishiga tik, bo'ylama to'lqinda shu yo'nalish bo'ylab tebranadi. Havodagi tovush — bo'ylama to'lqin, tezligi 20 °C da taxminan 343 m/s."),
            'formula' => 'λ = v / ν = v · T',
            'tasks' => [
                __("Chastotani 2 marta oshiring: to'lqin uzunligi qanday o'zgaradi?"),
                __("Qizil zarrachani kuzating: u to'lqin bilan birga ketadimi?"),
                __('Chaqmoqdan 3 soniya keyin momaqaldiroq eshitildi. U qancha uzoqda?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function induction(): array
    {
        return [
            'controls' => [
                self::toggle('auto', __("Magnit o'zi harakatlansin"), true),
                self::range('frequency', __('Harakat tezligi'), 0.2, 2, 0.1, 0.5, 'Hz'),
                self::range('turns', __("O'ramlar soni"), 100, 1000, 100, 500),
                self::range('field', __('Magnit kuchi'), 0.1, 1, 0.1, 0.5, 'T'),
                self::toggle('flip', __('Qutblarni almashtirish'), false),
            ],
            'readouts' => ['flux' => __("Bitta o'ramdagi magnit oqim"), 'emf' => __('Induksiya EYuK'), 'direction' => __("Tok yo'nalishi")],
            'labels' => ['north' => 'N', 'south' => 'S', 'none' => __("tok yo'q"), 'forward' => __("soat mili bo'ylab"), 'backward' => __('soat miliga teskari'), 'hint' => __('Magnitni suring')],
            'theory' => __("G'altak ichidagi magnit oqim o'zgarganda unda EYuK hosil bo'ladi. Magnit qancha tez harakatlansa va o'ramlar qancha ko'p bo'lsa, EYuK shuncha katta. Magnit to'xtasa, tok ham yo'qoladi. Tok yo'nalishi magnit tomondan qaraganda ko'rsatilgan. Generatorlar shu hodisaga asoslangan."),
            'formula' => 'ε = −N · ΔΦ / Δt',
            'tasks' => [
                __("Magnitni g'altak ichida to'xtating: lampa yonadimi?"),
                __("O'ramlar sonini 2 marta oshiring va EYuKni solishtiring."),
                __("Chorvoq GESida elektr energiyasi qanday hosil bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function buoyancy(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Jism'), ['600' => __("Yog'och"), '917' => __('Muz'), '2700' => __('Alyuminiy'), '7800' => __('Temir')], '600'),
                self::choice('liquid', __('Suyuqlik'), ['1000' => __('Suv'), '1200' => __('Tuzli eritma'), '920' => __("Kungaboqar yog'i"), '13600' => __('Simob')], '1000'),
                self::range('volume', __('Jism hajmi'), 1, 8, 0.5, 4, 'l'),
                self::button('drop', __('Qaytadan tashlash')),
            ],
            'readouts' => ['weight' => __("Og'irlik kuchi"), 'force' => __('Arximed kuchi'), 'submerged' => __('Suyuqlikka botgan qismi'), 'state' => __('Jism holati')],
            'labels' => ['floats' => __('Suzib yuradi'), 'sinks' => __("Cho'kadi")],
            'theory' => __("Suyuqlikka botgan jismga yuqoriga yo'nalgan kuch ta'sir qiladi. U jism siqib chiqargan suyuqlik og'irligiga teng. Jism zichligi suyuqlik zichligidan kichik bo'lsa, u suzadi va faqat qisman botadi."),
            'formula' => 'F = ρ · g · V',
            'tasks' => [
                __('Muzning qancha qismi suv ostida qoladi?'),
                __('Temir qaysi suyuqlikda suzadi? Nega?'),
                __("Temirdan yasalgan kema nega cho'kmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function refraction(): array
    {
        $media = ['1' => __('Havo'), '1.33' => __('Suv'), '1.5' => __('Shisha'), '2.42' => __('Olmos')];

        return [
            'controls' => [
                self::choice('view', __("Ko'rinish"), ['boundary' => __('Ikki muhit chegarasi'), 'prism' => __('Prizma (dispersiya)')], 'boundary'),
                self::choice('top', __('Yuqori muhit'), $media, '1') + ['showIf' => ['view' => ['boundary']]],
                self::choice('bottom', __('Pastki muhit'), $media, '1.33') + ['showIf' => ['view' => ['boundary']]],
                self::range('angle', __('Tushish burchagi'), 0, 85, 1, 50, '°'),
            ],
            'readouts' => ['refracted' => __('Sinish burchagi'), 'reflected' => __('Qaytish burchagi'), 'critical' => __("To'la qaytish burchagi"), 'speed' => __("Pastki muhitda yorug'lik tezligi")],
            'labels' => ['total' => __("to'la ichki qaytish"), 'none' => __("yo'q"), 'unit' => __('km/s'), 'spread' => __('Qizil va binafsha nur orasi')],
            'theory' => __("Yorug'lik bir muhitdan boshqasiga o'tganda tezligi o'zgaradi va yo'nalishi sinadi. Zichroq muhitdan siyrakrog'iga katta burchak ostida tushsa, to'liq qaytadi: optik tola shunga asoslangan. Prizmada har xil rangli nurlar har xil sinadi, shuning uchun oq yorug'lik ranglarga ajraladi. Kamalak ham shunday hosil bo'ladi."),
            'formula' => 'n₁ · sin α = n₂ · sin β',
            'tasks' => [
                __("Suvdan havoga o'ting: qaysi burchakda nur chiqmay qoladi?"),
                __("Hovuz tubi nega sayozroq ko'rinadi?"),
                __("Prizmada qaysi rang eng ko'p sinadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function motion(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Harakat turi'), ['even' => __('Tekis'), 'accelerated' => __('Tekis tezlanuvchan')], 'even'),
                self::range('velocity', __("Boshlang'ich tezlik"), -10, 20, 1, 8, 'm/s'),
                self::range('acceleration', __('Tezlanish'), -3, 3, 0.5, 1, 'm/s²', ['kind' => ['accelerated']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'time' => __('Vaqt'),
                'position' => __('Koordinata'),
                'speed' => __('Tezlik'),
                'path' => __("Bosib o'tilgan yo'l"),
                'average' => __("O'rtacha tezlik"),
            ],
            'labels' => ['kmh' => __('km/soat'), 'position' => 'x', 'speed' => 'v'],
            'theory' => __("Tekis harakatda teng vaqtlarda teng yo'l bosiladi, x(t) grafigi to'g'ri chiziq bo'ladi. Tekis tezlanuvchan harakatda tezlik har soniyada bir xil miqdorga o'zgaradi, x(t) grafigi parabola. Sariq nuqtalar mashinaning har soniyadagi o'rnini ko'rsatadi."),
            'formula' => 'x = v₀t + at²/2',
            'tasks' => [
                __("Tezlanishni manfiy qiling: mashina qachon to'xtab, orqaga qaytadi?"),
                __("Yo'l va ko'chish qachon teng bo'lmaydi?"),
                __("«Afrosiyob» poyezdi 344 km ni 2 soatda bosib o'tsa, o'rtacha tezligi qancha?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function matterStates(): array
    {
        return [
            'controls' => [
                self::range('power', __('Isitkich quvvati'), 0, 1000, 50, 600, 'W'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'temperature' => __('Harorat'),
                'heat' => __('Berilgan issiqlik'),
                'state' => __('Hozirgi holati'),
                'share' => __('Ulushi'),
            ],
            'labels' => [
                'solid' => __('qattiq (muz)'),
                'melting' => __('eriyapti'),
                'liquid' => __('suyuq (suv)'),
                'boiling' => __('qaynayapti'),
                'gas' => __("gaz (bug')"),
                'ice' => __('muz'),
                'vapor' => __("bug'"),
                'heat' => 'Q',
            ],
            'theory' => __("Qattiq jismda zarrachalar joyida tebranadi, suyuqlikda bir-birining yonidan sirpanadi, gazda erkin uchadi. Erish va qaynashda berilgan issiqlik zarrachalar orasidagi bog'larni uzishga ketadi, shuning uchun harorat o'zgarmaydi. Grafik 1 kg suv uchun: λ = 334 kJ/kg, L = 2260 kJ/kg. Vaqt tezlashtirilgan."),
            'formula' => 'Q = cmΔt;  Q = λm;  Q = Lm',
            'tasks' => [
                __("Qaysi jarayonga ko'proq issiqlik ketadi: eritishgami yoki bug'latishga?"),
                __("Bug' bilan kuyish nega qaynoq suvdan xavfliroq?"),
                __("Tog'da suv nega 100 °C dan past haroratda qaynaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function diffusion(): array
    {
        return [
            'controls' => [
                self::choice('medium', __('Muhit'), ['gas' => __('Gaz'), 'liquid' => __('Suyuqlik'), 'solid' => __('Qattiq jism')], 'gas'),
                self::range('temperature', __('Harorat'), 0, 100, 5, 20, '°C'),
                self::toggle('wall', __("To'siq qo'yish"), false),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['mixed' => __('Aralashdi'), 'time' => __('Aslida qancha vaqt'), 'example' => __('Misol')],
            'labels' => [
                'times' => ['gas' => __('soniya va daqiqalar'), 'liquid' => __('soat va kunlar'), 'solid' => __('yillar')],
                'examples' => [
                    'gas' => __('atir hidi tarqalishi'),
                    'liquid' => __('choyning rangi'),
                    'solid' => __('payvandlangan metallar chegarasi'),
                ],
                'clock' => __('vaqt'),
                'mixing' => __('Aralashish'),
            ],
            'theory' => __("Molekulalar to'xtovsiz tartibsiz harakat qiladi, shuning uchun moddalar o'zaro aralashadi. Harorat qancha yuqori bo'lsa, zarrachalar tezroq harakatlanadi va diffuziya tezlashadi. Haqiqiy tezliklar farqi bu yerdagidan ancha katta."),
            'formula' => null,
            'tasks' => [
                __('Choy issiq suvda nega tezroq damlanadi?'),
                __("Diffuziya to'liq tugagach, molekulalar to'xtaydimi?"),
                __('Tuzlangan bodringga tuz qanday kiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function density(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Jism'), [
                    'foam' => __('Penoplast'),
                    'wood' => __("Yog'och"),
                    'ice' => __('Muz'),
                    'plastic' => __('Plastmassa'),
                    'stone' => __('Tosh'),
                    'iron' => __('Temir'),
                    'gold' => __('Oltin'),
                ], 'wood'),
                self::range('volume', __('Hajm'), 10, 500, 10, 200, 'cm³'),
                self::choice('fluid', __('Suyuqlik'), ['water' => __('Suv'), 'oil' => __("O'simlik moyi"), 'mercury' => __('Simob')], 'water'),
            ],
            'readouts' => ['density' => __('Zichlik'), 'mass' => __('Massa'), 'floats' => __('Suyuqlikda')],
            'labels' => ['floats' => __('suzadi'), 'under' => __('suv ostida'), 'sinks' => __("cho'kadi")],
            'theory' => __("Zichlik — bir birlik hajmdagi massa. U modda turiga bog'liq, jismning katta-kichikligiga emas. Jism zichligi suyuqlik zichligidan kichik bo'lsa, u suzadi va hajmining ρ(jism)/ρ(suyuqlik) qismi botib turadi. Yog'och, tosh va plastmassa uchun o'rtacha qiymatlar olingan."),
            'formula' => 'ρ = m / V',
            'tasks' => [
                __('Muzning qancha qismi suv ustida turadi?'),
                __('Temir simobda suzadimi?'),
                __("Temir kema nega cho'kmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function hooke(): array
    {
        return [
            'controls' => [
                self::range('mass', __('Yuk massasi'), 0.1, 3, 0.1, 1, 'kg'),
                self::range('stiffness', __('Prujina bikrligi'), 20, 200, 10, 60, __('N/m')),
                self::choice('link', __('Ulanishi'), ['one' => __('Bitta'), 'series' => __('Ketma-ket ulangan'), 'parallel' => __('Parallel ulangan')], 'one'),
            ],
            'readouts' => [
                'weight' => __("Og'irlik"),
                'total' => __('Umumiy bikrlik'),
                'stretch' => __("Cho'zilish"),
                'energy' => __('Potensial energiya'),
            ],
            'labels' => [],
            'theory' => __("Elastiklik kuchi cho'zilishga to'g'ri proporsional va unga qarshi yo'nalgan. Yuk tinch turganda u og'irlik kuchiga teng. Qonun faqat elastik deformatsiyada, ya'ni prujina o'z shakliga qaytadigan chegarada to'g'ri. Katta cho'zilishlar rasmda kichraytirib ko'rsatiladi."),
            'formula' => 'F = k · Δx',
            'tasks' => [
                __("Yukni 2 marta oshirsangiz, cho'zilish necha marta ortadi?"),
                __("Ikki prujina qachon yumshoqroq bo'ladi: ketma-ketmi, parallelmi?"),
                __('Dinamometr qanday ishlaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function friction(): array
    {
        return [
            'controls' => [
                self::range('force', __('Tortish kuchi'), 0, 200, 2, 20, 'N'),
                self::range('mass', __('Massa'), 1, 20, 1, 10, 'kg'),
                self::choice('surface', __('Sirt'), ['ice' => __('Muz'), 'wood' => __("Yog'och"), 'asphalt' => __('Asfalt'), 'rubber' => __('Rezina')], 'wood'),
            ],
            'readouts' => [
                'normal' => __('Tayanch reaksiyasi'),
                'friction' => __('Ishqalanish kuchi'),
                'limit' => __('Eng katta tinchlik ishqalanishi'),
                'motion' => __('Hozirgi holati'),
            ],
            'labels' => [
                'slides' => __('sirpanadi'),
                'rest' => __('tinch turibdi'),
                'pull' => __('Tortish kuchi'),
                'friction' => __('Ishqalanish'),
            ],
            'theory' => __("Kuch kichik bo'lsa, tinchlikdagi ishqalanish uni to'liq muvozanatlaydi va yashik qimirlamaydi. Chegaradan oshgach, yashik sirpanadi, ishqalanish biroz kamayadi va tortish kuchiga bog'liq bo'lmay qoladi. Koeffitsiyentlar taxminiy."),
            'formula' => 'F = μN',
            'tasks' => [
                __("Muz ustida va asfaltda qo'zg'atish kuchini solishtiring."),
                __("Massa ikki marta ortsa, ishqalanish qanday o'zgaradi?"),
                __("Ishqalanish foydali bo'lgan uchta holatni ayting."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pressure(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Tajriba'), ['solid' => __('Qattiq jism'), 'liquid' => __('Suyuqlik ichida'), 'vessels' => __('Tutash idishlar')], 'solid'),
                self::range('mass', __('Massa'), 1, 100, 1, 60, 'kg', ['mode' => ['solid']]),
                self::range('area', __('Tayanch yuzi'), 1, 400, 1, 200, 'cm²', ['mode' => ['solid']]),
                self::range('depth', __('Chuqurlik (balandlik)'), 0.5, 10, 0.5, 5, 'm', ['mode' => ['liquid', 'vessels']]),
                self::choice('liquid', __('Suyuqlik'), ['water' => __('Suv'), 'oil' => __('Kerosin'), 'mercury' => __('Simob')], 'water'),
            ],
            'readouts' => ['pressure' => __('Bosim'), 'formula' => __('Hisoblash'), 'note' => __('Xulosa')],
            'labels' => [
                'solidNote' => __("yuza kichik bo'lsa, bosim katta"),
                'liquidNote' => __('chuqurlik ortsa, bosim ortadi'),
                'equal' => __('Bir xil suyuqlik hamma idishda bir xil sathda turadi'),
                'unequal' => __('Zichligi kichik suyuqlik ustuni balandroq turadi'),
            ],
            'theory' => __("Bosim — sirtga tik ta'sir qiluvchi kuchning shu sirt yuziga nisbati. Suyuqlikda bosim chuqurlik va zichlikka bog'liq, idish shakliga bog'liq emas va hamma tomonga bir xil ta'sir qiladi. Tutash idishlarda har xil suyuqliklar balandligi zichligiga teskari proporsional."),
            'formula' => 'p = F / S;  p = ρgh',
            'tasks' => [
                __("Qorda chang'ida yurish nega osonroq?"),
                __("Igna uchi va fil oyog'i: qaysi birining bosimi katta bo'lishi mumkin?"),
                __("Choynak jo'mragi nega og'zi bilan bir balandlikda?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pascalLaw(): array
    {
        return [
            'controls' => [
                self::range('force', __('Kichik porshenga kuch'), 10, 500, 10, 100, 'N'),
                self::range('small', __('Kichik porshen yuzi'), 2, 20, 1, 5, 'cm²'),
                self::range('large', __('Katta porshen yuzi'), 20, 400, 10, 200, 'cm²'),
            ],
            'readouts' => [
                'pressure' => __('Suyuqlikdagi bosim'),
                'output' => __('Katta porshen kuchi'),
                'lift' => __("Ko'tara oladi"),
                'gain' => __('Kuchdan yutuq'),
                'path' => __("Porshenlar yo'li"),
            ],
            'labels' => [],
            'theory' => __("Suyuqlikka berilgan bosim hamma tomonga o'zgarmasdan uzatiladi. Porshenlarda bosim bir xil, shuning uchun yuzasi katta porshen katta kuch bilan ko'taradi. Kuchdan qancha yutsak, yo'ldan shuncha yutqazamiz. Ishqalanish hisobga olinmagan."),
            'formula' => 'F₁ / S₁ = F₂ / S₂',
            'tasks' => [
                __("1200 kg li mashinani ko'tarish uchun qancha kuch kerak?"),
                __('Avtomobil tormozi nega suyuqlik bilan ishlaydi?'),
                __('Press ishdan yutuq beradimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function lever(): array
    {
        return [
            'controls' => [
                self::range('mass1', __('Chap yuk'), 1, 10, 0.5, 6, 'kg'),
                self::range('arm1', __('Chap yelka'), 0.1, 2, 0.1, 0.5, 'm'),
                self::range('mass2', __("O'ng yuk"), 1, 10, 0.5, 2, 'kg'),
                self::range('arm2', __("O'ng yelka"), 0.1, 2, 0.1, 1, 'm'),
            ],
            'readouts' => [
                'left' => __('Chap moment'),
                'right' => __("O'ng moment"),
                'state' => __('Hozirgi holati'),
                'need' => __("Muvozanat uchun o'ngda kerak"),
            ],
            'labels' => [
                'unit' => __('N·m'),
                'balance' => __('muvozanatda'),
                'toLeft' => __("chapga og'di"),
                'toRight' => __("o'ngga og'di"),
            ],
            'theory' => __("Kuchning yelkaga ko'paytmasi kuch momenti deyiladi. Richag chap va o'ng momentlar teng bo'lganda muvozanatda turadi. Shuning uchun uzun yelkadagi kichik kuch qisqa yelkadagi katta kuchni ushlab turadi. Yuklarni sahnada barmoq bilan surish ham mumkin."),
            'formula' => 'F₁ · l₁ = F₂ · l₂',
            'tasks' => [
                __('2 kg yuk bilan 6 kg yukni muvozanatlang.'),
                __('Qaychi va ombirda yelkalar qayerda?'),
                __('Eshik tutqichi nega oshiq-moshiqdan uzoqda?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pulleys(): array
    {
        return [
            'controls' => [
                self::choice('system', __('Mexanizm'), ['fixed' => __("Ko'chmas blok"), 'moving' => __("Ko'char blok"), 'four' => __('Polispast (4 arqon)')], 'moving'),
                self::range('mass', __('Yuk'), 5, 100, 5, 40, 'kg'),
                self::range('block', __("Ko'char blok massasi"), 0, 10, 1, 4, 'kg', ['system' => ['moving', 'four']]),
            ],
            'readouts' => [
                'force' => __('Tortish kuchi'),
                'weight' => __("Yuk og'irligi"),
                'rope' => __("1 m ko'tarish uchun arqon"),
                'efficiency' => __('FIK'),
            ],
            'labels' => ['strands' => __('Yukni ushlab turgan arqonlar')],
            'theory' => __("Ko'chmas blok faqat kuch yo'nalishini o'zgartiradi. Ko'char blokda yukni ikki arqon ushlab turadi, shuning uchun kuch ikki marta kam, lekin arqonni ikki marta ko'p tortish kerak. Blokning o'zini ham ko'tarish kerakligi uchun FIK 100% dan kichik. Ishqalanish hisobga olinmagan."),
            'formula' => __("η = A(foydali) / A(to'la) · 100%"),
            'tasks' => [
                __("Yuk yengil bo'lsa, FIK nega kamayadi?"),
                __("Qudug'dan suv tortishda qaysi blok ishlatiladi?"),
                __('Mexanizmlarning «oltin qoidasi»ni ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function energyConservation(): array
    {
        return [
            'controls' => [
                self::range('height', __("Boshlang'ich balandlik"), 5, 20, 1, 15, 'm'),
                self::range('hill', __("O'rtadagi tepalik"), 0, 15, 1, 8, 'm'),
                self::range('mass', __('Massa'), 10, 100, 5, 50, 'kg'),
                self::range('friction', __('Ishqalanish koeffitsiyenti'), 0, 0.3, 0.02, 0),
                self::choice('gravity', __('Qayerda'), ['9.81' => __('Yer'), '1.62' => __('Oy'), '3.71' => __('Mars')], '9.81'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'height' => __('Balandlik'),
                'speed' => __('Tezlik'),
                'potential' => __('Potensial energiya'),
                'kinetic' => __('Kinetik energiya'),
                'lost' => __('Issiqlikka aylangan'),
            ],
            'labels' => ['sum' => __('Jami')],
            'theory' => __("Ishqalanish bo'lmasa, potensial va kinetik energiya yig'indisi o'zgarmaydi: aravacha pastda eng tez, tepada eng sekin yuradi. Ishqalanish bo'lsa, mexanik energiyaning bir qismi issiqlikka aylanadi, lekin umumiy energiya baribir saqlanadi."),
            'formula' => 'mgh + mv²/2 + Q = const',
            'tasks' => [
                __("Tepalik boshlang'ich balandlikdan baland bo'lsa, aravacha undan oshadimi?"),
                __("Pastdagi tezlik massaga bog'liqmi?"),
                __("Ishqalanishni qo'shing: aravacha qayerda to'xtaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function electricField(): array
    {
        return [
            'controls' => [
                self::range('q1', __('Birinchi zaryad'), -4, 4, 1, 3, __('μC')),
                self::range('q2', __('Ikkinchi zaryad'), -4, 4, 1, -3, __('μC')),
                self::range('distance', __('Masofa'), 0.2, 1, 0.05, 0.6, 'm'),
            ],
            'readouts' => [
                'force' => __("O'zaro ta'sir kuchi"),
                'kind' => __("Ta'siri"),
                'middle' => __("O'rtadagi maydon kuchlanganligi"),
            ],
            'labels' => ['repel' => __('itarishadi'), 'attract' => __('tortishadi'), 'milli' => __('mN')],
            'theory' => __("Bir xil ishorali zaryadlar itarishadi, har xil ishoralilari tortishadi. Kuch zaryadlar ko'paytmasiga to'g'ri, masofa kvadratiga teskari proporsional. Kuch chiziqlari musbat zaryaddan chiqib, manfiyga kiradi, ular zich joyda maydon kuchli."),
            'formula' => 'F = k · |q₁q₂| / r²',
            'tasks' => [
                __('Masofani 2 marta kamaytiring: kuch necha marta ortdi?'),
                __("Ikki teng musbat zaryad o'rtasida maydon qancha?"),
                __("Sochni tarasa, taroq nega qog'ozni tortadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function jouleHeat(): array
    {
        return [
            'controls' => [
                self::range('voltage', __('Kuchlanish'), 12, 220, 4, 220, 'V'),
                self::range('resistance', __('Spiral qarshiligi'), 20, 200, 5, 50, 'Ω'),
                self::range('water', __('Suv'), 0.5, 2.5, 0.5, 1.5, 'kg'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'current' => __('Tok kuchi'),
                'power' => __('Quvvat'),
                'heat' => __('Ajralgan issiqlik'),
                'temperature' => __('Suv harorati'),
                'energy' => __("Hisoblagich ko'rsatadi"),
            ],
            'labels' => ['kwh' => __('kWh'), 'minutes' => __('min')],
            'theory' => __("Tok o'tganda elektronlar kristall panjara ionlariga urilib, ularga energiya beradi va o'tkazgich qiziydi. Issiqlik miqdori tok kuchi kvadratiga, qarshilik va vaqtga proporsional. Bu yerda issiqlik idish va havoga yo'qolmaydi deb olingan."),
            'formula' => 'Q = I²Rt',
            'tasks' => [
                __('Kuchlanish 2 marta kamaysa, quvvat necha marta kamayadi?'),
                __('1 kWh necha joul?'),
                __('Isitgich simi nega qizimaydi, spirali esa qiziydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function magneticField(): array
    {
        return [
            'controls' => [
                self::choice('source', __('Maydon manbai'), ['magnet' => __('Magnit'), 'wire' => __('Tokli sim'), 'coil' => __("G'altak")], 'magnet'),
                self::range('current', __('Tok kuchi'), -5, 5, 0.5, 3, 'A', ['source' => ['wire', 'coil']]),
                self::range('turns', __("O'ramlar soni"), 100, 500, 50, 300, '', ['source' => ['coil']]),
                self::toggle('core', __("Temir o'zak (g'altak uchun)"), false),
            ],
            'readouts' => ['source' => __('Manba'), 'strength' => __('Magnit induksiyasi'), 'rule' => __("Yo'nalishi")],
            'labels' => [
                'sources' => [
                    'magnet' => __('doimiy magnit'),
                    'wire' => __('sim (5 cm masofada)'),
                    'coil' => __("g'altak ichida, uzunligi 10 cm"),
                ],
                'rules' => [
                    'magnet' => __('N qutbdan chiqib, S ga kiradi'),
                    'wire' => __('parma qoidasi'),
                    'coil' => __("o'ng qo'l qoidasi"),
                ],
                'micro' => __('μT'),
                'mili' => __('mT'),
            ],
            'theory' => __("Magnit maydoni harakatdagi zaryadlar (tok) atrofida hosil bo'ladi. Kompas strelkasi maydon chizig'i bo'ylab buriladi, qizil uchi shimolga qaraydi. G'altak ichiga temir o'zak solinsa, maydon yuzlab marta kuchayadi: bu elektromagnit. Kompasni sahnada surib ko'ring. O'zak ta'siri 500 marta deb olingan."),
            'formula' => 'B = μ₀ · n · I',
            'tasks' => [
                __("Tok yo'nalishini o'zgartiring: kompas nima qiladi?"),
                __('Elektromagnitni uch xil usulda kuchaytiring.'),
                __('Elektromagnitlar qayerda ishlatiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function heatTransfer(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Usul'), [
                    'conduction' => __("Issiqlik o'tkazuvchanlik"),
                    'convection' => __('Konveksiya'),
                    'radiation' => __('Nurlanish'),
                ], 'conduction'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['way' => __('Qanday uzatiladi'), 'time' => __("O'tgan vaqt"), 'result' => __('Natija')],
            'labels' => [
                'ways' => [
                    'conduction' => __('zarrachadan zarrachaga'),
                    'convection' => __('suyuqlik yoki gaz oqimi bilan'),
                    'radiation' => __("nurlar bilan, bo'shliqda ham"),
                ],
                'copper' => __('mis'),
                'iron' => __('temir'),
                'glass' => __('shisha'),
                'wood' => __("yog'och"),
                'wax' => __('Mum tomchilari erib tushadi'),
                'up' => __("issiq suv ko'tariladi, sovug'i tushadi"),
                'hot' => __('issiq'),
                'cold' => __('sovuq'),
                'black' => __('qora'),
                'silver' => __('yaltiroq'),
            ],
            'theory' => __("Issiqlik o'tkazuvchanlikda energiyani tebranayotgan zarrachalar uzatadi, metallar buni eng yaxshi qiladi. Konveksiyada isigan suyuqlik yoki gaz yengillashib ko'tariladi. Nurlanish muhitsiz ham tarqaladi: qora sirt uni yaxshi yutadi, yaltirog'i qaytaradi. Nurlanish tajribasidagi haroratlar taxminiy."),
            'formula' => null,
            'tasks' => [
                __('Tandir devori nega loydan qilinadi?'),
                __("Isitish radiatori nega deraza tagiga, pastga qo'yiladi?"),
                __("Quyosh issig'i Yerga qaysi yo'l bilan keladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function calorimetry(): array
    {
        return [
            'controls' => [
                self::choice('body', __('Issiq jism'), [
                    'water' => __('Suv'),
                    'aluminium' => __('Alyuminiy'),
                    'iron' => __('Temir'),
                    'copper' => __('Mis'),
                    'lead' => __("Qo'rg'oshin"),
                ], 'iron'),
                self::range('mass1', __('Jism massasi'), 0.1, 2, 0.1, 1, 'kg'),
                self::range('temp1', __('Jism harorati'), 50, 100, 5, 100, '°C'),
                self::range('mass2', __('Suv massasi'), 0.2, 2, 0.1, 1, 'kg'),
                self::range('temp2', __('Suv harorati'), 0, 40, 5, 20, '°C'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'capacity' => __("Solishtirma issiqlik sig'imi"),
                'final' => __('Oxirgi harorat'),
                'given' => __('Jism berdi'),
                'taken' => __('Suv oldi'),
            ],
            'labels' => ['unit' => __('J/(kg·°C)'), 'time' => __('vaqt')],
            'theory' => __("Issiqlik doim issiq jismdan sovuqqa o'tadi va haroratlar tenglashganda to'xtaydi. Jism bergan issiqlik suv olgan issiqlikka teng. Suvning solishtirma issiqlik sig'imi juda katta, shuning uchun u sekin isiydi va sekin soviydi. Idish va havoga yo'qotish hisobga olinmagan."),
            'formula' => 'c₁m₁(t₁ − t) = c₂m₂(t − t₂)',
            'tasks' => [
                __("1 kg qaynoq temir va 1 kg qaynoq suv: qaysi biri sovuq suvni ko'proq isitadi?"),
                __("Dengiz bo'yida iqlim nega mo''tadil?"),
                __("50 °C va 20 °C li suvdan teng miqdorda aralashtirsangiz, harorat qancha bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function springPendulum(): array
    {
        return [
            'controls' => [
                self::range('mass', __('Massa'), 0.1, 2, 0.1, 0.5, 'kg'),
                self::range('stiffness', __('Prujina bikrligi'), 5, 50, 1, 20, __('N/m')),
                self::range('damping', __("Ishqalanish (so'nish)"), 0, 1, 0.05, 0),
                self::range('amplitude', __("Boshlang'ich siljish"), 2, 20, 1, 10, 'cm'),
                self::toggle('drive', __('Davriy kuch bilan turtib turish'), false),
                self::range('driveFrequency', __('Majburlovchi kuch chastotasi'), 0.2, 3, 0.05, 1, 'Hz'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'period' => __('Xususiy davr'),
                'frequency' => __('Xususiy chastota'),
                'displacement' => __('Siljish'),
                'energy' => __('Energiya'),
            ],
            'labels' => ['time' => __('vaqt')],
            'theory' => __("Yuk muvozanatdan chiqarilsa, elastiklik kuchi uni orqaga qaytaradi va u tebranadi. Davr faqat massa va bikrlikka bog'liq, amplitudaga emas. Tashqi kuch chastotasi xususiy chastotaga teng bo'lsa, amplituda keskin o'sadi: bu rezonans."),
            'formula' => 'T = 2π√(m/k)',
            'tasks' => [
                __('Massani 4 marta oshiring: davr necha marta ortdi?'),
                __("Turtkini yoqib, chastotani xususiy chastotaga tenglang. Nima bo'ldi?"),
                __("Askarlar ko'prikdan nega saf tortib yurmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sound(): array
    {
        return [
            'controls' => [
                self::range('pitch', __('Chastota (logarifmik shkala)'), 1, 4.7, 0.02, 2.64),
                self::range('volume', __('Amplituda'), 10, 100, 5, 60, '%'),
                self::choice('medium', __('Muhit'), ['air' => __('Havo'), 'water' => __('Suv'), 'steel' => __("Po'lat")], 'air'),
                self::button('play', __("Tovushni yoqish yoki o'chirish")),
            ],
            'readouts' => [
                'frequency' => __('Chastota'),
                'kind' => __('Tovush turi'),
                'wavelength' => __("To'lqin uzunligi"),
                'speed' => __('Tarqalish tezligi'),
                'who' => __('Kim ishlatadi'),
            ],
            'labels' => [
                'infra' => __('infratovush, odam eshitmaydi'),
                'ultra' => __('ultratovush, odam eshitmaydi'),
                'heard' => __('eshitiladigan tovush'),
                'kilo' => __('kHz'),
                'who' => [
                    __("fillar, zilzila to'lqinlari"),
                    __("doira, dutor yo'g'on tori"),
                    __('odam nutqi, rubob'),
                    __('chigirtka, hushtak'),
                    __("ko'rshapalak, UTT apparati"),
                ],
            ],
            'theory' => __("Tovush — muhit zarrachalarining bo'ylama tebranish to'lqini, shuning uchun u bo'shliqda tarqalmaydi. Chastota ortsa, tovush ingichkalashadi, amplituda ortsa, qattiqroq eshitiladi. Odam taxminan 20 Hz dan 20 000 Hz gacha eshitadi. Sekin ko'rsatilgan."),
            'formula' => 'v = λ · f',
            'tasks' => [
                __('Momaqaldiroqni 3 s keyin eshitsangiz, yashin qancha uzoqda?'),
                __("Ko'rshapalak qorong'ida qanday uchadi?"),
                __('Kosmosda portlash eshitiladimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function mirrors(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Ko'zgu"), ['flat' => __('Yassi'), 'concave' => __('Botiq'), 'convex' => __('Qavariq')], 'flat'),
                self::range('distance', __('Buyumgacha masofa'), 5, 60, 1, 40, 'cm'),
                self::range('focus', __('Fokus masofasi'), 8, 24, 1, 14, 'cm', ['kind' => ['concave', 'convex']]),
            ],
            'readouts' => ['where' => __("Tasvir o'rni"), 'kind' => __('Tasvir turi'), 'size' => __('Kattalashtirish')],
            'labels' => [
                'far' => __('cheksiz uzoqda'),
                'front' => __("ko'zgu oldida"),
                'behind' => __("ko'zgu orqasida"),
                'real' => __('haqiqiy'),
                'virtual' => __('mavhum'),
                'upright' => __("to'g'ri"),
                'inverted' => __('teskari'),
                'object' => __('buyum'),
            ],
            'theory' => __("Tushish burchagi qaytish burchagiga teng. Yassi ko'zguda tasvir mavhum, buyum bilan teng va ko'zgu ortida xuddi shunday masofada turadi. Botiq ko'zgu nurlarni fokusga yig'adi, qavarig'i sochadi. Buyumni sahnada surib ko'ring."),
            'formula' => '1/F = 1/d + 1/f',
            'tasks' => [
                __("Buyumni botiq ko'zguda fokusdan yaqinroq qo'ying: tasvir qanday bo'ldi?"),
                __("Avtomobil yon ko'zgusi nega qavariq?"),
                __("Parkentdagi «Quyosh» pechi qaysi turdagi ko'zgu yordamida ishlaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function radioactiveDecay(): array
    {
        return [
            'controls' => [
                self::choice('isotope', __('Izotop'), [
                    'c14' => __('Uglerod-14'),
                    'i131' => __('Yod-131'),
                    'co60' => __('Kobalt-60'),
                    'ra226' => __('Radiy-226'),
                    'rn222' => __('Radon-222'),
                    'u238' => __('Uran-238'),
                ], 'c14'),
                self::range('speed', __('Vaqt tezligi'), 0.2, 3, 0.2, 1),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'equation' => __('Yemirilish'),
                'kind' => __('Nurlanish turi'),
                'half' => __('Yarim yemirilish davri'),
                'time' => __("O'tgan vaqt"),
                'left' => __('Qolgan yadrolar'),
            ],
            'labels' => ['year' => __('yil'), 'day' => __('kun'), 'billion' => __('mlrd'), 'theory' => __('nazariy')],
            'theory' => __('Yarim yemirilish davrida yadrolarning yarmi yemiriladi, keyingi davrda qolganining yarmi. α yemirilishda yadro geliy yadrosini, β yemirilishda elektron chiqaradi, γ esa energiya olib ketadigan nur. β yemirilishda antineytrino ham chiqadi, tenglamada yozilmagan.'),
            'formula' => 'N = N₀ · 2^(−t/T)',
            'tasks' => [
                __('3 ta davrdan keyin yadrolarning qancha qismi qoladi?'),
                __('Uglerod-14 bilan qadimiy buyum yoshi qanday aniqlanadi?'),
                __('Yod-131 nega tibbiyotda qulay?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function chainReaction(): array
    {
        return [
            'controls' => [
                self::button('fire', __('Neytron otish')),
                self::range('rods', __('Boshqaruvchi sterjenlar'), 0, 100, 5, 0, '%'),
                self::range('fuel', __('Uran-235 yadrolari'), 30, 160, 10, 110),
                self::toggle('refill', __("Yangi yoqilg'i kelib tursin"), true),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['split' => __("Bo'lingan yadrolar"), 'neutrons' => __('Uchayotgan neytronlar'), 'mode' => __('Reaksiya')],
            'labels' => [
                'waiting' => __('kutilmoqda'),
                'stopped' => __("to'xtadi"),
                'explosive' => __('juda tez ketyapti'),
                'steady' => __('bir maromda'),
                'fading' => __("so'nyapti"),
                'power' => __('Quvvat'),
                'press' => __('«Neytron otish» tugmasini bosing'),
            ],
            'theory' => __("Uran-235 yadrosi neytron yutib ikki bo'lakka bo'linadi, energiya va yana 2–3 ta neytron chiqaradi. Ular yangi yadrolarni bo'ladi. Reaktorda ortiqcha neytronlarni sterjenlar yutib, reaksiyani bir maromda ushlab turadi. Model soddalashtirilgan."),
            'formula' => '²³⁵U + n → ¹⁴¹Ba + ⁹²Kr + 3n',
            'tasks' => [
                __("Sterjenlarni qancha tushirsangiz, reaksiya to'xtaydi?"),
                __("Yadrolar kam bo'lsa, zanjir nega uziladi (kritik massa)?"),
                __("O'zbekiston uranni qayerdan qazib oladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function combustionEngine(): array
    {
        return [
            'controls' => [
                self::choice('step', __('Takt'), ['0' => __("So'rish"), '1' => __('Siqish'), '2' => __("Ish yo'li"), '3' => __('Gazni chiqarish')], '0'),
                self::toggle('run', __('Dvigatel ishlasin'), true),
                self::range('speed', __('Aylanish tezligi'), 40, 400, 20, 120),
                self::range('compression', __('Siqish darajasi'), 6, 14, 1, 10),
            ],
            'readouts' => [
                'stroke' => __('Hozirgi takt'),
                'valves' => __('Klapanlar'),
                'turns' => __('Val aylanishlari'),
                'ratio' => __('Siqish'),
                'efficiency' => __('Nazariy FIK (Otto sikli)'),
            ],
            'labels' => [
                'strokes' => [
                    [
                        __("So'rish"),
                        __('Porshen pastga tushadi, kirish klapani ochiq, silindrga benzin va havo aralashmasi kiradi.'),
                    ],
                    [__('Siqish'), __("Ikkala klapan yopiq, porshen ko'tarilib aralashmani siqadi, bosim va harorat ortadi.")],
                    [
                        __("Ish yo'li"),
                        __('Sham uchqun beradi, aralashma yonadi va qizigan gaz porshenni kuch bilan pastga itaradi. Faqat shu taktda foydali ish bajariladi.'),
                    ],
                    [
                        __('Gazni chiqarish'),
                        __("Chiqarish klapani ochiladi, porshen ko'tarilib yongan gazlarni haydab chiqaradi."),
                    ],
                ],
                'valves' => [__('kirish ochiq'), __('ikkalasi yopiq'), __('ikkalasi yopiq'), __('chiqarish ochiq')],
            ],
            'theory' => __("Bitta ish sikli to'rt taktda, tirsakli valning ikki aylanishida tugaydi. Yoqilg'ining kimyoviy energiyasi avval issiqlikka, keyin mexanik ishga aylanadi. Haqiqiy benzinli dvigatel FIK 25–40%, nazariy qiymatdan ancha past."),
            'formula' => null,
            'tasks' => [
                __("Dvigatelda nega bir nechta silindr bo'ladi?"),
                __('Dizel dvigatelida sham bormi?'),
                __("Siqish darajasini oshirsangiz, FIK qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function powerPlants(): array
    {
        return [
            'controls' => [
                self::choice('plant', __('Stansiya'), [
                    'hydro' => __('GES'),
                    'thermal' => __('IES'),
                    'nuclear' => __('AES'),
                    'solar' => __('Quyosh stansiyasi'),
                    'wind' => __('Shamol stansiyasi'),
                ], 'hydro'),
                self::range('load', __('Ishlab chiqarish'), 10, 100, 10, 60, __('MW')),
            ],
            'readouts' => [
                'chain' => __('Energiya zanjiri'),
                'output' => __('Quvvat'),
                'efficiency' => __('FIK'),
                'carbon' => __('1 kWh uchun CO₂'),
                'homes' => __('Xonadonlar soni'),
                'example' => __("O'zbekistonda"),
            ],
            'labels' => [
                'hydro' => [__('suvning potensial energiyasi → turbina → generator'), __('Chorvoq GES')],
                'thermal' => [__("yoqilg'i → bug' → turbina → generator"), __('Sirdaryo va Tolimarjon IES')],
                'nuclear' => [__("uran bo'linishi → bug' → turbina → generator"), __('Jizzax viloyatida qurilmoqda')],
                'solar' => [__("yorug'lik → fotoelement → tok"), __('Navoiy viloyatidagi quyosh stansiyasi')],
                'wind' => [__('shamolning kinetik energiyasi → generator'), __('Zarafshon shamol stansiyasi')],
                'mw' => __('MW'),
                'gram' => __('g'),
                'thousand' => __('ming'),
            ],
            'theory' => __("Deyarli barcha stansiyalarda biror energiya turbinani aylantiradi, generator esa mexanik energiyani elektrga aylantiradi. Quyosh panelida aylanuvchi qism yo'q. CO₂ qiymati butun xizmat davri uchun (qurilishi ham kiradi), IES uchun ko'mir olingan. Raqamlar taxminiy, xonadon uchun o'rtacha 0,5 kW hisoblangan."),
            'formula' => null,
            'tasks' => [
                __('Qaysi stansiyalar qayta tiklanadigan energiyada ishlaydi?'),
                __('Kechasi va shamolsiz kunda elektr qayerdan olinadi?'),
                __('Yashaydigan joyingizga eng yaqin stansiya qaysi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function freeFall(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi jism'), [
                    'ball' => __('Temir shar'),
                    'apple' => __('Olma'),
                    'feather' => __('Pat'),
                    'parachute' => __('Parashyutchi'),
                ], 'ball'),
                self::choice('second', __('Ikkinchi jism'), [
                    'ball' => __('Temir shar'),
                    'apple' => __('Olma'),
                    'feather' => __('Pat'),
                    'parachute' => __('Parashyutchi'),
                ], 'feather'),
                self::range('height', __('Balandlik'), 5, 100, 5, 20, 'm'),
                self::toggle('air', __('Havo bor'), false),
                self::choice('gravity', __('Qayerda'), ['9.81' => __('Yer'), '1.62' => __('Oy'), '3.71' => __('Mars')], '9.81'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'firstTime' => __('Birinchi jism'),
                'secondTime' => __('Ikkinchi jism'),
                'ideal' => __('Havosiz hisob'),
                'limit' => __('Ikkinchisining chegaraviy tezligi'),
            ],
            'labels' => [
                'noLimit' => __("yo'q"),
                'air' => __('havoda'),
                'vacuum' => __('vakuumda'),
                'names' => ['ball' => __('shar'), 'apple' => __('olma'), 'feather' => __('pat'), 'parachute' => __('parashyut')],
            ],
            'theory' => __("Havo bo'lmasa, barcha jismlar bir xil g tezlanish bilan tushadi, massaning ahamiyati yo'q. Havoda qarshilik kuchi tezlik bilan ortadi va og'irlikka tenglashganda jism o'zgarmas chegaraviy tezlikda tushadi. Oyda havo yo'q. Jismlar o'lchami taxminiy olingan."),
            'formula' => 'h = gt²/2;  v = √(2gh)',
            'tasks' => [
                __('Havoni yoqing: shar va pat orasidagi farq qancha?'),
                __('20 m balandlikdan tushish vaqtini formula bilan hisoblang.'),
                __("Parashyutchi nega o'zgarmas tezlikda tushadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function circularMotion(): array
    {
        return [
            'controls' => [
                self::range('radius', __('Radius'), 1, 5, 0.5, 4, 'm'),
                self::range('period', __('Aylanish davri'), 1, 10, 0.5, 4, 's'),
                self::range('mass', __('Massa'), 0.5, 5, 0.5, 1, 'kg'),
                self::button('cut', __('Ipni uzish yoki ulash')),
            ],
            'readouts' => [
                'omega' => __('Burchak tezlik'),
                'speed' => __('Chiziqli tezlik'),
                'acceleration' => __('Markazga intilma tezlanish'),
                'force' => __('Markazga intilma kuch'),
                'frequency' => __('Aylanish chastotasi'),
            ],
            'labels' => ['rad' => __('rad/s'), 'cut' => __("Ip uzildi: jism urinma bo'ylab ketdi")],
            'theory' => __("Tekis aylanishda tezlikning kattaligi o'zgarmaydi, lekin yo'nalishi doim o'zgaradi, shuning uchun tezlanish bor. U aylana markaziga, tezlik esa urinma bo'ylab yo'nalgan. Markazga tortuvchi kuch yo'qolsa, jism to'g'ri chiziq bo'ylab ketadi."),
            'formula' => 'a = v²/r = ω²r',
            'tasks' => [
                __('Davrni 2 marta kamaytiring: tezlanish necha marta ortadi?'),
                __('Mashina burilishda nega sekinlashadi?'),
                __('Oy nega Yerga tushib ketmaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function newtonLaws(): array
    {
        return [
            'controls' => [
                self::choice('law', __('Qonun'), ['first' => __('Birinchi'), 'second' => __('Ikkinchi'), 'third' => __('Uchinchi')], 'second'),
                self::range('force', __('Kuch'), 0, 100, 5, 40, 'N', ['law' => ['second']]),
                self::range('mass1', __('Birinchi aravacha'), 1, 20, 1, 10, 'kg'),
                self::range('mass2', __('Ikkinchi aravacha'), 1, 20, 1, 5, 'kg', ['law' => ['third']]),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['acceleration' => __('Tezlanish'), 'speed' => __('Tezlik'), 'conclusion' => __('Xulosa')],
            'labels' => [
                'first' => __("kuch bo'lmasa, tezlik o'zgarmaydi"),
                'second' => __("tezlanish kuchga to'g'ri, massaga teskari proporsional"),
                'third' => __('kuchlar teng va qarama-qarshi, tezlanishlar har xil'),
                'and' => __('va'),
            ],
            'theory' => __("Birinchi qonun: kuchlar muvozanatlashsa, jism tinch turadi yoki to'g'ri chiziqli tekis harakat qiladi. Ikkinchi: tezlanish kuchga proporsional, massaga teskari. Uchinchi: jismlar bir-biriga teng va qarama-qarshi kuch bilan ta'sir qiladi. Ishqalanish yo'q deb olingan. Uchinchi tajribada prujina 60 N kuch bilan 0,5 s itaradi."),
            'formula' => 'F = ma;  F₁ = −F₂',
            'tasks' => [
                __("Massani 2 marta oshirsangiz, tezlanish qanday o'zgaradi?"),
                __("Avtobus keskin to'xtasa, yo'lovchilar nega oldinga ketadi?"),
                __("Raketa bo'shliqda nimadan itariladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function gravitation(): array
    {
        return [
            'controls' => [
                self::choice('planet', __('Osmon jismi'), ['earth' => __('Yer'), 'moon' => __('Oy'), 'mars' => __('Mars')], 'earth'),
                self::range('altitude', __('Balandlik'), 200, 20000, 200, 2000, 'km'),
                self::range('speed', __('Tezlik (birinchi kosmik tezlikka nisbatan)'), 0.5, 1.6, 0.01, 1),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'speed' => __('Tezlik'),
                'first' => __('Shu balandlikda aylana orbita'),
                'second' => __('Uchib ketish tezligi'),
                'path' => __('Trayektoriya'),
                'period' => __('Aylanish davri'),
            ],
            'labels' => [
                'low' => __("pastga og'adi"),
                'circle' => __('aylana'),
                'ellipse' => __('ellips'),
                'escape' => __('ochiq, qaytmaydi'),
                'hours' => __('soat'),
                'fell' => __('Sirtga tushdi'),
                'gone' => __('Uchib ketdi'),
            ],
            'theory' => __("Barcha jismlar massalariga to'g'ri, masofa kvadratiga teskari proporsional kuch bilan tortishadi. Aylana orbita uchun tezlik √(GM/r), uchib ketish uchun undan √2 marta katta. Yer sirti yaqinida bular 7,9 va 11,2 km/s. Atmosfera hisobga olinmagan, qizil strelka — tortish kuchi."),
            'formula' => 'F = G · m₁m₂ / r²',
            'tasks' => [
                __("Tezlikni 1,42 ga qo'ying: nima bo'ldi?"),
                __("Balandlik ortsa, yo'ldosh tezligi va davri qanday o'zgaradi?"),
                __('Oydan uchib ketish nega osonroq?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function momentum(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("To'qnashuv"), ['elastic' => __('Elastik'), 'inelastic' => __('Noelastik (yopishadi)')], 'elastic'),
                self::range('mass1', __('Birinchi massa'), 1, 10, 1, 2, 'kg'),
                self::range('speed1', __('Birinchi tezlik'), -5, 8, 0.5, 5, 'm/s'),
                self::range('mass2', __('Ikkinchi massa'), 1, 10, 1, 4, 'kg'),
                self::range('speed2', __('Ikkinchi tezlik'), -8, 5, 0.5, 0, 'm/s'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => [
                'momentum' => __('Oldingi impuls'),
                'after' => __('Keyingi impuls'),
                'speeds' => __('Keyingi tezliklar'),
                'energy' => __('Kinetik energiya'),
                'heat' => __('Issiqlikka aylandi'),
            ],
            'labels' => [
                'unit' => __('kg·m/s'),
                'and' => __('va'),
                'miss' => __("to'qnashmaydi"),
                'before' => __('Oldin'),
                'later' => __('Keyin'),
                'legend' => __('yashil — umumiy impuls'),
            ],
            'theory' => __("Tashqi kuch bo'lmasa, jismlarning umumiy impulsi to'qnashuvda o'zgarmaydi. Elastik to'qnashuvda kinetik energiya ham saqlanadi, noelastikda uning bir qismi issiqlik va deformatsiyaga ketadi. O'ngga yo'nalgan tezlik musbat."),
            'formula' => 'm₁v₁ + m₂v₂ = const',
            'tasks' => [
                __("Massalar teng, ikkinchisi tinch: elastik to'qnashuvdan keyin nima bo'ladi?"),
                __("Yopishib qolganda energiyaning qancha qismi yo'qoldi?"),
                __('Miltiq otilganda nega orqaga tepadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function capacitor(): array
    {
        return [
            'controls' => [
                self::range('voltage', __('Kuchlanish'), 0, 24, 1, 12, 'V'),
                self::range('area', __('Plastinka yuzi'), 50, 400, 10, 200, 'cm²'),
                self::range('distance', __('Plastinkalar orasi'), 0.5, 5, 0.1, 2, 'mm'),
                self::choice('dielectric', __('Orasida'), ['air' => __('Havo'), 'paper' => __("Qog'oz"), 'glass' => __('Shisha'), 'ceramic' => __('Keramika')], 'air'),
                self::toggle('source', __('Manbaga ulangan'), true),
            ],
            'readouts' => [
                'capacity' => __("Sig'im"),
                'charge' => __('Zaryad'),
                'voltage' => __('Kuchlanish'),
                'energy' => __('Energiya'),
                'field' => __('Maydon kuchlanganligi'),
            ],
            'labels' => [
                'prefix' => ['μ' => __('μ'), 'n' => __('n'), 'p' => __('p')],
                'farad' => __('F'),
                'coulomb' => __('C'),
                'joule' => __('J'),
                'connected' => __("Manbaga ulangan: kuchlanish o'zgarmaydi"),
                'free' => __("Manbadan uzilgan: zaryad o'zgarmaydi"),
            ],
            'theory' => __("Kondensator ikki plastinkasida teng va qarama-qarshi zaryad to'playdi. Sig'im yuzaga va dielektrik singdiruvchanlikka to'g'ri, masofaga teskari proporsional. Manba ulangan bo'lsa kuchlanish, uzilgan bo'lsa zaryad o'zgarmaydi."),
            'formula' => 'C = εε₀S / d',
            'tasks' => [
                __('Manbani uzib, plastinkalarni uzoqlashtiring: kuchlanish nega ortadi?'),
                __("Bir xil o'lchamda sig'imni 1000 marta qanday oshirsa bo'ladi?"),
                __("Telefon ekrani sig'imdan qanday foydalanadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function semiconductor(): array
    {
        return [
            'controls' => [
                self::range('voltage', __('Kuchlanish'), -5, 1.4, 0.05, 1.1, 'V'),
                self::range('temperature', __('Harorat'), 0, 100, 5, 25, '°C'),
            ],
            'readouts' => ['connection' => __('Ulanish'), 'current' => __('Tok kuchi'), 'layer' => __("To'suvchi qatlam")],
            'labels' => [
                'forward' => __("to'g'ri"),
                'reverse' => __("teskari (tok deyarli yo'q)"),
                'off' => __("kuchlanish yo'q"),
                'milli' => __('mA'),
                'nano' => __('nA'),
                'thin' => __('yupqalashdi'),
                'wide' => __('kengaydi'),
                'normal' => __('odatdagidek'),
            ],
            'theory' => __("p-sohada asosiy tashuvchilar kovaklar, n-sohada elektronlar. To'g'ri ulashda ular chegaraga intilib, rekombinatsiyalanadi va tok o'tadi. Teskari ulashda chegaradan uzoqlashadi, to'suvchi qatlam kengayadi. Kremniy diod modeli, kuchlanishga 6 Ω li ketma-ket qarshilik ham kiritilgan."),
            'formula' => null,
            'tasks' => [
                __("Tok taxminan qaysi kuchlanishdan boshlab keskin o'sadi?"),
                __("Haroratni oshiring: teskari tok qanday o'zgardi?"),
                __('Telefon zaryadlagichida diod nima qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function lorentzForce(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Tajriba'), ['particle' => __('Zarracha'), 'wire' => __('Tokli sim')], 'particle'),
                self::choice('particle', __('Zarracha'), ['electron' => __('Elektron'), 'proton' => __('Proton'), 'alpha' => __('α-zarracha')], 'proton'),
                self::range('speed', __('Tezlik, 10⁵ m/s'), 1, 20, 1, 10, '', ['mode' => ['particle']]),
                self::range('field', __('Magnit induksiyasi'), 10, 100, 5, 50, __('mT')),
                self::range('current', __('Tok kuchi'), 0, 20, 1, 10, 'A', ['mode' => ['wire']]),
                self::choice('direction', __("Maydon yo'nalishi"), ['1' => __('Bizdan nariga'), '-1' => __('Bizga qarab')], '1'),
            ],
            'readouts' => [
                'force' => __('Kuch'),
                'radius' => __('Aylanish radiusi'),
                'period' => __('Aylanish davri'),
                'rule' => __("Yo'nalishi"),
            ],
            'labels' => [
                'nano' => __('ns'),
                'milli' => __('mN'),
                'into' => '⊗',
                'out' => '⊙',
                'leftParticle' => __("chap qo'l qoidasi (manfiyda teskari)"),
                'leftWire' => __("chap qo'l qoidasi"),
            ],
            'theory' => __("Lorens kuchi tezlikka doim tik, shuning uchun u ish bajarmaydi, faqat yo'nalishni o'zgartiradi va zarracha aylana bo'ylab yuradi. Davr tezlikka bog'liq emas: siklotron shunga asoslangan. Tokli simga ta'sir qiladigan Amper kuchi — ko'p zaryadlarga ta'sir qiluvchi kuchlar yig'indisi. Sim uzunligi 20 cm, massasi 20 g. Radius rasmda shartli."),
            'formula' => 'F = qvB;  F = BIl',
            'tasks' => [
                __('Elektron va proton nega qarama-qarshi tomonga aylanadi?'),
                __("Tezlikni 2 marta oshirsangiz, davr o'zgaradimi?"),
                __('Yer magnit maydoni Quyosh shamolidan qanday himoya qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alternatingCurrent(): array
    {
        return [
            'controls' => [
                self::range('frequency', __('Ramka aylanish chastotasi'), 1, 50, 1, 10, 'Hz'),
                self::range('field', __('Magnit induksiyasi'), 0.05, 1, 0.05, 0.5, 'T'),
                self::range('turns', __("O'ramlar soni"), 10, 200, 10, 50),
            ],
            'readouts' => [
                'peak' => __('Eng katta EYK'),
                'effective' => __("Ta'sir etuvchi qiymat"),
                'period' => __('Davr'),
                'now' => __('Hozirgi qiymat'),
            ],
            'labels' => ['time' => __('vaqt')],
            'theory' => __("Ramka aylanganda undan o'tuvchi magnit oqim davriy o'zgaradi va EYK induksiyalanadi. O'zbekistonda tarmoq chastotasi 50 Hz, ta'sir etuvchi kuchlanish 220 V, amplitudasi esa 311 V. Ramka yuzi 200 cm² deb olingan, aylanish sekinlashtirib ko'rsatilgan."),
            'formula' => 'e = NBSω · sin ωt',
            'tasks' => [
                __("Ramka qaysi holatda bo'lganda EYK eng katta?"),
                __('220 V tarmoqda amplituda nega 311 V?'),
                __("Chastotani 2 marta oshirsangiz, EYK qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function transformer(): array
    {
        return [
            'controls' => [
                self::range('voltage', __('Birlamchi kuchlanish'), 100, 1000, 20, 220, 'V'),
                self::range('first', __("Birlamchi o'ramlar"), 100, 1000, 50, 200),
                self::range('second', __("Ikkilamchi o'ramlar"), 50, 5000, 50, 2000),
                self::range('power', __('Uzatilayotgan quvvat'), 1, 50, 1, 10, __('kW')),
                self::range('line', __('Simlar qarshiligi'), 1, 20, 1, 10, 'Ω'),
            ],
            'readouts' => [
                'secondary' => __('Ikkilamchi kuchlanish'),
                'currents' => __('Tok kuchi'),
                'kind' => __('Transformator'),
                'loss' => __('Simlardagi isrof'),
            ],
            'labels' => [
                'kilovolt' => __('kV'),
                'up' => __('kuchaytiruvchi'),
                'down' => __('pasaytiruvchi'),
                'same' => __("o'zgartirmaydi"),
                'allLost' => __("hammasi yo'qoladi"),
                'wire' => __('uzatish liniyasi'),
            ],
            'theory' => __("O'zgaruvchan tok o'zakda o'zgaruvchan magnit oqim hosil qiladi, u ikkinchi g'altakda EYK uyg'otadi. Kuchlanish o'ramlar soniga proporsional. Kuchlanish ortsa, tok kamayadi, simlardagi isrof esa tok kvadratiga proporsional bo'lgani uchun keskin kamayadi. Transformatorning o'zida isrof yo'q deb olingan."),
            'formula' => 'U₁ / U₂ = N₁ / N₂',
            'tasks' => [
                __('Kuchlanishni 10 marta oshirsangiz, isrof necha marta kamayadi?'),
                __("Transformator o'zgarmas tokda nega ishlamaydi?"),
                __('Mahallangizdagi transformator qanday vazifa bajaradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function oscillatingCircuit(): array
    {
        return [
            'controls' => [
                self::range('inductance', __('Induktivlik'), 0.1, 10, 0.1, 1, __('mH')),
                self::range('capacity', __("Sig'im"), 0.1, 100, 0.1, 10, __('nF')),
                self::range('resistance', __('Qarshilik'), 0, 100, 5, 0, 'Ω'),
                self::button('restart', __('Boshidan boshlash')),
            ],
            'readouts' => ['period' => __('Davr'), 'frequency' => __('Chastota'), 'wavelength' => __("To'lqin uzunligi")],
            'labels' => ['micro' => __('μs'), 'kilo' => __('kHz'), 'time' => __('vaqt')],
            'theory' => __("Zaryadlangan kondensator g'altak orqali razryadlanadi: elektr maydon energiyasi magnit maydon energiyasiga aylanadi va aksincha. Qizil chiziq — zaryad, yashil — tok. Qarshilik bo'lsa, tebranish so'nadi. Radio kerakli stansiyaga konturning chastotasini o'zgartirib sozlanadi."),
            'formula' => 'T = 2π√(LC)',
            'tasks' => [
                __("Zaryad nol bo'lganda tok qanday bo'ladi?"),
                __("Sig'imni 4 marta oshirsangiz, davr necha marta ortadi?"),
                __("Bu tebranish mayatnikka qaysi jihati bilan o'xshaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function emSpectrum(): array
    {
        return [
            'controls' => [
                self::range('position', __("Shkala bo'ylab surish"), -4, 14, 0.05, 6.25),
            ],
            'readouts' => [
                'kind' => __('Nurlanish turi'),
                'wavelength' => __("To'lqin uzunligi"),
                'frequency' => __('Chastota'),
                'energy' => __('Foton energiyasi'),
                'use' => __("Qo'llanilishi"),
            ],
            'labels' => [
                'bands' => [
                    [__("Radioto'lqin"), __('radio, televideniye'), __("Uzoqqa tarqaladi, uzunlari to'siqlarni aylanib o'tadi.")],
                    [
                        __("Mikroto'lqin"),
                        __("mobil aloqa, Wi-Fi, mikroto'lqinli pech"),
                        __('Suv molekulalarini tebratib, ovqatni isitadi.'),
                    ],
                    [
                        __('Infraqizil nur'),
                        __('pult, teplovizor, isitgich'),
                        __("Barcha iliq jismlar chiqaradi, terida issiqlik bo'lib seziladi."),
                    ],
                    [__("Ko'rinadigan yorug'lik"), __("ko'rish, fotosintez"), __('Qizildan binafshagacha: taxminan 760–380 nm.')],
                    [
                        __('Ultrabinafsha nur'),
                        __('dezinfeksiya, pul tekshirish'),
                        __("Kam miqdori D vitamini hosil qiladi, ko'pi terini kuydiradi."),
                    ],
                    [
                        __('Rentgen nuri'),
                        __('suyakni suratga olish'),
                        __("Yumshoq to'qimadan o'tadi, suyakda yutiladi. Ko'p dozasi xavfli."),
                    ],
                    [
                        __('Gamma nur'),
                        __("o'smalarni davolash"),
                        __("Yadrolardan chiqadi, juda kirib boruvchan. Undan qo'rg'oshin va beton himoya qiladi."),
                    ],
                ],
                'ev' => __('eV'),
                'micron' => __('μm'),
            ],
            'theory' => __("Barcha elektromagnit to'lqinlar bo'shliqda bir xil tezlikda, 300 000 km/s bilan tarqaladi va faqat to'lqin uzunligi bilan farq qiladi. To'lqin qancha qisqa bo'lsa, foton energiyasi shuncha katta. Sohalar chegarasi shartli, ular bir-biriga qisman kirib turadi."),
            'formula' => 'c = λf;  E = hf',
            'tasks' => [
                __("Ko'zimiz shkalaning qanday qismini ko'radi?"),
                __("Rentgen nega radioto'lqindan xavfliroq?"),
                __("Wi-Fi to'lqini uzunligi taxminan qancha?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function interference(): array
    {
        return [
            'controls' => [
                self::choice('mode', __("To'siq"), ['double' => __('Ikki tirqish'), 'single' => __('Bitta tirqish'), 'grating' => __('Difraksion panjara')], 'double'),
                self::range('wavelength', __("To'lqin uzunligi"), 400, 700, 10, 630, 'nm'),
                self::range('gap', __('Tirqishlar orasi (kengligi)'), 50, 300, 10, 150, __('μm'), ['mode' => ['double', 'single']]),
                self::range('lines', __('1 mm dagi chiziqlar'), 50, 300, 10, 100, '', ['mode' => ['grating']]),
                self::range('screen', __('Ekrangacha masofa'), 0.5, 3, 0.1, 1.5, 'm'),
            ],
            'readouts' => ['fringe' => __("Yo'llar orasi"), 'period' => __("Tirqish o'lchami"), 'rule' => __('Ekrandagi manzara')],
            'labels' => [
                'micro' => __('μm'),
                'double' => __("teng oraliqli yo'llar"),
                'single' => __('markazi keng va yorqin'),
                'grating' => __('ingichka va yorqin chiziqlar'),
                'screen' => __('ekran'),
                'slits' => __("to'siq"),
            ],
            'theory' => __("Ikki to'lqinning do'ngliklari ustma-ust tushsa, yorug'lik kuchayadi, do'nglik chuqurlikka tushsa, so'nadi. Yo'llar orasi to'lqin uzunligiga to'g'ri, tirqishlar orasiga teskari proporsional. Bitta tirqish uchun markaziy yo'l kengligi ko'rsatilgan. To'lqinlar rasmda kattalashtirilgan, panjaraga kichik burchaklar formulasi qo'llangan."),
            'formula' => 'Δx = λL / d',
            'tasks' => [
                __("Qizil va binafsha nurda yo'llar orasi nega har xil?"),
                __('Kompakt disk nega kamalak rangda tovlanadi?'),
                __("Tirqishlarni yaqinlashtirsangiz nima bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function photoeffect(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Katod metali'), ['cs' => __('Seziy'), 'na' => __('Natriy'), 'zn' => __('Rux'), 'cu' => __('Mis'), 'pt' => __('Platina')], 'cs'),
                self::range('wavelength', __("To'lqin uzunligi"), 180, 700, 10, 450, 'nm'),
                self::range('intensity', __("Yorug'lik intensivligi"), 10, 100, 10, 60, '%'),
                self::range('voltage', __('Kuchlanish'), -4, 4, 0.1, 0, 'V'),
            ],
            'readouts' => [
                'photon' => __('Foton energiyasi'),
                'work' => __('Chiqish ishi'),
                'kinetic' => __('Elektronning eng katta energiyasi'),
                'speed' => __('Elektron tezligi'),
                'border' => __('Qizil chegara'),
            ],
            'labels' => [
                'ev' => __('eV'),
                'none' => __('elektron chiqmaydi'),
                'below' => __('Foton energiyasi yetmaydi'),
                'photonEnergy' => __('hf, eV'),
            ],
            'theory' => __("Har bir elektronni bitta foton urib chiqaradi. Foton energiyasi chiqish ishidan kichik bo'lsa, yorug'lik qancha kuchli bo'lmasin, elektron chiqmaydi. Intensivlik elektronlar sonini, chastota esa ularning energiyasini belgilaydi. Manfiy kuchlanish elektronlarni to'xtatadi. Chiqish ishi manbalarda biroz farq qiladi."),
            'formula' => 'hf = A + mv²/2',
            'tasks' => [
                __("Rux uchun ko'rinadigan yorug'lik yetarlimi?"),
                __('Intensivlikni oshirsangiz, elektronlar tezlashadimi?'),
                __("Elektronlarni to'xtatadigan kuchlanishni toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function bohrAtom(): array
    {
        return [
            'controls' => [
                self::range('from', __('Qaysi sathdan'), 1, 6, 1, 3),
                self::range('to', __('Qaysi sathga'), 1, 6, 1, 2),
                self::button('jump', __("O'tishni takrorlash")),
            ],
            'readouts' => [
                'energies' => __('Energiya'),
                'action' => __('Atom nima qiladi'),
                'photon' => __('Foton energiyasi'),
                'wavelength' => __("To'lqin uzunligi"),
                'series' => __('Seriya'),
            ],
            'labels' => [
                'ev' => __('eV'),
                'emits' => __('foton chiqaradi'),
                'absorbs' => __('foton yutadi'),
                'stays' => __("o'zgarmaydi"),
                'uv' => __('ultrabinafsha'),
                'ir' => __('infraqizil'),
                'seen' => __("ko'rinadi"),
                'series' => [__('Layman'), __('Balmer'), __('Pashen'), __('Breket'), __('Pfund')],
                'balmer' => __('Balmer seriyasi, 380–700 nm'),
            ],
            'theory' => __("Elektron faqat ma'lum energiyali orbitalarda bo'la oladi. Yuqori sathdan pastga tushganda farqqa teng energiyali foton chiqadi, yuqoriga chiqish uchun aynan shunday foton yutiladi. Shuning uchun har bir elementning spektri o'ziga xos. Orbitalar radiusi rasmda shartli."),
            'formula' => __('Eₙ = −13.6 / n² eV'),
            'tasks' => [
                __("Vodorodning qizil chizig'ini (656 nm) qaysi o'tish beradi?"),
                __("Birinchi sathga o'tishlar nega ko'rinmaydi?"),
                __('Quyosh spektridagi qora chiziqlar nimani bildiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function electricMotor(): array
    {
        return [
            'controls' => [
                self::range('current', __('Tok kuchi'), -5, 5, 0.5, 2, 'A'),
                self::range('field', __('Magnit induksiyasi'), 0, 0.5, 0.05, 0.2, 'T'),
                self::toggle('commutator', __('Kollektor bor'), true),
            ],
            'readouts' => ['force' => __("Bir tomonga ta'sir qiluvchi kuch"), 'torque' => __('Aylantiruvchi moment'), 'speed' => __('Aylanish tezligi (shartli)')],
            'labels' => [
                'title' => __('Motor'),
                'notes' => [
                    'on' => __("Ramka tomonlariga qarama-qarshi kuchlar ta'sir qiladi. Har yarim aylanishda kollektor tok yo'nalishini almashtiradi va aylanish to'xtamaydi."),
                    'none' => __("Kollektorsiz ramka muvozanat holatida tebranib to'xtaydi: kuchlar endi uni aylantirmaydi."),
                    'off' => __("Tok yo'q — Amper kuchi ham yo'q."),
                ],
            ],
            'theory' => __("Magnit maydonidagi tokli o'tkazgichga Amper kuchi ta'sir qiladi; yo'nalishi chap qo'l qoidasi bilan topiladi. Motor elektr energiyasini mexanik energiyaga aylantiradi. Tok yoki maydon yo'nalishi o'zgarsa, aylanish teskari bo'ladi."),
            'formula' => 'F = B · I · l · N',
            'tasks' => [
                __("Tokni manfiy qiling: aylanish yo'nalishi nega o'zgardi?"),
                __("Kollektorni o'chiring va nima bo'lishini tushuntiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function rocketMotion(): array
    {
        return [
            'controls' => [
                self::range('fuel', __("Yoqilg'i massasi"), 10, 90, 5, 50, __('t')),
                self::range('exhaust', __('Gaz chiqish tezligi'), 1500, 4500, 100, 3000, 'm/s'),
                self::button('launch', __('Uchirish')),
            ],
            'readouts' => ['speed' => __('Tezlik'), 'height' => __('Balandlik'), 'mass' => __('Raketa massasi'), 'ideal' => __("Eng katta tezlik (og'irliksiz)")],
            'labels' => [
                'title' => __("Quruq massasi 10 t bo'lgan raketa"),
                'notes' => [
                    'ready' => __("“Uchirish” tugmasini bosing. Yoqilg'i 60 soniyada yonadi, vaqt 6 marta tezlashtirilgan."),
                    'flight' => __("Gaz pastga otiladi, raketa yuqoriga itariladi. Yoqilg'i kamaygan sari tezlanish ortadi."),
                    'empty' => __("Yoqilg'i tugadi: endi raketa inersiya bilan uchmoqda."),
                    'fell' => __('Raketa Yerga qaytib tushdi: orbitaga chiqish uchun 7,9 km/s kerak.'),
                ],
            ],
            'theory' => __("Impuls saqlanish qonuniga ko'ra, gaz bir tomonga otilsa, raketa teskari tomonga harakat qiladi. Raketaga havo kerak emas, u kosmosda ham tezlashadi. Katta tezlikka erishish uchun ko'p bosqichli raketalar ishlatiladi: bo'shagan bosqich tashlab yuboriladi. Modelda havo qarshiligi hisobga olinmagan."),
            'formula' => 'v = u · ln(m₀ / m)',
            'tasks' => [
                __("Yoqilg'ini ikki marta oshiring: tezlik ham ikki marta oshadimi?"),
                __('Qaysi sozlamada 7,9 km/s ga yaqinlashish mumkin?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function kineticTheory(): array
    {
        return [
            'controls' => [
                self::choice('gas', __('Gaz'), ['he' => __('Geliy'), 'n2' => __('Azot'), 'co2' => 'CO₂'], 'n2'),
                self::range('temperature', __('Harorat'), 100, 1000, 10, 300, 'K'),
                self::range('volume', __('Hajm (1 mol)'), 15, 50, 1, 40, 'l'),
                self::toggle('dust', __('Broun zarrachasi'), false),
            ],
            'readouts' => ['speed' => __("O'rtacha kvadratik tezlik"), 'energy' => __("Molekulaning o'rtacha energiyasi"), 'pressure' => __('Bosim')],
            'labels' => [
                'title' => __('Gaz molekulalari'),
                'notes' => [
                    'gas' => __("Ko'k molekulalar sekin, qizillari tez. Bosim — molekulalarning devorga urilishi natijasi."),
                    'dust' => __('Sariq zarrachani molekulalar har tomondan tartibsiz turtadi: uning izi siniq chiziqlardan iborat.'),
                ],
            ],
            'theory' => __("Modda to'xtovsiz tartibsiz harakatlanuvchi zarrachalardan iborat. Harorat — molekulalar o'rtacha kinetik energiyasining o'lchovi. Bir xil haroratda yengil molekulalar tezroq harakatlanadi. Broun harakati molekulalar mavjudligining birinchi isbotlaridan bo'lgan."),
            'formula' => 'v = √(3RT / M),  p = nRT / V',
            'tasks' => [
                __('300 K da geliy va CO₂ tezligini solishtiring.'),
                __("Hajmni ikki marta kamaytiring: bosim qanday o'zgaradi va nega?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function nuclearReactor(): array
    {
        return [
            'controls' => [
                self::range('depth', __('Sterjenlar tushirilishi'), 0, 100, 1, 50, '%'),
                self::toggle('guard', __('Avariya himoyasi'), true),
                self::button('stop', __("Reaktorni to'xtatish")),
            ],
            'readouts' => ['factor' => __("Neytronlar ko'payish koeffitsiyenti"), 'power' => __('Quvvat'), 'state' => __('Reaktor holati')],
            'labels' => [
                'states' => ['steady' => __('Barqaror'), 'growing' => __('Quvvat ortmoqda'), 'fading' => __('Quvvat kamaymoqda'), 'danger' => __('Xavfli daraja')],
                'notes' => [
                    'steady' => __("k = 1: har bir bo'linishdan o'rtacha bitta neytron keyingi bo'linishni keltirib chiqaradi."),
                    'growing' => __("Sterjenlar ko'tarilgan: kam neytron yutilmoqda, k > 1. Kerakli quvvatda ularni 50% ga qaytaring."),
                    'fading' => __("Sterjenlar neytronlarni yutmoqda, k < 1: reaksiya so'nadi."),
                    'danger' => __("Quvvat me'yordan oshdi. Himoya yoqilgan bo'lsa, sterjenlar o'zi tushadi."),
                ],
            ],
            'theory' => __("Uran-235 yadrosi neytron yutib bo'linadi va 2–3 ta yangi neytron chiqaradi. Bor yoki kadmiyli sterjenlar ortiqcha neytronlarni yutadi. Suv neytronlarni sekinlashtiradi va issiqlikni olib ketadi; bug' turbinani aylantiradi. Model o'quv maqsadida soddalashtirilgan."),
            'formula' => '²³⁵U + n → ¹⁴¹Ba + ⁹²Kr + 3n',
            'tasks' => [
                __('Quvvatni 80% da ushlab turing.'),
                __("Himoyani yoqib, sterjenlarni butunlay ko'taring va kuzating."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function starEvolution(): array
    {
        return [
            'controls' => [
                self::choice('mass', __('Yulduz massasi'), ['small' => __('Quyoshdek'), 'medium' => __('15 Quyosh'), 'large' => __('40 Quyosh')], 'small'),
                self::range('stage', __('Umr bosqichi'), 1, 6, 1, 3),
                self::button('next', __('Keyingi bosqich')),
            ],
            'readouts' => ['stage' => __('Bosqich nomi'), 'time' => __('Davomiyligi'), 'heat' => __('Sirt harorati')],
            'labels' => [
                'stages' => [
                    'small' => [
                        [__('Gaz va chang buluti'), __('Millionlab yil'), '10–50 K', __("Tumanlik o'z tortishish kuchi ta'sirida siqila boshlaydi.")],
                        [__('Protoyulduz'), __('50 mln yil'), '3000–4000 K', __("Markaz qiziydi, atrofida disk aylanadi: undan sayyoralar paydo bo'lishi mumkin.")],
                        [__('Bosh ketma-ketlik'), __('10 mlrd yil'), '5800 K', __("Vodorod geliyga aylanadi. Quyosh umrining taxminan yarmini shu bosqichda o'tkazdi.")],
                        [__('Qizil gigant'), __('1 mlrd yil'), '3000–4000 K', __("Yadroda vodorod tugaydi, tashqi qatlamlar o'nlab-yuzlab marta kengayadi.")],
                        [__('Sayyoraviy tumanlik'), __('20 ming yil'), '100 000 K', __("Tashqi qatlamlar kosmosga tarqaladi, o'rtada qaynoq yadro qoladi.")],
                        [__('Oq mitti'), __('Milliardlab yil'), '10 000 K', __("O'lchami Yerdek, massasi Quyoshga yaqin. Yangi energiya yo'q, u asta soviydi.")],
                    ],
                    'medium' => [
                        [__('Gaz va chang buluti'), __('Yuz minglab yil'), '10–50 K', __('Katta bulut tezroq siqiladi.')],
                        [__('Protoyulduz'), __('100 ming yil'), '10 000 K', __("Massa katta bo'lgani uchun yulduz tez tug'iladi.")],
                        [__("Ko'k yulduz"), __('12 mln yil'), '30 000 K', __("Yoqilg'isi ko'p, lekin uni minglab marta tez sarflaydi.")],
                        [__("Qizil o'tagigant"), __('1 mln yil'), '3500 K', __("Yadroda temirgacha bo'lgan elementlar hosil bo'ladi.")],
                        [
                            __("O'tayangi yulduz"),
                            __('Bir necha hafta'),
                            __('10 000 K dan ortiq'),
                            __("Yadro bir soniyada qulaydi, qobiq portlab sochiladi. Og'ir elementlar kosmosga tarqaladi."),
                        ],
                        [
                            __('Neytron yulduz'),
                            __('Milliardlab yil'),
                            '600 000 K',
                            __("Diametri taxminan 20 km, bir choy qoshig'i milliard tonnaga yaqin. Tez aylansa, pulsar bo'lib ko'rinadi."),
                        ],
                    ],
                    'large' => [
                        [__('Gaz va chang buluti'), __('100 ming yil'), '10–50 K', __('Juda katta bulut siqiladi.')],
                        [__('Protoyulduz'), __('50 ming yil'), '20 000 K', __('Bunday yulduzlar kam uchraydi.')],
                        [__("Ko'k gigant"), __('5 mln yil'), '40 000 K', __('Quyoshdan yuz minglab marta yorqin.')],
                        [__("O'tagigant"), __('Yuz minglab yil'), '4000–20 000 K', __('Kuchli yulduz shamoli massaning bir qismini olib ketadi.')],
                        [__("O'tayangi yulduz"), __('Bir necha hafta'), __('10 000 K dan ortiq'), __('Yulduz butun galaktikadek yorqin chaqnashi mumkin.')],
                        [__("Qora o'ra"), __('Deyarli cheksiz'), '—', __("Tortishish shunchalik kuchliki, undan yorug'lik ham chiqa olmaydi. Atrofida qaynoq gaz diski aylanadi.")],
                    ],
                ],
            ],
            'theory' => __("Yulduz ichida ikki kuch kurashadi: tortishish siqadi, yadro sintezi energiyasi kengaytiradi. Yoqilg'i tugaganda tortishish g'olib keladi. Yakuniy taqdir massaga bog'liq: massa qancha katta bo'lsa, umr shuncha qisqa. O'lchamlar shartli ko'rsatilgan."),
            'formula' => '4 ¹H → ⁴He + 26,7 MeV',
            'tasks' => [
                __('Uch xil yulduzning 3-bosqich davomiyligini solishtiring.'),
                __("Tanamizdagi temir va kislorod qayerdan paydo bo'lgan?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function keplerLaws(): array
    {
        return [
            'controls' => [
                self::range('eccentricity', __('Ekssentrisitet'), 0, 0.8, 0.05, 0.5),
                self::range('axis', __("Katta yarim o'q"), 0.5, 3, 0.1, 1.5, __('a.b.')),
                self::toggle('areas', __("Teng yuzalarni ko'rsatish"), true),
            ],
            'readouts' => ['period' => __('Aylanish davri, yil'), 'ratio' => 'a³ / T²', 'distance' => __('Quyoshgacha masofa, a.b.'), 'speed' => __('Orbital tezlik')],
            'labels' => [
                'near' => __('Perigeliy'),
                'far' => __('Afeliy'),
                'title' => __('Teng vaqtlarda — teng yuzalar'),
                'note' => __("Har bir bo'yalgan sektorni sayyora bir xil vaqtda bosib o'tadi. Quyoshga yaqinda u tezroq, uzoqda sekinroq harakatlanadi."),
            ],
            'theory' => __("1) Sayyoralar ellips bo'ylab aylanadi, Quyosh fokuslardan birida turadi. 2) Quyosh va sayyorani tutashtiruvchi kesma teng vaqtlarda teng yuzalar chizadi. 3) Davr kvadratlari nisbati katta yarim o'qlar kublari nisbatiga teng. Nyuton bu qonunlarni tortishish qonunidan keltirib chiqargan."),
            'formula' => 'T² / a³ = const',
            'tasks' => [
                __("Ekssentrisitetni 0 qiling: tezlik o'zgaradimi?"),
                __("Marsning yarim o'qi 1,52 a.b. Uning yili necha Yer yiliga teng?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function specialRelativity(): array
    {
        return [
            'controls' => [
                self::range('speed', __("Kema tezligi (yorug'lik tezligidan)"), 0, 99, 1, 60, '%'),
                self::button('reset', __('Soatlarni nollash')),
            ],
            'readouts' => [
                'gamma' => __('Lorens koeffitsiyenti γ'),
                'home' => __('Yerdagi soat'),
                'away' => __('Kemadagi soat'),
                'time' => __("Yerda 10 yil o'tsa, kemada"),
                'length' => __("100 m li kema Yerdan ko'rinishi"),
            ],
            'labels' => [
                'home' => __('Yer'),
                'ship' => __('Kema'),
                'years' => __('yil'),
                'title' => __("Yorug'lik soati"),
                'notes' => [
                    'slow' => __('Kichik tezlikda farq sezilmaydi: kundalik hayotda biz shuning uchun payqamaymiz.'),
                    'middle' => __("Kemadagi nur zigzag yo'l bosadi. Yorug'lik tezligi hammaga bir xil, demak u ko'zguga kechroq yetadi."),
                    'fast' => __("Yorug'lik tezligiga yaqinlashganda vaqt deyarli to'xtaydi."),
                ],
            ],
            'theory' => __("Eynshteyn postulatlari: fizika qonunlari barcha inersial sistemalarda bir xil va yorug'likning vakuumdagi tezligi doimiy. Bundan vaqt sekinlashishi va uzunlik qisqarishi kelib chiqadi. GPS yo'ldoshlari soatlariga shu sababli tuzatish kiritiladi."),
            'formula' => 'γ = 1 / √(1 − v²/c²)',
            'tasks' => [
                __('Qaysi tezlikda vaqt ikki marta sekinlashadi?'),
                __('Egizaklar paradoksini shu model yordamida tushuntiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function lightPolarization(): array
    {
        return [
            'controls' => [
                self::range('first', __('Polyarizator burchagi'), 0, 180, 5, 0, '°'),
                self::range('second', __('Analizator burchagi'), 0, 180, 5, 40, '°'),
            ],
            'readouts' => ['angle' => __("O'qlar orasidagi burchak"), 'after' => __("Polyarizatordan o'tgan"), 'result' => __('Ekranga yetgan')],
            'labels' => [
                'first' => __('Polyarizator'),
                'second' => __('Analizator'),
                'title' => __('Malyus qonuni'),
                'notes' => [
                    'open' => __("O'qlar parallel: qutblangan yorug'lik to'liq o'tadi."),
                    'part' => __("Analizator to'lqinning faqat o'z o'qi bo'ylab proyeksiyasini o'tkazadi."),
                    'closed' => __("O'qlar perpendikulyar: yorug'lik o'tmaydi."),
                ],
            ],
            'theory' => __("Tabiiy yorug'likda tebranishlar hamma yo'nalishda bo'ladi. Polyarizator bitta yo'nalishni qoldiradi. Faqat ko'ndalang to'lqin qutblanishi mumkin — demak, yorug'lik ko'ndalang to'lqin. Suyuq kristalli ekran va quyosh ko'zoynaklari shunga asoslangan."),
            'formula' => 'I = I₀ · cos²α',
            'tasks' => [
                __('Ekran butunlay qorayadigan burchakni toping.'),
                __("60° da yorug'likning qancha qismi yetib boradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function physicsHistory(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1030', __('Beruniy va Ibn Sino'), __("Beruniy moddalar zichligini aniq o'lchadi, Ibn Sino harakat haqida yozdi.")],
                    ['1609', __('Galiley teleskopi'), __("Oy tog'lari va Yupiter yo'ldoshlari ko'rindi.")],
                    ['1687', __('Nyuton “Asoslar”i'), __('Uch qonun va butun olam tortishishi.')],
                    ['1831', __('Faradey'), __('Elektromagnit induksiya: generator asosi.')],
                    ['1905', __('Eynshteyn'), __('Fotoeffekt va maxsus nisbiylik nazariyasi.')],
                    ['1928', __('Televideniye Toshkentda'), __('Boris Grabovskiy elektron televizorni sinadi.')],
                    ['1961', __('Kosmosda odam'), __('Yuriy Gagarin, 12-aprel, 108 daqiqa.')],
                    ['1969', __('Oyda'), __('Nil Armstrong, “Apollon-11”, 20-iyul.')],
                    ['2021', __('“Jeyms Uebb” teleskopi'), __("Infraqizil nurda eng uzoq galaktikalarni ko'radi.")],
                ],
            ],
            'theory' => __("Fizika kuzatishdan tajribaga, tajribadan matematik qonunga qarab rivojlandi. Yangi nazariya eskisini bekor qilmaydi, uning chegarasini ko'rsatadi."),
            'formula' => null,
            'tasks' => [
                __("Nyuton qonunlari qachon yetarli bo'lmaydi?"),
                __("Bitta ixtironi tanlab, hayotdagi o'rnini ayting."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function bernoulli(): array
    {
        return [
            'controls' => [
                self::range('speed', __('Keng qismdagi tezlik, m/s'), 0.5, 2, 0.1, 1.2),
                self::range('narrow', __('Tor qism radiusi, keng qismdan %'), 50, 100, 5, 65, '%'),
            ],
            'readouts' => ['v2' => __('Tor qismdagi tezlik'), 'drop' => __('Bosim farqi'), 'flow' => __('Kesim yuzi necha marta kichik')],
            'labels' => [
                'title' => 'S₁v₁ = S₂v₂',
                'notes' => ['main' => __("Bir xil vaqtda har kesimdan bir xil hajm o'tadi, shuning uchun tor joyda tezlik oshadi, bosim tushadi.")],
                'parts' => [],
            ],
            'theory' => __("Samolyot qanoti ustida havo tezroq oqib, bosim kamayadi — ko'tarish kuchining bir qismi shundan. Purkagich, karbyurator va suv o'lchagich ham shu qonunga asoslangan."),
            'formula' => 'p + ρv²/2 + ρgh = const',
            'tasks' => [
                __('Radius 2 marta kichraysa, tezlik necha marta oshadi?'),
                __("Ikki varaq qog'oz orasiga puflang: nega yaqinlashadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function coulombLaw(): array
    {
        return [
            'controls' => [
                self::range('q1', 'q₁, µC', -5, 5, 1, 3),
                self::range('q2', 'q₂, µC', -5, 5, 1, -3),
                self::range('r', __('Masofa r, m'), 0.5, 3, 0.1, 1.5),
            ],
            'readouts' => ['force' => __("Ta'sir kuchi"), 'kind' => __("Yo'nalishi")],
            'labels' => [
                'title' => __('Kuchlar teng va qarama-qarshi'),
                'notes' => ['main' => __('Masofa 2 marta oshsa, kuch 4 marta kamayadi. Bir xil ishorali zaryadlar itariladi, har xili tortiladi.')],
                'parts' => [],
                'pull' => __('tortishish'),
                'push' => __('itarishish'),
                'none' => __("kuch yo'q"),
            ],
            'theory' => __("Kulon 1785-yilda buralma tarozida o'lchagan. Formula gravitatsiya qonuniga o'xshaydi, lekin elektr kuchi ancha kuchli va itarishi ham mumkin. k = 9·10⁹ N·m²/C²."),
            'formula' => 'F = k·|q₁·q₂| / r²',
            'tasks' => [
                __('r = 1 va r = 2 da kuchlarni solishtiring.'),
                __("q₁ katta bo'lsa, qaysi zaryadga kattaroq kuch ta'sir qiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function resonance(): array
    {
        return [
            'controls' => [
                self::range('drive', __('Yetaklovchi mayatnik uzunligi, m'), 0.5, 2.5, 0.1, 1.5),
                self::range('loss', __('Ishqalanish'), 1, 10, 1, 2),
            ],
            'readouts' => ['freq' => __('Majburlovchi chastota'), 'match' => __('Eng katta amplituda')],
            'labels' => [
                'title' => __('Barton mayatniklari'),
                'notes' => ['main' => __('Hamma mayatnik bitta ipga osilgan. Uzunligi yetaklovchiniki bilan teng mayatnik eng kuchli tebranadi — bu rezonans.')],
                'parts' => [],
                'len' => __('uzunligi'),
            ],
            'theory' => __("Rezonansda tashqi kuch chastotasi xususiy chastotaga teng bo'ladi va energiya eng yaxshi uzatiladi. Foydasi: radio, musiqa asboblari. Zarari: ko'prik va stanoklar tebranib sinishi mumkin."),
            'formula' => 'ν = √(g/l) / 2π',
            'tasks' => [
                __('Yetaklovchini 1 m qiling: qaysi mayatnik javob beradi?'),
                __("Ishqalanish oshsa, rezonans qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function balanceTypes(): array
    {
        return [
            'controls' => [
                self::range('tilt', __("Og'ish burchagi"), 0, 40, 1, 8, '°'),
                self::range('height', __("Og'irlik markazi balandligi"), 0.6, 3.4, 0.1, 2),
                self::range('base', __('Asos eni'), 0.8, 3, 0.1, 1.8),
            ],
            'readouts' => ['limit' => __('Chegaraviy burchak'), 'state' => __('Muvozanat holati')],
            'labels' => [
                'title' => __('Qizil chiziq asosdan chiqmasin!'),
                'notes' => ['main' => __("Og'irlik markazidan tushirilgan vertikal asos ichida bo'lsa, jism o'ziga qaytadi, tashqariga chiqsa — ag'dariladi.")],
                'parts' => [],
                'ok' => __('barqaror: qaytadi'),
                'edge' => __('chegarada'),
                'fall' => __("ag'dariladi"),
            ],
            'theory' => __("Uch xil muvozanat: turg'un (kosadagi sharcha), noturg'un (tepalikdagi) va farqsiz (tekislikdagi). Og'irlik markazi past va asosi keng jism barqaror: poyga mashinasi, neft minorasi."),
            'formula' => 'tg α = b / 2h',
            'tasks' => [
                __("Bir xil og'ishda qaysi o'zgarish minorani saqlab qoladi?"),
                __("Yuk mashinasiga og'ir yuk qayerga qo'yiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function diffractionGrating(): array
    {
        return [
            'controls' => [
                self::range('wave', __("To'lqin uzunligi, nm"), 400, 700, 10, 630),
                self::range('lines', __('1 mm da chiziqlar'), 100, 600, 50, 300),
                self::toggle('white', __("Oq yorug'lik"), false),
            ],
            'readouts' => ['period' => __('Panjara davri d'), 'first' => __('1-maksimum burchagi'), 'orders' => __('Eng katta tartib')],
            'labels' => ['title' => 'd·sin φ = kλ', 'notes' => ['main' => __("Chiziqlar zichroq bo'lsa, maksimumlar kengroq tarqaladi. Qizil nur binafshadan ko'proq og'adi.")], 'parts' => []],
            'theory' => __("Qo'shni tirqishlardan kelgan to'lqinlar yo'l farqi butun son to'lqin uzunligiga teng bo'lsa, ular bir-birini kuchaytiradi. Spektrometrlar yulduz va moddalar tarkibini shunday aniqlaydi. CD yuzasidagi kamalak ham shu hodisa."),
            'formula' => 'd·sin φ = k·λ',
            'tasks' => [
                __('Qizil va binafsha nur uchun φ₁ ni solishtiring.'),
                __("Oq yorug'likda markaziy maksimum nega oq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function dispersion(): array
    {
        return [
            'controls' => [
                self::range('angle', __('Tushish burchagi'), 40, 70, 1, 52, '°'),
                self::choice('glass', __('Shisha'), ['crown' => __('Kron'), 'flint' => __('Flint')], 'flint'),
            ],
            'readouts' => ['red' => __('Qizil nur n'), 'violet' => __('Binafsha nur n'), 'spread' => __('Spektr kengligi')],
            'labels' => ['title' => __("Binafsha ko'proq sinadi"), 'notes' => ['main' => __("Sindirish ko'rsatkichi rangga bog'liq: qisqa to'lqin shishada sekinroq yuradi.")], 'parts' => []],
            'theory' => __("Nyuton 1666-yilda oq nur murakkab ekanini ko'rsatdi: ikkinchi prizma ranglarni yana oqqa yig'adi. Kamalak — Quyosh nurining yomg'ir tomchilarida sinishi, dispersiyasi va qaytishi."),
            'formula' => 'n = c / v,  n(λ)',
            'tasks' => [
                __('Flint va kron spektr kengligini solishtiring.'),
                __("Kamalakni ko'rish uchun Quyosh qayerda bo'lishi kerak?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function planetsCloseup(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Sayyora'), [
                    'mercury' => __('Merkuriy'),
                    'venus' => __('Venera'),
                    'earth' => __('Yer'),
                    'mars' => __('Mars'),
                    'jupiter' => __('Yupiter'),
                    'saturn' => __('Saturn'),
                    'uranus' => __('Uran'),
                    'neptune' => __('Neptun'),
                ], 'mercury'),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => ['radius' => __("O'rtacha radiusi"), 'day' => __('Quyosh kuni'), 'moons' => __("Yo'ldoshlari"), 'temp' => __("O'rtacha harorati")],
            'labels' => [
                'notes' => [
                    'mercury' => __("Atmosferasi yo'q, kunduz va tun harorati 600 °C ga farq qiladi."),
                    'venus' => __('CO₂ dan iborat zich atmosfera: eng issiq sayyora. Teskari aylanadi.'),
                    'earth' => __('Suyuq suv va hayot bor.'),
                    'mars' => __("Temir oksidi qizil rang beradi. Olimp tog'i — 21 km dan baland."),
                    'jupiter' => __("Eng katta sayyora: Katta Qizil Dog' — asrlik bo'ron."),
                    'saturn' => __('Halqalari muz va toshdan. Zichligi suvdan kichik.'),
                    'uranus' => __("O'qi 98° og'gan — “yonboshlab” aylanadi."),
                    'neptune' => __('Eng kuchli shamollar: 2000 km/h dan ortiq.'),
                ],
                'parts' => [],
                'facts' => [
                    'mercury' => ['radius' => '2440 km', 'day' => __('176 Yer kuni'), 'moons' => '0', 'temp' => '−180…+430 °C'],
                    'venus' => ['radius' => '6052 km', 'day' => __('117 Yer kuni'), 'moons' => '0', 'temp' => '+465 °C'],
                    'earth' => ['radius' => '6371 km', 'day' => __('24 soat'), 'moons' => '1', 'temp' => '+15 °C'],
                    'mars' => ['radius' => '3390 km', 'day' => __('24,7 soat'), 'moons' => '2', 'temp' => '−63 °C'],
                    'jupiter' => ['radius' => '69 911 km', 'day' => __('9,9 soat'), 'moons' => '90+', 'temp' => '−110 °C'],
                    'saturn' => ['radius' => '58 232 km', 'day' => __('10,7 soat'), 'moons' => '140+', 'temp' => '−140 °C'],
                    'uranus' => ['radius' => '25 362 km', 'day' => __('17,2 soat'), 'moons' => '27+', 'temp' => '−195 °C'],
                    'neptune' => ['radius' => '24 622 km', 'day' => __('16,1 soat'), 'moons' => '14+', 'temp' => '−200 °C'],
                ],
            ],
            'theory' => __("Yer guruhi sayyoralari kichik, zich, toshli. Gigantlar katta, gaz va muzdan iborat, tez aylanadi, yo'ldoshi va halqalari ko'p. Yo'ldoshlar soni yangi kashfiyotlar bilan o'zgarib turadi."),
            'formula' => null,
            'tasks' => [
                __('Venera nega Merkuriydan issiqroq?'),
                __('Yupiter qutblardan nega siqilgan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sunStructure(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modelni tanlang'), ['main' => __('Quyosh kesimi')], 'main'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => ['main' => __("Yadroda har soniyada 600 mln tonna vodorod geliyga aylanadi. Undagi energiya sirtga o'n minglab yillarda yetib chiqadi.")],
                'parts' => [
                    'yadro' => [__('Yadro'), __('15 mln °C: termoyadro reaksiyasi.')],
                    'nur' => [__('Nurlanish zonasi'), __("Energiya foton shaklida sekin o'tadi.")],
                    'konv' => [__('Konveksiya zonasi'), __("Issiq plazma ko'tarilib, sovug'i tushadi.")],
                    'foto' => [__('Fotosfera'), __("Ko'rinadigan sirt, 5500 °C. Dog'lar 4000 °C atrofida, shuning uchun qora ko'rinadi.")],
                    'xromo' => [__('Protuberanes'), __('Magnit maydon ushlab turgan plazma yoyi.')],
                    'toj' => [__('Toj'), __("1–2 mln °C, to'liq tutilishda ko'rinadi.")],
                ],
            ],
            'theory' => __("Quyosh aktivligi 11 yilda bir takrorlanadi. Chaqnashlar magnit bo'ronlari va qutb yog'dusini keltirib chiqaradi, aloqa va navigatsiyaga xalaqit beradi. Quyoshga himoyasiz qaramang!"),
            'formula' => '4¹H → ⁴He + E,  E = Δm·c²',
            'tasks' => [
                __("Dog' nega qora ko'rinadi?"),
                __('Quyosh yana qancha yil porlaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function galaxyTypes(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Galaktika turi'), ['barred' => __("Somon Yo'li: to'siqli spiral"), 'spiral' => __('Andromeda: spiral'), 'elliptic' => __('Elliptik'), 'irregular' => __("Noto'g'ri")], 'barred'),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'barred' => __("Diametri 100 ming yorug'lik yili atrofida, 100–400 mlrd yulduz. Quyosh markazdan 26 ming yorug'lik yili uzoqda."),
                    'spiral' => __("2,5 mln yorug'lik yili uzoqda, ko'z bilan ko'rsa bo'ladi."),
                    'elliptic' => __("Keksa qizil yulduzlar, gaz kam, yangi yulduz deyarli tug'ilmaydi."),
                    'irregular' => __("Magellan bulutlari kabi: ko'p gaz va yosh ko'k yulduzlar."),
                ],
                'parts' => [],
            ],
            'theory' => __("Spiral yenglarda gaz va chang ko'p — yulduzlar shu yerda tug'iladi. Galaktikalar to'da va o'ta to'dalarga birlashadi. Xabbl qonuniga ko'ra, uzoq galaktika tezroq uzoqlashadi: koinot kengaymoqda."),
            'formula' => 'v = H·r',
            'tasks' => [
                __("Somon Yo'lini nega yon tomondan yo'l kabi ko'ramiz?"),
                __("Ko'k va qizil yulduzlarning qaysi biri yoshroq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function cometsMeteors(): array
    {
        return [
            'controls' => [
                self::range('shape', __("Orbita cho'ziqligi (ekssentrisitet)"), 0.3, 0.9, 0.05, 0.75),
                self::range('pace', __('Tezlik'), 0.2, 3, 0.1, 1),
            ],
            'readouts' => ['away' => __('Quyoshgacha masofa'), 'speed' => __('Tezligi'), 'tail' => __('Dum uzunligi')],
            'labels' => [
                'title' => __("Quyoshga yaqinlashganda dum o'sadi"),
                'notes' => ['main' => __("Muz bug'lanib, gaz va chang ajraladi. Quyosh shamoli va nur bosimi ularni teskari tomonga suradi.")],
                'parts' => [],
                'units' => __('shartli birlik'),
            ],
            'theory' => __('Galley kometasi 76 yilda bir qaytadi (oxirgi marta 1986, keyingisi 2061). Asteroidlar asosan Mars va Yupiter orasida. Atmosferada yonsa — meteor, yerga yetsa — meteorit.'),
            'formula' => 'r = p / (1 + e·cos φ)',
            'tasks' => [
                __('Kometa qayerda eng tez harakatlanadi? Kepler qonuni bilan tushuntiring.'),
                __("Meteor yomg'irlari nega har yili bir vaqtda bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function telescopes(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Teleskop turi'), ['refractor' => __('Refraktor (Kepler)'), 'reflector' => __('Reflektor (Nyuton)'), 'radio' => __('Radioteleskop')], 'refractor'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'notes' => [
                    'refractor' => __("Obyektiv — yig'uvchi linza. Kattalashtirish G = F/f."),
                    'reflector' => __("Botiq ko'zgu nurni yig'adi, yassi ko'zgu yon tomonga chiqaradi. Rangli xatolik yo'q."),
                    'radio' => __("Parabola antenna radioto'lqinni fokusdagi qabul qilgichga yig'adi: kunduzi ham, bulutda ham ishlaydi."),
                ],
                'parts' => [
                    'obyektiv' => [__('Obyektiv'), __("Diametri katta bo'lsa, xiraroq yulduzlar ko'rinadi.")],
                    'okulyar' => [__('Okulyar'), __('Fokusdagi tasvirni kattalashtiradi.')],
                    'kozgu' => [__("Bosh ko'zgu"), __('Parabola shaklida.')],
                    'yassi' => [__("Yassi ko'zgu"), __('Nurni 45° da buradi.')],
                    'qabul' => [__('Qabul qilgich'), __('Fokusda joylashadi.')],
                ],
            ],
            'theory' => __("Teleskopning asosiy vazifasi kattalashtirish emas, yorug'lik yig'ish va mayda detallarni ajratish. “Jeyms Uebb” teleskopi infraqizil nurda kosmosdan kuzatadi. O'zbekistonda Maydanak rasadxonasi ishlaydi."),
            'formula' => 'G = F / f,  ψ = 1,22·λ / D',
            'tasks' => [
                __("F = 1000 mm, f = 25 mm bo'lsa, G nechaga teng?"),
                __("Nega katta teleskoplar reflektor bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function celestialSphere(): array
    {
        return [
            'controls' => [
                self::range('lat', __('Geografik kenglik'), 0, 90, 1, 41, '°'),
                self::range('decl', __("Yulduz og'ishi δ"), -60, 85, 1, 30, '°'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
            ],
            'readouts' => ['pole' => __('Qutb yulduzi balandligi'), 'top' => __('Yuqori kulminatsiya'), 'kind' => __('Yulduz')],
            'labels' => [
                'title' => __('Qutb balandligi = joy kengligi'),
                'notes' => ['main' => __("Qutb yulduzi balandligini o'lchab, kenglikni topish mumkin: Beruniy va Ulug'bek ham shunday usullardan foydalangan.")],
                'parts' => [
                    'qutb' => [__('Olam qutbi'), __('Hamma yulduz shu nuqta atrofida aylanadi.')],
                    'zenit' => [__('Zenit'), __('Bosh ustidagi nuqta.')],
                    'ekv' => [__('Osmon ekvatori'), __("Olam o'qiga perpendikulyar katta aylana.")],
                    'ufq' => [__('Ufq tekisligi'), __('Kuzatuvchi turgan joy.')],
                ],
                'kinds' => [__('chiqadi va botadi'), __('botmaydi'), __('chiqmaydi')],
            ],
            'theory' => __("Osmon sferasi — yulduzlar go'yo joylashgan xayoliy shar. Yer g'arbdan sharqqa aylangani uchun yulduzlar sharqdan g'arbga harakat qilayotgandek ko'rinadi."),
            'formula' => 'h = 90° − φ + δ',
            'tasks' => [
                __('Toshkentda (φ = 41°) qaysi yulduzlar botmaydi?'),
                __("Ekvatorda va qutbda yulduz yo'lini solishtiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function cosmicVelocities(): array
    {
        return [
            'controls' => [
                self::range('v', __("Boshlang'ich tezlik, km/s"), 5, 13, 0.1, 7.9),
                self::button('launch', __('Uchirish')),
            ],
            'readouts' => ['kind' => __('Orbita shakli'), 'far' => __('Eng uzoq nuqta'), 'period' => __('Aylanish davri')],
            'labels' => [
                'title' => __("Nyuton to'pi"),
                'notes' => ['main' => __("Juda baland tog'dan gorizontal otilgan jism: atmosferasiz xayoliy tajriba.")],
                'parts' => [],
                'fall' => __('Yerga tushadi'),
                'circle' => __('aylana'),
                'ellipse' => __('ellips'),
                'open' => __('qaytmaydi (parabola, giperbola)'),
                'min' => __('min'),
                'hour' => __('soat'),
            ],
            'theory' => __("Birinchi kosmik tezlik 7,9 km/s — aylana orbita, ikkinchi 11,2 km/s — Yerdan butunlay ketish, uchinchi 16,7 km/s — Quyosh sistemasidan chiqish. Yo'ldoshdagi vaznsizlik — doimiy erkin tushish."),
            'formula' => 'v₁ = √(gR),  v₂ = v₁·√2',
            'tasks' => [
                __("8 dan 11 km/s gacha oshiring: orbita qanday cho'ziladi?"),
                __("Geostatsionar yo'ldosh nega osmonda qimirlamaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function starDiagram(): array
    {
        return [
            'controls' => [
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => [],
            'labels' => [
                'title' => __("Chapda issiq, o'ngda sovuq"),
                'notes' => ['main' => __("Diagonal bo'ylab bosh ketma-ketlik: yulduz umrining 90 % ini shu yerda o'tkazadi.")],
                'parts' => [
                    'quyosh' => [__('Quyosh (G2)'), __('5800 K, yorqinligi 1. Bosh ketma-ketlikda.')],
                    'sirius' => [__('Sirius A (A1)'), __('9900 K, 25 marta yorqin. Tungi osmonning eng ravshan yulduzi.')],
                    'rigel' => [__('Rigel (B8)'), __("12 000 K, yuz minglab marta yorqin ko'k o'ta gigant.")],
                    'betel' => [__('Betelgeyze (M)'), __("3500 K, qizil o'ta gigant: Quyosh o'rnida bo'lsa, Yupiter orbitasiga yaqinlashardi.")],
                    'aldeb' => [__('Aldebaran (K5)'), __('3900 K, qizil gigant.')],
                    'proksima' => [__('Proksima (M5)'), __("3000 K, qizil mitti, eng yaqin yulduz: 4,2 yorug'lik yili.")],
                    'mitti' => [__('Sirius B: oq mitti'), __('25 000 K, lekin Yerdek kichik.')],
                ],
                'hot' => '30 000 K',
                'cold' => '3000 K',
                'axis' => __('Yorqinlik ↑'),
            ],
            'theory' => __("Spektral sinflar: O, B, A, F, G, K, M — ko'kdan qizilgacha. Yorqinlik radius kvadrati va harorat to'rtinchi darajasiga proporsional, shuning uchun sovuq gigant juda yorqin bo'la oladi."),
            'formula' => 'L = 4πR²·σT⁴',
            'tasks' => [
                __("Quyosh 5 mlrd yildan so'ng diagrammada qayerga siljiydi?"),
                __('Oq mitti issiq, lekin nega xira?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function foucaultPendulum(): array
    {
        return [
            'controls' => [
                self::range('lat', __('Geografik kenglik'), 0, 90, 1, 41, '°'),
                self::range('fast', __('Tezlashtirish'), 1, 10, 1, 4),
            ],
            'readouts' => ['hour' => __('Bir soatda buriladi'), 'full' => __("To'liq aylanish vaqti"), 'turned' => __('Hozirgi burilish')],
            'labels' => [
                'title' => __('Mayatnik emas, pol buriladi!'),
                'notes' => ['main' => __('Mayatnik tekisligini saqlaydi, uning ostida Yer aylanadi. Kegllar birin-ketin yiqiladi.')],
                'parts' => [],
                'hours' => __('soat'),
                'never' => __('burilmaydi'),
            ],
            'theory' => __("Leon Fuko 1851-yilda Parij Panteonida 67 m li simda 28 kg shar osdi. Qutbda tekislik 24 soatda to'liq aylanadi, ekvatorda umuman burilmaydi, Toshkentda taxminan 36 soat kerak."),
            'formula' => 'ω = 15°·sin φ (1 h)',
            'tasks' => [
                __('Ekvatorda nega burilmaydi?'),
                __('Yer aylanishining yana ikki dalilini ayting.'),
            ],
        ];
    }
}
