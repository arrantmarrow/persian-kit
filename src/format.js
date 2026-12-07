import { MONTHS, WEEKDAYS, jalaliParts, fromJalali, isValidJalali } from './jalali.js';
import { toPersianDigits, toEnglishDigits } from './digits.js';

const pad = (n, w = 2) => String(n).padStart(w, '0');

/**
 * Tokens: YYYY YY MMMM MM M DD D dddd HH mm ss
 * formatJalali(new Date(), 'dddd D MMMM YYYY') -> "یکشنبه ۱۲ آذر ۱۴۰۵"
 * Digits are Persian by default; pass {digits:'en'} for Latin digits.
 */
export function formatJalali(date = new Date(), pattern = 'YYYY/MM/DD', { digits = 'fa' } = {}) {
  const p = jalaliParts(date);
  const map = {
    YYYY: pad(p.year, 4), YY: pad(p.year % 100), MMMM: MONTHS[p.month - 1], MM: pad(p.month), M: p.month,
    DD: pad(p.day), D: p.day, dddd: WEEKDAYS[p.weekday],
    HH: pad(date.getHours()), mm: pad(date.getMinutes()), ss: pad(date.getSeconds()),
  };
  const out = pattern.replace(/YYYY|YY|MMMM|MM|M|DD|D|dddd|HH|mm|ss/g, (t) => map[t]);
  return digits === 'fa' ? toPersianDigits(out) : out;
}

/** Parse "1405/09/12", "۱۴۰۵-۹-۱۲" (any separator) into a Date, or null when invalid. */
export function parseJalali(text) {
  const m = toEnglishDigits(text).trim().match(/^(\d{4})\D+(\d{1,2})\D+(\d{1,2})$/);
  if (!m) return null;
  const [y, mo, d] = [+m[1], +m[2], +m[3]];
  return isValidJalali(y, mo, d) ? fromJalali(y, mo, d) : null;
}

/** "3 ساعت پیش" / "۲ روز دیگر" style relative time. */
export function timeAgo(date, now = new Date()) {
  const diff = Math.round((now - date) / 1000);
  const s = Math.abs(diff);
  const units = [[31536000, 'سال'], [2592000, 'ماه'], [86400, 'روز'], [3600, 'ساعت'], [60, 'دقیقه']];
  if (s < 60) return 'همین الان';
  for (const [sec, name] of units) {
    if (s >= sec) {
      const n = Math.floor(s / sec);
      return toPersianDigits(n) + ' ' + name + (diff > 0 ? ' پیش' : ' دیگر');
    }
  }
}
