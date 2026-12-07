import 'digits.dart';

/// Iranian national code (کد ملی) with checksum.
bool isValidNationalCode(Object input) {
  final s = toEnglishDigits(input).trim();
  if (!RegExp(r'^\d{10}$').hasMatch(s) || RegExp(r'^(\d)\1{9}$').hasMatch(s)) return false;
  var sum = 0;
  for (var i = 0; i < 9; i++) {
    sum += int.parse(s[i]) * (10 - i);
  }
  final r = sum % 11;
  return int.parse(s[9]) == (r < 2 ? r : 11 - r);
}

/// "09123456789" for 0912…, 912…, +98912…, 0098912…; null when invalid.
String? normalizeMobile(String input) {
  var s = toEnglishDigits(input).replaceAll(RegExp(r'[\s\-()]'), '');
  s = s.replaceFirst(RegExp(r'^(\+98|0098|98)'), '0');
  if (RegExp(r'^9\d{9}$').hasMatch(s)) s = '0$s';
  return RegExp(r'^09\d{9}$').hasMatch(s) ? s : null;
}

bool isValidMobile(String input) => normalizeMobile(input) != null;

/// Bank card number: 16 digits + Luhn.
bool isValidCardNumber(Object input) {
  final s = toEnglishDigits(input).replaceAll(RegExp(r'[\s-]'), '');
  if (!RegExp(r'^\d{16}$').hasMatch(s)) return false;
  var sum = 0;
  for (var i = 0; i < 16; i++) {
    var d = int.parse(s[i]);
    if (i % 2 == 0) {
      d *= 2;
      if (d > 9) d -= 9;
    }
    sum += d;
  }
  return sum % 10 == 0;
}

/// Iranian IBAN (IR + 24 digits) with mod-97 check.
bool isValidSheba(String input) {
  final s = toEnglishDigits(input).replaceAll(RegExp(r'\s'), '').toUpperCase();
  if (!RegExp(r'^IR\d{24}$').hasMatch(s)) return false;
  final re = s.substring(4) + '1827' + s.substring(2, 4);
  var rem = 0;
  for (final ch in re.split('')) {
    rem = (rem * 10 + int.parse(ch)) % 97;
  }
  return rem == 1;
}
