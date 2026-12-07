const { defineConfig, devices } = require('@playwright/test');

const php = process.env.PHP_BINARY || 'php';
const apps = [
    { name: 'mezzio', directory: 'forms/mezzio', port: 8081, testIgnore: 'authentication/**' },
    { name: 'mvc', directory: 'forms/mvc', port: 8082, testIgnore: 'authentication/**' },
    { name: 'authentication mezzio', directory: 'authentication/mezzio', port: 8083, testMatch: 'authentication/**' },
    { name: 'authentication mvc', directory: 'authentication/mvc', port: 8084, testMatch: 'authentication/**' },
];

module.exports = defineConfig({
    testDir: './tests',
    globalSetup: './clear-sign-in-attempts.js',
    globalTeardown: './clear-sign-in-attempts.js',
    workers: 1,
    projects: apps.flatMap(({ name, port, testIgnore = [], testMatch = '**/*.spec.js' }) =>
        ['Desktop Chrome', 'Desktop Firefox', 'Desktop Safari'].map((browser) => ({
            name: `${name}: ${browser}`,
            testIgnore,
            testMatch,
            use: { ...devices[browser], baseURL: `http://127.0.0.1:${port}` },
        })),
    ),
    webServer: apps.map(({ directory, port }) => ({
        command: `${php} -d display_errors=1 -d display_startup_errors=0 -d upload_max_filesize=2M -d post_max_size=8M -S 127.0.0.1:${port} -t public`,
        cwd: `../examples/${directory}`,
        url: `http://127.0.0.1:${port}/hello`,
        reuseExistingServer: false,
    })),
});
