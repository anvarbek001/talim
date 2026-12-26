<?php

namespace App\Support\Labs;

/**
 * Ingliz tili fani laboratoriyalari sozlamalari.
 *
 * @phpstan-import-type Lab from \App\Support\InteractiveLabs
 */
trait EnglishLabs
{
    /**
     * @return Lab
     */
    private static function englishTenses(): array
    {
        return [
            'controls' => [
                self::choice('time', __('Vaqt'), ['past' => 'Past', 'present' => 'Present', 'future' => 'Future'], 'present'),
                self::choice('aspect', __('Shakl'), [
                    'simple' => 'Simple',
                    'continuous' => 'Continuous',
                    'perfect' => 'Perfect',
                    'perfectContinuous' => 'Perfect Continuous',
                ], 'perfect'),
                self::choice('subject', __('Ega'), ['I' => 'I', 'She' => 'She', 'They' => 'They'], 'She'),
                self::choice('verb', __("Fe'l"), ['write' => 'write', 'play' => 'play', 'read' => 'read', 'build' => 'build'], 'write'),
                self::choice('form', __('Gap shakli'), ['yes' => __('Darak'), 'no' => __('Inkor'), 'question' => __("So'roq")], 'yes'),
            ],
            'readouts' => ['tense' => __('Zamon'), 'formula' => __('Tuzilishi'), 'sentence' => __('Gap')],
            'labels' => [
                'past' => __("o'tgan"),
                'now' => __('hozir'),
                'future' => __('kelasi'),
                'parts' => ['subject' => __('ega'), 'helper' => __("yordamchi fe'l"), 'verb' => __("asosiy fe'l")],
                'tenses' => [
                    'past_simple' => ['V2', __("O'tmishda aniq vaqtda bo'lib o'tgan ish. Belgilari: “yesterday”, “ago”, “last week”.")],
                    'past_continuous' => [
                        'was / were + V-ing',
                        __("O'tmishning ma'lum paytida davom etayotgan ish. Belgilari: “while”, “at 5 yesterday”."),
                    ],
                    'past_perfect' => ['had + V3', __("O'tmishdagi boshqa ishdan oldin tugagan ish. Belgilari: “before”, “by the time”.")],
                    'past_perfectContinuous' => ['had been + V-ing', __("O'tmishdagi paytgacha ma'lum muddat davom etgan ish.")],
                    'present_simple' => ['V1 / V-s', __('Odat, jadval, umumiy haqiqat. Belgilari: “every day”, “usually”, “always”.')],
                    'present_continuous' => ['am / is / are + V-ing', __('Ayni hozir bajarilayotgan ish. Belgilari: “now”, “at the moment”.')],
                    'present_perfect' => ['have / has + V3', __('Ish tugagan, natijasi hozir muhim. Belgilari: “already”, “just”, “yet”, “ever”.')],
                    'present_perfectContinuous' => [
                        'have / has been + V-ing',
                        __("O'tmishda boshlanib, hozirgacha davom etayotgan ish. Belgilari: “for”, “since”."),
                    ],
                    'future_simple' => [
                        'will + V1',
                        __("Kelajakdagi ish, va'da yoki shu zahoti qabul qilingan qaror. Belgilari: “tomorrow”, “soon”."),
                    ],
                    'future_continuous' => ['will be + V-ing', __("Kelajakning ma'lum paytida davom etayotgan bo'ladi.")],
                    'future_perfect' => ['will have + V3', __("Kelajakdagi paytgacha tugagan bo'ladi. Belgisi: “by”.")],
                    'future_perfectContinuous' => ['will have been + V-ing', __("Kelajakdagi paytga kelib davom etayotganiga ma'lum vaqt bo'lgan bo'ladi.")],
                ],
            ],
            'theory' => __("Ingliz tilida zamon ikki savolga javob beradi: qachon (o'tgan, hozirgi, kelasi) va qanday (odatiy, davomli, tugallangan, tugallangan-davomli). 3 × 4 = 12 shakl. Qizil shar — ishning o'zi, yashil tasma — davom etgan vaqt, sariq yoy — natijaning o'sha paytga bog'lanishi. So'roqda birinchi yordamchi fe'l egadan oldinga chiqadi, inkorda undan keyin “not” qo'yiladi."),
            'formula' => null,
            'tasks' => [
                __("“Past Simple” va “Present Perfect”ni vaqt o'qida solishtiring."),
                __("Egani “They” ga almashtiring: qaysi bloklar o'zgardi?"),
                __("Savolga aylantiring: qaysi blok oldinga o'tdi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function englishSounds(): array
    {
        return [
            'controls' => [
                self::choice('sound', __('Tovush'), [
                    'th1' => 'θ',
                    'th2' => 'ð',
                    'w' => 'w',
                    'v' => 'v',
                    'r' => 'r',
                    'ng' => 'ŋ',
                    'h' => 'h',
                    't' => 't',
                    'ae' => 'æ',
                    'ih' => 'ɪ',
                    'ii' => 'iː',
                    'schwa' => 'ə',
                    'er' => 'ɜː',
                    'aa' => 'ɑː',
                ], 'th1'),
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
                    'th1' => [
                        __('Undosh'),
                        __('Tish orasi'),
                        __("Sirg'aluvchi"),
                        __("Til uchini tishlar orasiga qo'ying va ovozsiz puflang. “s” yoki “t” deb aytmang."),
                        '“think, three”',
                    ],
                    'th2' => [
                        __('Undosh'),
                        __('Tish orasi'),
                        __("Sirg'aluvchi"),
                        __('Xuddi θ kabi, lekin ovoz bilan. “z” yoki “d” emas.'),
                        '“this, mother”',
                    ],
                    'w' => [
                        __('Undosh'),
                        __('Lab-lab va til orqa'),
                        __('Yarim unli'),
                        __("Lablarni “u” dagidek cho'chchaytirib, tez oching. Tish qatnashmaydi."),
                        '“water, we”',
                    ],
                    'v' => [
                        __('Undosh'),
                        __('Lab-tish'),
                        __("Sirg'aluvchi"),
                        __('Pastki lab yuqori tishga tegadi — “w” dan asosiy farqi shu.'),
                        '“very, seven”',
                    ],
                    'r' => [
                        __('Undosh'),
                        __('Milk orti'),
                        __('Titramaydigan'),
                        __('Til uchi orqaga qayriladi, lekin hech qayerga tegmaydi va titramaydi.'),
                        '“red, very”',
                    ],
                    'ng' => [
                        __('Undosh'),
                        __('Til orqa'),
                        __('Burun tovushi'),
                        __("O'zbekcha “tong” so'zidagi ng bilan bir xil."),
                        '“sing, long”',
                    ],
                    'h' => [__('Undosh'), __("Bo'g'iz"), __("Sirg'aluvchi"), __('Yengil nafas: “x” dek qattiq emas.'), '“house, he”'],
                    't' => [
                        __('Undosh'),
                        __('Milk'),
                        __('Portlovchi, nafasli'),
                        __('Til uchi tishga emas, milkka tegadi va havo portlab chiqadi.'),
                        '“time, table”',
                    ],
                    'ae' => [
                        __('Unli'),
                        __('Til oldi, keng'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Og'izni katta oching va “e” deyishga harakat qiling."),
                        '“cat, map”',
                    ],
                    'ih' => [
                        __('Unli'),
                        __('Til oldi, qisqa'),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Qisqa va bo'sh aytiladi: “ship”."),
                        '“sit, ship”',
                    ],
                    'ii' => [
                        __('Unli'),
                        __("Til oldi, cho'ziq"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Cho'ziq, lablar tabassumdagidek: “sheep”. Cho'ziqlik ma'noni o'zgartiradi."),
                        '“see, sheep”',
                    ],
                    'schwa' => [
                        __('Unli'),
                        __("O'rta, urg'usiz"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Eng ko'p uchraydigan tovush: urg'usiz bo'g'inda qisqa va noaniq."),
                        '“about, teacher”',
                    ],
                    'er' => [
                        __('Unli'),
                        __("O'rta, cho'ziq"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Til o'rtada, lablar biroz cho'zilgan."),
                        '“bird, her”',
                    ],
                    'aa' => [
                        __('Unli'),
                        __("Til orqa, keng, cho'ziq"),
                        __("Og'iz bo'shlig'i ochiq"),
                        __("Til orqaga tortilib pastga tushadi, og'iz keng ochiladi."),
                        '“car, father”',
                    ],
                ],
            ],
            'theory' => __("Ingliz tilida o'zbek tilida yo'q tovushlar bor: θ, ð, w, æ, ɜː. Yozuv bilan talaffuz ko'pincha mos kelmaydi, shuning uchun lug'atda transkripsiya beriladi. Unlining cho'ziq yoki qisqaligi so'z ma'nosini o'zgartiradi: “ship” — kema, “sheep” — qo'y. Ko'zgu oldida lab va tilingiz holatini modeldagi bilan solishtiring."),
            'formula' => null,
            'tasks' => [
                __("θ va ð ni almashtiring: a'zolar holati bir xil, nima o'zgardi?"),
                __('“v” va “w” da lablarni solishtiring.'),
                __('“Ship” va “sheep” ni aytib, til balandligini solishtiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function placePrepositions(): array
    {
        return [
            'controls' => [
                self::choice('place', __('Predlog'), [
                    'in' => 'in',
                    'on' => 'on',
                    'under' => 'under',
                    'behind' => 'behind',
                    'infront' => 'in front of',
                    'nextto' => 'next to',
                    'between' => 'between',
                    'above' => 'above',
                ], 'in'),
                self::button('next', __('Keyingi predlog')),
            ],
            'readouts' => ['sentence' => __('Gap'), 'meaning' => __("Ma'nosi")],
            'labels' => [
                'places' => [
                    'in' => [__('ichida'), __('Yopiq hajm yoki hudud ichida: “in the room”, “in Uzbekistan”.')],
                    'on' => [__('ustida, sirtida'), __('Sirtga tegib turadi: “on the wall”, “on the floor”.')],
                    'under' => [__('ostida'), __('Biror narsaning pastida: “under the bridge”.')],
                    'behind' => [__('orqasida'), __("Old tomonga teskari joy. Quti orqasini ko'rish uchun sahnani aylantiring.")],
                    'infront' => [__('oldida'), __("“Behind” ning ziddi, uchta so'zdan iborat.")],
                    'nextto' => [__('yonida'), __("“Beside” ham shu ma'noda ishlatiladi.")],
                    'between' => [__('ikkitaning orasida'), __("Ikki narsa orasida. Ko'pchilik orasida bo'lsa “among” ishlatiladi.")],
                    'above' => [__('tepasida (tegmasdan)'), __('“On” dan farqi: tegib turmaydi. Chiroq stol tepasida osilgan.')],
                ],
            ],
            'theory' => __("Joy predloglari narsa qayerda turganini bildiradi va “Where?” so'rog'iga javob beradi. O'zbek tilida bu ma'no kelishik qo'shimchasi va ko'makchi so'z bilan beriladi (stol ustida), ingliz tilida esa predlog otdan oldin alohida so'z bo'lib keladi (“on the table”). “On” — tegib turish, “above” — tegmasdan tepada turish."),
            'formula' => null,
            'tasks' => [
                __("Hamma predlogni ko'rib chiqib, xonangizdagi narsalar haqida 5 ta gap tuzing."),
                __('“On” va “above” farqini tushuntiring.'),
                __("Sahnani aylantirib, orqadan qarang: “behind” endi qanday ko'rinadi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function movementPrepositions(): array
    {
        return [
            'controls' => [
                self::choice('way', __('Predlog'), [
                    'into' => 'into',
                    'outof' => 'out of',
                    'onto' => 'onto',
                    'off' => 'off',
                    'through' => 'through',
                    'over' => 'over',
                    'across' => 'across',
                    'around' => 'around',
                ], 'through'),
            ],
            'readouts' => ['sentence' => __('Gap'), 'meaning' => __("Ma'nosi")],
            'labels' => [
                'ways' => [
                    'into' => [__('ichiga'), __('“In” — joy, “into” — ichkariga harakat.')],
                    'outof' => [__('ichidan tashqariga'), __('“Into” ning ziddi.')],
                    'onto' => [__('ustiga'), __('Sirt ustiga harakat.')],
                    'off' => [__('ustidan pastga'), __('Sirtdan ajralish: “get off the bus”.')],
                    'through' => [__("ichidan o'tib"), __("Bir tomondan kirib, ikkinchi tomondan chiqish: tunnel, o'rmon, eshik.")],
                    'over' => [__('ustidan oshib'), __("To'siq tepasidan o'tish.")],
                    'across' => [__("ko'ndalangiga kesib"), __("Yuza ustidan bir chetdan ikkinchi chetga: ko'cha, daryo.")],
                    'around' => [__('atrofidan aylanib'), __("Atrofidan aylanib o'tish.")],
                ],
            ],
            'theory' => __("Harakat predloglari yo'nalishni bildiradi va ko'pincha “go”, “run”, “jump”, “walk” kabi fe'llar bilan keladi. Eng ko'p adashtiriladigan juftlar: “in” va “into” (joy va harakat), “across” va “through” (yuza bo'ylab va hajm ichidan). Sariq iz mushuk bosib o'tgan yo'lni ko'rsatadi."),
            'formula' => null,
            'tasks' => [
                __("“Across” va “through” yo'lini solishtiring."),
                __("Zid ma'noli juftlarni toping."),
                __("Uydan maktabgacha yo'lingizni 4 ta predlog bilan ayting."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function englishQuestions(): array
    {
        return [
            'controls' => [
                self::choice('text', __('Gap'), [
                    'past' => '“Ali bought a book…”',
                    'present' => '“Laylo reads stories…”',
                    'future' => '“Our team will play…”',
                ], 'past'),
                self::choice('ask', __("Nimani so'raymiz?"), [
                    'none' => __('Darak gap'),
                    'yes' => 'Yes / No',
                    'who' => 'Who',
                    'what' => 'What',
                    'where' => 'Where',
                    'when' => 'When',
                ], 'where'),
            ],
            'readouts' => ['sentence' => __('Gap'), 'answer' => __('Javob'), 'order' => __("So'z tartibi")],
            'labels' => [
                'parts' => ['question' => __("so'roq so'z"), 'helper' => __("yordamchi fe'l"), 'base' => __("asosiy fe'l, V1")],
                'asks' => [
                    'none' => [__('ega + kesim + boshqalar'), __('Darak gapda ega birinchi, kesim ikkinchi turadi.')],
                    'yes' => [__('yordamchi + ega + V1'), __("Umumiy so'roq: “ha” yoki “yo'q” deb javob beriladi.")],
                    'who' => [__('Who + kesim'), __("Egaga so'roq berilganda yordamchi fe'l kerak emas, tartib o'zgarmaydi.")],
                    'what' => [__('What + yordamchi + ega + V1'), __("To'ldiruvchi o'rniga “what” keladi va gap boshiga chiqadi.")],
                    'where' => [__('Where + yordamchi + ega + V1'), __("O'rin holi so'raladi.")],
                    'when' => [__('When + yordamchi + ega + V1'), __("Payt holi so'raladi.")],
                ],
            ],
            'theory' => __("O'zbek tilida so'roq gap uchun -mi qo'shimchasi yoki so'roq so'z yetarli, so'z tartibi o'zgarmaydi. Ingliz tilida esa yordamchi fe'l egadan oldinga o'tadi. Zamonni endi yordamchi fe'l bildiradi, shuning uchun asosiy fe'l birinchi shaklga qaytadi: “bought” → “did … buy”. Faqat egaga so'roq berilganda (“Who bought a book?”) tartib o'zgarmaydi."),
            'formula' => null,
            'tasks' => [
                __("“Who” va “What” savollarini solishtiring: qaysi birida “did” yo'q?"),
                __("Fe'l nega “bought” dan “buy” ga qaytdi?"),
                __('“She lives in Tashkent” gapiga uchta savol tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function passiveVoice(): array
    {
        return [
            'controls' => [
                self::choice('text', __('Gap'), ['house' => 'build a house', 'cake' => 'bake a cake', 'letter' => 'write a letter'], 'house'),
                self::choice('tense', __('Zamon'), [
                    'presentSimple' => 'Present Simple',
                    'pastSimple' => 'Past Simple',
                    'futureSimple' => 'Future Simple',
                    'presentContinuous' => 'Present Continuous',
                    'pastContinuous' => 'Past Continuous',
                    'presentPerfect' => 'Present Perfect',
                    'modal' => 'can',
                ], 'pastSimple'),
                self::choice('voice', __('Nisbat'), ['active' => 'Active', 'passive' => 'Passive'], 'active'),
                self::toggle('agent', __("Bajaruvchini ko'rsatish (by …)"), true),
                self::button('swap', __('Almashtirish')),
            ],
            'readouts' => ['sentence' => __('Gap'), 'voice' => __('Nisbat'), 'formula' => __('Tuzilishi')],
            'labels' => [
                'parts' => ['agent' => __('bajaruvchi'), 'patient' => __("ish ta'sir qilgan narsa"), 'verb' => __("asosiy fe'l")],
                'formulas' => [
                    'presentSimple' => ['V1 / V-s', 'am / is / are + V3'],
                    'pastSimple' => ['V2', 'was / were + V3'],
                    'futureSimple' => ['will + V1', 'will be + V3'],
                    'presentContinuous' => ['am / is / are + V-ing', 'am / is / are being + V3'],
                    'pastContinuous' => ['was / were + V-ing', 'was / were being + V3'],
                    'presentPerfect' => ['have / has + V3', 'have / has been + V3'],
                    'modal' => ['can + V1', 'can be + V3'],
                ],
                'notes' => [
                    'active' => __('Kim bajargani muhim: bajaruvchi gap boshida turadi.'),
                    'passive' => __("Nima bo'lgani muhim: narsa gap boshiga chiqadi, fe'l “be + V3” shaklini oladi."),
                ],
            ],
            'theory' => __("Majhul nisbat ishni kim bajargani noma'lum yoki muhim bo'lmaganda ishlatiladi. Qoida: aniq gapdagi to'ldiruvchi egaga aylanadi, “be” fe'li gap zamoniga qo'yiladi, asosiy fe'l uchinchi shaklga (V3) o'tadi, bajaruvchi kerak bo'lsa “by” bilan qo'shiladi. O'zbek tilida bu ma'noni -il / -in qo'shimchasi beradi: qurdi — qurildi."),
            'formula' => 'be + V3',
            'tasks' => [
                __("Bir gapni hamma zamonda majhul nisbatga aylantiring: qaysi blok o'zgarmaydi?"),
                __("Bajaruvchini o'chirib qo'ying: gap ma'nosi to'liqmi?"),
                __('“They speak English here” gapini majhul nisbatda yozing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function reportedSpeech(): array
    {
        return [
            'controls' => [
                self::choice('text', __('Gap'), [
                    'tired' => '“I am tired today.”',
                    'live' => '“I live in Bukhara.”',
                    'saw' => '“I saw the film…”',
                    'will' => '“We will come…”',
                    'where' => '“Where do you work?”',
                    'yesno' => '“Do you like tea?”',
                    'open' => '“Open the window!”',
                ], 'tired'),
                self::choice('mode', __('Shakl'), ['direct' => __("Ko'chirma gap"), 'reported' => __("O'zlashtirma gap")], 'direct'),
                self::button('swap', __('Almashtirish')),
            ],
            'readouts' => ['sentence' => __('Gap'), 'mode' => __('Shakl')],
            'labels' => [
                'parts' => ['pronoun' => __('olmosh'), 'tense' => __('zamon'), 'time' => __('payt'), 'link' => __("bog'lovchi")],
                'notes' => [
                    'tired' => 'am → was, today → that day.',
                    'live' => __("Hozirgi oddiy zamon o'tgan oddiy zamonga o'tadi: live → lived."),
                    'saw' => __("O'tgan oddiy zamon “Past Perfect” ga o'tadi: saw → had seen, yesterday → the day before."),
                    'will' => 'will → would, tomorrow → the next day.',
                    'where' => __("So'roq gapda darak gap tartibi tiklanadi, “do” tushib qoladi."),
                    'yesno' => __("So'roq so'z bo'lmasa “if” yoki “whether” qo'shiladi."),
                    'open' => __("Buyruq “to” + fe'l bilan beriladi. Inkorda “not to”."),
                ],
            ],
            'theory' => __("Bosh gap o'tgan zamonda bo'lsa (“said”, “asked”), ergash gapdagi zamon bir qadam orqaga suriladi: “am” → “was”, “live” → “lived”, “saw” → “had seen”, “will” → “would”. Olmoshlar so'zlovchiga moslashadi. “Today”, “tomorrow”, “yesterday” kabi so'zlar ham almashadi. Umumiy haqiqat aytilganda zamonni o'zgartirmaslik mumkin."),
            'formula' => null,
            'tasks' => [
                __("Har bir gapda avval javobni o'zingiz ayting, keyin tugmani bosing."),
                __("So'roq gapda “do” nega yo'qoladi?"),
                __('“I can swim” gapini “He said …” bilan boshlang.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function conditionals(): array
    {
        return [
            'controls' => [
                self::choice('type', __('Turi'), ['zero' => 'Zero', 'first' => 'First', 'second' => 'Second', 'third' => 'Third', 'mixed' => 'Mixed'], 'first'),
                self::choice('order', __('Tartib'), ['first' => __('Avval shart'), 'second' => __('Avval natija')], 'first'),
            ],
            'readouts' => ['sentence' => __('Gap'), 'formula' => __('Tuzilishi'), 'chance' => __('Bajarilishi')],
            'labels' => [
                'parts' => ['cause' => __('shart'), 'effect' => __('natija')],
                'types' => [
                    'zero' => ['If + V1, V1', __('har doim shunday'), __('Tabiat qonuni va umumiy haqiqat.')],
                    'first' => [
                        'If + V1, will + V1',
                        __("bo'lishi mumkin"),
                        __("Kelajakdagi real shart. “If” dan keyin “will” qo'yilmaydi."),
                    ],
                    'second' => [
                        'If + V2, would + V1',
                        __('hozir xayoliy'),
                        __("Hozirgi orzu yoki xayol: domino yarim yo'lda to'xtaydi. “I were” shakli ishlatiladi."),
                    ],
                    'third' => [
                        'If + had + V3, would have + V3',
                        __('endi imkonsiz'),
                        __("O'tmishdagi afsus: ish bo'lmagan, endi o'zgartirib bo'lmaydi."),
                    ],
                    'mixed' => ['If + had + V3, would + V1', __('endi imkonsiz'), __("Shart o'tmishda, natijasi hozirda.")],
                ],
            ],
            'theory' => __("Shart gap ikki qismdan iborat: “if” bilan boshlanadigan shart va natija. Tur qanchalik yuqori bo'lsa, vaziyat haqiqatdan shuncha uzoq. Shart qismi oldin kelsa, undan keyin vergul qo'yiladi, natija oldin kelsa — vergul kerak emas. “If” dan keyin “will” va “would” odatda ishlatilmaydi — bu eng ko'p uchraydigan xato."),
            'formula' => null,
            'tasks' => [
                __('Dominoni kuzating: qaysi turlarda oxirgi sharga yetadi?'),
                __('Tartibni almashtiring: vergul qayerga ketdi?'),
                __('“If I were a president…” gapini davom ettiring.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function comparisonDegrees(): array
    {
        return [
            'controls' => [
                self::choice('adjective', __('Sifat'), ['tall' => 'tall', 'wide' => 'wide', 'bright' => 'bright', 'expensive' => 'expensive'], 'tall'),
                self::choice('mode', __('Nima bilan?'), ['two' => __('A va B'), 'super' => __('Uchalasi')], 'two'),
                self::range('a', __('A minora'), 1, 10, 1, 8),
                self::range('b', __('B minora'), 1, 10, 1, 5),
                self::range('c', __('C minora'), 1, 10, 1, 3),
            ],
            'readouts' => ['sentence' => __('Gap'), 'forms' => __('Uch daraja')],
            'labels' => [
                'rules' => [
                    'more' => __("Qisqa sifat: -er va “than” qo'shiladi."),
                    'super' => __('Orttirma daraja: “the” va -est.'),
                    'equal' => __("Teng bo'lsa: “as … as”."),
                    'long' => __('Uzun sifat: “more” yoki “the most” bilan yasaladi.'),
                ],
            ],
            'theory' => __("Bir bo'g'inli sifatlarga -er va -est qo'shiladi (“tall” — “taller” — “the tallest”), uzun sifatlar “more” va “the most” bilan yasaladi. -y bilan tugaganlarda y → i bo'ladi: “happy” — “happier”. Noto'g'ri shakllar yodlanadi: “good” — “better” — “the best”, “bad” — “worse” — “the worst”."),
            'formula' => null,
            'tasks' => [
                __("A va B ni tenglashtiring: gap qanday o'zgardi?"),
                __("“Expensive” ni tanlang: nega -er qo'shilmaydi?"),
                __("Orttirma darajada “the” ni tashlab bo'ladimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function tellingTime(): array
    {
        return [
            'controls' => [
                self::range('hour', __('Soat'), 0, 23, 1, 10),
                self::range('minute', __('Daqiqa'), 0, 59, 1, 25),
                self::button('random', __('Tasodifiy vaqt')),
            ],
            'readouts' => [
                'digital' => __('Raqamli soat'),
                'english' => __('Inglizcha'),
                'twelve' => __('12 soatlik'),
                'part' => __('Kun qismi'),
            ],
            'labels' => [
                'rules' => [
                    'exact' => [__('Butun soat'), __("Daqiqa nol bo'lsa: “o'clock”.")],
                    'past' => [__('Yashil yarim: “past”'), __("1 dan 30 daqiqagacha “past” ishlatiladi va o'sha soat aytiladi.")],
                    'to' => [
                        __("To'q sariq yarim: “to”"),
                        __('31 dan 59 daqiqagacha “to” ishlatiladi va keyingi soatgacha qolgan daqiqa aytiladi.'),
                    ],
                ],
            ],
            'theory' => __("Ingliz tilida avval daqiqa, keyin soat aytiladi. Soat yuzi ikki yarimga bo'linadi: o'ng tomonda “past” (o'tdi), chap tomonda “to” (kam). 15 daqiqa — “a quarter”, 30 daqiqa — “half past”. 5 ga bo'linmaydigan daqiqalarda “minutes” so'zi qo'shiladi. “a.m.” — tushgacha, “p.m.” — tushdan keyin. Vaqt oldidan “at” predlogi keladi: “at five o'clock”."),
            'formula' => null,
            'tasks' => [
                __("10:35 ni qo'ying: nega “eleven” aytiladi?"),
                __("Tasodifiy vaqtni bosib, avval o'zingiz ayting."),
                __('Kun tartibingizdan uchta vaqtni inglizcha ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function adjectiveOrder(): array
    {
        return [
            'controls' => [
                self::toggle('opinion', __('Fikr'), true),
                self::toggle('size', __("O'lcham"), true),
                self::toggle('age', __('Yosh'), true),
                self::toggle('shape', __('Shakl'), false),
                self::toggle('colour', __('Rang'), true),
                self::toggle('origin', __('Kelib chiqishi'), true),
                self::toggle('material', __('Material'), false),
            ],
            'readouts' => ['phrase' => __('Birikma'), 'count' => __('Sifatlar soni')],
            'labels' => [
                'empty' => __('Sifat tanlanmagan: “a box”.'),
                'parts' => [
                    'opinion' => __('fikr'),
                    'size' => __("o'lcham"),
                    'age' => __('yosh'),
                    'shape' => __('shakl'),
                    'colour' => __('rang'),
                    'origin' => __('kelib chiqishi'),
                    'material' => __('material'),
                ],
            ],
            'theory' => __("Ingliz tilida sifatlar otdan oldin qat'iy tartibda keladi: fikr — o'lcham — yosh — shakl — rang — kelib chiqishi — material — ot. Qoida oddiy: shaxsiy fikr otdan eng uzoqda, narsaning o'zgarmas xususiyati esa eng yaqinda turadi. Artikl birinchi so'zning tovushiga qarab tanlanadi: “a lovely box”, “an old box”. Amalda uchtadan ortiq sifat kam ishlatiladi."),
            'formula' => null,
            'tasks' => [
                __("Fikr va o'lchamni o'chiring: artikl nega o'zgardi?"),
                __('Hammasini yoqib, birikmani yoddan ayting.'),
                __("“wooden, big, beautiful, table” so'zlarini tartiblang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function articles(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Qoida holati'), [
                    'first' => __('Birinchi marta'),
                    'again' => __('Yana aytilganda'),
                    'vowel' => __('a yoki an'),
                    'unique' => __('Yagona narsa'),
                    'job' => __('Kasb'),
                    'general' => __('Umumiy fikr'),
                    'place' => __('Joy nomlari'),
                ], 'first'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['a' => 'a / an', 'the' => 'the', 'zero' => __('artiklsiz'), 'noun' => __('ot')],
                'notes' => [
                    'first' => __("Tinglovchi itni hali bilmaydi: “a dog”. Qaysi bog' ekani aniq: “the park”."),
                    'again' => __("It haqida oldin aytilgan, endi u ma'lum: “the dog”."),
                    'vowel' => __('Harfga emas, tovushga qaraladi: “an honest” (h aytilmaydi), “a useful” (y tovushi).'),
                    'unique' => __('Quyosh bitta: “the sun”.'),
                    'job' => __("Kasb oldidan “a / an” qo'yiladi."),
                    'general' => __("Umuman mushuklar haqida gap ketsa, ko'plik oldida artikl yo'q."),
                    'place' => __("Shahar va ko'p mamlakat nomlari artiklsiz: “Tashkent”, “Uzbekistan”."),
                ],
            ],
            'theory' => __("Birlikdagi sanaladigan ot deyarli hech qachon artiklsiz kelmaydi. Savol bering: tinglovchi qaysi biri ekanini biladimi? Ha — “the”, yo'q — “a / an”. O'zbek tilida artikl yo'q, shu sababli uni tushirib qoldirish eng ko'p uchraydigan xato."),
            'formula' => 'a / an → the',
            'tasks' => [
                __("“I have ... umbrella. ... umbrella is red.” gaplarini to'ldiring."),
                __('“an hour”, lekin “a house” — nega?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function modalVerbs(): array
    {
        return [
            'controls' => [
                self::choice('sample', __("Ma'no"), [
                    'ability' => __('can — qobiliyat'),
                    'permission' => __('may — ruxsat'),
                    'duty' => __('must — majburiyat'),
                    'ban' => __("mustn't — taqiq"),
                    'need' => __("don't have to — shart emas"),
                    'advice' => __('should — maslahat'),
                    'guess' => __('might — taxmin'),
                    'sure' => __("can't be — ishonch"),
                ], 'ability'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['modal' => __("modal fe'l"), 'verb' => __("asosiy fe'l V1")],
                'notes' => [
                    'ability' => __("“He can swim”: uchinchi shaxsda ham “-s” qo'shilmaydi."),
                    'permission' => __("“May I…?” — xushmuomala so'rash, “Can I…?” — kundalik nutqda."),
                    'duty' => __("Qoida yoki kuchli zarurat. O'tgan zamonda — “had to”."),
                    'ban' => __("“Mustn't” — qat'iy mumkin emas."),
                    'need' => __("“Don't have to” — shart emas, lekin mumkin. “Mustn't” bilan adashtirmang!"),
                    'advice' => __("Do'stona maslahat."),
                    'guess' => __('Ishonch 50% dan kam.'),
                    'sure' => __("Mantiqiy xulosa: bu bo'lishi mumkin emas."),
                ],
            ],
            'theory' => __("Modal fe'ldan keyin “to” ishlatilmaydi (faqat “have to” va “ought to” dan tashqari). So'roqda modal oldinga chiqadi, inkorda “not” to'g'ridan-to'g'ri unga qo'shiladi: “do / does” kerak emas."),
            'formula' => 'modal + V1',
            'tasks' => [
                __("“You mustn't come” va “You don't have to come” farqini tushuntiring."),
                __('Maktab uchun uchta “must” va uchta “should” gap yozing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function countableNouns(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['many' => 'many', 'much' => 'much', 'some' => 'some', 'any' => 'any', 'few' => 'a few', 'little' => 'a little', 'unit' => 'a bottle of', 'lot' => 'a lot of'], 'many'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['amount' => __('miqdor'), 'count' => __('sanaladigan'), 'mass' => __('sanalmaydigan')],
                'notes' => [
                    'many' => __("“Many” + ko'plikdagi ot: olmalarni bittalab sanash mumkin."),
                    'much' => __("“Much” + sanalmaydigan ot: suvni donalab sanab bo'lmaydi."),
                    'some' => __('“Some” darak gapda ikkala turdagi ot bilan.'),
                    'any' => __("“Any” inkor va so'roqda."),
                    'few' => __('“A few” — bir nechta (yetarli); “few” — juda kam.'),
                    'little' => __('“A little” — ozgina, sanalmaydigan ot bilan.'),
                    'unit' => __("Idish yoki bo'lak orqali sanaladi: “two bottles of milk”."),
                    'lot' => __("“A lot of” ikkala tur bilan ham to'g'ri."),
                ],
            ],
            'theory' => __("Sanaladigan otlarning ko'pligi bor: “apple — apples”. Sanalmaydigan otlar (suyuqlik, modda, mavhum tushuncha) ko'plikda ishlatilmaydi va birlik fe'l oladi: “Water is…”. Diqqat: “advice”, “homework”, “information” ham sanalmaydi."),
            'formula' => 'many + -s / much + ∅',
            'tasks' => [
                __("“How ... money do you have?” — qaysi so'z kerak?"),
                __('Oshxonangizdagi 10 narsani ikki guruhga ajrating.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function gerundInfinitive(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Qoida holati'), [
                    'enjoy' => 'enjoy + V-ing',
                    'want' => 'want + to V1',
                    'prep' => __('Predlogdan keyin'),
                    'let' => 'let + V1',
                    'purpose' => __('Maqsad'),
                    'subject' => __('Ega'),
                    'stopped1' => 'stop + V-ing',
                    'stopped2' => 'stop + to V1',
                ], 'enjoy'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['main' => __("boshqaruvchi so'z"), 'gerund' => __('gerund (V-ing)'), 'infinitive' => 'to + V1', 'bare' => 'V1'],
                'notes' => [
                    'enjoy' => __('“Enjoy, finish, avoid, mind, suggest” dan keyin V-ing.'),
                    'want' => __('“Want, hope, decide, plan, promise” dan keyin “to” + V1.'),
                    'prep' => __("Predlogdan keyin fe'l doim V-ing shaklida."),
                    'let' => __("“Let” va “make” dan keyin “to” yo'q."),
                    'purpose' => __('Nima uchun? savoliga “to” + V1 javob beradi.'),
                    'subject' => __("Gerund gapda ega bo'la oladi."),
                    'stopped1' => __('Chekishni tashladi.'),
                    'stopped2' => __("Chekish uchun to'xtadi. Shakl o'zgarsa, ma'no ham o'zgaradi!"),
                ],
            ],
            'theory' => __("Gerund ko'pincha tajriba va jarayonni, infinitive esa maqsad va kelajakni bildiradi. “Like, love, start” bilan ikkalasi ham mumkin. “Stop, remember, forget, try” bilan ma'no farq qiladi."),
            'formula' => 'V + V-ing / V + to V1',
            'tasks' => [
                __('“I remember locking the door” va “Remember to lock the door” farqini ayting.'),
                __("Yoqtirgan uchta mashg'ulotingizni gerund bilan yozing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function irregularVerbs(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Guruh'), ['abc' => '-o- / -en', 'iau' => 'i – a – u', 'abb' => '-ought / -aught', 'dt' => 'd → t', 'aaa' => 'A – A – A', 'aba' => 'A – B – A', 'unique' => 'go, be'], 'abc'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['v1' => 'V1', 'v2' => 'V2 (Past)', 'v3' => __('V3 (sifatdosh)')],
                'notes' => [
                    'abc' => __('Uch shakl ham har xil: V2 da “o”, V3 da “-en”.'),
                    'iau' => __('Unli almashadi: i → a → u. Yana: “drink”, “begin”, “ring”.'),
                    'abb' => __('V2 va V3 bir xil. Yana: “bring — brought”, “catch — caught”.'),
                    'dt' => __('Oxirgi “d” harfi “t” ga aylanadi. Yana: “spend — spent”.'),
                    'aaa' => __("Hech narsa o'zgarmaydi. Yana: “hit”, “let”, “shut”."),
                    'aba' => __('V3 yana V1 ga qaytadi. Yana: “become”.'),
                    'unique' => __('Bular hech qaysi naqshga tushmaydi: yodlash kerak.'),
                ],
            ],
            'theory' => __("V2 — Past Simple uchun, V3 — Perfect zamonlar va Passive Voice uchun kerak. To'g'ri fe'llarda ikkalasi ham “-ed” bilan yasaladi. Eng ko'p ishlatiladigan fe'llarning aksariyati noto'g'ri, shuning uchun kuniga beshtadan yodlash foydali."),
            'formula' => 'V1 – V2 – V3',
            'tasks' => [
                __('Javobni yashirib, uch shaklni ovoz chiqarib ayting.'),
                __('“Think”, “drive”, “shut” qaysi guruhga kiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function pluralNouns(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Qoida'), ['s' => '+ s', 'es' => '+ es', 'ies' => 'y → ies', 'ys' => 'y + s', 'ves' => 'f → ves', 'irregular' => __("Noto'g'ri ko'plik"), 'same' => __("O'zgarmaydi")], 's'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['stem' => __("so'z asosi"), 'ending' => __("ko'plik")],
                'notes' => [
                    's' => __("Ko'p otlarga “-s” qo'shiladi."),
                    'es' => __('“-s, -x, -ch, -sh” dan keyin “-es”: “boxes”, “watches”.'),
                    'ies' => __('Undosh + “y”: “city — cities”, “baby — babies”.'),
                    'ys' => __("Unli + “y” o'zgarmaydi: “boys”, “keys”."),
                    'ves' => __('“Leaf — leaves”, “knife — knives”. Istisno: “roof — roofs”.'),
                    'irregular' => __('“Man — men”, “child — children”, “foot — feet”, “mouse — mice”.'),
                    'same' => __("“Sheep”, “fish”, “deer” — birlik va ko'plikda bir xil."),
                ],
            ],
            'theory' => __("“-s” jarangsiz tovushdan keyin [s], jaranglidan keyin [z], “-es” esa [iz] o'qiladi: “books”, “dogs”, “boxes”. O'zbek tilidan farqli ravishda sondan keyin ham ot ko'plikda turadi: “five books”."),
            'formula' => 'N + -s / -es',
            'tasks' => [
                __("“Party”, “toy”, “wolf”, “tooth” ko'pligini yozing."),
                __("“Beshta kitob” inglizcha qanday bo'ladi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function englishPronouns(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Vazifa'), [
                    'subject' => __('Ega'),
                    'object' => __("To'ldiruvchi"),
                    'adjective' => __('my, her + ot'),
                    'possessive' => 'mine, hers',
                    'reflexive' => '-self',
                    'its' => 'its',
                    'mix' => 'they, us, their',
                ], 'subject'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => [
                    'subject' => __('ega (kim?)'),
                    'object' => __("to'ldiruvchi (kimni?)"),
                    'adjective' => __('egalik + ot'),
                    'possessive' => __('otsiz egalik'),
                    'reflexive' => __("o'zlik"),
                ],
                'notes' => [
                    'subject' => __("“I, you, he, she, it, we, they” — fe'ldan oldin."),
                    'object' => __("“Me, you, him, her, it, us, them” — fe'l yoki predlogdan keyin."),
                    'adjective' => __('“My, your, his, her, its, our, their” dan keyin albatta ot keladi.'),
                    'possessive' => __("“Mine, yours, his, hers, ours, theirs” ot o'rnini bosadi."),
                    'reflexive' => __("Ishni o'zi bajardi: “myself, himself, themselves”."),
                    'its' => __("“Its” — uning, “it's” — “it is”. Adashtirmang!"),
                    'mix' => __('Bitta gapda uch xil vazifa.'),
                ],
            ],
            'theory' => __("O'zbek tilida bitta “u” olmoshi bor, ingliz tilida esa “he” (erkak), “she” (ayol) va “it” (narsa, hayvon) farqlanadi. O'zbekchadagi kelishik qo'shimchalari o'rnida olmosh shakli o'zgaradi: “men — meni” = “I — me”."),
            'formula' => 'I – me – my – mine – myself',
            'tasks' => [
                __('“Bu mening qalamim. U meniki.” gaplarini tarjima qiling.'),
                __('“They” uchun beshta shaklni ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function questionTags(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), [
                    'be' => "is → isn't",
                    'present' => "like → don't",
                    'past' => "called → didn't",
                    'negative' => "can't → can",
                    'perfect' => "have → haven't",
                    'iam' => "I am → aren't I",
                    'lets' => "let's → shall we",
                ], 'be'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['verb' => __("asosiy gap fe'li"), 'tag' => __('tag')],
                'notes' => [
                    'be' => __("“Is” musbat — tag manfiy: “isn't it”."),
                    'present' => __("Present Simple da yordamchi fe'l “do / does”."),
                    'past' => __("Past Simple da yordamchi fe'l “did”."),
                    'negative' => __("Gap manfiy bo'lsa, tag musbat."),
                    'perfect' => __("“Have” yordamchi fe'l: “haven't they”."),
                    'iam' => __("Istisno: “I am” ga “aren't I” mos keladi."),
                    'lets' => __("Taklif: “Let's…, shall we?”"),
                ],
            ],
            'theory' => __("Tag yordamchi fe'l va olmoshdan tuziladi. Ohang pasaysa — tasdiq kutiladi, ko'tarilsa — haqiqiy savol. Javobda haqiqatga qaraladi: sovuq bo'lsa, “Yes, it is”."),
            'formula' => '+ , − ? / − , + ?',
            'tasks' => [
                __("“She lives here, ...?” va “You won't tell, ...?” ni davom ettiring."),
                __("Do'stingizga uchta tag savol bering."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function relativeClauses(): array
    {
        return [
            'controls' => [
                self::choice('sample', __("Bog'lovchi"), ['who' => 'who', 'which' => 'which', 'where' => 'where', 'whose' => 'whose', 'when' => 'when', 'omit' => __('Tushirilganda'), 'extra' => __('Vergul bilan')], 'who'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['noun' => __('bosh ot'), 'link' => __("nisbiy so'z"), 'clause' => __('aniqlovchi gap')],
                'notes' => [
                    'who' => __('Odam uchun “who” (yoki “that”).'),
                    'which' => __('Narsa va hayvon uchun “which” (yoki “that”).'),
                    'where' => __('Joy uchun “where”.'),
                    'whose' => __('Egalik uchun “whose”: bolaning velosipedi.'),
                    'when' => __('Vaqt uchun “when”.'),
                    'omit' => __("Nisbiy so'z to'ldiruvchi bo'lsa, tushirib qoldirish mumkin."),
                    'extra' => __("Qo'shimcha ma'lumot vergul bilan ajratiladi, bu yerda “that” ishlatilmaydi."),
                ],
            ],
            'theory' => __("O'zbek tilida aniqlovchi otdan oldin keladi: “men sotib olgan kitob”. Ingliz tilida esa keyin: “the book which I bought”. Vergulsiz gap qaysi odam yoki narsa ekanini aniqlaydi, vergulli gap faqat qo'shimcha ma'lumot beradi."),
            'formula' => 'N + who / which / where + …',
            'tasks' => [
                __('“I know a man. He speaks five languages.” gaplarini birlashtiring.'),
                __("Qaysi misolda nisbiy so'zni tushirib bo'lmaydi va nega?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function phrasalVerbs(): array
    {
        return [
            'controls' => [
                self::choice('sample', __("Fe'l"), [
                    'up' => 'wake up',
                    'give' => 'give up',
                    'look' => 'look for',
                    'after' => 'look after',
                    'turn' => 'turn off',
                    'it' => 'turn it off',
                    'put' => 'put off',
                    'run' => 'run out of',
                ], 'up'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol'), 'meaning' => __("Ma'nosi")],
            'labels' => [
                'kinds' => ['verb' => __("fe'l"), 'particle' => __('zarracha'), 'object' => __('olmosh')],
                'facts' => [
                    'up' => ['meaning' => __("Uyg'otmoq")],
                    'give' => ['meaning' => __("Taslim bo'lmoq")],
                    'look' => ['meaning' => __('Qidirmoq')],
                    'after' => ['meaning' => __('Qaramoq')],
                    'turn' => ['meaning' => __("O'chirmoq")],
                    'it' => ['meaning' => __("Uni o'chirmoq")],
                    'put' => ['meaning' => __('Kechiktirmoq')],
                    'run' => ['meaning' => __('Tugab qolmoq')],
                ],
                'notes' => [
                    'up' => __("Ajraladigan fe'l: olmosh o'rtaga tushadi."),
                    'give' => __("“Give” — bermoq, “give up” — taslim bo'lmoq."),
                    'look' => __('“Look at” — qaramoq, “look for” — qidirmoq.'),
                    'after' => __('Ajralmaydi: “look her after” deyish xato.'),
                    'turn' => __("Ot o'rtada ham, oxirida ham kelishi mumkin: “turn off the light”."),
                    'it' => __("Olmosh faqat o'rtada: “turn off it” — xato."),
                    'put' => __("Maqol: “Don't put off till tomorrow what you can do today”."),
                    'run' => __("Uch qismli fe'l hech qachon ajralmaydi."),
                ],
            ],
            'theory' => __("Phrasal verb so'zma-so'z tarjima qilinmaydi, uni yangi so'z kabi yodlash kerak. Ajraladigan fe'llarda olmosh doim fe'l va zarracha orasida turadi. So'zlashuv nutqida ular rasmiy fe'llardan ko'ra ko'p ishlatiladi."),
            'formula' => 'V + particle = ✦',
            'tasks' => [
                __("“Turn on”, “turn up”, “turn down” ma'nosini toping."),
                __('“Look” bilan yana ikkita phrasal verb toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function thereIsAre(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Birlik'), 'b' => __("Ko'plik"), 'c' => __('Inkor'), 'd' => __('Savol'), 'e' => __("O'tgan zamon")], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('Qoida markazi'), 'obj' => __('Narsa'), 'pla' => __('Joy'), 'neg' => __('Inkor')],
                'notes' => [
                    'a' => __('Bitta narsa: “there is”.'),
                    'b' => __("Ikki va undan ko'p: “there are”."),
                    'c' => __('Inkor va savolda “any” ishlatiladi.'),
                    'd' => __("Fe'l oldinga chiqadi. Javob: “Yes, there is.”"),
                    'e' => __("“was” — birlik, “were” — ko'plik."),
                ],
            ],
            'theory' => __("“There is / there are” biror joyda nimadir borligini bildiradi. Ro'yxatda fe'l birinchi narsaga moslashadi: “There is a pen and two books”."),
            'formula' => null,
            'tasks' => [
                __('Sinfingiz haqida uchta gap tuzing.'),
                __('“It is a park” va “There is a park” farqi nimada?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function timePrepositions(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => 'in', 'b' => 'on', 'c' => 'at', 'd' => __('Predlogsiz'), 'e' => __('Hammasi birga')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['in' => __('in: uzun davr'), 'on' => __('on: kun va sana'), 'at' => __('at: aniq vaqt'), 'no' => __('Predlogsiz')],
                'notes' => [
                    'a' => __('Yil, oy, fasl, asr: “in May”, “in summer”; kun qismi: “in the morning”.'),
                    'b' => __('Hafta kuni va sana: “on 1 September”, “on my birthday”.'),
                    'c' => __('Soat, “at night”, “at the weekend” (Britaniya).'),
                    'd' => __("“last”, “next”, “this”, “every” oldidan predlog qo'yilmaydi."),
                    'e' => __('Aniqdan umumiyga: at → on → in.'),
                ],
            ],
            'theory' => __('Uch halqani tasavvur qiling: “in” — eng katta davr, “on” — kun, “at” — aniq lahza.'),
            'formula' => null,
            'tasks' => [
                __("Tug'ilgan kuningizni yil, sana va soat bilan ayting."),
                __("“in night” to'g'rimi?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function frequencyAdverbs(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('always 100 %'), 'b' => __('usually 80 %'), 'c' => __('often 60 %'), 'd' => __('sometimes 40 %'), 'e' => __('rarely 10 %'), 'f' => __('never 0 %')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'verb' => __("Asosiy fe'l"), 'aux' => __("Yordamchi fe'l"), 'adv' => __('Takroriylik ravishi')],
                'notes' => [
                    'a' => __("Asosiy fe'ldan oldin turadi."),
                    'b' => __('Odatda.'),
                    'c' => __('“to be” dan esa keyin turadi.'),
                    'd' => __('“sometimes” gap boshida ham kela oladi.'),
                    'e' => __('“rarely”, “hardly ever” — kamdan-kam.'),
                    'f' => __("Inkor ma'noli, shuning uchun “not” qo'shilmaydi."),
                ],
            ],
            'theory' => __("Ravish asosiy fe'ldan oldin, “to be” va yordamchi fe'ldan keyin turadi."),
            'formula' => null,
            'tasks' => [
                __('Kun tartibingiz haqida olti ravish bilan yozing.'),
                __("“She never doesn't eat” nega xato?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function futureForms(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Tezkor qaror'), 'b' => __('Reja'), 'c' => __('Kelishuv'), 'd' => __('Belgi bor bashorat'), 'e' => __('Fikr'), 'f' => __('Jadval')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'verb' => __("Asosiy fe'l"), 'time' => __('Vaqt belgisi'), 'key' => __('Kelasi zamon shakli')],
                'notes' => [
                    'a' => __('Hozir, gapirayotganda qaror qilindi: “will”.'),
                    'b' => __("Oldindan o'ylangan niyat: “be going to”."),
                    'c' => __('Vaqti va joyi kelishilgan: “Present Continuous”.'),
                    'd' => __("Bulutni ko'rib turibmiz."),
                    'e' => __("“I think”, “probably” bilan ko'pincha “will”."),
                    'f' => __('Jadval uchun “Present Simple”.'),
                ],
            ],
            'theory' => __("Ingliz tilida bitta kelasi zamon yo'q: shakl so'zlovchining nuqtai nazariga bog'liq."),
            'formula' => null,
            'tasks' => [
                __('Ertangi rejangizni ikki xil shaklda ayting.'),
                __("Telefon jiringladi. “I'll get it” yoki “I'm going to get it”?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function usedTo(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Odat'), 'b' => __('Holat'), 'c' => __('Inkor'), 'd' => __('Savol'), 'e' => __('would'), 'f' => __('be used to')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'verb' => __("Asosiy fe'l"), 'neg' => __('Inkor'), 'key' => __("O'tmish odati")],
                'notes' => [
                    'a' => __("Avval qilardim, hozir yo'q."),
                    'b' => __("Holat fe'llarida faqat “used to”, “would” emas."),
                    'c' => __('“did” bor joyda “use” — “-d” siz.'),
                    'd' => __('Savolda ham “use to”.'),
                    'e' => __('Takroriy harakat haqidagi xotira: “would” ham mumkin.'),
                    'f' => __("Diqqat: bu “ko'nikkanman” degani, keyin “-ing”."),
                ],
            ],
            'theory' => __("“used to + V1” o'tmishda muntazam bo'lib, hozir to'xtagan ishni bildiradi. “be used to + -ing” esa butunlay boshqa ma'no: ko'nikish."),
            'formula' => null,
            'tasks' => [
                __('Besh yoshingizdagi uchta odatingizni yozing.'),
                __('“I am used to wake up” gapidagi xatoni toping.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function tooEnough(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('too + sifat'), 'b' => __('sifat + enough'), 'c' => __('enough + ot'), 'd' => __('too many'), 'e' => __('too much')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('Qoida markazi'), 'adj' => __('Sifat yoki ravish'), 'noun' => __('Ot'), 'res' => __('Natija')],
                'notes' => [
                    'a' => __('Kerakidan ortiq — muammo bor.'),
                    'b' => __('“enough” sifatdan keyin turadi.'),
                    'c' => __('Otdan esa oldin.'),
                    'd' => __("Sanaladigan ko'plik: “too many”."),
                    'e' => __('Sanalmaydigan: “too much”.'),
                ],
            ],
            'theory' => __("“very hot” — juda issiq, “too hot” — haddan ortiq issiq, ya'ni ichib bo'lmaydi."),
            'formula' => null,
            'tasks' => [
                __("“Bu ko'ylak menga katta” gapini ingliz tilida ayting."),
                __("“enough old” nega noto'g'ri?"),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function soSuch(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('so + sifat'), 'b' => __('such a + ot'), 'c' => __("such + ko'plik"), 'd' => __('so ... that'), 'e' => __('so many, so much')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('Qoida markazi'), 'adj' => __('Sifat yoki ravish'), 'noun' => __('Ot birikmasi'), 'res' => __('Natija')],
                'notes' => [
                    'a' => __("Yolg'iz sifat yoki ravish bilan."),
                    'b' => __("Ot bor bo'lsa, “such”."),
                    'c' => __("Ko'plikda artikl yo'q."),
                    'd' => __("Natijani “that” qo'shadi."),
                    'e' => __('“many / much” bilan har doim “so”.'),
                ],
            ],
            'theory' => __("Tez tekshiruv: oxirida ot bormi? Bo'lsa — “such”, bo'lmasa — “so”."),
            'formula' => null,
            'tasks' => [
                __('“It was so ... day” xatosini tuzating.'),
                __("So'nggi sayohatingiz haqida “so ... that” bilan yozing."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function linkingWords(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('because'), 'b' => __('because of'), 'c' => __('although'), 'd' => __('however'), 'e' => 'so', 'f' => __('in order to')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['cau' => __('Sabab'), 'con' => __('Zidlik'), 'res' => __('Natija'), 'aim' => __('Maqsad')],
                'notes' => [
                    'a' => __('Keyin ega va kesim keladi.'),
                    'b' => __('Keyin faqat ot.'),
                    'c' => __("To'siq bo'lsa ham harakat bajarildi, “but” qo'shilmaydi."),
                    'd' => __('Yangi gap boshida, vergul bilan.'),
                    'e' => __('Natija.'),
                    'f' => __('Maqsad: “to” yoki “in order to” + V1.'),
                ],
            ],
            'theory' => __("Bog'lovchilar insho va suhbatni ravon qiladi. Avval munosabatni aniqlang — sabab, zidlik, natija yoki maqsad — keyin so'zni tanlang."),
            'formula' => null,
            'tasks' => [
                __('“Although ... but” nega xato?'),
                __("Bitta fikrni to'rt xil bog'lovchi bilan ayting."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function wishClauses(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Hozir haqida'), 'b' => __('were'), 'c' => __("O'tmish haqida"), 'd' => __('Shikoyat'), 'e' => __('If only')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('Istak'), 'sub' => __('Ega'), 'verb' => __("Surilgan fe'l")],
                'notes' => [
                    'a' => __("Aslida akam yo'q. Hozirgi zamon → “Past Simple”."),
                    'b' => __('Rasmiy nutqda hamma shaxsda “were”.'),
                    'c' => __("O'qimaganman, afsus. O'tgan zamon → “Past Perfect”."),
                    'd' => __("Boshqaning yoki vaziyatning o'zgarishini istash: “would”."),
                    'e' => __('“I wish” dan kuchliroq.'),
                ],
            ],
            'theory' => __("“I wish” dan keyin fe'l bir zamon orqaga suriladi, chunki vaziyat haqiqiy emas. “I hope” esa bo'lishi mumkin bo'lgan narsa haqida."),
            'formula' => null,
            'tasks' => [
                __("Uchta afsusingizni yozing: hozir, o'tmish, shikoyat."),
                __('“I hope” va “I wish” farqi nimada?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function causativeHave(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("O'zi qildi"), 'b' => __('Usta qildi'), 'c' => __('Hozir'), 'd' => 'get', 'e' => __('Kimga qildirdi')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'obj' => __("To'ldiruvchi"), 'aux' => __("have / get fe'li"), 'v3' => __('V3: bajarilgan ish'), 'v1' => __('V1: bajaradigan ish')],
                'notes' => [
                    'a' => __("Sochimni o'zim oldim."),
                    'b' => __('Sartarosh oldi: have + narsa + V3.'),
                    'c' => __("Zamonni “have” ko'rsatadi."),
                    'd' => __("“get” — so'zlashuv varianti."),
                    'e' => __("Shaxs bo'lsa: have + shaxs + V1 (bu yerda fe'l V1 da)."),
                ],
            ],
            'theory' => __('“have + narsa + V3” — xizmatdan foydalanish: soch oldirish, mashina tuzattirish, rasmga tushish.'),
            'formula' => null,
            'tasks' => [
                __('Bir oyda qanday xizmatlardan foydalandingiz?'),
                __('“I had cut my hair” nimani bildiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function edIngAdjectives(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('bored'), 'b' => __('boring'), 'c' => __('excited / exciting'), 'd' => __('tired / tiring'), 'e' => __('Predloglar')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'ed' => __("His-tuyg'u: -ed"), 'ing' => __('Sabab: -ing')],
                'notes' => [
                    'a' => __('Men zerikdim — his.'),
                    'b' => __('Dars zerikarli — sabab.'),
                    'c' => __('Bitta gapda ikkalasi.'),
                    'd' => __('Kun charchatdi — men charchadim.'),
                    'e' => __('interested in, bored with, afraid of, surprised at.'),
                ],
            ],
            'theory' => __("“-ed” kimningdir hissini, “-ing” shu hisni uyg'otgan narsani bildiradi. “I am boring” desangiz, o'zingizni zerikarli odam degan bo'lasiz."),
            'formula' => null,
            'tasks' => [
                __("So'nggi ko'rgan filmingizni ikki xil sifat bilan ta'riflang."),
                __('“interested” qaysi predlog bilan keladi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function prefixesSuffixes(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => 'un-', 'b' => 're-', 'c' => __('-ness, -ment'), 'd' => __('-ful, -less'), 'e' => '-ly', 'f' => __('Zanjir')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['pre' => __("Old qo'shimcha"), 'root' => __("O'zak"), 'noun' => __('Ot yasaydi'), 'adj' => __('Sifat yasaydi'), 'adv' => __('Ravish yasaydi')],
                'notes' => [
                    'a' => __("“un-” teskari ma'no: happy → unhappy."),
                    'b' => __('“re-” qaytadan: qayta yozmoq.'),
                    'c' => __("Sifat + ness, fe'l + ment → ot."),
                    'd' => __("“-ful” — bor, “-less” — yo'q: ehtiyotkor va beparvo."),
                    'e' => __('Sifat + ly → ravish. Istisno: friendly — sifat.'),
                    'f' => __("Bitta o'zakdan to'rt bo'lakli so'z."),
                ],
            ],
            'theory' => __("Notanish so'zni bo'laklarga ajrating: o'zakni topsangiz, ma'nosini taxmin qila olasiz."),
            'formula' => null,
            'tasks' => [
                __("“help” dan beshta so'z yasang."),
                __('“im-”, “ir-”, “dis-” nimani bildiradi?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function collocations(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('make'), 'b' => 'do', 'c' => 'get', 'd' => __('take'), 'e' => __('have')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['verb' => __("Fe'l"), 'noun' => __('Doimiy sherigi')],
                'notes' => [
                    'a' => __('“make” — yangi narsa yuzaga keladi: xato, qaror, tushlik.'),
                    'b' => __("“do” — ish, vazifa, mashg'ulot."),
                    'c' => __("“get” — bo'lmoq yoki olmoq."),
                    'd' => __('“take” — suratga olmoq, imtihon topshirmoq, avtobusga chiqmoq.'),
                    'e' => __('“have” — ovqat, dam, suhbat, dush.'),
                ],
            ],
            'theory' => __("Birikmani so'zma-so'z tarjima qilib bo'lmaydi: “do a mistake” emas, “make a mistake”. Ularni juftligi bilan yodlang."),
            'formula' => null,
            'tasks' => [
                __("Har fe'lga yana ikkitadan birikma toping."),
                __('“Imtihon topshirmoq” — “take” yoki “pass”?'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function reflexivePronouns(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('myself'), 'b' => __("Ta'kid"), 'c' => __('mine, yours'), 'd' => __('each other'), 'e' => __('by myself')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'ref' => __("O'zlik"), 'pos' => __('Egalik shakli'), 'rec' => __('Birgalik')],
                'notes' => [
                    'a' => __("Harakat o'ziga qaytadi."),
                    'b' => __("“O'zi” — yordamisiz."),
                    'c' => __("Ot o'rnida: “my pen” → “mine”."),
                    'd' => __("Bir-biriga. “themselves” — har kim o'ziga."),
                    'e' => __("“by + -self” — yolg'iz."),
                ],
            ],
            'theory' => __("Birlikda “-self”, ko'plikda “-selves”. “wash”, “dress”, “relax” dan keyin odatda o'zlik olmoshi qo'yilmaydi."),
            'formula' => null,
            'tasks' => [
                __('“They looked at themselves” va “They looked at each other” farqini chizing.'),
                __('“Bu kitob meniki” ni ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function perfectVsPast(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Tajriba'), 'b' => __('Aniq vaqt'), 'c' => __('Natija'), 'd' => __('already, yet, just'), 'e' => __('for, since'), 'f' => __('Suhbat')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['sub' => __('Ega'), 'per' => __('Present Perfect: natija'), 'pas' => __('Past Simple: vaqt'), 'time' => __('Vaqt belgisi')],
                'notes' => [
                    'a' => __('Qachonligi aytilmagan — tajriba.'),
                    'b' => __('Aniq vaqt bor — “Past Simple”.'),
                    'c' => __("Hozir kaliti yo'q."),
                    'd' => __('just, already, yet, ever, never — “Perfect” belgisi.'),
                    'e' => __('since — boshlangan nuqta, for — davomiylik.'),
                    'f' => __('Savol tajriba haqida, tafsilot — “Past Simple”.'),
                ],
            ],
            'theory' => __("“yesterday”, “ago”, “in 2020” bo'lsa — “Past Simple”. O'tmish hozirga ta'sir qilsa yoki vaqt aytilmasa — “Present Perfect”."),
            'formula' => null,
            'tasks' => [
                __('“I have seen him yesterday” gapini tuzating.'),
                __('Hayotingizdagi uchta tajribani yozing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function imperatives(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Buyruq'), 'b' => __("Ta'qiq"), 'c' => __('Taklif'), 'd' => __('Maslahat berish'), 'e' => __('Iltimos'), 'f' => __('Mind')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['key' => __('Qoida markazi'), 'verb' => __("Asosiy fe'l"), 'pol' => __('Muloyimlik')],
                'notes' => [
                    'a' => __("Ega yo'q, V1 bilan boshlanadi."),
                    'b' => __("“Don't + V1”."),
                    'c' => __("Birga qilamiz: “Let's + V1”."),
                    'd' => __('“should + V1”, “to” siz.'),
                    'e' => __('Eng muloyim shakl — savol.'),
                    'f' => __("“mind” dan keyin “-ing”. Rozi bo'lsangiz: “Not at all”."),
                ],
            ],
            'theory' => __('Ingliz tilida muloyimlik shakl bilan beriladi: buyruq → “please” → “Could you” → “Would you mind”.'),
            'formula' => null,
            'tasks' => [
                __('“Telefoningni ber” ni uch darajada ayting.'),
                __("Do'stingizga imtihon oldidan uchta maslahat bering."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function shoppingTalk(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Yordam'), 'b' => __('Narx'), 'c' => __("O'lcham"), 'd' => __("Kiyib ko'rish"), 'e' => __('Qaror')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ask' => __('Savol yoki iltimos'), 'ans' => __('Javob'), 'key' => __('Tayyor ibora')],
                'notes' => [
                    'a' => __('Sotuvchi: “Yordam kerakmi?”'),
                    'b' => __("Ko'plikda: “How much are these jeans?”"),
                    'c' => __('in a smaller size, in blue — xuddi shu qolip.'),
                    'd' => __("“try on” — kiyib ko'rmoq."),
                    'e' => __("“fit” — o'lchami, “suit” — yarashishi."),
                ],
            ],
            'theory' => __("Do'kondagi suhbat tayyor iboralardan iborat: ularni yaxlit yodlasangiz, gap tuzishga vaqt ketmaydi."),
            'formula' => null,
            'tasks' => [
                __("Do'stingiz bilan sotuvchi va xaridor rolini o'ynang."),
                __('“fit” va “suit” bilan bittadan gap tuzing.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function restaurantTalk(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Stol so'rash"), 'b' => __('Buyurtma'), 'c' => __('Tarkib'), 'd' => __('Muammo'), 'e' => __('Hisob-kitob')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ask' => __('Savol yoki iltimos'), 'ans' => __('Javob'), 'key' => __('Tayyor ibora')],
                'notes' => [
                    'a' => __('“for two” — ikki kishiga.'),
                    'b' => __("“I'd like” “I want” dan muloyimroq."),
                    'c' => __("Garnir nima ekanini so'rash."),
                    'd' => __('Avval “Excuse me”, keyin muammo.'),
                    'e' => __('Amerikada: “the check”.'),
                ],
            ],
            'theory' => __("Muloyim buyurtma uch qismdan iborat: “I'd like” yoki “Can I have” + taom + “please”."),
            'formula' => null,
            'tasks' => [
                __('Uch taomli buyurtma tuzing.'),
                __("Hisobni ikki xil so'rang."),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function directionsTalk(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __("Yo'l so'rash"), 'b' => __("To'g'riga"), 'c' => __('Burilish'), 'd' => __("Yonidan o'tish"), 'e' => __('Transport')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ask' => __('Savol yoki iltimos'), 'ans' => __('Javob'), 'key' => __('Tayyor ibora')],
                'notes' => [
                    'a' => __('“How do I get to…?” — eng qulay qolip.'),
                    'b' => __('Amerikada: “go straight ahead”.'),
                    'c' => __('“at” — burilish nuqtasi.'),
                    'd' => __("“past” — yonidan o'tib."),
                    'e' => __('get on / get off — avtobus, poyezd; get in / get out — taksi.'),
                ],
            ],
            'theory' => __("Yo'l ko'rsatishda buyruq shakli ishlatiladi: bu qo'pol emas, aniq."),
            'formula' => null,
            'tasks' => [
                __("Maktabingizdan uyingizgacha yo'lni ayting."),
                __('“next to”, “opposite”, “between” bilan bino joyini ayting.'),
            ],
        ];
    }

    /**
     * @return Lab
     */
    private static function opinionTalk(): array
    {
        return [
            'controls' => [
                self::choice('sample', __('Misol'), ['a' => __('Fikr'), 'b' => __('Rozilik'), 'c' => __("Muloyim e'tiroz"), 'd' => __('Dalil'), 'e' => __('Xulosa')], 'a'),
                self::toggle('names', __("Javobni ko'rsatish"), true),
                self::button('next', __('Keyingi misol')),
            ],
            'readouts' => ['sentence' => __('Misol')],
            'labels' => [
                'kinds' => ['ask' => __('Savol yoki iltimos'), 'ans' => __('Javob'), 'key' => __('Tayyor ibora')],
                'notes' => [
                    'a' => __('If you ask me, I believe that — sinonimlar.'),
                    'b' => __('“I am agree” xato: “I agree”.'),
                    'c' => __('Avval tushunganingizni ayting, keyin “but”.'),
                    'd' => __('for example, for instance, such as.'),
                    'e' => __('To sum up, in conclusion — insho oxirida.'),
                ],
            ],
            'theory' => __('Yaxshi bahs: fikr → dalil → misol → xulosa. Odamni emas, fikrni tanqid qiling.'),
            'formula' => null,
            'tasks' => [
                __('“Uy vazifasi kerakmi?” mavzusida besh gap yozing.'),
                __('“I disagree” ni yumshoqroq ayting.'),
            ],
        ];
    }
}
