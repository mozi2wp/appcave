# Progress notes

## Current state
- Phase: 1 (Tokens) — checks passed 2026-11-27 (npm run fonts, npm run contrast, composer lint, npm test 6/6). One spacing fix after review; re-run npm test, then commit to close Phase 1.
- Last completed task: Phase 1 files (theme.json, base.css, dark.css, theme-toggle.js, head script, font tooling, contrast script, tokens test)
- Next task: Phase 2 (Frame), after the Phase 1 commit.

## Decisions
- Theme name / slug / text domain: AppCave / appcave / appcave (decided 2026-11-27). Function and handle prefix: appcave_ / appcave-
- Plugin name / slug: NOT DECIDED (proposed: "AppCave Companion" / appcave-companion — waiting for user confirmation)
- Parent theme: none — standalone block theme, no GeneratePress (confirmed 2026-11-27, matches PLAN.md).
- Requires at least: WordPress 7.1 (decided 2026-11-27) → use core Tabs and core Accordion blocks.
- Theme folder: D:\XAMPP\htdocs\dev\wp-content\themes\appcave (renamed from gp-child, 2026-11-27).
- Local site: XAMPP at D:\XAMPP\htdocs\dev (assumed URL http://localhost/dev), used instead of wp-env/Docker from the runbook.
- Repo root: this folder (D:\XAMPP\htdocs\dev\wp-content\themes\appcave). Git initialised locally, no remote yet. The plugin will get its own folder under wp-content\plugins in Phase 7.
- Shell: Windows CMD only (no PowerShell). The runbook's PowerShell commands do not apply.

## Findings (checked 2026-11-27)
- Current WordPress: 7.1.5 (released 2026-11-18). Local XAMPP site confirmed on 7.1.5 (2026-11-27). 7.2 is in beta, planned for 2026-12-10.
- theme.json: version 3 is still the latest schema (introduced in 6.6).
- Style variation partials (styles/colors, styles/typography) and block section styles: WP 6.6+.
- Block Bindings API: WP 6.5+, editor UI and `block_bindings_supported_attributes_{$block_type}` filter improved in 6.9.
- Core Accordion block: WP 6.9+ → use it for FAQ, troubleshooting and version history instead of raw Details blocks.
- Core Tabs block: stable in WP 7.1+ (Tabs Menu, Tabs Menu Item, Tab Panels, Tab). Still to verify in Phase 4: does it degrade to stacked panels without JavaScript?
- Core Breadcrumbs block: WP 7.0+ → candidate for the download-page breadcrumb.
- Core Icon block: WP 7.0+, icon-set registration API in 7.1 → candidate for feature icons.
- WP 7.1 adds native hover/focus state styling in theme.json and responsive styles → may replace some custom CSS.
- Already installed on the local site: Theme Check and Plugin Check plugins. GeneratePress parent theme is also installed.

## Setup results (2026-11-27)
- Installed (from lock files): PHP_CodeSniffer 3.13.6, WordPress Coding Standards 3.4.1, PHPCompatibilityWP 2.1.8, @playwright/test 1.65.1, @axe-core/playwright 4.14.1 (axe-core 4.14.1).
- vendor\bin\phpcs.bat present.
- First `npm test` failed: `browserType.launch: spawn EPERM` on Playwright's bundled chrome-headless-shell.exe in %LOCALAPPDATA%\ms-playwright. Windows refused to start the downloaded browser (likely antivirus or Smart App Control). Fixed: playwright.config.js now uses the installed Microsoft Edge (channel "msedge"); set PW_CHANNEL= (empty) to go back to the bundled browser.

## Design findings
- design/ holds 7 artboards + canvas.json (copied from design.zip unchanged).
- Utility artboards (Main, Sections, Download) do not define --r-btn, --r-card, --h-weight or --btn-weight; radii and weights are hard-coded (mostly 999px buttons, 16px cards, 600 headings). Phase 1 must extract them into tokens.
- All artboards load Google Fonts remotely. The theme must self-host woff2 files (WordPress.org forbids remote assets):
  - Utility: Plus Jakarta Sans 600/700, Inter 400/500/600
  - Game: Baloo 2 600/700/800, Nunito 400/600/700/800
  - Social: Outfit 500/600/700, DM Sans 400/500/600

## Phase 1 notes (2026-11-27)
- Files: style.css (header only), theme.json, functions.php, assets/css/base.css, assets/css/dark.css, assets/js/theme-toggle.js, tools/copy-fonts.js, tools/contrast.js, tests/tokens.spec.js, tests/fixtures/tokens-test.html.
- templates/index.html and templates/page.html are TEMPORARY minimal templates so WordPress accepts the theme. Phase 2 replaces them.
- Layout: contentSize/wideSize 1136px + root padding var(--wp--custom--gutter) (16px, 32px from 768px) = the design's 1200px .wrap.
- Responsive steps live in base.css by redefining preset variables on html:root: h2 31→39px at 768; h1 39→49px at 768, 56px at 1280; spacing 70 72→96px at 768.
- Dark mode: dark.css maps every --wp--preset--color--* (and the two shadows, phone colour) to --wp--custom--dark--*. Style variations only need to change settings.custom.dark.
- Default mode comes from settings.custom.colorMode (Utility: auto), printed as data-theme on <html> by the language_attributes filter. Inline head script applies the saved choice (localStorage key appcave-color-mode) and adds class appcave-js.
- Toggle: Button block with style "Light/dark toggle" (is-style-theme-toggle) is rendered as a 44px icon button with sun/moon SVGs by a render_block filter; script loads only when one is on the page; hidden without JavaScript.
- Block styles registered so far: Button "Ghost", Button "Light/dark toggle", Group "Card". (Small, Large, Alt section, Alert, Eyebrow, etc. are Phase 3.)
- Fonts: npm packages @fontsource-variable/inter and @fontsource-variable/plus-jakarta-sans; `npm run fonts` copies latin + latin-ext variable woff2 files and OFL.txt into assets/fonts/<family>/. Those files are committed and shipped. Heading font (Plus Jakarta Sans latin) is preloaded.

### Deviations from the design (and why)
- Heading weight is 700, not 600: Main.dc.html sets no font-weight on h1–h3, so the browser default (bold = 700) applies. Corrects the earlier design finding above.
- Border colour #8A8F9C → #898E9B: the original is 2.998:1 on base, just under the 3:1 UI minimum. One step darker gives 3.04:1.
- Focus ring: the design also forces border-radius 6px on every focused element, which turns pill buttons square on focus. The theme keeps the 6px radius for links, summaries and [tabindex] only; buttons keep their own radius.

### Contrast results (npm run contrast)
- Utility look, its own accent (indigo), light and dark: 42 checks, 0 failures.
- `npm run contrast -- --design-accents` (all four design accents): teal and orange fail in light mode for accent-coloured text on the 14% accent tint (badges, eyebrow numbers): teal 4.19, orange 3.94 / 4.21 (needs 4.5). Phase 6 must fix this when it adds styles/colors: suggested light values teal #0F7068 (4.51), orange #AE3C0C (4.57), or a lighter tint. This also affects the Game look, whose default accent is #C2410C.
- "success on surface-2" is not checked: it only appears in the decorative (aria-hidden) phone mockup, where it is 4.42:1.

## Open issues
- User to confirm the plugin name and slug.
- Name availability: no theme or plugin called AppCave turned up in a web search (2026-11-27), but the WordPress.org directory could not be opened from this session. Check https://wordpress.org/themes/appcave/ by hand before Phase 8.
- `npm test` passes with Edge (2026-11-27, Phase 0 smoke test).
- Phase 1 verified 2026-11-27: fonts copied and loading, `composer lint` clean (phpcs.xml.dist array syntax updated), `npm test` 6/6, screenshots at 390/1280 in light and dark reviewed against Main.dc.html.
- Fixed after the screenshot review: removed the zero paragraph margins from theme.json (they cancelled block-gap spacing, so text touched headings); Buttons block gap set to 12px as in the design.
- For Phase 3: the 3-column card grid in the design (.grid-3: 2 columns from 640px, 3 from 1024px) needs its own pattern layout; the fixture's auto-fill grid is only a stand-in.
- Theme URI and Author URI are placeholders (https://example.com/). Replace before Phase 8.
