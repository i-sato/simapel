import { expect, test } from '@playwright/test';
import { findAccessibilityIssues } from '../support/accessibility';
import { accounts, adminStorageState, login } from '../support/accounts';
import { createDraft, today } from '../support/executions';

test.describe('Kalender pelaksanaan', { tag: '@kalender' }, () => {
    test.describe('dengan sesi Super Admin', () => {
        test.use({ storageState: adminStorageState });

        test('batang pelatihan membuka ringkasan dan detailnya', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Kalender', start: today(), end: today() });
            await page.getByRole('navigation', { name: 'Kerja harian' }).getByRole('link', { name: 'Kalender pelaksanaan' }).click();

            const row = page.locator('.timeline').getByRole('region', { name: location });
            await expect(row).toContainText('Rencana: Draf');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await row.getByRole('link', { name: /^GTA · Kalender/ }).click();
            const summary = page.getByRole('region', { name: 'GTA · Kalender' });
            await expect(summary).toContainText('Berjalan');
            await expect(summary).toContainText('0 dari 5 lengkap');
            await expect(row.getByRole('link', { name: /^GTA · Kalender/ })).toHaveAttribute('aria-current', 'true');
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await summary.getByRole('link', { name: /^Buka detail/ }).click();
            await expect(page.getByRole('heading', { name: location, level: 1 })).toBeVisible();
        });

        test('baris lokasi dapat dilipat dan rentang dapat digeser', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Lipat', start: today(), end: today() });
            await page.goto('/calendar?tampilan=minggu');
            const row = page.locator('.timeline').getByRole('region', { name: location });
            const bar = row.getByRole('link', { name: /^GTA · Lipat/ });

            await row.getByRole('button', { name: `Pelatihan di ${location}` }).click();
            await expect(bar).toBeHidden();
            await row.getByRole('button', { name: `Pelatihan di ${location}` }).click();
            await expect(bar).toBeVisible();

            await page.getByRole('link', { name: 'Berikutnya' }).click();
            await expect(row).toHaveCount(0);
            await page.getByRole('link', { name: 'Hari ini' }).click();
            await expect(row).toBeVisible();

            await page.getByRole('link', { name: 'Daftar', exact: true }).click();
            await expect(page.locator('.schedule-list').getByRole('region', { name: location })).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });

        test('pelaksanaan beririsan di lokasi yang sama tampil sebagai satu kelompok', async ({ page }) => {
            const location = await createDraft(page, { theme: 'VD', start: today(), end: today() });
            await createDraft(page, { theme: 'AICC', start: today(), end: today(), besides: location });
            await page.goto('/calendar?tampilan=minggu');

            const timeline = page.locator('.timeline');
            await expect(timeline.getByRole('heading', { name: location, level: 3 })).toHaveCount(1);
            await expect(timeline.locator('.timeline-group').filter({ hasText: location })).toContainText('2 pelaksanaan beririsan');
            await expect(timeline.getByRole('region', { name: location })).toHaveCount(2);
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.setViewportSize({ width: 390, height: 844 });
            const group = page.locator('.schedule-group').filter({ hasText: location });
            await expect(group.getByRole('link', { name: /^GTA · (VD|AICC)/ })).toHaveCount(2);
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });

        test('batang pendaftaran membuka pelatihan beserta tautan pendaftarannya', async ({ page }) => {
            const url = 'https://contoh.test/daftar';
            const location = await createDraft(page, { theme: 'Kalender', start: today(), end: today(), registrationUrl: url });
            const row = page.locator('.timeline').getByRole('region', { name: location });
            const registration = row.getByRole('link', { name: /^Pendaftaran GTA · Kalender/ });

            await page.goto('/calendar');
            await registration.click();
            const summary = page.getByRole('region', { name: 'GTA · Kalender' });
            await expect(summary.getByRole('link', { name: /^Buka pendaftaran/ })).toHaveAttribute('href', url);
            expect(await findAccessibilityIssues(page)).toEqual([]);

            await page.goto('/dashboard');
            await registration.click();
            await expect(page.getByRole('heading', { name: location, level: 1 })).toBeVisible();
            await expect(page.getByRole('link', { name: /^Buka pendaftaran/ })).toHaveAttribute('href', url);

            await page.setViewportSize({ width: 390, height: 844 });
            await page.goto('/calendar');
            await page.locator('.schedule-list').getByRole('region', { name: location }).getByRole('link', { name: /^Pendaftaran GTA · Kalender/ }).click();
            await expect(summary).toBeVisible();
        });

        test('klik beruntun pada tombol geser dijumlahkan tanpa memuat ulang halaman', async ({ page }) => {
            const weeksAfterToday = (weeks: number) => new Date(Date.parse(today()) + weeks * 7 * 86_400_000).toISOString().slice(0, 10);

            for (const [address, parameter] of [['/calendar?tampilan=minggu', 'tanggal='], ['/dashboard', 'rentang=minggu_']]) {
                await page.goto(address);
                await page.evaluate(() => document.body.setAttribute('data-same-page', ''));
                const next = page.locator('[data-shift-weeks="1"]');

                await next.click({ clickCount: 5 });
                await expect(page).toHaveURL(new RegExp(parameter + weeksAfterToday(5)));
                await expect(next).toHaveAttribute('href', new RegExp(parameter + weeksAfterToday(6)));
                await expect(next).toBeFocused();

                await page.locator('[data-shift-weeks="-1"]').click({ clickCount: 2 });
                await expect(page).toHaveURL(new RegExp(parameter + weeksAfterToday(3)));
                await expect(page.locator('body')).toHaveAttribute('data-same-page', '');
                expect(await findAccessibilityIssues(page)).toEqual([]);
            }
        });

        test('tombol Pilih tanggal melompat ke tanggal pilihan dan menampilkan jumlah pelaksanaan', async ({ page }) => {
            const location = await createDraft(page, { theme: 'Lipat', start: today(), end: today() });
            const year = today().slice(0, 4);

            for (const address of [`/calendar?tampilan=minggu&tanggal=${year}-03-04`, `/dashboard?rentang=minggu_${year}-03-04`]) {
                await page.goto(address);
                const open = page.locator('.date-jump > summary');
                const picker = page.getByRole('group', { name: 'Pilih tanggal' });

                await open.click();
                await expect(picker.locator('[data-day][aria-pressed=true]')).toBeFocused();
                expect(await findAccessibilityIssues(page)).toEqual([]);

                await page.keyboard.press('Escape');
                await expect(picker).toBeHidden();
                await expect(open).toBeFocused();

                await open.click();
                for (let month = 3; month < Number(today().slice(5, 7)); month++) {
                    await picker.getByRole('button', { name: 'Bulan berikutnya' }).click();
                }
                for (let month = 3; month > Number(today().slice(5, 7)); month--) {
                    await picker.getByRole('button', { name: 'Bulan sebelumnya' }).click();
                }
                const day = picker.locator(`[data-day="${today()}"]`);
                await expect(day).toHaveAttribute('aria-label', /\d+ pelaksanaan terjadwal$/);
                await day.click();

                await expect(page).toHaveURL(new RegExp(today()));
                await expect(page.locator('.timeline').getByRole('region', { name: location })).toBeVisible();
                await expect(open).toBeFocused();
            }
        });

        test('di ponsel kalender Pilih tanggal muat di layar', async ({ page }) => {
            await page.setViewportSize({ width: 360, height: 800 });
            for (const address of ['/calendar', '/dashboard']) {
                await page.goto(address);
                await page.locator('.date-jump > summary').click();
                await expect(page.getByRole('group', { name: 'Pilih tanggal' })).toBeInViewport();
                expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
                expect(await findAccessibilityIssues(page)).toEqual([]);
            }
        });

        test('sesi yang berakhir saat menggeser rentang membuka halaman masuk', async ({ page }) => {
            await page.goto('/calendar?tampilan=minggu');
            await page.context().clearCookies();
            await page.locator('[data-shift-weeks="1"]').click();
            await expect(page).toHaveURL(/\/login/);
        });

        test('rentang tanpa jadwal menjelaskan keadaannya', async ({ page }) => {
            // Jauh di luar tahun anggaran mana pun yang dibuat tes lain.
            await page.goto('/calendar?tampilan=bulan&tanggal=2001-01-01');

            await expect(page.locator('.timeline')).toContainText('Belum ada pelaksanaan pada periode ini.');
            await expect(page.getByRole('link', { name: 'Tambah pelaksanaan' })).toBeVisible();
            expect(await findAccessibilityIssues(page)).toEqual([]);
        });

        test.describe('di ponsel', () => {
            test.use({ viewport: { width: 390, height: 844 } });

            test('jadwal tampil sebagai daftar', async ({ page }) => {
                const location = await createDraft(page, { theme: 'Saku', start: today(), end: today() });
                await page.goto('/calendar');

                await expect(page.locator('.schedule-list').getByRole('region', { name: location })).toBeVisible();
                expect(await findAccessibilityIssues(page)).toEqual([]);
            });
        });
    });

    test('pegawai biasa hanya melihat kalender', async ({ page }) => {
        await login(page, accounts.employee);
        await page.goto('/calendar');

        await expect(page.getByRole('heading', { name: 'Kalender pelaksanaan', level: 1 })).toBeVisible();
        await expect(page.getByRole('link', { name: 'Tambah pelaksanaan' })).toHaveCount(0);
    });
});
