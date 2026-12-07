const ONES = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه', 'ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
const TENS = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
const HUNDREDS = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
const SCALES = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون', 'کوآدریلیون'];

function below1000(n) {
  const parts = [];
  if (n >= 100) parts.push(HUNDREDS[Math.floor(n / 100)]);
  n %= 100;
  if (n >= 20) {
    parts.push(TENS[Math.floor(n / 10)]);
    if (n % 10) parts.push(ONES[n % 10]);
  } else if (n) {
    parts.push(ONES[n]);
  }
  return parts.join(' و ');
}

/** 1250 -> "یک هزار و دویست و پنجاه". Integers up to 10^18-1, accepts bigint and numeric strings. */
export function numberToWords(input) {
  let n;
  try {
    n = BigInt(typeof input === 'string' ? input.replace(/[,٬،\s]/g, '') : input);
  } catch {
    throw new TypeError('numberToWords needs an integer');
  }
  if (n === 0n) return 'صفر';
  if (n < 0n) return 'منفی ' + numberToWords(-n);
  if (n >= 10n ** 18n) throw new RangeError('Number too large');
  const groups = [];
  while (n > 0n) {
    groups.push(Number(n % 1000n));
    n /= 1000n;
  }
  const out = [];
  for (let i = groups.length - 1; i >= 0; i--) {
    if (!groups[i]) continue;
    out.push(below1000(groups[i]) + (SCALES[i] ? ' ' + SCALES[i] : ''));
  }
  return out.join(' و ');
}

/** 1500000 -> "یک میلیون و پانصد هزار تومان" (unit can be 'ریال'). */
export function moneyToWords(amount, unit = 'تومان') {
  return numberToWords(amount) + ' ' + unit;
}
