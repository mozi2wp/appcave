# Progress notes

## Current state
- Phase: 7 (Plugin "AppCave Kit") — built and checked in the browser 2026-11-28. First run: theme lint clean; plugin lint 6 errors / 16 warnings (formatting, a closure in add_action, *.asset.php file name) and 8 failing older tests (they expected the static download card) — all fixed 2026-11-28. Waiting for the user's second plugin lint, npm test, and the two git commits (theme repo, new plugin repo).
- Next task: if lint and tests are clean, commit Phase 7, then Phase 8.

## Decisions
- Theme name / slug / text domain: AppCave / appcave / appcave (decided 2026-11-27). Function and handle prefix: appcave_ / appcave-
- Plugin name / slug / text domain: AppCave Kit / appcave-kit / appcave-kit (decided 2026-11-27). Folder: D:\XAMPP\htdocs\dev\wp-content\plugins\appcave-kit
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
- Core Tabs block: in WP 7.1 the blocks are core/tabs > core/tab-list (buttons) + core/tab-panels > core/tab-panel (checked 2026-11-27 on the local site). It does NOT degrade on its own: the server renders every panel hidden and no aria-selected until the view script runs. Fixed in the theme (Phase 4 notes).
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

## Phase 2 notes (2026-11-27)
- Files: parts/header.html, header-simple.html, footer.html, footer-simple.html (each just loads a hidden PHP pattern from patterns/ so every string is translatable); templates/front-page, page, page-no-title, page-download, single, index, archive, search, 404; patterns/posts-loop.php and template-*.php; assets/css/frame.css; tests/frame.spec.js.
- Extra part: footer-simple (Download.dc.html has its own one-line footer). PLAN.md listed 3 parts; there are now 4.
- theme.json: templateParts (header, header-simple, footer, footer-simple) and customTemplates "Page without title" and "Download page".
- Every <main> has id="main". The theme prints its own skip link on wp_body_open (works without JavaScript, styled as the design's .skip) and removes core's JS skip link. frame.spec.js checks there is exactly one.
- Nav landmarks are labelled from the Navigation block's List View name (metadata.name) by a render_block filter: "Main", "Page sections", "Legal".
- Header: sticky, 86% base + blur(12px) backdrop, hairline border; sticks under the admin bar (and to the top below 600px, where the admin bar scrolls away).
- Mobile menu: core Navigation overlay, collapse point moved from 600px to 960px in CSS, restyled as the design's 280px dropdown panel (absolute, under the menu button) instead of full screen. Core keeps the focus trap, Escape and aria attributes. Differences from the design: the panel has its own close button (core markup), and the page does not scroll while the menu is open (core behaviour).
- "Download APK" is a Navigation Link with class appcave-nav-cta, shown only inside the open panel.
- Header links point to home_url('/#features') etc., so they work from any page. Download links point to home_url('/download/'): the demo assumes a page with the slug "download".
- App mark: Site Title block style "With app mark" draws the 36px accent tile and the demo mark in CSS; hidden when a Site Logo is set.
- Leading icons on buttons: extra classes appcave-icon-download and appcave-icon-back (CSS mask, follows text colour, back arrow flips in RTL).
- Block styles added early (needed by the header): Button "Small" and "Ghost small". A block can only have one style, so ghost + small is its own style. Phase 3 adds "Large" and should keep this pattern.
- Footer social links use core Social Icons (platform logos) styled as 44px outlined circles. The design used generic icons only as placeholders.
- Breadcrumb and the download layout are left for Phase 5; page-download.html is only the simple frame around post content for now.
- Not done: no screenshot comparison against the artboards yet, no manual keyboard pass, no editor check that every block in the patterns is valid (open each part in the Site Editor and look for "unexpected content" warnings).

- (Done in Phase 5) frame.spec.js no longer skips axe "page-has-heading-one" on the download page.

- Verification fixes (2026-11-27): menu button uses core's three-line "menu" icon as in the design; header buttons never wrap; below 480px "Back to overview" shows as a 44px arrow button (text kept as accessible name), which keeps the simple header from overflowing at 320px; the light/dark toggle is no longer hidden inside the editor; .distignore now excludes *.zip.
- Theme Check (2026-11-27) REQUIRED items, all for Phase 8: readme.txt missing, screenshot.png missing, phpcs.xml.dist and design.zip present in the dev folder (both excluded by .distignore, so the release zip is clean). WP_DEBUG was off during the check.

### Pattern cache (important for every later phase)
- WordPress caches the list of files in patterns/ per theme version. New pattern files are ignored until the Version in style.css changes, unless wp-config.php has define( 'WP_DEVELOPMENT_MODE', 'theme' ); (set on the local site 2026-11-27). Keep that line on the dev site; never ship it.
- frame.spec.js fails with "header pattern loaded" when this happens.

## Phase 3 notes (2026-11-27)
- Source: design/Main.dc.html, read in full. Theme version 0.3.0.
- Patterns (category "App Landing", slug appcave/…): hero-mockup, features, split, split-reversed, screenshots, icon-list, install-steps, compatibility, versions, safety, troubleshooting, faq, community, cta. Full page: landing-utility (category "App Landing: full pages"), built from wp:pattern references, offered as starter content for new pages.
- Section shell: Group, tagName section, align full, class appcave-section (+ style "Alt section" for the alternating background). Section ids match the design (top, features, how, restore, screens, why, install, compat, versions, safety, help, faq, community) so header and footer links work. Each section heading has an HTML anchor; a render_block filter puts aria-labelledby on the <section> from its first h1/h2.
- Block styles added: Button Large, Ghost large, Chip; Group Alt section, Numbered steps, Link card, Alert info/success/warning/error; Paragraph Eyebrow, Lede, Badge, Badge neutral/success/warning/error; List Check marks, Chips; Image Phone frame, Rounded media, Feature icon; Gallery Carousel; Details Accordion; Table App table. All four alert styles are registered now (install guide needs the warning one); Phase 4 only has to add the alerts pattern.
- Per-block CSS: assets/css/blocks/{button,columns,details,gallery,group,image,list,paragraph,table}.css via wp_enqueue_block_style, so each loads only with its block (and in the editor).
- Feature icons: assets/icons/*.svg (paths copied from the design). An Image block with the "Feature icon" style whose src is one of these files is swapped for inline SVG by a render_block filter, so it takes the accent colour. Any other image chosen in the editor shows as a normal image in the same tile.
- Phone mockups and screenshots: Image block "Phone frame" (hero) and Gallery "Carousel" (screens) with placeholder SVGs in assets/images/. The placeholders are neutral wireframes drawn with semi-transparent grey, so they read correctly in light and dark mode and with any accent. Site owners replace them with real screenshots.
- Carousel: no-JS fallback is a scroll-snapping row; the PHP filter wraps it in a region (aria-roledescription "carousel") and makes the track focusable. carousel.js adds play/pause, previous/next (in the section header row, as designed), dots, a polite status line for manual moves only, arrow keys, wrap at both ends, 4 s auto-advance that pauses on hover, focus and touch, and never starts with reduced motion.
- Copy button: Button block with tagName "button", style "Chip" and extra class appcave-copy. copy.js copies the <code> in the same .appcave-sha group without spaces, shows "Copied" for 2 s and announces "Checksum copied to clipboard". Hidden without JavaScript. Phase 5 can reuse it for the checksum display.
- Scripts load only when their block is on the page (render_block filters enqueue them).

### Deviations from the plan or design (and why)
- Split sections use Columns, not Media & Text: Media & Text puts the image first in the HTML when it is on the left, and the design keeps text first for reading order. Columns are turned into a CSS grid so they stack at 900px (split) and 960px (hero) as designed.
- Accordions use core Details blocks with an "Accordion" style, not the core Accordion block: Details is a 1:1 match for the design's native <details>, needs no JavaScript, and its saved markup is certain. Phase 7 schema can read the same blocks.
- Install steps are a Group grid with style "Numbered steps" (cards numbered by a CSS counter), not a List block: list items cannot hold an h3, and the design has an h3 per step. Screen readers hear the steps as h3 headings in order.
- Version history uses a core Table block ("App table" style) because the Main artboard shows a table. The caption is a figcaption moved above the table with CSS. The "Latest" badge and the hidden " version 2.4.1" link text are spans inside table cells.
- Hero file facts are four small Groups, not a <dl> (no core block outputs a definition list).
- Paragraph "Chip" from the plan became List "Chips", because the design's chips are list items.
- Placeholder screenshots are greyscale wireframes, not the design's accent-coloured drawn screens (an <img> cannot take the theme's colours). The accent glow behind the hero phone is kept.

### Fixes after the first test run
- Templates front-page, page, page-no-title and page-download: <main> now uses the default layout and post-content is the constrained, padded container. Before, post-content sat inside a padded constrained <main>, and WordPress turns off the full-width breakout for blocks nested two padded levels deep, so "Align: full" sections stopped 16/32px short of the edges. page.html wraps the title in its own constrained group. single.html is unchanged (posts do not use full-width sections).
- Table "App table" and the carousel track are position: relative, so absolutely positioned screen-reader text inside them is clipped by their scroll box.
- Hero text column: 24px gap set in columns.css; theme.json's zero paragraph margin removed the gap under the h1.
- carousel.js uses a ResizeObserver on the track to recount slides per view and dots.
- Carousel slides keep their <figure> role (axe rejects role="group" on figure) and are labelled "1 of 7: caption". The unused "slide" string was removed.

### How to run the Phase 3 checks
1. Settings > Reading: front page = a static page. Open that page in the editor, remove its content, open the inserter > Patterns > "App Landing: full pages" > "Landing page: Utility (Kitebox)", save.
2. In the editor, check that no block shows "This block contains unexpected or invalid content" (especially Table, Gallery, Details and the Copy button).
3. composer lint, then npm test (tests/landing.spec.js is new; frame.spec.js now checks the front page h1).
4. Compare tests/screenshots/landing-*.png with design/Main.dc.html at 320, 390, 768, 1024, 1280 and 1920px, light and dark.

### Size note for Phase 8
- Front-page theme CSS is now about 61 KB unminified (base, dark, frame and the block files), over the 40 KB budget in PLAN.md; carousel.js is about 10 KB, over the 8 KB JS budget with the toggle and copy scripts. Phase 8 should minify (or ship .min files) and re-measure.

## Phase 4 notes (2026-11-27)
- Source: design/Sections.dc.html, read in full. Theme version 0.4.0.
- Patterns (category "App Landing"): hero-headline (A), download-banner (B), app-info (C), stats (D), logos (E), tabs (F), video (G), reviews (H), changelog (I), newsletter (J), alerts (K). Demo page pattern: sections-extra, "All extra sections (A to K)" (category "App Landing: full pages").
- Test page on the local site: "Extra sections", slug extra-sections, template "Page without title", published (page ID 313). Content is the expanded patterns (real blocks). tests/sections.spec.js uses it; override with set SECTIONS_PAGE=/my-page/.
- Section ids: top (A), get-app (B), info (C), explore (F), video (G), reviews (H), changelog (I), updates (J), notices (K). Stats and logos have no id (none in the design). The banner has no heading, so it is named by the Group block's aria-label ("Download Kitebox").
- Block styles added: Tabs "Pill tabs"; Group "Timeline"; List "Changes (New, Improved, Fixed)", "Rating bars"; Image "App icon", "Video poster". Per-block CSS added: tabs.css, quote.css (enqueued with the other block files).
- Icons added to assets/icons: tag, package, phone, building, calendar, grid, coin, globe, code, cpu, app-mark. The App icon image style inlines theme icons like Feature icon (same render filter), in the on-accent colour; any other image fills the tile.
- New token: settings.custom.star (#B45309, dark #FBBF24), mapped in dark.css; used by stars and rating bars.
- Tabs: core Tabs block. functions.php registers server-side derived state for the core/tabs store (isActiveTab, tabIndexAttribute) with wp_interactivity_state closures on the `wp` hook, so the first tab is selected and only its panel visible in the HTML. WordPress lists them under derivedStateClosures, so the browser keeps core's own getters. Without JavaScript tabs.css hides the tab buttons and shows every panel stacked. Verified in the browser: server HTML correct, click selects, arrows/Home/End move focus with wrap, Enter selects.
- All 12 new patterns parse as valid blocks in the editor (checked with the editor's validator, 2026-11-27).
- Browser check (built-in browser, 2026-11-27): 1280px light and dark, 390px and 320px: no horizontal scroll, every link/button at least 44px tall, one h1, every section named.

### Deviations from the plan or design (and why)
- Tabs follow core behaviour: arrow keys move focus and Enter/Space selects (manual activation). The design selects on arrow keys. Both are valid WAI-ARIA patterns; keeping core avoids a custom script.
- Without JavaScript the tab buttons are hidden (they cannot work) and panels stack, each led by its h3.
- App information is Groups with label/value paragraphs, not a <dl> (no core block outputs one), as with the hero facts in Phase 3.
- Sample figures are bracketed ("[1M]+", "[4.6]", "Downloads [Your number]", "Based on [2,480] ratings") so nothing reads as real data (PLAN rule 6). Stars use whole stars (appcave-stars-1 to -5), as the design draws 4.6 as four stars. Rating bar lengths come from classes appcave-bar-0 to -100 in steps of 5.
- Stars are drawn over the paragraph text ("Average [4.6] out of 5 stars"), which stays the accessible name (font-size 0), instead of role="img" + aria-label (a Paragraph block cannot carry those).
- Video: the design's click-to-load poster is a script. The pattern ships an Image with the "Video poster" style (neutral dark poster, title in the caption) and says to replace it with a Video or Embed block; .appcave-video styles both. The poster is not a button and does nothing on click. The poster image cannot follow the accent colour.
- Newsletter: the theme cannot process forms (WordPress.org rules). The pattern has a dashed slot for the newsletter plugin's form block; email inputs, labels, submit buttons and aria-invalid inside .appcave-news__form get the design's styles. Connecting a service (user decision) is for Phase 7 or a form plugin.
- Alerts are static: no dismiss button (it needs a script; remove the block instead). Alert buttons are 44px ("Small"), not the design's 40px, to keep the 44px touch-target bar.
- Logo slots read "Logo 01" etc.; the design's hidden "Partner logo" prefix was dropped (one visible label is enough).
- Changelog timeline is a Group style, not a List style (list items cannot hold the h3 per release).
- Review cards are article Groups with a Quote block; initials avatar is a paragraph.

### Fixes to earlier phases found during Phase 4
- FAQ and troubleshooting lists (.appcave-acc-list) started 31px left of their heading from about 1200px wide (margin-inline-start: 0 put them at the section padding, not the content edge). Now the start margin is max(0px, (100% - content size) / 2). The timeline uses the same rule.
- Ghost large and Chip buttons got the primary button's accent shadow (base.css selector did not exclude them). Visible under "Previous versions" in the Phase 3 hero. Fixed.

### How to run the Phase 4 checks
1. The page "Extra sections" (/extra-sections/) must exist and be published (already done on the local site).
2. composer lint, then npm test (tests/sections.spec.js is new).
3. Compare tests/screenshots/sections-*.png with design/Sections.dc.html.

### Notes for Phase 8
- The Phase 1–3 icon and image SVGs each carry an embedded c2pa metadata block (about 8 KB per icon). Inline icons copy that into the page HTML. Strip the <metadata> element from those files before release. The Phase 4 icons are plain.

## Phase 5 notes (2026-11-27)
- Source: design/Download.dc.html, read in full. Theme version 0.5.0.
- Template page-download.html: simple header, core Breadcrumbs block (WP 7.0+) in its own constrained group (.appcave-crumbs), then post content, simple footer. Core Breadcrumbs prints the design's markup (nav > ol > li, "Home" link, aria-current="page" on the current page); its aria-label is "Breadcrumbs".
- Patterns (category "App Landing"): download-card (holds the page's h1), after-download, checksum, file-details, help-card. Full page: download-utility, "Download page: Utility (Kitebox)" (category "App Landing: full pages"), for use with the "Download page" template.
- Local site: the page "download" (ID 308, template "Download page") now holds <!-- wp:pattern {"slug":"appcave/download-utility"} /--> as its content (set 2026-11-27), so it follows the pattern files. tests/download.spec.js uses it; override with set DOWNLOAD_PAGE=/my-page/.
- Layout: Group grid .appcave-dl-layout, one column, then content + 360px sidebar from 1000px (gap 32px); the sidebar (Group tagName aside, aria-label "File details and help") is sticky at 92px below the admin bar. Each card is a <section> Group named by its heading through the existing aria-labelledby filter.
- Block styles added: Group "Panel" (20px radius, 24/32px padding, no hover; modifiers appcave-panel--raised and appcave-panel--compact), Group "Numbered steps (vertical)" (step-list); Button "Extra large (full width)" (xl); List "Links with arrows" (links); Table "Details list" (details). New file assets/css/blocks/breadcrumbs.css (loaded only with the Breadcrumbs block).
- Copy buttons reuse copy.js unchanged (scope = the .appcave-checksum group). Verified with a real click in the browser: label "Copied", live region announces "Checksum copied to clipboard", label returns after 2 s.
- Checked in the built-in browser (2026-11-27): 1280 light, 1024, 768 and 320 dark: no horizontal scroll, one h1, five named sections, sidebar 360px and sticky at 1024+, stacked below 1000px, no link or button under 40px tall. All six new patterns parse as valid blocks in the editor.
- frame.spec.js: the temporary skipHeadingOne on the download page is removed (the h1 now comes from the download card).

### Deviations from the plan or design (and why)
- No version picker and no simulated progress bar (PLAN: static download card; the plugin adds the picker in Phase 7). The card shows the latest version in a box drawn like the design's selected option, one full-width download link, and a link "See the version history" (home /#versions) for older versions.
- The download button links to a placeholder file address (home_url('/kitebox-2.4.1.apk')), which 404s until the site owner sets the real APK link in the editor.
- The checksum verifier form needs a script and is the plugin's job (PLAN). The static card explains how to compare with a hash-checker app and shows the official code with a copy button. The sidebar keeps its own SHA-256 and copy button, as in the design, so the code appears twice on the page.
- File details are a Table block (th scope="row" + td) instead of a <dl>: no core block outputs a definition list, and a table with row headers reads correctly in screen readers.
- Breadcrumb links are 44px tall (design 32px) to keep the touch-target bar; the top padding above and below was reduced by 6px so the spacing still matches.
- The warning note is the "Alert: warning" Group style with the class appcave-note for the design's smaller padding and radius. It has no role="note" (the Group block cannot set a role).
- The download button label is 17px with 20px side padding below 480px so it fits in two lines at 320px (design: 18px / 32px, which wraps to three).

### How to run the Phase 5 checks
1. The page "download" must use the "Download page" template and hold the download-utility pattern (already done on the local site).
2. composer lint, then npm test (tests/download.spec.js is new; frame.spec.js now runs the full axe check on the download page).
3. Compare tests/screenshots/download-*.png with design/Download.dc.html.

### Size note for Phase 8
- group.css is now about 35 KB unminified. It loads on every page with a Group block, so the download styles ride along on the landing page. Phase 8 should minify, and could split the download-only rules into their own file loaded with the Download page template.

## Phase 6 notes (2026-11-27)
- Sources: design/Game-Main, Game-Download, Social-Main, Social-Download (.dc.html), read in full. Theme version 0.6.0.

### How the presets work (deviation from PLAN.md)
- PLAN.md expected accent palettes in styles/colors/ to combine with any look. They cannot: in the Site Editor, choosing a colour palette replaces the whole palette (neutrals included) and drops the look's colours, and a colour palette may not carry settings.custom, so it could not carry dark values either.
- So: styles/game.json and styles/social.json are full looks (palette, dark neutrals, fonts, radii, weights, shadows, button feel, hero shapes). theme.json is the Utility look.
- styles/colors/ holds one palette per look and accent (12 files, "Utility: Teal", "Game: Violet"…): neutrals of that look + the accent. Each look offers the four accents of its own artboard tweak panel (Utility and Social: indigo, teal, rose, orange; Game: orange, violet, teal, red).
- Accent dark partners now live in the palette: new slugs accent-dark, on-accent-dark, accent-2-dark (dark.css maps accent → accent-dark etc.). So any palette carries its own dark mode, and a user who edits the accent in the Site Editor also sees its dark partner. The dark neutrals stay in settings.custom.dark (per look).
- styles/typography/ holds the three font pairs (Plus Jakarta Sans + Inter, Baloo 2 + Nunito, Outfit + DM Sans) with their heading and button weights.
- All variation files are generated by `npm run styles` (tools/build-styles.js) from one spec, so looks, palettes and font pairs cannot drift. Edit the spec, not the JSON.
- Look-specific values are tokens in settings.custom, each defaulting to today's Utility value: radius (panel, icon, iconLarge, featureIcon, featureIconSmall, mark), pageHeading (medium/wide h1 steps), siteTitle (size, weight, markSize), button (shadow, shadowActive, pressed, ghostBorder, large*), heroGlow (two decorative shapes behind the phone), cta.background, download (title sizes), fontWeight.eyebrow, look ("utility"/"game"/"social", readable as --wp--custom--look).
- The preload in <head> now follows the active look's "display" font (appcave_heading_font_url()) and is skipped while the font file is missing.

### Shared section builders
- inc/sections.php holds one function per section (appcave_pattern_hero, _features, _split, _screenshots, _icon_list, _install_steps, _versions, _accordion, _community, _cta, _app_info, _safety, _requirements, _download_card, _after_download, _checksum, _file_details, _help_card, appcave_download_layout). Pattern files only pass copy.
- The 19 Utility patterns were switched to the builders. Their rendered markup was diffed before and after (local harness with WordPress stubs): identical for all 19.
- New patterns: requirements (Game section 06), privacy (Social section 06), and full pages landing-game, landing-social, download-game, download-social (category "App Landing: full pages").
- 18 new icons in assets/icons (paths copied from the artboards): bolt, calendar-check, plus-circle, trophy, cloud-download, gamepad, age-rating, cart, wifi-off, vibrate, mic, image, message, person, contact, search-off, heart, help-chat.

### Local site
- Pages created 2026-11-27 (published): game-demo (319, "Page without title"), game-download (320, "Download page"), social-demo (321, "Page without title"), social-download (322, "Download page"), each holding the matching full-page pattern. tests/presets.spec.js uses them.
- Site Editor styles are back to empty (Utility) after the checks.

### Checks run (2026-11-27)
- `npm run contrast`: 552 checks over 24 combinations (3 looks × 4 palettes × light/dark), 0 failures. `--all` (every palette with every look's dark neutrals, 72 combinations): 0 failures.
- Browser, with each variation applied through the REST API: Game look gives Game colours in light and dark, Baloo 2 / 800, 16px buttons with the pressable ledge, 22px cards, 58/66px h1; Social gives Outfit / 600, pill buttons, 20px cards, round icons and mark, circle shapes behind the phone. No horizontal scroll at 1280 or 320px on the demo, download and Utility front pages. One h1 and every section named on all four new pages. All six new patterns and the refactored ones parse as valid blocks in the editor (887 blocks, 0 invalid).
- Not verified yet: fonts (the four new families are not installed, so they fall back to system fonts), `composer lint`, `npm test` (incl. new presets.spec.js), axe on the new pages, screenshot comparison with the artboards.

### Deviations from the design (and why)
- Accent values darkened slightly for 4.5:1 on the 14% accent tint (eyebrow numbers, badges): teal #0F766E → #0F7068, orange #C2410C → #AE3C0C (Utility, Game and Social), Game violet #7C3AED → #7937EA. Game's default accent is therefore #AE3C0C and Social's #0F7068. Dark values unchanged. accent-2 (decorative tints only) keeps the design values.
- Avatars (Social hero, invite note, CTA) are plain coloured circles drawn in CSS, without the design's initials, so screen readers do not read "AK RS MJ".
- The Game download banner is drawn in CSS (sky gradient, two clouds, three islands); same colours in light and dark, as in the design.
- Game and Social pages reuse the neutral placeholder screenshots and hero image; site owners replace them.
- Hero badge keeps the check icon in all looks (Game's artboard uses a star).
- Version picker and simulated progress are still left out of the download pages (plugin, Phase 7).
- Download counts ("5M+", "500K+") are "[Your number]" (PLAN rule 6).

### How to run the Phase 6 checks
1. Install and copy the new fonts: npm install, then npm run fonts. Commit the new folders in assets/fonts/.
2. composer lint, then npm run contrast, then npm test.
3. To see a look: Appearance > Editor > Styles > browse styles > Game (or Social), save; run npm test again (screenshots are named after the active look); compare tests/screenshots/game-*.png and social-*.png with the artboards. Set Styles back to Default afterwards.

### Notes for Phase 8
- The new icons are plain SVG; the older ones still carry the c2pa metadata noted in Phase 4.
- CSS size grows by about 6 KB (group.css Phase 6 block); the Phase 3/5 size notes still apply.

## Phase 7 notes (2026-11-28)
Plugin folder: D:\XAMPP\htdocs\dev\wp-content\plugins\appcave-kit (its own git repo, not inside the theme repo).

### What the plugin does
- One option (appcave_kit) holds the app, the versions and the links. Settings › AppCave Kit edits it. Versions are repeatable rows; one is marked latest (else the highest number wins).
- APK uploads: allowed for administrators only (filter appcave_kit_can_upload_apk). PHP reports APKs as ZIP or Java archives, so wp_check_filetype_and_ext accepts those types for .apk only. SHA-256 is computed on upload and stored with the file time (meta _appcave_kit_sha256), and the media picker fills size and SHA-256 at once. For an uploaded file, address, size and code always come from the file on save.
- Block Bindings source appcave-kit/app with 25 keys (data.php, appcave_kit_value_keys()). An empty value keeps the block's saved text.
- Blocks (render.php, no build step): download-card (radio picker + download button), version-list (table), checksum-verifier, app-info (details + SHA-256 + copy). One Interactivity store "appcave-kit" (assets/js/view.js) keeps them in step; the server renders the same derived state as closures, so nothing jumps when the script starts.
- JSON-LD in the footer: MobileApplication (front page and pages with the picker), FAQPage (Details blocks inside section#faq or a Group with class appcave-faq), BreadcrumbList (pages with the picker). With Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework or Slim SEO active, only MobileApplication is printed. Filters: appcave_kit_schema_types, appcave_kit_schema, appcave_kit_seo_plugin_active.
- Theme side (inc/sections.php): appcave_has_kit() checks function_exists( 'appcave_kit_is_ready' ) and at least one version. Then the versions, download card, checksum and file details builders print the plugin blocks, and hero facts, the hero SHA-256, app-info facts, the app-info button and the download h1 get bindings (appcave_fact_key() maps labels to keys). Without the plugin the patterns print what they printed before (checked with a local render: whitespace-only differences). Dismissible notice on Dashboard and Themes recommends the plugin (functions.php).

### Deviations from the plan or design (and why)
- The download button submits the picker form; includes/download.php redirects to the chosen file (302, noindex, only stored addresses). This works without JavaScript. Without JavaScript the selected option still highlights (CSS :has), but the button text stays on the latest version until the page reloads.
- The verifier also works without JavaScript: the form is a GET request and the server shows the same messages.
- Schema type MobileApplication (a SoftwareApplication type). No aggregateRating is printed because there are no real ratings; Google's rich result needs one, so the Rich Results Test will warn about it.
- Download page heading: one setting for all looks, default "Download [app name] for Android". The Game and Social demo pages therefore also say "Download Kitebox for Android" (one app per site).
- Changelog timeline (Extra I), compatibility and other copy that mentions version numbers stay static text.
- Pages that hold an already expanded copy of a pattern keep static text. Only pattern references, or patterns inserted after the plugin is set up, use the blocks.

### Bug found and fixed during the check
- The verifier field was cleared after each check: the Interactivity re-render put back the empty value attribute the server sent. Fixed by keeping the field's value in state (data-wp-bind--value="state.hash").

### Local site (2026-11-28)
- AppCave Kit activated by the user. Demo data entered: Kitebox, versions 2.4.1 (latest), 2.4.0, 2.3.2, with the demo SHA-256 codes and placeholder file addresses (http://localhost/dev/kitebox-x.y.z.apk, which do not exist).
- Front page (page 307, "Home") content set to <!-- wp:pattern {"slug":"appcave/landing-utility"} /--> so it uses the plugin. The earlier expanded content (about 57 KB) is in the page revisions.

### Checks run in the browser (2026-11-28)
- Settings save, version rows, latest marker.
- Download, Game download and Social download pages: picker with 3 versions, no PHP errors. Picking 2.4.0 updates the button, file details, SHA-256 and verifier text.
- Verifier: empty, invalid, wrong and right code (capitals and spaces) give the right messages; aria-invalid follows. No-JS GET: right and wrong codes.
- Copy button: copies, shows "Copied", announces "Checksum copied to clipboard".
- Download redirect: goes to the chosen version's file; an unknown version just shows the page.
- Front page: version table with 3 rows. Changing Requires to Android 9.0+ changed the hero, the download details and the schema at once (set back to 8.0+).
- JSON-LD: MobileApplication + BreadcrumbList on the download page, MobileApplication + FAQPage (6 questions) on the front page.
- Editor previews: all four blocks render through the block-renderer REST route.
- Game download in light and dark mode matches the design.
- Not run here: phpcs (the coding-standard tools are on the user's machine), Playwright, axe.

### Fixes after the first lint and test run (2026-11-28)
- Plugin lint: assignments aligned, settings assets moved from a closure to appcave_kit_admin_assets(), version-list badge no longer inline PHP, phpcs.xml.dist excludes *.asset.php from the file-name rule (WordPress's own naming).
- tests/download.spec.js and tests/presets.spec.js: with the plugin active they check the plugin's button, details and SHA-256 instead of the static ones, and accept the heading from the plugin settings. The theme's copy-button test skips itself (kit.spec.js covers the plugin's).
- tests/smoke.spec.js opened '/', which resolves to http://localhost/ (the XAMPP welcome page), so its "3 axe violations" were never about the theme. It now opens '' (the site) and requires zero violations. The front page checked logged out at 1280 and 390px: 0 violations.

### How to run the Phase 7 checks
1. Theme: composer lint
2. Plugin, from the theme folder: vendor\bin\phpcs --standard=..\..\plugins\appcave-kit\phpcs.xml.dist ..\..\plugins\appcave-kit
3. npm test (tests/kit.spec.js needs the plugin active with at least two versions; it skips itself otherwise).

### Notes for Phase 8
- Plugin readme.txt, screenshots and Plugin Check are still to do. Plugin URI and Author URI are placeholders.
- Plugin CSS is one file (assets/css/blocks.css, about 9 KB unminified), loaded only on pages with a plugin block.

## Open issues
- Newsletter: which service to connect (plugin phase or a form plugin) is still open; the theme pattern only provides the slot.
- Name availability: no theme or plugin called AppCave turned up in a web search (2026-11-27), but the WordPress.org directory could not be opened from this session. Check https://wordpress.org/themes/appcave/ by hand before Phase 8.
- `npm test` passes with Edge (2026-11-27, Phase 0 smoke test).
- Phase 1 verified 2026-11-27: fonts copied and loading, `composer lint` clean (phpcs.xml.dist array syntax updated), `npm test` 6/6, screenshots at 390/1280 in light and dark reviewed against Main.dc.html.
- Fixed after the screenshot review: removed the zero paragraph margins from theme.json (they cancelled block-gap spacing, so text touched headings); Buttons block gap set to 12px as in the design.
- Front page: Settings > Reading must use a static page. front-page.html renders post content, so "Your latest posts" on the front page shows the wrong thing.
- For Phase 3: the 3-column card grid in the design (.grid-3: 2 columns from 640px, 3 from 1024px) needs its own pattern layout; the fixture's auto-fill grid is only a stand-in.
- Theme URI and Author URI are placeholders (https://example.com/). Replace before Phase 8.
