export const MONTHS: string[];
export const WEEKDAYS: string[];
export function toJalali(gy: number, gm: number, gd: number): [number, number, number];
export function toGregorian(jy: number, jm: number, jd: number): [number, number, number];
export function isJalaliLeap(jy: number): boolean;
export function daysInJalaliMonth(jy: number, jm: number): number;
export function isValidJalali(jy: number, jm: number, jd: number): boolean;
export function jalaliParts(date?: Date): { year: number; month: number; day: number; weekday: number };
export function fromJalali(jy: number, jm: number, jd: number): Date;

export function toPersianDigits(input: string | number): string;
export function toEnglishDigits(input: string | number): string;
export function addCommas(input: string | number, sep?: string): string;
export function parseNumber(input: string | number): number;
export function normalizeLetters(input: string): string;

export function numberToWords(input: number | bigint | string): string;
export function moneyToWords(amount: number | bigint | string, unit?: string): string;

export function formatJalali(date?: Date, pattern?: string, options?: { digits?: 'fa' | 'en' }): string;
export function parseJalali(text: string): Date | null;
export function timeAgo(date: Date, now?: Date): string;

export function isValidNationalCode(input: string | number): boolean;
export function normalizeMobile(input: string): string | null;
export function isValidMobile(input: string): boolean;
export function isValidCardNumber(input: string | number): boolean;
export function isValidSheba(input: string): boolean;
