// Phase 1 checks: tokens, fonts, dark mode, toggle and focus ring on the "Tokens test" page.
// Page setup: create a page with the slug tokens-test and paste tests/fixtures/tokens-test.html
// into the Code editor. Override the URL with: set TOKENS_PAGE=/some-other-page/
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const PAGE = process.env.TOKENS_PAGE || 'tokens-test/';
const SHOTS = path.join( __dirname, 'screenshots' );

const EXPECTED = {
	light: { bg: 'rgb(246, 246, 248)', text: 'rgb(21, 22, 27)', accent: 'rgb(67, 56, 202)', card: 'rgb(255, 255, 255)' },
	dark: { bg: 'rgb(15, 16, 20)', text: 'rgb(241, 242, 245)', accent: 'rgb(165, 160, 255)', card: 'rgb(25, 26, 32)' },
};

async function open( page, mode ) {
	if ( mode ) {
		await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	}
	const res = await page.goto( PAGE );
	test.skip( res.status() === 404, 'Create the tokens-test page first (see the comment at the top of this file).' );
	await page.evaluate( () => document.fonts.ready );
}

for ( const mode of [ 'light', 'dark' ] ) {
	test( `tokens match the design in ${ mode } mode`, async ( { page } ) => {
		await open( page, mode );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', mode );

		const s = await page.evaluate( () => {
			const cs = ( el ) => getComputedStyle( el );
			const scope = document.querySelector( '.wp-block-post-content' ) || document;
			const h1 = scope.querySelector( 'h1' );
			const btn = scope.querySelector( '.wp-block-button:not(.is-style-ghost):not(.is-style-theme-toggle) .wp-block-button__link' );
			const ghost = scope.querySelector( '.is-style-ghost .wp-block-button__link' );
			const card = scope.querySelector( '.is-style-card' );
			const loaded = ( fam ) => [ ...document.fonts ].some( ( f ) => f.family.replace( /"/g, '' ) === fam && f.status === 'loaded' );
			return {
				bg: cs( document.body ).backgroundColor,
				text: cs( document.body ).color,
				h1Font: cs( h1 ).fontFamily,
				h1Weight: cs( h1 ).fontWeight,
				bodyFont: cs( document.body ).fontFamily,
				btnBg: cs( btn ).backgroundColor,
				btnRadius: cs( btn ).borderTopLeftRadius,
				btnMinH: cs( btn ).minHeight,
				ghostBg: cs( ghost ).backgroundColor,
				cardBg: cs( card ).backgroundColor,
				cardRadius: cs( card ).borderTopLeftRadius,
				display: loaded( 'Plus Jakarta Sans' ),
				body: loaded( 'Inter' ),
			};
		} );

		expect( s.bg ).toBe( EXPECTED[ mode ].bg );
		expect( s.text ).toBe( EXPECTED[ mode ].text );
		expect( s.btnBg ).toBe( EXPECTED[ mode ].accent );
		expect( s.cardBg ).toBe( EXPECTED[ mode ].card );
		expect( s.ghostBg ).toBe( 'rgba(0, 0, 0, 0)' );
		expect( s.h1Font ).toContain( 'Plus Jakarta Sans' );
		expect( s.h1Weight ).toBe( '700' );
		expect( s.bodyFont ).toContain( 'Inter' );
		expect( s.btnRadius ).toBe( '999px' );
		expect( s.btnMinH ).toBe( '48px' );
		expect( s.cardRadius ).toBe( '16px' );
		expect( s.display, 'Plus Jakarta Sans woff2 loaded (run npm run fonts)' ).toBe( true );
		expect( s.body, 'Inter woff2 loaded (run npm run fonts)' ).toBe( true );

		fs.mkdirSync( SHOTS, { recursive: true } );
		for ( const width of [ 390, 1280 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
			expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
			await page.screenshot( { path: path.join( SHOTS, `tokens-${ mode }-${ width }.png` ), fullPage: true } );
		}

		const axe = await new AxeBuilder( { page } ).analyze();
		const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s)` ).join( '\n' );
		expect( axe.violations, summary ).toEqual( [] );
	} );
}

test( 'toggle switches mode, label and saved choice', async ( { page } ) => {
	// No saved choice: "auto", and Playwright's default system scheme is light.
	await open( page );
	const toggle = page.locator( '[data-appcave-toggle]' ).first();
	await expect( toggle ).toHaveAttribute( 'aria-label', 'Switch to dark theme' );
	await toggle.click();
	await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', 'dark' );
	await expect( toggle ).toHaveAttribute( 'aria-label', 'Switch to light theme' );
	expect( await page.evaluate( () => window.localStorage.getItem( 'appcave-color-mode' ) ) ).toBe( 'dark' );

	// No flash: the saved mode is on <html> before the page finishes loading.
	await page.goto( PAGE, { waitUntil: 'commit' } );
	await page.waitForSelector( 'body' );
	await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', 'dark' );
} );

test( 'keyboard focus shows a 3px ring', async ( { page } ) => {
	await open( page, 'light' );
	let found = false;
	// Phase 2 added the skip link, header links and buttons before the content.
		for ( let i = 0; i < 40 && ! found; i++ ) {
		await page.keyboard.press( 'Tab' );
		found = await page.evaluate( () => document.activeElement?.textContent?.trim() === 'feature list' );
	}
	expect( found, 'reached the in-text link by keyboard' ).toBe( true );
	const ring = await page.evaluate( () => {
		const cs = getComputedStyle( document.activeElement );
		return { width: cs.outlineWidth, style: cs.outlineStyle, offset: cs.outlineOffset };
	} );
	expect( ring ).toEqual( { width: '3px', style: 'solid', offset: '3px' } );
} );

test.describe( 'without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );
	test( 'uses the default mode and hides the toggle', async ( { page } ) => {
		const res = await page.goto( PAGE );
		test.skip( res.status() === 404, 'Create the tokens-test page first.' );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', 'auto' );
		// Header and test content both have a toggle; every one must be hidden.
		for ( const toggle of await page.locator( '.is-style-theme-toggle' ).all() ) {
			await expect( toggle ).toBeHidden();
		}
	} );
} );
