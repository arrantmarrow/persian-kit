<?php
declare(strict_types=1);

namespace PersianKit;

final class Digits
{
    private const FA = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    private const AR = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    /** 123 -> ۱۲۳ (also converts Arabic-Indic digits). */
    public static function toPersian(string|int|float $input): string
    {
        return strtr(self::toEnglish((string) $input), array_combine(['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], self::FA));
    }

    /** ۱۲۳ or ١٢٣ -> 123 */
    public static function toEnglish(string|int|float $input): string
    {
        $map = [];
        foreach (self::FA as $i => $c) {
            $map[$c] = (string) $i;
        }
        foreach (self::AR as $i => $c) {
            $map[$c] = (string) $i;
        }
        return strtr((string) $input, $map);
    }

    /** 1234567 -> "1,234,567" */
    public static function addCommas(string|int|float $input, string $sep = ','): string
    {
        $s = str_replace([',', '٬', '،'], '', self::toEnglish($input));
        $parts = explode('.', $s, 2);
        $int = $parts[0];
        $neg = str_starts_with($int, '-');
        if ($neg) {
            $int = substr($int, 1);
        }
        $body = preg_replace('/\B(?=(\d{3})+(?!\d))/', $sep, $int);
        return ($neg ? '-' : '') . $body . (isset($parts[1]) ? '.' . $parts[1] : '');
    }

    /** "۱,۲۳۴" -> 1234 (int or float), null when not a number. */
    public static function parseNumber(string $input): int|float|null
    {
        $s = str_replace(['٫'], '.', preg_replace('/[,٬،\s]/u', '', self::toEnglish($input)));
        if (!preg_match('/^-?\d+(\.\d+)?$/', $s)) {
            return null;
        }
        return str_contains($s, '.') ? (float) $s : (int) $s;
    }

    /** Arabic letters -> Persian: ي -> ی, ك -> ک. */
    public static function normalizeLetters(string $input): string
    {
        $s = str_replace(['ي', 'ك'], ['ی', 'ک'], $input);
        return preg_replace('/\x{200c}{2,}/u', "\u{200c}", $s);
    }
}
