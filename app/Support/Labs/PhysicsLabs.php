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
}
