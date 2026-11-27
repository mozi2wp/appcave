<?php
/**
 * Title: Landing page: Social (Circlet)
 * Slug: appcave/landing-social
 * Categories: appcave-pages, appcave
 * Keywords: landing, page, social, chat, full page, circlet
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1280
 * Description: The full Social landing page with demo copy for a fictional chat app: hero, features, two splits, screenshots, app information, privacy and safety, install guide, versions, FAQ, follow links and a final call to action. Looks its best with the Social style variation. Source: design/Social-Main.dc.html.
 *
 * @package AppCave
 */

$appcave_download = home_url( '/download/' );

appcave_pattern_hero(
	array(
		'badge'   => __( 'New in 5.0: shared photo albums', 'appcave' ),
		'title'   => __( 'Group chats for the people who actually matter.', 'appcave' ),
		'lede'    => __( 'Circlet keeps your close friends and family in small private circles. No public feed, no follower counts — just conversations, plans and photos with your people.', 'appcave' ),
		'primary' => array( __( 'Download APK', 'appcave' ), $appcave_download ),
		'ghost'   => array( __( 'How we protect you', 'appcave' ), '#privacy' ),
		'facts'   => array(
			array( __( 'Version', 'appcave' ), '5.0.2' ),
			array( __( 'Size', 'appcave' ), __( '42 MB', 'appcave' ) ),
			array( __( 'Requires', 'appcave' ), __( 'Android 8.0+', 'appcave' ) ),
			array( __( 'Ages', 'appcave' ), __( '13 and up', 'appcave' ) ),
		),
		'note'    => array( 'people', __( 'Free forever · no ads in chats', 'appcave' ) ),
	)
);

appcave_pattern_features(
	array(
		'num'     => '01',
		'eyebrow' => __( 'Features', 'appcave' ),
		'title'   => __( 'Everything a close group needs', 'appcave' ),
		'lede'    => __( 'Built for small groups of people who know each other, not for going viral.', 'appcave' ),
		'items'   => array(
			array( 'users', __( 'Private circles', 'appcave' ), __( 'Invite-only groups of up to 50 people. Nobody can find a circle unless you share the link.', 'appcave' ) ),
			array( 'mic', __( 'Voice notes', 'appcave' ), __( 'Hold to record, swipe to cancel, and play back at 1.5× speed.', 'appcave' ) ),
			array( 'image', __( 'Shared albums', 'appcave' ), __( 'Everyone adds photos from the trip to one album, in full quality.', 'appcave' ) ),
			array( 'calendar', __( 'Plans and polls', 'appcave' ), __( 'Pick a time with a quick poll, then turn it into an event with reminders.', 'appcave' ) ),
			array( 'bell', __( 'Calm notifications', 'appcave' ), __( 'Get a quiet daily summary for busy circles, and real alerts only for mentions.', 'appcave' ) ),
			array( 'wifi', __( 'Works on slow networks', 'appcave' ), __( 'Data saver mode keeps chats smooth on 2G and patchy connections.', 'appcave' ) ),
		),
	)
);

appcave_pattern_split(
	array(
		'id'      => 'calm',
		'num'     => '02',
		'eyebrow' => __( 'Less noise', 'appcave' ),
		'title'   => __( 'Social, without the scrolling', 'appcave' ),
		'lede'    => __( 'There\'s no endless feed to get lost in. Open Circlet, catch up with your people, and get on with your day.', 'appcave' ),
		'checks'  => array(
			__( 'No public profiles or follower counts', 'appcave' ),
			__( 'No ads inside your conversations', 'appcave' ),
			__( '"Caught up" screen when you\'ve seen everything', 'appcave' ),
		),
		'button'  => array( __( 'See all features', 'appcave' ), '#features', 'ghost' ),
		'caption' => __( 'Lifestyle photo · 1200 × 900', 'appcave' ),
	)
);

appcave_pattern_split(
	array(
		'id'      => 'plans',
		'alt'     => true,
		'reverse' => true,
		'num'     => '03',
		'eyebrow' => __( 'Plan together', 'appcave' ),
		'title'   => __( 'From "we should meet up" to actually meeting', 'appcave' ),
		'lede'    => __( 'Polls settle the time, events send reminders, and the shared album collects the photos afterwards.', 'appcave' ),
		'checks'  => array(
			__( 'One-tap RSVP: going, maybe, can\'t', 'appcave' ),
			__( 'Adds to your phone\'s calendar', 'appcave' ),
		),
		'button'  => array( __( 'Download APK', 'appcave' ), $appcave_download, '' ),
		'caption' => __( 'Event screen render · 1200 × 900', 'appcave' ),
	)
);

// The screenshots are neutral placeholders: replace them with real app screens.
appcave_pattern_screenshots(
	array(
		'num'     => '04',
		'eyebrow' => __( 'Screenshots', 'appcave' ),
		'title'   => __( 'A closer look', 'appcave' ),
		'shots'   => array(
			array( 'screen-home.svg', __( 'All your circles', 'appcave' ) ),
			array( 'screen-duplicates.svg', __( 'Group chat', 'appcave' ) ),
			array( 'screen-large-files.svg', __( 'Events and polls', 'appcave' ) ),
			array( 'screen-bin.svg', __( 'Shared albums', 'appcave' ) ),
			array( 'screen-folders.svg', __( 'Voice notes and replies', 'appcave' ) ),
			array( 'screen-settings.svg', __( 'Privacy controls', 'appcave' ) ),
			array( 'screen-cache.svg', __( 'Calm notifications', 'appcave' ) ),
		),
	)
);

// Bracketed values are sample figures: replace them with real release data.
appcave_pattern_app_info(
	array(
		'num'     => '05',
		'eyebrow' => __( 'App information', 'appcave' ),
		'title'   => __( 'Everything about this release', 'appcave' ),
		'name'    => __( 'Circlet — Private Group Chat', 'appcave' ),
		'byline'  => __( 'Social · by Circlet Inc. (fictional)', 'appcave' ),
		'button'  => array( __( 'Download 42 MB', 'appcave' ), $appcave_download ),
		'facts'   => array(
			array( 'tag', __( 'Version', 'appcave' ), __( '5.0.2 (build 502)', 'appcave' ) ),
			array( 'package', __( 'File size', 'appcave' ), __( '42 MB', 'appcave' ) ),
			array( 'download', __( 'Downloads', 'appcave' ), __( '[Your number]', 'appcave' ) ),
			array( 'phone', __( 'Requires', 'appcave' ), __( 'Android 8.0 or newer', 'appcave' ) ),
			array( 'shield-check', __( 'Tested up to', 'appcave' ), __( 'Android 16', 'appcave' ) ),
			array( 'building', __( 'Publisher', 'appcave' ), __( 'Circlet Inc.', 'appcave' ) ),
			array( 'calendar', __( 'Last updated', 'appcave' ), __( '21 Oct 2026', 'appcave' ) ),
			array( 'message', __( 'Category', 'appcave' ), __( 'Social · Messaging', 'appcave' ) ),
			array( 'person', __( 'Age requirement', 'appcave' ), __( '13 and up', 'appcave' ) ),
			array( 'lock', __( 'Encryption', 'appcave' ), __( 'End-to-end for chats', 'appcave' ) ),
			array( 'no-ads', __( 'Ads', 'appcave' ), __( 'None inside chats', 'appcave' ) ),
			array( 'globe', __( 'Languages', 'appcave' ), __( 'English, Urdu, Hindi, Arabic +20', 'appcave' ) ),
		),
		'foot'    => __( 'Sample figures for a fictional app. Replace them with your release data.', 'appcave' ),
	)
);

appcave_pattern_safety(
	array(
		'id'          => 'privacy',
		'alt'         => false,
		'num'         => '06',
		'eyebrow'     => __( 'Privacy and safety', 'appcave' ),
		'title'       => __( 'You\'re in control of who sees what', 'appcave' ),
		'items'       => array(
			array( 'lock', __( 'Encrypted chats', 'appcave' ), __( 'Messages, voice notes and photos are end-to-end encrypted. Not even we can read them.', 'appcave' ) ),
			array( 'search-off', __( 'Not searchable', 'appcave' ), __( 'People can only reach you through an invite or a username you share.', 'appcave' ) ),
			array( 'no-ads', __( 'Block and report', 'appcave' ), __( 'Two taps from any message. Reports go to a human review team.', 'appcave' ) ),
			array( 'download', __( 'Your data, your call', 'appcave' ), __( 'Export everything or delete your account from settings, any time.', 'appcave' ) ),
			array( 'person', __( 'Teen protections', 'appcave' ), __( 'Accounts under 18 start private, with stricter invite rules by default.', 'appcave' ) ),
			array( 'heart', __( 'Kind by design', 'appcave' ), __( 'No likes or public counts, so there\'s nothing to compete over.', 'appcave' ) ),
		),
		'perms_title' => __( 'Permissions, and why', 'appcave' ),
		'perms'       => array(
			array( 'contact', __( 'Contacts', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only if you choose "Find friends". Numbers are matched as anonymous codes.', 'appcave' ) ),
			array( 'mic', __( 'Microphone and camera', 'appcave' ), 'badge-neutral', __( 'Optional', 'appcave' ), __( 'Only while you record a voice note or take a photo.', 'appcave' ) ),
			array( 'image', __( 'Photos', 'appcave' ), 'badge-neutral', __( 'Selected only', 'appcave' ), __( 'You pick which photos to share. The app never scans your gallery.', 'appcave' ) ),
		),
		'never'       => array( __( 'Background location', 'appcave' ), __( 'SMS', 'appcave' ), __( 'Call logs', 'appcave' ) ),
		'card'        => array(
			'icon'       => 'shield-check',
			'title'      => __( 'Get Circlet only from here', 'appcave' ),
			'paragraphs' => array(
				esc_html__( 'Copies on other sites can be changed to read your messages. Check the file\'s SHA-256 code on the download page before installing.', 'appcave' ),
			),
			'button'     => array( __( 'Go to download page', 'appcave' ), $appcave_download, 'ghost' ),
		),
	)
);

appcave_pattern_install_steps(
	array(
		'alt'          => true,
		'num'          => '07',
		'eyebrow'      => __( 'Install guide', 'appcave' ),
		'title'        => __( 'Install in three steps', 'appcave' ),
		'steps'        => array(
			array( __( 'Download the APK', 'appcave' ), esc_html__( 'Tap', 'appcave' ) . ' <strong>' . esc_html__( 'Download APK', 'appcave' ) . '</strong>. ' . esc_html__( 'The file is 42 MB.', 'appcave' ) ),
			array( __( 'Allow this one install', 'appcave' ), esc_html__( 'If asked, allow your browser in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Apps › Special access › Install unknown apps', 'appcave' ) . '</code>.' ),
			array( __( 'Sign up with your number', 'appcave' ), esc_html__( 'Open Circlet, verify your phone number, then create or join a circle.', 'appcave' ) ),
		),
		'warning_html' => '<strong>' . esc_html__( 'We\'ll never ask for your verification code.', 'appcave' ) . '</strong> ' . esc_html__( 'Anyone who messages you asking for it is trying to take over your account. Switch "Install unknown apps" back off after installing.', 'appcave' ),
	)
);

appcave_pattern_versions(
	array(
		'num'     => '08',
		'eyebrow' => __( 'Updates', 'appcave' ),
		'title'   => __( 'Version history', 'appcave' ),
		'url'     => $appcave_download,
		'rows'    => array(
			array( '5.0.2', __( 'Oct 2026', 'appcave' ), __( '42 MB', 'appcave' ), __( 'Shared albums, faster photo uploads', 'appcave' ) ),
			array( '4.9.0', __( 'Sep 2026', 'appcave' ), __( '40 MB', 'appcave' ), __( 'Events with RSVP and reminders', 'appcave' ) ),
			array( '4.8.3', __( 'Aug 2026', 'appcave' ), __( '39 MB', 'appcave' ), __( 'Data saver mode for slow networks', 'appcave' ) ),
		),
	)
);

appcave_pattern_accordion(
	array(
		'id'      => 'faq',
		'alt'     => true,
		'num'     => '09',
		'eyebrow' => __( 'FAQ', 'appcave' ),
		'title'   => __( 'Frequently asked questions', 'appcave' ),
		'items'   => array(
			array( __( 'Is Circlet free?', 'appcave' ), esc_html__( 'Yes, and there are no ads in your chats. An optional supporter plan adds extra storage for albums.', 'appcave' ) ),
			array( __( 'Do my friends need Circlet too?', 'appcave' ), esc_html__( 'Yes. Send them an invite link from any circle; it opens this page so they can install safely.', 'appcave' ) ),
			array( __( 'Can I move my chats to a new phone?', 'appcave' ), esc_html__( 'Turn on encrypted backup in', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Chats › Backup', 'appcave' ) . '</code>, ' . esc_html__( 'then sign in on the new phone and restore.', 'appcave' ) ),
			array( __( 'I\'m not getting the verification code', 'appcave' ), esc_html__( 'Check the number and country code, wait two minutes, then tap "Call me instead". Signal-blocking apps can also stop the message.', 'appcave' ) ),
			array( __( 'How do I report someone?', 'appcave' ), esc_html__( 'Press and hold any message, then tap Report. You can block the person at the same time.', 'appcave' ) ),
			array( __( 'How do I delete my account?', 'appcave' ), esc_html__( 'Go to', 'appcave' ) . ' <code>' . esc_html__( 'Settings › Account › Delete account', 'appcave' ) . '</code>. ' . esc_html__( 'Your data is removed within 30 days.', 'appcave' ) ),
		),
	)
);

appcave_pattern_community(
	array(
		'num'     => '10',
		'eyebrow' => __( 'Stay in touch', 'appcave' ),
		'title'   => __( 'Follow Circlet', 'appcave' ),
		'links'   => array(
			array( 'camera', 'Instagram', __( 'Tips and stories', 'appcave' ) ),
			array( 'megaphone', 'X', __( 'Product news', 'appcave' ) ),
			array( 'help-chat', __( 'Help center', 'appcave' ), __( 'Guides and support', 'appcave' ) ),
		),
	)
);

appcave_pattern_cta(
	array(
		'title' => __( 'Start your first circle', 'appcave' ),
		'lede'  => __( 'Version 5.0.2 · 42 MB · Android 8.0+ · Ages 13+', 'appcave' ),
		'label' => __( 'Download APK', 'appcave' ),
		'url'   => $appcave_download,
		'class' => 'appcave-cta--people',
	)
);
