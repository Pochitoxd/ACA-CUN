import { defineConfig } from '@playwright/test';

export default defineConfig({
    testDir: './tests/e2e',
    reporter: [['list'], ['html', { outputFolder: 'reportes/e2e', open: 'never' }]],
    outputDir: 'reportes/e2e-resultados',
    use: {
        baseURL: process.env.URL_BASE ?? 'http://127.0.0.1:8000',
        screenshot: 'on',
        trace: 'retain-on-failure',
    },
});
