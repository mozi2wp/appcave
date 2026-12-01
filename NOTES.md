# Progress notes

## Current state
- 2026-12-02: AppCave Kit GitHub README.md added to the plugin repo (badges, features, screenshots, blocks, binding keys, filters). Images come from the new tests/kit-shots.spec.js (`npm run kit-shots`, only runs when named; WP_USER/WP_PASS env vars for the settings shot) and go to plugins/appcave-kit/.github/screenshots/; ".github" added to the plugin .distignore. Note: the plugin prints MobileApplication schema, not SoftwareApplication.
- 2026-12-01 (later): first test:hub after the rename: 22/30. All 8 failures are 404s on games-like-open-city-6/ and blog/open-city-6-full-map-guide-every-region-test/ (local page/post slugs not renamed yet), not theme bugs. Store copy SEO pass: readme.txt short description and intro, the outdated "real game" trademark paragraph rewritten, style.css Description, subject tag "entertainment" added; new GitHub README.md (left out of the zip via .distignore). Black-hat SEO for GitHub declined.
- 2026-12-01: Hub demo de-branded for WordPress.org review: "GTA VI" → "Open City 6" (slug /games-like-open-city-6/), Rockstar → made-up studio "Northline Studios" (Northline Store), Rockstar/Take-Two disclaimers now say "the game’s developer or publisher", all other real game names in the similar-games list and PC history replaced with made-up ones. Platform and store names (PC, PS5, Xbox, Steam, Epic) kept. Files: 19 Hub patterns, inc/hub.php, tests/hub.spec.js, languages/appcave.pot. design/ left unchanged (reference only, not shipped). Local test pages still hold the old copy: re-insert the Hub patterns and change the page slug games-like-gta-vi → games-like-open-city-6 (and the guide post slug) before npm run test:hub; rebuild the zip.
- Phase: H5 (Hub hardening) BUILT 2026-12-01 by Claude: Hub Playwright tests, contrast pair, touch-target fix, version 1.1.0, readme, .pot; browser-checked (axe on all Hub pages, 3 palettes x light/dark). First test:hub run: 27/30, the 3 guide failures fixed (comment checkbox size, Gravatar allowed). Waiting for the user's re-run: npm run test:hub (Styles on Hub), composer lint, npm test, npm run screenshot, npm run zip, commit and push. See "How to finish H5".
- Theme release is 1.1.0 (user decision 2026-11-28). AppCave Kit stays 1.0.0: it was never published, and its only change since the 1.0.0 zip is the badge colour (H2).
- Before submitting (user, manual): optional site title "Kitebox" + new screenshot + npm run zip; Lighthouse, Rich Results Test, theme unit test data, Arabic RTL; name check on wordpress.org; find the source of the extra JSON-LD/meta description on the local site.

## Decisions
- Theme name / slug / text domain: AppCave / appcave / appcave (decided 2026-11-27). Function and handle prefix: appcave_ / appcave-
- Plugin name / slug / text domain: AppCave Kit / appcave-kit / appcave-kit (decided 2026-11-27). Folder: D:\XAMPP\htdocs\dev\wp-content\plugins\appcave-kit
- WordPress.org username (readme Contributors): mozi2wp (2026-11-28). Theme URI / Author URI / Plugin URI: left out for 1.0.0 (2026-11-28).
- Parent theme: none — standalone block theme, no GeneratePress (confirmed 2026-11-27, matches PLAN.md).
- Requires at least: WordPress 7.1 (decided 2026-11-27) → use core Tabs and core Accordion blocks.
- Theme folder: D:\XAMPP\htdocs\dev\wp-content\themes\appcave (renamed from gp-child, 2026-11-27).
- Local site: XAMPP at D:\XAMPP\htdocs\dev (assumed URL http://localhost/dev), used instead of wp-env/Docker from the runbook.
- Repo root: this folder (D:\XAMPP\htdocs\dev\wp-content\themes\appcave). Git initialised locally, no remote yet. The plugin will get its own folder under wp-content\plugins in Phase 7.
- Shell: Windows CMD only (no PowerShell). The runbook's PowerShell commands do not apply.
- Fourth look "Hub" (game hub / affiliate site, design "Sunset Wire") added before the first submission; ships in 1.1.0 (user, 2026-11-28).
- Hub demo copy uses a made-up game, "Open City 6" by "Northline Studios", with made-up similar games; platform and store names stay real (user, 2026-12-01, for WordPress.org approval; replaces the 2026-11-28 choice to keep "GTA VI").
- Hub gets light values too, so light/dark/auto and the header toggle work as in the other looks (user, 2026-11-28). The Hub artboards are dark only; light values are designed in H1.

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

## Phase 8 notes (2026-11-28)
Theme 1.0.0, plugin 1.0.0. Done in a chat session without a shell on the user's computer, so PHPCS, Playwright, Theme Check and Plugin Check were not run here (PHP syntax of every file was checked with php -l).

### Requirements checked (2026-11-28)
- Theme review requirements (make.wordpress.org/themes/handbook/review/required/): readme.txt with Contributors (one username), Requires at least, Tested up to, Requires PHP, License, License URI; short description up to 150 characters; a Resources list with licence, copyright and source of every bundled file, in one file; screenshot.png at most 1200 x 900 and 4:3, not an advert; prefixes of at least four letters; no custom post types, blocks, MIME types or shortcodes in the theme; dismissible admin notices; no remote assets (Google Fonts excepted); minified files must ship with their sources; no hidden files, zips or .git in the zip. Theme URI and Author URI are optional and must point to the theme or author.
- Plugin guidelines (developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/, last modified 2026-03-11): 18 guidelines. Nothing about APK or file hosting specifically; relevant are #2 (developer responsible for contents), #7 (no tracking without consent), #8 (no third-party executable code, no CDNs except fonts), #11 (notices limited and dismissible), #12 (at most 5 readme tags), #17 (slug must not start with another product's term). Readme: "Tested up to" is the major version only; Stable tag must match the plugin version.
- No rule found against a plugin that lets administrators upload APK files. Both readmes say that site owners are responsible for the files they host (PLAN.md asked for this).

### What changed
- style.css and appcave-kit.php: version 1.0.0; Theme URI, Author URI and Plugin URI removed (were example.com placeholders; user's choice 2026-11-28). Tag rtl-language-support added.
- readme.txt (theme): description, AppCave Kit note, hosted-files note, privacy (only localStorage "appcave-color-mode"), installation, FAQ, changelog, Resources (six OFL fonts with copyright lines from their OFL.txt; icons credited to Lucide ISC / Feather MIT because several icon paths match Lucide; own images GPL). Contributors: mozi2wp.
- readme.txt (plugin): 5 tags, Stable tag 1.0.0, description, hosted-files and privacy sections, FAQ (filters, no aggregateRating), screenshots list (the images go in the SVN assets folder after approval, not in the zip).
- uninstall.php (plugin): deletes the appcave_kit option and the _appcave_kit_sha256 meta; uploaded files stay.
- Plugin: removed load_plugin_textdomain() (WordPress.org language packs load on their own since 4.6; Plugin Check flags the call). editor.asset.php version 1.0.0.
- SVG metadata: the embedded c2pa block is stripped from all 59 icons and images (489 KB -> 31 KB). All 59 had it, not only the Phase 1-3 ones.
- Minified assets: tools/minify.js (`npm run minify`, no dependencies) writes .min.css / .min.js next to every file in assets/css, assets/css/blocks and assets/js. functions.php appcave_asset() loads the .min file unless SCRIPT_DEBUG is on. Checked here: every .min.css gives the same CSSOM as its source in Chromium (whitespace-normalised), every .min.js the same tokens and AST (espree). Run `npm run minify` after every CSS or JS change; `npm run zip` refuses out-of-date .min files.
- group.css split in three: group.css (landing sections + Phase 6 landing pieces), group-extra.css (sections A-K), download.css (download page + Phase 6 download banner). appcave_enqueue_section_styles() (render_block filter) enqueues the last two only when a block carries one of their class names (or an AppCave Kit block is on the page). Both depend on appcave-block-group, so they print after it as before. All three are in add_editor_style(). Checked: the rules are unchanged (35,808 characters before, 35,806 after, the difference is two blank lines); the class-name trigger tested with a PHP harness.
- Translation templates: languages/appcave.pot (792 strings) and ..\..\plugins\appcave-kit\languages\appcave-kit.pot (150), written by tools/make-pot.php (no WP-CLI needed; covers PHP calls with translators comments, wp.i18n calls in JS, pattern titles and descriptions, theme.json part and template titles, style variation titles, block.json). `npm run pot` rebuilds both.
- tools/build-zip.js (`npm run zip`): builds dist\appcave.1.0.0.zip and dist\appcave-kit.1.0.0.zip from .distignore, refuses hidden files, zips, OS junk, XML other than phpcs.xml, mixed line endings, a missing readme.txt or screenshot.png, a screenshot that is not 4:3 up to 1200x900, and out-of-date .min files. Tested here on copies: both zips valid, top level holds only shipped files.
- .distignore: theme also leaves out lint.txt, dist, .claude, .vscode, .DS_Store; plugin also dist, .claude, .vscode, *.md. .gitignore: dist/.
- tests/hardening.spec.js: on all seven demo pages: axe with wcag2a/2aa/21a/21aa/22aa + best-practice tags in light and dark; no horizontal scroll at 320/390/768/1024/1280/1920; title, one h1, heading outline, img alt + width + height, no vague link text, no theme meta description, controls at least 44px tall (24px wide), no request to another host, RTL (dir="rtl") without horizontal scroll (+ screenshots rtl-front-*.png, rtl-download-*.png). Also: skip link is the first Tab stop with a 3px ring and moves to #main; reduced motion keeps the carousel still; size report of theme CSS and JS on the front page (printed, not asserted).
- tests/screenshot.spec.js (`npm run screenshot`): writes screenshot.png, 1200 x 900, front page, Utility look, light mode. playwright.config.js skips it in a plain `npm test`.

### Fixes after the first Phase 8 run (2026-11-28)
User's run: theme lint 2 errors, plugin lint clean, npm test 75 passed, 7 failed (all in "structure, SEO basics and touch targets"), 1 skipped. Size report: theme CSS 88.5 KB incl. 18.9 KB inline, JS 14.7 KB, all unminified files (see below).
- Lint: two doc comments started with a lower-case word (functions.php appcave_enqueue_section_styles, tools/make-pot.php usage line). Reworded.
- Theme images had no width and height (WordPress adds them only for Media Library images). New render filter appcave_theme_image_size() adds the SVG's own width and height to Image blocks that show a theme file from assets/images or assets/icons, at render time, so the saved blocks stay valid. WordPress then also sets fetchpriority/lazy loading on them.
- Copy buttons were 40px tall (design value). Chip buttons (theme is-style-chip and the plugin's appcave-kit-chip) are now at least 44px, the touch-target bar.
- The extra-sections page prints a meta description built from its text. It is not from the theme or AppCave Kit (no such output in either); WordPress or another active plugin adds it on pages with expanded content. The test now checks that the theme's own files print none.
- The size report listed .css/.js, not .min files: the theme was still loading the sources. Most likely SCRIPT_DEBUG is true in wp-config.php on the local site (appcave_asset() then loads the sources on purpose). Re-measure with SCRIPT_DEBUG off.

- Second run (2026-11-28): lint clean, 78 passed, 4 failed (touch targets only). Carousel dots were 32 x 32px and footer menu links 36px tall (design values; both pass WCAG 2.5.8 at 24px, but not the plan's 44px bar). Dots are now 36 x 44px hit areas with no gap (same 36px pitch, same row width, visible dot unchanged); footer links are 44px tall (the footer columns grow by 8px per link).
- Size report still showed the unminified files: SCRIPT_DEBUG is probably still true in wp-config.php.

### Checks run by Claude in the browser (2026-11-28)
- Theme Check (AppCave, dev folder, WP_DEBUG off): REQUIRED only for phpcs.xml.dist and the zip files (design.zip, dist zips); WARNINGs only for tests/screenshots/*.png sizes and fwrite/file_put_contents in tools/make-pot.php. All of these are in .distignore, so none is in the release zip. No other findings; screenshot.png read as 1200x900.
- Plugin Check 2.1.0 (AppCave Kit, all categories, errors + warnings, AI off): errors only for .distignore, .gitignore (hidden files) and phpcs.xml.dist, all left out of the zip. "Checks run successfully" with no other errors or warnings. Five admin-ajax calls during the run returned 400 "0" (background requests); the final check response was clean. Plugin Check was switched on for the run and off again afterwards.
- Front page assets with the .min files (fetched directly, because SCRIPT_DEBUG still loads the sources): linked theme CSS 48.7 KB + inline block CSS 19.0 KB (unminified sources, about 15 KB minified) = about 63 KB; JS 11.2 KB. download.css no longer loads on the front page (it was enqueued for every AppCave Kit block; now only the download card's own classes load it).
- JSON-LD: AppCave Kit's graph (MobileApplication + FAQPage, 6 questions) is valid JSON. The page also has a second graph in <head> (Person, WebSite, WebPage) that comes from neither the theme nor AppCave Kit; it contains "sameAs":["https://Array"], a bug in whatever prints it (probably the same source as the meta description). Worth finding before going live; it is not part of the release.
- Name check: wordpress.org could not be opened from this session (the browser pane needs your approval for that site); a web search found no theme or plugin called AppCave. Still check by hand.

### Size budget decided (2026-11-28)
- The user left it to Claude: option A. The budget is read as compressed transfer size. Front page: CSS about 63 KB minified (about 13-15 KB gzipped), JS 11.2 KB minified (about 4 KB gzipped); both within 40 KB / 8 KB compressed. No further splitting for 1.0.0; the list/paragraph/image split by look stays an idea for a later release.

### SVG provenance records (important for later edits)
- SVG files that Claude writes into the theme folder through the desktop connection come back with an embedded C2PA provenance record (<metadata><c2pa:manifest>…, about 8 KB each). Stripping them on disk does not stick: the write adds the record again. That is also why every icon had one.
- So the record is removed where it matters instead: tools/build-zip.js leaves <metadata> out of every SVG in the zip, and appcave_icon_svg() leaves it out when an icon is printed inline. The files on disk keep it. Checked: a zip built from the files as they are on disk has 0 SVGs with c2pa and every SVG parses.
- npm run zip from the user's CMD failed on 2026-11-28 10:3x (error text not captured); the zips in dist\ were then built by Claude with the same script from the same files.

### RTL
- CSS already uses logical properties throughout; the only physical left/right values are the decorative clouds in the Game download banner. Arrows that point a direction (back button, link-card arrow, carousel buttons, rating bars, link lists, stars) are flipped under [dir="rtl"]; carousel.js handles RTL scrolling and arrow keys. hardening.spec.js checks layout with dir="rtl"; a real check with an RTL site language (Settings > General > Site Language: العربية or עברית) is still to do by hand, because it also loads core's RTL styles.

### Size budget (open decision)
- Front page after minifying (estimate from file sizes): theme CSS about 65 KB (was about 107 KB unminified), JS about 11 KB (toggle 1.2 + carousel 7.9 + copy 2.1). Budgets are 40 KB and 8 KB uncompressed, so both are still missed. Gzipped, the CSS is roughly 12-15 KB. Options: (a) accept and restate the budget as compressed size, (b) a further pass that splits list.css, paragraph.css and image.css by look and section the way group.css is now split, and trims carousel.js. hardening.spec.js prints the real numbers.

### How to run the Phase 8 checks (CMD, from the theme folder)
1. cd /d D:\XAMPP\htdocs\dev\wp-content\themes\appcave
2. composer lint
3. vendor\bin\phpcs --standard=..\..\plugins\appcave-kit\phpcs.xml.dist ..\..\plugins\appcave-kit
4. npm run minify   (already run in this session; repeat after any CSS/JS change)
5. npm test   (needs the seven demo pages, AppCave Kit active, Styles at Default)
6. npm run screenshot   (writes screenshot.png; open it and check it looks right)
7. In WP admin: Tools > Theme Check (AppCave) and Tools > Plugin Check (AppCave Kit). Turn on WP_DEBUG first. Expect: none of the earlier REQUIRED items (readme.txt, screenshot.png) remain.
8. Lighthouse in Edge DevTools (mobile, logged out, http://localhost/dev/): Performance 95+, SEO 100, LCP < 2.0 s, CLS < 0.05, TBT < 100 ms. XAMPP is not a production server; note the numbers.
9. Rich Results Test: paste the page HTML (View source of /dev/ and /dev/download/) into https://search.google.com/test/rich-results (Code tab). Expect a warning about the missing rating only.
10. Theme unit test data: Tools > Import > WordPress, file from https://github.com/WordPress/theme-test-data (themeunittestdata.wordpress.xml), on a copy of the site or a fresh one; look at posts, archives, search and 404.
11. RTL by hand: Settings > General > Site Language: Arabic, look at the front and download pages at 390 and 1280px, switch back.
12. npm run zip   (writes dist\appcave.1.0.0.zip and dist\appcave-kit.1.0.0.zip)
13. Commit both repos (commands in the chat reply).

## Hub look notes (H0, 2026-11-28)
Source canvas: https://claude.ai/artifact/JTXvQxYjrtKBChwz5XD43t ("GTA VI Hub"). Copied into design/ with links renamed:
- Hub-Main.dc.html (home), Hub-Buy.dc.html (where to buy, PS5/Xbox/PC tabs), Hub-PC.dc.html (PC release tracker), Hub-Similar.dc.html (games like GTA VI, platform + setting filters), Hub-Guide.dc.html (guide/article template).
- design/canvas.json: new page "hub", five boards added after the existing seven.
- Look: dark ground, Anton (display, uppercase) / Inter (body) / JetBrains Mono (labels, specs). Three palettes as the artboards' "preset" tweak: sunset (default) #FF4D97 / #FFA34D / #2EE6D6, nightcity #F5E642 / #36E0FF / #FF6B8F, frontier #E8A24A / #EE8458 / #A9C995. Full values in each artboard's script.
- Hub sites are multi-game and affiliate-driven, unlike the one-app-per-site looks: buy buttons are affiliate slots (rel="sponsored nofollow"), store prices are [PRICE] placeholders, no download card.
- Facts in the demo copy (checked 2026-11-28): console launch 19 Nov 2026 on PS5 and Xbox Series X|S; PC announced for later with no date; list price $79.99 Standard / $99.99 Ultimate. Past console→PC gaps: GTA IV ~8 months, RDR2 13, GTA V 19.

### Hub phases (each waits for the user's OK)
| # | Phase | Work |
| --- | --- | --- |
| H0 | Setup | Artboards into design/, canvas.json, these notes. Done. |
| H1 | Tokens (done 2026-11-28) | Hub look in the build-styles spec → styles/hub.json; palettes styles/colors (Hub: Sunset, Night City, Frontier); typography pair Anton + Inter (+ JetBrains Mono as mono); light partners; npm run contrast over all new combinations. |
| H2 | Frame | Notice bar pattern (fan + affiliate), Hub header nav, footer with disclosure and "not affiliated" notice. |
| H3 | Sections | Hero with platform status, quick facts, edition cards, store table with platform tabs (core Tabs), release tracker parts, similar-games grid, guides grid, quick-answer box, inline buy box, author box. |
| H4 | Full pages | landing-hub, where-to-buy, release-tracker, games-like patterns; single-post (guide) styling. |
| H5 | Hardening | composer lint, npm test, axe, .pot, readme changelog, screenshots, version 1.1.0, zips. |

## H1 notes (2026-11-28)
- Source: design/Hub-Main, Hub-Buy, Hub-PC, Hub-Similar, Hub-Guide (.dc.html), read in full. The five share one <style> block and one palette script.
- Generated with npm run styles: styles/hub.json (look "Hub"), styles/colors/hub-sunset.json, hub-nightcity.json, hub-frontier.json ("Hub: Sunset", "Hub: Night City", "Hub: Frontier"), styles/typography/hub.json ("Anton and Inter"). All other variation files were regenerated too (new slugs below, heading defaults); their values are unchanged.

### New tokens and slugs (all looks)
- Palette slugs accent-3 / accent-3-dark: the Hub's third accent (artboard --a3: links, focus ring, card eyebrows, status dots). In Utility, Game and Social it equals the accent, so nothing changes there. Added to theme.json, every palette and dark.css.
- Dark neutrals in the palette (Hub only): base-dark, surface-dark, surface-2-dark, contrast-dark, muted-dark, border-dark, hairline-dark. The three Hub presets change the neutrals as well as the accents, and a colour palette cannot carry settings.custom (Phase 6 notes), so the Hub palettes carry them as colours. dark.css now reads var(--wp--preset--color--base-dark, var(--wp--custom--dark--base)) and so on: palettes without them (all 12 older ones, theme.json) fall back to settings.custom.dark exactly as before.
- settings.custom.sectionHeading (medium, wide): h2 size steps at 768 and 1280px, default 39px / 39px (the old hard-coded 768px value). base.css uses them.
- settings.custom.eyebrow (fontFamily, size, letterSpacing, color): default body font, 13px, 0.08em, muted (the old values). paragraph.css "Eyebrow" uses them. Hub: mono, 12px, 0.14em, accent-2.
- Every font pair now sets heading text-transform, letter-spacing and line-height (and h1 letter-spacing) in full, so switching from Anton (uppercase) to another pair drops the caps. Values for the older pairs equal theme.json.

### Hub look values
- Mode: dark by default (custom.colorMode). Fonts: Anton 400 (display, uppercase, line-height 0.95, letter-spacing 0.01em), Inter (body), JetBrains Mono (mono slug; eyebrows, specs). Heading weight 400, button weight 700, button text 15px.
- h1 clamp(52px, 7vw, 92px), h2 clamp(40px, 5vw, 60px), as in Hub-Main; the base.css steps reuse the same clamp(). Sub-page h1 sizes (Buy, Similar 76px, PC 84px) are pattern-level (H4).
- Radii: button 12px, card 18px, panel 18px, media 28px, cta 18px, mark round (34px mark, 24px site title). Shadows none (flat cards with a 1px line), no pressed transform, ghost border 2px, large button 56px / 28px / 17px. Hero glow off (the Hub hero is a drawn scene, not a phone).
- Dark values: the artboards' palettes, unchanged, except border (below). on-accent-dark = the artboards' --on.

### Light values (designed in H1; the artboards are dark only)
| Preset | base / surface / surface-2 | contrast / muted | border / hairline | accent / accent-2 / accent-3 |
| --- | --- | --- | --- | --- |
| Sunset | #FFF5F8 / #FFFFFF / #F8E8F0 | #0E0B1F / #5F5577 | #9787A4 / #EEDCE6 | #C00050 / #9F4D00 / #0D7068 |
| Night City | #F2F7FA / #FFFFFF / #E3EAF1 | #0A0D12 / #4F5D6C | #7E8CA0 / #D5DEE8 | #6F6606 / #006C80 / #BF002E |
| Frontier | #F8EFE4 / #FFFFFF / #EFE3D3 | #17110C / #6B5640 | #9C856A / #E3D3BF | #885311 / #A63D11 / #496936 |
- Method: light base = the preset's dark text colour, contrast = its dark background (an inversion), and each accent darkened in HSL (hue and saturation kept) until it passes 4.5:1 as text on base, surface and surface-2 and on its own 14% tint, with white button text. on-accent is white in light mode.
- Night City's yellow cannot be text on a light ground, so its light accent is a dark gold (#6F6606). Expect this to look the least like the artboard; it is the price of using the accent for links and the focus ring.

### Deviations from the design (and why)
- Dark border: the artboards use one --line colour for card edges and the 2px email input border; it is about 1.6:1 on the background, under the 3:1 UI minimum for the input. hairline keeps the artboard value (cards, dividers); border is lighter in the same hue (Sunset #726790, Night City #616E7E, Frontier #7D6B59) and is what inputs and ghost buttons use.
- Hub loads three font families (Anton, Inter, JetBrains Mono), one more than the plan's "two at most"; the mono face is only downloaded on pages that show an eyebrow or spec text.

### Checks run (2026-11-28)
- npm run styles: the unchanged generator (before the Hub edits) reproduced all existing variation files byte for byte, so the spec and the files agreed before the change.
- npm run contrast: 840 checks over 30 combinations (3 looks x 4 palettes + Hub x 3 palettes, light and dark), 0 failures. New pairs: accent-3 as text on base, surface, surface-2 and its tint (all looks); Hub only: accent-2 and accent as text on base/surface/surface-2, button text on accent-3.
- npm run contrast -- --all: 12 failures, all "Social palette on the Hub look, light mode": Social's gold accent-2 is a tint colour and the Hub sets text in accent-2. Social palettes are not meant for the Hub look; noted, not changed.
- npm run minify: base, dark and paragraph .min.css rewritten.
- Not verified yet: the font files (Claude's session has no network; see "How to finish H1"), the Hub look in the browser, npm test. Nothing in the Hub patterns exists yet (H2-H4), so there is no Hub page to compare.

### How to finish H1 (CMD, from the theme folder)
1. npm install   (adds @fontsource/anton and @fontsource-variable/jetbrains-mono)
2. npm run fonts   (copies anton-latin(-ext)-400-normal.woff2, jetbrains-mono-latin(-ext)-wght-normal.woff2 and each OFL.txt into assets\fonts)
3. Open assets\fonts\anton\OFL.txt and assets\fonts\jetbrains-mono\OFL.txt and check the copyright lines match readme.txt (Resources).
4. npm run contrast, composer lint, npm test (the Utility look must still pass unchanged).
5. Optional look: Appearance > Editor > Styles > Hub, open any page; set Styles back to Default afterwards.

## H2 notes (2026-11-30)
- Source: design/Hub-Main.dc.html notice bar, header and footer (the five Hub artboards share them).
- Done in a cloud session that could read and write the theme folder but had no shell: npm, composer, git and the browser were not available. Rendered markup was checked for block-comment balance, valid JSON attributes and well-formed HTML; PHP passes php -l; npm run minify's own script was run on the two changed files (it reproduced the existing .min files byte for byte first).

### What was added
- patterns/hub-notice.php ("Hub: fan and affiliate notice", category Hub, insertable): one centred paragraph, "Independent fan site — not affiliated with Rockstar Games or Take-Two Interactive. We may earn a commission from store links. How we earn" linking to #disclosure.
- patterns/header-hub.php + parts/header-hub.html ("Header (Hub)"): the notice, then the same bar as the Utility header (brand, Main navigation, light/dark toggle, small button). Nav: Where to buy (/where-to-buy/), PC tracker (/pc-release/), Guides (/guides/), Games like GTA VI (/games-like-gta-vi/), plus "Compare prices" as the mobile-menu CTA. Header button "Compare prices" (class appcave-header-download, so it hides below 560px like the Download button).
- patterns/footer-hub.php + parts/footer-hub.html ("Footer (Hub)"): site title + "Prices, guides and release news for GTA VI and open-world games."; navigation "Footer" (the four hub pages) and "Site" (About, Contact, Privacy policy, Affiliate disclosure → /affiliate-disclosure/); then a group with id="disclosure" holding the affiliate disclosure and the "not affiliated" notice (site name filled from get_bloginfo).
- theme.json templateParts: header-hub (area header), footer-hub (area footer).
- functions.php: pattern category appcave-hub ("Hub") for H3/H4.
- frame.css: .appcave-hub-notice and .appcave-hub-disclosure styles (13px muted, accent-3 links, surface-2 bar with hairline). Sticky: the notice sits inside the sticky header; the header's top is moved up by --appcave-notice-h so the notice scrolls away and the bar stays.
- theme-toggle.js: a ResizeObserver writes the notice height to --appcave-notice-h on the header. The toggle script loads wherever the toggle button renders, which the Hub header always has. Without JS the whole header (notice included) stays at the top.

### Deviations from the design (and why)
- The design's <details> mobile menu is the Navigation block overlay, as in the other looks (Phase 2).
- Footer columns have no headings, as in the design; the two menus are labelled "Footer" and "Site" through their block names (appcave_navigation_label).
- The footer keeps the theme's 14px legal row spacing; the disclosure text is 13px as in the design.

### How to use it (Site Editor)
- Appearance > Editor > Templates > (front page, pages, single) > select the header > Replace with "Header (Hub)"; same for the footer with "Footer (Hub)". Or Patterns > Template parts.
- The "How we earn" link points to #disclosure, which exists only where Footer (Hub) is used.

### Test run 2026-11-30
- Full npm test: lint, contrast (840 checks) and 79/83 passed; 3 timeouts on the heaviest pages with 6 workers. Re-run with --workers=1: those passed.
- With Styles left on Hub, the download pages failed axe colour-contrast on the AppCave Kit "Recommended" badge: accent text on its own 14% tint inside the 7% tint of the selected option (Hub Sunset 4.31 light / 4.40 dark; Night City light 4.42). Fixed in appcave-kit/assets/css/blocks.css: badge text is color-mix(accent 80%, text), lowest 5.28:1 across the Hub looks. tools/contrast.js does not check this pair; add "accent on accent tint" in H5.
- tokens.spec.js expects the default look (Utility, mode auto). It fails while the site Styles are on Hub; reset Styles before running the suite.
- H2 confirmed complete by the user 2026-12-01 (browser check done).

### Checked by the user 2026-12-01 (was "not verified")
- Editor validity of the three patterns (open each once; no "unexpected content" warning expected), browser look at 390 and 1280px in light and dark, keyboard pass on the menu, composer lint, npm test, axe. No Playwright test covers the Hub header yet (add in H5 with a Hub demo page).
- languages/appcave.pot is not regenerated (npm run pot, in H5).

## H3 notes (2026-12-01)
- Sources: design/Hub-Main, Hub-Buy, Hub-PC, Hub-Similar, Hub-Guide (.dc.html), read in full.
- Done in a cloud session that could read and write the theme folder but not run the user's shell: no git, composer, npm test or WordPress. Checked here instead: php -l on every changed PHP file; every Hub pattern rendered with WordPress stubs and checked for balanced block comments, valid JSON attributes, well-formed HTML and block classNames matching the saved markup; npm run styles and npm run minify (both reproduced the existing files byte for byte before the change); a static preview of all sections in headless Chrome (Hub tokens from styles/hub.json, dark and light, 1280 and 390px, no horizontal scroll) and a click test of the games filter.

### What was added
- inc/hub.php: Hub builders (heading row with "see all" link, plain eyebrow, buttons with rel="sponsored nofollow", sign-up slot, store table, games grid, demo game list), required from functions.php.
- 22 patterns, category Hub (appcave-hub): hub-hero, hub-facts, hub-editions, hub-stores, hub-compare, hub-tips, hub-pc-teaser, hub-page-title, hub-tracker-hero, hub-tracker-known, hub-tracker-history, hub-tracker-specs, hub-tracker-stores, hub-tracker-log, hub-games-teaser, hub-games, hub-guides, hub-faq, hub-cta, hub-answer, hub-buybox, hub-author.
- assets/css/blocks/hub.css (+ .min): all Hub section styles, loaded only when a block has a class starting with appcave-hub- (appcave-hub-notice and appcave-hub-disclosure excluded; they stay in frame.css). Also an editor style. Depends on appcave-base so it prints after base.css (it overrides some card rules).
- tabs.css (+ .min): new Tabs block style "Platform tabs" (is-style-platform-tabs), registered in functions.php.
- assets/js/hub-filter.js (+ .min): games-grid filter, loaded only with the hub-games pattern (class appcave-hub-games--full). Strings passed from PHP (appcaveHubFilter).
- assets/images/hub-scene.svg: the drawn sunset scene; functions.php (appcave_inline_hub_scene) inlines it so it takes the palette colours. Any other image chosen in the editor is shown as it is.
- New token settings.custom.displayCase (Hub: uppercase; others fall back to none) in the build-styles spec → styles/hub.json. hub.css uses it for big figures set in the display face outside headings (facts, prices, status, gap months).

### Decisions taken in H3
- Similar-games filter (open issue from H2): small view script, not core Tabs (two filters combine). Without JavaScript the filter rows are hidden and all games show. Each card carries its facts as classes (appcave-plat-{pc|ps5|xbox-series|ps4|xbox-one}, appcave-set-{modern|period|future}); the buttons read appcave-filter-{plat|set}-{value}. A new game = duplicate a card and edit its classes.
- Store table: core Tabs ("Platform tabs"), one core Table per console, PC panel with sign-up slot. Same no-JS fallback as the other Tabs.
- Guides grid: a Query Loop of the latest 6 posts (featured image, category, title, excerpt; whole card clickable via the title link), not static cards. Pick a category in the block settings to show only guides.
- Author box: post-author blocks (avatar, name, biography), meant for the single template (H4); inside post content it may have no author context.
- Sign-up forms: the design's email forms are a dashed slot (as the Newsletter pattern): the theme sends no email. Newsletter service is still an open issue.

### Deviations from the design (and why)
- Design asides (quick answer, buy box, author) are div Groups: an aside inside main fails axe best-practice "landmark-complementary-is-top-level", which hardening.spec.js checks.
- PC status card: "Days since" (counted by script in the artboard) is "Past PC gaps: 8–19 months". Patterns are cached and a server-side count would freeze.
- History bars: length from the row class appcave-hub-months-N (1–24, scale 24 months; artboard used 20). The months are also in the text.
- Store table: the last column header "Store link" is screen-reader text (as in the design); the link in that column is drawn as a button. Prices stay [PRICE].
- PC stores: "Not listed yet" is a plain paragraph styled like a disabled button, not a fake button.
- Games (full): setting chip sits at the card's top corner (artboard: bottom of the cover). Cover is media-placeholder.svg.
- Edition price "MSRP" is an <em> (italic off in CSS) so it stays an editor format.
- Stores section has a visually hidden h2 ("Stores by platform") so the h1 → h3 jump in the PC panel does not happen.
- Contrast: the sections use accent-2 as text (as the Hub design). It passes in the Utility, Game and Hub palettes; Social's gold accent-2 is a tint colour and fails as text (same limit as H1). Hub patterns are made for the Hub look.

### How to finish H3 (CMD, from the theme folder)
1. git add -A && git commit -m "Hub H3: sections"
2. composer lint
3. npm test  (reset Site Editor Styles to Default first; tokens.spec.js expects Utility)
4. Appearance > Editor > Styles > Hub, then in a draft page insert each pattern from the Hub category once: no "unexpected content" warning expected. Look at 390 and 1280px, light and dark. Try the store tabs with arrow keys and the games filters; turn JavaScript off once: all panels and all games show, filters hidden.
5. Set Styles back to Default.
### Test run 2026-12-01 (user)
- composer lint: 1 error in inc/hub.php (associative array on one line, WordPress.Arrays.ArrayDeclarationSpacing); fixed the same night, rendered markup unchanged.
- npm test: 80 passed, 1 skipped, 2 timeouts (frame.spec.js and landing.spec.js, light, front page, 6 workers). Same kind as the H2 run; the front page has no Hub section, and the size report shows hub.css is not loaded there. Re-run those two with --workers=1.
- Not done in H3 (H5): Playwright tests for the Hub pages, npm run pot, readme changelog, contrast.js pair "accent on accent tint".
- Size: hub.min.css is about 24 KB, loaded only on pages with Hub sections.

## H4 notes (2026-12-01)
- Sources: design/Hub-Main, Hub-Buy, Hub-PC, Hub-Similar, Hub-Guide (.dc.html), read in full.
- Done in a cloud session that could read and write the theme folder but not run the user's shell. Checked here: php -l on every changed PHP file; every new pattern and both templates rendered with WordPress stubs and checked for balanced block comments, valid JSON attributes and well-formed HTML; hub-page-title renders the same markup as before the refactor (only a trailing tab added, from the phpcs indent fix); npm run minify (reproduced the existing hub.min.css first); a static preview of the Hub guide template in headless Chrome (Hub tokens, dark and light, 1280 and 390px).

### What was added
- Full-page patterns (categories Pages + Hub, starter content for new pages): landing-hub ("Landing page: Hub (Sunset Wire)": hero, facts, editions, PC teaser, guides, games teaser, FAQ), where-to-buy-hub (page title, store tabs, edition comparison, tips), release-tracker-hub (tracker hero, known/unknown, history, specs, PC stores, log), games-like-hub (title with Similar copy, filterable games grid, CTA band). All assemble the H3 section patterns.
- inc/hub.php: appcave_hub_page_title() (breadcrumbs, h1, lede, meta). hub-page-title.php now calls it (output unchanged); games-like-hub uses it with the Similar page copy.
- templates/page-hub.html, custom template "Hub page" (pages): Hub header and footer, no page title (the patterns bring their own h1).
- templates/hub-guide.html, custom template "Hub guide" (posts): Hub header; patterns hub-guide-head (breadcrumbs, category, h1, excerpt as the one-line answer, byline with avatar, author, last updated, reading time, 21:9 featured image), post content at 976px (= design 1040px wrap), author box (hub-author), comments, hub-related; Hub footer.
- patterns/guide-hub.php ("Guide article: Hub", starter content for posts): "On this page" box beside the body (quick answer, three sections with buy box, steps and table, FAQ). The box is a Group rendered as <nav aria-label="On this page"> (appcave_render_hub_toc).
- patterns/hub-guide-head.php and hub-related.php: template pieces, Inserter: no. Related guides = 3 posts from the current post's categories, current post left out (query flag "appcaveRelated", filter appcave_related_guides_query on query_loop_block_query_vars).
- theme.json customTemplates: page-hub, hub-guide.
- hub.css (+ .min): guide header, byline, body type (18px / 1.75, muted copy, 38px h2), TOC layout (flex 1 1 220px / 999 1 560px as in the design), guide table, FAQ, author/comments spacing, related cards (64px band). Guide h1 clamp(42px, 5.5vw, 68px). Sub-page h1 sizes (Buy/Similar 76px, PC 84px) were already in H3.

### Decisions taken in H4
- Full-page pattern slugs: landing-hub, where-to-buy-hub, release-tracker-hub, games-like-hub (same "<page>-<look>" form as landing-game). Template slug "hub-guide" (not single-hub-guide, which the hierarchy could read as a post type "hub").
- Guide byline strings ("By", "Updated") live in a PHP pattern so they are translatable; templates hold no text.
- Reading time: core Time to Read block (in core since 6.9, checked 2026-12-01). It prints "N minutes", not the design's "[N] min read".

### Deviations from the design (and why)
- Front page: front-page.html wins over any page template in the WordPress hierarchy, so "Hub page" does not apply to the static front page. For a Hub home: Site Editor > Templates > Front Page > replace the header and footer with "Header (Hub)" / "Footer (Hub)", then insert "Landing page: Hub" in the front page.
- The author box sits under the whole 976px column, not only under the body column: it reads the post author, so it must be in the template, outside the post content where the TOC layout lives.
- The excerpt is the lede. Without a hand-written excerpt WordPress makes one from the content, which starts with "On this page…"; write an excerpt for each guide.
- "On this page" links are static anchors (section-one…, guide-faq), as core has no table-of-contents block; keep them in step with the headings' HTML anchors.
- Guide eyebrow shows the category only (design "[Category] · GTA VI"), so the template does not carry a game name.

### How to finish H4 (CMD, from the theme folder)
1. git add -A && git commit -m "Hub H4: full pages and guide template"
2. composer lint
3. npm test  (Styles on Default; tokens.spec.js expects Utility)
4. Appearance > Editor > Styles > Hub. Create four pages: Where to buy (slug where-to-buy), PC release (pc-release), Games like GTA VI (games-like-gta-vi), and a test home page. Give each the "Hub page" template and pick its starter pattern (or insert the full-page pattern from Patterns > Pages). No "unexpected content" warning expected.
5. A post: set the template to "Hub guide", insert "Guide article: Hub", add an excerpt, a category and a featured image; publish two more posts in the same category to see Related guides. Check the On this page links, 390 and 1280px, light and dark, and the heading outline (one h1).
6. Set Styles back to Default.
- composer lint 2026-12-01: 1 error, inc/hub.php ScopeIndent on the closing <?php of appcave_hub_page_title(); fixed (tab indent). The first write-back of that fix did not land (the file copy sent an older version); it was written again and checked by size at 10:45. npm test 2026-12-01: 82 passed, 1 skipped (known clipboard skip).
- Browser check 2026-12-01 (Claude, built-in browser on http://localhost/dev, Styles set to Hub, then back to Default; global styles post 303 left empty = Default as before):
  - Created and kept as test content: pages "Hub home (test)" /hub-home/ (331), "Where to buy GTA VI" /where-to-buy/ (332), "GTA VI PC release" /pc-release/ (333), "Games like GTA VI" /games-like-gta-vi/ (334), all on "Hub page"; category "GTA VI guides" (40); posts 335–337 "(test)" on "Hub guide" (335 has the guide starter). Delete them when no longer needed.
  - Every page: one h1, no duplicate ids, no broken images, no horizontal scroll at 1280 and 390px, all <section>s labelled, hub.css loaded; editor: no invalid blocks in any page, post, template or new pattern.
  - Guide: "On this page" renders as <nav aria-label="On this page">, all 4 anchors resolve; related guides show the 2 other posts of the category (current post left out); author box shown.
  - Fixed after the check: (1) byline showed "Updated" with no date when the post was never edited after publishing (core prints nothing then) — appcave_render_hub_byline_date() now falls back to the published date without the label; (2) "By" and the author name wrapped onto two lines — content is flex: none; (3) guide body had no gap between blocks (a hub.css margin reset beat the layout's 28px block gap) — reset removed; App table keeps a 28px top margin; (4) page-title lede sat 8px in from the h1 (constrained layout centres a narrower child with !important auto margins; pre-existing from H3) — lede now full width with end padding to 62ch.
  - Not checked (no tools for it here): axe, colour contrast numbers, keyboard walk-through. These belong to H5.
- 2026-12-01 12:01: user re-ran composer lint (no errors) and npm test (passing), committed and pushed H4.
- Not done in H4 (H5): Playwright tests for the Hub pages and guide, axe on them, npm run pot, readme changelog, contrast.js pair "accent on accent tint", screenshots, version 1.1.0, zips.

## H5 notes (2026-12-01)
- Done in a cloud session that could read and write the theme folder (not the plugin folder) and drive the built-in browser on http://localhost/dev, but not run the user's shell (no git, composer, npm test). Checked here: node --check on the changed JS, php -l, npm run contrast, npm run minify (only hub.min.css changed), npm run pot (theme).

### What changed
- tests/hub.spec.js (new; `npm run test:hub`, skipped by a plain `npm test` like screenshot.spec.js): refuses to run unless --wp--custom--look is "hub". On hub-home/, where-to-buy/, pc-release/, games-like-gta-vi/ and the guide post (HUB_GUIDE, default blog/gta-vi-full-map-guide-every-region-test/): axe (same tags as hardening) light + dark, no horizontal scroll at the six widths, screenshots hub-*-{light,dark}-{390,1280}.png, title, one h1, heading outline, no duplicate ids, img alt/width/height, no vague links, every #[AFFILIATE-…] link has rel="sponsored nofollow", notice links to #disclosure in the footer, 44px touch targets, no remote requests, RTL overflow. Plus: notice scrolls away while the bar stays; store tabs by click/arrow/End/Enter; games filter (aria-pressed, count text, aria-live, labelled groups, only matching cards, "All" restores); guide (On this page nav, anchors resolve, author box, related guides leave the current post out); without JavaScript: store panels stacked, filter rows hidden, every game shown.
- playwright.config.js: hub.spec.js ignored unless named. package.json: script test:hub (2 workers, after the timeouts seen with 6).
- tools/contrast.js: two pairs for the AppCave Kit "Recommended" badge (color-mix accent 80% + text, on accent 14% over the selected option's accent 7% over surface, and over base). 900 checks, 0 failures, 30 combinations.
- hub.css (+ .min): the guide category link (.appcave-hub-guide__tag a, guide header and related cards) was 24px tall, under the 44px bar (found by the browser check, the only failure). Now min-height 44px with margin-block -10px: same layout (checked: box and spacing unchanged), bigger hit area.
- Version 1.1.0 in style.css (description mentions Hub). readme.txt: short description (127 characters), Hub in the description and features, "Affiliate links and trademarks" section, two FAQ entries (Hub setup, sign-up boxes), changelog 1.1.0 (1.0.0 marked internal, never published), Hub scene in Resources. Anton and JetBrains Mono were already listed.
- languages/appcave.pot regenerated: 1081 strings (was 792). The plugin .pot was not regenerated (plugin folder not connected; its strings did not change in H2–H4).

### Browser check (Claude, 2026-12-01, logged in as admin)
- Styles set to Hub through the REST API (global styles post 303), then Night City and Frontier, then reset to Default (settings {} and styles {} confirmed).
- axe-core (the theme's node_modules copy, same tags as hardening.spec.js) on the five Hub pages, light and dark, Sunset, Night City and Frontier: 0 theme violations. The only findings came from being logged in: admin bar aria-allowed-role, and "region" on the skip link (the admin bar's own skip links come first, so axe does not treat the theme's as one). Playwright runs logged out.
- 390px: no horizontal scroll, one h1, no heading jumps, no duplicate ids, images complete, 30 affiliate links all sponsored + nofollow, #disclosure on every page; one touch-target failure (fixed above).
- Keyboard: store tabs (click, ArrowRight, End, Enter: right tab selected, tabindex moved, right panel shown); games filter (Enter on "Period crime": 4 of 10 games, count "4 games", aria-live polite, aria-pressed; Shift+Tab walks back through the buttons in order).
- Not checked here: npm test / test:hub themselves (Playwright cannot reach localhost from Claude's session), composer lint, Theme Check, Plugin Check, screenshot, zips.

### First npm run test:hub (user, 2026-12-01 12:33): 27 passed, 3 failed, all on the guide post
- axe target-size (light and dark): the core comment form's "Save my name…" checkbox was 13 x 17px (logged out only, so the browser check did not see it). base.css (+ .min) now sets checkboxes in .comment-form to 24 x 24px (checked in the browser with the core markup injected). Also helps single.html in every look.
- No remote assets: https://secure.gravatar.com/avatar/… from the byline and author box (core avatar blocks). Gravatar is WordPress core, switched by Settings > Discussion > Show Avatars, not a theme asset, so hub.spec.js now allows gravatar.com/avatar/ requests. readme.txt Privacy mentions it.

### How to finish H5 (CMD, from the theme folder)
1. cd /d D:\XAMPP\htdocs\dev\wp-content\themes\appcave
2. composer lint
3. npm test   (Styles on Default)
4. Appearance > Editor > Styles > Hub, then: npm run test:hub   (then Styles back to Default)
5. npm run screenshot   (Utility look; open screenshot.png and check it)
6. WP admin: Tools > Theme Check (AppCave), WP_DEBUG on. Expect only the known REQUIRED/WARNING items that .distignore leaves out.
7. npm run zip   (writes dist\appcave.1.1.0.zip and dist\appcave-kit.1.0.0.zip)
8. git add -A && git commit -m "Hub H5: hardening, tests, 1.1.0" && git push

## Open issues
- Newsletter: which service to connect (plugin phase or a form plugin) is still open; the theme pattern only provides the slot.
- Name availability: no theme or plugin called AppCave turned up in a web search (2026-11-27), but the WordPress.org directory could not be opened from this session. Check https://wordpress.org/themes/appcave/ and https://wordpress.org/plugins/appcave-kit/ by hand before submitting (a 404 means the name is free).
- `npm test` passes with Edge (2026-11-27, Phase 0 smoke test).
- Phase 1 verified 2026-11-27: fonts copied and loading, `composer lint` clean (phpcs.xml.dist array syntax updated), `npm test` 6/6, screenshots at 390/1280 in light and dark reviewed against Main.dc.html.
- Fixed after the screenshot review: removed the zero paragraph margins from theme.json (they cancelled block-gap spacing, so text touched headings); Buttons block gap set to 12px as in the design.
- Front page: Settings > Reading must use a static page. front-page.html renders post content, so "Your latest posts" on the front page shows the wrong thing.
- For Phase 3: the 3-column card grid in the design (.grid-3: 2 columns from 640px, 3 from 1024px) needs its own pattern layout; the fixture's auto-fill grid is only a stand-in.
- (Done in Phase 8) Theme URI and Author URI placeholders removed; add real URLs in a later release.
- (Done 2026-12-01) Hub demo copy no longer names GTA VI, Rockstar, Take-Two or other real games. Platform/store names (PlayStation, Xbox, Steam, Epic) remain; swap them too if review objects.
- (Decided in H3) Hub similar-games filter: small view script with a no-JS fallback (see H3 notes).
