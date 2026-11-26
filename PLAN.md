# App Landing WordPress Theme — Build Plan

Nov 12, 2026 · @Mozayyan Abbas

## Summary and decisions

Build one standalone block theme plus one small companion plugin, both for the WordPress.org directories. The three looks in the design (Utility, Game, Social) ship as switchable presets inside that one theme, not as separate themes.

| Question | Decision | Why |
| --- | --- | --- |
| Parent theme | None. Custom theme, no GeneratePress. | Your answer during clarification. WordPress.org also expects a directory theme to stand on its own. |
| One theme or several | One theme, three style variations | All seven artboards share one token set (`--bg`, `--surface`, `--accent`, `--r-card`…). The looks differ only in token values and fonts, so separate themes would triple maintenance for no gain. |
| Theme type | Block theme (`theme.json`, templates, patterns) | Colors, layout and content become editable in the Site Editor with no custom options code. Presets, patterns and templates are native features. |
| Where the data lives | Companion plugin | WordPress.org theme rules keep post types, custom blocks, uploads handling and schema output out of themes. The theme must work fully without the plugin. |
| Sites | One app per site | App name, versions, files and checksums are entered once and reused on the landing page, download page and in structured data. |
| Color themes | 3 looks × 4 accents × light/dark/auto | Exactly what the design's tweak panel offers. |

The original question, one child theme or multiple, no longer applies once GeneratePress is dropped. The same reasoning gives the answer above: one theme.

## Design inventory

The source is the canvas [App Landing Page Template](https://claude.ai/code/artifact/821a89d7-edc9-4ee9-a40f-74d21fb0f7c1): seven artboards on three pages. The artboard files under `project/` are the single source of truth for markup, CSS values and copy.

| Artboard file | Look | What it is |
| --- | --- | --- |
| `Main.dc.html` | Utility (Kitebox) | Full landing page |
| `Sections.dc.html` | Utility (Kitebox) | Eleven extra sections, A to K, to mix and match |
| `Download.dc.html` | Utility (Kitebox) | Download page |
| `Game-Main.dc.html` | Game (Cloudhop) | Full landing page |
| `Game-Download.dc.html` | Game (Cloudhop) | Download page |
| `Social-Main.dc.html` | Social (Circlet) | Full landing page |
| `Social-Download.dc.html` | Social (Circlet) | Download page |

Every landing page has the same frame: skip link, sticky translucent header with nav, theme toggle and download button, a `<details>` mobile menu below 960px, numbered sections alternating plain and `sec-alt` backgrounds, a final call to action, and a footer with "On this page" and "Legal" navs.

| Look | Sections after the hero, in order |
| --- | --- |
| Utility | Features, split (text left), split reversed, screenshots carousel, icon + text list, install guide, compatibility, version history, safety/permissions, troubleshooting, FAQ, community links, final CTA |
| Game | Features, split, split reversed, screenshots carousel, game info table, system requirements, install guide, version history, safety and fair play, FAQ, community, final CTA |
| Social | Features, split, split reversed, screenshots carousel, app info table, privacy and safety, install guide, version history, FAQ, community, final CTA |
| Extra (A–K) | Big-headline hero without mockup, slim download banner, app information table, stats row, logo strip, category tabs, video with transcript, reviews with rating summary, changelog timeline, newsletter form, alerts (info, success, warning, error) |

Each download page has a simplified header, breadcrumb, a download card with a version picker and progress state, "After downloading" steps, a SHA-256 checksum verifier form with copy button, and a sidebar with file details and help.

Shared components: primary, ghost, small and large buttons, 44px icon buttons, eyebrow with number badge, cards, badges, chips, CSS-drawn phone mockups, app icon, star ratings, avatars, tables, `<details>` accordions and form fields with hint and error states.

## Architecture

The theme owns presentation and ships complete static demo content; the plugin owns app data and the pieces that need server logic. With the plugin inactive, every pattern still renders with editable placeholder text, so the theme passes review on its own.

| Concern | Theme | Companion plugin |
| --- | --- | --- |
| Tokens, colors, fonts, spacing | `theme.json` and style variations | – |
| Page structure | Templates and template parts | – |
| Sections | Block patterns built from core blocks, plus block style variations | – |
| Light/dark/auto and toggle | CSS custom properties and a small script | – |
| Carousel, tabs, copy button behaviour | Small view scripts loaded only when the pattern is present | – |
| App name, versions, files, checksums | Static placeholder text | Settings screen, stored data, Block Bindings sources |
| Download card, version list, checksum verifier | Static pattern versions | Dynamic blocks that replace the static ones |
| APK upload and SHA-256 calculation | – | Allows the file type, hashes on upload |
| Structured data | – | `SoftwareApplication`, `FAQPage`, `BreadcrumbList`; steps aside when an SEO plugin already outputs them |
| Newsletter form handling | Markup only, form action left to the user | Optional later; out of scope for version 1 |

Theme layout:

```
[theme-slug]/
  style.css                 header only + minimal base
  theme.json                base tokens = Utility look, light
  functions.php             setup, pattern categories, block styles, asset loading
  styles/                   game.json, social.json (full looks)
  styles/colors/            accent palettes: indigo, teal, rose, orange
  styles/typography/        font pairs per look
  assets/fonts/             self-hosted variable woff2 (OFL)
  assets/css/               dark.css, blocks/*.css (per-block, loaded on demand)
  assets/js/                theme-toggle.js, carousel.js, tabs.js, copy.js
  parts/                    header.html, header-simple.html, footer.html
  templates/                front-page, page, page-download, page-no-title, single, index, archive, search, 404
  patterns/                 one PHP file per section, plus three full-page patterns per look
  readme.txt, screenshot.png
```

Plugin layout:

```
[plugin-slug]/
  [plugin-slug].php
  includes/                 settings, versions store, bindings, schema, upload
  blocks/                   download-card, version-list, checksum-verifier, app-info
  readme.txt
```

Floors: set `Requires at least` to the oldest WordPress release that supports everything used (style variation partials under `styles/colors` and `styles/typography`, section styles, Block Bindings). The executing model must confirm this against the current WordPress release notes before writing code, and must check whether core now ships tabs and accordion blocks.

## Design tokens and presets

Copy token values from the artboards' `<helmet><style>` blocks exactly; do not re-derive them. Each look defines the same token names, so the theme defines them once and the presets only change values.

| Token | Utility | Game | Social |
| --- | --- | --- | --- |
| Display / body font | Plus Jakarta Sans / Inter | Baloo 2 / Nunito | Outfit / DM Sans |
| Default mode | Auto | Dark | Light |
| Default accent, light / dark | `#4338CA` / `#A5A0FF` | `#C2410C` / `#FF8A3D` | `#0F766E` / `#5EEAD4` |
| Background, light / dark | `#F6F6F8` / `#0F1014` | `#FFF7ED` / `#120B1F` | `#F7F6F2` / `#0E1312` |
| Surface, light / dark | `#FFFFFF` / `#191A20` | `#FFFFFF` / `#1D1430` | `#FFFFFF` / `#161C1B` |
| Text, light / dark | `#15161B` / `#F1F2F5` | `#1C1410` / `#FBF7FF` | `#1A1C1B` / `#EEF3F1` |
| Second accent, light / dark | none | `#7C3AED` / `#A78BFA` | `#E8B04B` / `#F2C66D` |
| Button radius | 999px | 16px | 999px |
| Card radius | read from file | 22px | 20px |
| Heading / button weight | read from file | 800 / 800 | 600 / 600 |

Status colors are shared by all looks: success `#157F3D`, warning `#8F5200`, error `#B42318` in light; `#4ADE80`, `#FBBF24`, `#F87171` in dark, each with its own tinted background.

Accent pairs offered in the design, light / dark: indigo `#4338CA` / `#A5A0FF`, teal `#0F766E` / `#5EEAD4`, rose `#B4235A` / `#F9A8D4`, orange `#C2410C` / `#FDBA74`. The Game look also offers violet `#7C3AED` / `#A78BFA` and red `#BE123C` / `#FB7185`, and uses `#FF8A3D` as its dark orange.

How this maps to WordPress:

- `theme.json` palette slugs mirror the token names: `base`, `surface`, `surface-2`, `contrast`, `muted`, `border`, `hairline`, `accent`, `on-accent`, `accent-2`, plus the six status colors. Patterns reference slugs only, never hex values.
- Looks are full style variations in `styles/`. Accent sets are color-only variations in `styles/colors/`, and font pairs are typography variations in `styles/typography/`, so a user can combine any look, accent and font pair in the Site Editor.
- Dark mode sits outside `theme.json`, which has no dark concept. `dark.css` redefines the `--wp--preset--color--*` variables under `[data-theme="dark"]` and under `prefers-color-scheme: dark` for `[data-theme="auto"]`, as the design does. Each variation carries its dark values as custom properties in `settings.custom`, so a user-changed accent still gets a dark partner.
- A tiny inline script in `<head>` sets `data-theme` from saved choice before first paint to prevent a flash. The toggle is a real `<button>` with a changing `aria-label`, as in the design.
- Radii, shadows and weights go in `settings.custom` (`--wp--custom--radius--card` and so on).
- Fonts are self-hosted variable `woff2` files declared in `theme.json` `fontFace`. Only the active look's two families load. All six families are under the Open Font License; confirm each licence file and list it in `readme.txt`.
- Breakpoints in the design: 560, 640, 768, 900, 960, 1024 and 1280px, mobile first. Content width is 1200px with 16px gutters, 32px from 768px.

## Section-to-pattern map

Every element in the design becomes a block pattern in an "App Landing" pattern category, built from core blocks so text, images, order and colors are editable in place. Sections that look the same across looks are one pattern; the look changes it through tokens.

| Design element | Pattern slug | Built from | Notes |
| --- | --- | --- | --- |
| Header | part `header` | Group (sticky), Site Logo/Title, Navigation, Buttons | Navigation block's overlay replaces the `<details>` menu; style it to match. Toggle and download button sit right. |
| Simplified header | part `header-simple` | Group, back link, toggle | Download page only |
| Hero with phone mockup | `hero-mockup` | Columns, Heading (h1), Buttons, Image or Group | Mockup is an optional Image; keep a CSS phone frame as an Image block style |
| Big-headline hero | `hero-headline` | Group, Heading, Buttons | Extra A |
| Slim download banner | `download-banner` | Group (row), Paragraph, Button | Extra B |
| Features grid | `features` | Group (grid), icon Image + Heading + Paragraph | Icons as inline SVG files in `assets/icons`, GPL-compatible |
| Split and split reversed | `split`, `split-reversed` | Media & Text |  |
| Screenshots carousel | `screenshots` | Gallery with block style "Carousel" | CSS scroll-snap; script adds prev/next, dots, pause and a live status line as in the design |
| Icon + text list | `icon-list` | Group (grid) |  |
| Install guide | `install-steps` | List (ordered) with block style "Steps" |  |
| Compatibility / system requirements | `compatibility`, `requirements` | Table, Group cards |  |
| App or game info table | `app-info` | Table or description-style Group | Bound to plugin data when active |
| Version history | `versions` | Details blocks | Dynamic `version-list` block when plugin is active |
| Changelog timeline | `changelog` | List with block style "Timeline" | Extra I |
| Safety, permissions, privacy, fair play | `safety` | Group cards, List | One pattern, three demo copies |
| Troubleshooting, FAQ | `troubleshooting`, `faq` | Details (or core Accordion if available) | FAQ feeds `FAQPage` schema in the plugin |
| Community / social links | `community` | Social Icons, or card links as designed | Generic icons, as the design notes |
| Stats row | `stats` | Group (grid), Heading, Paragraph | Placeholders only; no invented numbers |
| Logo strip | `logos` | Group (row), Image |  |
| Category tabs | `tabs` | Core Tabs block if available; otherwise Group with block style "Tabs" and a script implementing the ARIA tabs pattern | Must degrade to stacked panels without JavaScript |
| Video with transcript | `video` | Video or Embed, Details for transcript | Poster image, no autoplay |
| Reviews with rating summary | `reviews` | Group, Paragraph, Quote | Placeholders only; real reviews are entered by the site owner |
| Newsletter | `newsletter` | HTML-free: Group, Paragraph, and a documented slot for a form plugin block | Theme does not process forms |
| Alerts | block styles on Group: `alert-info`, `-success`, `-warning`, `-error` | Group, Paragraph | Icon plus text, never color alone |
| Final CTA | `cta` | Group, Heading, Buttons |  |
| Footer | part `footer` | Columns, Navigation × 2, Paragraph |  |
| Download card | `download-card` | Group, Heading, Buttons, List | Static: one download Button. Plugin block adds the version picker. |
| After downloading | `after-download` | List "Steps" |  |
| Checksum verifier | `checksum` | Static: checksum in a Code block with copy button. Plugin block adds the compare form. | Form validation and messages as in the design |
| File details, help sidebar | `file-details`, `help-card` | Group cards, Table |  |
| Breadcrumb | in `page-download` template | Group, links, `aria-label="Breadcrumb"` |  |

Full-page patterns (also offered as starter content for new pages): `landing-utility`, `landing-game`, `landing-social`, `download-utility`, `download-game`, `download-social`. Each assembles the section patterns in the order listed in the inventory, with that look's demo copy.

Components become block styles registered in `functions.php`: Button "Ghost", "Small", "Large"; Group "Card", "Alt section", "Alert"; Paragraph "Eyebrow", "Lede", "Badge", "Chip"; Image "Phone frame", "App icon".

The download progress animation in the design is a simulation. In the theme the button is a plain link to the file; do not port the fake progress bar.

## Content model (companion plugin)

The plugin stores one app's data in a single settings screen under Settings, so a new version is entered once and appears everywhere.

| Data | Fields | Used by |
| --- | --- | --- |
| App | Name, tagline, category, platform, minimum OS, developer, licence, price, icon | Hero, info table, download heading, schema |
| Versions (repeatable) | Version number, release date, file (upload or external URL), size, SHA-256, short note, changelog, "latest" flag | Download card, version history, changelog, file details, checksum verifier, schema |
| Links | Support, privacy policy, terms, community links | Help card, footer, community section |

Behaviour to build:

1. Uploading a file computes size and SHA-256 on the server and fills both fields. An external URL leaves them for manual entry.
2. Allow the `.apk` file type for users who can manage options only, with the correct MIME type. Document the security note in the readme.
3. Expose fields through the Block Bindings API so ordinary Paragraph, Heading and Button blocks in theme patterns can show app name, latest version, size and download URL.
4. Blocks: `download-card` (version radio group as designed, download link, file name), `version-list`, `checksum-verifier` (paste a code, compare with the selected version, messages announced through a live region; copy button), `app-info`.
5. Checksum comparison runs in the browser against values printed in the page. No AJAX endpoint is needed.
6. Output JSON-LD only when no known SEO plugin is already providing the same type; add a filter to switch it off.

The theme detects the plugin with `function_exists` on one public function and swaps the static patterns for the dynamic ones. It recommends the plugin through a dismissible admin notice only, as directory rules allow.

## Quality bars

These are pass/fail gates for the final phase. The design already meets most of them, so the main risk is losing them in conversion.

| Area | Requirement | How to check |
| --- | --- | --- |
| Responsive | No horizontal scroll from 320px to 1920px; nav collapses below 960px; wide tables scroll inside their own box; touch targets at least 44px | Playwright screenshots at 320, 390, 768, 1024, 1280 and 1920px for all six demo pages, compared side by side with the artboards |
| WCAG 2.2 AA | Text contrast 4.5:1 (3:1 for large text and UI borders) in every look × accent × mode; visible 3px focus ring; skip link; one `h1`, ordered headings; landmarks with labels; every control reachable and operable by keyboard; `prefers-reduced-motion` stops carousel autoplay and transitions; errors identified in text and tied to fields; status messages in live regions | axe-core on every demo page in light and dark with zero violations; a contrast script over all 24 look/accent/mode combinations; a manual keyboard pass |
| Technical SEO | `title-tag` support; semantic HTML5; one `h1` per template; breadcrumb markup on the download page; descriptive link text; image `alt`, `width` and `height`; no content hidden behind scripts; clean heading outline; JSON-LD from the plugin; no theme-added meta tags that clash with SEO plugins | Lighthouse SEO 100; Rich Results Test on plugin output; heading outline dump |
| Performance | No jQuery, no CSS or JS framework, no build step needed to use the theme; per-block CSS through `wp_enqueue_block_style`; scripts deferred and loaded only where their pattern is present; two font families at most, `font-display: swap`, hero font preloaded; hero image with `fetchpriority="high"`, the rest lazy | Lighthouse mobile: Performance 95+, LCP under 2.0s, CLS under 0.05, total blocking time under 100ms; front-page CSS under 40KB and JS under 8KB uncompressed |
| WordPress.org theme review | GPL-compatible code, fonts, icons and images; all strings translatable with the theme's text domain; all output escaped; unique prefix on functions and handles; no post types, shortcodes or custom blocks in the theme; no remote assets; no demo content that reads as real | Theme Check plugin with no errors or warnings; WordPress Coding Standards via PHPCS; theme unit test data import |
| Translation and RTL | Text domain loaded, patterns use translation functions, logical CSS properties (`margin-inline`, `padding-inline`) | Switch site to an RTL language and screenshot |

## Build phases

Nine phases, each ending in a commit and a check that must pass before the next starts. Phases 1 to 6 produce a theme that is complete without the plugin.

| # | Phase | Work | Done when | Suggested model |
| --- | --- | --- | --- | --- |
| 0 | Setup | Local WordPress (wp-env or similar) on the current release; empty theme and plugin folders; PHPCS, Theme Check, Playwright, axe-core installed; save all seven artboard files into `design/` in the repo; confirm version floors and which core blocks exist | Site runs, tools run, `design/` committed, a short `NOTES.md` records the version findings | Either |
| 1 | Tokens | `theme.json` for the Utility look; `dark.css`; toggle script and no-flash head script; self-hosted fonts; base element styles (headings, links, focus ring, buttons) | A test page of headings, text, buttons and cards matches `Main.dc.html` in light and dark; contrast script passes | Opus 5.5 |
| 2 | Frame | Header, simple header and footer parts; all templates; skip link; navigation overlay styling; sticky translucent header | Empty front page shows header and footer matching the design at 390 and 1280px; keyboard pass on the menu | Opus 5.5 |
| 3 | Core sections | Block styles for components; patterns for every section in `Main.dc.html`; carousel script; `landing-utility` full-page pattern | Front page built only from patterns matches the Utility landing artboard at all six widths; axe reports zero violations | Sonnet 5.5 |
| 4 | Extra sections | Patterns for sections A to K in `Sections.dc.html`; tabs fallback; alerts | A page containing all eleven matches the artboard; tabs work by keyboard and without JavaScript | Sonnet 5.5 |
| 5 | Download page | `page-download` template; static download card, after-download steps, checksum display with copy, file details, help card, breadcrumb | Download page matches `Download.dc.html`; copy button announces success | Sonnet 5.5 |
| 6 | Presets | `styles/game.json`, `styles/social.json`; color and typography variations; Game- and Social-only sections; four more full-page patterns; second-accent handling | Switching the style variation alone turns the Utility demo into a match for the Game and Social artboards; all 24 combinations pass contrast | Opus 5.5 for variation design, Sonnet 5.5 for patterns |
| 7 | Plugin | Settings screen, versions store, upload hashing, bindings, four dynamic blocks, JSON-LD, admin notice in theme | Entering one new version updates landing page, download page and schema; verifier accepts the right code and rejects a wrong one with the designed messages; theme still passes with the plugin off | Opus 5.5 |
| 8 | Hardening | Run every check in Quality bars; RTL pass; translation template; `readme.txt` for both; `screenshot.png`; licence list for fonts and icons; review against the current WordPress.org theme and plugin requirements pages | All gates pass; two zip files ready to submit | Opus 5.5 |

Rough size: about 30 section patterns, 6 full-page patterns, 9 templates, 3 parts, 3 looks, 4 to 6 accent sets, 4 scripts, and a plugin with 4 blocks.

## Instructions for the executing model

This section is written to the model that builds the theme. Read the whole plan first, then work one phase per session.

1. Read the design before writing anything. Open each `.dc.html` file in `design/` in full for the phase you are on. The `<helmet><style>` block holds the CSS; the markup inside `<x-dc>` holds structure and copy; the `<script type="text/x-dc">` block holds behaviour and sample data. `{{name}}` marks a value filled by that script.
2. Match the look by copying values, not by eye. Take colors, sizes, radii, shadows, spacing and breakpoints from the design CSS. If a value is missing from this plan, the design file wins.
3. Port semantics as they are. The design already uses real buttons, links, labels, landmarks, `aria-labelledby` on sections, live regions and a skip link. Keep each one.
4. Use core blocks and `theme.json` before custom CSS, and custom CSS before JavaScript. Never add a custom block, shortcode or post type to the theme.
5. Do not carry over design-tool parts: `support.js`, `<x-dc>`, `data-props`, the `DCLogic` class, or the simulated download progress.
6. Keep demo copy as editable placeholder text and keep the three demo app names. Do not invent statistics, reviews, press logos or download counts; use clearly marked placeholders such as "\[Your number\]".
7. Check current facts instead of trusting memory: the current WordPress version and its `theme.json` schema version, which core blocks exist, and the WordPress.org theme and plugin requirements. Record what you find in `NOTES.md`.
8. Verify each phase with the checks named in its "Done when" cell, using screenshots next to the artboard. Fix differences before moving on. Report what you could not verify instead of assuming it passed.
9. Keep changes small: one commit per pattern or component, with the artboard and section named in the message.
10. Stop and ask when a decision in "Open decisions" blocks you, or when a WordPress.org rule conflicts with this plan. Do not guess a theme name, slug or text domain.

Suggested opening prompt for each session: "Read `PLAN.md` and `NOTES.md`. Carry out phase N only. Read the listed design files in full first. Finish by running the phase's checks and summarising results and open issues in `NOTES.md`."

## Open decisions

- [ ] Theme name, slug and text domain. The name must be unused in the WordPress.org theme directory and must not contain "WordPress" or "theme".
- [ ] Plugin name and slug, under the same rules for the plugin directory.
- [ ] Author name and URI for both headers (Mozi2WP assumed).
- [ ] Whether iOS or desktop downloads need support in version 1. The design covers Android APK files only.
- [ ] Whether the newsletter section should connect to a specific service, or stay a slot for any form plugin as planned.
- [ ] Whether a `screenshot.png` should show the Utility look or a collage of all three.

One point to be aware of: a theme and plugin built around hosting APK files may draw extra questions in WordPress.org review; I have not confirmed a specific rule, so phase 8 must check the current guidelines. The readme should state that site owners are responsible for the files they host.
