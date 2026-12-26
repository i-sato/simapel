import { expect, type Locator, type Page } from '@playwright/test';
import { uniqueSuffix } from './accounts';

interface DraftOptions {
    theme: string;
    /** Tanggal Y-m-d, dipakai untuk periode sekaligus pelaksanaan pelatihan. */
    start: string;
    end: string;
    certification?: string;
    /** Lokasi yang sudah ada; draf baru dibuat terpisah dan beririsan dengannya. */
    besides?: string;
    /** Pendaftaran satu hari, hari ini, dengan tautan ini. */
    registrationUrl?: string;
}

/** Tanggal hari ini di zona waktu aplikasi, dalam bentuk Y-m-d. */
export function today(): string {
    return new Intl.DateTimeFormat('en-CA', { timeZone: 'Asia/Jakarta' }).format(new Date());
}

/** Mencari lalu mengeklik satu pilihan pada isian yang nilainya harus berasal dari daftar. */
export async function pick(scope: Page | Locator, field: string, text: string): Promise<void> {
    await scope.getByRole('combobox', { name: field }).fill(text);
    await scope.getByRole('option', { name: text, exact: true }).click();
}

/** Membuat draf daring berisi satu pelatihan GTA, lalu mengembalikan nama lokasinya. */
export async function createDraft(page: Page, { theme, start, end, certification, besides, registrationUrl }: DraftOptions): Promise<string> {
    const location = besides ?? `Kab. ${theme} ${uniqueSuffix()}`;
    await page.goto('/executions/create');
    await page.getByLabel('Mode penyelenggaraan').selectOption('daring');
    await page.getByRole('region', { name: '1. Waktu dan lokasi' }).getByLabel('Wilayah').selectOption('jawa_tengah');
    await page.getByLabel('Lokasi', { exact: true }).fill(location);
    await page.getByLabel('Tanggal mulai periode').fill(start);
    await page.getByLabel('Tanggal selesai periode').fill(end);

    const training = page.locator('[data-training]').first();
    const academy = training.getByLabel('Akademi').locator('optgroup:not([disabled]) option').filter({ hasText: 'GTA' });
    await training.getByLabel('Akademi').selectOption(await academy.getAttribute('value'));
    await pick(training, 'Tema', theme);
    await training.getByLabel('Level').selectOption('dasar');
    await training.getByLabel('Tanggal mulai pelaksanaan').fill(start);
    await training.getByLabel('Tanggal selesai pelaksanaan').fill(end);

    if (registrationUrl) {
        await training.getByLabel('Tanggal buka').fill(today());
        await training.getByLabel('Tanggal tutup').fill(today());
        await training.getByLabel('Tautan pendaftaran').fill(registrationUrl);
    }

    if (certification) {
        await training.getByText('Ketentuan pelatihan').click();
        await training.getByLabel('Sertifikasi', { exact: true }).selectOption(certification);
    }

    if (besides) {
        await page.getByRole('radio', { name: 'Buat pelaksanaan terpisah' }).check();
    }

    await page.getByRole('button', { name: 'Simpan draf' }).click();
    await expect(page.getByText('Pelaksanaan disimpan.')).toBeVisible();

    return location;
}
