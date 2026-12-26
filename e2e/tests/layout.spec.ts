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

    for (const path of ['/partners', '/fiscal-years', '/standard-evidences', '/performance-indicators']) {
        test(`panel tambah di ${path} tertutup dengan klik di luar`, async ({ page }) => {
            const panel = page.getByRole('dialog');
            const input = panel.locator('input:not([type=hidden]), textarea').first();
            const questions: string[] = [];
            let answer = false;
            page.on('dialog', async (dialog) => {
                questions.push(dialog.message());
                await (answer ? dialog.accept() : dialog.dismiss());
            });

            await page.goto(`${path}?tambah=1`);
            await panel.getByRole('heading').first().click();
            await expect(panel).toBeVisible();
            await page.mouse.click(200, 400);
            await expect(panel).toHaveCount(0);
            await expect(page).toHaveURL(new RegExp(`${path}(\\?ta=\\d+)?$`));
            expect(questions).toEqual([]);

            // Isian yang belum disimpan tidak hilang tanpa persetujuan.
            await page.goto(`${path}?tambah=1`);
            await input.fill('2099');
            await page.mouse.click(200, 400);
            await expect.poll(() => questions).toEqual(['Isian belum disimpan. Tutup tanpa menyimpan?']);
            await expect(input).toHaveValue('2099');
            answer = true;
            await page.mouse.click(200, 400);
            await expect(panel).toHaveCount(0);
        });
    }

    test('memblok teks isian sampai keluar panel tidak menutupnya', async ({ page }) => {
        await page.goto('/partners?tambah=1');
        const input = page.getByRole('dialog').getByLabel('Nama mitra');
        const box = await input.boundingBox();
        await page.mouse.move(box!.x + 40, box!.y + box!.height / 2);
        await page.mouse.down();
        await page.mouse.move(200, 400);
        await page.mouse.up();

        await expect(input).toBeVisible();
        await expect(page).toHaveURL(/tambah=1/);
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
