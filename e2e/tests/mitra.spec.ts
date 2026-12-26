import { expect, test } from '@playwright/test';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

test.describe('Mitra dan wilayah kerja', { tag: '@mitra' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('mendaftarkan mitra, menolak duplikat, lalu mengubah wilayahnya', async ({ page }) => {
            const suffix = uniqueSuffix();
            const partner = `E2E Mitra Bali ${suffix}`;

            await page.goto('/dashboard');
            await page.getByRole('link', { name: 'Mitra dan lokasi' }).click();
            await page.getByRole('link', { name: 'Tambah mitra' }).click();
            const panel = page.getByRole('dialog');
            await expect(panel.getByLabel('Nama mitra')).toBeFocused();
            await panel.getByLabel('Nama mitra').fill(partner);
            await panel.getByLabel('Wilayah').selectOption('bali');
            await panel.getByRole('button', { name: 'Simpan mitra' }).click();
            await expect(page.getByRole('status').filter({ hasText: 'Mitra didaftarkan' })).toBeVisible();

            // Duplikat (beda huruf besar/kecil dan spasi) ditolak.
            await page.getByRole('link', { name: 'Tambah mitra' }).click();
            await panel.getByLabel('Nama mitra').fill(partner.toUpperCase().replace(' ', '  '));
            await panel.getByLabel('Wilayah').selectOption('diy');
            await panel.getByRole('button', { name: 'Simpan mitra' }).click();
            await expect(panel.getByRole('alert')).toContainText('sudah terdaftar');
            page.once('dialog', (dialog) => dialog.accept());
            await page.keyboard.press('Escape');
            await expect(panel).toHaveCount(0);

            await page.getByLabel('Cari mitra').fill(partner);
            await page.getByRole('button', { name: 'Terapkan' }).click();
            await page.getByRole('link', { name: `Ubah ${partner}` }).click();
            await panel.getByLabel('Wilayah').selectOption('jawa_tengah');
            await panel.getByRole('button', { name: 'Simpan mitra' }).click();
            await expect(page.getByRole('status').filter({ hasText: 'Mitra diperbarui' })).toBeVisible();
            await expect(page.getByRole('row', { name: new RegExp(partner) })).toContainText('Jawa Tengah');
        });
    });

    test('pegawai biasa melihat daftar mitra tanpa formulir tambah', async ({ page }) => {
        await login(page, accounts.employee);
        await page.getByRole('link', { name: 'Mitra dan lokasi' }).click();

        await expect(page.getByRole('heading', { name: 'Mitra dan lokasi', level: 1 })).toBeVisible();
        await expect(page.getByRole('link', { name: 'Tambah mitra' })).toHaveCount(0);
    });
});
