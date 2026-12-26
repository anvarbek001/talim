<?php

namespace App\Support\Labs;

/**
 * Kimyo fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait ChemistryLabs
{
    /**
     * @return Lab
     */
    private static function chemicalBond(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['h2' => 'H₂', 'cl2' => 'Cl₂', 'n2' => 'N₂', 'hcl' => 'HCl', 'h2o' => 'H₂O', 'nacl' => 'NaCl', 'cu' => 'Cu'], 'h2'),
                self::range('approach', __('Atomlarni yaqinlashtirish'), 0, 100, 1, 0, '%', ['substance' => ['h2', 'cl2', 'n2', 'hcl', 'h2o', 'nacl']]),
                self::toggle('auto', __("O'zi yaqinlashsin"), true),
            ],
            'readouts' => [
                'type' => __("Bog'lanish turi"),
                'difference' => __('Elektrmanfiylik farqi'),
                'pairs' => __('Umumiy elektron juftlar'),
            ],
            'labels' => [
                'nonpolar' => __('Qutbsiz kovalent'), 'polar' => __('Qutbli kovalent'),
                'ionic' => __('Ionli'), 'metallic' => __('Metall'),
                'transfer' => __("Yo'q: elektron o'tadi"), 'free' => __("Yo'q: elektronlar umumiy va erkin"),
                'ions' => __('Musbat metall ionlari orasida erkin elektronlar'),
            ],
            'theory' => __("Atomlar tashqi qobig'ini to'ldirishga intiladi. Bir xil nometallar elektron juftni teng bo'lishadi, har xil nometallarda juft elektrmanfiyroq atomga siljiydi. Metall va nometall orasida elektron to'liq o'tib, qarama-qarshi zaryadli ionlar tortishadi. Rasmda faqat tashqi qobiq elektronlari ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __('Azot molekulasida nechta umumiy juft bor? Nega azot kam faol?'),
                __('HCl molekulasida umumiy juft qaysi atomga yaqinroq?'),
                __("Mis nega elektr tokini yaxshi o'tkazadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function crystalLattice(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    'nacl' => __('Osh tuzi'), 'diamond' => __('Olmos'), 'graphite' => __('Grafit'),
                    'co2' => __('Quruq muz (CO₂)'), 'iron' => __('Temir'),
                ], 'nacl'),
                self::toggle('dense', __("Zarrachalarni haqiqiydek zich ko'rsatish"), false),
                self::toggle('spin', __('Aylantirish'), true),
            ],
            'readouts' => [
                'lattice' => __('Panjara turi'), 'nodes' => __('Tugunlarida'), 'melting' => __('Suyuqlanish harorati'),
                'hardness' => __('Qattiqligi'), 'current' => __("Tok o'tkazishi"),
            ],
            'labels' => [
                'nacl' => [__('Ion'), __('Na⁺ va Cl⁻ ionlari'), '801 °C', __("qattiq, mo'rt"), __("suyuqlanmasi va eritmasi o'tkazadi")],
                'diamond' => [__('Atom'), __('uglerod atomlari'), __('3500 °C dan yuqori'), __('eng qattiq tabiiy modda'), __("o'tkazmaydi")],
                'graphite' => [__('Atom (qatlamli)'), __('uglerod atomlari'), __("3642 °C da bug'lanadi"), __('yumshoq, qatlamlari sirpanadi'), __("o'tkazadi")],
                'co2' => [__('Molekulyar'), __('CO₂ molekulalari'), __("−78.5 °C da bug'lanadi"), __('yumshoq'), __("o'tkazmaydi")],
                'iron' => [__('Metall'), __('temir ionlari'), '1538 °C', __("qattiq, bolg'alanuvchan"), __("yaxshi o'tkazadi")],
            ],
            'theory' => __("Kristallda zarrachalar qat'iy tartibda joylashadi. Moddaning xossasi tugunlarda nima turgani va ular orasidagi kuchga bog'liq: atom panjarali moddalar juda qattiq va qiyin suyuqlanadi, molekulyar panjarali moddalar yumshoq va uchuvchan bo'ladi."),
            'formula' => null,
            'tasks' => [
                __('Olmos ham, grafit ham ugleroddan iborat. Nega biri qattiq, biri yumshoq?'),
                __("Osh tuzida bitta natriy ionini nechta xlor ioni o'rab turibdi?"),
                __("Quruq muz nega xona haroratida tez yo'qoladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function reactionRate(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Harorat'), 0, 60, 10, 20, '°C'),
                self::range('concentration', __('Har bir moddadan zarrachalar'), 10, 50, 5, 25),
                self::toggle('catalyst', __("Katalizator qo'shish"), false),
                self::button('restart', __('Qaytadan boshlash')),
            ],
            'readouts' => [
                'factor' => __('Tezlik (20 °C, 25 zarrachaga nisbatan)'),
                'reacted' => __('Reaksiyaga kirishgan'), 'time' => __("O'tgan vaqt"), 'half' => __('Yarmi tugagan vaqt'),
            ],
            'labels' => ['second' => __('soniya'), 'product' => __('Mahsulot AB'), 'times' => __('marta')],
            'theory' => __("Zarrachalar to'qnashganda yetarli energiyaga ega bo'lsagina reaksiya boradi. Harorat har 10 °C ga oshganda tezlik taxminan 2–4 marta ortadi (Vant-Goff qoidasi, bu yerda 2 marta olingan). Konsentratsiya oshsa, to'qnashuvlar ko'payadi, katalizator esa kerakli energiyani kamaytiradi."),
            'formula' => 'v = k · C(A) · C(B)',
            'tasks' => [
                __('Haroratni 20 dan 50 °C ga oshiring: tezlik necha marta ortdi?'),
                __('Konsentratsiyani 2 marta oshiring va grafikni solishtiring.'),
                __('Ovqat muzlatgichda nega uzoq saqlanadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function electrolysis(): array
    {
        return [
            'controls' => [
                self::choice('solution', __('Eritma'), ['cucl2' => 'CuCl₂', 'nacl' => 'NaCl', 'cuso4' => 'CuSO₄', 'na2so4' => 'Na₂SO₄'], 'cucl2'),
                self::range('current', __('Tok kuchi'), 0.5, 5, 0.5, 2, 'A'),
                self::button('restart', __('Qaytadan boshlash')),
            ],
            'readouts' => [
                'time' => __('Vaqt (tezlashtirilgan)'), 'charge' => __("O'tgan zaryad"),
                'cathode' => __('Katodda ajralgan'), 'anode' => __('Anodda ajralgan'),
            ],
            'labels' => ['cathode' => __('Katod'), 'anode' => __('Anod'), 'minute' => __('daqiqa'), 'gram' => __('g')],
            'theory' => __("Tok o'tganda musbat ionlar katodga, manfiy ionlar anodga boradi. Mis ionlari katodda metall holida ajraladi. Natriy juda faol, shuning uchun uning o'rniga suvdan vodorod chiqadi. Anodda xlorid ionlaridan xlor, sulfat eritmalarida esa suvdan kislorod ajraladi. Elektrodlar erimaydigan (grafit) deb olingan."),
            'formula' => 'm = M · I · t / (n · F)',
            'tasks' => [
                __("Tok kuchini 2 marta oshiring: ajralgan mis massasi qanday o'zgaradi?"),
                __('NaCl eritmasida katodda nega natriy emas, vodorod ajraladi?'),
                __("Olmaliqda mis qanday tozalanadi? Elektrolizning o'rnini toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function neutralization(): array
    {
        return [
            'controls' => [
                self::range('volume', __("Qo'shilgan NaOH (0.1 M)"), 0, 100, 0.5, 0, 'ml'),
                self::toggle('drip', __('Tomizish'), true),
                self::choice('indicator', __('Indikator'), ['litmus' => __('Lakmus'), 'phenolphthalein' => __('Fenolftalein'), 'methyl' => __('Metiloranj')], 'litmus'),
            ],
            'readouts' => ['ph' => 'pH', 'medium' => __('Muhit'), 'hydrogen' => '[H⁺]', 'hydroxide' => '[OH⁻]'],
            'labels' => [
                'acid' => __('Kislotali'), 'neutral' => __('Neytral'), 'base' => __('Ishqoriy'),
                'point' => __('Neytrallanish nuqtasi'), 'start' => __('50 ml HCl, 0.1 M'), 'volume' => __('NaOH, ml'),
            ],
            'theory' => __("Kislota va ishqor uchrashganda H⁺ va OH⁻ ionlari birikib suv hosil qiladi. Kislota tugagan joyda pH keskin sakraydi: bir necha tomchi eritmani kislotalidan ishqoriyga o'tkazadi. Indikator rangi muhitga qarab o'zgaradi. Hisob 25 °C uchun."),
            'formula' => 'H⁺ + OH⁻ → H₂O',
            'tasks' => [
                __('Neytrallanish uchun aynan necha ml NaOH kerak? Nega?'),
                __('49 va 51 ml da pH ni solishtiring.'),
                __("Qaysi indikator pH 7 atrofida rangini o'zgartiradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function massConservation(): array
    {
        return [
            'controls' => [
                self::choice('reaction', __('Reaksiya'), ['water' => 'H₂ + O₂ → H₂O', 'ammonia' => 'N₂ + H₂ → NH₃', 'methane' => 'CH₄ + O₂ → CO₂ + H₂O', 'iron' => 'Fe + O₂ → Fe₂O₃', 'aluminium' => 'Al + HCl → AlCl₃ + H₂'], 'water'),
                self::range('k1', __('1-koeffitsiyent'), 1, 6, 1, 1),
                self::range('k2', __('2-koeffitsiyent'), 1, 6, 1, 1),
                self::range('k3', __('3-koeffitsiyent'), 1, 6, 1, 1),
                self::range('k4', __('4-koeffitsiyent'), 1, 6, 1, 1, '', ['reaction' => ['methane', 'aluminium']]),
            ],
            'readouts' => ['equation' => __('Tenglama'), 'left' => __('Chapda atomlar'), 'right' => __("O'ngda atomlar"), 'mass' => __("Massa (chap / o'ng)"), 'state' => __('Natija')],
            'labels' => ['balanced' => __("Tenglama to'g'ri"), 'reduce' => __('Teng, lekin koeffitsiyentlarni qisqartiring'), 'wrong' => __('Hali teng emas'), 'unit' => __('a.m.b.')],
            'theory' => __("Reaksiyada atomlar yo'qolmaydi va paydo bo'lmaydi, faqat qayta birikadi. Shuning uchun moddalar massasi reaksiyadan oldin va keyin teng. Tenglamani tenglashtirish — har bir element atomlari sonini ikki tomonda bir xil qilish demakdir."),
            'formula' => 'm₁ + m₂ = m₃ + m₄',
            'tasks' => [
                __('Beshta reaksiyaning hammasini tenglashtiring.'),
                __("Nega formuladagi indeksni emas, faqat koeffitsiyentni o'zgartiramiz?"),
                __("Yog'och yonganda kuli yengil. Massa qayerga ketdi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function organicMolecules(): array
    {
        return [
            'controls' => [
                self::choice('molecule', __('Molekula'), [
                    'methane' => __('Metan'), 'ethane' => __('Etan'), 'ethylene' => __('Etilen'), 'acetylene' => __('Atsetilen'), 'benzene' => __('Benzol'),
                    'ethanol' => __('Etanol'), 'butane' => __('Butan'), 'isobutane' => __('Izobutan'),
                ], 'methane'),
                self::toggle('dense', __("Hajmiy ko'rinish"), false),
                self::toggle('spin', __('Aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'group' => __('Sinfi'), 'bond' => __("Bog'lar"), 'angle' => __("Bog'lar orasidagi burchak"), 'use' => __("Qo'llanilishi")],
            'labels' => [
                'methane' => ['CH₄', __('Alkan'), __('4 ta oddiy C–H'), '109.5°', __("tabiiy gaz, yoqilg'i")],
                'ethane' => ['C₂H₆', __('Alkan'), __('oddiy C–C'), '≈ 109.5°', __('etilen olish')],
                'ethylene' => ['C₂H₄', __('Alken'), __("qo'sh C=C"), '≈ 120°', __('polietilen, meva pishirish')],
                'acetylene' => ['C₂H₂', __('Alkin'), __("uch bog' C≡C"), '180°', __('metallarni payvandlash')],
                'benzene' => ['C₆H₆', __('Aromatik uglevodorod'), __("6 ta teng bog'"), '120°', __("bo'yoq, plastmassa, dorilar")],
                'ethanol' => ['C₂H₅OH', __('Bir atomli spirt'), __('–OH guruhi bor'), '≈ 109°', __('dezinfeksiya, erituvchi')],
                'butane' => ['C₄H₁₀', __('Alkan, zanjiri tarmoqlanmagan'), __('oddiy C–C'), '≈ 109.5°', __('ballondagi gaz, zajigalka')],
                'isobutane' => ['C₄H₁₀', __('Alkan, zanjiri tarmoqlangan'), __('oddiy C–C'), '≈ 109.5°', __('sovitkichlarda')],
            ],
            'theory' => __("Uglerod doim to'rtta bog' hosil qiladi. Faqat oddiy bog'lar bo'lsa, ular tetraedr uchlariga yo'naladi; qo'sh bog'da molekula tekis, uch bog'da chiziqli bo'ladi. Butan va izobutan formulasi bir xil, tuzilishi har xil: bunday moddalar izomerlar deyiladi. Kulrang — uglerod, oq — vodorod, qizil — kislorod."),
            'formula' => 'CₙH₂ₙ₊₂,  CₙH₂ₙ,  CₙH₂ₙ₋₂',
            'tasks' => [
                __("Har bir uglerod atomining bog'larini sanang: doim to'rttami?"),
                __('Butan va izobutan nimasi bilan farq qiladi?'),
                __('Etan, etilen va atsetilenda vodorod soni nega kamayib boradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function separation(): array
    {
        return [
            'controls' => [
                self::choice('method', __('Usul'), [
                    'filter' => __('Filtrlash'),
                    'evaporate' => __("Bug'latish"),
                    'distill' => __('Haydash'),
                    'magnet' => __('Magnit'),
                    'funnel' => __('Ajratgich voronka'),
                ], 'filter'),
                self::range('progress', __('Jarayon'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi davom etsin"), true),
            ],
            'readouts' => ['mixture' => __('Aralashma'), 'property' => __('Farqlanuvchi xossa'), 'result' => __('Natija')],
            'labels' => [
                'filter' => [__('Suv va qum'), __('Qum suvda erimaydi'), __("Qum filtrda qoladi, suv o'tadi")],
                'evaporate' => [
                    __('Osh tuzining suvdagi eritmasi'),
                    __("Suv bug'lanadi, tuz bug'lanmaydi"),
                    __('Idishda tuz kristallari qoladi'),
                ],
                'distill' => [__('Ifloslangan suv'), __('Qaynash haroratlari har xil'), __("Bug' soviydi va toza suv yig'iladi")],
                'magnet' => [
                    __('Temir va oltingugurt kukuni'),
                    __('Temirni magnit tortadi'),
                    __('Temir magnitga yopishadi, oltingugurt qoladi'),
                ],
                'funnel' => [__("Yog' va suv"), __('Aralashmaydi, zichligi har xil'), __("Pastdagi suv jo'mrakdan oqib tushadi")],
                'residue' => __("cho'kma"),
                'filtrate' => __('filtrat'),
                'vapor' => __("suv bug'i"),
                'salt' => __('tuz'),
                'cooler' => __('sovitgich'),
                'pure' => __('toza suv'),
                'iron' => __('temir'),
                'sulfur' => __('oltingugurt'),
                'oil' => __("yog'"),
                'water' => __('suv'),
            ],
            'theory' => __("Aralashmada moddalar o'z xossalarini saqlab qoladi, shuning uchun ularni xossalaridagi farq bo'yicha ajratish mumkin. Erimaydigan modda filtrlanadi, erigan tuz bug'latib olinadi, suyuqlik haydab tozalanadi."),
            'formula' => null,
            'tasks' => [
                __('Osh tuzi va qum aralashmasini qanday ketma-ketlikda ajratasiz?'),
                __("Nega tuzli suvni filtrlab bo'lmaydi?"),
                __('Haydash usulida sovitgich nima uchun kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function changes(): array
    {
        return [
            'controls' => [
                self::choice('event', __('Hodisa'), [
                    'ice' => __('Muz erishi'),
                    'sugar' => __('Shakar erishi'),
                    'paper' => __("Qog'oz yonishi"),
                    'rust' => __('Mix zanglashi'),
                    'candle' => __('Sham yonishi'),
                ], 'ice'),
                self::range('progress', __('Jarayon'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi davom etsin"), true),
            ],
            'readouts' => ['kind' => __('Hodisa turi'), 'before' => __('Oldin'), 'after' => __('Keyin'), 'sign' => __('Belgisi')],
            'labels' => [
                'ice' => [__('Fizik'), __('H₂O (muz)'), __('H₂O (suv)'), __("agregat holati o'zgardi")],
                'sugar' => [__('Fizik'), __('shakar va suv'), __('shakar va suv (eritma)'), __("shakar ta'mi saqlandi")],
                'paper' => [__('Kimyoviy'), __('sellyuloza va O₂'), 'CO₂, H₂O', __("yorug'lik, issiqlik, kul")],
                'rust' => [__('Kimyoviy'), __('Fe, O₂ (nam havoda)'), __('zang (Fe₂O₃ · nH₂O)'), __("rangi o'zgardi")],
                'candle' => [__('Kimyoviy'), __('parafin va O₂'), 'CO₂, H₂O', __("yorug'lik va issiqlik")],
                'molecules' => __('Molekulalar'),
                'sugarShort' => __('sh'),
            ],
            'theory' => __("Fizik hodisada molekulalar o'zgarmaydi: faqat joylashuvi, shakli yoki agregat holati boshqacha bo'ladi. Kimyoviy hodisada (reaksiyada) eski molekulalar parchalanib, atomlardan yangi modda molekulalari hosil bo'ladi. Molekulalar sxema tarzida ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __('Sham yonganda parafinning erishi va yonishi: qaysi biri fizik hodisa?'),
                __('Kimyoviy reaksiyaning qanday belgilarini bilasiz?'),
                __('Suv qaynaganda molekulalari parchalanadimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function formulas(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    'h2o' => 'H₂O',
                    'co2' => 'CO₂',
                    'nacl' => 'NaCl',
                    'h2so4' => 'H₂SO₄',
                    'caco3' => 'CaCO₃',
                    'fe2o3' => 'Fe₂O₃',
                    'c6h12o6' => 'C₆H₁₂O₆',
                    'nh4no3' => 'NH₄NO₃',
                ], 'h2o'),
                self::range('count', __('Koeffitsiyent'), 1, 5, 1, 1),
            ],
            'readouts' => [
                'kind' => __('Modda turi'),
                'atoms' => __('Jami atomlar'),
                'sum' => __('Hisoblash'),
                'mass' => __('Nisbiy molekulyar massa'),
            ],
            'labels' => ['complex' => __('murakkab modda'), 'share' => __('Elementlarning massa ulushi')],
            'theory' => __("Formuladagi indeks bitta molekulada shu elementning nechta atomi borligini, oldidagi koeffitsiyent esa nechta molekula olinganini bildiradi. Nisbiy molekulyar massa — barcha atomlar nisbiy atom massalarining yig'indisi. NaCl va CaCO₃ ionlardan tuzilgan, ularda formula ionlar nisbatini ko'rsatadi."),
            'formula' => 'w = Ar · n / Mr',
            'tasks' => [
                __('3H₂O yozuvida nechta vodorod va nechta kislorod atomi bor?'),
                __("Ammiakli selitrada (NH₄NO₃) azotning massa ulushi qancha? Nega u o'g'it bo'ladi?"),
                __("Suvda massasi bo'yicha qaysi element ko'p?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function valence(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi element'), ['H' => 'H', 'Na' => 'Na', 'Ca' => 'Ca', 'Mg' => 'Mg', 'Al' => 'Al', 'C' => 'C', 'P' => 'P', 'S' => 'S'], 'Al'),
                self::choice('second', __('Ikkinchi element'), ['O' => 'O', 'Cl' => 'Cl', 'H' => 'H'], 'O'),
            ],
            'readouts' => [
                'valences' => __('Valentliklari'),
                'lcm' => __('Eng kichik umumiy karrali'),
                'indices' => __('Indekslar'),
                'formula' => __('Formula'),
            ],
            'labels' => ['rare' => __('bunday modda mavjud emas')],
            'theory' => __("Valentlik — atomning boshqa atomlarni biriktirib olish xossasi. Formulada bir element atomlarining umumiy valentligi ikkinchisinikiga teng bo'ladi. Indeksni topish uchun eng kichik umumiy karrali har bir valentlikka bo'linadi. Bu yerda P uchun V, S uchun VI valentlik olingan."),
            'formula' => 'a · x = b · y',
            'tasks' => [
                __('Alyuminiy oksidida nega 2 ta Al va 3 ta O bor?'),
                __('Kalsiy xlorid formulasini tuzing.'),
                __('P₂O₅ da nechta ilgak ulangan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function oxygenLab(): array
    {
        return [
            'controls' => [
                self::choice('method', __('Nimadan olinadi'), ['permanganate' => 'KMnO₄', 'peroxide' => 'H₂O₂ (3%)'], 'permanganate'),
                self::range('mass', __('Modda massasi'), 2, 20, 1, 10, 'g'),
                self::toggle('heat', __('Qizdirish (KMnO₄ uchun)'), true),
                self::toggle('catalyst', __('Katalizator MnO₂ (H₂O₂ uchun)'), true),
                self::button('test', __("Cho'g'langan cho'p bilan tekshirish")),
                self::button('restart', __('Tajribani qaytarish')),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'volume' => __("Yig'ilgan kislorod"),
                'limit' => __("Ko'pi bilan"),
                'speed' => __('Reaksiya tezligi'),
            ],
            'labels' => [
                'fast' => __('tez'),
                'slow' => __('juda sekin'),
                'none' => __('boshlanmadi'),
                'lights' => __("Cho'p alangalandi: bu kislorod!"),
                'weak' => __('Kislorod hali kam'),
            ],
            'theory' => __("Laboratoriyada kislorod tarkibida kislorod bor moddalarni parchalab olinadi. U suvda kam eriydi, shuning uchun suvni siqib chiqarib yig'iladi. Kislorod o'zi yonmaydi, lekin yonishga yordam beradi. Hajmlar normal sharoit uchun hisoblangan, 3% li peroksid eritmasi olingan."),
            'formula' => null,
            'tasks' => [
                __("Vodorod peroksidga katalizator qo'shmasa nima bo'ladi?"),
                __("Nega kislorodni suv ostida yig'ish mumkin?"),
                __('Idishdagi gaz kislorod ekanini qanday bilasiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function burning(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    's' => __('Oltingugurt'),
                    'p' => __('Fosfor'),
                    'c' => __("Ko'mir"),
                    'fe' => __('Temir'),
                    'mg' => __('Magniy'),
                ], 's'),
                self::choice('gas', __('Qayerda'), ['air' => __('Havoda'), 'oxygen' => __('Kislorodda')], 'air'),
                self::toggle('lit', __('Yoqilgan'), true),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'oxide' => __("Hosil bo'lgan oksid"),
                'kind' => __('Oksid turi'),
                'look' => __('Yonishi'),
            ],
            'labels' => [
                's' => [__("oltingugurt (IV) oksid, o'tkir hidli gaz"), __('kislotali')],
                'p' => [__('fosfor (V) oksid, oq tutun'), __('kislotali')],
                'c' => [__('karbonat angidrid, gaz'), __('kislotali')],
                'fe' => [__('temir kuyindisi, qora'), __('aralash')],
                'mg' => [__('magniy oksid, oq kukun'), __('asosli')],
                'bright' => __('yorqin va tez'),
                'calm' => __('sokin'),
                'noBurn' => __("havoda yonmaydi, faqat cho'g'lanadi"),
                'notLit' => __('yoqilmagan'),
            ],
            'theory' => __("Yonish — modda bilan kislorodning yorug'lik va issiqlik ajralib chiqadigan reaksiyasi. Havoda kislorod taxminan beshdan bir qism, shuning uchun toza kislorodda yonish ancha kuchli. Mahsuloti oksid: nometallar odatda kislotali, faol metallar asosli oksid hosil qiladi."),
            'formula' => null,
            'tasks' => [
                __('Temir sim havoda va kislorodda qanday farq qiladi?'),
                __("Yonayotgan yog'ni nega qopqoq bilan yopib o'chiriladi?"),
                __('Magniy alangasiga nega tikilib qarash mumkin emas?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function waterMaking(): array
    {
        return [
            'controls' => [
                self::range('hydrogen', __('Vodorod'), 0, 40, 2, 20, 'ml'),
                self::range('oxygen', __('Kislorod'), 0, 20, 1, 20, 'ml'),
                self::button('spark', __('Uchqun berish')),
                self::button('again', __("Qayta to'ldirish")),
            ],
            'readouts' => ['ratio' => __('H₂ : O₂ hajmi'), 'left' => __('Ortib qolgan gaz'), 'water' => __("Hosil bo'lgan suv")],
            'labels' => ['nothing' => __('qolmadi'), 'done' => __("suv hosil bo'ldi"), 'press' => __('uchqun bering')],
            'theory' => __("Vodorod va kislorod aralashmasi uchqundan portlab, suv hosil qiladi. Ular doim 2 : 1 hajm nisbatida birikadi, ortiqcha gaz reaksiyaga kirishmay qoladi. Shundan suv molekulasida 2 ta vodorod va 1 ta kislorod atomi borligi kelib chiqadi. Bu aralashma portlovchi, tajribani faqat o'qituvchi maxsus idishda ko'rsatadi."),
            'formula' => '2H₂ + O₂ = 2H₂O',
            'tasks' => [
                __('20 ml vodorodga necha ml kislorod kerak?'),
                __('20 ml vodorod va 20 ml kislorod olinsa, qaysi gaz ortib qoladi?'),
                __('Nega vodorodni yoqishdan oldin tozaligi tekshiriladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function solutions(): array
    {
        return [
            'controls' => [
                self::choice('solute', __('Eriydigan modda'), ['nacl' => __('Osh tuzi'), 'kno3' => __('Kaliyli selitra'), 'sugar' => __('Shakar')], 'nacl'),
                self::range('mass', __('Modda massasi'), 0, 300, 5, 50, 'g'),
                self::range('water', __('Suv massasi'), 50, 300, 10, 200, 'g'),
                self::range('temperature', __('Harorat'), 0, 100, 5, 20, '°C'),
            ],
            'readouts' => [
                'share' => __('Massa ulushi'),
                'solution' => __('Eritma massasi'),
                'solubility' => __('Shu suvda eriydi'),
                'state' => __('Eritma'),
            ],
            'labels' => [
                'saturated' => __("to'yingan"),
                'unsaturated' => __("to'yinmagan"),
                'rest' => __("cho'kma"),
                'temperature' => __('Harorat'),
                'per100' => __('100 g suvda'),
            ],
            'theory' => __("Massa ulushi — erigan modda massasining eritma massasiga nisbati. Berilgan haroratda modda boshqa erimay qolsa, eritma to'yingan bo'ladi. Ko'p qattiq moddalar issiq suvda yaxshiroq eriydi, osh tuzida esa bu farq juda kichik. Eruvchanlik chiziqlari jadval qiymatlariga yaqinlashtirilgan."),
            'formula' => __('w = m(modda) / m(eritma) · 100%'),
            'tasks' => [
                __('10% li 200 g eritma uchun qancha tuz va suv kerak?'),
                __("Selitra eritmasini 80 °C dan 20 °C gacha sovitsangiz, nima cho'kadi?"),
                __("Eritmaga suv qo'shilsa, massa ulushi qanday o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function air(): array
    {
        return [
            'controls' => [
                self::choice('air', __('Havo'), ['inhaled' => __('Nafas olinadigan'), 'exhaled' => __('Nafas bilan chiqariladigan')], 'inhaled'),
                self::choice('show', __("Ajratib ko'rsatish"), ['all' => __('Hammasi'), 'N2' => 'N₂', 'O2' => 'O₂', 'CO2' => 'CO₂'], 'all'),
            ],
            'readouts' => [
                'oxygen' => __('Kislorod'),
                'carbon' => __('Karbonat angidrid'),
                'lamp' => __('Yonib turgan sham'),
                'limewater' => __('Ohakli suv'),
            ],
            'labels' => [
                'dims' => __("tezroq o'chadi"),
                'burns' => __('yonadi'),
                'cloudy' => __('loyqalanadi'),
                'clear' => __('tiniq qoladi (uzoq vaqt)'),
                'hundred' => __("Quruq havo, hajm bo'yicha"),
            ],
            'theory' => __("Havo — gazlar aralashmasi: asosan azot va kislorod, ozgina argon va karbonat angidrid. Nafas olganda kislorodning bir qismi ishlatiladi, chiqarilgan havoda karbonat angidrid taxminan 100 barobar ko'p. Chiqarilgan havoda suv bug'i ham ko'p bo'ladi, bu yerda quruq havo ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __("Sinfda 10 litr havo bo'lsa, unda qancha kislorod bor?"),
                __('Nega xonani shamollatish kerak?'),
                __('Ohakli suv yordamida qaysi gaz aniqlanadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function equipment(): array
    {
        return [
            'controls' => [
                self::choice('item', __('Jihoz'), [
                    'tube' => __('Probirka'),
                    'beaker' => __('Kimyoviy stakan'),
                    'flask' => __('Konussimon kolba'),
                    'cylinder' => __("O'lchov silindri"),
                    'funnel' => __('Voronka'),
                    'burner' => __('Spirt lampasi'),
                    'stand' => __('Laboratoriya shtativi'),
                    'mortar' => __('Hovoncha va dasta'),
                ], 'tube'),
            ],
            'readouts' => ['use' => __('Vazifasi'), 'size' => __("O'lchami")],
            'labels' => [
                'items' => [
                    'tube' => [
                        __('Probirka'),
                        __('kam miqdorda modda bilan tajriba'),
                        __("Qizdirganda og'zini odamlarga qaratmang va ko'pi bilan uchdan biriga to'ldiring."),
                        '5–25 ml',
                    ],
                    'beaker' => [
                        __('Kimyoviy stakan'),
                        __('eritma tayyorlash, aralashtirish'),
                        __("Belgilari taxminiy: aniq hajm uchun o'lchov silindri oling."),
                        '50–1000 ml',
                    ],
                    'flask' => [
                        __('Konussimon kolba'),
                        __('eritmalarni chayqatib aralashtirish'),
                        __('Tag qismini barmoq bilan qoplab ushlang, chayqatganda sachratmang.'),
                        '50–500 ml',
                    ],
                    'cylinder' => [
                        __("O'lchov silindri"),
                        __("suyuqlik hajmini o'lchash"),
                        __("Ko'zni suyuqlik sathiga teng qo'ying va pastki egri chiziqdan o'qing. Uni qizdirib bo'lmaydi."),
                        '10–500 ml',
                    ],
                    'funnel' => [
                        __('Voronka'),
                        __('quyish va filtrlash'),
                        __("Filtr qog'ozi voronka chetidan 0,5 cm past turishi kerak."),
                        '5–15 cm',
                    ],
                    'burner' => [
                        __('Spirt lampasi'),
                        __('qizdirish'),
                        __("Faqat gugurt bilan yoqing, qalpog'i bilan yopib o'chiring. Hech qachon puflamang."),
                        '100 ml',
                    ],
                    'stand' => [
                        __('Laboratoriya shtativi'),
                        __('idishlarni mahkam ushlab turish'),
                        __('Shisha idishni qisqichga ortiqcha qattiq qismang.'),
                        '50–70 cm',
                    ],
                    'mortar' => [
                        __('Hovoncha va dasta'),
                        __('qattiq moddalarni maydalash'),
                        __('Moddani urmasdan, aylantirib eziladi.'),
                        '50–200 ml',
                    ],
                ],
            ],
            'theory' => __("Kimyo xonasida har bir idishning o'z vazifasi bor. Umumiy qoidalar: moddani ta'mini totib ko'rmang, hidini qo'l bilan yelpib oling, ko'zoynak va qo'lqop kiying, kislotani suvga quying (aksincha emas), tajribadan keyin qo'lingizni yuving."),
            'formula' => null,
            'tasks' => [
                __("50 ml suvni aniq o'lchash uchun qaysi idishni olasiz?"),
                __("Spirt lampasini nega puflab o'chirib bo'lmaydi?"),
                __('Kislota teriga tomsa, birinchi nima qilasiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function atomModel(): array
    {
        return [
            'controls' => [
                self::range('protons', __('Protonlar'), 1, 20, 1, 6),
                self::range('neutrons', __('Neytronlar'), 0, 28, 1, 6),
                self::range('electrons', __('Elektronlar'), 0, 20, 1, 6),
            ],
            'readouts' => [
                'element' => __('Element'),
                'mass' => __('Massa soni'),
                'charge' => __('Zaryadi'),
                'nucleus' => __('Yadrosi'),
                'shells' => __('Elektron qobiqlar'),
            ],
            'labels' => [
                'names' => [
                    __('vodorod'),
                    __('geliy'),
                    __('litiy'),
                    __('berilliy'),
                    __('bor'),
                    __('uglerod'),
                    __('azot'),
                    __('kislorod'),
                    __('ftor'),
                    __('neon'),
                    __('natriy'),
                    __('magniy'),
                    __('alyuminiy'),
                    __('kremniy'),
                    __('fosfor'),
                    __('oltingugurt'),
                    __('xlor'),
                    __('argon'),
                    __('kaliy'),
                    __('kalsiy'),
                ],
                'neutral' => __('neytral atom'),
                'cation' => __('kation'),
                'anion' => __('anion'),
                'stable' => __('barqaror'),
                'radioactive' => __('beqaror (radioaktiv)'),
                'proton' => __('proton'),
                'neutron' => __('neytron'),
                'electron' => __('elektron'),
            ],
            'theory' => __("Protonlar soni qaysi element ekanini belgilaydi. Neytronlar soni boshqacha bo'lsa, o'sha elementning izotopi hosil bo'ladi. Elektronlar soni protonlarnikidan farq qilsa, atom ionga aylanadi. Yadro bu rasmda juda kattalashtirilgan: aslida u atomdan taxminan 100 000 marta kichik."),
            'formula' => 'A = Z + N',
            'tasks' => [
                __('Uglerod-14 izotopini yasang. U barqarormi?'),
                __('Na⁺ ionida nechta proton va elektron bor?'),
                __("Tashqi qobig'i to'lgan uchta elementni toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function dissociation(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    'nacl' => 'NaCl',
                    'hcl' => 'HCl',
                    'naoh' => 'NaOH',
                    'acetic' => __('Sirka kislota'),
                    'ammonia' => __('Ammiak eritmasi'),
                    'sugar' => __('Shakar'),
                ], 'nacl'),
                self::range('concentration', __('Konsentratsiya'), 0.1, 1, 0.1, 0.5, __('mol/l')),
                self::toggle('current', __('Tokni ulash'), true),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'degree' => __('Dissotsiatsiya darajasi'),
                'kind' => __('Elektrolit'),
                'ions' => __('Har bir ion konsentratsiyasi'),
            ],
            'labels' => [
                'equations' => [
                    'nacl' => 'NaCl = Na⁺ + Cl⁻',
                    'hcl' => 'HCl = H⁺ + Cl⁻',
                    'naoh' => 'NaOH = Na⁺ + OH⁻',
                    'acetic' => 'CH₃COOH ⇄ H⁺ + CH₃COO⁻',
                    'ammonia' => 'NH₃ + H₂O ⇄ NH₄⁺ + OH⁻',
                    'sugar' => __('C₁₂H₂₂O₁₁ ionlarga ajralmaydi'),
                ],
                'strong' => __('kuchli elektrolit'),
                'weak' => __('kuchsiz elektrolit'),
                'none' => __('elektrolit emas'),
            ],
            'theory' => __("Suvda ionlarga ajraladigan moddalar elektrolit deyiladi: ularning eritmasi tok o'tkazadi, chunki ionlar harakatlanadi. Kuchli elektrolitlar deyarli to'liq, kuchsizlari qisman ajraladi. Shakar eriydi, lekin ion hosil qilmaydi. Rasmda Ac⁻ — atsetat ioni CH₃COO⁻."),
            'formula' => __('α = n(ajralgan) / n(umumiy)'),
            'tasks' => [
                __('Bir xil konsentratsiyada HCl va sirka kislotada lampochka nega har xil yonadi?'),
                __("Sirka kislotani suyultirsangiz, dissotsiatsiya darajasi qanday o'zgaradi?"),
                __('Musbat ionlar qaysi elektrod tomon yuradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ionExchange(): array
    {
        return [
            'controls' => [
                self::choice('pair', __('Eritmalar'), [
                    'agcl' => 'AgNO₃ + NaCl',
                    'baso4' => 'BaCl₂ + Na₂SO₄',
                    'cuoh' => 'CuSO₄ + NaOH',
                    'feoh' => 'FeCl₃ + NaOH',
                    'co2' => 'Na₂CO₃ + HCl',
                    'none' => 'KNO₃ + NaCl',
                ], 'agcl'),
                self::range('progress', __('Jarayon'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi davom etsin"), true),
            ],
            'readouts' => ['full' => __('Molekulyar tenglama'), 'short' => __('Qisqa ionli tenglama'), 'sign' => __('Belgisi')],
            'labels' => [
                'agcl' => __("oq cho'kma"),
                'baso4' => __("oq cho'kma, kislotada erimaydi"),
                'cuoh' => __("havorang cho'kma"),
                'feoh' => __("qo'ng'ir cho'kma"),
                'co2' => __('gaz pufakchalari'),
                'none' => __("o'zgarish yo'q: ionlar eritmada qoladi"),
            ],
            'theory' => __("Eritmada moddalar ion holida bo'ladi. Qarama-qarshi ionlar birlashib erimaydigan modda, gaz yoki suv hosil qilsa, reaksiya oxirigacha boradi. Boshqa ionlar eritmada o'zgarmay qoladi, shuning uchun qisqa ionli tenglamaga yozilmaydi."),
            'formula' => null,
            'tasks' => [
                __('Xlorid ionini qaysi modda bilan aniqlaysiz?'),
                __('KNO₃ va NaCl nega reaksiyaga kirishmaydi?'),
                __("CuSO₄ va NaOH uchun to'liq ionli tenglama yozing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function corrosion(): array
    {
        return [
            'controls' => [
                self::range('days', __('Kun'), 0, 30, 1, 0),
                self::toggle('auto', __("Kunlar o'tsin"), true),
            ],
            'readouts' => [
                'fastest' => __('Eng tez zanglaydi'),
                'boiled' => __("Qaynatilgan suv, ustida yog'"),
                'water' => __('Oddiy suv'),
                'salt' => __('Tuzli suv'),
                'zinc' => __('Suvda, rux bilan'),
            ],
            'labels' => [
                'salt' => __('Tuzli suvda'),
                'day' => __('-kun'),
                'short' => [__('quruq havo'), __('havosiz suv'), __('suv'), __('tuzli suv'), __('suv + rux')],
            ],
            'theory' => __("Temir zanglashi uchun ham suv, ham kislorod kerak. Tuz eritmaning tok o'tkazishini oshirib, zanglashni tezlashtiradi. Temirga ruxga o'xshash faolroq metall ulansa, avval o'sha yemiriladi va temir saqlanib qoladi. Foizlar shartli: tajribalar natijasining tartibini ko'rsatadi."),
            'formula' => '4Fe + 3O₂ + 2nH₂O = 2(Fe₂O₃ · nH₂O)',
            'tasks' => [
                __("Orol bo'yidagi yoki dengiz yaqinidagi mashinalar nega tez zanglaydi?"),
                __("Suvni qaynatib, ustiga yog' quyish nima beradi?"),
                __('Uyingizdagi metall buyumlar zanglashdan qanday himoyalangan?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function metalActivity(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Metall plastinka'), ['Mg' => 'Mg', 'Zn' => 'Zn', 'Fe' => 'Fe', 'Cu' => 'Cu', 'Ag' => 'Ag'], 'Zn'),
                self::choice('solution', __('Eritma'), ['HCl' => 'HCl', 'CuSO4' => 'CuSO₄', 'AgNO3' => 'AgNO₃', 'FeSO4' => 'FeSO₄'], 'CuSO4'),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'gives' => __('Elektron beradi (oksidlanadi)'),
                'takes' => __('Elektron oladi (qaytariladi)'),
                'speed' => __('Tezligi'),
            ],
            'labels' => [
                'none' => __('reaksiya bormaydi'),
                'fast' => __('tez'),
                'medium' => __("o'rtacha tezlikda"),
                'slow' => __('sekin'),
                'more' => __('faolroq'),
                'quiet' => __("O'zgarish yo'q"),
            ],
            'theory' => __("Qatorda chaproqda turgan metall o'ngdagisini tuzidan, vodoroddan chapdagilari esa vodorodni suyultirilgan kislotadan siqib chiqaradi. Bunda metall elektron berib ionga aylanadi, eritmadagi ion elektron olib qaytariladi. Bu — oksidlanish-qaytarilish reaksiyasi."),
            'formula' => null,
            'tasks' => [
                __('Mis xlorid kislotada nega erimaydi?'),
                __("Mis kuporosini temir chelakda saqlab bo'ladimi?"),
                __("Mis va kumush nitratda eritma nega ko'karadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function indicators(): array
    {
        return [
            'controls' => [
                self::choice('solution', __('Eritma'), [
                    'hcl' => 'HCl',
                    'lemon' => __('Limon sharbati'),
                    'vinegar' => __('Sirka'),
                    'alcl3' => 'AlCl₃',
                    'water' => __('Toza suv'),
                    'nacl' => 'NaCl',
                    'soda' => __('Choy sodasi NaHCO₃'),
                    'na2co3' => 'Na₂CO₃',
                    'ammonia' => __('Ammiak eritmasi'),
                    'naoh' => 'NaOH',
                ], 'hcl'),
            ],
            'readouts' => ['ph' => 'pH', 'medium' => __('Muhit'), 'why' => __('Sababi')],
            'labels' => [
                'acid' => __('kislotali muhit'),
                'base' => __('ishqoriy muhit'),
                'neutral' => __('neytral muhit'),
                'why' => [
                    'hcl' => __('kuchli kislota'),
                    'lemon' => __('limon kislota bor'),
                    'vinegar' => __('kuchsiz kislota'),
                    'alcl3' => __('tuz gidrolizi: kuchsiz asos, kuchli kislota'),
                    'water' => __('H⁺ va OH⁻ teng'),
                    'nacl' => __('gidrolizlanmaydi'),
                    'soda' => __('tuz gidrolizi'),
                    'na2co3' => __('tuz gidrolizi: kuchli asos, kuchsiz kislota'),
                    'ammonia' => __('kuchsiz asos'),
                    'naoh' => __('ishqor (kuchli asos)'),
                ],
                'names' => [__('lakmus'), __('fenolftalein'), __('metiloranj'), __('universal')],
            ],
            'theory' => __("Indikator — muhitga qarab rangini o'zgartiradigan modda. Kislotada lakmus qizil, ishqorda ko'k, fenolftalein esa faqat ishqorda pushti bo'ladi. Ba'zi tuzlar suv bilan ta'sirlashib (gidroliz) eritmani kislotali yoki ishqoriy qiladi. pH qiymatlari taxminan 0,1 mol/l eritmalar uchun yaxlitlangan."),
            'formula' => 'pH = −lg [H⁺]',
            'tasks' => [
                __("Fenolftalein rangsiz bo'lsa, eritma albatta kislotali bo'ladimi?"),
                __('Na₂CO₃ — tuz, lekin eritmasi nega ishqoriy?'),
                __("Oshqozonda kislota ko'payganda nega choy sodasi ichiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function blastFurnace(): array
    {
        return [
            'controls' => [
                self::choice('zone', __('Pechning qismi'), [
                    '0' => __('Yuqorisi'),
                    '1' => __("O'rta qismi"),
                    '2' => __('Pastroq'),
                    '3' => __('Havo puflanadigan joy'),
                    '4' => __('Tubi'),
                ], '0'),
                self::range('ore', __('Ruda'), 1, 20, 1, 10, __('t')),
                self::range('purity', __('Rudadagi Fe₂O₃'), 40, 95, 5, 80, '%'),
            ],
            'readouts' => ['equation' => __('Asosiy reaksiya'), 'heat' => __('Harorat'), 'iron' => __("Olinadigan cho'yan (nazariy)")],
            'labels' => [
                'zones' => [
                    [
                        __('Yuqorida: qurish va qizish'),
                        '3Fe₂O₃ + CO = 2Fe₃O₄ + CO₂',
                        '400–700 °C',
                        __("Ruda, koks va ohaktosh yuqoridan solinadi, pastdan ko'tarilgan issiq gaz ularni qizdiradi va qaytarish boshlanadi."),
                    ],
                    [
                        __("O'rtada: temirning qaytarilishi"),
                        'FeO + CO = Fe + CO₂',
                        '700–1000 °C',
                        __("Is gazi (CO) temir oksididan kislorodni tortib oladi, qattiq g'ovak temir hosil bo'ladi."),
                    ],
                    [
                        __("Pastroqda: shlak hosil bo'lishi"),
                        'CaO + SiO₂ = CaSiO₃',
                        '1200–1500 °C',
                        __("Ohaktoshdan chiqqan CaO bo'sh jins (qum) bilan birikib shlak hosil qiladi. Temir uglerodni yutib suyuqlanadi."),
                    ],
                    [
                        __('Havo puflanadigan joy: koksning yonishi'),
                        'C + O₂ = CO₂; CO₂ + C = 2CO',
                        '1800–2000 °C',
                        __("Issiq havo kirib koksni yondiradi. Shu yerda issiqlik va is gazi hosil bo'ladi."),
                    ],
                    [
                        __("Tubi: cho'yan va shlak"),
                        'Fe + C',
                        '1400–1500 °C',
                        __("Suyuq cho'yan pastga yig'iladi, yengil shlak uning ustida suzib, uni havodan himoya qiladi."),
                    ],
                ],
                'charge' => __('ruda, koks, ohaktosh'),
                'blast' => __('issiq havo'),
                'castIron' => __("cho'yan"),
            ],
            'theory' => __("Domna pechida temir oksidlari is gazi yordamida qaytariladi. Mahsulot — tarkibida taxminan 4–5% uglerod bor cho'yan, undan keyin po'lat olinadi. Cho'yan massasi rudadagi barcha temir olinadi va cho'yanning 95% i temir deb hisoblangan."),
            'formula' => 'Fe₂O₃ + 3CO = 2Fe + 3CO₂',
            'tasks' => [
                __('Pechga ohaktosh nima uchun solinadi?'),
                __('Fe₂O₃ da temirning massa ulushi qancha?'),
                __("Bekobod metallurgiya zavodida po'lat asosan nimadan eritiladi: rudadanmi, temir-tersakdanmi? Bilib oling."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function oilRefining(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Pech harorati'), 20, 370, 10, 350, '°C'),
                self::choice('fraction', __('Fraksiya'), ['0' => __('Gaz'), '1' => __('Benzin'), '2' => __('Kerosin'), '3' => __('Dizel'), '4' => __('Mazut')], '1'),
            ],
            'readouts' => [
                'boils' => __("Qaynash oralig'i"),
                'carbon' => __('Molekuladagi uglerod'),
                'use' => __('Ishlatilishi'),
                'state' => __('Shu haroratda'),
            ],
            'labels' => [
                'names' => [__('gaz'), __('benzin'), __('kerosin'), __("dizel yoqilg'isi"), __('mazut')],
                'uses' => [
                    __('gaz balloni, kimyo xomashyosi'),
                    __("avtomobil yoqilg'isi"),
                    __("samolyot yoqilg'isi"),
                    __('yuk mashinasi va traktorlar'),
                    __("yoqilg'i, moylar, bitum"),
                ],
                'below' => __('40 °C dan past'),
                'stays' => __('suyuq holda pastda qoladi'),
                'rises' => __("bug'lanib ko'tariladi"),
                'furnace' => __('pech'),
            ],
            'theory' => __("Neft — har xil uglevodorodlar aralashmasi. Pechda qizdirilgan neft bug'i kolonnada ko'tarilib soviydi: qaynash harorati yuqori bo'lgan moddalar pastroqda, past bo'lganlari yuqoriroqda suyuqlanadi. Chegaralar taxminiy, zavodlarda biroz farq qiladi."),
            'formula' => null,
            'tasks' => [
                __("Pech 200 °C bo'lsa, qaysi fraksiyalar ajraladi?"),
                __("Molekulasi katta moddaning qaynash harorati qanday bo'ladi?"),
                __("Buxoro va Farg'ona neftni qayta ishlash zavodlari qanday mahsulot chiqaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function hydrocarbons(): array
    {
        return [
            'controls' => [
                self::choice('series', __('Qator'), ['alkane' => __('Alkan'), 'alkene' => __('Alken'), 'alkyne' => __('Alkin')], 'alkane'),
                self::range('carbons', __('Uglerod atomlari'), 1, 10, 1, 3),
            ],
            'readouts' => [
                'formula' => __('Formula'),
                'name' => __('Nomi'),
                'general' => __('Umumiy formula'),
                'boils' => __('Qaynash harorati'),
                'state' => __('Xona haroratida'),
            ],
            'labels' => [
                'names' => [
                    'alkane' => [
                        __('metan'),
                        __('etan'),
                        __('propan'),
                        __('butan'),
                        __('pentan'),
                        __('geksan'),
                        __('geptan'),
                        __('oktan'),
                        __('nonan'),
                        __('dekan'),
                    ],
                    'alkene' => [
                        '—',
                        __('eten (etilen)'),
                        __('propen'),
                        __('buten-1'),
                        __('penten-1'),
                        __('geksen-1'),
                        __('gepten-1'),
                        __('okten-1'),
                        __('nonen-1'),
                        __('detsen-1'),
                    ],
                    'alkyne' => [
                        '—',
                        __('etin (atsetilen)'),
                        __('propin'),
                        __('butin-1'),
                        __('pentin-1'),
                        __('geksin-1'),
                        __('geptin-1'),
                        __('oktin-1'),
                        __('nonin-1'),
                        __('detsin-1'),
                    ],
                ],
                'gas' => __('gaz'),
                'liquid' => __('suyuqlik'),
                'boilScale' => __('Qaynash harorati'),
                'room' => '20 °C',
            ],
            'theory' => __("Gomologik qatorda qo'shni moddalar bir-biridan CH₂ guruhiga farq qiladi. Zanjir uzaygan sari molekulalar kuchliroq tortishadi va qaynash harorati ortadi. Alkenlarda bitta qo'sh bog', alkinlarda bitta uch bog' bor. Rasmda tekis sxema ko'rsatilgan, aslida zanjir egri-bugri."),
            'formula' => null,
            'tasks' => [
                __('Qaysi alkanlar xona haroratida gaz?'),
                __('C₇H₁₄ qaysi qatorga kiradi?'),
                __("Nega bitta uglerodli alken bo'lmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function polymers(): array
    {
        return [
            'controls' => [
                self::choice('polymer', __('Polimer'), [
                    'pe' => __('Polietilen'),
                    'pvc' => __('Polivinilxlorid'),
                    'rubber' => __('Kauchuk'),
                    'starch' => __('Kraxmal'),
                    'protein' => __('Oqsil'),
                ], 'pe'),
                self::range('progress', __('Jarayon'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi davom etsin"), true),
            ],
            'readouts' => [
                'monomer' => __('Monomer'),
                'type' => __('Reaksiya turi'),
                'chain' => __('Zanjirdagi halqalar'),
                'use' => __('Qayerda uchraydi'),
            ],
            'labels' => [
                'polymerization' => __('polimerlanish'),
                'condensation' => __('polikondensatlanish (suv ajraladi)'),
                'uses' => [
                    'pe' => __('paketlar, plyonka, quvurlar'),
                    'pvc' => __('deraza romi, linoleum'),
                    'rubber' => __('shina, rezina buyumlar'),
                    'starch' => __('kartoshka, guruch, un'),
                    'protein' => __("go'sht, tuxum, ipak, jun"),
                ],
            ],
            'theory' => __("Polimerlanishda qo'sh bog' uzilib, monomerlar qo'shimcha mahsulotsiz birikadi. Polikondensatlanishda har bir birikishda kichik molekula, ko'pincha suv ajraladi. Haqiqiy zanjirda minglab halqa bo'ladi, bu yerda 24 tasi ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __("Tabiiy va sun'iy polimerlarga misol keltiring."),
                __('Ustyurtdagi gaz-kimyo majmuasida polietilen nimadan olinadi?'),
                __("Kraxmal hosil bo'lishida suv qayerdan chiqadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function equilibrium(): array
    {
        return [
            'controls' => [
                self::choice('reaction', __('Reaksiya'), ['no2' => '2NO₂ ⇄ N₂O₄', 'nh3' => 'N₂ + 3H₂ ⇄ 2NH₃'], 'no2'),
                self::range('temperature', __('Harorat'), 0, 500, 10, 60, '°C'),
                self::range('pressure', __('Bosim'), 1, 300, 1, 1, __('atm')),
                self::toggle('catalyst', __('Katalizator'), false),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'product' => __('Muvozanatda mahsulot ulushi'),
                'state' => __('Hozir'),
                'rates' => __('Muvozanatga kelishi'),
            ],
            'labels' => [
                'balanced' => __('muvozanat: ikki tezlik teng'),
                'right' => __("o'ngga siljiyapti"),
                'left' => __('chapga siljiyapti'),
                'catalyzed' => __("tez (ulush o'zgarmaydi)"),
                'normal' => __('sekin'),
                'time' => __('vaqt'),
                'share' => __('Mahsulot ulushi'),
            ],
            'theory' => __("Muvozanatda to'g'ri va teskari reaksiyalar bir xil tezlikda boradi. Tashqi sharoit o'zgarsa, muvozanat shu o'zgarishni kamaytiradigan tomonga siljiydi (Le Shatelye tamoyili). Ikkala reaksiya issiqlik chiqaradi, gaz molekulalari soni esa kamayadi. Hisob ideal gaz va o'zgarmas ΔH, ΔS uchun, vaqt shartli."),
            'formula' => null,
            'tasks' => [
                __("NO₂ ni muzli suvga solsangiz, qo'ng'ir rang nega ochlashadi?"),
                __("Ammiak sanoatda nega 400–500 °C va yuqori bosimda olinadi? Past haroratda mahsulot ko'proq-ku!"),
                __('Katalizator muvozanatni siljitadimi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function galvanicCell(): array
    {
        return [
            'controls' => [
                self::choice('left', __('Chap elektrod'), ['Mg' => 'Mg', 'Zn' => 'Zn', 'Fe' => 'Fe', 'Cu' => 'Cu', 'Ag' => 'Ag'], 'Zn'),
                self::choice('right', __("O'ng elektrod"), ['Mg' => 'Mg', 'Zn' => 'Zn', 'Fe' => 'Fe', 'Cu' => 'Cu', 'Ag' => 'Ag'], 'Cu'),
                self::toggle('bridge', __("Tuz ko'prigi"), true),
            ],
            'readouts' => [
                'voltage' => __('EYK'),
                'anode' => __('Anodda (−)'),
                'cathode' => __('Katodda (+)'),
                'flow' => __("Elektronlar yo'li"),
            ],
            'labels' => [
                'same' => __("metallar bir xil: tok yo'q"),
                'noBridge' => __("ko'priksiz zanjir uzuq"),
                'bridge' => __("tuz ko'prigi"),
            ],
            'theory' => __("Faolroq metall elektron berib eriydi (anod), elektronlar sim orqali ikkinchi metallga o'tadi va u yerda eritmadagi ionlar qaytariladi (katod). Tuz ko'prigi eritmalar zaryadini tenglashtirib, zanjirni yopadi. EYK standart potensiallar farqi bo'yicha hisoblangan (1 mol/l, 25 °C)."),
            'formula' => __('E = E(katod) − E(anod)'),
            'tasks' => [
                __('Eng katta kuchlanish beradigan juftni toping.'),
                __('Zn–Cu elementida qaysi plastinka yengillashadi?'),
                __('Elektroliz galvanik elementdan nimasi bilan farq qiladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alkaliMetals(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Qaysi metall'), ['Li' => 'Li', 'Na' => 'Na', 'K' => 'K', 'Rb' => 'Rb', 'Cs' => 'Cs', 'Ca' => 'Ca'], 'Na'),
                self::toggle('indicator', __('Fenolftalein tomizish'), true),
                self::button('restart', __("Yana bir bo'lak tashlash")),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'shells' => __('Elektron qobiqlar soni'),
                'melting' => __('Suyuqlanish harorati'),
                'look' => __("Ko'rinishi"),
            ],
            'labels' => [
                'Li' => __('sokin, erimay suzadi'),
                'Na' => __("eriydi, sharcha bo'lib yuguradi"),
                'K' => __('binafsharang alanga bilan yonadi'),
                'Rb' => __('darhol yonadi va portlaydi'),
                'Cs' => __('suvga tegishi bilan portlaydi'),
                'Ca' => __("cho'kadi, pufakchalar chiqaradi"),
                'outer' => __('tashqi elektron'),
                'finished' => __("ishqor hosil bo'ldi"),
            ],
            'theory' => __("Ishqoriy metall tashqi qobig'idagi yagona elektronni oson beradi. Guruhda pastga tushgan sari atom kattalashadi, elektron yadrodan uzoqlashadi va faollik ortadi. Kalsiyda ikkita tashqi elektron bor, u suv bilan sekinroq ta'sirlashadi. Bu tajribalar xavfli, faqat animatsiyada sinang."),
            'formula' => null,
            'tasks' => [
                __('Natriy nega kerosin ostida saqlanadi?'),
                __('Eritma nega pushti rangga kiradi?'),
                __("Fransiyni suvga tashlasa nima bo'ladi deb o'ylaysiz?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function flameTest(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Tuz tarkibidagi metall'), [
                    'none' => __('Tuzsiz'),
                    'Li' => 'Li',
                    'Na' => 'Na',
                    'K' => 'K',
                    'Ca' => 'Ca',
                    'Sr' => 'Sr',
                    'Ba' => 'Ba',
                    'Cu' => 'Cu',
                ], 'Na'),
            ],
            'readouts' => ['colour' => __('Alanga rangi'), 'lines' => __('Yorqin chiziqlar'), 'use' => __('Qayerda uchraydi')],
            'labels' => [
                'colours' => [
                    'Li' => __("to'q qizil"),
                    'Na' => __('sariq rang'),
                    'K' => __('och binafsha'),
                    'Ca' => __("g'isht-qizil"),
                    'Sr' => __('alvon qizil'),
                    'Ba' => __("sarg'ish yashil"),
                    'Cu' => __('yashil rang'),
                    'none' => __("och ko'k"),
                ],
                'uses' => [
                    'Li' => __('batareyalar'),
                    'Na' => __("osh tuzi, sariq ko'cha chiroqlari"),
                    'K' => __("o'g'itlar"),
                    'Ca' => __('ohaktosh, suyak'),
                    'Sr' => __('qizil mushaklar'),
                    'Ba' => __('yashil mushaklar'),
                    'Cu' => __('simlar, mis kuporosi'),
                    'none' => __('tabiiy gaz alangasi'),
                ],
                'spectrum' => __('Spektr, nm'),
            ],
            'theory' => __("Alangada atom energiya oladi va elektroni yuqori pog'onaga chiqadi. Qaytib tushganda atom faqat o'ziga xos rangdagi yorug'lik chiqaradi, shuning uchun rang bo'yicha metallni aniqlash mumkin. Eng yorqin chiziq va polosalar yaxlitlab ko'rsatilgan."),
            'formula' => null,
            'tasks' => [
                __("Gaz plitasiga tuzli suv tomsa, alanga nega sarg'ayadi?"),
                __('Litiy va stronsiy alangasini qanday ajratasiz?'),
                __('Yulduzlar tarkibini olimlar qanday biladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function halogens(): array
    {
        return [
            'controls' => [
                self::choice('halogen', __('Galogen'), ['Cl' => 'Cl₂', 'Br' => 'Br₂', 'I' => 'I₂'], 'Cl'),
                self::choice('salt', __('Tuz eritmasi'), ['Cl' => 'KCl', 'Br' => 'KBr', 'I' => 'KI'], 'Br'),
            ],
            'readouts' => [
                'equation' => __('Tenglama'),
                'electrons' => __('Elektron berish'),
                'look' => __("Ko'rinishi"),
                'state' => __('Oddiy modda holati'),
            ],
            'labels' => [
                'none' => __('reaksiya bormaydi'),
                'same' => __("yangi modda hosil bo'lmaydi"),
                'out' => ['Br' => __("eritma to'q sariq bo'ladi (brom)"), 'I' => __("eritma qo'ng'ir bo'ladi (yod)"), 'Cl' => '—'],
                'state' => [
                    'Cl' => __("sarg'ish yashil gaz"),
                    'Br' => __("qizil-qo'ng'ir suyuqlik"),
                    'I' => __("to'q kulrang kristall"),
                ],
                'electron' => __("elektron o'tadi ↑"),
                'noElectron' => __("elektron o'tmaydi"),
                'weaker' => __('faollik kamayadi →'),
            ],
            'theory' => __("Galogen atomiga tashqi qobig'ini to'ldirish uchun bitta elektron yetishmaydi. Atom qancha kichik bo'lsa, elektronni shuncha kuchli tortadi. Shuning uchun xlor brom va yodni, brom esa yodni tuzlaridan siqib chiqaradi."),
            'formula' => null,
            'tasks' => [
                __("KCl eritmasiga brom qo'shilsa nima bo'ladi?"),
                __('Yod kraxmal bilan qanday rang beradi?'),
                __('Suvni xlorlash nima uchun kerak?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function soap(): array
    {
        return [
            'controls' => [
                self::toggle('soap', __('Sovun bor'), true),
                self::range('progress', __('Jarayon'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi davom etsin"), true),
            ],
            'readouts' => [
                'equation' => __('Sovun olinishi'),
                'stage' => __('Yuvish bosqichi'),
                'head' => __('Molekula boshi'),
                'tail' => __('Molekula dumi'),
            ],
            'labels' => [
                'equation' => __("yog' + 3NaOH = glitserin + 3 sovun"),
                'stages' => [
                    __('Sovun molekulalari suvda tarqaldi'),
                    __("Dumlari yog'ga botib, uni o'rab oldi"),
                    __("Yog' tomchisi matodan ajralib, suvga o'tdi"),
                    __("Sovunsiz: suv yog'ni ho'llamaydi, dog' qoladi"),
                ],
                'head' => __('–COO⁻Na⁺, suvni yoqtiradi'),
                'tail' => __("uglevodorod zanjiri, yog'ni yoqtiradi"),
                'headShort' => __('suvga intiladi'),
                'tailShort' => __("yog'ga intiladi"),
                'fat' => __("yog' dog'i"),
            ],
            'theory' => __("Yog' — glitserin va yuqori karbon kislotalarning murakkab efiri. Uni ishqor bilan qaynatsa, glitserin va sovun hosil bo'ladi. Sovun molekulalari yog' tomchisini o'rab (mitsella), suvga o'tkazadi."),
            'formula' => null,
            'tasks' => [
                __("Nega yog'li idish faqat suv bilan yuvilmaydi?"),
                __("Qattiq suvda sovun nega yomon ko'piradi?"),
                __("O'simlik moyi nega suyuq, dumba yog'i nega qattiq?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function organicClasses(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Sinf'), [
                    'alcohol' => __('Spirt'),
                    'aldehyde' => __('Aldegid'),
                    'acid' => __('Karbon kislota'),
                    'amine' => __('Amin'),
                    'ester' => __('Murakkab efir'),
                ], 'alcohol'),
                self::range('carbons', __('Zanjirdagi uglerod'), 1, 5, 1, 2),
            ],
            'readouts' => [
                'formula' => __('Formula'),
                'group' => __('Funksional guruh'),
                'name' => __('Nomi'),
                'general' => __('Umumiy formula'),
            ],
            'labels' => [
                'names' => [
                    'alcohol' => [__('metanol'), __('etanol'), __('propanol-1'), __('butanol-1'), __('pentanol-1')],
                    'aldehyde' => [__('metanal (formaldegid)'), __('etanal'), __('propanal'), __('butanal'), __('pentanal')],
                    'acid' => [
                        __('chumoli kislota'),
                        __('sirka kislota'),
                        __('propion kislota'),
                        __('moy kislota'),
                        __('valerian kislota'),
                    ],
                    'amine' => [__('metilamin'), __('etilamin'), __('propilamin'), __('butilamin'), __('pentilamin')],
                    'ester' => [__('metilformiat'), __('metilatsetat'), __('metilpropionat'), __('metilbutirat'), __('metilvalerat')],
                ],
                'kinds' => [
                    'alcohol' => [
                        __('Spirtlar'),
                        __("Gidroksil guruhi –OH suv bilan vodorod bog' hosil qiladi, shuning uchun kichik spirtlar suvda cheksiz eriydi. Metanol — o'ta zaharli!"),
                    ],
                    'aldehyde' => [
                        __('Aldegidlar'),
                        __("Kumush oksidning ammiakdagi eritmasi bilan idish devorida «kumush ko'zgu» hosil qiladi."),
                    ],
                    'acid' => [
                        __('Karbon kislotalar'),
                        __('Karboksil guruhi vodorod ionini berishi mumkin, shuning uchun eritmasi nordon va lakmusni qizartiradi.'),
                    ],
                    'amine' => [
                        __('Aminlar'),
                        __("Azot atomi vodorod ionini biriktirib oladi, shuning uchun aminlar asos xossasini ko'rsatadi."),
                    ],
                    'ester' => [
                        __('Murakkab efirlar'),
                        __("Kislota va spirtdan hosil bo'ladi. Ko'pchiligi meva hidli, yog'lar ham shu sinfga kiradi."),
                    ],
                ],
            ],
            'theory' => __('Funksional guruh — organik moddaning kimyoviy xossasini belgilaydigan atomlar guruhi. Bir sinfdagi moddalarda guruh bir xil, faqat uglerod zanjiri uzunligi har xil. Sariq rang bilan funksional guruh ajratilgan.'),
            'formula' => null,
            'tasks' => [
                __("Etanol va sirka kislotadan qaysi murakkab efir hosil bo'ladi?"),
                __("Spirtni oksidlasa, qaysi sinf moddasi hosil bo'ladi?"),
                __('Aminokislotada qaysi ikki guruh bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function electronOrbitals(): array
    {
        return [
            'controls' => [
                self::choice('orbital', __('Orbital'), ['1s' => '1s', '2s' => '2s', '2px' => '2pₓ', '2py' => '2pᵧ', '2pz' => '2p𝓏', '3dxy' => '3dₓᵧ', '3dz2' => '3d (z²)'], '2px'),
                self::button('again', __("Bulutni qayta yig'ish")),
            ],
            'readouts' => [
                'shell' => __("Energetik pog'ona"),
                'shape' => __('Shakli'),
                'count' => __("Pog'onachadagi orbitallar soni"),
                'most' => __("Pog'onachaga sig'adigan elektronlar"),
                'dots' => __('Qayd etilgan nuqtalar'),
            ],
            'labels' => [
                'shapes' => ['s' => __('Shar'), 'p' => __('Gantel'), 'd' => __("To'rt yaproqli")],
                'notes' => [
                    's' => __("s-orbital shar shaklida, yo'nalishi yo'q. 2s da ichki va tashqi bulut orasida elektron deyarli bo'lmaydigan qatlam bor."),
                    'p' => __("p-orbital ikki pallali gantelga o'xshaydi. Uchta p-orbital o'zaro perpendikulyar: x, y va z o'qlari bo'ylab."),
                    'd' => __("d-orbitallar uchinchi pog'onadan boshlanadi, ular beshta. Ranglar to'lqin funksiyasining ishorasini bildiradi."),
                ],
            ],
            'theory' => __("Elektronning aniq yo'li yo'q: uni faqat ma'lum joyda uchratish ehtimoli bor. Atomni minglab marta “suratga olsak”, nuqtalar bulut hosil qiladi. Elektron ko'p uchraydigan (taxminan 90%) soha orbital deyiladi. Bitta orbitalga spini qarama-qarshi ikkita elektron sig'adi."),
            'formula' => 'N = 2n²',
            'tasks' => [
                __('2pₓ, 2pᵧ va 2p𝓏 ni solishtiring: ular nimasi bilan farq qiladi?'),
                __("Uchinchi pog'onaga jami nechta elektron sig'adi?"),
                __("Nega yadro yaqinida p-orbital nuqtalari yo'q?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function molecularGeometry(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Molekula'), ['becl2' => 'BeCl₂', 'co2' => 'CO₂', 'bf3' => 'BF₃', 'ch4' => 'CH₄', 'nh3' => 'NH₃', 'h2o' => 'H₂O', 'sf6' => 'SF₆'], 'ch4'),
                self::toggle('names', __("Erkin elektron juftlarni ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['hybrid' => __('Gibridlanish'), 'angle' => __('Valent burchak'), 'shape' => __('Shakli'), 'polar' => __('Molekula qutbliligi')],
            'labels' => [
                'facts' => [
                    'becl2' => ['hybrid' => 'sp', 'angle' => '180°', 'shape' => __('Chiziqli'), 'polar' => __('Qutbsiz')],
                    'co2' => ['hybrid' => 'sp', 'angle' => '180°', 'shape' => __('Chiziqli'), 'polar' => __('Qutbsiz')],
                    'bf3' => ['hybrid' => 'sp²', 'angle' => '120°', 'shape' => __('Yassi uchburchak'), 'polar' => __('Qutbsiz')],
                    'ch4' => ['hybrid' => 'sp³', 'angle' => '109,5°', 'shape' => __('Tetraedr'), 'polar' => __('Qutbsiz')],
                    'nh3' => ['hybrid' => 'sp³', 'angle' => '107°', 'shape' => __('Uchburchakli piramida'), 'polar' => __('Qutbli')],
                    'h2o' => ['hybrid' => 'sp³', 'angle' => '104,5°', 'shape' => __('Burchakli'), 'polar' => __('Qutbli')],
                    'sf6' => ['hybrid' => 'sp³d²', 'angle' => '90°', 'shape' => __('Oktaedr'), 'polar' => __('Qutbsiz')],
                ],
                'notes' => [
                    'becl2' => __("Berilliyda ikkita bog' bor va erkin juft yo'q: ular bir-biridan eng uzoqqa, 180° ga ketadi."),
                    'co2' => __("Ikkita qo'shbog' qarama-qarshi tomonda: qutbliliklari bir-birini yo'qotadi."),
                    'bf3' => __("Uchta bog' bir tekislikda 120° dan joylashadi."),
                    'ch4' => __("To'rtta teng bog' fazoda tetraedr uchlariga yo'naladi."),
                    'nh3' => __("Bitta erkin juft bog'larni itarib, burchakni 109,5° dan 107° ga kichraytiradi."),
                    'h2o' => __('Ikkita erkin juft kuchliroq itaradi: burchak 104,5°. Shu sababli suv qutbli va yaxshi erituvchi.'),
                    'sf6' => __("Oltita bog' oktaedr uchlariga yo'naladi, qo'shni bog'lar orasi 90°."),
                ],
            ],
            'theory' => __("Bog' hosil bo'lishida har xil orbitallar aralashib, bir xil gibrid orbitallarga aylanadi. Bog'lovchi va erkin elektron juftlar bir-birini itaradi va eng uzoq joylashishga intiladi — molekula shakli shundan kelib chiqadi. Erkin juftlar bog'lovchi juftlardan kuchliroq itaradi."),
            'formula' => null,
            'tasks' => [
                __('CH₄, NH₃ va H₂O burchaklarini tartiblang va sababini ayting.'),
                __("CO₂ da bog'lar qutbli, nega molekula qutbsiz?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbonAllotropes(): array
    {
        return [
            'controls' => [
                self::choice('model', __("Shakl o'zgarishi"), ['diamond' => __('Olmos'), 'graphite' => __('Grafit'), 'graphene' => __('Grafen'), 'fullerene' => __('Fulleren C₆₀'), 'nanotube' => __('Nanotrubka')], 'diamond'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['near' => __("Har bir atomning qo'shnilari"), 'hard' => __('Qattiqligi'), 'current' => __("Tok o'tkazishi"), 'use' => __("Qo'llanishi")],
            'labels' => [
                'facts' => [
                    'diamond' => ['near' => '4', 'hard' => __("Moos bo'yicha 10"), 'current' => __("O'tkazmaydi"), 'use' => __('Kesish, zargarlik')],
                    'graphite' => ['near' => '3', 'hard' => __("Moos bo'yicha 1–2"), 'current' => __("O'tkazadi"), 'use' => __('Qalam, elektrod')],
                    'graphene' => ['near' => '3', 'hard' => __("Po'latdan mustahkam"), 'current' => __("Juda yaxshi o'tkazadi"), 'use' => __('Elektronika')],
                    'fullerene' => ['near' => '3', 'hard' => __('Yumshoq kristall'), 'current' => __("Yarimo'tkazgich"), 'use' => __('Tibbiyot, quyosh elementlari')],
                    'nanotube' => ['near' => '3', 'hard' => __('Juda mustahkam'), 'current' => __("Tuzilishiga bog'liq"), 'use' => __('Kompozit materiallar')],
                ],
                'notes' => [
                    'diamond' => __("Har bir atom to'rtta qo'shnisi bilan mustahkam kovalent bog'langan: butun kristall bitta ulkan molekula."),
                    'graphite' => __("Qatlam ichida bog'lar kuchli, qatlamlar orasida esa kuchsiz. Qalam yozganda qatlamlar ko'chib qoladi."),
                    'graphene' => __("Grafitning bitta atom qalinligidagi qatlami. 2010-yilda uni o'rganganlarga Nobel mukofoti berilgan."),
                    'fullerene' => __("60 atomdan iborat “futbol to'pi”: 12 ta beshburchak va 20 ta oltiburchak."),
                    'nanotube' => __("Naychaga o'ralgan grafen qatlami, diametri bir necha nanometr."),
                ],
            ],
            'theory' => __("Bitta elementning bir nechta oddiy modda hosil qilishi allotropiya deyiladi. Uglerod shakl o'zgarishlarida atomlar bir xil, farq faqat ularning bog'lanish tartibida. Hammasi yonganda bir xil modda — CO₂ hosil bo'ladi."),
            'formula' => 'C + O₂ → CO₂',
            'tasks' => [
                __('Olmos nega qattiq, grafit nega yumshoq?'),
                __("Grafit nega tokni o'tkazadi, olmos esa yo'q?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function isomerism(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Izomeriya turi'), ['chain' => __('Uglerod zanjiri'), 'position' => __("Guruh o'rni"), 'group' => __('Funksional guruh'), 'cistrans' => __('Sis-trans'), 'optical' => __('Optik')], 'chain'),
                self::toggle('names', __("Nomlarini ko'rsatish"), true),
                self::toggle('spin', __('Sekin aylantirish'), false),
            ],
            'readouts' => ['formula' => __('Molekulyar formula'), 'boil' => __('Qaynash harorati')],
            'labels' => [
                'facts' => [
                    'chain' => ['formula' => 'C₄H₁₀', 'boil' => '−0,5 °C / −11,7 °C'],
                    'position' => ['formula' => 'C₃H₈O', 'boil' => '97 °C / 82 °C'],
                    'group' => ['formula' => 'C₂H₆O', 'boil' => '78 °C / −24 °C'],
                    'cistrans' => ['formula' => 'C₄H₈', 'boil' => '3,7 °C / 0,9 °C'],
                    'optical' => ['formula' => 'C₃H₆O₃', 'boil' => __('Bir xil')],
                ],
                'names' => [
                    'chain' => [__('Butan'), __('Izobutan')],
                    'position' => [__('Propanol-1'), __('Propanol-2')],
                    'group' => [__('Etanol'), __('Dimetil efir')],
                    'cistrans' => [__('Sis-buten-2'), __('Trans-buten-2')],
                    'optical' => [__('Sut kislota'), __("Ko'zgudagi aksi")],
                ],
                'notes' => [
                    'chain' => __("Zanjir to'g'ri yoki tarmoqlangan. Tarmoqlangan molekulalar bir-biriga zich yopishmaydi, shuning uchun pastroq haroratda qaynaydi."),
                    'position' => __('Zanjir bir xil, lekin OH guruhi boshqa uglerodda turadi.'),
                    'group' => __('Bir xil atomlardan spirt ham, efir ham tuziladi: xossalari butunlay boshqa.'),
                    'cistrans' => __("Qo'shbog' atrofida aylanish yo'q: metil guruhlari bir tomonda (sis) yoki qarama-qarshi tomonda (trans) qotib qoladi."),
                    'optical' => __("To'rt xil guruhli uglerod ikki xil joylashadi: o'ng va chap qo'l kabi, ularni ustma-ust qo'yib bo'lmaydi."),
                ],
            ],
            'theory' => __("Izomerlar — molekulyar formulasi bir xil, lekin tuzilishi va xossalari turlicha moddalar. Organik moddalar soni millionlab bo'lishining asosiy sabablaridan biri shu."),
            'formula' => null,
            'tasks' => [
                __("C₅H₁₂ ning nechta izomeri bor? Tuzib ko'ring."),
                __('Etanol suyuqlik, dimetil efir esa gaz. Sababi nimada?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function benzene(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), ['benzene' => __('Benzol'), 'toluene' => __('Toluol'), 'phenol' => __('Fenol'), 'aniline' => __('Anilin')], 'benzene'),
                self::choice('view', __('Tasvir turi'), ['cloud' => __('Elektron buluti'), 'kekule' => __('Kekule formulasi')], 'cloud'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'bond' => __("C–C bog' uzunligi"), 'use' => __('Ishlatilishi')],
            'labels' => [
                'bonds' => ['cloud' => __('Hammasi 0,140 nm'), 'kekule' => __('0,134 / 0,154 nm (kutilgan)')],
                'facts' => [
                    'benzene' => ['formula' => 'C₆H₆', 'use' => __('Plastmassa, tola')],
                    'toluene' => ['formula' => 'C₆H₅CH₃', 'use' => __("Erituvchi, bo'yoq")],
                    'phenol' => ['formula' => 'C₆H₅OH', 'use' => __('Smola, dori')],
                    'aniline' => ['formula' => 'C₆H₅NH₂', 'use' => __("Bo'yoq, dori")],
                ],
                'notes' => [
                    'benzene' => __("Oltita p-elektron alohida qo'shbog'larda emas, halqaning ustida va ostida umumiy bulut hosil qiladi."),
                    'toluene' => __("Bitta vodorod o'rnida metil guruhi: halqa reaksiyaga osonroq kirishadi."),
                    'phenol' => __("OH guruhi halqaga bog'langan. Fenol kuchsiz kislota xossasiga ega va zaharli."),
                    'aniline' => __('Aminoguruhli hosila, kuchsiz asos. Zinin uni nitrobenzoldan olgan.'),
                ],
            ],
            'theory' => __("Benzolda bir va qo'shbog'lar navbatlashsa, bog' uzunliklari har xil bo'lar edi. Tajriba esa oltita bog' ham bir xil ekanini ko'rsatadi. Umumiy pi-bulut halqani barqaror qiladi, shuning uchun benzol ko'proq o'rin olish reaksiyasiga kirishadi."),
            'formula' => 'C₆H₆ + Br₂ → C₆H₅Br + HBr',
            'tasks' => [
                __("Ikki ko'rinishni almashtirib, bog' uzunligini solishtiring."),
                __('Benzol nega bromli suvni oddiy sharoitda rangsizlantirmaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function proteinStructure(): array
    {
        return [
            'controls' => [
                self::choice('level', __('Tuzilish darajasi'), [1 => __('Birlamchi'), 2 => __('Ikkilamchi'), 3 => __('Uchlamchi'), 4 => __("To'rtlamchi")], '1'),
                self::choice('fold', __('Taxlanish turi'), ['helix' => __('α-spiral'), 'sheet' => __('β-qatlam')], 'helix'),
                self::button('next', __('Keyingi daraja')),
            ],
            'readouts' => ['bond' => __("Ushlab turuvchi bog'lar"), 'example' => __('Misol')],
            'labels' => [
                'facts' => [
                    1 => [__("Peptid bog'"), __('Insulin: 51 ta aminokislota')],
                    2 => [__("Vodorod bog'lar"), __('Soch keratini, ipak')],
                    3 => [__("Disulfid, ion va gidrofob bog'lar"), __('Mioglobin')],
                    4 => [__("Zanjirlar orasidagi bog'lar"), __('Gemoglobin: 4 ta zanjir')],
                ],
                'notes' => [
                    1 => __("Aminokislotalar peptid bog' bilan ketma-ket ulangan. Ularning tartibi DNK da yozilgan."),
                    2 => __("Zanjir spiralga o'raladi yoki buklangan qatlam hosil qiladi. “Taxlanish turi”ni almashtirib ko'ring."),
                    3 => __("Spirallar ixcham sharchaga taxlanadi. Oqsil shu shaklda o'z vazifasini bajaradi."),
                    4 => __('Bir nechta zanjir birlashib, bitta ishchi molekula hosil qiladi.'),
                ],
            ],
            'theory' => __("Oqsillar 20 xil aminokislotadan tuziladi. Qizdirish, kislota yoki og'ir metall tuzlari ta'sirida zanjir yoyilib ketadi — bu denaturatsiya. Birlamchi tuzilish saqlanib qoladi, lekin oqsil ishlamay qo'yadi: pishgan tuxum buning misoli."),
            'formula' => 'H₂N–CHR–COOH',
            'tasks' => [
                __("Qaysi darajada zanjir uzunligi o'zgarmay, shakli o'zgaradi?"),
                __("Denaturatsiyada qaysi bog'lar saqlanib qoladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function moleAvogadro(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    'h2o' => __('Suv'),
                    'fe' => __('Temir'),
                    'al' => __('Alyuminiy'),
                    'nacl' => __('Osh tuzi'),
                    's' => __('Oltingugurt'),
                    'sugar' => __('Shakar'),
                    'o2' => __('Kislorod (gaz)'),
                    'co2' => __('Karbonat angidrid'),
                ], 'h2o'),
                self::range('amount', __('Modda miqdori'), 0.5, 5, 0.5, 1, __('mol')),
            ],
            'readouts' => ['molar' => __('Molyar massa'), 'mass' => __('Massa'), 'volume' => __('Hajm'), 'count' => __('Molekulalar (formula birliklar)'), 'atoms' => __('Atomlar soni')],
            'labels' => [
                'litre' => __('1 litr (10 × 10 × 10 cm)'),
                'solid' => __("Zarrachalar soni bir xil, lekin massasi va hajmi har xil: atomlarning og'irligi va o'lchami turlicha."),
                'gas' => __('Normal sharoitda (0 °C, 101,3 kPa) istalgan gazning 1 moli 22,4 l joy egallaydi.'),
            ],
            'theory' => __("Mol — 6,02·10²³ ta zarracha bor modda miqdori. Bu son Avogadro soni deyiladi. Uni moddaning molyar massasi (g/mol) bog'laydi: molyar massa son jihatdan nisbiy molekulyar massaga teng."),
            'formula' => 'n = m / M = N / Nₐ = V / 22,4',
            'tasks' => [
                __('1 mol suv bilan 1 mol shakar hajmini solishtiring.'),
                __('Kislorod va CO₂ hajmi nega bir xil, massasi esa har xil?'),
                __('90 g suvda necha mol bor?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ammoniaSynthesis(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Harorat'), 250, 650, 10, 450, '°C'),
                self::range('pressure', __('Bosim'), 1, 60, 1, 30, __('MPa')),
                self::toggle('catalyst', __('Temir katalizator'), true),
                self::button('restart', __('Qaytadan boshlash')),
            ],
            'readouts' => ['now' => __('Hozirgi NH₃ ulushi'), 'equilibrium' => __('Muvozanatdagi NH₃ ulushi'), 'speed' => __('Reaksiya tezligi')],
            'labels' => [
                'title' => 'N₂ + 3H₂ ⇌ 2NH₃ + Q',
                'speeds' => ['low' => __('Juda sekin'), 'middle' => __("O'rtacha sur'at"), 'high' => __('Tez')],
                'notes' => [
                    'bare' => __("Katalizatorsiz reaksiya deyarli ketmaydi: azotning uch karra bog'i juda mustahkam. Muvozanat ulushi esa o'zgarmaydi."),
                    'poor' => __('Tez, lekin unum past: reaksiya issiqlik chiqaradi, qizdirish muvozanatni chapga suradi.'),
                    'slow' => __('Unum yuqori, ammo reaksiya sekin: zavod uchun foydasiz.'),
                    'good' => __('Yaxshi murosa: 400–500 °C, 15–30 MPa va katalizator.'),
                ],
            ],
            'theory' => __("4 hajm gazdan 2 hajm gaz hosil bo'ladi, shuning uchun yuqori bosim ammiak tomonga suradi (Le Shatelye tamoyili). Sanoatda reaksiyaga kirmagan gaz qaytadan reaktorga yuboriladi. Olingan ammiakdan o'g'it tayyorlanadi: Navoiy va Chirchiqdagi zavodlar shunday ishlaydi."),
            'formula' => 'N₂ + 3H₂ ⇌ 2NH₃',
            'tasks' => [
                __("Haroratni 300 °C ga tushiring: unum va tezlik qanday o'zgaradi?"),
                __("Katalizatorni o'chirib-yoqing: muvozanat ulushi o'zgaradimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alkanes(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'methane' => __('Metan'),
                    'ethane' => __('Etan'),
                    'propane' => __('Propan'),
                    'butane' => __('n-butan'),
                    'iso' => __('Izobutan'),
                    'hexane' => __('n-geksan'),
                    'cycloprop' => __('Siklopropan'),
                    'cyclohex' => __('Siklogeksan'),
                ], 'methane'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'methane' => __('Tabiiy gazning asosi. Tetraedr, burchak 109,5°.'),
                    'ethane' => __("C–C oddiy bog' atrofida erkin aylanadi."),
                    'propane' => __('Butan bilan birga suyultirilgan gaz.'),
                    'butane' => __("Zanjir zigzag bo'ladi, chunki burchak 109,5°."),
                    'iso' => __('2-metilpropan: n-butan izomeri, formulasi bir xil.'),
                    'hexane' => __('Benzin tarkibidagi suyuqlik, erituvchi.'),
                    'cycloprop' => __('Burchak 60° ga siqilgan, shuning uchun halqa oson ochiladi.'),
                    'cyclohex' => __('Halqa tekis emas, “kreslo” shaklida.'),
                ],
                'formulas' => [],
            ],
            'theory' => __("Alkanlarda faqat oddiy bog'lar bor. Qo'shni a'zolar CH₂ guruhiga farq qiladi — gomologik qator. Asosiy reaksiyalari: yonish va radikal o'rin olish."),
            'formula' => 'CₙH₂ₙ₊₂,  CₙH₂ₙ',
            'tasks' => [
                __('Pentanning nechta izomeri bor?'),
                __('Alkan va sikloalkan formulasini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alkenesAlkynes(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'ethene' => __('Etilen'),
                    'propene' => __('Propen'),
                    'butene' => __('Buten-2 (trans)'),
                    'butadiene' => __('Butadiyen-1,3'),
                    'isoprene' => __('Izopren'),
                    'ethyne' => __('Atsetilen'),
                    'propyne' => __('Propin'),
                ], 'ethene'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'ethene' => __('Tekis molekula, 120°. Polietilen xomashyosi.'),
                    'propene' => __('Polipropilen olinadi.'),
                    'butene' => __("Qo'shbog' aylanmaydi, shuning uchun sis va trans izomer bor."),
                    'butadiene' => __('Sintetik kauchuk monomeri.'),
                    'isoprene' => __("Tabiiy kauchuk bo'lagi."),
                    'ethyne' => __('Chiziqli, 180°. Alangasi 3000 °C dan issiq — payvandlash.'),
                    'propyne' => __("Uchbog'li uglerod sp-gibridlangan."),
                ],
                'formulas' => [],
            ],
            'theory' => __("π-bog' kuchsizroq bo'lgani uchun birikish reaksiyasi boradi: brom suvi va kaliy permanganat rangsizlanadi. Shu orqali to'yinmagan birikma aniqlanadi."),
            'formula' => 'CₙH₂ₙ,  CₙH₂ₙ₋₂',
            'tasks' => [
                __('sp³, sp², sp uglerodga bittadan misol toping.'),
                __("Markovnikov qoidasini propen va HBr da qo'llang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alcoholsPhenols(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'methanol' => __('Metanol'),
                    'ethanol' => __('Etanol'),
                    'propanol' => __('Propanol-2'),
                    'glycol' => __('Etilenglikol'),
                    'glycerol' => __('Glitserin'),
                    'phenol' => __('Fenol'),
                ], 'methanol'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'methanol' => __("Juda zaharli: ozginasi ko'r qiladi. Ichimlik emas!"),
                    'ethanol' => __('Dezinfeksiya va erituvchi; organizmga zararli.'),
                    'propanol' => __('Antiseptik salfetkalar tarkibida.'),
                    'glycol' => __('Antifriz, zaharli.'),
                    'glycerol' => __("Uch atomli spirt: kosmetika, dori. Cu(OH)₂ bilan ko'k eritma beradi."),
                    'phenol' => __('−OH bevosita benzol halqasida, kuchsiz kislota. FeCl₃ bilan binafsha rang.'),
                ],
                'formulas' => [],
            ],
            'theory' => __("−OH guruhlari orasida vodorod bog' hosil bo'ladi, shuning uchun spirtlar o'xshash massali alkandan ancha yuqori haroratda qaynaydi va suvda eriydi."),
            'formula' => 'CₙH₂ₙ₊₁OH',
            'tasks' => [
                __('Etanol va dimetil efir izomermi?'),
                __('Glitserinni etanoldan qanday ajratasiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function aldehydesKetones(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), ['methanal' => __('Formaldegid'), 'ethanal' => __('Atsetaldegid'), 'propanal' => __('Propanal'), 'acetone' => __('Atseton'), 'benzal' => __('Benzaldegid')], 'methanal'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'methanal' => __("40 % li eritmasi — formalin. O'tkir hidli, zaharli."),
                    'ethanal' => __("Etanol oksidlanganda hosil bo'ladi."),
                    'propanal' => __('Atseton bilan izomer.'),
                    'acetone' => __('Eng oddiy keton, lak eritadi.'),
                    'benzal' => __('Achchiq bodom hidi.'),
                ],
                'formulas' => [],
            ],
            'theory' => __("Aldegidda C=O guruhi zanjir oxirida va H bilan bog'langan, ketonda ikki uglerod orasida. Aldegid oson oksidlanadi: kumush ko'zgu reaksiyasini beradi, keton esa bermaydi."),
            'formula' => 'R–CHO,  R–CO–R′',
            'tasks' => [
                __("“Kumush ko'zgu” tajribasida nima oksidlanadi?"),
                __('Propanal va atsetonni qanday farqlaysiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function carboxylicAcids(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'formic' => __('Chumoli kislota'),
                    'acetic' => __('Sirka kislota'),
                    'oxalic' => __('Shovul kislota'),
                    'lactic' => __('Sut kislota'),
                    'citric' => __('Limon kislota'),
                    'benzoic' => __('Benzoy kislota'),
                    'stearic' => __('Stearin kislota'),
                ], 'formic'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'formic' => __("Chumoli va qichitqi o'tda bor."),
                    'acetic' => __('6–9 % li eritmasi — sirka.'),
                    'oxalic' => __('Ikki asosli, shovulda bor.'),
                    'lactic' => __('Qatiqda va charchagan muskulda.'),
                    'citric' => __('Uch asosli, sitrus mevalarda.'),
                    'benzoic' => __('Konservant (tuzi E211).'),
                    'stearic' => __("Yog' kislotasi: sovun va sham."),
                ],
                'formulas' => [],
            ],
            'theory' => __("−COOH guruhida H kation bo'lib ajraladi, shuning uchun kislotalar metall, asos va tuz bilan ta'sirlashadi. Zanjir uzaygan sari eruvchanlik kamayadi."),
            'formula' => 'R–COOH ⇄ R–COO⁻ + H⁺',
            'tasks' => [
                __('Sirka va soda reaksiyasida qaysi gaz chiqadi?'),
                __('Shovul kislota nega ikki asosli?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function estersFats(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), ['ether' => __('Dietil efir'), 'ethylac' => __('Etilatsetat'), 'isoam' => __('Izoamilatsetat'), 'fat' => __("Yog' (tributirin)"), 'soap' => __('Natriy atsetat')], 'ether'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'ether' => __('Oddiy efir, birinchi narkoz vositasi.'),
                    'ethylac' => __('Murakkab efir: kislota + spirt. Meva hidli erituvchi.'),
                    'isoam' => __('Banan va nok hidi.'),
                    'fat' => __("Glitserin va uch kislota qoldig'i. Sariyog'da oz miqdorda bor."),
                    'soap' => __("Yog' ishqor bilan parchalansa, kislota tuzi — sovun hosil bo'ladi; bu eng oddiy misol."),
                ],
                'formulas' => [],
            ],
            'theory' => __("Kislota va spirt sulfat kislota ishtirokida murakkab efir va suv beradi (eterifikatsiya); reaksiya qaytar. Qattiq yog'da to'yingan, moyda to'yinmagan kislota ko'p."),
            'formula' => 'R–COOH + R′–OH ⇄ R–COO–R′ + H₂O',
            'tasks' => [
                __('Moyni margaringa qanday aylantiradilar?'),
                __('Etilatsetat qaysi kislota va spirtdan olinadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbohydrates(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), ['chain' => __('Glukoza (ochiq zanjir)'), 'ring' => __('Glukoza (halqa)'), 'fruct' => __('Fruktoza'), 'ribose' => __('Riboza'), 'sucrose' => __('Saxaroza')], 'chain'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'chain' => __('Aldegidospirt: beshta −OH va bitta −CHO.'),
                    'ring' => __("Eritmada asosan olti a'zoli halqa."),
                    'fruct' => __('Glukoza izomeri, asal va mevada, eng shirin tabiiy shakar.'),
                    'ribose' => __('RNK tarkibidagi pentoza.'),
                    'sucrose' => __('Glukoza + fruktoza: oddiy shakar.'),
                ],
                'formulas' => [],
            ],
            'theory' => __("Monosaxaridlar gidrolizlanmaydi, disaxarid ikkita, polisaxarid (kraxmal, sellyuloza) minglab monosaxaridga parchalanadi. Kraxmal yod bilan ko'karadi. Model atomlar bog'lanishini ko'rsatadi, stereoizomerlarni ajratmaydi."),
            'formula' => 'C₆H₁₂O₆,  C₁₂H₂₂O₁₁',
            'tasks' => [
                __("Nega glukoza “kumush ko'zgu” beradi, saxaroza esa yo'q?"),
                __("Nonni uzoq chaynasangiz nega shirin bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function aminesAminoAcids(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'methylamine' => __('Metilamin'),
                    'aniline' => __('Anilin'),
                    'nitro' => __('Nitrobenzol'),
                    'glycine' => __('Glitsin'),
                    'alanine' => __('Alanin'),
                    'cysteine' => __('Sistein'),
                    'dipeptide' => __('Glitsil-glitsin'),
                ], 'methylamine'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'methylamine' => __('Ammiakdan kuchliroq asos, baliq hidi.'),
                    'aniline' => __("Bo'yoqlar xomashyosi, zaharli."),
                    'nitro' => __('Zinin reaksiyasida anilinga qaytariladi.'),
                    'glycine' => __('Eng oddiy aminokislota.'),
                    'alanine' => __('Yon guruhi −CH₃.'),
                    'cysteine' => __('Oltingugurtli: soch va tirnoqda.'),
                    'dipeptide' => __("Ikki aminokislota peptid bog' −CO–NH− bilan ulangan."),
                ],
                'formulas' => [],
            ],
            'theory' => __("Aminokislotada ham −NH₂ (asos), ham −COOH (kislota) bor: ular amfoter. Bir-biri bilan peptid bog' orqali ulanib, oqsil hosil qiladi."),
            'formula' => 'H₂N–CHR–COOH',
            'tasks' => [
                __("Dipeptid hosil bo'lganda qaysi modda ajraladi?"),
                __('Anilin nega ammiakdan kuchsiz asos?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function nitrogenCompounds(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'n2' => __('Azot'),
                    'nh3' => __('Ammiak (−3)'),
                    'n2h4' => __('Gidrazin (−2)'),
                    'hno2' => __('Nitrit kislota (+3)'),
                    'hno3' => __('Nitrat kislota (+5)'),
                    'n2o5' => __('Azot (V) oksid'),
                ], 'n2'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'n2' => __("Uchbog' juda mustahkam, shuning uchun inert. Havoning 78 % i."),
                    'nh3' => __("Piramida, o'tkir hid, o'g'it xomashyosi."),
                    'n2h4' => __("Raketa yoqilg'isi."),
                    'hno2' => __('Faqat eritmada mavjud.'),
                    'hno3' => __('Kuchli oksidlovchi. Mis bilan vodorod emas, azot oksidi chiqaradi.'),
                    'n2o5' => __('Suv bilan nitrat kislota beradi.'),
                ],
                'formulas' => ['nh3' => 'NH₃', 'n2h4' => 'N₂H₄', 'hno2' => 'HNO₂', 'hno3' => 'HNO₃', 'n2o5' => 'N₂O₅'],
            ],
            'theory' => __("Azot aylanishi: chaqmoq va tugunak bakteriyalar havodagi azotni bog'laydi, o'simlik uni oqsilga aylantiradi. Sanoatda: N₂ → NH₃ → NO → NO₂ → HNO₃."),
            'formula' => '4NO₂ + O₂ + 2H₂O → 4HNO₃',
            'tasks' => [
                __('Nitrat kislota suyultirilganda Cu bilan qanday gaz beradi?'),
                __("Ortiqcha nitratli o'g'it nega xavfli?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sulfurPhosphorus(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    's8' => __('Oltingugurt S₈'),
                    'h2s' => __('Vodorod sulfid'),
                    'so2' => __('Oltingugurt (IV) oksid'),
                    'so3' => __('Oltingugurt (VI) oksid'),
                    'h2so4' => __('Sulfat kislota'),
                    'p4' => __('Oq fosfor P₄'),
                    'h3po4' => __('Fosfat kislota'),
                ], 's8'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    's8' => __('Sakkiz atomli “toj”.'),
                    'h2s' => __("Palag'da tuxum hidi, zaharli gaz."),
                    'so2' => __("Kislotali yomg'ir sababchisi."),
                    'so3' => __('Suv bilan sulfat kislota beradi.'),
                    'h2so4' => __('Kislotani suvga quying, aksincha emas!'),
                    'p4' => __('Tetraedr, juda faol va zaharli. Qizil fosfor esa polimer.'),
                    'h3po4' => __("Uch asosli; superfosfat o'g'iti va ichimliklarda."),
                ],
                'formulas' => ['so2' => 'SO₂', 'so3' => 'SO₃', 'h2so4' => 'H₂SO₄', 'h3po4' => 'H₃PO₄'],
            ],
            'theory' => __('Sulfat kislota sanoatda uch bosqichda olinadi: FeS₂ yoqiladi → SO₂ katalizator V₂O₅ da SO₃ ga oksidlanadi → SO₃ konsentrlangan kislotaga yuttiriladi.'),
            'formula' => '2SO₂ + O₂ ⇄ 2SO₃,  SO₃ + H₂O → H₂SO₄',
            'tasks' => [
                __('SO₃ nega bevosita suvga yuttirilmaydi?'),
                __('S va P ning yuqori oksidlanish darajasini toping.'),
            ],
        ];
    }
}
