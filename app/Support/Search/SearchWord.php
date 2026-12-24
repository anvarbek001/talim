<?php

namespace App\Support\Search;

use Illuminate\Support\Str;

/**
 * Qidiruv uchun matnni so'zlarga ajratish va so'zlarni solishtirish.
 *
 * Kirill va lotin yozuvi, apostroflar (o', oʻ, o’) hamda x/h farqi bir
 * ko'rinishga keltiriladi: "Физика" ham, "fizika" ham bitta so'z.
 */
class SearchWord
{
    public const MAX_LENGTH = 40;

    protected const CYRILLIC = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'j', 'з' => 'z',
        'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 's', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh',
        'ъ' => '', 'ы' => 'i', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya', 'ў' => 'o', 'қ' => 'q', 'ғ' => 'g', 'ҳ' => 'h',
    ];

    /**
     * Matndagi takrorlanmas so'zlar, faqat a–z va 0–9 belgilarida.
     *
     * @return list<string>
     */
    public static function split(?string $text): array
    {
        $text = strtr(mb_strtolower((string) $text), self::CYRILLIC);
        $text = (string) preg_replace("/['’‘ʻʼ`´]/u", '', $text);
        $text = str_replace('x', 'h', strtolower(Str::ascii($text)));

        return collect(preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn (string $word): string => substr($word, 0, self::MAX_LENGTH))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * So'z aynan, boshidan yoki o'rtasidan mos kelsa ball, aks holda 0.
     */
    public static function directScore(string $needle, string $word): int
    {
        return match (true) {
            $word === $needle => 10,
            strlen($needle) >= 2 && str_starts_with($word, $needle) => 6,
            strlen($needle) >= 3 && str_contains($word, $needle) => 2,
            default => 0,
        };
    }

    /**
     * Imlo xatosi ("kimiyo") yoki qo'shimcha ("fizikadan") bilan yozilgan so'z
     * uchun ball: qancha yaqin bo'lsa, shuncha yuqori, mos kelmasa 0.
     */
    public static function fuzzyScore(string $needle, string $word): int
    {
        $length = strlen($needle);

        if ($length < 4 || strlen($word) < 4 || preg_match('/\d/', $needle)) {
            return 0;
        }

        if (str_starts_with($needle, $word) && $length - strlen($word) <= 6) {
            return 5;
        }

        $allowed = $length < 8 ? 1 : 2;
        $distance = self::distance($needle, $word);

        if ($distance <= $allowed) {
            return 5 - $distance;
        }

        // "tenglma" — "tenglamalar": so'zning boshi bilan solishtiriladi.
        if ($length >= 5 && strlen($word) > $length) {
            foreach ([$length - 1, $length, $length + 1] as $size) {
                if (self::distance($needle, substr($word, 0, $size)) <= $allowed) {
                    return 1;
                }
            }
        }

        return 0;
    }

    /**
     * Levenshtein masofasi, faqat yonma-yon ikki harfning almashib qolishi bitta xato sanaladi.
     */
    protected static function distance(string $a, string $b): int
    {
        if (strlen($a) === strlen($b)) {
            $different = array_keys(array_diff_assoc(str_split($a), str_split($b)));

            if (count($different) === 2 && $different[1] - $different[0] === 1
                && $a[$different[0]] === $b[$different[1]] && $a[$different[1]] === $b[$different[0]]) {
                return 1;
            }
        }

        return levenshtein($a, $b);
    }
}
