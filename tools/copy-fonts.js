// Dev tool: copies the self-hosted variable fonts from npm packages into assets/fonts/.
// Run once after `npm install`:  npm run fonts
// The copied .woff2 and licence files are committed and shipped; node_modules is not.
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.join( __dirname, '..' );
const families = [
	{ pkg: '@fontsource-variable/plus-jakarta-sans', id: 'plus-jakarta-sans' },
	{ pkg: '@fontsource-variable/inter', id: 'inter' },
	{ pkg: '@fontsource-variable/baloo-2', id: 'baloo-2' },
	{ pkg: '@fontsource-variable/nunito', id: 'nunito' },
	{ pkg: '@fontsource-variable/outfit', id: 'outfit' },
	{ pkg: '@fontsource-variable/dm-sans', id: 'dm-sans' },
	// Hub look. Anton has one weight, so its package is the static one.
	{ pkg: '@fontsource/anton', id: 'anton', variant: '400' },
	{ pkg: '@fontsource-variable/jetbrains-mono', id: 'jetbrains-mono' },
];
const subsets = [ 'latin', 'latin-ext' ];

let failed = false;

for ( const fam of families ) {
	const pkgDir = path.join( root, 'node_modules', ...fam.pkg.split( '/' ) );
	const outDir = path.join( root, 'assets', 'fonts', fam.id );
	if ( ! fs.existsSync( pkgDir ) ) {
		console.error( `Missing ${ fam.pkg }. Run npm install first.` );
		failed = true;
		continue;
	}
	fs.mkdirSync( outDir, { recursive: true } );

	for ( const subset of subsets ) {
		const name = `${ fam.id }-${ subset }-${ fam.variant || 'wght' }-normal.woff2`;
		const src = path.join( pkgDir, 'files', name );
		if ( ! fs.existsSync( src ) ) {
			console.error( `Not found: ${ fam.pkg }/files/${ name }` );
			failed = true;
			continue;
		}
		fs.copyFileSync( src, path.join( outDir, name ) );
		console.log( `copied ${ fam.id }/${ name } (${ fs.statSync( src ).size } bytes)` );
	}

	const licence = fs.readdirSync( pkgDir ).find( ( f ) => /^licen[cs]e/i.test( f ) );
	if ( licence ) {
		fs.copyFileSync( path.join( pkgDir, licence ), path.join( outDir, 'OFL.txt' ) );
		console.log( `copied ${ fam.id }/OFL.txt` );
	} else {
		console.error( `No licence file in ${ fam.pkg }. Add OFL.txt by hand.` );
		failed = true;
	}
}

process.exit( failed ? 1 : 0 );
