const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    submitWithoutBrowserValidation,
} = require('./helpers');

test('the filled in order passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/order');

    await expect(page.getByRole('group', { name: 'Line 2' })).toBeVisible();
    await expectNoViolations(page);
});

test('a line can be added with blank fields elsewhere, and focus moves to it', async ({ page }) => {
    await page.goto('/order');
    await page.getByLabel('Order reference').fill('');
    await page.getByRole('button', { name: 'Add another line' }).click();

    const added = page.getByRole('group', { name: 'Line 3' });
    await expect(added.getByLabel('Description')).toBeFocused();
    await expect(page.getByRole('alert')).toHaveCount(0);
    await expectNoViolations(page);
});

test('removing a line renumbers the rest and keeps a place to carry on', async ({ page }) => {
    await page.goto('/order');
    await page.getByRole('button', { name: 'Remove line 1' }).click();

    await expect(page.getByRole('group', { name: 'Line 1' }).getByLabel('Description')).toHaveValue('Desk lamp');
    await expect(page.getByRole('button', { name: /Remove line/ })).toHaveCount(0);
    const add = page.getByRole('button', { name: 'Add another line' });
    await expect(add).toBeFocused();
    await expect(add).toHaveAccessibleDescription('Line 1 was removed. Any lines after it have moved up.');
    await expectNoViolations(page);
});

test('pressing Enter saves the order rather than removing a line', async ({ page }) => {
    await page.goto('/order');
    await page.getByRole('group', { name: 'Line 1' }).getByLabel('Description').press('Enter');

    await expect(page.getByRole('status')).toHaveText('Saved order PO-1001. Total: 61.00.');
    await expect(page).toHaveURL(/\/order$/);
    await expectNoViolations(page);
});

for (const colorScheme of ['light', 'dark']) {
    test(`errors name their line and link to the field in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/order');
        await page.getByRole('group', { name: 'Line 2' }).getByLabel('Unit price').fill('free');
        await submitWithoutBrowserValidation(page, 'Save order');

        await expect(page.getByRole('alert')).toBeFocused();
        await expectNoViolations(page);
        await page.getByRole('link', { name: 'Line 2: Enter a unit price as an amount, such as 12.50' }).click();
        await expect(page.getByRole('group', { name: 'Line 2' }).getByLabel('Unit price')).toBeFocused();
    });
}

test('the order reflows at 320 pixels and has large, visibly focused buttons', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/order');

    for (const name of ['Remove line 1', 'Add another line', 'Save order']) {
        await expectTargetAndFocus(page, page.getByRole('button', { name }));
    }

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});
