const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    nextControl,
    submitWithoutBrowserValidation,
} = require('./helpers');

const reset = '/reset-password?token=demo-reset-token';
const pages = [
    { path: '/forgot-password', button: 'Send reset link' },
    { path: reset, button: 'Set new password' },
    { path: '/change-password', button: 'Change password' },
];

for (const { path, button } of pages) {
    test(`${path} passes automated WCAG 2.2 AA checks, empty and with errors`, async ({ page }) => {
        await page.goto(path);
        await expectNoViolations(page);

        for (const colorScheme of ['light', 'dark']) {
            await page.emulateMedia({ colorScheme });
            await submitWithoutBrowserValidation(page, button);
            await expect(page.getByRole('alert')).toBeFocused();
            await expectNoViolations(page);
        }
    });

    test(`${path} reflows at 320 pixels and has large, visibly focused controls`, async ({ page }) => {
        await page.setViewportSize({ width: 320, height: 640 });
        await page.goto(path);

        await expectTargetAndFocus(page, page.getByRole('button', { name: button }));
        await submitWithoutBrowserValidation(page, button);
        await expect(page.getByRole('alert')).toBeVisible();

        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

        expect(overflow).toBeLessThanOrEqual(0);
    });
}

test('asking for a link announces the same answer for an unknown address', async ({ page }) => {
    await page.goto('/forgot-password');
    await page.getByLabel('Email address').fill('nobody@example.com');
    await page.getByLabel('Email address').press('Enter');

    await expect(page.getByRole('status')).toContainText('If an account uses that address');
    await expectNoViolations(page);
});

test('a password can be reset from the keyboard, ending at sign in', async ({ page, browserName }) => {
    await page.goto(reset);
    await page.getByLabel('New password', { exact: true }).focus();
    await page.keyboard.type('a quite long new password');
    await page.keyboard.press(nextControl(browserName));
    await page.keyboard.type('a quite long new password');
    await page.keyboard.press('Enter');

    await expect(page).toHaveURL(/\/login$/);
    await expect(page.getByRole('status')).toContainText('Your password has been changed');
});

test('a bad reset link explains itself and leads back', async ({ page }) => {
    const response = await page.goto('/reset-password?token=wrong');

    expect(response.status()).toBe(400);
    await expectNoViolations(page);

    await page.getByRole('link', { name: 'Request a new link' }).click();
    await expect(page).toHaveURL(/\/forgot-password$/);
});

test('a wrong current password is linked to its field, then the change succeeds', async ({ page }) => {
    await page.goto('/change-password');

    for (const current of ['wrong', 'correct horse battery staple']) {
        await page.getByLabel('Current password').fill(current);
        await page.getByLabel('New password', { exact: true }).fill('a quite long new password');
        await page.getByLabel('Type your new password again').fill('a quite long new password');
        await page.getByRole('button', { name: 'Change password' }).click();

        if (current === 'wrong') {
            await page.getByRole('link', { name: 'Your current password is incorrect' }).click();
            await expect(page.getByLabel('Current password')).toBeFocused();
            await expect(page.getByLabel('New password', { exact: true })).toHaveValue('');
        }
    }

    await expect(page.getByRole('status')).toHaveText('Your password has been changed.');
});
