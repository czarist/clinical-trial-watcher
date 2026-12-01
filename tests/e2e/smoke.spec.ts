import { expect, test, type Locator, type Page, type Response } from '@playwright/test';

async function submit(page: Page, button: Locator, method: string, path: string | RegExp, status = 200): Promise<void> {
    const response = page.waitForResponse((response) => {
        const pathname = new URL(response.url()).pathname;
        return response.request().method() === method
            && (typeof path === 'string' ? pathname === path : path.test(pathname));
    });
    await button.click();
    expect((await response).status()).toBe(status);
}

async function openAuthenticated(page: Page, path?: string): Promise<void> {
    const me = page.waitForResponse((response) => new URL(response.url()).pathname === '/api/auth/me');
    if (path) await page.goto(path);
    else await page.reload();
    expect((await me).status()).toBe(200);
}

function alertDetail(response: Response): boolean {
    return response.request().method() === 'GET' && /^\/api\/alerts\/\d+$/.test(new URL(response.url()).pathname);
}

// Reuse only the authentication token; every test still gets a fresh browser context.
// The first caller performs the real UI login, including when a test is run alone.
let adminToken: string | null = null;

async function loginAsAdmin(page: Page, email = 'admin@admin.com', password = 'password'): Promise<void> {
    await page.goto('/login');
    if (email === 'admin@admin.com' && adminToken) {
        await page.evaluate((token) => localStorage.setItem('ctw.token', token), adminToken);
        await openAuthenticated(page, '/search');
        await expect(page.getByRole('button', { name: 'Log out' })).toBeVisible();
        return;
    }
    await page.locator('#email').fill(email);
    await page.locator('#password').fill(password);

    const loginResponse = page.waitForResponse((response) => response.url().endsWith('/api/auth/login'));
    const meResponse = page.waitForResponse((response) => response.url().endsWith('/api/auth/me'));
    await page.locator('button[type="submit"]').click();

    expect((await loginResponse).status()).toBe(200);
    expect((await meResponse).status()).toBe(200);
    await expect(page).toHaveURL(/\/search$/);
    if (email === 'admin@admin.com') {
        adminToken = await page.evaluate(() => localStorage.getItem('ctw.token'));
    }
}

test('login page loads', async ({ page }) => {
    await page.goto('/login');

    await expect(page.locator('form')).toBeVisible();
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
});

test('seeded administrator can log in', async ({ page }) => {
    adminToken = null;
    await loginAsAdmin(page);
});

test('seeded administrator can filter search and open a study', async ({ page }) => {
    await loginAsAdmin(page);
    await page.locator('#f-sponsor').fill('Quality Gate Test Sponsor');
    await page.locator('#search-filters button[type="submit"]').click();
    await expect(page).toHaveURL(/sponsor=Quality/);
    await expect(page.locator('a[href="/studies/NCT00000001"]')).toBeVisible();
    await page.locator('a[href="/studies/NCT00000001"]').click();
    await expect(page.locator('h1')).toContainText('Deterministic quality gate study');

    await expect(page.getByText('Synthetic study data used only by automated quality checks.')).toBeVisible();
});

test('registration creates an account and opens search', async ({ page }) => {
    const email = `stage9-e2e-${Date.now()}@example.test`;
    await page.goto('/register');
    await page.locator('#name').fill('Stage 9 User');
    await page.locator('#email').fill(email);
    await page.locator('#password').fill('a-long-password');
    await page.locator('#password_confirmation').fill('a-long-password');

    const registerResponse = page.waitForResponse((response) => response.url().endsWith('/api/auth/register'));
    const meResponse = page.waitForResponse((response) => response.url().endsWith('/api/auth/me'));
    await page.locator('button[type="submit"]').click();

    expect((await registerResponse).status()).toBe(201);
    expect((await meResponse).status()).toBe(200);
    await expect(page).toHaveURL(/\/search$/);
    await submit(page, page.getByRole('button', { name: 'Log out' }), 'POST', '/api/auth/logout', 204);
    await expect(page).toHaveURL(/\/login$/);
    await loginAsAdmin(page, email, 'a-long-password');
});

test('registration page loads and validates required fields', async ({ page }) => {
    await page.goto('/register');

    await expect(page.locator('#name')).toBeVisible();
    await expect(page.locator('#email')).toBeVisible();
    await expect(page.locator('#password')).toBeVisible();
    await page.locator('button[type="submit"]').click();
    await expect(page.locator('#name:invalid')).toBeVisible();
    await expect(page).toHaveURL(/\/register$/);
});

test('public digest samples load', async ({ page }) => {
    await page.goto('/digests/samples');
    await expect(page).toHaveURL(/\/digests\/samples$/);
    await expect(page.locator('h1')).toBeVisible();
    await expect(page.getByRole('tab')).toHaveCount(2);
    await expect(page.locator('article.digest h2')).toContainText('Asthma studies in Brazil');
    await page.getByRole('tab').filter({ hasText: 'Team AI' }).click();
    await expect(page.getByRole('tab').filter({ hasText: 'Team AI' })).toHaveAttribute('aria-selected', 'true');
    await expect(page.locator('article.digest li.item')).not.toHaveCount(0);
});

test('seeded administrator can open account and digest areas', async ({ page }) => {
    await loginAsAdmin(page);

    await openAuthenticated(page, '/account');
    await expect(page).toHaveURL(/\/account$/);
    await expect(page.getByText('Your plan: Team AI.')).toBeVisible();
    const originalName = await page.locator('#name').inputValue();
    await page.locator('#name').fill('Quality Gate Administrator');
    await submit(page, page.getByRole('button', { name: 'Save profile' }), 'PUT', '/api/account/profile');
    await expect(page.getByRole('status')).toHaveText('Profile saved.');
    await openAuthenticated(page);
    await expect(page.locator('#name')).toHaveValue('Quality Gate Administrator');
    await page.locator('#name').fill(originalName);
    await submit(page, page.getByRole('button', { name: 'Save profile' }), 'PUT', '/api/account/profile');
    await expect(page.getByRole('status')).toHaveText('Profile saved.');

    await openAuthenticated(page, '/digests');
    await expect(page).toHaveURL(/\/digests$/);
    await expect(page.getByText('No digest yet.', { exact: false })).toBeVisible();

    await openAuthenticated(page, '/teams');
    await expect(page).toHaveURL(/\/teams$/);
    await expect(page.locator('h1')).toBeVisible();
});

test('billing plan selection uses the fake checkout response', async ({ page }) => {
    let selectedPlan: number | undefined;
    await page.route('**/e2e-checkout', (route) => route.fulfill({
        contentType: 'text/html', body: '<h1>Test checkout</h1>',
    }));
    await page.route('**/api/billing/plan', async (route) => {
        expect(route.request().method()).toBe('POST');
        selectedPlan = route.request().postDataJSON().plan_id;
        await route.fulfill({
            status: 200,
            contentType: 'application/json',
            body: JSON.stringify({ checkout_url: '/e2e-checkout' }),
        });
    });

    await loginAsAdmin(page);
    await openAuthenticated(page, '/account');

    const plans = await page.request.get('/api/plans');
    const proPlan = (await plans.json()).data.find((plan: { name: string }) => plan.name === 'Pro AI');
    expect(proPlan?.is_purchasable, 'Seed the QA database with the synthetic Pro AI price before running browsers').toBe(true);
    await page.getByRole('button', { name: 'Choose Pro AI', exact: true }).click();
    await expect(page).toHaveURL(/\/e2e-checkout$/);
    await expect(page.getByRole('heading', { name: 'Test checkout' })).toBeVisible();
    expect(selectedPlan).toBe(proPlan.id);
});

test('Team AI subscriber can create a workspace', async ({ page }) => {
    await loginAsAdmin(page);
    await openAuthenticated(page, '/teams');
    await page.locator('#team-name').fill('Quality Gate Team');
    await submit(page, page.getByRole('button', { name: 'Create team', exact: true }), 'POST', '/api/teams', 201);

    await expect(page).toHaveURL(/\/teams\/\d+$/);
    await expect(page.locator('h1')).toContainText('Quality Gate Team');
    await openAuthenticated(page);
    await expect(page.locator('h1')).toContainText('Quality Gate Team');
    page.once('dialog', (dialog) => dialog.accept());
    await submit(page, page.getByRole('button', { name: 'Delete team', exact: true }), 'DELETE', /^\/api\/teams\/\d+$/, 204);
    await expect(page).toHaveURL(/\/teams$/);
    await expect(page.getByRole('link', { name: 'Quality Gate Team', exact: true })).toHaveCount(0);
});

test('invalid credentials do not redirect', async ({ page }) => {
    await page.goto('/login');
    await page.locator('#email').fill('invalid@example.test');
    await page.locator('#password').fill('wrong-password');

    const loginResponse = page.waitForResponse((response) => response.url().endsWith('/api/auth/login'));
    await page.locator('button[type="submit"]').click();

    expect((await loginResponse).status()).toBe(401);
    await expect(page.locator('[role="alert"]')).toBeVisible();
    await expect(page).toHaveURL(/\/login$/);
});

test('saved search can be created, edited and deleted', async ({ page }) => {
    await loginAsAdmin(page);
    await openAuthenticated(page, '/alerts/new?sponsor=Quality%20Gate%20Test%20Sponsor');
    await page.locator('#name').fill('Quality Gate Alert');
    // The editor reloads the saved alert after create and overwrites the form. Wait for that
    // response before editing, or a late load puts the frequency back to daily.
    const created = page.waitForResponse(alertDetail);
    await submit(page, page.getByRole('button', { name: 'Create alert', exact: true }), 'POST', '/api/alerts', 201);
    expect((await created).ok()).toBeTruthy();
    await expect(page).toHaveURL(/\/alerts\/\d+$/);
    await expect(page.locator('h1')).toHaveText('Quality Gate Alert');
    await expect(page.locator('#frequency')).toHaveValue('daily');
    await page.locator('#frequency').selectOption('weekly');
    await submit(page, page.getByRole('button', { name: 'Save alert', exact: true }), 'PATCH', /^\/api\/alerts\/\d+$/);
    await expect(page.getByRole('status')).toHaveText('Alert saved.');
    const reloaded = page.waitForResponse(alertDetail);
    await openAuthenticated(page);
    expect((await reloaded).ok()).toBeTruthy();
    await expect(page.locator('#frequency')).toHaveValue('weekly');
    await expect(page.locator('#f-sponsor')).toHaveValue('Quality Gate Test Sponsor');
    await submit(page, page.getByRole('button', { name: 'Delete alert', exact: true }), 'DELETE', /^\/api\/alerts\/\d+$/, 204);
    await expect(page).toHaveURL(/\/alerts$/);
    await expect(page.getByRole('link', { name: 'Quality Gate Alert', exact: true })).toHaveCount(0);
});
