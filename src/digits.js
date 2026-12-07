const FA = '۰۱۲۳۴۵۶۷۸۹';
const AR = '٠١٢٣٤٥٦٧٨٩';

/** 123 -> ۱۲۳ (also converts Arabic-Indic digits). */
export function toPersianDigits(input) {
  return toEnglishDigits(String(input)).replace(/\d/g, (d) => FA[d]);
}

/** ۱۲۳ or ١٢٣ -> 123 */
export function toEnglishDigits(input) {
  return String(input).replace(/[۰-۹٠-٩]/g, (c) => {
    const i = FA.indexOf(c);
    return String(i >= 0 ? i : AR.indexOf(c));
  });
}

/** Thousands separator: 1234567 -> "1,234,567" (use sep '٬' for Persian style). */
export function addCommas(input, sep = ',') {
  const [int, frac] = toEnglishDigits(input).replace(/[,٬،]/g, '').split('.');
  const neg = int.startsWith('-');
  const body = (neg ? int.slice(1) : int).replace(/\B(?=(\d{3})+(?!\d))/g, sep);
  return (neg ? '-' : '') + body + (frac !== undefined ? '.' + frac : '');
}

/** Parse "۱,۲۳۴" / "1٬234" -> 1234. Returns NaN when not a number. */
export function parseNumber(input) {
  const s = toEnglishDigits(input).replace(/[,٬،\s]/g, '').replace('٫', '.');
  return /^-?\d+(\.\d+)?$/.test(s) ? Number(s) : NaN;
}

/** Fix Arabic letters typed on Arabic keyboards: ي -> ی, ك -> ک. */
export function normalizeLetters(input) {
  return String(input).replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/‌{2,}/g, '‌');
}
