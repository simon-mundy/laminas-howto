const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    nextControl,
    submitWithoutBrowserValidation,
} = require('./helpers');

const password = 'correct horse battery staple';

test('the empty form passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/login');

    await expectNoViolations(page);
});

test('wrong credentials are announced and the password is not sent back', async ({ page }) => {
    await page.goto('/login');
    await page.getByLabel('Email address').fill('sam@example.com');
    await page.getByLabel('Password').fill('wrong password');
    await page.getByRole('button', { name: 'Sign in' }).click();

    await expect(page).toHaveTitle('Error: Sign in');
    await expect(page.getByRole('alert')).toBeFocused();
    await expect(page.getByLabel('Email address')).toHaveValue('sam@example.com');
    await expect(page.getByLabel('Password')).toHaveValue('');
    await expectNoViolations(page);

    await page.getByRole('link', { name: 'The email address or password is incorrect' }).click();
    await expect(page.getByLabel('Email address')).toBeFocused();
});

for (const colorScheme of ['light', 'dark']) {
    test(`the form and its errors stay accessible in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/login');
        await submitWithoutBrowserValidation(page, 'Sign in');

        await expectNoViolations(page);
    });
}

test('the page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/login');
    await submitWithoutBrowserValidation(page, 'Sign in');

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});

test('controls are large enough to hit and show keyboard focus', async ({ page }) => {
    await page.goto('/login');

    for (const control of [
        page.getByLabel('Email address'),
        page.getByLabel('Password'),
        page.getByRole('button', { name: 'Sign in' }),
    ]) {
        await expectTargetAndFocus(page, control);
    }

    const checkbox = page.getByLabel('Keep me signed in');
    expect((await checkbox.boundingBox()).height).toBeGreaterThanOrEqual(24);
    expect((await page.getByText('Keep me signed in').boundingBox()).height).toBeGreaterThanOrEqual(44);
    await checkbox.focus();
    await page.keyboard.press('Shift');
    await expect(checkbox).toHaveCSS('outline-style', 'solid');
});

test('a visitor can sign in with the keyboard alone', async ({ page, browserName }) => {
    await page.goto('/login');
    await page.getByLabel('Email address').focus();
    await page.keyboard.type('sam@example.com');
    await page.keyboard.press('Tab');
    await page.keyboard.type(password);
    await page.keyboard.press(nextControl(browserName));
    await page.keyboard.press('Space');
    await expect(page.getByLabel('Keep me signed in')).toBeChecked();
    await page.keyboard.press(nextControl(browserName));
    await expect(page.getByRole('button', { name: 'Sign in' })).toBeFocused();
    await page.keyboard.press('Enter');

    await expect(page.getByRole('status')).toHaveText('You are signed in.');
    await expect(page).toHaveURL(/\/login$/);
    await expectNoViolations(page);
});

test('the session cookie is hidden from scripts and from other sites', async ({ page, context }) => {
    await page.goto('/login');

    const [session] = await context.cookies();

    expect(session).toMatchObject({ httpOnly: true, sameSite: 'Lax' });
});
