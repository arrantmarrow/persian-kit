import test from 'node:test';
import assert from 'node:assert/strict';
import * as K from '../src/index.js';

test('jalali conversion matches Intl for every day 1300-1500 AP', () => {
  const fmt = new Intl.DateTimeFormat('en-u-ca-persian-nu-latn', { year: 'numeric', month: 'numeric', day: 'numeric', timeZone: 'UTC' });
  let n = 0;
  for (let t = Date.UTC(1921, 2, 1); t < Date.UTC(2122, 2, 1); t += 86400000) {
    const d = new Date(t);
    const parts = Object.fromEntries(fmt.formatToParts(d).map((p) => [p.type, p.value]));
    const want = [+parts.year, +parts.month, +parts.day];
    const got = K.toJalali(d.getUTCFullYear(), d.getUTCMonth() + 1, d.getUTCDate());
    assert.deepEqual(got, want, d.toISOString());
    assert.deepEqual(K.toGregorian(...got), [d.getUTCFullYear(), d.getUTCMonth() + 1, d.getUTCDate()]);
    n++;
  }
  assert.ok(n > 70000);
});

test('leap years and month lengths', () => {
  assert.equal(K.isJalaliLeap(1403), true);
  assert.equal(K.isJalaliLeap(1404), false);
  assert.equal(K.daysInJalaliMonth(1403, 12), 30);
  assert.equal(K.daysInJalaliMonth(1404, 12), 29);
  assert.equal(K.daysInJalaliMonth(1404, 7), 30);
  assert.equal(K.isValidJalali(1404, 12, 30), false);
});

test('format and parse', () => {
  const d = new Date(2026, 11, 7, 12); // 16 Azar 1405
  assert.equal(K.formatJalali(d, 'dddd D MMMM YYYY'), 'دوشنبه ۱۶ آذر ۱۴۰۵');
  assert.equal(K.formatJalali(d, 'YYYY/MM/DD', { digits: 'en' }), '1405/09/16');
  const p = K.parseJalali('۱۴۰۵-۹-۱۶');
  assert.equal(p.getFullYear() + '-' + (p.getMonth() + 1) + '-' + p.getDate(), '2026-12-7');
  assert.equal(K.parseJalali('1404/12/30'), null);
  assert.equal(K.parseJalali('abc'), null);
});

test('digits and numbers', () => {
  assert.equal(K.toPersianDigits('abc 123'), 'abc ۱۲۳');
  assert.equal(K.toEnglishDigits('۱۲۳ ٤٥٦'), '123 456');
  assert.equal(K.addCommas(1234567), '1,234,567');
  assert.equal(K.addCommas('-۱۲۳۴.۵'), '-1,234.5');
  assert.equal(K.parseNumber('۱,۲۳۴'), 1234);
  assert.ok(Number.isNaN(K.parseNumber('12a')));
  assert.equal(K.normalizeLetters('علي كريم'), 'علی کریم');
});

test('number to words', () => {
  const w = K.numberToWords;
  assert.equal(w(0), 'صفر');
  assert.equal(w(15), 'پانزده');
  assert.equal(w(21), 'بیست و یک');
  assert.equal(w(100), 'صد');
  assert.equal(w(1250), 'یک هزار و دویست و پنجاه');
  assert.equal(w(1000000), 'یک میلیون');
  assert.equal(w(1500000), 'یک میلیون و پانصد هزار');
  assert.equal(w(-7), 'منفی هفت');
  assert.equal(w('2,000,001'), 'دو میلیون و یک');
  assert.equal(K.moneyToWords(10000000), 'ده میلیون تومان');
  assert.throws(() => w(1.5));
});

test('validators', () => {
  assert.equal(K.isValidNationalCode('0499370899'), true);
  assert.equal(K.isValidNationalCode('۰۴۹۹۳۷۰۸۹۹'), true);
  assert.equal(K.isValidNationalCode('0499370898'), false);
  assert.equal(K.isValidNationalCode('1111111111'), false);
  assert.equal(K.normalizeMobile('+98 912 345 6789'), '09123456789');
  assert.equal(K.normalizeMobile('۹۱۲۳۴۵۶۷۸۹'), '09123456789');
  assert.equal(K.normalizeMobile('0812345678'), null);
  assert.equal(K.isValidCardNumber('6037 9918 8765 4325'), K.isValidCardNumber('6037991887654325'));
  assert.equal(K.isValidCardNumber('4111111111111111'), true);
  assert.equal(K.isValidCardNumber('4111111111111112'), false);
  assert.equal(K.isValidSheba('IR820540102680020817909002'), true);
  assert.equal(K.isValidSheba('IR820540102680020817909003'), false);
});

test('timeAgo', () => {
  const now = new Date(2026, 0, 1, 12);
  assert.equal(K.timeAgo(new Date(now - 30000), now), 'همین الان');
  assert.equal(K.timeAgo(new Date(now - 3 * 3600000), now), '۳ ساعت پیش');
  assert.equal(K.timeAgo(new Date(+now + 2 * 86400000), now), '۲ روز دیگر');
});
