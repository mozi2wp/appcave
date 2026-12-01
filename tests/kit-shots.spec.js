// Writes the screenshots used in the AppCave Kit GitHub README into
// ../../plugins/appcave-kit/.github/screenshots/ (left out of the plugin zip).
//
//   npm run kit-shots
//
// Before running: AppCave Kit active with at least two versions (each with a
// SHA-256), the download page at /download/ (or set DOWNLOAD_PAGE=/my-page/),
// the front page holding the landing pattern with the version history.
// For the settings screen, set WP_USER and WP_PASS in CMD first (a local
// admin account); without them that one screenshot is skipped.
const path = require( 'path' );
const fs = require( 'fs' );
const { test, expect } = require( '@playwright/test' );

const OUT = path.join( __dirname, '..', '..', '..', 'plugins', 'appcave-kit', '.github', 'screenshots' );
const PAGE = process.env.DOWNLOAD_PAGE || 'download/';

test.beforeAll( () => fs.mkdirSync( OUT, { recursive: true } ) );

async function prepare( page, mode = 'light' ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width: 1280, height: 900 } );
	await page.emulateMedia( { reducedMotion: 'reduce' } );
}

async function shoot( locator, name ) {
	await expect( locator ).toBeVisible();
	await locator.scrollIntoViewIfNeeded();
	await locator.page().evaluate( () => document.fonts.ready );
	await locator.screenshot( { path: path.join( OUT, name ), animations: 'disabled' } );
}

test.describe( 'AppCave Kit README screenshots', () => {
	test( 'download page blocks', async ( { page } ) => {
		await prepare( page );
		await page.goto( PAGE );
		const picker = page.locator( '.wp-block-appcave-kit-download-card' );
		test.skip( ( await picker.count() ) === 0, 'AppCave Kit is not active or has no versions' );

		await page.evaluate( () => document.fonts.ready );
		await page.screenshot( { path: path.join( OUT, 'download-page.png' ), clip: { x: 0, y: 0, width: 1280, height: 900 } } );
		await shoot( picker.first(), 'version-picker.png' );

		const info = page.locator( '.wp-block-appcave-kit-app-info' );
		if ( await info.count() ) {
			await shoot( info.first(), 'app-details.png' );
		}

		const verifier = page.locator( '.wp-block-appcave-kit-checksum-verifier' );
		if ( await verifier.count() ) {
			const official = ( await page.locator( '.appcave-kit-sha__code code' ).first().textContent() ).trim();
			await page.locator( '.appcave-kit-input' ).fill( official );
			await page.locator( '.appcave-kit-verify__form button[type="submit"]' ).click();
			await expect( page.locator( '.appcave-kit-res--ok' ) ).toBeVisible();
			await shoot( verifier.first(), 'checksum-verifier.png' );
		}
	} );

	test( 'download page, dark mode', async ( { page } ) => {
		await prepare( page, 'dark' );
		await page.goto( PAGE );
		const picker = page.locator( '.wp-block-appcave-kit-download-card' );
		test.skip( ( await picker.count() ) === 0, 'AppCave Kit is not active or has no versions' );
		await shoot( picker.first(), 'version-picker-dark.png' );
	} );

	test( 'version history on the front page', async ( { page } ) => {
		await prepare( page );
		await page.goto( '' );
		const table = page.locator( '.wp-block-appcave-kit-version-list' );
		test.skip( ( await table.count() ) === 0, 'front page has no AppCave Kit version list' );
		await shoot( table.first(), 'version-history.png' );
	} );

	test( 'settings screen', async ( { page } ) => {
		test.skip( ! process.env.WP_USER || ! process.env.WP_PASS, 'set WP_USER and WP_PASS for the settings screenshot' );
		await page.setViewportSize( { width: 1280, height: 1000 } );
		await page.goto( 'wp-login.php' );
		await page.locator( '#user_login' ).fill( process.env.WP_USER );
		await page.locator( '#user_pass' ).fill( process.env.WP_PASS );
		await page.locator( '#wp-submit' ).click();
		await page.waitForURL( /wp-admin/ );
		await page.goto( 'wp-admin/options-general.php?page=appcave-kit' );
		await expect( page.locator( '#wpbody-content' ) ).toBeVisible();
		await page.screenshot( { path: path.join( OUT, 'settings.png' ), clip: { x: 0, y: 0, width: 1280, height: 1000 } } );
	} );
} );
