/**
 * Captures the screenshots shown on the public website from a QA server seeded with synthetic
 * data (DatabaseSeeder and QualityGateSeeder; see the README). Never point it at production:
 * the pictures must contain no real accounts.
 *
 *   E2E_BASE_URL=http://127.0.0.1:8001 node scripts/capture-screenshots.mjs
 *
 * Writes JPEG files to public/images/screenshots/. The pictures are in English.
 */
import { chromium } from '@playwright/test';
import { mkdir } from 'node:fs/promises';
import process from 'node:process';

const base = process.env.E2E_BASE_URL ?? 'http://127.0.0.1:8001';
const email = process.env.SCREENSHOT_EMAIL ?? 'admin@admin.com';
const password = process.env.SCREENSHOT_PASSWORD ?? 'password';
const out = 'public/images/screenshots';

const shots = [
    { file: 'search.jpg', path: '/search', ready: 'a[href^="/studies/"]' },
    { file: 'study.jpg', path: '/studies/NCT00000001', ready: 'h1' },
    { file: 'digest.jpg', path: '/digests/samples', ready: '[role="tab"]' },
];

const login = await fetch(`${base}/api/auth/login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    body: JSON.stringify({ email, password }),
});
if (!login.ok) throw new Error(`Login failed with HTTP ${login.status}. Is ${base} a seeded QA server?`);
const { access_token: token } = await login.json();

await mkdir(out, { recursive: true });
const browser = await chromium.launch(
    process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH ? { executablePath: process.env.PLAYWRIGHT_CHROMIUM_EXECUTABLE_PATH } : {},
);
const context = await browser.newContext({ viewport: { width: 1280, height: 800 }, locale: 'en-US', colorScheme: 'light', reducedMotion: 'reduce' });
await context.addInitScript((value) => {
    localStorage.setItem('ctw.token', value);
    localStorage.setItem('ctw.consent', JSON.stringify({ version: 1, preferences: false, decided_at: '2026-01-01T00:00:00.000Z' }));
}, token);

const page = await context.newPage();
for (const shot of shots) {
    await page.goto(`${base}${shot.path}`);
    await page.locator(shot.ready).first().waitFor();
    await page.waitForLoadState('networkidle');
    await page.screenshot({ path: `${out}/${shot.file}`, type: 'jpeg', quality: 80 });
    console.log(`${out}/${shot.file}`);
}

await browser.close();
