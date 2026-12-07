// Gregorian <-> Jalali (Persian) calendar, 33-year-cycle arithmetic.
// Correct for the practical range (verified against Intl for 1300-1500 AP).
const floor = Math.floor;
const G_DAYS = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];

export const MONTHS = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
// Index 0 = Saturday (Persian week starts on Saturday).
export const WEEKDAYS = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

export function toJalali(gy, gm, gd) {
  const gy2 = gm > 2 ? gy + 1 : gy;
  let days = 355666 + 365 * gy + floor((gy2 + 3) / 4) - floor((gy2 + 99) / 100) + floor((gy2 + 399) / 400) + gd + G_DAYS[gm - 1];
  let jy = -1595 + 33 * floor(days / 12053);
  days %= 12053;
  jy += 4 * floor(days / 1461);
  days %= 1461;
  if (days > 365) {
    jy += floor((days - 1) / 365);
    days = (days - 1) % 365;
  }
  const jm = days < 186 ? 1 + floor(days / 31) : 7 + floor((days - 186) / 30);
  const jd = days < 186 ? 1 + (days % 31) : 1 + ((days - 186) % 30);
  return [jy, jm, jd];
}

export function toGregorian(jy, jm, jd) {
  jy += 1595;
  let days = -355668 + 365 * jy + floor(jy / 33) * 8 + floor(((jy % 33) + 3) / 4) + jd + (jm < 7 ? (jm - 1) * 31 : (jm - 7) * 30 + 186);
  let gy = 400 * floor(days / 146097);
  days %= 146097;
  if (days > 36524) {
    gy += 100 * floor(--days / 36524);
    days %= 36524;
    if (days >= 365) days++;
  }
  gy += 4 * floor(days / 1461);
  days %= 1461;
  if (days > 365) {
    gy += floor((days - 1) / 365);
    days = (days - 1) % 365;
  }
  let gd = days + 1;
  const leap = (gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0;
  const md = [0, 31, leap ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
  let gm = 0;
  while (gm < 13 && gd > md[gm]) gd -= md[gm++];
  return [gy, gm, gd];
}

export function isJalaliLeap(jy) {
  // Esfand 30 exists only in leap years: it must survive a round trip.
  const [y, m, d] = toJalali(...toGregorian(jy, 12, 30));
  return y === jy && m === 12 && d === 30;
}

export function daysInJalaliMonth(jy, jm) {
  if (jm <= 6) return 31;
  if (jm <= 11) return 30;
  return isJalaliLeap(jy) ? 30 : 29;
}

export function isValidJalali(jy, jm, jd) {
  return Number.isInteger(jy) && Number.isInteger(jm) && Number.isInteger(jd) &&
    jm >= 1 && jm <= 12 && jd >= 1 && jd <= daysInJalaliMonth(jy, jm);
}

/** Jalali parts of a JS Date (local time). */
export function jalaliParts(date = new Date()) {
  const [year, month, day] = toJalali(date.getFullYear(), date.getMonth() + 1, date.getDate());
  return { year, month, day, weekday: (date.getDay() + 1) % 7 };
}

/** Local Date (at noon, so DST never shifts the day) from Jalali parts. */
export function fromJalali(jy, jm, jd) {
  if (!isValidJalali(jy, jm, jd)) throw new RangeError('Invalid Jalali date');
  const [gy, gm, gd] = toGregorian(jy, jm, jd);
  return new Date(gy, gm - 1, gd, 12);
}
