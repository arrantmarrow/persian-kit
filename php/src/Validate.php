<?php
declare(strict_types=1);

namespace PersianKit;

final class Validate
{
    public static function nationalCode(string|int $input): bool
    {
        $s = trim(Digits::toEnglish($input));
        if (!preg_match('/^\d{10}$/', $s) || preg_match('/^(\d)\1{9}$/', $s)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $sum += (int) $s[$i] * (10 - $i);
        }
        $r = $sum % 11;
        return (int) $s[9] === ($r < 2 ? $r : 11 - $r);
    }

    /** "09123456789" for 0912…, 912…, +98912…, 0098912…; null when invalid. */
    public static function normalizeMobile(string $input): ?string
    {
        $s = preg_replace('/[\s\-()]/', '', Digits::toEnglish($input));
        $s = preg_replace('/^(\+98|0098|98)/', '0', $s);
        if (preg_match('/^9\d{9}$/', $s)) {
            $s = '0' . $s;
        }
        return preg_match('/^09\d{9}$/', $s) ? $s : null;
    }

    public static function mobile(string $input): bool
    {
        return self::normalizeMobile($input) !== null;
    }

    public static function cardNumber(string|int $input): bool
    {
        $s = preg_replace('/[\s-]/', '', Digits::toEnglish($input));
        if (!preg_match('/^\d{16}$/', $s)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 16; $i++) {
            $d = (int) $s[$i];
            if ($i % 2 === 0) {
                $d *= 2;
                if ($d > 9) {
                    $d -= 9;
                }
            }
            $sum += $d;
        }
        return $sum % 10 === 0;
    }

    public static function sheba(string $input): bool
    {
        $s = strtoupper(preg_replace('/\s/', '', Digits::toEnglish($input)));
        if (!preg_match('/^IR\d{24}$/', $s)) {
            return false;
        }
        $re = substr($s, 4) . '1827' . substr($s, 2, 2);
        $rem = 0;
        foreach (str_split($re) as $ch) {
            $rem = ($rem * 10 + (int) $ch) % 97;
        }
        return $rem === 1;
    }
}
