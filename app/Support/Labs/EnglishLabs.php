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
}
