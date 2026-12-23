<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel;
use ZipArchive;

/**
 * Yuklangan Excel/Word fayllarni kutubxonaga (PhpSpreadsheet/PhpWord) berishdan
 * oldin tekshiradi. Kutubxonalarning o'zidagi XXE (ISO-2022 orqali XmlScanner'ni
 * chetlab o'tish), ODS DoS va zip-bomb kabi zaifliklardan versiyani
 * o'zgartirmasdan himoya qiladi.
 */
class SafeOfficeUpload
{
    /** Faqat shu kengaytmalar qabul qilinadi (ODS/CSV/HTML o'quvchilari ishlatilmaydi). */
    public const EXCEL_READER_TYPES = [
        'xlsx' => Excel::XLSX,
        'xls' => Excel::XLS,
    ];

    protected const ZIP_BASED_EXTENSIONS = ['xlsx', 'docx'];

    protected const MAX_ZIP_ENTRIES = 2000;

    protected const MAX_UNCOMPRESSED_BYTES = 100 * 1024 * 1024;

    /**
     * Fayl xavfsiz bo'lmasa ValidationException tashlaydi.
     *
     * @param  array<int, string>  $allowedExtensions
     *
     * @throws ValidationException
     */
    public static function ensureSafe(UploadedFile $file, string $field, array $allowedExtensions = ['xlsx', 'xls', 'docx']): void
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (! $file->isValid() || ! in_array($extension, $allowedExtensions, true)) {
            static::fail($field);
        }

        if (in_array($extension, static::ZIP_BASED_EXTENSIONS, true) && ! static::zipIsSafe((string) $file->getRealPath())) {
            static::fail($field);
        }
    }

    /**
     * Kengaytmaga mos aniq o'quvchi turi — PhpSpreadsheet faylning ichiga
     * qarab boshqa (masalan ODS) o'quvchini tanlab olmasligi uchun.
     */
    public static function excelReaderType(UploadedFile $file): string
    {
        return static::EXCEL_READER_TYPES[strtolower($file->getClientOriginalExtension())] ?? Excel::XLSX;
    }

    /**
     * Zip ichidagi XML qismlarda DOCTYPE/ENTITY, UTF-8 dan boshqa kodlash
     * (ISO-2022, UTF-16 va h.k.) va haddan tashqari katta hajm yo'qligini tekshiradi.
     */
    protected static function zipIsSafe(string $path): bool
    {
        $zip = new ZipArchive;

        if ($path === '' || $zip->open($path, ZipArchive::RDONLY) !== true) {
            return false;
        }

        try {
            if ($zip->numFiles === 0 || $zip->numFiles > static::MAX_ZIP_ENTRIES) {
                return false;
            }

            $totalBytes = 0;

            for ($index = 0; $index < $zip->numFiles; $index++) {
                $stat = $zip->statIndex($index);
                $totalBytes += (int) ($stat['size'] ?? 0);

                if ($stat === false || $totalBytes > static::MAX_UNCOMPRESSED_BYTES) {
                    return false;
                }

                if (! preg_match('/\.(xml|rels|vml)$/i', (string) $stat['name'])) {
                    continue;
                }

                $content = $zip->getFromIndex($index);

                if ($content === false || ! static::xmlIsSafe($content)) {
                    return false;
                }
            }

            return true;
        } finally {
            $zip->close();
        }
    }

    protected static function xmlIsSafe(string $xml): bool
    {
        if (! mb_check_encoding($xml, 'UTF-8') || str_contains($xml, "\0") || str_contains($xml, "\x1B")) {
            return false;
        }

        if (preg_match('/<\?xml[^>]*\bencoding\s*=\s*["\']([^"\']+)["\']/i', $xml, $matches)
            && ! in_array(strtolower($matches[1]), ['utf-8', 'utf8'], true)) {
            return false;
        }

        return stripos($xml, '<!DOCTYPE') === false && stripos($xml, '<!ENTITY') === false;
    }

    /**
     * @throws ValidationException
     */
    protected static function fail(string $field): never
    {
        throw ValidationException::withMessages([
            $field => "Fayl xavfsizlik tekshiruvidan o'tmadi. Faylni Excel yoki Word'da qayta saqlab, yana yuklang.",
        ]);
    }
}
