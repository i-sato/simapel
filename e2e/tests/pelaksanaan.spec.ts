import { expect, test, type Page } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';
import { pick } from '../support/executions';

const year = new Date().getFullYear();

async function fillTraining(page: Page, index: number, academy: string, theme: string, from: string, until: string): Promise<void> {
    const training = page.locator('[data-training]').nth(index);
    // Singkatan yang sama dapat ada di beberapa tahun anggaran; hanya milik tahun pelaksanaan yang dapat dipilih.
    const choice = training.getByLabel('Akademi').locator('optgroup:not([disabled]) option').filter({ hasText: academy });
    await expect(choice).toHaveCount(1);
    await training.getByLabel('Akademi').selectOption(await choice.getAttribute('value'));
    await pick(training, 'Tema', theme);
    await training.getByLabel('Level').selectOption('dasar');
    await training.getByLabel('Tanggal mulai pelaksanaan').fill(from);
    await training.getByLabel('Tanggal selesai pelaksanaan').fill(until);
}

async function fillPlace(page: Page, location: string): Promise<void> {
    await page.goto('/executions/create');
    await page.getByLabel('Mode penyelenggaraan').selectOption('luring');
    await page.getByRole('region', { name: '1. Waktu dan lokasi' }).getByLabel('Wilayah').selectOption('jawa_tengah');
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

            const trainings = page.getByRole('navigation', { name: 'Pelatihan di pelaksanaan ini' });
            await trainings.getByRole('link', { name: 'KDD · PDAI' }).click();
            await page.getByRole('button', { name: 'Batalkan pelatihan KDD · PDAI' }).click();
            await expect(page.getByRole('region', { name: 'Informasi pelatihan' })).toContainText('Dibatalkan');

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
            await expect(page.getByText('Ada 1 pelaksanaan lain di lokasi dan tanggal ini')).toBeVisible();
            const join = page.getByRole('checkbox', { name: /^Tambahkan pelatihan ke pelaksanaan ini/ });
            await join.check();
            await expect(page.getByLabel('Lokasi', { exact: true })).toBeDisabled();
            // Warna tombol bertransisi singkat; diukur setelah selesai.
            await expect(page.getByRole('button', { name: 'Tambahkan ke pelaksanaan' })).toHaveCSS('background-color', 'rgb(16, 78, 152)');
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await join.uncheck();
            await expect(page.getByLabel('Lokasi', { exact: true })).toBeEnabled();
            await join.check();
            await fillTraining(page, 0, 'GTA', 'AICC', `${year}-05-05`, `${year}-05-06`);
            await page.getByRole('button', { name: 'Tambahkan ke pelaksanaan' }).click();
            const trainings = page.getByRole('navigation', { name: 'Pelatihan di pelaksanaan ini' }).getByRole('listitem');
            await expect(trainings).toHaveCount(2);

            await fillPlace(page, location);
            await fillTraining(page, 0, 'KDD', 'PDAI', `${year}-05-04`, `${year}-05-04`);
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(trainings).toHaveCount(1);

            await page.getByRole('link', { name: 'Hapus draf' }).click();
            await page.getByRole('dialog').getByRole('button', { name: 'Hapus draf' }).click();
            await expect(page.getByText(`Draf pelaksanaan ${location} dihapus.`)).toBeVisible();
        });

        test('persiapan dicatat, lalu SPF diperbarui dari detail', async ({ page }) => {
            const partner = `Mitra Uji ${uniqueSuffix()}`;
            await page.goto('/partners?tambah=1');
            await page.getByLabel('Nama mitra').fill(partner);
            await page.getByRole('dialog').getByLabel('Wilayah').selectOption('jawa_tengah');
            await page.getByRole('button', { name: 'Simpan mitra' }).click();

            await fillPlace(page, partner);
            await page.getByRole('searchbox', { name: 'Cari mitra' }).fill(partner);
            await page.getByRole('checkbox', { name: partner }).check();
            await expect(page.getByRole('group', { name: 'Mitra (1 dipilih)' })).toBeVisible();

            await fillTraining(page, 0, 'DTA', 'Tema A', `${year}-05-04`, `${year}-05-08`);
            const training = page.locator('[data-training]').first();
            await training.getByLabel('Kuota pendaftar').fill('123');
            await training.getByLabel('Tanggal buka').fill(`${year}-04-06`);
            await training.getByLabel('Tanggal tutup').fill(`${year}-04-17`);
            await training.getByRole('button', { name: 'Tambah gelombang' }).click();
            await expect(training.getByLabel('Tanggal buka').nth(1)).toBeFocused();
            await training.getByLabel('Tanggal buka').nth(1).fill(`${year}-04-20`);
            await training.getByLabel('Tanggal tutup').nth(1).fill(`${year}-05-05`);
            await expect(training.getByText('Pendaftaran masih dibuka setelah pelatihan dimulai.')).toBeVisible();
            await pick(training, 'Admin utama Digitalent', 'Pengguna E2E Pegawai');
            await training.getByLabel('Nama pengajar').fill('Pengajar Uji');
            await training.getByRole('button', { name: 'Tambah pengajar' }).click();
            await training.getByRole('button', { name: 'Hapus pengajar ini' }).nth(1).click();
            await expect(training.getByLabel('Nama pengajar')).toHaveCount(1);

            const committee = page.getByRole('group', { name: 'Panitia balai' });
            await expect(committee.getByRole('checkbox')).toHaveCount(0);
            await committee.getByRole('searchbox').fill('E');
            await expect(committee.getByText('Ketik minimal 2 huruf untuk mencari.')).toBeVisible();
            await expect(committee.getByRole('checkbox')).toHaveCount(0);
            await committee.getByRole('searchbox').fill('E2');
            await expect(committee.getByRole('checkbox', { name: 'Pengguna E2E Pegawai' })).toBeVisible();
            await committee.getByRole('searchbox').fill('E2E Pegawai');
            await committee.getByRole('checkbox', { name: 'Pengguna E2E Pegawai' }).check();
            await committee.getByRole('searchbox').fill('tidak ada');
            await expect(committee.getByText('Tidak ada yang cocok.')).toBeVisible();
            await expect(committee.getByRole('checkbox', { name: 'Pengguna E2E Pegawai' })).toBeChecked();
            await page.getByLabel('Tempat pelatihan').fill('Gedung Uji');
            await page.getByLabel('Mode penyelenggaraan').selectOption('daring');
            await expect(page.getByLabel('Tempat pelatihan')).toBeHidden();
            await page.getByLabel('Mode penyelenggaraan').selectOption('luring');
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await page.getByRole('button', { name: 'Simpan draf' }).click();

            await expect(page.getByText(`20 April–5 Mei ${year}`)).toBeVisible();
            await expect(page.getByText('Gedung Uji')).toBeVisible();
            await page.getByRole('link', { name: `Perbarui SPF ${partner}` }).click();
            const panel = page.getByRole('dialog', { name: 'Perbarui SPF' });
            expect(await findAccessibilityIssues(page)).toEqual([]);
            const letter = page.getByRole('listitem').filter({ hasText: `Penerima: ${partner}` });
            const evidence = page.getByRole('region', { name: 'Pertanggungjawaban' });
            await panel.getByLabel('Status').selectOption('tidak_diperlukan');
            await panel.getByRole('button', { name: 'Simpan SPF' }).click();
            await expect(letter).toContainText('Tidak diperlukan');
            await expect(evidence).toContainText('Belum ada: ST Panitia');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.getByRole('link', { name: `Perbarui SPF ${partner}` }).click();
            await panel.getByLabel('Status').selectOption('terkirim');
            await panel.getByLabel('Tautan surat').fill('https://contoh.test/spf');
            await panel.getByRole('button', { name: 'Simpan SPF' }).click();
            await expect(letter).toContainText('Terkirim');

            await page.getByRole('link', { name: 'Pengguna E2E Pegawai' }).first().click();
            await expect(page.getByRole('heading', { name: `Kepanitiaan TA ${year}` })).toBeVisible();
            await expect(page.getByRole('link', { name: partner })).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });

        test('tema wajib dipilih dari daftar, dengan klik atau keyboard', async ({ page }) => {
            await fillPlace(page, `Kab. Tema ${uniqueSuffix()}`);
            const theme = page.getByRole('combobox', { name: 'Tema' });
            const options = page.locator('.combo').getByRole('option');

            await theme.fill('VD');
            await expect(options).toHaveText(['VD']);
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await theme.press('Tab');
            await expect(options).toHaveCount(0);
            await expect(page.getByText('Pilih dari daftar.')).toBeVisible();
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(page).toHaveURL(/\/executions\/create$/);
            expect(await theme.evaluate((input: HTMLInputElement) => input.validationMessage)).toBe('Pilih dari daftar.');

            await theme.fill('tema yang tidak ada');
            await expect(page.getByText('Tidak ada yang cocok.')).toBeVisible();
            await theme.fill('aic');
            await theme.press('ArrowDown');
            await theme.press('Enter');
            await expect(theme).toHaveValue('AICC');
            await expect(page.locator('[data-training-title]').first()).toHaveText('Pelatihan 1: AICC');
            await theme.press('ArrowDown');
            await theme.press('Escape');
            await expect(options).toHaveCount(0);
            await expect(theme).toHaveValue('AICC');
        });

        test('batch melanjutkan tema dan level yang sama, lalu dihitung ulang saat salah satunya berganti', async ({ page, context }) => {
            const theme = `Batch ${uniqueSuffix()}`;
            await fillPlace(page, `Kab. ${theme}`);

            const [themes] = await Promise.all([context.waitForEvent('page'), page.getByRole('link', { name: 'Tambah tema' }).click()]);
            await themes.getByLabel('Nama tema').fill(theme);
            await themes.getByRole('button', { name: 'Simpan tema' }).click();
            await expect(themes.getByText('Tema ditambahkan.')).toBeVisible();
            await themes.close();
            await page.evaluate(() => window.dispatchEvent(new Event('focus')));
            await expect(page.locator('[data-theme] option').filter({ hasText: theme })).toHaveCount(1);

            const batch = page.getByLabel('Batch', { exact: false }).and(page.locator('[data-batch]'));
            await fillTraining(page, 0, 'GTA', theme, `${year}-05-04`, `${year}-05-05`);
            await expect(batch.nth(0)).toHaveValue('1');
            await page.getByRole('button', { name: 'Tambah pelatihan' }).click();
            await fillTraining(page, 1, 'KDD', theme, `${year}-05-04`, `${year}-05-05`);
            await expect(batch.nth(1)).toHaveValue('2');

            await batch.nth(1).fill('7');
            await page.getByRole('button', { name: 'Simpan draf' }).click();
            await expect(page.getByText('Pelaksanaan disimpan.')).toBeVisible();
            await expect(page.getByRole('heading', { name: 'Berlaku untuk semua pelatihan di pelaksanaan ini' })).toBeVisible();
            await expect(page.getByRole('heading', { name: 'Khusus pelatihan ini' })).toBeVisible();

            await fillPlace(page, `Kab. Lanjutan ${theme}`);
            const training = page.locator('[data-training]').first();
            await pick(training, 'Tema', theme);
            await expect(batch).toHaveValue('');
            await training.getByLabel('Level').selectOption('dasar');
            await expect(batch).toHaveValue('8');
            await training.getByLabel('Level').selectOption('menengah');
            await expect(batch).toHaveValue('1');
            await batch.fill('5');
            await training.getByLabel('Level').selectOption('dasar');
            await expect(batch).toHaveValue('8');
            await batch.fill('3');
            await page.getByLabel('Tanggal selesai periode').fill(`${year}-05-09`);
            await expect(batch).toHaveValue('3');
            await pick(training, 'Tema', 'VD');
            await expect(batch).not.toHaveValue('3');
            await pick(training, 'Tema', theme);
            await expect(batch).toHaveValue('8');
        });

        test('bukti diisi, ditambah, dan ditandai tidak berlaku', async ({ page }) => {
            await fillPlace(page, `Kab. Bukti ${uniqueSuffix()}`);
            await fillTraining(page, 0, 'DTA', 'Tema A', `${year}-05-04`, `${year}-05-08`);
            await page.getByRole('button', { name: 'Simpan draf' }).click();

            const evidence = page.getByRole('region', { name: 'Pertanggungjawaban' });
            const row = (name: string) => evidence.getByRole('listitem').filter({ hasText: name });
            const panel = page.getByRole('dialog');
            await expect(evidence).toContainText('0 dari');
            await expect(evidence).toContainText('Tidak dihitung karena mitra belum dipilih');
            await expect(evidence.getByRole('heading', { level: 3 })).toHaveCount(0);

            await evidence.getByRole('link', { name: 'Isi tautan SK Peserta' }).click();
            await expect(panel.getByLabel('Tautan bukti')).toBeFocused();
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await panel.getByLabel('Tautan bukti').fill('https://contoh.test/sk');
            await panel.getByRole('button', { name: 'Simpan bukti' }).click();
            await expect(evidence).toContainText('SK Peserta sudah ada, BA Peserta belum ada.');
            await expect(row('SK Peserta').last()).toContainText('Ada');

            await row('Bukti penginapan').locator('summary').click();
            await row('Bukti penginapan').getByRole('link', { name: 'Tandai tidak berlaku' }).click();
            await panel.getByLabel('Alasan').fill('Peserta tidak menginap');
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await panel.getByRole('button', { name: 'Tandai tidak berlaku' }).click();
            await expect(row('Bukti penginapan')).toContainText('Alasan: Peserta tidak menginap');

            await evidence.getByRole('link', { name: 'Tambah bukti' }).click();
            await panel.getByLabel('Nama bukti').fill('Bukti transportasi');
            await panel.getByLabel('Jenis').selectOption('lainnya');
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await panel.getByRole('button', { name: 'Simpan bukti' }).click();
            await expect(row('Bukti transportasi')).toContainText('Belum ada');
            await row('Bukti transportasi').locator('summary').click();
            await row('Bukti transportasi').getByRole('link', { name: 'Hapus' }).click();
            await panel.getByRole('button', { name: 'Hapus bukti' }).click();
            await expect(row('Bukti transportasi')).toHaveCount(0);
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.setViewportSize({ width: 390, height: 844 });
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });

        test('kalender memilih rentang dengan klik dan keyboard', async ({ page }) => {
            await page.goto('/executions/create');
            await page.getByLabel('Tanggal mulai periode').fill(`${year}-05-01`);
            const day = (date: string) => page.locator(`[data-day="${date}"]`);

            await expect(page.locator('.calendar-weekday').first()).toHaveText('Min');
            const column = await day(`${year}-05-01`).evaluate((cell) => Array.from(cell.parentElement!.children).indexOf(cell) % 7);
            expect(column).toBe(new Date(`${year}-05-01T00:00:00Z`).getUTCDay());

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
            await page.getByLabel('Mode penyelenggaraan').selectOption('luring');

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
