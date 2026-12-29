<?php

namespace App\Services;

use App\Support\ImportedQuestionImage;
use App\Support\SafeOfficeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class TestQuestionExcelParser
{
    protected const MAX_QUESTION_LENGTH = 2000;

    protected const MAX_OPTION_LENGTH = 255;

    /** To'g'ri javob harf bilan yozilganda: lotin va kirill (A–F / А–Е). */
    protected const OPTION_LETTERS = [
        'A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5, 'F' => 6,
        'А' => 1, 'Б' => 2, 'В' => 3, 'Г' => 4, 'Д' => 5, 'Е' => 6,
    ];

    /**
     * Parse an uploaded xlsx/xls file into the questions[] array shape
     * consumed by TopicTestService/DtmTestService/SertifikatTestService.
     *
     * Template columns: savol | variant_1 | variant_2 | variant_3 | variant_4 | togri_variant
     * (variant_5/variant_6 ustunlari ham qo'shilishi mumkin; sarlavha qatori bo'lmasa —
     * ustunlar shablondagi tartibda deb olinadi). To'g'ri javob: raqam (2), harf (B) yoki
     * variantning o'zi. Savol qatoriga joylangan rasm shu savolga biriktiriladi.
     *
     * @return array<int, array{text: string, options: array<int, array{text: string}>, correct: int, image?: ImportedQuestionImage}>
     *
     * @throws ValidationException
     */
    public function parse(UploadedFile $file, string $field = 'questions_file'): array
    {
        try {
            $rows = (Excel::toCollection(null, $file, null, SafeOfficeUpload::excelReaderType($file))->first() ?? collect())->map(fn ($row) => $row->toArray())->values()->all();
            $drawings = $this->drawings($file);
        } catch (Throwable) {
            throw ValidationException::withMessages([
                $field => "Excel faylni o'qib bo'lmadi. Fayl .xlsx yoki .xls formatida ekanini tekshiring.",
            ]);
        }

        $columns = $this->columns($rows[0] ?? []);
        $firstDataRow = $columns['has_header'] ? 1 : 0;

        $questions = [];
        $problems = [];

        foreach (array_slice($rows, $firstDataRow, null, true) as $index => $row) {
            $rowNumber = $index + 1;
            $parsed = $this->parseRow($row, $columns, $rowNumber, $problems);

            if ($parsed !== null) {
                $questions[$rowNumber] = $parsed;
            }
        }

        if ($problems === []) {
            $this->attachImages($questions, $drawings, $columns, $firstDataRow, $problems);
        }

        if ($problems !== []) {
            $shown = array_slice($problems, 0, 5);
            $rest = count($problems) - count($shown);

            throw ValidationException::withMessages([
                $field => 'Faylda xatolar bor: '.implode(' ', $shown).($rest > 0 ? " Yana {$rest} ta xato bor." : ''),
            ]);
        }

        return array_values($questions);
    }

    /**
     * Birinchi varaqdagi rasmlar va ular turgan katak (chap yuqori burchagi).
     *
     * @return list<array{row: int, column: int, image: ?ImportedQuestionImage}>
     */
    protected function drawings(UploadedFile $file): array
    {
        $path = (string) $file->getRealPath();
        $reader = IOFactory::createReader(SafeOfficeUpload::excelReaderType($file));
        $reader->setAllowExternalImages(false);
        $spreadsheet = $reader->load($path);
        $drawings = [];

        foreach ($spreadsheet->getSheet(0)->getDrawingCollection() as $drawing) {
            [$column, $row] = Coordinate::indexesFromString($drawing->getCoordinates());
            $drawings[] = ['row' => $row, 'column' => $column - 1, 'image' => ImportedQuestionImage::fromDrawing($path, $drawing)];
        }

        $spreadsheet->disconnectWorksheets();

        return $drawings;
    }

    /**
     * Rasmlarni qatoridagi savolga biriktiradi. Biriktirib bo'lmagan rasm jimgina
     * yo'qolmaydi — o'qituvchiga xato sifatida ko'rsatiladi.
     *
     * @param  array<int, array<string, mixed>>  $questions  Kaliti — Excel qatori raqami.
     * @param  list<array{row: int, column: int, image: ?ImportedQuestionImage}>  $drawings
     * @param  array{has_header: bool, question: int, options: list<int>, correct: int}  $columns
     * @param  list<string>  $problems
     */
    protected function attachImages(array &$questions, array $drawings, array $columns, int $firstDataRow, array &$problems): void
    {
        foreach ($drawings as $drawing) {
            $row = $drawing['row'];

            // Sarlavha qatoridagi rasm — savolga aloqasi yo'q (masalan, logotip).
            if ($row <= $firstDataRow) {
                continue;
            }

            $problem = match (true) {
                ! isset($questions[$row]) => 'rasm savolsiz qatorda turibdi — uni savol qatoriga suring.',
                in_array($drawing['column'], $columns['options'], true) => "rasm variant ustunida turibdi — rasm faqat savolga qo'shiladi, uni savol ustuniga suring.",
                isset($questions[$row]['image']) => "bitta savolga faqat bitta rasm qo'shish mumkin.",
                $drawing['image'] === null => ImportedQuestionImage::UNSUPPORTED_MESSAGE,
                default => null,
            };

            if ($problem !== null) {
                $problems[] = "{$row}-qator: {$problem}";

                continue;
            }

            $questions[$row]['image'] = $drawing['image'];
        }
    }

    /**
     * Sarlavha qatori bo'lsa — ustunlarni nomi bo'yicha topadi, aks holda shablon tartibi.
     *
     * @param  array<int, mixed>  $firstRow
     * @return array{has_header: bool, question: int, options: list<int>, correct: int}
     */
    protected function columns(array $firstRow): array
    {
        $default = ['has_header' => false, 'question' => 0, 'options' => [1, 2, 3, 4], 'correct' => 5];
        $names = array_map(fn ($cell) => $this->normalizeHeader((string) $cell), $firstRow);

        $question = null;
        $options = [];
        $correct = null;

        foreach ($names as $index => $name) {
            if ($name === '') {
                continue;
            }
            if (preg_match('/^(variant|option|javob_?varianti)/', $name)) {
                $options[] = $index;
            } elseif (preg_match('/^(togri|to_?g_?ri|javob|correct|answer)/', $name)) {
                $correct = $index;
            } elseif (preg_match('/^(savol|question|savollar)/', $name)) {
                $question = $index;
            }
        }

        if ($question === null || count($options) < 2) {
            // Shablon sarlavhasi topilmadi. Birinchi qatordagi "to'g'ri javob" katagi
            // raqam/harf bo'lmasa — bu baribir sarlavha (masalan, nomlari o'zgartirilgan).
            $looksLikeHeader = ($names[0] ?? '') !== '' && ! $this->isAnswerValue($firstRow[5] ?? null) && trim((string) ($firstRow[5] ?? '')) !== '';

            return ['has_header' => $looksLikeHeader] + $default;
        }

        return ['has_header' => true, 'question' => $question, 'options' => $options, 'correct' => $correct ?? max($options) + 1];
    }

    /**
     * @param  array<int, mixed>  $row
     * @param  array{has_header: bool, question: int, options: list<int>, correct: int}  $columns
     * @param  list<string>  $problems
     * @return array{text: string, options: array<int, array{text: string}>, correct: int}|null
     */
    protected function parseRow(array $row, array $columns, int $rowNumber, array &$problems): ?array
    {
        $questionText = $this->cellText($row[$columns['question']] ?? null);

        if ($questionText === '') {
            return null;
        }

        $options = [];
        foreach ($columns['options'] as $position => $column) {
            $text = $this->cellText($row[$column] ?? null);

            if ($text !== '') {
                $options[] = ['text' => $text, 'position' => $position + 1];
            }
        }

        // Variantlari yetarli bo'lmagan qatorlar (izoh, bo'sh qator va h.k.) tashlab yuboriladi.
        if (count($options) < 2) {
            return null;
        }

        $label = "{$rowNumber}-qator";
        $answer = $this->cellText($row[$columns['correct']] ?? null);
        $correctIndex = $this->resolveCorrect($answer, $options);

        if ($correctIndex === null) {
            $problems[] = $answer === ''
                ? "{$label}: to'g'ri javob ko'rsatilmagan (togri_variant ustuniga variant raqamini yozing, masalan 2)."
                : "{$label}: to'g'ri javob \"{$answer}\" variantlarga mos kelmadi.";

            return null;
        }

        if (mb_strlen($questionText) > self::MAX_QUESTION_LENGTH) {
            $problems[] = "{$label}: savol matni juda uzun (ko'pi bilan ".self::MAX_QUESTION_LENGTH.' belgi).';
        }

        foreach ($options as $option) {
            if (mb_strlen($option['text']) > self::MAX_OPTION_LENGTH) {
                $problems[] = "{$label}: variant juda uzun (ko'pi bilan ".self::MAX_OPTION_LENGTH.' belgi).';
                break;
            }
        }

        return [
            'text' => $questionText,
            'options' => array_map(fn (array $option) => ['text' => $option['text']], $options),
            'correct' => $correctIndex,
        ];
    }

    /**
     * To'g'ri javob: variant raqami (1–6), harfi (A–F, А–Е) yoki variant matnining o'zi.
     *
     * @param  list<array{text: string, position: int}>  $options
     */
    protected function resolveCorrect(string $answer, array $options): ?int
    {
        if ($answer === '') {
            return null;
        }

        $position = match (true) {
            preg_match('/^\d+(\.0+)?$/', $answer) === 1 => (int) $answer,
            isset(self::OPTION_LETTERS[mb_strtoupper(trim($answer, ' .)'))]) => self::OPTION_LETTERS[mb_strtoupper(trim($answer, ' .)'))],
            default => null,
        };

        foreach ($options as $index => $option) {
            if ($position !== null ? $option['position'] === $position : mb_strtolower($option['text']) === mb_strtolower($answer)) {
                return $index;
            }
        }

        return null;
    }

    protected function isAnswerValue(mixed $value): bool
    {
        $text = trim((string) $value);

        return $text === '' || preg_match('/^\d+(\.0+)?$/', $text) === 1 || isset(self::OPTION_LETTERS[mb_strtoupper(trim($text, ' .)'))]);
    }

    protected function cellText(mixed $value): string
    {
        if (is_float($value) && floor($value) === $value && abs($value) < 1e15) {
            $value = (string) (int) $value;
        }

        return trim(preg_replace('/[\h]+/u', ' ', (string) $value));
    }

    protected function normalizeHeader(string $header): string
    {
        $header = mb_strtolower(trim($header));
        $header = str_replace(["'", '’', 'ʻ', 'ʼ', '`', '‘'], '', $header);

        return trim((string) preg_replace('/[^a-z0-9]+/', '_', $header), '_');
    }
}
