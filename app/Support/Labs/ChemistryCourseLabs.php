<?php

namespace App\Support\Labs;

/**
 * 7–11-sinf kimyo darsligidagi tushuncha, qonun va hisoblashlarga oid laboratoriyalar.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait ChemistryCourseLabs
{
    /**
     * @return Lab
     */
    private static function atomsMolecules(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'h2' => __('Vodorod'),
                    'o2' => __('Kislorod'),
                    'n2' => __('Azot'),
                    'h2o' => __('Suv'),
                    'co2' => __('Karbonat angidrid'),
                    'nh3' => __('Ammiak'),
                    'ch4' => __('Metan'),
                ], 'h2o'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'h2' => __('Ikki vodorod atomi — eng yengil molekula.'),
                    'o2' => __('Nafas olishda shu molekuladan foydalanamiz.'),
                    'n2' => __("Havoning beshdan to'rt qismi shu molekulalardan iborat."),
                    'h2o' => __('Bitta kislorod va ikki vodorod, burchagi 104,5°.'),
                    'co2' => __('Uch atom bir chiziqda turadi.'),
                    'nh3' => __('Azot tepasida, uch vodorod asosida: piramida.'),
                    'ch4' => __("Uglerod markazda, to'rt vodorod atrofida."),
                ],
                'formulas' => [],
            ],
            'theory' => __("Atom — kimyoviy bo'linmaydigan eng kichik zarracha. Atomlar birikib molekula hosil qiladi, molekula esa moddaning xossasini saqlaydi. Molekulada nechta va qanday atom borligini formula ko'rsatadi."),
            'formula' => null,
            'tasks' => [__('Qaysi molekulalar bir xil atomlardan tuzilgan?'), __('Metan molekulasida nechta atom bor?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function butlerovTheory(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'ethanol' => __('Etanol'),
                    'ether' => __('Dimetil efir'),
                    'butane' => __('n-butan'),
                    'isobutane' => __('Izobutan'),
                    'propanal' => __('Propanal'),
                    'acetone' => __('Atseton'),
                ], 'ethanol'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'ethanol' => __('C₂H₆O: suyuqlik, 78 °C da qaynaydi, natriy bilan reaksiyaga kirishadi.'),
                    'ether' => __('Xuddi shu C₂H₆O, lekin gaz: −24 °C da qaynaydi, natriyga befarq.'),
                    'butane' => __("C₄H₁₀, to'g'ri zanjir: −0,5 °C da qaynaydi."),
                    'isobutane' => __('C₄H₁₀, tarmoqlangan: −12 °C da qaynaydi.'),
                    'propanal' => __("C₃H₆O: C=O zanjir chetida, aldegid, kumush ko'zgu beradi."),
                    'acetone' => __("C₃H₆O: C=O o'rtada, keton, kumush ko'zgu bermaydi."),
                ],
                'formulas' => [],
            ],
            'theory' => __("Butlerov qoidalari: molekulada atomlar valentligiga ko'ra ma'lum tartibda bog'langan; modda xossasi faqat tarkibiga emas, tuzilishiga ham bog'liq; atomlar bir-biriga ta'sir qiladi; tuzilishni bilib xossani, xossani bilib tuzilishni aytish mumkin."),
            'formula' => null,
            'tasks' => [__('Etanol va dimetil efirning formulasini va qaynash haroratini solishtiring.'), __("Uglerod har doim nechta bog' hosil qilgan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function benzeneHomologs(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Modda'), [
                    'toluene' => __('Toluol'),
                    'ethyl' => __('Etilbenzol'),
                    'ortho' => __('orto-ksilol'),
                    'meta' => __('meta-ksilol'),
                    'para' => __('para-ksilol'),
                    'cumene' => __('Kumol'),
                ], 'toluene'),
                self::toggle('spin', __('Sekin aylantirish'), true),
            ],
            'readouts' => ['formula' => __('Molekulyar formulasi'), 'mass' => __('Molyar massasi')],
            'labels' => [
                'notes' => [
                    'toluene' => __('Metilbenzol: erituvchi va portlovchi moddalar xomashyosi.'),
                    'ethyl' => __('Undan stirol olinadi.'),
                    'ortho' => __('1,2-dimetilbenzol: guruhlar yonma-yon.'),
                    'meta' => __('1,3-dimetilbenzol: bitta uglerod oralab.'),
                    'para' => __('1,4-dimetilbenzol: guruhlar qarama-qarshi, lavsan tolasi shundan boshlanadi.'),
                    'cumene' => __('Izopropilbenzol: undan fenol va atseton olinadi.'),
                ],
                'formulas' => [],
            ],
            'theory' => __("Benzol gomologlarida halqadagi vodorod o'rnini alkil radikali egallaydi, umumiy formulasi CₙH₂ₙ₋₆. Ikki o'rinbosar bo'lsa, uch xil joylashadi: orto (1,2), meta (1,3) va para (1,4)."),
            'formula' => 'CₙH₂ₙ₋₆',
            'tasks' => [__('C₈H₁₀ formulaga nechta aren mos keladi?'), __('Para-ksilol nega ortoga qaraganda oson kristallanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function chemistrySubject(): array
    {
        return [
            'controls' => [
                self::choice('object', __('Jism'), ['water' => __('Stakandagi suv'), 'nail' => __('Temir mix'), 'salt' => __('Osh tuzi')], 'water'),
                self::range('zoom', __('Kattalashtirish'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi yursin"), true),
            ],
            'readouts' => ['level' => __("Nimani ko'ryapmiz"), 'scale' => __("O'lchami")],
            'labels' => [
                'levels' => [__('Jism'), __('Zarrachalar'), __('Bitta atom')],
                'notes' => [
                    'water' => [__("Stakan ichida suv — ko'z bilan ko'ramiz."), __("Suv molekulalari to'xtovsiz harakatlanadi."), __('Kislorod atomi: yadro atrofida 8 elektron.')],
                    'nail' => [__('Mix — jism, temir — modda.'), __('Temir atomlari qator-qator joylashgan.'), __('Temir atomi: 26 elektron.')],
                    'salt' => [__('Tuz uyumi mayda kristallardan iborat.'), __('Kristallda natriy va xlor ionlari navbatma-navbat turadi.'), __('Natriy atomi: 11 elektron.')],
                ],
            ],
            'theory' => __('Kimyo — moddalar, ularning tarkibi, tuzilishi, xossalari va bir-biriga aylanishi haqidagi fan. Jism moddadan, modda molekula yoki ionlardan, ular esa atomlardan tuzilgan.'),
            'formula' => null,
            'tasks' => [__('Mix, stakan, temir, suv: qaysilari jism, qaysilari modda?'), __('Osh tuzi kristalli nimalardan tuzilgan?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function substanceProperties(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['iron' => __('Temir'), 'copper' => __('Mis'), 'sulfur' => __('Oltingugurt'), 'paraffin' => __('Parafin'), 'salt' => __('Osh tuzi')], 'iron'),
                self::choice('test', __('Sinov usuli'), ['water' => __('Suvga solish'), 'heat' => __('Qizdirish'), 'current' => __('Tok ulash'), 'magnet' => __('Magnit')], 'water'),
                self::range('temperature', __('Harorat'), 20, 1600, 10, 200, '°C', ['test' => ['heat']]),
            ],
            'readouts' => ['density' => __('Zichligi'), 'melting' => __('Suyuqlanish harorati'), 'current' => __("Tok o'tkazadimi"), 'magnet' => __('Magnitga tortiladimi')],
            'labels' => [
                'yes' => __('ha'),
                'no' => __("yo'q"),
                'results' => [
                    'water' => [
                        'dissolves' => __('Tuz suvda erib ketdi: eruvchanlik — fizik xossa.'),
                        'floats' => __('Zichligi suvnikidan kichik, shuning uchun suzib yuradi.'),
                        'sinks' => __("Zichligi suvnikidan katta, cho'kadi."),
                    ],
                    'heat' => ['melted' => __("Suyuqlandi, lekin modda o'sha-o'sha qoldi."), 'solid' => __('Hali qattiq: haroratni oshiring.')],
                    'current' => ['yes' => __("Lampochka yondi: tok o'tkazadi."), 'no' => __("Lampochka yonmadi: tok o'tkazmaydi.")],
                    'magnet' => ['yes' => __('Magnitga tortildi.'), 'no' => __("Magnit ta'sir qilmadi.")],
                ],
            ],
            'theory' => __("Fizik xossalar moddani boshqa moddaga aylantirmasdan aniqlanadi: rangi, hidi, zichligi, suyuqlanish harorati, tok o'tkazishi, magnitga tortilishi. Har bir moddaning o'z xossalari majmui bor — uni shundan taniymiz."),
            'formula' => null,
            'tasks' => [__('Mis va temirni qaysi sinov bilan ajratasiz?'), __('Qaysi modda suvda suzadi? Nega?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function pureMixtures(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Namuna'), ['water' => __('Distillangan suv'), 'sea' => __('Dengiz suvi'), 'oxygen' => __('Kislorod'), 'air' => __('Havo'), 'sand' => __('Qum va temir')], 'water'),
            ],
            'readouts' => ['kind' => __('Turi'), 'parts' => __('Necha xil modda'), 'boiling' => __('Qaynash harorati')],
            'labels' => [
                'kinds' => [__('Sof modda'), __('Bir jinsli aralashma'), __('Har jinsli aralashma')],
                'range' => __("o'zgarib boradi"),
                'separate' => __('Magnit temirni ajratadi'),
                'time' => __('Vaqt'),
                'rises' => __("harorat ko'tarilib boradi"),
                'flat' => __("harorat o'zgarmaydi"),
                'notes' => [
                    'water' => __('Faqat H₂O molekulalari. Qaynaganda harorat 100 °C da turadi.'),
                    'sea' => __("Suv orasida Na⁺ va Cl⁻ ionlari bor. Suv bug'langan sari harorat ko'tariladi."),
                    'oxygen' => __('Bir xil O₂ molekulalari.'),
                    'air' => __('Azot, kislorod, argon va boshqa gazlar aralashmasi.'),
                    'sand' => __("Zarrachalar ko'zga ko'rinadi, temirni magnit tortib oladi."),
                ],
            ],
            'theory' => __("Sof modda bir xil zarrachalardan iborat, tarkibi va xossalari doimiy. Aralashmada bir necha modda bor va har biri o'z xossasini saqlaydi. Bir jinsli aralashmada zarrachalar ko'zga ko'rinmaydi, har jinslisida ko'rinadi."),
            'formula' => null,
            'tasks' => [__('Havo sof moddami yoki aralashmami?'), __('Qum va temir kukunini qanday ajratasiz?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function atomicMolecularTheory(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Harorat'), -50, 180, 1, 25, '°C'),
                self::button('dye', __("Bo'yoq tomizish")),
            ],
            'readouts' => ['state' => __('Hozirgi holati'), 'speed' => __('Molekula tezligi')],
            'labels' => [
                'states' => [__('Qattiq (muz)'), __('Suyuq (suv)'), __("Gaz (bug')")],
                'notes' => [
                    __('Molekulalar joyida tebranadi.'),
                    __("Molekulalar bir-biri yonida sirpanadi, bo'yoq asta tarqaladi."),
                    __('Molekulalar uzoqlashib, butun hajmga tarqaladi.'),
                ],
            ],
            'theory' => __("Moddalar molekula va atomlardan tuzilgan, ular orasida bo'shliq bor va ular doim harakatda. Harorat qancha yuqori bo'lsa, harakat shuncha tez. Bo'yoqning suvda o'z-o'zidan tarqalishi (diffuziya) shuni isbotlaydi."),
            'formula' => null,
            'tasks' => [__("Bo'yoq issiq suvda tezroq tarqaladimi? Sinab ko'ring."), __("Muzda bo'yoq nega tarqalmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function elementSymbols(): array
    {
        return [
            'controls' => [
                self::choice('element', __('Element'), [
                    'H' => 'H',
                    'C' => 'C',
                    'N' => 'N',
                    'O' => 'O',
                    'Na' => 'Na',
                    'Al' => 'Al',
                    'S' => 'S',
                    'Cl' => 'Cl',
                    'K' => 'K',
                    'Ca' => 'Ca',
                    'Fe' => 'Fe',
                    'Cu' => 'Cu',
                    'Ag' => 'Ag',
                    'Au' => 'Au',
                ], 'Fe'),
            ],
            'readouts' => ['latin' => __('Lotincha nomi'), 'number' => __('Tartib raqami'), 'mass' => __('Nisbiy atom massasi')],
            'labels' => [
                'names' => [
                    'H' => __('Vodorod'),
                    'C' => __('Uglerod'),
                    'N' => __('Azot'),
                    'O' => __('Kislorod'),
                    'Na' => __('Natriy'),
                    'Al' => __('Alyuminiy'),
                    'S' => __('Oltingugurt'),
                    'Cl' => __('Xlor'),
                    'K' => __('Kaliy'),
                    'Ca' => __('Kalsiy'),
                    'Fe' => __('Temir'),
                    'Cu' => __('Mis'),
                    'Ag' => __('Kumush'),
                    'Au' => __('Oltin'),
                ],
                'notes' => [
                    'H' => __("“Suv tug'diruvchi” degani. O'qilishi: ash."),
                    'C' => __("“Ko'mir” so'zidan. O'qilishi: se."),
                    'N' => __("O'qilishi: en. Havoning asosiy qismi."),
                    'O' => __("“Kislota tug'diruvchi” degani. O'qilishi: o."),
                    'Na' => __("O'qilishi: natriy. Osh tuzi tarkibida bor."),
                    'Al' => __("O'qilishi: alyuminiy. Yengil metall."),
                    'S' => __("O'qilishi: es. Sariq nometall."),
                    'Cl' => __("Yunoncha “sariq-yashil” so'zidan."),
                    'K' => __("Arabcha “ishqor” so'zidan kelib chiqqan."),
                    'Ca' => __("“Ohak” so'zidan. Suyaklarda bor."),
                    'Fe' => __("O'qilishi: ferrum. Eng ko'p ishlatiladigan metall."),
                    'Cu' => __("Kipr oroli nomidan. O'qilishi: kuprum."),
                    'Ag' => __("“Oq, yaltiroq” degani. O'qilishi: argentum."),
                    'Au' => __("“Tong shafag'i” bilan bog'liq. O'qilishi: aurum."),
                ],
            ],
            'data' => [
                'elements' => [
                    'H' => ['Hydrogenium', 1, 1],
                    'C' => ['Carboneum', 6, 12],
                    'N' => ['Nitrogenium', 7, 14],
                    'O' => ['Oxygenium', 8, 16],
                    'Na' => ['Natrium', 11, 23],
                    'Al' => ['Aluminium', 13, 27],
                    'S' => ['Sulfur', 16, 32],
                    'Cl' => ['Chlorum', 17, 35.5],
                    'K' => ['Kalium', 19, 39],
                    'Ca' => ['Calcium', 20, 40],
                    'Fe' => ['Ferrum', 26, 56],
                    'Cu' => ['Cuprum', 29, 64],
                    'Ag' => ['Argentum', 47, 108],
                    'Au' => ['Aurum', 79, 197],
                ],
            ],
            'theory' => __('Kimyoviy element — yadro zaryadi bir xil atomlar turi. Belgilarni 1814-yilda Y. Berselius taklif qilgan: lotincha nomning birinchi yoki birinchi va yana bitta harfi. Belgi butun dunyoda bir xil yoziladi.'),
            'formula' => null,
            'tasks' => [__("Qaysi elementlarning belgisi o'zbekcha nomiga o'xshamaydi?"), __('Belgini bekitib, nomidan topishga harakat qiling.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function simpleComplex(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), [
                    'o2' => __('Kislorod O₂'),
                    's8' => __('Oltingugurt S₈'),
                    'fe' => __('Temir Fe'),
                    'h2o' => __('Suv H₂O'),
                    'co2' => __('Karbonat angidrid CO₂'),
                    'h2so4' => __('Sulfat kislota H₂SO₄'),
                ], 'h2o'),
            ],
            'readouts' => ['kind' => __('Turi'), 'elements' => __('Elementlar soni'), 'atoms' => __('Zarrachadagi atomlar')],
            'labels' => [
                'simple' => __('Oddiy modda'),
                'complex' => __('Murakkab modda'),
                'notes' => [
                    'o2' => __('Ikki bir xil atom: oddiy modda.'),
                    's8' => __("Halqada sakkizta oltingugurt atomi, boshqa element yo'q."),
                    'fe' => __('Metall alohida atomlardan tuzilgan.'),
                    'h2o' => __("Vodorod va kislorod kimyoviy bog'langan."),
                    'co2' => __('Uglerod va kislorod: ikki element.'),
                    'h2so4' => __('Vodorod, oltingugurt va kislorod: uch element.'),
                ],
            ],
            'theory' => __("Oddiy modda bitta element atomlaridan, murakkab modda (birikma) ikki yoki undan ortiq element atomlaridan tuzilgan. Birikma aralashmadan farq qiladi: uning elementlari kimyoviy bog'langan."),
            'formula' => null,
            'tasks' => [__('S₈ da sakkizta atom bor. U nega oddiy modda?'), __('Sulfat kislotada necha xil element bor?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function metalsNonmetals(): array
    {
        return [
            'controls' => [
                self::choice('material', __('Namuna'), ['cu' => __('Mis'), 'fe' => __('Temir'), 'al' => __('Alyuminiy'), 's' => __('Oltingugurt'), 'p' => __('Qizil fosfor'), 'graphite' => __('Grafit')], 'cu'),
                self::choice('test', __('Sinov usuli'), ['hammer' => __("Bolg'a zarbasi"), 'current' => __("Tok o'tkazish"), 'heat' => __("Issiqlik o'tkazish")], 'hammer'),
            ],
            'readouts' => ['kind' => __('Turi'), 'result' => __('Natija')],
            'labels' => [
                'metal' => __('Metall modda'),
                'nonmetal' => __('Nometall'),
                'wax' => __('mum tomchilari'),
                'results' => [
                    'hammer' => [__('yassilandi, sinmadi'), __('maydalanib ketdi')],
                    'current' => [__("tok o'tkazadi"), __("tok o'tkazmaydi")],
                    'heat' => [__("issiqlik o'tdi, mum erib tushdi"), __("issiqlikni yomon o'tkazadi")],
                ],
                'notes' => [
                    'cu' => __("Elektr simlari shundan: tokni juda yaxshi o'tkazadi."),
                    'fe' => __("Po'lat va cho'yan asosi."),
                    'al' => __("Yengil va bolg'alanuvchan: folga va samolyotlar uchun."),
                    's' => __("Sariq mo'rt kristallar."),
                    'p' => __('Gugurt qutisining yon tomonida bor.'),
                    'graphite' => __("Qalam o'zagi: nometall, lekin tok o'tkazadi."),
                ],
            ],
            'theory' => __("Metallar yaltiroq, bolg'alanuvchan, tok va issiqlikni yaxshi o'tkazadi, chunki ularda erkin elektronlar bor. Nometallar odatda mo'rt va tok o'tkazmaydi. Istisno: grafit nometall bo'lsa ham tok o'tkazadi."),
            'formula' => null,
            'tasks' => [__("Bolg'a zarbasidan qaysi moddalar sindi?"), __('Nega simlar misdan yasaladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function relativeAtomicMass(): array
    {
        return [
            'controls' => [
                self::choice('element', __('Element'), ['H' => 'H', 'C' => 'C', 'N' => 'N', 'O' => 'O', 'Na' => 'Na', 'S' => 'S', 'Fe' => 'Fe'], 'O'),
                self::range('units', __('Birliklar soni'), 1, 60, 1, 8, ''),
            ],
            'readouts' => ['units' => __("Qo'yilgan birliklar"), 'real' => __('Ularning haqiqiy massasi'), 'state' => __('Tarozi')],
            'labels' => [
                'light' => __('birliklar yengil'),
                'heavy' => __("birliklar og'ir"),
                'even' => __('muvozanatda'),
                'title' => __('Tarozini tenglang'),
                'hint' => __("Birliklar sonini o'zgartirib, ikki palla tenglashguncha davom eting."),
                'found' => __('Topdingiz! Shu son elementning nisbiy atom massasi.'),
                'unit' => __("1/12 C bo'laklari"),
            ],
            'theory' => __("Atomlar juda yengil, shuning uchun ularning massasi uglerod-12 atomi massasining 1/12 qismi bilan solishtiriladi. Nisbiy atom massa atom shu birlikdan necha marta og'irligini ko'rsatadi, o'lchov birligi yo'q."),
            'formula' => __('Ar = m(atom) / (1/12 · m(C))'),
            'tasks' => [__('Kislorod atomini muvozanatga keltiring.'), __("Oltingugurt atomi kisloroddan necha marta og'ir?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function massFraction(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['h2o' => 'H₂O', 'co2' => 'CO₂', 'caco3' => 'CaCO₃', 'fe2o3' => 'Fe₂O₃', 'fe3o4' => 'Fe₃O₄', 'nh4no3' => 'NH₄NO₃', 'h2so4' => 'H₂SO₄'], 'h2o'),
                self::range('mass', __('Namuna massasi'), 10, 500, 10, 100, __('g')),
            ],
            'readouts' => ['molar' => __('Molekulyar massa (Mr)'), 'most' => __("Eng ko'p element"), 'mass' => __('Uning massasi')],
            'labels' => ['count' => __('Hisoblash')],
            'theory' => __("Elementning massa ulushi — uning birikmadagi massasining butun modda massasiga nisbati. Hisoblash: atom massasi × atomlar soni ÷ molekulyar massa × 100%. Barcha ulushlar yig'indisi 100% ga teng."),
            'formula' => 'w = Ar · n / Mr · 100%',
            'tasks' => [__('Qaysi temir rudasi boyroq: Fe₂O₃ yoki Fe₃O₄?'), __('100 g ammiakli selitrada qancha azot bor?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function valenceFormulas(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi element'), ['H' => 'H', 'Na' => 'Na', 'Mg' => 'Mg', 'Ca' => 'Ca', 'Al' => 'Al', 'C' => 'C', 'P' => 'P', 'S' => 'S'], 'Al'),
                self::choice('second', __('Ikkinchi element'), ['O' => 'O', 'Cl' => 'Cl'], 'O'),
            ],
            'readouts' => ['valences' => __('Valentliklar'), 'common' => __('Umumiy karrali'), 'index' => __('Indekslar'), 'formula' => __('Formula')],
            'labels' => ['roman' => ['I', 'II', 'III', 'IV', 'V', 'VI'], 'note' => __("Barcha ilgaklar band: valentlik birliklari yig'indisi ikkala elementda teng.")],
            'theory' => __("Formula tuzish uchun: valentliklar yoziladi, ularning eng kichik umumiy karralisi topiladi va u har bir valentlikka bo'linadi. Chiqqan sonlar indeks bo'ladi."),
            'formula' => null,
            'tasks' => [__("Alyuminiy va kisloroddan formula tuzing, indekslarni oldin o'zingiz hisoblang."), __("Valentliklar teng bo'lsa indekslar qanday bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function massLaw(): array
    {
        return [
            'controls' => [
                self::choice('experiment', __('Tajriba'), ['candle' => __('Sham yonishi'), 'soda' => __('Soda va kislota'), 'nail' => __('Mix zanglashi'), 'salt' => __("Cho'kma tushishi")], 'candle'),
                self::toggle('closed', __('Idish yopiq'), false),
                self::range('progress', __('Reaksiya borishi'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi yursin"), true),
            ],
            'readouts' => ['before' => __('Boshida'), 'now' => __('Hozir'), 'gap' => __('Farq')],
            'labels' => [
                'closed' => __("Hech narsa chiqmaydi va kirmaydi: tarozi ko'rsatkichi o'zgarmaydi."),
                'notes' => [
                    'candle' => __("Karbonat angidrid va suv bug'i uchib ketadi, tarozi yengillashadi."),
                    'soda' => __('Karbonat angidrid pufakchalari chiqib ketadi.'),
                    'nail' => __("Temir havodagi kislorodni biriktirib og'irlashadi."),
                    'salt' => __("Gaz yo'q, faqat cho'kma: massa ochiq idishda ham o'zgarmaydi."),
                ],
            ],
            'theory' => __("Reaksiyaga kirishgan moddalar massasi hosil bo'lgan moddalar massasiga teng: atomlar yo'qolmaydi, faqat qayta guruhlanadi (M. Lomonosov, A. Lavuazye). Ochiq idishda gaz chiqib ketishi yoki havodan qo'shilishi mumkin."),
            'formula' => __("m(boshlang'ich) = m(mahsulot)"),
            'tasks' => [__("Zanglagan mix nega og'irlashadi?"), __('Har bir tajribani yopiq idishda takrorlang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function waterNature(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Harorat'), -30, 130, 1, 4, '°C'),
            ],
            'readouts' => ['state' => __('Hozirgi holati'), 'density' => __('Zichligi')],
            'labels' => [
                'states' => [__('Muz'), __('Suv'), __("Bug'")],
                'notes' => [
                    __("Panjarada bo'shliqlar bor: muz suvdan 9% yengil."),
                    __('Molekulalar zich, lekin erkin sirpanadi.'),
                    __("Bug' suvdan taxminan 1700 marta katta hajm egallaydi."),
                    __("4 °C atrofida suv eng zich bo'ladi va tubga cho'kadi."),
                ],
            ],
            'theory' => __("Yer yuzasining 71% ini suv qoplagan, uning faqat 2,5% i chuchuk. Muzda molekulalar vodorod bog'lar bilan olti qirrali panjara hosil qilib, orasida bo'shliq qoladi, shuning uchun muz suvdan yengil. Ko'llar tubida baliqlar qishda shu tufayli omon qoladi."),
            'formula' => null,
            'tasks' => [__("Zichlik eng katta bo'lgan haroratni grafikdan toping."), __('Suv quvurlari sovuqda nega yoriladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function solutionMaking(): array
    {
        return [
            'controls' => [
                self::range('salt', __('Tuz'), 1, 60, 1, 20, __('g')),
                self::range('water', __('Suv'), 50, 300, 5, 180, __('g')),
                self::button('again', __('Boshidan tayyorlash')),
            ],
            'readouts' => ['total' => __('Eritma massasi'), 'percent' => __('Konsentratsiyasi')],
            'labels' => [
                'salt' => __('tuz'),
                'water' => __('suv'),
                'steps' => [
                    [__('1. Tortish'), __('Tuzni tarozida tortib stakanga solamiz.')],
                    [__('2. Suv quyish'), __("Kerakli suvni silindrda o'lchab quyamiz: 1 ml suv 1 g.")],
                    [__('3. Aralashtirish'), __("Shisha tayoqcha bilan to'liq eriguncha aralashtiramiz.")],
                    [__('Eritma tayyor'), __("Tuz va suv miqdorini o'zgartirib, foizni kuzating.")],
                ],
            ],
            'theory' => __("Foiz konsentratsiya 100 g eritmada necha gramm erigan modda borligini bildiradi. Eritma massasi tuz va suv massalari yig'indisidir. 5% li eritma uchun 5 g tuz va 95 g suv kerak."),
            'formula' => __('w = m(tuz) / m(eritma) · 100%'),
            'tasks' => [__('200 g 10% li eritma tayyorlang.'), __("Eritmaga suv qo'shsangiz foiz qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function unknownTubes(): array
    {
        return [
            'controls' => [
                self::choice('tube', __('Probirka'), ['a' => __('1-probirka'), 'b' => __('2-probirka'), 'c' => __('3-probirka'), 'd' => __('4-probirka')], 'a'),
                self::choice('reagent', __('Reaktiv'), ['litmus' => __('Lakmus'), 'acid' => 'HCl', 'barium' => 'BaCl₂', 'silver' => 'AgNO₃'], 'litmus'),
                self::toggle('reveal', __("Javobni ko'rsatish"), false),
            ],
            'readouts' => ['sign' => __("Ko'ringan belgi"), 'answer' => __('Modda')],
            'labels' => [
                'signs' => [
                    'red' => __('lakmus qizardi'),
                    'blue' => __("lakmus ko'kardi"),
                    'violet' => __("rang o'zgarmadi"),
                    'nothing' => __("o'zgarish yo'q"),
                    'gas' => __('gaz pufakchalari'),
                    'white' => __("oq cho'kma"),
                    'brown' => __("qo'ng'ir cho'kma"),
                    'yellow' => __("och sariq cho'kma"),
                ],
                'answers' => ['hcl' => 'HCl', 'naoh' => 'NaOH', 'na2so4' => 'Na₂SO₄', 'na2co3' => 'Na₂CO₃'],
                'why' => [
                    'hcl' => __("Xlorid kislota: lakmus qizaradi, kumush nitrat oq cho'kma beradi."),
                    'naoh' => __("Ishqor: lakmus ko'karadi, kislotada gaz chiqmaydi."),
                    'na2so4' => __("Sulfat: lakmus o'zgarmaydi, bariy bilan oq cho'kma."),
                    'na2co3' => __('Karbonat: kislotada karbonat angidrid chiqaradi.'),
                ],
            ],
            'theory' => __("Noma'lum moddani belgilariga qarab topamiz: lakmus muhitni, kislota karbonatni (gaz), bariy tuzi sulfat va karbonatni (oq cho'kma), kumush nitrat xloridni ko'rsatadi. Xulosa bir necha sinovdan keyin chiqariladi."),
            'formula' => null,
            'tasks' => [__("Ochmasdan oldin to'rttala moddani toping."), __('Eng kam reaktiv bilan aniqlash tartibini tuzing.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function molarMass(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['h2o' => 'H₂O', 'nacl' => 'NaCl', 'fe' => 'Fe', 'co2' => 'CO₂', 'h2so4' => 'H₂SO₄', 'sugar' => 'C₁₂H₂₂O₁₁'], 'h2o'),
                self::range('mass', __('Massasi'), 1, 350, 1, 36, __('g')),
            ],
            'readouts' => ['molar' => __('Molyar massa'), 'moles' => __('Modda miqdori'), 'number' => __('Zarrachalar soni')],
            'labels' => ['note' => __('1 molda 6,02 · 10²³ zarracha bor.')],
            'theory' => __("Molyar massa — 1 mol moddaning massasi, son jihatdan nisbiy molekulyar massaga teng, birligi g/mol. Massani molyar massaga bo'lsak mollar soni, uni Avogadro soniga ko'paytirsak zarrachalar soni chiqadi."),
            'formula' => 'n = m / M',
            'tasks' => [__('36 g suv necha mol?'), __('1 mol temir va 1 mol shakarda zarrachalar soni bir xilmi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function avogadroLaw(): array
    {
        return [
            'controls' => [
                self::range('moles', __('Modda miqdori'), 0.5, 3, 0.1, 1, __('mol')),
                self::range('temperature', __('Harorat'), 0, 200, 1, 0, '°C'),
                self::range('pressure', __('Bosim'), 0.5, 3, 0.1, 1, __('atm')),
            ],
            'readouts' => ['volume' => __('Hajmi'), 'number' => __('Molekulalar soni')],
            'labels' => [
                'title' => __('Hajm teng — molekulalar soni teng'),
                'normal' => __('Normal sharoit: 1 mol gaz 22,4 L.'),
                'note' => __("Sharoit o'zgardi: hajm uchala gazda bir xil o'zgaradi."),
            ],
            'theory' => __("Bir xil harorat va bosimda gazlarning teng hajmida molekulalar soni teng bo'ladi. Normal sharoitda (0 °C, 1 atm) har qanday gazning 1 moli 22,4 L hajm egallaydi."),
            'formula' => 'V = n · Vm',
            'tasks' => [__('1 mol gazni 0 °C va 1 atm ga keltiring: hajmi qancha?'), __("Qizdirsak molyar hajm o'zgaradimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasDensity(): array
    {
        return [
            'controls' => [
                self::choice('gas', __('Shar ichidagi gaz'), ['H2' => 'H₂', 'He' => 'He', 'CH4' => 'CH₄', 'NH3' => 'NH₃', 'N2' => 'N₂', 'O2' => 'O₂', 'CO2' => 'CO₂', 'Cl2' => 'Cl₂'], 'He'),
            ],
            'readouts' => ['molar' => __('Molyar massa'), 'density' => __('Zichligi (n. sh.)'), 'hydrogen' => __('Vodorodga nisbatan'), 'air' => __('Havoga nisbatan')],
            'labels' => [
                'up' => __("Havodan yengil: shar ko'tariladi."),
                'down' => __("Havodan og'ir: shar pastga tushadi."),
                'same' => __('Havo bilan deyarli teng: shar muallaq turadi.'),
                'push' => __("havo ko'taradi"),
                'weight' => __("og'irlik"),
            ],
            'theory' => __("Nisbiy zichlik bir gaz ikkinchisidan necha marta og'irligini ko'rsatadi: molyar massalar nisbati. Havoning o'rtacha molyar massasi 29 g/mol. D birdan kichik bo'lsa gaz havodan yengil va shar uchadi."),
            'formula' => 'D = M₁ / M₂',
            'tasks' => [__("Qaysi gazlarni idishning og'zini pastga qilib yig'amiz?"), __("Karbonat angidrid nega yerto'lada to'planadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function gasVolumes(): array
    {
        return [
            'controls' => [
                self::choice('reaction', __('Reaksiya'), ['water' => '2H₂ + O₂', 'hcl' => 'H₂ + Cl₂', 'co' => '2CO + O₂', 'ammonia' => '3H₂ + N₂'], 'water'),
                self::range('first', __('Birinchi gaz hajmi'), 1, 9, 0.5, 4, __('L')),
                self::range('second', __('Ikkinchi gaz hajmi'), 1, 9, 0.5, 3, __('L')),
            ],
            'readouts' => ['product' => __('Mahsulot'), 'rest' => __('Ortib qolgani')],
            'labels' => ['none' => __('qoldiqsiz'), 'ratio' => __('Hajmlar nisbati'), 'note' => __('Kam yetgan gaz mahsulot miqdorini belgilaydi.')],
            'theory' => __("Gey-Lyussak qonuni: reaksiyaga kirishayotgan gazlar hajmlari kichik butun sonlar kabi nisbatda bo'ladi. Bu nisbat tenglamadagi koeffitsientlarga teng, chunki teng hajmda molekulalar soni teng."),
            'formula' => 'V₁ : V₂ = n₁ : n₂',
            'tasks' => [__('4 L vodorodga qancha kislorod kerak?'), __('Gazlar qoldiqsiz reaksiyaga kirishadigan hajmlarni tanlang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function isotopes(): array
    {
        return [
            'controls' => [
                self::choice('set', __("To'plam"), ['h' => __('Vodorod izotoplari'), 'c' => __('Uglerod izotoplari'), 'cl' => __('Xlor izotoplari'), 'iso' => __('Izobarlar (A = 40)')], 'h'),
            ],
            'readouts' => ['protons' => __('Protonlar'), 'neutrons' => __('Neytronlar'), 'mass' => __('Massa soni')],
            'labels' => [
                'notes' => [
                    'h' => __("Protiy, deyteriy va tritiy: hammasida bitta proton. Og'ir suv deyteriydan."),
                    'c' => __('Uglerod-14 radioaktiv, u bilan qadimiy topilmalar yoshi aniqlanadi.'),
                    'cl' => '35 · 0,758 + 37 · 0,242 = 35,5.',
                    'iso' => __('Massa soni 40, lekin protonlari 18, 19 va 20: uch xil element.'),
                ],
            ],
            'theory' => __('Izotoplar — protonlari soni teng, neytronlari soni har xil atomlar: bitta elementning turlari. Izobarlar — massa soni teng, lekin protonlari har xil atomlar: turli elementlar. Nisbiy atom massa izotoplar ulushidan chiqadi, shuning uchun xlorda 35,5.'),
            'formula' => 'A = Z + N',
            'tasks' => [__('Uglerod-14 dan arxeologlar qanday foydalanadi?'), __('Argon-40 va kaliy-40 nega bitta element emas?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electronegativityPull(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi atom'), ['H' => 'H', 'Na' => 'Na', 'K' => 'K', 'C' => 'C', 'N' => 'N', 'O' => 'O'], 'H'),
                self::choice('second', __('Ikkinchi atom'), ['H' => 'H', 'Br' => 'Br', 'N' => 'N', 'Cl' => 'Cl', 'O' => 'O', 'F' => 'F'], 'Cl'),
            ],
            'readouts' => ['values' => __('Elektrmanfiyliklar'), 'gap' => __('Ayirmasi'), 'kind' => __("Bog' turi")],
            'labels' => [
                'kinds' => [__('Qutbsiz kovalent'), __('Qutbli kovalent'), __('Ionli')],
                'short' => [__('qutbsiz'), __('qutbli'), __('ionli')],
                'notes' => [
                    __("Elektron juft o'rtada: kuchlar teng."),
                    __('Juft elektrmanfiyroq atomga siljiydi, u qisman manfiy zaryad oladi.'),
                    __("Elektron deyarli to'liq o'tib ketadi: ionlar hosil bo'ladi."),
                ],
            ],
            'theory' => __("Elektrmanfiylik — atomning umumiy elektron juftni o'ziga tortish qobiliyati. Eng katta qiymat ftorda (4,0). Farq 0,4 dan kichik bo'lsa bog' qutbsiz, 1,7 gacha qutbli kovalent, undan katta bo'lsa ionli."),
            'formula' => null,
            'tasks' => [__('Eng qutbli juftlikni toping.'), __('Bir xil atomlarda juft qayerda turadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function ionicBond(): array
    {
        return [
            'controls' => [
                self::choice('pair', __('Kimyoviy birikma'), ['nacl' => 'NaCl', 'mgo' => 'MgO', 'caf2' => 'CaF₂', 'na2o' => 'Na₂O'], 'nacl'),
                self::button('again', __("Qaytadan ko'rish")),
            ],
            'readouts' => ['moved' => __("O'tgan elektronlar"), 'ions' => __("Hosil bo'lgan ionlar")],
            'labels' => [
                'stages' => [
                    [__('Atomlar'), __("Metallda tashqi elektron kam, nometallda qobiq deyarli to'la.")],
                    [__("Elektron o'tishi"), __('Metall elektronini nometallga beradi.')],
                    [__('Ionlar tortishadi'), __('Qarama-qarshi zaryadlar bir-biriga tortiladi.')],
                    [__('Kristall panjara'), __("Har bir ion qarama-qarshi ishorali ionlar bilan o'ralgan.")],
                ],
            ],
            'theory' => __("Metall atomi tashqi elektronlarini nometallga beradi. Ikkalasida ham barqaror sakkiz elektronli qobiq hosil bo'ladi. Musbat va manfiy ionlar elektr kuchi bilan tortishib, kristall panjara quradi."),
            'formula' => null,
            'tasks' => [__('CaF₂ da nega ikkita ftor kerak?'), __("Osh tuzi qattiq holda tok o'tkazmaydi. Nega?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function metallicHydrogenBond(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("Bog'"), ['metal' => __("Metall bog'"), 'water' => __("Vodorod bog'i")], 'metal'),
                self::toggle('current', __('Tokni ulash'), false) + ['showIf' => ['kind' => ['metal']]],
                self::range('temperature', __('Harorat'), -20, 110, 1, 20, '°C', ['kind' => ['water']]),
            ],
            'readouts' => ['between' => __('Nimalar orasida'), 'strength' => __('Mustahkamligi'), 'state' => __('Hozirgi holati')],
            'labels' => [
                'metalParts' => __('metall ionlari va elektronlar'),
                'waterParts' => __("H va qo'shni O"),
                'flow' => __('elektronlar oqyapti'),
                'free' => __('elektronlar tartibsiz'),
                'notes' => [
                    'metal' => __('Elektronlar hech bir atomga tegishli emas: tok ulansa bir tomonga oqadi.'),
                    'water' => __("Harorat oshgan sari bog'lar uziladi, qaynaganda deyarli qolmaydi."),
                ],
            ],
            'theory' => __("Metallda musbat ionlar umumiy “elektron gaz” bilan ushlab turiladi, shuning uchun metall tok o'tkazadi va bolg'alanadi. Vodorod bog' — bir molekuladagi vodorod bilan boshqa molekuladagi F, O yoki N orasidagi kuchsiz tortishuv: suv shuning uchun 100 °C da qaynaydi."),
            'formula' => null,
            'tasks' => [__("Haroratni oshirsangiz vodorod bog'lar soni qanday o'zgaradi?"), __("H₂S molekulasi suvdan og'ir. U nega gaz?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function oxidationState(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['h2o' => 'H₂O', 'h2so4' => 'H₂SO₄', 'kmno4' => 'KMnO₄', 'nh3' => 'NH₃', 'hno3' => 'HNO₃', 'fe2o3' => 'Fe₂O₃', 'o2' => 'O₂', 'h2o2' => 'H₂O₂'], 'h2so4'),
            ],
            'readouts' => ['states' => __('Darajalar'), 'sum' => __("Yig'indi")],
            'labels' => [
                'zero' => __("Musbat va manfiylar teng: yig'indi 0"),
                'notes' => [
                    'h2o' => __('Ikki vodorod +1 dan, kislorod −2.'),
                    'h2so4' => __('2·(+1) + x + 4·(−2) = 0, demak oltingugurt +6.'),
                    'kmno4' => __('+1 + x + 4·(−2) = 0, marganets +7: kuchli oksidlovchi.'),
                    'nh3' => __('Azotning eng past darajasi: −3.'),
                    'hno3' => __('Azotning eng yuqori darajasi: +5.'),
                    'fe2o3' => __('2x + 3·(−2) = 0, temir +3.'),
                    'o2' => __('Oddiy modda: daraja nol.'),
                    'h2o2' => __('Peroksid: kislorod −1, bu istisno.'),
                ],
            ],
            'theory' => __("Oksidlanish darajasi — barcha bog'lar ionli deb faraz qilingandagi shartli zaryad. Qoidalar: oddiy moddada 0, kislorod odatda −2, vodorod +1, ishqoriy metallar +1. Molekulada yig'indi nolga teng, shundan noma'lum daraja topiladi."),
            'formula' => null,
            'tasks' => [__("KMnO₄ da marganetsning darajasini o'zingiz hisoblang."), __('Kislorod qaysi birikmada −1 ga teng?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function molarConcentration(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['nacl' => 'NaCl', 'cuso4' => 'CuSO₄', 'kmno4' => 'KMnO₄', 'naoh' => 'NaOH'], 'cuso4'),
                self::range('moles', __('Modda miqdori'), 0.05, 2, 0.05, 0.5, __('mol')),
                self::range('volume', __('Eritma hajmi'), 0.25, 2, 0.05, 1, __('L')),
            ],
            'readouts' => ['molarity' => __('Konsentratsiya'), 'mass' => __('Tortiladigan massa')],
            'labels' => ['note' => __('Hajm eritma hajmi, suvniki emas.'), 'portion' => __("kichik bo'lakdagi zarrachalar")],
            'theory' => __("Molyar konsentratsiya 1 litr eritmada necha mol erigan modda borligini bildiradi. Eritma o'lchov kolbasida tayyorlanadi: modda solinadi, avval oz suvda eritiladi, keyin belgigacha suv quyiladi."),
            'formula' => 'C = n / V',
            'tasks' => [__('0,5 mol/L eritmani ikki xil usulda hosil qiling.'), __("Suv qo'shib hajmni ikki marta oshirsak konsentratsiya qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function dissociationTheory(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Modda'), ['nacl' => __('Osh tuzi (ionli)'), 'hcl' => __('Vodorod xlorid (qutbli)')], 'nacl'),
                self::range('progress', __('Erish jarayoni'), 0, 100, 1, 0, '%'),
                self::toggle('auto', __("O'zi yursin"), true),
            ],
            'readouts' => ['ions' => __('Ionlarga ajraldi'), 'particles' => __('Eritmadagi ionlar')],
            'labels' => [
                'stages' => [__('Suv yaqinlashadi'), __('Ionlar uziladi'), __('Ionlar erkin')],
                'notes' => [
                    'nacl' => [
                        __('Suv molekulalari kristall sirtiga burilib tortiladi.'),
                        __("Suv qobig'i har bir ionni panjaradan tortib chiqaradi."),
                        __('Gidratlangan Na⁺ va Cl⁻ eritmada erkin yuradi.'),
                    ],
                    'hcl' => [__("Suv qutbli HCl molekulasini o'rab oladi."), __("Bog' avval ionli bo'ladi, keyin uziladi."), __('H⁺ suvga birikib H₃O⁺ hosil qiladi.')],
                ],
            ],
            'theory' => __("S. Arrenius nazariyasi (1887): elektrolitlar suvda eriganda ionlarga ajraladi. Suv molekulasi qutbli: kislorod tomoni musbat ionni, vodorod tomoni manfiy ionni o'rab oladi (gidratlanish). Erkin ionlar tok o'tkazadi."),
            'formula' => null,
            'tasks' => [__('Suvning qaysi tomoni Cl⁻ ga qaragan?'), __('NaCl va HCl dissotsilanishi nimasi bilan farq qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function dissociationDegree(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Elektrolit'), ['hcl' => 'HCl', 'hf' => 'HF', 'acetic' => 'CH₃COOH', 'ammonia' => 'NH₄OH', 'hcn' => 'HCN'], 'acetic'),
                self::range('concentration', __('Konsentratsiya darajasi, lg C'), -5, 0, 0.1, -1, ''),
            ],
            'readouts' => ['concentration' => __('Konsentratsiya'), 'degree' => __('Darajasi (α)'), 'constant' => __('Konstanta (Kd)')],
            'labels' => [
                'strong' => __("Ko'p qismi ionlarga ajralgan."),
                'middle' => __("O'rtacha: ionlar ham, molekulalar ham bor."),
                'weak' => __('Deyarli hammasi molekula holida: kuchsiz elektrolit.'),
            ],
            'theory' => __("Dissotsilanish darajasi (α) — ionlarga ajralgan molekulalar ulushi. Kuchli elektrolitlarda u 30% dan katta, kuchsizlarida 3% dan kichik. Konstanta Kd konsentratsiyaga bog'liq emas. Ostvald qonuni: eritma suyultirilganda α ortadi."),
            'formula' => 'K = α² · C / (1 − α)',
            'tasks' => [__('Sirka kislotani 100 marta suyultiring: α necha marta ortdi?'), __("HCl da α nega o'zgarmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function saltHydrolysis(): array
    {
        return [
            'controls' => [
                self::choice('salt', __('Tuz'), ['nacl' => 'NaCl', 'ch3coona' => 'CH₃COONa', 'na2co3' => 'Na₂CO₃', 'nh4cl' => 'NH₄Cl', 'alcl3' => 'AlCl₃'], 'na2co3'),
                self::range('concentration', __('Konsentratsiya, lg C'), -3, 0, 0.1, -1, ''),
                self::range('temperature', __('Harorat'), 10, 95, 1, 25, '°C'),
            ],
            'readouts' => ['ph' => 'pH', 'medium' => __('Muhit'), 'degree' => __('Gidroliz darajasi')],
            'labels' => [
                'mediums' => [__('ishqoriy muhit'), __('neytral muhit'), __('kislotali muhit')],
                'none' => __('gidroliz bormaydi'),
                'notes' => [
                    'nacl' => __('Kuchli kislota va kuchli asos tuzi: ionlar suv bilan birikmaydi.'),
                    'ch3coona' => __("Kuchsiz sirka kislota qoldig'i H⁺ ni bog'laydi, OH⁻ ortib qoladi."),
                    'na2co3' => __('Karbonat ioni kuchliroq gidrolizlanadi: eritma ancha ishqoriy.'),
                    'nh4cl' => __("Kuchsiz asos ioni NH₄⁺ OH⁻ ni bog'laydi, H⁺ ortadi."),
                    'alcl3' => __('Al³⁺ suvdan OH⁻ ni tortib oladi: eritma kislotali.'),
                ],
            ],
            'theory' => __("Gidroliz — tuz ionlarining suv bilan reaksiyasi. Kuchsiz kislota qoldig'i H⁺ ni bog'laydi va muhit ishqoriy, kuchsiz asos ioni OH⁻ ni bog'laydi va muhit kislotali bo'ladi. Kuchli kislota va kuchli asosdan hosil bo'lgan tuz gidrolizlanmaydi. Harorat va suyultirish gidrolizni kuchaytiradi."),
            'formula' => null,
            'tasks' => [__('Soda eritmasida kir nega yaxshi yuviladi?'), __('Haroratni oshirib gidroliz darajasini kuzating.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sulfurAllotropy(): array
    {
        return [
            'controls' => [
                self::range('temperature', __('Harorat'), 20, 480, 1, 20, '°C'),
                self::button('pour', __('Sovuq suvga quyish')),
            ],
            'readouts' => ['form' => __('Shakli'), 'color' => __('Rangi'), 'particles' => __('Zarrachalari')],
            'labels' => [
                'water' => __('sovuq suv'),
                'hotter' => __("Avval 160 °C dan yuqori qizdiring: zanjirlar hosil bo'lishi kerak."),
                'forms' => [
                    [__('Rombik'), __('limondek sariq'), __('S₈ halqalari'), __('Xona haroratida eng barqaror shakl.')],
                    [__('Monoklinik'), __("to'q sariq"), __('S₈ halqalari'), __("95 °C dan yuqorida ignasimon kristallar hosil bo'ladi.")],
                    [__('Suyuqlik'), __("sarg'ish"), __('erkin S₈ halqalari'), __('119 °C da suyuqlanadi, oson oqadi.')],
                    [__('Quyuq suyuqlik'), __("qo'ng'ir"), __('uzun zanjirlar'), __('Halqalar uzilib, zanjirlar bir-biriga chalkashadi.')],
                    [__("Bug'"), __("to'q sariq bug'"), __('S₈, S₆, S₂ molekulalari'), __("445 °C da qaynaydi, sovuq devorda oltingugurt guli bo'lib o'tiradi.")],
                    [__('Plastik'), __('jigarrang'), __('tartibsiz zanjirlar'), __("Rezinadek cho'ziladi, bir necha kunda yana rombikka aylanadi.")],
                ],
            ],
            'theory' => __("Rombik va monoklinik oltingugurt S₈ halqalaridan, plastik oltingugurt uzun zanjirlardan tuzilgan. 160 °C dan yuqorida halqalar uzilib zanjirga ulanadi, suyuqlik qorayib quyuqlashadi. Uni sovuq suvga quysak, cho'ziladigan plastik oltingugurt hosil bo'ladi."),
            'formula' => null,
            'tasks' => [__('Plastik oltingugurt oling.'), __('Suyuq oltingugurt qizdirilganda nega quyuqlashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function phosphorusAllotropy(): array
    {
        return [
            'controls' => [
                self::choice('form', __('Shakli'), ['white' => __('Oq'), 'red' => __('Qizil'), 'black' => __('Qora')], 'white'),
                self::range('temperature', __('Harorat'), 20, 520, 5, 20, '°C'),
                self::toggle('dark', __("Chiroqni o'chirish"), false),
            ],
            'readouts' => ['ignite' => __('Alangalanish harorati'), 'poison' => __('Zaharliligi'), 'glow' => __("Qorong'ida")],
            'labels' => [
                'burns' => __('Yonmoqda: oq tutun — P₂O₅.'),
                'facts' => [
                    'white' => [__('juda zaharli'), __("shu'la sochadi")],
                    'red' => [__('zaharsiz'), __("shu'la sochmaydi")],
                    'black' => [__('zaharsiz'), __("shu'la sochmaydi")],
                ],
                'notes' => [
                    'white' => __("P₄ tetraedrida burchak 60°: bog'lar taranglashgan, oson uziladi."),
                    'red' => __('Tetraedrlar ochilib zanjirga ulangan, shuning uchun barqarorroq.'),
                    'black' => __("To'lqinsimon qatlamlar: eng barqaror shakl."),
                ],
            ],
            'theory' => __("Oq fosfor P₄ tetraedrlaridan iborat: juda faol va zaharli, suv ostida saqlanadi. Qizil fosfor zanjirlardan tuzilgan, zaharsiz, gugurt qutisida ishlatiladi. Qora fosfor qatlamli, grafitga o'xshaydi va yarimo'tkazgich."),
            'formula' => null,
            'tasks' => [__("Chirog'ni o'chirib, qaysi shakl shu'la sochishini ko'ring."), __("Tuzilishi faollikka qanday ta'sir qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function mineralFertilizers(): array
    {
        return [
            'controls' => [
                self::range('nitrogen', __('Azot (N)'), 0, 100, 1, 20, '%'),
                self::range('phosphorus', __('Fosfor (P)'), 0, 100, 1, 50, '%'),
                self::range('potassium', __('Kaliy (K)'), 0, 100, 1, 50, '%'),
            ],
            'readouts' => ['yield' => __('Hosil'), 'state' => __("O'simlikning holati")],
            'labels' => [
                'states' => [
                    'good' => __("O'simlik sog'lom"),
                    'much' => __("O'g'it ortiqcha"),
                    'nitrogen' => __('Azot yetishmaydi'),
                    'phosphorus' => __('Fosfor yetishmaydi'),
                    'potassium' => __('Kaliy yetishmaydi'),
                ],
                'notes' => [
                    'good' => __('Uchala element yetarli: barglar yashil, meva yirik.'),
                    'much' => __('Ildiz kuyadi, ortiqcha tuzlar yer osti suviga tushadi.'),
                    'nitrogen' => __("Barglar sarg'ayadi. Ammiakli selitra yoki karbamid soling."),
                    'phosphorus' => __('Ildiz zaif, meva kam. Superfosfat soling.'),
                    'potassium' => __('Barg cheti quriydi, poya egiladi. Kaliy xlorid soling.'),
                ],
            ],
            'theory' => __("O'simlikka uch asosiy element kerak: azot barg va bo'y uchun, fosfor ildiz va meva uchun, kaliy poya va sovuqqa chidam uchun. Hosil eng kam yetishayotgan element bilan belgilanadi (Libix qonuni). Ortiqcha o'g'it tuproq va suvni zaharlaydi."),
            'formula' => null,
            'tasks' => [__('Hosilni 95% dan oshiring.'), __("Barglar sarg'aysa qaysi element yetishmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbonAdsorption(): array
    {
        return [
            'controls' => [
                self::range('carbon', __("Ko'mir miqdori"), 2, 24, 1, 10, __('g')),
                self::range('flow', __('Suv oqimi'), 0.3, 2, 0.1, 1, '×'),
            ],
            'readouts' => ['held' => __('Ushlab qolindi'), 'free' => __("Bo'sh sirt"), 'clean' => __('Tozalash darajasi')],
            'labels' => [
                'dirty' => __("bo'yalgan suv"),
                'carbon' => __("faollangan ko'mir"),
                'water' => __('toza suv'),
                'states' => [
                    [__("Ko'mir ishlayapti"), __("Bo'yoq molekulalari g'ovaklar sirtiga yopishmoqda.")],
                    [__("Sirt to'ldi"), __("Bo'sh joy qolmadi, bo'yoq o'tib ketyapti: filtrni almashtiring.")],
                ],
            ],
            'theory' => __("Adsorbsiya — moddaning qattiq jism sirtiga yutilishi. Faollangan ko'mir juda g'ovak: 1 gramining sirti 1000 m² dan oshadi. Gazniqob, suv filtri va zaharlanishda beriladigan dori shu asosda ishlaydi. Kimyoviy jihatdan uglerod qizdirilganda kislorodda yonadi va oksidlardan metallni qaytaradi."),
            'formula' => null,
            'tasks' => [__("Ko'mir sirti to'lganda nima bo'ladi?"), __('Gazniqob filtri nega almashtiriladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function alloys(): array
    {
        return [
            'controls' => [
                self::choice('alloy', __('Qotishma'), ['bronze' => __('Bronza'), 'brass' => __('Jez'), 'steel' => __("Po'lat"), 'dural' => __('Dural')], 'bronze'),
                self::range('percent', __("Qo'shimcha ulushi"), 0, 40, 0.1, 0, '%'),
                self::range('force', __('Bosim kuchi'), 0, 100, 1, 40, ''),
            ],
            'readouts' => ['hardness' => __('Qattiqligi'), 'slip' => __('Qatlamlar')],
            'labels' => [
                'hard' => __('Qattiqlik'),
                'moves' => __('siljiydi'),
                'holds' => __('siljimaydi'),
                'pure' => __('Sof metall: qatlamlar oson sirpanadi.'),
                'notes' => [
                    'bronze' => __("Qalay atomlari yirikroq: panjarani qiyshaytiradi. Haykal va qo'ng'iroqlar uchun."),
                    'brass' => __("Rux atomlari mis o'rnida turadi. Jo'mrak va musiqa asboblari uchun."),
                    'steel' => __('Mayda uglerod atomlari temir atomlari orasiga kiradi: 1% ham yetarli.'),
                    'dural' => __('Yengil va mustahkam: samolyotlar uchun.'),
                ],
            ],
            'theory' => __("Sof metallda atom qatlamlari oson sirpanadi, shuning uchun u yumshoq. Boshqa o'lchamdagi atomlar qo'shilsa, panjara qiyshayadi va sirpanish qiyinlashadi. Bronza (mis + qalay), jez (mis + rux), po'lat (temir + uglerod) va dural (alyuminiy + mis) shunday mustahkamlangan."),
            'formula' => null,
            'tasks' => [__("Sof mis va bronzani bir xil kuch bilan bosib ko'ring."), __("Qaysi qo'shimcha eng oz miqdorda kuchli ta'sir qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function waterHardness(): array
    {
        return [
            'controls' => [
                self::range('hardness', __("Boshlang'ich qattiqlik"), 1, 15, 0.5, 9, __('mmol/L')),
                self::choice('method', __('Usul'), ['none' => __('Hech narsa'), 'boil' => __('Qaynatish'), 'soda' => __("Soda qo'shish"), 'ionite' => __('Ionit filtri')], 'none'),
            ],
            'readouts' => ['now' => __('Qolgan qattiqlik'), 'level' => __('Suv'), 'foam' => __("Sovun ko'pigi")],
            'labels' => [
                'levels' => [__('yumshoq suv'), __("o'rtacha qattiq"), __('qattiq suv')],
                'foam' => [__("mo'l ko'pik"), __("oz ko'pik"), __("yo'q")],
                'soap' => __('sovun sinovi'),
                'notes' => [
                    'none' => __('Kalsiy va magniy ionlari suvda erkin yuribdi.'),
                    'boil' => __("Ca(HCO₃)₂ parchalanib, CaCO₃ quyqa bo'lib cho'kadi. Sulfatlar qoladi."),
                    'soda' => __("Karbonat ionlari kalsiy va magniyni cho'kmaga tushiradi."),
                    'ionite' => __("Filtr Ca²⁺ va Mg²⁺ ni ushlab, o'rniga Na⁺ beradi."),
                ],
            ],
            'theory' => __("Suvning qattiqligi undagi Ca²⁺ va Mg²⁺ ionlariga bog'liq. Vaqtinchalik (gidrokarbonatli) qattiqlik qaynatilganda yo'qoladi, doimiysi soda yoki ionit bilan yo'qotiladi. Qattiq suvda sovun ko'pirmaydi, choynakda quyqa hosil bo'ladi."),
            'formula' => null,
            'tasks' => [__("Qaynatish nega qattiqlikni to'liq yo'qotmaydi?"), __('Shahringiz suvi qattiqmi? Qanday bilasiz?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function organicSubject(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['sugar' => __('Shakar'), 'paraffin' => __('Parafin'), 'citric' => __('Limon kislotasi'), 'salt' => __('Osh tuzi'), 'sand' => __('Qum')], 'sugar'),
                self::range('temperature', __('Harorat'), 20, 900, 5, 20, '°C'),
            ],
            'readouts' => ['kind' => __('Turi'), 'melting' => __('Suyuqlanish harorati'), 'state' => __('Hozirgi holati')],
            'labels' => [
                'organic' => __('Organik'),
                'inorganic' => __('Anorganik'),
                'states' => [__('qattiq holatda'), __('suyuqlandi'), __("ko'mirlandi yoki yondi")],
                'notes' => [
                    'sugar' => __("Qorayib ko'mirga aylanadi: tarkibida uglerod bor."),
                    'paraffin' => __("55 °C da eriydi, so'ng yonadi: uglevodorodlar aralashmasi."),
                    'citric' => __('153 °C da suyuqlanib, tez parchalanadi.'),
                    'salt' => __("801 °C gacha o'zgarmaydi va yonmaydi: ionli kristall."),
                    'sand' => __('1710 °C da suyuqlanadi: atom panjara.'),
                ],
            ],
            'theory' => __("Organik kimyo uglerod birikmalarini o'rganadi (CO, CO₂, karbonatlar bundan mustasno). Ularda uglerod atomlari zanjir va halqa hosil qiladi, shuning uchun 100 milliondan ortiq organik modda ma'lum. Organik moddalar odatda past haroratda suyuqlanadi va yonadi."),
            'formula' => null,
            'tasks' => [__('Shakar va tuzni 250 °C da solishtiring.'), __('Qoraygan qoldiq nimani bildiradi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function iupacNaming(): array
    {
        return [
            'controls' => [
                self::choice('molecule', __('Molekula'), ['a' => __('1-misol'), 'b' => __('2-misol'), 'c' => __('3-misol'), 'd' => __('4-misol'), 'e' => __('5-misol'), 'f' => __('6-misol')], 'a'),
                self::range('step', __('Qadam'), 1, 4, 1, 1, ''),
                self::toggle('auto', __("O'zi yursin"), true),
            ],
            'readouts' => ['chain' => __('Asosiy zanjir'), 'groups' => __("O'rinbosarlar"), 'name' => __('Nomi')],
            'labels' => [
                'roots' => [4 => __('but-'), 5 => __('pent-'), 6 => __('geks-')],
                'names' => [
                    'a' => __('2-metilpentan'),
                    'b' => __('2,4-dimetilgeksan'),
                    'c' => __('3-etil-2-metilpentan'),
                    'd' => __('3-metilbuten-1'),
                    'e' => __('4-metilpentanol-2'),
                    'f' => __('2-xlor-3-metilbutan'),
                ],
                'steps' => [
                    [__('Eng uzun zanjir'), __('Uglerodlar zanjirining eng uzunini belgilaymiz: ildiz shundan.')],
                    [__('Raqamlash'), __("Guruh yoki qo'shbog' yaqin turgan uchdan boshlaymiz.")],
                    [__("O'rinbosarlar"), __("Har bir shoxning o'rni va nomini yozamiz.")],
                    [__('Nom tayyor'), __("To'liq nomi:")],
                ],
            ],
            'theory' => __("IUPAC qoidasi: 1) eng uzun zanjir tanlanadi; 2) zanjir funksional guruh, qo'shbog' yoki o'rinbosar yaqin uchidan raqamlanadi; 3) o'rinbosarlar joyi va soni ko'rsatiladi; 4) nom alifbo tartibida yig'iladi."),
            'formula' => null,
            'tasks' => [__("4-qadamgacha nomni o'zingiz toping."), __("Raqamlash teskari tomondan boshlansa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function atomModelsHistory(): array
    {
        return [
            'controls' => [
                self::choice('model', __('Model'), ['dalton' => __('Dalton'), 'thomson' => __('Tomson'), 'rutherford' => __('Rezerford'), 'bohr' => __('Bor'), 'quantum' => __('Kvant-mexanik')], 'quantum'),
                self::toggle('alpha', __('Alfa zarrachalar'), true),
            ],
            'readouts' => ['year' => __('Yili'), 'author' => __('Muallif')],
            'labels' => [
                'facts' => [
                    'dalton' => ['1803', __('J. Dalton')],
                    'thomson' => ['1904', __('J. J. Tomson')],
                    'rutherford' => ['1911', __('E. Rezerford')],
                    'bohr' => ['1913', __('N. Bor')],
                    'quantum' => ['1926', __('E. Shryodinger, V. Geyzenberg')],
                ],
                'notes' => [
                    'dalton' => __("Bo'linmas shar: zarrachalar undan qaytishi kerak edi."),
                    'thomson' => __("Zaryad yoyilgan: zarrachalar deyarli og'masdan o'tadi."),
                    'rutherford' => __("Ba'zi zarrachalar keskin qaytadi: markazda kichik og'ir yadro bor."),
                    'bohr' => __("Elektron faqat ruxsat etilgan pog'onalarda aylanadi."),
                    'quantum' => __('Nuqtalar zich joyda elektronni uchratish ehtimoli katta.'),
                ],
            ],
            'theory' => __("Atom haqidagi tasavvur o'zgarib kelgan: yaxlit shar (Dalton), musbat “kulcha” ichidagi elektronlar (Tomson), yadro va orbitalar (Rezerford), aniq energiyali pog'onalar (Bor). Kvant mexanikasida elektron to'lqin xossasiga ega: uning aniq yo'li yo'q, faqat bo'lish ehtimoli bor — bu orbital."),
            'formula' => null,
            'tasks' => [__("Tomson va Rezerford modellarida zarrachalar qanday og'adi?"), __('Elektron bulut qayerda quyuqroq?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function quantumNumbers(): array
    {
        return [
            'controls' => [
                self::range('n', __('Bosh kvant son n'), 1, 4, 1, 2, ''),
                self::range('l', __('Orbital kvant son l'), 0, 3, 1, 1, ''),
                self::range('m', __('Magnit kvant son m'), -3, 3, 1, 0, ''),
                self::choice('spin', __('Spin'), ['up' => '+½', 'down' => '−½'], 'up'),
            ],
            'readouts' => ['orbital' => __('Orbital'), 'count' => __('Shunday orbitallar'), 'room' => __("Pog'ona sig'imi")],
            'labels' => [
                'shapes' => [
                    __("s — shar shakli, yo'nalishi yo'q."),
                    __("p — gantel, uch yo'nalish."),
                    __("d — to'rt barg, besh yo'nalish."),
                    __("f — murakkab shakl, yetti yo'nalish."),
                ],
                'rule' => __('l doim n dan kichik, m esa l dan oshmaydi.'),
            ],
            'theory' => __("Bosh kvant son n — pog'ona raqami va o'lchami. Orbital l (0 dan n−1 gacha) — shakli: s shar, p gantel, d to'rt bargli. Magnit m (−l dan +l gacha) — fazodagi yo'nalishi. Spin s — +½ yoki −½. Bir atomda to'rtala soni bir xil ikki elektron bo'lmaydi."),
            'formula' => 'N = 2n²',
            'tasks' => [__('n = 3 da nechta orbital bor?'), __("2d orbital nega bo'lmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function bondEnergy(): array
    {
        return [
            'controls' => [
                self::choice('bond', __("Bog'"), ['h2' => 'H–H', 'cl2' => 'Cl–Cl', 'hcl' => 'H–Cl', 'o2' => 'O=O', 'n2' => 'N≡N'], 'h2'),
                self::range('distance', __('Atomlar orasi'), 50, 620, 1, 200, __('pm')),
                self::toggle('auto', __("O'zi yursin"), true),
            ],
            'readouts' => ['length' => __("Bog' uzunligi"), 'energy' => __("Bog' energiyasi"), 'order' => __('Karrasi'), 'now' => __('Hozirgi energiya')],
            'labels' => [
                'distance' => __('masofa'),
                'near' => __('Juda yaqin: yadrolar itarishadi.'),
                'apart' => __('Uzoqda: atomlar bir-birini sezmaydi.'),
                'pull' => __('Atomlar tortishmoqda.'),
                'best' => __("Muvozanat: energiya eng past, bog' hosil bo'ldi."),
            ],
            'theory' => __("Atomlar yaqinlashganda tortishuv energiyani kamaytiradi, juda yaqinda esa itarishish oshiradi. Eng past nuqta — bog' uzunligi, uning chuqurligi — bog' energiyasi. Bog' karrasi oshsa, u qisqaradi va mustahkamlanadi: N≡N eng kuchlilardan."),
            'formula' => null,
            'tasks' => [__("H₂ va N₂ bog'larini solishtiring."), __("Bog'ni uzish uchun energiya sarflanadimi yoki chiqadimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function donorAcceptor(): array
    {
        return [
            'controls' => [
                self::choice('example', __('Misol'), ['h2' => 'H₂', 'hcl' => 'HCl', 'nh4' => 'NH₄⁺', 'h3o' => 'H₃O⁺', 'bf4' => 'BF₄⁻'], 'nh4'),
            ],
            'readouts' => ['kind' => __('Mexanizm'), 'donor' => __('Donor'), 'acceptor' => __('Akseptor')],
            'labels' => [
                'donor' => __('Donor-akseptor mexanizmi'),
                'exchange' => __('Almashinish mexanizmi'),
                'pair' => __('tayyor juft'),
                'empty' => __("bo'sh orbital"),
                'notes' => [
                    'h2' => __('Har bir vodorod bittadan elektron berdi.'),
                    'hcl' => __('Vodorod va xlor bittadan elektron berdi, juft xlorga siljigan.'),
                    'nh4' => __("Azotning erkin jufti vodorod ionining bo'sh orbitaliga kiradi."),
                    'h3o' => __('Kislorodning erkin jufti vodorod ionini biriktiradi.'),
                    'bf4' => __("Ftorid ioni juftini bordagi bo'sh orbitalga beradi."),
                ],
            ],
            'theory' => __("Almashinish mexanizmida har bir atom bittadan elektron beradi. Donor-akseptorda bir zarracha tayyor elektron juftini, ikkinchisi bo'sh orbitalini beradi. Hosil bo'lgan bog' boshqa kovalent bog'lardan farq qilmaydi: NH₄⁺ da to'rtala bog' teng."),
            'formula' => null,
            'tasks' => [__('Ammiakda donor qaysi atom?'), __("H⁺ nega faqat akseptor bo'la oladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function intermolecularForces(): array
    {
        return [
            'controls' => [
                self::choice('substance', __('Modda'), ['ch4' => 'CH₄', 'cl2' => 'Cl₂', 'hcl' => 'HCl', 'nh3' => 'NH₃', 'hf' => 'HF', 'h2o' => 'H₂O'], 'h2o'),
                self::range('temperature', __('Harorat'), -180, 130, 1, 20, '°C'),
            ],
            'readouts' => ['force' => __('Asosiy kuch'), 'boiling' => __('Qaynash harorati'), 'molar' => __('Molyar massa'), 'state' => __('Hozirgi holati')],
            'labels' => [
                'chart' => __('qaynash haroratlari'),
                'liquid' => __('suyuq holatda'),
                'gas' => __('gaz holatida'),
                'kinds' => [__('Dispersion'), __('Dipol-dipol'), __("Vodorod bog'")],
                'notes' => [
                    __('Qutbsiz molekulalar bir lahzalik dipollar tufayli kuchsiz tortishadi.'),
                    __("Molekulaning musbat uchi qo'shnining manfiy uchiga tortiladi."),
                    __("Vodorod qo'shni molekulaning F, O yoki N atomiga bog'lanadi."),
                ],
            ],
            'theory' => __("Van-der-Vaals kuchlari barcha molekulalar orasida bor: dispersion tortishuv massa bilan ortadi, qutbli molekulalarda dipollar ham tortishadi. Vodorod bog' eng kuchlisi: HF, H₂O va NH₃ shu sabab kutilganidan yuqori haroratda qaynaydi."),
            'formula' => null,
            'tasks' => [__('Suv va metanning massasi yaqin. Qaynash haroratlari nega bunchalik farq qiladi?'), __('20 °C da qaysi moddalar gaz?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function hessLaw(): array
    {
        return [
            'controls' => [
                self::choice('example', __('Misol'), ['carbon' => __('Uglerod yonishi'), 'sulfur' => __('Oltingugurt oksidlanishi'), 'water' => __("Suv hosil bo'lishi")], 'carbon'),
                self::choice('route', __("Yo'l"), ['direct' => __("To'g'ridan to'g'ri"), 'steps' => __('Ikki bosqichda')], 'direct'),
            ],
            'readouts' => ['direct' => __("To'g'ri yo'l"), 'steps' => __('Bosqichlar'), 'sum' => __("Yig'indi")],
            'labels' => [
                'steam' => __("bug'"),
                'liquid' => __('suyuq holda'),
                'direct' => __('Bir sakrashda oxirgi holatga: barcha issiqlik birdan chiqadi.'),
                'steps' => __("Oraliq modda orqali: ikki bosqich issiqligi yig'iladi, natija bir xil."),
            ],
            'theory' => __("Gess qonuni (1840): reaksiyaning issiqlik effekti faqat boshlang'ich va oxirgi holatga bog'liq, yo'lga bog'liq emas. Shuning uchun o'lchab bo'lmaydigan bosqich issiqligi boshqalaridan hisoblab topiladi. Manfiy ΔH issiqlik chiqishini bildiradi."),
            'formula' => 'ΔH = ΔH₁ + ΔH₂',
            'tasks' => [__("Ikkala yo'lning yig'indisini solishtiring."), __("CO hosil bo'lish issiqligini nega to'g'ridan to'g'ri o'lchash qiyin?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function massActionLaw(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Reaksiya'), ['ab' => 'A + B → C', 'a2b' => '2A + B → C', 'a2' => '2A → C'], 'ab'),
                self::range('first', '[A]', 0.5, 4, 0.1, 1, __('mol/L')),
                self::range('second', '[B]', 0.5, 4, 0.1, 1, __('mol/L'), ['kind' => ['ab', 'a2b']]),
            ],
            'readouts' => ['law' => __('Kinetik tenglama'), 'rate' => __('Tezlik'), 'double' => __('[A] ikki karra oshsa')],
            'labels' => [
                'title' => __('Tezlik'),
                'times' => __('marta'),
                'notes' => [
                    'ab' => __("Tezlik A va B ga to'g'ri proporsional."),
                    'a2b' => __("A ning ta'siri kvadratda: u ikki karra oshsa, tezlik to'rt karra oshadi."),
                    'a2' => __("Faqat A molekulalari bir-biri bilan to'qnashadi."),
                ],
            ],
            'theory' => __("Reaksiya tezligi reaksiyaga kirishuvchi moddalar konsentratsiyalari ko'paytmasiga proporsional, koeffitsientlar daraja ko'rsatkichi bo'ladi. k — tezlik konstantasi: konsentratsiyaga emas, haroratga bog'liq. Qattiq moddalar formulaga kirmaydi."),
            'formula' => 'v = k · [A]ᵐ · [B]ⁿ',
            'tasks' => [__('2A + B da A ni ikki marta oshiring: tezlik necha marta ortdi?'), __('Gazlarda bosimni oshirish nega tezlikni oshiradi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function vantHoffRule(): array
    {
        return [
            'controls' => [
                self::range('before', __("Boshlang'ich harorat"), 0, 80, 5, 20, '°C'),
                self::range('after', __('Yangi harorat'), 0, 80, 5, 40, '°C'),
                self::range('gamma', __('Koeffitsient γ'), 2, 4, 0.1, 2, ''),
            ],
            'readouts' => ['factor' => __("Tezlik o'zgarishi"), 'time' => __('Tugash vaqti')],
            'labels' => [
                'times' => __('marta'),
                'minute' => __('min'),
                'faster' => __('Issiq stakanda reaksiya oldinroq tugaydi.'),
                'slower' => __('Sovuqda reaksiya sekinlashadi.'),
            ],
            'theory' => __("Vant-Goff qoidasi: harorat har 10 °C ga oshganda tezlik 2–4 marta ortadi; γ — harorat koeffitsienti. Sabab: to'siqdan osha oladigan energiyali molekulalar ulushi keskin ko'payadi. Muzlatgich ovqatni shu qoidaga ko'ra uzoq saqlaydi."),
            'formula' => 'v₂ / v₁ = γ^((t₂ − t₁) / 10)',
            'tasks' => [__("γ = 3 bo'lsa, 20 °C dan 50 °C gacha tezlik necha marta ortadi?"), __('Sut 4 °C da 5 kun turadi. 24 °C dachi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function reversibleReaction(): array
    {
        return [
            'controls' => [
                self::range('forward', __("To'g'ri reaksiya, k₁"), 1, 10, 1, 6, ''),
                self::range('backward', __('Teskari reaksiya, k₂'), 1, 10, 1, 3, ''),
                self::choice('start', __('Boshida'), ['a' => __('Faqat A'), 'b' => __('Faqat B')], 'a'),
            ],
            'readouts' => ['constant' => __('Doimiy K'), 'speeds' => __('Tezliklar'), 'share' => __('Aralashmada B')],
            'labels' => [
                'time' => __('vaqt'),
                'states' => [
                    [__('Muvozanatga bormoqda'), __("Tezliklar hali teng emas, tarkib o'zgaryapti.")],
                    [__('Muvozanat qaror topdi'), __("Bir vaqtda qancha A sarflansa, shuncha A qayta hosil bo'ladi.")],
                ],
            ],
            'theory' => __("Qaytmas reaksiya oxirigacha boradi: cho'kma, gaz yoki suv hosil bo'ladi. Qaytar reaksiya bir vaqtda ikki tomonga boradi. To'g'ri va teskari tezliklar tenglashganda muvozanat qaror topadi; konsentratsiyalar o'zgarmaydi, lekin molekulalar aylanishda davom etadi. K katta bo'lsa mahsulot ko'p."),
            'formula' => 'K = [B] / [A] = k₁ / k₂',
            'tasks' => [__("A dan yoki B dan boshlasangiz, oxirgi tarkib o'zgaradimi?"), __("K = 1 bo'ladigan holatni toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function disperseSystems(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Sistema'), ['solution' => __('Chin eritma'), 'colloid' => __('Kolloid'), 'suspension' => __('Suspenziya'), 'emulsion' => __('Emulsiya')], 'colloid'),
                self::toggle('beam', __('Nur'), true),
            ],
            'readouts' => ['size' => __("Zarracha o'lchami"), 'beam' => __('Nur'), 'settle' => __('Tindirilsa')],
            'labels' => [
                'facts' => [
                    'solution' => [__('< 1 nm'), __("ko'rinmaydi"), __("o'zgarmaydi")],
                    'colloid' => [__('1–100 nm'), __("nur ko'rinadi"), __('uzoq turadi')],
                    'suspension' => [__('> 100 nm'), __('sochiladi'), __("tubga cho'kadi")],
                    'emulsion' => [__('> 100 nm'), __('sochiladi'), __('yuqoriga qalqadi')],
                ],
                'notes' => [
                    'solution' => __('Tuz yoki shakar eritmasi: zarrachalar ion yoki molekula.'),
                    'colloid' => __("Sut zardobi, qon, jelatina: filtr qog'ozidan o'tadi, lekin nurni sochadi."),
                    'suspension' => __("Loyqa suv, bo'r aralashmasi: qattiq zarracha cho'kadi."),
                    'emulsion' => __("Yog' va suv, sut: suyuqlik suyuqlikda."),
                ],
            ],
            'theory' => __("Dispers sistemada bir modda ikkinchisida mayda zarrachalar holida tarqalgan. O'lcham bo'yicha: chin eritma (1 nm dan kichik), kolloid (1–100 nm), dag'al sistemalar — suspenziya va emulsiya (100 nm dan katta). Kolloid zarrachalar nurni sochadi: Tindal effekti."),
            'formula' => null,
            'tasks' => [__("Tumanda mashina chirog'i nega ko'rinadi?"), __("Qaysi sistema vaqt o'tib qatlamlarga ajraladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function phIndex(): array
    {
        return [
            'controls' => [
                self::range('ph', 'pH', 0, 14, 0.1, 7, ''),
            ],
            'readouts' => ['h' => '[H⁺]', 'oh' => '[OH⁻]', 'poh' => 'pOH'],
            'labels' => [
                'mediums' => [__('Kislotali muhit'), __('Neytral muhit'), __('Ishqoriy muhit')],
                'like' => __('Taxminan shunday'),
                'things' => [
                    __('oshqozon shirasi'),
                    __('limon sharbati'),
                    __('sirka'),
                    __("yomg'ir suvi"),
                    __('toza suv'),
                    __('qon'),
                    __('soda eritmasi'),
                    __('sovunli suv'),
                    __('oqartirgich'),
                ],
            ],
            'theory' => __('Suv juda oz dissotsilanadi: 25 °C da [H⁺]·[OH⁻] = 10⁻¹⁴. pH — vodorod ionlari konsentratsiyasining manfiy logarifmi. pH 7 — neytral, kichigi kislotali, kattasi ishqoriy. pH bittaga kamaysa, kislotalik 10 marta ortadi.'),
            'formula' => 'pH = −lg[H⁺],  [H⁺] · [OH⁻] = 10⁻¹⁴',
            'tasks' => [__('Limon sharbati suvdan necha marta kislotali?'), __("pH + pOH yig'indisini tekshiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function solubilityProduct(): array
    {
        return [
            'controls' => [
                self::choice('salt', __('Tuz'), ['agcl' => 'AgCl', 'baso4' => 'BaSO₄', 'caco3' => 'CaCO₃', 'agi' => 'AgI'], 'agcl'),
                self::range('cation', __('Kation, lg C'), -9, -1, 0.1, -6, ''),
                self::range('anion', __('Anion, lg C'), -9, -1, 0.1, -6, ''),
            ],
            'readouts' => ['product' => __("Ionlar ko'paytmasi"), 'limit' => __('EK chegarasi'), 'state' => __('Eritma')],
            'labels' => [
                'states' => [
                    [__("To'yinmagan"), __('Ionlar kam: yana tuz eriy oladi.')],
                    [__("To'yingan"), __("Cho'kma va eritma muvozanatda.")],
                    [__("Cho'kma tushadi"), __("Ko'paytma EK dan oshdi: ortiqcha ionlar kristallga birikadi.")],
                ],
            ],
            'theory' => __("To'yingan eritmada kam eriydigan tuz ionlari konsentratsiyalarining ko'paytmasi o'zgarmas — bu eruvchanlik ko'paytmasi (EK). Ko'paytma EK dan katta bo'lsa cho'kma tushadi, kichik bo'lsa cho'kma eriydi."),
            'formula' => __('EK = [Kation] · [Anion]'),
            'tasks' => [__("AgCl cho'kishi uchun eng kichik konsentratsiyani toping."), __("Bitta ionni ko'paytirsak, ikkinchisi qancha qoladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function electrodePotentials(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi elektrod'), ['K' => 'K', 'Ca' => 'Ca', 'Na' => 'Na', 'Mg' => 'Mg', 'Al' => 'Al', 'Zn' => 'Zn', 'Fe' => 'Fe', 'Ni' => 'Ni'], 'Zn'),
                self::choice('second', __('Ikkinchi elektrod'), ['Zn' => 'Zn', 'Fe' => 'Fe', 'Pb' => 'Pb', 'H' => 'H₂', 'Cu' => 'Cu', 'Ag' => 'Ag', 'Au' => 'Au'], 'Cu'),
            ],
            'readouts' => ['first' => __('Birinchisi'), 'second' => __('Ikkinchisi'), 'emf' => __('Kuchlanish')],
            'labels' => [
                'same' => __('Bir xil metall'),
                'sameNote' => __("Potensiallar farqi nol: tok yo'q."),
                'anode' => __('anod, eriydi'),
                'cathode' => __('katod, qaytariladi'),
                'note' => __('Elektronlar simda anoddan katodga oqadi.'),
            ],
            'theory' => __("Standart potensial metallning elektron berish qobiliyatini vodorod elektrodi (0 V) ga nisbatan ko'rsatadi. Potensiali kichik metall anod bo'lib eriydi, kattasi katod bo'ladi. Elementning kuchlanishi ikki potensial ayirmasiga teng."),
            'formula' => __('E = E(katod) − E(anod)'),
            'tasks' => [__('Eng katta kuchlanish beradigan juftlikni toping.'), __('Rux temirni zanglashdan nega himoya qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function faradayLaw(): array
    {
        return [
            'controls' => [
                self::choice('metal', __('Qaysi metall'), ['cu' => __('Mis'), 'ag' => __('Kumush'), 'zn' => __('Rux'), 'au' => __('Oltin')], 'cu'),
                self::range('current', __('Tok kuchi'), 0.5, 10, 0.5, 5, __('A')),
                self::range('time', __('Vaqt'), 1, 120, 1, 30, __('min')),
            ],
            'readouts' => ['charge' => __('Zaryad'), 'moles' => __('Elektronlar'), 'mass' => __('Metall massasi')],
            'labels' => ['minute' => __('min'), 'note' => __('Tok yoki vaqtni ikki karra oshirsangiz, massa ham ikki karra ortadi.')],
            'theory' => __("Birinchi qonun: elektrodda ajralgan modda massasi o'tgan zaryadga proporsional. Ikkinchi qonun: teng zaryad turli moddalarning ekvivalent massalariga proporsional miqdorini ajratadi. F = 96 485 C/mol — 1 mol elektron zaryadi."),
            'formula' => 'm = M · I · t / (n · F)',
            'tasks' => [__('10 g mis olish uchun 5 A tok bilan qancha vaqt kerak?'), __("Bir xil zaryadda nega kumush misdan ko'p ajraladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function chemicalIndustry(): array
    {
        return [
            'controls' => [
                self::choice('plant', __('Korxona'), [
                    'navoi' => __('Navoiy'),
                    'chirchik' => __('Chirchiq'),
                    'fergana' => __("Farg'ona"),
                    'almalyk' => __('Olmaliq'),
                    'shurtan' => __("Sho'rtan"),
                    'ustyurt' => __('Ustyurt'),
                    'kungrad' => __("Qo'ng'irot"),
                    'dehkanabad' => __('Dehqonobod'),
                    'samarkand' => __('Samarqand'),
                ], 'navoi'),
            ],
            'readouts' => ['product' => __('Mahsuloti'), 'raw' => __('Xomashyosi')],
            'labels' => [
                'plants' => [
                    'navoi' => [__('Navoiyazot'), __("azotli o'g'it, PVX"), __('tabiiy gaz, havo'), __('Ammiak, ammiakli selitra va polivinilxlorid ishlab chiqaradi.')],
                    'chirchik' => [__('Maxam-Chirchiq'), __('ammiak, selitra, karbamid'), __('tabiiy gaz, havo'), __("Mamlakatdagi eng qadimgi azotli o'g'it korxonalaridan biri.")],
                    'fergana' => [__("Farg'onaazot"), __("azotli o'g'it"), __('tabiiy gaz, havo'), __("Farg'ona vodiysi paxtazorlarini o'g'it bilan ta'minlaydi.")],
                    'almalyk' => [__('Olmaliq majmuasi'), __('mis, rux, sulfat kislota'), __('mis rudasi'), __('Rudani kuydirishda chiqqan SO₂ dan sulfat kislota olinadi.')],
                    'shurtan' => [__("Sho'rtan gaz-kimyo majmuasi"), __('polietilen'), __('tabiiy gaz (etan)'), __('Etandan etilen, undan polietilen olinadi.')],
                    'ustyurt' => [__('Ustyurt gaz-kimyo majmuasi'), __('polietilen, polipropilen'), __('Surgil koni gazi'), __("Orol bo'yidagi zamonaviy gaz-kimyo majmuasi.")],
                    'kungrad' => [__("Qo'ng'irot soda zavodi"), __('kalsinatsiyalangan soda'), __('osh tuzi, ohaktosh'), __('Soda shisha va kir yuvish kukuni uchun kerak.')],
                    'dehkanabad' => [__('Dehqonobod kaliy zavodi'), __('kaliy xlorid'), __('Tyubegatan silviniti'), __("Kaliyli o'g'it silvinit rudasidan ajratiladi.")],
                    'samarkand' => [__('Samarqand kimyo zavodi'), __("fosforli o'g'it"), __('fosforit'), __("Fosforitga kislota ta'sir ettirib o'g'it olinadi.")],
                ],
            ],
            'theory' => __("O'zbekistonda gaz, neft, tuz, oltingugurt, mis va fosforit zaxiralari bor. Shular asosida o'g'it, polietilen, soda, sulfat kislota va mis ishlab chiqariladi. Xaritada korxonalarning taxminiy joyi ko'rsatilgan."),
            'formula' => null,
            'tasks' => [__('Qaysi korxonalar tabiiy gazdan foydalanadi?'), __('Zavod nega xomashyoga yaqin quriladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function greenChemistry(): array
    {
        return [
            'controls' => [
                self::range('production', __('Ishlab chiqarish hajmi'), 10, 100, 5, 80, '%'),
                self::range('filter', __('Filtr samarasi'), 0, 98, 1, 0, '%'),
                self::toggle('clean', __('Toza texnologiya'), false),
            ],
            'readouts' => ['waste' => __('Kunlik chiqindi'), 'rain' => __("Yomg'ir pH i"), 'nature' => __('Tabiat')],
            'labels' => [
                'states' => [
                    [__("tabiat sog'lom"), __("O'rmon yashil, suvda baliqlar yashaydi.")],
                    [__('zararlanmoqda'), __("Barglar sarg'aymoqda, suv kislotalilashmoqda.")],
                    [__("halok bo'lmoqda"), __("Kislotali yomg'ir daraxt va baliqlarni nobud qiladi.")],
                ],
            ],
            'theory' => __("Zavod gazlaridagi SO₂ va NO₂ kislotali yomg'irga sabab bo'ladi: toza yomg'irning pH i 5,6, kislotalisiniki undan kichik. Yashil kimyo chiqindini tozalashdan ko'ra uni hosil qilmaslikni afzal ko'radi: katalizator, zararsiz erituvchi, qayta ishlash."),
            'formula' => null,
            'tasks' => [__('Ishlab chiqarishni kamaytirmasdan tabiatni saqlang.'), __('Filtr va toza texnologiyadan qaysi biri samaraliroq?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function oxideClasses(): array
    {
        return [
            'engine' => 'tree',
            'controls' => [
                self::choice('example', __('Modda'), [
                    'cao' => __('Kalsiy oksid'),
                    'na2o' => __('Natriy oksid'),
                    'al2o3' => __('Alyuminiy oksid'),
                    'zno' => __('Rux oksid'),
                    'co2' => __('Uglerod (IV) oksid'),
                    'so3' => __('Oltingugurt (VI) oksid'),
                    'co' => __('Uglerod (II) oksid'),
                ], 'cao'),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'kind' => __('Turi')],
            'labels' => [
                'nodes' => [
                    'root' => __('Oksidlar'),
                    'salt' => __('Tuz hosil qiluvchi'),
                    'no' => __('Tuz hosil qilmaydigan'),
                    'base' => __('Asosli oksidlar'),
                    'amph' => __('Amfoter'),
                    'acid' => __('Kislotali oksidlar'),
                ],
                'notes' => [
                    'cao' => __('Metall oksidi: asos Ca(OH)₂ ga mos keladi.'),
                    'na2o' => __('Ishqoriy metall oksidi: ishqor NaOH ga mos.'),
                    'al2o3' => __('Kislota bilan ham, ishqor bilan ham reaksiyaga kirishadi.'),
                    'zno' => __("Amfoter: oq bo'yoq va malhamlar tarkibida bor."),
                    'co2' => __('Nometall oksidi: karbonat kislotaga mos keladi.'),
                    'so3' => __('Sulfat kislotaga mos keladi.'),
                    'co' => __("Unga mos kislota ham, asos ham yo'q."),
                ],
            ],
            'data' => [
                'tree' => ['root' => null, 'salt' => 'root', 'no' => 'root', 'base' => 'salt', 'amph' => 'salt', 'acid' => 'salt'],
                'examples' => [
                    'cao' => ['leaf' => 'base', 'formula' => 'CaO'],
                    'na2o' => ['leaf' => 'base', 'formula' => 'Na2O'],
                    'al2o3' => ['leaf' => 'amph', 'formula' => 'Al2O3'],
                    'zno' => ['leaf' => 'amph', 'formula' => 'ZnO'],
                    'co2' => ['leaf' => 'acid', 'formula' => 'CO2'],
                    'so3' => ['leaf' => 'acid', 'formula' => 'SO3'],
                    'co' => ['leaf' => 'no', 'formula' => 'CO'],
                ],
            ],
            'theory' => __("Oksid — ikki elementdan tuzilgan, biri kislorod (−2) bo'lgan birikma. Nomi: element nomi + valentligi + “oksid”. Tuz hosil qiluvchi oksidlar asosli, kislotali va amfoter bo'ladi. CO, NO, N₂O tuz hosil qilmaydi."),
            'formula' => null,
            'tasks' => [__('Metall oksidlarining hammasi asoslimi?'), __('Fe₂O₃ ni nomlang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function acidClasses(): array
    {
        return [
            'engine' => 'tree',
            'controls' => [
                self::choice('example', __('Modda'), [
                    'hcl' => __('Xlorid kislota'),
                    'h2s' => __('Sulfid kislota'),
                    'hno3' => __('Nitrat kislota'),
                    'h2so4' => __('Sulfat kislota'),
                    'h2co3' => __('Karbonat kislota'),
                    'h3po4' => __('Ortofosfat kislota'),
                ], 'hcl'),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'kind' => __('Turi')],
            'labels' => [
                'nodes' => [
                    'root' => __('Kislotalar'),
                    'no' => __('Kislorodsiz'),
                    'ox' => __('Kislorodli'),
                    'n1' => __('Bir negizli'),
                    'n2' => __('Ikki negizli'),
                    'o1' => __('Bir negizli'),
                    'o2' => __('Ikki negizli'),
                    'o3' => __('Uch negizli'),
                ],
                'notes' => [
                    'hcl' => __("Qoldig'i Cl (I), tuzlari xloridlar."),
                    'h2s' => __("Qoldig'i S (II), tuzlari sulfidlar."),
                    'hno3' => __("Qoldig'i NO₃ (I), tuzlari nitratlar."),
                    'h2so4' => __("Qoldig'i SO₄ (II), tuzlari sulfatlar."),
                    'h2co3' => __('Beqaror, tuzlari karbonatlar.'),
                    'h3po4' => __("Qoldig'i PO₄ (III), tuzlari fosfatlar."),
                ],
            ],
            'data' => [
                'tree' => ['root' => null, 'no' => 'root', 'ox' => 'root', 'n1' => 'no', 'n2' => 'no', 'o1' => 'ox', 'o2' => 'ox', 'o3' => 'ox'],
                'examples' => [
                    'hcl' => ['leaf' => 'n1', 'formula' => 'HCl'],
                    'h2s' => ['leaf' => 'n2', 'formula' => 'H2S'],
                    'hno3' => ['leaf' => 'o1', 'formula' => 'HNO3'],
                    'h2so4' => ['leaf' => 'o2', 'formula' => 'H2SO4'],
                    'h2co3' => ['leaf' => 'o2', 'formula' => 'H2CO3'],
                    'h3po4' => ['leaf' => 'o3', 'formula' => 'H3PO4'],
                ],
            ],
            'theory' => __("Kislota — vodorod atomlari va kislota qoldig'idan tuzilgan murakkab modda. Metallga almashina oladigan vodorodlar soni kislota negizligini bildiradi. HCl — xlorid, HNO₃ — nitrat, H₂SO₄ — sulfat, H₃PO₄ — ortofosfat kislota."),
            'formula' => null,
            'tasks' => [__("Kislota qoldig'ining valentligini qanday topamiz?"), __('H₂S va H₂SO₄ nimasi bilan farq qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function saltClasses(): array
    {
        return [
            'engine' => 'tree',
            'controls' => [
                self::choice('example', __('Modda'), [
                    'nacl' => __('Natriy xlorid'),
                    'cuso4' => __('Mis (II) sulfat'),
                    'caco3' => __('Kalsiy karbonat'),
                    'nahco3' => __('Natriy gidrokarbonat'),
                    'malachite' => __('Malaxit'),
                    'mgohcl' => __('Magniy gidroksoxlorid'),
                ], 'nacl'),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'kind' => __('Turi')],
            'labels' => [
                'nodes' => ['root' => __('Tuzlar'), 'mid' => __("O'rta"), 'acid' => __('Nordon'), 'base' => __('Asosli')],
                'notes' => [
                    'nacl' => __('Osh tuzi: xlorid kislota tuzi.'),
                    'cuso4' => __("Suvsizi oq, kristallogidrati ko'k (mis kuporosi)."),
                    'caco3' => __("Bo'r, marmar, ohaktosh."),
                    'nahco3' => __('Choy sodasi: bitta vodorod qolgan.'),
                    'malachite' => __('Yashil bezak toshi: tarkibida OH guruhi bor.'),
                    'mgohcl' => __('Ikkita OH dan bittasi xlorga almashgan.'),
                ],
            ],
            'data' => [
                'tree' => ['root' => null, 'mid' => 'root', 'acid' => 'root', 'base' => 'root'],
                'examples' => [
                    'nacl' => ['leaf' => 'mid', 'formula' => 'NaCl'],
                    'cuso4' => ['leaf' => 'mid', 'formula' => 'CuSO4'],
                    'caco3' => ['leaf' => 'mid', 'formula' => 'CaCO3'],
                    'nahco3' => ['leaf' => 'acid', 'formula' => 'NaHCO3'],
                    'malachite' => ['leaf' => 'base', 'formula' => '(CuOH)2CO3'],
                    'mgohcl' => ['leaf' => 'base', 'formula' => 'MgOHCl'],
                ],
            ],
            'theory' => __("Tuz — metall ioni va kislota qoldig'idan tuzilgan modda. O'rta tuzda kislotaning barcha vodorodi metallga almashgan, nordon tuzda bir qismi qolgan, asosli tuzda OH guruhi bor. Nomi: metall nomi + kislota qoldig'i nomi."),
            'formula' => null,
            'tasks' => [__('NaHCO₃ va Na₂CO₃ ni qayerda ishlatamiz?'), __('Fe₂(SO₄)₃ ni nomlang.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function baseClasses(): array
    {
        return [
            'engine' => 'tree',
            'controls' => [
                self::choice('example', __('Modda'), [
                    'naoh' => __('Natriy gidroksid'),
                    'ca' => __('Kalsiy gidroksid'),
                    'cu' => __('Mis (II) gidroksid'),
                    'fe' => __('Temir (III) gidroksid'),
                    'al' => __('Alyuminiy gidroksid'),
                ], 'naoh'),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'kind' => __('Turi')],
            'labels' => [
                'nodes' => ['root' => __('Asoslar'), 'sol' => __('Ishqorlar (eriydi)'), 'ins' => __('Erimaydigan'), 'amph' => __('Amfoter')],
                'notes' => [
                    'naoh' => __("O'yuvchi natriy: sovun ishlab chiqarishda kerak."),
                    'ca' => __("So'ndirilgan ohak: kam eriydi, lekin ishqor."),
                    'cu' => __("Havorang iviq cho'kma."),
                    'fe' => __("Qo'ng'ir cho'kma."),
                    'al' => __('Kislotada ham, ishqorda ham eriydi.'),
                ],
            ],
            'data' => [
                'tree' => ['root' => null, 'sol' => 'root', 'ins' => 'root', 'amph' => 'root'],
                'examples' => [
                    'naoh' => ['leaf' => 'sol', 'formula' => 'NaOH'],
                    'ca' => ['leaf' => 'sol', 'formula' => 'Ca(OH)2'],
                    'cu' => ['leaf' => 'ins', 'formula' => 'Cu(OH)2'],
                    'fe' => ['leaf' => 'ins', 'formula' => 'Fe(OH)3'],
                    'al' => ['leaf' => 'amph', 'formula' => 'Al(OH)3'],
                ],
            ],
            'theory' => __('Asos — metall ioni va bir yoki bir nechta OH guruhidan tuzilgan modda. OH soni metall valentligiga teng. Suvda eriydigan asoslar ishqorlar deyiladi: Li, Na, K, Ca, Ba gidroksidlari. Ishqor terini va matoni yemiradi.'),
            'formula' => null,
            'tasks' => [__('Fe(OH)₃ ni nomlang va turini ayting.'), __('Ishqor teriga tegsa birinchi navbatda nima qilinadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbohydrateClasses(): array
    {
        return [
            'engine' => 'tree',
            'controls' => [
                self::choice('example', __('Modda'), [
                    'glucose' => __('Glukoza'),
                    'fructose' => __('Fruktoza'),
                    'ribose' => __('Riboza'),
                    'sucrose' => __('Saxaroza'),
                    'starch' => __('Kraxmal'),
                    'cellulose' => __('Sellyuloza'),
                ], 'glucose'),
            ],
            'readouts' => ['formula' => __('Formulasi'), 'kind' => __('Turi')],
            'labels' => [
                'nodes' => [
                    'root' => __('Uglevodlar'),
                    'mono' => __('Monosaxaridlar'),
                    'di' => __('Disaxaridlar'),
                    'poly' => __('Polisaxaridlar'),
                    'pent' => __('Pentozalar'),
                    'hex' => __('Geksozalar'),
                ],
                'notes' => [
                    'glucose' => __("Uzum shakari: hujayraning asosiy yoqilg'isi."),
                    'fructose' => __('Meva shakari: eng shirin tabiiy shakar.'),
                    'ribose' => __('RNK va ATF tarkibida bor.'),
                    'sucrose' => __('Oddiy shakar: glukoza va fruktozadan tuzilgan.'),
                    'starch' => __("O'simlik zaxirasi: yod bilan ko'karadi."),
                    'cellulose' => __("Hujayra devori, paxta va yog'och asosi."),
                ],
            ],
            'data' => [
                'tree' => ['root' => null, 'mono' => 'root', 'di' => 'root', 'poly' => 'root', 'pent' => 'mono', 'hex' => 'mono'],
                'examples' => [
                    'glucose' => ['leaf' => 'hex', 'formula' => 'C6H12O6'],
                    'fructose' => ['leaf' => 'hex', 'formula' => 'C6H12O6'],
                    'ribose' => ['leaf' => 'pent', 'formula' => 'C5H10O5'],
                    'sucrose' => ['leaf' => 'di', 'formula' => 'C12H22O11'],
                    'starch' => ['leaf' => 'poly', 'formula' => '(C6H10O5)n'],
                    'cellulose' => ['leaf' => 'poly', 'formula' => '(C6H10O5)n'],
                ],
            ],
            'theory' => __("Uglevodlar Cₙ(H₂O)ₘ tarkibga ega. Monosaxaridlar gidrolizlanmaydi, disaxaridlar ikkita, polisaxaridlar minglab monosaxarid qoldig'idan tuzilgan. Ular energiya manbai (1 g — 17 kJ), zaxira (kraxmal, glikogen) va qurilish materiali (sellyuloza)."),
            'formula' => 'Cₙ(H₂O)ₘ',
            'tasks' => [__("Non uzoq chaynalsa nega shirin bo'ladi?"), __('Qaysi uglevod DNK tarkibida bor?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function geneticLinks(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::choice('chain', __('Zanjir'), ['ca' => __('Kalsiydan'), 'p' => __('Fosfordan'), 'cu' => __('Misdan')], 'ca'),
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'ca' => [
                        ['Ca', '+ O2', __('Kalsiy — faol metall.')],
                        ['CaO', '+ H2O', __('2Ca + O₂ → 2CaO: asosli oksid.')],
                        ['Ca(OH)2', '+ CO2', __('CaO + H₂O → Ca(OH)₂: ishqor.')],
                        ['CaCO3', '', __('Ca(OH)₂ + CO₂ → CaCO₃ + H₂O: tuz.')],
                    ],
                    'p' => [
                        ['P', '+ O2', __('Fosfor — nometall.')],
                        ['P2O5', '+ H2O', __('4P + 5O₂ → 2P₂O₅: kislotali oksid.')],
                        ['H3PO4', '+ NaOH', __('P₂O₅ + 3H₂O → 2H₃PO₄: kislota.')],
                        ['Na3PO4', '', __('H₃PO₄ + 3NaOH → Na₃PO₄ + 3H₂O: tuz.')],
                    ],
                    'cu' => [
                        ['Cu', '+ O2', __('Mis suv bilan reaksiyaga kirishmaydi.')],
                        ['CuO', '+ H2SO4', __('2Cu + O₂ → 2CuO: suvda erimaydi.')],
                        ['CuSO4', '+ NaOH', 'CuO + H₂SO₄ → CuSO₄ + H₂O.'],
                        ['Cu(OH)2', 't°', __("CuSO₄ + 2NaOH → Cu(OH)₂ + Na₂SO₄: havorang cho'kma.")],
                        ['CuO', '', __('Cu(OH)₂ → CuO + H₂O: qizdirganda yana oksid.')],
                    ],
                ],
            ],
            'theory' => __("Bir element birikmalarini ketma-ket bir-biriga aylantirish mumkin. Metall → asosli oksid → asos → tuz; nometall → kislotali oksid → kislota → tuz. Zanjirning har bir o'qi bitta reaksiya."),
            'formula' => null,
            'tasks' => [__("Mis zanjirida nega oksiddan to'g'ridan to'g'ri asos olinmaydi?"), __('Natriy uchun shunday zanjir tuzing.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function elementClassification(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::choice('chain', __('Zanjir'), ['history' => __('Kashfiyotlar tarixi'), 'family' => __('Tabiiy oilalar')], 'history'),
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'history' => [
                        [__('Metall / nometall'), '1789', __('A. Lavuazye 33 oddiy moddani metall va nometallarga ajratdi.')],
                        [__('Triadalar'), '1829', __("I. Dyobereyner: Li–Na–K, Cl–Br–I. O'rtadagisining massasi chetdagilar o'rtachasiga yaqin.")],
                        [__('Oktavalar'), '1864', __("J. Nyulends: har sakkizinchi element birinchisiga o'xshaydi, lekin kalsiydan keyin qoida buzildi.")],
                        [__("L. Meyer egri chizig'i"), '1869', __("Atom hajmining massaga bog'liqligi to'lqinsimon.")],
                        [__('Davriy qonun'), '', __('D. Mendeleyev 1869-yilda qonunni ochdi va galliy, skandiy, germaniyni oldindan aytdi.')],
                    ],
                    'family' => [
                        [__('Ishqoriy metallar'), '', __('Li, Na, K: suv bilan ishqor hosil qiladi.')],
                        [__('Ishqoriy-yer metallari'), '', __('Ca, Sr, Ba: tinchroq, lekin faol metallar.')],
                        [__('Galogenlar'), '', __('F, Cl, Br, I: metallar bilan tuz hosil qiladi.')],
                        [__('Inert gazlar'), '', __('He, Ne, Ar: deyarli reaksiyaga kirishmaydi.')],
                    ],
                ],
            ],
            'theory' => __("XIX asrda olimlar o'xshash elementlarni guruhlashga urindi: Dyobereyner uchtadan (triada), Nyulends har sakkizinchi element o'xshashligini (oktava) topdi. Tabiiy oilalar ajratildi: ishqoriy metallar, galogenlar, inert gazlar."),
            'formula' => null,
            'tasks' => [__("Li, Na, K triadasida Na massasi qolgan ikkitasining o'rtachasimi?"), __("Mendeleyev nega jadvalda bo'sh joy qoldirgan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function sulfuricAcidMaking(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'main' => [
                        ['FeS2', '+ O2, 800 °C', __('Maydalangan pirit “qaynovchi qatlam” pechida kuydiriladi.')],
                        ['SO2', __('gazni tozalash'), __('4FeS₂ + 11O₂ → 2Fe₂O₃ + 8SO₂. Gaz siklon va elektrofiltrda changdan tozalanadi.')],
                        [__('Toza SO₂'), 'V2O5, 450 °C', __("Kontakt apparatida katalizator ustidan o'tadi.")],
                        ['SO3', '+ H2SO4', __('2SO₂ + O₂ ⇄ 2SO₃. Yutish minorasida kislotaga yuttiriladi: oleum.')],
                        ['H2SO4', '', __('SO₃ + H₂O → H₂SO₄. Oleum suyultirilib tayyor kislota olinadi.')],
                    ],
                ],
            ],
            'theory' => __("Sulfat kislota kontakt usulida olinadi: xomashyo kuydiriladi, gaz tozalanib vanadiy (V) oksid katalizatorida oksidlanadi, so'ng SO₃ 98% li kislotaga yuttiriladi. Suvga yuttirilmaydi, chunki kislota tumani hosil bo'ladi."),
            'formula' => '4FeS₂ + 11O₂ → 2Fe₂O₃ + 8SO₂',
            'tasks' => [__('Ikkinchi bosqichda nega 450 °C tanlanadi?'), __('Kislota qayerlarda ishlatiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function silicateIndustry(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::choice('chain', __('Zanjir'), ['glass' => __('Shisha'), 'cement' => __('Sement'), 'ceramic' => __('Keramika')], 'glass'),
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'glass' => [
                        [__('Qum, soda, ohaktosh'), __('aralashtirish'), __('SiO₂, Na₂CO₃ va CaCO₃ tortib aralashtiriladi.')],
                        [__('Shixta'), '1500 °C', __('Pechda suyuqlanadi, CO₂ chiqib ketadi.')],
                        [__('Shisha suyuqlanmasi'), __('shakl berish'), __('Puflash, quyish yoki qalay ustida yoyish bilan shakl beriladi.')],
                        [__('Tayyor shisha'), '', __("Sekin sovitiladi, aks holda yorilib ketadi. CoO ko'k, Cr₂O₃ yashil rang beradi.")],
                    ],
                    'cement' => [
                        [__('Ohaktosh va loy'), __('maydalash'), __('3 : 1 nisbatda olinib kukun qilinadi.')],
                        [__('Xom aralashma'), '1450 °C', __('Aylanma pechda kuydiriladi.')],
                        [__('Klinker'), __('+ gips'), __('Donador klinker gips bilan maydalanadi.')],
                        [__('Sement'), __('+ suv, qum'), __("Kulrang kukun suv bilan bog'lanadi.")],
                        [__('Beton'), '', __("28 kunda to'liq mustahkamlikka erishadi.")],
                    ],
                    'ceramic' => [
                        [__('Loy'), __('+ suv'), __('Kaolinit Al₂O₃·2SiO₂·2H₂O asosidagi yumshoq massa.')],
                        [__('Shakl berish'), __('quritish'), __('Kulol charxida yoki qolipda.')],
                        [__('Quruq buyum'), '900–1300 °C', __("Kuydirilganda suvini yo'qotib, zarrachalar bir-biriga yopishadi.")],
                        [__('Sir berish'), '+ SiO2, PbO', __("Shishasimon qatlam suv o'tkazmaydi. Rishton kulolchiligi shu bilan mashhur.")],
                    ],
                ],
            ],
            'theory' => __("Silikat sanoati tabiiy silikatlarni yuqori haroratda qayta ishlaydi. Shisha tarkibi taxminan Na₂O·CaO·6SiO₂. Sement suv bilan qotadi, keramika loyni kuydirib olinadi: g'isht, chinni, koshin."),
            'formula' => null,
            'tasks' => [__('Uchala jarayonda umumiy bosqich qaysi?'), __('Rangli shisha qanday olinadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function organicHistory(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'history' => [
                        [__('Vitalizm'), '1807', __('Y. Berselius “organik kimyo” atamasini kiritdi: “hayot kuchi” kerak deb hisobladi.')],
                        [__('Mochevina'), '1828', __('F. Vyoler: NH₄OCN → CO(NH₂)₂. Birinchi sintez.')],
                        [__('Sirka kislota'), '1845', __('A. Kolbe uni oddiy moddalardan oldi.')],
                        [__('Tuzilish nazariyasi'), '1861', __("A. Butlerov: xossa tuzilishga bog'liq.")],
                        [__('Benzol halqasi'), '1865', __("A. Kekule olti a'zoli halqani taklif qildi.")],
                        [__('Polimerlar'), '1935', __('U. Karozers neylonni yaratdi.')],
                        [__('Bugun'), '', __('Dori vositalari, biomateriallar va yashil sintez.')],
                    ],
                ],
            ],
            'theory' => __("XIX asr boshida organik moddalar faqat tirik organizmda hosil bo'ladi, deb o'ylashgan (vitalizm). F. Vyoler 1828-yilda mochevina sintez qilib, bu fikrni rad etdi. Bugun organik kimyo dori, polimer, yoqilg'i va bo'yoqlar yaratadi."),
            'formula' => null,
            'tasks' => [__('Vyoler tajribasi nimani isbotladi?'), __('Organik kimyoning bugungi uchta vazifasini ayting.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function organicGenetic(): array
    {
        return [
            'engine' => 'steps',
            'controls' => [
                self::choice('chain', __('Zanjir'), ['acetic' => __('Ohaktosh → etilatsetat'), 'aniline' => __('Metan → anilin')], 'acetic'),
                self::toggle('auto', __("O'zi yursin"), true),
                self::button('next', __('Keyingi bosqichga')),
            ],
            'readouts' => ['step' => __('Qaysi bosqich')],
            'labels' => [
                'chains' => [
                    'acetic' => [
                        ['CaCO3', 't°', __('Ohaktosh: anorganik xomashyo.')],
                        ['CaO', '+ C', 'CaCO₃ → CaO + CO₂.'],
                        ['CaC2', '+ H2O', __('CaO + 3C → CaC₂ + CO, elektr pechda.')],
                        ['C2H2', '+ H2O, Hg^2+', __('CaC₂ + 2H₂O → C₂H₂ + Ca(OH)₂: organik modda.')],
                        ['CH3CHO', '+ O2', __('Kucherov reaksiyasi.')],
                        ['CH3COOH', '+ C2H5OH', __('Aldegid oksidlanadi.')],
                        ['CH3COOC2H5', '', __('Eterifikatsiya: etilatsetat.')],
                    ],
                    'aniline' => [
                        ['CH4', '1500 °C', __('Metan tabiiy gazdan.')],
                        ['C2H2', 'C, 600 °C', '2CH₄ → C₂H₂ + 3H₂.'],
                        ['C6H6', '+ HNO3', __('3C₂H₂ → C₆H₆: trimerlanish.')],
                        ['C6H5NO2', '+ H2', __('Nitrolash.')],
                        ['C6H5NH2', '', __('Zinin reaksiyasi: anilin.')],
                    ],
                ],
            ],
            'theory' => __("Uglerod birikmalari anorganik va organik dunyoni bog'laydi. Ohaktosh va ko'mirdan karbid, undan atsetilen, so'ng aldegid, kislota, efir yoki benzol olish mumkin. Har bir o'tish bitta reaksiya va uning sharoitini talab qiladi."),
            'formula' => null,
            'tasks' => [__('Zanjirdagi reaksiyalar tenglamalarini yozing.'), __("CO₂ ga qaytadigan yo'lni toping.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function oxygenNature(): array
    {
        return [
            'engine' => 'abundance',
            'controls' => [
                self::choice('place', __('Qayerda'), ['crust' => __("Yer qobig'i"), 'water' => __('Suv'), 'air' => __('Havo'), 'body' => __('Odam tanasi')], 'crust'),
            ],
            'readouts' => ['share' => __('Massa ulushi')],
            'labels' => [
                'other' => __('boshqalar'),
                'notes' => [
                    'crust' => __('Qum, loy va toshlardagi oksid hamda silikatlarda.'),
                    'water' => __("H₂O massasining to'qqizdan sakkizi kislorod."),
                    'air' => __("Oddiy modda O₂: hajmi bo'yicha 21%, massasi bo'yicha 23%."),
                    'body' => __('Asosan suv va oqsillar tarkibida.'),
                ],
            ],
            'data' => [
                'element' => 'O',
                'shares' => [
                    'crust' => ['O' => 46.6, 'Si' => 27.7, 'Al' => 8.1, 'Fe' => 5, 'Ca' => 3.6, '…' => 9],
                    'water' => ['O' => 88.9, 'H' => 11.1],
                    'air' => ['N' => 75.5, 'O' => 23.1, 'Ar' => 1.3, '…' => 0.1],
                    'body' => ['O' => 65, 'C' => 18, 'H' => 10, 'N' => 3, '…' => 4],
                ],
            ],
            'theory' => __("Kislorod Yerda eng ko'p tarqalgan element. Element sifatida u suv, qum va oqsil tarkibida bog'langan holda uchraydi; oddiy modda sifatida O₂ (kislorod) va O₃ (ozon) ko'rinishida bo'ladi. Belgisi O, Ar = 16, valentligi II."),
            'formula' => null,
            'tasks' => [__('“Suvda kislorod bor” va “baliq kislorod bilan nafas oladi”: qaysi birida element, qaysisida modda?'), __('Kislorod ulushi qayerda eng katta?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function hydrogenNature(): array
    {
        return [
            'engine' => 'abundance',
            'controls' => [
                self::choice('place', __('Qayerda'), ['space' => __('Koinot'), 'water' => __('Suv'), 'body' => __('Odam tanasi'), 'crust' => __("Yer qobig'i")], 'space'),
            ],
            'readouts' => ['share' => __('Massa ulushi')],
            'labels' => [
                'other' => __('boshqalar'),
                'notes' => [
                    'space' => __("Yulduzlar vodoroddan tuzilgan: u geliyga aylanib, yorug'lik beradi."),
                    'water' => __('Massasi kam, lekin atomlarning uchdan ikki qismi vodorod.'),
                    'body' => __("Suv, oqsil, yog' va uglevodlarda."),
                    'crust' => __('Juda kam: asosan suvli minerallar va neftda.'),
                ],
            ],
            'data' => [
                'element' => 'H',
                'shares' => [
                    'space' => ['H' => 74, 'He' => 24, '…' => 2],
                    'water' => ['O' => 88.9, 'H' => 11.1],
                    'body' => ['O' => 65, 'C' => 18, 'H' => 10, 'N' => 3, '…' => 4],
                    'crust' => ['O' => 46.6, 'Si' => 27.7, 'Al' => 8.1, 'H' => 0.14, '…' => 17.46],
                ],
            ],
            'theory' => __("Vodorod — eng yengil element: Ar = 1, yadrosida bitta proton, atrofida bitta elektron. Koinotda eng ko'p, Yerda esa asosan suv va organik moddalarda bog'langan holda uchraydi. Valentligi I."),
            'formula' => null,
            'tasks' => [__("Yer havosida nega erkin vodorod deyarli yo'q?"), __("Quyosh energiyasi vodoroddan qanday hosil bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function periodicLaw(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::range('z', __('Tartib raqami Z'), 1, 38, 1, 11, ''),
                self::choice('property', __('Grafik'), ['outer' => __('Tashqi elektronlar'), 'radius' => __('Atom radiusi'), 'ionization' => __('Ionlanish energiyasi')], 'radius'),
            ],
            'readouts' => ['element' => __('Element'), 'shells' => __('Elektron qobiqlari'), 'value' => __('Qiymati')],
            'labels' => [
                'x' => __('tartib raqami Z'),
                'notes' => [
                    'outer' => __('Tashqi elektronlar soni davriy takrorlanadi: davriylikning bosh sababi shu.'),
                    'radius' => __('Har davr boshida radius keskin ortadi (ishqoriy metall), keyin kamayadi.'),
                    'ionization' => __('Eng katta qiymat inert gazlarda, eng kichigi ishqoriy metallarda.'),
                ],
            ],
            'data' => ['mode' => 'law'],
            'theory' => __("Elementlar va ular birikmalarining xossalari atom yadrosi zaryadiga davriy bog'liq. Sababi: har yangi davrda tashqi qobiqdagi elektronlar soni 1 dan 8 gacha takrorlanadi. Guruh raqami tashqi elektronlar soniga (A guruhlar), davr raqami qobiqlar soniga teng."),
            'formula' => null,
            'tasks' => [__("Grafikdagi cho'qqilarda qaysi elementlar turadi?"), __('Tashqi elektronlar soni bir xil elementlarni toping.')],
        ];
    }

    /**
     * @return Lab
     */
    private static function electronShells(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::range('z', __('Tartib raqami Z'), 1, 38, 1, 11, ''),
                self::button('excite', __('Energiya berish')),
            ],
            'readouts' => ['element' => __('Element'), 'shells' => __('Elektron qobiqlari'), 'levels' => __("Pog'onalar soni"), 'outer' => __('Tashqi elektronlar')],
            'labels' => [
                'title' => __("Elektron pog'onalari"),
                'calm' => __("Asosiy holat: elektronlar eng past pog'onalarda."),
                'excited' => __("Qo'zg'algan holat: elektron yuqoriga sakradi, qaytishda foton chiqaradi."),
            ],
            'data' => ['mode' => 'shells'],
            'theory' => __("Elektronlar yadro atrofida energetik pog'onalarda joylashadi. Pog'onaga ko'pi bilan 2n² elektron sig'adi: 2, 8, 18, 32. Pog'onalar soni davr raqamiga teng. Elektron yuqori pog'onadan qaytganda nur chiqaradi — mushak ranglari shundan."),
            'formula' => 'N = 2n²',
            'tasks' => [__("Natriy va xlorning tashqi pog'onasini solishtiring."), __("Qaysi atomlarda tashqi pog'ona to'lgan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function electronConfiguration(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::range('z', __('Tartib raqami Z'), 1, 54, 1, 7, ''),
                self::choice('rule', __('Qoida'), ['none' => __("To'ldirish tartibi"), 'pauli' => __('Pauli'), 'hund' => __('Xund'), 'order' => __('Klechkovskiy')], 'none'),
            ],
            'readouts' => ['element' => __('Element'), 'config' => __('Elektron formula'), 'single' => __('Yakka elektronlar')],
            'labels' => [
                'notes' => [
                    'none' => __("Tartib raqamini oshiring: har safar bitta elektron qo'shiladi."),
                    'pauli' => __("Bir katakda ko'pi bilan ikki elektron, spinlari qarama-qarshi."),
                    'hund' => __("Bir xil energiyali kataklar avval bittadan to'ladi."),
                    'order' => __("4s ning energiyasi 3d dan past, shuning uchun oldin to'ladi."),
                ],
            ],
            'data' => ['mode' => 'boxes'],
            'theory' => __("Uch qoida: eng kam energiya (Klechkovskiy) — avval n + l yig'indisi kichik pog'onacha to'ladi: 1s 2s 2p 3s 3p 4s 3d; Pauli — bitta orbitalda ko'pi bilan qarama-qarshi spinli ikki elektron; Xund — elektronlar avval bo'sh orbitallarga bittadan joylashadi."),
            'formula' => null,
            'tasks' => [__('Azot va kisloroddagi yakka elektronlarni sanang.'), __('Xrom va mis nega qoidadan chetlashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function periodicTrends(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::range('z', __('Tartib raqami Z'), 1, 54, 1, 11, ''),
                self::choice('property', __('Xossa'), [
                    'radius' => __('Atom radiusi'),
                    'ionization' => __('Ionlanish energiyasi'),
                    'negativity' => __('Elektrmanfiylik'),
                    'block' => __('s, p, d bloklar'),
                    'kind' => __('Metall va nometall'),
                ], 'radius'),
            ],
            'readouts' => ['element' => __('Element'), 'value' => __('Qiymati'), 'config' => __('Tashqi elektronlar')],
            'labels' => [
                'hint' => __('katakni bosing'),
                'across' => [
                    'radius' => __('davrda → kichrayadi, guruhda ↓ kattalashadi'),
                    'ionization' => __('davrda → ortadi, guruhda ↓ kamayadi'),
                    'negativity' => __('davrda → ortadi, guruhda ↓ kamayadi'),
                    'block' => __("oxirgi elektron qaysi pog'onachaga tushgan"),
                    'kind' => __("chapda metallar, o'ngda nometallar"),
                ],
                'kinds' => ['metal' => __('metall'), 'nonmetal' => __('nometall'), 'metalloid' => __('yarimmetall')],
                'notes' => [
                    'radius' => __('Yadro zaryadi ortsa elektronlar yaqinroq tortiladi; yangi qobiq atomni kattalashtiradi.'),
                    'ionization' => __('Elektronni uzib olish uchun kerak energiya: inert gazlarda eng katta.'),
                    'negativity' => __('Ftor eng elektrmanfiy element. Inert gazlar uchun qiymat berilmagan.'),
                    'block' => __("s-elementlar chapda, p-elementlar o'ngda, d-elementlar o'rtada. f-elementlar 57-raqamdan keyin boshlanadi."),
                    'kind' => __("Elementlarning beshdan to'rt qismi metall."),
                ],
            ],
            'data' => ['mode' => 'table'],
            'theory' => __("Davrda chapdan o'ngga yadro zaryadi ortadi, elektronlar kuchliroq tortiladi: radius kichrayadi, ionlanish energiyasi va elektrmanfiylik ortadi, metallik xossa kamayadi. Guruhda pastga qobiqlar soni ortadi: radius va metallik kuchayadi."),
            'formula' => null,
            'tasks' => [__('Eng katta va eng kichik radiusli elementni toping.'), __('Metallar jadvalning qaysi qismida?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function halogenGroup(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::choice('element', __('Element'), ['F' => 'F', 'Cl' => 'Cl', 'Br' => 'Br', 'I' => 'I'], 'F'),
                self::choice('property', __('Solishtirish'), ['radius' => __('Atom radiusi'), 'negativity' => __('Elektrmanfiylik'), 'melting' => __('Suyuqlanish harorati')], 'radius'),
            ],
            'readouts' => [
                'shells' => __('Elektron qobiqlari'),
                'radius' => __('Atom radiusi'),
                'negativity' => __('Elektrmanfiylik'),
                'melting' => __('Suyuqlanish harorati'),
            ],
            'labels' => [
                'names' => ['F' => __('Ftor'), 'Cl' => __('Xlor'), 'Br' => __('Brom'), 'I' => __('Yod')],
                'notes' => [
                    'F' => __('Och sariq gaz: eng kuchli oksidlovchi.'),
                    'Cl' => __('Sariq-yashil gaz: suvni zararsizlantiradi.'),
                    'Br' => __("Qo'ng'ir suyuqlik: tez bug'lanadi."),
                    'I' => __("Kulrang-binafsha kristallar: qizdirilsa bug'lanadi."),
                ],
            ],
            'data' => ['mode' => 'group', 'elements' => ['F', 'Cl', 'Br', 'I']],
            'theory' => __("Galogenlarning tashqi qobig'ida 7 elektron bor, yana bittasini olib barqaror holatga o'tadi. Guruhda pastga radius ortadi, elektrmanfiylik va oksidlash xossasi kamayadi. Holati ham o'zgaradi: F₂, Cl₂ gaz, Br₂ suyuq, I₂ qattiq."),
            'formula' => null,
            'tasks' => [__('Qaysi galogen boshqalarini tuzidan siqib chiqaradi?'), __("Xona haroratida holatini suyuqlanish harorati bilan bog'lang.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function oxygenGroup(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::choice('element', __('Element'), ['O' => 'O', 'S' => 'S', 'Se' => 'Se', 'Te' => 'Te'], 'O'),
                self::choice('property', __('Solishtirish'), ['radius' => __('Atom radiusi'), 'negativity' => __('Elektrmanfiylik'), 'melting' => __('Suyuqlanish harorati')], 'radius'),
            ],
            'readouts' => [
                'shells' => __('Elektron qobiqlari'),
                'radius' => __('Atom radiusi'),
                'negativity' => __('Elektrmanfiylik'),
                'melting' => __('Suyuqlanish harorati'),
            ],
            'labels' => [
                'names' => ['O' => __('Kislorod'), 'S' => __('Oltingugurt'), 'Se' => __('Selen'), 'Te' => __('Tellur')],
                'notes' => [
                    'O' => __('Gaz: yonish va nafas olish uchun.'),
                    'S' => __('Sariq qattiq nometall.'),
                    'Se' => __("Yorug'likda tok o'tkazuvchanligi ortadi: fotoelementlarda."),
                    'Te' => __('Kumushrang yarimmetall.'),
                ],
            ],
            'data' => ['mode' => 'group', 'elements' => ['O', 'S', 'Se', 'Te']],
            'theory' => __("VI A guruh elementlarida tashqi qobiqda 6 elektron bor, ikki elektron olib −2 darajaga o'tadi. Oltingugurt, selen, tellur +4 va +6 darajalarni ham namoyon qiladi, chunki d-orbitallari bor. Pastga metallik kuchayadi."),
            'formula' => null,
            'tasks' => [__('Kislorod nega +6 darajani bermaydi?'), __("H₂O dan H₂Te gacha kislotalik qanday o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function nitrogenGroup(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::choice('element', __('Element'), ['N' => 'N', 'P' => 'P', 'As' => 'As', 'Sb' => 'Sb', 'Bi' => 'Bi'], 'N'),
                self::choice('property', __('Solishtirish'), ['radius' => __('Atom radiusi'), 'negativity' => __('Elektrmanfiylik'), 'melting' => __('Suyuqlanish harorati')], 'radius'),
            ],
            'readouts' => [
                'shells' => __('Elektron qobiqlari'),
                'radius' => __('Atom radiusi'),
                'negativity' => __('Elektrmanfiylik'),
                'melting' => __('Suyuqlanish harorati'),
            ],
            'labels' => [
                'names' => ['N' => __('Azot'), 'P' => __('Fosfor'), 'As' => __('Mishyak'), 'Sb' => __('Surma'), 'Bi' => __('Vismut')],
                'notes' => [
                    'N' => __("Havoning 78% i: uch karrali bog'li sust gaz."),
                    'P' => __('Oq, qizil va qora shakllari bor.'),
                    'As' => __("Zaharli yarimmetall, yarimo'tkazgichlarda ishlatiladi."),
                    'Sb' => __("Mo'rt kumushrang: qo'rg'oshinni qattiqlashtiradi."),
                    'Bi' => __("Pushti tovlanadigan og'ir metall."),
                ],
            ],
            'data' => ['mode' => 'group', 'elements' => ['N', 'P', 'As', 'Sb', 'Bi']],
            'theory' => __("V A guruhda tashqi qobiqda 5 elektron (ns²np³) bor. Oksidlanish darajalari −3, +3, +5. Azot va fosfor nometall, mishyak va surma yarimmetall, vismut metall: bitta guruhda xossa to'liq o'zgaradi."),
            'formula' => null,
            'tasks' => [__('Azotning yakka elektronlari nechta?'), __('NH₃ va PH₃ ning qaysi biri kuchliroq asos?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function carbonGroup(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::choice('element', __('Element'), ['C' => 'C', 'Si' => 'Si', 'Ge' => 'Ge', 'Sn' => 'Sn', 'Pb' => 'Pb'], 'C'),
                self::choice('property', __('Solishtirish'), ['radius' => __('Atom radiusi'), 'negativity' => __('Elektrmanfiylik'), 'melting' => __('Suyuqlanish harorati')], 'radius'),
            ],
            'readouts' => [
                'shells' => __('Elektron qobiqlari'),
                'radius' => __('Atom radiusi'),
                'negativity' => __('Elektrmanfiylik'),
                'melting' => __('Suyuqlanish harorati'),
            ],
            'labels' => [
                'names' => ['C' => __('Uglerod'), 'Si' => __('Kremniy'), 'Ge' => __('Germaniy'), 'Sn' => __('Qalay'), 'Pb' => __("Qo'rg'oshin")],
                'notes' => [
                    'C' => __('Olmos va grafit, hayotning asosi.'),
                    'Si' => __('Qum va chiplar elementi.'),
                    'Ge' => __("Mendeleyev oldindan aytgan yarimo'tkazgich."),
                    'Sn' => __('Yumshoq metall: kavsharlash va konserva qutilari uchun.'),
                    'Pb' => __("Og'ir, yumshoq, zaharli: akkumulyatorlarda."),
                ],
            ],
            'data' => ['mode' => 'group', 'elements' => ['C', 'Si', 'Ge', 'Sn', 'Pb']],
            'theory' => __("IV A guruh atomlarida 4 ta tashqi elektron bor: ularni berishi ham, olishi ham mumkin. Darajalari −4, +2, +4. Pastga metallik kuchayadi: uglerod va kremniy nometall, germaniy yarimo'tkazgich, qalay va qo'rg'oshin metall."),
            'formula' => null,
            'tasks' => [__('Suyuqlanish harorati nega pastga keskin kamayadi?'), __("Uglerod nega eng ko'p birikma hosil qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function alkalineEarthGroup(): array
    {
        return [
            'engine' => 'elements',
            'controls' => [
                self::choice('element', __('Element'), ['Be' => 'Be', 'Mg' => 'Mg', 'Ca' => 'Ca', 'Sr' => 'Sr', 'Ba' => 'Ba'], 'Be'),
                self::choice('property', __('Solishtirish'), ['radius' => __('Atom radiusi'), 'negativity' => __('Elektrmanfiylik'), 'melting' => __('Suyuqlanish harorati')], 'radius'),
            ],
            'readouts' => [
                'shells' => __('Elektron qobiqlari'),
                'radius' => __('Atom radiusi'),
                'negativity' => __('Elektrmanfiylik'),
                'melting' => __('Suyuqlanish harorati'),
            ],
            'labels' => [
                'names' => ['Be' => __('Berilliy'), 'Mg' => __('Magniy'), 'Ca' => __('Kalsiy'), 'Sr' => __('Stronsiy'), 'Ba' => __('Bariy')],
                'notes' => [
                    'Be' => __('Yengil va mustahkam, birikmalari zaharli.'),
                    'Mg' => __('Xlorofill markazida turadi.'),
                    'Ca' => __("Suyak va ohakda bor. Alangasi g'isht-qizil."),
                    'Sr' => __('Mushaklarga qizil rang beradi.'),
                    'Ba' => __('Alangasi yashil. Sulfati rentgen tekshiruvida ichiladi.'),
                ],
            ],
            'data' => ['mode' => 'group', 'elements' => ['Be', 'Mg', 'Ca', 'Sr', 'Ba']],
            'theory' => __('II A guruh metallarida 2 ta tashqi elektron bor, darajasi +2. Pastga radius ortib, elektron oson uziladi: berilliy suv bilan reaksiyaga kirishmaydi, bariy esa shiddatli kirishadi. Berilliy gidroksidi amfoter, qolganlariniki asosli.'),
            'formula' => null,
            'tasks' => [__('Kalsiy va magniyning suv bilan reaksiyasini solishtiring.'), __("Alanga rangi bo'yicha Ca, Sr, Ba ni qanday ajratamiz?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function electronBalance(): array
    {
        return [
            'engine' => 'balance',
            'controls' => [
                self::choice('example', __('Misol'), ['al' => 'Al + O₂', 'nh3' => 'NH₃ + O₂', 'cu' => 'Cu + HNO₃'], 'al'),
                self::range('step', __('Qadam'), 1, 4, 1, 1, ''),
                self::button('next', __('Keyingi qadam')),
            ],
            'readouts' => ['reducer' => __('Qaytaruvchi'), 'oxidizer' => __('Oksidlovchi'), 'electrons' => __('Umumiy elektronlar')],
            'labels' => [
                'step' => __('Qadam'),
                'gives' => __('elektron beradi'),
                'takes' => __('elektron oladi'),
                'notes' => [
                    'al' => [
                        __("Alyuminiy 0 dan +3 ga, kislorod 0 dan −2 ga o'tadi."),
                        __('Alyuminiy 3 elektron beradi: qaytaruvchi.'),
                        __('Kislorod molekulasi 4 elektron oladi: oksidlovchi.'),
                        __('Umumiy karrali 12: alyuminiyga 4, kislorodga 3.'),
                    ],
                    'nh3' => [
                        __("Azot −3 dan +2 ga, kislorod 0 dan −2 ga o'tadi."),
                        __('Azot 5 elektron beradi.'),
                        __('Kislorod molekulasi 4 elektron oladi.'),
                        __('Umumiy karrali 20: ammiakka 4, kislorodga 5.'),
                    ],
                    'cu' => [
                        __("Mis 0 dan +2 ga, azot +5 dan +4 ga o'tadi."),
                        __('Mis 2 elektron beradi.'),
                        __('Azot 1 elektron oladi.'),
                        __("NO₂ ga 2 qo'yiladi; yana 2 HNO₃ tuz hosil qilishga ketadi, jami 4."),
                    ],
                ],
            ],
            'data' => [
                'examples' => [
                    'al' => ['lines' => ['Al + O2 → Al2O3', 'Al^0 − 3e^- → Al^+3', 'O2^0 + 4e^- → 2O^-2', '4Al + 3O2 → 2Al2O3'], 'from' => 'Al', 'to' => 'O2', 'electrons' => 12],
                    'nh3' => [
                        'lines' => ['NH3 + O2 → NO + H2O', 'N^-3 − 5e^- → N^+2', 'O2^0 + 4e^- → 2O^-2', '4NH3 + 5O2 → 4NO + 6H2O'],
                        'from' => 'NH3',
                        'to' => 'O2',
                        'electrons' => 20,
                    ],
                    'cu' => [
                        'lines' => ['Cu + HNO3 → Cu(NO3)2 + NO2 + H2O', 'Cu^0 − 2e^- → Cu^+2', 'N^+5 + 1e^- → N^+4', 'Cu + 4HNO3 → Cu(NO3)2 + 2NO2 + 2H2O'],
                        'from' => 'Cu',
                        'to' => 'HNO3',
                        'electrons' => 2,
                    ],
                ],
            ],
            'theory' => __("Usul: 1) darajalarni qo'yib, o'zgargan elementlarni topamiz; 2) elektron tenglamalarini yozamiz; 3) eng kichik umumiy karrali orqali ko'paytuvchilarni topamiz; 4) ularni tenglamaga koeffitsient qilib qo'yamiz va qolganini tenglaymiz."),
            'formula' => null,
            'tasks' => [__('Qaytaruvchi va oksidlovchini har misolda ayting.'), __("Koeffitsientlarni birinchi qadamdan keyin o'zingiz topib ko'ring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function halfReactions(): array
    {
        return [
            'engine' => 'balance',
            'controls' => [
                self::choice('example', __('Muhit'), ['acid' => __('Kislotali muhitda'), 'neutral' => __('Neytral muhitda'), 'alkali' => __('Ishqoriy muhitda')], 'acid'),
                self::range('step', __('Qadam'), 1, 4, 1, 1, ''),
                self::button('next', __('Keyingi qadam')),
            ],
            'readouts' => ['reducer' => __('Qaytaruvchi'), 'oxidizer' => __('Oksidlovchi'), 'electrons' => __('Umumiy elektronlar')],
            'labels' => [
                'step' => __('Qadam'),
                'gives' => __('elektron beradi'),
                'takes' => __('elektron oladi'),
                'notes' => [
                    'acid' => [
                        __('Permanganat ioni sulfitni oksidlaydi.'),
                        __('Mn⁺⁷ → Mn⁺²: binafsha eritma rangsizlanadi.'),
                        __('Sulfit suvdan kislorod olib sulfatga aylanadi.'),
                        __("2 va 5 ga ko'paytirib qo'shamiz, ortiqcha H⁺ va suv qisqaradi."),
                    ],
                    'neutral' => [
                        __("Muhitda ortiqcha H⁺ ham, OH⁻ ham yo'q."),
                        __("Mn⁺⁷ → Mn⁺⁴: qo'ng'ir MnO₂ cho'kadi."),
                        __('Sulfit ikki elektron beradi.'),
                        __("Ko'paytuvchilar 2 va 3."),
                    ],
                    'alkali' => [
                        __('Kuchli ishqoriy muhit.'),
                        __("Mn⁺⁷ → Mn⁺⁶: yashil manganat hosil bo'ladi."),
                        __('Sulfit OH⁻ dan kislorod oladi.'),
                        __("Ko'paytuvchilar 2 va 1."),
                    ],
                ],
            ],
            'data' => [
                'examples' => [
                    'acid' => [
                        'lines' => [
                            'MnO4^- + SO3^2- + H^+ → …',
                            'MnO4^- + 8H^+ + 5e^- → Mn^2+ + 4H2O',
                            'SO3^2- + H2O − 2e^- → SO4^2- + 2H^+',
                            '2MnO4^- + 5SO3^2- + 6H^+ → 2Mn^2+ + 5SO4^2- + 3H2O',
                        ],
                        'from' => 'SO3^2-',
                        'to' => 'MnO4^-',
                        'electrons' => 10,
                    ],
                    'neutral' => [
                        'lines' => [
                            'MnO4^- + SO3^2- + H2O → …',
                            'MnO4^- + 2H2O + 3e^- → MnO2 + 4OH^-',
                            'SO3^2- + 2OH^- − 2e^- → SO4^2- + H2O',
                            '2MnO4^- + 3SO3^2- + H2O → 2MnO2 + 3SO4^2- + 2OH^-',
                        ],
                        'from' => 'SO3^2-',
                        'to' => 'MnO4^-',
                        'electrons' => 6,
                    ],
                    'alkali' => [
                        'lines' => [
                            'MnO4^- + SO3^2- + OH^- → …',
                            'MnO4^- + 1e^- → MnO4^2-',
                            'SO3^2- + 2OH^- − 2e^- → SO4^2- + H2O',
                            '2MnO4^- + SO3^2- + 2OH^- → 2MnO4^2- + SO4^2- + H2O',
                        ],
                        'from' => 'SO3^2-',
                        'to' => 'MnO4^-',
                        'electrons' => 2,
                    ],
                ],
            ],
            'theory' => __("Eritmadagi haqiqiy ionlar yoziladi. Kislotali muhitda ortiqcha kislorod H⁺ bilan suvga bog'lanadi, ishqoriy va neytral muhitda suv OH⁻ hosil qiladi. Zaryadlar elektronlar bilan tenglanadi, so'ng yarim reaksiyalar qo'shiladi."),
            'formula' => null,
            'tasks' => [__("Permanganatning rangi kislotali muhitda nega yo'qoladi?"), __("Oxirgi tenglamada zaryadlar yig'indisini tekshiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function heatEffect(): array
    {
        return [
            'engine' => 'energy',
            'controls' => [
                self::choice('reaction', __('Reaksiya'), ['methane' => __('Metan yonishi'), 'water' => __("Suv hosil bo'lishi"), 'lime' => __('Ohaktosh parchalanishi'), 'no' => __('Azot va kislorod')], 'methane'),
            ],
            'readouts' => ['heat' => 'ΔH', 'kind' => __('Turi'), 'barrier' => __('Aktivlanish energiyasi')],
            'labels' => [
                'exo' => __('Ekzotermik: issiqlik chiqadi'),
                'endo' => __('Endotermik: issiqlik yutiladi'),
                'path' => __("reaksiya yo'li"),
                'notes' => [
                    'methane' => __('CH₄ + 2O₂ → CO₂ + 2H₂O + 890 kJ: gaz plitasi alangasi.'),
                    'water' => __('2H₂ + O₂ → 2H₂O + 572 kJ: raketa dvigateli.'),
                    'lime' => __('CaCO₃ → CaO + CO₂ − 178 kJ: pech doim qizdirib turiladi.'),
                    'no' => __('N₂ + O₂ → 2NO − 181 kJ: faqat chaqmoq haroratida.'),
                ],
            ],
            'data' => [
                'reactions' => [
                    'methane' => ['heat' => -890, 'barrier' => 240],
                    'water' => ['heat' => -572, 'barrier' => 180],
                    'lime' => ['heat' => 178, 'barrier' => 230],
                    'no' => ['heat' => 181, 'barrier' => 320],
                ],
            ],
            'theory' => __("Reaksiyada eski bog'lar uzilib (energiya sarflanadi), yangilari hosil bo'ladi (energiya chiqadi). Mahsulot energiyasi past bo'lsa issiqlik ajraladi: ekzotermik, ΔH < 0. Yuqori bo'lsa yutiladi: endotermik, ΔH > 0."),
            'formula' => __('ΔH = H(mahsulot) − H(reagent)'),
            'tasks' => [__('Yonish reaksiyalari nega gugurt chaqilmaguncha boshlanmaydi?'), __('Endotermik misolda mahsulot qayerda turibdi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function catalysis(): array
    {
        return [
            'engine' => 'energy',
            'controls' => [
                self::choice('reaction', __('Reaksiya'), ['peroxide' => __('H₂O₂ parchalanishi'), 'ammonia' => __('Ammiak sintezi'), 'so2' => __('SO₂ oksidlanishi')], 'peroxide'),
                self::toggle('catalyst', __('Katalizator'), true),
            ],
            'readouts' => ['heat' => 'ΔH', 'kind' => __('Turi'), 'barrier' => __('Aktivlanish energiyasi')],
            'labels' => [
                'exo' => __('Ekzotermik: issiqlik chiqadi'),
                'endo' => __('Endotermik: issiqlik yutiladi'),
                'path' => __("reaksiya yo'li"),
                'notes' => [
                    'peroxide' => __("Katalaza fermenti to'siqni 75 dan 23 kJ/mol ga tushiradi: yarada peroksid ko'piradi."),
                    'ammonia' => __('Qattiq temir sirtida: geterogen kataliz.'),
                    'so2' => __('V₂O₅ — geterogen, NO — gomogen katalizator.'),
                ],
            ],
            'data' => [
                'reactions' => [
                    'peroxide' => ['heat' => -196, 'barrier' => 75, 'eased' => 23],
                    'ammonia' => ['heat' => -92, 'barrier' => 335, 'eased' => 165],
                    'so2' => ['heat' => -197, 'barrier' => 250, 'eased' => 90],
                ],
            ],
            'theory' => __("Katalizator reaksiyani aktivlanish energiyasi kichik boshqa yo'ldan olib boradi, issiqlik effekti va muvozanat o'zgarmaydi. Gomogen katalizda u reagentlar bilan bir fazada, geterogenda boshqa fazada (qattiq sirt). Ferment — tirik organizm katalizatori. Ingibitor reaksiyani sekinlashtiradi."),
            'formula' => null,
            'tasks' => [__("Katalizator bilan ΔH o'zgardimi?"), __('Avtomobilning katalitik neytrallagichi nima qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function rubber(): array
    {
        return [
            'engine' => 'polymers',
            'controls' => [
                self::range('sulfur', __('Oltingugurt'), 0, 45, 1, 5, '%'),
                self::range('pull', __("Rezinani cho'zish"), 0, 100, 1, 40, '%'),
            ],
            'readouts' => ['stretch' => __("Zanjir cho'zilishi"), 'state' => __('Hozirgi holati')],
            'labels' => [
                'title' => __('Kauchuk zanjirlari'),
                'states' => [
                    'slip' => __('zanjirlar sirpanib uzildi'),
                    'hard' => __('ebonit: qattiq'),
                    'raw' => __('xom kauchuk: yopishqoq'),
                    'elastic' => __('rezina: elastik'),
                ],
                'notes' => [
                    'slip' => __("Ko'priklar kam: zanjirlar bir-biridan sirpanib, qaytib joyiga kelmaydi."),
                    'raw' => __("Ko'prik yo'q: issiqda yopishqoq, sovuqda mo'rt."),
                    'elastic' => __("Oltingugurt ko'priklari zanjirlarni joyiga qaytaradi."),
                ],
            ],
            'data' => ['mode' => 'rubber'],
            'theory' => __("Tabiiy kauchuk — sis-poliizopren, geveya daraxti shirasidan olinadi. Uni oltingugurt bilan qizdirsak (vulkanizatsiya), zanjirlar orasida −S−S− ko'priklar hosil bo'ladi va elastik rezina olinadi. 30% dan ortiq oltingugurt qattiq ebonit beradi."),
            'formula' => null,
            'tasks' => [__("Oltingugurtsiz kauchukni torting: nima bo'ladi?"), __('Shina uchun qaysi miqdor mos?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fibers(): array
    {
        return [
            'engine' => 'polymers',
            'controls' => [
                self::choice('kind', __('Tola'), ['cotton' => __('Paxta'), 'viscose' => __('Viskoza'), 'nylon' => __('Kapron'), 'lavsan' => __('Lavsan')], 'nylon'),
                self::range('pull', __('Tolani tortish'), 0, 100, 1, 60, '%'),
            ],
            'readouts' => ['strength' => __('Mustahkamligi'), 'origin' => __('Kelib chiqishi')],
            'labels' => [
                'origins' => ['cotton' => __('tabiiy'), 'viscose' => __("sun'iy"), 'nylon' => __('sintetik'), 'lavsan' => __('sintetik')],
                'notes' => [
                    'cotton' => __("Sellyuloza: OH guruhlari ko'p, namni yaxshi shimadi."),
                    'viscose' => __("Yog'och sellyulozasi eritilib, qayta tola qilinadi: yumshoq, ho'lda bo'shashadi."),
                    'nylon' => __("Poliamid: −CO−NH− guruhlari orasida vodorod bog'lar. Arqon va parashyutlar uchun."),
                    'lavsan' => __("Poliefir: g'ijimlanmaydi, PET idishlar ham shundan."),
                ],
            ],
            'data' => [
                'mode' => 'fiber',
                'options' => [
                    'cotton' => ['cross' => 14, 'strength' => 450],
                    'viscose' => ['cross' => 8, 'strength' => 300],
                    'nylon' => ['cross' => 18, 'strength' => 800],
                    'lavsan' => ['cross' => 5, 'strength' => 900],
                ],
            ],
            'theory' => __("Tola uzun, chiziqli zanjirlardan iborat. Tabiiy (paxta, ipak, jun), sun'iy (viskoza — qayta ishlangan sellyuloza) va sintetik (kapron, lavsan) tolalar bor. Cho'zilganda zanjirlar parallel turadi va vodorod bog'lar ko'payadi."),
            'formula' => null,
            'tasks' => [__('Qaysi tola eng mustahkam?'), __('Paxta namni nega yaxshi shimadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function plastics(): array
    {
        return [
            'engine' => 'polymers',
            'controls' => [
                self::choice('kind', __('Plastmassa'), ['pe' => __('Polietilen'), 'pvc' => __('PVX'), 'ps' => __('Polistirol'), 'bakelite' => __('Fenol-formaldegid')], 'pe'),
                self::range('temperature', __('Harorat'), 20, 350, 5, 20, '°C'),
            ],
            'readouts' => ['state' => __('Hozirgi holati'), 'soft' => __('Yumshash harorati')],
            'labels' => [
                'states' => [
                    'burnt' => __('parchalandi'),
                    'solid' => __('qattiq holda'),
                    'melt' => __('suyuqlanib oqdi'),
                    'soft' => __('yumshadi'),
                    'never' => __('yumshamaydi'),
                ],
                'notes' => [
                    'pe' => __("Paket, idish va quvurlar. Zanjirlari bir-biriga bog'lanmagan."),
                    'pvc' => __('Deraza romlari va linoleum. Yonganda zaharli HCl chiqaradi.'),
                    'ps' => __('Penoplast va bir martalik idish.'),
                    'bakelite' => __("Rozetka va qozon dastalari: to'rsimon tuzilish issiqqa chidamli."),
                ],
            ],
            'data' => [
                'mode' => 'heat',
                'options' => [
                    'pe' => ['soft' => 110, 'burn' => 340, 'set' => false],
                    'pvc' => ['soft' => 85, 'burn' => 220, 'set' => false],
                    'ps' => ['soft' => 100, 'burn' => 320, 'set' => false],
                    'bakelite' => ['soft' => 400, 'burn' => 330, 'set' => true],
                ],
            ],
            'theory' => __("Termoplastik plastmassalar (polietilen, PVX, polistirol) qizdirilganda yumshaydi va qayta qolipga solinadi. Termoreaktivlar (fenol-formaldegid) bir marta qotadi, zanjirlari to'r bo'lib bog'langani uchun qayta erimaydi. Plastik chiqindini saralash va qayta ishlash zarur."),
            'formula' => null,
            'tasks' => [__('Rozetka va dasta qaysi plastmassadan qilinadi? Nega?'), __('Polietilen paket tabiatda qancha yil turadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function polysaccharides(): array
    {
        return [
            'engine' => 'polymers',
            'controls' => [
                self::choice('kind', __('Polisaxarid'), ['amylose' => __('Amiloza (kraxmal)'), 'amylopectin' => __('Amilopektin (kraxmal)'), 'cellulose' => __('Sellyuloza')], 'amylose'),
                self::toggle('iodine', __('Yod tomizish'), false),
            ],
            'readouts' => ['shape' => __('Zanjir shakli'), 'iodine' => __('Yod bilan')],
            'labels' => [
                'shapes' => ['amylose' => __('spiral'), 'amylopectin' => __('shoxlangan'), 'cellulose' => __('tekis tola')],
                'none' => __("rang o'zgarmaydi"),
                'blue' => __("to'q ko'k"),
                'violet' => __("qizg'ish-binafsha"),
                'notes' => [
                    'amylose' => __("Kraxmalning 20–30% i: yod spiral ichiga kirib ko'karadi."),
                    'amylopectin' => __('Kraxmalning 70–80% i: har 25 ta glukozada shox chiqadi.'),
                    'cellulose' => __("Yonma-yon zanjirlar vodorod bog'lar bilan ushlanadi: paxta va yog'och."),
                ],
            ],
            'data' => ['mode' => 'starch'],
            'theory' => __("Kraxmal α-glukoza, sellyuloza β-glukoza qoldiqlaridan tuzilgan. Amiloza spiralga o'raladi va yodni ichiga olib ko'karadi, amilopektin shoxlangan. Sellyuloza zanjirlari tekis, vodorod bog'lar bilan mustahkam tolaga yig'iladi, shuning uchun odam uni hazm qila olmaydi."),
            'formula' => '(C₆H₁₀O₅)ₙ',
            'tasks' => [__("Kartoshka va paxtaga yod tomizsak nima bo'ladi?"), __("Kraxmal gidrolizlanganda nima hosil bo'ladi?")],
        ];
    }
}
