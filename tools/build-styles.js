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
	'accent-3': 'Accent 3',
	'accent-3-dark': 'Accent 3 (dark mode)',
	// Dark neutrals in the palette: only looks whose palettes change the dark
	// neutrals too (Hub). dark.css falls back to settings.custom.dark without them.
	'base-dark': 'Base (dark mode)',
	'surface-dark': 'Surface (dark mode)',
	'surface-2-dark': 'Surface 2 (dark mode)',
	'contrast-dark': 'Contrast (dark mode)',
	'muted-dark': 'Muted (dark mode)',
	'border-dark': 'Border (dark mode)',
	'hairline-dark': 'Hairline (dark mode)',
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

// variant: "wght" for variable files, or a weight such as "400" for static ones.
const family = ( slug, name, id, weights, variant = 'wght', stack = STACK ) => ( {
	slug,
	name,
	fontFamily: `"${ name }", ${ stack }`,
	fontFace: [ [ 'latin', LATIN ], [ 'latin-ext', LATIN_EXT ] ].map( ( [ subset, range ] ) => ( {
		fontFamily: name,
		fontStyle: 'normal',
		fontWeight: weights,
		fontDisplay: 'swap',
		src: [ `file:./assets/fonts/${ id }/${ id }-${ subset }-${ variant }-normal.woff2` ],
		unicodeRange: range,
	} ) ),
} );
const MONO_STACK = 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace';
const MONO = { slug: 'mono', name: 'Monospace', fontFamily: MONO_STACK };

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

	// Hub: game hub / affiliate site ("Sunset Wire"), design/Hub-*.dc.html.
	// Each palette changes the neutrals too, in both modes, so the presets carry
	// their own light and dark neutrals and three accents. Dark values are the
	// artboards' (border is new, see NOTES.md H1); light values are designed in H1.
	hub: {
		title: 'Hub',
		presets: {
			sunset: {
				title: 'Sunset',
				light: { base: '#FFF5F8', surface: '#FFFFFF', 'surface-2': '#F8E8F0', contrast: '#0E0B1F', muted: '#5F5577', border: '#9787A4', hairline: '#EEDCE6' },
				dark: { base: '#0E0B1F', surface: '#18132D', 'surface-2': '#241C42', contrast: '#FFF5F8', muted: '#C9BEDD', border: '#726790', hairline: '#3A2F5E' },
				accent: { light: '#C00050', dark: '#FF4D97' },
				accent2: { light: '#9F4D00', dark: '#FFA34D' },
				accent3: { light: '#0D7068', dark: '#2EE6D6' },
				onAccentDark: '#1A0612',
			},
			nightcity: {
				title: 'Night City',
				light: { base: '#F2F7FA', surface: '#FFFFFF', 'surface-2': '#E3EAF1', contrast: '#0A0D12', muted: '#4F5D6C', border: '#7E8CA0', hairline: '#D5DEE8' },
				dark: { base: '#0A0D12', surface: '#121821', 'surface-2': '#1B2431', contrast: '#F2F7FA', muted: '#A9B6C4', border: '#616E7E', hairline: '#2C3A4C' },
				accent: { light: '#6F6606', dark: '#F5E642' },
				accent2: { light: '#006C80', dark: '#36E0FF' },
				accent3: { light: '#BF002E', dark: '#FF6B8F' },
				onAccentDark: '#0A0D12',
			},
			frontier: {
				title: 'Frontier',
				light: { base: '#F8EFE4', surface: '#FFFFFF', 'surface-2': '#EFE3D3', contrast: '#17110C', muted: '#6B5640', border: '#9C856A', hairline: '#E3D3BF' },
				dark: { base: '#17110C', surface: '#221912', 'surface-2': '#2E2219', contrast: '#F8EFE4', muted: '#CDBBA6', border: '#7D6B59', hairline: '#4A3828' },
				accent: { light: '#885311', dark: '#E8A24A' },
				accent2: { light: '#A63D11', dark: '#EE8458' },
				accent3: { light: '#496936', dark: '#A9C995' },
				onAccentDark: '#1A0F05',
			},
		},
		dark: {
			// Fallback dark neutrals (Sunset); each Hub palette carries its own.
			base: '#0E0B1F', surface: '#18132D', 'surface-2': '#241C42', contrast: '#FFF5F8', muted: '#C9BEDD', border: '#726790', hairline: '#3A2F5E',
			success: '#4ADE80', warning: '#FBBF24', error: '#F87171', 'success-bg': '#12291B', 'warning-bg': '#2B2210', 'error-bg': '#2E1517',
			phone: '#000000', star: '#FBBF24',
			'shadow-card': 'none',
			'shadow-raised': 'none',
		},
		// Flat cards: the artboards use a 1px line and no shadow.
		shadows: { card: 'none', raised: 'none' },
		fonts: {
			title: 'Anton and Inter',
			display: [ 'Anton', 'anton', '400', '400', 'Impact, "Arial Narrow Bold", sans-serif' ],
			body: [ 'Inter', 'inter', '100 900' ],
			mono: [ 'JetBrains Mono', 'jetbrains-mono', '100 800', 'wght', MONO_STACK ],
			heading: '400',
			button: '700',
			headingExtra: { textTransform: 'uppercase', letterSpacing: '0.01em', lineHeight: '0.95' },
			h1LetterSpacing: '0.01em',
		},
		fontSizes: { 'xx-large': 'clamp(40px, 5vw, 60px)', 'xxx-large': 'clamp(52px, 7vw, 92px)' },
		buttonFontSize: '15px',
		custom: {
			look: 'hub',
			colorMode: 'dark',
			fontWeight: { heading: '400', button: '700', eyebrow: '600' },
			radius: { button: '12px', card: '18px', panel: '18px', media: '28px', cta: '18px', icon: '12px', iconLarge: '14px', featureIcon: '12px', featureIconSmall: '10px', mark: '999px' },
			// The artboards size h1 and h2 fluidly; the steps in base.css reuse the same clamp().
			pageHeading: { medium: 'clamp(52px, 7vw, 92px)', wide: 'clamp(52px, 7vw, 92px)' },
			sectionHeading: { medium: 'clamp(40px, 5vw, 60px)', wide: 'clamp(40px, 5vw, 60px)' },
			siteTitle: { size: '24px', weight: '400', markSize: '34px' },
			eyebrow: { fontFamily: 'var(--wp--preset--font-family--mono)', size: '12px', letterSpacing: '0.14em', color: 'var(--wp--preset--color--accent-2)' },
			button: {
				shadow: 'none',
				shadowActive: 'none',
				pressed: 'none',
				ghostBorder: '2px',
				largeHeight: '56px',
				largePadding: '28px',
				largeSize: '17px',
			},
			heroGlow: { oneBackground: 'transparent', oneWidth: '0px', oneHeight: '0px' },
			// Big figures set in the display face outside headings (Hub sections, hub.css).
			displayCase: 'uppercase',
		},
	},
};

// ── Builders ────────────────────────────────────────────────────
const palette = ( look, accentKey ) => {
	let c;
	if ( look.presets ) {
		const p = look.presets[ accentKey ];
		c = {
			...p.light,
			accent: p.accent.light,
			'on-accent': '#FFFFFF',
			'accent-2': p.accent2.light,
			'accent-3': p.accent3.light,
			'accent-dark': p.accent.dark,
			'on-accent-dark': p.onAccentDark,
			'accent-2-dark': p.accent2.dark,
			'accent-3-dark': p.accent3.dark,
			...Object.fromEntries( Object.entries( p.dark ).map( ( [ k, v ] ) => [ `${ k }-dark`, v ] ) ),
			...status,
		};
	} else {
		const a = ACCENTS[ accentKey ];
		const a2 = look.accent2 || { light: a.light, dark: a.dark };
		c = {
			...look.light,
			accent: a.light,
			'on-accent': '#FFFFFF',
			'accent-2': a2.light,
			'accent-3': a.light, // only the Hub look has a third accent
			'accent-dark': a.dark,
			'on-accent-dark': look.onAccentDark,
			'accent-2-dark': a2.dark,
			'accent-3-dark': a.dark,
			...status,
		};
	}
	return Object.keys( names )
		.filter( ( slug ) => c[ slug ] )
		.map( ( slug ) => ( { slug, color: c[ slug ], name: names[ slug ] } ) );
};

const typography = ( look ) => {
	const f = look.fonts;
	// Every font pair sets the heading case, tracking and leading in full, so
	// switching from Anton (uppercase) to another pair does not keep the caps.
	const headingDefaults = { textTransform: 'none', letterSpacing: '-0.01em', lineHeight: 'var(--wp--custom--line-height--heading)' };
	const h1 = { letterSpacing: f.h1LetterSpacing || '-0.02em' };
	if ( f.h1LineHeight ) h1.lineHeight = f.h1LineHeight;
	return {
		settings: {
			typography: {
				fontFamilies: [ family( 'display', ...f.display ), family( 'body', ...f.body ), f.mono ? family( 'mono', ...f.mono ) : MONO ],
			},
		},
		styles: {
			elements: {
				heading: { typography: { fontWeight: f.heading, ...headingDefaults, ...( f.headingExtra || {} ) } },
				button: { typography: { fontWeight: f.button } },
				h1: { typography: h1 },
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
const accentKeys = ( look ) => ( look.presets ? Object.keys( look.presets ) : look.accents );
const accentTitle = ( look, acc ) => ( look.presets ? look.presets[ acc ].title : ACCENTS[ acc ].title );
for ( const [ key, look ] of Object.entries( LOOKS ) ) {
	for ( const acc of accentKeys( look ) ) {
		const accName = acc.replace( '-game', '' );
		write( `styles/colors/${ key }-${ accName }.json`, {
			title: `${ look.title }: ${ accentTitle( look, acc ) }`,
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
		color: { palette: palette( look, accentKeys( look )[ 0 ] ) },
		shadow: {
			presets: [
				{ slug: 'card', name: 'Card', shadow: look.shadows.card },
				{ slug: 'raised', name: 'Raised', shadow: look.shadows.raised },
			],
		},
		typography: { ...t.settings.typography },
		custom: { ...look.custom, dark: look.dark },
	};
	const sizes = look.fontSizes || ( look.fontSizeH1 ? { 'xxx-large': look.fontSizeH1 } : null );
	if ( sizes ) {
		// Font size presets replace the whole list, so copy it from theme.json.
		const base = JSON.parse( fs.readFileSync( path.join( root, 'theme.json' ), 'utf8' ) );
		settings.typography.fontSizes = base.settings.typography.fontSizes.map( ( s ) =>
			sizes[ s.slug ] ? { ...s, size: sizes[ s.slug ] } : s
		);
	}
	const styles = t.styles;
	if ( look.buttonFontSize ) {
		styles.elements.button.typography.fontSize = look.buttonFontSize;
	}
	write( `styles/${ key }.json`, { title: look.title, settings, styles } );
}

module.exports = { LOOKS, ACCENTS };
