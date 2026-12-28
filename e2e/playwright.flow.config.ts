import { defineConfig, devices } from '@playwright/test';
import base from './playwright.config';

/**
 * Alur penuh dari database kosong, dijalankan oleh `scripts/e2e-flow.sh`.
 * Tanpa pengulangan: percobaan kedua tidak lagi dimulai dari database kosong.
 */
export default defineConfig(base, {
    testDir: './flow',
    timeout: 240_000,
    retries: 0,
    reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report/alur-penuh' }]],
    outputDir: 'test-results/alur-penuh',
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'], viewport: { width: 1280, height: 800 } } }],
});
