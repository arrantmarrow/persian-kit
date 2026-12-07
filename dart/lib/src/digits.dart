const _fa = '۰۱۲۳۴۵۶۷۸۹';
const _ar = '٠١٢٣٤٥٦٧٨٩';

/// 123 -> ۱۲۳ (also converts Arabic-Indic digits).
String toPersianDigits(Object input) =>
    toEnglishDigits(input).replaceAllMapped(RegExp(r'\d'), (m) => _fa[int.parse(m[0]!)]);

/// ۱۲۳ or ١٢٣ -> 123
String toEnglishDigits(Object input) => input.toString().replaceAllMapped(RegExp('[۰-۹٠-٩]'), (m) {
      final c = m[0]!;
      final i = _fa.indexOf(c);
      return '${i >= 0 ? i : _ar.indexOf(c)}';
    });

/// 1234567 -> "1,234,567".
String addCommas(Object input, {String sep = ','}) {
  final s = toEnglishDigits(input).replaceAll(RegExp('[,٬،]'), '');
  final parts = s.split('.');
  var int = parts[0];
  final neg = int.startsWith('-');
  if (neg) int = int.substring(1);
  final body = int.replaceAllMapped(RegExp(r'\B(?=(\d{3})+(?!\d))'), (_) => sep);
  return '${neg ? '-' : ''}$body${parts.length > 1 ? '.${parts[1]}' : ''}';
}

/// "۱,۲۳۴" -> 1234. Returns null when the text is not a number.
num? parseNumber(String input) {
  final s = toEnglishDigits(input).replaceAll(RegExp('[,٬،\\s]'), '').replaceAll('٫', '.');
  if (!RegExp(r'^-?\d+(\.\d+)?$').hasMatch(s)) return null;
  return s.contains('.') ? double.parse(s) : int.parse(s);
}

/// Arabic letters -> Persian: ي -> ی, ك -> ک.
String normalizeLetters(String input) =>
    input.replaceAll('ي', 'ی').replaceAll('ك', 'ک').replaceAll(RegExp('‌{2,}'), '‌');
