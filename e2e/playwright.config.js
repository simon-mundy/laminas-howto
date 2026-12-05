const { defineConfig, devices } = require('@playwright/test');

const php = process.env.PHP_BINARY || 'php';
const apps = { mezzio: 8081, mvc: 8082 };

module.exports = defineConfig({
    testDir: './tests',
    workers: 1,
    projects: Object.entries(apps).flatMap(([app, port]) =>
        ['Desktop Chrome', 'Desktop Firefox', 'Desktop Safari'].map((browser) => ({
            name: `${app}: ${browser}`,
            use: { ...devices[browser], baseURL: `http://127.0.0.1:${port}` },
        })),
    ),
    webServer: Object.entries(apps).map(([name, port]) => ({
        command: `${php} -d display_errors=1 -d display_startup_errors=0 -d upload_max_filesize=2M -d post_max_size=8M -S 127.0.0.1:${port} -t public`,
        cwd: `../examples/forms/${name}`,
        url: `http://127.0.0.1:${port}/hello`,
        reuseExistingServer: false,
    })),
});
