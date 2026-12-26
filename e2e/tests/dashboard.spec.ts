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

        // Langkah persiapan hilang setelah semuanya terisi, jadi isinya diuji di DashboardTest (PHPUnit).
        test('menu membuka daftar pelatihan tahun anggaran terpilih', async ({ page }) => {
            await page.goto('/dashboard');

            await page.getByRole('navigation', { name: 'Kerja harian' }).getByRole('link', { name: 'Pelatihan' }).click();
            await expect(page.getByRole('heading', { name: 'Pelatihan', level: 1 })).toBeVisible();
        });
    });

    test('pegawai biasa melihat akunnya tanpa langkah persiapan', async ({ page }) => {
        await login(page, accounts.employee);
        await expect(page).toHaveURL(/\/dashboard$/);

        await expect(page.getByRole('heading', { name: 'Akun Anda' })).toBeVisible();
        await expect(page.getByRole('heading', { name: 'Mulai dari pelaksanaan pertama' })).toHaveCount(0);
    });
});
