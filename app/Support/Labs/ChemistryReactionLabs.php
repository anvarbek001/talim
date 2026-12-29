<?php

namespace App\Support\Labs;

/**
 * Kimyoviy reaksiyalarga oid laboratoriyalar: hammasi bitta dvigatelda (engines/reactions.js) chiziladi.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait ChemistryReactionLabs
{
    /**
     * Bitta tajriba. Tenglama va ranglar tarjima qilinmaydi, shuning uchun ular alohida (data) uzatiladi.
     *
     * @param  array<string, mixed>  $look  Tashqi ko'rinish: liquid, solid, air — [boshlang'ich rang, oxirgi rang], gas, sediment, fire, smoke — rang, heat — qizdirish.
     * @param  string|null  $over  Strelka ustidagi sharoit
     * @param  string|null  $show  Ekranga yoziladigan umumiy tenglama (polimerlanishda)
     * @return array{name: string, note: string, data: array<string, mixed>}
     */
    private static function reaction(string $name, string $equation, string $note, array $look, ?string $over = null, ?string $show = null): array
    {
        return ['name' => $name, 'note' => $note, 'data' => array_filter(compact('equation', 'look', 'over', 'show'), fn (mixed $value): bool => $value !== null)];
    }

    /**
     * @param  array<string, array{name: string, note: string, data: array<string, mixed>}>  $experiments
     * @param  list<string>  $tasks
     * @return Lab
     */
    private static function reactionLab(array $experiments, string $theory, array $tasks): array
    {
        return [
            'engine' => 'reactions',
            'controls' => [
                self::choice('experiment', __('Tajriba'), array_map(fn (array $experiment): string => $experiment['name'], $experiments), (string) array_key_first($experiments)),
                self::range('progress', __('Reaksiya borishi'), 0, 100, 1, 0, '%'),
                self::button('again', __("Qaytadan ko'rish")),
            ],
            'readouts' => ['sign' => __('Reaksiya belgisi'), 'over' => __('Sharoiti'), 'atoms' => __('Atomlar soni')],
            'labels' => [
                'signs' => [
                    'color' => __("rang o'zgardi"), 'gas' => __('gaz ajraldi'), 'sediment' => __("cho'kma tushdi"),
                    'fire' => __('alanga va issiqlik'), 'smoke' => __("tutun yoki bug'"), 'solid' => __("qattiq modda o'zgardi"), 'none' => __("ko'zga ko'rinmaydi"),
                ],
                'plain' => __('xona haroratida'),
                'notes' => array_map(fn (array $experiment): string => $experiment['note'], $experiments),
                'stages' => [__("Boshlang'ich moddalar"), __("Eski bog'lar uziladi"), __("Yangi moddalar hosil bo'ldi")],
            ],
            'data' => ['experiments' => array_map(fn (array $experiment): array => $experiment['data'], $experiments)],
            'theory' => $theory,
            'formula' => null,
            'tasks' => $tasks,
        ];
    }

    /**
     * @return Lab
     */
    private static function reactionSigns(): array
    {
        return self::reactionLab([
            'gas' => self::reaction(
                __('Gaz ajralishi'),
                'CaCO3 + 2HCl → CaCl2 + H2O + CO2',
                __("Bo'r kislotada vishillaydi: karbonat angidrid pufakchalari chiqadi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#F4F4F0', '#F4F4F0', 0.2], 'gas' => '#DCE6FF'],
            ),
            'sediment' => self::reaction(
                __("Cho'kma tushishi"),
                'CuSO4 + 2NaOH → Cu(OH)2 + Na2SO4',
                __("Ikki tiniq eritmadan havorang iviq cho'kma hosil bo'ladi."),
                ['liquid' => ['#3F8CFF', '#B9D8F7'], 'sediment' => '#3FA0E8'],
            ),
            'color' => self::reaction(
                __("Rang o'zgarishi"),
                'Fe + CuSO4 → FeSO4 + Cu',
                __("Temir mix qizg'ish mis bilan qoplanadi, eritma havorangdan och yashilga o'tadi."),
                ['liquid' => ['#2F7BFF', '#A9DB98'], 'solid' => ['#8E97AB', '#C8703A', 1.1]],
            ),
            'light' => self::reaction(
                __("Yorug'lik va issiqlik"),
                '2Mg + O2 → 2MgO',
                __("Magniy ko'zni qamashtiradigan oq alanga bilan yonadi."),
                ['solid' => ['#B9C0CF', '#FFFFFF', 0.8], 'fire' => '#F5F8FF', 'smoke' => '#FFFFFF'],
            ),
            'smell' => self::reaction(
                __("Hid paydo bo'lishi"),
                'NH4Cl + NaOH → NaCl + H2O + NH3',
                __("Qizdirilganda o'tkir hidli ammiak chiqadi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#C9D9FF', 'heat' => true],
                't°',
            ),
        ],
            __("Reaksiyada yangi modda hosil bo'ladi, shuning uchun tashqi ko'rinish ham o'zgaradi. Asosiy belgilar: rang o'zgarishi, gaz ajralishi, cho'kma tushishi, issiqlik yoki yorug'lik chiqishi, hid paydo bo'lishi."),
            [__("Har bir tajribada qaysi belgi ko'rindi?"), __("Muz eriganda gaz ham, cho'kma ham yo'q. Bu reaksiyami?")]
        );
    }

    /**
     * @return Lab
     */
    private static function reactionTypes(): array
    {
        return self::reactionLab([
            'join' => self::reaction(
                __('Birikish'),
                'Fe + S → FeS',
                __('Ikki oddiy moddadan bitta murakkab modda: temir sulfid.'),
                ['solid' => ['#C7B45A', '#4A4640', 1], 'fire' => '#FF8A3C', 'heat' => true],
                't°',
            ),
            'split' => self::reaction(
                __('Ajralish'),
                '2H2O2 → 2H2O + O2',
                __('Bitta modda ikkiga ajraladi: suv va kislorod.'),
                ['liquid' => ['#C7DCF7', '#9CC4F5'], 'gas' => '#DCE6FF'],
                'MnO2',
            ),
            'replace' => self::reaction(
                __("O'rin olish"),
                'Zn + 2HCl → ZnCl2 + H2',
                __("Rux kislotadagi vodorodning o'rnini egallaydi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#A9B4D0', '#A9B4D0', 0.2], 'gas' => '#EEF2FF'],
            ),
            'exchange' => self::reaction(
                __('Almashinish reaksiyasi'),
                'AgNO3 + NaCl → AgCl + NaNO3',
                __("Kumush va natriy sheriklarini almashtiradi, oq cho'kma tushadi."),
                ['liquid' => ['#9CC4F5', '#D6E2F5'], 'sediment' => '#FFFFFF'],
            ),
        ],
            __("Birikishda bir necha moddadan bitta modda, ajralishda bitta moddadan bir nechta modda hosil bo'ladi. O'rin olishda oddiy modda murakkab moddadagi atomning o'rnini egallaydi. Almashinishda ikki murakkab modda tarkibiy qismlarini almashtiradi."),
            [__("Chap va o'ng tomondagi moddalar sonini solishtiring: bu qaysi tur?"), __("O'rin olish almashinishdan nimasi bilan farq qiladi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function oxygenProperties(): array
    {
        return self::reactionLab([
            'c' => self::reaction(
                __("Ko'mir bilan"),
                'C + O2 → CO2',
                __("Ko'mir cho'g'i kislorodda yorqin alangalanadi."),
                ['solid' => ['#26282F', '#5A5552', 0.3], 'fire' => '#FF9F3C'],
            ),
            's' => self::reaction(
                __('Oltingugurt bilan'),
                'S + O2 → SO2',
                __("Oltingugurt ko'k-binafsha alanga bilan yonadi, o'tkir hidli gaz chiqadi."),
                ['solid' => ['#F2D93B', '#D8B52A', 0.3], 'fire' => '#6E7BFF'],
            ),
            'p' => self::reaction(
                __('Fosfor bilan'),
                '4P + 5O2 → 2P2O5',
                __('Quyuq oq tutun — fosfor (V) oksidning mayda zarrachalari.'),
                ['solid' => ['#B5362C', '#FFFFFF', 0.3], 'fire' => '#FFF0A8', 'smoke' => '#FFFFFF'],
            ),
            'fe' => self::reaction(
                __('Temir bilan'),
                '3Fe + 2O2 → Fe3O4',
                __('Qizdirilgan temir sim uchqun sochib yonadi, qora temir kuyindisi qoladi.'),
                ['solid' => ['#9AA3B5', '#2A2B33', 1], 'fire' => '#FFB347'],
            ),
            'ch4' => self::reaction(
                __('Metan bilan'),
                'CH4 + 2O2 → CO2 + 2H2O',
                __("Tabiiy gaz ko'k alanga bilan yonadi va ko'p issiqlik beradi."),
                ['air' => ['#1C2B52', '#33406A'], 'fire' => '#4E9BFF'],
            ),
        ],
            __("Kislorod rangsiz, hidsiz gaz, havodan biroz og'ir, suvda oz eriydi, −183 °C da havorang suyuqlikka aylanadi. U kuchli oksidlovchi: qizdirilganda deyarli hamma elementlar bilan birikadi."),
            [__("Qaysi tajribada gazsimon, qaysilarida qattiq oksid hosil bo'ldi?"), __('Metan yonganda nega ikki xil oksid chiqadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function hydrogenLab(): array
    {
        return self::reactionLab([
            'zn' => self::reaction(
                __('Rux va kislota'),
                'Zn + 2HCl → ZnCl2 + H2',
                __('Laboratoriya usuli: rux donachalari erib, vodorod pufakchalari chiqadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#A9B4D0', '#A9B4D0', 0.2], 'gas' => '#EEF2FF'],
            ),
            'na' => self::reaction(
                __('Natriy va suv'),
                '2Na + 2H2O → 2NaOH + H2',
                __("Natriy suv ustida yugurib, shiddatli reaksiyaga kirishadi. Tajribani faqat o'qituvchi bajaradi."),
                ['liquid' => ['#9CC4F5', '#F29AC8'], 'gas' => '#EEF2FF', 'fire' => '#FFC23C'],
            ),
            'steam' => self::reaction(
                __("Metan va bug'"),
                'CH4 + H2O → CO + 3H2',
                __("Sanoat usuli: metan suv bug'i bilan nikel katalizatorida 800 °C da reaksiyaga kirishadi."),
                ['air' => ['#26345C', '#4A5F9E'], 'heat' => true],
                'Ni, 800 °C',
            ),
            'water' => self::reaction(
                __('Suv elektrolizi'),
                '2H2O → 2H2 + O2',
                __("Tok suvni parchalaydi: vodorod hajmi kislorodnikidan ikki marta ko'p."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#EEF2FF'],
                __('elektr toki'),
            ),
        ],
            __("Laboratoriyada vodorod rux va xlorid kislotadan, sanoatda metan va suv bug'idan olinadi. U eng yengil gaz: havodan 14.5 marta yengil, rangsiz, hidsiz. Shuning uchun uni og'zi pastga qaragan idishga yig'ishadi."),
            [__("Nega misdan xlorid kislota yordamida vodorod olib bo'lmaydi?"), __("Vodorod to'ldirilgan probirkani qanday ushlash kerak?")]
        );
    }

    /**
     * @return Lab
     */
    private static function hydrogenProperties(): array
    {
        return self::reactionLab([
            'o2' => self::reaction(
                __('Kislorod bilan'),
                '2H2 + O2 → 2H2O',
                __("Vodorod yonganda faqat suv hosil bo'ladi. 2 : 1 aralashma portlaydi — u qaldiroq gaz deyiladi."),
                ['air' => ['#1C2B52', '#5A78B8'], 'fire' => '#8FC4FF'],
            ),
            'cuo' => self::reaction(
                __('Mis (II) oksid bilan'),
                'CuO + H2 → Cu + H2O',
                __("Qora oksid qizil misga aylanadi, probirka devorida suv tomchilari paydo bo'ladi."),
                ['solid' => ['#1F2026', '#C8703A', 0.9], 'heat' => true],
                't°',
            ),
            'cl2' => self::reaction(
                __('Xlor bilan'),
                'H2 + Cl2 → 2HCl',
                __("Sariq-yashil xlor yo'qoladi, vodorod xlorid hosil bo'ladi."),
                ['air' => ['#B9D84A', '#E6ECF7'], 'fire' => '#CFE8B0'],
                __("yorug'lik"),
            ),
            'n2' => self::reaction(
                __('Azot bilan'),
                'N2 + 3H2 ⇄ 2NH3',
                __("Yuqori bosimda temir katalizatorida ammiak olinadi — o'g'itlar shundan yasaladi."),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Fe, 450 °C, p',
            ),
            'na' => self::reaction(
                __('Natriy bilan'),
                '2Na + H2 → 2NaH',
                __("Bu yerda vodorod oksidlovchi: oq qattiq natriy gidrid hosil bo'ladi."),
                ['solid' => ['#C9CED9', '#FFFFFF', 1.1], 'heat' => true],
                't°',
            ),
        ],
            __("Vodorod qaytaruvchi: elektronini berib, oksidlardan kislorodni tortib oladi. Faol metallar bilan esa o'zi elektron qabul qilib, gidridlar hosil qiladi. Undan ammiak, xlorid kislota, margarin va raketa yoqilg'isi olinadi."),
            [__('Mis oksid bilan tajribada qaysi rang qaysi rangga almashdi?'), __("Vodorod yoqilg'isi nega toza deyiladi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function waterReactions(): array
    {
        return self::reactionLab([
            'ca' => self::reaction(
                __('Kalsiy bilan'),
                'Ca + 2H2O → Ca(OH)2 + H2',
                __('Kalsiy tinchroq reaksiyaga kirishadi, eritma ohak hisobiga loyqalanadi.'),
                ['liquid' => ['#9CC4F5', '#D9E4F2'], 'solid' => ['#C9CED9', '#C9CED9', 0.2], 'gas' => '#EEF2FF', 'sediment' => '#F4F4F0'],
            ),
            'cao' => self::reaction(
                __('Kalsiy oksid bilan'),
                'CaO + H2O → Ca(OH)2',
                __("Ohak so'ndiriladi: ko'p issiqlik chiqib, suv bug'lanadi."),
                ['liquid' => ['#9CC4F5', '#EEF1F5'], 'solid' => ['#E8E4DA', '#FFFFFF', 0.5], 'smoke' => '#FFFFFF'],
            ),
            'so3' => self::reaction(
                __('Oltingugurt (VI) oksid bilan'),
                'SO3 + H2O → H2SO4',
                __('Kislotali oksid suv bilan kislota beradi: lakmus qizaradi.'),
                ['liquid' => ['#A98BE0', '#E8505B'], 'smoke' => '#FFFFFF'],
            ),
            'p2o5' => self::reaction(
                __('Fosfor (V) oksid bilan'),
                'P2O5 + 3H2O → 2H3PO4',
                __('Oq kukun vishillab erib, fosfat kislota hosil qiladi.'),
                ['liquid' => ['#A98BE0', '#E8505B'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.1]],
            ),
            'co2' => self::reaction(
                __('Karbonat angidrid bilan'),
                'H2O + CO2 ⇄ H2CO3',
                __('Gazli suvdagi kuchsiz karbonat kislota tez parchalanadi.'),
                ['liquid' => ['#A98BE0', '#E87C8C'], 'gas' => '#DCE6FF'],
            ),
        ],
            __('Suv faol metallar bilan ishqor va vodorod, asosli oksidlar bilan asos, kislotali oksidlar bilan kislota hosil qiladi. Elektr toki va yuqori harorat uni parchalaydi.'),
            [__("Qaysi tajribalarda eritma ishqoriy, qaysilarida kislotali bo'ladi?"), __("So'ndirilgan ohak qayerda ishlatiladi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function oxideReactions(): array
    {
        return self::reactionLab([
            'acid' => self::reaction(
                __('Asosli oksid + kislota'),
                'CuO + H2SO4 → CuSO4 + H2O',
                __("Qora kukun erib, havorang eritma hosil bo'ladi."),
                ['liquid' => ['#9CC4F5', '#2F7BFF'], 'solid' => ['#1F2026', '#1F2026', 0.1], 'heat' => true],
                't°',
            ),
            'base' => self::reaction(
                __('Kislotali oksid + ishqor'),
                'CO2 + Ca(OH)2 → CaCO3 + H2O',
                __('Ohakli suv loyqalanadi — karbonat angidridga sifat reaksiya.'),
                ['liquid' => ['#9CC4F5', '#E6EBF2'], 'sediment' => '#FFFFFF', 'gas' => '#DCE6FF'],
            ),
            'both' => self::reaction(
                __('Ikki oksid'),
                'CaO + CO2 → CaCO3',
                __('Asosli oksid kislotali oksid bilan bevosita birikib, tuz beradi.'),
                ['solid' => ['#E8E4DA', '#FFFFFF', 1.2], 'air' => ['#5A6EA8', '#26345C']],
            ),
            'burn' => self::reaction(
                __('Olinishi: yonish'),
                '2Cu + O2 → 2CuO',
                __('Mis qizdirilganda qora oksid bilan qoplanadi.'),
                ['solid' => ['#C8703A', '#1F2026', 1.05], 'heat' => true],
                't°',
            ),
            'split' => self::reaction(
                __('Olinishi: parchalanish'),
                'CaCO3 → CaO + CO2',
                __("Ohaktosh 900 °C dan yuqorida so'ndirilmagan ohakka aylanadi."),
                ['solid' => ['#F4F4F0', '#E0DACB', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                '900 °C',
            ),
        ],
            __('Asosli oksidlar kislota bilan, kislotali oksidlar ishqor bilan tuz va suv hosil qiladi. Ular bir-biri bilan ham birikadi. Oksidlar oddiy moddalar yonganda yoki asos va tuzlar qizdirilganda olinadi.'),
            [__('CO₂ qaysi oksid turiga kiradi? Nega?'), __('Ohaktoshdan oksid olish reaksiyasini toping.')]
        );
    }

    /**
     * @return Lab
     */
    private static function baseReactions(): array
    {
        return self::reactionLab([
            'neutral' => self::reaction(
                __('Kislota bilan'),
                'NaOH + HCl → NaCl + H2O',
                __("Fenolftalein qo'shilgan pushti eritma kislotadan rangsizlanadi."),
                ['liquid' => ['#F0509A', '#DCE8F7']],
            ),
            'salt' => self::reaction(
                __('Tuz bilan'),
                'FeCl3 + 3NaOH → Fe(OH)3 + 3NaCl',
                __("Qo'ng'ir iviq cho'kma — temir (III) gidroksid tushadi."),
                ['liquid' => ['#E0A040', '#E9DCC4'], 'sediment' => '#9C4A1E'],
            ),
            'heat' => self::reaction(
                __('Qizdirish'),
                'Cu(OH)2 → CuO + H2O',
                __('Havorang gidroksid qora oksidga aylanadi.'),
                ['solid' => ['#3FA0E8', '#1F2026', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'oxide' => self::reaction(
                __('Kislotali oksid bilan'),
                '2NaOH + SO2 → Na2SO3 + H2O',
                __('Ishqor zararli gazni yutadi: zavod filtrlari shunday ishlaydi.'),
                ['liquid' => ['#F0509A', '#E9C6DA'], 'gas' => '#DCE6FF'],
            ),
            'get' => self::reaction(
                __('Olinishi'),
                'Na2O + H2O → 2NaOH',
                __('Ishqoriy metall oksidi suv bilan ishqor hosil qiladi.'),
                ['liquid' => ['#DCE8F7', '#F0509A'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.1]],
            ),
        ],
            __("Ishqorlar suvda eriydi va indikator rangini o'zgartiradi. Hamma asoslar kislota bilan tuz va suv beradi. Erimaydigan asoslar qizdirilganda oksid va suvga ajraladi; ular tuz eritmasiga ishqor qo'shib olinadi."),
            [__("NaOH ni qizdirib oksid olsa bo'ladimi?"), __("Fenolftalein rangi nega yo'qoldi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function acidReactions(): array
    {
        return self::reactionLab([
            'metal' => self::reaction(
                __('Metall bilan'),
                'Mg + 2HCl → MgCl2 + H2',
                __('Magniy tez eriydi, vodorod shiddat bilan chiqadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#C6CDDC', '#C6CDDC', 0.05], 'gas' => '#EEF2FF'],
            ),
            'oxide' => self::reaction(
                __('Oksid bilan'),
                'Fe2O3 + 6HCl → 2FeCl3 + 3H2O',
                __("Zang erib, sariq-qo'ng'ir eritma hosil bo'ladi. Kislota zangni shunday tozalaydi."),
                ['liquid' => ['#9CC4F5', '#E0A040'], 'solid' => ['#A8451F', '#A8451F', 0.1]],
            ),
            'base' => self::reaction(
                __('Asos bilan'),
                'Cu(OH)2 + 2HCl → CuCl2 + 2H2O',
                __("Havorang cho'kma erib, yashil-havorang eritma bo'ladi."),
                ['liquid' => ['#CFE0F5', '#36B8C9'], 'solid' => ['#3FA0E8', '#3FA0E8', 0.05]],
            ),
            'salt' => self::reaction(
                __('Tuz bilan'),
                'Na2CO3 + 2HCl → 2NaCl + H2O + CO2',
                __('Kuchli kislota kuchsizini siqib chiqaradi: karbonat angidrid pufaklanadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#DCE6FF'],
            ),
            'get' => self::reaction(
                __('Olinishi'),
                'H2 + S → H2S',
                __("Kislorodsiz kislotalar vodorod va nometalldan olinadi, eritmasi kislota bo'ladi."),
                ['solid' => ['#F2D93B', '#F2D93B', 0.2], 'heat' => true, 'smoke' => '#F2EBC0'],
                't°',
            ),
        ],
            __('Kislotalar lakmusni qizartiradi. Ular faollik qatorida vodoroddan oldin turgan metallar, asosli oksidlar, asoslar va kuchsizroq kislotaning tuzlari bilan reaksiyaga kirishadi.'),
            [__("To'rt reaksiyaning qaysilarida suv hosil bo'ladi?"), __('Kislotani suyultirishda nega kislota suvga quyiladi, teskarisi emas?')]
        );
    }

    /**
     * @return Lab
     */
    private static function saltReactions(): array
    {
        return self::reactionLab([
            'metal' => self::reaction(
                __('Metall bilan'),
                'Zn + CuSO4 → ZnSO4 + Cu',
                __("Rux ustiga qizil mis o'tiradi, eritma rangsizlanadi."),
                ['liquid' => ['#2F7BFF', '#DCE8F7'], 'solid' => ['#A9B4D0', '#B5552A', 1]],
            ),
            'acid' => self::reaction(
                __('Kislota bilan'),
                'BaCl2 + H2SO4 → BaSO4 + 2HCl',
                __("Kislotalarda ham erimaydigan oq cho'kma — bariy sulfat."),
                ['liquid' => ['#9CC4F5', '#D6E2F5'], 'sediment' => '#FFFFFF'],
            ),
            'base' => self::reaction(
                __('Ishqor bilan'),
                'MgCl2 + 2NaOH → Mg(OH)2 + 2NaCl',
                __("Oq iviq magniy gidroksid cho'kadi."),
                ['liquid' => ['#9CC4F5', '#E1E9F5'], 'sediment' => '#F2F5FA'],
            ),
            'salt' => self::reaction(
                __('Tuz bilan'),
                'Pb(NO3)2 + 2KI → PbI2 + 2KNO3',
                __("Tilla rang cho'kma — qo'rg'oshin yodid (“oltin yomg'ir”)."),
                ['liquid' => ['#9CC4F5', '#F0E7B0'], 'sediment' => '#F5C518'],
            ),
            'heat' => self::reaction(
                __('Qizdirish'),
                '2KClO3 → 2KCl + 3O2',
                __('Bertole tuzi parchalanib kislorod beradi.'),
                ['solid' => ['#FFFFFF', '#E6EAF5', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                'MnO2, t°',
            ),
        ],
            __("Tuz eritmasidan faolroq metall kuchsizrog'ini siqib chiqaradi. Kislota, ishqor yoki boshqa tuz bilan reaksiya cho'kma, gaz yoki suv hosil bo'lsa oxirigacha boradi."),
            [__('Mis FeSO₄ eritmasidan temirni siqib chiqara oladimi?'), __('Qaysi reaksiya bilan sulfat ionini aniqlaymiz?')]
        );
    }

    /**
     * @return Lab
     */
    private static function acidBaseIons(): array
    {
        return self::reactionLab([
            'hcl' => self::reaction(
                __('Xlorid kislota'),
                'HCl → H^+ + Cl^-',
                __("Kuchli kislota to'liq dissotsilanadi, lakmus qizaradi."),
                ['liquid' => ['#A98BE0', '#E8505B']],
            ),
            'h2so4' => self::reaction(
                __('Sulfat kislota, 1-bosqich'),
                'H2SO4 → H^+ + HSO4^-',
                __('Birinchi vodorod oson ajraladi.'),
                ['liquid' => ['#A98BE0', '#E8505B']],
            ),
            'hso4' => self::reaction(
                __('Sulfat kislota, 2-bosqich'),
                'HSO4^- ⇄ H^+ + SO4^2-',
                __('Manfiy iondan musbat vodorodni uzish qiyinroq.'),
                ['liquid' => ['#E8707A', '#E8505B']],
            ),
            'naoh' => self::reaction(
                __('Natriy gidroksid'),
                'NaOH → Na^+ + OH^-',
                __("Ishqor gidroksid ionlarini beradi, lakmus ko'karadi."),
                ['liquid' => ['#A98BE0', '#4A6BE8']],
            ),
            'al' => self::reaction(
                __('Alyuminiy sulfat'),
                'Al2(SO4)3 → 2Al^3+ + 3SO4^2-',
                __('Zaryadlar: 2·(+3) + 3·(−2) = 0.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.05]],
            ),
        ],
            __("Kislotalar suvda vodorod ionlari, asoslar gidroksid ionlari hosil qiladi. Ko'p negizli kislotalar bosqichma-bosqich dissotsilanadi, har keyingi bosqich qiyinroq boradi. Zaryadlar yig'indisi ikkala tomonda teng."),
            [__('Sulfat kislotaning ikkinchi bosqichi nega qaytar?'), __('Barcha kislotalarga umumiy ion qaysi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function redoxReactions(): array
    {
        return self::reactionLab([
            'nacl' => self::reaction(
                __('Natriy va xlor'),
                '2Na + Cl2 → 2NaCl',
                __('Na⁰ − 1e⁻ → Na⁺: qaytaruvchi. Cl₂⁰ + 2e⁻ → 2Cl⁻: oksidlovchi.'),
                ['solid' => ['#C9CED9', '#FFFFFF', 1.1], 'air' => ['#B9D84A', '#3A4468'], 'fire' => '#FFC23C'],
            ),
            'zncu' => self::reaction(
                __('Rux va mis ionlari'),
                'Zn + Cu^2+ → Zn^2+ + Cu',
                __("Ikki elektron ruxdan mis ioniga o'tadi."),
                ['liquid' => ['#2F7BFF', '#DCE8F7'], 'solid' => ['#A9B4D0', '#B5552A', 1]],
            ),
            'fe' => self::reaction(
                __('Temir va xlor'),
                '2Fe + 3Cl2 → 2FeCl3',
                __("Temir 3 tadan elektron berib Fe³⁺ ga aylanadi, qo'ng'ir tutun hosil bo'ladi."),
                ['solid' => ['#9AA3B5', '#8A4A22', 1], 'air' => ['#B9D84A', '#7A4A2A'], 'fire' => '#FF9F3C', 'smoke' => '#A8683A'],
            ),
            'co' => self::reaction(
                __('Temir oksid va is gazi'),
                'Fe2O3 + 3CO → 2Fe + 3CO2',
                __("C⁺² oksidlanib C⁺⁴ ga, Fe⁺³ qaytarilib Fe⁰ ga o'tadi."),
                ['solid' => ['#A8451F', '#8E97AB', 0.8], 'heat' => true],
                't°',
            ),
        ],
            __('Elektron bergan zarracha qaytaruvchi, u oksidlanadi. Elektron olgan zarracha oksidlovchi, u qaytariladi. Bu ikki jarayon doim birga boradi: berilgan elektronlar soni olinganiga teng.'),
            [__('Har bir tajribada oksidlovchini toping.'), __('Neytrallanish oksidlanish-qaytarilish reaksiyasimi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function chlorine(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'MnO2 + 4HCl → MnCl2 + Cl2 + 2H2O',
                __('Laboratoriya usuli: konsentrlangan xlorid kislota qizdiriladi, sariq-yashil gaz chiqadi.'),
                ['liquid' => ['#9CC4F5', '#CFDDB0'], 'solid' => ['#2A2B33', '#2A2B33', 0.1], 'gas' => '#B9D84A', 'heat' => true],
                't°',
            ),
            'na' => self::reaction(
                __('Natriy bilan'),
                '2Na + Cl2 → 2NaCl',
                __("Zaharli gaz va faol metalldan osh tuzi hosil bo'ladi."),
                ['solid' => ['#C9CED9', '#FFFFFF', 1.1], 'air' => ['#B9D84A', '#3A4468'], 'fire' => '#FFC23C'],
            ),
            'cu' => self::reaction(
                __('Mis bilan'),
                'Cu + Cl2 → CuCl2',
                __('Qizdirilgan mis sim xlorda jigarrang tutun chiqarib yonadi.'),
                ['solid' => ['#C8703A', '#8A6A2A', 1], 'air' => ['#B9D84A', '#8A7A4A'], 'fire' => '#7FD0A0', 'smoke' => '#A8803A'],
            ),
            'h2o' => self::reaction(
                __('Suv bilan'),
                'Cl2 + H2O ⇄ HCl + HClO',
                __("Gipoxlorit kislota mikroblarni o'ldiradi va bo'yoqlarni oqartiradi."),
                ['liquid' => ['#8A5BD0', '#E9F0DC'], 'gas' => '#B9D84A'],
            ),
            'br' => self::reaction(
                __('Kaliy bromid bilan'),
                '2KBr + Cl2 → 2KCl + Br2',
                __("Faolroq xlor bromni siqib chiqaradi: eritma to'q sariq bo'ladi."),
                ['liquid' => ['#9CC4F5', '#D9702A'], 'gas' => '#B9D84A'],
            ),
        ],
            __("Xlor havodan 2.5 marta og'ir, o'tkir hidli zaharli gaz. Tashqi qobig'ida 7 elektron bor, bitta elektron olishga intiladi, shuning uchun kuchli oksidlovchi. Suv va gazlamani zararsizlantirish hamda oqartirishda ishlatiladi."),
            [__('Xlorli suv nega gullarni oqartiradi?'), __("Xlor bilan ishlash nega faqat mo'rili shkafda bajariladi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function hydrogenChloride(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'NaCl + H2SO4 → NaHSO4 + HCl',
                __("Quruq osh tuziga konsentrlangan sulfat kislota ta'sir ettiriladi."),
                ['liquid' => ['#E3EAF5', '#E3EAF5'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.2], 'gas' => '#FFFFFF', 'heat' => true],
                't°',
            ),
            'zn' => self::reaction(
                __('Rux bilan'),
                'Zn + 2HCl → ZnCl2 + H2',
                __('Vodorod pufakchalari ajraladi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#A9B4D0', '#A9B4D0', 0.2], 'gas' => '#EEF2FF'],
            ),
            'cuo' => self::reaction(
                __('Mis (II) oksid bilan'),
                'CuO + 2HCl → CuCl2 + H2O',
                __('Qora kukun erib, yashil-havorang eritma beradi.'),
                ['liquid' => ['#9CC4F5', '#36B8A0'], 'solid' => ['#1F2026', '#1F2026', 0.1]],
            ),
            'smoke' => self::reaction(
                __('Ammiak bilan'),
                'NH3 + HCl → NH4Cl',
                __('Ikki rangsiz gaz uchrashib, oq “olovsiz tutun” hosil qiladi.'),
                ['air' => ['#26345C', '#8A93B5'], 'smoke' => '#FFFFFF'],
            ),
        ],
            __("Vodorod xlorid rangsiz, o'tkir hidli gaz: 1 hajm suvda 500 hajmgacha eriydi. Eritmasi — xlorid kislota. U vodoroddan oldingi metallar, oksid, asos va karbonatlar bilan reaksiyaga kirishadi. Oshqozon shirasida ham bor."),
            [__("Xlorid kislota misga nega ta'sir qilmaydi?"), __('Oshqozonda kislota nima uchun kerak?')]
        );
    }

    /**
     * @return Lab
     */
    private static function halideTest(): array
    {
        return self::reactionLab([
            'cl' => self::reaction(
                __('Xlorid'),
                'NaCl + AgNO3 → AgCl + NaNO3',
                __("Oq, tvorogsimon cho'kma."),
                ['liquid' => ['#9CC4F5', '#D6E2F5'], 'sediment' => '#FFFFFF'],
            ),
            'br' => self::reaction(
                __('Bromid'),
                'KBr + AgNO3 → AgBr + KNO3',
                __("Och sariq cho'kma: fotoqog'ozda ishlatilgan."),
                ['liquid' => ['#9CC4F5', '#E6E3CF'], 'sediment' => '#F1E7B0'],
            ),
            'i' => self::reaction(
                __('Yodid'),
                'KI + AgNO3 → AgI + KNO3',
                __("To'q sariq cho'kma."),
                ['liquid' => ['#9CC4F5', '#EBE2A8'], 'sediment' => '#F2D540'],
            ),
            'light' => self::reaction(
                __("Yorug'likda"),
                '2AgCl → 2Ag + Cl2',
                __("Kumush xlorid yorug'likda parchalanib qorayadi."),
                ['solid' => ['#FFFFFF', '#55515E', 1], 'air' => ['#26345C', '#7E9440']],
                __("yorug'lik"),
            ),
        ],
            __("Kumush ionlari galogenid ionlari bilan suvda va kislotada erimaydigan cho'kma beradi: AgCl oq, AgBr och sariq, AgI sariq. Osh tuzi — eng muhim xlorid: ovqatda, tibbiyotda va soda olishda kerak."),
            [__('Suvda xlorid borligini uyda emas, laboratoriyada qanday bilamiz?'), __("Uchta cho'kmani rangi bo'yicha tartiblang.")]
        );
    }

    /**
     * @return Lab
     */
    private static function hydrogenSulfide(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'FeS + 2HCl → FeCl2 + H2S',
                __("Temir sulfidga kislota quyiladi, badbo'y gaz chiqadi."),
                ['liquid' => ['#9CC4F5', '#CFE5C0'], 'solid' => ['#4A4640', '#4A4640', 0.2], 'gas' => '#E9E3A8'],
            ),
            'full' => self::reaction(
                __("To'liq yonishi"),
                '2H2S + 3O2 → 2SO2 + 2H2O',
                __("Kislorod yetarli bo'lsa, ko'k alanga va oltingugurt (IV) oksid."),
                ['air' => ['#3A4A30', '#26345C'], 'fire' => '#5A8CFF'],
            ),
            'part' => self::reaction(
                __('Chala yonishi'),
                '2H2S + O2 → 2S + 2H2O',
                __("Kislorod kam bo'lsa, sariq oltingugurt cho'kadi."),
                ['air' => ['#3A4A30', '#26345C'], 'solid' => ['#5A5A40', '#F2D93B', 1.1], 'fire' => '#FFB347'],
            ),
            'pb' => self::reaction(
                __('Sifat reaksiyasi'),
                'Pb(NO3)2 + H2S → PbS + 2HNO3',
                __("Qora cho'kma — sulfid ionini aniqlash usuli."),
                ['liquid' => ['#9CC4F5', '#8A8E9C'], 'sediment' => '#17181D', 'gas' => '#E9E3A8'],
            ),
        ],
            __("Vodorod sulfid zaharli, havodan biroz og'ir gaz. Oltingugurtning oksidlanish darajasi −2 (eng past), shuning uchun u kuchli qaytaruvchi. Og'ir metallarning sulfidlari suvda erimaydi va o'ziga xos rangda bo'ladi."),
            [__('Kislorod yetarli va yetishmagan holatda mahsulotlar qanday farq qiladi?'), __('Kumush buyum nega qorayadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function sulfurDioxide(): array
    {
        return self::reactionLab([
            'burn' => self::reaction(
                __('Olinishi'),
                'S + O2 → SO2',
                __("Oltingugurt ko'k alangada yonadi."),
                ['solid' => ['#F2D93B', '#D8B52A', 0.3], 'fire' => '#6E7BFF'],
            ),
            'acid' => self::reaction(
                __('Suv bilan'),
                'SO2 + H2O ⇄ H2SO3',
                __("Lakmus qizaradi: sulfit kislota hosil bo'ldi."),
                ['liquid' => ['#A98BE0', '#E8707A'], 'gas' => '#DCE6FF'],
            ),
            'o2' => self::reaction(
                __('Kislorod bilan'),
                '2SO2 + O2 ⇄ 2SO3',
                __('Vanadiy (V) oksid katalizatorida sulfat kislota olishning asosiy bosqichi.'),
                ['air' => ['#26345C', '#6A76A0'], 'heat' => true, 'smoke' => '#FFFFFF'],
                'V2O5, 450 °C',
            ),
            'h2s' => self::reaction(
                __('Vodorod sulfid bilan'),
                'SO2 + 2H2S → 3S + 2H2O',
                __("Ikki gazdan sariq oltingugurt cho'kadi — vulqonlarda shunday bo'ladi."),
                ['air' => ['#3A4A30', '#26345C'], 'solid' => ['#5A5A40', '#F2D93B', 1.2], 'smoke' => '#F2E9A0'],
            ),
        ],
            __("Oltingugurt (IV) oksid rangsiz, o'tkir hidli zaharli gaz. Suvda erib beqaror sulfit kislota hosil qiladi. Oltingugurt +4 darajada: ham oksidlovchi, ham qaytaruvchi bo'la oladi."),
            [__("Zavod va issiqlik stansiyasi yaqinida yomg'ir nega kislotali?"), __('Vodorod sulfid bilan reaksiyada SO₂ kim: oksidlovchimi, qaytaruvchimi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function sulfuricAcid(): array
    {
        return self::reactionLab([
            'dilute' => self::reaction(
                __('Suyultirilgan + temir'),
                'Fe + H2SO4 → FeSO4 + H2',
                __("Vodorod ajraladi, eritma och yashil bo'ladi."),
                ['liquid' => ['#9CC4F5', '#A9DB98'], 'solid' => ['#9AA3B5', '#9AA3B5', 0.2], 'gas' => '#EEF2FF'],
            ),
            'cu' => self::reaction(
                __('Konsentrlangan + mis'),
                'Cu + 2H2SO4 → CuSO4 + SO2 + 2H2O',
                __('Vodorod emas, SO₂ chiqadi, eritma havorang tusga kiradi.'),
                ['liquid' => ['#E3EAF5', '#2F7BFF'], 'solid' => ['#C8703A', '#C8703A', 0.2], 'gas' => '#DCE6FF', 'heat' => true],
                't°',
            ),
            'sugar' => self::reaction(
                __("Shakar ko'mirlanishi"),
                'C12H22O11 → 12C + 11H2O',
                __("Konsentrlangan kislota suvni tortib oladi, qora g'ovak ko'mir ko'tariladi."),
                ['solid' => ['#FFFFFF', '#17181D', 2.4], 'smoke' => '#DCE6FF'],
                'H2SO4',
            ),
            'ba' => self::reaction(
                __('Sulfatga sifat reaksiya'),
                'Na2SO4 + BaCl2 → BaSO4 + 2NaCl',
                __("Kislotada erimaydigan oq cho'kma."),
                ['liquid' => ['#9CC4F5', '#D6E2F5'], 'sediment' => '#FFFFFF'],
            ),
        ],
            __("Suyultirilgan kislotada oksidlovchi — vodorod ioni, konsentrlanganida esa oltingugurt +6. Shuning uchun konsentrlangan kislota misni ham eritadi, shakarni esa suvini tortib olib ko'mirga aylantiradi. Kislota doimo suvga quyiladi, aksincha emas."),
            [__("Ikki xil kislotaning misga ta'sirini solishtiring."), __('Bariy ioni bilan qaysi moddani aniqlaymiz?')]
        );
    }

    /**
     * @return Lab
     */
    private static function nitrogenGas(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'NH4NO2 → N2 + 2H2O',
                __('Ammoniy nitrit eritmasi ohista qizdiriladi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#C9D9FF', 'heat' => true],
                't°',
            ),
            'o2' => self::reaction(
                __('Kislorod bilan'),
                'N2 + O2 ⇄ 2NO',
                __('Faqat chaqmoq yoki elektr yoyida, 3000 °C atrofida boradi.'),
                ['air' => ['#26345C', '#5A4A6A'], 'fire' => '#B8A0FF'],
                '3000 °C',
            ),
            'h2' => self::reaction(
                __('Vodorod bilan'),
                'N2 + 3H2 ⇄ 2NH3',
                __('Ammiak sintezi: qaytar, ekzotermik reaksiya.'),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Fe, 450 °C, p',
            ),
            'li' => self::reaction(
                __('Litiy bilan'),
                '6Li + N2 → 2Li3N',
                __("Kumushrang litiy to'q qizil nitridga aylanadi."),
                ['solid' => ['#D5DAE6', '#6A2230', 1]],
            ),
        ],
            __("Azot molekulasida uch karrali bog' bor (945 kJ/mol), shuning uchun u odatdagi sharoitda sust. Yuqori haroratda kislorod, vodorod va faol metallar bilan birikadi. Sanoatda suyuq havodan, laboratoriyada ammoniy nitritdan olinadi."),
            [__("Chaqmoq o'simliklarga qanday yordam beradi?"), __('Litiy azot bilan nega xona haroratida ham reaksiyaga kirishadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function ammonia(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                '2NH4Cl + Ca(OH)2 → CaCl2 + 2NH3 + 2H2O',
                __("Ammoniy tuzi va so'ndirilgan ohak aralashmasi qizdiriladi."),
                ['solid' => ['#FFFFFF', '#E9E9E2', 0.7], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'water' => self::reaction(
                __('Suv bilan'),
                'NH3 + H2O ⇄ NH4^+ + OH^-',
                __('Fenolftalein pushti rangga kiradi: muhit ishqoriy.'),
                ['liquid' => ['#DCE8F7', '#F0509A'], 'gas' => '#C9D9FF'],
            ),
            'acid' => self::reaction(
                __('Kislota bilan'),
                'NH3 + HCl → NH4Cl',
                __('Oq tutun — ammoniy xloridning mayda kristallari.'),
                ['air' => ['#26345C', '#8A93B5'], 'smoke' => '#FFFFFF'],
            ),
            'burn' => self::reaction(
                __('Yonishi'),
                '4NH3 + 3O2 → 2N2 + 6H2O',
                __("Kislorodda sarg'ish alanga bilan yonadi."),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#F2E27A'],
            ),
            'cat' => self::reaction(
                __('Katalitik oksidlanish'),
                '4NH3 + 5O2 → 4NO + 6H2O',
                __("Platina ustida azot (II) oksid hosil bo'ladi — nitrat kislota olishning birinchi bosqichi."),
                ['air' => ['#26345C', '#6A4A5A'], 'heat' => true],
                'Pt, 800 °C',
            ),
        ],
            __('Ammiak molekulasi piramida shaklida, azotda erkin elektron juft bor. Shu juft vodorod ionini biriktirib, ammoniy ioni hosil qiladi. 1 hajm suvda 700 hajmgacha ammiak eriydi. Azot −3 darajada — ammiak qaytaruvchi.'),
            [__("Ammiakni idishga qanday yig'ish kerak: og'zi yuqorigami, pastgami?"), __('Katalizator bilan va usiz yonish mahsulotlarini solishtiring.')]
        );
    }

    /**
     * @return Lab
     */
    private static function ammoniumSalts(): array
    {
        return self::reactionLab([
            'test' => self::reaction(
                __('Sifat reaksiyasi'),
                'NH4Cl + NaOH → NaCl + NH3 + H2O',
                __("Nam qizil lakmus qog'ozi ko'karadi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#C9D9FF', 'heat' => true],
                't°',
            ),
            'split' => self::reaction(
                __('Ammoniy xlorid'),
                'NH4Cl ⇄ NH3 + HCl',
                __('Qizdirilganda gazlarga ajraladi, sovuq devorda yana kristallanadi.'),
                ['solid' => ['#FFFFFF', '#FFFFFF', 0.2], 'heat' => true, 'smoke' => '#FFFFFF'],
                't°',
            ),
            'volcano' => self::reaction(
                __('Ammoniy bixromat'),
                '(NH4)2Cr2O7 → Cr2O3 + N2 + 4H2O',
                __("“Vulqon”: to'q sariq kristallar uchqunlanib yashil kulga aylanadi."),
                ['solid' => ['#F07A1E', '#3F7A4A', 2.6], 'fire' => '#FF8A2B', 'smoke' => '#7FA88A'],
                't°',
            ),
            'carb' => self::reaction(
                __('Ammoniy karbonat'),
                '(NH4)2CO3 → 2NH3 + CO2 + H2O',
                __("Butunlay gazga aylanadi: qandolatda xamirni ko'pchitadi."),
                ['solid' => ['#FFFFFF', '#FFFFFF', 0], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
        ],
            __("Ammoniy ioni NH₄⁺ tuzlarda metall ioniga o'xshab turadi. Barcha ammoniy tuzlari suvda eriydi. Ishqor qo'shib qizdirilsa ammiak chiqadi — bu ularga sifat reaksiyadir. O'g'it sifatida ishlatiladi."),
            [__("Noma'lum oq kukun ammoniy tuzi ekanini qanday isbotlaysiz?"), __('“Vulqon” tajribasida qattiq modda hajmi nega ortdi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function nitrogenOxides(): array
    {
        return self::reactionLab([
            'no' => self::reaction(
                'NO → NO₂',
                '2NO + O2 → 2NO2',
                __("Rangsiz gaz havoga tegishi bilan qo'ng'ir tusga kiradi."),
                ['air' => ['#2A3860', '#B0562A']],
            ),
            'n2o4' => self::reaction(
                __('Sovitilganda'),
                '2NO2 ⇄ N2O4',
                __('Sovuqda ikki molekula birikib, rangsiz N₂O₄ hosil qiladi.'),
                ['air' => ['#B0562A', '#5A4A50']],
                __('sovitish'),
            ),
            'acid' => self::reaction(
                __('Suv va kislorod bilan'),
                '4NO2 + O2 + 2H2O → 4HNO3',
                __("Sanoatda va kislotali yomg'irda nitrat kislota shunday hosil bo'ladi."),
                ['liquid' => ['#A98BE0', '#E8505B'], 'gas' => '#B0562A'],
            ),
            'n2o' => self::reaction(
                __('N₂O olinishi'),
                'NH4NO3 → N2O + 2H2O',
                __("“Kuldiruvchi gaz” tibbiyotda og'riqni qoldirish uchun ishlatiladi."),
                ['solid' => ['#FFFFFF', '#FFFFFF', 0.1], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
        ],
            __("Azot +1 dan +5 gacha beshta oksid hosil qiladi: N₂O, NO, N₂O₃, NO₂, N₂O₅. NO va N₂O tuz hosil qilmaydi, qolganlari kislotali oksidlar. Avtomobil gazlaridagi azot oksidlari tutun va kislotali yomg'irga sabab bo'ladi."),
            [__("Gaz qachon qo'ng'ir, qachon rangsiz bo'ladi?"), __("Chaqmoqdan nitrat kislotagacha bo'lgan zanjirni tuzing.")]
        );
    }

    /**
     * @return Lab
     */
    private static function nitricAcid(): array
    {
        return self::reactionLab([
            'conc' => self::reaction(
                __('Konsentrlangan + mis'),
                'Cu + 4HNO3 → Cu(NO3)2 + 2NO2 + 2H2O',
                __("Qo'ng'ir gaz chiqadi, eritma ko'k-yashil bo'ladi."),
                ['liquid' => ['#E3EAF5', '#1F8FA8'], 'solid' => ['#C8703A', '#C8703A', 0.1], 'gas' => '#B0562A'],
            ),
            'dil' => self::reaction(
                __('Suyultirilgan + mis'),
                '3Cu + 8HNO3 → 3Cu(NO3)2 + 2NO + 4H2O',
                __('Rangsiz NO chiqadi, eritma havorang.'),
                ['liquid' => ['#DCE8F7', '#2F7BFF'], 'solid' => ['#C8703A', '#C8703A', 0.1], 'gas' => '#DCE6FF'],
            ),
            'light' => self::reaction(
                __('Parchalanishi'),
                '4HNO3 → 4NO2 + O2 + 2H2O',
                __("Yorug'likda sekin parchalanib, sarg'ayadi."),
                ['liquid' => ['#E3EAF5', '#EBCB7A'], 'gas' => '#B0562A'],
                __("yorug'lik"),
            ),
            'base' => self::reaction(
                __('Asos bilan'),
                'KOH + HNO3 → KNO3 + H2O',
                __("Neytrallanish: kaliyli selitra — qimmatli o'g'it."),
                ['liquid' => ['#F0509A', '#DCE8F7']],
            ),
        ],
            __('Nitrat kislota deyarli hamma metallarni eritadi. Oksidlovchi — azot +5, shuning uchun vodorod chiqmaydi: konsentrlangan kislota NO₂, suyultirilgani NO beradi. Alyuminiy va temir sovuq konsentrlangan kislotada passivlashadi.'),
            [__('Mis bilan ikki tajribada gaz rangi nega har xil?'), __("Nitrat kislotani nega to'q idishda saqlashadi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function nitrates(): array
    {
        return self::reactionLab([
            'k' => self::reaction(
                __('Kaliy nitrat'),
                '2KNO3 → 2KNO2 + O2',
                __('Faol metall: nitrit va kislorod.'),
                ['solid' => ['#FFFFFF', '#F4EFD6', 0.9], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'cu' => self::reaction(
                __('Mis (II) nitrat'),
                '2Cu(NO3)2 → 2CuO + 4NO2 + O2',
                __("Ko'k kristallardan qora oksid qoladi, qo'ng'ir gaz chiqadi."),
                ['solid' => ['#2F7BFF', '#1F2026', 0.6], 'heat' => true, 'smoke' => '#B0562A', 'air' => ['#26345C', '#8A4A2A']],
                't°',
            ),
            'ag' => self::reaction(
                __('Kumush nitrat'),
                '2AgNO3 → 2Ag + 2NO2 + O2',
                __('Yaltiroq kumush qoladi.'),
                ['solid' => ['#FFFFFF', '#C9CFDC', 0.6], 'heat' => true, 'smoke' => '#B0562A', 'air' => ['#26345C', '#8A4A2A']],
                't°',
            ),
        ],
            __("Nitratlar qizdirilganda kislorod chiqaradi. Mg dan oldingi metallar nitriti, Mg dan Cu gacha oksidi, Cu dan keyingilari metallning o'zi qoladi. Shu sababli selitralar yonishni kuchaytiradi va ehtiyot bo'lib saqlanadi."),
            [__("Uchta qoidani faollik qatori bilan bog'lang."), __("Qaysi tajribalarda qo'ng'ir gaz chiqdi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function carbonMonoxide(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __("Hosil bo'lishi"),
                'C + CO2 ⇄ 2CO',
                __("Qizigan ko'mir karbonat angidridni is gaziga aylantiradi."),
                ['solid' => ['#26282F', '#26282F', 0.4], 'fire' => '#FF5A2B', 'heat' => true],
                't°',
            ),
            'burn' => self::reaction(
                __('Yonishi'),
                '2CO + O2 → 2CO2',
                __("Pechkadagi ko'k tillar — yonayotgan is gazi."),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#3F7BFF'],
            ),
            'cuo' => self::reaction(
                __('Mis oksid bilan'),
                'CuO + CO → Cu + CO2',
                __('Qora oksid qizil misga qaytariladi.'),
                ['solid' => ['#1F2026', '#C8703A', 0.9], 'heat' => true],
                't°',
            ),
            'iron' => self::reaction(
                __('Temir rudasi bilan'),
                'Fe3O4 + 4CO → 3Fe + 4CO2',
                __('Domna pechida temir shunday olinadi.'),
                ['solid' => ['#2A2B33', '#9AA3B5', 0.8], 'heat' => true],
                't°',
            ),
        ],
            __("Is gazi gemoglobin bilan kisloroddan 200 martadan ortiq mustahkam birikadi va odam bo'g'iladi. Pechka mo'risi ochiq, xona shamollatilgan bo'lishi shart. Metallurgiyada u metallni oksididan qaytaradi."),
            [__("Pechka qizigan ko'mirda is gazi qanday paydo bo'ladi?"), __('Zaharlangan odamga birinchi yordam nima?')]
        );
    }

    /**
     * @return Lab
     */
    private static function carbonDioxide(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'CaCO3 + 2HCl → CaCl2 + CO2 + H2O',
                __("Marmar bo'laklari kislotada vishillaydi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#F4F4F0', '#F4F4F0', 0.2], 'gas' => '#DCE6FF'],
            ),
            'lime' => self::reaction(
                __('Sifat reaksiyasi'),
                'Ca(OH)2 + CO2 → CaCO3 + H2O',
                __('Tiniq ohakli suv oqaradi.'),
                ['liquid' => ['#9CC4F5', '#E6EBF2'], 'sediment' => '#FFFFFF', 'gas' => '#DCE6FF'],
            ),
            'more' => self::reaction(
                __('Ortiqcha CO₂'),
                'CaCO3 + CO2 + H2O ⇄ Ca(HCO3)2',
                __("Gaz davom etsa, cho'kma erib eritma yana tiniqlashadi. G'orlar shunday paydo bo'ladi."),
                ['liquid' => ['#E6EBF2', '#9CC4F5'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.05], 'gas' => '#DCE6FF'],
            ),
            'mg' => self::reaction(
                __('Magniy bilan'),
                '2Mg + CO2 → 2MgO + C',
                __("Magniy karbonat angidridda ham yonadi, qora ko'mir zarralari qoladi."),
                ['solid' => ['#B9C0CF', '#8A8C94', 1], 'fire' => '#F5F8FF', 'smoke' => '#FFFFFF'],
            ),
        ],
            __("Karbonat angidrid rangsiz, havodan 1.5 marta og'ir, yonishni qo'llamaydi. Suvda kuchsiz kislota hosil qiladi. Ohakli suvning loyqalanishi unga sifat reaksiyadir. O'simliklar fotosintezda undan foydalanadi."),
            [__('Nafas chiqarganda CO₂ borligini qanday isbotlaysiz?'), __("Yonayotgan magniyni nega CO₂ bilan o'chirib bo'lmaydi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function carbonates(): array
    {
        return self::reactionLab([
            'acid' => self::reaction(
                __('Kislota bilan'),
                'Na2CO3 + H2SO4 → Na2SO4 + H2O + CO2',
                __('Karbonatlarga sifat reaksiya: vishillab gaz chiqadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'gas' => '#DCE6FF'],
            ),
            'lime' => self::reaction(
                __('Ohaktoshni kuydirish'),
                'CaCO3 → CaO + CO2',
                __('Qurilish ohagi shunday olinadi.'),
                ['solid' => ['#F4F4F0', '#E0DACB', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                '900 °C',
            ),
            'soda' => self::reaction(
                __('Choy sodasi'),
                '2NaHCO3 → Na2CO3 + CO2 + H2O',
                __("Pechda gaz chiqib, xamir g'ovak bo'ladi."),
                ['solid' => ['#FFFFFF', '#F2F2F2', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'cave' => self::reaction(
                __("Stalaktit o'sishi"),
                'Ca(HCO3)2 → CaCO3 + CO2 + H2O',
                __("Tomchidan suv bug'lanib, tosh o'sadi; choynakdagi quyqa ham shu."),
                ['liquid' => ['#9CC4F5', '#DDE6F0'], 'sediment' => '#EFE6D2', 'gas' => '#DCE6FF'],
            ),
        ],
            __('Karbonat kislota beqaror, faqat eritmada bor. Uning tuzlari — karbonat va gidrokarbonatlar kislotadan vishillaydi. Qizdirilganda ohaktosh oksidga, choy sodasi esa kalsinatsiyalangan sodaga aylanadi.'),
            [__("Stalaktit qaysi reaksiya natijasida o'sadi?"), __('Xamirga nega soda solinadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function silicon(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Qumdan olinishi'),
                'SiO2 + 2Mg → Si + 2MgO',
                __("Laboratoriyada qum magniy bilan qaytariladi, jigarrang kremniy hosil bo'ladi."),
                ['solid' => ['#D9C08A', '#5A4636', 1], 'fire' => '#FFE9B0', 'heat' => true],
                't°',
            ),
            'coke' => self::reaction(
                __('Sanoatda'),
                'SiO2 + 2C → Si + 2CO',
                __('Elektr pechda koks bilan.'),
                ['solid' => ['#8A7A5A', '#6E7688', 0.8], 'fire' => '#FF9F3C', 'heat' => true],
                '2000 °C',
            ),
            'o2' => self::reaction(
                __('Kislorod bilan'),
                'Si + O2 → SiO2',
                __("Kremniy sirtidagi yupqa oksid pardasi chipda izolator bo'ladi."),
                ['solid' => ['#6E7688', '#F2F2EE', 1.1], 'heat' => true],
                't°',
            ),
            'naoh' => self::reaction(
                __("Ishqor ta'sirida"),
                'Si + 2NaOH + H2O → Na2SiO3 + 2H2',
                __('Kremniy ishqorda erib, vodorod chiqaradi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#6E7688', '#6E7688', 0.1], 'gas' => '#EEF2FF'],
            ),
            'hf' => self::reaction(
                __("Shishani o'yish"),
                'SiO2 + 4HF → SiF4 + 2H2O',
                __('Ftorid kislota shishani yemiradi, naqshlar shunday tushiriladi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#D9C08A', '#D9C08A', 0.2], 'gas' => '#DCE6FF'],
            ),
        ],
            __("Kremniy yer qobig'ida kisloroddan keyin ikkinchi o'rinda. Tabiatda qum SiO₂ va silikatlar ko'rinishida uchraydi. Sof kremniy yarimo'tkazgich: chip va quyosh panellari undan qilinadi."),
            [__('Shisha idishda nega ftorid kislota saqlanmaydi?'), __('CO₂ gaz, SiO₂ esa qattiq. Sababi nimada?')]
        );
    }

    /**
     * @return Lab
     */
    private static function silicates(): array
    {
        return self::reactionLab([
            'acid' => self::reaction(
                __('Kislota bilan'),
                'Na2SiO3 + 2HCl → H2SiO3 + 2NaCl',
                __('Suyuq shisha bir zumda ivib qoladi.'),
                ['liquid' => ['#9CC4F5', '#E3E8F0'], 'sediment' => '#EDF1F7'],
            ),
            'co2' => self::reaction(
                __('Karbonat angidrid bilan'),
                'Na2SiO3 + CO2 + H2O → H2SiO3 + Na2CO3',
                __('Hatto kuchsiz karbonat kislota ham uni siqib chiqaradi.'),
                ['liquid' => ['#9CC4F5', '#E3E8F0'], 'sediment' => '#EDF1F7', 'gas' => '#DCE6FF'],
            ),
            'heat' => self::reaction(
                __('Qizdirish'),
                'H2SiO3 → SiO2 + H2O',
                __("Suvini yo'qotib, qattiq silikagelga aylanadi."),
                ['solid' => ['#DCE6F5', '#FFFFFF', 0.6], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'glass' => self::reaction(
                __('Natriy silikat olish'),
                'SiO2 + Na2CO3 → Na2SiO3 + CO2',
                __('Qum va soda suyuqlantiriladi — shishaning asosi.'),
                ['solid' => ['#D9C08A', '#BFE0D8', 0.9], 'heat' => true, 'fire' => '#FF9F3C'],
                't°',
            ),
        ],
            __("Silikat kislota suvda erimaydi, iviq holida cho'kadi va karbonat kislotadan ham kuchsiz. Qurigan iviq — silikagel, namni yutadi (poyabzal qutisidagi xaltachalar). Natriy silikat eritmasi — suyuq shisha."),
            [__('Karbonat angidrid silikat kislotani siqib chiqaradi. Bu nimani anglatadi?'), __('Silikagel nima uchun kerak?')]
        );
    }

    /**
     * @return Lab
     */
    private static function metalExtraction(): array
    {
        return self::reactionLab([
            'pyro' => self::reaction(
                __('Piro: rux'),
                'ZnO + C → Zn + CO',
                __('Oksid koks bilan qizdiriladi.'),
                ['solid' => ['#F2F2EE', '#A9B4D0', 0.8], 'fire' => '#FF9F3C', 'heat' => true],
                '1000 °C',
            ),
            'thermite' => self::reaction(
                __('Alyuminotermiya'),
                '2Al + Fe2O3 → 2Fe + Al2O3',
                __('Shunchalik issiqlik chiqadiki, temir suyuq holda oqadi: relslar shunday payvandlanadi.'),
                ['solid' => ['#A8451F', '#FFB45A', 0.9], 'fire' => '#FFE27A', 'smoke' => '#DCE6FF'],
            ),
            'hydro' => self::reaction(
                __('Gidro: mis'),
                'Fe + CuSO4 → FeSO4 + Cu',
                __("Mis eritmadan temir yordamida cho'ktiriladi."),
                ['liquid' => ['#2F7BFF', '#A9DB98'], 'solid' => ['#8E97AB', '#C8703A', 1.1]],
            ),
            'electro' => self::reaction(
                __('Elektro: alyuminiy'),
                '2Al2O3 → 4Al + 3O2',
                __("Kriolitda suyultirilgan oksiddan tok o'tkaziladi."),
                ['liquid' => ['#FF9A4A', '#FFB878'], 'gas' => '#FFD9B0', 'sediment' => '#D5DBE8'],
                __('elektr toki, 950 °C'),
            ),
        ],
            __('Pirometallurgiyada ruda yuqori haroratda uglerod yoki is gazi bilan qaytariladi. Gidrometallurgiyada metall tuz eritmasidan siqib chiqariladi. Eng faol metallar (natriy, alyuminiy) faqat suyuqlanma elektrolizi bilan olinadi.'),
            [__("Alyuminiyni nega ko'mir bilan qaytarishmaydi?"), __('Olmaliqda mis qaysi usullar bilan olinadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function sodiumPotassium(): array
    {
        return self::reactionLab([
            'burn' => self::reaction(
                __('Natriy yonishi'),
                '2Na + O2 → Na2O2',
                __('Sariq alanga, och sariq peroksid qoladi.'),
                ['solid' => ['#C9CED9', '#F2EBC0', 1], 'fire' => '#FFD02E'],
            ),
            'k' => self::reaction(
                __('Kaliy va suv'),
                '2K + 2H2O → 2KOH + H2',
                __('Shunchalik kuchliki, vodorod darrov binafsha alanga bilan yonadi.'),
                ['liquid' => ['#DCE8F7', '#F0509A'], 'gas' => '#EEF2FF', 'fire' => '#B88CFF'],
            ),
            'naoh' => self::reaction(
                __('Ishqor va CO₂'),
                '2NaOH + CO2 → Na2CO3 + H2O',
                __('Ochiq qolgan ishqor havodagi gazni yutib, sodaga aylanadi.'),
                ['solid' => ['#FFFFFF', '#EDEDE6', 1.1], 'air' => ['#5A6EA8', '#26345C']],
            ),
            'peroxide' => self::reaction(
                __('Peroksid va CO₂'),
                '2Na2O2 + 2CO2 → 2Na2CO3 + O2',
                __("Suvosti kemalarida havoni kislorod bilan to'ldiradi."),
                ['solid' => ['#F2EBC0', '#FFFFFF', 1], 'air' => ['#5A6EA8', '#3A5A9E']],
            ),
        ],
            __("Natriy va kaliy pichoq bilan kesiladi, havoda tez oksidlanadi, shuning uchun kerosin ostida saqlanadi. Gidroksidlari — ishqorlar. Osh tuzi, soda, kaliyli o'g'itlar ularning eng muhim tuzlaridir."),
            [__("Natriy havoda yonganda oksid emas, peroksid hosil bo'ladi. Formulasini solishtiring."), __('Tyubegatanda qaysi tuz qazib olinadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function magnesiumCalcium(): array
    {
        return self::reactionLab([
            'mg' => self::reaction(
                __('Magniy yonishi'),
                '2Mg + O2 → 2MgO',
                __("Ko'zni qamashtiruvchi alanga: mash'ala va feyerverklarda ishlatiladi."),
                ['solid' => ['#B9C0CF', '#FFFFFF', 0.8], 'fire' => '#F5F8FF', 'smoke' => '#FFFFFF'],
            ),
            'steam' => self::reaction(
                __("Magniy va suv bug'i"),
                'Mg + H2O → MgO + H2',
                __("Sovuq suvda sekin, bug'da esa yonib reaksiyaga kirishadi."),
                ['solid' => ['#B9C0CF', '#FFFFFF', 1], 'fire' => '#F5F8FF', 'air' => ['#7A8FC0', '#26345C']],
                't°',
            ),
            'slake' => self::reaction(
                __("Ohakni so'ndirish"),
                'CaO + H2O → Ca(OH)2',
                __('Aralashma qaynab ketadigan darajada qiziydi.'),
                ['liquid' => ['#9CC4F5', '#EEF1F5'], 'solid' => ['#E8E4DA', '#FFFFFF', 0.5], 'smoke' => '#FFFFFF'],
            ),
            'harden' => self::reaction(
                __('Ohak qotishi'),
                'Ca(OH)2 + CO2 → CaCO3 + H2O',
                __('Suvoq havodagi gazni yutib toshga aylanadi.'),
                ['solid' => ['#F7F7F2', '#DAD5C6', 1], 'air' => ['#5A6EA8', '#26345C']],
            ),
        ],
            __("Magniy havoda oq alanga bilan yonadi, xlorofill tarkibida bor. Kalsiy suyak va tishlarda bo'ladi. Ohaktoshdan so'ndirilmagan, undan so'ndirilgan ohak olinadi, u havoda CO₂ bilan qotib, yana ohaktoshga aylanadi."),
            [__("Ohak aylanishini uch reaksiya bilan ko'rsating."), __("Devor suvog'i nega asta-sekin qotadi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function aluminiumLab(): array
    {
        return self::reactionLab([
            'o2' => self::reaction(
                __('Kislorod bilan'),
                '4Al + 3O2 → 2Al2O3',
                __("Alyuminiy kukuni ko'zni qamashtirib yonadi."),
                ['solid' => ['#C6D0E6', '#FFFFFF', 1], 'fire' => '#F5F8FF'],
            ),
            'i2' => self::reaction(
                __('Yod bilan'),
                '2Al + 3I2 → 2AlI3',
                __("Bir tomchi suv reaksiyani boshlaydi, binafsha bug' ko'tariladi."),
                ['solid' => ['#6A6478', '#E9DDC8', 1], 'fire' => '#C08CFF', 'smoke' => '#9A3FD0'],
                'H2O',
            ),
            'acid' => self::reaction(
                __('Kislota bilan'),
                '2Al + 6HCl → 2AlCl3 + 3H2',
                __('Avval parda eriydi, keyin vodorod shiddat bilan chiqadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#C6D0E6', '#C6D0E6', 0.1], 'gas' => '#EEF2FF'],
            ),
            'base' => self::reaction(
                __("Ishqor ta'sirida"),
                '2Al + 2NaOH + 6H2O → 2NaAl(OH)4 + 3H2',
                __("Boshqa ko'p metallardan farqli, ishqorda ham eriydi."),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#C6D0E6', '#C6D0E6', 0.1], 'gas' => '#EEF2FF'],
            ),
        ],
            __("Alyuminiy yengil, tok va issiqlikni yaxshi o'tkazadi. Sirtidagi mustahkam oksid parda uni havodan himoya qiladi. Parda olib tashlansa, suv, kislota va ishqor bilan shiddatli reaksiyaga kirishadi."),
            [__('Alyuminiy qozonda nega kislotali ovqat saqlanmaydi?'), __('Yod bilan reaksiyada suv qanday vazifani bajaradi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function amphoteric(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __("Cho'kma olish"),
                'AlCl3 + 3NaOH → Al(OH)3 + 3NaCl',
                __("Ishqor tomchilab qo'shilsa, oq iviq cho'kma tushadi."),
                ['liquid' => ['#9CC4F5', '#E1E9F5'], 'sediment' => '#F2F5FA'],
            ),
            'acid' => self::reaction(
                __('Kislotada erishi'),
                'Al(OH)3 + 3HCl → AlCl3 + 3H2O',
                __('Bu yerda u asos.'),
                ['liquid' => ['#E1E9F5', '#9CC4F5'], 'solid' => ['#F2F5FA', '#F2F5FA', 0]],
            ),
            'base' => self::reaction(
                __('Ishqorda erishi'),
                'Al(OH)3 + NaOH → NaAl(OH)4',
                __("Bu yerda u kislota: kompleks tuz hosil bo'ladi."),
                ['liquid' => ['#E1E9F5', '#9CC4F5'], 'solid' => ['#F2F5FA', '#F2F5FA', 0]],
            ),
            'heat' => self::reaction(
                __('Qizdirish'),
                '2Al(OH)3 → Al2O3 + 3H2O',
                __('Alyuminiy oksid — korund, yoqut va sapfirning asosi.'),
                ['solid' => ['#F2F5FA', '#FFFFFF', 0.6], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
        ],
            __("Amfoter modda kislota bilan asosdek, ishqor bilan kislotadek ta'sirlashadi. Alyuminiy, rux va xrom (III) gidroksidlari shunday. Shuning uchun ularni cho'ktirishda ishqorni ortiqcha qo'shib bo'lmaydi."),
            [__("Cho'kmani olish uchun ishqor o'rniga nega ammiak eritmasi qulay?"), __('Fe(OH)₃ va Al(OH)₃ ni ishqor yordamida qanday ajratasiz?')]
        );
    }

    /**
     * @return Lab
     */
    private static function ironLab(): array
    {
        return self::reactionLab([
            's' => self::reaction(
                __('Oltingugurt bilan'),
                'Fe + S → FeS',
                __('Aralashma qizib, magnitga tortilmaydigan qora modda qoladi.'),
                ['solid' => ['#C7B45A', '#3A3630', 1], 'fire' => '#FF8A3C', 'heat' => true],
                't°',
            ),
            'cl' => self::reaction(
                __('Xlor bilan'),
                '2Fe + 3Cl2 → 2FeCl3',
                __("Qo'ng'ir tutun — temir (III) xlorid."),
                ['solid' => ['#9AA3B5', '#8A4A22', 1], 'air' => ['#B9D84A', '#7A4A2A'], 'fire' => '#FF9F3C', 'smoke' => '#A8683A'],
            ),
            'acid' => self::reaction(
                __('Kislota bilan'),
                'Fe + 2HCl → FeCl2 + H2',
                __('Och yashil eritma — Fe²⁺ ionlari.'),
                ['liquid' => ['#9CC4F5', '#A9DB98'], 'solid' => ['#9AA3B5', '#9AA3B5', 0.2], 'gas' => '#EEF2FF'],
            ),
            'steam' => self::reaction(
                __("Suv bug'i bilan"),
                '3Fe + 4H2O → Fe3O4 + 4H2',
                __("Cho'g'langan temir bug'dan vodorodni siqib chiqaradi."),
                ['solid' => ['#FF7A3C', '#2A2B33', 1], 'heat' => true, 'air' => ['#7A8FC0', '#26345C']],
                '700 °C',
            ),
        ],
            __("Temir atomida 26 elektron bor: 2, 8, 14, 2. U avval tashqi ikki elektronini, keyin d-pog'onachadan yana bittasini beradi. Xlor Fe³⁺, kislota va oltingugurt Fe²⁺ hosil qiladi. Gemoglobin tarkibida temir bor."),
            [__('Xlor va xlorid kislota bilan mahsulotlar nega har xil?'), __('Temir kuyindisi Fe₃O₄ da temirning darajalari qanday?')]
        );
    }

    /**
     * @return Lab
     */
    private static function ironIons(): array
    {
        return self::reactionLab([
            'fe2' => self::reaction(
                __('Fe²⁺ + ishqor'),
                'FeSO4 + 2NaOH → Fe(OH)2 + Na2SO4',
                __("Och yashil cho'kma."),
                ['liquid' => ['#A9DB98', '#D6E8D2'], 'sediment' => '#7FB88A'],
            ),
            'fe3' => self::reaction(
                __('Fe³⁺ + ishqor'),
                'FeCl3 + 3NaOH → Fe(OH)3 + 3NaCl',
                __("Qo'ng'ir cho'kma."),
                ['liquid' => ['#E0A040', '#E9DCC4'], 'sediment' => '#9C4A1E'],
            ),
            'air' => self::reaction(
                __('Havoda oksidlanish'),
                '4Fe(OH)2 + O2 + 2H2O → 4Fe(OH)3',
                __("Yashil cho'kma sirtidan boshlab qo'ng'irlashadi."),
                ['solid' => ['#7FB88A', '#9C4A1E', 1.1], 'liquid' => ['#D6E8D2', '#E9DCC4']],
            ),
            'scn' => self::reaction(
                __('Fe³⁺ + rodanid'),
                'FeCl3 + 3KSCN ⇄ Fe(SCN)3 + 3KCl',
                __('Eritma qon rangiga kiradi.'),
                ['liquid' => ['#E0A040', '#A80F1E']],
            ),
        ],
            __("Fe²⁺ ishqor bilan och yashil, Fe³⁺ esa qo'ng'ir cho'kma beradi. Yashil cho'kma havoda asta qo'ng'irlashadi, chunki Fe²⁺ oson oksidlanadi. Fe³⁺ ni rodanid ioni qon-qizil rang bilan aniqlaydi."),
            [__("Noma'lum temir tuzi eritmasida qaysi ion borligini aniqlash rejasini tuzing."), __("Quduq suvi nega tursa qo'ng'irlashadi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function copperZincChrome(): array
    {
        return self::reactionLab([
            'cu' => self::reaction(
                __('Mis oksidlanishi'),
                '2Cu + O2 + H2O + CO2 → (CuOH)2CO3',
                __("Mis haykallar yillar o'tib yashil patina bilan qoplanadi."),
                ['solid' => ['#C8703A', '#4FA88A', 1]],
            ),
            'zn' => self::reaction(
                __('Rux gidroksid ishqorda'),
                'Zn(OH)2 + 2NaOH → Na2Zn(OH)4',
                __("Amfoter: oq cho'kma eriydi."),
                ['liquid' => ['#E1E9F5', '#9CC4F5'], 'solid' => ['#F2F5FA', '#F2F5FA', 0]],
            ),
            'cr' => self::reaction(
                __('Xromat va kislota'),
                '2K2CrO4 + H2SO4 → K2Cr2O7 + K2SO4 + H2O',
                __("Sariq eritma to'q sariq rangga o'tadi."),
                ['liquid' => ['#F2D93B', '#F07A1E']],
            ),
            'cr3' => self::reaction(
                __('Xrom olish'),
                'Cr2O3 + 2Al → 2Cr + Al2O3',
                __('Alyuminotermiya: yashil oksiddan yaltiroq xrom.'),
                ['solid' => ['#3F7A4A', '#D5DBE8', 0.9], 'fire' => '#FFE27A'],
                't°',
            ),
        ],
            __("Mis kam faol: suyultirilgan kislotadan vodorodni siqib chiqarmaydi. Rux va xrom (III) gidroksidlari amfoter. Xrom +6 birikmalari kuchli oksidlovchi: xromat sariq, bixromat to'q sariq."),
            [__("Muhit o'zgarganda xromat rangi qanday o'zgaradi?"), __("Mis tomlar nega yashil bo'lib qoladi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function methane(): array
    {
        return self::reactionLab([
            'burn' => self::reaction(
                __('Yonishi'),
                'CH4 + 2O2 → CO2 + 2H2O',
                __("Ko'k alanga — to'liq yonish belgisi."),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#4E9BFF'],
            ),
            'cl' => self::reaction(
                __('Xlorlash'),
                'CH4 + Cl2 → CH3Cl + HCl',
                __("Yorug'likda bitta vodorod o'rnini xlor oladi."),
                ['air' => ['#A8C850', '#3A4468']],
                __("yorug'lik"),
            ),
            'acet' => self::reaction(
                __('Atsetilen olish'),
                '2CH4 → C2H2 + 3H2',
                __('1500 °C da qisqa vaqt qizdirib, tez sovitiladi.'),
                ['air' => ['#26345C', '#4A4060'], 'heat' => true],
                '1500 °C',
            ),
            'split' => self::reaction(
                __("To'liq parchalanish"),
                'CH4 → C + 2H2',
                __("Qurum — bo'yoq va shina uchun, vodorod — sintez uchun."),
                ['air' => ['#26345C', '#2A2C38'], 'solid' => ['#3A3E50', '#17181D', 1.3], 'heat' => true, 'smoke' => '#33353F'],
                '1000 °C',
            ),
        ],
            __("Metan CH₄ — tetraedr shaklidagi eng oddiy uglevodorod. Faqat bitta (oddiy) bog'lari bor, shuning uchun birikish emas, o'rin olish reaksiyasiga kirishadi. Havo bilan aralashmasi portlaydi."),
            [__('Uyda gaz hidi sezilsa nima qilish kerak?'), __("Xlorlash nega o'rin olish reaksiyasi hisoblanadi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function ethylene(): array
    {
        return self::reactionLab([
            'br' => self::reaction(
                __('Bromli suv'),
                'CH2=CH2 + Br2 → CH2Br-CH2Br',
                __("Qo'ng'ir rang yo'qoladi — qo'shbog'ga sifat reaksiya."),
                ['liquid' => ['#C8642A', '#E9EEF5'], 'gas' => '#DCE6FF'],
            ),
            'h2' => self::reaction(
                __('Vodorod bilan'),
                'CH2=CH2 + H2 → CH3-CH3',
                __("Etilen to'yinib etanga aylanadi."),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Ni, t°',
            ),
            'h2o' => self::reaction(
                __('Suv bilan'),
                'CH2=CH2 + H2O → C2H5OH',
                __('Texnik spirt shunday olinadi.'),
                ['liquid' => ['#9CC4F5', '#DDE9FA'], 'gas' => '#DCE6FF'],
                'H3PO4, t°',
            ),
            'poly' => self::reaction(
                __('Polimerlanish'),
                '3CH2=CH2 → (C2H4)3',
                __("Minglab molekula ulanib polietilen bo'ladi; bu yerda uchtasi ko'rsatilgan."),
                ['air' => ['#26345C', '#26345C'], 'solid' => ['#5A6EA8', '#EEF2FA', 1.4]],
                'p, t°',
                'nCH2=CH2 → (-CH2-CH2-)n',
            ),
        ],
            __("Etilenda C=C qo'shbog' bor. Undagi π-bog' kuchsizroq, oson uziladi, shuning uchun etilen birikish reaksiyalariga kirishadi. Undan spirt va polietilen olinadi, mevalarni ham pishiradi."),
            [__('Bromli suv rangsizlansa, bu nimani bildiradi?'), __('Etan bromli suvni rangsizlantiradimi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function aceticAcid(): array
    {
        return self::reactionLab([
            'ald' => self::reaction(
                __('Spirtdan aldegid'),
                'C2H5OH + CuO → CH3CHO + Cu + H2O',
                __('Qoraygan mis sim spirtda yana qizaradi, olma hidi keladi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'solid' => ['#1F2026', '#C8703A', 1]],
                't°',
            ),
            'acid' => self::reaction(
                __('Aldegiddan kislota'),
                '2CH3CHO + O2 → 2CH3COOH',
                __('Aldegid oson oksidlanadi.'),
                ['liquid' => ['#DDE9FA', '#E9E6D2']],
                __('katalizator'),
            ),
            'soda' => self::reaction(
                __('Soda bilan'),
                'CH3COOH + NaHCO3 → CH3COONa + H2O + CO2',
                __('Karbonat angidrid vishillab chiqadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#FFFFFF', '#FFFFFF', 0.1], 'gas' => '#DCE6FF'],
            ),
            'mg' => self::reaction(
                __('Magniy bilan'),
                'Mg + 2CH3COOH → Mg(CH3COO)2 + H2',
                __('Xlorid kislotadagidan sekinroq boradi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#C6CDDC', '#C6CDDC', 0.2], 'gas' => '#EEF2FF'],
            ),
        ],
            __('Aldegidlarda −CHO, karbon kislotalarda −COOH guruhi bor. Sirka kislota kuchsiz kislota, lekin metall, asos va karbonatlar bilan boshqa kislotalar kabi reaksiyaga kirishadi. Oshxonadagi sirka uning 6–9% li eritmasi.'),
            [__('Choy sodasi va sirka aralashsa nega vishillaydi?'), __('Vino ochiq qolsa nega achiydi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function householdChemistry(): array
    {
        return self::reactionLab([
            'antacid' => self::reaction(
                __('Antatsid'),
                'Mg(OH)2 + 2HCl → MgCl2 + 2H2O',
                __('Oshqozon kislotasi gazsiz neytrallanadi.'),
                ['liquid' => ['#E8505B', '#C9B0E0'], 'solid' => ['#F7F7F7', '#F7F7F7', 0.1]],
            ),
            'peroxide' => self::reaction(
                __('Yarani tozalash'),
                '2H2O2 → 2H2O + O2',
                __("Qondagi ferment peroksidni ko'piklantiradi, kislorod mikroblarni o'ldiradi."),
                ['liquid' => ['#DCE8F7', '#F2F6FC'], 'gas' => '#FFFFFF'],
                __('ferment'),
            ),
            'scale' => self::reaction(
                __('Quyqani eritish'),
                'CaCO3 + 2CH3COOH → Ca(CH3COO)2 + H2O + CO2',
                __('Sirka choynakdagi quyqani eritadi.'),
                ['liquid' => ['#9CC4F5', '#9CC4F5'], 'solid' => ['#E6DFCB', '#E6DFCB', 0.1], 'gas' => '#DCE6FF'],
            ),
            'danger' => self::reaction(
                __('Xavfli aralashma!'),
                'NaClO + 2HCl → NaCl + Cl2 + H2O',
                __('Oqartirgich va kislotali vosita: zaharli xlor chiqadi. Buni hech qachon qilmang.'),
                ['liquid' => ['#9CC4F5', '#D6E3A8'], 'gas' => '#B9D84A'],
            ),
        ],
            __("Uydagi ko'p ishlar kimyoviy reaksiyadir. Antatsid oshqozondagi ortiqcha kislotani neytrallaydi, vodorod peroksid yarani zararsizlantiradi, limon kislota quyqani eritadi. Xlorli oqartirgichni kislotali vosita bilan aralashtirish mumkin emas: zaharli xlor chiqadi."),
            [
                __("Dori va tozalash vositalarini nega o'zboshimchalik bilan aralashtirib bo'lmaydi?"),
                __("Antatsid qabul qilganda nega qorinda gaz paydo bo'lishi mumkin?"),
            ]
        );
    }

    /**
     * @return Lab
     */
    private static function alkaneSynthesis(): array
    {
        return self::reactionLab([
            'wurtz' => self::reaction(
                __('Vyurs reaksiyasi'),
                '2CH3Cl + 2Na → C2H6 + 2NaCl',
                __('Ikki radikal birikib, zanjir uzayadi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'solid' => ['#C9CED9', '#FFFFFF', 0.8], 'gas' => '#DCE6FF'],
            ),
            'acetate' => self::reaction(
                __('Natriy atsetatdan'),
                'CH3COONa + NaOH → CH4 + Na2CO3',
                __('Quruq tuz ishqor bilan qizdiriladi.'),
                ['solid' => ['#FFFFFF', '#F0F0EA', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
            'carbide' => self::reaction(
                __('Alyuminiy karbiddan'),
                'Al4C3 + 12H2O → 4Al(OH)3 + 3CH4',
                __('Karbid suvda parchalanib toza metan chiqaradi.'),
                ['liquid' => ['#9CC4F5', '#E1E9F5'], 'solid' => ['#C9A84A', '#F2F5FA', 0.8], 'gas' => '#DCE6FF'],
            ),
            'h2' => self::reaction(
                __('Gidrogenlash'),
                'C3H6 + H2 → C3H8',
                __('Propendan propan.'),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Ni, t°',
            ),
        ],
            __('Sanoatda alkanlar neft va tabiiy gazdan ajratiladi. Laboratoriyada Vyurs reaksiyasi uglerod zanjirini ikki barobar uzaytiradi, natriy atsetatdan esa metan olinadi. Alkenlarni gidrogenlash ham alkan beradi.'),
            [__('Vyurs reaksiyasida C₂H₅Br dan qaysi alkan chiqadi?'), __("Metanni nega suv ostida yig'ish mumkin?")]
        );
    }

    /**
     * @return Lab
     */
    private static function alkaneReactions(): array
    {
        return self::reactionLab([
            'cl' => self::reaction(
                __('Xlorlash'),
                'C2H6 + Cl2 → C2H5Cl + HCl',
                __('Nur xlor molekulasini ikki radikalga ajratadi.'),
                ['air' => ['#A8C850', '#3A4468']],
                __("yorug'lik"),
            ),
            'no2' => self::reaction(
                __('Nitrolash'),
                'CH4 + HNO3 → CH3NO2 + H2O',
                __('Konovalov reaksiyasi: suyultirilgan kislota, 140 °C, bosim.'),
                ['liquid' => ['#9CC4F5', '#F0E6B8'], 'heat' => true],
                '140 °C, p',
            ),
            'burn' => self::reaction(
                __('Yonish'),
                'C3H8 + 5O2 → 3CO2 + 4H2O',
                __('Propan — ballondagi gazning asosi.'),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#4E9BFF'],
            ),
            'crack' => self::reaction(
                __('Kreking'),
                'C6H14 → C3H8 + C3H6',
                __("Uzun zanjir o'rtasidan uziladi: alkan va alken."),
                ['liquid' => ['#8A6A3A', '#C9B070'], 'gas' => '#DCE6FF', 'heat' => true],
                '500 °C',
            ),
            'dehydro' => self::reaction(
                __('Degidrogenlash'),
                'C2H6 → C2H4 + H2',
                __("Vodorod uzilib, qo'shbog' paydo bo'ladi."),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Ni, 500 °C',
            ),
        ],
            __("Alkanlar mustahkam σ-bog'lar tufayli sust, birikish reaksiyasiga kirishmaydi. Yorug'likda radikal mexanizm bilan galogenlanadi, yuqori haroratda C–C bog'lari uziladi (kreking): og'ir neftdan benzin shunday olinadi."),
            [__("Krekingda nega doim alken ham hosil bo'ladi?"), __("Metanni to'liq xlorlasak, oxirida nima chiqadi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function cycloalkanes(): array
    {
        return self::reactionLab([
            'open' => self::reaction(
                __('Halqa ochilishi: brom'),
                '(CH2)3 + Br2 → CH2Br-CH2-CH2Br',
                __('Uchburchak halqa ochilib, zanjirga aylanadi.'),
                ['liquid' => ['#C8642A', '#E9EEF5']],
            ),
            'h2' => self::reaction(
                __('Halqa ochilishi: vodorod'),
                '(CH2)3 + H2 → C3H8',
                __("Propan hosil bo'ladi."),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Ni, 80 °C',
            ),
            'benzene' => self::reaction(
                __('Siklogeksandan benzol'),
                '(CH2)6 → C6H6 + 3H2',
                __("Uch molekula vodorod uzilib, aromatik halqa hosil bo'ladi."),
                ['liquid' => ['#DDE9FA', '#E9E6D2'], 'gas' => '#EEF2FF', 'heat' => true],
                'Pt, 300 °C',
            ),
            'get' => self::reaction(
                __('Olinishi'),
                'CH2Br-CH2-CH2Br + Zn → (CH2)3 + ZnBr2',
                __('Rux ikki chetdagi bromni tortib oladi, zanjir halqaga yopiladi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'solid' => ['#A9B4D0', '#A9B4D0', 0.2], 'gas' => '#DCE6FF'],
            ),
        ],
            __("Siklopropanda burchak 60°, tetraedrda esa 109.5° bo'lishi kerak: halqa taranglashgan, shuning uchun birikish bilan ochiladi. Siklogeksan “kreslo” shaklida, taranglik yo'q va u alkanga o'xshab o'rin olish reaksiyasiga kirishadi."),
            [__('Siklopropan va propen bir xil formulaga ega. Ularni qanday farqlaysiz?'), __("Halqa kattalashsa taranglik qanday o'zgaradi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function alkeneSynthesis(): array
    {
        return self::reactionLab([
            'alcohol' => self::reaction(
                __('Spirtdan'),
                'C2H5OH → CH2=CH2 + H2O',
                __('Konsentrlangan sulfat kislota suvni tortib oladi.'),
                ['liquid' => ['#DDE9FA', '#8A7A6A'], 'gas' => '#DCE6FF', 'heat' => true],
                'H2SO4, 170 °C',
            ),
            'halo' => self::reaction(
                __('Galogenalkandan'),
                'C2H5Br + KOH → CH2=CH2 + KBr + H2O',
                __('Ishqorning spirtli eritmasi kerak.'),
                ['liquid' => ['#DDE9FA', '#E9EEF5'], 'gas' => '#DCE6FF', 'heat' => true],
                __('spirt, t°'),
            ),
            'zn' => self::reaction(
                __('Digalogenalkandan'),
                'CH2Br-CH2Br + Zn → CH2=CH2 + ZnBr2',
                __('Rux ikkala bromni oladi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'solid' => ['#A9B4D0', '#A9B4D0', 0.2], 'gas' => '#DCE6FF'],
            ),
            'dehydro' => self::reaction(
                __('Alkandan'),
                'C3H8 → C3H6 + H2',
                __('Sanoat usuli.'),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Cr2O3, 500 °C',
            ),
        ],
            __("Alkenlar qo'shni uglerodlardan ikki atom yoki guruh uzilganda hosil bo'ladi: spirtdan suv, galogenalkandan HBr, digalogenalkandan brom, alkandan vodorod. Zaysev qoidasi: vodorod kam vodorodli ugleroddan uziladi."),
            [__('Har reaksiyada qanday kichik molekula uzildi?'), __('Spirtni 140 °C da qizdirsak nima chiqadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function alkeneReactions(): array
    {
        return self::reactionLab([
            'mark' => self::reaction(
                __('Markovnikov: HBr'),
                'CH3-CH=CH2 + HBr → CH3-CHBr-CH3',
                __("Vodorod chetdagi CH₂ ga, brom o'rtadagi uglerodga boradi."),
                ['liquid' => ['#DDE9FA', '#E9EEF5'], 'gas' => '#DCE6FF'],
            ),
            'water' => self::reaction(
                __('Gidratlanish'),
                'CH3-CH=CH2 + H2O → (CH3)2CHOH',
                __("Propanol-2 hosil bo'ladi."),
                ['liquid' => ['#9CC4F5', '#DDE9FA'], 'gas' => '#DCE6FF'],
                'H^+, t°',
            ),
            'wagner' => self::reaction(
                __('Vagner reaksiyasi'),
                '3CH2=CH2 + 2KMnO4 + 4H2O → 3CH2OH-CH2OH + 2MnO2 + 2KOH',
                __("Binafsha rang yo'qolib, qo'ng'ir cho'kma tushadi."),
                ['liquid' => ['#8E1FB8', '#E6DCCB'], 'sediment' => '#5A3A22', 'gas' => '#DCE6FF'],
            ),
            'burn' => self::reaction(
                __('Yonish'),
                'C2H4 + 3O2 → 2CO2 + 2H2O',
                __('Alkanga qaraganda yorqinroq alanga.'),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#FFD15C'],
            ),
        ],
            __("Birikishda π-bog' uzilib, ikki yangi σ-bog' hosil bo'ladi. Markovnikov qoidasi: HX birikkanda vodorod ko'proq vodorodi bor uglerodga boradi. Kaliy permanganat (Vagner reaksiyasi) alkenni glikolga oksidlaydi."),
            [__('Propenga suv biriksa, qaysi spirt chiqadi?'), __("Ikki sifat reaksiyada rang qanday o'zgardi?")]
        );
    }

    /**
     * @return Lab
     */
    private static function dienes(): array
    {
        return self::reactionLab([
            'a14' => self::reaction(
                __('1,4-birikish'),
                'CH2=CH-CH=CH2 + Br2 → CH2Br-CH=CH-CH2Br',
                __("Brom ikki chetga, qo'shbog' o'rtaga."),
                ['liquid' => ['#C8642A', '#E9EEF5']],
            ),
            'a12' => self::reaction(
                __('1,2-birikish'),
                'CH2=CH-CH=CH2 + Br2 → CH2Br-CHBr-CH=CH2',
                __("Past haroratda ko'proq boradi."),
                ['liquid' => ['#C8642A', '#E9EEF5']],
                '−80 °C',
            ),
            'full' => self::reaction(
                __("To'liq gidrogenlash"),
                'CH2=CH-CH=CH2 + 2H2 → CH3-CH2-CH2-CH3',
                __("Butan hosil bo'ladi."),
                ['air' => ['#26345C', '#4056A0'], 'heat' => true],
                'Ni, t°',
            ),
            'lebedev' => self::reaction(
                __('Lebedev usuli'),
                '2C2H5OH → CH2=CH-CH=CH2 + H2 + 2H2O',
                __('Spirtdan divinil, undan sintetik kauchuk olingan.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'gas' => '#DCE6FF', 'heat' => true],
                'Al2O3, ZnO, 425 °C',
            ),
            'rubber' => self::reaction(
                __('Polimerlanish'),
                '2CH2=CH-CH=CH2 → (C4H6)2',
                __("1,4-birikish takrorlanib, kauchuk zanjiri o'sadi."),
                ['liquid' => ['#DDE9FA', '#E9D9B0'], 'sediment' => '#D9BF86'],
                'Na',
                'nCH2=CH-CH=CH2 → (-CH2-CH=CH-CH2-)n',
            ),
        ],
            __("Alkadiyenlarda ikkita qo'shbog' bor: yonma-yon (kumulyatsiyalangan), bitta oddiy bog' orqali (konyugirlangan) yoki uzoq (izolyatsiyalangan). Butadiyen-1,3 da elektronlar to'rt uglerodga yoyilgan, shuning uchun brom chetlarga birikib, o'rtada yangi qo'shbog' qoldiradi."),
            [__("1,4-birikishda qo'shbog' qayerga ko'chdi?"), __('Lebedev usulida kauchuk uchun xomashyo nima edi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function acetyleneReactions(): array
    {
        return self::reactionLab([
            'carbide' => self::reaction(
                __('Karbiddan'),
                'CaC2 + 2H2O → C2H2 + Ca(OH)2',
                __('Kulrang karbid suvda shiddat bilan gaz chiqaradi.'),
                ['liquid' => ['#9CC4F5', '#E6EBF2'], 'solid' => ['#7A7F8C', '#7A7F8C', 0.2], 'gas' => '#DCE6FF'],
            ),
            'kucherov' => self::reaction(
                __('Kucherov reaksiyasi'),
                'C2H2 + H2O → CH3CHO',
                __("Simob (II) tuzi katalizator bo'ladi."),
                ['liquid' => ['#9CC4F5', '#DDE9FA'], 'gas' => '#DCE6FF'],
                'Hg^2+, H^+',
            ),
            'trimer' => self::reaction(
                __('Trimerlanish'),
                '3C2H2 → C6H6',
                __('Uch molekula ulanib benzol halqasini hosil qiladi.'),
                ['air' => ['#26345C', '#4A4060'], 'heat' => true],
                __("faol ko'mir, 600 °C"),
            ),
            'br' => self::reaction(
                __('Brom bilan'),
                'CH≡CH + 2Br2 → CHBr2-CHBr2',
                __("Ikki bosqichda to'rtta brom birikadi."),
                ['liquid' => ['#C8642A', '#E9EEF5'], 'gas' => '#DCE6FF'],
            ),
            'burn' => self::reaction(
                __('Yonish'),
                '2C2H2 + 5O2 → 4CO2 + 2H2O',
                __('Metallni kesadigan va payvandlaydigan alanga.'),
                ['air' => ['#26345C', '#3A4A78'], 'fire' => '#DCEBFF'],
            ),
        ],
            __("Atsetilenda uchbog' bor: bitta σ va ikkita π. Ikki bosqichda birikadi. Kislorodda yonganda alanga 3000 °C ga yetadi, shuning uchun payvandlashda ishlatiladi. Kucherov reaksiyasida suv birikib, sirka aldegid hosil qiladi."),
            [__("Uch molekula atsetilendan qanday halqa hosil bo'ldi?"), __('Atsetilen nega etilenga qaraganda tutunli yonadi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function areneSynthesis(): array
    {
        return self::reactionLab([
            'hexane' => self::reaction(
                __('Geksandan'),
                'C6H14 → C6H6 + 4H2',
                __("Zanjir halqaga yopilib, to'rt molekula vodorod uziladi."),
                ['liquid' => ['#DDE9FA', '#E9E6D2'], 'gas' => '#EEF2FF', 'heat' => true],
                'Pt, 500 °C',
            ),
            'friedel' => self::reaction(
                __('Fridel–Krafts'),
                'C6H6 + CH3Cl → C6H5CH3 + HCl',
                __('Benzoldan toluol.'),
                ['liquid' => ['#E9E6D2', '#EADFB8'], 'gas' => '#FFFFFF'],
                'AlCl3',
            ),
            'ethyl' => self::reaction(
                __('Etilen bilan'),
                'C6H6 + CH2=CH2 → C6H5-C2H5',
                __('Etilbenzol — stirol uchun xomashyo.'),
                ['liquid' => ['#E9E6D2', '#EADFB8'], 'gas' => '#DCE6FF'],
                'AlCl3',
            ),
            'salt' => self::reaction(
                __('Benzoatdan'),
                'C6H5COONa + NaOH → C6H6 + Na2CO3',
                __('Laboratoriya usuli.'),
                ['solid' => ['#FFFFFF', '#F0F0EA', 0.8], 'heat' => true, 'smoke' => '#DCE6FF'],
                't°',
            ),
        ],
            __("Arenlar toshko'mir smolasi va neftni riforming qilishdan olinadi. Siklogeksan va geksanni degidrogenlab, atsetilenni trimerlab benzol, benzolni alkillab uning gomologlari olinadi."),
            [__("Nima uchun hamma reaksiyalarda aynan olti a'zoli halqa hosil bo'ladi?"), __('Fridel–Krafts reaksiyasida katalizator nima?')]
        );
    }

    /**
     * @return Lab
     */
    private static function areneReactions(): array
    {
        return self::reactionLab([
            'br' => self::reaction(
                __('Bromlash'),
                'C6H6 + Br2 → C6H5Br + HBr',
                __('Temir (III) bromid katalizatori kerak.'),
                ['liquid' => ['#C8642A', '#EADFB8'], 'gas' => '#FFFFFF'],
                'FeBr3',
            ),
            'no2' => self::reaction(
                __('Nitrolash'),
                'C6H6 + HNO3 → C6H5NO2 + H2O',
                __("Achchiq bodom hidli sarg'ish nitrobenzol."),
                ['liquid' => ['#E9E6D2', '#E8CF6A'], 'heat' => true],
                'H2SO4, 50 °C',
            ),
            'tnt' => self::reaction(
                __('Toluolni nitrolash'),
                'C6H5CH3 + 3HNO3 → C6H2(NO2)3CH3 + 3H2O',
                __("Metil guruhi 2, 4, 6-holatlarga yo'naltiradi."),
                ['liquid' => ['#E9E6D2', '#E8C04A']],
                'H2SO4',
            ),
            'h2' => self::reaction(
                __('Gidrogenlash'),
                'C6H6 + 3H2 → (CH2)6',
                __('Birikish qiyin: bosim va katalizator bilan.'),
                ['liquid' => ['#E9E6D2', '#DDE9FA'], 'heat' => true],
                'Ni, 200 °C, p',
            ),
            'cl2' => self::reaction(
                __('Nurda xlor birikishi'),
                'C6H6 + 3Cl2 → C6H6Cl6',
                __("Ultrabinafsha nurda aromatiklik yo'qoladi."),
                ['air' => ['#A8C850', '#3A4468']],
                'UV',
            ),
        ],
            __("Benzolda π-elektronlar halqa bo'ylab yoyilgan va juda barqaror, shuning uchun birikish emas, o'rin olish oson boradi. −CH₃, −OH, −NH₂ yangi guruhni orto- va para-, −NO₂, −COOH esa meta-holatga yo'naltiradi."),
            [__('Benzol bromli suvni nega rangsizlantirmaydi?'), __('Toluoldagi uch nitroguruh qaysi holatlarga bordi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function styrene(): array
    {
        return self::reactionLab([
            'get' => self::reaction(
                __('Olinishi'),
                'C6H5-C2H5 → C6H5-CH=CH2 + H2',
                __('Etilbenzoldan vodorod uziladi.'),
                ['liquid' => ['#EADFB8', '#E9E6D2'], 'gas' => '#EEF2FF', 'heat' => true],
                'Fe2O3, 600 °C',
            ),
            'br' => self::reaction(
                __('Bromli suv'),
                'C6H5-CH=CH2 + Br2 → C6H5-CHBr-CH2Br',
                __("Rang yo'qoladi — qo'shbog' bor."),
                ['liquid' => ['#C8642A', '#E9EEF5']],
            ),
            'poly' => self::reaction(
                __('Polimerlanish'),
                '2C6H5-CH=CH2 → (CH2CHC6H5)2',
                __('Zanjirda har ikkinchi uglerodda benzol halqasi osilib turadi.'),
                ['liquid' => ['#E9E6D2', '#F2F2F2'], 'sediment' => '#FFFFFF'],
                't°',
                'nC6H5-CH=CH2 → (-CH2-CH(C6H5)-)n',
            ),
        ],
            __("Stirolda aromatik halqa ham, C=C qo'shbog' ham bor. Qo'shbog' tufayli bromni biriktiradi va polimerlanib polistirolga aylanadi: penoplast, bir martalik idish va o'yinchoqlar shundan."),
            [__('Brom halqaga emas, nega yon zanjirga birikdi?'), __('Penoplast nega yengil?')]
        );
    }

    /**
     * @return Lab
     */
    private static function alcoholReactions(): array
    {
        return self::reactionLab([
            'na' => self::reaction(
                __('Natriy bilan'),
                '2C2H5OH + 2Na → 2C2H5ONa + H2',
                __('Suvdagidan tinchroq boradi.'),
                ['liquid' => ['#DDE9FA', '#E3ECF8'], 'solid' => ['#C9CED9', '#C9CED9', 0.1], 'gas' => '#EEF2FF'],
            ),
            'hbr' => self::reaction(
                __('Vodorod bromid bilan'),
                'C2H5OH + HBr → C2H5Br + H2O',
                __("−OH o'rnini brom egallaydi."),
                ['liquid' => ['#DDE9FA', '#E9E3D2'], 'heat' => true],
                'H2SO4, t°',
            ),
            'ether' => self::reaction(
                __('Oddiy efir'),
                '2C2H5OH → C2H5-O-C2H5 + H2O',
                __('Ikki molekula spirtdan bitta suv uziladi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'gas' => '#DCE6FF', 'heat' => true],
                'H2SO4, 140 °C',
            ),
            'sugar' => self::reaction(
                __('Achitish'),
                'C6H12O6 → 2C2H5OH + 2CO2',
                __('Xamirturush glukozani spirt va karbonat angidridga aylantiradi.'),
                ['liquid' => ['#E9D9A0', '#E3DDB8'], 'gas' => '#DCE6FF'],
                __('xamirturush'),
            ),
            'burn' => self::reaction(
                __('Yonish'),
                'C2H5OH + 3O2 → 2CO2 + 3H2O',
                __("Havorang, deyarli ko'rinmas alanga."),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'fire' => '#5AA0FF'],
            ),
        ],
            __("Spirtlarda −OH guruhidagi vodorod natriy bilan almashinadi, butun −OH esa galogenga almashinadi. 170 °C da alken, 140 °C da oddiy efir hosil bo'ladi. Birlamchi spirtlar aldegidga oksidlanadi."),
            [__("Harorat mahsulotni qanday o'zgartiradi?"), __('Etanolning organizmga zarari nimada?')]
        );
    }

    /**
     * @return Lab
     */
    private static function polyols(): array
    {
        return self::reactionLab([
            'cu' => self::reaction(
                __('Mis gidroksid bilan'),
                '2C3H5(OH)3 + Cu(OH)2 → Cu(C3H7O3)2 + 2H2O',
                __("Havorang cho'kma erib, to'q ko'k eritma bo'ladi."),
                ['liquid' => ['#CFE0F5', '#1F3FD8'], 'solid' => ['#3FA0E8', '#3FA0E8', 0]],
            ),
            'na' => self::reaction(
                __('Natriy bilan'),
                'CH2OH-CH2OH + 2Na → C2H4(ONa)2 + H2',
                __('Ikkala −OH ham reaksiyaga kirishadi.'),
                ['liquid' => ['#DDE9FA', '#E3ECF8'], 'solid' => ['#C9CED9', '#C9CED9', 0.1], 'gas' => '#EEF2FF'],
            ),
            'nitro' => self::reaction(
                __('Nitroglitserin'),
                'C3H5(OH)3 + 3HNO3 → C3H5(ONO2)3 + 3H2O',
                __('Yurak dorisi va dinamitning asosi.'),
                ['liquid' => ['#DDE9FA', '#F0E6B8']],
                'H2SO4',
            ),
            'get' => self::reaction(
                __('Glikol olinishi'),
                'CH2Br-CH2Br + 2NaOH → CH2OH-CH2OH + 2NaBr',
                __('Bromlar gidroksil guruhiga almashadi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'heat' => true],
                'H2O, t°',
            ),
        ],
            __("Etilenglikolda ikkita, glitserinda uchta −OH bor. Yonma-yon gidroksillar mis (II) gidroksid bilan to'q ko'k kompleks hosil qiladi — sifat reaksiya. Etilenglikol zaharli (antifriz), glitserin zararsiz (kosmetika)."),
            [__('Etanol mis gidroksidni eritadimi?'), __('Antifriz nega sovuqda muzlamaydi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function phenols(): array
    {
        return self::reactionLab([
            'naoh' => self::reaction(
                __("Ishqor ta'sirida"),
                'C6H5OH + NaOH → C6H5ONa + H2O',
                __('Loyqa aralashma tiniqlashadi.'),
                ['liquid' => ['#EDE6DC', '#DDE9FA']],
            ),
            'br' => self::reaction(
                __('Bromli suv'),
                'C6H5OH + 3Br2 → C6H2Br3OH + 3HBr',
                __("Oq cho'kma — tribromfenol: sifat reaksiya."),
                ['liquid' => ['#C8642A', '#E9EEF5'], 'sediment' => '#FFFFFF'],
            ),
            'fe' => self::reaction(
                __('Temir (III) xlorid'),
                '3C6H5OH + FeCl3 → Fe(C6H5O)3 + 3HCl',
                __("Binafsha rang paydo bo'ladi."),
                ['liquid' => ['#E0B860', '#5A2FA8']],
            ),
            'co2' => self::reaction(
                __('Fenolni ajratish'),
                'C6H5ONa + CO2 + H2O → C6H5OH + NaHCO3',
                __('Karbonat kislota fenoldan kuchliroq.'),
                ['liquid' => ['#DDE9FA', '#EDE6DC'], 'gas' => '#DCE6FF'],
            ),
        ],
            __("Fenolda −OH to'g'ridan to'g'ri benzol halqasiga ulangan. Shuning uchun u spirtdan farqli ishqor bilan ham reaksiyaga kirishadi, halqasi esa bromni katalizatorsiz biriktiradi. Fenol zaharli, terini kuydiradi."),
            [__('Fenol va etanolni qanday farqlaysiz?'), __('Brom nega 2, 4, 6-holatlarga borgan?')]
        );
    }

    /**
     * @return Lab
     */
    private static function aldehydeReactions(): array
    {
        return self::reactionLab([
            'mirror' => self::reaction(
                __("Kumush ko'zgu"),
                'CH3CHO + Ag2O → CH3COOH + 2Ag',
                __('Idish devori yaltiroq kumush bilan qoplanadi.'),
                ['liquid' => ['#DCE8F7', '#C9CFDC'], 'sediment' => '#E6EBF5', 'heat' => true],
                'NH3, t°',
            ),
            'cu' => self::reaction(
                __('Mis gidroksid bilan'),
                'CH3CHO + 2Cu(OH)2 → CH3COOH + Cu2O + 2H2O',
                __("Havorang avval sariq, so'ng g'isht-qizil cho'kma beradi."),
                ['liquid' => ['#5AA8E8', '#EBD0B8'], 'sediment' => '#C23A1E', 'heat' => true],
                't°',
            ),
            'h2' => self::reaction(
                __('Vodorod bilan'),
                'CH3CHO + H2 → C2H5OH',
                __('Aldegid spirtga qaytariladi.'),
                ['liquid' => ['#DDE9FA', '#DDE9FA'], 'gas' => '#EEF2FF', 'heat' => true],
                'Ni, t°',
            ),
            'get' => self::reaction(
                __('Metanoldan olinishi'),
                '2CH3OH + O2 → 2HCHO + 2H2O',
                __('Formaldegid — formalin va smolalar uchun.'),
                ['air' => ['#26345C', '#4A5F9E'], 'heat' => true],
                'Cu, 500 °C',
            ),
        ],
            __("Aldegid guruhi oson oksidlanib kislotaga aylanadi: kumush oksidi metall kumushga, mis (II) gidroksid qizil Cu₂O ga qaytariladi. Vodorod birikkanda spirt hosil bo'ladi. Ketonlar kumush ko'zgu bermaydi."),
            [__('Atseton va propanalni qanday ajratasiz?'), __("Eski ko'zgular qanday tayyorlangan?")]
        );
    }

    /**
     * @return Lab
     */
    private static function carboxylicReactions(): array
    {
        return self::reactionLab([
            'naoh' => self::reaction(
                __('Asos bilan'),
                'CH3COOH + NaOH → CH3COONa + H2O',
                __("Natriy atsetat hosil bo'ladi."),
                ['liquid' => ['#F0509A', '#DDE9FA']],
            ),
            'cuo' => self::reaction(
                __('Oksid bilan'),
                '2CH3COOH + CuO → Cu(CH3COO)2 + H2O',
                __("Qora kukundan ko'k-yashil eritma."),
                ['liquid' => ['#DDE9FA', '#1F9FA8'], 'solid' => ['#1F2026', '#1F2026', 0.1], 'heat' => true],
                't°',
            ),
            'cl' => self::reaction(
                __('Xlorlash'),
                'CH3COOH + Cl2 → CH2ClCOOH + HCl',
                __("O'rin olish radikalda boradi."),
                ['liquid' => ['#D3E0A0', '#DDE9FA'], 'gas' => '#FFFFFF'],
                'P',
            ),
            'get' => self::reaction(
                __('Butandan olinishi'),
                '2C4H10 + 5O2 → 4CH3COOH + 2H2O',
                __('Sanoat usuli: katalitik oksidlash.'),
                ['liquid' => ['#DDE9FA', '#E9E6D2'], 'heat' => true],
                'Co^2+, t°, p',
            ),
            'formic' => self::reaction(
                __('Chumoli kislotasi'),
                'HCOOH + Ag2O → CO2 + H2O + 2Ag',
                __("Tarkibida aldegid guruhi ham bor: kumush ko'zgu beradi."),
                ['liquid' => ['#DCE8F7', '#C9CFDC'], 'sediment' => '#E6EBF5', 'gas' => '#DCE6FF'],
                'NH3, t°',
            ),
        ],
            __("Karboksil guruhida C=O bog'i O–H ni qutblaydi, shuning uchun vodorod oson uziladi. Kislotalar metall, oksid, asos va karbonat bilan tuz beradi. Radikaldagi vodorod xlorga almashsa, kislota kuchayadi."),
            [__('CH₂ClCOOH nega CH₃COOH dan kuchli?'), __("Sirka kislota olishning ikki yo'lini ayting.")]
        );
    }

    /**
     * @return Lab
     */
    private static function esterification(): array
    {
        return self::reactionLab([
            'ethyl' => self::reaction(
                __('Etilatsetat'),
                'CH3COOH + C2H5OH ⇄ CH3COOC2H5 + H2O',
                __('Suv ustida hidli yengil qatlam ajraladi.'),
                ['liquid' => ['#DDE9FA', '#F0E9C4'], 'heat' => true],
                'H2SO4, t°',
            ),
            'formate' => self::reaction(
                __('Etilformiat'),
                'HCOOH + C2H5OH ⇄ HCOOC2H5 + H2O',
                __('Rom hidi.'),
                ['liquid' => ['#DDE9FA', '#F0E2C4'], 'heat' => true],
                'H2SO4, t°',
            ),
            'hydro' => self::reaction(
                __('Ishqoriy gidroliz'),
                'CH3COOC2H5 + NaOH → CH3COONa + C2H5OH',
                __('Efir qatlami butunlay erib ketadi.'),
                ['liquid' => ['#F0E9C4', '#DDE9FA'], 'heat' => true],
                't°',
            ),
        ],
            __("Eterifikatsiya qaytar: kislotadan OH, spirtdan H uzilib suv hosil bo'ladi. Muvozanatni efir tomonga surish uchun suv yoki efir chiqarib turiladi. Ishqoriy gidroliz (sovunlanish) esa qaytmas."),
            [__("Le-Shatelye prinsipi bo'yicha efir unumini qanday oshirasiz?"), __('Ishqoriy gidroliz nega qaytmaydi?')]
        );
    }

    /**
     * @return Lab
     */
    private static function aniline(): array
    {
        return self::reactionLab([
            'zinin' => self::reaction(
                __('Qaytarish'),
                'C6H5NO2 + 3H2 → C6H5NH2 + 2H2O',
                __('Nitroguruh aminoguruhga aylanadi.'),
                ['liquid' => ['#E8CF6A', '#E9E0CC'], 'gas' => '#EEF2FF', 'heat' => true],
                'Fe, HCl',
            ),
            'hcl' => self::reaction(
                __('Kislota bilan'),
                'C6H5NH2 + HCl → C6H5NH3Cl',
                __('Suvda erimaydigan anilin eruvchan tuzga aylanadi.'),
                ['liquid' => ['#E9E0CC', '#DDE9FA']],
            ),
            'br' => self::reaction(
                __('Bromli suv'),
                'C6H5NH2 + 3Br2 → C6H2Br3NH2 + 3HBr',
                __("Oq cho'kma — tribromanilin."),
                ['liquid' => ['#C8642A', '#E9EEF5'], 'sediment' => '#FFFFFF'],
            ),
        ],
            __('N. N. Zinin 1842-yilda nitrobenzolni qaytarib anilin olgan. Anilin ammiakdan ancha kuchsiz asos: azotning juft elektroni halqaga tortilgan. Halqa esa faollashadi va bromlanadi.'),
            [__("Anilin nega lakmusni ko'kartirmaydi?"), __('Fenol va anilinning bromli suv bilan reaksiyalarini solishtiring.')]
        );
    }

    /**
     * @return Lab
     */
    private static function aminoAcids(): array
    {
        return self::reactionLab([
            'peptide' => self::reaction(
                __("Peptid bog'"),
                '2CH2(NH2)COOH → NH2CH2CO-NHCH2COOH + H2O',
                __('Ikki glitsindan dipeptid.'),
                ['liquid' => ['#DDE9FA', '#E9EEF5']],
                __('ferment'),
            ),
            'acid' => self::reaction(
                __('Kislota bilan'),
                'CH2(NH2)COOH + HCl → CH2(NH3Cl)COOH',
                __('Aminoguruh protonni biriktiradi.'),
                ['liquid' => ['#E8707A', '#EBC0CC']],
            ),
            'base' => self::reaction(
                __("Ishqor ta'sirida"),
                'CH2(NH2)COOH + NaOH → CH2(NH2)COONa + H2O',
                __('Karboksil guruhi tuz hosil qiladi.'),
                ['liquid' => ['#F0509A', '#DDE9FA']],
            ),
            'hydro' => self::reaction(
                __('Gidroliz'),
                'NH2CH2CO-NHCH2COOH + H2O → 2CH2(NH2)COOH',
                __("Hazm qilishda peptid bog'i uziladi."),
                ['liquid' => ['#E9EEF5', '#DDE9FA']],
                __('ferment'),
            ),
        ],
            __("Aminokislotada −NH₂ (asos) va −COOH (kislota) birga turadi, shuning uchun u amfoter. Ikki molekula suv ajratib, −CO−NH− peptid bog'i bilan ulanadi. Oqsillar yuzlab aminokislotalardan tuzilgan shunday zanjir."),
            [__("Peptid bog' hosil bo'lganda suvning atomlari qayerdan olindi?"), __("Oqsil hazm bo'lganda qaysi reaksiya boradi?")]
        );
    }
}
