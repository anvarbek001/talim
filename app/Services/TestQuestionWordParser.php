<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\ListItem;
use PhpOffice\PhpWord\Element\ListItemRun;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Text as WordText;
use PhpOffice\PhpWord\Element\TextBreak;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Style;
use PhpOffice\PhpWord\Style\Numbering;
use Throwable;

class TestQuestionWordParser
{
    /** Variant harflari tartibi: lotin va kirill (A–F / А–Е). */
    protected const OPTION_LETTERS = [
        'A' => 0, 'B' => 1, 'C' => 2, 'D' => 3, 'E' => 4, 'F' => 5,
        'А' => 0, 'Б' => 1, 'В' => 2, 'Г' => 3, 'Д' => 4, 'Е' => 5,
    ];

    protected const MAX_QUESTION_LENGTH = 2000;

    protected const MAX_OPTION_LENGTH = 255;

    /**
     * Parses a .docx file into the same questions[] shape the Excel parser produces.
     *
     * Supported layouts (one line = paragraph, Shift+Enter line, or table cell):
     *
     *   1. Savol matni?           <- "1." / "1)" or Word's automatic numbering
     *   (davomi — keyingi qatorlarda ham bo'lishi mumkin)
     *   A) Variant 1              <- "A)" / "a." / kirill "А)" or Word's automatic lettering
     *   B) Variant 2 *            <- "*" (oxirida yoki boshida) to'g'ri javobni bildiradi
     *   C) Variant 3   D) Variant 4   <- variantlar bir qatorda ham bo'lishi mumkin
     *
     * @return array<int, array{text: string, options: array<int, array{text: string}>, correct: int}>
     *
     * @throws ValidationException
     */
    public function parse(UploadedFile $file, string $field = 'questions_file'): array
    {
        try {
            $phpWord = IOFactory::load($file->getRealPath(), 'Word2007');
        } catch (Throwable) {
            throw ValidationException::withMessages([
                $field => "Word faylni o'qib bo'lmadi. Fayl .docx formatida ekanini tekshiring (eski .doc formatini Word'da \"Save as → .docx\" qilib saqlang).",
            ]);
        }

        $questions = [];
        $current = null;

        foreach ($this->lines($phpWord) as $line) {
            $text = $line['text'];
            $matches = [];

            if ($line['kind'] === 'question' || preg_match('/^(\d{1,3})\s*[.)]\s*(.+)$/u', $text, $matches)) {
                if ($current !== null) {
                    $questions[] = $current;
                }

                $current = [
                    'number' => isset($matches[1]) && $line['kind'] !== 'question' ? (int) $matches[1] : count($questions) + 1,
                    'text' => $line['kind'] === 'question' ? $text : trim($matches[2]),
                    'options' => [],
                ];

                continue;
            }

            if ($current === null) {
                continue;
            }

            if ($line['kind'] === 'option') {
                $current['options'][] = $text;

                continue;
            }

            $inlineOptions = $this->splitOptions($text);

            if ($inlineOptions !== null) {
                array_push($current['options'], ...$inlineOptions);

                continue;
            }

            // Variantlardan oldingi qo'shimcha qatorlar — savol matnining davomi.
            if ($current['options'] === []) {
                $current['text'] .= "\n".$text;
            }
        }

        if ($current !== null) {
            $questions[] = $current;
        }

        return $this->finalize($questions, $field);
    }

    /**
     * Qatorni variantlarga ajratadi: "A) 1   B) 2 *   C) 3". Qator variant belgisi bilan
     * boshlanmasa — null. Keyingi variant faqat navbatdagi harf bilan boshlansa ajratiladi
     * (shuning uchun variant matni ichidagi "a)" kabi belgilar buzilmaydi).
     *
     * @return list<string>|null
     */
    protected function splitOptions(string $line): ?array
    {
        $marker = '/(?<star>\*\s*)?(?<letter>[A-FА-Еa-fа-е])\s*[.)]\s*/u';

        if (! preg_match('/^\*?\s*[A-FА-Еa-fа-е]\s*[.)]\s*\S/u', $line)) {
            return null;
        }

        preg_match_all($marker, $line, $found, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        $starts = [];
        $expected = null;

        foreach ($found as $match) {
            // Keyingi variantlar oldidagi "*" — oldingi variantning oxiriga tegishli ("B) 2 *  C) 3").
            $hasLeadingStar = $starts === [] && trim((string) ($match['star'][0] ?? '')) !== '';
            $offset = $starts === [] ? $match[0][1] : $match['letter'][1];
            $letter = mb_strtoupper($match['letter'][0]);
            $index = self::OPTION_LETTERS[$letter] ?? null;
            $precededBySpace = $offset === 0 || preg_match('/[\s*]$/u', substr($line, 0, $offset));

            // Birinchi belgi qatorning boshida (istalgan harf), keyingilari — navbatdagi harflar.
            $isNext = $expected === null ? $offset === 0 : $index === $expected;

            if ($index !== null && $isNext && $precededBySpace) {
                $expected = $index;
                $starts[] = ['offset' => $offset, 'length' => $match[0][1] + strlen($match[0][0]) - $offset, 'star' => $hasLeadingStar];
                $expected++;
            }
        }

        if ($starts === [] || $starts[0]['offset'] !== 0) {
            return null;
        }

        $options = [];
        foreach ($starts as $i => $start) {
            $end = $starts[$i + 1]['offset'] ?? strlen($line);
            $body = trim(substr($line, $start['offset'] + $start['length'], $end - $start['offset'] - $start['length']));
            $options[] = ($start['star'] ? '* ' : '').$body;
        }

        return $options;
    }

    /**
     * @param  list<array{number: int, text: string, options: list<string>}>  $questions
     * @return array<int, array{text: string, options: array<int, array{text: string}>, correct: int}>
     *
     * @throws ValidationException
     */
    protected function finalize(array $questions, string $field): array
    {
        $result = [];
        $problems = [];

        foreach ($questions as $question) {
            $options = [];
            $correct = [];

            foreach ($question['options'] as $optionText) {
                $isCorrect = (bool) preg_match('/^\*|\*$/u', trim($optionText));
                $cleanText = trim(trim($optionText), "* \t");

                if ($cleanText === '') {
                    continue;
                }

                if ($isCorrect) {
                    $correct[] = count($options);
                }

                $options[] = ['text' => $cleanText];
            }

            $text = trim($question['text']);
            $label = $question['number'].'-savol';

            // Variantlari yetarli bo'lmagan bo'laklar (sarlavha, izoh va h.k.) tashlab yuboriladi.
            if ($text === '' || count($options) < 2) {
                continue;
            }

            if (count($correct) !== 1) {
                $problems[] = $correct === []
                    ? "{$label}: to'g'ri javob belgilanmagan — to'g'ri variant oxiriga * qo'ying."
                    : "{$label}: bir nechta variant * bilan belgilangan — faqat bittasini qoldiring.";

                continue;
            }

            if (mb_strlen($text) > self::MAX_QUESTION_LENGTH) {
                $problems[] = "{$label}: savol matni juda uzun (ko'pi bilan ".self::MAX_QUESTION_LENGTH.' belgi).';
            }

            if (count($options) > 6) {
                $problems[] = "{$label}: ko'pi bilan 6 ta variant bo'lishi mumkin.";
            }

            foreach ($options as $option) {
                if (mb_strlen($option['text']) > self::MAX_OPTION_LENGTH) {
                    $problems[] = "{$label}: variant juda uzun (ko'pi bilan ".self::MAX_OPTION_LENGTH.' belgi).';
                    break;
                }
            }

            $result[] = ['text' => $text, 'options' => $options, 'correct' => $correct[0]];
        }

        if ($problems !== []) {
            throw ValidationException::withMessages([$field => $this->summarize($problems)]);
        }

        return $result;
    }

    /**
     * @param  list<string>  $problems
     */
    protected function summarize(array $problems): string
    {
        $shown = array_slice($problems, 0, 5);
        $rest = count($problems) - count($shown);

        return 'Faylda xatolar bor: '.implode(' ', $shown).($rest > 0 ? " Yana {$rest} ta xato bor." : '');
    }

    /**
     * Hujjatdagi barcha qatorlar. "kind": Word avto-raqamlangan ro'yxat elementi bo'lsa —
     * 'question' (1. 2. 3.) yoki 'option' (A) B) yoki ichki daraja), aks holda null.
     *
     * @return list<array{text: string, kind: 'question'|'option'|null}>
     */
    protected function lines(PhpWord $phpWord): array
    {
        $lines = [];

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->collect($element, $lines);
            }
        }

        return $lines;
    }

    /**
     * @param  list<array{text: string, kind: 'question'|'option'|null}>  $lines
     */
    protected function collect(mixed $element, array &$lines): void
    {
        if ($element instanceof Table) {
            foreach ($element->getRows() as $row) {
                foreach ($row->getCells() as $cell) {
                    foreach ($cell->getElements() as $child) {
                        $this->collect($child, $lines);
                    }
                }
            }

            return;
        }

        $kind = $this->listKind($element);
        $parts = preg_split('/\n/u', $this->elementText($element)) ?: [];

        foreach ($parts as $index => $part) {
            $text = trim(preg_replace('/[\h]+/u', ' ', $part));

            if ($text !== '') {
                // Avto-raqam faqat paragrafning birinchi qatoriga tegishli.
                $lines[] = ['text' => $text, 'kind' => $index === 0 ? $kind : null];
            }
        }
    }

    /**
     * @return 'question'|'option'|null
     */
    protected function listKind(mixed $element): ?string
    {
        if (! $element instanceof ListItemRun && ! $element instanceof ListItem) {
            return null;
        }

        $depth = (int) $element->getDepth();
        $format = $this->listFormat($element, $depth);

        return match (true) {
            in_array($format, ['upperLetter', 'lowerLetter', 'russianUpper', 'russianLower'], true) => 'option',
            $format === 'decimal' => $depth === 0 ? 'question' : 'option',
            default => $depth === 0 ? 'question' : 'option',
        };
    }

    protected function listFormat(ListItemRun|ListItem $element, int $depth): ?string
    {
        try {
            $styleName = $element->getStyle()?->getNumStyle();
            $numbering = $styleName ? Style::getStyle($styleName) : null;

            if ($numbering instanceof Numbering) {
                foreach ($numbering->getLevels() as $level) {
                    if ((int) $level->getLevel() === $depth) {
                        return $level->getFormat();
                    }
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    protected function elementText(mixed $element): string
    {
        if ($element instanceof TextBreak) {
            return "\n";
        }

        if ($element instanceof WordText) {
            // PhpWord's writer HTML-escapes text runs (e.g. ' -> &#039;) even
            // though OOXML text nodes don't require it, so undo that on read.
            return html_entity_decode((string) $element->getText(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if ($element instanceof ListItem) {
            return $this->elementText($element->getTextObject());
        }

        if ($element instanceof AbstractContainer) {
            $parts = [];
            foreach ($element->getElements() as $child) {
                $parts[] = $this->elementText($child);
            }

            return implode('', $parts);
        }

        return '';
    }
}
