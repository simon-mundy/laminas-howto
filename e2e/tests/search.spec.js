const { test, expect } = require('@playwright/test');
const { expectNoViolations, expectTargetAndFocus } = require('./helpers');

for (const colorScheme of ['light', 'dark']) {
    test(`results, no results and errors pass automated checks in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });

        for (const query of ['', '?q=piano', '?sort=colour', '?categories%5B%5D=pianos']) {
            await page.goto(`/search${query}`);
            await expectNoViolations(page);
        }
    });
}

test('pressing Enter searches, and the address holds only the fields', async ({ page }) => {
    await page.goto('/search');
    await page.getByRole('search').getByLabel('Product name').fill('lamp');
    await page.getByLabel('Lighting').check();
    await page.getByLabel('Product name').press('Enter');

    await expect(page).toHaveTitle('2 products found for “lamp” - Search products');
    await expect(page).toHaveURL(/\/search\?q=lamp&categories%5B%5D=lighting&sort=name$/);
});

test('opening a saved address restores every field', async ({ page }) => {
    await page.goto('/search?q=desk&categories%5B%5D=lighting&categories%5B%5D=furniture&in_stock=1&sort=price');

    await expect(page.getByLabel('Product name')).toHaveValue('desk');
    await expect(page.getByRole('group', { name: 'Categories' }).getByRole('checkbox', { checked: true })).toHaveCount(2);
    await expect(page.getByLabel('Only show products in stock')).toBeChecked();
    await expect(page.getByLabel('Sort by')).toHaveValue('price');
    await expect(page.getByRole('heading', { level: 2 })).toHaveText('1 product found for “desk”');

    await page.getByRole('link', { name: 'Clear the search' }).click();
    await expect(page.getByLabel('Product name')).toHaveValue('');
});

test('an error links to the field to correct', async ({ page }) => {
    await page.goto('/search?sort=colour');

    await expect(page.getByRole('alert')).toBeFocused();
    await page.getByRole('link', { name: 'Choose a sort order from the list' }).click();
    await expect(page.getByLabel('Sort by')).toBeFocused();
});

test('the search reflows at 320 pixels and has large, visibly focused controls', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/search');

    await expectTargetAndFocus(page, page.getByLabel('Product name'));
    await expectTargetAndFocus(page, page.getByRole('button', { name: 'Search' }));
    expect((await page.getByText('Furniture', { exact: true }).locator('xpath=ancestor-or-self::label').boundingBox()).height)
        .toBeGreaterThanOrEqual(44);

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});
