// Phase 3 checks: the Utility landing page built only from patterns.
// Page setup (see NOTES.md, Phase 3): the static front page contains the
// "Landing page: Utility (Kitebox)" pattern and nothing else.
// Override the path with: set FRONT_PAGE=/my-landing/
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const FRONT = process.env.FRONT_PAGE || './';
const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280, 1920 ];
const SECTIONS = [ 'top', 'features', 'how', 'restore', 'screens', 'why', 'install', 'compat', 'versions', 'safety', 'help', 'faq', 'community' ];
const SHA = 'a3f96c1e0b7d52e89f41c6a07d3be2154c98f0aa61d73e2b90c45f18b7e62d03';

async function open( page, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( FRONT );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

async function expectNoAxeViolations( page ) {
	const axe = await new AxeBuilder( { page } ).analyze();
	const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
	expect( axe.violations, summary ).toEqual( [] );
}

test.describe( 'Utility landing page', () => {
	for ( const mode of [ 'light', 'dark' ] ) {
		test( `structure, widths and axe, ${ mode }`, async ( { page } ) => {
			const res = await open( page, mode, 1280 );
			expect( res.status() ).toBeLessThan( 400 );
			await expect( page.locator( '#features' ), 'landing pattern on the front page (see NOTES.md, Phase 3)' ).toHaveCount( 1 );

			// One h1, every section present and labelled by its heading.
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			for ( const id of SECTIONS ) {
				const section = page.locator( `section#${ id }` );
				await expect( section, `section #${ id }` ).toHaveCount( 1 );
				const labelledBy = await section.getAttribute( 'aria-labelledby' );
				expect( labelledBy, `#${ id } has aria-labelledby` ).toBeTruthy();
				await expect( page.locator( `#${ labelledBy }` ) ).toHaveCount( 1 );
			}

			// Heading outline never skips a level.
			const levels = await page.locator( 'main h1, main h2, main h3, main h4' ).evaluateAll( ( els ) => els.map( ( el ) => Number( el.tagName[ 1 ] ) ) );
			for ( let i = 1; i < levels.length; i++ ) {
				expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
			}

			// Feature icons are inline SVG (accent colour), not images.
			expect( await page.locator( '.is-style-feature-icon svg' ).count() ).toBeGreaterThanOrEqual( 6 );

			fs.mkdirSync( SHOTS, { recursive: true } );
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
				await page.screenshot( { path: path.join( SHOTS, `landing-${ mode }-${ width }.png` ), fullPage: true } );
			}

			await page.setViewportSize( { width: 390, height: 900 } );
			await expectNoAxeViolations( page );
			await page.setViewportSize( { width: 1280, height: 900 } );
			await expectNoAxeViolations( page );
		} );
	}

	test( 'carousel: controls, dots, live status, pause', async ( { page } ) => {
		await open( page, 'light', 1280 );
		const region = page.locator( '.appcave-carousel' );
		await expect( region ).toHaveAttribute( 'aria-roledescription', 'carousel' );

		const ctrls = page.locator( '#screens .appcave-carousel-head .appcave-carousel__ctrls button' );
		await expect( ctrls ).toHaveCount( 3 );

		// 7 screenshots, 4 visible at 1280px → 4 positions.
		const dots = region.locator( '.appcave-carousel__dot' );
		await expect( dots ).toHaveCount( 4 );

		const pause = page.getByRole( 'button', { name: 'Pause automatic sliding' } );
		await pause.click();
		await expect( page.getByRole( 'button', { name: 'Start automatic sliding' } ) ).toBeVisible();

		await page.getByRole( 'button', { name: 'Next screenshots' } ).click();
		await expect( dots.nth( 1 ) ).toHaveAttribute( 'aria-current', 'true' );
		await expect( region.locator( '[aria-live="polite"]' ) ).toHaveText( 'Showing screenshots 2 to 5 of 7' );
		await expect( region.locator( '.wp-block-image[aria-hidden="false"]' ) ).toHaveCount( 4 );

		// Previous from the start wraps to the end.
		await dots.nth( 0 ).click();
		await page.getByRole( 'button', { name: 'Previous screenshots' } ).click();
		await expect( dots.nth( 3 ) ).toHaveAttribute( 'aria-current', 'true' );

		// Keyboard: arrow keys on the focused track.
		await region.locator( '.appcave-carousel__track' ).focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect( dots.nth( 0 ) ).toHaveAttribute( 'aria-current', 'true' );

		await page.setViewportSize( { width: 390, height: 900 } );
		await expect( dots ).toHaveCount( 7 );
	} );

	test( 'carousel never autoplays with reduced motion', async ( { page } ) => {
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await open( page, 'light', 1280 );
		await expect( page.getByRole( 'button', { name: 'Start automatic sliding' } ) ).toBeVisible();
		await page.waitForTimeout( 4500 );
		await expect( page.locator( '.appcave-carousel__dot' ).first() ).toHaveAttribute( 'aria-current', 'true' );
	} );

	test( 'copy button copies the checksum and announces it', async ( { page, context } ) => {
		await context.grantPermissions( [ 'clipboard-read', 'clipboard-write' ] );
		await open( page, 'light', 1280 );
		const copy = page.locator( '#top .appcave-copy button' );
		await expect( copy ).toHaveText( 'Copy' );
		await copy.click();
		await expect( copy ).toHaveText( 'Copied' );
		await expect( page.locator( '#top .appcave-copy-status' ) ).toHaveText( 'Checksum copied to clipboard' );
		expect( await page.evaluate( () => navigator.clipboard.readText() ) ).toBe( SHA );
		await expect( copy ).toHaveText( 'Copy', { timeout: 4000 } );
	} );

	test( 'accordions open by keyboard', async ( { page } ) => {
		await open( page, 'light', 1280 );
		const first = page.locator( '#faq details' ).first();
		await first.locator( 'summary' ).focus();
		await page.keyboard.press( 'Enter' );
		await expect( first ).toHaveAttribute( 'open', '' );
	} );
} );

test.describe( 'Utility landing page without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'carousel scrolls, copy button hidden, accordions work', async ( { page } ) => {
		await page.setViewportSize( { width: 390, height: 900 } );
		await page.goto( FRONT );
		const track = page.locator( '.appcave-carousel__track' );
		await expect( track ).toHaveAttribute( 'tabindex', '0' );
		const scrolls = await track.evaluate( ( el ) => el.scrollWidth > el.clientWidth && 'auto' === getComputedStyle( el ).overflowX );
		expect( scrolls, 'screenshots scroll sideways' ).toBe( true );
		await expect( page.locator( '.appcave-copy' ) ).toBeHidden();
		await expect( page.locator( '.appcave-carousel__ctrls' ) ).toHaveCount( 0 );
		const first = page.locator( '#help details' ).first();
		await first.locator( 'summary' ).click();
		await expect( first ).toHaveAttribute( 'open', '' );
	} );
} );
