// Phase 5 checks: the download page (design/Download.dc.html).
// Page setup (see NOTES.md, Phase 5): the published page with the slug
// "download", template "Download page", content = the pattern
// "Download page: Utility (Kitebox)".
// Override the path with: set DOWNLOAD_PAGE=/my-download/
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const PAGE = process.env.DOWNLOAD_PAGE || 'download/';
const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280, 1920 ];
const SHA = 'a3f96c1e0b7d52e89f41c6a07d3be2154c98f0aa61d73e2b90c45f18b7e62d03';

async function open( page, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( PAGE );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

// With the AppCave Kit plugin active the card holds the plugin's picker and
// the sidebar its details block (tests/kit.spec.js covers their behaviour).
async function hasKit( page ) {
	return ( await page.locator( '.wp-block-appcave-kit-download-card' ).count() ) > 0;
}

async function expectNoAxeViolations( page ) {
	const axe = await new AxeBuilder( { page } ).analyze();
	const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
	expect( axe.violations, summary ).toEqual( [] );
}

test.describe( 'Download page', () => {
	for ( const mode of [ 'light', 'dark' ] ) {
		test( `structure, widths and axe, ${ mode }`, async ( { page } ) => {
			const res = await open( page, mode, 1280 );
			expect( res.status(), 'download page exists (see NOTES.md, Phase 5)' ).toBeLessThan( 400 );

			// One h1, from the download card.
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			await expect( page.locator( 'h1' ) ).toHaveText( 'Download Kitebox for Android' );

			// Breadcrumb: labelled nav, link home, current page marked.
			const crumbs = page.locator( 'main nav.wp-block-breadcrumbs' );
			await expect( crumbs ).toHaveCount( 1 );
			expect( await crumbs.getAttribute( 'aria-label' ) ).toBeTruthy();
			await expect( crumbs.locator( 'a' ).first() ).toHaveText( 'Home' );
			await expect( crumbs.locator( '[aria-current="page"]' ) ).toHaveText( 'Download' );

			// Five cards, each a section named by its heading; sidebar is a labelled aside.
			const sections = page.locator( 'main section.is-style-panel' );
			await expect( sections ).toHaveCount( 5 );
			for ( const id of [ 'dl-title', 'next-title', 'verify-title', 'file-title', 'help-title' ] ) {
				await expect( page.locator( `main section[aria-labelledby="${ id }"]` ), `section named by #${ id }` ).toHaveCount( 1 );
			}
			await expect( page.locator( 'main aside[aria-label="File details and help"]' ) ).toHaveCount( 1 );

			// Heading outline never skips a level.
			const levels = await page.locator( 'main h1, main h2, main h3, main h4' ).evaluateAll( ( els ) => els.filter( ( el ) => el.offsetParent ).map( ( el ) => Number( el.tagName[ 1 ] ) ) );
			for ( let i = 1; i < levels.length; i++ ) {
				expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
			}

			// The download is a plain link (no simulated progress), 64px tall, full width.
			// With the plugin it is the picker's submit button.
			const kit = await hasKit( page );
			const dl = kit ? page.locator( '.appcave-kit-dl__button' ) : page.locator( '.is-style-xl a.wp-block-button__link' );
			await expect( dl ).toHaveText( kit ? /Download Version \S+/ : /Download version 2\.4\.1/ );
			if ( ! kit ) {
				expect( await dl.getAttribute( 'href' ) ).toMatch( /\.apk$/ );
			}
			const dlBox = await dl.boundingBox();
			expect( dlBox.height ).toBeGreaterThanOrEqual( 64 );
			await expect( page.locator( '[role="progressbar"]' ) ).toHaveCount( 0 );

			// File details table and the official checksum.
			const details = kit ? '.appcave-kit-details' : '.is-style-details';
			await expect( page.locator( `${ details } tbody tr` ) ).toHaveCount( 7 );
			await expect( page.locator( `${ details } th[scope="row"]` ) ).toHaveCount( 7 );
			await expect( page.locator( kit ? '.appcave-kit-sha__code code' : '.appcave-checksum__code code' ).first() ).toHaveText( kit ? /^[0-9a-f]{64}$/ : SHA );

			// Sidebar sits beside the content from 1000px and stays in view.
			const main = await page.locator( '.appcave-dl-layout__main' ).boundingBox();
			const aside = await page.locator( '.appcave-dl-layout__aside' ).boundingBox();
			expect( Math.round( aside.width ) ).toBe( 360 );
			expect( aside.x ).toBeGreaterThan( main.x + main.width );
			await expect( page.locator( '.appcave-dl-layout__aside' ) ).toHaveCSS( 'position', 'sticky' );

			// Below 1000px the sidebar follows the content.
			await page.setViewportSize( { width: 768, height: 900 } );
			const mainNarrow = await page.locator( '.appcave-dl-layout__main' ).boundingBox();
			const asideNarrow = await page.locator( '.appcave-dl-layout__aside' ).boundingBox();
			expect( asideNarrow.y ).toBeGreaterThan( mainNarrow.y + mainNarrow.height - 1 );

			fs.mkdirSync( SHOTS, { recursive: true } );
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );

				// Every link and button is at least 40px tall (copy chips are 40px as designed; inline text links excepted).
				const small = await page.locator( 'main a, main button' ).evaluateAll( ( els ) => els
					.filter( ( el ) => el.offsetParent && ! el.closest( 'p' ) )
					.filter( ( el ) => el.getBoundingClientRect().height < 40 )
					.map( ( el ) => el.textContent.trim() ) );
				expect( small, `small targets at ${ width }px` ).toEqual( [] );

				await page.screenshot( { path: path.join( SHOTS, `download-${ mode }-${ width }.png` ), fullPage: true } );
			}

			await page.setViewportSize( { width: 390, height: 900 } );
			await expectNoAxeViolations( page );
			await page.setViewportSize( { width: 1280, height: 900 } );
			await expectNoAxeViolations( page );
		} );
	}

	test( 'copy button copies the code and announces success', async ( { page, context } ) => {
		await context.grantPermissions( [ 'clipboard-read', 'clipboard-write' ] ).catch( () => {} );
		await open( page, 'light', 1280 );
		test.skip( await hasKit( page ), 'AppCave Kit active: its copy button is tested in kit.spec.js' );

		const scope = page.locator( '.appcave-checksum--side' );
		const btn = scope.locator( '.appcave-copy button' );
		const live = scope.locator( '.appcave-copy-status' );

		await expect( btn ).toHaveText( 'Copy code' );
		await expect( live ).toHaveAttribute( 'aria-live', 'polite' );

		await btn.focus();
		await page.keyboard.press( 'Enter' );
		await expect( btn ).toHaveText( 'Copied' );
		await expect( live ).toHaveText( 'Checksum copied to clipboard' );

		const clip = await page.evaluate( () => navigator.clipboard.readText().catch( () => null ) );
		if ( null !== clip ) {
			expect( clip ).toBe( SHA );
		}

		// The label returns after two seconds.
		await expect( btn ).toHaveText( 'Copy code', { timeout: 4000 } );
		await expect( live ).toHaveText( '' );
	} );
} );

test.describe( 'Download page without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'download link and checksum still there, copy buttons hidden', async ( { page } ) => {
		await page.setViewportSize( { width: 390, height: 900 } );
		await page.goto( PAGE );
		if ( await hasKit( page ) ) {
			await expect( page.locator( '.appcave-kit-dl__button' ) ).toBeVisible();
			await expect( page.locator( '.appcave-kit-sha__code code' ) ).toHaveText( /^[0-9a-f]{64}$/ );
			await expect( page.locator( '.appcave-kit-chip' ) ).toBeHidden();
			return;
		}
		await expect( page.locator( '.is-style-xl a.wp-block-button__link' ) ).toBeVisible();
		await expect( page.locator( '.appcave-checksum__code code' ).first() ).toHaveText( SHA );
		await expect( page.locator( '.appcave-copy' ).first() ).toBeHidden();
	} );
} );
