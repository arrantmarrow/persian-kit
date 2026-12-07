<?php
declare(strict_types=1);

namespace PersianKit;

use InvalidArgumentException;

final class Words
{
    private const ONES = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه', 'ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
    private const TENS = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
    private const HUNDREDS = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
    private const SCALES = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون', 'کوآدریلیون'];

    private static function below1000(int $n): string
    {
        $parts = [];
        if ($n >= 100) {
            $parts[] = self::HUNDREDS[intdiv($n, 100)];
        }
        $n %= 100;
        if ($n >= 20) {
            $parts[] = self::TENS[intdiv($n, 10)];
            if ($n % 10) {
                $parts[] = self::ONES[$n % 10];
            }
        } elseif ($n) {
            $parts[] = self::ONES[$n];
        }
        return implode(' و ', $parts);
    }

    /** 1250 -> "یک هزار و دویست و پنجاه". Integer or numeric string (digits only), up to 10^18-1. */
    public static function numberToWords(int|string $input): string
    {
        $s = str_replace([',', '٬', '،', ' '], '', Digits::toEnglish((string) $input));
        if (!preg_match('/^-?\d+$/', $s)) {
            throw new InvalidArgumentException('numberToWords needs an integer');
        }
        $neg = $s[0] === '-';
        $s = ltrim($neg ? substr($s, 1) : $s, '0');
        if ($s === '') {
            return 'صفر';
        }
        if (strlen($s) > 18) {
            throw new InvalidArgumentException('Number too large');
        }
        $groups = [];
        for ($end = strlen($s); $end > 0; $end -= 3) {
            $start = max(0, $end - 3);
            $groups[] = (int) substr($s, $start, $end - $start);
        }
        $out = [];
        for ($i = count($groups) - 1; $i >= 0; $i--) {
            if ($groups[$i]) {
                $out[] = self::below1000($groups[$i]) . (self::SCALES[$i] !== '' ? ' ' . self::SCALES[$i] : '');
            }
        }
        return ($neg ? 'منفی ' : '') . implode(' و ', $out);
    }

    public static function moneyToWords(int|string $amount, string $unit = 'تومان'): string
    {
        return self::numberToWords($amount) . ' ' . $unit;
    }
}
