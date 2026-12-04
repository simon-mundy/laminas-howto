const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    nextControl,
    submitWithoutBrowserValidation,
} = require('./helpers');

async function fill(page, message) {
    await page.getByLabel('Your name').fill('Sam');
    await page.getByLabel('Email address').fill('sam@example.com');
    await page.getByLabel('Message').fill(message);
}

test('the empty form passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/contact');

    await expectNoViolations(page);
});

test('errors are announced, focused, linked and still accessible', async ({ page }) => {
    await page.goto('/contact');
    await fill(page, 'Hi');
    await submitWithoutBrowserValidation(page, 'Send message');

    await expect(page).toHaveTitle('Error: Contact us');
    await expect(page.getByRole('alert')).toBeFocused();
    await expectNoViolations(page);

    await page.getByRole('link', { name: 'Your message must be at least 10 characters' }).click();
    await expect(page.getByLabel('Message')).toBeFocused();
});

for (const colorScheme of ['light', 'dark']) {
    test(`the styled form and its errors stay accessible in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/contact');
        await expect(page.locator('main')).toHaveCSS('max-width', '576px');
        await expectNoViolations(page);

        await submitWithoutBrowserValidation(page, 'Send message');
        await expectNoViolations(page);
    });
}

test('the page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/contact');
    await submitWithoutBrowserValidation(page, 'Send message');

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});

test('controls are at least 44 pixels tall and show keyboard focus', async ({ page }) => {
    await page.goto('/contact');
    const controls = [
        page.getByLabel('Your name'),
        page.getByLabel('Email address'),
        page.getByLabel('Message'),
        page.getByRole('button', { name: 'Send message' }),
    ];

    for (const control of controls) {
        await expectTargetAndFocus(page, control);
    }
});

test('the form can be completed with the keyboard alone', async ({ page, browserName }) => {
    await page.goto('/contact');
    await page.getByLabel('Your name').focus();
    await page.keyboard.type('Sam');
    await page.keyboard.press('Tab');
    await page.keyboard.type('sam@example.com');
    await page.keyboard.press('Tab');
    await page.keyboard.type('I would like to know more.');
    await page.keyboard.press(nextControl(browserName));
    await expect(page.getByRole('button', { name: 'Send message' })).toBeFocused();
    await page.keyboard.press('Enter');

    await expect(page.getByRole('status')).toHaveText('Thanks, your message has been sent.');
    await expect(page).toHaveURL(/\/contact$/);
    await expectNoViolations(page);
});
