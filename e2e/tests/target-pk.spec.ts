import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

test.describe('Target PK', { tag: '@target-pk' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('indikator ditambah, diubah, lalu dihapus', async ({ page }) => {
            const name = `Indikator uji ${uniqueSuffix()}`;
            page.on('dialog', (dialog) => dialog.accept());

            await page.goto('/dashboard');
            await page.getByRole('navigation', { name: 'Capaian' }).getByRole('link', { name: 'Target PK' }).click();
            await page.getByRole('link', { name: 'Tambah indikator' }).click();
            const panel = page.getByRole('dialog', { name: 'Tambah indikator' });
            await expect(panel.getByLabel('Nama indikator')).toBeFocused();
            await expect(panel.locator('#achievement')).toHaveText('Belum dapat dihitung');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await panel.getByLabel('Nama indikator').fill(name);
            await panel.getByLabel('Target').fill('200');
            await panel.getByLabel('Realisasi').fill('50');
            await expect(panel.locator('#achievement')).toHaveText('25%');
            await panel.getByLabel('Satuan').selectOption('persen');
            await expect(panel.locator('#comparison')).toContainText('ersentase lulus');
            await panel.getByLabel('Satuan').selectOption('orang');
            await panel.getByLabel('Tanggal data').fill('2026-06-30');
            await panel.getByRole('button', { name: 'Simpan indikator' }).click();

            const row = page.getByRole('row', { name: new RegExp(name) });
            await expect(row).toContainText('200 orang');
            await expect(row).toContainText('25%');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await row.getByRole('link', { name: `Ubah ${name}` }).click();
            const editPanel = page.getByRole('dialog', { name: 'Ubah indikator' });
            await editPanel.getByLabel('Realisasi').fill('');
            await editPanel.getByRole('button', { name: 'Simpan indikator' }).click();
            await expect(row).toContainText('Belum dapat dihitung');

            await row.getByRole('button', { name: `Hapus ${name}` }).click();
            await expect(page.getByText('Indikator dihapus.')).toBeVisible();
            await expect(row).toHaveCount(0);
        });

        test('panel nyaman dipakai di ponsel', async ({ page }) => {
            await page.setViewportSize({ width: 390, height: 844 });
            await page.goto('/performance-indicators?tambah=1');
            await expect(page.getByRole('dialog', { name: 'Tambah indikator' })).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });
    });

    test('pegawai biasa hanya melihat', async ({ page }) => {
        await login(page, accounts.employee);
        await page.goto('/performance-indicators?tambah=1');
        await expect(page.getByRole('heading', { name: /Target PK/, level: 1 })).toBeVisible();
        await expect(page.getByRole('dialog')).toHaveCount(0);
    });
});
