import { toEnglishDigits } from './digits.js';

/** Iranian national code (کد ملی) with checksum. */
export function isValidNationalCode(input) {
  const s = toEnglishDigits(input).trim();
  if (!/^\d{10}$/.test(s) || /^(\d)\1{9}$/.test(s)) return false;
  const sum = [...s.slice(0, 9)].reduce((a, c, i) => a + +c * (10 - i), 0);
  const r = sum % 11;
  return +s[9] === (r < 2 ? r : 11 - r);
}

/** Returns "09123456789" for 0912…, 912…, +98912…, 0098912…; null when invalid. */
export function normalizeMobile(input) {
  let s = toEnglishDigits(input).replace(/[\s\-()]/g, '');
  s = s.replace(/^(\+98|0098|98)/, '0');
  if (/^9\d{9}$/.test(s)) s = '0' + s;
  return /^09\d{9}$/.test(s) ? s : null;
}

export const isValidMobile = (input) => normalizeMobile(input) !== null;

/** Bank card number: 16 digits + Luhn. */
export function isValidCardNumber(input) {
  const s = toEnglishDigits(input).replace(/[\s-]/g, '');
  if (!/^\d{16}$/.test(s)) return false;
  let sum = 0;
  for (let i = 0; i < 16; i++) {
    let d = +s[i];
    if (i % 2 === 0) { d *= 2; if (d > 9) d -= 9; }
    sum += d;
  }
  return sum % 10 === 0;
}

/** Iranian IBAN (IR + 24 digits) with mod-97 check. */
export function isValidSheba(input) {
  const s = toEnglishDigits(input).replace(/\s/g, '').toUpperCase();
  if (!/^IR\d{24}$/.test(s)) return false;
  const rearranged = s.slice(4) + '1827' + s.slice(2, 4);
  let rem = 0;
  for (const ch of rearranged) rem = (rem * 10 + +ch) % 97;
  return rem === 1;
}
