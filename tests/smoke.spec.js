// Phase 0 smoke test: proves Playwright and axe-core run against the local site.
// Later phases add screenshot and accessibility checks per demo page.
const { test, expect } = require('@playwright/test');
const AxeBuilder = require('@axe-core/playwright').default;

test('front page loads and axe runs', async ({ page }) => {
	const response = await page.goto('/');
	expect(response.status()).toBeLessThan(400);

	const results = await new AxeBuilder({ page }).analyze();
	// Phase 0 only checks that axe runs. Phase 3+ will require zero violations.
	console.log(`axe violations on current front page: ${results.violations.length}`);
	expect(Array.isArray(results.violations)).toBe(true);
});
