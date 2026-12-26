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

    /**
     * @return Lab
     */
    private static function partsOfSpeech(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Gap'), ['garden' => __("Bog'da"), 'book' => __('Kitob'), 'friend' => __("Do'st"), 'rain' => __("Yomg'ir"), 'weather' => __('Ob-havo')], 'garden'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => [
                    'noun' => __('ot'),
                    'verb' => __("fe'l"),
                    'adjective' => __('sifat'),
                    'adverb' => __('ravish'),
                    'pronoun' => __('olmosh'),
                    'numeral' => __('son'),
                    'helper' => __('yordamchi'),
                    'interjection' => __('undov'),
                ],
                'notes' => [
                    'garden' => __('“Quvnoq” belgini bildiradi — sifat; “tez” harakat belgisini bildiradi — ravish.'),
                    'book' => __("“Ikkita” sanoqni bildiradi: nechta? — son. “Men” ot o'rnida kelgan — olmosh."),
                    'friend' => __("“Bilan” mustaqil ma'noga ega emas: ko'makchi, yordamchi so'z."),
                    'rain' => __("“Lekin” gaplarni bog'laydi: bog'lovchi."),
                    'weather' => __("“Oh” his-hayajonni bildiradi: undov so'z. “Juda” belgining darajasini kuchaytiradi."),
                ],
            ],
            'theory' => __("Mustaqil so'zlar so'roqqa javob beradi va gap bo'lagi bo'ladi: ot, sifat, son, olmosh, fe'l, ravish. Yordamchi so'zlar (ko'makchi, bog'lovchi, yuklama) ularni bog'laydi yoki ma'no qo'shadi. Undov, modal va taqlid so'zlar alohida guruh."),
            'formula' => null,
            'tasks' => [
                __("Javobni yashiring va har bir blok turkumini o'zingiz ayting."),
                __("“Yaxshi” so'zini sifat va ravish qilib ikki gap tuzing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function wordMeanings(): array
    {
        return [
            'controls' => [
                self::choice('sample', __("So'zlar guruhi"), [
                    'face' => __('Sinonim: yuz'),
                    'big' => __('Sinonim: katta'),
                    'good' => __('Antonim: yaxshi'),
                    'early' => __('Antonim: erta'),
                    'horse' => __('Omonim: ot'),
                    'apple' => __('Omonim: olma'),
                    'century' => __('Paronim: asr'),
                    'people' => __('Paronim: azm'),
                ], 'face'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['base' => __("asosiy so'z"), 'synonym' => __("ma'nodosh"), 'antonym' => __('zid'), 'homonym' => __('shakldosh'), 'paronym' => __('talaffuzdosh')],
                'notes' => [
                    'face' => __("“Yuz” — betaraf, “chehra” — ko'tarinki, “bashara” — salbiy bo'yoqli."),
                    'big' => __("Ma'no bir, daraja boshqa: “bahaybat” eng kuchlisi."),
                    'good' => __("Zid ma'noli so'zlar maqol va she'rlarda ko'p ishlatiladi."),
                    'early' => __('“Erta” va “kech” — vaqt bildiruvchi ravish antonimlar.'),
                    'horse' => __("“Ot”: hayvon; ism; narsani uloqtirishga buyruq — uch xil so'z, shakli bir xil."),
                    'apple' => __("“Olma”: meva va “olmoq” fe'lining inkor buyrug'i."),
                    'century' => __("“Asr” — yuz yil, “asir” — tutqun. Bitta tovush ma'noni o'zgartiradi."),
                    'people' => __("“Azm” — qat'iy qaror, “azim” — ulkan."),
                ],
            ],
            'theory' => __("Sinonimlar nutqni boyitadi va takrordan saqlaydi. Omonimning ma'nosi faqat gap ichida aniqlashadi. Paronimlarni adashtirish — keng tarqalgan nutq xatosi."),
            'formula' => null,
            'tasks' => [
                __("“Ot” so'zining uch ma'nosiga uchta gap tuzing."),
                __("“Chiroyli” so'ziga beshta sinonim toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function idioms(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Ibora'), [
                    'sky' => __('Boshi osmonga yetmoq'),
                    'sleeve' => __('Yeng shimarmoq'),
                    'open' => __("Qo'li ochiq"),
                    'mouth' => __("Og'zi ochilib qolmoq"),
                    'tongue' => __('Tili tutilib qolmoq'),
                    'needle' => __('Igna tashlasa yerga tushmaydi'),
                ], 'sky'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol'), 'meaning' => __("Ma'nosi")],
            'labels' => [
                'kinds' => ['idiom' => __('ibora')],
                'facts' => [
                    'sky' => ['meaning' => __('Juda xursand')],
                    'sleeve' => ['meaning' => __("G'ayrat bilan")],
                    'open' => ['meaning' => __('Saxiy')],
                    'mouth' => ['meaning' => __('Hayron')],
                    'tongue' => ['meaning' => __('Gapira olmay')],
                    'needle' => ['meaning' => __('Juda gavjum')],
                ],
                'notes' => [
                    'sky' => __("Hech kim osmonga ko'tarilmaydi: ibora ko'chma ma'noda. Sinonimi — “terisiga sig'maslik”."),
                    'sleeve' => __('Ishga astoydil kirishmoq.'),
                    'open' => __("Antonimi — “qo'li qattiq”, ya'ni xasis."),
                    'mouth' => __('Kuchli hayrat holati.'),
                    'tongue' => __("Hayajondan so'z topolmaslik."),
                    'needle' => __("Joy juda tor va odam ko'p bo'lganda aytiladi."),
                ],
            ],
            'theory' => __("Ibora — ikki yoki undan ortiq so'zdan tuzilgan, yaxlit ko'chma ma'noli barqaror birikma. Gapda bitta bo'lak vazifasida keladi. Ibora so'zlarini boshqasi bilan almashtirib bo'lmaydi, so'zma-so'z tarjima qilish ham xato."),
            'formula' => null,
            'tasks' => [
                __("Har bir iborani bitta so'z bilan almashtiring."),
                __("“Ko'z” so'zi qatnashgan uchta ibora toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function spellingRules(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Qoida'), [
                    'xh' => __('x va h'),
                    'oa' => __('a yoki o'),
                    'double' => __("Qo'sh undosh"),
                    'sign' => __('Tutuq belgisi'),
                    'hyphen' => __('Chiziqcha'),
                    'capital' => __('Bosh harf'),
                    'join' => __("Qo'shma so'zlar"),
                    'change' => "q–g', k–g",
                ], 'xh'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('diqqat')],
                'notes' => [
                    'xh' => __("“X” til orqasida qattiq, “h” bo'g'izda yumshoq aytiladi: “xat”, “xona”, lekin “hayot”, “shahar”."),
                    'oa' => __("Birinchi bo'g'inda “a” yoziladi, talaffuzda “o” ga yaqin eshitilsa ham: “bahor”, “savol”, “zamon”."),
                    'double' => __("Ikki bir xil undosh to'liq yoziladi: “ikki”, “katta”, “alla”."),
                    'sign' => __("Unlidan keyin cho'ziqlik, undoshdan keyin ajratib aytishni bildiradi: “ma'no”, “san'at”, “e'lon”."),
                    'hyphen' => __("Juft va takror so'zlar, taxminiy sonlar chiziqcha bilan yoziladi."),
                    'capital' => __('Atoqli otlar bosh harf bilan yoziladi: joy, ism, taxallus.'),
                    'join' => __("Bir tushunchani bildirgan qo'shma otlar qo'shib yoziladi: “belbog'”, “ko'zoynak”, “qo'lqop”."),
                    'change' => __("Egalik qo'shimchasi qo'shilganda “q” → “g'”, “k” → “g”: “qishloq” → “qishlog'im”, “yurak” → “yuragim”."),
                ],
            ],
            'theory' => __("Imlo talaffuzga emas, qoidaga asoslanadi. Shubha tug'ilsa, so'zning o'zagini toping, uni boshqa shaklda aytib ko'ring yoki imlo lug'atidan foydalaning."),
            'formula' => null,
            'tasks' => [
                __("Har bir qoidaga yana uchta so'z toping."),
                __("“Taroq”, “buloq”, “o'rtoq” so'zlariga egalik qo'shimchasini qo'shing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function punctuation(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Qoida holati'), [
                    'list' => __("Uyushiq bo'laklar"),
                    'colon' => __("Umumlashtiruvchi so'z"),
                    'address' => __('Undalma'),
                    'quote' => __("Ko'chirma gap"),
                    'dash' => __('Ega va kesim'),
                    'and' => __("Qo'shma gap"),
                    'question' => __("So'roq gap"),
                ], 'list'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['mark' => __('belgi')],
                'notes' => [
                    'list' => __("“Va” dan oldin vergul qo'yilmaydi, sanoqdagi qolgan bo'laklar vergul bilan ajratiladi."),
                    'colon' => __("Umumlashtiruvchi so'z oldin kelsa, undan keyin ikki nuqta qo'yiladi."),
                    'address' => __("Undalma gap boshida kelsa, undan keyin vergul qo'yiladi."),
                    'quote' => __("Muallif gapidan keyin ikki nuqta, o'zganing gapi qo'shtirnoqda, so'ng vergul va tire."),
                    'dash' => __("Ega ham, kesim ham ot bo'lsa, ular orasiga tire qo'yiladi."),
                    'and' => __("“Lekin”, “ammo”, “biroq” dan oldin vergul qo'yiladi."),
                    'question' => __("So'roq olmoshi bor gap oxirida so'roq belgisi turadi."),
                ],
            ],
            'theory' => __("Tinish belgilari yozma nutqda pauza va ohang o'rnini bosadi. Ular noto'g'ri qo'yilsa, ma'no o'zgaradi: “Kechirish mumkin emas, jazolash kerak” va “Kechirish, mumkin emas jazolash kerak” — butunlay boshqa gaplar."),
            'formula' => null,
            'tasks' => [
                __("Umumlashtiruvchi so'z sanoqdan keyin kelsa, qaysi belgi qo'yiladi?"),
                __("Undalmani gap o'rtasiga ko'chiring: nechta vergul kerak?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function speechStyles(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Uslub'), ['talk' => __("So'zlashuv"), 'science' => __('Ilmiy'), 'official' => __('Rasmiy'), 'press' => __('Publitsistik'), 'art' => __('Badiiy')], 'talk'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol'), 'where' => __('Qayerda ishlatiladi')],
            'labels' => [
                'kinds' => ['sign' => __('uslub belgisi')],
                'facts' => [
                    'talk' => ['where' => __('Kundalik suhbat')],
                    'science' => ['where' => __('Darslik, maqola')],
                    'official' => ['where' => __('Hujjat, ariza')],
                    'press' => ['where' => __('Gazeta, televideniye')],
                    'art' => ['where' => __("She'r, hikoya")],
                ],
                'notes' => [
                    'talk' => __("Undov so'zlar, qisqartma va yuklamalar, jonli ohang."),
                    'science' => __("Atamalar va aniq ta'rif: his-tuyg'u yo'q."),
                    'official' => __("Qolip iboralar va majhul fe'llar."),
                    'press' => __("Xabar beradi va o'quvchiga ta'sir qiladi."),
                    'art' => __('Jonlantirish va obrazli ifoda.'),
                ],
            ],
            'theory' => __("Uslub nutq vaziyatiga qarab tanlanadi. Rasmiy hujjatda badiiy o'xshatish, do'stlar suhbatida esa rasmiy qolip g'alati eshitiladi. Bir matnda uslublarni aralashtirish — uslubiy xato."),
            'formula' => null,
            'tasks' => [
                __("Maktab bog'i haqida ikki uslubda gap yozing."),
                __('Ariza qaysi uslubda yoziladi va nega?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function addressWords(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'friend' => __("Do'stim"),
                    'land' => __('Ona yurtim'),
                    'middle' => "O'g'lim",
                    'maybe' => __('Ehtimol'),
                    'sorry' => __('Afsuski'),
                    'first' => __('Birinchidan'),
                    'mine' => __('Menimcha'),
                ], 'friend'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['address' => __('undalma'), 'intro' => __("kirish so'z")],
                'notes' => [
                    'friend' => __('Undalma murojaat qilingan shaxsni bildiradi va gap boshida kelgan.'),
                    'land' => __("Undalma birikma ham bo'lishi mumkin: yoyiq undalma."),
                    'middle' => __("Undalma gap oxirida: undan oldin vergul qo'yiladi."),
                    'maybe' => __('Taxmin, ishonchsizlik bildiradi.'),
                    'sorry' => __("So'zlovchining afsusini bildiradi."),
                    'first' => __("Fikrlar tartibini ko'rsatadi."),
                    'mine' => __('Fikr kimga tegishli ekanini bildiradi.'),
                ],
            ],
            'theory' => __("Undalma va kirish so'zlar gapning boshqa bo'laklari bilan grammatik bog'lanmaydi, ularga so'roq berib bo'lmaydi. Yozuvda vergul bilan ajratiladi, talaffuzda pauza qilinadi."),
            'formula' => null,
            'tasks' => [
                __("Undalmani olib tashlang: gap ma'nosi saqlanadimi?"),
                __("“Baxtimizga” so'zi bilan ikki gap tuzing: birida kirish so'z bo'lsin."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function literaryDevices(): array
    {
        return [
            'controls' => [
                self::choice('sample', __("San'at turi"), ['simile' => __('Tashbeh'), 'metaphor' => __('Istiora'), 'contrast' => __('Tazod'), 'hyperbole' => __("Mubolag'a"), 'person' => __('Tashxis'), 'repeat' => __('Takrir')], 'simile'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['device' => __('badiiy vosita')],
                'notes' => [
                    'simile' => __("Bir narsa ikkinchisiga “-dek”, “kabi”, “go'yo” yordamida o'xshatiladi."),
                    'metaphor' => __("O'xshatilgan narsaning o'zi aytilmaydi: “oq oltin” — paxta."),
                    'contrast' => __("Zid ma'noli so'zlar yonma-yon keladi va ta'sirni oshiradi."),
                    'hyperbole' => __('Belgi yoki harakat haddan tashqari kuchaytiriladi.'),
                    'person' => __('Jonsiz narsaga insonga xos harakat beriladi.'),
                    'repeat' => __("So'z ta'kidlash uchun takrorlanadi."),
                ],
            ],
            'theory' => __("Badiiy san'atlar mumtoz she'riyatda alohida ilm — “ilmi bade'” sifatida o'rganilgan. Tashbeh va istiora farqi: tashbehda ikkala narsa ham aytiladi, istiorada faqat o'xshatilgani qoladi. Navoiy va Bobur g'azallarida bir baytda bir nechta san'at uchraydi."),
            'formula' => null,
            'tasks' => [
                __("“Oydek go'zal” tashbehini istioraga aylantiring."),
                __("Darslikdagi she'rdan uchta san'at toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function predicateTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['verb' => __("Sodda fe'l kesim"), 'verb2' => __("Murakkab fe'l kesim"), 'noun' => __('Ot kesim'), 'link' => __("Bog'lamali ot kesim"), 'idiom' => __('Iborali kesim')], 'verb'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ega' => __('Ega'), 'fel' => __("Fe'l kesim"), 'ot' => __('Ot kesim'), 'bog' => __("Bog'lama")],
                'notes' => [
                    'verb' => __("Bitta fe'l bilan ifodalangan kesim."),
                    'verb2' => __("Yetakchi va ko'makchi fe'l birga bitta kesim bo'ladi."),
                    'noun' => __("Bog'lama yo'q, shuning uchun ot kesim oldidan tire qo'yiladi."),
                    'link' => __("“Edi” bog'lamasi o'tgan zamonni bildiradi."),
                    'idiom' => __('Ibora yaxlit holda bitta kesim vazifasida keladi.'),
                ],
            ],
            'theory' => __("Kesim gapning markazi: u shaxs, son, zamon va maylni bildiradi. Fe'l bilan ifodalangani — fe'l kesim, ot, sifat, son yoki olmosh bilan ifodalangani — ot kesim."),
            'formula' => null,
            'tasks' => [
                __("Ot kesim oldidan qachon tire qo'yiladi?"),
                __("“Kitob — bilim manbai” gapida bog'lama qo'shib ko'ring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function adverbialTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['time' => __("Payt va o'rin"), 'cause' => __('Sabab'), 'aim' => __('Maqsad'), 'way' => __('Tarz'), 'much' => __('Daraja-miqdor'), 'cond' => __('Shart')], 'time'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => [
                    'payt' => __('Payt holi'),
                    'orin' => __("O'rin holi"),
                    'sabab' => __('Sabab holi'),
                    'maqsad' => __('Maqsad holi'),
                    'tarz' => __('Tarz holi'),
                    'daraja' => __('Daraja-miqdor holi'),
                    'shart' => __('Shart holi'),
                ],
                'notes' => [
                    'time' => __('Qachon? — ertaga. Qayerda? — Samarqandda.'),
                    'cause' => __('Nima sababdan? “Tufayli”, “uchun”, “-dan” sababni bildiradi.'),
                    'aim' => __("Nima maqsadda? — o'qish uchun."),
                    'way' => __('Qanday? Qay tarzda? — asta-sekin.'),
                    'much' => __("Qancha? Qay darajada? — juda ko'p."),
                    'cond' => __('Qanday shart bilan? — harakat qilmasdan.'),
                ],
            ],
            'theory' => __("Hol kesimga bog'lanib, ish-harakatning payti, o'rni, sababi, maqsadi, tarzi va miqdorini bildiradi. Ko'pincha ravish, ravishdosh yoki o'rin-payt, jo'nalish, chiqish kelishigidagi ot bilan ifodalanadi."),
            'formula' => null,
            'tasks' => [
                __("Gapda ikki xil hol bo'lsa, qaysi biri oldin keladi?"),
                __("“Kelmadi” kesimiga sabab va payt holini qo'shing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function attributeTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['direct' => __('Vositasiz'), 'indirect' => __('Vositali'), 'quality' => __('Sifatlovchi'), 'owner' => __('Qaratqich'), 'title' => __('Izohlovchi')], 'direct'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['vsiz' => __("Vositasiz to'ldiruvchi"), 'vli' => __("Vositali to'ldiruvchi"), 'sif' => __('Sifatlovchi'), 'qar' => __('Qaratqich'), 'izo' => __('Izohlovchi')],
                'notes' => [
                    'direct' => __("Kimni? Nimani? — tushum kelishigi. Belgisiz ham kelishi mumkin: ko'chat ekdi."),
                    'indirect' => __('Kimga? Nima haqida? Kim bilan? savollariga javob beradi.'),
                    'quality' => __('Qanday? Qaysi? Nechta? — otning belgisini bildiradi.'),
                    'owner' => __("Kimning? Nimaning? Qaralmish (hovlisi) egalik qo'shimchasini oladi."),
                    'title' => __('Kasb, unvon, laqab bilan boshqa nom beradi.'),
                ],
            ],
            'theory' => __("To'ldiruvchi kesimga, aniqlovchi esa otga bog'lanadi. Tushum kelishigidagi to'ldiruvchi vositasiz, qolganlari vositali. Aniqlovchi uch xil: sifatlovchi, qaratqich va izohlovchi."),
            'formula' => null,
            'tasks' => [
                __("“Kitobning muqovasi” birikmasida qaralmish qaysi so'z?"),
                __('Bitta gapda uch xil aniqlovchi ishlating.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function homogeneousParts(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'comma' => __('Uyushiq ega'),
                    'and' => __('“Va” bilan'),
                    'but' => __('Zidlash'),
                    'before' => __("Umumlashtiruvchi so'z oldin"),
                    'after' => __("Umumlashtiruvchi so'z keyin"),
                ], 'comma'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['uyu' => __("Uyushiq bo'lak"), 'umu' => __("Umumlashtiruvchi so'z"), 'bog' => __("Bog'lovchilar"), 'bel' => __('Tinish belgisi')],
                'notes' => [
                    'comma' => __("Bog'lovchi yo'q — vergul qo'yiladi."),
                    'and' => __("“Va”, “hamda” oldidan vergul qo'yilmaydi."),
                    'but' => __('“Lekin”, “ammo”, “biroq” oldidan vergul shart.'),
                    'before' => __("Umumlashtiruvchi so'zdan keyin ikki nuqta."),
                    'after' => __("Umumlashtiruvchi so'zdan oldin tire."),
                ],
            ],
            'theory' => __("Uyushiq bo'laklar bir xil so'roqqa javob beradi va bitta bo'lakka bog'lanadi. Ular teng bog'lovchilar yoki sanash ohangi bilan bog'lanadi."),
            'formula' => null,
            'tasks' => [
                __('Uyushiq hol qatnashgan gap tuzing.'),
                __("Umumlashtiruvchi so'zni gap oxiriga ko'chirsangiz, qaysi belgi o'zgaradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function detachedParts(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['subject' => __('Ajratilgan izohlovchi'), 'place' => __("Ajratilgan o'rin holi"), 'time' => __('Ajratilgan payt holi'), 'object' => __("Ajratilgan to'ldiruvchi")], 'subject'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ajr' => __("Ajratilgan bo'lak"), 'izh' => __("Izohlanayotgan bo'lak"), 'bel' => __('Tinish belgisi')],
                'notes' => [
                    'subject' => __("“Yoshlar” so'zi “biz” olmoshini aniqlashtiradi."),
                    'place' => __('Qayerda ekani aniqlashtirildi.'),
                    'time' => __('Aniq vaqt umumiy vaqtni izohlaydi.'),
                    'object' => __("Ajratilgan bo'lak izohlanayotgan bo'lak bilan bir xil shaklda keladi."),
                ],
            ],
            'theory' => __("Ajratilgan bo'lak o'zidan oldingi bo'lakni izohlaydi, aniqlashtiradi. Og'zaki nutqda pauza va ohang bilan, yozuvda vergul yoki tire bilan ajratiladi."),
            'formula' => null,
            'tasks' => [
                __("Ajratilgan bo'lakni olib tashlang: gap ma'nosi saqlanadimi?"),
                __("“Men” olmoshiga ajratilgan izohlovchi qo'shing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function simpleSentenceTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'short' => __("Yig'iq gap"),
                    'long' => __('Yoyiq gap'),
                    'noSubject' => __('Egasiz gap'),
                    'naming' => __('Atov gap'),
                    'partial' => __("To'liqsiz gap"),
                    'word' => __("So'z-gap"),
                ], 'short'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ega' => __('Ega'), 'kes' => __('Kesim'), 'tol' => __("To'ldiruvchi"), 'hol' => __('Hol'), 'ani' => __('Aniqlovchi')],
                'notes' => [
                    'short' => __("Faqat bosh bo'laklar: ega va kesim."),
                    'long' => __("Bosh bo'laklar ikkinchi darajali bo'laklar bilan kengaydi."),
                    'noSubject' => __("Ega yo'q va uni tiklab ham bo'lmaydi."),
                    'naming' => __('Narsa yoki hodisaning mavjudligi aytiladi, xolos.'),
                    'partial' => __("Javobda kesim tushib qolgan, lekin oldingi gapdan ma'lum."),
                    'word' => __("“Ha”, “yo'q”, “balki” bo'laklarga ajralmaydigan gap bo'la oladi."),
                ],
            ],
            'theory' => __("Sodda gapda bitta kesimlik markazi bor. Tuzilishiga ko'ra yig'iq yoki yoyiq, to'liq yoki to'liqsiz, egali yoki egasiz bo'ladi."),
            'formula' => null,
            'tasks' => [
                __('“Uy tinch” va “Tinch uy” gaplarining farqi nimada?'),
                __("Yig'iq gapni uch bo'lak qo'shib yoying."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function sentencePurpose(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['tell' => __('Darak gap'), 'ask' => __("So'roq gap"), 'order' => __('Buyruq gap'), 'wish' => __('Istak gap'), 'cry' => __('Undov gap')], 'tell'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['vos' => __('Ifodalovchi vosita'), 'bel' => __('Tinish belgisi')],
                'notes' => [
                    'tell' => __('Xabar beradi, ohang oxirida pasayadi.'),
                    'ask' => __("“-mi” yuklamasi, so'roq olmoshi yoki ohang so'roq hosil qiladi."),
                    'order' => __("Buyruq-istak maylidagi fe'l harakatga undaydi."),
                    'wish' => __('“Koshki”, “qani edi” va “-sa” orzu-istakni bildiradi.'),
                    'cry' => __('Har qanday gap kuchli his bilan aytilsa, undov gapga aylanadi.'),
                ],
            ],
            'theory' => __("Gap xabar berish, so'rash, buyurish yoki istak bildirish uchun aytiladi. Shu maqsadga qarab ohang, yuklama, fe'l mayli va tinish belgisi tanlanadi."),
            'formula' => null,
            'tasks' => [
                __('“Sen kelding” gapini uch xil maqsadda ayting.'),
                __("Ritorik so'roq javob talab qiladimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function wordCombinations(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'join' => __('Bitishuv'),
                    'join2' => __("Bitishuv: ravish va fe'l"),
                    'agree' => __('Moslashuv'),
                    'govern' => __('Kelishikli boshqaruv'),
                    'post' => __("Ko'makchili boshqaruv"),
                ], 'join'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['tobe' => __("Tobe so'z"), 'hokim' => __("Hokim so'z"), 'vos' => __("Bog'lovchi vosita")],
                'notes' => [
                    'join' => __("Qo'shimchasiz, faqat tartib va ohang bilan bog'lanadi."),
                    'join2' => __("Ravish ham fe'lga bitishadi."),
                    'agree' => __("Qaratqich kelishigi va egalik qo'shimchasi bir-biriga mos keladi."),
                    'govern' => __("Fe'l tobe so'zdan ma'lum kelishikni talab qiladi."),
                    'post' => __("Bu yerda vosita — ko'makchi."),
                ],
            ],
            'theory' => __("So'z birikmasi kamida ikki mustaqil so'zdan tuziladi: biri hokim, ikkinchisi tobe. Tobe so'zdan hokimga so'roq beriladi. Ega va kesim so'z birikmasi emas, gapdir."),
            'formula' => null,
            'tasks' => [
                __("“Beshta olma” va “olmani yemoq” qaysi usulda bog'langan?"),
                __("“Temir yo'l” so'z birikmasimi yoki qo'shma so'zmi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function subordinateClauses(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'cause' => __('Sabab: chunki'),
                    'cond' => __('Shart: -sa'),
                    'though' => __("To'siqsizlik: -sa ham"),
                    'pronoun' => __("Ko'rsatish olmoshi"),
                    'relative' => __("Nisbiy so'z: kim — o'sha"),
                    'deb' => __("“Deb” so'zi"),
                ], 'cause'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['erg' => __('Ergash gap'), 'bosh' => __('Bosh gap'), 'vos' => __("Bog'lovchi vosita")],
                'notes' => [
                    'cause' => __("“Chunki”, “negaki” sababni bosh gapdan keyin qo'shadi."),
                    'cond' => __("Shart mayli ergash gapni bosh gapga bog'laydi."),
                    'though' => __("To'siq bor, lekin harakat baribir bajariladi."),
                    'pronoun' => __("Ergash gap olmoshning ma'nosini ochadi."),
                    'relative' => __("Juft nisbiy so'zlar maqollarda ko'p uchraydi."),
                    'deb' => __('“Deb” maqsadni bildiradi.'),
                ],
            ],
            'theory' => __("Ergashgan qo'shma gapda ergash gap bosh gapga tobe bo'lib, uni izohlaydi. Vositalar: ergashtiruvchi bog'lovchilar, shart mayli, ko'makchili qurilma, “deb”, ko'rsatish olmoshi va nisbiy so'zlar."),
            'formula' => null,
            'tasks' => [
                __('Ergash gapdan bosh gapga savol bering.'),
                __('“Chunki” li gapni sodda gapga aylantiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function asyndeticSentences(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'comma' => __('Bir paytlilik: vergul'),
                    'semi' => __("Uzoqroq bog'lanish: nuqtali vergul"),
                    'colon' => __('Sabab, izoh: ikki nuqta'),
                    'dash' => __('Natija, shart: tire'),
                    'contrast' => __('Zidlik: tire'),
                ], 'comma'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['bir' => __('Birinchi qism'), 'iki' => __('Ikkinchi qism'), 'bel' => __('Tinish belgisi')],
                'notes' => [
                    'comma' => __('Voqealar sanaladi — vergul.'),
                    'semi' => __("Qismlar ichida vergul bor yoki ma'no uzoqroq."),
                    'colon' => __('Ikkinchi qism birinchisining sababini yoki izohini beradi.'),
                    'dash' => __('Ikkinchi qism natijani bildiradi.'),
                    'contrast' => __('Qismlar bir-biriga zid yoki qiyos.'),
                ],
            ],
            'theory' => __("Bog'lovchisiz qo'shma gap qismlari faqat ohang bilan bog'lanadi. Uni bog'langan yoki ergashgan qo'shma gapga aylantirib, to'g'ri tinish belgisini topish mumkin."),
            'formula' => null,
            'tasks' => [
                __("Qismlar orasiga “chunki” qo'yib bo'lsa, qaysi belgi kerak?"),
                __('Ikki nuqta va tire uchun bittadan maqol toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function directSpeech(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['before' => __('Muallif gapi oldin'), 'after' => __('Muallif gapi keyin'), 'middle' => __("Muallif gapi o'rtada"), 'indirect' => __("O'zlashtirma gap")], 'before'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['mua' => __('Muallif gapi'), 'koc' => __("Ko'chirma gap"), 'ozl' => __("O'zlashtirma gap"), 'bel' => __('Tinish belgisi')],
                'notes' => [
                    'before' => __("Ikki nuqta, qo'shtirnoq, bosh harf."),
                    'after' => __("Qo'shtirnoqdan keyin vergul va tire."),
                    'middle' => __('Muallif gapi ikki tomondan vergul va tire bilan ajraladi.'),
                    'indirect' => __("Qo'shtirnoq yo'q, shaxs va fe'l shakli o'zgardi."),
                ],
            ],
            'theory' => __("Ko'chirma gap boshqa shaxs so'zini aynan beradi. O'zlashtirma gapda mazmun saqlanadi, lekin olmosh, shaxs va fe'l shakli so'zlovchiga moslashadi."),
            'formula' => null,
            'tasks' => [
                __("“Men kelaman, — dedi u.” Buni o'zlashtirma gapga aylantiring."),
                __("So'roq gapda belgi qo'shtirnoq ichida qoladimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function nativePronouns(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Kishilik va ko'rsatish"), 'b' => __("So'roq va o'zlik"), 'c' => __('Belgilash'), 'd' => __("Bo'lishsizlik"), 'e' => __('Gumon')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => [
                    'kis' => __('Kishilik'),
                    'kor' => __("Ko'rsatish"),
                    'sor' => __("So'roq"),
                    'bel' => __('Belgilash'),
                    'bol' => __("Bo'lishsizlik"),
                    'gum' => __('Gumon'),
                    'ozl' => __("O'zlik"),
                ],
                'notes' => [
                    'a' => __("“Biz” — so'zlovchilar, “bu” — yaqindagi narsa."),
                    'b' => __("“O'z” olmoshi egalik qo'shimchasi bilan keladi."),
                    'c' => __('“Hamma”, “barcha”, “har kim”, “har bir” umumlashtiradi.'),
                    'd' => __("“Hech” bilan kelganda kesim ham bo'lishsiz bo'ladi."),
                    'e' => __("“-dir” va “alla-” noma'lumlikni bildiradi."),
                ],
            ],
            'theory' => __("Olmosh ot, sifat, son o'rnida keladi, lekin ularni nomlamaydi, faqat ishora qiladi. Ma'nosiga ko'ra yetti turi bor."),
            'formula' => null,
            'tasks' => [
                __('“Alla-” bilan boshlanadigan uchta olmosh ayting.'),
                __("“O'sha” va “shu” ni qachon almashtirib bo'lmaydi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function adverbKinds(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Payt va holat'), 'b' => __("O'rin va miqdor"), 'c' => __('Maqsad'), 'd' => __('Sabab'), 'e' => __('Yasama ravish')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['hol' => __('Ish-harakat holati'), 'pay' => __('Payt'), 'ori' => __("O'rin"), 'miq' => __('Miqdor-daraja'), 'maq' => __('Maqsad'), 'sab' => __('Sabab')],
                'notes' => [
                    'a' => __("Qachon? Qanday? so'roqlariga javob beradi."),
                    'b' => __('“Ancha”, “juda”, “sal” belgini kuchaytiradi yoki kamaytiradi.'),
                    'c' => __("“Ataylab”, “jo'rttaga” — maqsad ravishlari."),
                    'd' => __('“Noiloj”, “chorasizlikdan” — sababni bildiradi.'),
                    'e' => __('“-larcha”, “-ona”, “-cha” ravish yasaydi.'),
                ],
            ],
            'theory' => __("Ravish harakat yoki belgining belgisini bildiradi va o'zgarmaydi. U ko'pincha fe'lga bog'lanib, gapda hol bo'ladi."),
            'formula' => null,
            'tasks' => [
                __("“Yaxshi bola” va “yaxshi o'qiydi”: qaysi birida ravish vazifasi bor?"),
                __("“-lab” qo'shimchasi bilan ravish yasang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function auxiliaryWords(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Ko'makchi"), 'b' => __("Teng bog'lovchi"), 'c' => __("Ergashtiruvchi bog'lovchi"), 'd' => __('Yuklama'), 'e' => __("Qo'shimcha yuklama")], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['kom' => __("Ko'makchi"), 'bog' => __("Bog'lovchilar"), 'yuk' => __('Yuklama')],
                'notes' => [
                    'a' => __("Ko'makchi otdan keyin keladi: bilan, uchun, kabi, sari, haqida."),
                    'b' => __("Ayiruv bog'lovchilari takrorlanib keladi, oralarida vergul."),
                    'c' => __("“Agar”, “chunki”, “toki” ergash gapni bog'laydi."),
                    'd' => __("Yuklama ma'noni ta'kidlaydi, chegaralaydi yoki so'roqqa aylantiradi."),
                    'e' => __('“Hatto”, “ham” kuchaytiradi.'),
                ],
            ],
            'theory' => __("Yordamchi so'zlar mustaqil ma'no bildirmaydi va gap bo'lagi bo'lmaydi. Ko'makchi boshqaradi, bog'lovchi bog'laydi, yuklama qo'shimcha ma'no beradi."),
            'formula' => null,
            'tasks' => [
                __("“Bilan” qachon ko'makchi, qachon bog'lovchi bo'ladi?"),
                __('“-mi”, “-chi”, “-ku” yuklamalari bilan gap tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function modalInterjections(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('His undovi'), 'b' => __('Buyruq undovi'), 'c' => __('Tovushga taqlid'), 'd' => __('Holatga taqlid'), 'e' => __("Modal so'z")], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['und' => __("Undov so'z"), 'taq' => __("Taqlid so'z"), 'mod' => __("Modal so'z")],
                'notes' => [
                    'a' => __("His-tuyg'u: voy, eh, oh, ura."),
                    'b' => __("Harakatga chorlaydi yoki to'xtatadi."),
                    'c' => __('Tovushga taqlid: taq-taq, shildir, gumbur.'),
                    'd' => __("Ko'rinishga taqlid: yalt-yult, lip-lip."),
                    'e' => __("So'zlovchining fikrga munosabati: ishonch yoki taxmin."),
                ],
            ],
            'theory' => __("Bu so'zlar mustaqil ham, yordamchi ham emas. Undov his-hayajonni, taqlid tovush va holatni, modal so'z so'zlovchining munosabatini bildiradi."),
            'formula' => null,
            'tasks' => [
                __("Taqlid so'zlardan fe'l yasang: gumbur — ..."),
                __('“Balki” va “albatta” ishonch darajasida qanday farqlanadi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function verbVoices(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Aniq nisbat'), 'b' => __("O'zlik nisbati"), 'c' => __('Majhul nisbat'), 'd' => __('Orttirma nisbat'), 'e' => __('Birgalik nisbati')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['baj' => __('Bajaruvchi'), 'nis' => __("Nisbat qo'shimchasi"), 'fel' => __("Fe'l asosi")],
                'notes' => [
                    'a' => __("Ega harakatni o'zi bajaradi, qo'shimcha yo'q."),
                    'b' => __("Harakat bajaruvchining o'ziga qaytadi: -n, -in, -l."),
                    'c' => __("Bajaruvchi noma'lum yoki muhim emas: -l, -il, -n."),
                    'd' => __('Harakat boshqaga bajartiriladi: -t, -dir, -gaz, -kaz.'),
                    'e' => __('Bir necha kishi birga bajaradi: -sh, -ish.'),
                ],
            ],
            'theory' => __("Nisbat harakat bilan bajaruvchi orasidagi munosabatni ko'rsatadi. Nisbat qo'shimchasi fe'l asosidan keyin, zamon va shaxs qo'shimchasidan oldin turadi."),
            'formula' => null,
            'tasks' => [
                __("“Kiymoq” fe'lini besh nisbatda ayting."),
                __("“Ko'rindi” o'zlikmi yoki majhulmi? Gapda sinang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function verbMoods(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Ijro mayli'), 'b' => __('Buyruq-istak'), 'c' => __('Istak (1-shaxs)'), 'd' => __('Shart mayli'), 'e' => __('Maqsad mayli')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['asos' => __("Fe'l asosi"), 'may' => __("Mayl qo'shimchasi"), 'sha' => __('Shaxs-son')],
                'notes' => [
                    'a' => __("Harakat bo'lgan, bo'lyapti yoki bo'ladi — xabar."),
                    'b' => __('Buyruq, iltimos, maslahat.'),
                    'c' => __('“-ay”, “-aylik” istak va taklifni bildiradi.'),
                    'd' => __('“-sa” boshqa harakatning shartini bildiradi.'),
                    'e' => __('“-moqchi” niyatni bildiradi.'),
                ],
            ],
            'theory' => __("Mayl harakatning voqelikka munosabatini bildiradi: rostdan bo'lganmi, buyurilganmi, shartmi yoki faqat niyatmi."),
            'formula' => null,
            'tasks' => [
                __("“Bormoq” fe'lini uch maylda ishlating."),
                __("“Borsang edi” qanday ma'no beradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function verbForms(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'a' => __('Sifatdosh: -gan'),
                    'b' => __('Sifatdosh: -yotgan, -adigan'),
                    'c' => __('Ravishdosh: -b, -ib'),
                    'd' => __('Ravishdosh: -gach, -guncha'),
                    'e' => __('Harakat nomi: -sh, -moq, -uv'),
                ], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sif' => __('Sifatdosh'), 'rav' => __('Ravishdosh'), 'nom' => __('Harakat nomi')],
                'notes' => [
                    'a' => __("Qanday bola? — o'qigan. Otni aniqlaydi."),
                    'b' => __('Hozirgi zamon sifatdoshi.'),
                    'c' => __("Qanday javob berdi? — kulib. Fe'lni aniqlaydi."),
                    'd' => __("Payt ma'nosi: qachon? — tugagach."),
                    'e' => __('Nima foydali? — yugurish. Ot kabi turlanadi.'),
                ],
            ],
            'theory' => __("Fe'lning vazifadosh shakllari fe'l ma'nosini saqlab, gapda boshqa turkum vazifasini bajaradi: sifatdosh — aniqlovchi, ravishdosh — hol, harakat nomi — ega yoki to'ldiruvchi."),
            'formula' => null,
            'tasks' => [
                __("“O'qimoq” dan sifatdosh, ravishdosh va harakat nomi yasang."),
                __("“Kelgan” qachon kesim, qachon aniqlovchi bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function numeralTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'a' => __('Miqdor son'),
                    'b' => __('Dona son'),
                    'c' => __('Tartib son'),
                    'd' => __('Chama son'),
                    'e' => __('Jamlovchi son'),
                    'f' => __('Taqsim son'),
                    'g' => __("Hisob so'zi"),
                ], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['asos' => __('Son asosi'), 'qosh' => __("Son yasovchi qo'shimcha"), 'his' => __("Hisob so'zi")],
                'notes' => [
                    'a' => __("Oddiy sanoq, qo'shimchasiz."),
                    'b' => __('“-ta” har birini donalab sanaydi.'),
                    'c' => __("Raqam bilan: 5-qavat, chiziqcha qo'yiladi. Rim raqamidan keyin qo'yilmaydi."),
                    'd' => __('“-tacha”, “-lab”, “-larcha” taxminiy miqdor.'),
                    'e' => __('“-ov”, “-ala”: beshov, beshala — hammasi birga.'),
                    'f' => __("Har biriga teng bo'linadi."),
                    'g' => __("Bosh, tup, juft, nafar — narsaga mos o'lchov."),
                ],
            ],
            'theory' => __("Son predmetning miqdori yoki tartibini bildiradi. Turi qo'shimchaga qarab aniqlanadi, asos esa o'zgarmaydi."),
            'formula' => null,
            'tasks' => [
                __('“Uch” sonini yetti shaklda ishlating.'),
                __('“Nafar”, “bosh”, “tup” qaysi otlar bilan keladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function compoundSpelling(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Qo'shma otlar"), 'b' => __("Qo'shma fe'llar"), 'c' => __("Juft so'zlar"), 'd' => __("Takroriy so'zlar"), 'e' => __('Hech, har, bir')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['qos' => __("Qo'shib yoziladi"), 'ajr' => __('Ajratib yoziladi'), 'chi' => __('Chiziqcha bilan')],
                'notes' => [
                    'a' => __("Bir narsa-hodisani atagan qo'shma ot qo'shib yoziladi."),
                    'b' => __("Qo'shma va ko'makchi fe'lli so'zlar ajratib yoziladi."),
                    'c' => __("Juft so'z chiziqcha bilan yoziladi. “-u/-yu” kelsa: kecha-yu kunduz."),
                    'd' => __("Takror so'zlar ham chiziqcha bilan."),
                    'e' => __("“Hech”, “har”, “bir” bilan kelgan birikmalar ajratiladi; birpas, birmuncha esa qo'shib yoziladi."),
                ],
            ],
            'theory' => __("Imlo so'zning ma'nosi va tuzilishiga bog'liq: bitta tushuncha atalsa — ko'pincha qo'shib, ikki so'z juftlashsa — chiziqcha bilan, fe'l birikmalari — ajratib yoziladi."),
            'formula' => null,
            'tasks' => [
                __("“Ko'zoynak” va “ko'z oynasi” farqini tushuntiring."),
                __("Oilangizga oid uchta juft so'z yozing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function euphemisms(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Yumshatish'), 'b' => __('Yoshi haqida'), 'c' => __("Dag'allashtirish"), 'd' => __('Paxta'), 'e' => __('Neft va sher')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['evf' => __('Evfemizm'), 'dis' => __('Disfemizm'), 'tas' => __('Tasviriy ifoda')],
                'notes' => [
                    'a' => __("O'lim haqida ehtiyotkor so'z."),
                    'b' => __("“Qari” so'zi o'rnida hurmatli ifoda."),
                    'c' => __("Bunday ifoda nutq madaniyatiga zid, o'rniga “jim bo'l” deyiladi."),
                    'd' => __('“Oq oltin” — paxta.'),
                    'e' => __('“Qora oltin” — neft, “hayvonlar shohi” — sher.'),
                ],
            ],
            'theory' => __("Evfemizm qo'pol yoki noqulay so'zni yumshatadi, disfemizm aksincha kuchaytiradi. Tasviriy ifoda narsani nomi o'rniga belgisi bilan ataydi va nutqni boyitadi."),
            'formula' => null,
            'tasks' => [
                __("“Zangori ekran”, “po'lat ot” nimani bildiradi?"),
                __("Uchta noqulay so'zga evfemizm toping."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function speechErrors(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Takror ma'no"), 'b' => __("Ortiqcha ko'plik"), 'c' => __("Ma'nodosh takror"), 'd' => __('Kelishik xatosi'), 'e' => __('Paronim xatosi')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ort' => __("Ortiqcha so'z"), 'xat' => __("Noto'g'ri qo'llangan"), 'tog' => __("To'g'ri shakl")],
                'notes' => [
                    'a' => __('“Eng” bilan “-roq” birga ishlatilmaydi.'),
                    'b' => __("Sondan keyin otga “-lar” qo'shilmaydi."),
                    'c' => __("“Yigitcha” o'zi yosh degani."),
                    'd' => __("Egalik qo'shimchasi bor joyda “-ning” kerak."),
                    'e' => __('“Abzal” — ot anjomi, “afzal” — yaxshiroq.'),
                ],
            ],
            'theory' => __("Yaxshi nutq to'g'ri, aniq, sof va ixcham bo'ladi. Bir ma'noni ikki marta aytish, keraksiz qo'shimcha va o'xshash so'zlarni adashtirish — eng ko'p uchraydigan xatolar."),
            'formula' => null,
            'tasks' => [
                __("“Ko'zi bilan ko'rdi” gapida ortiqcha so'z bormi?"),
                __("Bir hafta davomida o'z nutqingizdagi takrorlarni yozib boring."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function ghazalStructure(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Matla: birinchi bayt'), 'b' => __('Matlaning ikkinchi misrasi'), 'c' => __('Qofiyalanish: a-a, b-a, d-a'), 'd' => __('Maqta: oxirgi bayt')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['qof' => __('Qofiya'), 'rad' => __('Radif'), 'tax' => __('Taxallus')],
                'notes' => [
                    'a' => __("Navoiy g'azalining birinchi misrasi. Matlada ikkala misra ham qofiyalanadi."),
                    'b' => __("Gulro' — uyqu: qofiya; kelmadi — har bayt oxirida takrorlanadigan radif."),
                    'c' => __('Birinchi baytda ikkala misra, keyin faqat juft misralar qofiyadosh.'),
                    'd' => __('Shoir taxallusini odatda oxirgi baytda aytadi.'),
                ],
            ],
            'theory' => __("G'azal — Sharq she'riyatining lirik janri, odatda 5–12 baytdan iborat. Birinchi bayt matla, oxirgisi maqta deyiladi. Qofiyadan keyin aynan takrorlanadigan so'z — radif."),
            'formula' => null,
            'tasks' => [
                __("Ogahiyning “ustina” radifli g'azalidan qofiyalarni toping."),
                __('Qofiya va radifning farqi nimada?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function poetryGenres(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['rub' => __('Ruboiy'), 'tar' => __("To'liq qofiyali ruboiy"), 'tuy' => __('Tuyuq'), 'fard' => __('Fard'), 'qit' => __("Qit'a"), 'mux' => __('Muxammas')], 'rub'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['a' => __('Qofiyadosh misra'), 'b' => __('Ochiq misra'), 't' => __('Shakldosh qofiya')],
                'notes' => [
                    'rub' => __("To'rt misra, a-a-b-a, hazaj bahri. Falsafiy fikr aytiladi."),
                    'tar' => __('A-a-a-a: taronayi ruboiy ham deyiladi.'),
                    'tuy' => __("Qofiyada bir xil yozilib, ma'nosi boshqa so'zlar (tajnis). Lutfiy va Navoiy yozgan."),
                    'fard' => __("Bitta baytdan iborat mustaqil she'r."),
                    'qit' => __("Matlasi yo'q: faqat juft misralar qofiyalanadi."),
                    'mux' => __('Har band besh misra. Birinchi bandda beshalasi qofiyadosh.'),
                ],
            ],
            'theory' => __("Mumtoz adabiyotda janr misra soni, qofiya tartibi va vazn bilan aniqlanadi. Ruboiy, tuyuq, qit'a, fard — kichik janrlar, muxammas va musaddas bandli she'rlardir."),
            'formula' => null,
            'tasks' => [
                __('Ruboiyni tuyuqdan qanday ajratasiz?'),
                __('Darslikdan bitta fard toping va mazmunini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function navoiLife(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1441', __("Hirotda tug'ildi"), __("Alisher Navoiy 9-fevralda Hirotda tug'ildi.")],
                    ['1469', __('Saroy xizmati'), __("Husayn Boyqaro taxtga chiqqach, Navoiy Hirotga qaytib, saroyda muhrdor bo'ldi.")],
                    ['1472', __('Vazirlik'), __('Unga amir unvoni berildi va vazir etib tayinlandi.')],
                    ['1483', __('“Hayrat ul-abror”'), __('“Xamsa”ning birinchi, axloqiy-falsafiy dostoni.')],
                    ['1484', __('Uch doston'), __("“Farhod va Shirin”, “Layli va Majnun”, “Sab'ai sayyor” yakunlandi.")],
                    ['1485', __('“Saddi Iskandariy”'), __('Beshinchi doston bilan “Xamsa” tugadi: turkiy tilda 50 mingdan ortiq misra.')],
                    ['1499', __("“Muhokamat ul-lug'atayn”"), __('Turkiy til forsiydan kam emasligini isbotladi.')],
                    ['1501', __('Vafoti'), __('3-yanvarda Hirotda vafot etdi.')],
                ],
            ],
            'theory' => __("Navoiy turkiy tilda birinchi to'liq “Xamsa” yaratdi. U davlat arbobi sifatida madrasa, shifoxona, ko'prik va rabotlar qurdirdi."),
            'formula' => null,
            'tasks' => [
                __('“Xamsa” necha yilda yozilgan?'),
                __('Besh dostonning nomini tartib bilan ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function alpomishEpic(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 7, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1', __("Tug'ilish"), __("Qo'ng'irot elida farzandsiz Boybo'ri va Boysari farzand ko'radi: Hakimbek va Barchin beshikkerti qilinadi.")],
                    ['2', __('Alpomish nomi'), __("Hakimbek yetti yoshida bobosidan qolgan o'n to'rt botmon yoyni otadi va alp nomini oladi.")],
                    ['3', __("Ko'chish"), __("Zakot masalasida arazlagan Boysari o'z eli bilan qalmoq yurtiga ko'chadi.")],
                    ['4', __("Barchinning to'rt sharti"), __('Poyga, yoy tortish, uzoqdan tangani urish va kurash.')],
                    ['5', __("G'alaba"), __('Boychibor poygada birinchi keladi, Alpomish raqiblarini yengadi va Barchinga uylanadi.')],
                    ['6', __('Zindon'), __('Qaytishda Alpomish yetti yil zindonda yotadi.')],
                    ['7', __('Qaytish'), __("U begona qiyofada to'yga keladi, Ultontozni jazolaydi va elini birlashtiradi.")],
                ],
            ],
            'theory' => __("“Alpomish” — o'zbek xalq qahramonlik dostoni. Eng to'liq nusxasi Fozil Yo'ldosh o'g'lidan yozib olingan. Asosiy g'oya: el birligi, vafo va mardlik."),
            'formula' => null,
            'tasks' => [
                __("“Alpomish” bilan “Odisseya”ning qaysi voqeasi o'xshash?"),
                __('Barchinning shartlari nimani sinaydi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function writersTimeline(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 8, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1911', __('“Padarkush”'), __("Mahmudxo'ja Behbudiyning dramasi — o'zbek milliy teatrining boshlanishi.")],
                    ['1924', __('“Abulfayzxon”'), __('Abdurauf Fitratning tarixiy fojiasi.')],
                    ['1926', __("“O'tkan kunlar”"), __("Abdulla Qodiriy o'zbek adabiyotidagi birinchi romanni kitob holida to'liq chiqardi.")],
                    ['1936', __('“Kecha va kunduz”'), __("Cho'lponning romani: mustamlaka davri jamiyati.")],
                    ['1938', __("Qatag'on"), __("4-oktabrda Qodiriy, Cho'lpon va Fitrat otib tashlandi.")],
                    ['1944', __('“Navoiy” romani'), __('Oybek buyuk shoir haqida roman yozdi.')],
                    ['1974', __("“Ulug'bek xazinasi”"), __('Odil Yoqubov romani: olim va hokimiyat.')],
                    ['1978', __('“Yulduzli tunlar”'), __("Pirimqul Qodirov Bobur haqidagi romanini e'lon qildi.")],
                ],
            ],
            'theory' => __("XX asr boshida jadid adiblari yangi janrlar — roman, drama va barmoq vaznidagi yangi she'rni olib kirdi. Qatag'on bu maktabni kesdi, ammo keyingi avlod uni davom ettirdi."),
            'formula' => null,
            'tasks' => [
                __("Qaysi asar birinchi o'zbek romani hisoblanadi?"),
                __("Shu asarlardan birini o'qib, qahramoniga baho bering."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function shakespeareToHemingway(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 9, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    [__('VIII'), __('“Iliada” va “Odisseya”'), __("Miloddan avvalgi VIII asr: Homer nomi bilan bog'liq yunon dostonlari.")],
                    ['1601', __('“Hamlet”'), __("Uilyam Shekspir fojiasi (taxminan 1601-yil): “Bo'lish yo bo'lmaslik”.")],
                    ['1605', __('“Don Kixot”'), __('Servantes romanining birinchi qismi Ispaniyada chiqdi.')],
                    ['1833', __('“Yevgeniy Onegin”'), __("Pushkinning she'riy romani to'liq nashr etildi.")],
                    ['1884', __('“Xameleon”'), __('Chexov hajviy hikoyasi: laganbardorlik ustidan kulgi.')],
                    ['1922', __('“Choliqushi”'), __('Turk yozuvchisi Rashod Nuri Guntekin romani.')],
                    ['1929', __("“G'arbiy frontda o'zgarish yo'q”"), __("Remark urushning ma'nosizligini askar ko'zi bilan ko'rsatdi.")],
                    ['1952', __('“Chol va dengiz”'), __("Heminguey: “Odamni yo'q qilish mumkin, ammo yengib bo'lmaydi”.")],
                    ['1980', __('“Asrga tatigulik kun”'), __('Chingiz Aytmatov: manqurt haqidagi rivoyat xotirani unutmaslikka chaqiradi.')],
                ],
            ],
            'theory' => __('Turli davr va xalq asarlarini umumiy savollar birlashtiradi: inson qadri, muhabbat, urush, vijdon va xotira.'),
            'formula' => null,
            'tasks' => [
                __('Santyago obrazining kuchi nimada?'),
                __("“Manqurt” so'zi bugun nimani bildiradi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function essayPlan(): array
    {
        return [
            'controls' => [
                self::range('stage', __('Voqea raqami'), 1, 6, 1, 1),
                self::button('next', __('Keyingi voqea')),
            ],
            'readouts' => ['year' => __('Yil'), 'event' => __('Voqea')],
            'labels' => [
                'events' => [
                    ['1', __('Mavzuni tushunish'), __("Kalit so'zlarni belgilang: mavzu nimani so'rayapti?")],
                    ['2', __('Asosiy fikr'), __('Bir gapda yozing: men nimani isbotlayman?')],
                    ['3', __('Reja'), __("Kirish, asosiy qism (2–3 band), xulosa. Murakkab rejada kichik bandlar bo'ladi.")],
                    ['4', __('Epigraf va dalil'), __('Mavzuga mos hikmat, asardan misol va hayotiy dalil tanlang.')],
                    ['5', __('Qoralama'), __("Har bandda bitta fikr. Bandlarni bog'lovchi so'zlar bilan ulang.")],
                    ['6', __('Tahrir'), __("Imlo, tinish belgisi va takrorlarni tekshirib, oqqa ko'chiring.")],
                ],
            ],
            'theory' => __("Insho — mustaqil ijodiy matn. U adabiy yoki erkin mavzuda, hikoya, tasvir yoki muhokama shaklida bo'ladi. Vaqtni taxminan shunday bo'ling: reja 15%, yozish 65%, tahrir 20%."),
            'formula' => null,
            'tasks' => [
                __("“Kitob — ko'zgu” mavzusiga reja tuzing."),
                __('Epigrafni qayerga yozasiz?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function textTypes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Hikoya matni'), 'b' => __('Tasviriy matn'), 'c' => __('Muhokama matni')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['hik' => __('Hikoya belgisi'), 'tas' => __('Tasvir belgisi'), 'muh' => __('Muhokama belgisi')],
                'notes' => [
                    'a' => __("Voqealar ketma-ket: avval, keyin, so'ng. Fe'llar ko'p."),
                    'b' => __("Belgi va joylashuv: sifatlar ko'p."),
                    'c' => __('Fikr, dalil, xulosa: chunki, demak, birinchidan.'),
                ],
            ],
            'theory' => __("Matn — mavzu va mazmun jihatdan bog'langan gaplar. Hikoya “nima bo'ldi?”, tasvir “qanday?”, muhokama “nega?” savoliga javob beradi."),
            'formula' => null,
            'tasks' => [
                __('Bir voqeani uch turda yozing.'),
                __('Ertak qaysi matn turiga kiradi?'),
            ],
        ];
    }
}
