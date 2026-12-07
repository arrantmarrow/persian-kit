import 'digits.dart';

const jalaliMonths = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];

/// Index 0 = Saturday.
const jalaliWeekdays = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

const _gDays = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];

/// Gregorian -> Jalali as [year, month, day].
List<int> toJalali(int gy, int gm, int gd) {
  final gy2 = gm > 2 ? gy + 1 : gy;
  var days = 355666 + 365 * gy + (gy2 + 3) ~/ 4 - (gy2 + 99) ~/ 100 + (gy2 + 399) ~/ 400 + gd + _gDays[gm - 1];
  var jy = -1595 + 33 * (days ~/ 12053);
  days %= 12053;
  jy += 4 * (days ~/ 1461);
  days %= 1461;
  if (days > 365) {
    jy += (days - 1) ~/ 365;
    days = (days - 1) % 365;
  }
  if (days < 186) return [jy, 1 + days ~/ 31, 1 + days % 31];
  return [jy, 7 + (days - 186) ~/ 30, 1 + (days - 186) % 30];
}

/// Jalali -> Gregorian as [year, month, day].
List<int> toGregorian(int jy, int jm, int jd) {
  jy += 1595;
  var days = -355668 + 365 * jy + (jy ~/ 33) * 8 + ((jy % 33) + 3) ~/ 4 + jd + (jm < 7 ? (jm - 1) * 31 : (jm - 7) * 30 + 186);
  var gy = 400 * (days ~/ 146097);
  days %= 146097;
  if (days > 36524) {
    days--;
    gy += 100 * (days ~/ 36524);
    days %= 36524;
    if (days >= 365) days++;
  }
  gy += 4 * (days ~/ 1461);
  days %= 1461;
  if (days > 365) {
    gy += (days - 1) ~/ 365;
    days = (days - 1) % 365;
  }
  var gd = days + 1;
  final leap = (gy % 4 == 0 && gy % 100 != 0) || gy % 400 == 0;
  final md = [0, 31, leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
  var gm = 0;
  while (gm < 13 && gd > md[gm]) {
    gd -= md[gm++];
  }
  return [gy, gm, gd];
}

bool isJalaliLeap(int jy) {
  final g = toGregorian(jy, 12, 30);
  final j = toJalali(g[0], g[1], g[2]);
  return j[0] == jy && j[1] == 12 && j[2] == 30;
}

int daysInJalaliMonth(int jy, int jm) {
  if (jm <= 6) return 31;
  if (jm <= 11) return 30;
  return isJalaliLeap(jy) ? 30 : 29;
}

bool isValidJalali(int jy, int jm, int jd) => jm >= 1 && jm <= 12 && jd >= 1 && jd <= daysInJalaliMonth(jy, jm);

/// Jalali date as a local [DateTime] at noon (so DST never shifts the day).
DateTime fromJalali(int jy, int jm, int jd) {
  if (!isValidJalali(jy, jm, jd)) throw RangeError('Invalid Jalali date');
  final g = toGregorian(jy, jm, jd);
  return DateTime(g[0], g[1], g[2], 12);
}

class JalaliParts {
  const JalaliParts(this.year, this.month, this.day, this.weekday);
  final int year, month, day;

  /// 0 = Saturday ... 6 = Friday.
  final int weekday;
}

JalaliParts jalaliParts(DateTime date) {
  final j = toJalali(date.year, date.month, date.day);
  return JalaliParts(j[0], j[1], j[2], (date.weekday + 1) % 7);
}

String _p2(int n) => n.toString().padLeft(2, '0');

/// Tokens: YYYY YY MMMM MM M DD D dddd HH mm ss.
/// `formatJalali(d, 'dddd D MMMM YYYY')` -> "دوشنبه ۱۶ آذر ۱۴۰۵".
String formatJalali(DateTime date, [String pattern = 'YYYY/MM/DD', bool persianDigits = true]) {
  final p = jalaliParts(date);
  final map = {
    'YYYY': p.year.toString().padLeft(4, '0'),
    'YY': _p2(p.year % 100),
    'MMMM': jalaliMonths[p.month - 1],
    'MM': _p2(p.month),
    'M': '${p.month}',
    'DD': _p2(p.day),
    'D': '${p.day}',
    'dddd': jalaliWeekdays[p.weekday],
    'HH': _p2(date.hour),
    'mm': _p2(date.minute),
    'ss': _p2(date.second),
  };
  final out = pattern.replaceAllMapped(RegExp('YYYY|YY|MMMM|MM|M|DD|D|dddd|HH|mm|ss'), (m) => map[m[0]]!);
  return persianDigits ? toPersianDigits(out) : out;
}

/// "1405/09/16" or "۱۴۰۵-۹-۱۶" -> DateTime, null when invalid.
DateTime? parseJalali(String text) {
  final m = RegExp(r'^(\d{4})\D+(\d{1,2})\D+(\d{1,2})$').firstMatch(toEnglishDigits(text).trim());
  if (m == null) return null;
  final y = int.parse(m[1]!), mo = int.parse(m[2]!), d = int.parse(m[3]!);
  return isValidJalali(y, mo, d) ? fromJalali(y, mo, d) : null;
}

/// "۳ ساعت پیش" / "۲ روز دیگر".
String timeAgo(DateTime date, [DateTime? now]) {
  now ??= DateTime.now();
  final diff = now.difference(date).inSeconds;
  final s = diff.abs();
  if (s < 60) return 'همین الان';
  const units = [(31536000, 'سال'), (2592000, 'ماه'), (86400, 'روز'), (3600, 'ساعت'), (60, 'دقیقه')];
  for (final (sec, name) in units) {
    if (s >= sec) return '${toPersianDigits(s ~/ sec)} $name${diff > 0 ? ' پیش' : ' دیگر'}';
  }
  return 'همین الان';
}
