<?php

namespace App\Support\Labs;

/**
 * Ona tili va adabiyot fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait NativeLanguageLabs
{
    /**
     * @return Lab
     */
    private static function speechOrgans(): array
    {
        return [
            'controls' => [
                self::choice('sound', __('Tovush'), [
                    'i' => 'i',
                    'e' => 'e',
                    'a' => 'a',
                    'u' => 'u',
                    'o2' => "o'",
                    'o' => 'o',
                    'b' => 'b',
                    'm' => 'm',
                    'f' => 'f',
                    't' => 't',
                    'n' => 'n',
                    's' => 's',
                    'sh' => 'sh',
                    'l' => 'l',
                    'r' => 'r',
                    'k' => 'k',
                    'ng' => 'ng',
                    'q' => 'q',
                    'g2' => "g'",
                    'h' => 'h',
                ], 'a'),
            ],
            'readouts' => [
                'kind' => __('Qanday tovush'),
                'place' => __("Hosil bo'lish o'rni"),
                'manner' => __("Hosil bo'lish usuli"),
                'voice' => __('Un paychalari'),
            ],
            'labels' => [
                'voiced' => __('titraydi — ovoz bor'),
                'silent' => __('titramaydi — jarangsiz'),
                'sounds' => [
                    'i' => [
                        __('Unli'),
                        __('Til oldi, tor'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Til oldinga siljib, tanglayga yaqinlashadi, lablar cho'ziladi."),
                        '“ish”',
                    ],
                    'e' => [
                        __('Unli'),
                        __("Til oldi, o'rta keng"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __('Til “i” dagidan biroz pastroq turadi.'),
                        '“ekin”',
                    ],
                    'a' => [
                        __('Unli'),
                        __('Til oldi, keng'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Til pastga tushadi, og'iz keng ochiladi."),
                        '“ana”',
                    ],
                    'u' => [
                        __('Unli'),
                        __('Til orqa, tor, lablangan'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Til orqasi ko'tariladi, lablar cho'chchayadi."),
                        '“uzum”',
                    ],
                    'o2' => [
                        __('Unli'),
                        __("Til orqa, o'rta keng, lablangan"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __('Lablar “u” dagidan kengroq doira hosil qiladi.'),
                        "“o'rik”",
                    ],
                    'o' => [
                        __('Unli'),
                        __('Til orqa, keng, lablangan'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __('Til orqaga tortiladi va pastda turadi.'),
                        '“ona”',
                    ],
                    'b' => [
                        __('Undosh'),
                        __('Lab-lab'),
                        __('Portlovchi'),
                        __("Lablar yopiladi, havo to'planib, birdan chiqadi."),
                        '“bola”',
                    ],
                    'm' => [
                        __('Undosh'),
                        __('Lab-lab'),
                        __('Burun tovushi, sonor'),
                        __('Lablar yopiq, yumshoq tanglay tushgan: havo burundan chiqadi.'),
                        '“maktab”',
                    ],
                    'f' => [__('Undosh'), __('Lab-tish'), __("Sirg'aluvchi"), __('Pastki lab yuqori tishlarga yaqinlashadi.'), '“fan”'],
                    't' => [__('Undosh'), __('Til oldi'), __('Portlovchi'), __("Til uchi yuqori tish orqasini to'sadi."), '“til”'],
                    'n' => [
                        __('Undosh'),
                        __('Til oldi'),
                        __('Burun tovushi, sonor'),
                        __("Til “t” dagidek turadi, lekin havo burundan o'tadi."),
                        '“non”',
                    ],
                    's' => [
                        __('Undosh'),
                        __('Til oldi'),
                        __("Sirg'aluvchi"),
                        __('Til uchi bilan milk orasida tor tirqish qoladi.'),
                        '“suv”',
                    ],
                    'sh' => [
                        __('Undosh'),
                        __('Til oldi'),
                        __("Sirg'aluvchi"),
                        __("Til biroz orqaroqda ko'tarilib, kengroq tirqish hosil qiladi."),
                        '“shamol”',
                    ],
                    'l' => [
                        __('Undosh'),
                        __('Til oldi'),
                        __('Yon tovush, sonor'),
                        __("Til uchi milkka tegadi, havo tilning ikki yonidan o'tadi."),
                        '“lola”',
                    ],
                    'r' => [__('Undosh'), __('Til oldi'), __('Titroq, sonor'), __('Til uchi havo oqimida tez-tez titraydi.'), '“rang”'],
                    'k' => [
                        __('Undosh'),
                        __('Til orqa'),
                        __('Portlovchi'),
                        __("Til orqasi yumshoq tanglayga tegib, havoni to'sadi."),
                        '“kitob”',
                    ],
                    'ng' => [
                        __('Undosh'),
                        __('Til orqa'),
                        __('Burun tovushi, sonor'),
                        __('Ikki harf bilan yoziladi, lekin bitta tovush.'),
                        '“tong”',
                    ],
                    'q' => [
                        __('Undosh'),
                        __('Chuqur til orqa'),
                        __('Portlovchi'),
                        __("“k” dan chuqurroqda, kichik til yaqinida hosil bo'ladi."),
                        '“qalam”',
                    ],
                    'g2' => [
                        __('Undosh'),
                        __('Chuqur til orqa'),
                        __("Sirg'aluvchi"),
                        __('“q” bilan bir joyda, lekin tirqish qoladi va ovoz qatnashadi.'),
                        "“g'oz”",
                    ],
                    'h' => [
                        __('Undosh'),
                        __("Bo'g'iz"),
                        __("Sirg'aluvchi"),
                        __("Havo bo'g'izda sirg'alib o'tadi, til deyarli qatnashmaydi."),
                        '“havo”',
                    ],
                ],
            ],
            'theory' => __("Tovush o'pkadan kelayotgan havo oqimidan hosil bo'ladi. Un paychalari titrasa, ovoz paydo bo'ladi. Unlilarda havo to'siqsiz o'tadi, undoshlarda til, lab yoki tish to'siq hosil qiladi. Yumshoq tanglay pastga tushsa, havo burundan chiqib, m, n, ng tovushlari hosil bo'ladi. O'zbek adabiy tilida 6 ta unli va 24 ta undosh bor. Kesim soddalashtirilgan."),
            'formula' => null,
            'tasks' => [
                __('“t” va “n” ni solishtiring: til bir xil turadi, nima farq qiladi?'),
                __('Lablangan unlilarni toping.'),
                __("“k” va “q” hosil bo'ladigan joyni solishtiring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function wordParts(): array
    {
        return [
            'controls' => [
                self::choice('root', __("O'zak"), ['gul' => 'gul', 'ish' => 'ish', 'suv' => 'suv', 'bilim' => 'bilim'], 'gul'),
                self::choice('maker', __("So'z yasovchi"), ['-' => __("yo'q"), 'chi' => '-chi', 'li' => '-li', 'siz' => '-siz'], 'chi'),
                self::toggle('plural', __("Ko'plik"), true),
                self::choice('owner', __('Egalik'), ['-' => __("yo'q"), '1' => __('mening'), '2' => __('sening'), '3' => __('uning')], '1'),
                self::choice('case', __('Kelishik'), ['-' => __("yo'q"), 'ning' => '-ning', 'ni' => '-ni', 'ga' => '-ga', 'da' => '-da', 'dan' => '-dan'], 'dan'),
            ],
            'readouts' => [
                'word' => __("Hosil bo'lgan so'z"),
                'stem' => __('Asos'),
                'count' => __("Qo'shimchalar soni"),
                'kind' => __('Tuzilishi'),
            ],
            'labels' => [
                'hint' => __("Bu faqat o'zak: boshqa bo'lakka ajralmaydi."),
                'kinds' => ['simple' => __('Sodda tub'), 'derived' => __('Sodda yasama')],
                'parts' => [
                    'root' => __("o'zak"),
                    'maker' => __('yasovchi'),
                    'plural' => __("ko'plik"),
                    'owner' => __('egalik'),
                    'case' => __('kelishik'),
                ],
            ],
            'theory' => __("O'zbek tili agglyutinativ til: qo'shimchalar o'zakka qat'iy tartibda, ketma-ket ulanadi va odatda har biri bitta ma'noni bildiradi. Tartib: o'zak + so'z yasovchi + ko'plik + egalik + kelishik. So'z yasovchi qo'shimcha yangi so'z hosil qiladi, shakl yasovchilar esa so'z ma'nosini o'zgartirmay, uni boshqa so'zlarga bog'laydi."),
            'formula' => __("o'zak + yasovchi + ko'plik + egalik + kelishik"),
            'tasks' => [
                __("Beshta qo'shimchali eng uzun so'zni tuzib, bo'laklarini sanang."),
                __("Yasovchini olib tashlang: “yasama” so'z “tub”ga aylanadimi?"),
                __("Unli bilan tugagan so'zga egalik qo'shimchasi qanday ulanadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sentenceParts(): array
    {
        return [
            'controls' => [
                self::choice('text', __('Gap'), ['ustoz' => __('1-gap'), 'sovga' => __('2-gap'), 'navoiy' => __('3-gap'), 'bahor' => __('4-gap')], 'ustoz'),
                self::choice('part', __("Qaysi bo'lak?"), [
                    'all' => __('Hammasi'),
                    'ega' => __('Ega'),
                    'kesim' => __('Kesim'),
                    'toldiruvchi' => __("To'ldiruvchi"),
                    'aniqlovchi' => __('Aniqlovchi'),
                    'hol' => __('Hol'),
                ], 'all'),
            ],
            'readouts' => ['sentence' => __('Gap'), 'found' => __("Topilgan so'zlar"), 'count' => __("Gap bo'laklari soni")],
            'labels' => [
                'none' => __("bu gapda yo'q"),
                'parts' => [
                    'all' => [__("Hamma bo'laklar"), __("Bo'lakni tanlang — u ko'tarilib, so'rog'i chiqadi.")],
                    'ega' => [__('Ega'), __("Kim? nima? qayer? so'rog'iga javob beradi, bosh kelishikda turadi.")],
                    'kesim' => [__('Kesim'), __('Gapning markazi, odatda oxirida turadi.')],
                    'toldiruvchi' => [__("To'ldiruvchi"), __("Kimni? nimani? kimga? nimadan? kabi so'roqlarga javob beradi.")],
                    'aniqlovchi' => [__('Aniqlovchi'), __("Qanday? qaysi? kimning? so'rog'iga javob berib, otni aniqlaydi.")],
                    'hol' => [__('Hol'), __("Qachon? qayerda? qanday qilib? nima uchun? so'roqlariga javob beradi.")],
                ],
            ],
            'theory' => __("Gap bo'laklari bosh (ega va kesim) va ikkinchi darajali (to'ldiruvchi, aniqlovchi, hol) bo'laklarga ajraladi. O'zbek tilida odatdagi tartib: ega oldin, kesim oxirida; aniqlovchi aniqlagan so'zidan oldin keladi. Gap bo'lagini topish uchun avval kesimni toping, keyin undan boshqa so'zlarga so'roq bering. “Sovg'a qildi” kabi qo'shma fe'l bitta bo'lak hisoblanadi."),
            'formula' => null,
            'tasks' => [
                __("Avval kesimni toping, keyin undan egaga so'roq bering."),
                __("Qaysi gapda hol yo'q?"),
                __("1-gapdagi ikki holning ma'nosi qanday farq qiladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function nounCases(): array
    {
        return [
            'controls' => [
                self::choice('case', __('Kelishik'), [
                    'bosh' => __('Bosh kelishik'),
                    'qaratqich' => __('Qaratqich'),
                    'tushum' => __('Tushum'),
                    'jonalish' => __("Jo'nalish"),
                    'orin' => __("O'rin-payt"),
                    'chiqish' => __('Chiqish kelishigi'),
                ], 'jonalish'),
            ],
            'readouts' => ['case' => __('Kelishik'), 'suffix' => __("Qo'shimchasi"), 'question' => __("So'rog'i")],
            'labels' => [
                'zero' => __("qo'shimchasiz"),
                'cases' => [
                    'bosh' => [__('Bosh kelishik'), __('kim? nima? qayer?'), __("Ega vazifasida keladi, maxsus qo'shimchasi yo'q.")],
                    'qaratqich' => [
                        __('Qaratqich kelishigi'),
                        __('kimning? nimaning?'),
                        __("Narsaning kimga yoki nimaga qarashli ekanini bildiradi: tomi yoritilgan. Undan keyingi so'z egalik qo'shimchasini oladi."),
                    ],
                    'tushum' => [__('Tushum kelishigi'), __('kimni? nimani?'), __("Harakat bevosita o'tgan narsani bildiradi.")],
                    'jonalish' => [
                        __("Jo'nalish kelishigi"),
                        __('kimga? nimaga? qayerga?'),
                        __("Harakat yo'nalgan tomonni bildiradi. “k” dan keyin -ka, “q” dan keyin -qa bo'ladi."),
                    ],
                    'orin' => [
                        __("O'rin-payt kelishigi"),
                        __('kimda? nimada? qayerda? qachon?'),
                        __("Harakat bo'lgan joy yoki vaqtni bildiradi."),
                    ],
                    'chiqish' => [__('Chiqish kelishigi'), __('kimdan? nimadan? qayerdan?'), __('Harakat boshlangan joyni bildiradi.')],
                ],
            ],
            'theory' => __("Kelishik qo'shimchalari otni gapdagi boshqa so'zlarga bog'laydi. O'zbek tilida 6 ta kelishik bor. Jo'nalish, o'rin-payt va chiqish kelishiklari ko'pincha harakatning yo'nalishi, joyi va boshlanish nuqtasini bildiradi: -ga, -da, -dan. “Kitob o'qidim” gapidagidek, tushum va qaratqich kelishigi ba'zan belgisiz ham qo'llanadi."),
            'formula' => null,
            'tasks' => [
                __('-ga, -da va -dan ni birma-bir tanlab, odamning harakatini solishtiring.'),
                __("“Maktab” so'zini jo'nalish kelishigida ayting."),
                __('“-ni” va “-ning” qachon yoziladi? Ikki misol tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function soundChanges(): array
    {
        return [
            'controls' => [
                self::choice('word', __("So'z"), [
                    'qishloq' => 'qishloq + i',
                    'yurak' => 'yurak + im',
                    'singil' => 'singil + im',
                    'orin' => "o'rin + i",
                    'ong' => 'ong + la',
                    'son' => 'son + a',
                    'sariq' => 'sariq + ay',
                    'past' => 'past + ay',
                    'ikki' => 'ikki + ov',
                    'men' => 'men + ning',
                    'u' => 'u + ga',
                    'shu' => 'shu + da',
                ], 'qishloq'),
                self::button('join', __("Qo'shish yoki ajratish")),
            ],
            'readouts' => ['formula' => __('Tarkibi'), 'result' => __("To'g'ri yozilishi"), 'kind' => __('Hodisa')],
            'labels' => [
                'guess' => __('Qanday yoziladi?'),
                'hint' => __("Avval o'zingiz ayting, keyin tugmani bosing."),
                'kinds' => ['new' => __('Tovush almashishi'), 'cut' => __('Tovush tushishi'), 'add' => __('Tovush orttirilishi')],
                'words' => [
                    'qishloq' => ['new', __("q tovushi g' ga almashadi.")],
                    'yurak' => ['new', __('k tovushi g ga almashadi.')],
                    'singil' => ['cut', __("Ikkinchi bo'g'indagi i unlisi tushadi.")],
                    'orin' => ['cut', __("Ikkinchi bo'g'indagi i unlisi tushadi.")],
                    'ong' => ['new', __('o unlisi a ga almashadi.')],
                    'son' => ['new', __('o unlisi a ga almashadi.')],
                    'sariq' => ['new', __("q tovushi g' ga almashadi, i tushadi.")],
                    'past' => ['cut', __('t undoshi tushadi.')],
                    'ikki' => ['cut', __('Oxirgi i unlisi tushadi.')],
                    'men' => ['cut', __('Ikki n yonma-yon kelganda biri tushadi.')],
                    'u' => ['add', __("Ko'rsatish olmoshiga n tovushi orttiriladi.")],
                    'shu' => ['add', __("Ko'rsatish olmoshiga n tovushi orttiriladi.")],
                ],
            ],
            'theory' => __("Qo'shimcha qo'shilganda ba'zan o'zak o'zgaradi. Uch hodisa bor: tovush almashishi, tushishi va orttirilishi. Ular talaffuzni osonlashtiradi va yozuvda ham aks etadi. Ranglar: qizil — almashgan, yashil — orttirilgan tovush. Hamma so'zda ham shunday bo'lmaydi: masalan, “ishtirok” so'ziga egalik qo'shilganda k saqlanadi — “ishtiroki”."),
            'formula' => null,
            'tasks' => [
                __("Har bir so'z uchun avval javobni ayting, keyin tekshiring."),
                __("Tovush tushgan so'zlarni bitta guruhga yig'ing."),
                __("“O'g'il + im” qanday yoziladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function verbTenses(): array
    {
        return [
            'controls' => [
                self::choice('verb', __("Fe'l"), ['yoz' => 'yoz', 'oqi' => "o'qi", 'bor' => 'bor', 'kel' => 'kel'], 'yoz'),
                self::choice('tense', __('Zamon'), [
                    'di' => '-di',
                    'gan' => '-gan',
                    'yap' => '-yap',
                    'kelasi' => '-a / -y',
                    'ar' => '-ar / -r',
                    'moqchi' => '-moqchi',
                ], 'yap'),
                self::choice('person', __('Shaxs-son'), ['0' => 'Men', '1' => 'Sen', '2' => 'U', '3' => 'Biz', '4' => 'Siz', '5' => 'Ular'], '0'),
                self::toggle('negative', __("Bo'lishsiz shakl"), false),
            ],
            'readouts' => ['form' => __("Hosil bo'lgan shakl"), 'tense' => __('Zamon')],
            'labels' => [
                'past' => __("o'tgan"),
                'now' => __('hozir'),
                'future' => __('kelasi'),
                'parts' => ['root' => __("o'zak"), 'no' => __('inkor'), 'tense' => __('zamon'), 'person' => __('shaxs-son')],
                'tenses' => [
                    'di' => [__("Yaqin o'tgan zamon"), __("So'zlovchi guvoh bo'lgan, aniq bo'lib o'tgan ish.")],
                    'gan' => [__("Uzoq o'tgan zamon"), __("Ish ancha oldin bo'lgan yoki natijasi hozir ma'lum.")],
                    'yap' => [__("Hozirgi zamon davom fe'li"), __('Ish ayni shu paytda bajarilmoqda.')],
                    'kelasi' => [__('Hozirgi-kelasi zamon'), __('Doimiy takrorlanadigan yoki keyin bajariladigan ish.')],
                    'ar' => [__("Kelasi zamon gumon fe'li"), __('Bajarilishi aniq emas, taxmin qilinadi.')],
                    'moqchi' => [__("Kelasi zamon maqsad fe'li"), __('Bajarishga niyat bor.')],
                ],
            ],
            'theory' => __("Fe'l shakli odatda quyidagi tartibda yig'iladi: o'zak + bo'lishsizlik + zamon + shaxs-son. Zamon ish-harakatning nutq paytiga munosabatini bildiradi: undan oldin, ayni paytda yoki keyin. O'tgan zamonning -di shaklida shaxs qo'shimchalari qisqa (-m, -ng, -k), boshqalarida to'liq (-man, -san, -miz)."),
            'formula' => __("o'zak + (ma) + zamon + shaxs-son"),
            'tasks' => [
                __("-di va -gan shakllarini vaqt o'qida solishtiring."),
                __("“O'qi” fe'lida -a o'rniga nima keladi?"),
                __("Bo'lishsiz shaklni yoqing: -ma qayerga tushadi? “-moqchi” da-chi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function compoundSentences(): array
    {
        return [
            'controls' => [
                self::choice('kind', __('Gap turi'), [
                    'sodda' => __('Sodda gap'),
                    'biriktiruv' => __('Biriktiruv'),
                    'zidlov' => __('Zidlov'),
                    'ayiruv' => __('Ayiruv'),
                    'shart' => __('Shart ergash gap'),
                    'sabab' => __('Sabab ergash gap'),
                    'payt' => __('Payt ergash gap'),
                    'boglovchisiz' => __("Bog'lovchisiz"),
                ], 'biriktiruv'),
            ],
            'readouts' => ['sentence' => __('Gap'), 'kind' => __('Gap turi'), 'connector' => __("Bog'lovchi vosita")],
            'labels' => [
                'roles' => [
                    'a' => __('sodda gap'),
                    'b' => __('sodda gap'),
                    'main' => __('bosh gap'),
                    'sub' => __('ergash gap'),
                    'link' => __("bog'lovchi"),
                ],
                'kinds' => [
                    'sodda' => [__('Sodda gap'), '—', __('Bitta kesim, bitta fikr.')],
                    'biriktiruv' => [
                        __("Bog'langan qo'shma gap (biriktiruv)"),
                        __('va, hamda'),
                        __("Ikki teng huquqli gap. “va” dan oldin vergul qo'yilmaydi."),
                    ],
                    'zidlov' => [
                        __("Bog'langan qo'shma gap (zidlov)"),
                        __('lekin, ammo, biroq'),
                        __("Fikrlar bir-biriga zid. Bog'lovchidan oldin vergul qo'yiladi."),
                    ],
                    'ayiruv' => [
                        __("Bog'langan qo'shma gap (ayiruv)"),
                        __('goh … goh, yo … yo'),
                        __("Hodisalar galma-gal yuz beradi. Takror bog'lovchi oldidan vergul qo'yiladi."),
                    ],
                    'shart' => [
                        __("Ergash gapli qo'shma gap (shart)"),
                        __('agar … -sa'),
                        __('Ergash gap bosh gapdagi ish qanday shart bilan bajarilishini bildiradi.'),
                    ],
                    'sabab' => [
                        __("Ergash gapli qo'shma gap (sabab)"),
                        __('chunki, negaki'),
                        __("Ergash gap sababni bildiradi, “chunki” dan oldin vergul qo'yiladi."),
                    ],
                    'payt' => [
                        __("Ergash gapli qo'shma gap (payt)"),
                        __('qachonki … -sa'),
                        __('Ergash gap bosh gapdagi ishning vaqtini bildiradi.'),
                    ],
                    'boglovchisiz' => [
                        __("Bog'lovchisiz qo'shma gap"),
                        __('faqat ohang'),
                        __("Gaplar ohang yordamida bog'lanadi, orasiga ma'nosiga qarab vergul, ikki nuqta yoki tire qo'yiladi."),
                    ],
                ],
            ],
            'theory' => __("Qo'shma gap ikki yoki undan ortiq sodda gapdan tuziladi. Bog'langan qo'shma gapda qismlar teng huquqli, ergash gapli qo'shma gapda biri (ergash gap) ikkinchisiga (bosh gap) tobe, bog'lovchisiz qo'shma gapda esa faqat ohang bog'laydi. Turini aniqlash uchun avval kesimlarni sanang, keyin bog'lovchini toping."),
            'formula' => null,
            'tasks' => [
                __('Har bir turda nechta kesim borligini sanang.'),
                __("Qaysi turda qismlarning birini tashlab, ikkinchisini mustaqil gap qilib bo'lmaydi?"),
                __("Zidlov bog'lovchisi bilan o'zingiz gap tuzing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function poeticMeter(): array
    {
        return [
            'controls' => [
                self::choice('meter', __('Vazn'), ['ramal' => __('Ramal'), 'hazaj' => __('Hazaj'), 'barmoq' => __('Barmoq')], 'ramal'),
                self::choice('line', __('Misra'), ['0' => __('1-misra'), '1' => __('2-misra')], '0'),
                self::range('speed', __("O'qish tezligi"), 0.4, 2, 0.1, 1),
            ],
            'readouts' => ['name' => __('Vazn nomi'), 'scheme' => __('Chizmasi'), 'syllables' => __('Hijolar soni')],
            'labels' => [
                'feet' => [
                    'ramal' => [__('foilotun'), __('foilotun'), __('foilotun'), __('foilun')],
                    'hazaj' => [__('mafoiylun'), __('mafoiylun'), __('mafoiylun'), __('mafoiylun')],
                    'barmoq' => [__('4 hijo'), __('5 hijo')],
                ],
                'meters' => [
                    'ramal' => [
                        __('Ramali musammani mahzuf'),
                        __("Alisher Navoiy g'azalidan. Uch marta “foilotun”, oxirida qisqargan “foilun”."),
                    ],
                    'hazaj' => [
                        __('Hazaji musammani solim'),
                        __("Alisher Navoiy g'azalidan. To'rt marta bir xil rukn: qisqa hijo, keyin uchta cho'ziq."),
                    ],
                    'barmoq' => [
                        __('Barmoq vazni'),
                        __("Hamid Olimjonning “O'zbekiston” she'ridan. Hijoning cho'ziqligi emas, soni muhim: har misrada 9 tadan."),
                    ],
                ],
                'verses' => [
                    'ramal' => ["Kecha kelgumdur debon ul sarvi gulro' kelmadi", "Ko'zlarimga kecha tong otquncha uyqu kelmadi"],
                    'hazaj' => ["Meni men istagan o'z suhbatig'a arjumand etmas", "Meni istar kishining suhbatin ko'nglum pisand etmas"],
                    'barmoq' => ['Vodiylarni yayov kezganda', 'Bir ajib his bor edi manda'],
                ],
            ],
            'theory' => __("Aruz vazni cho'ziq (–) va qisqa (V) hijolarning ma'lum tartibda takrorlanishiga asoslanadi. Yopiq bo'g'in odatda cho'ziq, ochiq bo'g'in qisqa yoki vazn talabi bilan cho'ziq bo'ladi. Hijolardan rukn, ruknlardan misra tuziladi. Barmoq vaznida esa faqat hijolar soni va turoqlar muhim. Navoiy va Bobur aruzda ijod qilgan, XX asr she'riyatida barmoq yetakchi bo'ldi."),
            'formula' => '– V – – / – V – – / – V – – / – V –',
            'tasks' => [
                __('Ramal va hazajda birinchi hijo qanday farq qiladi?'),
                __("Ikkinchi misrani tanlang: chizma o'zgardimi?"),
                __("Misrani shar sakrashiga mos qilib ovoz chiqarib o'qing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function literatureShelf(): array
    {
        return [
            'controls' => [
                self::choice('author', __('Muallif'), [
                    'navoiy' => __('Navoiy'),
                    'bobur' => __('Bobur'),
                    'ogahiy' => __('Ogahiy'),
                    'qodiriy' => __('Qodiriy'),
                    'cholpon' => __("Cho'lpon"),
                    'gafur' => __("G'afur G'ulom"),
                    'oybek' => __('Oybek'),
                    'hamid' => __('Hamid Olimjon'),
                    'zulfiya' => __('Zulfiya'),
                    'vohidov' => __('Erkin Vohidov'),
                    'oripov' => __('Abdulla Oripov'),
                    'hoshimov' => __("O'tkir Hoshimov"),
                ], 'navoiy'),
            ],
            'readouts' => ['years' => __('Yashagan yillari'), 'age' => __('Necha yil yashagan'), 'works' => __('Mashhur asarlari')],
            'labels' => [
                'authors' => [
                    'navoiy' => [
                        __('Alisher Navoiy'),
                        '1441–1501',
                        __('“Xamsa”, “Lison ut-tayr”, “Mahbub ul-qulub”'),
                        __("Turkiy tilda ilk to'liq “Xamsa” yaratgan buyuk shoir va davlat arbobi."),
                    ],
                    'bobur' => [
                        __('Zahiriddin Bobur'),
                        '1483–1530',
                        __('“Boburnoma”, ruboiylar'),
                        __('Shoir va sarkarda, Hindistonda Boburiylar sulolasiga asos solgan.'),
                    ],
                    'ogahiy' => [
                        __('Muhammad Rizo Ogahiy'),
                        '1809–1874',
                        __("“Ta'viz ul-oshiqin” devoni"),
                        __('Xivalik shoir, tarixchi va mohir tarjimon.'),
                    ],
                    'qodiriy' => [
                        __('Abdulla Qodiriy'),
                        '1894–1938',
                        __("“O'tkan kunlar”, “Mehrobdan chayon”"),
                        __("O'zbek romanchiligining asoschisi, qatag'on qurboni."),
                    ],
                    'cholpon' => [
                        __("Abdulhamid Cho'lpon"),
                        '1897–1938',
                        __('“Kecha va kunduz”, “Buloqlar”'),
                        __("Yangi o'zbek she'riyati asoschilaridan biri, qatag'on qurboni."),
                    ],
                    'gafur' => [
                        __("G'afur G'ulom"),
                        '1903–1966',
                        __('“Shum bola”, “Sen yetim emassan”'),
                        __("Urush yillari ko'chirib keltirilgan bolalarga bag'ishlangan she'ri mashhur."),
                    ],
                    'oybek' => [
                        __("Muso Toshmuhammad o'g'li Oybek"),
                        '1905–1968',
                        __("“Qutlug' qon”, “Navoiy”"),
                        __('Tarixiy roman ustasi, akademik.'),
                    ],
                    'hamid' => [
                        __('Hamid Olimjon'),
                        '1909–1944',
                        __("“O'zbekiston”, “Zaynab va Omon”"),
                        __("Vatan va baxt kuychisi, Zulfiyaning turmush o'rtog'i."),
                    ],
                    'zulfiya' => [
                        __('Zulfiya'),
                        '1915–1996',
                        __("“Bahor keldi seni so'roqlab”"),
                        __("Uning nomida iqtidorli qizlar uchun davlat mukofoti ta'sis etilgan."),
                    ],
                    'vohidov' => [
                        __('Erkin Vohidov'),
                        '1936–2016',
                        __("“O'zbegim”, “Nido”, “Oltin devor”"),
                        __("O'zbekiston xalq shoiri, O'zbekiston Qahramoni."),
                    ],
                    'oripov' => [
                        __('Abdulla Oripov'),
                        '1941–2016',
                        __("“O'zbekiston”, “Jannatga yo'l”"),
                        __("O'zbekiston Respublikasi Davlat madhiyasi matni muallifi."),
                    ],
                    'hoshimov' => [
                        __("O'tkir Hoshimov"),
                        '1941–2013',
                        __('“Dunyoning ishlari”, “Ikki eshik orasi”'),
                        __('Ona obrazi va oddiy odamlar hayotini samimiy tasvirlagan adib.'),
                    ],
                ],
            ],
            'theory' => __("O'zbek adabiyoti bir necha davrga bo'linadi: xalq og'zaki ijodi, qadimgi va mumtoz adabiyot (Navoiy, Bobur, Ogahiy), XX asr boshidagi jadid adabiyoti (Qodiriy, Cho'lpon) va undan keyingi davr adabiyoti. Kitoblar muallif tug'ilgan yil bo'yicha tizilgan, raqam — tug'ilgan yil. Asar va muallifni juftlab yodlash imtihonda foydali."),
            'formula' => null,
            'tasks' => [
                __("Zamondosh bo'lgan ikki muallifni toping."),
                __("“O'tkan kunlar” va “Kecha va kunduz” kimning asari?"),
                __("Mumtoz adabiyot vakillarini ajratib ko'rsating."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sevenPalaces(): array
    {
        return [
            'controls' => [
                self::choice('day', __('Kun'), [
                    'shanba' => __('Shanba'),
                    'yakshanba' => __('Yakshanba'),
                    'dushanba' => __('Dushanba'),
                    'seshanba' => __('Seshanba'),
                    'chorshanba' => __('Chorshanba'),
                    'payshanba' => __('Payshanba'),
                    'juma' => __('Juma'),
                ], 'shanba'),
                self::button('next', __('Keyingi kun')),
            ],
            'readouts' => ['day' => __('Kun'), 'colour' => __('Qasr rangi'), 'order' => __('Tartibi')],
            'labels' => [
                'days' => [
                    'shanba' => [__('Shanba'), __('qora rang'), __("Hikoyatlar shu kundan boshlanadi: Bahrom qora qasrda mehmon bo'ladi.")],
                    'yakshanba' => [__('Yakshanba'), __('sariq rang'), __('Oltin rang Quyosh kuniga mos.')],
                    'dushanba' => [__('Dushanba'), __('yashil rang'), __("Yashil — ko'klam va tiriklik ramzi.")],
                    'seshanba' => [__('Seshanba'), __('qizil (gulgun)'), __('Dostonda bu rang “gulgun” deb atalgan.')],
                    'chorshanba' => [__('Chorshanba'), __("ko'k (nilufar)"), __('Nilufar gulining rangi.')],
                    'payshanba' => [__('Payshanba'), __('sandal'), __("Xushbo'y sandal daraxti rangi.")],
                    'juma' => [__('Juma'), __('oq rang'), __('Oq — poklik ramzi. Hikoyatlar shu kuni yakunlanadi.')],
                ],
            ],
            'theory' => __("Navoiy “Xamsa”si (1483–1485) besh dostondan iborat: “Hayrat ul-abror”, “Farhod va Shirin”, “Layli va Majnun”, “Sab'ai sayyor” va “Saddi Iskandariy”. “Sab'ai sayyor”da shoh Bahrom Dilorom ismli sevgilisidan ayrilib, iztirob chekadi. Unga yetti rangda yetti qasr quriladi, har kuni bir musofir hikoyat aytadi. Qasrlar ko'rinishi erkin tasvirlangan."),
            'formula' => null,
            'tasks' => [
                __('Yetti rangni kunlari bilan yoddan sanang, keyin tekshiring.'),
                __('“Xamsa”ning besh dostonini tartib bilan ayting.'),
                __('Hikoyatlar qaysi kundan boshlanib, qaysi kuni tugaydi?'),
            ],
        ];
    }
}
