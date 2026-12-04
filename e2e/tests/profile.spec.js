const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    nextControl,
    submitWithoutBrowserValidation,
} = require('./helpers');

test('the filled in form passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/profile');

    await expect(page.getByLabel('Your name')).toHaveValue('Sam Taylor');
    await expectNoViolations(page);
});

test('an unsafe web address is announced and linked, and the changes are kept', async ({ page }) => {
    await page.goto('/profile');
    await page.getByLabel('Your name').fill('Samantha');
    await page.getByLabel('Website').fill('javascript:alert(1)');
    await submitWithoutBrowserValidation(page, 'Save changes');

    await expect(page).toHaveTitle('Error: Edit your profile');
    await expect(page.getByRole('alert')).toBeFocused();
    await expect(page.getByLabel('Your name')).toHaveValue('Samantha');
    await expectNoViolations(page);

    await page.getByRole('link', { name: 'Enter a web address that starts with http:// or https://' }).click();
    await expect(page.getByLabel('Website')).toBeFocused();
});

for (const colorScheme of ['light', 'dark']) {
    test(`the form and its errors stay accessible in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/profile');
        await page.getByLabel('Country').selectOption('');
        await submitWithoutBrowserValidation(page, 'Save changes');

        await expect(page.getByLabel('Country')).toHaveAttribute('aria-invalid', 'true');
        await expectNoViolations(page);
    });
}

test('the page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/profile');
    await page.getByLabel('Your name').fill('');
    await submitWithoutBrowserValidation(page, 'Save changes');

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});

test('controls are large enough to hit and show keyboard focus', async ({ page }) => {
    await page.goto('/profile');

    for (const control of [
        page.getByLabel('Country'),
        page.getByLabel('Website'),
        page.getByLabel('About you'),
        page.getByRole('button', { name: 'Save changes' }),
    ]) {
        await expectTargetAndFocus(page, control);
    }

    const radio = page.getByRole('radio', { name: 'By post' });
    expect((await radio.boundingBox()).height).toBeGreaterThanOrEqual(24);
    expect((await page.getByText('By post').boundingBox()).height).toBeGreaterThanOrEqual(44);
});

test('the radio buttons are announced as one question and work from the keyboard', async ({ page, browserName }) => {
    await page.goto('/profile');
    await expect(page.getByRole('group', { name: 'How should we contact you?' })).toBeVisible();

    await page.getByRole('radio', { name: 'By email' }).focus();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('radio', { name: 'By post' })).toBeChecked();
    await page.keyboard.press(nextControl(browserName));
    await expect(page.getByRole('button', { name: 'Save changes' })).toBeFocused();
    await page.keyboard.press('Enter');

    await expect(page.getByRole('status')).toHaveText('Saved the profile for Sam Taylor.');
    await expect(page).toHaveURL(/\/profile$/);
    await expectNoViolations(page);
});
