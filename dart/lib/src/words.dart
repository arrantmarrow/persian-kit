const _ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه', 'ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
const _tens = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
const _hundreds = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
const _scales = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون', 'کوآدریلیون'];

String _below1000(int n) {
  final parts = <String>[];
  if (n >= 100) parts.add(_hundreds[n ~/ 100]);
  n %= 100;
  if (n >= 20) {
    parts.add(_tens[n ~/ 10]);
    if (n % 10 != 0) parts.add(_ones[n % 10]);
  } else if (n != 0) {
    parts.add(_ones[n]);
  }
  return parts.join(' و ');
}

/// 1250 -> "یک هزار و دویست و پنجاه". Accepts int, BigInt or a digit string; up to 10^18-1.
String numberToWords(Object input) {
  BigInt n;
  if (input is BigInt) {
    n = input;
  } else if (input is int) {
    n = BigInt.from(input);
  } else if (input is String) {
    final parsed = BigInt.tryParse(input.replaceAll(RegExp('[,٬،\\s]'), ''));
    if (parsed == null) throw ArgumentError('numberToWords needs an integer');
    n = parsed;
  } else {
    throw ArgumentError('numberToWords needs an integer');
  }
  if (n == BigInt.zero) return 'صفر';
  if (n < BigInt.zero) return 'منفی ${numberToWords(-n)}';
  if (n >= BigInt.from(10).pow(18)) throw RangeError('Number too large');
  final groups = <int>[];
  final k = BigInt.from(1000);
  while (n > BigInt.zero) {
    groups.add((n % k).toInt());
    n ~/= k;
  }
  final out = <String>[];
  for (var i = groups.length - 1; i >= 0; i--) {
    if (groups[i] == 0) continue;
    out.add(_below1000(groups[i]) + (_scales[i].isNotEmpty ? ' ${_scales[i]}' : ''));
  }
  return out.join(' و ');
}

/// 1500000 -> "یک میلیون و پانصد هزار تومان".
String moneyToWords(Object amount, [String unit = 'تومان']) => '${numberToWords(amount)} $unit';
