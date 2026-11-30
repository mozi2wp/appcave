// Phase 6 checks: the Game and Social demo pages (design/Game-*.dc.html,
// design/Social-*.dc.html) and the active style variation.
//
// Page setup (see NOTES.md, Phase 6): four published pages.
//   game-demo       template "Page without title", content = pattern "Landing page: Game (Cloudhop)"
//   game-download   template "Download page",      content = pattern "Download page: Game (Cloudhop)"
//   social-demo     template "Page without title", content = pattern "Landing page: Social (Circlet)"
//   social-download template "Download page",      content = pattern "Download page: Social (Circlet)"
// Override the paths with: set GAME_PAGE=/x/ (also GAME_DOWNLOAD, SOCIAL_PAGE, SOCIAL_DOWNLOAD).
//
// The pages work with any style variation. Screenshots are named after the
// look that is active in the Site Editor (read from --wp--custom--look), so
// run the tests once per variation to compare with each artboard.
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1280 ];
const PAGES = [
	{ name: 'game-landing', path: process.env.GAME_PAGE || 'game-demo/', h1: 'Hop, dash and glide across a world above the clouds.', sections: 13 },
	{ name: 'game-download', path: process.env.GAME_DOWNLOAD || 'game-download/', h1: 'Download Cloudhop', sections: 5 },
	{ name: 'social-landing', path: process.env.SOCIAL_PAGE || 'social-demo/', h1: 'Group chats for the people who actually matter.', sections: 12 },
	{ name: 'social-download', path: process.env.SOCIAL_DOWNLOAD || 'social-download/', h1: 'Download Circlet for Android', sections: 5 },
];

async function open( page, url, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( url );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

async function activeLook( page ) {
	return page.evaluate( () => getComputedStyle( document.documentElement ).getPropertyValue( '--wp--custom--look' ).trim() || 'unknown' );
}

async function expectNoAxeViolations( page ) {
	const axe = await new AxeBuilder( { page } ).analyze();
	const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
	expect( axe.violations, summary ).toEqual( [] );
}

for ( const p of PAGES ) {
	test.describe( p.name, () => {
		for ( const mode of [ 'light', 'dark' ] ) {
			test( `structure, widths and axe, ${ mode }`, async ( { page } ) => {
				const res = await open( page, p.path, mode, 1280 );
				expect( res.status(), `${ p.path } exists (see NOTES.md, Phase 6)` ).toBeLessThan( 400 );

				await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
				// With AppCave Kit active the download heading comes from its settings (one app per site).
				const kit = ( await page.locator( '.wp-block-appcave-kit-download-card' ).count() ) > 0;
				await expect( page.locator( 'h1' ) ).toHaveText( kit ? /^Download \S/ : p.h1 );

				// Every section is named by its heading.
				const sections = page.locator( 'main section' );
				await expect( sections ).toHaveCount( p.sections );
				const unnamed = await sections.evaluateAll( ( els ) => els.filter( ( el ) => ! el.getAttribute( 'aria-labelledby' ) && ! el.getAttribute( 'aria-label' ) ).length );
				expect( unnamed, 'sections without a name' ).toBe( 0 );

				// Heading outline never skips a level.
				const levels = await page.locator( 'main h1, main h2, main h3, main h4' ).evaluateAll( ( els ) => els.filter( ( el ) => el.offsetParent ).map( ( el ) => Number( el.tagName[ 1 ] ) ) );
				for ( let i = 1; i < levels.length; i++ ) {
					expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
				}

				await expectNoAxeViolations( page );

				const look = await activeLook( page );
				for ( const width of WIDTHS ) {
					await page.setViewportSize( { width, height: 900 } );
					const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
					expect( overflow, `horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
					await page.screenshot( { path: path.join( SHOTS, `${ p.name }-${ look }-${ mode }-${ width }.png` ), fullPage: true } );
				}
			} );
		}
	} );
}

test( 'active look loads its own heading font', async ( { page } ) => {
	await open( page, PAGES[ 0 ].path, 'light', 1280 );
	const look = await activeLook( page );
	const preload = await page.locator( 'link[rel="preload"][as="font"]' ).getAttribute( 'href' );
	const expected = { utility: 'plus-jakarta-sans', game: 'baloo-2', social: 'outfit', hub: 'anton' }[ look ];
	test.skip( ! expected, `unknown look "${ look }"` );
	expect( preload, 'preloaded heading font' ).toContain( `/assets/fonts/${ expected }/` );
	const family = await page.locator( 'h1' ).evaluate( ( el ) => getComputedStyle( el ).fontFamily );
	expect( family.toLowerCase() ).toContain( { utility: 'plus jakarta sans', game: 'baloo 2', social: 'outfit', hub: 'anton' }[ look ] );
} );
