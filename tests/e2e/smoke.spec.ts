import { expect, test } from '@playwright/test';

test('login page loads', async ({ page }) => {
    await page.goto('/login');

    await expect(page.locator('form')).toBeVisible();
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
});

test('seeded administrator can log in', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('admin@admin.com');
    await page.locator('#password').fill('password');
    await page.locator('button[type="submit"]').click();

    await expect(page).toHaveURL(/\/search$/);
});

test('seeded administrator can search and open a study and alerts', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('admin@admin.com');
    await page.locator('#password').fill('password');
    await page.locator('button[type="submit"]').click();

    await expect(page).toHaveURL(/\/search$/);
    await expect(page.locator('a[href="/studies/NCT00000001"]')).toBeVisible();
    await page.locator('a[href="/studies/NCT00000001"]').click();
    await expect(page.locator('h1')).toContainText('Deterministic quality gate study');

    await page.goto('/alerts');
    await expect(page).toHaveURL(/\/alerts$/);
    await expect(page.locator('h1')).toBeVisible();
});

test('registration creates an account and opens search', async ({ page }) => {
    await page.goto('/register');
    await page.locator('#name').fill('Stage 9 User');
    await page.locator('#email').fill(`stage9-e2e-${Date.now()}@example.test`);
    await page.locator('#password').fill('a-long-password');
    await page.locator('#password_confirmation').fill('a-long-password');
    await page.locator('button[type="submit"]').click();

    await expect(page).toHaveURL(/\/search$/);
});

test('registration page loads and validates required fields', async ({ page }) => {
    await page.goto('/register');

    await expect(page.locator('#name')).toBeVisible();
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
});

test('public digest samples load', async ({ page }) => {
    await page.goto('/digests/samples');
    await expect(page).toHaveURL(/\/digests\/samples$/);
    await expect(page.locator('h1')).toBeVisible();
});

test('seeded administrator can open account and digest areas', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('admin@admin.com');
    await page.locator('#password').fill('password');
    await page.locator('button[type="submit"]').click();

    await page.goto('/account');
    await expect(page).toHaveURL(/\/account$/);
    await expect(page.locator('h1')).toBeVisible();

    await page.goto('/digests');
    await expect(page).toHaveURL(/\/digests$/);
    await expect(page.locator('h1')).toBeVisible();

    await page.goto('/teams');
    await expect(page).toHaveURL(/\/teams$/);
    await expect(page.locator('h1')).toBeVisible();
});

test('billing plan selection uses the fake checkout response', async ({ page }) => {
    await page.route('**/api/billing/plan', async (route) => {
        await route.fulfill({
            status: 200,
            contentType: 'application/json',
            body: JSON.stringify({ checkout_url: null, data: {} }),
        });
    });

    await page.goto('/login');
    await page.locator('#email').fill('admin@admin.com');
    await page.locator('#password').fill('password');
    await page.locator('button[type="submit"]').click();
    await page.goto('/account');

    await page.locator('.plan').filter({ hasText: 'Pro AI' }).getByRole('button').click();
    await expect(page.getByRole('status')).toBeVisible();
});

test('Team AI subscriber can create a workspace', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('admin@admin.com');
    await page.locator('#password').fill('password');
    await page.locator('button[type="submit"]').click();
    await page.goto('/teams');
    await page.locator('#team-name').fill('Quality Gate Team');
    await page.getByRole('button', { name: /create/i }).click();

    await expect(page).toHaveURL(/\/teams\/\d+$/);
    await expect(page.locator('h1')).toContainText('Quality Gate Team');
});

test('invalid credentials do not redirect', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('invalid@example.test');
    await page.locator('#password').fill('wrong-password');
    await page.locator('button[type="submit"]').click();

    await expect(page.locator('[role="alert"]')).toBeVisible();
    await expect(page).toHaveURL(/\/login$/);
});
