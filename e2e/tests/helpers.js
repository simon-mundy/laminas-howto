const { expect } = require('@playwright/test');
const { default: AxeBuilder } = require('@axe-core/playwright');

const wcagAA = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'];

async function expectNoViolations(page) {
    const { violations } = await new AxeBuilder({ page }).withTags(wcagAA).analyze();

    expect(violations).toEqual([]);
}

/** Submits invalid input and waits for the page that reports it */
async function submitWithoutBrowserValidation(page, button) {
    await page.locator('form').evaluate((form) => { form.noValidate = true; });
    await page.getByRole('button', { name: button }).click();
    await expect(page.getByRole('alert')).toBeVisible();
}

async function expectTargetAndFocus(page, control) {
    expect((await control.boundingBox()).height).toBeGreaterThanOrEqual(44);
    await control.focus();
    await page.keyboard.press('Shift');
    await expect(control).toHaveCSS('outline-style', 'solid');
    await expect(control).toHaveCSS('outline-width', '3px');
}

// Safari only moves to buttons and checkboxes with Option+Tab unless the user changes that setting
function nextControl(browserName) {
    return browserName === 'webkit' && process.platform === 'darwin' ? 'Alt+Tab' : 'Tab';
}

module.exports = { expectNoViolations, expectTargetAndFocus, nextControl, submitWithoutBrowserValidation };
