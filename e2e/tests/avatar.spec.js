const path = require('node:path');
const { test, expect } = require('@playwright/test');
const {
    expectNoViolations,
    expectTargetAndFocus,
    submitWithoutBrowserValidation,
} = require('./helpers');

const megabyte = 1024 * 1024;

/** Only the header of a PNG, which is all that the type and dimensions are read from */
function png(width, height, bytes = 33) {
    const file = Buffer.alloc(bytes);
    Buffer.from('\x89PNG\r\n\x1a\n', 'latin1').copy(file);
    file.writeUInt32BE(13, 8);
    file.write('IHDR', 12);
    file.writeUInt32BE(width, 16);
    file.writeUInt32BE(height, 20);
    file.writeUInt8(8, 24);
    file.writeUInt8(2, 25);

    return { name: 'photo.png', mimeType: 'image/png', buffer: file };
}

async function upload(page, file) {
    await page.getByLabel('Profile photo').setInputFiles(file);
    await page.getByRole('button', { name: 'Upload photo' }).click();
}

test('the empty form passes automated WCAG 2.2 AA checks', async ({ page }) => {
    await page.goto('/avatar');

    await expectNoViolations(page);
});

test('a photo within the limits is received', async ({ page }) => {
    await page.goto('/avatar');
    await upload(page, png(200, 200));

    await expect(page.getByRole('status')).toHaveText('Received your new photo: 33 bytes.');
    await expect(page).toHaveURL(/\/avatar$/);
    await expectNoViolations(page);
});

test('the demo says the received photo was only checked', async ({ page }) => {
    await page.goto('/avatar');
    await upload(page, png(200, 200));

    await expect(page.locator('.demo-note')).toContainText('Demo only: the photo passed its checks');
});

for (const name of ['photo.jpg', 'photo.webp']) {
    test(`${name} is received`, async ({ page }) => {
        await page.goto('/avatar');
        await upload(page, path.join(__dirname, '../../examples/forms/shared/tests/TestAsset/images', name));

        await expect(page.getByRole('status')).toHaveText(/^Received your new photo: \d+ bytes\.$/);
    });
}

const rejected = {
    'a text file called photo.png': [
        { name: 'photo.png', mimeType: 'image/png', buffer: Buffer.from('not an image') },
        'Choose a JPEG, PNG or WebP image',
    ],
    'a tiny image': [
        png(10, 200),
        'The image must be at least 100 pixels wide',
    ],
    'an image over the form limit': [png(200, 200, megabyte + 1), 'The image must be 1MB or smaller'],
    'an image over upload_max_filesize': [png(200, 200, 3 * megabyte), 'The image must be 1MB or smaller'],
    'a request over post_max_size': [png(200, 200, 9 * megabyte), 'The image must be 1MB or smaller'],
};

for (const [name, [file, message]] of Object.entries(rejected)) {
    test(`${name} is refused with one message, and the next choice works`, async ({ page }) => {
        await page.goto('/avatar');
        await upload(page, file);

        await expect(page.getByRole('alert')).toBeFocused();
        await expect(page.getByRole('alert').getByRole('listitem')).toHaveText([message]);
        await expect(page).toHaveTitle('Error: Change your photo');

        await upload(page, png(200, 200));
        await expect(page.getByRole('status')).toHaveText('Received your new photo: 33 bytes.');
    });
}

for (const colorScheme of ['light', 'dark']) {
    test(`sending nothing links the error to the field in ${colorScheme} mode`, async ({ page }) => {
        await page.emulateMedia({ colorScheme });
        await page.goto('/avatar');
        await submitWithoutBrowserValidation(page, 'Upload photo');

        await expectNoViolations(page);
        await page.getByRole('link', { name: 'Choose an image to upload' }).click();
        await expect(page.getByLabel('Profile photo')).toBeFocused();
    });
}

test('the form reflows at 320 pixels and has large, visibly focused controls', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 640 });
    await page.goto('/avatar');

    await expectTargetAndFocus(page, page.getByLabel('Profile photo'));
    await expectTargetAndFocus(page, page.getByRole('button', { name: 'Upload photo' }));

    const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);

    expect(overflow).toBeLessThanOrEqual(0);
});
