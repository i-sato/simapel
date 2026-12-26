import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, e2ePassword, login, maskNip } from '../support/accounts';

test.describe('Keamanan akun', { tag: '@account' }, () => {
    test('kata sandi awal wajib diganti sebelum memakai aplikasi', async ({ page }) => {
        await login(page, accounts.mustChangePassword);

        await expect(page).toHaveURL(/\/account\/password$/);
        await expect(page.getByRole('alert').filter({ hasText: 'Ganti kata sandi awal' })).toBeVisible();

        await page.goto('/dashboard');
        await expect(page).toHaveURL(/\/account\/password$/);

        const newPassword = `${e2ePassword()}Z9`;
        await page.getByLabel('Kata sandi saat ini').fill(e2ePassword());
        await page.getByLabel('Kata sandi baru', { exact: true }).fill(newPassword);
        await page.getByLabel('Ulangi kata sandi baru').fill(newPassword);
        await page.getByRole('button', { name: 'Simpan kata sandi baru' }).click();

        await expect(page).toHaveURL(/\/dashboard$/);
        await expect(page.getByRole('status')).toContainText('Kata sandi berhasil diganti');
    });

    test.describe('dengan sesi admin', () => {
        test.use({ storageState: adminStorageState });

        test('NIP pada akun sendiri tampil tersamar', async ({ page }) => {
            await page.goto('/account/password');

            await expect(page.getByRole('heading', { name: 'Akun Anda' })).toBeVisible();
            await expect(page.getByText(maskNip(accounts.admin))).toBeVisible();
            expect(await page.content()).not.toContain(accounts.admin);
        });

        test('setiap isian kata sandi dapat ditampilkan sendiri-sendiri', async ({ page }) => {
            await page.goto('/account/password');
            const fields = ['current_password', 'password', 'password_confirmation'];

            for (const field of fields) {
                await page.locator(`#${field}`).fill('Contoh-Sandi');
                await page.locator(`.password-toggle[aria-controls="${field}"]`).click();
                await expect(page.locator(`#${field}`)).toHaveAttribute('type', 'text');
                await expect(page.locator('input[type="text"][autocomplete$="password"]')).toHaveCount(1);
                expect(await findAccessibilityIssues(page)).toEqual([]);
                await page.locator(`.password-toggle[aria-controls="${field}"]`).click();
                await expect(page.locator(`#${field}`)).toHaveAttribute('type', 'password');
            }
        });

        test('kata sandi lemah ditolak dengan pesan berbahasa Indonesia', async ({ page }) => {
            await page.goto('/account/password');
            await page.getByLabel('Kata sandi saat ini').fill(e2ePassword());
            await page.getByLabel('Kata sandi baru', { exact: true }).fill('lemahsekali');
            await page.getByLabel('Ulangi kata sandi baru').fill('lemahsekali');
            await page.getByRole('button', { name: 'Simpan kata sandi baru' }).click();

            await expect(page).toHaveURL(/\/account\/password$/);
            await expect(page.getByRole('alert')).toContainText('kata sandi baru');
        });
    });
});
