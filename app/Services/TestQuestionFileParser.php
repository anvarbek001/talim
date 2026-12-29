<?php

namespace App\Services;

use App\Support\ImportedQuestionImage;
use App\Support\SafeOfficeUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class TestQuestionFileParser
{
    public function __construct(
        protected TestQuestionExcelParser $excelParser,
        protected TestQuestionWordParser $wordParser,
    ) {}

    /**
     * Picks the Excel or Word parser based on the uploaded file's extension.
     *
     * @return array<int, array{text: string, options: array<int, array{text: string}>, correct: int, image?: ImportedQuestionImage}>
     *
     * @throws ValidationException
     */
    public function parse(UploadedFile $file, string $field = 'questions_file'): array
    {
        SafeOfficeUpload::ensureSafe($file, $field);

        return $this->isWord($file)
            ? $this->wordParser->parse($file, $field)
            : $this->excelParser->parse($file, $field);
    }

    protected function isWord(UploadedFile $file): bool
    {
        return strtolower($file->getClientOriginalExtension()) === 'docx';
    }
}
