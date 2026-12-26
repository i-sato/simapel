import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

test.describe('Tema pelatihan', { tag: '@tema' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('tema ditambah, tema serupa ditolak, lalu diubah dan dinonaktifkan', async ({ page }) => {
            const name = `Tema Uji ${uniqueSuffix()}`;
            await page.goto('/dashboard');
            await page.getByRole('navigation', { name: 'Data' }).getByRole('link', { name: 'Tema pelatihan' }).click();
            await page.getByRole('link', { name: 'Tambah tema' }).click();
            await expect(page.getByLabel('Nama tema')).toBeFocused();
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await page.getByLabel('Nama tema').fill(name);
            await page.getByRole('button', { name: 'Simpan tema' }).click();
            await expect(page.getByText('Tema ditambahkan.')).toBeVisible();

            await page.goto('/themes?tambah=1');
            await page.getByLabel('Nama tema').fill(name.toUpperCase());
            await page.getByRole('button', { name: 'Simpan tema' }).click();
            await expect(page.getByRole('alert')).toContainText(`Tema serupa sudah terdaftar: "${name}".`);
            await page.getByRole('link', { name: 'Tutup' }).click();

            await page.getByLabel('Cari tema').fill(name);
            await page.getByRole('button', { name: 'Terapkan' }).click();
            await page.getByRole('link', { name: `Ubah ${name}` }).click();
            await page.getByLabel('Nama tema').fill(`${name} Lanjutan`);
            await page.getByRole('button', { name: 'Simpan tema' }).click();
            await expect(page.getByText('Tema diperbarui.')).toBeVisible();

            await page.goto(`/themes?q=${encodeURIComponent(name)}`);
            await page.getByRole('button', { name: `Nonaktifkan ${name} Lanjutan` }).click();
            await expect(page.getByRole('row', { name: new RegExp(name) })).toContainText('Nonaktif');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.setViewportSize({ width: 390, height: 844 });
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });
    });

    test('pegawai biasa tidak dapat membuka daftar tema', async ({ page }) => {
        await login(page, accounts.employee);
        await expect(page.getByRole('link', { name: 'Tema pelatihan' })).toHaveCount(0);
        expect((await page.goto('/themes'))?.status()).toBe(403);
    });
});
