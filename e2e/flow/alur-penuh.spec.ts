import { expect, test, type Locator, type Page } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, e2ePassword, login, syntheticNip } from '../support/accounts';
import { pick } from '../support/executions';
import { capture } from '../support/guide';

/** Hari ini, atau E2E_TODAY bila jam server disetel tetap untuk membuat tangkapan layar panduan. */
const base = process.env.E2E_TODAY || new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta' }).format(new Date());

/** Tanggal Y-m-d sejumlah hari dari hari ini. */
function day(offset: number): string {
    const date = new Date(`${base}T00:00:00Z`);
    date.setUTCDate(date.getUTCDate() + offset);
    return date.toISOString().slice(0, 10);
}

const yearOf = (date: string) => date.slice(0, 4);

const finished = { location: 'Kab. Contoh Selatan', start: day(-8), end: day(-4) };
const running = { location: 'Politeknik Contoh', start: day(-1), end: day(3) };
const upcoming = { location: 'Kab. Contoh Utara', start: day(20), end: day(24) };
/** Alurnya dapat melintasi pergantian tahun bila dijalankan pada akhir Desember atau awal Januari. */
const years = [...new Set([finished, running, upcoming].map(({ start }) => yearOf(start)))].sort();

const partner = 'Dinas Kominfo Contoh';
const employee = { name: 'Pegawai Contoh', nip: syntheticNip('21'), password: `${e2ePassword()}Baru` };
const themes = ['Pemasaran Digital', 'Analisis Data'] as const;

interface TrainingInput {
    academy: string;
    theme: string;
    start: string;
    end: string;
}

async function selectYear(page: Page, year: string): Promise<void> {
    await page.locator('.year-picker summary').click();
    await page.getByRole('button', { name: new RegExp(`^TA ${year}`) }).click();
    await expect(page.locator('.year-picker summary')).toContainText(`TA ${year}`);
}

async function fillPlace(page: Page, { location, start, end }: typeof running, mode: 'luring' | 'daring'): Promise<void> {
    await page.getByLabel('Mode penyelenggaraan').selectOption(mode);
    await page.getByRole('region', { name: '1. Waktu dan lokasi' }).getByLabel('Wilayah').selectOption('jawa_tengah');
    await page.getByLabel('Lokasi', { exact: true }).fill(location);
    await page.getByLabel('Tanggal mulai periode').fill(start);
    await page.getByLabel('Tanggal selesai periode').fill(end);
}

async function fillTraining(training: Locator, { academy, theme, start, end }: TrainingInput): Promise<void> {
    const choice = training.getByLabel('Akademi').locator('optgroup:not([disabled]) option').filter({ hasText: academy });
    await training.getByLabel('Akademi').selectOption(await choice.getAttribute('value'));
    await pick(training, 'Tema', theme);
    await training.getByLabel('Level').selectOption('dasar');
    await training.getByLabel('Tanggal mulai pelaksanaan').fill(start);
    await training.getByLabel('Tanggal selesai pelaksanaan').fill(end);
}

async function choosePartner(page: Page): Promise<void> {
    await page.getByRole('searchbox', { name: 'Cari mitra' }).fill('Contoh');
    await page.getByRole('checkbox', { name: partner }).check();
}

async function submitAndApprove(page: Page): Promise<void> {
    await page.getByRole('button', { name: 'Ajukan rencana' }).click();
    await expect(page.getByText('Rencana diajukan.')).toBeVisible();
    await page.getByRole('button', { name: 'Tetapkan rencana' }).click();
    await expect(page.getByText('Rencana ditetapkan.')).toBeVisible();
}

test('dari database kosong sampai rekap', async ({ page, browser }) => {
    page.on('dialog', (dialog) => dialog.accept());
    if (process.env.E2E_TODAY) await page.clock.setFixedTime(new Date(`${base}T09:00:00+07:00`));
    const panel = page.locator('dialog.drawer[open]');

    await test.step('masuk dengan akun pertama', async () => {
        await page.goto('/login');
        await capture(page, 'masuk');
        await login(page, accounts.admin);
        await expect(page.getByRole('heading', { name: 'Mulai dari pelaksanaan pertama' })).toBeVisible();
        expect(await findAccessibilityIssues(page)).toEqual([]);
        await capture(page, 'langkah-persiapan');
    });

    await test.step('tahun anggaran dan akademi', async () => {
        for (const year of years) {
            await page.goto('/fiscal-years?tambah=1');
            await panel.getByLabel('Tahun', { exact: true }).fill(year);
            await panel.getByRole('button', { name: 'Simpan tahun anggaran' }).click();
            await expect(page.getByRole('heading', { name: `TA ${year}` })).toBeVisible();

            for (const academy of ['DTA', 'GTA', 'KDD']) {
                // Tahun kedua menyalin akademi dari tahun sebelumnya.
                if ((await page.getByRole('row', { name: new RegExp(academy) }).count()) > 0) continue;
                await page.getByRole('link', { name: 'Tambah akademi' }).first().click();
                await panel.getByLabel('Singkatan').fill(academy);
                await panel.getByLabel('Kriteria onboarding').fill('Minimal 90% modul');
                if (academy === 'DTA') await capture(page, 'tambah-akademi');
                await panel.getByRole('button', { name: 'Simpan akademi' }).click();
                await expect(page.getByRole('row', { name: new RegExp(academy) })).toBeVisible();
            }

            await page.getByRole('button', { name: `Aktifkan TA ${year}` }).click();
            await expect(page.getByRole('button', { name: `Aktifkan TA ${year}` })).toHaveCount(0);
        }

        await capture(page, 'tahun-anggaran');
    });

    await test.step('tema, mitra, dan pegawai', async () => {
        for (const theme of themes) {
            await page.goto('/themes?tambah=1');
            await panel.getByLabel('Nama tema').fill(theme);
            await panel.getByRole('button', { name: 'Simpan tema' }).click();
            await expect(page.getByRole('row', { name: new RegExp(theme) })).toBeVisible();
        }
        await capture(page, 'tema');

        await page.goto('/partners?tambah=1');
        await panel.getByLabel('Nama mitra').fill(partner);
        await panel.getByLabel('Wilayah').selectOption('jawa_tengah');
        await capture(page, 'tambah-mitra');
        await panel.getByRole('button', { name: 'Simpan mitra' }).click();
        await expect(page.getByRole('row', { name: new RegExp(partner) })).toBeVisible();

        await page.goto('/employees/create');
        await page.getByLabel('Nama', { exact: true }).fill(employee.name);
        await page.getByLabel('NIP', { exact: true }).fill(employee.nip);
        await page.getByLabel('Jabatan').fill('Pranata Komputer');
        await page.getByLabel('Kata sandi awal', { exact: true }).fill(e2ePassword());
        await page.getByLabel('Ulangi kata sandi awal').fill(e2ePassword());
        await capture(page, 'tambah-pegawai');
        await page.getByRole('button', { name: 'Tambah pegawai' }).click();
        await expect(page.getByRole('row', { name: new RegExp(employee.name) })).toBeVisible();
        await capture(page, 'pegawai');
    });

    await test.step('pelaksanaan yang sedang berjalan', async () => {
        await page.goto('/executions/create');
        await fillPlace(page, running, 'luring');
        await choosePartner(page);
        await expect(page.locator('.calendar')).toBeVisible();
        await capture(page, 'pelaksanaan-waktu', page.locator('#waktu-heading'));

        const first = page.locator('[data-training]').nth(0);
        await fillTraining(first, { academy: 'DTA', theme: themes[0], start: running.start, end: running.end });
        await expect(first.getByLabel('Batch', { exact: false }).and(page.locator('[data-batch]'))).toHaveValue('1');
        await first.getByLabel('Target peserta').first().fill('30');
        await first.getByLabel('Tanggal buka').fill(day(-15));
        await first.getByLabel('Tanggal tutup').fill(day(-4));
        await first.getByLabel('Tautan pendaftaran').fill('https://contoh.test/daftar');
        await pick(first, 'Admin utama Digitalent', employee.name);
        await first.getByLabel('Nama pengajar').fill('Pengajar Contoh');
        await first.getByLabel('Tautan daftar peserta').fill('https://contoh.test/peserta');
        await capture(page, 'pelaksanaan-pelatihan', page.locator('#pelatihan-heading'));

        await page.getByRole('button', { name: 'Tambah pelatihan' }).click();
        await fillTraining(page.locator('[data-training]').nth(1), { academy: 'GTA', theme: themes[1], start: running.start, end: running.end });

        const committee = page.getByRole('group', { name: 'Panitia balai' });
        await committee.getByRole('searchbox').fill('Pegawai');
        await committee.getByRole('checkbox', { name: employee.name }).check();
        await page.getByLabel('Tempat pelatihan').fill('Aula Contoh');
        await page.getByLabel('Penyedia katering').fill('Katering Contoh');
        await capture(page, 'pelaksanaan-petugas', page.locator('#petugas-heading'));

        await page.getByRole('button', { name: 'Ajukan rencana' }).click();
        await expect(page.getByText('Rencana diajukan.')).toBeVisible();
        await capture(page, 'rencana-diajukan');
        await page.getByRole('button', { name: 'Tetapkan rencana' }).click();
        await expect(page.getByText('Rencana ditetapkan.')).toBeVisible();
    });

    await test.step('irisan diberitahukan, lalu pelaksanaan mendatang dicatat', async () => {
        await page.goto('/executions/create');
        await fillPlace(page, running, 'luring');
        const overlap = page.locator('#overlaps fieldset');
        await expect(overlap).toContainText('Ada 1 pelaksanaan lain di lokasi dan tanggal ini');
        await expect(overlap).toContainText(`${partner} · DTA · ${themes[0]}, GTA · ${themes[1]}`);
        await capture(page, 'irisan', page.locator('#overlaps'));

        await fillPlace(page, upcoming, 'daring');
        await expect(overlap).toHaveCount(0);
        await choosePartner(page);
        const training = page.locator('[data-training]').first();
        await fillTraining(training, { academy: 'KDD', theme: themes[1], start: upcoming.start, end: upcoming.end });
        await training.getByLabel('Tanggal buka').fill(day(-2));
        await training.getByLabel('Tanggal tutup').fill(day(10));
        await training.getByLabel('Tautan pendaftaran').fill('https://contoh.test/daftar-kdd');
        await submitAndApprove(page);
        await expect(page.getByText('Pendaftaran', { exact: true }).first()).toBeVisible();

        await page.getByRole('link', { name: `Perbarui SPF ${partner}` }).click();
        await panel.getByLabel('Status').selectOption('tidak_diperlukan');
        await capture(page, 'perbarui-spf');
        await panel.getByRole('button', { name: 'Simpan SPF' }).click();
        await expect(page.getByRole('region', { name: 'Pertanggungjawaban' })).toContainText('Tidak diperlukan');
    });

    await test.step('pelaksanaan yang sudah selesai dilengkapi sampai penuh', async () => {
        await page.goto('/executions/create');
        await fillPlace(page, finished, 'luring');
        await choosePartner(page);
        const training = page.locator('[data-training]').first();
        await fillTraining(training, { academy: 'DTA', theme: themes[0], start: finished.start, end: finished.end });
        await submitAndApprove(page);

        const evidence = page.getByRole('region', { name: 'Pertanggungjawaban' });
        await expect(evidence).toContainText('0 dari 9 lengkap');

        await evidence.getByRole('link', { name: `Perbarui SPF ${partner}` }).click();
        await panel.getByLabel('Status').selectOption('terkirim');
        await panel.getByRole('button', { name: 'Simpan SPF' }).click();
        await evidence.getByRole('link', { name: 'Isi tautan silabus' }).click();
        await panel.getByRole('textbox').first().fill('https://contoh.test/silabus');
        await panel.getByRole('button', { name: /^Simpan/ }).click();
        await expect(evidence).toContainText('2 dari 9 lengkap');

        const lodging = evidence.getByRole('listitem').filter({ hasText: 'Bukti penginapan' });
        await lodging.locator('summary').click();
        await lodging.getByRole('link', { name: 'Tandai tidak berlaku' }).click();
        await page.getByRole('dialog').getByLabel('Alasan').fill('Peserta tidak menginap');
        await page.getByRole('dialog').getByRole('button', { name: 'Tandai tidak berlaku' }).click();
        await expect(evidence).toContainText('2 dari 8 lengkap');

        for (const [index, name] of ['ST Panitia', 'Bukti katering', 'BA Peserta', 'SK Peserta', 'ST Peserta', 'Laporan'].entries()) {
            await evidence.getByRole('link', { name: `Isi tautan ${name}` }).click();
            await panel.getByLabel('Tautan bukti').fill(`https://contoh.test/bukti-${index + 1}`);
            if (name === 'BA Peserta') await capture(page, 'isi-bukti');
            await panel.getByRole('button', { name: 'Simpan bukti' }).click();
            await expect(evidence).toContainText(`${index + 3} dari 8 lengkap`);
            if (name === 'SK Peserta') await capture(page, 'pertanggungjawaban', page.locator('#bukti-heading'));
        }
        expect(await findAccessibilityIssues(page)).toEqual([]);
    });

    await test.step('hasil peserta dan capaian PK', async () => {
        if (years.length > 1) await selectYear(page, yearOf(finished.start));
        await page.goto('/results');
        await capture(page, 'hasil-peserta');
        await page.getByRole('link', { name: `Isi hasil DTA · ${themes[0]}` }).click();
        for (const [stage, male, female] of [['Pendaftar', '30', '28'], ['Diterima', '16', '14'], ['Onboarding', '15', '13'], ['Lulus', '14', '12']] as const) {
            const row = page.getByRole('group', { name: stage });
            await row.getByLabel('L', { exact: true }).fill(male);
            await row.getByLabel('P', { exact: true }).fill(female);
        }
        await expect(page.locator('#pass-rate')).toContainText('26 lulus dari 28 onboarding');
        await capture(page, 'isi-hasil');
        await page.getByRole('button', { name: 'Simpan hasil' }).click();
        await expect(page.getByText(`Hasil peserta ${themes[0]} disimpan.`)).toBeVisible();

        await page.goto('/performance-indicators?tambah=1');
        await panel.getByLabel('Nama indikator').fill('Contoh indikator jumlah peserta lulus');
        await panel.getByLabel('Target').fill('100');
        await panel.getByLabel('Realisasi').fill('26');
        await panel.getByLabel('Tanggal data').fill(finished.end);
        await expect(panel.locator('#achievement')).toHaveText('26%');
        await capture(page, 'tambah-indikator');
        await panel.getByRole('button', { name: 'Simpan indikator' }).click();
        await expect(page.getByRole('row', { name: /Contoh indikator/ })).toContainText('26%');

        // Pada pergantian tahun, rekap dan capaian mengikuti tahun pelatihannya.
        await page.goto('/dashboard');
        const recap = page.locator('main');
        await expect(recap).toContainText('Contoh indikator jumlah peserta lulus');
        await expect(recap).toContainText('92,9%');
    });

    await test.step('dasbor, lonceng, dan kalender', async () => {
        if (years.length > 1) await selectYear(page, yearOf(running.start));
        await page.goto('/dashboard');
        await expect(page.getByRole('heading', { name: 'Mulai dari pelaksanaan pertama' })).toHaveCount(0);
        const ongoing = page.getByRole('region', { name: 'Sedang berjalan' });
        await expect(ongoing.getByRole('row').filter({ hasText: themes[0] })).toContainText('0 dari');
        expect(await findAccessibilityIssues(page)).toEqual([]);
        await capture(page, 'dasbor');
        await capture(page, 'dasbor-berjalan', page.locator('#pendaftaran-heading'));

        const bell = page.getByRole('button', { name: /^Perlu tindakan/ });
        await bell.click();
        const actions = page.getByRole('dialog', { name: 'Perlu tindakan' });
        await expect(actions).toContainText('SPF belum terkirim');
        await expect(actions).not.toContainText(upcoming.location);
        await expect(actions).not.toContainText(finished.location);
        await capture(page, 'perlu-tindakan');
        await page.keyboard.press('Escape');

        await page.goto('/calendar?tampilan=bulan');
        await expect(page.locator('.timeline').getByRole('region', { name: running.location })).toBeVisible();
        await capture(page, 'kalender');
        await page.getByText('Pilih tanggal', { exact: true }).click();
        await expect(page.getByRole('group', { name: 'Pilih tanggal' }).locator('[data-day]').first()).toBeVisible();
        await capture(page, 'pilih-tanggal');

        await page.goto('/trainings');
        await expect(page.getByRole('row').filter({ hasText: running.location }).first()).toContainText(partner);
        await capture(page, 'pelatihan');

        await page.goto('/audit-logs');
        await expect(page.getByRole('region', { name: 'Catatan audit' })).toContainText('Rencana');
        await capture(page, 'log-audit');
    });

    await test.step('pegawai mengganti kata sandi, memantau, dan membuka daftar peserta', async () => {
        const context = await browser.newContext({ viewport: { width: 1280, height: 800 } });
        const own = await context.newPage();
        await login(own, employee.nip);
        await expect(own).toHaveURL(/\/account\/password$/);
        await capture(own, 'ganti-kata-sandi');
        await own.getByLabel('Kata sandi saat ini').fill(e2ePassword());
        await own.getByLabel('Kata sandi baru', { exact: true }).fill(employee.password);
        await own.getByLabel('Ulangi kata sandi baru').fill(employee.password);
        await own.getByRole('button', { name: /kata sandi/i }).last().click();

        await own.goto('/dashboard');
        if (years.length > 1) await selectYear(own, yearOf(running.start));
        await own.goto('/dashboard');
        await expect(own.getByRole('heading', { name: 'Dasbor', level: 1 })).toBeVisible();
        await expect(own.getByRole('button', { name: /^Perlu tindakan/ })).toHaveCount(0);
        await expect(own.getByRole('region', { name: 'Sedang berjalan' })).toContainText(themes[0]);
        await capture(own, 'dasbor-pegawai');

        await own.goto('/trainings');
        await own.getByRole('row').filter({ hasText: running.location }).getByRole('link', { name: `DTA · ${themes[0]}` }).click();
        // Hanya admin utama pelatihan itu dan Super Admin yang melihat tautan ini.
        await expect(own.getByRole('link', { name: /Buka daftar peserta/ })).toBeVisible();
        await expect(own.getByRole('link', { name: /^Perbarui SPF/ })).toHaveCount(0);
        expect((await own.goto('/executions/create'))?.status()).toBe(403);
        await context.close();
    });

    await test.step('tampilan ponsel', async () => {
        await page.setViewportSize({ width: 390, height: 844 });
        await page.goto('/dashboard');
        expect(await findAccessibilityIssues(page)).toEqual([]);
        await capture(page, 'ponsel-dasbor');
    });
});
