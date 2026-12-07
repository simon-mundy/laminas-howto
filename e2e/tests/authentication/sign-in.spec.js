const { test, expect } = require('@playwright/test');
const { expectNoViolations, expectTargetAndFocus } = require('../helpers');

async function signIn(page) {
    await page.goto('/login');
    await page.getByLabel('Email address').fill('sam@example.com');
    await page.getByLabel('Password').fill('correct horse battery staple');
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page.getByRole('status')).toHaveText('You are signed in.');
}

async function sessionCookie(context) {
    const [session] = await context.cookies();

    return session;
}

for (const colorScheme of ['light', 'dark']) {
    test(`signed in and signed out pages pass automated checks in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/');
        await expectNoViolations(page);

        await signIn(page);
        await expect(page.getByText('Signed in as sam@example.com')).toBeVisible();
        await expectNoViolations(page);

        await page.getByRole('button', { name: 'Sign out' }).click();
        await expect(page.getByRole('status')).toHaveText('You are signed out.');
        await expect(page.getByRole('status')).toBeFocused();
        await expectNoViolations(page);
    });
}

test('the session cookie changes at sign-in and sign-out, and old ones stop working', async ({ page, context }) => {
    await page.goto('/login');
    const anonymous = await sessionCookie(context);

    await signIn(page);
    const signedIn = await sessionCookie(context);
    expect(signedIn.value).not.toBe(anonymous.value);
    expect(signedIn).toMatchObject({ httpOnly: true, sameSite: 'Lax' });

    await page.getByRole('button', { name: 'Sign out' }).click();
    await expect(page.getByRole('status')).toHaveText('You are signed out.');
    expect((await sessionCookie(context)).value).not.toBe(signedIn.value);

    await context.clearCookies();
    await context.addCookies([signedIn]);
    await page.goto('/');
    await expect(page.getByText('You are not signed in.')).toBeVisible();
});

test('the sign-out button is large enough to hit and shows keyboard focus', async ({ page }) => {
    await signIn(page);

    await expectTargetAndFocus(page, page.getByRole('button', { name: 'Sign out' }));
});

test('the signed-in page reflows at 320 pixels without sideways scrolling', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await signIn(page);

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});
