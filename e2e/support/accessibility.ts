import type { Page } from '@playwright/test';

/**
 * Pemeriksaan aksesibilitas dasar tanpa dependensi tambahan: bahasa dan judul
 * halaman, satu h1, nama setiap kontrol, label isian, target klik 44px, gulir
 * horizontal, dan kontras teks 4,5:1. Bukan pengganti audit WCAG lengkap.
 */
export async function findAccessibilityIssues(page: Page): Promise<string[]> {
    return page.evaluate(() => {
        const issues: string[] = [];
        const describe = (element: Element) => `${element.tagName.toLowerCase()} "${(element.textContent ?? '').trim().slice(0, 40)}"`;
        const isVisible = (element: Element) => element.checkVisibility({ visibilityProperty: true }) && element.closest('.sr-only, .skip-link') === null;

        if (document.documentElement.lang !== 'id') issues.push('lang bukan "id"');
        if (document.title.trim() === '') issues.push('judul halaman kosong');
        if (document.querySelectorAll('h1').length !== 1) issues.push('jumlah h1 bukan 1');
        if (document.querySelectorAll('main').length !== 1) issues.push('jumlah main bukan 1');
        if (document.documentElement.scrollWidth > window.innerWidth) issues.push('ada gulir horizontal');

        // <select hidden> hanya menyimpan nilai; isian pencarian penggantinya ikut diperiksa di sini.
        for (const field of document.querySelectorAll<HTMLInputElement | HTMLSelectElement>('input:not([type=hidden]), select:not([hidden])')) {
            if (!field.labels?.length) issues.push(`isian tanpa label: ${field.name}`);
        }

        for (const control of [...document.querySelectorAll('a[href], button, summary, select, input:not([type=hidden])')].filter(isVisible)) {
            const isField = control.matches('input, select');
            const name = control.getAttribute('aria-label') ?? control.textContent ?? '';
            if (!isField && name.trim() === '') issues.push(`kontrol tanpa nama: ${control.outerHTML.slice(0, 80)}`);

            // Tautan di dalam sel tabel dikecualikan seperti tautan dalam teks (WCAG 2.5.8).
            // Kotak centang dan pilihan radio diklik lewat label yang membungkusnya.
            const target = control.matches('[type=checkbox], [type=radio]') ? (control.closest('label') ?? control) : control;
            if (!control.closest('td') && !control.matches('.brand') && target.getBoundingClientRect().height < 43.5) {
                issues.push(`target klik kurang dari 44px: ${describe(control)}`);
            }
        }

        const parse = (color: string) => (color.match(/[\d.]+/g) ?? []).map(Number);
        const luminance = (color: number[]) => {
            const [r = 0, g = 0, b = 0] = color.slice(0, 3).map((value) => {
                const channel = value / 255;
                return channel <= 0.03928 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
            });
            return 0.2126 * r + 0.7152 * g + 0.0722 * b;
        };
        const backgroundOf = (element: Element | null): number[] => {
            for (let current = element; current; current = current.parentElement) {
                const color = parse(getComputedStyle(current).backgroundColor);
                if ((color[3] ?? 1) === 1) return color;
            }
            return [255, 255, 255];
        };

        for (const element of [...document.querySelectorAll('body *')].filter(isVisible)) {
            const hasText = [...element.childNodes].some((node) => node.nodeType === Node.TEXT_NODE && node.textContent?.trim());
            if (!hasText || element.closest('[aria-disabled=true], option')) continue;

            const [first = 0, second = 0] = [luminance(parse(getComputedStyle(element).color)), luminance(backgroundOf(element))].sort((a, b) => b - a);
            const ratio = (first + 0.05) / (second + 0.05);
            if (ratio < 4.5) issues.push(`kontras ${ratio.toFixed(2)}: ${describe(element)}`);
        }

        return issues;
    });
}
