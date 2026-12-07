# persian-kit

کتابخانه‌ی کوچک و بدون وابستگی برای کارهای رایج فارسی‌زبان‌ها، در سه زبان با یک رفتار یکسان:

| زبان | پوشه | کاربرد |
|---|---|---|
| JavaScript / TypeScript | ریشه‌ی مخزن | Node، مرورگر، Nuxt، Vue، React |
| PHP | `php/` | Laravel، وردپرس |
| Dart | `dart/` | Flutter |

نمونه‌ها و نام توابع پایین برای JavaScript است. در PHP توابع داخل کلاس‌های `PersianKit\Jalali`، `Digits`، `Words` و `Validate` هستند (مثلاً `Jalali::format($date, 'dddd D MMMM YYYY')`، `Validate::nationalCode('0499370899')`). در Dart نام توابع مثل JavaScript است (`formatJalali`، `isValidNationalCode`، …).

- **تاریخ شمسی:** تبدیل، قالب‌دهی، خواندن متن، سال کبیسه، «۳ ساعت پیش»
- **اعداد:** ارقام فارسی و عربی، جداکننده‌ی هزارگان، عدد به حروف، مبلغ به حروف
- **اعتبارسنجی:** کد ملی، موبایل، شماره کارت، شبا
- بدون هیچ وابستگی، حدود ۲۰۰ خط کد، تایپ TypeScript دارد

تبدیل تاریخ برای همه‌ی روزهای سال‌های ۱۳۰۰ تا ۱۵۰۰ با `Intl` مرورگر مقایسه و تأیید شده است.

## نصب

```bash
npm install github:arrantmarrow/persian-kit
```

## نمونه

```js
import {
  formatJalali, parseJalali, toJalali, toGregorian,
  toPersianDigits, addCommas, numberToWords, moneyToWords,
  isValidNationalCode, normalizeMobile, isValidCardNumber, isValidSheba,
  timeAgo,
} from 'persian-kit';

formatJalali(new Date(), 'dddd D MMMM YYYY');   // دوشنبه ۱۶ آذر ۱۴۰۵
formatJalali(new Date(), 'YYYY/MM/DD', { digits: 'en' }); // 1405/09/16
toJalali(2026, 12, 7);        // [1405, 9, 16]
toGregorian(1405, 9, 16);     // [2026, 12, 7]
parseJalali('۱۴۰۵-۹-۱۶');     // Date  (null اگر نامعتبر)

toPersianDigits('قیمت 1500');  // قیمت ۱۵۰۰
addCommas(1234567);            // 1,234,567
numberToWords(1250);           // یک هزار و دویست و پنجاه
moneyToWords(10000000);        // ده میلیون تومان

isValidNationalCode('0499370899'); // true
normalizeMobile('+98 912 345 6789'); // 09123456789
isValidCardNumber('4111 1111 1111 1111'); // true
isValidSheba('IR820540102680020817909002'); // true
timeAgo(new Date(Date.now() - 3 * 3600e3)); // ۳ ساعت پیش
```

### توکن‌های `formatJalali`

`YYYY` `YY` `MMMM` (نام ماه) `MM` `M` `DD` `D` `dddd` (نام روز هفته) `HH` `mm` `ss`

## اجرای تست

```bash
npm test                          # JavaScript
php php/tests/run.php             # PHP
cd dart && dart test              # Dart
```

هر سه نسخه با یک فایل تبدیل تاریخ (`fixtures/jalali.json`، ساخته‌شده از `Intl`) تست می‌شوند.

### نصب PHP و Dart

```bash
composer require arrantmarrow/persian-kit   # پس از ثبت در Packagist؛ فعلاً مخزن را به‌صورت path یا vcs اضافه کنید
```

در `pubspec.yaml`:

```yaml
dependencies:
  persian_kit:
    git:
      url: https://github.com/arrantmarrow/persian-kit
      path: dart
```

## مجوز

MIT
