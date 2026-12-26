import { expect, test, type Page } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login, uniqueSuffix } from '../support/accounts';

const year = new Date().getFullYear();

/** Draf dengan satu pelatihan yang selesai pada 2 Januari tahun ini. */
async function createFinishedTraining(page: Page, certification: string): Promise<string> {
    const location = `Kab. Hasil ${uniqueSuffix()}`;
    await page.goto('/executions/create');
    await page.getByLabel('Mode penyelenggaraan').selectOption('daring');
    await page.getByRole('region', { name: '1. Waktu dan lokasi' }).getByLabel('Wilayah').selectOption('jawa_tengah');
    await page.getByLabel('Lokasi', { exact: true }).fill(location);
    await page.getByLabel('Tanggal mulai periode').fill(`${year}-01-01`);
    await page.getByLabel('Tanggal selesai periode').fill(`${year}-01-02`);

    const training = page.locator('[data-training]').first();
    const academy = training.getByLabel('Akademi').locator('optgroup:not([disabled]) option').filter({ hasText: 'GTA' });
    await training.getByLabel('Akademi').selectOption(await academy.getAttribute('value'));
    await training.getByLabel('Tema').fill('Hasil');
    await training.getByLabel('Level').selectOption('dasar');
    await training.getByLabel('Tanggal mulai pelaksanaan').fill(`${year}-01-01`);
    await training.getByLabel('Tanggal selesai pelaksanaan').fill(`${year}-01-02`);
    await training.getByText('Ketentuan pelatihan').click();
    await training.getByLabel('Sertifikasi', { exact: true }).selectOption(certification);
    await page.getByRole('button', { name: 'Simpan draf' }).click();
    await expect(page.getByText('Pelaksanaan disimpan.')).toBeVisible();

    return location;
}

async function openForm(page: Page, location: string, tab = ''): Promise<void> {
    await page.goto(`/results?q=${encodeURIComponent(location)}${tab}`);
    await page.getByRole('link', { name: /^(Isi|Ubah) hasil GTA · Hasil$/ }).click();
    await expect(page.getByRole('heading', { name: 'Isi hasil peserta', level: 1 })).toBeVisible();
}

async function fillStage(page: Page, stage: string, male: string, female: string): Promise<void> {
    const row = page.getByRole('group', { name: stage });
    await row.getByLabel('L', { exact: true }).fill(male);
    await row.getByLabel('P', { exact: true }).fill(female);
}

test.describe('Hasil peserta', { tag: '@hasil-peserta' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('jumlah diisi, diperbaiki, dan persentasenya dihitung', async ({ page }) => {
            const location = await createFinishedTraining(page, 'skkni');
            await openForm(page, location);
            await expect(page.locator('#pass-rate')).toContainText('Belum dapat dihitung');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await fillStage(page, 'Pendaftar', '40', '11');
            await fillStage(page, 'Diterima', '39', '11');
            await fillStage(page, 'Onboarding', '39', '11');
            await fillStage(page, 'Lulus', '41', '11');
            const passed = page.getByRole('group', { name: 'Lulus' });
            await expect(passed.getByLabel('Total')).toHaveValue('52');
            await expect(passed).toContainText('Jumlah lulus tidak boleh melebihi onboarding (50).');
            await expect(page.locator('#pass-rate')).toContainText('Persentase muncul setelah jumlah diperbaiki');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            // Server memeriksa ulang; pesannya tetap tampil setelah halaman dimuat kembali.
            await page.getByRole('button', { name: 'Simpan hasil' }).click();
            await expect(passed).toContainText('Jumlah lulus tidak boleh melebihi onboarding (50).');
            await fillStage(page, 'Lulus', '39', '11');
            await expect(page.locator('#pass-rate')).toContainText('100%');
            await expect(page.locator('#pass-rate')).toContainText('50 lulus dari 50 onboarding');

            await page.getByRole('spinbutton', { name: 'Sertifikasi' }).fill('60');
            await expect(page.locator('#certified-notice')).toBeVisible();
            await page.getByRole('spinbutton', { name: 'Sertifikasi' }).fill('40');
            await expect(page.locator('#certified-notice')).toBeHidden();
            await page.getByLabel('Kompeten', { exact: true }).fill('36');
            await expect(page.getByLabel('Belum kompeten')).toHaveValue('4');
            await expect(page.locator('#certification-rate')).toContainText('80%');
            await expect(page.locator('#competence-rate')).toContainText('90%');
            await page.getByRole('button', { name: 'Simpan hasil' }).click();

            await expect(page.getByText('Hasil peserta Hasil disimpan.')).toBeVisible();
            await openForm(page, location, '&tab=sudah');
            await expect(page.getByLabel('Kompeten', { exact: true })).toHaveValue('36');
        });

        test('total saja dapat disimpan sebagian dan rinciannya kembali bila dibatalkan', async ({ page }) => {
            const location = await createFinishedTraining(page, 'tidak_ada');
            await openForm(page, location);
            const registered = page.getByRole('group', { name: 'Pendaftar' });
            await fillStage(page, 'Pendaftar', '40', '11');
            const totalsOnly = page.getByLabel('Rincian L dan P tidak tersedia, isi total saja');

            await totalsOnly.check();
            await expect(registered.getByLabel('L', { exact: true })).toBeDisabled();
            await expect(registered.getByLabel('Total')).toHaveValue('51');
            await totalsOnly.uncheck();
            await expect(registered.getByLabel('L', { exact: true })).toHaveValue('40');
            await totalsOnly.check();
            await registered.getByLabel('Total').fill('55');
            await page.getByRole('button', { name: 'Simpan hasil' }).click();
            await expect(page.getByText('tetap di Perlu diisi sampai semua jumlahnya terisi')).toBeVisible();

            await openForm(page, location);
            await expect(totalsOnly).toBeChecked();
            await expect(registered.getByLabel('Total')).toHaveValue('55');
        });

        test('meninggalkan isian yang belum disimpan meminta konfirmasi', async ({ page }) => {
            await openForm(page, await createFinishedTraining(page, 'tidak_ada'));
            await fillStage(page, 'Pendaftar', '1', '1');
            const dialog = page.getByRole('dialog', { name: 'Tinggalkan halaman tanpa menyimpan?' });

            await page.getByRole('link', { name: 'Batal' }).click();
            await expect(dialog).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await dialog.getByRole('button', { name: 'Tetap di halaman' }).click();
            await expect(page.getByRole('group', { name: 'Pendaftar' }).getByLabel('Total')).toHaveValue('2');

            await page.getByRole('link', { name: 'Kembali ke hasil peserta' }).click();
            await dialog.getByRole('link', { name: 'Tinggalkan' }).click();
            await expect(page.getByRole('heading', { name: 'Hasil peserta', level: 1 })).toBeVisible();
        });

        test('daftar dan formulir nyaman dipakai di ponsel', async ({ page }) => {
            const location = await createFinishedTraining(page, 'skkni');
            await page.setViewportSize({ width: 390, height: 844 });
            await page.goto(`/results?q=${encodeURIComponent(location)}`);
            expect(await findAccessibilityIssues(page)).toEqual([]);
            await openForm(page, location);
            await expect(page.getByRole('button', { name: 'Simpan hasil' })).toBeInViewport();
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });
    });

    test('pegawai biasa hanya melihat', async ({ page }) => {
        await login(page, accounts.employee);
        await page.goto('/results');
        await expect(page.getByRole('heading', { name: 'Hasil peserta', level: 1 })).toBeVisible();
        await expect(page.getByRole('link', { name: /^(Isi|Ubah) hasil/ })).toHaveCount(0);
    });
});
