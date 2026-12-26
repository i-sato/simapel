import { expect, test } from '@playwright/test';
import { accounts, adminStorageState, login } from '../support/accounts';

test.describe('Log audit', { tag: '@audit' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('menampilkan dan menyaring catatan menurut aksi', async ({ page }) => {
            await page.goto('/dashboard');
            await page.locator('.account summary').click();
            await page.getByRole('link', { name: 'Log audit' }).click();
            await page.getByLabel('Aksi').selectOption({ label: 'Login berhasil' });
            await page.getByRole('button', { name: 'Terapkan' }).click();

            const rows = page.getByRole('region', { name: 'Catatan audit' }).locator('tbody tr');
            await expect(rows.first()).toContainText('Login berhasil');
            await expect(rows.filter({ hasNotText: 'Login berhasil' })).toHaveCount(0);
            expect(await page.content()).not.toContain(accounts.admin);
        });
    });

    test('pegawai biasa ditolak', async ({ page }) => {
        await login(page, accounts.employee);
        expect((await page.goto('/audit-logs'))?.status()).toBe(403);
    });
});
