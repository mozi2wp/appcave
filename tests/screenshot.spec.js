// Writes the theme's screenshot.png (1200 x 900, 4:3, the WordPress.org maximum)
// from the front page in the Utility look, light mode, as decided in NOTES.md.
//
//   npm run screenshot
//
// Before running: Appearance > Editor > Styles must be the default (Utility),
// the front page must hold the Utility landing pattern, and you should be
// logged out in the test browser (the tests always are).
const path = require( 'path' );
const { test, expect } = require( '@playwright/test' );

test( 'screenshot.png', async ( { page } ) => {
	await page.addInitScript( () => window.localStorage.setItem( 'appcave-color-mode', 'light' ) );
	await page.setViewportSize( { width: 1200, height: 900 } );
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( '' );
	await page.evaluate( () => document.fonts.ready );

	const look = await page.evaluate( () => getComputedStyle( document.documentElement ).getPropertyValue( '--wp--custom--look' ).trim() );
	expect( look, 'Site Editor styles must be the default (Utility) look' ).toBe( 'utility' );

	await page.screenshot( {
		path: path.join( __dirname, '..', 'screenshot.png' ),
		clip: { x: 0, y: 0, width: 1200, height: 900 },
	} );
} );
