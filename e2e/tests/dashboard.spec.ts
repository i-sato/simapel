import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login } from '../support/accounts';
import { createDraft, today } from '../support/executions';

test.describe('Dasbor', { tag: '@dashboard' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        // Langkah persiapan hilang setelah semuanya terisi, jadi isinya diuji di DashboardTest (PHPUnit).
        test('menu membuka daftar pelatihan tahun anggaran terpilih', async ({ page }) => {
            await page.goto('/dashboard');

            await page.getByRole('navigation', { name: 'Kerja harian' }).getByRole('link', { name: 'Pelatihan', exact: true }).click();
            await expect(page.getByRole('heading', { name: 'Pelatihan', level: 1 })).toBeVisible();
        });

        test('pelatihan yang berjalan menampilkan kelengkapannya', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Berjalan', start: today(), end: today() });
            await page.goto('/dashboard');

            await expect(page.getByRole('region', { name: 'Pelaksanaan minggu ini' }).getByRole('region', { name: location })).toBeVisible();
            const row = page.getByRole('region', { name: 'Sedang berjalan' }).getByRole('row').filter({ hasText: location });
            await expect(row).toContainText('0 dari 5 lengkap');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await row.getByRole('link', { name: 'GTA · Berjalan' }).click();
            const panel = page.getByRole('dialog', { name: 'GTA · Berjalan' });
            await expect(panel).toContainText(location);
            await expect(panel.getByRole('listitem').filter({ hasText: 'Laporan' })).toContainText('Diisi setelah selesai');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await panel.getByRole('link', { name: 'Isi tautan BA Peserta' }).click();
            await page.getByLabel('Tautan bukti').fill('https://contoh.test/ba');
            await page.getByRole('button', { name: 'Simpan bukti' }).click();
            await page.goto('/dashboard');
            await expect(row).toContainText('1 dari 5 lengkap');
        });

        test('lonceng membuka daftar tindakan dan mengembalikan fokus', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Tindakan', start: today(), end: today() });
            const bell = page.getByRole('button', { name: /^Perlu tindakan, \d+ tindakan$/ });
            const panel = page.getByRole('dialog', { name: 'Perlu tindakan' });

            // Lonceng tersedia di semua halaman, bukan hanya dasbor.
            await page.goto('/partners');
            await bell.click();
            const item = panel.getByRole('region', { name: /^BA, SK, dan ST Peserta/ }).getByRole('listitem').filter({ hasText: location });
            await expect(item).toContainText('BA, SK, dan ST Peserta belum ada');
            await expect(item).toContainText('Dimulai hari ini');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.keyboard.press('Escape');
            await expect(panel).toBeHidden();
            await expect(bell).toBeFocused();
            await bell.click();
            await page.mouse.click(200, 400);
            await expect(panel).toBeHidden();

            await page.goto('/dashboard');
            await page.getByRole('button', { name: /^Lihat semua tindakan/ }).click();
            await item.getByRole('link', { name: 'Lengkapi bukti' }).click();
            await expect(page.getByRole('dialog', { name: 'Ubah bukti' })).toBeVisible();
        });

        test('kegagalan memuat daftar tindakan dijelaskan', async ({ page }) => {
            await page.route('**/actions', (route) => route.fulfill({ status: 500, body: '' }));
            await page.goto('/partners');
            await page.getByRole('button', { name: /^Perlu tindakan/ }).click();

            await expect(page.getByRole('dialog', { name: 'Perlu tindakan' })).toContainText('Daftar tindakan tidak dapat dimuat.');
            await page.getByRole('button', { name: 'Tutup', exact: true }).click();
            await expect(page.getByRole('dialog', { name: 'Perlu tindakan' })).toBeHidden();
        });

        test('rentang dan penyaring mengubah isi linimasa', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Linimasa', start: today(), end: today() });
            await page.goto('/dashboard');
            const row = page.locator('.timeline').getByRole('region', { name: location });

            await page.getByRole('link', { name: 'Rentang berikutnya' }).click();
            await expect(page.getByRole('heading', { name: 'Pelaksanaan minggu ini' })).toHaveCount(0);
            await expect(row).toHaveCount(0);

            await page.getByLabel('Rentang waktu').selectOption({ index: 0 });
            await page.getByLabel('Wilayah').selectOption('jawa_tengah');
            await page.getByRole('button', { name: 'Terapkan' }).click();
            await expect(row).toBeVisible();

            await page.getByLabel('Wilayah').selectOption('bali');
            await page.getByRole('button', { name: 'Terapkan' }).click();
            await expect(row).toHaveCount(0);
        });

        test.describe('di ponsel', () => {
            test.use({ viewport: { width: 390, height: 844 } });

            test('linimasa menjadi daftar dan panel tindakan selebar layar', async ({ page }) => {
                const location = await createDraft(page, { theme: 'Ponsel', start: today(), end: today() });
                await page.goto('/dashboard');

                await expect(page.locator('.timeline')).toBeHidden();
                await expect(page.locator('.schedule-list').getByRole('region', { name: location })).toBeVisible();
                expect(await findAccessibilityIssues(page)).toEqual([]);

                await page.getByRole('button', { name: /^Perlu tindakan/ }).click();
                const panel = page.getByRole('dialog', { name: 'Perlu tindakan' });
                await expect(panel).toContainText(location);
                expect((await panel.boundingBox())?.width).toBe(390);
            });
        });
    });

    test('pegawai biasa memantau tanpa lonceng dan tombol pengisian', async ({ page }) => {
        await login(page, accounts.employee);
        await expect(page).toHaveURL(/\/dashboard$/);

        await expect(page.getByRole('heading', { name: 'Dasbor', level: 1 })).toBeVisible();
        await expect(page.getByRole('heading', { name: 'Mulai dari pelaksanaan pertama' })).toHaveCount(0);
        await expect(page.getByRole('button', { name: /^Perlu tindakan/ })).toHaveCount(0);
    });
});
