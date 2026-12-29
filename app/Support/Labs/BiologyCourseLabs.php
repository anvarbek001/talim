<?php

namespace App\Support\Labs;

/**
 * 5–11-sinf biologiya darsligidagi organizm, jarayon va ekologik hodisalarga oid laboratoriyalar.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait BiologyCourseLabs
{
    /**
     * @return Lab
     */
    private static function biologyBranches(): array
    {
        return [
            'controls' => [
                self::choice('branch', __("Biologiya tarmog'i"), [
                    'general' => __('Biologiya'),
                    'botany' => __('Botanika'),
                    'zoology' => __('Zoologiya'),
                    'human' => __('Odam anatomiyasi'),
                    'ecology' => __('Ekologiya'),
                ], 'general'),
            ],
            'readouts' => ['studies' => __('Tanlangan tarmoq'), 'now' => __("Hozir ko'rsatilmoqda")],
            'labels' => [
                'centre' => ['general' => '🌍', 'botany' => '🌳', 'zoology' => '🐾', 'human' => '🧍', 'ecology' => '🔗'],
                'fields' => [
                    'general' => [
                        ['🌱', __("O'simliklar"), __("Botanika o'rganadi.")],
                        ['🦊', __('Hayvonlar'), __("Zoologiya o'rganadi.")],
                        ['🍄', __("Zamburug'lar"), __("Mikologiya o'rganadi.")],
                        ['🦠', __('Mikroblar'), __("Mikrobiologiya o'rganadi.")],
                        ['🧬', __('Irsiyat'), __("Genetika o'rganadi.")],
                        ['🧠', __('Odam'), __("Anatomiya va fiziologiya o'rganadi.")],
                    ],
                    'botany' => [
                        ['🍃', __("O'simlik tuzilishi"), __("Ildiz, poya, barg, gul va to'qimalar.")],
                        ['☀️', __("O'simlik hayoti"), __("Fotosintez, suv shimish, o'sish.")],
                        ['🗂️', __("O'simliklar tasnifi"), __('350 mingdan ortiq tur guruhlarga ajratiladi.')],
                        ['🌾', __('Ekinlar'), __("Bug'doy, paxta, meva va sabzavotlar.")],
                        ['🛡️', __("O'simliklarni asrash"), __('Kamayib ketgan turlarni saqlash.')],
                    ],
                    'zoology' => [
                        ['🐞', __('Hasharotlar'), __("Entomologiya: eng ko'p turli guruh.")],
                        ['🐟', __('Baliqlar'), __("Ixtiologiya o'rganadi.")],
                        ['🦎', __('Amfibiya va reptiliyalar'), __("Gerpetologiya o'rganadi.")],
                        ['🦅', __('Qushlar'), __("Ornitologiya o'rganadi.")],
                        ['🐆', __('Sutemizuvchilar'), __("Teriologiya o'rganadi.")],
                        ['👀', __('Xulq-atvor'), __("Etologiya o'rganadi.")],
                    ],
                    'human' => [
                        ['🦴', __("A'zolar tuzilishi"), __("Anatomiya: a'zo qayerda va qanday tuzilgan.")],
                        ['❤️', __("A'zolar ishi"), __("Fiziologiya: yurak qanday uradi, o'pka qanday ishlaydi.")],
                        ['🧼', __('Salomatlikni asrash'), __("Gigiyena: sog'lom yashash qoidalari.")],
                        ['🩺', __('Kasallikni davolash'), __('Tibbiyot shu bilimlarga tayanadi.')],
                    ],
                    'ecology' => [
                        ['🐇', __('Organizm va muhit'), __("Autekologiya: yorug'lik, issiqlik, namlik ta'siri.")],
                        ['🐑', __('Populyatsiyalar'), __("Demekologiya: tur sonining o'zgarishi.")],
                        ['🕸️', __('Jamoalar'), __("Sinekologiya: turlar orasidagi bog'lanish.")],
                        ['📡', __('Tadqiqot usullari'), __("Kuzatish, tajriba, modellashtirish, sun'iy yo'ldosh.")],
                        ['🌐', __('Biosfera'), __("Global ekologiya butun sayyorani o'rganadi.")],
                    ],
                ],
            ],
            'theory' => __("Biologiya — tirik tabiat haqidagi fan (yunoncha bios — hayot, logos — ta'limot). Botanika o'simliklarni, zoologiya hayvonlarni, anatomiya va fiziologiya odam organizmini, ekologiya organizmlar bilan muhit bog'lanishini o'rganadi."),
            'formula' => null,
            'tasks' => [__('Shifokorga qaysi tarmoqlar kerak?'), __('Agronom qaysi tarmoqqa tayanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function lifeSigns(): array
    {
        return [
            'controls' => [
                self::choice('sign', __('Tiriklik belgisi'), [
                    'feed' => __('Oziqlanish'),
                    'breathe' => __('Nafas olishi'),
                    'grow' => __("O'sish"),
                    'move' => __('Harakatlanish'),
                    'respond' => __("Ta'sirlanish"),
                    'reproduce' => __("Ko'payish"),
                ], 'grow'),
            ],
            'readouts' => ['plant' => __("O'simlikda"), 'animal' => __('Hayvonda'), 'thing' => __('Toshda')],
            'labels' => [
                'thing' => '🪨',
                'cases' => [
                    'feed' => [__("suv, tuz va yorug'lik"), __('tayyor ozuqa'), __('oziqlanmaydi')],
                    'breathe' => [__('O₂ oladi, CO₂ chiqaradi'), __("o'pka bilan"), __('nafas olmaydi')],
                    'grow' => [__("umr bo'yi"), __("ma'lum yoshgacha"), __("o'zi o'smaydi")],
                    'move' => [__('sekin, joyida'), __('faol, joyini almashtiradi'), __('faqat turtilsa')],
                    'respond' => [__("yorug'likka egiladi"), __('xavfdan sakraydi'), __('javob bermaydi')],
                    'reproduce' => [__("urug' bilan"), __("bola tug'adi"), __("ko'paymaydi")],
                ],
                'notes' => [
                    'feed' => __("O'simlik ozuqani o'zi tayyorlaydi, hayvon tayyorini yeydi."),
                    'breathe' => __('Nafas olishda ozuqadan energiya ajraladi.'),
                    'grow' => __("Organizm yangi hujayralar hisobiga o'sadi."),
                    'move' => __('Gulning ochilishi ham harakat.'),
                    'respond' => __("Muhit o'zgarsa, tirik organizm javob beradi."),
                    'reproduce' => __("Ko'payish tufayli tur saqlanib qoladi."),
                ],
            ],
            'theory' => __("Tirik organizmlar oziqlanadi, nafas oladi, o'sadi, harakatlanadi, ta'sirga javob beradi va ko'payadi. Jonsiz jismda bu belgilarning hammasi birga uchramaydi."),
            'formula' => null,
            'tasks' => [__("Olov ham o'sadi va «ovqat yeydi». U tirikmi?"), __("O'simlik harakatini qanday sezish mumkin?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function earthShells(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Qaysi joydan'), ['land' => __('Quruqlik'), 'sea' => __('Okean')], 'land'),
                self::range('height', __('Balandlik yoki chuqurlik'), -12, 50, 1, 3, __('km')),
            ],
            'readouts' => ['shell' => __("Yerning qobig'i"), 'heat' => __('Harorat taxminan'), 'life' => __('Hayot bormi')],
            'labels' => [
                'bio' => __('Biosfera'),
                'yes' => __('ha, biosfera ichida'),
                'no' => __("doimiy hayot yo'q"),
                'shells' => ['air' => __('atmosfera'), 'surface' => __('Yerning yuzasi'), 'water' => __('gidrosfera'), 'rock' => __('litosfera')],
                'notes' => [
                    'air' => __('Pastki qatlamda qushlar, balandroqda spora va bakteriyalar uchraydi.'),
                    'surface' => __("Uch qobiq uchrashadigan joyda hayot eng ko'p."),
                    'water' => __('Okeanning eng tubida ham hayvonlar bor.'),
                    'rock' => __('Chuqurda faqat bakteriyalar yashaydi.'),
                    'dead' => __("Bu yerda harorat, bosim yoki ultrabinafsha nur hayotga yo'l qo'ymaydi."),
                ],
            ],
            'theory' => __("Litosfera — qattiq qobiq, gidrosfera — suv, atmosfera — havo qobig'i. Biosfera shu uchtasining hayot bor qismi: atmosferada ozon qatlamigacha (≈ 20 km), okeanda eng tubigacha (≈ 11 km), quruqlikda 3–4 km chuqurlikkacha."),
            'formula' => null,
            'tasks' => [__('Nega biosferaning yuqori chegarasi ozon qatlami?'), __('Quruqlikda hayotni pastda nima cheklaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantOrgans(): array
    {
        return [
            'controls' => [
                self::choice('organ', __("O'simlik organi"), ['root' => __('Ildiz'), 'stem' => __('Poya'), 'leaf' => __('Barg'), 'flower' => __('Gul'), 'fruit' => __('Meva'), 'seed' => __("Urug'")], 'root'),
            ],
            'readouts' => ['organ' => __('Tanlangan organ'), 'group' => __('Organ guruhi'), 'work' => __('Bajaradigan vazifasi')],
            'labels' => [
                'vegetative' => __('vegetativ'),
                'generative' => __('generativ'),
                'work' => [
                    'root' => __('suv va tuz shimadi'),
                    'stem' => __("tashiydi, ko'tarib turadi"),
                    'leaf' => __('shakar tayyorlaydi'),
                    'flower' => __('changlanadi'),
                    'fruit' => __("urug'ni asraydi"),
                    'seed' => __("yangi o'simlik beradi"),
                ],
                'notes' => [
                    'root' => __("Ko'k nuqtalar — yuqoriga chiqayotgan suv."),
                    'stem' => __("Suv yog'och naylari, shakar esa lub naylari bo'ylab yuradi."),
                    'leaf' => __('Fotosintez yashil hujayralarda boradi.'),
                    'flower' => __('Rangi va hidi hasharotlarni jalb qiladi.'),
                    'fruit' => __("Meva gulning tugunchasidan hosil bo'ladi."),
                    'seed' => __('Ichida murtak va ozuqa zaxirasi bor.'),
                ],
            ],
            'theory' => __("Ildiz, poya va barg — vegetativ organlar, ular o'simlikni oziqlantiradi. Gul, meva va urug' — generativ organlar, ular ko'payish uchun xizmat qiladi."),
            'formula' => null,
            'tasks' => [__('Sabzi, karam va pomidorning qaysi organini yeymiz?'), __("Barglari yulingan o'simlik nega so'liydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function animalKingdom(): array
    {
        return [
            'controls' => [
                self::choice('example', __('Hayvonni tanlang'), [
                    'ant' => __('Chumoli'),
                    'spider' => __("O'rgimchak"),
                    'snail' => __('Shilliqqurt'),
                    'worm' => __("Yomg'ir chuvalchangi"),
                    'carp' => __("Zog'ora baliq"),
                    'frog' => __('Baqa'),
                    'turtle' => __('Toshbaqa'),
                    'eagle' => __('Burgut'),
                    'whale' => __('Kit'),
                ], 'ant'),
            ],
            'readouts' => ['spine' => __("Umurtqa pog'onasi"), 'group' => __('Hayvon guruhi'), 'sign' => __('Asosiy belgisi')],
            'labels' => [
                'question' => __("Umurtqa pog'onasi bormi?"),
                'has' => __('mavjud'),
                'lacks' => __("yo'q"),
                'sides' => ['no' => __('Umurtqasizlar'), 'yes' => __('Umurtqalilar')],
                'groups' => [
                    'no' => [__("Bo'g'imoyoqlilar"), __('Mollyuskalar'), __('Chuvalchanglar')],
                    'yes' => [__('Baliqlar'), __('Amfibiyalar'), __('Reptiliyalar'), __('Qushlar'), __('Sutemizuvchilar')],
                ],
                'signs' => [
                    'no' => [__("bo'g'imli oyoqlar"), __("yumshoq tana, chig'anoq"), __("cho'zinchoq, oyoqsiz tana")],
                    'yes' => [__('jabra va suzgich'), __('nam teri, ikki muhit'), __('quruq tangachali teri'), __('pat va qanot'), __('sut va jun')],
                ],
                'notes' => [
                    'ant' => __('Uch juft oyoq — hasharot belgisi.'),
                    'spider' => __("To'rt juft oyoq: hasharot emas, o'rgimchaksimon."),
                    'snail' => __("Tanasi yumshoq, chig'anog'i bor."),
                    'worm' => __("Tanasi halqalardan iborat, oyoqlari yo'q."),
                    'carp' => __('Jabra bilan nafas oladi, suzgichlari bor.'),
                    'frog' => __('Suvda ham, quruqlikda ham yashaydi.'),
                    'turtle' => __('Quruq terisi tangacha yoki kosa bilan qoplangan.'),
                    'eagle' => __('Pat va qanot faqat qushlarda bor.'),
                    'whale' => __("O'pka bilan nafas oladi va bolasini sut bilan boqadi."),
                ],
            ],
            'data' => [
                'animals' => [
                    'ant' => ['🐜', 'no', 0],
                    'spider' => ['🕷️', 'no', 0],
                    'snail' => ['🐌', 'no', 1],
                    'worm' => ['🪱', 'no', 2],
                    'carp' => ['🐟', 'yes', 0],
                    'frog' => ['🐸', 'yes', 1],
                    'turtle' => ['🐢', 'yes', 2],
                    'eagle' => ['🦅', 'yes', 3],
                    'whale' => ['🐋', 'yes', 4],
                ],
                'icons' => ['no' => ['🦐', '🐚', '〰️'], 'yes' => ['🐠', '🐸', '🦎', '🐦', '🐎']],
            ],
            'theory' => __("Hayvonlar umurtqasizlar va umurtqalilarga bo'linadi. Umurtqalilarda ichki skelet va umurtqa pog'onasi bor: baliqlar, amfibiyalar, reptiliyalar, qushlar, sutemizuvchilar. Turlarning 95 % dan ortig'i umurtqasizlardir."),
            'formula' => null,
            'tasks' => [__('Kit nega baliq emas?'), __("O'rgimchak hasharotmi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function redBook(): array
    {
        return [
            'controls' => [
                self::choice('species', __('Qizil kitobdagi tur'), [
                    'leopard' => __('Qor qoploni'),
                    'deer' => __("Buxoro bug'usi"),
                    'turtle' => __("O'rta Osiyo toshbaqasi"),
                    'bird' => __('Oq laylak'),
                    'tulip' => __('Greyg lolasi'),
                ], 'leopard'),
                self::range('harm', __("Ov va yig'ib olish"), 0, 100, 5, 55, '%'),
                self::range('guard', __("Qo'riqlanadigan hudud"), 0, 100, 5, 30, '%'),
                self::button('restart', __('Boshidan kuzatish')),
            ],
            'readouts' => ['name' => __('Kuzatilayotgan tur'), 'count' => __('Turning soni'), 'status' => __('Turning holati')],
            'labels' => [
                'reserve' => __("qo'riqxona"),
                'threat' => '🪓',
                'status' => [__("yo'qolib ketdi"), __("yo'qolish arafasida"), __('kamayib bormoqda'), __('tiklanmoqda')],
                'species' => [
                    'leopard' => ['🐆', __('Qor qoploni'), __("Tyanshan va Hisor tog'larida yashaydi, juda kam qolgan.")],
                    'deer' => ['🦌', __("Buxoro bug'usi"), __("Amudaryo to'qaylarida qo'riqxona tufayli tiklandi.")],
                    'turtle' => ['🐢', __("O'rta Osiyo toshbaqasi"), __("Cho'llarda yashaydi, sekin ko'payadi.")],
                    'bird' => ['🦩', __('Oq laylak'), __('Suv havzalari yonida uya quradi.')],
                    'tulip' => ['🌷', __('Greyg lolasi'), __("Tog' yonbag'irlarida o'sadi, gulini uzish taqiqlangan.")],
                ],
            ],
            'theory' => __("Qizil kitobga yo'qolib borayotgan va kamayib ketgan turlar kiritiladi. Ov, yig'ib olish va yashash joyining buzilishi turni kamaytiradi; qo'riqxona, pitomnik va qonun uni tiklaydi. Bu yerda son shartli foizda ko'rsatilgan."),
            'formula' => null,
            'tasks' => [__("Qo'riqxona 0 % bo'lsa, tur qancha vaqtda yo'qoladi?"), __("Yo'qolib ketgan turni qaytarib bo'ladimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantForms(): array
    {
        return [
            'controls' => [
                self::choice('form', __('Hayotiy shakl'), ['tree' => __('Daraxt'), 'shrub' => __('Buta'), 'herb' => __("O't")], 'tree'),
                self::range('years', __("O'simlik yoshi"), 1, 40, 1, 20, __('yil'), ['form' => ['tree', 'shrub']]),
            ],
            'readouts' => ['height' => __("O'simlik balandligi"), 'stem' => __('Poyasi qanday'), 'life' => __('Yashash muddati')],
            'labels' => [
                'stems' => ['tree' => __("bitta yog'och tana"), 'shrub' => __("bir necha yog'och novda"), 'herb' => __('yashil, yumshoq')],
                'lives' => ['tree' => __("o'nlab–yuzlab yil"), 'shrub' => __('10–40 yil'), 'herb' => __('bir necha oydan')],
                'notes' => [
                    'tree' => __("Terak, chinor, o'rik, archa — daraxtlar."),
                    'shrub' => __("Na'matak, zirk, anor — butalar."),
                    'herb' => __("Bir yillik o't gullab, urug' sochadi va quriydi."),
                ],
            ],
            'theory' => __("Hayotiy shakl — o'simlikning tashqi ko'rinishi. Daraxtda bitta yog'ochlangan tana, butada yerdan chiqqan bir necha yog'och novda bor, o'tning poyasi esa yog'ochlanmaydi va qishda quriydi."),
            'formula' => null,
            'tasks' => [__("Na'matak va terakni solishtiring."), __("Bug'doy necha yil yashaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function rootSystems(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Nimani ko'ramiz"), ['tap' => __("O'q ildiz tizimi"), 'fibrous' => __('Popuk ildiz tizimi'), 'zones' => __('Ildiz zonalari')], 'tap'),
                self::range('dry', __('Tuproq qurishi'), 0, 100, 5, 40, '%', ['view' => ['tap', 'fibrous']]),
            ],
            'readouts' => ['system' => __("Ko'rinayotgan qism"), 'example' => __("Misol o'simliklar"), 'depth' => __('Uzunligi taxminan')],
            'labels' => [
                'water' => __('nam tuproq'),
                'examples' => ['tap' => __("beda, qoqio't, lavlagi"), 'fibrous' => __("bug'doy, piyoz, makkajo'xori"), 'zones' => __('har qanday yosh ildiz')],
                'zones' => [__("O'tkazish zonasi"), __("So'rish zonasi: tukchalar"), __("Cho'zilish zonasi"), __("Bo'linish zonasi"), __('Ildiz qini')],
                'notes' => [
                    'tap' => __('Asosiy ildiz chuqurdagi namga yetib boradi.'),
                    'fibrous' => __("Ko'p ingichka ildiz yuza qatlamdagi suvni tez yig'adi."),
                    'zones' => __("Qin uchini himoya qiladi, bo'linish zonasi yangi hujayra beradi."),
                ],
            ],
            'theory' => __("O'q ildizda bitta yo'g'on asosiy ildiz, popuk ildizda bir xil ingichka ildizlar bog'lami bor. Ildiz uchida qin, bo'linish, cho'zilish, so'rish va o'tkazish zonalari ketma-ket joylashadi; suvni ildiz tukchalari shimadi."),
            'formula' => null,
            'tasks' => [__("Ko'chat ekishda ildiz tukchalarini nega avaylash kerak?"), __("Bug'doy va beda ildizini solishtiring.")],
        ];
    }

    /**
     * @return Lab
     */
    private static function shootBuds(): array
    {
        return [
            'controls' => [
                self::range('day', __('Bahordan keyingi kun'), 0, 90, 1, 30, ''),
                self::choice('bud', __('Kurtak turi'), ['leafy' => __('Barg kurtagi'), 'flowering' => __('Gul kurtagi')], 'leafy'),
                self::toggle('cut', __('Uchini kesish'), false),
            ],
            'readouts' => ['stage' => __('Kurtak holati'), 'length' => __('Novda uzunligi'), 'tops' => __("O'sayotgan uchlar")],
            'labels' => [
                'stages' => [__('kurtak uxlaydi'), __('kurtak ochildi'), __("novda o'smoqda"), __('novda tayyor')],
                'notes' => [
                    'leafy' => __('Qobiqchalar ochilib, mayda barglar yoyiladi.'),
                    'flowering' => __('Gul kurtagi yumaloqroq, ichida gul bor.'),
                    'cut' => __("Uchki kurtak yo'q: yon kurtaklar uyg'onib, buta qalinlashadi."),
                ],
            ],
            'theory' => __("Novda — bargli va kurtakli poya. Kurtak — boshlang'ich novda: qobiqchalar ostida poya, barg yoki gul kurtagi yotadi. Uchki kurtak yon kurtaklarni to'xtatib turadi, kesilsa ular o'sib ketadi."),
            'formula' => null,
            'tasks' => [__("Bog'bon nega novda uchini kesadi?"), __('Gul kurtagi barg kurtagidan nimasi bilan farq qiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function stemStructure(): array
    {
        return [
            'controls' => [
                self::choice('part', __('Poya qatlami'), ['bark' => __("Po'stloq"), 'phloem' => __('Lub'), 'cambium' => __('Kambiy'), 'wood' => __("Yog'och qavati"), 'pith' => __("Poya o'zagi")], 'wood'),
                self::range('age', __('Daraxt yoshi'), 1, 30, 1, 12, __('yil')),
            ],
            'readouts' => ['age' => __('Yillik halqalar'), 'up' => __('Yuqoriga oqadi'), 'down' => __('Pastga oqadi')],
            'labels' => [
                'up' => __('suv va mineral tuzlar'),
                'down' => __('shakar eritmasi'),
                'notes' => [
                    'bark' => __('Poyani qurish va shikastdan asraydi.'),
                    'phloem' => __('Elaksimon naylar bargdagi shakarni tashiydi.'),
                    'cambium' => __("Bir necha qator hujayra: ichkariga yog'och, tashqariga lub beradi."),
                    'wood' => __("Keng halqa — seryomg'ir yil, tor halqa — qurg'oqchil yil."),
                    'pith' => __("Yirik hujayralarda ozuqa zaxirasi to'planadi."),
                ],
            ],
            'theory' => __("Ko'ndalang kesimda po'stloq, lub, kambiy, yog'och va o'zak ko'rinadi. Kambiy hujayralari bo'linib poyani yo'g'onlashtiradi. Suv yog'och naylari bo'ylab yuqoriga, organik moddalar lub naylari bo'ylab pastga yuradi."),
            'formula' => null,
            'tasks' => [__('Halqalarning eni nega har xil?'), __("Daraxt po'stlog'ini halqa qilib shilsa, nega quriydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function leafFall(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("O'simlik turi"), ['leafy' => __("Bargini to'kuvchi"), 'evergreen' => __('Doim yashil archa')], 'leafy'),
                self::range('day', __('Yoz boshidan kun'), 0, 180, 1, 105, ''),
            ],
            'readouts' => ['light' => __('Kun uzunligi'), 'green' => __('Bargdagi xlorofill'), 'leaves' => __('Shoxdagi barglar')],
            'labels' => [
                'hours' => __('soat'),
                'layer' => __('Barg bandi asosi'),
                'months' => [__('Iyun'), __('Iyul'), __('Avgust'), __('Sentabr'), __('Oktabr'), __('Noyabr'), __('Dekabr')],
                'notes' => [
                    'summer' => __('Barg yashil, suv bandi orqali erkin oqadi.'),
                    'colour' => __("Xlorofill kamaydi, sariq pigmentlar ko'rindi."),
                    'fall' => __("Ajratuvchi qatlam suv yo'lini yopdi, barg uziladi."),
                    'evergreen' => __("Ingichka mumli ninabarg suvni kam yo'qotadi va bir necha yil yashaydi."),
                ],
            ],
            'theory' => __("Kuzda kun qisqaradi va soviydi, xlorofill parchalanadi, sariq va qizil pigmentlar ko'rinib qoladi. Barg bandi asosida ajratuvchi qatlam hosil bo'lib, barg uziladi. Shunday qilib o'simlik qishda suv yo'qotmaydi."),
            'formula' => null,
            'tasks' => [__('Archa nega qishda ham yashil?'), __('Xazonni yoqmasdan nima qilish mumkin?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function inflorescences(): array
    {
        return [
            'controls' => [
                self::choice('kind', __("To'pgul turi"), [
                    'raceme' => __('Shingil'),
                    'spike' => __('Boshoq'),
                    'corymb' => __('Qalqon'),
                    'umbel' => __('Soyabon'),
                    'basket' => __('Savatcha'),
                    'panicle' => __("Ro'vak"),
                ], 'raceme'),
            ],
            'readouts' => ['kind' => __("To'pgul nomi"), 'group' => __('Tuzilishi'), 'example' => __("Qaysi o'simlikda")],
            'labels' => [
                'groups' => [__('oddiy'), __('murakkab tuzilgan')],
                'examples' => [
                    'raceme' => __('akatsiya, karam'),
                    'spike' => __('zubturum'),
                    'corymb' => __("nok, do'lana"),
                    'umbel' => __('piyoz, olcha'),
                    'basket' => __("kungaboqar, qoqio't"),
                    'panicle' => __('sholi, nastarin'),
                ],
                'notes' => [
                    'raceme' => __('Gullar bandli, pastdagisi birinchi ochiladi.'),
                    'spike' => __("Gullar bandsiz, o'qqa zich yopishgan."),
                    'corymb' => __('Pastki bandlar uzun, hamma gul bir balandlikda.'),
                    'umbel' => __('Hamma band bitta nuqtadan chiqadi.'),
                    'basket' => __('Yuzlab mayda gul keng likopchada, chetdan markazga ochiladi.'),
                    'panicle' => __('Yon shoxchalarning har biri alohida shingil.'),
                ],
            ],
            'theory' => __("Mayda gullar to'planib to'pgul hosil qiladi va hasharotlarga uzoqdan ko'rinadi. Oddiy to'pgulda gullar asosiy o'qda, murakkabida yon shoxchalarda o'tiradi."),
            'formula' => null,
            'tasks' => [__('Kungaboqar «guli»da nechta gul bor?'), __("Bug'doy boshog'ini shingildan nima ajratadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function fruits(): array
    {
        return [
            'controls' => [
                self::choice('fruit', __('Meva turi'), [
                    'berry' => __('Rezavor meva'),
                    'drupe' => __('Danakli meva'),
                    'pome' => __('Olma meva'),
                    'nut' => __("Yong'oq"),
                    'pod' => __('Dukkak'),
                    'capsule' => __("Ko'sakcha"),
                ], 'berry'),
            ],
            'readouts' => ['group' => __('Meva guruhi'), 'seeds' => __("Urug'lar soni"), 'spread' => __('Qanday tarqaladi')],
            'labels' => [
                'fruits' => [
                    'berry' => ['🐦', __("ho'l"), __("ko'p"), __('qushlar yeydi')],
                    'drupe' => ['🧒', __("ho'l"), __('bitta dona'), __('hayvon va odam')],
                    'pome' => ['🦔', __("ho'l"), __('5–10 ta'), __('hayvonlar yeydi')],
                    'nut' => ['🐿️', __('quruq'), __('bitta dona'), __('olmaxon yashiradi')],
                    'pod' => ['💥', __('quruq'), __('bir nechta'), __('yorilib sochiladi')],
                    'capsule' => ['🌬️', __('quruq'), __("juda ko'p"), __('shamol silkitadi')],
                ],
                'notes' => [
                    'berry' => __("Pomidor, uzum, qovun turkumi: urug'lar sersuv et ichida."),
                    'drupe' => __("O'rik, gilos, shaftoli: urug' qattiq danak ichida."),
                    'pome' => __("Olma, nok, behi: urug'lar pardali uyachalarda."),
                    'nut' => __("Yong'oq, funduk: po'sti yog'ochlangan."),
                    'pod' => __("No'xat, loviya, mosh: ikki pallasi ochiladi."),
                    'capsule' => __("Paxta, lola, ko'knor: qopqoq yoki yoriqdan urug' to'kiladi."),
                ],
            ],
            'theory' => __("Changlanishdan so'ng gul tugunchasi mevaga, urug'kurtak urug'ga aylanadi. Mevalar ho'l (rezavor, danakli, olma meva) va quruq (yong'oq, dukkak, ko'sakcha) bo'ladi; bir yoki ko'p urug'li bo'lishi mumkin."),
            'formula' => null,
            'tasks' => [__('Pomidor nega rezavor meva hisoblanadi?'), __("Yeyiladigan meva o'simlikka nima foyda beradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantDivisions(): array
    {
        return [
            'controls' => [
                self::choice('group', __("O'simliklar bo'limi"), [
                    'algae' => __("Suvo'tlari"),
                    'moss' => __("Yo'sinlar"),
                    'horsetail' => __("Qirqbo'g'imlar"),
                    'fern' => __('Qirqquloqlar'),
                    'conifer' => __("Ochiq urug'lilar"),
                    'flowering' => __("Yopiq urug'lilar"),
                ], 'algae'),
            ],
            'readouts' => ['organs' => __('Organlari'), 'vessels' => __("O'tkazuvchi naylar"), 'way' => __("Ko'payish usuli"), 'size' => __("Odatdagi bo'yi")],
            'labels' => [
                'traits' => [
                    'algae' => [__("organ yo'q, tallom"), __("yo'q"), __("bo'linish, spora"), __('mikrondan 50 m gacha')],
                    'moss' => [__('poya va barg, ildizsiz'), __("yo'q"), __('sporalar'), __('1–20 cm')],
                    'horsetail' => [__("ildizpoya, bo'g'imli poya"), __('mavjud'), __('sporalar'), __('20–60 cm')],
                    'fern' => [__('ildiz, poya, yirik barg'), __('mavjud'), __('sporalar'), __('30–150 cm')],
                    'conifer' => [__('ildiz, tana, ninabarg, qubba'), __('mavjud'), __("urug' qubbada"), __('100 m gacha')],
                    'flowering' => [__('hamma organlar, gul va meva'), __('rivojlangan'), __("urug' meva ichida"), __('mm dan 100 m gacha')],
                ],
                'notes' => [
                    'algae' => __('Dengiz karami yirik, xlamidomonada esa bitta hujayradan iborat.'),
                    'moss' => __("Zax joyda o'sadi, sporalar ko'sakchada pishadi."),
                    'horsetail' => __('Bahorgi jigarrang novda spora sochadi; plaunlar ham shunga yaqin guruh.'),
                    'fern' => __("Yosh barg spiral bo'lib o'ralgan, sporalar barg ostida."),
                    'conifer' => __("Urug' ochiq, qanotchasi bilan uchadi: archa, qarag'ay."),
                    'flowering' => __("Eng ko'p turli bo'lim: 300 mingga yaqin tur."),
                ],
            ],
            'theory' => __("Suvo'tlarida haqiqiy organlar yo'q. Yo'sin, qirqbo'g'im va qirqquloq spora bilan ko'payadi va urug'lanishi uchun suv kerak. Ochiq urug'lilar qubbada, yopiq urug'lilar meva ichida urug' hosil qiladi."),
            'formula' => null,
            'tasks' => [__("Urug'ning sporadan ustunligi nimada?"), __("Yo'sin nega baland bo'lmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantFamilies(): array
    {
        return [
            'controls' => [
                self::choice('family', __("O'simliklar oilasi"), [
                    'cross' => __('Krestguldoshlar'),
                    'rose' => __("Ra'nodoshlar"),
                    'bean' => __('Burchoqdoshlar'),
                    'night' => __('Ituzumdoshlar'),
                    'aster' => __('Murakkabguldoshlar'),
                    'lily' => __('Loladoshlar'),
                    'grass' => __('Boshoqdoshlar'),
                ], 'cross'),
            ],
            'readouts' => ['formula' => __('Gul formulasi'), 'fruit' => __('Oila mevasi'), 'plants' => __('Oila vakillari')],
            'labels' => [
                'icons' => [
                    'cross' => ['🥬', '🥦', '🌼'],
                    'rose' => ['🍎', '🍓', '🌹'],
                    'bean' => ['🌱', '🥜', '🍀'],
                    'night' => ['🥔', '🍅', '🍆'],
                    'aster' => ['🌻', '🌼', '🥬'],
                    'lily' => ['🌷', '🧅', '🧄'],
                    'grass' => ['🌾', '🌽', '🍚'],
                ],
                'families' => [
                    'cross' => ['Ca4 Co4 A4+2 G(2)', __("qo'zoq"), __("karam, turp, sholg'om")],
                    'rose' => ['Ca5 Co5 A∞ G1–∞', __('olma, danakli meva'), __("olma, o'rik, na'matak")],
                    'bean' => ['Ca(5) Co1+2+(2) A(9)+1 G1', __('dukkak'), __("no'xat, beda, mosh")],
                    'night' => ['Ca(5) Co(5) A5 G(2)', __("rezavor meva, ko'sakcha"), __('kartoshka, pomidor, qalampir')],
                    'aster' => ['Co(5) A(5) G(2)', __('pista'), __('kungaboqar, moychechak')],
                    'lily' => ['P3+3 A3+3 G(3)', __("ko'sakcha"), __('lola, boychechak')],
                    'grass' => ['P2 A3 G(2)', __('don'), __("bug'doy, sholi, makkajo'xori")],
                ],
                'notes' => [
                    'cross' => __("To'rt gulbarg krest bo'lib turadi, ikkita changchi kalta."),
                    'rose' => __("Beshta erkin gulbarg va juda ko'p changchi."),
                    'bean' => __("Yelkan, ikki qanot va qayiqcha; ildizida azot to'plovchi bakteriyalar."),
                    'night' => __('Gulbarglar tutashgan, yulduzsimon.'),
                    'aster' => __('Bitta «gul» — yuzlab mayda gullar savatchasi.'),
                    'lily' => __("Uch karrali gul, ko'pincha piyozboshli."),
                    'grass' => __("Shamolda changlanadi, yorqin gulbargi yo'q."),
                ],
            ],
            'theory' => __("Oila gul tuzilishiga qarab aniqlanadi. Gul formulasida Ca — kosacha, Co — gulbarglar, P — oddiy gulqo'rg'on, A — changchilar, G — urug'chi. Ikki urug'pallalilarda qismlar odatda 4–5 karrali, bir urug'pallalilarda 3 karrali."),
            'formula' => null,
            'tasks' => [__('Karam va olma gulini solishtiring.'), __('Kartoshka, pomidor va baqlajon nega bitta oilada?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function plantCommunity(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Jamoa turi'), ['forest' => __("Tog' o'rmoni"), 'tugai' => __("Daryo to'qayi")], 'forest'),
                self::range('dense', __('Daraxtlar zichligi'), 0, 100, 5, 50, '%'),
            ],
            'readouts' => ['light' => __("Yerga yetgan yorug'lik"), 'layers' => __('Rivojlangan yaruslar'), 'grass' => __("O'tlar miqdori")],
            'labels' => [
                'tiers' => [__('daraxtlar'), __('butalar'), __("o'tlar"), __("yo'sinlar")],
                'few' => __('kam'),
                'middle' => __("o'rta miqdorda"),
                'many' => __("ko'p"),
                'notes' => [
                    'forest' => __("Yong'oq, archa, zarang ostida na'matak va o'tlar o'sadi."),
                    'tugai' => __("Terak, jiyda va yulg'un daryo bo'yida changalzor hosil qiladi."),
                    'dark' => __("Soya qalin: pastda faqat soyaga chidamli o'simliklar qoladi."),
                ],
            ],
            'theory' => __("O'simlik jamoasi (fitotsenoz) — bir joyda birga yashaydigan o'simliklar. Yorug'likni taqsimlash uchun ular yaruslarga joylashadi: daraxtlar, butalar, o'tlar, yo'sinlar."),
            'formula' => null,
            'tasks' => [__("Qalin o'rmonda nega o't kam?"), __("To'qayda qaysi daraxtlar o'sadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function cropCentres(): array
    {
        return [
            'controls' => [
                self::choice('centre', __('Kelib chiqish markazi'), [
                    'west' => __("Janubi-g'arbiy Osiyo"),
                    'east' => __('Sharqiy Osiyo'),
                    'tropic' => __('Janubiy Osiyo'),
                    'sea' => __("O'rta yer dengizi"),
                    'africa' => __('Efiopiya'),
                    'centre' => __('Markaziy Amerika'),
                    'south' => __("And tog'lari"),
                ], 'centre'),
            ],
            'readouts' => ['crops' => __('Asosiy ekinlari'), 'way' => __('Bizga qanday kelgan'), 'home' => __('Biz uchun')],
            'labels' => [
                'local' => __('mahalliy ekinlar'),
                'brought' => __('keltirilgan ekinlar'),
                'centres' => [
                    'west' => [__("bug'doy, uzum, piyoz, sabzi"), __('shu yerda xonakilashtirilgan')],
                    'east' => [__('soya, shaftoli, choy'), __("Ipak yo'li orqali")],
                    'tropic' => [__('sholi, bodring, shakarqamish'), __('Hindiston orqali')],
                    'sea' => [__('karam, zaytun, lavlagi'), __("savdo yo'llari bilan")],
                    'africa' => [__("qahva, oqjo'xori, tarvuz"), __('Arabiston orqali')],
                    'centre' => [__("makkajo'xori, qovoq, qalampir"), __('XV asrdan keyin dengiz orqali')],
                    'south' => [__("kartoshka, pomidor, yeryong'oq"), __('Yevropa orqali')],
                ],
                'notes' => [
                    'west' => __("O'zbekiston shu markazga juda yaqin, Vavilov bu yerdan ko'p namuna yig'gan."),
                    'east' => __("Vavilov bu markazdan ko'plab mevali daraxtlarni qayd etgan."),
                    'tropic' => __("Eng ko'p madaniy turlar shu markazdan."),
                    'sea' => __("Ko'p sabzavotlar shu yerda yaratilgan."),
                    'africa' => __('Quruqlikka chidamli don ekinlari vatani.'),
                    'centre' => __("Mayya va atsteklar makkajo'xorini ming yillar oldin ekkan."),
                    'south' => __('Inklar kartoshkaning minglab navini yetishtirgan.'),
                ],
            ],
            'theory' => __("N. I. Vavilov madaniy o'simliklarning yetti asosiy kelib chiqish markazini aniqladi. Markazda ekinning yovvoyi ajdodlari va eng xilma-xil navlari uchraydi, shuning uchun seleksiya uchun ular juda qimmatli."),
            'formula' => null,
            'tasks' => [__('Oshning mahsulotlari qaysi markazlardan?'), __('Kartoshka Yevropaga qachon kelgan?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function taxonomy(): array
    {
        return [
            'controls' => [
                self::choice('being', __('Organizmni tanlang'), ['cat' => __('Uy mushugi'), 'wolf' => __("Bo'ri"), 'wheat' => __("Bug'doy")], 'cat'),
                self::range('level', __('Birlik darajasi'), 0, 6, 1, 2, ''),
            ],
            'readouts' => ['rank' => __('Sistematik birlik'), 'name' => __('Guruh nomi'), 'count' => __('Unda nechta tur')],
            'labels' => [
                'ranks' => [__('Tur'), __("Turkum (urug')"), __('Oila'), __('Turkum'), __('Sinf'), __("Tip yoki bo'lim"), __('Olam')],
                'beings' => [
                    'cat' => [
                        'icon' => '🐈',
                        'about' => __('Lotincha nomi: Felis catus.'),
                        'mates' => [['🐱'], ['🐅', '🦁'], ['🐻', '🐕'], ['🐇', '🐋'], ['🐟', '🦅'], ['🐜', '🐙']],
                        'ranks' => [
                            [__('Uy mushugi'), '1'],
                            [__('Mushuklar'), '≈ 7'],
                            [__('Mushuksimonlar'), '≈ 40'],
                            [__('Yirtqichlar'), '≈ 290'],
                            [__('Sutemizuvchilar'), '≈ 6 500'],
                            [__('Xordalilar'), '≈ 70 000'],
                            [__('Hayvonlar'), __('1,5 mln dan ortiq')],
                        ],
                    ],
                    'wolf' => [
                        'icon' => '🐺',
                        'about' => __('Lotincha nomi: Canis lupus.'),
                        'mates' => [['🐕'], ['🦊'], ['🐻', '🐆'], ['🐇', '🐋'], ['🐟', '🦅'], ['🐜', '🐙']],
                        'ranks' => [
                            [__("Bo'ri"), '1'],
                            [__("Bo'rilar"), '≈ 7'],
                            [__('Itsimonlar'), '≈ 36'],
                            [__('Yirtqichlar'), '≈ 290'],
                            [__('Sutemizuvchilar'), '≈ 6 500'],
                            [__('Xordalilar'), '≈ 70 000'],
                            [__('Hayvonlar'), __('1,5 mln dan ortiq')],
                        ],
                    ],
                    'wheat' => [
                        'icon' => '🌾',
                        'about' => __('Lotincha nomi: Triticum aestivum.'),
                        'mates' => [['🌾'], ['🌽', '🎋'], ['🍍'], ['🌷', '🧅'], ['🌻', '🍎'], ['🌲', '🌿']],
                        'ranks' => [
                            [__("Yumshoq bug'doy"), '1'],
                            [__("Bug'doylar"), '≈ 20'],
                            [__('Boshoqdoshlar'), '≈ 12 000'],
                            [__('Boshoqgullilar'), '≈ 18 000'],
                            [__("Bir urug'pallalilar"), '≈ 60 000'],
                            [__("Yopiq urug'lilar"), '≈ 300 000'],
                            [__("O'simliklar"), '≈ 390 000'],
                        ],
                    ],
                ],
            ],
            'theory' => __("Organizmlar tur, urug', oila, turkum, sinf, tip (o'simliklarda bo'lim), olam tartibida guruhlanadi. Har bir turning ikki so'zli lotincha nomi bor: birinchisi urug', ikkinchisi tur nomi. Bu tizimni Karl Linney kiritgan."),
            'formula' => null,
            'tasks' => [__("Mushuk va yo'lbars qaysi birlikda birlashadi?"), __('Nega lotincha nom ishlatiladi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function parasiteWorms(): array
    {
        return [
            'controls' => [
                self::choice('worm', __('Chuvalchang turi'), ['fluke' => __('Jigar qurti'), 'tape' => __('Qoramol tasmasimoni'), 'ascaris' => __('Odam askaridasi')], 'ascaris'),
                self::toggle('clean', __('Gigiyena qoidasi'), false),
            ],
            'readouts' => ['stage' => __('Hozirgi bosqich'), 'middle' => __("Oraliq xo'jayin"), 'size' => __('Voyaga yetganda')],
            'labels' => [
                'stopped' => __("Bu bo'g'in uzildi: chuvalchang keyingi bosqichga o'tolmaydi."),
                'middles' => ['fluke' => __("suv shillig'i"), 'tape' => __('qoramol'), 'ascaris' => __("yo'q")],
                'sizes' => ['fluke' => __('2–3 cm'), 'tape' => __('10 m gacha'), 'ascaris' => __('20–40 cm')],
                'cycles' => [
                    'fluke' => [
                        ['🐄', __('Qoramol jigari'), __("Voyaga yetgan qurt o't yo'llarida yashaydi va tuxum qo'yadi.")],
                        ['🥚', __('Suvga tushgan tuxum'), __('Tuxumdan kiprikchali lichinka chiqadi.')],
                        ['🐌', __("Suv shillig'i"), __("Lichinka shu yerda ko'payadi.")],
                        ['🌿', __("O'tdagi sista"), __("Dumli lichinka o'tga yopishib qobiqqa o'raladi.")],
                    ],
                    'tape' => [
                        ['🧍', __('Odam ichagi'), __("Bosh qismidagi so'rg'ichlar bilan ichak devoriga yopishadi.")],
                        ['🥚', __("Tuxumlar o'tda"), __("Yetilgan bo'g'imlar uzilib, tuxum tashqariga chiqadi.")],
                        ['🐄', __('Qoramol'), __('Lichinka mushaklarda pufakchaga aylanadi.')],
                        ['🥩', __("Chala pishgan go'sht"), __("Yaxshi pishirilgan go'shtda lichinka o'ladi.")],
                    ],
                    'ascaris' => [
                        ['🧍', __('Odam ichagi'), __("Urg'ochisi kuniga 200 mingtagacha tuxum qo'yadi.")],
                        ['🟤', __('Tuproqdagi tuxum'), __('Issiq va nam tuproqda 2–3 haftada yetiladi.')],
                        ['🍓', __("Yuvilmagan meva, qo'l"), __("Tuxum og'iz orqali tushadi.")],
                        ['🫁', __("O'pka orqali yo'l"), __("Lichinka qon bilan o'pkaga borib, yana ichakka qaytadi.")],
                    ],
                ],
            ],
            'data' => ['cut' => ['fluke' => 3, 'tape' => 3, 'ascaris' => 2]],
            'theory' => __("Jigar qurti va qoramol tasmasimon chuvalchangi yassi, askarida esa to'garak chuvalchang. Ko'pining rivojlanishi uchun ikki xo'jayin kerak: oraliq xo'jayinda lichinka, asosiy xo'jayinda voyaga yetgan chuvalchang yashaydi. Siklning bir bo'g'ini uzilsa, yuqish to'xtaydi."),
            'formula' => null,
            'tasks' => [__('Nega mevani yuvib yeyish kerak?'), __("Tasmasimon chuvalchangda ichak nega yo'q?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function arthropods(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Sinf vakili'), ['crayfish' => __('Daryo qisqichbaqasi'), 'spider' => __("Butli o'rgimchak"), 'beetle' => __('Chigirtka')], 'crayfish'),
                self::choice('show', __('Qaysi qismi'), ['parts' => __("Tana bo'limlari"), 'legs' => __('Oyoqlari'), 'breath' => __("Nafas a'zolari"), 'feelers' => __("Mo'ylov va ko'zlar")], 'legs'),
            ],
            'readouts' => ['parts' => __("Tana bo'limlari"), 'legs' => __('Yurish oyoqlari'), 'breath' => __('Nafas olishi'), 'feelers' => __("Mo'ylovlari")],
            'labels' => [
                'traits' => [
                    'crayfish' => [__("boshko'krak va qorin"), __('5 juft (1 jufti qisqich)'), __('jabralar'), __('2 juft')],
                    'spider' => [__("boshko'krak va qorin"), __('4 juft'), __("o'pka xaltalari, traxeya"), __("yo'q")],
                    'beetle' => [__("bosh, ko'krak, qorin"), __('3 juft'), __('traxeyalar'), __('1 juft')],
                ],
                'notes' => [
                    'crayfish' => __('Kunduzi inda yashirinadi, kechasi ovlaydi, orqaga suzadi.'),
                    'spider' => __("To'r ipini qorin uchidagi bezlar ishlaydi, ozuqani tashqarida hazm qiladi."),
                    'beetle' => __('Havo tananing yon teshiklari — nafas teshikchalari orqali kiradi.'),
                ],
            ],
            'theory' => __("Bo'g'imoyoqlilarning tanasi xitin qoplam bilan o'ralgan, oyoqlari bo'g'imlardan iborat; o'sish uchun ular po'st tashlaydi. Qisqichbaqasimonlarda 5 juft, o'rgimchaksimonlarda 4 juft, hasharotlarda 3 juft yurish oyog'i bor."),
            'formula' => null,
            'tasks' => [__('Kana qaysi sinfga kiradi?'), __('Qisqichbaqa quruqlikda nega uzoq yashamaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function molluscs(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Mollyuska turi'), ['snail' => __("Tok shillig'i"), 'mussel' => __('Baqachanoq'), 'squid' => __('Sakkizoyoq')], 'snail'),
            ],
            'readouts' => ['shell' => __("Chig'anog'i"), 'move' => __('Harakat usuli'), 'breath' => __('Nafas olishi')],
            'labels' => [
                'inlet' => __('suv kiradi'),
                'outlet' => __('suv chiqadi'),
                'traits' => [
                    'snail' => [__('spiral shaklda'), __('oyoq kaftida sirpanadi'), __("o'pka orqali")],
                    'mussel' => [__('ikki pallali'), __("oyog'i bilan qumni suradi"), __('jabralar')],
                    'squid' => [__("yo'qolgan"), __('suv otib, reaktiv'), __('jabralar')],
                ],
                'notes' => [
                    'snail' => __("Shilimshiq ishqalanishni kamaytiradi, ko'zlari paypaslagich uchida."),
                    'mussel' => __("Bir kunda 40 litrgacha suvni suzib o'tkazadi."),
                    'squid' => __("Eng aqlli umurtqasiz: rangini o'zgartiradi, 3 ta yuragi bor."),
                ],
            ],
            'theory' => __("Mollyuskalar yumshoq tanli, ko'pchiligi chig'anoqli hayvonlar. Shilliqqurt qorinoyoqli, baqachanoq ikki pallali, sakkizoyoq boshoyoqli mollyuska. Tana mantiya bilan qoplangan, chig'anoqni ham mantiya hosil qiladi."),
            'formula' => null,
            'tasks' => [__("Marvarid qanday hosil bo'ladi?"), __('Baqachanoq suvni nega tozalaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function lancelet(): array
    {
        return [
            'controls' => [
                self::choice('part', __('Tuzilish qismi'), ['chord' => __('Xorda'), 'nerve' => __('Nerv nayi'), 'gill' => __('Jabrali halqum'), 'gut' => __('Ichak')], 'chord'),
            ],
            'readouts' => ['part' => __("Ko'rsatilgan qism"), 'adult' => __('Odamda nimaga aylanadi')],
            'labels' => [
                'length' => __("5–8 cm, qumga ko'milib yashaydi"),
                'adults' => ['chord' => __("umurtqa pog'onasi"), 'nerve' => __('bosh va orqa miya'), 'gill' => __("halqum a'zolari"), 'gut' => __('hazm tizimi')],
                'notes' => [
                    'chord' => __("Egiluvchan tayanch o'q, mushaklar unga tayanadi."),
                    'nerve' => __("Kengaymagan, bosh miya hali yo'q."),
                    'gill' => __('Suvdan ozuqa ham, kislorod ham shu yerda ajratiladi.'),
                    'gut' => __("Suzib olingan mayda organizmlar shu yerda hazm bo'ladi."),
                ],
            ],
            'theory' => __("Lansetnik — boshskeletsiz xordali, uzunligi 5–8 cm. Uning butun umri davomida ichki o'q skeleti — xordasi, uning ustida nerv nayi, pastida ichak naychasi bo'ladi; halqumi jabra yoriqlari bilan teshilgan."),
            'formula' => null,
            'tasks' => [__('Odam embrionida xorda bormi?'), __('Lansetnik miyasiz qanday yashaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function fishStructure(): array
    {
        return [
            'controls' => [
                self::choice('part', __("Baliq a'zosi"), ['fins' => __('Suzgichlar'), 'gill' => __('Jabra'), 'bladder' => __('Suzgich pufagi'), 'line' => __('Yon chiziq'), 'heart' => __('Yurak')], 'bladder'),
                self::range('gas', __('Pufakdagi gaz'), 0, 100, 5, 50, '%'),
            ],
            'readouts' => ['part' => __("Tanlangan a'zo"), 'gas' => __("Pufak to'lganligi"), 'go' => __('Baliq harakati')],
            'labels' => [
                'up' => __("suv yuzasiga ko'tariladi"),
                'down' => __('tubga tushadi'),
                'stay' => __('bir chuqurlikda turadi'),
                'notes' => [
                    'fins' => __("Dum suzgichi oldinga suradi, juft suzgichlar buradi va to'xtatadi."),
                    'gill' => __("Suv og'izdan kirib jabra orqali chiqadi, kislorod qonga o'tadi."),
                    'bladder' => __("Gaz ko'paysa hajm ortadi, zichlik kamayadi va baliq ko'tariladi."),
                    'line' => __('Suvning eng kichik tebranishini sezadi.'),
                    'heart' => __("Bitta bo'lmacha va bitta qorincha; yurakda faqat venoz qon."),
                ],
            ],
            'theory' => __('Baliq tanasi suvda harakatlanishga moslashgan: suyri shakl, tangachalar, suzgichlar. U jabra bilan nafas oladi, yuragi ikki kamerali. Suyakli baliqlarda suzgich pufagi, yon tomonida suv tebranishini sezadigan yon chiziq bor.'),
            'formula' => null,
            'tasks' => [__("Akula nega to'xtovsiz suzadi?"), __("Baliq qorong'ida to'siqni qanday sezadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function reptiles(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Reptiliya vakili'), ['lizard' => __('Kaltakesak'), 'snake' => __('Ilon'), 'turtle' => __('Toshbaqa')], 'lizard'),
                self::range('air', __('Havo harorati'), 0, 45, 1, 18, '°C'),
                self::toggle('sun', __('Quyosh nuri'), true),
            ],
            'readouts' => ['body' => __('Tana harorati'), 'move' => __('Harakatchanligi'), 'group' => __('Turkumi')],
            'labels' => [
                'fast' => __('faol harakatda'),
                'slow' => __('sust harakatlanadi'),
                'still' => __('deyarli qimirlamaydi'),
                'groups' => ['lizard' => __('tangachalilar'), 'snake' => __('tangachalilar'), 'turtle' => __('toshbaqalar')],
                'notes' => [
                    'lizard' => __("Xavf tug'ilsa dumini tashlab qochadi, dum qayta o'sadi."),
                    'snake' => __("Tili bilan hid biladi, o'ljani butun yutadi."),
                    'turtle' => __('Kosasi suyak plastinkalardan, umurtqa bilan tutashgan.'),
                    'cold' => __("Juda sovuq: hayvon karaxt bo'lib uyquga ketadi."),
                    'hot' => __('Juda issiq: soyaga yoki inga yashirinish kerak.'),
                ],
            ],
            'theory' => __("Reptiliyalar (sudralib yuruvchilar) quruqlikda ko'payadi: tuxumi po'stli. Terisi quruq, muguz tangachali, o'pka bilan nafas oladi. Tana harorati muhitga bog'liq, shuning uchun ular ertalab quyoshda isinadi, jaziramada soyaga yashirinadi."),
            'formula' => null,
            'tasks' => [__("Qishda ilonlar qayerda bo'ladi?"), __("Echkemar nega cho'lda yaxshi yashaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function birdFlight(): array
    {
        return [
            'controls' => [
                self::choice('bird', __('Qushni tanlang'), ['eagle' => __('Burgut'), 'stork' => __('Laylak'), 'swallow' => __("Qaldirg'och")], 'eagle'),
                self::choice('part', __('Moslashish belgisi'), [
                    'wing' => __('Qanot shakli'),
                    'feather' => __('Qoqish patlari'),
                    'bone' => __('Kovak suyaklar'),
                    'muscle' => __("Ko'krak mushaklari"),
                    'lung' => __('Havo xaltachalari'),
                ], 'wing'),
                self::range('speed', __('Uchish tezligi'), 3, 20, 1, 11, __('m/s')),
                self::toggle('flap', __('Qanot qoqish'), true),
            ],
            'readouts' => ['span' => __('Qanot yoyilishi'), 'mass' => __('Qush massasi'), 'state' => __('Parvoz holati')],
            'labels' => [
                'up' => __("ko'tarilmoqda"),
                'level' => __('bir tekis uchmoqda'),
                'down' => __('pastlamoqda'),
                'lift' => __("ko'tarish"),
                'weight' => __("og'irlik"),
                'notes' => [
                    'wing' => __("Qanot usti qavariq: havo oqimi ko'tarish kuchini beradi."),
                    'feather' => __('Pat yengil va qayishqoq, tukchalari ilgaklar bilan tutashgan.'),
                    'bone' => __("Suyak ichi havo bilan to'la, lekin mustahkam."),
                    'muscle' => __('Qanotni tushiruvchi mushak tananing 1/5 massasigacha yetadi.'),
                    'lung' => __("Qo'sh nafas olish: o'pka doim yangi havo bilan ta'minlanadi."),
                ],
            ],
            'theory' => __("Qushning old oyoqlari qanotga aylangan, suyaklari ichi kovak va yengil, ko'krak suyagida toj (kil) bor — unga kuchli mushaklar birikadi. Havo xaltachalari tufayli o'pkadan nafas olganda ham, chiqarganda ham kislorodli havo o'tadi."),
            'formula' => null,
            'tasks' => [__('Tuyaqush nega ucholmaydi?'), __('Burgut qanot qoqmay qanday uchadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function mammalGroups(): array
    {
        return [
            'controls' => [
                self::choice('group', __('Sutemizuvchilar guruhi'), ['egg' => __("Tuxum qo'yuvchilar"), 'pouch' => __('Xaltalilar'), 'placental' => __("Yo'ldoshlilar")], 'pouch'),
            ],
            'readouts' => ['inside' => __('Ona qornida'), 'born' => __("Tug'ilganda"), 'where' => __('Qayerda tarqalgan')],
            'labels' => [
                'stages' => [
                    'egg' => [__('ona qornida'), __('tuxum ichida'), __('sut emadi')],
                    'pouch' => [__('bachadon ichida'), __('xaltada sut emadi'), __('mustaqil hayot')],
                    'placental' => [__("yo'ldosh orqali oziqlanadi"), __('sut emadi'), __("o'sadi va o'rganadi")],
                ],
                'traits' => [
                    'egg' => [__('tuxumdan chiqadi'), __('≈ 3 hafta'), __('Avstraliya, Yangi Gvineya')],
                    'pouch' => [__('2–3 cm, 1 g'), __('≈ 1 oy'), __('Avstraliya, Amerika')],
                    'placental' => [__('yirik, yaxshi rivojlangan'), __('3 haftadan 22 oygacha'), __("hamma qit'alar")],
                ],
                'notes' => [
                    'egg' => __("Yexidna va o'rdakburunning emizigi yo'q, bola sutni ona terisidan yalaydi."),
                    'pouch' => __("Bola xaltaga o'zi emaklab boradi va 6–8 oy shu yerda yashaydi."),
                    'placental' => __('Filda homiladorlik eng uzun — 22 oy.'),
                ],
            ],
            'data' => [
                'groups' => [
                    'egg' => ['icon' => '🦔', 'baby' => '🦔', 'share' => [0.2, 0.15, 0.65]],
                    'pouch' => ['icon' => '🦘', 'baby' => '🦘', 'share' => [0.1, 0.65, 0.25]],
                    'placental' => ['icon' => '🐎', 'baby' => '🐎', 'share' => [0.55, 0.25, 0.2]],
                ],
            ],
            'theory' => __("Sutemizuvchilar bolasini sut bilan boqadi. Tuxum qo'yuvchilar (o'rdakburun, yexidna) tuxum qo'yadi, xaltalilar (kenguru, koala) juda mayda bola tug'ib xaltasida o'stiradi, yo'ldoshlilarda bola ona qornida yo'ldosh orqali oziqlanadi."),
            'formula' => null,
            'tasks' => [__("Kenguru bolasi tug'ilganda qanday kattalikda?"), __('Nega xaltalilar asosan Avstraliyada qolgan?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function mammalOrders(): array
    {
        return [
            'controls' => [
                self::choice('order', __('Turkumni tanlang'), [
                    'beast' => __('Yirtqichlar'),
                    'rodent' => __('Kemiruvchilar'),
                    'even' => __('Juft tuyoqlilar'),
                    'odd' => __('Toq tuyoqlilar'),
                    'whale' => __('Kitsimonlar'),
                    'bat' => __("Qo'lqanotlilar"),
                    'ape' => __('Primatlar'),
                ], 'beast'),
            ],
            'readouts' => ['teeth' => __('Tishlari'), 'foot' => __("Oyoq va qo'llari"), 'food' => __("Ozig'i")],
            'labels' => [
                'teethTitle' => __('tishlari'),
                'footTitle' => __("oyog'i"),
                'traits' => [
                    'beast' => [__('yirik qoziq tishlar'), __("o'tkir tirnoqli panja"), __("go'sht")],
                    'rodent' => [__("o'suvchi kurak tish"), __('mayda panja'), __("don, o't, ildiz")],
                    'even' => [__('keng oziq tishlar'), __('ikki tuyoq'), __("o't, barg")],
                    'odd' => [__('kurak va oziq tishlar'), __('bitta tuyoq (otda)'), __("o't")],
                    'whale' => [__("mo'ylov plastinka yoki tish"), __('suzgich'), __('plankton, baliq')],
                    'bat' => [__("mayda o'tkir tishlar"), __('pardali qanot'), __('hasharot, meva')],
                    'ape' => [__('turli xil tishlar'), __('ushlovchi panja, tirnoq'), __('meva, barg, hasharot')],
                ],
                'notes' => [
                    'beast' => __("Bo'ri, mushuk, ayiq: tishi bilan o'ljani yirtadi."),
                    'rodent' => __('Eng katta turkum: turlarning 40 % ga yaqini.'),
                    'even' => __("Qoramol, qo'y, jayron kavsh qaytaradi, cho'chqa esa yo'q."),
                    'odd' => __('Ot, qulon, karkidon.'),
                    'whale' => __('Quruqlikdagi tuyoqlilar ajdodidan kelib chiqqan.'),
                    'bat' => __("Faol ucha oladigan yagona sutemizuvchi, ultratovush bilan yo'l topadi."),
                    'ape' => __('Bosh barmoq boshqalariga qarama-qarshi turadi.'),
                ],
            ],
            'data' => [
                'orders' => [
                    'beast' => ['icon' => '🐅', 'mates' => ['🐺', '🐻', '🦊'], 'teeth' => 'mmciiiicmm', 'foot' => 'paw'],
                    'rodent' => ['icon' => '🐿️', 'mates' => ['🐁', '🐹', '🐀'], 'teeth' => 'mm__gg__mm', 'foot' => 'paw'],
                    'even' => ['icon' => '🐄', 'mates' => ['🐑', '🐪', '🦌'], 'teeth' => 'mmm_ii_mmm', 'foot' => 'hoof2'],
                    'odd' => ['icon' => '🐎', 'mates' => ['🦓', '🦏', '🫏'], 'teeth' => 'mmm_iiii_mmm', 'foot' => 'hoof1'],
                    'whale' => ['icon' => '🐋', 'mates' => ['🐬', '🐳'], 'teeth' => 'none', 'foot' => 'fin'],
                    'bat' => ['icon' => '🦇', 'mates' => ['🦇', '🦟', '🍌'], 'teeth' => 'pppcppcppp', 'foot' => 'wing'],
                    'ape' => ['icon' => '🐒', 'mates' => ['🦍', '🦧', '🧍'], 'teeth' => 'mmmciiiicmmm', 'foot' => 'hand'],
                ],
            ],
            'theory' => __("Turkumlar tish, oyoq va oziqlanish turi bilan farq qiladi: yirtqichlarda qoziq tish kuchli, kemiruvchilarda kurak tish umr bo'yi o'sadi, tuyoqlilarda oziq tishlar keng, kitlarda oyoqlar suzgichga aylangan."),
            'formula' => null,
            'tasks' => [__('Quyon nega kemiruvchi emas?'), __("Ko'rshapalak qushmi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function conditionedReflex(): array
    {
        return [
            'controls' => [
                self::toggle('auto', __("O'zi takrorlasin"), true),
                self::button('both', __("Qo'ng'iroq va ovqat")),
                self::button('bell', __("Faqat qo'ng'iroq")),
                self::button('food', __('Faqat ovqat')),
                self::button('restart', __('Refleksni unuttirish')),
            ],
            'readouts' => ['trials' => __('Birga takrorlangan'), 'link' => __("Bog'lanish kuchi"), 'drops' => __("So'lak tomchilari")],
            'labels' => [
                'hear' => __('eshitish markazi'),
                'eat' => __('ovqat markazi'),
                'spit' => __("so'lak bezi"),
                'linkTitle' => __("Vaqtinchalik bog'lanish"),
                'titles' => ['wait' => __('Kutish'), 'both' => __("Qo'ng'iroq bilan ovqat"), 'bell' => __("Yolg'iz qo'ng'iroq"), 'food' => __("Yolg'iz ovqat")],
                'notes' => [
                    'wait' => __('Tugmalardan birini bosing.'),
                    'both' => __("Ikki markaz bir vaqtda qo'zg'aladi, ular orasida yo'l ochiladi."),
                    'bell' => __('Shartli refleks ishladi, lekin ovqatsiz har safar kuchsizlanadi.'),
                    'weak' => __("Bog'lanish hali kuchsiz: so'lak deyarli ajralmaydi."),
                    'food' => __("Shartsiz refleks: so'lak o'rgatilmasdan ajraladi."),
                ],
            ],
            'theory' => __("Shartsiz refleks tug'ma: ovqat og'izga tushsa so'lak ajraladi. Shartli refleks hayot davomida hosil bo'ladi: qo'ng'iroq bir necha marta ovqat bilan birga takrorlansa, miyada vaqtinchalik bog'lanish paydo bo'ladi. Ovqat berilmay qo'yilsa, u so'nadi. Buni I. P. Pavlov o'rgangan."),
            'formula' => null,
            'tasks' => [__("Necha takrordan keyin qo'ng'iroqning o'zi so'lak chiqaradi?"), __("Limonni eslaganda og'iz nega sersuv bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function bodySystems(): array
    {
        return [
            'controls' => [
                self::choice('system', __('Organlar sistemasi'), [
                    'bones' => __('Tayanch (skelet)'),
                    'muscles' => __('Mushaklar'),
                    'blood' => __('Qon aylanish'),
                    'breath' => __('Nafas sistemasi'),
                    'food' => __('Hazm qilish'),
                    'urine' => __("Ayirish a'zolari"),
                    'nerve' => __('Nerv'),
                    'gland' => __('Endokrin'),
                    'skin' => __('Teri qoplami'),
                ], 'blood'),
            ],
            'readouts' => ['system' => __("Ko'rsatilgan sistema"), 'parts' => __('Asosiy organlari'), 'work' => __('Bajaradigan vazifasi')],
            'labels' => [
                'icons' => ['bones' => '🦴', 'muscles' => '💪', 'blood' => '❤️', 'breath' => '💨', 'food' => '🍎', 'urine' => '💧', 'nerve' => '🧠', 'gland' => '⚗️', 'skin' => '🖐️'],
                'traits' => [
                    'bones' => [__('206 ga yaqin suyak'), __('tayanch va himoya')],
                    'muscles' => [__('600 dan ortiq mushak'), __('harakat')],
                    'blood' => [__('yurak, tomirlar, qon'), __('moddalarni tashish')],
                    'breath' => [__("burun, traxeya, o'pka"), __('gaz almashinuvi')],
                    'food' => [__('oshqozon, jigar, ichaklar'), __('ozuqani parchalash')],
                    'urine' => [__('buyraklar, siydik pufagi'), __('qonni tozalash')],
                    'nerve' => [__('bosh va orqa miya, nervlar'), __('tez boshqaruv')],
                    'gland' => [__('gipofiz, qalqonsimon bez'), __('gormonal boshqaruv')],
                    'skin' => [__('teri, soch, tirnoq'), __('himoya, sovitish')],
                ],
                'notes' => [
                    'bones' => __("Sariq nuqtalar — bo'g'imlar."),
                    'muscles' => __('Mushak faqat qisqarib tortadi, itara olmaydi.'),
                    'blood' => __("Qizil — arteriya, ko'k — vena qoni."),
                    'breath' => __("O'pkada kislorod qonga, karbonat angidrid havoga o'tadi."),
                    'food' => __('Ingichka ichak uzunligi 6 metrga yaqin.'),
                    'urine' => __('Buyrak bir kunda 170 litrga yaqin suyuqlikni suzadi.'),
                    'nerve' => __("Signal nerv bo'ylab 120 m/s gacha tezlikda yuradi."),
                    'gland' => __("Bezlar gormonni to'g'ridan to'g'ri qonga chiqaradi."),
                    'skin' => __('Teri — tananing eng katta organi.'),
                ],
            ],
            'theory' => __("Hujayralar to'qimani, to'qimalar organni, birga ishlaydigan organlar esa sistemani hosil qiladi. Hamma sistemalar nerv va gormonlar orqali boshqarilib, yaxlit organizm bo'lib ishlaydi."),
            'formula' => null,
            'tasks' => [__('Yugurganda qaysi sistemalar birga kuchayadi?'), __('Oshqozon osti bezi nega ikki sistemaga kiradi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function bodyRegulation(): array
    {
        return [
            'controls' => [
                self::choice('event', __('Vaziyatni tanlang'), ['fear' => __("To'satdan qo'rqish"), 'sugar' => __('Shirinlik yeyish'), 'cold' => __('Sovuqqa chiqish')], 'fear'),
                self::button('again', __('Signalni qayta yuborish')),
            ],
            'readouts' => ['nerve' => __('Nerv javobi'), 'hormone' => __('Gormon javobi'), 'gap' => __('Javob vaqti')],
            'labels' => [
                'nerveWay' => __("Nerv yo'li: tez"),
                'bloodWay' => __("Gormon yo'li: qon orqali"),
                'gland' => '⚗️',
                'lasting' => __("Yo'lakcha — ta'sir muddati"),
                'icons' => ['fear' => '❤️', 'sugar' => '🩸', 'cold' => '🧥'],
                'cases' => [
                    'fear' => [__('yurak darrov tezlashadi'), __('adrenalin')],
                    'sugar' => [__("so'lak va shira ajraladi"), __('insulin')],
                    'cold' => [__('titroq, tomirlar torayadi'), __('tiroksin')],
                ],
                'gaps' => ['fear' => __('0,1 s va 10–20 s'), 'sugar' => __('1 s va bir necha daqiqa'), 'cold' => __('1 s va soatlar')],
                'notes' => [
                    'fear' => __("Nerv signali bir zumda yetadi, adrenalin esa ta'sirni daqiqalab ushlab turadi."),
                    'sugar' => __('Insulin qondagi glukozani hujayralarga kiritadi.'),
                    'cold' => __('Tiroksin moddalar almashinuvini tezlashtirib issiqlikni oshiradi.'),
                ],
            ],
            'theory' => __("Organizm ikki yo'l bilan boshqariladi. Nerv signali juda tez va aniq organga boradi, lekin qisqa ta'sir qiladi. Gormonlar qon bilan butun tanaga tarqaladi, sekinroq, lekin uzoqroq ta'sir etadi. Ikkalasi birga ishlaydi."),
            'formula' => null,
            'tasks' => [__("Qo'rqqanda yurak nega ancha vaqt tez uradi?"), __("O'sish nerv bilanmi, gormon bilanmi boshqariladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function posture(): array
    {
        return [
            'controls' => [
                self::choice('pose', __('Tana holati'), ['good' => __("To'g'ri o'tirish"), 'bent' => __("Bukchayib o'tirish"), 'phone' => __('Telefonga egilish'), 'bag' => __('Sumka bir yelkada')], 'bent'),
                self::range('hours', __('Shu holatda'), 0, 8, 1, 2, __('soat')),
            ],
            'readouts' => ['load' => __('Umurtqaga yuk'), 'risk' => __('Buzilish xavfi'), 'rest' => __('Tanaffus')],
            'labels' => [
                'low' => __('past'),
                'middle' => __("o'rta me'yorda"),
                'high' => __('yuqori'),
                'often' => __('har 40–45 daqiqada kerak'),
                'enough' => __('hozircha yetarli'),
                'notes' => [
                    'good' => __('Orqa tekis, oyoq yerda, kitob 30–35 cm uzoqda.'),
                    'bent' => __('Disklarning old qirrasi eziladi, qizil umurtqalarga qarang.'),
                    'phone' => __("Bosh oldinga egilganda bo'yin mushaklari ko'p zo'riqadi."),
                    'bag' => __('Umurtqa bir yonga egiladi va skolioz xavfi ortadi.'),
                ],
            ],
            'theory' => __("Umurtqa pog'onasining tabiiy egriklari zarbani yumshatadi. Bukchayib o'tirish yoki sumkani bir yelkada ko'tarish umurtqalararo disklarga yukni oshiradi, skolioz va bukrilikka olib kelishi mumkin. Har 40–45 daqiqada turib harakatlanish kerak. Foizlar tik holatga nisbatan taxminiy."),
            'formula' => null,
            'tasks' => [__("Partada kitob ko'zdan qancha uzoqda turishi kerak?"), __("Nega sumkani ikki yelkada ko'tarish yaxshi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function internalFluids(): array
    {
        return [
            'controls' => [
                self::choice('fluid', __('Ichki suyuqlik'), ['blood' => __('Qon'), 'tissue' => __("To'qima suyuqligi"), 'lymph' => __('Limfa')], 'tissue'),
                self::range('mass', __('Odam massasi'), 30, 100, 5, 60, __('kg')),
            ],
            'readouts' => ['fluid' => __('Kuzatilayotgan suyuqlik'), 'volume' => __('Uning hajmi'), 'water' => __('Tanadagi jami suv')],
            'labels' => [
                'names' => ['blood' => __('kapillyar'), 'tissue' => __('hujayralar'), 'lymph' => __('limfa tomiri')],
                'notes' => [
                    'blood' => __('Tana massasining taxminan 7 % ini tashkil qiladi.'),
                    'tissue' => __('Hujayralar kislorod va ozuqani faqat shu suyuqlik orqali oladi.'),
                    'lymph' => __('Klapanlar tufayli bir tomonga oqadi, limfa tugunlarida mikroblardan tozalanadi.'),
                ],
            ],
            'theory' => __("Ichki muhitni qon, to'qima suyuqligi va limfa tashkil qiladi. Plazmaning bir qismi kapillyardan chiqib to'qima suyuqligiga aylanadi, hujayralarni oziqlantiradi, ortiqchasi limfa tomirlariga yig'ilib, yana qonga qaytadi."),
            'formula' => null,
            'tasks' => [__("Oyoq shishsa, qaysi suyuqlik ko'paygan?"), __('Limfa tugunlari nega shamollaganda kattalashadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function bloodPressure(): array
    {
        return [
            'controls' => [
                self::choice('vessel', __('Qon tomiri'), ['artery' => __('Arteriya'), 'capillary' => __('Kapillyar'), 'vein' => __('Vena')], 'artery'),
                self::range('width', __('Tomir kengligi'), 50, 110, 5, 100, '%'),
                self::range('pulse', __('Yurak urishi'), 50, 150, 5, 70, __('marta/min')),
            ],
            'readouts' => ['pressure' => __('Yuqori / pastki bosim'), 'pulse' => __('Puls, bir daqiqada'), 'state' => __('Xulosa')],
            'labels' => [
                'high' => __('yuqori bosim'),
                'low' => __('past bosim'),
                'normal' => __("me'yorda"),
                'notes' => [
                    'artery' => __('Devori qalin va qayishqoq, qon tez va zarb bilan oqadi.'),
                    'capillary' => __('Devori bir qavat hujayra: gaz va ozuqa shu yerda almashadi.'),
                    'vein' => __('Devori yupqa, klapanlari qonni orqaga qaytarmaydi.'),
                ],
            ],
            'theory' => __("Yurak qisqarganda yuqori (sistolik), bo'shashganda pastki (diastolik) bosim o'lchanadi. Sog'lom kattalarda u 120/80 mm simob ustuniga yaqin. Tomirlar toraysa yoki yurak tez ishlasa, bosim ko'tariladi. Bu yerdagi sonlar o'quv modeli uchun."),
            'formula' => null,
            'tasks' => [__('Nega arteriya devori venanikidan qalin?'), __("Sho'r ovqat bosimga qanday ta'sir qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lungHealth(): array
    {
        return [
            'controls' => [
                self::choice('state', __("O'pka holati"), ['clean' => __("Sog'lom o'pka"), 'smoke' => __("Tutun ta'siri"), 'flu' => __('Gripp va bronxit'), 'pneumonia' => __('Pnevmoniya')], 'smoke'),
                self::range('years', __('Tutun bilan yillar'), 0, 40, 1, 20, __('yil'), ['state' => ['smoke']]),
            ],
            'readouts' => ['oxygen' => __('Qondagi kislorod'), 'volume' => __("O'pka sig'imi"), 'cilia' => __('Kiprikchalar')],
            'labels' => [
                'ciliaTitle' => __('Bronx kiprikchalari'),
                'dead' => __("ko'pi nobud bo'lgan"),
                'weak' => __('sust ishlaydi'),
                'work' => __('changni haydaydi'),
                'notes' => [
                    'clean' => __("Alveolalar devori yupqa, kislorod qonga erkin o'tadi."),
                    'smoke' => __("Qatron to'planadi, alveola devorlari yemiriladi."),
                    'flu' => __("Virus kiprikchali hujayralarni zararlaydi, shilimshiq ko'payadi."),
                    'pneumonia' => __("Alveolalar suyuqlikka to'lgan: shifokor va antibiotik kerak."),
                ],
            ],
            'theory' => __("Nafas yo'llaridagi kiprikchalar changni tashqariga haydaydi. Tutun ularni falaj qiladi, qatron alveolalarni qoplaydi. Pnevmoniyada alveolalar suyuqlikka to'lib, kislorod qonga o'ta olmaydi. Oldini olish: chekmaslik, emlanish, xonani shamollatish. Sonlar taxminiy model."),
            'formula' => null,
            'tasks' => [__("Chekuvchi ertalab nega yo'taladi?"), __('Passiv chekish zararlimi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function vitamins(): array
    {
        return [
            'controls' => [
                self::choice('vitamin', __('Vitaminni tanlang'), ['a' => __('A vitamini'), 'b' => __('B₁ vitamini'), 'c' => __('C vitamini'), 'd' => __('D vitamini')], 'c'),
                self::range('food', __('Ovqatdagi miqdori'), 0, 150, 10, 60, '%'),
            ],
            'readouts' => ['need' => __('Nima uchun kerak'), 'solve' => __('Nimada eriydi'), 'state' => __('Organizm holati')],
            'labels' => [
                'over' => __("me'yordan ortiq"),
                'fine' => __('yetarli'),
                'traits' => [
                    'a' => [__("ko'rish, teri"), __("yog'da"), __("shabko'rlik")],
                    'b' => [__('nerv, energiya'), __('suvda'), __('beri-beri')],
                    'c' => [__('tomir, immunitet'), __('suvda'), __('singa: milk qonaydi')],
                    'd' => [__('suyak, tish'), __("yog'da"), __('raxit: suyak yumshaydi')],
                ],
                'notes' => [
                    'a' => __('Sabzidagi karotindan organizm A vitamini hosil qiladi.'),
                    'b' => __("Donning po'stida ko'p, oq unda kam."),
                    'c' => __("Na'matak, qalampir va limonda ko'p, qaynatganda parchalanadi."),
                    'd' => __("Quyosh nurida terida ham hosil bo'ladi."),
                    'low' => __("Vitamin yetishmayapti: belgilar paydo bo'ladi."),
                ],
            ],
            'data' => [
                'letter' => ['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'],
                'vitamins' => [
                    'a' => ['foods' => ['🥕', '🥚', '🥛'], 'body' => '👁️', 'tint' => '#FF9F55'],
                    'b' => ['foods' => ['🌾', '🥜', '🥩'], 'body' => '🧠', 'tint' => '#C9A3FF'],
                    'c' => ['foods' => ['🍋', '🌶️', '🍓'], 'body' => '🦷', 'tint' => '#FFD15C'],
                    'd' => ['foods' => ['🐟', '🥚', '☀️'], 'body' => '🦴', 'tint' => '#7FD3FF'],
                ],
            ],
            'theory' => __("Vitaminlar juda oz miqdorda kerak, lekin organizm ularning ko'pini o'zi yasay olmaydi. Yetishmasa avitaminoz yoki gipovitaminoz rivojlanadi. A, D, E, K — yog'da, C va B guruhi — suvda eriydi."),
            'formula' => null,
            'tasks' => [__("Sabzini nega yog' bilan yeyish kerak?"), __('Qishda D vitamini nega kamayadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function foodSafety(): array
    {
        return [
            'controls' => [
                self::choice('dish', __('Ovqat turi'), ['meat' => __("Go'shtli taom"), 'milk' => __('Sut'), 'salad' => __('Salat')], 'meat'),
                self::range('heat', __('Saqlash harorati'), 0, 90, 1, 30, '°C'),
                self::toggle('clean', __("Qo'l va idish toza"), true),
            ],
            'readouts' => ['hours' => __("O'tgan vaqt"), 'count' => __('Bakteriyalar soni'), 'state' => __('Yeyish mumkinmi')],
            'labels' => [
                'hour' => __('soat'),
                'million' => __('mln'),
                'zone' => __('xavfli harorat'),
                'danger' => __("yo'q, zaharlaydi"),
                'care' => __('yaxshilab qizdiring'),
                'safe' => __('xavfsiz'),
                'notes' => [
                    'meat' => __("Go'shtli taom oqsilga boy, bakteriya uchun qulay muhit."),
                    'milk' => __('Pasterlangan sutni ham muzlatkichda saqlash kerak.'),
                    'salad' => __("Ko'katni oqar suvda yuvish zarur."),
                    'warm' => __('Bakteriya uchun eng qulay harorat.'),
                    'cold' => __("Ko'payish deyarli to'xtaydi, lekin bakteriyalar tirik."),
                    'hot' => __("Yuqori haroratda bakteriyalar nobud bo'ladi."),
                ],
            ],
            'data' => ['dishes' => ['meat' => '🍖', 'milk' => '🥛', 'salad' => '🥗']],
            'theory' => __("5–60 °C oralig'ida bakteriyalar tez ko'payadi, 37 °C atrofida har 20 daqiqada ikki baravar ortadi. Muzlatkich ko'payishni sekinlashtiradi, lekin o'ldirmaydi; yaxshi qizdirish ko'pchiligini nobud qiladi. Model taxminiy hisoblaydi."),
            'formula' => null,
            'tasks' => [__('Issiq kunda osh necha soat turishi mumkin?'), __("Qo'l yuvish boshlang'ich sonni necha barobar kamaytirgan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function nutrientMetabolism(): array
    {
        return [
            'controls' => [
                self::choice('food', __('Ozuqa moddasi'), ['protein' => __('Oqsil'), 'fat' => __("Yog' moddasi"), 'carb' => __('Uglevod'), 'water' => __('Suv va tuzlar')], 'protein'),
                self::range('mass', __('Yeyilgan massa'), 10, 150, 10, 80, __('g')),
            ],
            'readouts' => ['now' => __('Hozirgi bosqich'), 'energy' => __('Ajraladigan energiya'), 'end' => __('Yakuniy mahsulot')],
            'labels' => [
                'energyTitle' => __('Energiya ulushi'),
                'ends' => ['protein' => __('CO₂, suv, mochevina'), 'fat' => __('CO₂ va suv'), 'carb' => __('CO₂ va suv'), 'water' => __("siydik, ter, bug'")],
                'paths' => [
                    'protein' => [
                        ['🥩', __('Oqsilli ovqat'), __("Go'sht, tuxum, loviya, sut.")],
                        ['🧪', __('Oshqozonda parchalanish'), __('Pepsin kislotali muhitda ishlaydi.')],
                        ['🔗', __('Aminokislotalar'), __("Ingichka ichakda qonga so'riladi.")],
                        ['💪', __("O'z oqsilimiz"), __('Mushak, ferment va gormonlar quriladi.')],
                        ['💧', __('Mochevina'), __('Azotli qoldiq buyrak orqali chiqadi.')],
                    ],
                    'fat' => [
                        ['🧈', __("Yog'li ovqat"), __("Moy, yong'oq, qaymoq.")],
                        ['🟢', __("O't suyuqligi"), __("Yog'ni mayda tomchilarga ajratadi.")],
                        ['🔬', __("Glitserin va yog' kislotalar"), __("Lipaza ta'sirida hosil bo'lib limfaga so'riladi.")],
                        ['🔥', __('Energiya yoki zaxira'), __("Ortiqchasi teri ostida to'planadi.")],
                        ['💨', __('CO₂ va suv'), __("O'pka va buyrak orqali chiqadi.")],
                    ],
                    'carb' => [
                        ['🍞', __('Kraxmalli ovqat'), __('Non, guruch, kartoshka.')],
                        ['👄', __("Og'izda boshlanadi"), __("So'lakdagi amilaza kraxmalni parchalaydi.")],
                        ['🩸', __('Qondagi glukoza'), __("Me'yori 3,3–5,5 mmol/l.")],
                        ['⚡', __('Hujayrada energiya'), __("Ortiqchasi jigarda glikogen bo'ladi.")],
                        ['💨', __('CO₂ va suv'), __('Nafas bilan chiqib ketadi.')],
                    ],
                    'water' => [
                        ['🚰', __('Suv ichish'), __('Kuniga 1,5–2,5 litr kerak.')],
                        ['🌀', __("Yo'g'on ichakda so'rilish"), __("Suv va tuzlar qonga o'tadi.")],
                        ['🫀', __("Qon va to'qimalar"), __('Moddalarni eritib tashiydi.')],
                        ['🧂', __('Tuzlar muvozanati'), __('Na, K, Ca nerv va mushak uchun zarur.')],
                        ['💦', __('Ter va siydik'), __('Ortiqcha suv va qoldiqlar chiqadi.')],
                    ],
                ],
            ],
            'data' => [
                'kcal' => ['protein' => 4.1, 'fat' => 9.3, 'carb' => 4.1, 'water' => 0],
                'tints' => ['protein' => '#FF8F7A', 'fat' => '#FFD15C', 'carb' => '#8FD45F', 'water' => '#6FC7FF'],
            ],
            'theory' => __("Oqsillar aminokislotalarga, yog'lar glitserin va yog' kislotalariga, uglevodlar glukozaga parchalanadi. Ulardan hujayra o'z moddalarini quradi (assimilyatsiya) yoki energiya oladi (dissimilyatsiya). 1 g oqsil va uglevod 17,2 kJ, yog' 38,9 kJ beradi."),
            'formula' => 'E = m · q',
            'tasks' => [__("100 g yog' necha gramm uglevodga teng energiya beradi?"), __('Ortiqcha shirinlik nimaga aylanadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function basalMetabolism(): array
    {
        return [
            'controls' => [
                self::choice('sex', __('Kim uchun'), ['boy' => __("O'g'il bola, erkak"), 'girl' => __('Qiz bola, ayol')], 'boy'),
                self::range('age', __('Yoshi'), 12, 80, 1, 14, __('yoshda')),
                self::range('mass', __('Tana massasi'), 30, 110, 1, 50, __('kg')),
                self::range('height', __("Bo'yi"), 130, 200, 1, 160, __('cm')),
                self::choice('work', __('Kunlik harakat'), ['rest' => __('Kam harakat'), 'light' => __("O'rtacha faol"), 'sport' => __("Sport, og'ir mehnat")], 'light'),
            ],
            'readouts' => ['base' => __('Asosiy almashinuv'), 'total' => __('Kunlik ehtiyoj'), 'meals' => __('Ovqatlanish tartibi')],
            'labels' => [
                'atRest' => __('tinch holatda'),
                'perDay' => __('bir kunda'),
                'rule' => __('kuniga 4 mahal'),
                'notes' => [
                    'rest' => __("Darsda o'tirgandagi sarf asosiy almashinuvdan biroz ko'p."),
                    'light' => __('Piyoda yurish va uy ishlari sarfni bir yarim barobar oshiradi.'),
                    'sport' => __("Mashqda sarf ikki barobarga yaqinlashadi, ko'proq oqsil kerak."),
                ],
            ],
            'data' => [
                'factor' => ['rest' => 1.3, 'light' => 1.55, 'sport' => 1.9],
                'icons' => ['rest' => '🧘', 'light' => '🚶', 'sport' => '🏃'],
                'meals' => [[0.25, '#FFD15C', '🍳'], [0.4, '#FF9F55', '🍲'], [0.15, '#8FD45F', '🍎'], [0.2, '#8FB4FF', '🥗']],
            ],
            'theory' => __("Asosiy almashinuv — to'liq tinch holatda yurak, nafas va tana issiqligi uchun sarflanadigan energiya. Kunlik ehtiyoj harakatga qarab 1,3–1,9 barobar ko'p. Ovqat 4 mahalga taxminan 25 : 40 : 15 : 20 nisbatda bo'linadi."),
            'formula' => 'E = 10m + 6,25h − 5t + 5',
            'tasks' => [__("O'zingiz uchun hisoblang."), __('Nega yosh ortgan sari asosiy almashinuv kamayadi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function sleepCycle(): array
    {
        return [
            'controls' => [
                self::range('sleep', __('Uyqu davomiyligi'), 4, 10, 0.5, 8, __('soat')),
                self::range('speed', __("Ko'rsatish tezligi"), 1, 4, 1, 2, '×'),
                self::button('again', __('Tunni boshidan')),
            ],
            'readouts' => ['hour' => __('Uxlaganiga'), 'stage' => __('Uyqu fazasi'), 'cycles' => __("To'liq sikllar")],
            'labels' => [
                'hours' => __('soat'),
                'stages' => ['awake' => __("uyg'oq holat"), 'light' => __('yengil uyqu'), 'deep' => __('chuqur uyqu'), 'dream' => __('tez uyqu: tush')],
                'notes' => [
                    'awake' => __("Miya to'lqinlari mayda va tez-tez."),
                    'light' => __("Yurak urishi sekinlashadi, uyg'otish oson."),
                    'deep' => __("To'lqinlar sekin va baland, tana tiklanadi."),
                    'dream' => __("Ko'z tez harakatlanadi, mushaklar bo'sh, miya faol."),
                ],
            ],
            'theory' => __("Uyqu sekin va tez fazalardan iborat bo'lib, ular 90 daqiqalik siklda almashadi. Chuqur uyquda tana tiklanadi, o'sish gormoni ajraladi; tez uyquda tush ko'riladi va xotira mustahkamlanadi. O'smirga 8–10 soat uyqu kerak."),
            'formula' => null,
            'tasks' => [__("5 soat uxlagan odam qaysi fazadan ko'p yo'qotadi?"), __('Uyqudan oldin telefon nega zararli?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function senseOrgans(): array
    {
        return [
            'controls' => [
                self::choice('sense', __('Sezgi turi'), [
                    'smell' => __('Hid bilish'),
                    'taste' => __("Ta'm bilish"),
                    'touch' => __('Teri sezgisi'),
                    'sight' => __("Ko'rish sezgisi"),
                    'hearing' => __('Eshitish'),
                ], 'smell'),
                self::range('power', __("Ta'sirlovchi kuchi"), 0, 100, 5, 55, '%'),
            ],
            'readouts' => ['cell' => __('Retseptori'), 'zone' => __('Miyadagi markazi'), 'feel' => __('Sezgi natijasi')],
            'labels' => [
                'steps' => [__("ta'sir va retseptor"), __("sezgi a'zosi"), __("miya po'stlog'i")],
                'nothing' => __('sezilmaydi'),
                'good' => __('aniq seziladi'),
                'strong' => __('juda kuchli'),
                'traits' => [
                    'smell' => [__('burun shilliq pardasida'), __("chakka bo'lagi")],
                    'taste' => [__("til so'rg'ichlarida"), __("chakka va tepa bo'laklari")],
                    'touch' => [__('terida, uchlari sezgir'), __("tepa bo'lagi")],
                    'sight' => [__("to'r pardada"), __("ensa bo'lagi")],
                    'hearing' => [__("chig'anoqda"), __("chakka bo'lagi")],
                ],
                'notes' => [
                    'smell' => __('Odam minglab hidni ajrata oladi.'),
                    'taste' => __("Til shirin, sho'r, nordon, achchiq va umami ta'mini biladi."),
                    'touch' => __('Barmoq uchida retseptorlar eng zich joylashgan.'),
                    'sight' => __("Axborotning 80–90 % ini ko'z orqali olamiz."),
                    'hearing' => __('Odam 20 dan 20 000 Hz gacha tovushni eshitadi.'),
                    'weak' => __("Ta'sir sezgirlik ostonasidan past."),
                ],
            ],
            'data' => [
                'senses' => [
                    'smell' => ['source' => '🌹', 'organ' => '👃', 'tint' => '#FF9FC0', 'spot' => [0.15, 0.42]],
                    'taste' => ['source' => '🍋', 'organ' => '👅', 'tint' => '#FFD15C', 'spot' => [0.05, 0.2]],
                    'touch' => ['source' => '🌵', 'organ' => '✋', 'tint' => '#8FD45F', 'spot' => [0.05, -0.45]],
                    'sight' => ['source' => '💡', 'organ' => '👁️', 'tint' => '#7FC8FF', 'spot' => [0.68, 0]],
                    'hearing' => ['source' => '🎵', 'organ' => '👂', 'tint' => '#C9A3FF', 'spot' => [-0.1, 0.33]],
                ],
            ],
            'theory' => __("Analizator uch qismdan iborat: retseptor, sezuvchi nerv va bosh miya po'stlog'idagi markaz. Sezgi miyada hosil bo'ladi. Juda kuchsiz ta'sir sezilmaydi — bu sezgirlik ostonasi."),
            'formula' => null,
            'tasks' => [__("Tumov bo'lganda ovqat ta'mi nega bilinmaydi?"), __("Retseptor sog', nerv uzilgan bo'lsa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function humanReproduction(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Nimani ko'rsatish"), ['cells' => __("Urug'lanish va jins"), 'cycle' => __('Gormonal sikl')], 'cells'),
                self::button('again', __('Hisobni boshidan')),
            ],
            'readouts' => ['sets' => __("To'plam yoki shilliq qavat"), 'now' => __('Hozirgi holat'), 'count' => __('Hisob yoki kun')],
            'labels' => [
                'girl' => __('XX — qiz bola'),
                'boy' => __("XY — o'g'il bola"),
                'wait' => __('hujayralar yaqinlashmoqda'),
                'half' => __('Ehtimollik: 50 % va 50 %'),
                'estrogen' => __('estrogen'),
                'progesterone' => __('progesteron'),
                'liningTitle' => __('bachadon shilliq qavati'),
                'lining' => [__('yangilanadi'), __('qalin'), __('juda qalin')],
                'phases' => [__('follikul yetiladi'), __('ovulyatsiya'), __('sariq tana fazasi')],
                'notes' => [
                    'cells' => __("Ko'p takrorlangan sari XX va XY soni tenglashib boradi."),
                    'cycle' => __('Estrogen shilliq qavatni qalinlashtiradi, progesteron uni saqlab turadi.'),
                ],
            ],
            'theory' => __("Jinsiy hujayralarda 23 tadan xromosoma bor. Urug'langanda ular qo'shilib, 46 xromosomali zigota hosil bo'ladi. Tuxum hujayrada doim X, spermatozoidda X yoki Y bo'ladi, shuning uchun bolaning jinsi spermatozoidga bog'liq. Ayol organizmida gormonlar taxminan 28 kunlik siklni boshqaradi."),
            'formula' => '23 + 23 = 46',
            'tasks' => [__("Nega o'g'il va qiz bola ehtimoli teng?"), __("Progesteron qachon eng ko'p bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function prenatalGrowth(): array
    {
        return [
            'controls' => [
                self::range('week', __('Homiladorlik haftasi'), 1, 40, 1, 20, ''),
            ],
            'readouts' => ['length' => __("Bo'yi taxminan"), 'mass' => __('Vazni taxminan'), 'phase' => __('Rivojlanish davri')],
            'labels' => [
                'week' => __('hafta'),
                'tiny' => __('1 g dan kam'),
                'phases' => [
                    __('zigota va maydalanish'),
                    __("embrion: a'zolar shakllanadi"),
                    __('homila: harakat boshlanadi'),
                    __("tez o'sish davri"),
                    __("tug'ilishga tayyorlanish"),
                ],
                'notes' => [
                    __("Zigota bo'linib, bachadon devoriga birikadi."),
                    __("4-haftadan yurak uradi, qo'l-oyoq kurtaklari chiqadi."),
                    __("Yuz, barmoqlar shakllangan, yo'ldosh to'liq ishlaydi."),
                    __('Ona bolaning qimirlashini sezadi, u tovush eshita boshlaydi.'),
                    __("O'pka yetiladi, teri ostida yog' to'planadi."),
                ],
            ],
            'theory' => __("Homiladorlik taxminan 40 hafta davom etadi. Dastlabki 8 haftada barcha a'zolar shakllanadi — bu embrion davri, keyin homila asosan o'sadi. Bola yo'ldosh va kindik tizimchasi orqali kislorod va ozuqa oladi."),
            'formula' => null,
            'tasks' => [__('Nega dastlabki uch oy eng xavfli davr?'), __("Bo'yi qaysi haftalarda eng tez o'sadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function healthyLife(): array
    {
        return [
            'controls' => [
                self::range('sleep', __('Kechki uyqu'), 4, 12, 0.5, 7, __('soat')),
                self::range('move', __('Kunlik harakat'), 0, 120, 10, 30, __('min')),
                self::range('greens', __('Meva va sabzavot'), 0, 8, 1, 2, __('porsiya')),
                self::range('screen', __('Ekran oldida'), 0, 10, 0.5, 4, __('soat')),
                self::toggle('smoke', __('Chekish yoki veyp'), false),
            ],
            'readouts' => ['score' => __('Salomatlik bahosi'), 'mood' => __('Umumiy holat'), 'advice' => __('Birinchi maslahat')],
            'labels' => [
                'title' => __('Kun tartibi'),
                'parts' => [__('uyqu'), __('harakat'), __('ovqat'), __('ekran')],
                'great' => __("a'lo"),
                'middle' => __("o'rta darajada"),
                'poor' => __('yomon'),
                'keep' => __('shunday davom eting'),
                'advice' => [
                    __('9 soatga yaqin uxlang'),
                    __("ko'proq harakatlaning"),
                    __("meva-sabzavotni ko'paytiring"),
                    __('ekran vaqtini qisqartiring'),
                    __('zararli odatni tashlang'),
                ],
                'notes' => [
                    'smoke' => __("Nikotin tomirlarni toraytiradi va tez o'rgatib qo'yadi."),
                    'good' => __("Tana va miya to'liq quvvatda ishlaydi."),
                    'poor' => __("Eng past ko'rsatkichdan boshlang."),
                ],
            ],
            'theory' => __("Salomatlikning yarmidan ko'pi turmush tarziga bog'liq: to'yib uxlash, kuniga kamida 60 daqiqa harakat, 5 ulush meva va sabzavot, ekranga kam vaqt, zararli odatlardan voz kechish. Ko'rsatkich — shartli o'quv bahosi."),
            'formula' => null,
            'tasks' => [__("O'zingizning bugungi kuningizni kiriting."), __("Qaysi odatni o'zgartirish eng oson?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function cellMatter(): array
    {
        return [
            'controls' => [
                self::choice('view', __("Tarkibni ko'rish"), ['matter' => __('Moddalar'), 'elements' => __('Kimyoviy elementlar')], 'matter'),
                self::choice('tissue', __("To'qima turi"), ['muscle' => __('Mushak'), 'fat' => __("Yog' to'qimasi"), 'bone' => __('Suyak'), 'potato' => __('Kartoshka')], 'muscle') + ['showIf' => ['view' => ['matter']]],
                self::range('mass', __("To'qima massasi"), 1, 40, 1, 20, __('kg'), ['view' => ['matter']]),
            ],
            'readouts' => ['main' => __("Eng ko'pi"), 'water' => __('Suv yoki guruh')],
            'labels' => [
                'group' => 'O, C, H, N — 98 %',
                'elements' => [__('Kislorod O'), __('Uglerod C'), __('Vodorod H'), __('Azot N'), 'Ca, P, K, S…', 'Fe, Zn, I…'],
                'matter' => [__('Suv'), __('Oqsillar'), __("Yog'lar"), __('Uglevodlar'), __('Mineral tuzlar'), __('Boshqalar')],
                'notes' => [
                    'elements' => __('Uglerod barcha organik moddalarning asosi.'),
                    'muscle' => __("Mushakda oqsil ko'p: aktin va miozin."),
                    'fat' => __("Yog' to'qimasida suv kam, energiya zaxirasi katta."),
                    'bone' => __('Suyakka qattiqlikni kalsiy tuzlari beradi.'),
                    'potato' => __("O'simlik hujayrasida zaxira uglevod — kraxmal."),
                ],
            ],
            'data' => [
                'tints' => ['#6FC7FF', '#FF8F7A', '#FFD15C', '#8FD45F', '#C9A3FF', '#F4F7FF'],
                'elements' => [65, 18, 10, 3, 3.9, 0.1],
                'tissues' => [
                    'muscle' => [75, 20, 2.5, 1, 1, 0.5],
                    'fat' => [12, 3, 84, 0.3, 0.2, 0.5],
                    'bone' => [22, 18, 10, 0.5, 48, 1.5],
                    'potato' => [76, 2, 0.2, 19.8, 1.1, 0.9],
                ],
            ],
            'theory' => __("Hujayra massasining 98 % ini to'rtta element — kislorod, uglerod, vodorod va azot tashkil qiladi. Moddalar ichida suv eng ko'p, organik moddalardan oqsillar yetakchi. Makroelementlar foizning o'ndan birlarini, mikroelementlar mingdan birlarini tashkil etadi."),
            'formula' => null,
            'tasks' => [__('Nega suyakda suv kam?'), __("Yod oz bo'lsa ham nega zarur?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function reproductionTypes(): array
    {
        return [
            'controls' => [
                self::choice('way', __("Ko'payish usuli"), [
                    'split' => __("Oddiy bo'linish"),
                    'bud' => __('Kurtaklanish'),
                    'spore' => __('Spora hosil qilish'),
                    'plant' => __("Vegetativ ko'payish"),
                    'sexual' => __("Jinsiy ko'payish"),
                ], 'split'),
            ],
            'readouts' => ['parents' => __('Ota-onalar soni'), 'likeness' => __("Avlodning o'xshashligi"), 'example' => __('Qaysi organizmda')],
            'labels' => [
                'same' => __('ona organizmga aynan'),
                'mixed' => __('har biri har xil'),
                'examples' => [
                    'split' => __('bakteriya, amyoba'),
                    'bud' => __('achitqi, gidra'),
                    'spore' => __("zamburug', qirqquloq"),
                    'plant' => __('qulupnay, kartoshka'),
                    'sexual' => __("ko'pchilik hayvon va gullilar"),
                ],
                'notes' => [
                    'split' => __("Bakteriya qulay sharoitda har 20 daqiqada bo'linadi."),
                    'bud' => __("Kurtak ona tanada o'sib, keyin ajraladi."),
                    'spore' => __("Bitta zamburug' milliardlab spora sochadi."),
                    'plant' => __('Gajak ildiz otib, yangi tup beradi.'),
                    'sexual' => __("Meyoz va urug'lanish xilma-xillik beradi."),
                ],
            ],
            'theory' => __("Jinssiz ko'payishda bitta organizm qatnashadi va avlod unga irsiy jihatdan aynan o'xshaydi: bo'linish, kurtaklanish, spora, vegetativ ko'payish. Jinsiy ko'payishda gametalar qo'shiladi, avlodda belgilar yangicha birikadi."),
            'formula' => null,
            'tasks' => [__("Bog'bon navni saqlash uchun nega qalamcha ishlatadi?"), __("Muhit o'zgarsa qaysi usul foydaliroq?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function incompleteDominance(): array
    {
        return [
            'controls' => [
                self::choice('mother', __("Ona o'simlik"), ['RR' => __('Qizil RR'), 'Rr' => __('Pushti Rr'), 'rr' => __('Oq rr')], 'Rr'),
                self::choice('father', __("Ota o'simlik"), ['RR' => __('Qizil RR'), 'Rr' => __('Pushti Rr'), 'rr' => __('Oq rr')], 'Rr'),
                self::button('more', __("Yana 100 ta urug'")),
                self::button('restart', __("Urug'larni tozalash")),
            ],
            'readouts' => ['ratio' => __('Kutilgan nisbat'), 'colours' => __('Qizil / pushti / oq'), 'count' => __("Undirilgan urug'lar")],
            'labels' => [
                'title' => __('Avlod rangi'),
                'alike' => __('hammasi bir xil'),
                'kinds' => [__('qizil'), __('pushti'), __('oq')],
                'notes' => [
                    'one' => __('Avlodning hammasi bir xil rangda.'),
                    'two' => __('Ikki xil rang teng nisbatda.'),
                    'three' => __("Uch xil rang: pushtilar ikki baravar ko'p."),
                ],
            ],
            'theory' => __("Chala dominantlikda geterozigota (Rr) oraliq belgiga ega: qizil va oq nomozshomgulning duragayi pushti bo'ladi. F₂ da fenotip bo'yicha ham, genotip bo'yicha ham nisbat 1 : 2 : 1."),
            'formula' => 'Rr × Rr → 1RR : 2Rr : 1rr',
            'tasks' => [__('Pushti gulni oq bilan chatishtiring.'), __('Nega faqat qizil gulli navni saqlash oson?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function geneInteraction(): array
    {
        return [
            'controls' => [
                self::choice('type', __("Ta'sir turi"), ['help' => __('Komplementariya'), 'mask' => __('Epistaz'), 'sum' => __('Polimeriya')], 'help'),
            ],
            'readouts' => ['ratio' => __('F₂ dagi nisbat'), 'trait' => __("O'rganilgan belgi"), 'example' => __('Belgi egasi')],
            'labels' => [
                'traits' => [
                    'help' => ['9 : 7', __('gul rangi'), __("xushbo'y no'xat")],
                    'mask' => ['12 : 3 : 1', __('meva rangi'), __('qovoq')],
                    'sum' => ['1 : 4 : 6 : 4 : 1', __('don rangi'), __("bug'doy")],
                ],
                'notes' => [
                    'help' => __("A va B genlari birga bo'lsagina gul rangli bo'ladi."),
                    'mask' => __("A geni bo'lsa, B ning ta'siri ko'rinmaydi."),
                    'sum' => __("Dominant genlar qancha ko'p bo'lsa, don shuncha to'q."),
                ],
            ],
            'data' => [
                'tints' => ['help' => ['#C94FD0', '#F4F7FF'], 'mask' => ['#F4F7FF', '#FFD15C', '#5FB54E'], 'sum' => ['#FFF4DC', '#F2C9A0', '#E0956A', '#C25A3E', '#8A2A1E']],
                'icons' => ['help' => 'none', 'mask' => 'none', 'sum' => 'dots'],
            ],
            'theory' => __("Bitta belgini bir necha gen boshqarishi mumkin. Komplementar ta'sirda belgi ikki dominant gen birga bo'lsa yuzaga chiqadi (9 : 7), epistazda bir gen ikkinchisini to'sadi (12 : 3 : 1), polimeriyada genlar ta'siri qo'shiladi (1 : 4 : 6 : 4 : 1)."),
            'formula' => null,
            'tasks' => [__('Teri rangi qaysi turga kiradi?'), __("9 : 7 dagi 7 qanday qo'shiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function linkedGenes(): array
    {
        return [
            'controls' => [
                self::range('far', __('Genlar orasi'), 1, 50, 1, 17, __('morganida')),
                self::toggle('crossing', __('Krossingover boradi'), true),
                self::button('more', __('200 ta gameta')),
            ],
            'readouts' => ['swap' => __('Kutilgan krossover'), 'gametes' => __("Hosil bo'lgan gametalar"), 'found' => __('Yangi birikmalar')],
            'labels' => [
                'title' => __("Gametalar hosil bo'lishi"),
                'unit' => __('morganida'),
                'crossing' => __('Krossingover'),
                'linked' => __("To'liq birikish: faqat AB va ab"),
                'notes' => [
                    'near' => __("Genlar yaqin: ular deyarli doim birga o'tadi."),
                    'far' => __('Genlar uzoq: xuddi turli xromosomadagidek mustaqil.'),
                    'full' => __("Erkak drozofilada krossingover bo'lmaydi."),
                ],
            ],
            'theory' => __("Bir xromosomada joylashgan genlar birga irsiylanadi — bu Morgan qonuni. Meyozda gomologik xromosomalar bo'lak almashsa (krossingover), yangi birikmali gametalar hosil bo'ladi. Krossingover foizi genlar orasidagi masofaga teng: 1 % = 1 morganida."),
            'formula' => '1 % = 1 M',
            'tasks' => [__("Masofa 17 morganida bo'lsa, Ab gameta necha foiz?"), __("Nega 50 % dan ko'p bo'lmaydi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function modificationVariability(): array
    {
        return [
            'controls' => [
                self::choice('trait', __("O'rganiladigan belgi"), ['plant' => __("O'simlik bo'yi"), 'rabbit' => __('Himolay quyoni rangi'), 'milk' => __('Sigir suti')], 'plant'),
                self::range('care', __('Issiqlik, suv yoki yem'), 0, 100, 5, 60, '%'),
            ],
            'readouts' => ['value' => __('Belgi qiymati'), 'range' => __('Reaksiya normasi'), 'gene' => __('Genotip')],
            'labels' => [
                'same' => __("o'zgarmaydi"),
                'curve' => __('variatsion egri chiziq'),
                'notes' => [
                    'plant' => __("Suv va yorug'lik yetarli bo'lsa, o'simlik yuqori chegaraga yetadi."),
                    'rabbit' => __("30 °C dan sovuq joyda junda qora pigment hosil bo'ladi."),
                    'milk' => __("Yem yaxshilansa sut ko'payadi, lekin zot chegarasidan oshmaydi."),
                ],
            ],
            'theory' => __("Modifikatsiya — muhit ta'sirida belgining o'zgarishi, genotip esa o'zgarmaydi va u avlodga o'tmaydi. Belgi o'zgara oladigan chegara reaksiya normasi deyiladi. Ko'p o'lchov natijalari variatsion egri chiziqni beradi: o'rtacha qiymatlar eng ko'p uchraydi."),
            'formula' => null,
            'tasks' => [__("Quyonning sovuqda o'sgan juni nega qora?"), __("Sigir naslli bo'lsa-yu, yem yetishmasa-chi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function pedigree(): array
    {
        return [
            'controls' => [
                self::choice('mode', __('Irsiylanish turi'), ['dominant' => __('Dominant belgi'), 'recessive' => __('Retsessiv belgi'), 'linked' => __('X bilan birikkan')], 'recessive'),
                self::toggle('genes', __("Genotiplarni ko'rsatish"), true),
                self::toggle('carriers', __('Tashuvchilarni belgilash'), true),
                self::button('next', __('Boshqa oila')),
            ],
            'readouts' => ['ill' => __("Belgi namoyon bo'lgan"), 'carriers' => __('Tashuvchilar'), 'chance' => __("Boshlang'ich juftda ehtimol")],
            'labels' => [
                'man' => __('erkak'),
                'woman' => __('ayol'),
                'trait' => __('belgi bor'),
                'chances' => ['dominant' => '50 %', 'recessive' => '25 %', 'linked' => __("o'g'illarda 50 %")],
                'notes' => [
                    'dominant' => __('Bitta A yetarli: belgi avlod sakramaydi.'),
                    'recessive' => __("Faqat aa da namoyon bo'ladi, Aa — sog'lom tashuvchi."),
                    'linked' => __("O'g'il bolada bitta X bor, shuning uchun bitta a yetarli."),
                ],
            ],
            'theory' => __("Odam irsiyatini shajara, egizaklar, sitogenetik va biokimyoviy usullar bilan o'rganadilar. Shajarada kvadrat — erkak, doira — ayol. Dominant belgi har avlodda, retsessiv belgi avlod oralatib uchraydi, X bilan birikkan retsessiv kasallik (gemofiliya) asosan o'g'il bolalarda namoyon bo'ladi."),
            'formula' => null,
            'tasks' => [__("Sog'lom ota-onadan kasal bola tug'ilsa, belgi qanday?"), __('Yaqin qarindoshlar nikohi nega xavfli?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function selectionMethods(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Seleksiya usuli'), ['choice' => __('Tanlash'), 'cross' => __('Duragaylash, geterozis'), 'inbred' => __('Inbriding'), 'poly' => __('Poliploidiya')], 'cross'),
                self::range('strict', __("Tanlash qat'iyligi"), 10, 90, 10, 60, '%', ['way' => ['choice']]),
            ],
            'readouts' => ['generation' => __('Hozirgi avlod'), 'yield' => __("O'rtacha hosil"), 'variety' => __('Natija misoli')],
            'labels' => [
                'variety' => ['choice' => __('paxta navlari'), 'cross' => __("duragay makkajo'xori"), 'inbred' => __('sof liniyalar'), 'poly' => __("poliploid bug'doy, lavlagi")],
                'notes' => [
                    'choice' => __("Eng yaxshi o'simliklarning urug'i ekiladi, lekin o'sish asta to'xtaydi."),
                    'cross' => __('F₁ eng kuchli, keyingi avlodlarda belgilar ajraladi.'),
                    'inbred' => __('Yaqin qarindoshlarni chatishtirish avlodni kuchsizlantiradi, lekin belgini mustahkamlaydi.'),
                    'poly' => __("Kolxitsin xromosomalar ajralishini to'xtatadi, hujayra yiriklashadi."),
                ],
            ],
            'theory' => __("Seleksiya yangi nav, zot va shtammlar yaratadi. Asosiy usullari: tanlash, duragaylash, inbriding, poliploidiya, sun'iy mutagenez. Uzoq duragaylarning birinchi avlodi ota-onasidan kuchli bo'ladi — bu geterozis, keyingi avlodlarda u kamayadi. Egri chiziqlar sxematik."),
            'formula' => null,
            'tasks' => [__("Fermer nega har yili duragay urug' sotib oladi?"), __("Triploid tarvuzda nega urug' yo'q?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function ecologicalFactors(): array
    {
        return [
            'controls' => [
                self::choice('group', __('Omillar guruhi'), ['abiotic' => __('Abiotik'), 'biotic' => __('Biotik'), 'human' => __('Antropogen')], 'abiotic'),
            ],
            'readouts' => ['now' => __("Hozir ta'sir qilmoqda"), 'group' => __('Tanlangan guruh'), 'kind' => __('Manbasi')],
            'labels' => [
                'animal' => '🦌',
                'kinds' => ['abiotic' => __('jonsiz tabiat'), 'biotic' => __('tirik organizmlar'), 'human' => __('inson faoliyati')],
                'factors' => [
                    'abiotic' => [
                        ['☀️', __("Yorug'lik omili"), __("Kun uzunligi ko'payish vaqtini belgilaydi.")],
                        ['🌡️', __('Harorat'), __("Jaziramada jayron tongda va kechqurun o'tlaydi.")],
                        ['💧', __('Namlik va suv'), __("Jayron suvning ko'pini o'tdan oladi.")],
                        ['💨', __('Shamol'), __('Hidni uzoqqa olib ketadi.')],
                        ['⛰️', __('Tuproq va relyef'), __("Tekis cho'lda tez yugurish mumkin.")],
                    ],
                    'biotic' => [
                        ['🌿', __("Ozuqa o'simliklari"), __("O't ko'p bo'lsa, podalar kattalashadi.")],
                        ['🐺', __("Yirtqichlar ta'siri"), __('Avvalo zaif hayvonlar ovlanadi.')],
                        ['🐑', __('Raqobat'), __("Qo'ylar ham o'sha o'tni yeydi.")],
                        ['🪱', __('Parazitlar'), __('Hayvonni kuchsizlantiradi.')],
                    ],
                    'human' => [
                        ['🔫', __('Noqonuniy ov'), __('Jayron soni keskin kamaygan sabab.')],
                        ['🛣️', __("Yo'l va to'siqlar"), __("Ko'chish yo'llarini kesib qo'yadi.")],
                        ['🏭', __('Ifloslanish'), __("Suv va o't zaharlanadi.")],
                        ['🛡️', __('Muhofaza'), __("Buxoro pitomnigida jayron ko'paytiriladi.")],
                    ],
                ],
            ],
            'theory' => __("Organizmga ta'sir qiladigan muhit sharoitlari ekologik omillar deyiladi. Abiotik — jonsiz tabiat, biotik — tirik organizmlar, antropogen — inson faoliyati ta'siri. Hammasi bir vaqtda va birga ta'sir etadi."),
            'formula' => null,
            'tasks' => [__("Uyingiz oldidagi daraxtga qaysi omillar ta'sir qiladi?"), __("Qaysi guruh eng tez o'zgaradi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function limitingFactor(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Organizm turi'), ['wheat' => __("Bug'doy"), 'cactus' => __('Kaktus'), 'fish' => __('Gulmoy baliq')], 'wheat'),
                self::range('heat', __('Issiqlik darajasi'), 0, 100, 1, 45, '%'),
                self::range('water', __('Suv miqdori'), 0, 100, 1, 30, '%'),
                self::range('food', __('Mineral yoki kislorod'), 0, 100, 1, 55, '%'),
            ],
            'readouts' => ['life' => __('Hayotchanligi'), 'limit' => __('Cheklovchi omil'), 'zone' => __('Qaysi zonada')],
            'labels' => [
                'none' => __("yo'q, hammasi yetarli"),
                'names' => [__('issiqlik'), __('suv'), __('mineral, kislorod')],
                'zones' => [__('optimum'), __("zo'riqish"), __('halokat')],
                'notes' => [
                    'good' => __('Hamma omil optimumga yaqin.'),
                    'stress' => __('Qizil taxta — cheklovchi omil, boshqasini oshirish foyda bermaydi.'),
                    'dead' => __('Bardoshlilik chegarasidan chiqib ketdi.'),
                ],
            ],
            'data' => [
                'icons' => ['wheat' => '🌾', 'cactus' => '🌵', 'fish' => '🐟'],
                'species' => ['wheat' => [[50, 24], [55, 22], [60, 27]], 'cactus' => [[78, 24], [15, 15], [35, 32]], 'fish' => [[25, 14], [90, 24], [80, 22]]],
            ],
            'theory' => __("Har bir omilning organizm uchun eng qulay qiymati — optimum, bardosh bera oladigan chegarasi esa bardoshlilik chegarasi. Libix qonuniga ko'ra, o'sishni yetishmayotgan omil cheklaydi: bochkadagi suv eng past taxtadan oshmaydi. Shelford buni ortiqcha omillarga ham kengaytirgan."),
            'formula' => null,
            'tasks' => [__("Bug'doy uchun eng yaxshi sharoitni toping."), __("Suv ortiqcha bo'lsa nega ham yomon?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function ecoFootprint(): array
    {
        return [
            'controls' => [
                self::range('meat', __("Haftada go'shtli ovqat"), 0, 14, 1, 7, __('marta')),
                self::range('car', __("Mashinada haftalik yo'l"), 0, 300, 10, 100, __('km')),
                self::range('power', __('Oylik elektr sarfi'), 0, 500, 10, 200, __('kWh')),
                self::range('waste', __('Yillik chiqindi'), 0, 500, 10, 200, __('kg')),
                self::toggle('sort', __('Chiqindini saralash'), false),
            ],
            'readouts' => ['planets' => __('Kerakli sayyoralar'), 'area' => __('Ekologik iz'), 'day' => __('Yillik zaxira yetadi')],
            'labels' => [
                'title' => __('Bizning izimiz'),
                'hectare' => __('gektar'),
                'whole' => __('butun yilga'),
                'nth' => __('-kungacha'),
                'share' => __('ovqat · transport · energiya · chiqindi'),
                'keep' => __('Barqaror turmush!'),
                'less' => __("Eng keng bo'lakni kamaytiring"),
                'notes' => [
                    'good' => __('Tabiat sarfni tiklab ulguradi.'),
                    'middle' => __('Resurslar qarzga ishlatilyapti.'),
                    'bad' => __("Bunday hayot uchun ikki yoki ko'proq Yer kerak."),
                ],
            ],
            'theory' => __("Ekologik iz — odam ishlatadigan resurslarni tiklash uchun zarur yer maydoni. Yer har bir odamga taxminan 1,6 gektar bera oladi, dunyo bo'yicha o'rtacha sarf esa 2,6 gektar atrofida. Barqaror rivojlanish — kelajak avlod ehtiyojiga zarar bermasdan yashash. Hisob soddalashtirilgan."),
            'formula' => null,
            'tasks' => [__('Izni 1 sayyoragacha tushiring.'), __("Qaysi odat eng katta ta'sir qiladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lamarckDarwin(): array
    {
        return [
            'controls' => [
                self::choice('idea', __("Qaysi ta'limot"), ['lamarck' => __('Lamark: mashq'), 'darwin' => __('Darvin: tanlanish')], 'darwin'),
            ],
            'readouts' => ['generation' => __('Avlod raqami'), 'neck' => __("O'rtacha bo'yin"), 'cause' => __("O'zgarish sababi")],
            'labels' => [
                'nth' => __('-avlod'),
                'causes' => ['lamarck' => __('organni mashq qildirish'), 'darwin' => __('tabiiy tanlanish')],
                'short' => ['lamarck' => __("Hamma bo'ynini cho'zadi, bolalari uzunroq tug'iladi"), 'darwin' => __("Kalta bo'yinlilar och qoladi, uzunlari nasl qoldiradi")],
                'notes' => [
                    'lamarck' => __("Tarixiy g'oya: muhitning rolini payqagan, lekin mexanizmi noto'g'ri."),
                    'darwin' => __('Zamonaviy fan va genetika tasdiqlagan tushuntirish.'),
                ],
            ],
            'theory' => __("Lamark organlar mashq qilinsa rivojlanadi va bu avlodga o'tadi, deb o'ylagan. Darvin esa individlar tug'ma farq qilishini, yashash uchun kurashda moslashganlari omon qolib nasl qoldirishini — tabiiy tanlanishni ko'rsatdi. Mashq bilan orttirilgan belgi irsiylanmaydi."),
            'formula' => null,
            'tasks' => [__("Sportchining bolasi mushakdor bo'lib tug'iladimi?"), __("Nega ba'zi jirafalar xiralashib yo'qoladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function camouflage(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Yashash muhiti'), ['grass' => __("Ko'kalamzor"), 'sand' => __("Qumli cho'l"), 'dark' => __('Kuygan yer')], 'grass'),
                self::choice('kind', __('Rang turi'), ['hide' => __('Himoya rangi'), 'warn' => __('Ogohlantiruvchi rang')], 'hide'),
                self::button('restart', __("Yangi qo'ng'izlar")),
            ],
            'readouts' => ['fit' => __('Muhit rangiga mos'), 'generation' => __("Yeyilgan qo'ng'izlar"), 'kind' => __('Kim omon qoladi')],
            'labels' => [
                'kinds' => ['hide' => __("ko'rinmaydiganlar"), 'warn' => __("qizil, bemaza bo'lganlar")],
                'notes' => ['hide' => __("Qush avval ko'zga tashlangan qo'ng'izni topadi."), 'warn' => __("Qush bir marta tatib ko'rgach, qizil qo'ng'izga tegmaydi.")],
            ],
            'theory' => __("Moslashishlar tabiiy tanlanish natijasidir. Himoya rangi hayvonni muhitda ko'rinmas qiladi. Zaharli yoki badbo'y hayvonlarda aksincha yorqin ogohlantiruvchi rang bo'ladi. Zararsiz tur zaharliga o'xshasa — bu mimikriya. Moslashish nisbiy: muhit o'zgarsa foydasi yo'qoladi."),
            'formula' => null,
            'tasks' => [__("Necha avloddan keyin ko'pchilik moslashdi?"), __("Oq quyon qorsiz qishda nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function speciation(): array
    {
        return [
            'controls' => [
                self::choice('way', __("Ajralish yo'li"), ['far' => __('Geografik'), 'near' => __('Ekologik')], 'far'),
                self::toggle('barrier', __("To'siq mavjud"), true),
                self::range('speed', __('Kuzatish tezligi'), 1, 4, 1, 2, '×'),
            ],
            'readouts' => ['time' => __("O'tgan vaqt"), 'gap' => __("To'plangan farq"), 'mate' => __('Chatisha oladimi')],
            'labels' => [
                'thousand' => __('ming yil'),
                'yes' => __('bemalol'),
                'rare' => __('kamdan kam'),
                'no' => __("yo'q, ikki xil tur"),
                'one' => __('Bitta tur'),
                'two' => __('Ikkita yangi tur'),
                'notes' => [
                    'none' => __("To'siq yo'q: genlar erkin aralashadi, tur bitta qoladi."),
                    'far' => __('Ikki tomonda mutatsiya va tanlanish har xil boradi.'),
                    'near' => __('Bir joyda, lekin turli ozuqada: guruhlar kam uchrashadi.'),
                    'done' => __("To'siq yo'qolsa ham endi ular chatishmaydi."),
                ],
            ],
            'theory' => __("Tur — bir-biri bilan chatishib nasldor avlod beradigan individlar to'plami. Geografik (allopatrik) tur hosil bo'lishida tog', daryo yoki dengiz populyatsiyani ajratadi, ekologik (simpatrik)da esa bir hududda ozuqa yoki vaqt farqi ajratadi. Farqlar to'plangach, ular chatishmay qo'yadi."),
            'formula' => null,
            'tasks' => [__("To'siqni olib tashlang: nima o'zgaradi?"), __('Xachir nega tur hisoblanmaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function evolutionPaths(): array
    {
        return [
            'controls' => [
                self::choice('path', __("Evolyutsiya yo'li"), ['up' => __('Aromorfoz'), 'side' => __('Idioadaptatsiya'), 'down' => __('Umumiy degeneratsiya')], 'up'),
            ],
            'readouts' => ['now' => __("Ko'rsatilgan misol"), 'level' => __('Hayot darajasi'), 'result' => __('Umumiy natija')],
            'labels' => [
                'root' => '🐁',
                'levels' => ['up' => __("ko'tariladi"), 'side' => __("o'zgarmaydi"), 'down' => __('soddalashadi')],
                'result' => __('biologik progress'),
                'cases' => [
                    'up' => [
                        ['🌿', __('Fotosintez'), __('Havoga kislorod chiqa boshladi.')],
                        ['🔬', __("Ko'p hujayralilik"), __("Hujayralar vazifani bo'lib oldi.")],
                        ['🐸', __("O'pka va oyoqlar"), __('Umurtqalilar quruqlikka chiqdi.')],
                        ['🥚', __("Po'stli tuxum"), __("Ko'payish suvga bog'liq bo'lmay qoldi.")],
                        ['🐎', __("To'rt kamerali yurak"), __("Tana harorati doimiy bo'ldi.")],
                    ],
                    'side' => [
                        ['🦇', __("Ko'rshapalak: uchish"), __('Old oyoq qanotga aylangan.')],
                        ['🐬', __('Delfin: suzish'), __('Tana suyri, oyoq suzgich.')],
                        ['🐎', __('Ot: yugurish'), __('Bitta barmoq tuyoqqa aylangan.')],
                        ['🐒', __('Maymun: daraxtda'), __('Panja shoxni ushlaydi.')],
                        ['🦔', __('Tipratikan: himoya'), __('Jun ninaga aylangan.')],
                    ],
                    'down' => [
                        ['🐛', __('Erkin yashovchi ajdod'), __("Ichagi, sezgi a'zolari bor edi.")],
                        ['👁️', __("Ko'z yo'qoladi"), __("Xo'jayin ichida yorug'lik yo'q.")],
                        ['🍽️', __("Ichak yo'qoladi"), __("Tayyor ozuqa teri orqali so'riladi.")],
                        ['🥚', __('Millionlab tuxum'), __("Ko'payish organlari kuchayadi.")],
                    ],
                ],
            ],
            'theory' => __("Aromorfoz — tuzilishni yangi, yuqori darajaga ko'taradigan yirik o'zgarish. Idioadaptatsiya — darajani o'zgartirmay, aniq muhitga moslashish. Umumiy degeneratsiya — tuzilishning soddalashishi. Uchalasi ham turning gullab-yashnashiga (biologik progress) olib kelishi mumkin."),
            'formula' => null,
            'tasks' => [__("Issiqqonlilik qaysi yo'nalishga kiradi?"), __('Nega parazit soddalashsa ham gullab-yashnaydi?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function millerExperiment(): array
    {
        return [
            'controls' => [
                self::choice('gas', __('Kolbadagi gazlar'), ['early' => __('Qadimgi atmosfera'), 'today' => __('Hozirgi havo')], 'early'),
                self::toggle('spark', __('Elektr uchqun'), true),
                self::toggle('heat', __('Suvni qizdirish'), true),
                self::button('restart', __('Tajribani qaytarish')),
            ],
            'readouts' => ['day' => __("O'tgan kunlar"), 'acids' => __('Aminokislotaga aylangan uglerod'), 'gas' => __('Gazlar tarkibi')],
            'labels' => [
                'title' => __('Tajriba borishi'),
                'day' => __('kun'),
                'acids' => __('amino- kislota'),
                'gases' => ['early' => __('kislorodsiz'), 'today' => __('kislorodli')],
                'notes' => [
                    'start' => __("Bug' gazlar bilan aralashib, uchqun yonidan o'tadi va sovib tomchiga aylanadi."),
                    'done' => __("Suv qo'ng'ir tusga kirdi: glitsin va alanin topildi."),
                    'spark' => __("Energiya manbai yo'q — reaksiya bormaydi."),
                    'heat' => __("Suv bug'lanmasa, gazlar aylanmaydi."),
                    'today' => __('Kislorod organik moddalarni darrov oksidlaydi.'),
                ],
            ],
            'theory' => __("1953-yilda S. Miller va G. Yuri qadimgi atmosferaga o'xshash gazlar (CH₄, NH₃, H₂, H₂O) orqali elektr uchqun o'tkazib, bir haftada aminokislotalar oldilar. Bu organik moddalar jonsiz tabiatda hosil bo'lishi mumkinligini ko'rsatdi, lekin tirik hujayra hosil bo'lgan emas."),
            'formula' => null,
            'tasks' => [__('Hozirgi havoda tajriba nega chiqmaydi?'), __("Oparin gipotezasi bilan qanday bog'langan?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function lifeLevels(): array
    {
        return [
            'controls' => [
                self::range('level', __('Hayot darajasi'), 0, 6, 1, 1, ''),
                self::toggle('auto', __("O'zi ko'tarilib borsin"), true),
            ],
            'readouts' => ['level' => __("Ko'rsatilgan daraja"), 'size' => __('Masshtabi'), 'science' => __("O'rganuvchi fan")],
            'labels' => [
                'levels' => [
                    ['🧬', __('Molekulyar daraja'), __('≈ 10⁻⁹ m'), __('DNK, oqsil va boshqa molekulalar.')],
                    ['🦠', __('Hujayraviy'), __('≈ 10⁻⁵ m'), __('Hayotning eng kichik mustaqil birligi.')],
                    ['🫀', __("To'qima va organ"), __('mm – cm'), __("O'xshash hujayralar birga ishlaydi.")],
                    ['🐇', __('Organizm darajasi'), __('mm – 100 m'), __('Yaxlit mustaqil tirik mavjudot.')],
                    ['🐑', __('Populyatsiya va tur'), __('m – km'), __('Bir turning birga yashaydigan individlari.')],
                    ['🌲', __('Ekosistema'), __('km'), __('Turli turlar va ularning muhiti.')],
                    ['🌍', __('Biosfera darajasi'), __('≈ 10⁷ m'), __('Yerdagi butun hayot.')],
                ],
                'sciences' => [
                    __('biokimyo'),
                    __('sitologiya'),
                    __('anatomiya, gistologiya'),
                    __('fiziologiya'),
                    __('populyatsion genetika'),
                    __('ekologiya'),
                    __("biosfera ta'limoti"),
                ],
            ],
            'data' => ['tints' => ['#FF9FC0', '#8FD45F', '#FF8F7A', '#FFD15C', '#7FC8FF', '#5FD38D', '#B79CFF'], 'counts' => [1, 3, 1, 1, 9, 8, 1]],
            'theory' => __("Hayot bir-biriga kirgan darajalarda tashkil topgan: molekula, hujayra, to'qima va organ, organizm, populyatsiya, ekosistema, biosfera. Har bir yuqori darajada quyi darajada bo'lmagan yangi xossalar paydo bo'ladi."),
            'formula' => null,
            'tasks' => [__("Qaysi darajada hayot belgilari to'liq namoyon bo'ladi?"), __("Ekologiya qaysi darajalarni o'rganadi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function foodWeb(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Qaysi ekosistema'), ['land' => __('Dasht'), 'lake' => __("Ko'l")], 'land'),
                self::choice('lost_land', __("Yo'qolgan tur"), ['none' => __('Hech qaysi'), 0 => __("O't"), 2 => __('Quyon'), 3 => __('Sichqon'), 5 => __('Tulki'), 7 => __('Burgut')], 'none') + ['showIf' => ['place' => ['land']]],
                self::choice('lost_lake', __("Yo'qolgan organizm"), ['none' => __('Hech qaysi'), 0 => __("Suvo'ti"), 3 => __('Qisqichbaqa'), 5 => __('Mayda baliq'), 6 => __('Baqa'), 7 => __('Qarqara')], 'none') + ['showIf' => ['place' => ['lake']]],
            ],
            'readouts' => ['species' => __('Qolgan turlar'), 'links' => __("Oziq bog'lanishlari"), 'effect' => __("To'rdagi o'zgarish")],
            'labels' => [
                'steady' => __('muvozanat saqlangan'),
                'both' => __("biri ko'paydi, biri kamaydi"),
                'fall' => __("bog'liq turlar kamaydi"),
                'rise' => __("o'ljalar ko'payib ketdi"),
                'tiers' => [__('produtsent'), __("o'txo'r"), __('yirtqich'), __('oliy yirtqich')],
                'names' => [
                    'land' => [__("O't"), __('Buta'), __('Quyon'), __('Sichqon'), __('Chigirtka'), __('Tulki'), __('Kaltakesak'), __('Burgut')],
                    'lake' => [__("Suvo'ti"), __("Suv o'simligi"), __('Shilliqqurt'), __('Qisqichbaqa'), __('Suv hasharoti'), __('Mayda baliq'), __('Baqa'), __('Qarqara')],
                ],
                'notes' => [
                    'steady' => __('Har bir tur bir necha ozuqa va dushmanga ega.'),
                    'plant' => __("O'simlik yo'qolsa, butun to'r ozuqasiz qoladi."),
                    'eater' => __("Yirtqichlar boshqa o'ljaga o'tadi, ularga bosim oshadi."),
                    'hunter' => __("O'ljalar ko'payadi va o'simliklarni ko'proq yeydi."),
                    'top' => __("O'rta yirtqichlar ko'payib ketadi."),
                ],
            ],
            'data' => [
                'webs' => [
                    'land' => [
                        'nodes' => [['grass', '🌿', 0], ['bush', '🌳', 0], ['hare', '🐇', 1], ['mouse', '🐁', 1], ['bug', '🦗', 1], ['fox', '🦊', 2], ['lizard', '🦎', 2], ['eagle', '🦅', 3]],
                        'links' => [
                            ['grass', 'hare'],
                            ['grass', 'mouse'],
                            ['grass', 'bug'],
                            ['bush', 'hare'],
                            ['bush', 'bug'],
                            ['hare', 'fox'],
                            ['mouse', 'fox'],
                            ['bug', 'lizard'],
                            ['mouse', 'eagle'],
                            ['hare', 'eagle'],
                            ['lizard', 'eagle'],
                            ['fox', 'eagle'],
                        ],
                    ],
                    'lake' => [
                        'nodes' => [['alga', '🟢', 0], ['weed', '🌱', 0], ['snail', '🐌', 1], ['shrimp', '🦐', 1], ['bug', '🦟', 1], ['fish', '🐟', 2], ['frog', '🐸', 2], ['heron', '🦩', 3]],
                        'links' => [
                            ['alga', 'snail'],
                            ['alga', 'shrimp'],
                            ['alga', 'bug'],
                            ['weed', 'snail'],
                            ['weed', 'shrimp'],
                            ['snail', 'fish'],
                            ['shrimp', 'fish'],
                            ['bug', 'fish'],
                            ['bug', 'frog'],
                            ['fish', 'heron'],
                            ['frog', 'heron'],
                        ],
                    ],
                ],
            ],
            'theory' => __("Produtsentlar (o'simliklar) ozuqa yaratadi, konsumentlar uni yeydi, redutsentlar qoldiqni parchalaydi. Oziq zanjirlari tutashib oziq to'rini hosil qiladi. To'r qancha murakkab bo'lsa, ekosistema shuncha barqaror. Bu yerdagi o'zgarishlar soddalashtirilgan."),
            'formula' => null,
            'tasks' => [__("Yirtqich yo'qolsa o'tga nima bo'ladi?"), __("Eng ko'p tur qaysi yo'qotishda zarar ko'radi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function habitats(): array
    {
        return [
            'controls' => [
                self::choice('medium', __('Hayot muhiti'), ['water' => __('Suv muhiti'), 'air' => __('Quruqlik-havo'), 'soil' => __('Tuproq muhiti'), 'body' => __('Organizm ichi')], 'water'),
            ],
            'readouts' => ['dense' => __('Muhit zichligi'), 'oxygen' => __('Kislorod miqdori'), 'heat' => __('Harorat tebranishi')],
            'labels' => [
                'bars' => [__('zichlik'), __('kislorod'), __('harorat farqi')],
                'traits' => [
                    'water' => [__('havodan 800 marta zich'), __('1 % gacha'), __('kichik')],
                    'air' => [__('juda kichik'), '21 %', __('katta farq')],
                    'soil' => [__("qattiq, g'ovak"), '10–20 %', __('chuqurda kichik')],
                    'body' => [__('suyuq muhit'), __("ko'pincha kam"), __("deyarli yo'q")],
                ],
                'beings' => [
                    'water' => [
                        ['🐟', __('Baliq'), __('Suyri tana va jabra.')],
                        ['🐙', __('Sakkizoyoq'), __("Suv tanani ko'tarib turadi, skelet kerak emas.")],
                        ['🐬', __('Delfin'), __("Qalin yog' qatlami issiqlikni saqlaydi.")],
                        ['🌿', __("Yashil suvo'ti"), __("Yorug'lik yetadigan 200 m gacha o'sadi.")],
                    ],
                    'air' => [
                        ['🦅', __('Burgut'), __('Siyrak havoda uchish uchun keng qanot.')],
                        ['🐎', __('Yilqi (ot)'), __("Kuchli skelet va oyoqlar og'irlikni ko'taradi.")],
                        ['🌵', __('Kaktus'), __('Suvni saqlash uchun bargi tikanga aylangan.')],
                        ['🦎', __('Kaltakesak'), __("Quruq teri suv yo'qotmaydi.")],
                    ],
                    'soil' => [
                        ['🪱', __("Yomg'ir chuvalchangi"), __('Butun terisi bilan nafas oladi.')],
                        ['🐜', __('Chumoli'), __("Yo'laklar quradi va tuproqni yumshatadi.")],
                        ['🐁', __("Ko'rsichqon"), __("Ko'zi teri ostida, tishi bilan qaziydi.")],
                        ['🦠', __('Bakteriyalar'), __("1 g tuproqda milliardlab bo'ladi.")],
                    ],
                    'body' => [
                        ['🪱', __('Askarida'), __("Qobig'i hazm shiralariga chidamli.")],
                        ['🦠', __('Ichak bakteriyasi'), __('Ovqat hazmiga yordam beradi va vitamin yasaydi.')],
                        ['🩸', __('Bezgak plazmodiysi'), __("Eritrotsitlar ichida ko'payadi.")],
                    ],
                ],
            ],
            'data' => ['bars' => ['water' => [0.8, 0.1, 0.25], 'air' => [0.03, 1, 1], 'soil' => [1, 0.6, 0.4], 'body' => [0.8, 0.15, 0.04]]],
            'theory' => __("Yerda to'rtta asosiy hayot muhiti bor: suv, quruqlik-havo, tuproq va boshqa organizmning tanasi. Suv zich va kislorodi kam, havo siyrak va kislorodga boy, tuproq qorong'i va harorati barqaror, organizm ichida esa ozuqa tayyor."),
            'formula' => null,
            'tasks' => [__('Suvdagi hayvonga nega baquvvat skelet shart emas?'), __("Ko'rsichqon ko'zi nega kichik?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function abioticFactor(): array
    {
        return [
            'controls' => [
                self::choice('factor', __('Abiotik omil'), ['light' => __("Yorug'lik omili"), 'heat' => __('Issiqlik'), 'water' => __('Namlik'), 'soil' => __('Tuproq unumdorligi')], 'light'),
                self::range('value', __('Omil kuchi'), 0, 100, 1, 70, '%'),
            ],
            'readouts' => ['value' => __('Muhit sharoiti'), 'group' => __('Eng mos guruh'), 'fit' => __('Moslik darajasi')],
            'labels' => [
                'scales' => [
                    'light' => [__('soya'), __('yarim soya'), __('ochiq quyosh')],
                    'heat' => [__('sovuq joy'), __("mo'tadil"), __('issiq joy')],
                    'water' => [__('quruq joy'), __("o'rtacha nam"), __('botqoq')],
                    'soil' => [__('qum'), __('sozroq'), __('qora tuproq')],
                ],
                'groups' => [
                    'light' => [
                        [__('Soyasevarlar'), __("Qirqquloq barglari yirik, yupqa va to'q yashil.")],
                        [__('Soyaga chidamlilar'), __("O'rmon butalari yarim soyada ham o'sadi.")],
                        [__("Yorug'sevarlar"), __("Kungaboqar quyoshga burilib o'sadi.")],
                    ],
                    'heat' => [
                        [__('Sovuqqa chidamlilar'), __("Pingvinni qalin yog' va zich pat asraydi.")],
                        [__("Mo'tadil iqlim turlari"), __('Mavsumga qarab junini almashtiradi.')],
                        [__('Issiqsevarlar'), __("Tuya tana haroratini 6 °C gacha o'zgartira oladi.")],
                    ],
                    'water' => [
                        [__('Kserofitlar'), __("Suvni zaxiralaydi, bug'lanishni kamaytiradi.")],
                        [__('Mezofitlar'), __("Ko'pchilik ekin va o'tloq o'simliklari.")],
                        [__('Gigrofitlar'), __("Nilufar bargida og'izchalar ustki tomonda.")],
                    ],
                    'soil' => [
                        [__('Psammofitlar'), __("Ildizi chuqur, qum ko'chishiga chidamli.")],
                        [__('Kam talabchanlar'), __("Kam unumdor yerda ham o'saveradi.")],
                        [__("Talabchan o'simliklar"), __("Bug'doy gumusga boy tuproqda yaxshi hosil beradi.")],
                    ],
                ],
            ],
            'data' => [
                'groups' => [
                    'light' => [['🌿', 14, 20], ['🍀', 46, 20], ['🌻', 86, 22]],
                    'heat' => [['🐧', 10, 19], ['🦊', 47, 20], ['🐪', 87, 21]],
                    'water' => [['🌵', 10, 19], ['🌽', 50, 20], ['🪷', 90, 18]],
                    'soil' => [['🌴', 12, 20], ['🌲', 47, 20], ['🌾', 87, 22]],
                ],
            ],
            'theory' => __("Har bir abiotik omilga ko'ra organizmlar guruhlarga ajraladi. Yorug'likka: soyasevar, soyaga chidamli, yorug'sevar. Issiqlikka: sovuqqa chidamli va issiqsevar. Namlikka: kserofit, mezofit, gigrofit. Tuproqqa: qumli, oddiy va gumusga boy tuproq o'simliklari."),
            'formula' => null,
            'tasks' => [__('Paxta qaysi issiqlik guruhiga kiradi?'), __('Saksovul barglari nega mayda?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function speciesRelations(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Munosabat turi'), [
                    'mutual' => __('Mutualizm'),
                    'comrade' => __('Kommensalizm'),
                    'hunt' => __('Yirtqichlik'),
                    'parasite' => __('Parazitizm'),
                    'rival' => __('Raqobat'),
                    'neutral' => __('Neytralizm'),
                ], 'mutual'),
                self::toggle('together', __('Birga yashaydi'), true),
            ],
            'readouts' => ['sign' => __("Ta'sir belgisi"), 'first' => __('Birinchi tur soni'), 'second' => __('Ikkinchi tur soni')],
            'labels' => [
                'notes' => [
                    'mutual' => __('Asalari nektar oladi, gul changlanadi.'),
                    'comrade' => __("Yopishqoq baliq akuladan ozuqa qoldig'ini oladi, akulaga farqi yo'q."),
                    'hunt' => __("O'lja ko'paysa yirtqich ortadi, keyin o'lja kamayadi — to'lqinlar hosil bo'ladi."),
                    'parasite' => __("Kana qon so'radi, xo'jayin kuchsizlanadi, lekin darrov o'lmaydi."),
                    'rival' => __('Gauze qoidasi: bir xil ozuqa talashgan turlardan biri siqib chiqariladi.'),
                    'neutral' => __("Bir o'rmonda yashaydi, lekin bir-biriga bevosita ta'sir qilmaydi."),
                    'apart' => __("Turlar alohida: har biri o'z me'yorida qoladi."),
                ],
            ],
            'data' => [
                'pairs' => ['mutual' => ['🐝', '🌸'], 'comrade' => ['🐟', '🦈'], 'hunt' => ['🐺', '🐇'], 'parasite' => ['🕷️', '🐕'], 'rival' => ['🐀', '🐁'], 'neutral' => ['🐿️', '🦌']],
            ],
            'theory' => __("Turlar bir-biriga foyda (+), zarar (−) yetkazishi yoki ta'sir qilmasligi (0) mumkin. Mutualizm (+/+), kommensalizm (+/0), parazitizm va yirtqichlik (+/−), raqobat (−/−), neytralizm (0/0)."),
            'formula' => null,
            'tasks' => [__('Asalari va gul qaysi munosabatda?'), __("Raqobatda ikkala tur ham nega zarar ko'radi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function humanImpact(): array
    {
        return [
            'controls' => [
                self::choice('problem', __('Ekologik muammo'), ['sea' => __('Orol dengizi'), 'wood' => __("O'rmon kesilishi"), 'air' => __('Havo va iqlim'), 'trash' => __('Plastik chiqindi')], 'sea'),
                self::range('years', __("O'tgan yillar"), 0, 60, 1, 30, ''),
                self::range('act', __('Inson bosimi'), 0, 100, 5, 80, '%'),
                self::toggle('care', __('Muhofaza choralari'), false),
            ],
            'readouts' => ['value' => __("Asosiy ko'rsatkich"), 'state' => __('Tabiat holati'), 'fix' => __('Yechim')],
            'labels' => [
                'states' => [__('barqaror holatda'), __('xavf ostida'), __('halokatli')],
                'cases' => [
                    'sea' => [__('Orol dengizi'), 68, 7, __('ming km²')],
                    'wood' => [__("O'rmon maydoni"), 100, 8, '%'],
                    'air' => [__('Havodagi CO₂'), 315, 520, 'ppm'],
                    'trash' => [__('Chiqindi uyumi'), 0, 900, __('ming t')],
                ],
                'fixes' => [
                    'sea' => __('suvni tejash, saksovulzor'),
                    'wood' => __("kesilgan joyga ko'chat ekish"),
                    'air' => __('toza energiya, daraxt ekish'),
                    'trash' => __('saralash va qayta ishlash'),
                ],
                'notes' => [
                    'sea' => __("1960-yilda dunyodagi to'rtinchi yirik ko'l edi."),
                    'wood' => __("O'rmon yo'qolsa, tuproq yuviladi va turlar qiriladi."),
                    'air' => __('CO₂ issiqlikni ushlab, iqlimni isitadi.'),
                    'trash' => __('Plastik butilka 450 yilgacha parchalanmaydi.'),
                ],
            ],
            'theory' => __("Inson suv, o'rmon, havo va tuproqqa tez va kuchli ta'sir qiladi. Orol dengizi sug'orishga suv ortiqcha olingani uchun qurigan. O'rmon kesilishi, CO₂ ortishi va plastik chiqindi — global muammolar. Muhofaza choralari zararni sekinlashtiradi. Sonlar taxminiy model."),
            'formula' => null,
            'tasks' => [__('Orolning qurigan tubiga nega saksovul ekiladi?'), __("Qaysi muammoga o'zingiz ta'sir qila olasiz?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function populationStructure(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Populyatsiya turi'), ['grow' => __("O'sib boruvchi"), 'stable' => __('Barqaror populyatsiya'), 'fall' => __('Qisqaruvchi')], 'grow'),
                self::range('birth', __("Tug'ilish darajasi"), 0.4, 2, 0.1, 1, '×'),
                self::button('again', __("Boshlang'ich holat")),
            ],
            'readouts' => ['young' => __('Yoshlar ulushi'), 'adult' => __('Nasl beruvchilar'), 'count' => __('Umumiy soni')],
            'labels' => [
                'year' => __('yil'),
                'groups' => [__('yoshlar'), __('voyaga yetgan'), __('qarilar')],
                'notes' => [
                    'grow' => __("Asosi keng: ko'p yosh individ tez orada nasl beradi."),
                    'stable' => __("Tug'ilish va o'lim deyarli teng."),
                    'fall' => __("Asosi tor: qariganlar o'rnini to'ldiradigan yosh kam."),
                ],
            ],
            'theory' => __("Populyatsiyaning jinsiy, yosh, fazoviy va etologik tuzilishi bor. Yoshlar ko'p bo'lsa u o'sadi, yosh guruhlar teng bo'lsa barqaror, qarilar ko'p bo'lsa qisqaradi. Bu grafik yosh piramidasi deyiladi."),
            'formula' => null,
            'tasks' => [__("Tug'ilishni oshirib qisqarayotgan populyatsiyani saqlang."), __('Qaysi yosh guruhini ovlash eng xavfli?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function productivity(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Qaysi joy'), [
                    'rain' => __("Tropik o'rmon"),
                    'wood' => __("Mo'tadil o'rmon"),
                    'field' => __('Ekin dalasi'),
                    'steppe' => __('Dasht'),
                    'ocean' => __('Ochiq okean'),
                    'desert' => __("Cho'l hududi"),
                ], 'wood'),
                self::range('sun', __("Yorug'lik va suv"), 20, 100, 5, 100, '%'),
            ],
            'readouts' => ['gross' => __('Yalpi mahsulot'), 'pure' => __('Sof mahsulot'), 'second' => __('Ikkilamchi mahsulot')],
            'labels' => [
                'unit' => __('g/m²'),
                'heat' => __('issiqlik'),
                'notes' => [
                    'rain' => __("Yil bo'yi issiq va nam: eng mahsuldor quruqlik."),
                    'wood' => __("Qishda o'sish to'xtaydi."),
                    'field' => __("O'g'it va sug'orish hosilni oshiradi."),
                    'steppe' => __("Yozgi qurg'oqchilik o'tlarni cheklaydi."),
                    'ocean' => __('Ochiq okeanda mineral tuzlar yetishmaydi.'),
                    'desert' => __('Suv tanqisligi sababli eng past mahsuldorlik.'),
                ],
            ],
            'data' => [
                'icons' => ['rain' => '🌴', 'wood' => '🌳', 'field' => '🌾', 'steppe' => '🌿', 'ocean' => '🌊', 'desert' => '🌵'],
                'eaters' => ['rain' => '🐒', 'wood' => '🦌', 'field' => '🐄', 'steppe' => '🐑', 'ocean' => '🐟', 'desert' => '🐪'],
                'hunters' => ['rain' => '🐆', 'wood' => '🐺', 'field' => '🧍', 'steppe' => '🦅', 'ocean' => '🦈', 'desert' => '🦊'],
            ],
            'theory' => __("O'simliklar yaratgan organik modda birlamchi mahsulot deyiladi. Uning bir qismi nafas olishga sarflanadi, qolgani — sof mahsulot. O'txo'rlarga energiyaning taxminan 10 % i o'tadi va ikkilamchi mahsulotga aylanadi. O'rtacha qiymatlar olingan."),
            'formula' => null,
            'tasks' => [__('Okean kam mahsuldor, lekin umumiy hissasi nega katta?'), __("Cho'lda nimasi cheklovchi omil?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function agroecosystem(): array
    {
        return [
            'controls' => [
                self::choice('plan', __('Ekish usuli'), ['mono' => __('Monokultura'), 'rotate' => __('Almashlab ekish'), 'mixed' => __('Aralash ekish')], 'mono'),
                self::range('spray', __('Zaharli kimyoviy ishlov'), 0, 100, 5, 20, '%'),
                self::range('feed', __("O'g'it miqdori"), 0, 100, 5, 30, '%'),
                self::toggle('helpers', __('Foydali hasharot va qushlar'), false),
            ],
            'readouts' => ['crop' => __('Kutilgan hosil'), 'pests' => __('Zararkunandalar'), 'soil' => __('Tuproq unumi')],
            'labels' => [
                'bars' => [__('hosil'), __('zararkunanda'), __('tuproq')],
                'notes' => [
                    'mono' => __('Bitta ekin — zararkunanda uchun tayyor dasturxon.'),
                    'rotate' => __('Paxtadan keyin beda ekilsa, tuproq azotga boyiydi.'),
                    'mixed' => __('Turli ekinlar bir-birini himoya qiladi.'),
                    'spray' => __("Ko'p zahar tuproq organizmlarini ham nobud qiladi."),
                ],
            ],
            'data' => ['crops' => ['mono' => ['🌾'], 'rotate' => ['🌾', '🍀', '🌽'], 'mixed' => ['🌽', '🍅', '🌻', '🥕']]],
            'theory' => __("Agroekosistema — inson yaratgan va boshqaradigan ekosistema: tur kam, moddalar hosil bilan olib ketiladi, shuning uchun o'zini tiklay olmaydi. Almashlab ekish, aralash ekish va foydali hasharotlar uni barqarorlashtiradi. Ko'rsatkichlar shartli."),
            'formula' => null,
            'tasks' => [__('Kimyoviy ishlovsiz yuqori hosil oling.'), __('Zahar nega foydali hasharotga ham zarar?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function succession(): array
    {
        return [
            'controls' => [
                self::choice('start', __('Dastlabki manzara'), ['rock' => __("Yalang'och qoya"), 'fire' => __("Yong'indan keyin"), 'lake' => __("Ko'lning o'tlanishi")], 'rock'),
                self::range('time', __("Vaqt o'tishi"), 0, 100, 0.1, 20, '%'),
                self::toggle('auto', __("Vaqt o'zi o'tsin"), true),
            ],
            'readouts' => ['years' => __("O'tgan yillar taxminan"), 'stage' => __('Jamoa bosqichi'), 'species' => __('Turlar soni taxminan')],
            'labels' => [
                'year' => __('yil'),
                'stages' => [
                    'rock' => [
                        [__("Yalang'och qoya"), __('Shamol va suv toshni yemiradi.')],
                        [__('Lishayniklar'), __("Kislota ajratib toshni yumshatadi, ilk tuproq hosil bo'ladi.")],
                        [__("Yo'sin va o'tlar"), __('Tuproq qalinlashadi, hasharotlar keladi.')],
                        [__('Buta va yosh daraxtlar'), __("Soya paydo bo'ladi, o'tlar almashadi.")],
                        [__("Yetuk o'rmon — klimaks"), __('Kirim va chiqim teng, jamoa barqaror.')],
                    ],
                    'fire' => [
                        [__("Kuygan o'rmon"), __('Tuproq va ildizlar saqlanib qolgan.')],
                        [__("Bir yillik o'tlar"), __("Kul mineral tuzga boy, urug'lar unadi.")],
                        [__("Ko'p yillik o'tlar"), __("O'tloqqa hasharot va qushlar qaytadi.")],
                        [__("Yorug'sevar daraxtlar"), __("Qayin va terak tez o'sadi.")],
                        [__("Tiklangan o'rmon"), __("Soyaga chidamli turlar yetakchi bo'ladi.")],
                    ],
                    'lake' => [
                        [__("Ochiq ko'l"), __("Tubiga asta loyqa cho'kadi.")],
                        [__("Suv o'simliklari ko'paydi"), __("Qirg'oqdan markazga qarab o'tlanadi.")],
                        [__('Botqoqlik'), __('Chala chirigan qoldiq torf hosil qiladi.')],
                        [__("Nam o'tloq"), __("Suv yo'qoldi, butalar paydo bo'ldi.")],
                        [__("O'rmon"), __("Ko'l o'rnida yetuk jamoa.")],
                    ],
                ],
            ],
            'theory' => __("Suksessiya — bir jamoaning boshqasi bilan qonuniy almashinishi. Birlamchi suksessiya hayot bo'lmagan joyda (qoya, lava), ikkilamchi — yong'in yoki kesishdan keyin tuproq saqlangan joyda boradi va tezroq kechadi. U barqaror klimaks jamoa bilan yakunlanadi. Yillar taxminiy."),
            'formula' => null,
            'tasks' => [__("Nega yong'indan keyin tiklanish tezroq?"), __("Lishayniksiz qoyada o't o'sadimi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function biosphereMass(): array
    {
        return [
            'controls' => [
                self::choice('view', __('Nimani solishtiramiz'), ['world' => __('Butun biosfera'), 'land' => __('Quruqlik'), 'ocean' => __('Okean'), 'animals' => __('Hayvonlar olami')], 'world'),
            ],
            'readouts' => ['most' => __('Eng katta ulush'), 'share' => __('Uning ulushi'), 'sum' => __("Ko'rsatilgan jami")],
            'labels' => [
                'unit' => __('mlrd t C'),
                'names' => [
                    'world' => [__("O'simliklar"), __('Bakteriyalar'), __("Zamburug'lar"), __('Arxeyalar, protistlar'), __('Hayvonlar')],
                    'land' => [__("O'simliklar"), __('Tuproq bakteriyalari'), __("Zamburug'lar"), __('Hayvonlar')],
                    'ocean' => [__('Produtsentlar'), __('Bakteriyalar'), __('Hayvonlar'), __('Protistlar')],
                    'animals' => [__("Bo'g'imoyoqlilar"), __('Baliqlar'), __('Chorva mollari'), __('Odamlar'), __('Yovvoyi sutemizuvchi')],
                ],
                'notes' => [
                    'world' => __('Doira yuzi massaga mutanosib.'),
                    'land' => __("Asosiy massa — daraxtlarning yog'ochi."),
                    'ocean' => __('Fitoplankton massasi kichik, lekin bir haftada yangilanadi.'),
                    'animals' => __("Odam va chorva massasi yovvoyi sutemizuvchilardan 20 baravardan ko'p."),
                ],
            ],
            'data' => [
                'tints' => ['#8FD45F', '#7FC8FF', '#FF9F55', '#B79CFF', '#FF7FA8'],
                'sets' => ['world' => [450, 70, 12, 11, 2], 'land' => [450, 8, 12, 0.5], 'ocean' => [1, 1.3, 2, 2], 'animals' => [1, 0.7, 0.1, 0.06, 0.007]],
                'icons' => ['world' => ['🌳', '🦠', '🍄', '🔬', '🐘'], 'land' => ['🌳', '🦠', '🍄', '🦌'], 'ocean' => ['🌿', '🦠', '🐟', '🔬'], 'animals' => ['🐜', '🐟', '🐄', '🧍', '🐺']],
            ],
            'theory' => __("Yerdagi tirik organizmlarning quruq biomassasi taxminan 550 milliard tonna uglerodga teng. Uning 80 % dan ko'pi — quruqlikdagi o'simliklar. Okeanda aksincha: iste'molchilar massasi produtsentlardan ortiq, chunki plankton juda tez yangilanadi. (Bar-On va hamkorlar, 2018.)"),
            'formula' => null,
            'tasks' => [__("Odamlar massasi yovvoyi sutemizuvchilardan necha marta ko'p?"), __('Nega okeanda piramida teskari?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function livingMatter(): array
    {
        return [
            'controls' => [
                self::choice('job', __('Tirik modda funksiyasi'), ['gas' => __('Gaz funksiyasi'), 'store' => __("To'plash funksiyasi"), 'redox' => __('Oksidlash-qaytarish'), 'break' => __('Destruktiv')], 'gas'),
                self::range('life', __('Tirik modda miqdori'), 0, 100, 5, 80, '%'),
            ],
            'readouts' => ['who' => __('Kim bajaradi'), 'what' => __('Natijasi'), 'power' => __("Ko'lami")],
            'labels' => [
                'traits' => [
                    'gas' => [__("yashil o'simliklar"), __('atmosferadagi kislorod')],
                    'store' => [__('mollyuska, marjonlar'), __("ohaktosh, bo'r, ko'mir")],
                    'redox' => [__('temir bakteriyalari'), __('temir va marganes rudalari')],
                    'break' => [__("bakteriya va zamburug'lar"), __('mineral tuzlar, gumus')],
                ],
                'powers' => [
                    'gas' => __('O₂ 2–5 ming yilda yangilanadi'),
                    'store' => __('qalinligi kilometrgacha'),
                    'redox' => __('milliardlab tonna ruda'),
                    'break' => __('yiliga ≈ 100 mlrd t'),
                ],
                'notes' => [
                    'gas' => __('Fotosintez kislorod beradi, nafas olish karbonat angidrid qaytaradi.'),
                    'store' => __("Chig'anoqlar tubga cho'kib, million yillarda tog' jinsiga aylanadi."),
                    'redox' => __('Bakteriya Fe²⁺ ni Fe³⁺ ga oksidlab energiya oladi.'),
                    'break' => __("Moddalar tuproqqa qaytib, yana o'simlikka o'tadi."),
                    'none' => __("Tirik moddasiz sayyora — yalang'och tosh."),
                ],
            ],
            'theory' => __("V. I. Vernadskiy barcha organizmlar yig'indisini tirik modda deb atagan. Uning funksiyalari: gaz (O₂ va CO₂ almashinuvi), to'plash (ohaktosh, ko'mir), oksidlash-qaytarish (temir rudalari), destruktiv (qoldiqlarni parchalash). Tirik modda Yer qiyofasini o'zgartirgan."),
            'formula' => null,
            'tasks' => [__("Bo'r va ohaktosh qayerdan paydo bo'lgan?"), __("Parchalovchilar bo'lmasa nima bo'ladi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function nitrogenCycle(): array
    {
        return [
            'controls' => [
                self::toggle('beans', __('Dukkakli ekin ekilgan'), true),
                self::range('feed', __("Azotli o'g'it"), 0, 100, 5, 20, '%'),
            ],
            'readouts' => ['step' => __('Hozirgi bosqich'), 'form' => __("Azotning ko'rinishi"), 'soil' => __('Tuproqdagi azot')],
            'labels' => [
                'steps' => [
                    [__("Azotni bog'lash"), 'N₂ → NH₃', __('Tugunak bakteriyalar va chaqmoq ishlaydi.')],
                    [__('Nitrifikatsiya'), 'NH₄⁺ → NO₃⁻', __('Bakteriyalar ammoniyni nitratga oksidlaydi.')],
                    [__("O'simlikka so'rilishi"), 'NO₃⁻', __('Ildiz nitratni suv bilan birga oladi.')],
                    [__("Hayvonga o'tishi"), __('oqsil'), __("Hayvon o'simlik oqsilini yeb, o'zinikini quradi.")],
                    [__('Ammonifikatsiya'), __('oqsil → NH₃'), __('Chirituvchi bakteriyalar qoldiqlarni parchalaydi.')],
                    [__('Denitrifikatsiya'), 'NO₃⁻ → N₂', __('Kislorodsiz tuproqda azot havoga qaytadi.')],
                ],
            ],
            'data' => ['forms' => ['N₂', 'NH₄⁺', 'NO₃⁻', '-NH₂', 'NH₃', 'N₂']],
            'theory' => __("Havoning 78 % i azot, lekin o'simlik uni to'g'ridan to'g'ri ololmaydi. Tugunak bakteriyalar va chaqmoq uni bog'laydi, nitrifikatsiya qiluvchi bakteriyalar nitratga aylantiradi, o'simlik va hayvonlar oqsil quradi, qoldiqlardan ammiak ajraladi, denitrifikatsiya azotni havoga qaytaradi."),
            'formula' => null,
            'tasks' => [__("Bedadan keyin nega bug'doy yaxshi o'sadi?"), __("Ortiqcha nitrat o'g'iti nima bilan xavfli?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function biosphereEvolution(): array
    {
        return [
            'controls' => [
                self::range('age', __('Milliard yil oldin'), 0, 4.5, 0.001, 2.4, ''),
                self::toggle('auto', __('Vaqtni yurgizish'), false),
            ],
            'readouts' => ['oxygen' => __('Havodagi kislorod'), 'stage' => __('Biosfera bosqichi'), 'ozone' => __('Ozon himoyasi')],
            'labels' => [
                'yes' => __('shakllangan'),
                'no' => __("hali yo'q"),
                'eras' => [
                    [__('Kimyoviy evolyutsiya'), __('Vulqonlar, chaqmoq, organik moddalar «bulyoni».')],
                    [__('Kislorodsiz hayot'), __('Dengizda birinchi bakteriyalar.')],
                    [__('Kislorod inqilobi'), __("Sianobakteriyalar havoga kislorod chiqardi, eukariotlar paydo bo'ldi.")],
                    [__("Ko'p hujayralilar va quruqlik"), __("Ozon qatlami himoyasida o'simlik va hayvonlar tarqaldi.")],
                    [__('Noosfera sari'), __('Inson faoliyati geologik kuchga aylandi.')],
                ],
            ],
            'theory' => __("Dastlabki atmosferada erkin kislorod bo'lmagan. 2,4 milliard yil oldin sianobakteriyalar uni to'plab, «Kislorod inqilobi»ni yuzaga keltirdi, ozon qatlami hosil bo'lgach hayot quruqlikka chiqdi. Noosfera — inson aqli hal qiluvchi kuchga aylangan bosqich (Vernadskiy). Egri chiziq taxminiy."),
            'formula' => null,
            'tasks' => [__("Quruqlikka chiqish uchun nima kerak bo'lgan?"), __("300 mln yil oldin kislorod nega ko'p edi?")],
        ];
    }

    /**
     * @return Lab
     */
    private static function treeOfLife(): array
    {
        return [
            'controls' => [
                self::choice('first', __('Birinchi organizm'), [
                    'bacteria' => __('Bakteriya'),
                    'oak' => __('Eman'),
                    'moss' => __('Qirqquloq'),
                    'mushroom' => __("Zamburug'"),
                    'bee' => __('Asalari'),
                    'fish' => __('Baliq'),
                    'bird' => __('Qush'),
                    'human' => __('Odam'),
                ], 'human'),
                self::choice('second', __('Ikkinchi organizm'), [
                    'bacteria' => __('Bakteriya'),
                    'oak' => __('Eman'),
                    'moss' => __('Qirqquloq'),
                    'mushroom' => __("Zamburug'"),
                    'bee' => __('Asalari'),
                    'fish' => __('Baliq'),
                    'bird' => __('Qush'),
                    'human' => __('Odam'),
                ], 'mushroom'),
            ],
            'readouts' => ['split' => __('Umumiy ajdod yashagan'), 'group' => __('Eng kichik umumiy guruh'), 'near' => __("Genlar o'xshashligi")],
            'labels' => [
                'same' => __('bu bitta tur'),
                'ages' => ['—', __('≈ 4 mlrd yil oldin'), __('≈ 1,6 mlrd yil oldin'), __('≈ 1 mlrd yil oldin'), __('≈ 430 mln yil oldin'), __('≈ 320 mln yil oldin')],
                'groups' => [
                    'life' => __('barcha tirik organizmlar'),
                    'bact' => __('bakteriyalar'),
                    'euk' => __('yadrolilar'),
                    'plant' => __("o'simliklar"),
                    'opis' => __("zamburug' va hayvonlar"),
                    'fungi' => __("zamburug'lar"),
                    'animal' => __('hayvonlar'),
                    'bone' => __('umurtqalilar'),
                ],
                'notes' => [
                    'same' => __('Boshqa organizmni tanlang.'),
                    'near' => __("Qizil nuqta tepada: ajdod yaqin, belgilar ko'p o'xshash."),
                    'middle' => __('Ikkalasi ham yadroli hujayralardan tuzilgan.'),
                    'far' => __('Umumiysi: DNK, ribosoma va genetik kod.'),
                ],
            ],
            'data' => [
                'leaves' => [
                    'bacteria' => ['🦠', ['life', 'bact']],
                    'oak' => ['🌳', ['life', 'euk', 'plant']],
                    'moss' => ['🌿', ['life', 'euk', 'plant']],
                    'mushroom' => ['🍄', ['life', 'euk', 'opis', 'fungi']],
                    'bee' => ['🐝', ['life', 'euk', 'opis', 'animal']],
                    'fish' => ['🐟', ['life', 'euk', 'opis', 'animal', 'bone']],
                    'bird' => ['🐦', ['life', 'euk', 'opis', 'animal', 'bone']],
                    'human' => ['🧍', ['life', 'euk', 'opis', 'animal', 'bone']],
                ],
            ],
            'theory' => __("Filogenetik sistematika organizmlarni qarindoshligiga qarab guruhlaydi. Shajarada shoxlar ajralgan nuqta — umumiy ajdod. U qancha yaqin bo'lsa, DNK shuncha o'xshash. Vaqt va o'xshashlik foizlari taxminiy."),
            'formula' => null,
            'tasks' => [__("Zamburug' o'simlikka yaqinmi yoki hayvonga?"), __('Qush va kaltakesak nega yaqin qarindosh?')],
        ];
    }

    /**
     * @return Lab
     */
    private static function organEvolution(): array
    {
        return [
            'controls' => [
                self::choice('system', __("A'zolar sistemasi"), ['breath' => __('Nafas olish sistemasi'), 'digest' => __('Hazm qilish sistemasi'), 'excrete' => __('Ayirish sistemasi')], 'breath'),
                self::range('step', __('Evolyutsiya bosqichi'), 0, 4, 1, 0, ''),
                self::toggle('auto', __("Bosqichlar o'zi almashsin"), true),
            ],
            'readouts' => ['being' => __('Kimda uchraydi'), 'organ' => __("A'zo turi"), 'surface' => __('Muhim yangilik')],
            'labels' => [
                'lines' => [
                    'breath' => [
                        ['🪱', __("Yomg'ir chuvalchangi"), __('Teri orqali nafas'), __("Teri nam bo'lishi shart.")],
                        ['🐟', __('Baliqlar'), __('Jabralar'), __('Suvdagi kislorodni oladi.')],
                        ['🐸', __('Amfibiyalar'), __("Xaltasimon o'pka va teri"), __("O'pka yuzasi kichik, terisi yordam beradi.")],
                        ['🦎', __('Reptiliyalar'), __("Burmali o'pka"), __("Ko'krak qafasi yordamida nafas oladi.")],
                        ['🐎', __('Sutemizuvchilar'), __("Alveolali o'pka"), __('Millionlab alveola juda katta yuza beradi.')],
                    ],
                    'digest' => [
                        ['🦠', __('Bir hujayralilar'), __('Hazm vakuolasi'), __("Ozuqa hujayra ichida hazm bo'ladi.")],
                        ['🪼', __("Bo'shliqichlilar"), __("Ichak bo'shlig'i"), __('Kirish va chiqish bitta teshikdan.')],
                        ['🪱', __('Halqali chuvalchang'), __('Naysimon ichak'), __("Og'iz va anal teshik alohida.")],
                        ['🐸', __('Amfibiyalar'), __('Oshqozon va jigar'), __("Hazm bezlari paydo bo'lgan.")],
                        ['🐄', __('Sutemizuvchilar'), __('Uzun, vorsinkali ichak'), __('Sigir ichagi 50 metrga yaqin.')],
                    ],
                    'excrete' => [
                        ['🦠', __('Bir hujayralilar'), __('Qisqaruvchi vakuol'), __('Ortiqcha suvni haydab chiqaradi.')],
                        ['🐛', __('Yassi chuvalchanglar'), __('Protonefridiy'), __('Kiprikchali «alangali» hujayralar.')],
                        ['🪱', __('Halqali chuvalchanglar'), __('Metanefridiy'), __('Har bir halqada bir juft voronka.')],
                        ['🐟', __('Baliq va amfibiyalar'), __('Tana buyragi'), __("Lentasimon, umurtqa bo'ylab joylashgan.")],
                        ['🐎', __('Reptiliya, qush, sutemizuvchi'), __('Chanoq buyragi'), __("Millionlab nefron suvni qaytarib so'radi.")],
                    ],
                ],
                'surfaces' => [
                    'breath' => [__('butun tana yuzasi'), __('jabra yaproqlari'), __("ichi bo'sh xalta"), __('ichki burmalar'), __('alveolalar ≈ 100 m²')],
                    'digest' => [__('vakuola'), __("hazm bo'shlig'i"), __('ikki teshikli nay'), __('hazm bezlari'), __('vorsinkalar')],
                    'excrete' => [__('qisqarish'), __('yulduzsimon hujayra'), __('ochiq voronka'), __('nefronlar'), __('suvni tejash')],
                ],
            ],
            'theory' => __("Evolyutsiya davomida organlar yuzasi kattalashgan va vazifalar bo'lingan: teridan jabra va o'pkaga, hujayra ichidagi hazmdan uzun ichakka, qisqaruvchi vakuoldan millionlab nefronli buyrakka."),
            'formula' => null,
            'tasks' => [__('Baqa nega terisi bilan ham nafas oladi?'), __("O'txo'rning ichagi nega uzun?")],
        ];
    }
}
