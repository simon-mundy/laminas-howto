const { test, expect } = require('@playwright/test');
const { expectNoViolations } = require('../helpers');

async function tryPassword(page, email) {
    await page.goto('/login');
    await page.getByLabel('Email address').fill(email);
    await page.getByLabel('Password').fill('wrong password');
    const response = page.waitForResponse((reply) => reply.request().method() === 'POST');
    await page.getByRole('button', { name: 'Sign in' }).click();

    return response;
}

test('repeated attempts are refused with an accessible explanation', async ({ page }, testInfo) => {
    const email = `${testInfo.project.name.replaceAll(/\W+/g, '-')}-${Date.now()}@example.com`;

    for (let attempt = 0; attempt < 5; attempt += 1) {
        expect((await tryPassword(page, email)).status()).toBe(200);
    }
    const refused = await tryPassword(page, email);

    expect(refused.status()).toBe(429);
    const retryAfter = Number(refused.headers()['retry-after']);
    expect(retryAfter).toBeGreaterThan(0);
    expect(retryAfter).toBeLessThanOrEqual(900);
    await expect(page.getByRole('alert')).toContainText('Too many sign-in attempts. Try again in 15 minutes');
    await expectNoViolations(page);
});
