// Phase 2 checks: header, simple header, footer, templates, skip link and the mobile menu.
// Page setup (see NOTES.md, Phase 2):
//   - Settings > Reading: a static, empty front page.
//   - A page with the slug "download" using the "Download page" template.
// Override paths with: set FRONT_PAGE=/  and  set DOWNLOAD_PAGE=/my-download/
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const FRONT = process.env.FRONT_PAGE || './';
const DOWNLOAD = process.env.DOWNLOAD_PAGE || 'download/';
const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280 ];

async function open( page, url, mode, width ) {
	if ( mode ) {
		await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	}
	if ( width ) {
		await page.setViewportSize( { width, height: 900 } );
	}
	const res = await page.goto( url );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

// Pass skipHeadingOne for pages whose h1 lives in content that later phases add
// (empty front page: Phase 3 hero; empty download page: Phase 5 download card).
async function expectNoAxeViolations( page, { skipHeadingOne = false } = {} ) {
	let builder = new AxeBuilder( { page } );
	if ( skipHeadingOne ) {
		builder = builder.disableRules( [ 'page-has-heading-one' ] );
	}
	const axe = await builder.analyze();
	const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s)` ).join( '\n' );
	expect( axe.violations, summary ).toEqual( [] );
}

const navLink = ( page, name ) => page.locator( '.appcave-header .wp-block-navigation-item__content', { hasText: name } ).first();

test.describe( 'landing frame (front page)', () => {
	for ( const mode of [ 'light', 'dark' ] ) {
		test( `header and footer at every width, ${ mode }`, async ( { page } ) => {
			const res = await open( page, FRONT, mode, 1280 );
			expect( res.status() ).toBeLessThan( 400 );
			await expect( page.locator( 'html' ) ).toHaveAttribute( 'data-theme', mode );

			const header = page.locator( 'header.appcave-header' );
			await expect( header ).toHaveCount( 1 );
			await expect( header.locator( '.appcave-header__bar' ), 'header pattern loaded (if 0: pattern cache is stale, see NOTES.md)' ).toHaveCount( 1 );
			await expect( page.locator( 'main#main' ) ).toHaveCount( 1 );
			await expect( page.locator( 'footer.appcave-footer' ) ).toHaveCount( 1 );

			const hs = await header.evaluate( ( el ) => {
				const cs = getComputedStyle( el );
				return { position: cs.position, backdrop: cs.backdropFilter || cs.webkitBackdropFilter, bar: el.querySelector( '.appcave-header__bar' ).getBoundingClientRect().height };
			} );
			expect( hs.position ).toBe( 'sticky' );
			expect( hs.backdrop ).toContain( 'blur(12px)' );
			expect( hs.bar ).toBeGreaterThanOrEqual( 68 );

			// Landmarks with their own labels.
			await expect( page.locator( 'nav[aria-label="Main"]' ) ).toHaveCount( 1 );
			await expect( page.locator( 'nav[aria-label="Page sections"]' ) ).toHaveCount( 1 );
			await expect( page.locator( 'nav[aria-label="Legal"]' ) ).toHaveCount( 1 );

			fs.mkdirSync( SHOTS, { recursive: true } );
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );

				const menuButton = page.locator( '.appcave-header .wp-block-navigation__responsive-container-open' );
				if ( width < 960 ) {
					await expect( menuButton, `menu button at ${ width }px` ).toBeVisible();
					await expect( navLink( page, 'Features' ) ).toBeHidden();
				} else {
					await expect( menuButton, `menu button at ${ width }px` ).toBeHidden();
					await expect( navLink( page, 'Features' ) ).toBeVisible();
					await expect( navLink( page, 'Download APK' ) ).toBeHidden();
				}
				await expect( page.locator( '.appcave-header-download' ) )[ width < 560 ? 'toBeHidden' : 'toBeVisible' ]();

				await page.screenshot( { path: path.join( SHOTS, `frame-front-${ mode }-${ width }.png` ), fullPage: true } );
			}

			await page.setViewportSize( { width: 390, height: 900 } );
			await expectNoAxeViolations( page, { skipHeadingOne: true } );
			await page.setViewportSize( { width: 1280, height: 900 } );
			await expectNoAxeViolations( page, { skipHeadingOne: true } );
		} );
	}

	test( 'skip link is the first stop and jumps to main', async ( { page } ) => {
		await open( page, FRONT, 'light', 1280 );
		await expect( page.locator( '.appcave-skip-link, .skip-link' ) ).toHaveCount( 1 );
		await page.keyboard.press( 'Tab' );
		const skip = page.locator( '.appcave-skip-link' );
		await expect( skip ).toBeFocused();
		// The link slides in over 0.15s, so wait for it to settle.
		await expect.poll( async () => ( await skip.boundingBox() ).y, { message: 'skip link visible when focused' } ).toBeGreaterThanOrEqual( 0 );
		await page.keyboard.press( 'Enter' );
		await expect( page ).toHaveURL( /#main$/ );
	} );

	test( 'mobile menu works by keyboard', async ( { page } ) => {
		await open( page, FRONT, 'light', 390 );
		const openBtn = page.locator( '.appcave-header .wp-block-navigation__responsive-container-open' );
		const panel = page.locator( '.appcave-header .wp-block-navigation__responsive-container' );

		// Reach the menu button with Tab only.
		let reached = false;
		for ( let i = 0; i < 10 && ! reached; i++ ) {
			await page.keyboard.press( 'Tab' );
			reached = await openBtn.evaluate( ( el ) => el === document.activeElement );
		}
		expect( reached, 'menu button reachable by Tab' ).toBe( true );

		await page.keyboard.press( 'Enter' );
		await expect( panel ).toHaveClass( /is-menu-open/ );
		await expect( navLink( page, 'Features' ) ).toBeVisible();
		await expect( navLink( page, 'Download APK' ) ).toBeVisible();

		const box = await panel.boundingBox();
		expect( box.x ).toBeGreaterThanOrEqual( 0 );
		expect( box.x + box.width ).toBeLessThanOrEqual( 390 );
		expect( box.width ).toBeLessThanOrEqual( 280 );
		await page.screenshot( { path: path.join( SHOTS, 'frame-menu-open-390.png' ) } );
		await expectNoAxeViolations( page, { skipHeadingOne: true } );

		// Focus moves into the panel; Tab reaches the links.
		let onLink = false;
		for ( let i = 0; i < 4 && ! onLink; i++ ) {
			await page.keyboard.press( 'Tab' );
			onLink = await page.evaluate( () => !! document.activeElement?.closest( '.is-menu-open' ) && document.activeElement.classList.contains( 'wp-block-navigation-item__content' ) );
		}
		expect( onLink, 'menu links reachable by Tab' ).toBe( true );

		await page.keyboard.press( 'Escape' );
		await expect( panel ).not.toHaveClass( /is-menu-open/ );
		await expect( openBtn, 'focus returns to the menu button' ).toBeFocused();
	} );
} );

test.describe( 'download page frame', () => {
	for ( const mode of [ 'light', 'dark' ] ) {
		test( `simple header and footer, ${ mode }`, async ( { page } ) => {
			const res = await open( page, DOWNLOAD, mode, 1280 );
			test.skip( res.status() === 404, 'Create the "download" page with the Download page template first (NOTES.md, Phase 2).' );

			await expect( page.locator( 'header.appcave-header' ) ).toHaveCount( 1 );
			await expect( page.locator( 'header.appcave-header nav' ) ).toHaveCount( 0 );
			await expect( page.getByRole( 'link', { name: 'Back to overview' } ) ).toBeVisible();
			await expect( page.locator( 'header.appcave-header [data-appcave-toggle]' ) ).toBeVisible();
			await expect( page.locator( 'footer.appcave-footer--simple' ) ).toHaveCount( 1 );

			for ( const width of [ 320, 390, 1280 ] ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
				await page.screenshot( { path: path.join( SHOTS, `frame-download-${ mode }-${ width }.png` ), fullPage: true } );
			}
			await expectNoAxeViolations( page, { skipHeadingOne: true } );
		} );
	}
} );

test.describe( 'other templates', () => {
	test( '404 has one h1, search and a link home', async ( { page } ) => {
		const res = await open( page, 'appcave-no-such-page-test/', 'light', 1280 );
		expect( res.status() ).toBe( 404 );
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
		await expect( page.locator( 'main#main form[role="search"], main#main .wp-block-search' ).first() ).toBeVisible();
		await expectNoAxeViolations( page );
	} );

	test( 'search results have one h1', async ( { page } ) => {
		await open( page, '?s=appcave', 'light', 1280 );
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
		await expectNoAxeViolations( page );
	} );
} );
