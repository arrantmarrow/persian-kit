import 'dart:convert';
import 'dart:io';

import 'package:persian_kit/persian_kit.dart';
import 'package:test/test.dart';

void main() {
  test('jalali conversion matches fixtures (generated from Intl)', () {
    final rows = jsonDecode(File('../fixtures/jalali.json').readAsStringSync()) as List;
    expect(rows.length, greaterThan(6000));
    for (final r in rows) {
      final v = (r as List).cast<int>();
      expect(toJalali(v[0], v[1], v[2]), [v[3], v[4], v[5]], reason: '${v[0]}-${v[1]}-${v[2]}');
      expect(toGregorian(v[3], v[4], v[5]), [v[0], v[1], v[2]]);
    }
  });

  test('leap years', () {
    expect(isJalaliLeap(1403), true);
    expect(isJalaliLeap(1404), false);
    expect(daysInJalaliMonth(1403, 12), 30);
    expect(daysInJalaliMonth(1404, 12), 29);
    expect(isValidJalali(1404, 12, 30), false);
  });

  test('format and parse', () {
    final d = DateTime(2026, 12, 7, 12);
    expect(formatJalali(d, 'dddd D MMMM YYYY'), 'دوشنبه ۱۶ آذر ۱۴۰۵');
    expect(formatJalali(d, 'YYYY/MM/DD', false), '1405/09/16');
    final p = parseJalali('۱۴۰۵-۹-۱۶')!;
    expect([p.year, p.month, p.day], [2026, 12, 7]);
    expect(parseJalali('1404/12/30'), isNull);
    expect(parseJalali('abc'), isNull);
  });

  test('digits', () {
    expect(toPersianDigits('abc 123'), 'abc ۱۲۳');
    expect(toEnglishDigits('۱۲۳ ٤٥٦'), '123 456');
    expect(addCommas(1234567), '1,234,567');
    expect(addCommas('-۱۲۳۴.۵'), '-1,234.5');
    expect(parseNumber('۱,۲۳۴'), 1234);
    expect(parseNumber('12a'), isNull);
    expect(normalizeLetters('علي كريم'), 'علی کریم');
  });

  test('words', () {
    expect(numberToWords(0), 'صفر');
    expect(numberToWords(15), 'پانزده');
    expect(numberToWords(21), 'بیست و یک');
    expect(numberToWords(100), 'صد');
    expect(numberToWords(1250), 'یک هزار و دویست و پنجاه');
    expect(numberToWords(1000000), 'یک میلیون');
    expect(numberToWords(1500000), 'یک میلیون و پانصد هزار');
    expect(numberToWords(-7), 'منفی هفت');
    expect(numberToWords('2,000,001'), 'دو میلیون و یک');
    expect(moneyToWords(10000000), 'ده میلیون تومان');
    expect(() => numberToWords('1.5'), throwsArgumentError);
  });

  test('validators', () {
    expect(isValidNationalCode('0499370899'), true);
    expect(isValidNationalCode('۰۴۹۹۳۷۰۸۹۹'), true);
    expect(isValidNationalCode('0499370898'), false);
    expect(isValidNationalCode('1111111111'), false);
    expect(normalizeMobile('+98 912 345 6789'), '09123456789');
    expect(normalizeMobile('۹۱۲۳۴۵۶۷۸۹'), '09123456789');
    expect(normalizeMobile('0812345678'), isNull);
    expect(isValidCardNumber('4111111111111111'), true);
    expect(isValidCardNumber('4111111111111112'), false);
    expect(isValidSheba('IR820540102680020817909002'), true);
    expect(isValidSheba('IR820540102680020817909003'), false);
  });

  test('timeAgo', () {
    final now = DateTime(2026, 1, 1, 12);
    expect(timeAgo(now.subtract(const Duration(seconds: 30)), now), 'همین الان');
    expect(timeAgo(now.subtract(const Duration(hours: 3)), now), '۳ ساعت پیش');
    expect(timeAgo(now.add(const Duration(days: 2)), now), '۲ روز دیگر');
  });
}
