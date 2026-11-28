// Smoke test: the front page of the local site loads with no axe violations.
// The path is relative ('' and not '/'): '/' would resolve to the server root
// (the XAMPP welcome page) instead of the site at baseURL.
const { test, expect } = require('@playwright/test');
const AxeBuilder = require('@axe-core/playwright').default;

test('front page loads and axe runs', async ({ page }) => {
	const response = await page.goto('');
	expect(response.status()).toBeLessThan(400);

	const results = await new AxeBuilder({ page }).analyze();
	const summary = results.violations.map((v) => `${v.id}: ${v.nodes.map((n) => n.target.join(' ')).slice(0, 3).join(' | ')}`).join('\n');
	expect(results.violations, summary).toEqual([]);
});
