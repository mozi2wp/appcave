// Phase 7 checks: the AppCave Kit plugin on the AppCave pages.
// Needs the plugin active with at least two versions, each with a SHA-256
// (Settings › AppCave Kit). Skipped when the plugin's blocks are not on the page.
// Pages: the download page (set DOWNLOAD_PAGE=/my-download/) and the front page.
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const PAGE = process.env.DOWNLOAD_PAGE || 'download/';

async function openDownload( page ) {
	await page.goto( PAGE );
	const picker = page.locator( '.wp-block-appcave-kit-download-card' );
	test.skip( ( await picker.count() ) === 0, 'AppCave Kit is not active or has no versions' );
	return picker;
}

function schema( page ) {
	return page.locator( 'script#appcave-kit-schema' ).textContent().then( ( text ) => JSON.parse( text )[ '@graph' ] );
}

test.describe( 'AppCave Kit: download page', () => {
	test( 'picker drives the button, details and verifier', async ( { page } ) => {
		const picker = await openDownload( page );
		const radios = picker.locator( 'input[type="radio"]' );
		const count = await radios.count();
		test.skip( count < 2, 'needs at least two versions' );

		// The latest version is chosen and marked Recommended.
		const first = picker.locator( '.appcave-kit-opt' ).first();
		await expect( radios.first() ).toBeChecked();
		await expect( first.locator( '.appcave-kit-badge' ) ).toHaveText( 'Recommended' );

		const button = picker.locator( '.appcave-kit-dl__button' );
		const details = page.locator( '.appcave-kit-details' );
		const code = page.locator( '.appcave-kit-sha__code code' );
		const lede = page.locator( '.appcave-kit-verify__lede' );

		const firstName = await first.locator( '.appcave-kit-opt__name' ).textContent();
		await expect( button ).toContainText( firstName );
		await expect( details ).toContainText( firstName );
		const firstCode = await code.textContent();

		// Pick the second version: everything follows.
		const second = picker.locator( '.appcave-kit-opt' ).nth( 1 );
		const secondName = await second.locator( '.appcave-kit-opt__name' ).textContent();
		await second.locator( 'input' ).check();
		await expect( second ).toHaveClass( /is-selected/ );
		await expect( button ).toContainText( secondName );
		await expect( details ).toContainText( secondName );
		await expect( lede ).toContainText( secondName );
		await expect( code ).not.toHaveText( firstCode );

		// Keyboard: arrow keys move the choice inside the radio group.
		await radios.nth( 1 ).focus();
		await page.keyboard.press( 'ArrowUp' );
		await expect( radios.first() ).toBeChecked();
		await expect( button ).toContainText( firstName );
	} );

	test( 'verifier accepts the right code and rejects wrong ones', async ( { page } ) => {
		await openDownload( page );
		const input = page.locator( '.appcave-kit-input' );
		const check = page.locator( '.appcave-kit-verify__form button[type="submit"]' );
		const ok = page.locator( '.appcave-kit-res--ok' );
		const bad = page.locator( '.appcave-kit-res--bad' );
		const official = ( await page.locator( '.appcave-kit-sha__code code' ).textContent() ).trim();

		await check.click();
		await expect( bad ).toBeVisible();
		await expect( bad ).toHaveText( 'Paste the SHA-256 code first.' );
		await expect( input ).toHaveAttribute( 'aria-invalid', 'true' );

		await input.fill( 'not a code' );
		await expect( input ).toHaveAttribute( 'aria-invalid', 'false' );
		await check.click();
		await expect( bad ).toContainText( '64 letters and numbers' );

		await input.fill( 'f'.repeat( 64 ) );
		await check.click();
		await expect( bad ).toHaveText( 'No match. Delete the file and download it again from this page.' );

		// Spaces and capitals are ignored.
		await input.fill( official.toUpperCase().replace( /(.{4})/g, '$1 ' ) );
		await check.click();
		await expect( ok ).toBeVisible();
		await expect( ok ).toContainText( 'Match. This is the official' );
		await expect( bad ).toBeHidden();
		await expect( input ).toHaveAttribute( 'aria-invalid', 'false' );

		// Messages sit in a polite live region tied to the field.
		const region = page.locator( '.appcave-kit-verify__form [aria-live="polite"]' );
		const id = await region.getAttribute( 'id' );
		expect( await input.getAttribute( 'aria-describedby' ) ).toContain( id );
	} );

	test( 'copy button copies the code and announces it', async ( { page, context } ) => {
		await context.grantPermissions( [ 'clipboard-read', 'clipboard-write' ] );
		await openDownload( page );
		const copy = page.locator( '.appcave-kit-chip' );
		await expect( copy ).toBeVisible();
		await copy.click();
		await expect( copy ).toHaveText( 'Copied' );
		await expect( page.locator( '.appcave-kit-sha .appcave-kit-sr' ) ).toHaveText( 'Checksum copied to clipboard' );
		const official = ( await page.locator( '.appcave-kit-sha__code code' ).textContent() ).trim();
		expect( await page.evaluate( () => navigator.clipboard.readText() ) ).toBe( official );
	} );

	test( 'structured data and axe', async ( { page } ) => {
		await openDownload( page );
		const graph = await schema( page );
		const app = graph.find( ( node ) => node[ '@type' ] === 'MobileApplication' );
		expect( app, 'MobileApplication node' ).toBeTruthy();
		const latest = ( await page.locator( '.appcave-kit-opt' ).first().locator( 'input' ).getAttribute( 'value' ) ) || '';
		expect( app.softwareVersion ).toBe( latest );
		expect( graph.find( ( node ) => node[ '@type' ] === 'BreadcrumbList' ), 'BreadcrumbList node' ).toBeTruthy();

		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
		const axe = await new AxeBuilder( { page } ).analyze();
		expect( axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ) ).toEqual( [] );
	} );
} );

test.describe( 'AppCave Kit: without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'verifier and download work as plain forms', async ( { page } ) => {
		await openDownload( page );
		const official = ( await page.locator( '.appcave-kit-sha__code code' ).textContent() ).trim();

		await page.locator( '.appcave-kit-input' ).fill( official );
		await page.locator( '.appcave-kit-verify__form button[type="submit"]' ).click();
		await page.waitForLoadState();
		await expect( page.locator( '.appcave-kit-res--ok' ) ).toBeVisible();

		await page.locator( '.appcave-kit-input' ).fill( '1234' );
		await page.locator( '.appcave-kit-verify__form button[type="submit"]' ).click();
		await page.waitForLoadState();
		await expect( page.locator( '.appcave-kit-res--bad' ) ).toContainText( '64 letters and numbers' );

		// The download form redirects to the chosen version's file.
		const [ request ] = await Promise.all( [
			page.waitForRequest( ( req ) => /appcave-kit-download=1/.test( req.url() ) ),
			page.locator( '.appcave-kit-dl__button' ).click(),
		] );
		const response = await request.response();
		expect( response.status() ).toBe( 302 );
		expect( response.headers().location ).toBeTruthy();
	} );
} );

test.describe( 'AppCave Kit: front page', () => {
	test( 'version table, hero facts and schema follow the settings', async ( { page } ) => {
		await page.goto( '' );
		const table = page.locator( '.wp-block-appcave-kit-version-list' );
		test.skip( ( await table.count() ) === 0, 'front page has no AppCave Kit version list (re-insert the landing pattern)' );

		const graph = await schema( page );
		const app = graph.find( ( node ) => node[ '@type' ] === 'MobileApplication' );
		expect( app ).toBeTruthy();

		const latestRow = table.locator( 'tbody tr' ).filter( { has: page.locator( '.appcave-kit-badge' ) } );
		await expect( latestRow ).toHaveCount( 1 );
		await expect( latestRow.locator( 'th' ) ).toContainText( app.softwareVersion );
		await expect( page.locator( '.appcave-fact__value' ).first() ).toHaveText( app.softwareVersion );
	} );
} );
