import type { Locator, Page } from '@playwright/test';

const directory = process.env.E2E_GUIDE_DIR;

/**
 * Menyimpan tangkapan layar untuk panduan pengguna bila E2E_GUIDE_DIR diisi; selain itu
 * tidak melakukan apa pun. `top` digulir sampai tepat di bawah topbar yang menempel.
 */
export async function capture(page: Page, name: string, top?: Locator): Promise<void> {
    if (!directory) return;

    await page.evaluate((offset) => window.scrollTo({ top: offset, behavior: 'instant' }), top ? await top.evaluate((element) => element.getBoundingClientRect().top + window.scrollY - 84) : 0);
    await page.waitForTimeout(400);
    await page.screenshot({ path: `${directory}/${name}.png` });
}
