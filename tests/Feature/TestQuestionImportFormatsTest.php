<?php

use App\Models\TopicTest;
use App\Models\User;
use App\Services\TestQuestionExcelParser;
use App\Services\TestQuestionWordParser;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

/**
 * @param  callable(Section, PhpWord): void  $build
 */
function wordUploadFrom(callable $build): UploadedFile
{
    $phpWord = new PhpWord;
    $build($phpWord->addSection(), $phpWord);

    $path = tempnam(sys_get_temp_dir(), 'word-fmt').'.docx';
    IOFactory::createWriter($phpWord, 'Word2007')->save($path);

    // PhpWord yozuvchisi Shift+Enter'ni <w:r> tashqarisiga yozadi; Word esa run ichiga qo'yadi.
    $zip = new ZipArchive;
    $zip->open($path);
    $zip->addFromString('word/document.xml', str_replace('<w:br/>', '<w:r><w:br/></w:r>', $zip->getFromName('word/document.xml')));
    $zip->close();

    return new UploadedFile($path, 'savollar.docx', null, null, true);
}

/**
 * @param  list<list<mixed>>  $rows
 */
function excelUploadFrom(array $rows): UploadedFile
{
    $spreadsheet = new Spreadsheet;
    $spreadsheet->getActiveSheet()->fromArray($rows, null, 'A1', true);

    $path = tempnam(sys_get_temp_dir(), 'excel-fmt').'.xlsx';
    (new Xlsx($spreadsheet))->save($path);

    return new UploadedFile($path, 'savollar.xlsx', null, null, true);
}

function excelHeader(): array
{
    return ['savol', 'variant_1', 'variant_2', 'variant_3', 'variant_4', 'togri_variant'];
}

function parseWord(callable $build): array
{
    return app(TestQuestionWordParser::class)->parse(wordUploadFrom($build));
}

function parseExcel(array $rows): array
{
    return app(TestQuestionExcelParser::class)->parse(excelUploadFrom($rows));
}

test('word parser reads automatically numbered lists', function () {
    $questions = parseWord(function ($section, PhpWord $phpWord) {
        $phpWord->addNumberingStyle('savollar', ['type' => 'multilevel', 'levels' => [
            ['format' => 'decimal', 'text' => '%1.'],
            ['format' => 'upperLetter', 'text' => '%2)'],
        ]]);
        $section->addListItem('Avto raqamli savol?', 0, null, 'savollar');
        $section->addListItem('Birinchi', 1, null, 'savollar');
        $section->addListItem('Ikkinchi *', 1, null, 'savollar');
    });

    expect($questions)->toHaveCount(1)
        ->and($questions[0]['text'])->toBe('Avto raqamli savol?')
        ->and($questions[0]['options'])->toHaveCount(2)
        ->and($questions[0]['correct'])->toBe(1);
});

test('word parser reads cyrillic and lowercase option letters with a leading star', function () {
    $questions = parseWord(function ($section) {
        $section->addText('1. Kirill variantli savol?');
        $section->addText('А) Бир');
        $section->addText('Б) Икки *');
        $section->addText('В) Уч');
        $section->addText('2) Kichik harfli?');
        $section->addText('a) bir');
        $section->addText('*b) ikki');
    });

    expect($questions)->toHaveCount(2)
        ->and($questions[0]['options'])->toHaveCount(3)
        ->and($questions[0]['correct'])->toBe(1)
        ->and($questions[1]['options'][1]['text'])->toBe('ikki')
        ->and($questions[1]['correct'])->toBe(1);
});

test('word parser splits options written on one line', function () {
    $questions = parseWord(function ($section) {
        $section->addText('1. Bir qatordagi variantlar?');
        $section->addText('A) 1   B) 2 *   C) 3   D) 4');
    });

    expect($questions[0]['options'])->toBe([['text' => '1'], ['text' => '2'], ['text' => '3'], ['text' => '4']])
        ->and($questions[0]['correct'])->toBe(1);
});

test('word parser reads shift enter line breaks and tables', function () {
    $questions = parseWord(function ($section) {
        $run = $section->addTextRun();
        $run->addText('1. Qator tashlangan savol?');
        $run->addTextBreak();
        $run->addText('A) Bir');
        $run->addTextBreak();
        $run->addText('B) Ikki *');

        $table = $section->addTable();
        $table->addRow();
        $table->addCell()->addText('2. Jadvaldagi savol?');
        $table->addRow();
        $table->addCell()->addText('A) Bir *');
        $table->addRow();
        $table->addCell()->addText('B) Ikki');
    });

    expect($questions)->toHaveCount(2)
        ->and($questions[0]['text'])->toBe('Qator tashlangan savol?')
        ->and($questions[0]['correct'])->toBe(1)
        ->and($questions[1]['text'])->toBe('Jadvaldagi savol?')
        ->and($questions[1]['correct'])->toBe(0);
});

test('word parser keeps multi line question text', function () {
    $questions = parseWord(function ($section) {
        $section->addText('1. Matnni o\'qing:');
        $section->addText('Navoiy Hirotda tug\'ilgan.');
        $section->addText('Shoir qayerda tug\'ilgan?');
        $section->addText('A) Hirot *');
        $section->addText('B) Samarqand');
    });

    expect($questions[0]['text'])->toBe("Matnni o'qing:\nNavoiy Hirotda tug'ilgan.\nShoir qayerda tug'ilgan?")
        ->and($questions[0]['correct'])->toBe(0);
});

test('word parser rejects questions without a correct answer or with several', function (array $options, string $message) {
    parseWord(function ($section) use ($options) {
        $section->addText('1. Savol?');
        foreach ($options as $option) {
            $section->addText($option);
        }
    });
})->with([
    'no star' => [['A) Bir', 'B) Ikki'], "1-savol: to'g'ri javob belgilanmagan"],
    'two stars' => [['A) Bir *', 'B) Ikki *'], '1-savol: bir nechta variant'],
])->throws(ValidationException::class);

test('excel parser accepts the correct answer as a letter or as option text', function () {
    $questions = parseExcel([
        excelHeader(),
        ['Harf bilan?', 'bir', 'ikki', 'uch', 'to\'rt', 'B'],
        ['Kirill harf?', 'bir', 'ikki', 'uch', '', 'В'],
        ['Matn bilan?', 'Toshkent', 'Samarqand', '', '', 'samarqand'],
    ]);

    expect(array_column($questions, 'correct'))->toBe([1, 2, 1]);
});

test('excel parser keeps the first row when the file has no header', function () {
    $questions = parseExcel([
        ['Birinchi savol?', 'bir', 'ikki', '', '', 2],
        ['Ikkinchi savol?', 'bir', 'ikki', '', '', 1],
    ]);

    expect($questions)->toHaveCount(2)
        ->and($questions[0]['text'])->toBe('Birinchi savol?')
        ->and($questions[0]['correct'])->toBe(1);
});

test('excel parser maps columns by header names and supports more variants', function () {
    $questions = parseExcel([
        ['savol', 'variant_1', 'variant_2', 'variant_3', 'variant_4', 'variant_5', 'togri_variant'],
        ['Besh variantli?', '1', '2', '3', '4', '5', 5],
    ]);

    expect($questions[0]['options'])->toHaveCount(5)
        ->and($questions[0]['correct'])->toBe(4);
});

test('excel parser reports rows with a missing or invalid correct answer', function (array $row, string $message) {
    try {
        parseExcel([excelHeader(), $row]);
        $this->fail('ValidationException kutilgan edi.');
    } catch (ValidationException $exception) {
        expect($exception->errors()['questions_file'][0])->toContain($message);
    }
})->with([
    'empty answer' => [['Savol?', 'bir', 'ikki', '', '', ''], "2-qator: to'g'ri javob ko'rsatilmagan"],
    'answer points to an empty option' => [['Savol?', 'bir', 'ikki', '', '', 4], '2-qator: to\'g\'ri javob "4"'],
    'unknown text' => [['Savol?', 'bir', 'ikki', '', '', 'uch'], 'variantlarga mos kelmadi'],
]);

test('a broken file upload shows the problem instead of saving wrong answers', function () {
    $user = User::factory()->teacher()->create();
    $topic = makeExcelImportTopic($user);

    $response = $this->actingAs($user)->post(route('topic-tests.store'), [
        'science_id' => $topic->science_id,
        'grade_id' => $topic->grade_id,
        'section_id' => $topic->section_id,
        'topic_id' => $topic->id,
        'title' => 'Xato fayl',
        'duration_minutes' => 20,
        'questions_file' => excelUploadFrom([excelHeader(), ['Savol?', 'bir', 'ikki', '', '', '']]),
    ]);

    $response->assertSessionHasErrors('questions_file');
    expect(TopicTest::count())->toBe(0);
});
