import { expect, test, type Page } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

const year = new Date().getFullYear();

async function fillTraining(page: Page, index: number, academy: string, theme: string, from: string, until: string): Promise<void> {
    const training = page.locator('[data-training]').nth(index);
    // Singkatan yang sama dapat ada di beberapa tahun anggaran; hanya milik tahun pelaksanaan yang dapat dipilih.
    const choice = training.getByLabel('Akademi').locator('optgroup:not([disabled]) option').filter({ hasText: academy });
    await expect(choice).toHaveCount(1);
    await training.getByLabel('Akademi').selectOption(await choice.getAttribute('value'));
    await training.getByLabel('Tema').fill(theme);
    await training.getByLabel('Level').selectOption('dasar');
    await training.getByLabel('Tanggal mulai pelaksanaan').fill(from);
    await training.getByLabel('Tanggal selesai pelaksanaan').fill(until);
}

async function fillPlace(page: Page, location: string): Promise<void> {
    await page.goto('/executions/create');
    await page.getByLabel('Mode penyelenggaraan').selectOption('luring');
    await page.getByLabel('Wilayah', { exact: true }).selectOption('jawa_tengah');
    await page.getByLabel('Lokasi', { exact: true }).fill(location);
    await page.getByLabel('Tanggal mulai periode').fill(`${year}-05-04`);
    await page.getByLabel('Tanggal selesai periode').fill(`${year}-05-08`);
}

test.describe('Pelaksanaan dan pelatihan', { tag: '@pelaksanaan' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('rencana disusun, dikembalikan, diperbaiki, lalu ditetapkan', async ({ page }) => {
            const location = `Kab. Uji ${uniqueSuffix()}`;
            page.on('dialog', (dialog) => dialog.accept());

            await fillPlace(page, location);
            await expect(page.getByText(`Terpilih: 4–8 Mei ${year} (5 hari)`)).toBeVisible();
            await fillTraining(page, 0, 'GTA', 'VD', `${year}-05-04`, `${year}-05-07`);
            await page.getByRole('button', { name: 'Tambah pelatihan' }).click();
            await fillTraining(page, 1, 'KDD', 'PDAI', `${year}-05-09`, `${year}-05-09`);
            await expect(page.getByText(`Tanggal pelaksanaan berada di luar tanggal periode, 4–8 Mei ${year}.`)).toBeVisible();
            await page.getByRole('button', { name: 'Ajukan rencana' }).click();

            await expect(page.getByRole('heading', { name: location, level: 1 })).toBeVisible();
            await expect(page.getByText('Rencana diajukan.')).toBeVisible();
            await page.getByRole('link', { name: 'Kembalikan' }).click();
            const dialog = page.getByRole('dialog');
            await expect(dialog.getByLabel('Catatan perbaikan')).toBeFocused();
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await dialog.getByLabel('Catatan perbaikan').fill('Sesuaikan tanggal PDAI.');
            await dialog.getByRole('button', { name: 'Kembalikan rencana' }).click();
            await expect(page.getByText('Sesuaikan tanggal PDAI.')).toBeVisible();

            await page.getByRole('link', { name: 'Perbaiki rencana' }).click();
            await page.locator('[data-training] > summary').nth(1).click();
            await fillTraining(page, 1, 'KDD', 'PDAI', `${year}-05-04`, `${year}-05-04`);
            await page.getByRole('button', { name: 'Ajukan rencana' }).click();
            await page.getByRole('button', { name: 'Tetapkan rencana' }).click();
            await expect(page.getByText('Rencana ditetapkan.')).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.getByRole('button', { name: 'Batalkan pelatihan KDD · PDAI' }).click();
            await expect(page.getByRole('article', { name: 'KDD · PDAI' })).toContainText('Dibatalkan');

            await page.goto(`/trainings?q=${encodeURIComponent(location)}`);
            await expect(page.getByRole('row')).toHaveCount(3);
        });

        test('irisan di lokasi yang sama digabung atau dipisah', async ({ page }) => {
            const location = `Kab. Irisan ${uniqueSuffix()}`;
            await fillPlace(page, location);
            await fillTraining(page, 0, 'GTA', 'VD', `${year}-05-04`, `${year}-05-07`);
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(page.getByText('Pelaksanaan disimpan.')).toBeVisible();

            await fillPlace(page, location.toUpperCase());
            await expect(page.getByText('Ada 1 pelaksanaan di lokasi dan tanggal yang beririsan')).toBeVisible();
            await page.getByRole('radio', { name: /Gabung ke pelaksanaan ini/ }).check();
            await expect(page.getByLabel('Lokasi', { exact: true })).toBeDisabled();
            await fillTraining(page, 0, 'GTA', 'AICC', `${year}-05-05`, `${year}-05-06`);
            await page.getByRole('button', { name: 'Tambahkan ke pelaksanaan' }).click();
            await expect(page.getByRole('article')).toHaveCount(2);

            await fillPlace(page, location);
            await fillTraining(page, 0, 'KDD', 'PDAI', `${year}-05-04`, `${year}-05-04`);
            await page.getByRole('radio', { name: 'Buat pelaksanaan terpisah' }).check();
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(page.getByRole('article')).toHaveCount(1);
        });

        test('kalender memilih rentang dengan klik dan keyboard', async ({ page }) => {
            await page.goto('/executions/create');
            await page.getByLabel('Tanggal mulai periode').fill(`${year}-05-01`);
            const day = (date: string) => page.locator(`[data-day="${date}"]`);

            await day(`${year}-06-10`).click();
            await expect(day(`${year}-06-10`)).toBeFocused();
            await expect(page.getByLabel('Tanggal selesai periode')).toHaveValue(`${year}-06-10`);

            await day(`${year}-05-29`).click();
            await expect(page.getByLabel('Tanggal selesai periode')).toHaveValue('');
            await page.keyboard.press('ArrowDown');
            await expect(day(`${year}-06-05`)).toBeFocused();
            await page.keyboard.press('Enter');
            await expect(page.getByText(`Terpilih: 29 Mei–5 Juni ${year} (8 hari)`)).toBeVisible();
        });

        test('tanggal terbalik dan melewati tutup buku', async ({ page }) => {
            await fillPlace(page, `Kab. Tutup Buku ${uniqueSuffix()}`);
            await fillTraining(page, 0, 'GTA', 'VD', `${year}-05-07`, `${year}-05-04`);
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(page).toHaveURL(/\/executions\/create$/);

            await page.getByLabel('Tanggal selesai periode').fill(`${year}-12-18`);
            await expect(page.getByText(`Tanggal selesai melewati 15 Desember, batas tutup buku TA ${year}.`)).toBeVisible();
        });

        test('formulir tidak melebar di ponsel', async ({ page }) => {
            await page.setViewportSize({ width: 390, height: 844 });
            await page.goto('/executions/create');

            expect(await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth)).toBeLessThanOrEqual(0);
        });
    });

    test('pegawai biasa hanya membaca', async ({ page }) => {
        await login(page, accounts.employee);
        await page.getByRole('link', { name: 'Pelatihan' }).click();

        await expect(page.getByRole('link', { name: 'Tambah pelaksanaan' })).toHaveCount(0);
        expect((await page.goto('/executions/create'))?.status()).toBe(403);
    });
});
