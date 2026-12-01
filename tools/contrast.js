// Dev tool: WCAG 2.2 contrast check for every look x accent x mode.
// Run: npm run contrast   (exit code 1 when any pair fails)
//
// Looks:    theme.json (Utility) + styles/game.json, styles/social.json, styles/hub.json.
// Palettes: styles/colors/{look}-{accent}.json, checked with their own look
//           (3 looks x 4 accents + Hub x 3 palettes, x light/dark = 30 combinations).
//           Add --all to also check every palette with every look's dark neutrals.
//           Add --design to check the artboards' original accent values instead.
// Modes:    light = the palette; dark = the look's settings.custom.dark neutrals
//           (or the palette's own base-dark … hairline-dark, as dark.css does)
//           plus the palette's accent-dark, on-accent-dark, accent-2-dark and accent-3-dark.
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.join( __dirname, '..' );
const readJson = ( f ) => JSON.parse( fs.readFileSync( f, 'utf8' ) );
const args = process.argv.slice( 2 );

// ── Colour maths ────────────────────────────────────────────────
const hex = ( h ) => {
	h = h.replace( '#', '' );
	if ( h.length === 3 ) h = h.split( '' ).map( ( c ) => c + c ).join( '' );
	return [ 0, 2, 4 ].map( ( i ) => parseInt( h.slice( i, i + 2 ), 16 ) );
};
const lum = ( rgb ) => {
	const [ r, g, b ] = rgb.map( ( v ) => {
		v /= 255;
		return v <= 0.04045 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
	} );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};
const ratio = ( a, b ) => {
	const [ l1, l2 ] = [ lum( a ), lum( b ) ].sort( ( x, y ) => y - x );
	return ( l1 + 0.05 ) / ( l2 + 0.05 );
};
// color-mix(in srgb, a p%, b): straight interpolation of sRGB channels.
const mix = ( a, b, p ) => a.map( ( v, i ) => Math.round( v * p + b[ i ] * ( 1 - p ) ) );
// color-mix(in srgb, a p%, transparent) painted over bg.
const tint = ( a, p, bg ) => mix( a, bg, p );

// ── Load looks and palettes ─────────────────────────────────────
const paletteMap = ( list ) => {
	const m = {};
	( list || [] ).forEach( ( c ) => ( m[ c.slug ] = c.color ) );
	return m;
};

const theme = readJson( path.join( root, 'theme.json' ) );
const looks = { utility: { light: paletteMap( theme.settings.color.palette ), dark: theme.settings.custom.dark } };
const stylesDir = path.join( root, 'styles' );
for ( const f of fs.readdirSync( stylesDir ) ) {
	if ( ! f.endsWith( '.json' ) ) continue;
	const v = readJson( path.join( stylesDir, f ) );
	if ( v.blockTypes ) continue; // block style partials, not looks
	looks[ f.replace( '.json', '' ) ] = {
		light: paletteMap( v.settings.color.palette ),
		dark: { ...theme.settings.custom.dark, ...v.settings.custom.dark },
	};
}

// Design accent values, for --design (the artboards' tweak panels).
const DESIGN = {
	'utility-indigo': [ '#4338CA', '#A5A0FF' ], 'utility-teal': [ '#0F766E', '#5EEAD4' ], 'utility-rose': [ '#B4235A', '#F9A8D4' ], 'utility-orange': [ '#C2410C', '#FDBA74' ],
	'game-orange': [ '#C2410C', '#FF8A3D' ], 'game-violet': [ '#7C3AED', '#A78BFA' ], 'game-teal': [ '#0F766E', '#5EEAD4' ], 'game-red': [ '#BE123C', '#FB7185' ],
	'social-teal': [ '#0F766E', '#5EEAD4' ], 'social-indigo': [ '#4338CA', '#A5A0FF' ], 'social-rose': [ '#B4235A', '#F9A8D4' ], 'social-orange': [ '#C2410C', '#FDBA74' ],
};

const palettes = [];
const colorsDir = path.join( stylesDir, 'colors' );
for ( const f of fs.readdirSync( colorsDir ).sort() ) {
	if ( ! f.endsWith( '.json' ) ) continue;
	const name = f.replace( '.json', '' );
	const map = paletteMap( readJson( path.join( colorsDir, f ) ).settings.color.palette );
	if ( args.includes( '--design' ) && DESIGN[ name ] ) {
		const same2 = map[ 'accent-2' ] === map.accent;
		[ map.accent, map[ 'accent-dark' ] ] = DESIGN[ name ];
		if ( same2 ) [ map[ 'accent-2' ], map[ 'accent-2-dark' ] ] = DESIGN[ name ];
	}
	palettes.push( { name, look: name.split( '-' )[ 0 ], map } );
}

// ── Pairs to check ──────────────────────────────────────────────
// [label, fg, bg, minimum]. fg/bg are slugs or functions of the colour map.
const TEXT = 4.5;
const UI = 3;
const pairs = [
	[ 'text on base', 'contrast', 'base', TEXT ],
	[ 'text on surface', 'contrast', 'surface', TEXT ],
	[ 'text on surface-2', 'contrast', 'surface-2', TEXT ],
	[ 'muted on base', 'muted', 'base', TEXT ],
	[ 'muted on surface', 'muted', 'surface', TEXT ],
	[ 'muted on surface-2', 'muted', 'surface-2', TEXT ],
	[ 'link on base', 'accent', 'base', TEXT ],
	[ 'link on surface', 'accent', 'surface', TEXT ],
	[ 'button text on accent', 'on-accent', 'accent', TEXT ],
	[ 'button text on hover', 'on-accent', ( c ) => mix( c.accent, c.contrast, 0.88 ), TEXT ],
	[ 'badge text on 14% tint (base)', 'accent', ( c ) => tint( c.accent, 0.14, c.base ), TEXT ],
	[ 'badge text on 14% tint (surface)', 'accent', ( c ) => tint( c.accent, 0.14, c.surface ), TEXT ],
	[ 'success on success-bg', 'success', 'success-bg', TEXT ],
	[ 'warning on warning-bg', 'warning', 'warning-bg', TEXT ],
	[ 'error on error-bg', 'error', 'error-bg', TEXT ],
	// success on surface-2 is only used inside the decorative (aria-hidden) phone mockup.
	[ 'text on warning-bg', 'contrast', 'warning-bg', TEXT ],
	[ 'border on base (UI)', 'border', 'base', UI ],
	[ 'border on surface (UI)', 'border', 'surface', UI ],
	[ 'focus ring on base (UI)', 'accent', 'base', UI ],
	[ 'focus ring on surface (UI)', 'accent', 'surface', UI ],
	[ 'focus ring on surface-2 (UI)', 'accent', 'surface-2', UI ],
	// Second accent: callout note (Game .wifi, Social .invite) is 10-16% accent-2 over surface.
	[ 'text on accent-2 callout', 'contrast', ( c ) => tint( c[ 'accent-2' ], 0.16, c.surface ), TEXT ],
	[ 'text on accent-2 CTA tint', 'contrast', ( c ) => tint( c[ 'accent-2' ], 0.16, c.surface ), TEXT ],
	// Game pressable button: the 4px ledge under the button is decorative, not checked.
	// Third accent (Hub: links, focus ring, card eyebrows, status dots; the other looks: same as accent).
	[ 'accent-3 text on base', 'accent-3', 'base', TEXT ],
	[ 'accent-3 text on surface', 'accent-3', 'surface', TEXT ],
	[ 'accent-3 text on surface-2', 'accent-3', 'surface-2', TEXT ],
	[ 'accent-3 text on its 14% tint (surface)', 'accent-3', ( c ) => tint( c[ 'accent-3' ], 0.14, c.surface ), TEXT ],
	// Hub sets text in accent-2 (eyebrows, figures, platform lists); the other looks use it for tints only.
	[ 'accent-2 text on base', 'accent-2', 'base', TEXT, [ 'hub' ] ],
	[ 'accent-2 text on surface', 'accent-2', 'surface', TEXT, [ 'hub' ] ],
	[ 'accent-2 text on surface-2', 'accent-2', 'surface-2', TEXT, [ 'hub' ] ],
	[ 'accent text on surface-2', 'accent', 'surface-2', TEXT, [ 'hub' ] ],
	[ 'button text on accent-3', 'on-accent', 'accent-3', TEXT, [ 'hub' ] ],
	// AppCave Kit "Recommended" badge in a selected version option (appcave-kit/assets/css/blocks.css):
	// text color-mix(accent 80%, text) on accent 14% over the option's accent 7% over surface.
	[ 'Kit badge text on accent tint (selected option)', ( c ) => mix( c.accent, c.contrast, 0.8 ), ( c ) => tint( c.accent, 0.14, mix( c.accent, c.surface, 0.07 ) ), TEXT ],
	[ 'Kit badge text on accent tint (base)', ( c ) => mix( c.accent, c.contrast, 0.8 ), ( c ) => tint( c.accent, 0.14, c.base ), TEXT ],
];

// ── Run ─────────────────────────────────────────────────────────
const colourMap = ( obj ) => {
	const m = {};
	for ( const [ k, v ] of Object.entries( obj ) ) {
		if ( typeof v === 'string' && /^#[0-9a-f]{3,8}$/i.test( v ) ) m[ k ] = hex( v );
	}
	return m;
};

let fails = 0;
let checks = 0;
let combos = 0;
for ( const pal of palettes ) {
	const lookNames = args.includes( '--all' ) ? Object.keys( looks ) : [ pal.look ];
	for ( const lookName of lookNames ) {
		const look = looks[ lookName ];
		if ( ! look ) continue;
		const light = pal.map;
		const ownDark = {};
		for ( const n of [ 'base', 'surface', 'surface-2', 'contrast', 'muted', 'border', 'hairline' ] ) {
			if ( light[ `${ n }-dark` ] ) ownDark[ n ] = light[ `${ n }-dark` ];
		}
		const dark = {
			...light,
			...look.dark,
			...ownDark,
			accent: light[ 'accent-dark' ],
			'on-accent': light[ 'on-accent-dark' ],
			'accent-2': light[ 'accent-2-dark' ],
			'accent-3': light[ 'accent-3-dark' ],
		};
		for ( const [ mode, values ] of [ [ 'light', light ], [ 'dark', dark ] ] ) {
			const map = colourMap( values );
			const combo = `${ lookName } / ${ pal.name } / ${ mode }`;
			const bad = [];
			combos++;
			for ( const [ label, fg, bg, min, only ] of pairs ) {
				if ( only && ! only.includes( lookName ) ) continue;
				const f = typeof fg === 'function' ? fg( map ) : map[ fg ];
				const b = typeof bg === 'function' ? bg( map ) : map[ bg ];
				if ( ! f || ! b ) continue;
				checks++;
				const r = ratio( f, b );
				if ( r < min ) bad.push( `    FAIL ${ label }: ${ r.toFixed( 2 ) } (needs ${ min })` );
			}
			fails += bad.length;
			console.log( `${ bad.length ? 'FAIL' : 'pass' }  ${ combo }` );
			bad.forEach( ( l ) => console.log( l ) );
		}
	}
}
console.log( `\n${ checks } checks, ${ fails } failures, ${ combos } combinations` );
process.exit( fails ? 1 : 0 );
