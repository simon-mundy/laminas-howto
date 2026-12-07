const { test, expect } = require('@playwright/test');
const { expectNoViolations } = require('../helpers');

async function fillSignIn(page) {
    await page.getByLabel('Email address').fill('sam@example.com');
    await page.getByLabel('Password').fill('correct horse battery staple');
    await page.getByRole('button', { name: 'Sign in' }).click();
}

for (const colorScheme of ['light', 'dark']) {
    test(`a visitor is asked to sign in, then returned, in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/account?tab=billing');
        await expect(page).toHaveURL('/login');

        await fillSignIn(page);

        await expect(page).toHaveURL('/account?tab=billing');
        await expect(page.getByRole('heading', { name: 'Your account' })).toBeVisible();
        await expect(page.getByRole('status')).toBeFocused();
        await expectNoViolations(page);
    });
}

test('going back after signing out does not show the protected page', async ({ page }) => {
    await page.goto('/account');
    await fillSignIn(page);
    await expect(page).toHaveURL('/account');

    const response = await page.reload();
    expect(response.headers()['cache-control']).toContain('no-store');

    await page.getByRole('link', { name: 'Home', exact: true }).click();
    await page.getByRole('button', { name: 'Sign out' }).click();
    await expect(page.getByRole('status')).toHaveText('You are signed out.');

    await page.goBack();
    await page.goBack();

    await expect(page).toHaveURL('/login');
    await expect(page.getByRole('heading', { name: 'Your account' })).toBeHidden();
});

test('the protected page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/account');
    await fillSignIn(page);
    await expect(page).toHaveURL('/account');

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});
