<?php
declare(strict_types=1);

namespace PersianKit;

use DateTimeImmutable;
use InvalidArgumentException;

final class Jalali
{
    public const MONTHS = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
    /** Index 0 = Saturday. */
    public const WEEKDAYS = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];
    private const G_DAYS = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];

    /** @return array{0:int,1:int,2:int} [year, month, day] */
    public static function fromGregorian(int $gy, int $gm, int $gd): array
    {
        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 355666 + 365 * $gy + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + self::G_DAYS[$gm - 1];
        $jy = -1595 + 33 * intdiv($days, 12053);
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }
        if ($days < 186) {
            return [$jy, 1 + intdiv($days, 31), 1 + $days % 31];
        }
        return [$jy, 7 + intdiv($days - 186, 30), 1 + ($days - 186) % 30];
    }

    /** @return array{0:int,1:int,2:int} [year, month, day] */
    public static function toGregorian(int $jy, int $jm, int $jd): array
    {
        $jy += 1595;
        $days = -355668 + 365 * $jy + intdiv($jy, 33) * 8 + intdiv(($jy % 33) + 3, 4) + $jd + ($jm < 7 ? ($jm - 1) * 31 : ($jm - 7) * 30 + 186);
        $gy = 400 * intdiv($days, 146097);
        $days %= 146097;
        if ($days > 36524) {
            $days--;
            $gy += 100 * intdiv($days, 36524);
            $days %= 36524;
            if ($days >= 365) {
                $days++;
            }
        }
        $gy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) {
            $gy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }
        $gd = $days + 1;
        $leap = ($gy % 4 === 0 && $gy % 100 !== 0) || $gy % 400 === 0;
        $md = [0, 31, $leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
        $gm = 0;
        while ($gm < 13 && $gd > $md[$gm]) {
            $gd -= $md[$gm++];
        }
        return [$gy, $gm, $gd];
    }

    public static function isLeap(int $jy): bool
    {
        [$gy, $gm, $gd] = self::toGregorian($jy, 12, 30);
        return self::fromGregorian($gy, $gm, $gd) === [$jy, 12, 30];
    }

    public static function daysInMonth(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }
        if ($jm <= 11) {
            return 30;
        }
        return self::isLeap($jy) ? 30 : 29;
    }

    public static function isValid(int $jy, int $jm, int $jd): bool
    {
        return $jm >= 1 && $jm <= 12 && $jd >= 1 && $jd <= self::daysInMonth($jy, $jm);
    }

    /** @return array{year:int,month:int,day:int,weekday:int} */
    public static function parts(DateTimeImmutable $date): array
    {
        [$y, $m, $d] = self::fromGregorian((int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j'));
        return ['year' => $y, 'month' => $m, 'day' => $d, 'weekday' => ((int) $date->format('w') + 1) % 7];
    }

    public static function toDate(int $jy, int $jm, int $jd, ?\DateTimeZone $tz = null): DateTimeImmutable
    {
        if (!self::isValid($jy, $jm, $jd)) {
            throw new InvalidArgumentException('Invalid Jalali date');
        }
        [$gy, $gm, $gd] = self::toGregorian($jy, $jm, $jd);
        return new DateTimeImmutable(sprintf('%04d-%02d-%02d 12:00:00', $gy, $gm, $gd), $tz);
    }

    /**
     * Tokens: YYYY YY MMMM MM M DD D dddd HH mm ss
     * Jalali::format($date, 'dddd D MMMM YYYY') -> "دوشنبه ۱۶ آذر ۱۴۰۵"
     */
    public static function format(DateTimeImmutable $date, string $pattern = 'YYYY/MM/DD', bool $persianDigits = true): string
    {
        $p = self::parts($date);
        $map = [
            'YYYY' => sprintf('%04d', $p['year']), 'YY' => sprintf('%02d', $p['year'] % 100),
            'MMMM' => self::MONTHS[$p['month'] - 1], 'MM' => sprintf('%02d', $p['month']), 'M' => (string) $p['month'],
            'DD' => sprintf('%02d', $p['day']), 'D' => (string) $p['day'], 'dddd' => self::WEEKDAYS[$p['weekday']],
            'HH' => $date->format('H'), 'mm' => $date->format('i'), 'ss' => $date->format('s'),
        ];
        $out = preg_replace_callback('/YYYY|YY|MMMM|MM|M|DD|D|dddd|HH|mm|ss/', fn ($m) => $map[$m[0]], $pattern);
        return $persianDigits ? Digits::toPersian($out) : $out;
    }

    /** "1405/09/16" or "۱۴۰۵-۹-۱۶" -> DateTimeImmutable, null if invalid. */
    public static function parse(string $text, ?\DateTimeZone $tz = null): ?DateTimeImmutable
    {
        if (!preg_match('/^(\d{4})\D+(\d{1,2})\D+(\d{1,2})$/', trim(Digits::toEnglish($text)), $m)) {
            return null;
        }
        [$y, $mo, $d] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        return self::isValid($y, $mo, $d) ? self::toDate($y, $mo, $d, $tz) : null;
    }

    /** "۳ ساعت پیش" / "۲ روز دیگر" */
    public static function timeAgo(DateTimeImmutable $date, ?DateTimeImmutable $now = null): string
    {
        $now ??= new DateTimeImmutable();
        $diff = $now->getTimestamp() - $date->getTimestamp();
        $s = abs($diff);
        if ($s < 60) {
            return 'همین الان';
        }
        foreach ([[31536000, 'سال'], [2592000, 'ماه'], [86400, 'روز'], [3600, 'ساعت'], [60, 'دقیقه']] as [$sec, $name]) {
            if ($s >= $sec) {
                return Digits::toPersian(intdiv($s, $sec)) . ' ' . $name . ($diff > 0 ? ' پیش' : ' دیگر');
            }
        }
        return 'همین الان';
    }
}
