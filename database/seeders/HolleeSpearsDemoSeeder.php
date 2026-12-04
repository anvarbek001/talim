<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\DtmTest;
use App\Models\Grade;
use App\Models\LanguageExamTest;
use App\Models\Science;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\BookService;
use App\Services\DtmTestService;
use App\Services\LanguageExamTestService;
use App\Services\SertifikatTestService;
use App\Services\TopicTestService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * "Hollee Spears" o'qituvchisi uchun sinov (demo) kontenti: turli fanlar
 * bo'yicha bo'lim/mavzular, barcha turdagi testlar (ba'zilari rasmli,
 * bepul va pullik) hamda PDF kitoblar.
 *
 * Qayta ishga tushirilsa takrorlamaydi — mavjud nomlar o'tkazib yuboriladi.
 * Ishga tushirish: php artisan db:seed --class=HolleeSpearsDemoSeeder
 */
class HolleeSpearsDemoSeeder extends Seeder
{
    public const TEACHER_NAME = 'Hollee Spears';

    protected User $teacher;

    /** @var list<string> */
    protected array $temporaryFiles = [];

    public function run(): void
    {
        $teacher = User::where('name', self::TEACHER_NAME)->first();

        if (! $teacher) {
            $this->command?->warn('"'.self::TEACHER_NAME.'" foydalanuvchisi topilmadi.');

            return;
        }

        $this->teacher = $teacher;

        // Servislar auth()->id() orqali egalikni tekshiradi.
        auth()->setUser($teacher);

        try {
            $this->seedSectionsWithTopicTests();
            $this->seedSertifikatTests();
            $this->seedLanguageExamTests();
            $this->seedDtmTest();
            $this->seedBooks();
        } finally {
            foreach ($this->temporaryFiles as $file) {
                @unlink($file);
            }
        }
    }

    // =====================================================================
    // Bo'limlar, mavzular va mavzu testlari
    // =====================================================================

    protected function seedSectionsWithTopicTests(): void
    {
        foreach ($this->curriculum() as $sectionData) {
            $science = Science::where('title', $sectionData['science'])->first();
            $grade = Grade::where('title', $sectionData['grade'])->first();

            if (! $science || ! $grade) {
                continue;
            }

            $section = Section::firstOrCreate(
                ['user_id' => $this->teacher->id, 'title' => $sectionData['title']],
                [
                    'science_id' => $science->id,
                    'grade_id' => $grade->id,
                    'description' => $sectionData['description'],
                    'price' => $sectionData['price'],
                ]
            );

            foreach ($sectionData['topics'] as $topicData) {
                $topic = Topic::firstOrCreate(
                    ['user_id' => $this->teacher->id, 'section_id' => $section->id, 'title' => $topicData['title']],
                    [
                        'science_id' => $science->id,
                        'grade_id' => $grade->id,
                        'description' => $topicData['description'],
                    ]
                );

                $testTitle = $topicData['title'].' — nazorat testi';

                if (TopicTest::where('user_id', $this->teacher->id)->where('title', $testTitle)->exists()) {
                    continue;
                }

                app(TopicTestService::class)->create([
                    'science_id' => $science->id,
                    'grade_id' => $grade->id,
                    'section_id' => $section->id,
                    'topic_id' => $topic->id,
                    'title' => $testTitle,
                    'description' => "\"{$topicData['title']}\" mavzusi bo'yicha bilimni tekshirish.",
                    'duration_minutes' => $topicData['duration'],
                    'questions' => $topicData['questions'],
                ], $this->teacher->id);
            }
        }
    }

    /**
     * @return list<array{science: string, grade: string, title: string, description: string, price: int, topics: list<array{title: string, description: string, duration: int, questions: list<array<string, mixed>>}>}>
     */
    protected function curriculum(): array
    {
        return [
            [
                'science' => 'Matematika', 'grade' => '7-sinf', 'price' => 0,
                'title' => 'Geometriya asoslari',
                'description' => 'Uchburchak, to\'rtburchak va aylana — rasmli masalalar bilan.',
                'topics' => [
                    [
                        'title' => 'Uchburchaklar', 'duration' => 15,
                        'description' => 'Uchburchak turlari, perimetri va yuzi.',
                        'questions' => [
                            $this->mcq('Rasmdagi uchburchakning perimetrini toping.', '12 sm', ['10 sm', '14 sm', '9 sm'], 0, $this->triangleImage(3, 4, 5)),
                            $this->mcq('Rasmdagi to\'g\'ri burchakli uchburchakning yuzini toping.', '6 sm²', ['12 sm²', '7 sm²', '10 sm²'], 1, $this->triangleImage(3, 4, 5)),
                            $this->mcq('Uchburchak ichki burchaklarining yig\'indisi necha gradus?', '180°', ['90°', '360°', '270°'], 2),
                            $this->mcq('Hamma tomonlari teng uchburchak qanday ataladi?', 'Teng tomonli', ['Teng yonli', 'To\'g\'ri burchakli', 'O\'tmas burchakli'], 3),
                            $this->mcq('Katetlari 6 va 8 bo\'lgan to\'g\'ri burchakli uchburchak gipotenuzasi?', '10', ['14', '12', '9'], 0),
                        ],
                    ],
                    [
                        'title' => 'To\'rtburchaklar', 'duration' => 15,
                        'description' => 'To\'g\'ri to\'rtburchak, kvadrat, parallelogramm.',
                        'questions' => [
                            $this->mcq('Rasmdagi to\'g\'ri to\'rtburchakning yuzini toping.', '40 sm²', ['26 sm²', '13 sm²', '45 sm²'], 1, $this->rectangleImage(8, 5)),
                            $this->mcq('Rasmdagi to\'g\'ri to\'rtburchakning perimetrini toping.', '26 sm', ['40 sm', '13 sm', '30 sm'], 2, $this->rectangleImage(8, 5)),
                            $this->mcq('Kvadratning tomoni 7 sm. Uning yuzi?', '49 sm²', ['28 sm²', '14 sm²', '56 sm²'], 3),
                            $this->mcq('Parallelogramm qarama-qarshi tomonlari haqida qaysi gap to\'g\'ri?', 'Ular teng va parallel', ['Ular perpendikulyar', 'Ular har doim teng emas', 'Ular kesishadi'], 0),
                        ],
                    ],
                    [
                        'title' => 'Aylana va doira', 'duration' => 10,
                        'description' => 'Aylana uzunligi va doira yuzi (π ≈ 3,14).',
                        'questions' => [
                            $this->mcq('Rasmdagi aylananing diametrini toping.', '10 sm', ['5 sm', '15 sm', '20 sm'], 1, $this->circleImage(5)),
                            $this->mcq('Rasmdagi doiraning yuzini toping (π ≈ 3,14).', '78,5 sm²', ['31,4 sm²', '15,7 sm²', '25 sm²'], 2, $this->circleImage(5)),
                            $this->mcq('Aylana uzunligi formulasi qaysi?', 'C = 2πr', ['C = πr²', 'C = 2r', 'C = πd²'], 0),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Fizika', 'grade' => '9-sinf', 'price' => 25000,
                'title' => 'Mexanika',
                'description' => 'Harakat, tezlik, kuch va Nyuton qonunlari.',
                'topics' => [
                    [
                        'title' => 'Tezlik va tezlanish', 'duration' => 20,
                        'description' => 'Tekis va tekis tezlanuvchan harakat, grafiklar.',
                        'questions' => [
                            $this->mcq('Grafikka ko\'ra jismning tezlanishi nimaga teng?', '2 m/s²', ['4 m/s²', '1 m/s²', '0,5 m/s²'], 0, $this->velocityGraphImage()),
                            $this->mcq('Grafikka ko\'ra 4-sekundda jismning tezligi qancha?', '8 m/s', ['4 m/s', '6 m/s', '10 m/s'], 3, $this->velocityGraphImage()),
                            $this->mcq('Avtomobil 2 soatda 120 km yo\'l bosdi. O\'rtacha tezligi?', '60 km/soat', ['120 km/soat', '240 km/soat', '30 km/soat'], 1),
                            $this->mcq('Tezlikning SI tizimidagi birligi?', 'm/s', ['km/soat', 'm/s²', 'N'], 2),
                            $this->mcq('Tinch holatdan 3 m/s² tezlanish bilan harakatlangan jism 5 s da qanday tezlikka erishadi?', '15 m/s', ['8 m/s', '1,6 m/s', '30 m/s'], 0),
                            $this->mcq('Erkin tushish tezlanishi taxminan nimaga teng?', '9,8 m/s²', ['3,14 m/s²', '1 m/s²', '98 m/s²'], 1),
                        ],
                    ],
                    [
                        'title' => 'Nyuton qonunlari', 'duration' => 15,
                        'description' => 'Inersiya, F = ma, ta\'sir va aks ta\'sir.',
                        'questions' => [
                            $this->mcq('Massasi 4 kg jismga 20 N kuch ta\'sir qilsa, tezlanishi?', '5 m/s²', ['80 m/s²', '16 m/s²', '0,2 m/s²'], 2),
                            $this->mcq('Nyutonning birinchi qonuni yana qanday ataladi?', 'Inersiya qonuni', ['Tortishish qonuni', 'Saqlanish qonuni', 'Arximed qonuni'], 3),
                            $this->mcq('Kuchning SI birligi?', 'Nyuton (N)', ['Joul (J)', 'Vatt (W)', 'Paskal (Pa)'], 0),
                            $this->mcq('"Ta\'sir aks ta\'sirga teng" — bu Nyutonning nechanchi qonuni?', 'Uchinchi', ['Birinchi', 'Ikkinchi', 'To\'rtinchi'], 1),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Ingliz tili', 'grade' => '8-sinf', 'price' => 15000,
                'title' => 'Grammar essentials',
                'description' => 'Ingliz tili grammatikasi: zamonlar va artikllar.',
                'topics' => [
                    [
                        'title' => 'Present tenses', 'duration' => 12,
                        'description' => 'Present Simple, Present Continuous, Present Perfect.',
                        'questions' => [
                            $this->mcq('He ___ football every Sunday.', 'plays', ['play', 'is play', 'playing'], 0),
                            $this->mcq('Look! The children ___ in the garden.', 'are running', ['run', 'runs', 'has run'], 1),
                            $this->mcq('I ___ never ___ to London.', 'have / been', ['has / been', 'am / go', 'did / went'], 2),
                            $this->mcq('Water ___ at 100 °C.', 'boils', ['is boiling', 'boil', 'has boiled'], 3),
                            $this->mcq('She ___ here since 2020.', 'has lived', ['lives', 'is living', 'lived'], 0),
                        ],
                    ],
                    [
                        'title' => 'Past tenses', 'duration' => 12,
                        'description' => 'Past Simple va Past Continuous.',
                        'questions' => [
                            $this->mcq('We ___ to the cinema yesterday.', 'went', ['go', 'gone', 'have gone'], 1),
                            $this->mcq('While I ___ TV, the phone rang.', 'was watching', ['watched', 'am watching', 'watch'], 2),
                            $this->mcq('Did you ___ the letter?', 'send', ['sent', 'sending', 'sends'], 3),
                            $this->mcq('They ___ at home last night.', 'were', ['was', 'are', 'been'], 0),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Biologiya', 'grade' => '6-sinf', 'price' => 0,
                'title' => 'O\'simliklar dunyosi',
                'description' => 'Hujayra, fotosintez va o\'simlik organlari.',
                'topics' => [
                    [
                        'title' => 'Hujayra tuzilishi', 'duration' => 10,
                        'description' => 'O\'simlik hujayrasining asosiy qismlari.',
                        'questions' => [
                            $this->mcq('O\'simlik hujayrasiga yashil rang beruvchi organoid?', 'Xloroplast', ['Mitoxondriya', 'Yadro', 'Vakuola'], 2),
                            $this->mcq('Hujayraning irsiy axborotini saqlovchi qismi?', 'Yadro', ['Sitoplazma', 'Hujayra qobig\'i', 'Ribosoma'], 0),
                            $this->mcq('Hujayra "energiya stansiyasi" deb qaysi organoid ataladi?', 'Mitoxondriya', ['Xloroplast', 'Lizosoma', 'Golji apparati'], 1),
                        ],
                    ],
                    [
                        'title' => 'Fotosintez', 'duration' => 10,
                        'description' => 'Yorug\'likda organik modda hosil bo\'lishi.',
                        'questions' => [
                            $this->mcq('Diagrammaga ko\'ra fotosintez eng jadal kechgan oy qaysi?', 'Iyul', ['Aprel', 'Oktabr', 'Yanvar'], 3, $this->barChartImage()),
                            $this->mcq('Fotosintez jarayonida qaysi gaz ajralib chiqadi?', 'Kislorod', ['Karbonat angidrid', 'Azot', 'Vodorod'], 0),
                            $this->mcq('Fotosintez uchun nima zarur emas?', 'Tuproqdagi qum', ['Yorug\'lik', 'Suv', 'Karbonat angidrid'], 1),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Tarix', 'grade' => '10-sinf', 'price' => 30000,
                'title' => 'O\'zbekiston tarixi',
                'description' => 'Temuriylar davridan mustaqillikkacha.',
                'topics' => [
                    [
                        'title' => 'Amir Temur va temuriylar', 'duration' => 15,
                        'description' => 'Amir Temur davlati, Ulug\'bek va Bobur.',
                        'questions' => [
                            $this->mcq('Amir Temur davlatining poytaxti qaysi shahar edi?', 'Samarqand', ['Buxoro', 'Hirot', 'Xiva'], 0),
                            $this->mcq('Mirzo Ulug\'bek rasadxonasi qaysi shaharda qurilgan?', 'Samarqand', ['Toshkent', 'Termiz', 'Qo\'qon'], 1),
                            $this->mcq('"Boburnoma" asarining muallifi kim?', 'Zahiriddin Muhammad Bobur', ['Alisher Navoiy', 'Amir Temur', 'Abdurahmon Jomiy'], 2),
                            $this->mcq('Amir Temur qaysi yilda tug\'ilgan?', '1336', ['1370', '1405', '1221'], 3),
                        ],
                    ],
                    [
                        'title' => 'Mustaqillik davri', 'duration' => 10,
                        'description' => 'O\'zbekiston Respublikasining mustaqillikka erishishi.',
                        'questions' => [
                            $this->mcq('O\'zbekiston mustaqilligi qachon e\'lon qilingan?', '1991-yil 31-avgust', ['1992-yil 8-dekabr', '1990-yil 20-iyun', '1991-yil 1-sentabr'], 2),
                            $this->mcq('O\'zbekiston Konstitutsiyasi dastlab qachon qabul qilingan?', '1992-yil 8-dekabr', ['1991-yil 31-avgust', '1995-yil 1-yanvar', '2000-yil 9-may'], 0),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Dasturlash', 'grade' => '11-sinf', 'price' => 50000,
                'title' => 'Python asoslari',
                'description' => 'Python dasturlash tiliga kirish.',
                'topics' => [
                    [
                        'title' => 'O\'zgaruvchilar va turlar', 'duration' => 15,
                        'description' => 'int, float, str, bool va type() funksiyasi.',
                        'questions' => [
                            $this->mcq('type(3.14) natijasi?', "<class 'float'>", ["<class 'int'>", "<class 'str'>", "<class 'decimal'>"], 1),
                            $this->mcq('Rasmdagi kod nimani chiqaradi?', '15', ['510', '5 10', 'Xato'], 0, $this->codeImage(['a = 5', 'b = 10', 'print(a + b)'])),
                            $this->mcq('Qaysi biri to\'g\'ri o\'zgaruvchi nomi?', 'user_name', ['2name', 'user-name', 'class'], 3),
                        ],
                    ],
                    [
                        'title' => 'Sikllar', 'duration' => 15,
                        'description' => 'for va while sikllari, range() funksiyasi.',
                        'questions' => [
                            $this->mcq('Rasmdagi kod nechta qator chiqaradi?', '3', ['4', '2', '0'], 2, $this->codeImage(['for i in range(3):', '    print(i)'])),
                            $this->mcq('list(range(2, 8, 2)) natijasi?', '[2, 4, 6]', ['[2, 4, 6, 8]', '[2, 8]', '[0, 2, 4, 6]'], 1),
                            $this->mcq('Siklni darhol to\'xtatadigan kalit so\'z?', 'break', ['continue', 'pass', 'stop'], 0),
                        ],
                    ],
                ],
            ],
            [
                'science' => 'Matematika', 'grade' => '5-sinf', 'price' => 0,
                'title' => 'Rasmli matematika',
                'description' => 'Barcha savollar rasm asosida: soat, kasrlar, burchaklar va koordinatalar.',
                'topics' => [
                    [
                        'title' => 'Soat va vaqt (rasmli)', 'duration' => 10,
                        'description' => 'Soat millariga qarab vaqtni aniqlash.',
                        'questions' => [
                            $this->mcq('Rasmdagi soat nechani ko\'rsatmoqda?', '3:00', ['12:15', '9:00', '3:30'], 0, $this->clockImage(3, 0)),
                            $this->mcq('Rasmdagi soat nechani ko\'rsatmoqda?', '7:30', ['6:30', '7:06', '8:30'], 1, $this->clockImage(7, 30)),
                            $this->mcq('Rasmdagi soat nechani ko\'rsatmoqda?', '10:15', ['3:50', '10:03', '11:15'], 2, $this->clockImage(10, 15)),
                            $this->mcq('Rasmdagi soat nechani ko\'rsatmoqda?', '5:45', ['9:25', '6:45', '4:45'], 3, $this->clockImage(5, 45)),
                            $this->mcq('Rasmdagi vaqtdan 1 soat 40 daqiqa o\'tgach soat nechi bo\'ladi?', '4:00', ['3:40', '4:20', '3:60'], 0, $this->clockImage(2, 20)),
                        ],
                    ],
                    [
                        'title' => 'Kasrlar (rasmli)', 'duration' => 10,
                        'description' => 'Doiraning bo\'yalgan qismini kasr bilan ifodalash.',
                        'questions' => [
                            $this->mcq('Doiraning qancha qismi bo\'yalgan?', '1/4', ['1/3', '3/4', '1/2'], 1, $this->fractionImage(4, 1)),
                            $this->mcq('Doiraning qancha qismi bo\'yalgan?', '3/8', ['3/5', '5/8', '1/3'], 2, $this->fractionImage(8, 3)),
                            $this->mcq('Bo\'yalgan qismni qisqartirilgan kasr bilan yozing.', '2/3', ['4/10', '1/2', '3/4'], 3, $this->fractionImage(6, 4)),
                            $this->mcq('Doiraning qancha qismi bo\'yalmagan?', '3/5', ['2/5', '2/3', '1/5'], 0, $this->fractionImage(5, 2)),
                        ],
                    ],
                    [
                        'title' => 'Burchaklar (rasmli)', 'duration' => 8,
                        'description' => 'O\'tkir, to\'g\'ri, o\'tmas va yoyiq burchaklar.',
                        'questions' => [
                            $this->mcq('Rasmdagi burchak turini aniqlang.', 'O\'tkir burchak', ['To\'g\'ri burchak', 'O\'tmas burchak', 'Yoyiq burchak'], 0, $this->angleImage(45)),
                            $this->mcq('Rasmdagi burchak turini aniqlang.', 'To\'g\'ri burchak', ['O\'tkir burchak', 'O\'tmas burchak', 'Yoyiq burchak'], 1, $this->angleImage(90)),
                            $this->mcq('Rasmdagi burchak turini aniqlang.', 'O\'tmas burchak', ['O\'tkir burchak', 'To\'g\'ri burchak', 'Yoyiq burchak'], 2, $this->angleImage(135)),
                            $this->mcq('Rasmdagi burchak necha gradus?', '180°', ['90°', '360°', '120°'], 3, $this->angleImage(180)),
                        ],
                    ],
                    [
                        'title' => 'Koordinata tekisligi (rasmli)', 'duration' => 10,
                        'description' => 'Nuqtaning koordinatalari va choraklar.',
                        'questions' => [
                            $this->mcq('A nuqtaning koordinatalarini toping.', '(3; 2)', ['(2; 3)', '(3; -2)', '(-3; 2)'], 0, $this->coordinateImage(3, 2)),
                            $this->mcq('A nuqtaning koordinatalarini toping.', '(-4; 1)', ['(1; -4)', '(4; 1)', '(-4; -1)'], 1, $this->coordinateImage(-4, 1)),
                            $this->mcq('A nuqta qaysi chorakda yotadi?', 'III chorak', ['I chorak', 'II chorak', 'IV chorak'], 2, $this->coordinateImage(-2, -3)),
                            $this->mcq('A nuqta qaysi chorakda yotadi?', 'IV chorak', ['I chorak', 'II chorak', 'III chorak'], 3, $this->coordinateImage(5, -1)),
                        ],
                    ],
                ],
            ],
        ];
    }

    // =====================================================================
    // Sertifikat testlari
    // =====================================================================

    protected function seedSertifikatTests(): void
    {
        $tests = [
            [
                'science' => 'Ingliz tili', 'level' => 'B2', 'price' => 40000, 'duration' => 60,
                'title' => 'Ingliz tili — B2 sertifikat testi',
                'description' => 'B2 darajasi: grammatika, lug\'at va yozma qism.',
                'questions' => [
                    $this->mcq('If I ___ more time, I would travel the world.', 'had', ['have', 'will have', 'would have'], 0),
                    $this->mcq('The report ___ by the time the manager arrives.', 'will have been finished', ['will finish', 'is finishing', 'finished'], 1),
                    $this->mcq('She suggested ___ a taxi.', 'taking', ['to take', 'take', 'took'], 2),
                    $this->mcq('Choose the synonym of "reluctant".', 'unwilling', ['eager', 'careful', 'brave'], 3),
                    $this->mcq('Hardly ___ the house when it started to rain.', 'had we left', ['we had left', 'we left', 'did we leave'], 0),
                ],
                'written' => [
                    ['text' => 'Write an essay (150-200 words): "Should homework be banned in schools?"', 'max_score' => 20],
                    ['text' => 'Write a formal email to a hotel asking about room availability.', 'max_score' => 10],
                ],
            ],
            [
                'science' => 'Rus tili', 'level' => 'A2', 'price' => 0, 'duration' => 25,
                'title' => 'Rus tili — A2 sertifikat testi (bepul)',
                'description' => 'Boshlang\'ich daraja uchun bepul sinov testi.',
                'questions' => [
                    $this->mcq('Это ___ книга.', 'моя', ['мой', 'моё', 'мои'], 1),
                    $this->mcq('Как вас ___?', 'зовут', ['звать', 'зовёт', 'звали бы'], 2),
                    $this->mcq('Choose the plural of "книга".', 'книги', ['книгы', 'книгах', 'книгов'], 0),
                    $this->mcq('Вчера мы ___ в кино.', 'ходили', ['ходим', 'пойдём', 'ходить'], 3),
                ],
                'written' => [],
            ],
            [
                'science' => 'Matematika', 'level' => 'Milliy sertifikat', 'price' => 35000, 'duration' => 90,
                'title' => 'Matematika — milliy sertifikat namunasi',
                'description' => 'Algebra va geometriya, rasmli masalalar bilan.',
                'questions' => [
                    $this->mcq('2x + 7 = 19 bo\'lsa, x = ?', '6', ['5', '13', '7'], 0),
                    $this->mcq('Rasmdagi uchburchakning gipotenuzasini toping.', '13', ['17', '12', '15'], 1, $this->triangleImage(5, 12, 13)),
                    $this->mcq('√144 = ?', '12', ['14', '72', '11'], 2),
                    $this->mcq('Rasmdagi to\'rtburchakning diagonali (taxminan)?', '10', ['14', '12', '7'], 3, $this->rectangleImage(8, 6)),
                    $this->mcq('log₂ 32 = ?', '5', ['16', '6', '4'], 0),
                ],
                'written' => [
                    ['text' => 'x² − 7x + 10 = 0 tenglamani yeching va yechimni izohlang.', 'max_score' => 10],
                ],
            ],
            [
                'science' => 'Matematika', 'level' => 'Mantiq', 'price' => 10000, 'duration' => 20,
                'title' => 'Mantiq va IQ — rasmli test',
                'description' => 'Ketma-ketliklar, soat va shakllar — har bir savol rasm bilan.',
                'questions' => [
                    $this->mcq('Keyingi shaklda nechta nuqta bo\'ladi?', '9', ['8', '10', '11'], 0, $this->patternImage([1, 3, 5, 7])),
                    $this->mcq('Keyingi shaklda nechta nuqta bo\'ladi?', '25', ['20', '24', '36'], 1, $this->patternImage([1, 4, 9, 16])),
                    $this->mcq('Keyingi shaklda nechta nuqta bo\'ladi?', '32', ['24', '30', '18'], 2, $this->patternImage([2, 4, 8, 16])),
                    $this->mcq('Keyingi shaklda nechta nuqta bo\'ladi?', '11', ['10', '9', '12'], 3, $this->patternImage([1, 2, 4, 7])),
                    $this->mcq('Soat millari orasidagi kichik burchak necha gradus?', '90°', ['45°', '180°', '60°'], 0, $this->clockImage(9, 0)),
                    $this->mcq('Doiraning bo\'yalgan qismi taxminan necha foiz?', '33%', ['25%', '50%', '30%'], 1, $this->fractionImage(3, 1)),
                ],
                'written' => [],
            ],
        ];

        foreach ($tests as $test) {
            $science = Science::where('title', $test['science'])->first();

            if (! $science || SertifikatTest::where('user_id', $this->teacher->id)->where('title', $test['title'])->exists()) {
                continue;
            }

            app(SertifikatTestService::class)->create([
                'science_id' => $science->id,
                'level' => $test['level'],
                'title' => $test['title'],
                'description' => $test['description'],
                'duration_minutes' => $test['duration'],
                'price' => $test['price'],
                'questions' => $test['questions'],
                'written_questions' => $test['written'],
            ], $this->teacher->id);
        }
    }

    // =====================================================================
    // Til imtihoni testlari
    // =====================================================================

    protected function seedLanguageExamTests(): void
    {
        $tests = [
            [
                'science' => 'Ingliz tili', 'exam_type' => 'IELTS', 'level' => 'Band 6.5', 'price' => 45000, 'duration' => 60,
                'title' => 'IELTS — Reading & Vocabulary practice',
                'description' => 'IELTS Academic formatidagi mashq savollari.',
                'questions' => [
                    $this->mcq('Choose the word closest in meaning to "abundant".', 'plentiful', ['scarce', 'tiny', 'ancient'], 0),
                    $this->mcq('"The data ___ that sales increased." Choose the best verb.', 'indicate', ['indicates to', 'indicating', 'is indicate'], 1),
                    $this->mcq('Which linking word shows contrast?', 'Nevertheless', ['Furthermore', 'Consequently', 'Similarly'], 2),
                    $this->mcq('Look at the chart: which month had the highest value?', 'July', ['April', 'October', 'January'], 3, $this->barChartImage()),
                ],
                'written' => [
                    ['text' => 'Task 1: Describe the bar chart above in at least 150 words.', 'max_score' => 15],
                ],
            ],
            [
                'science' => 'Ingliz tili', 'exam_type' => 'CEFR', 'level' => 'B1', 'price' => 0, 'duration' => 30,
                'title' => 'CEFR B1 — bepul sinov',
                'description' => 'CEFR B1 darajasini tekshirish uchun qisqa bepul test.',
                'questions' => [
                    $this->mcq('I am looking forward ___ you.', 'to seeing', ['to see', 'seeing', 'see'], 0),
                    $this->mcq('This is the ___ film I have ever seen.', 'best', ['better', 'good', 'most good'], 1),
                    $this->mcq('You ___ smoke here. It is forbidden.', 'mustn\'t', ['don\'t have to', 'needn\'t', 'could'], 2),
                ],
                'written' => [],
            ],
            [
                'science' => 'Nemis tili', 'exam_type' => 'TESTDAF', 'level' => 'A2', 'price' => 20000, 'duration' => 30,
                'title' => 'Goethe-Zertifikat A2 — mashq testi',
                'description' => 'Nemis tili A2 darajasi uchun grammatik mashqlar.',
                'questions' => [
                    $this->mcq('Ich ___ aus Usbekistan.', 'komme', ['kommst', 'kommt', 'kommen'], 3),
                    $this->mcq('Wie alt ___ du?', 'bist', ['bin', 'ist', 'sind'], 0),
                    $this->mcq('Choose the article: ___ Buch', 'das', ['der', 'die', 'den'], 1),
                    $this->mcq('Gestern ___ ich ins Kino gegangen.', 'bin', ['habe', 'war', 'hatte'], 2),
                ],
                'written' => [
                    ['text' => 'Schreiben Sie eine kurze E-Mail an einen Freund über Ihr Wochenende (40-60 Wörter).', 'max_score' => 10],
                ],
            ],
        ];

        foreach ($tests as $test) {
            $science = Science::where('title', $test['science'])->first();

            if (! $science || LanguageExamTest::where('user_id', $this->teacher->id)->where('title', $test['title'])->exists()) {
                continue;
            }

            app(LanguageExamTestService::class)->create([
                'science_id' => $science->id,
                'exam_type' => $test['exam_type'],
                'level' => $test['level'],
                'title' => $test['title'],
                'description' => $test['description'],
                'duration_minutes' => $test['duration'],
                'price' => $test['price'],
                'questions' => $test['questions'],
                'written_questions' => $test['written'],
            ], $this->teacher->id);
        }
    }

    // =====================================================================
    // DTM testi (3 blok, 90 savol)
    // =====================================================================

    protected function seedDtmTest(): void
    {
        $title = 'DTM — Matematika va Fizika yo\'nalishi (Hollee Spears)';

        $math = Science::where('title', 'Matematika')->first();
        $physics = Science::where('title', 'Fizika')->first();

        if (! $math || ! $physics || DtmTest::where('user_id', $this->teacher->id)->where('title', $title)->exists()) {
            return;
        }

        $dtmService = app(DtmTestService::class);
        $mandatory = $dtmService->mandatoryScienceIds();

        $questions = [
            ...$this->withBlock(1, $math->id, $this->mathQuestions(DtmTest::BLOCK1_QUESTION_COUNT)),
            ...$this->withBlock(2, $physics->id, $this->physicsQuestions(DtmTest::BLOCK2_QUESTION_COUNT)),
            ...$this->withBlock(3, $mandatory['ona_tili'], $this->onaTiliQuestions()),
            ...$this->withBlock(3, $mandatory['matematika'], $this->mathQuestions(DtmTest::BLOCK3_SUBJECT_QUESTION_COUNT, 100)),
            ...$this->withBlock(3, $mandatory['tarix'], $this->tarixQuestions()),
        ];

        $dtmService->create([
            'block1_science_id' => $math->id,
            'block2_science_id' => $physics->id,
            'title' => $title,
            'description' => 'To\'liq DTM varianti: 1-blok matematika, 2-blok fizika, 3-blok majburiy fanlar.',
            'duration_minutes' => 180,
            'price' => 20000,
            'questions' => $questions,
        ], $this->teacher->id);
    }

    /**
     * @param  list<array<string, mixed>>  $questions
     * @return list<array<string, mixed>>
     */
    protected function withBlock(int $block, int $scienceId, array $questions): array
    {
        return array_map(fn (array $question) => ['block' => $block, 'science_id' => $scienceId, ...$question], $questions);
    }

    /**
     * Turli ko'rinishdagi (qo'shish, ko'paytirish, foiz, tenglama) matematika savollari.
     *
     * @return list<array<string, mixed>>
     */
    protected function mathQuestions(int $count, int $offset = 0): array
    {
        $questions = [];

        for ($i = 0; $i < $count; $i++) {
            $a = 12 + (($i + $offset) * 7) % 41;
            $b = 3 + (($i + $offset) * 5) % 17;

            [$text, $answer] = match ($i % 4) {
                0 => ["{$a} · {$b} = ?", $a * $b],
                1 => ["{$a}x − {$b} = ".($a * 3 - $b).' bo\'lsa, x = ?', 3],
                2 => [($b * 10)." sonining {$a}% i nechaga teng?", $b * $a / 10],
                default => ["{$a}² − {$b}² = ?", $a * $a - $b * $b],
            };

            $questions[] = $this->mcq($text, $this->formatNumber($answer), $this->distractors($answer, [$answer + 2, $answer - 1, $answer * 2 + 1, $answer + 5, $answer + 10]), $i % 4);
        }

        return $questions;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function physicsQuestions(int $count): array
    {
        $questions = [];

        for ($i = 0; $i < $count; $i++) {
            $x = 2 + ($i * 3) % 13;
            $y = 4 + ($i * 7) % 11;

            [$text, $answer, $unit] = match ($i % 5) {
                0 => ["Jism {$y} s da ".($x * $y).' m yo\'l bosdi. Tezligi?', $x, 'm/s'],
                1 => ["Massasi {$x} kg jismga {$y} m/s² tezlanish berish uchun qancha kuch kerak?", $x * $y, 'N'],
                2 => ["Massasi {$x} kg jismning og'irligi (g = 10 m/s²)?", $x * 10, 'N'],
                3 => ["{$y} N kuch {$x} m masofada qancha ish bajaradi?", $x * $y, 'J'],
                default => ["Kuchlanish {$y} V, qarshilik {$x} Om. Tok kuchi (taxminan)?", round($y / $x, 2), 'A'],
            };

            $questions[] = $this->mcq(
                $text,
                $this->formatNumber($answer).' '.$unit,
                $this->distractors($answer, [$answer * 2, $answer + 3, $answer / 2, $answer + 7, $answer * 3], ' '.$unit),
                ($i + 1) % 4
            );
        }

        return $questions;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function onaTiliQuestions(): array
    {
        return [
            $this->mcq('Qaysi so\'z ot so\'z turkumiga kiradi?', 'kitob', ['chiroyli', 'yugurdi', 'tez'], 0),
            $this->mcq('"Bahor" so\'zida nechta unli bor?', '2', ['3', '1', '4'], 1),
            $this->mcq('Qaysi gapda ega to\'g\'ri ko\'rsatilgan: "Bolalar maktabga ketdi."', 'Bolalar', ['maktabga', 'ketdi', 'Ega yo\'q'], 2),
            $this->mcq('Sifat so\'z turkumini toping.', 'yashil', ['daraxt', 'o\'qimoq', 'ertaga'], 3),
            $this->mcq('"Kitobxon" so\'zidagi "-xon" qanday qo\'shimcha?', 'So\'z yasovchi', ['Shakl yasovchi', 'Kelishik', 'Egalik'], 0),
            $this->mcq('Qaysi so\'z sinonim juftligini hosil qiladi: "katta"?', 'ulkan', ['kichik', 'past', 'tor'], 1),
            $this->mcq('Qaratqich kelishigi qo\'shimchasi?', '-ning', ['-ni', '-ga', '-dan'], 2),
            $this->mcq('"Alpomish" qanday asar?', 'Xalq dostoni', ['Roman', 'Qissa', 'G\'azal'], 3),
            $this->mcq('"O\'tkan kunlar" romanining muallifi?', 'Abdulla Qodiriy', ['Cho\'lpon', 'Oybek', 'G\'afur G\'ulom'], 0),
            $this->mcq('Qaysi so\'z fe\'l?', 'yozmoq', ['yozuv', 'yozuvchi', 'yozgi'], 1),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function tarixQuestions(): array
    {
        return [
            $this->mcq('Buyuk Ipak yo\'li qaysi qit\'alarni bog\'lagan?', 'Osiyo va Yevropa', ['Afrika va Amerika', 'Avstraliya va Osiyo', 'Faqat Osiyo'], 0),
            $this->mcq('Al-Xorazmiy qaysi fanning asoschisi hisoblanadi?', 'Algebra', ['Kimyo', 'Tibbiyot', 'Geografiya'], 1),
            $this->mcq('"Tib qonunlari" asarining muallifi?', 'Ibn Sino', ['Beruniy', 'Farobiy', 'Imom Buxoriy'], 2),
            $this->mcq('Xiva xonligining poytaxti?', 'Xiva', ['Buxoro', 'Qo\'qon', 'Samarqand'], 3),
            $this->mcq('Amir Temur vafot etgan yil?', '1405', ['1336', '1370', '1500'], 0),
            $this->mcq('Qo\'qon xonligi qaysi vodiyda joylashgan?', 'Farg\'ona vodiysi', ['Zarafshon vodiysi', 'Surxon vodiysi', 'Chirchiq vodiysi'], 1),
            $this->mcq('Beruniy qaysi shaharda tug\'ilgan?', 'Kat (Xorazm)', ['Buxoro', 'Termiz', 'Samarqand'], 2),
            $this->mcq('Ikkinchi jahon urushi qaysi yilda tugagan?', '1945', ['1939', '1941', '1950'], 3),
            $this->mcq('O\'zbekiston BMTga qachon a\'zo bo\'lgan?', '1992', ['1991', '1995', '2000'], 0),
            $this->mcq('Registon maydoni qaysi shaharda?', 'Samarqand', ['Toshkent', 'Buxoro', 'Xiva'], 1),
        ];
    }

    /**
     * To'g'ri javobdan va bir-biridan farq qiluvchi 3 ta noto'g'ri variant.
     *
     * @param  list<float|int>  $candidates
     * @return list<string>
     */
    protected function distractors(float|int $answer, array $candidates, string $suffix = ''): array
    {
        $correct = $this->formatNumber($answer);

        return collect($candidates)
            ->filter(fn ($candidate) => $candidate > 0)
            ->map(fn ($candidate) => $this->formatNumber($candidate))
            ->reject(fn (string $candidate) => $candidate === $correct)
            ->unique()
            ->take(3)
            ->map(fn (string $candidate) => $candidate.$suffix)
            ->values()
            ->all();
    }

    protected function formatNumber(float|int $number): string
    {
        return rtrim(rtrim(number_format((float) $number, 2, ',', ''), '0'), ',');
    }

    // =====================================================================
    // Kitoblar (PDF)
    // =====================================================================

    protected function seedBooks(): void
    {
        $books = [
            [
                'title' => 'Geometriya: masalalar to\'plami (7-sinf)', 'price' => 0,
                'description' => 'Uchburchak, to\'rtburchak va aylanaga oid yechimli masalalar.',
                'pages' => [
                    ['1-bob. Uchburchaklar', 'Uchburchak ichki burchaklari yig\'indisi 180 gradus.', 'Pifagor teoremasi: c^2 = a^2 + b^2.', 'Masala: katetlar 3 va 4. Gipotenuza = 5.'],
                    ['2-bob. To\'rtburchaklar', 'To\'g\'ri to\'rtburchak yuzi: S = a * b.', 'Perimetr: P = 2(a + b).', 'Masala: a = 8, b = 5. S = 40, P = 26.'],
                    ['3-bob. Aylana', 'Aylana uzunligi: C = 2 * pi * r.', 'Doira yuzi: S = pi * r^2.', 'Masala: r = 5. S = 78,5.'],
                ],
            ],
            [
                'title' => 'Fizika: mexanika qo\'llanmasi', 'price' => 25000,
                'description' => '9-sinf uchun mexanika bo\'limi bo\'yicha qisqa nazariya va formulalar.',
                'pages' => [
                    ['Tezlik', 'v = s / t', 'Tekis harakatda tezlik o\'zgarmaydi.'],
                    ['Tezlanish', 'a = (v - v0) / t', 'Erkin tushish tezlanishi g = 9,8 m/s^2.'],
                    ['Nyuton qonunlari', '1) Inersiya qonuni', '2) F = m * a', '3) Ta\'sir aks ta\'sirga teng.'],
                    ['Ish va energiya', 'A = F * s', 'Ek = m * v^2 / 2', 'Ep = m * g * h'],
                ],
            ],
            [
                'title' => 'English Grammar in Practice', 'price' => 15000,
                'description' => 'Ingliz tili zamonlari bo\'yicha misollar va mashqlar.',
                'pages' => [
                    ['Present Simple', 'I work. She works.', 'Used for habits and facts.'],
                    ['Present Continuous', 'I am working now.', 'Used for actions happening at the moment.'],
                    ['Past Simple', 'I worked yesterday.', 'Irregular verbs: go - went, see - saw.'],
                ],
            ],
            [
                'title' => 'Python: birinchi qadamlar', 'price' => 50000,
                'description' => 'Dasturlashni noldan boshlovchilar uchun qo\'llanma.',
                'pages' => [
                    ['1-dars. O\'zgaruvchilar', 'name = "Ali"', 'age = 16', 'print(name, age)'],
                    ['2-dars. Shartlar', 'if age >= 18:', '    print("Kattalar")', 'else:', '    print("Yosh")'],
                    ['3-dars. Sikllar', 'for i in range(5):', '    print(i)'],
                    ['4-dars. Funksiyalar', 'def salom(ism):', '    return "Salom, " + ism'],
                ],
            ],
            [
                'title' => 'O\'zbekiston tarixi: sanalar va voqealar', 'price' => 30000,
                'description' => 'Muhim tarixiy sanalar xronologiyasi.',
                'pages' => [
                    ['Qadimgi davr', 'Baqtriya, So\'g\'diyona, Xorazm davlatlari.'],
                    ['Temuriylar', '1336 - Amir Temur tug\'ildi.', '1370 - Samarqand poytaxt bo\'ldi.', '1405 - Amir Temur vafoti.'],
                    ['Mustaqillik', '1991-yil 31-avgust - mustaqillik e\'lon qilindi.', '1992-yil 8-dekabr - Konstitutsiya qabul qilindi.'],
                ],
            ],
        ];

        foreach ($books as $index => $bookData) {
            if (Book::where('user_id', $this->teacher->id)->where('title', $bookData['title'])->exists()) {
                continue;
            }

            $pdfPath = $this->temporaryFile('pdf', $this->buildPdf($bookData['title'], $bookData['pages']));

            app(BookService::class)->createBook([
                'title' => $bookData['title'],
                'description' => $bookData['description'],
                'price' => $bookData['price'],
                'book_files' => [new UploadedFile($pdfPath, 'kitob-'.($index + 1).'.pdf', 'application/pdf', null, true)],
            ], $this->teacher->id);
        }
    }

    /**
     * Oddiy (kutubxonasiz) ko'p sahifali PDF — Helvetica shriftida matn.
     *
     * @param  list<list<string>>  $pages  har bir sahifa: [sarlavha, ...qatorlar]
     */
    protected function buildPdf(string $title, array $pages): string
    {
        $escape = fn (string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text);

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        $kids = [];
        $nextId = 4;

        foreach ($pages as $pageNumber => $lines) {
            $heading = array_shift($lines);
            $stream = "BT /F1 11 Tf 60 800 Td ({$escape($title)}) Tj ET\n";
            $stream .= "BT /F1 20 Tf 60 750 Td ({$escape((string) $heading)}) Tj ET\n";
            $stream .= "BT /F1 13 Tf 20 TL 60 710 Td\n";

            foreach ($lines as $line) {
                $stream .= "({$escape($line)}) Tj T*\n";
            }

            $stream .= "ET\nBT /F1 10 Tf 290 40 Td (".($pageNumber + 1).") Tj ET\n";

            $pageId = $nextId++;
            $contentId = $nextId++;
            $kids[] = "{$pageId} 0 R";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = '<< /Length '.strlen($stream)." >>\nstream\n{$stream}endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf.'trailer'."\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";
    }

    // =====================================================================
    // Savol rasmlari (GD bilan chiziladi)
    // =====================================================================

    protected function triangleImage(int $a, int $b, int $c): UploadedFile
    {
        return $this->drawImage("uchburchak-{$a}-{$b}-{$c}", function ($image, $ink, $accent) use ($a, $b, $c) {
            imagesetthickness($image, 3);
            imagepolygon($image, [80, 260, 80, 60, 380, 260], $ink);
            imagerectangle($image, 80, 240, 100, 260, $ink);
            imagestring($image, 5, 40, 150, "{$b} sm", $accent);
            imagestring($image, 5, 210, 270, "{$a} sm", $accent);
            imagestring($image, 5, 240, 140, "{$c} sm", $accent);
        });
    }

    protected function rectangleImage(int $width, int $height): UploadedFile
    {
        return $this->drawImage("tortburchak-{$width}-{$height}", function ($image, $ink, $accent) use ($width, $height) {
            imagesetthickness($image, 3);
            imagerectangle($image, 70, 70, 70 + $width * 35, 70 + $height * 35, $ink);
            imagestring($image, 5, 70 + $width * 17, 45, "{$width} sm", $accent);
            imagestring($image, 5, 80 + $width * 35, 60 + $height * 17, "{$height} sm", $accent);
        });
    }

    protected function circleImage(int $radius): UploadedFile
    {
        return $this->drawImage("aylana-{$radius}", function ($image, $ink, $accent) use ($radius) {
            imagesetthickness($image, 3);
            imageellipse($image, 220, 160, 240, 240, $ink);
            imagefilledellipse($image, 220, 160, 8, 8, $ink);
            imageline($image, 220, 160, 340, 160, $accent);
            imagestring($image, 5, 255, 140, "r = {$radius} sm", $accent);
        });
    }

    protected function velocityGraphImage(): UploadedFile
    {
        return $this->drawImage('tezlik-grafigi', function ($image, $ink, $accent) {
            imagesetthickness($image, 2);
            imageline($image, 60, 280, 400, 280, $ink);
            imageline($image, 60, 280, 60, 30, $ink);
            imagestring($image, 4, 380, 285, 't, s', $ink);
            imagestring($image, 4, 10, 30, 'v, m/s', $ink);

            for ($second = 1; $second <= 5; $second++) {
                imagestring($image, 3, 56 + $second * 60, 285, (string) $second, $ink);
                imagestring($image, 3, 35, 274 - $second * 40, (string) ($second * 2), $ink);
            }

            imagesetthickness($image, 4);
            imageline($image, 60, 280, 360, 80, $accent);
        });
    }

    protected function clockImage(int $hour, int $minute): UploadedFile
    {
        return $this->drawImage("soat-{$hour}-{$minute}", function ($image, $ink, $accent) use ($hour, $minute) {
            [$cx, $cy, $radius] = [220, 160, 140];
            $point = fn (float $degrees, float $length) => [
                (int) round($cx + $length * cos(deg2rad($degrees - 90))),
                (int) round($cy + $length * sin(deg2rad($degrees - 90))),
            ];

            imagefilledellipse($image, $cx, $cy, $radius * 2, $radius * 2, imagecolorallocate($image, 248, 247, 252));
            imagesetthickness($image, 4);
            imageellipse($image, $cx, $cy, $radius * 2, $radius * 2, $ink);

            for ($tick = 0; $tick < 60; $tick++) {
                imagesetthickness($image, $tick % 5 === 0 ? 3 : 1);
                [$x1, $y1] = $point($tick * 6, $radius - ($tick % 5 === 0 ? 14 : 7));
                [$x2, $y2] = $point($tick * 6, $radius - 2);
                imageline($image, $x1, $y1, $x2, $y2, $ink);
            }

            for ($number = 1; $number <= 12; $number++) {
                [$x, $y] = $point($number * 30, $radius - 32);
                imagestring($image, 5, $x - (strlen((string) $number) * 9) / 2, $y - 8, (string) $number, $ink);
            }

            imagesetthickness($image, 7);
            [$hx, $hy] = $point(($hour % 12 + $minute / 60) * 30, 70);
            imageline($image, $cx, $cy, $hx, $hy, $ink);

            imagesetthickness($image, 4);
            [$mx, $my] = $point($minute * 6, 108);
            imageline($image, $cx, $cy, $mx, $my, $accent);

            imagefilledellipse($image, $cx, $cy, 14, 14, $ink);
        });
    }

    protected function fractionImage(int $parts, int $filled): UploadedFile
    {
        return $this->drawImage("kasr-{$filled}-{$parts}", function ($image, $ink, $accent) use ($parts, $filled) {
            $empty = imagecolorallocate($image, 236, 235, 242);
            $step = 360 / $parts;

            for ($part = 0; $part < $parts; $part++) {
                $start = (int) round(-90 + $part * $step);
                $end = (int) round(-90 + ($part + 1) * $step);
                imagefilledarc($image, 220, 160, 270, 270, $start, $end, $part < $filled ? $accent : $empty, IMG_ARC_PIE);
                imagesetthickness($image, 3);
                imagefilledarc($image, 220, 160, 270, 270, $start, $end, $ink, IMG_ARC_NOFILL | IMG_ARC_EDGED);
            }
        });
    }

    protected function angleImage(int $degrees): UploadedFile
    {
        return $this->drawImage("burchak-{$degrees}", function ($image, $ink, $accent) use ($degrees) {
            [$vx, $vy, $length] = [220, 250, 180];
            $endX = (int) round($vx + $length * cos(deg2rad($degrees)));
            $endY = (int) round($vy - $length * sin(deg2rad($degrees)));

            imagesetthickness($image, 4);
            imageline($image, $vx, $vy, $vx + $length, $vy, $ink);
            imageline($image, $vx, $vy, $endX, $endY, $ink);

            imagesetthickness($image, 3);

            if ($degrees === 90) {
                imagerectangle($image, $vx, $vy - 28, $vx + 28, $vy, $accent);
            } else {
                imagearc($image, $vx, $vy, 80, 80, 360 - $degrees, 360, $accent);
            }

            imagefilledellipse($image, $vx, $vy, 12, 12, $ink);
            imagestring($image, 5, $vx - 6, $vy + 12, 'O', $ink);
        });
    }

    protected function coordinateImage(int $pointX, int $pointY): UploadedFile
    {
        return $this->drawImage("koordinata-{$pointX}-{$pointY}", function ($image, $ink, $accent) use ($pointX, $pointY) {
            [$ox, $oy, $unit] = [220, 160, 22];
            $grid = imagecolorallocate($image, 226, 225, 235);

            for ($i = -6; $i <= 6; $i++) {
                imageline($image, $ox + $i * $unit, $oy - 6 * $unit, $ox + $i * $unit, $oy + 6 * $unit, $grid);
                imageline($image, $ox - 6 * $unit, $oy + $i * $unit, $ox + 6 * $unit, $oy + $i * $unit, $grid);
            }

            imagesetthickness($image, 2);
            imageline($image, $ox - 6 * $unit, $oy, $ox + 6 * $unit, $oy, $ink);
            imageline($image, $ox, $oy - 6 * $unit, $ox, $oy + 6 * $unit, $ink);
            imagestring($image, 4, $ox + 6 * $unit + 4, $oy - 8, 'x', $ink);
            imagestring($image, 4, $ox + 6, $oy - 6 * $unit - 4, 'y', $ink);

            foreach ([-5, -3, -1, 1, 3, 5] as $label) {
                imagestring($image, 2, $ox + $label * $unit - 4, $oy + 4, (string) $label, $ink);
                imagestring($image, 2, $ox - 16, $oy - $label * $unit - 6, (string) $label, $ink);
            }

            $px = $ox + $pointX * $unit;
            $py = $oy - $pointY * $unit;
            imagefilledellipse($image, $px, $py, 14, 14, $accent);
            imagestring($image, 5, $px + 9, $py - 20, 'A', $accent);
        });
    }

    /**
     * Ketma-ketlik: har bir katakda nechtadir nuqta, oxirgisida "?".
     *
     * @param  list<int>  $counts
     */
    protected function patternImage(array $counts): UploadedFile
    {
        return $this->drawImage('ketma-ketlik-'.implode('-', $counts), function ($image, $ink, $accent) use ($counts) {
            $boxSize = 76;
            $gap = 10;
            $top = 120;

            foreach ([...$counts, null] as $index => $count) {
                $left = 12 + $index * ($boxSize + $gap);
                imagesetthickness($image, 2);
                imagerectangle($image, $left, $top, $left + $boxSize, $top + $boxSize, $ink);

                if ($count === null) {
                    imagestring($image, 5, $left + $boxSize / 2 - 4, $top + $boxSize / 2 - 8, '?', $accent);

                    continue;
                }

                $columns = (int) ceil(sqrt($count));
                $spacing = ($boxSize - 12) / max($columns, 1);

                for ($dot = 0; $dot < $count; $dot++) {
                    $x = (int) round($left + 6 + $spacing * ($dot % $columns) + $spacing / 2);
                    $y = (int) round($top + 6 + $spacing * intdiv($dot, $columns) + $spacing / 2);
                    imagefilledellipse($image, $x, $y, 10, 10, $accent);
                }
            }
        });
    }

    protected function barChartImage(): UploadedFile
    {
        return $this->drawImage('diagramma', function ($image, $ink, $accent) {
            $values = ['Yan' => 20, 'Apr' => 70, 'Iyul' => 150, 'Okt' => 60];
            imageline($image, 50, 280, 400, 280, $ink);
            $x = 80;

            foreach ($values as $label => $value) {
                imagefilledrectangle($image, $x, 280 - $value * 1.5, $x + 50, 280, $accent);
                imagestring($image, 4, $x + 8, 285, $label, $ink);
                $x += 80;
            }
        });
    }

    /**
     * @param  list<string>  $lines
     */
    protected function codeImage(array $lines): UploadedFile
    {
        return $this->drawImage('kod-'.md5(implode('|', $lines)), function ($image, $ink, $accent) use ($lines) {
            imagefilledrectangle($image, 20, 20, 420, 300, imagecolorallocate($image, 30, 30, 46));
            $green = imagecolorallocate($image, 166, 227, 161);

            foreach ($lines as $index => $line) {
                imagestring($image, 5, 40, 50 + $index * 28, $line, $green);
            }
        });
    }

    /**
     * @param  callable(\GdImage, int, int): void  $draw
     */
    protected function drawImage(string $name, callable $draw): UploadedFile
    {
        $image = imagecreatetruecolor(440, 320);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
        $draw($image, imagecolorallocate($image, 23, 23, 29), imagecolorallocate($image, 108, 92, 231));

        ob_start();
        imagepng($image);
        $png = (string) ob_get_clean();
        imagedestroy($image);

        return new UploadedFile($this->temporaryFile('png', $png), "{$name}.png", 'image/png', null, true);
    }

    protected function temporaryFile(string $extension, string $contents): string
    {
        $path = tempnam(sys_get_temp_dir(), 'demo').'.'.$extension;
        file_put_contents($path, $contents);
        $this->temporaryFiles[] = $path;

        return $path;
    }

    /**
     * To'g'ri javob $correctIndex o'rniga qo'yiladi — javoblar har xil joyda bo'ladi.
     *
     * @param  list<string>  $wrongOptions
     * @return array{text: string, options: list<array{text: string}>, correct: int, image?: UploadedFile}
     */
    protected function mcq(string $text, string $correct, array $wrongOptions, int $correctIndex, ?UploadedFile $image = null): array
    {
        $options = $wrongOptions;
        array_splice($options, $correctIndex, 0, [$correct]);

        $question = [
            'text' => $text,
            'options' => array_map(fn (string $option) => ['text' => $option], $options),
            'correct' => $correctIndex,
        ];

        if ($image) {
            $question['image'] = $image;
        }

        return $question;
    }
}
