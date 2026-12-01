// Hub look checks (H5): the release gates of hardening.spec.js plus the Hub
// pieces (store tabs, games filter, guide template, notice and disclosure).
//
// Run with the Hub look active, because the pages are made for it:
//   1. Appearance > Editor > Styles > Hub (any of its three palettes)
//   2. npm run test:hub
//   3. Set Styles back to Default (tokens.spec.js expects Utility)
// A plain "npm test" skips this file (playwright.config.js).
//
// Pages (NOTES.md, H4): hub-home/, where-to-buy/, pc-release/,
// games-like-open-city-6/ (all on the "Hub page" template) and one post on the
// "Hub guide" template with the "Guide article: Hub" starter and at least two
// more posts in its category. Override the guide with set HUB_GUIDE=blog/slug/
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const SHOTS = path.join( __dirname, 'screenshots' );
const WIDTHS = [ 320, 390, 768, 1024, 1280, 1920 ];
const GUIDE = process.env.HUB_GUIDE || 'blog/open-city-6-full-map-guide-every-region-test/';
const PAGES = [
	{ name: 'hub-home', path: process.env.HUB_HOME || 'hub-home/' },
	{ name: 'hub-buy', path: process.env.HUB_BUY || 'where-to-buy/' },
	{ name: 'hub-pc', path: process.env.HUB_PC || 'pc-release/' },
	{ name: 'hub-games', path: process.env.HUB_GAMES || 'games-like-open-city-6/' },
	{ name: 'hub-guide', path: GUIDE },
];

async function open( page, url, mode, width ) {
	await page.addInitScript( ( m ) => window.localStorage.setItem( 'appcave-color-mode', m ), mode );
	await page.setViewportSize( { width, height: 900 } );
	const res = await page.goto( url );
	await page.evaluate( () => document.fonts.ready );
	return res;
}

test.beforeAll( async ( { browser, baseURL } ) => {
	const page = await browser.newPage( { baseURL } );
	await page.goto( PAGES[ 0 ].path );
	const look = await page.evaluate( () => getComputedStyle( document.documentElement ).getPropertyValue( '--wp--custom--look' ).trim() );
	await page.close();
	expect( look, 'Set Appearance > Editor > Styles to Hub before running npm run test:hub' ).toBe( 'hub' );
} );

for ( const p of PAGES ) {
	test.describe( `hub gates: ${ p.name }`, () => {
		for ( const mode of [ 'light', 'dark' ] ) {
			test( `axe WCAG 2.2 AA and widths, ${ mode }`, async ( { page } ) => {
				const res = await open( page, p.path, mode, 1280 );
				expect( res.status(), `${ p.path } exists` ).toBeLessThan( 400 );

				const axe = await new AxeBuilder( { page } ).withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice' ] ).analyze();
				const summary = axe.violations.map( ( v ) => `${ v.id }: ${ v.nodes.length } node(s) — ${ v.nodes.slice( 0, 3 ).map( ( n ) => n.target.join( ' ' ) ).join( ' | ' ) }` ).join( '\n' );
				expect( axe.violations, summary ).toEqual( [] );

				for ( const width of WIDTHS ) {
					await page.setViewportSize( { width, height: 900 } );
					const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
					expect( overflow, `horizontal scroll at ${ width }px` ).toBeLessThanOrEqual( 0 );
					if ( 390 === width || 1280 === width ) {
						await page.screenshot( { path: path.join( SHOTS, `${ p.name }-${ mode }-${ width }.png` ), fullPage: true } );
					}
				}
			} );
		}

		test( 'structure, SEO basics, affiliate links and touch targets', async ( { page } ) => {
			await open( page, p.path, 'light', 390 );

			await expect( page ).toHaveTitle( /\S/ );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );

			const levels = await page.locator( 'main h1, main h2, main h3, main h4, main h5, main h6' ).evaluateAll( ( els ) => els.filter( ( el ) => el.offsetParent || el.classList.contains( 'screen-reader-text' ) ).map( ( el ) => Number( el.tagName[ 1 ] ) ) );
			for ( let i = 1; i < levels.length; i++ ) {
				expect( levels[ i ] - levels[ i - 1 ], `heading ${ i } jumps from h${ levels[ i - 1 ] } to h${ levels[ i ] }` ).toBeLessThanOrEqual( 1 );
			}

			const ids = await page.locator( '[id]' ).evaluateAll( ( els ) => els.map( ( el ) => el.id ) );
			expect( ids.filter( ( id, i ) => ids.indexOf( id ) !== i ), 'duplicate ids' ).toEqual( [] );

			const images = await page.locator( 'main img' ).evaluateAll( ( els ) => els.map( ( el ) => ( {
				src: el.getAttribute( 'src' ),
				ok: el.hasAttribute( 'alt' ) && el.hasAttribute( 'width' ) && el.hasAttribute( 'height' ),
			} ) ) );
			for ( const img of images ) {
				expect( img.ok, `alt, width and height on ${ img.src }` ).toBe( true );
			}

			const vague = await page.locator( 'a' ).evaluateAll( ( els ) => els.map( ( el ) => ( el.getAttribute( 'aria-label' ) || el.textContent ).trim().toLowerCase() ).filter( ( t ) => [ 'click here', 'here', 'read more', 'more', 'link' ].includes( t ) ) );
			expect( vague, 'links need descriptive text' ).toEqual( [] );

			// Every store / affiliate placeholder link is marked as paid (Google: rel="sponsored").
			const unmarked = await page.locator( 'a[href*="AFFILIATE"]' ).evaluateAll( ( els ) => els.filter( ( el ) => ! /\bsponsored\b/.test( el.rel ) || ! /\bnofollow\b/.test( el.rel ) ).map( ( el ) => el.textContent.trim() ) );
			expect( unmarked, 'affiliate links without rel="sponsored nofollow"' ).toEqual( [] );

			// Notice in the header links to the disclosure in the footer.
			await expect( page.locator( 'header .appcave-hub-notice a[href$="#disclosure"]' ) ).toHaveCount( 1 );
			await expect( page.locator( 'footer #disclosure' ) ).toHaveCount( 1 );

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
				// Gravatar is WordPress core (Settings > Discussion > Show Avatars), not a theme
				// asset: the guide's byline and author box use the core avatar blocks.
				const coreAvatar = /^https:\/\/(secure\.)?gravatar\.com\/avatar\//.test( u );
				if ( ! u.startsWith( origin ) && ! u.startsWith( 'data:' ) && ! u.startsWith( 'blob:' ) && ! coreAvatar ) {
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
			}
		} );
	} );
}

test.describe( 'hub pieces', () => {
	test( 'header: the notice scrolls away, the bar stays', async ( { page } ) => {
		await open( page, PAGES[ 0 ].path, 'dark', 1280 );
		const notice = page.locator( 'header .appcave-hub-notice' ).first();
		await expect( notice ).toBeVisible();
		await page.mouse.wheel( 0, 1200 );
		await page.waitForTimeout( 300 );
		const tops = await page.evaluate( () => {
			const n = document.querySelector( 'header .appcave-hub-notice' ).getBoundingClientRect();
			const toggle = document.querySelector( 'header .appcave-toggle' );
			return { notice: n.bottom, bar: toggle ? toggle.getBoundingClientRect().top : null };
		} );
		expect( tops.notice, 'notice is above the viewport after scrolling' ).toBeLessThanOrEqual( 1 );
		expect( tops.bar, 'the header bar stays on screen' ).toBeGreaterThanOrEqual( 0 );
	} );

	test( 'store tabs: click and keyboard', async ( { page } ) => {
		await open( page, PAGES[ 1 ].path, 'light', 1280 );
		const tabs = page.locator( '.appcave-hub-stores [role="tab"]' );
		const panels = page.locator( '.appcave-hub-stores [role="tabpanel"]' );
		await expect( tabs ).toHaveCount( 3 );
		await expect( tabs.nth( 0 ) ).toHaveAttribute( 'aria-selected', 'true' );
		await expect( panels.nth( 0 ) ).toBeVisible();
		await expect( panels.nth( 2 ) ).toBeHidden();

		await tabs.nth( 0 ).focus();
		await page.keyboard.press( 'ArrowRight' );
		await expect( tabs.nth( 1 ) ).toBeFocused();
		await page.keyboard.press( 'End' );
		await expect( tabs.nth( 2 ) ).toBeFocused();
		await page.keyboard.press( 'Enter' );
		await expect( tabs.nth( 2 ) ).toHaveAttribute( 'aria-selected', 'true' );
		await expect( panels.nth( 2 ) ).toBeVisible();
		await expect( panels.nth( 0 ) ).toBeHidden();
	} );

	test( 'games filter: buttons, count and empty state', async ( { page } ) => {
		await open( page, PAGES[ 3 ].path, 'light', 1280 );
		const cards = page.locator( '.appcave-hub-games--full .appcave-hub-game' );
		const visible = () => cards.evaluateAll( ( els ) => els.filter( ( el ) => ! el.hidden ).length );
		const total = await cards.count();
		const count = page.locator( '.appcave-hub-games--full .appcave-hub-games__count' );
		expect( total ).toBeGreaterThan( 1 );
		await expect( count ).toHaveAttribute( 'aria-live', 'polite' );
		await expect( page.locator( '.appcave-hub-filters__group[role="group"][aria-labelledby]' ) ).toHaveCount( 2 );

		const period = page.locator( '.appcave-filter-set-period button' );
		await period.focus();
		await page.keyboard.press( 'Enter' );
		await expect( period ).toHaveAttribute( 'aria-pressed', 'true' );
		await expect( page.locator( '.appcave-filter-set-all button' ) ).toHaveAttribute( 'aria-pressed', 'false' );
		const shown = await visible();
		expect( shown ).toBeLessThan( total );
		await expect( count ).toHaveText( new RegExp( `^${ shown } ` ) );

		// Each period game card carries the class the button filters on.
		const wrong = await cards.evaluateAll( ( els ) => els.filter( ( el ) => ! el.hidden && ! el.classList.contains( 'appcave-set-period' ) ).length );
		expect( wrong ).toBe( 0 );

		await page.locator( '.appcave-filter-set-all button' ).click();
		expect( await visible() ).toBe( total );
	} );

	test( 'guide: one h1, "On this page" nav, anchors, author, related', async ( { page } ) => {
		await open( page, GUIDE, 'light', 1280 );
		await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
		const toc = page.locator( 'nav[aria-label="On this page"]' );
		await expect( toc ).toHaveCount( 1 );
		const missing = await toc.locator( 'a[href^="#"]' ).evaluateAll( ( els ) => els.map( ( a ) => a.getAttribute( 'href' ).slice( 1 ) ).filter( ( id ) => ! document.getElementById( id ) ) );
		expect( missing, 'On this page links without a target' ).toEqual( [] );
		await expect( page.locator( '.wp-block-post-author, .wp-block-post-author-name' ).first() ).toBeVisible();

		// Related guides leave the current post out.
		const here = new URL( page.url() ).pathname;
		const related = await page.locator( '.appcave-hub-related a' ).evaluateAll( ( els ) => els.map( ( a ) => new URL( a.href ).pathname ) );
		expect( related.length, 'related guides shown (publish two more posts in the category)' ).toBeGreaterThan( 0 );
		expect( related, 'current post not in related guides' ).not.toContain( here );
	} );
} );

test.describe( 'hub pieces without JavaScript', () => {
	test.use( { javaScriptEnabled: false } );

	test( 'store panels stacked, games all shown, filters hidden', async ( { page } ) => {
		await page.setViewportSize( { width: 390, height: 900 } );
		await page.goto( PAGES[ 1 ].path );
		await expect( page.locator( '.appcave-hub-stores [role="tablist"]' ) ).toBeHidden();
		const panels = page.locator( '.appcave-hub-stores [role="tabpanel"]' );
		for ( let i = 0; i < 3; i++ ) {
			await expect( panels.nth( i ), `store panel ${ i + 1 } visible` ).toBeVisible();
		}

		await page.goto( PAGES[ 3 ].path );
		await expect( page.locator( '.appcave-hub-filters' ) ).toBeHidden();
		const hidden = await page.locator( '.appcave-hub-game' ).evaluateAll( ( els ) => els.filter( ( el ) => ! el.offsetParent ).length );
		expect( hidden, 'every game visible' ).toBe( 0 );
		const overflow = await page.evaluate( () => document.documentElement.scrollWidth - document.documentElement.clientWidth );
		expect( overflow ).toBeLessThanOrEqual( 0 );
	} );
} );
