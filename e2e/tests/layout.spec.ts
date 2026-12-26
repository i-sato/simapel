import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { adminStorageState } from '../support/accounts';

test.describe('Tata letak', { tag: '@layout' }, () => {
    test.use({ storageState: adminStorageState });

    test('menu samping menandai halaman aktif', async ({ page }) => {
        await page.goto('/dashboard');

        const nav = page.getByRole('navigation', { name: 'Kerja harian' });
        await expect(nav.getByRole('link', { name: 'Dasbor' })).toHaveAttribute('aria-current', 'page');
    });

    test('tautan lewati konten dapat dijangkau dengan keyboard', async ({ page }) => {
        await page.goto('/dashboard');
        await page.keyboard.press('Tab');

        await expect(page.getByRole('link', { name: 'Lewati ke konten utama' })).toBeFocused();
    });

    test('layar ponsel tidak memiliki gulir horizontal', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });
        await page.goto('/dashboard');

        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        expect(overflow).toBeLessThanOrEqual(0);
    });

    test('menu ponsel terbuka, memindahkan fokus, dan tertutup dengan Escape', async ({ page }) => {
        await page.setViewportSize({ width: 390, height: 844 });
        await page.goto('/dashboard');

        const toggle = page.getByRole('button', { name: 'Buka menu' });
        await toggle.click();
        await expect(page.getByRole('button', { name: 'Tutup menu' })).toBeFocused();
        await expect(page.getByRole('link', { name: 'Mitra dan lokasi' })).toBeVisible();
        await expect(page.getByRole('button', { name: 'Keluar' })).toBeVisible();

        await page.keyboard.press('Escape');
        await expect(toggle).toBeFocused();
        await expect(page.getByRole('link', { name: 'Mitra dan lokasi' })).toBeHidden();
    });

    test('menu akun dapat dipakai dengan keyboard', async ({ page }) => {
        await page.goto('/dashboard');
        const summary = page.locator('.account summary');

        await summary.focus();
        await page.keyboard.press('Enter');
        await expect(page.getByRole('link', { name: 'Keamanan akun' })).toBeVisible();
        await page.keyboard.press('Escape');
        await expect(page.getByRole('link', { name: 'Keamanan akun' })).toBeHidden();
        await expect(summary).toBeFocused();
    });

    test('font Poppins dan ikon dimuat dari SIMAPEL sendiri', async ({ page }) => {
        const requested: string[] = [];
        page.on('request', (request) => requested.push(new URL(request.url()).origin));
        await page.goto('/login');
        await page.goto('/dashboard');

        expect(await page.evaluate(async () => (await document.fonts.load('400 14px Poppins')).length)).toBeGreaterThan(0);
        expect([...new Set(requested)]).toEqual([new URL(page.url()).origin]);
    });

    for (const width of [1280, 390]) {
        for (const path of ['/dashboard', '/partners', '/partners?tambah=1', '/employees', '/employees/create', '/employees/import', '/account/password', '/trainings', '/executions/create', '/fiscal-years', '/fiscal-years?tambah=1', '/fiscal-years?tambah-akademi=1', '/audit-logs']) {
            test(`aksesibilitas dasar ${path} pada lebar ${width}px`, async ({ page }) => {
                await page.setViewportSize({ width, height: 900 });
                await page.goto(path);

                expect(await findAccessibilityIssues(page)).toEqual([]);
            });
        }
    }
});
