// Dev tooling only. Base URL is the XAMPP site; override with set BASE_URL=... in CMD.
// Uses the installed Microsoft Edge because Windows blocked Playwright's bundled browser (spawn EPERM).
// To use the bundled browser instead: set PW_CHANNEL=
const { defineConfig, devices } = require('@playwright/test');

const channel = process.env.PW_CHANNEL === undefined ? 'msedge' : process.env.PW_CHANNEL || undefined;

// tests/screenshot.spec.js rewrites screenshot.png, so it only runs when named: npm run screenshot
// tests/hub.spec.js needs Styles set to Hub, so it only runs when named: npm run test:hub
const wantsScreenshot = process.argv.some((a) => a.includes('screenshot.spec'));
const wantsHub = process.argv.some((a) => a.includes('hub.spec'));
// tests/kit-shots.spec.js writes the AppCave Kit README images, so it only runs when named: npm run kit-shots
const wantsKitShots = process.argv.some((a) => a.includes('kit-shots.spec'));

module.exports = defineConfig({
	testDir: './tests',
	testIgnore: [...(wantsScreenshot ? [] : ['**/screenshot.spec.js']), ...(wantsHub ? [] : ['**/hub.spec.js']), ...(wantsKitShots ? [] : ['**/kit-shots.spec.js'])],
	reporter: [['list'], ['html', { open: 'never' }]],
	use: {
		baseURL: process.env.BASE_URL || 'http://localhost/dev/',
		screenshot: 'only-on-failure',
	},
	projects: [{ name: 'edge', use: { ...devices['Desktop Edge'], channel } }],
});
