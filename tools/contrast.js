// Dev tool: WCAG 2.2 contrast check for every look x accent x mode.
// Run: npm run contrast   (exit code 1 when any pair fails)
//
// Looks:   theme.json (Utility) + styles/*.json (Phase 6).
// Accents: styles/colors/*.json when present, otherwise the look's own accent.
//          Add --design-accents to try the four pairs from the design's tweak panel.
// Modes:   light = settings.color.palette, dark = settings.custom.dark.
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.join( __dirname, '..' );
const readJson = ( f ) => JSON.parse( fs.readFileSync( f, 'utf8' ) );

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

// ── Load looks and accents ──────────────────────────────────────
const deepMerge = ( a, b ) => {
	if ( Array.isArray( b ) || typeof b !== 'object' || b === null ) return b;
	const out = { ...a };
	for ( const k of Object.keys( b ) ) out[ k ] = k in ( a || {} ) ? deepMerge( a[ k ], b[ k ] ) : b[ k ];
	return out;
};
const paletteMap = ( list, base = {} ) => {
	const m = { ...base };
	( list || [] ).forEach( ( c ) => ( m[ c.slug ] = c.color ) );
	return m;
};

const theme = readJson( path.join( root, 'theme.json' ) );
const looks = [ { name: 'utility', json: theme } ];
const stylesDir = path.join( root, 'styles' );
if ( fs.existsSync( stylesDir ) ) {
	for ( const f of fs.readdirSync( stylesDir ) ) {
		if ( ! f.endsWith( '.json' ) ) continue;
		const v = readJson( path.join( stylesDir, f ) );
		if ( v.blockTypes ) continue; // block style partials, not looks
		looks.push( { name: f.replace( '.json', '' ), json: deepMerge( theme, v ) } );
	}
}

let accents = [];
const colorsDir = path.join( stylesDir, 'colors' );
if ( fs.existsSync( colorsDir ) ) {
	for ( const f of fs.readdirSync( colorsDir ) ) {
		if ( ! f.endsWith( '.json' ) ) continue;
		const v = readJson( path.join( colorsDir, f ) );
		const light = paletteMap( v.settings?.color?.palette );
		const dark = v.settings?.custom?.dark || {};
		accents.push( { name: f.replace( '.json', '' ), light, dark } );
	}
}
if ( ! accents.length && process.argv.includes( '--design-accents' ) ) {
	// Pairs offered in the design's tweak panel (PLAN.md, "Design tokens").
	accents = [
		[ 'indigo', '#4338CA', '#A5A0FF' ],
		[ 'teal', '#0F766E', '#5EEAD4' ],
		[ 'rose', '#B4235A', '#F9A8D4' ],
		[ 'orange', '#C2410C', '#FDBA74' ],
	].map( ( [ name, l, d ] ) => ( { name, light: { accent: l }, dark: { accent: d } } ) );
}
if ( ! accents.length ) {
	accents = [ { name: 'default', light: {}, dark: {} } ];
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
];

// ── Run ─────────────────────────────────────────────────────────
let fails = 0;
let checks = 0;
for ( const look of looks ) {
	const light = paletteMap( look.json.settings.color.palette );
	const dark = { ...light, ...( look.json.settings.custom?.dark || {} ) };
	for ( const acc of accents ) {
		for ( const [ mode, base, over ] of [ [ 'light', light, acc.light ], [ 'dark', dark, acc.dark ] ] ) {
			const map = {};
			for ( const [ k, v ] of Object.entries( { ...base, ...over } ) ) {
				if ( typeof v === 'string' && /^#[0-9a-f]{3,8}$/i.test( v ) ) map[ k ] = hex( v );
			}
			const combo = `${ look.name } / ${ acc.name } / ${ mode }`;
			const bad = [];
			for ( const [ label, fg, bg, min ] of pairs ) {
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
console.log( `\n${ checks } checks, ${ fails } failures, ${ looks.length } look(s) x ${ accents.length } accent(s) x 2 modes` );
process.exit( fails ? 1 : 0 );
