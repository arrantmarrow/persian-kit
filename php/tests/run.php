<?php
declare(strict_types=1);
spl_autoload_register(fn ($c) => require __DIR__ . '/../src/' . substr($c, strlen('PersianKit\\')) . '.php');
use PersianKit\{Digits, Jalali, Words, Validate};

$fail = 0; $n = 0;
function eq($got, $want, string $label = ''): void {
    global $fail, $n; $n++;
    if ($got !== $want) { $fail++; echo "FAIL $label: got " . var_export($got, true) . " want " . var_export($want, true) . "\n"; }
}

foreach (json_decode(file_get_contents(__DIR__ . '/../../fixtures/jalali.json'), true) as [$gy, $gm, $gd, $jy, $jm, $jd]) {
    eq(Jalali::fromGregorian($gy, $gm, $gd), [$jy, $jm, $jd], "g2j $gy-$gm-$gd");
    eq(Jalali::toGregorian($jy, $jm, $jd), [$gy, $gm, $gd], "j2g $jy/$jm/$jd");
}
eq(Jalali::isLeap(1403), true); eq(Jalali::isLeap(1404), false);
eq(Jalali::daysInMonth(1403, 12), 30); eq(Jalali::daysInMonth(1404, 12), 29);
eq(Jalali::isValid(1404, 12, 30), false);

$d = new DateTimeImmutable('2026-12-07 12:00:00');
eq(Jalali::format($d, 'dddd D MMMM YYYY'), 'دوشنبه ۱۶ آذر ۱۴۰۵');
eq(Jalali::format($d, 'YYYY/MM/DD', false), '1405/09/16');
eq(Jalali::parse('۱۴۰۵-۹-۱۶')->format('Y-n-j'), '2026-12-7');
eq(Jalali::parse('1404/12/30'), null); eq(Jalali::parse('abc'), null);

eq(Digits::toPersian('abc 123'), 'abc ۱۲۳');
eq(Digits::toEnglish('۱۲۳ ٤٥٦'), '123 456');
eq(Digits::addCommas(1234567), '1,234,567');
eq(Digits::addCommas('-۱۲۳۴.۵'), '-1,234.5');
eq(Digits::parseNumber('۱,۲۳۴'), 1234); eq(Digits::parseNumber('12a'), null);
eq(Digits::normalizeLetters('علي كريم'), 'علی کریم');

eq(Words::numberToWords(0), 'صفر'); eq(Words::numberToWords(15), 'پانزده');
eq(Words::numberToWords(21), 'بیست و یک'); eq(Words::numberToWords(100), 'صد');
eq(Words::numberToWords(1250), 'یک هزار و دویست و پنجاه');
eq(Words::numberToWords(1000000), 'یک میلیون');
eq(Words::numberToWords(1500000), 'یک میلیون و پانصد هزار');
eq(Words::numberToWords(-7), 'منفی هفت');
eq(Words::numberToWords('2,000,001'), 'دو میلیون و یک');
eq(Words::moneyToWords(10000000), 'ده میلیون تومان');
try { Words::numberToWords('1.5'); eq(1, 0, 'should throw'); } catch (InvalidArgumentException) { eq(1, 1); }

eq(Validate::nationalCode('0499370899'), true); eq(Validate::nationalCode('۰۴۹۹۳۷۰۸۹۹'), true);
eq(Validate::nationalCode('0499370898'), false); eq(Validate::nationalCode('1111111111'), false);
eq(Validate::normalizeMobile('+98 912 345 6789'), '09123456789');
eq(Validate::normalizeMobile('۹۱۲۳۴۵۶۷۸۹'), '09123456789');
eq(Validate::normalizeMobile('0812345678'), null);
eq(Validate::cardNumber('4111111111111111'), true); eq(Validate::cardNumber('4111111111111112'), false);
eq(Validate::sheba('IR820540102680020817909002'), true); eq(Validate::sheba('IR820540102680020817909003'), false);

$now = new DateTimeImmutable('2026-01-01 12:00:00');
eq(Jalali::timeAgo($now->modify('-30 seconds'), $now), 'همین الان');
eq(Jalali::timeAgo($now->modify('-3 hours'), $now), '۳ ساعت پیش');
eq(Jalali::timeAgo($now->modify('+2 days'), $now), '۲ روز دیگر');

echo $fail ? "$fail of $n FAILED\n" : "All $n tests passed\n";
exit($fail ? 1 : 0);
