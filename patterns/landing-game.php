<?php
/**
 * Title: Landing page: Game (Cloudhop)
 * Slug: appcave/landing-game
 * Categories: appcave-pages, appcave
 * Keywords: landing, page, game, full page, cloudhop
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The full Game landing page with demo copy for a fictional game: hero, features, two splits, screenshots, game info, system requirements, install guide, versions, safety and fair play, FAQ, community and a final call to action. Looks its best with the Game style variation. Source: design/Game-Main.dc.html.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );

appcave_pattern_hero(
	array(
		'badge'   => __( 'Season 3: Lantern Festival is live', 'appcave' ),
		'title'   => __( 'Hop, dash and glide across a world above the clouds.', 'appcave' ),
		'lede'    => __( 'Cloudhop is a one-thumb endless runner. Leap between floating islands, grab lanterns, dodge storms and chase your best score — online or off.', 'appcave' ),
		'primary' => array( __( 'Download free', 'appcave' ), $appcave_download ),
		'ghost'   => array( __( 'See gameplay', 'appcave' ), '#screens' ),
		'facts'   => array(
			array( __( 'Version', 'appcave' ), '3.2.0' ),
			array( __( 'Size', 'appcave' ), __( '186 MB', 'appcave' ) ),
			array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
			array( __( 'Rated', 'appcave' ), __( 'Everyone', 'appcave' ) ),
		),
		'note'    => array( 'info', __( 'Free to play. Optional in-app purchases for cosmetic items only.', 'appcave' ) ),
	)
);

appcave_pattern_features(
	array(
		'num'     => '01',
		'eyebrow' => __( 'Features', 'appcave' ),
		'title'   => __( 'Easy to pick up, hard to put down', 'appcave' ),
		'lede'    => __( 'Short runs for the bus ride, long streaks for the weekend.', 'appcave' ),
		'items'   => array(
			array( 'bolt', __( 'Endless runs', 'appcave' ), __( 'Every run builds a new route of islands, gaps and storms.', 'appcave' ) ),
			array( 'calendar-check', __( 'Daily missions', 'appcave' ), __( 'Three fresh goals each day, with rewards for keeping a streak.', 'appcave' ) ),
			array( 'plus-circle', __( 'Power-ups', 'appcave' ), __( 'Glide wings, lantern magnets and bubble shields change every run.', 'appcave' ) ),
			array( 'offline', __( 'Plays offline', 'appcave' ), __( 'No connection needed. Missions and progress sync when you\'re back online.', 'appcave' ) ),
			array( 'trophy', __( 'Weekly leagues', 'appcave' ), __( 'Climb a league of 30 players near your level. Fresh start every Monday.', 'appcave' ) ),
			array( 'cloud-download', __( 'Cloud save', 'appcave' ), __( 'Switch phones without losing outfits, coins or your high score.', 'appcave' ) ),
		),
	)
);

appcave_pattern_split(
	array(
		'id'      => 'seasons',
		'num'     => '02',
		'eyebrow' => __( 'Seasons', 'appcave' ),
		'title'   => __( 'A new world every season', 'appcave' ),
		'lede'    => __( 'Each season brings a new island theme, music, missions and a free reward track. Play at your own pace — nothing is time-gated behind payment.', 'appcave' ),
		'checks'  => array(
			__( 'New island theme and soundtrack', 'appcave' ),
			__( 'Free 40-level reward track', 'appcave' ),
			__( 'Limited events every weekend', 'appcave' ),
		),
		'button'  => array( __( 'See the new season', 'appcave' ), '#screens', 'ghost' ),
		'caption' => __( 'Season key art · 1200 × 900', 'appcave' ),
	)
);

appcave_pattern_split(
	array(
		'id'      => 'style',
		'alt'     => true,
		'reverse' => true,
		'num'     => '03',
		'eyebrow' => __( 'Style', 'appcave' ),
		'title'   => __( 'Collect outfits, gliders and trails', 'appcave' ),
		'lede'    => __( 'Earn over 60 looks just by playing. Everything you can buy is cosmetic, so it never makes runs easier.', 'appcave' ),
		'checks'  => array(
			__( 'Unlock most items with coins you earn', 'appcave' ),
			__( 'No pay-to-win upgrades', 'appcave' ),
		),
		'button'  => array( __( 'Download free', 'appcave' ), $appcave_download, '' ),
		'caption' => __( 'Outfit lineup art · 1200 × 900', 'appcave' ),
	)
);

// The screenshots are neutral placeholders: replace them with real game screens.
appcave_pattern_screenshots(
	array(
		'num'     => '04',
		'eyebrow' => __( 'Screenshots', 'appcave' ),
		'title'   => __( 'Take a look inside', 'appcave' ),
		'shots'   => array(
			array( 'screen-home.svg', __( 'Main menu', 'appcave' ) ),
			array( 'screen-duplicates.svg', __( 'Endless runs', 'appcave' ) ),
			array( 'screen-large-files.svg', __( 'Outfits and gliders', 'appcave' ) ),
			array( 'screen-bin.svg', __( 'Daily missions', 'appcave' ) ),
			array( 'screen-folders.svg', __( 'Lantern Festival', 'appcave' ) ),
			array( 'screen-cache.svg', __( 'Weekly league', 'appcave' ) ),
			array( 'screen-settings.svg', __( 'Power-ups', 'appcave' ) ),
		),
	)
);

// Bracketed values are sample figures: replace them with real release data.
appcave_pattern_app_info(
	array(
		'num'     => '05',
		'eyebrow' => __( 'Game info', 'appcave' ),
		'title'   => __( 'Everything about this release', 'appcave' ),
		'name'    => __( 'Cloudhop — Endless Sky Runner', 'appcave' ),
		'byline'  => __( 'Arcade · by Cloudhop Studio (fictional)', 'appcave' ),
		'button'  => array( __( 'Download 186 MB', 'appcave' ), $appcave_download ),
		'facts'   => array(
			array( 'tag', __( 'Version', 'appcave' ), __( '3.2.0 (build 320)', 'appcave' ) ),
			array( 'package', __( 'Download size', 'appcave' ), __( '186 MB (no extra data)', 'appcave' ) ),
			array( 'download', __( 'Downloads', 'appcave' ), __( '[Your number]', 'appcave' ) ),
			array( 'phone', __( 'Requires', 'appcave' ), __( 'Android 8.0 or newer', 'appcave' ) ),
			array( 'shield-check', __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
			array( 'building', __( 'Developer', 'appcave' ), __( 'Cloudhop Studio', 'appcave' ) ),
			array( 'calendar', __( 'Last updated', 'appcave' ), __( '28 Oct 2026', 'appcave' ) ),
			array( 'gamepad', __( 'Genre', 'appcave' ), __( 'Arcade · Endless runner', 'appcave' ) ),
			array( 'age-rating', __( 'Age rating', 'appcave' ), __( 'Everyone', 'appcave' ) ),
			array( 'cart', __( 'In-app purchases', 'appcave' ), __( 'Optional · cosmetic only', 'appcave' ) ),
			array( 'wifi-off', __( 'Internet', 'appcave' ), __( 'Not needed to play', 'appcave' ) ),
			array( 'globe', __( 'Languages', 'appcave' ), __( 'English, Urdu, Spanish +14', 'appcave' ) ),
		),
		'foot'    => __( 'Sample figures for a fictional game. Replace them with your release data.', 'appcave' ),
	)
);

appcave_pattern_requirements(
	array(
		'num'     => '06',
		'eyebrow' => __( 'Requirements', 'appcave' ),
		'title'   => __( 'Will it run on my phone?', 'appcave' ),
		'lede'    => __( 'Most phones from the last five years run it smoothly. Recommended specs unlock 60 fps and high effects.', 'appcave' ),
		'rows'    => array(
			array( __( 'Android', 'appcave' ), '8.0', __( '12 or newer', 'appcave' ) ),
			array( __( 'Memory (RAM)', 'appcave' ), __( '3 GB', 'appcave' ), __( '6 GB', 'appcave' ) ),
			array( __( 'Free storage', 'appcave' ), __( '400 MB', 'appcave' ), __( '1 GB', 'appcave' ) ),
			array( __( 'Graphics', 'appcave' ), 'OpenGL ES 3.0', 'Vulkan 1.1' ),
			array( __( 'Frame rate', 'appcave' ), __( '30 fps', 'appcave' ), __( '60 fps', 'appcave' ) ),
		),
	)
);

appcave_pattern_install_steps(
	array(
		'alt'          => true,
		'num'          => '07',
		'eyebrow'      => __( 'Install guide', 'appcave' ),
		'title'        => __( 'Install in three steps', 'appcave' ),
		'lede'         => __( 'The game is a single 186 MB APK. Use Wi-Fi if you can.', 'appcave' ),
		'steps'        => array(
			array( __( 'Download the APK', 'appcave' ), esc_html__( 'Tap', 'appcave' ) . ' <strong>' . esc_html__( 'Download free', 'appcave' ) . '</strong> ' . esc_html__( 'and wait for the 186 MB file to finish.', 'appcave' ) ),
			array( __( 'Allow this one install', 'appcave' ), esc_html__( 'If asked, allow your browser in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code>.' ),
			array( __( 'Install and play', 'appcave' ), esc_html__( 'Open the file, tap', 'appcave' ) . ' <strong>' . esc_html__( 'Install', 'appcave' ) . '</strong>, ' . esc_html__( 'then', 'appcave' ) . ' <strong>' . esc_html__( 'Play', 'appcave' ) . '</strong>. ' . esc_html__( 'No account needed to start.', 'appcave' ) ),
		),
		'warning_html' => '<strong>' . esc_html__( 'Only download Cloudhop from this site.', 'appcave' ) . '</strong> ' . esc_html__( '"Modded" versions promising free coins often carry malware. Switch "Install unknown apps" back off after installing.', 'appcave' ),
	)
);

appcave_pattern_versions(
	array(
		'num'     => '08',
		'eyebrow' => __( 'Updates', 'appcave' ),
		'title'   => __( 'Version history', 'appcave' ),
		'url'     => $appcave_download,
		'rows'    => array(
			array( '3.2.0', __( 'Oct 2026', 'appcave' ), __( '186 MB', 'appcave' ), __( 'Season 3: Lantern Festival, new glider', 'appcave' ) ),
			array( '3.1.4', __( 'Sep 2026', 'appcave' ), __( '181 MB', 'appcave' ), __( 'Smoother frame rate on older phones', 'appcave' ) ),
			array( '3.1.0', __( 'Aug 2026', 'appcave' ), __( '179 MB', 'appcave' ), __( 'Weekly leagues, cloud save', 'appcave' ) ),
		),
	)
);

appcave_pattern_safety(
	array(
		'num'     => '09',
		'eyebrow' => __( 'Safety and fair play', 'appcave' ),
		'title'   => __( 'Fun for the whole family', 'appcave' ),
		'perms'   => array(
			array( 'wifi', __( 'Internet', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'For leagues and cloud save. The game plays fully offline.', 'appcave' ) ),
			array( 'vibrate', __( 'Vibration', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Light haptics when you land a jump. Turn off in settings.', 'appcave' ) ),
			array( 'bell', __( 'Notifications', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Mission reminders only. Off by default.', 'appcave' ) ),
		),
		'never'   => array( __( 'Contacts', 'appcave' ), __( 'Location', 'appcave' ), __( 'Camera', 'appcave' ), __( 'Microphone', 'appcave' ), __( 'SMS', 'appcave' ) ),
		'card'    => array(
			'icon'       => 'lock',
			'title'      => __( 'Parent-friendly purchases', 'appcave' ),
			'paragraphs' => array(
				esc_html__( 'Every purchase asks for confirmation, and you can turn purchases off completely with a PIN in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Family', 'appcave' ) . '</code>.',
			),
			'checks'     => array(
				__( 'No loot boxes or random paid rewards', 'appcave' ),
				__( 'No chat with strangers', 'appcave' ),
				__( 'Optional rewarded ads only — never forced', 'appcave' ),
			),
		),
	)
);

appcave_pattern_accordion(
	array(
		'id'      => 'faq',
		'num'     => '10',
		'eyebrow' => __( 'FAQ', 'appcave' ),
		'title'   => __( 'Questions players ask', 'appcave' ),
		'items'   => array(
			array( __( 'Is Cloudhop free?', 'appcave' ), esc_html__( 'Yes. You can play everything for free. Optional purchases are cosmetic and never affect gameplay.', 'appcave' ) ),
			array( __( 'Will I lose my progress if I update?', 'appcave' ), esc_html__( 'No. Install the new version over the old one and your progress stays. Turn on cloud save to keep it across phones.', 'appcave' ) ),
			array( __( 'The game lags on my phone. What can I do?', 'appcave' ), esc_html__( 'Open', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Graphics', 'appcave' ) . '</code> ' . esc_html__( 'and choose Battery saver. Closing other apps and turning off battery saver mode on your phone also helps.', 'appcave' ) ),
			array( __( '"App not installed" error', 'appcave' ), esc_html__( 'Make sure you have at least 400 MB free and that the download finished (186 MB). If an older copy came from another site, uninstall it first.', 'appcave' ) ),
			array( __( 'Is it safe for kids?', 'appcave' ), esc_html__( 'It\'s rated for everyone, has no open chat, and purchases can be locked with a PIN. See', 'appcave' ) . ' <a href="#safety">' . esc_html__( 'Safety and fair play', 'appcave' ) . '</a>.' ),
			array( __( 'Can I play on PC or iPhone?', 'appcave' ), esc_html__( 'Not yet. Cloudhop is on Android phones and tablets for now.', 'appcave' ) ),
		),
	)
);

appcave_pattern_community(
	array(
		'alt'     => true,
		'num'     => '11',
		'eyebrow' => __( 'Community', 'appcave' ),
		'title'   => __( 'Join other players', 'appcave' ),
		'lede'    => __( 'Share high scores, get event news and vote on the next season.', 'appcave' ),
		'links'   => array(
			array( 'chat', 'Discord', __( 'Player community', 'appcave' ) ),
			array( 'video', 'YouTube', __( 'Trailers and tips', 'appcave' ) ),
			array( 'camera', 'Instagram', __( 'Fan art and events', 'appcave' ) ),
		),
	)
);

appcave_pattern_cta(
	array(
		'title' => __( 'Ready for your first run?', 'appcave' ),
		'lede'  => __( 'Version 3.2.0 · 186 MB · Android 8.0+ · Rated Everyone', 'appcave' ),
		'label' => __( 'Download free', 'appcave' ),
		'url'   => $appcave_download,
	)
);
