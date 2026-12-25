import { expect, test } from '@playwright/test';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

test.describe('Mitra dan wilayah kerja', { tag: '@mitra' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('mendaftarkan mitra, menolak duplikat, lalu mengubah wilayahnya', async ({ page }) => {
            const suffix = uniqueSuffix();
            const partner = `E2E Mitra Bali ${suffix}`;

            await page.goto('/dashboard');
            await expect(page.getByText('Wilayah kerja: DIY, Jawa Tengah, dan Bali')).toBeVisible();
            await page.getByRole('link', { name: 'Mitra', exact: true }).click();
            await page.getByLabel('Nama mitra').fill(partner);
            await page.getByLabel('Wilayah kerja').selectOption('bali');
            await page.getByRole('button', { name: 'Tambah mitra' }).click();
            await expect(page.getByRole('status').filter({ hasText: 'Mitra didaftarkan' })).toBeVisible();

            // Duplikat (beda huruf besar/kecil dan spasi) ditolak.
            await page.getByLabel('Nama mitra').fill(partner.toUpperCase().replace(' ', '  '));
            await page.getByLabel('Wilayah kerja').selectOption('diy');
            await page.getByRole('button', { name: 'Tambah mitra' }).click();
            await expect(page.getByText(/sudah terdaftar/).first()).toBeVisible();

            await page.goto('/partners');
            await page.getByLabel('Cari mitra').fill(partner);
            await page.getByRole('button', { name: 'Cari' }).click();
            await page.getByRole('link', { name: `Ubah ${partner}` }).click();
            const row = page.getByRole('row').filter({ has: page.getByRole('button', { name: 'Simpan' }) });
            await row.getByLabel('Wilayah kerja').selectOption('jawa_tengah');
            await row.getByRole('button', { name: 'Simpan' }).click();
            await expect(page.getByRole('status').filter({ hasText: 'Mitra diperbarui' })).toBeVisible();
            await expect(page.getByRole('row', { name: new RegExp(partner) })).toContainText('Jawa Tengah');
        });
    });

    test('pegawai biasa melihat daftar mitra tanpa formulir tambah', async ({ page }) => {
        await login(page, accounts.employee);
        await page.getByRole('link', { name: 'Mitra' }).click();

        await expect(page.getByRole('heading', { name: 'Mitra', level: 1 })).toBeVisible();
        await expect(page.getByRole('heading', { name: 'Tambah mitra' })).toHaveCount(0);
    });
});
