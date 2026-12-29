<?php

namespace App\Support;

use PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use ZipArchive;

/**
 * Word/Excel fayl ichidan olingan savol rasmi. Formadan yuklangan rasmdan farqli
 * ravishda diskda alohida fayl emas — TestQuestionImageService uni o'zi saqlaydi.
 */
class ImportedQuestionImage
{
    public const UNSUPPORTED_MESSAGE = 'rasm formati mos emas — rasmni JPG yoki PNG qilib qayta joylang.';

    /** Brauzerlar ko'rsata oladigan formatlar. */
    protected const EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    protected function __construct(
        public readonly string $contents,
        public readonly string $extension,
    ) {}

    /**
     * Mazmuni haqiqiy rasm bo'lmasa yoki brauzer ko'rsata olmaydigan formatda bo'lsa — null.
     */
    public static function fromContents(string $contents): ?self
    {
        $info = $contents === '' ? false : @getimagesizefromstring($contents);
        $extension = self::EXTENSIONS[$info['mime'] ?? ''] ?? null;

        return $extension === null ? null : new self($contents, $extension);
    }

    /**
     * Rasm faqat yuklangan faylning o'z ichidan o'qiladi: hujjatdagi tashqi havola
     * (URL yoki serverdagi boshqa fayl yo'li) qabul qilinmaydi.
     */
    public static function fromArchive(string $archivePath, string $source): ?self
    {
        $prefix = "zip://{$archivePath}#";

        if (! str_starts_with($source, $prefix)) {
            return null;
        }

        $zip = new ZipArchive;

        if ($zip->open($archivePath, ZipArchive::RDONLY) !== true) {
            return null;
        }

        try {
            return self::fromContents((string) $zip->getFromName(substr($source, strlen($prefix))));
        } finally {
            $zip->close();
        }
    }

    /**
     * Excel varag'idagi rasm: .xlsx'da arxiv ichida, eski .xls'da esa xotirada bo'ladi.
     */
    public static function fromDrawing(string $archivePath, BaseDrawing $drawing): ?self
    {
        if ($drawing instanceof Drawing) {
            return self::fromArchive($archivePath, $drawing->getPath());
        }

        if (! $drawing instanceof MemoryDrawing || $drawing->getImageResource() === null) {
            return null;
        }

        ob_start();
        imagepng($drawing->getImageResource());

        return self::fromContents((string) ob_get_clean());
    }
}
