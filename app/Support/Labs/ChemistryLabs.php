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
}
