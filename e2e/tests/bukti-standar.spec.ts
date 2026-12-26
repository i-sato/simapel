import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login } from '../support/accounts';

test.describe('Daftar bukti standar', { tag: '@bukti-standar' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('dibuka dari menu akun dan disimpan dari panel samping', async ({ page }) => {
            await page.goto('/dashboard');
            await page.locator('.account summary').click();
            await page.getByRole('link', { name: 'Daftar bukti standar' }).click();
            await expect(page.getByRole('row', { name: /BA Peserta/ })).toContainText('Wajib');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.getByRole('link', { name: 'Ubah BA Peserta' }).click();
            const panel = page.getByRole('dialog', { name: 'Ubah bukti standar' });
            await expect(panel.getByLabel('Nama bukti')).toBeFocused();
            expect(await findAccessibilityIssues(page)).toEqual([]);
            // Disimpan tanpa perubahan agar daftar di database lokal tetap sama.
            await panel.getByRole('button', { name: 'Simpan bukti standar' }).click();
            await expect(page.getByText('Bukti standar disimpan.')).toBeVisible();
        });

        test('nama yang sama ditolak dan isian tetap ada', async ({ page }) => {
            await page.goto('/standard-evidences?tambah=1');
            const panel = page.getByRole('dialog', { name: 'Tambah bukti standar' });
            await panel.getByLabel('Nama bukti').fill('BA Peserta');
            await panel.getByLabel('Jenis').selectOption('ba');
            await panel.getByRole('button', { name: 'Simpan bukti standar' }).click();

            await expect(panel.getByLabel('Nama bukti')).toHaveValue('BA Peserta');
            await expect(panel.getByLabel('Nama bukti')).toHaveAttribute('aria-invalid', 'true');
        });
    });

    test('pegawai biasa ditolak', async ({ page }) => {
        await login(page, accounts.employee);
        expect((await page.goto('/standard-evidences'))?.status()).toBe(403);
    });
});
