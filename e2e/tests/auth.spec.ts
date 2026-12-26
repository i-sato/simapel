import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, expectGenericLoginError, login } from '../support/accounts';

test.describe('Autentikasi', { tag: '@auth' }, () => {
    test('pengunjung diarahkan ke halaman masuk', async ({ page }) => {
        await page.goto('/dashboard');

        await expect(page).toHaveURL(/\/login$/);
        await expect(page.getByRole('heading', { name: 'SIMAPEL', level: 1 })).toBeVisible();
    });

    test('NIP harus 18 digit sebelum formulir dikirim', async ({ page }) => {
        await page.goto('/login');
        const nip = page.getByLabel('NIP', { exact: true });
        await nip.fill('12345');

        expect(await nip.evaluate((input: HTMLInputElement) => input.checkValidity())).toBe(false);
    });

    test('isian NIP hanya menerima angka', async ({ page }) => {
        await page.goto('/login');
        const nip = page.getByLabel('NIP', { exact: true });
        await nip.pressSequentially('99ab99');

        await expect(nip).toHaveValue('9999');
        await expect(page.getByRole('status')).toBeHidden();
    });

    test('kredensial salah ditolak dengan pesan umum', async ({ page }) => {
        const unknownNip = `9999${Date.now().toString().slice(-14).padStart(14, '0')}`;
        await login(page, unknownNip, 'Bukan-Sandi-2026!');

        await expectGenericLoginError(page);
        expect(await findAccessibilityIssues(page)).toEqual([]);
    });

    test('akun nonaktif tidak dapat masuk', async ({ page }) => {
        await login(page, accounts.inactive);

        await expectGenericLoginError(page);
    });

    test('kata sandi dapat ditampilkan lalu disembunyikan', async ({ page }) => {
        await page.goto('/login');
        const password = page.getByLabel('Kata sandi', { exact: true });
        await password.fill('Contoh-Sandi');

        await page.getByRole('button', { name: 'Tampilkan kata sandi' }).click();
        await expect(password).toHaveAttribute('type', 'text');
        await expect(page.locator('.password-toggle .icon:visible')).toHaveCount(1);
        await page.getByRole('button', { name: 'Sembunyikan kata sandi' }).click();
        await expect(password).toHaveAttribute('type', 'password');
    });

    test('masuk lalu keluar', async ({ page }) => {
        await login(page, accounts.admin);
        await expect(page.getByRole('heading', { name: 'Dasbor', level: 1 })).toBeVisible();

        await page.locator('.account summary').click();
        await page.getByRole('button', { name: 'Keluar' }).click();

        await expect(page).toHaveURL(/\/login$/);
        await expect(page.getByRole('status')).toHaveText('Anda telah keluar dari SIMAPEL.');
    });
});
