<?php

use App\Models\DtmTest;
use App\Models\Grade;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\TestQuestionFileParser;
use App\Support\ImportedQuestionImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

function importPicture(int $width = 40): string
{
    return UploadedFile::fake()->image("rasm{$width}.png", $width, 30)->getContent();
}

function importPicturePath(int $width = 40): string
{
    $path = tempnam(sys_get_temp_dir(), 'img').'.png';
    file_put_contents($path, importPicture($width));

    return $path;
}

function wordWithImages(callable $build): UploadedFile
{
    $phpWord = new PhpWord;
    $build($phpWord->addSection());
    $path = tempnam(sys_get_temp_dir(), 'word-img').'.docx';
    IOFactory::createWriter($phpWord, 'Word2007')->save($path);

    return new UploadedFile($path, 'savollar.docx', null, null, true);
}

/**
 * @param  array<string, int>  $images  Katak => rasm eni.
 */
function excelWithImages(array $images, string $extension = 'xlsx'): UploadedFile
{
    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray([
        ['savol', 'variant_1', 'variant_2', 'variant_3', 'variant_4', 'togri_variant'],
        ['Birinchi savol?', 'a1', 'b1', 'c1', 'd1', 1],
        ['Ikkinchi savol?', 'a2', 'b2', 'c2', 'd2', 2],
    ]);

    foreach ($images as $cell => $width) {
        if ($extension === 'xls') {
            $drawing = new MemoryDrawing;
            $drawing->setImageResource(imagecreatetruecolor($width, 30));
        } else {
            $drawing = new Drawing;
            $drawing->setPath(importPicturePath($width));
        }
        $drawing->setCoordinates($cell)->setWorksheet($sheet);
    }

    $path = tempnam(sys_get_temp_dir(), 'excel-img').'.'.$extension;
    PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, ucfirst($extension))->save($path);

    return new UploadedFile($path, 'savollar.'.$extension, null, null, true);
}

function importedWidth(array $question): ?int
{
    return isset($question['image']) ? getimagesizefromstring($question['image']->contents)[0] : null;
}

test('word images are attached to the question they stand under or beside', function () {
    $questions = app(TestQuestionFileParser::class)->parse(wordWithImages(function ($section) {
        $section->addImage(importPicturePath(10)); // savollardan oldingi logotip
        $section->addText('1. Ostida rasm bor?');
        $section->addImage(importPicturePath(41));
        $section->addText('A) Ha *');
        $section->addText("B) Yo'q");
        $section->addText('2. Rasmsiz savol?');
        $section->addText('A) Ha *');
        $section->addText("B) Yo'q");
        $run = $section->addTextRun();
        $run->addText('3. Yonida rasm bor? ');
        $run->addImage(importPicturePath(43));
        $section->addText('A) Ha');
        $section->addText("B) Yo'q *");
        $run = $section->addTextRun();
        $run->addText('4. ');
        $run->addImage(importPicturePath(44));
        $section->addText('Rasmda nima tasvirlangan?');
        $section->addText('A) Kub * B) Shar');
    }));

    expect(array_map(importedWidth(...), $questions))->toBe([41, null, 43, 44])
        ->and($questions[3]['text'])->toBe('Rasmda nima tasvirlangan?');
});

test('a word image that cannot be attached is reported instead of being lost', function (callable $build, string $message) {
    expect(fn () => app(TestQuestionFileParser::class)->parse(wordWithImages($build)))
        ->toThrow(ValidationException::class, $message);
})->with([
    'variantda' => [function ($section) {
        $section->addText('1. Qaysi biri kub?');
        $run = $section->addTextRun();
        $run->addText('A) ');
        $run->addImage(importPicturePath());
        $section->addText('B) Shar *');
    }, 'rasm variantda'],
    'variantlardan keyin' => [function ($section) {
        $section->addText('1. Qaysi biri kub?');
        $section->addText('A) Kub * B) Shar');
        $section->addImage(importPicturePath());
    }, 'variantlardan keyin'],
    'ikkita rasm' => [function ($section) {
        $section->addText('1. Qaysi biri kub?');
        $section->addImage(importPicturePath());
        $section->addImage(importPicturePath(50));
        $section->addText('A) Kub * B) Shar');
    }, 'faqat bitta rasm'],
]);

test('excel images are attached to the question of their row', function (string $extension) {
    $questions = app(TestQuestionFileParser::class)->parse(excelWithImages(['A1' => 10, 'A3' => 52], $extension));

    expect(array_map(importedWidth(...), $questions))->toBe([null, 52]);
})->with(['xlsx', 'xls']);

test('an excel image that cannot be attached is reported', function (string $cell, string $message) {
    expect(fn () => app(TestQuestionFileParser::class)->parse(excelWithImages([$cell => 40])))
        ->toThrow(ValidationException::class, $message);
})->with([['A9', 'savolsiz qatorda'], ['C2', 'variant ustunida']]);

test('imported images are read only from inside the uploaded file', function () {
    $archive = excelWithImages(['A2' => 40])->getRealPath();

    expect(ImportedQuestionImage::fromArchive($archive, importPicturePath()))->toBeNull()
        ->and(ImportedQuestionImage::fromArchive($archive, 'https://example.com/a.png'))->toBeNull()
        ->and(ImportedQuestionImage::fromContents('<svg></svg>'))->toBeNull();
});

test('an image from a word file reaches the saved test and opens in the browser', function () {
    Storage::fake('public');
    $teacher = User::factory()->teacher()->create();
    $science = new Science(['title' => 'Geometriya', 'icon' => 'bi-triangle']);
    $science->color = '#000000';
    $science->save();
    $grade = Grade::create(['title' => '7-sinf']);
    $owner = ['user_id' => $teacher->id, 'science_id' => $science->id, 'grade_id' => $grade->id, 'description' => 'Tavsif'];
    $section = Section::create($owner + ['title' => 'Shakllar']);
    $topic = Topic::create($owner + ['section_id' => $section->id, 'title' => 'Kub']);

    $this->actingAs($teacher)->post(route('topic-tests.store'), [
        'science_id' => $science->id, 'grade_id' => $grade->id, 'section_id' => $section->id, 'topic_id' => $topic->id,
        'title' => 'Rasmli Word test', 'duration_minutes' => 15,
        'questions_file' => wordWithImages(function ($section) {
            $section->addText('1. Rasmda nima?');
            $section->addImage(importPicturePath());
            $section->addText('A) Kub * B) Shar');
        }),
    ])->assertSessionHasNoErrors();

    $question = TopicTest::sole()->questions()->sole();

    $this->get($question->imageUrl())->assertSuccessful()->assertHeader('Content-Type', 'image/png');
});

test('images from dtm block files are kept', function () {
    Storage::fake('public');
    $teacher = User::factory()->teacher()->create();
    $sciences = collect([...array_values(DtmTest::MANDATORY_SUBJECTS), 'Fizika', 'Kimyo'])->map(function (string $title) {
        $science = new Science(['title' => $title, 'icon' => 'bi-book']);
        $science->color = '#000000';
        $science->save();

        return $science;
    });
    $file = fn (int $count, bool $withImage = false) => wordWithImages(function ($section) use ($count, $withImage) {
        foreach (range(1, $count) as $number) {
            $section->addText("{$number}. Savol matni {$number}?");
            if ($withImage && $number === 1) {
                $section->addImage(importPicturePath());
            }
            $section->addText('A) Ha * B) Yoq');
        }
    });

    $this->actingAs($teacher)->post(route('dtm-tests.store'), [
        'block1_science_id' => $sciences[3]->id, 'block2_science_id' => $sciences[4]->id,
        'title' => 'Rasmli DTM', 'duration_minutes' => 180, 'price' => 0,
        'block1_questions_file' => $file(30, true),
        'block2_questions_file' => $file(30),
        'block3_ona_tili_questions_file' => $file(10),
        'block3_matematika_questions_file' => $file(10, true),
        'block3_tarix_questions_file' => $file(10),
    ])->assertSessionHasNoErrors();

    $images = DtmTest::sole()->questions()->whereNotNull('image')->pluck('image');

    expect($images)->toHaveCount(2);
    Storage::disk('public')->assertExists($images->all());
});
