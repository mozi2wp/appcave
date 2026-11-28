// Phase 8 release gates (PLAN.md, "Quality bars"), run on every demo page.
//
// Pages (see NOTES.md): the front page, download/, extra-sections/,
// game-demo/, game-download/, social-demo/, social-download/.
// The front page must be a static page holding the Utility landing pattern.
//
// What is checked here:
// - responsive: no horizontal scroll at 320, 390, 768, 1024, 1280, 1920px;
// - WCAG 2.2 AA: axe (wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa tags) in
//   light and dark, one h1, heading outline, skip link first and working,
//   reduced motion stops the carousel;
// - SEO basics: <title>, one h1, images with alt, width and height, no
//   "click here" links, no meta description printed by the theme's own files;
// - WordPress.org: no request leaves the site (no remote assets);
// - RTL: with dir="rtl" set on <html>, still no horizontal scroll;
// - size: theme CSS and JS on the front page, reported in the test output
//   (budget: CSS 40 KB, JS 8 KB, uncompressed).
//
// Lighthouse, Theme Check, Plugin Check and the Rich Results Test are not
// part of this file; see RUNBOOK.md (Phase 8).
const fs = require( 'fs' );
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280, 1920 ];
const PAGES = [
	{ name: 'front', path: '' },
	{ name: 'download', path: process.env.DOWNLOAD_PAGE || 'download/' },
	{ name: 'sections', path: process.env.SECTIONS_PAGE || 'extra-sections/' },
	{ name: 'game-landing', path: process.env.GAME_PAGE || 'game-demo/' },
	{ name: 'game-download', path: process.env.GAME_DOWNLOAD || 'game-download/' },
	{ name: 'social-landing', path: process.env.SOCIAL_PAGE || 'social-demo/' },
	{ name: 'social-download', path: process.env.SOCIAL_DOWNLOAD || 'social-download/' },
];

function themePrintsMetaDescription() {
	const root = path.join( __dirname, '..' );
	const files = [ 'functions.php', ...[ 'inc', 'patterns', 'parts', 'templates' ].flatMap( ( d ) => fs.readdirSync( path.join( root, d ) ).map( ( f ) => d + '/' + f ) ) ];
	return files.some( ( f ) => /<meta[^>]+name=["']description/i.test( fs.readFileSync( path.join( root, f ), 'utf8' ) ) );
}

async function open( page, url, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( url );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

for ( const p of PAGES ) {
	test.describe( `gates: ${ p.name }`, () => {
		for ( const mode of [ 'light', 'dark' ] ) {
			test( `axe WCAG 2.2 AA and widths, ${ mode }`, async ( { page } ) => {
				const res = await open( page, p.path, mode, 1280 );
				expect( res.status(), `${ p.path || 'front page' } exists` ).toBeLessThan( 400 );

				const axe = await new AxeBuilder( { page } ).withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice' ] ).analyze();
				const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
				expect( axe.violations, summary ).toEqual( [] );

				for ( const width of WIDTHS ) {
					await page.setViewportSize( { width, height: 900 } );
					const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
					expect( overflow, `horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
				}
			} );
		}

		test( 'structure, SEO basics and touch targets', async ( { page } ) => {
			await open( page, p.path, 'light', 390 );

			await expect( page ).toHaveTitle( /\S/ );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			// A meta description may come from WordPress core or a plugin (the local site
			// prints one from the excerpt on some pages); the theme itself must not add one.
			expect( themePrintsMetaDescription(), 'the theme adds no meta description (SEO plugins do)' ).toBe( false );

			const levels = await page.locator( 'main h1, main h2, main h3, main h4, main h5, main h6' ).evaluateAll( ( els ) => els.filter( ( el ) => el.offsetParent ).map( ( el ) => Number( el.tagName[ 1 ] ) ) );
			for ( let i = 1; i < levels.length; i++ ) {
				expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
			}

			const images = await page.locator( 'main img' ).evaluateAll( ( els ) => els.map( ( el ) => ( {
				src: el.getAttribute( 'src' ),
				alt: el.hasAttribute( 'alt' ),
				size: el.hasAttribute( 'width' ) && el.hasAttribute( 'height' ),
			} ) ) );
			for ( const img of images ) {
				expect( img.alt, `alt on ${ img.src }` ).toBe( true );
				expect( img.size, `width and height on ${ img.src }` ).toBe( true );
			}

			const vague = await page.locator( 'a' ).evaluateAll( ( els ) => els.map( ( el ) => ( el.getAttribute( 'aria-label' ) || el.textContent ).trim().toLowerCase() ).filter( ( t ) => [ 'click here', 'here', 'read more', 'more', 'link' ].includes( t ) ) );
			expect( vague, 'links need descriptive text' ).toEqual( [] );

			// Touch targets: links and buttons in header, main and footer at least 44px tall
			// (inline links inside running text are exempt, as WCAG 2.5.8 allows).
			const small = await page.locator( 'header a, header button, main a.wp-block-button__link, main button, footer a, footer button' ).evaluateAll( ( els ) => els
				.filter( ( el ) => el.offsetParent && ! el.closest( 'p, li > p, td' ) )
				.map( ( el ) => ( { r: el.getBoundingClientRect(), t: ( el.getAttribute( 'aria-label' ) || el.textContent ).trim().slice( 0, 40 ) } ) )
				.filter( ( x ) => x.r.width > 0 && ( x.r.height < 44 || x.r.width < 24 ) )
				.map( ( x ) => `${ x.t } (${ Math.round( x.r.width ) }x${ Math.round( x.r.height ) })` ) );
			expect( small, 'controls under 44px' ).toEqual( [] );
		} );

		test( 'no remote assets', async ( { page, baseURL } ) => {
			const origin = new URL( baseURL ).origin;
			const remote = [];
			page.on( 'request', ( r ) => {
				const u = r.url();
				if ( ! u.startsWith( origin ) && ! u.startsWith( 'data:' ) && ! u.startsWith( 'blob:' ) ) {
					remote.push( u );
				}
			} );
			await open( page, p.path, 'light', 1280 );
			await page.waitForLoadState( 'networkidle' );
			expect( remote, 'requests to other hosts' ).toEqual( [] );
		} );

		test( 'RTL: no horizontal scroll', async ( { page } ) => {
			await open( page, p.path, 'light', 1280 );
			await page.evaluate( () => document.documentElement.setAttribute( 'dir', 'rtl' ) );
			for ( const width of [ 320, 390, 1280 ] ) {
				await page.setViewportSize( { width, height: 900 } );
				const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
				expect( overflow, `horizontal scroll at ${ width }px in RTL` ).toBeLessThanOrEqual( 0 );
				if ( 'front' === p.name || 'download' === p.name ) {
					await page.screenshot( { path: path.join( SHOTS, `rtl-${ p.name }-${ width }.png` ), fullPage: true } );
				}
			}
		} );
	} );
}

test( 'keyboard: skip link is the first stop and moves focus to main', async ( { page } ) => {
	await open( page, '', 'light', 1280 );
	await page.keyboard.press( 'Tab' );
	const first = page.locator( ':focus' );
	await expect( first ).toHaveClass( /appcave-skip-link/ );
	await expect( first ).toBeVisible();
	const ring = await first.evaluate( ( el ) => getComputedStyle( el ).outlineWidth );
	expect( parseFloat( ring ), 'focus ring width' ).toBeGreaterThanOrEqual( 3 );
	await page.keyboard.press( 'Enter' );
	await expect( page ).toHaveURL( /#main$/ );
} );

test( 'reduced motion: the carousel does not move on its own', async ( { browser, baseURL } ) => {
	const context = await browser.newContext( { reducedMotion: 'reduce', baseURL } );
	const page = await context.newPage();
	await page.goto( '' );
	const track = page.locator( '.appcave-carousel__track' ).first();
	if ( ! ( await track.count() ) ) {
		test.skip( true, 'no carousel on the front page' );
	}
	const before = await track.evaluate( ( el ) => el.scrollLeft );
	await page.waitForTimeout( 5000 );
	const after = await track.evaluate( ( el ) => el.scrollLeft );
	expect( after ).toBe( before );
	await context.close();
} );

test( 'size budget: theme CSS and JS on the front page (report)', async ( { page }, info ) => {
	const sizes = { css: 0, js: 0, files: [] };
	page.on( 'response', async ( r ) => {
		const u = r.url();
		if ( ! u.includes( '/themes/appcave/' ) ) {
			return;
		}
		const type = /\.css(\?|$)/.test( u ) ? 'css' : /\.js(\?|$)/.test( u ) ? 'js' : null;
		if ( ! type ) {
			return;
		}
		const body = await r.body().catch( () => Buffer.alloc( 0 ) );
		sizes[ type ] += body.length;
		sizes.files.push( `${ u.split( '/themes/appcave/' )[ 1 ] } ${ body.length }` );
	} );
	await open( page, '', 'light', 1280 );
	await page.waitForLoadState( 'networkidle' );

	// Styles WordPress printed inline (small block styles) count too.
	const inline = await page.evaluate( () => Array.from( document.querySelectorAll( 'style[id^="appcave-"]' ) ).reduce( ( n, s ) => n + s.textContent.length, 0 ) );
	sizes.css += inline;

	const report = `Theme CSS ${ ( sizes.css / 1024 ).toFixed( 1 ) } KB (budget 40), JS ${ ( sizes.js / 1024 ).toFixed( 1 ) } KB (budget 8), inline CSS ${ inline } bytes\n${ sizes.files.join( '\n' ) }`;
	console.log( report );
	info.annotations.push( { type: 'size', description: report } );
	expect( sizes.css, 'CSS loads' ).toBeGreaterThan( 0 );
} );
