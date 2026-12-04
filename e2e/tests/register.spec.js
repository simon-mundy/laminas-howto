const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    nextControl,
    submitWithoutBrowserValidation,
} = require('./helpers');

const password = 'correct horse battery staple';

async function fill(page, email, confirmation = password) {
    await page.getByLabel('Your name').fill('Alex');
    await page.getByLabel('Email address').fill(email);
    await page.getByLabel('Password', { exact: true }).fill(password);
    await page.getByLabel('Type your password again').fill(confirmation);
    await page.getByLabel('I agree to the terms of service').check();
}

test('the empty form passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/register');

    await expectNoViolations(page);
});

test('a taken address is announced and linked, and the passwords are not sent back', async ({ page }) => {
    await page.goto('/register');
    await fill(page, 'sam@example.com');
    await page.getByRole('button', { name: 'Create account' }).click();

    await expect(page).toHaveTitle('Error: Create an account');
    await expect(page.getByRole('alert')).toBeFocused();
    await expect(page.getByLabel('Password', { exact: true })).toHaveValue('');
    await expect(page.getByLabel('Type your password again')).toHaveValue('');
    await expectNoViolations(page);

    await page.getByRole('link', { name: 'An account already uses this email address. Sign in instead' }).click();
    await expect(page.getByLabel('Email address')).toBeFocused();
});

for (const colorScheme of ['light', 'dark']) {
    test(`the form and its errors stay accessible in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/register');
        await submitWithoutBrowserValidation(page, 'Create account');

        await expectNoViolations(page);
    });
}

test('the page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/register');
    await submitWithoutBrowserValidation(page, 'Create account');

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});

test('text controls are large enough to hit and show keyboard focus', async ({ page }) => {
    await page.goto('/register');

    for (const control of [
        page.getByLabel('Your name'),
        page.getByLabel('Email address'),
        page.getByLabel('Password', { exact: true }),
        page.getByLabel('Type your password again'),
        page.getByRole('button', { name: 'Create account' }),
    ]) {
        await expectTargetAndFocus(page, control);
    }
});

test('a visitor can register with the keyboard alone', async ({ page, browserName }) => {
    await page.goto('/register');
    await page.getByLabel('Your name').focus();
    await page.keyboard.type('Alex');
    await page.keyboard.press('Tab');
    await page.keyboard.type('alex@example.com');
    await page.keyboard.press('Tab');
    await page.keyboard.type(password);
    await page.keyboard.press('Tab');
    await page.keyboard.type(password);
    await page.keyboard.press(nextControl(browserName));
    await page.keyboard.press('Space');
    await expect(page.getByLabel('I agree to the terms of service')).toBeChecked();
    await page.keyboard.press(nextControl(browserName));
    await expect(page.getByRole('button', { name: 'Create account' })).toBeFocused();
    await page.keyboard.press('Enter');

    await expect(page.getByRole('status')).toHaveText('Your account has been created.');
    await expect(page).toHaveURL(/\/register$/);
    await expectNoViolations(page);
});
