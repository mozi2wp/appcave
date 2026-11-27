// Dev tool: writes styles/*.json, styles/colors/*.json and styles/typography/*.json
// from one spec, so the full looks, the colour palettes and the font pairs agree.
// Run: npm run styles   (then npm run contrast)
//
// Values are copied from the artboards' <helmet><style> blocks (design/*.dc.html).
// Where a value was changed for contrast, the design value is noted next to it.
const fs = require( 'fs' );
const path = require( 'path' );

const root = path.join( __dirname, '..' );
const SCHEMA = 'https://schemas.wp.org/trunk/theme.json';

// ── Shared status colours (all looks) ───────────────────────────
const status = {
	success: '#157F3D',
	warning: '#8F5200',
	error: '#B42318',
	'success-bg': '#E7F5EC',
	'warning-bg': '#FDF3E1',
	'error-bg': '#FCEBEA',
};

const names = {
	base: 'Base',
	surface: 'Surface',
	'surface-2': 'Surface 2',
	contrast: 'Contrast',
	muted: 'Muted',
	border: 'Border',
	hairline: 'Hairline',
	accent: 'Accent',
	'on-accent': 'On accent',
	'accent-2': 'Accent 2',
	'accent-dark': 'Accent (dark mode)',
	'on-accent-dark': 'On accent (dark mode)',
	'accent-2-dark': 'Accent 2 (dark mode)',
	success: 'Success',
	warning: 'Warning',
	error: 'Error',
	'success-bg': 'Success background',
	'warning-bg': 'Warning background',
	'error-bg': 'Error background',
};

// ── Accent pairs (light / dark) ─────────────────────────────────
// Design values, except where a light value fails 4.5:1 for accent text on
// the 14% accent tint (eyebrow numbers, badges): see NOTES.md, Phase 6.
const ACCENTS = {
	indigo: { title: 'Indigo', light: '#4338CA', dark: '#A5A0FF' },
	teal: { title: 'Teal', light: '#0F7068', dark: '#5EEAD4' }, // design #0F766E
	rose: { title: 'Rose', light: '#B4235A', dark: '#F9A8D4' },
	orange: { title: 'Orange', light: '#AE3C0C', dark: '#FDBA74' }, // design #C2410C
	'orange-game': { title: 'Orange', light: '#AE3C0C', dark: '#FF8A3D' }, // design #C2410C
	violet: { title: 'Violet', light: '#7937EA', dark: '#A78BFA' }, // design #7C3AED
	red: { title: 'Red', light: '#BE123C', dark: '#FB7185' },
};

// ── Fonts ───────────────────────────────────────────────────────
const LATIN = 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD';
const LATIN_EXT = 'U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF';
const STACK = 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif';

const family = ( slug, name, id, weights ) => ( {
	slug,
	name,
	fontFamily: `"${ name }", ${ STACK }`,
	fontFace: [ [ 'latin', LATIN ], [ 'latin-ext', LATIN_EXT ] ].map( ( [ subset, range ] ) => ( {
		fontFamily: name,
		fontStyle: 'normal',
		fontWeight: weights,
		fontDisplay: 'swap',
		src: [ `file:./assets/fonts/${ id }/${ id }-${ subset }-wght-normal.woff2` ],
		unicodeRange: range,
	} ) ),
} );
const MONO = { slug: 'mono', name: 'Monospace', fontFamily: 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace' };

// ── Looks ───────────────────────────────────────────────────────
const LOOKS = {
	utility: {
		title: 'Utility',
		accents: [ 'indigo', 'teal', 'rose', 'orange' ],
		accent2: null, // the Utility look has no second accent: accent-2 follows the accent
		onAccentDark: '#0F1014',
		light: { base: '#F6F6F8', surface: '#FFFFFF', 'surface-2': '#EEEFF3', contrast: '#15161B', muted: '#565B68', border: '#898E9B', hairline: '#E3E4E9' },
		fonts: { title: 'Plus Jakarta Sans and Inter', display: [ 'Plus Jakarta Sans', 'plus-jakarta-sans', '200 800' ], body: [ 'Inter', 'inter', '100 900' ], heading: '700', button: '600' },
	},
	game: {
		title: 'Game',
		accents: [ 'orange-game', 'violet', 'teal', 'red' ],
		accent2: { light: '#7C3AED', dark: '#A78BFA' },
		onAccentDark: '#1A0F05',
		light: { base: '#FFF7ED', surface: '#FFFFFF', 'surface-2': '#FDEBD8', contrast: '#1C1410', muted: '#6B4F3F', border: '#A0826D', hairline: '#F2DCC6' },
		dark: {
			base: '#120B1F', surface: '#1D1430', 'surface-2': '#2A1F42', contrast: '#FBF7FF', muted: '#C4B5DD', border: '#7D6E99', hairline: '#352A4D',
			success: '#4ADE80', warning: '#FBBF24', error: '#F87171', 'success-bg': '#132A20', 'warning-bg': '#2E2412', 'error-bg': '#2F1520',
			phone: '#05030A', star: '#FBBF24',
			'shadow-card': '0 2px 0 rgba(0,0,0,.3), 0 10px 28px rgba(0,0,0,.35)',
			'shadow-raised': '0 4px 0 rgba(0,0,0,.4), 0 28px 56px rgba(0,0,0,.5)',
		},
		shadows: {
			card: '0 2px 0 rgba(28,20,16,.06), 0 10px 28px rgba(194,65,12,.10)',
			raised: '0 4px 0 rgba(28,20,16,.08), 0 28px 56px rgba(194,65,12,.18)',
		},
		fonts: { title: 'Baloo 2 and Nunito', display: [ 'Baloo 2', 'baloo-2', '400 800' ], body: [ 'Nunito', 'nunito', '200 1000' ], heading: '800', button: '800', h1LineHeight: '1.02' },
		fontSizeH1: '44px',
		custom: {
			look: 'game',
			colorMode: 'dark',
			fontWeight: { heading: '800', button: '800', eyebrow: '800' },
			radius: { button: '16px', card: '22px', panel: '28px', media: '28px', cta: '28px', icon: '20px', iconLarge: '20px', mark: '12px' },
			pageHeading: { medium: '58px', wide: '66px' },
			siteTitle: { size: '22px', weight: '800', markSize: '38px' },
			phone: '#1C1410',
			button: {
				shadow: '0 4px 0 color-mix(in srgb, var(--wp--preset--color--accent) 55%, #000)',
				shadowActive: '0 1px 0 color-mix(in srgb, var(--wp--preset--color--accent) 55%, #000)',
				pressed: 'translateY(3px)',
				ghostBorder: '2px',
				largeHeight: '58px',
				largePadding: '30px',
				largeSize: '18px',
			},
			heroGlow: {
				oneBackground: 'color-mix(in srgb, var(--wp--preset--color--accent-2) 22%, transparent)',
				oneInset: '6% 2% 2% 2%',
				oneRadius: '48px',
				oneTransform: 'rotate(-4deg)',
				twoBackground: 'color-mix(in srgb, var(--wp--preset--color--accent) 20%, transparent)',
				twoInset: '10% 6% 6% 6%',
				twoWidth: 'auto',
				twoHeight: 'auto',
				twoRadius: '48px',
				twoTransform: 'rotate(5deg)',
			},
			cta: { background: 'linear-gradient(160deg, color-mix(in srgb, var(--wp--preset--color--accent-2) 16%, var(--wp--preset--color--surface)), var(--wp--preset--color--surface))' },
			download: { title: '34px', panelTitle: '26px', sideTitle: '21px' },
		},
	},
	social: {
		title: 'Social',
		accents: [ 'teal', 'indigo', 'rose', 'orange' ],
		accent2: { light: '#E8B04B', dark: '#F2C66D' },
		onAccentDark: '#062B27',
		light: { base: '#F7F6F2', surface: '#FFFFFF', 'surface-2': '#EFEDE6', contrast: '#1A1C1B', muted: '#585E5B', border: '#8A8F8B', hairline: '#E4E1D8' },
		dark: {
			base: '#0E1312', surface: '#161C1B', 'surface-2': '#1F2726', contrast: '#EEF3F1', muted: '#A3B0AC', border: '#6B7774', hairline: '#27302E',
			success: '#4ADE80', warning: '#FBBF24', error: '#F87171', 'success-bg': '#12291B', 'warning-bg': '#2B2210', 'error-bg': '#2E1517',
			phone: '#000000', star: '#FBBF24',
			'shadow-card': '0 1px 2px rgba(0,0,0,.4), 0 8px 24px rgba(0,0,0,.3)',
			'shadow-raised': '0 2px 4px rgba(0,0,0,.5), 0 24px 48px rgba(0,0,0,.45)',
		},
		shadows: {
			card: '0 1px 2px rgba(26,28,27,.05), 0 10px 30px rgba(15,118,110,.08)',
			raised: '0 2px 4px rgba(26,28,27,.06), 0 28px 60px rgba(15,118,110,.14)',
		},
		fonts: { title: 'Outfit and DM Sans', display: [ 'Outfit', 'outfit', '100 900' ], body: [ 'DM Sans', 'dm-sans', '100 1000' ], heading: '600', button: '600', h1LetterSpacing: '-0.03em' },
		custom: {
			look: 'social',
			colorMode: 'light',
			fontWeight: { heading: '600', button: '600', eyebrow: '600' },
			radius: { button: '999px', card: '20px', panel: '28px', media: '32px', cta: '28px', icon: '999px', iconLarge: '999px', featureIcon: '999px', featureIconSmall: '999px', mark: '999px' },
			siteTitle: { size: '21px', weight: '600', markSize: '36px' },
			phone: '#1A1C1B',
			heroGlow: {
				oneBackground: 'color-mix(in srgb, var(--wp--preset--color--accent) 14%, transparent)',
				oneInset: '8% auto auto 50%',
				oneWidth: '360px',
				oneHeight: '360px',
				oneRadius: '999px',
				oneTransform: 'translateX(-50%)',
				twoBackground: 'color-mix(in srgb, var(--wp--preset--color--accent-2) 30%, transparent)',
				twoInset: 'auto 6% 10% auto',
				twoWidth: '140px',
				twoHeight: '140px',
				twoRadius: '999px',
				twoTransform: 'none',
			},
			download: { title: '32px', panelTitle: '25px', sideTitle: '20px' },
		},
	},
};

// ── Builders ────────────────────────────────────────────────────
const palette = ( look, accentKey ) => {
	const a = ACCENTS[ accentKey ];
	const a2 = look.accent2 || { light: a.light, dark: a.dark };
	const c = {
		...look.light,
		accent: a.light,
		'on-accent': '#FFFFFF',
		'accent-2': a2.light,
		'accent-dark': a.dark,
		'on-accent-dark': look.onAccentDark,
		'accent-2-dark': a2.dark,
		...status,
	};
	return Object.keys( names ).map( ( slug ) => ( { slug, color: c[ slug ], name: names[ slug ] } ) );
};

const typography = ( look ) => {
	const f = look.fonts;
	const h1 = {};
	if ( f.h1LineHeight ) h1.lineHeight = f.h1LineHeight;
	if ( f.h1LetterSpacing ) h1.letterSpacing = f.h1LetterSpacing;
	return {
		settings: {
			typography: {
				fontFamilies: [ family( 'display', ...f.display ), family( 'body', ...f.body ), MONO ],
			},
		},
		styles: {
			elements: {
				heading: { typography: { fontWeight: f.heading } },
				button: { typography: { fontWeight: f.button } },
				...( Object.keys( h1 ).length ? { h1: { typography: h1 } } : {} ),
			},
		},
	};
};

const write = ( rel, data ) => {
	const file = path.join( root, rel );
	fs.mkdirSync( path.dirname( file ), { recursive: true } );
	fs.writeFileSync( file, JSON.stringify( { $schema: SCHEMA, version: 3, ...data }, null, '\t' ) + '\n' );
	console.log( 'wrote ' + rel );
};

// Colour palettes: one per look and accent, so a palette never mixes looks.
for ( const [ key, look ] of Object.entries( LOOKS ) ) {
	for ( const acc of look.accents ) {
		const accName = acc.replace( '-game', '' );
		write( `styles/colors/${ key }-${ accName }.json`, {
			title: `${ look.title }: ${ ACCENTS[ acc ].title }`,
			settings: { color: { palette: palette( look, acc ) } },
		} );
	}
}

// Font pairs.
for ( const [ key, look ] of Object.entries( LOOKS ) ) {
	write( `styles/typography/${ key }.json`, { title: look.fonts.title, ...typography( look ) } );
}

// Full looks (Utility is theme.json itself).
for ( const [ key, look ] of Object.entries( LOOKS ) ) {
	if ( key === 'utility' ) continue;
	const t = typography( look );
	const settings = {
		color: { palette: palette( look, look.accents[ 0 ] ) },
		shadow: {
			presets: [
				{ slug: 'card', name: 'Card', shadow: look.shadows.card },
				{ slug: 'raised', name: 'Raised', shadow: look.shadows.raised },
			],
		},
		typography: { ...t.settings.typography },
		custom: { ...look.custom, dark: look.dark },
	};
	if ( look.fontSizeH1 ) {
		// Font size presets replace the whole list, so copy it from theme.json.
		const base = JSON.parse( fs.readFileSync( path.join( root, 'theme.json' ), 'utf8' ) );
		settings.typography.fontSizes = base.settings.typography.fontSizes.map( ( s ) =>
			s.slug === 'xxx-large' ? { ...s, size: look.fontSizeH1 } : s
		);
	}
	write( `styles/${ key }.json`, { title: look.title, settings, styles: t.styles } );
}

module.exports = { LOOKS, ACCENTS };
