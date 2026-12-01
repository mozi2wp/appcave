=== AppCave ===
Contributors: mozi2wp
Requires at least: 7.1
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme for app landing pages, APK download pages and game hub sites. Four looks, light and dark modes, and 60+ editable patterns.

== Description ==

AppCave is a free block theme for building an app landing page and an APK download page for one Android app, with no page builder. Every section is a pattern you can edit in the Site Editor. A fourth look, Hub, turns it into a game fan site with a where-to-buy page, a PC release tracker, a "games like…" list and buying guides.

* Four looks, chosen under Appearance > Editor > Styles: Utility (the default), Game, Social and Hub. Each look has its own fonts, shapes and colours; Utility, Game and Social offer four accent colours, Hub three palettes (Sunset, Night City, Frontier).
* Light, dark and automatic colour modes. Visitors switch with the button in the header; their choice is remembered in their browser only.
* About 35 section patterns in the "App Landing" category: hero with phone mockup, features, screenshots carousel, install steps, compatibility, version history, safety and permissions, FAQ, troubleshooting, reviews, stats, logo strip, tabs, video, changelog, newsletter slot, alerts, final call to action and more.
* Six full-page patterns in "App Landing: full pages": a landing page and a download page for each look.
* Hub look: about 25 patterns in the "Hub" category (fan and affiliate notice, hero with platform status, quick facts, edition cards, store table with platform tabs, PC release tracker, filterable similar-games grid, latest guides, quick answer, buy box, author box), four full-page patterns (home, where to buy, release tracker, games like…), a "Hub page" template and a "Hub guide" post template with an "On this page" box and related guides.
* A "Download page" template with breadcrumbs, a download card, after-download steps, the official SHA-256 checksum with a copy button, file details and a help card.
* Built for accessibility: skip link, visible focus ring, labelled landmarks and sections, keyboard-operable carousel and tabs, reduced-motion support, and contrast checked in every look, accent and mode.
* Fast: no jQuery, no framework, fonts hosted in the theme, scripts and section styles load only on pages that use them.

All demo text, numbers and reviews are placeholders in [brackets]. Replace them with your own.

= The AppCave Kit plugin (optional) =

The theme works fully on its own. The free AppCave Kit plugin, from the WordPress.org plugin directory, adds app data you enter once (versions, file sizes, checksums), a version picker, a version history table, a checksum checker and structured data for search engines. When it is active, the theme's patterns use it automatically.

= Files you host =

AppCave only lays out pages. You are responsible for the app files you offer for download, for having the right to distribute them, and for the accuracy of the checksums and details you publish.

= Affiliate links and trademarks (Hub look) =

Store buttons in the Hub patterns are placeholders marked rel="sponsored nofollow", as search engines ask for paid links. Replace them with your own affiliate links and keep the notice and disclosure, which many affiliate programmes and consumer laws require. The Hub demo text uses a made-up game ("Open City 6") and made-up studio and game names. Replace the names, prices ([PRICE]) and dates with your own, and check the facts before you publish. If you write about a real game, keep the "not affiliated" notice in the header and footer.

= Privacy =

AppCave does not collect, store or send any personal data, and it makes no requests to other sites. The light/dark choice is saved in the visitor's own browser (localStorage key "appcave-color-mode") and never leaves it. The "Hub guide" template shows the author's avatar with WordPress's own avatar blocks; when avatars are on (Settings > Discussion), WordPress loads them from Gravatar. The newsletter pattern is an empty slot: if you place a form plugin's block in it, that plugin's privacy terms apply.

== Installation ==

1. In your admin, go to Appearance > Themes > Add New Theme, search for "AppCave", then install and activate it.
2. Go to Settings > Reading and set "Your homepage displays" to "A static page". Create a page for it.
3. Edit that page, open the block inserter > Patterns > "App Landing: full pages", and insert "Landing page: Utility (Kitebox)" (or the Game or Social one).
4. Create a page with the slug "download", choose the "Download page" template, and insert one of the download page patterns.
5. Replace the demo app name, text, screenshots and links with your own.

== Frequently Asked Questions ==

= How do I switch to the Game or Social look? =

Appearance > Editor > Styles > Browse styles. Choose a look, then an accent colour palette for that look.

= Can I offer iOS or desktop downloads? =

Version 1 is designed for Android APK files. You can link any file from the download buttons, but the copy and layout assume an Android app.

= Does the theme process the newsletter form? =

No. Themes on WordPress.org may not process forms. Add the form block of a newsletter or form plugin to the newsletter section's slot.

= How do I set up a Hub site? =

Choose Styles > Hub. Create pages with the "Hub page" template and insert a Hub full-page pattern (Patterns > Pages). For the home page, edit the Front Page template, replace the header and footer with "Header (Hub)" and "Footer (Hub)", and insert "Landing page: Hub". For guides, give posts the "Hub guide" template, insert "Guide article: Hub" and write an excerpt (it is shown as the one-line answer).

= Does the Hub look send sign-up emails? =

No. The sign-up boxes are slots for a newsletter or form plugin's block, like the newsletter pattern.

= Why does the download button lead to a missing file? =

The demo links to a placeholder address. Select the button in the editor and set the link to your APK file, or install AppCave Kit and enter your versions there.

== Changelog ==

= 1.1.0 =
* First release on WordPress.org.
* New Hub look for game fan and buying-guide sites: three palettes, Anton, Inter and JetBrains Mono fonts, light and dark values, Hub header and footer, about 25 section patterns, four full-page patterns, "Hub page" and "Hub guide" templates.
* New colour slot accent-3 and section heading, eyebrow and display-case settings in every look (no visible change in Utility, Game and Social).

= 1.0.0 =
* Internal release, not published.

== Upgrade Notice ==

= 1.1.0 =
First release.

== Resources ==

AppCave WordPress Theme, Copyright 2026 Mozi2WP.
AppCave is distributed under the terms of the GNU GPL v2 or later.

Fonts (all SIL Open Font License 1.1, https://openfontlicense.org/; each font folder holds its OFL.txt):
* Plus Jakarta Sans, Copyright 2020 The Plus Jakarta Sans Project Authors, OFL 1.1, https://github.com/tokotype/PlusJakartaSans
* Inter, Copyright 2016 The Inter Project Authors, OFL 1.1, https://github.com/rsms/inter
* Baloo 2, Copyright 2019 The Baloo 2 Project Authors, OFL 1.1, https://github.com/EkType/Baloo2
* Nunito, Copyright 2014 The Nunito Project Authors, OFL 1.1, https://github.com/googlefonts/nunito
* Outfit, Copyright 2021 The Outfit Project Authors, OFL 1.1, https://github.com/Outfitio/Outfit-Fonts
* DM Sans, Copyright 2014 The DM Sans Project Authors, OFL 1.1, https://github.com/googlefonts/dm-fonts
* Anton, Copyright 2020 The Anton Project Authors, OFL 1.1, https://github.com/googlefonts/AntonFont
* JetBrains Mono, Copyright 2020 The JetBrains Mono Project Authors, OFL 1.1, https://github.com/JetBrains/JetBrainsMono

Icons:
* assets/icons/*.svg and the sun and moon icons in functions.php: line icons drawn for AppCave in the style of Lucide; several shapes follow Lucide icons. Lucide, Copyright Lucide Contributors, ISC License, https://lucide.dev/license (portions Copyright 2013-2022 Cole Bemis, Feather, MIT License, https://github.com/feathericons/feather).

Images:
* assets/images/*.svg (placeholder screenshots, hero screen, video poster, media placeholder, Hub hero scene): Copyright 2026 Mozi2WP, GPLv2 or later, drawn for this theme.
* screenshot.png: Copyright 2026 Mozi2WP, GPLv2 or later, a capture of this theme's own demo page.
