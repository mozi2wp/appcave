# AppCave – WordPress Block Theme for App Landing Pages, APK Downloads and Game Hub Sites

**AppCave** is a free, GPL-licensed WordPress block theme for building an **app landing page**, an **APK download page** and a **game fan / buying-guide site**, with no page builder. Every section is a block pattern you can edit in the Site Editor, so it works with WordPress's full site editing (FSE) out of the box.

![AppCave WordPress theme screenshot](screenshot.png)

- **Theme:** AppCave 1.1.0 · **Requires:** WordPress 7.1+, PHP 7.4+ · **License:** GPLv2 or later
- **Optional companion plugin:** AppCave Kit (app versions, checksums, structured data)
- **Made by:** [Mozi2WP](https://profiles.wordpress.org/mozi2wp/)

## Features

- **Four switchable looks** (theme.json style variations): *Utility*, *Game*, *Social* and *Hub*, each with its own fonts, shapes and accent palettes.
- **Light, dark and automatic colour modes**, with a header toggle. The visitor's choice stays in their own browser.
- **70+ block patterns:** hero with phone mockup, features, screenshot carousel, install steps, compatibility, version history, safety and permissions, FAQ (core Accordion), troubleshooting, reviews, stats, tabs (core Tabs), video, changelog, alerts and calls to action.
- **APK download page template:** breadcrumbs, download card, SHA-256 checksum with a copy button, file details and after-download steps.
- **Game hub look:** fan and affiliate notice, where-to-buy store table with platform tabs, PC release tracker, filterable "games like…" grid, buy box, quick answer, author box and a guide template with an "On this page" box.
- **Affiliate-ready:** store links use `rel="sponsored nofollow"` as search engines ask.
- **Accessible:** skip link, visible focus, labelled landmarks, keyboard-operable carousel, tabs and filters, reduced-motion support. Automated axe checks for WCAG 2.2 AA in every look and mode.
- **Fast and private:** no jQuery, no framework, self-hosted fonts, per-block CSS and JS loaded only where it's used, no requests to other sites.
- **Translation-ready and RTL-ready.**

## Who it's for

- Developers and indie makers who need a **landing page for an Android app**
- Sites that host **APK downloads** and want a clear, trustworthy download page
- **Game fan sites, deals sites and affiliate buying guides**

## Installation

**From WordPress (after approval):** Appearance → Themes → Add New Theme → search for "AppCave" → Install → Activate.

**From this repository:**

1. Download the release zip (or run `npm run zip`, which writes it to `dist/`).
2. In WordPress, go to Appearance → Themes → Add New Theme → Upload Theme.
3. Activate AppCave, then pick a look under Appearance → Editor → Styles.

See [readme.txt](readme.txt) for page setup, the Hub look and the FAQ.

## Development

Windows CMD, from the theme folder:

```
composer install
npm install
composer lint
npm test
npm run test:hub
npm run zip
```

| Command | What it does |
| --- | --- |
| `composer lint` | PHP_CodeSniffer with WordPress Coding Standards |
| `npm test` | Playwright + axe-core checks (layout, accessibility, no remote assets) |
| `npm run test:hub` | Hub look checks (set Styles to Hub first) |
| `npm run pot` | Rebuilds the translation template |
| `npm run zip` | Minifies assets and builds the release zip (files in `.distignore` are left out) |

## Credits

Fonts are under the SIL Open Font License 1.1, and the icons follow Lucide (ISC). The full list is under "Resources" in [readme.txt](readme.txt).

## License

AppCave is distributed under the terms of the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
