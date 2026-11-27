// Phase 4 checks: the eleven extra sections (design/Sections.dc.html).
// Page setup (see NOTES.md, Phase 4): a published page with the slug
// "extra-sections" that holds the "All extra sections (A to K)" pattern.
// Override the path with: set SECTIONS_PAGE=/my-page/
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const PAGE = process.env.SECTIONS_PAGE || './extra-sections/';
const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280, 1920 ];
const SECTIONS = [ 'top', 'get-app', 'info', 'explore', 'video', 'reviews', 'changelog', 'updates', 'notices' ];

async function open( page, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( PAGE );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

async function expectNoAxeViolations( page ) {
	const axe = await new AxeBuilder( { page } ).analyze();
	const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
	expect( axe.violations, summary ).toEqual( [] );
}

test.describe( 'Extra sections page', () => {
	for ( const mode of [ 'light', 'dark' ] ) {
		test( `structure, widths and axe, ${ mode }`, async ( { page } ) => {
			const res = await open( page, mode, 1280 );
			expect( res.status(), 'extra-sections page exists (see NOTES.md, Phase 4)' ).toBeLessThan( 400 );

			// Eleven sections, each labelled; one h1 (the big-headline hero).
			await expect( page.locator( 'main section.appcave-section' ) ).toHaveCount( 11 );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			for ( const id of SECTIONS ) {
				await expect( page.locator( `section#${ id }` ), `section #${ id }` ).toHaveCount( 1 );
			}
			for ( const section of await page.locator( 'main section.appcave-section' ).all() ) {
				const named = ( await section.getAttribute( 'aria-labelledby' ) ) || ( await section.getAttribute( 'aria-label' ) );
				expect( named, 'every section has an accessible name' ).toBeTruthy();
			}

			// Heading outline never skips a level.
			const levels = await page.locator( 'main h1, main h2, main h3, main h4' ).evaluateAll( ( els ) => els.filter( ( el ) => el.offsetParent ).map( ( el ) => Number( el.tagName[ 1 ] ) ) );
			for ( let i = 1; i < levels.length; i++ ) {
				expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
			}

			// App info: 12 facts with inline SVG icons; app icons are inline SVG too.
			await expect( page.locator( '#info .appcave-info__item' ) ).toHaveCount( 12 );
			await expect( page.locator( '#info .appcave-info__item .is-style-feature-icon svg' ) ).toHaveCount( 12 );
			await expect( page.locator( '.is-style-app-icon svg' ) ).toHaveCount( 2 );

			// Placeholder figures stay clearly marked.
			await expect( page.locator( '.appcave-stat__value' ).first() ).toContainText( '[' );

			// Stars: the text is the accessible name.
			await expect( page.locator( '.appcave-rating .appcave-stars' ) ).toHaveText( /out of 5 stars/ );

			// Lists that keep to the left line up with their section heading.
			for ( const id of [ 'changelog', 'notices' ] ) {
				const head = await page.locator( `#${ id } h2` ).boundingBox();
				const list = await page.locator( `#${ id } .is-style-timeline, #${ id } .appcave-acc-list` ).first().boundingBox();
				expect( Math.abs( head.x - list.x ), `#${ id } list aligned with heading` ).toBeLessThanOrEqual( 1 );
			}

			fs.mkdirSync( SHOTS, { recursive: true } );
			for ( const width of WIDTHS ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `no horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
				await page.screenshot( { path: path.join( SHOTS, `sections-${ mode }-${ width }.png` ), fullPage: true } );
			}

			await page.setViewportSize( { width: 390, height: 900 } );
			await expectNoAxeViolations( page );
			await page.setViewportSize( { width: 1280, height: 900 } );
			await expectNoAxeViolations( page );
		} );
	}

	test( 'tabs: server state, click and keyboard', async ( { page, request } ) => {
		// The server already marks the first tab selected and shows only its panel.
		const html = await ( await request.get( PAGE ) ).text();
		expect( html, 'first tab selected in the HTML' ).toMatch( /<button[^>]*aria-selected="true"[^>]*role="tab"|<button[^>]*role="tab"[^>]*aria-selected="true"/ );

		await open( page, 'light', 1280 );
		const tabs = page.locator( '#explore [role="tab"]' );
		const panels = page.locator( '#explore [role="tabpanel"]' );
		await expect( tabs ).toHaveCount( 3 );
		await expect( page.locator( '#explore [role="tablist"]' ) ).toHaveAttribute( 'aria-label', 'App modes' );
		await expect( tabs.nth( 0 ) ).toHaveAttribute( 'aria-selected', 'true' );
		await expect( panels.nth( 0 ) ).toBeVisible();
		await expect( panels.nth( 1 ) ).toBeHidden();

		// Click selects.
		await tabs.nth( 1 ).click();
		await expect( tabs.nth( 1 ) ).toHaveAttribute( 'aria-selected', 'true' );
		await expect( panels.nth( 1 ) ).toBeVisible();
		await expect( panels.nth( 0 ) ).toBeHidden();

		// Arrow keys move focus (wrapping), Home/End jump; Enter selects.
		await tabs.nth( 1 ).focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect( tabs.nth( 2 ) ).toBeFocused();
		await page.keyboard.press( 'ArrowRight' );
		await expect( tabs.nth( 0 ) ).toBeFocused();
		await page.keyboard.press( 'End' );
		await expect( tabs.nth( 2 ) ).toBeFocused();
		await page.keyboard.press( 'Enter' );
		await expect( tabs.nth( 2 ) ).toHaveAttribute( 'aria-selected', 'true' );
		await expect( panels.nth( 2 ) ).toBeVisible();
		await expect( tabs.nth( 2 ) ).toHaveAttribute( 'tabindex', '0' );
		await expect( tabs.nth( 0 ) ).toHaveAttribute( 'tabindex', '-1' );

		// Tab from the selected tab goes into its panel.
		await page.keyboard.press( 'Tab' );
		await expect( panels.nth( 2 ) ).toBeFocused();
	} );

	test( 'transcript opens by keyboard', async ( { page } ) => {
		await open( page, 'light', 1280 );
		const transcript = page.locator( '#video details' );
		await transcript.locator( 'summary' ).focus();
		await page.keyboard.press( 'Enter' );
		await expect( transcript ).toHaveAttribute( 'open', '' );
	} );
} );

test.describe( 'Extra sections without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'tab panels stacked, tab buttons hidden', async ( { page } ) => {
		await page.setViewportSize( { width: 390, height: 900 } );
		await page.goto( PAGE );
		await expect( page.locator( '#explore [role="tablist"]' ) ).toBeHidden();
		const panels = page.locator( '#explore [role="tabpanel"]' );
		await expect( panels ).toHaveCount( 3 );
		for ( let i = 0; i < 3; i++ ) {
			await expect( panels.nth( i ), `panel ${ i + 1 } visible` ).toBeVisible();
		}
		await expect( panels.nth( 2 ).locator( 'h3' ) ).toHaveText( 'Private by design' );
		const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
		expect( overflow ).toBeLessThanOrEqual( 0 );
	} );
} );
