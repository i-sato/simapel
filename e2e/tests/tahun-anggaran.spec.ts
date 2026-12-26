import { expect, test } from '@playwright/test';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

const year = new Date().getFullYear();

test.describe('Tahun anggaran dan akademi', { tag: '@tahun-anggaran' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('menambah, mengubah, menonaktifkan, dan menghapus akademi', async ({ page }) => {
            const code = `U${uniqueSuffix()}`.slice(0, 20);
            page.on('dialog', (dialog) => dialog.accept());

            await page.goto('/dashboard');
            await page.locator('.year-picker summary').click();
            await page.getByRole('link', { name: 'Kelola tahun anggaran dan akademi' }).click();
            await page.getByRole('link', { name: `TA ${year}` }).click();

            await page.getByRole('link', { name: 'Tambah akademi' }).click();
            const panel = page.getByRole('dialog');
            await expect(panel.getByLabel('Singkatan')).toBeFocused();
            await panel.getByLabel('Singkatan').fill(code);
            await panel.getByRole('button', { name: 'Simpan akademi' }).click();
            const row = page.getByRole('row', { name: new RegExp(code) });
            await expect(row).toContainText('Nama belum diisi');

            await row.getByRole('link', { name: `Ubah ${code}` }).click();
            await panel.getByLabel('Nama lengkap').fill('Akademi Uji');
            await panel.getByLabel('Kriteria onboarding').fill('Minimal 90% modul');
            await panel.getByRole('button', { name: 'Simpan akademi' }).click();
            await expect(row).toContainText('Akademi Uji');
            await expect(row).toContainText('Minimal 90% modul');

            await row.getByRole('button', { name: `Nonaktifkan ${code}` }).click();
            await expect(row).toContainText('Nonaktif');
            await row.getByRole('button', { name: `Hapus ${code}` }).click();
            await expect(page.getByRole('status')).toContainText(`${code} dihapus`);
            await expect(row).toHaveCount(0);
        });

        test('tahun yang sudah ada ditolak di panelnya', async ({ page }) => {
            await page.goto('/fiscal-years');
            await page.getByRole('link', { name: 'Tambah tahun anggaran' }).click();
            const panel = page.getByRole('dialog');
            await panel.getByLabel('Tahun', { exact: true }).fill(String(year));
            await panel.getByRole('button', { name: 'Simpan tahun anggaran' }).click();

            await expect(panel.getByRole('alert')).toHaveText(`TA ${year} sudah ada.`);
        });

        test('pemilih tahun anggaran dapat dipakai dengan keyboard', async ({ page }) => {
            await page.goto('/trainings');
            await page.locator('.year-picker summary').focus();
            await page.keyboard.press('Enter');
            await page.getByRole('button', { name: new RegExp(`^TA ${year}`) }).press('Enter');

            await expect(page).toHaveURL(/\/trainings$/);
            await expect(page.locator('.year-picker summary')).toContainText(`TA ${year}`);
        });
    });

    test('pegawai biasa tidak melihat pengelolaan tahun anggaran', async ({ page }) => {
        await login(page, accounts.employee);
        await page.locator('.year-picker summary').click();

        await expect(page.getByRole('link', { name: 'Kelola tahun anggaran' })).toHaveCount(0);
        expect((await page.goto('/fiscal-years'))?.status()).toBe(403);
    });
});
