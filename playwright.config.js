// Dev tooling only. Base URL is the XAMPP site; override with set BASE_URL=... in CMD.
// Uses the installed Microsoft Edge because Windows blocked Playwright's bundled browser (spawn EPERM).
// To use the bundled browser instead: set PW_CHANNEL=
const { defineConfig, devices } = require('@playwright/test');

const channel = process.env.PW_CHANNEL === undefined ? 'msedge' : process.env.PW_CHANNEL || undefined;

module.exports = defineConfig({
	testDir: './tests',
	reporter: [['list'], ['html', { open: 'never' }]],
	use: {
		baseURL: process.env.BASE_URL || 'http://localhost/dev/',
		screenshot: 'only-on-failure',
	},
	projects: [{ name: 'edge', use: { ...devices['Desktop Edge'], channel } }],
});
