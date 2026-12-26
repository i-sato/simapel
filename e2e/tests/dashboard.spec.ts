import { expect, test } from '@playwright/test';
import { accounts, adminStorageState, login, maskNip } from '../support/accounts';

test.describe('Dasbor', { tag: '@dashboard' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('ringkasan akun hanya menampilkan NIP tersamar', async ({ page }) => {
            await page.goto('/dashboard');

            await expect(page.getByRole('heading', { name: 'Akun Anda' })).toBeVisible();
            await expect(page.getByText(maskNip(accounts.admin))).toBeVisible();
            await expect(page.getByRole('definition').filter({ hasText: 'Super Admin' })).toBeVisible();
            expect(await page.content()).not.toContain(accounts.admin);
        });

        test('langkah persiapan membuka halaman mitra', async ({ page }) => {
            await page.goto('/dashboard');

            const steps = page.getByRole('region', { name: 'Siapkan data dasar' });
            await expect(steps.getByRole('link', { name: 'Tambah pegawai' })).toBeVisible();
            await steps.getByRole('link', { name: 'Tambah mitra' }).click();
            await expect(page.getByRole('heading', { name: 'Mitra dan lokasi', level: 1 })).toBeVisible();
        });
    });

    test('pegawai biasa melihat akunnya tanpa langkah persiapan', async ({ page }) => {
        await login(page, accounts.employee);
        await expect(page).toHaveURL(/\/dashboard$/);

        await expect(page.getByRole('heading', { name: 'Akun Anda' })).toBeVisible();
        await expect(page.getByRole('heading', { name: 'Siapkan data dasar' })).toHaveCount(0);
    });
});
