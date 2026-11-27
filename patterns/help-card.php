<?php
/**
 * Title: Help links
 * Slug: appcave/help-card
 * Categories: appcave, text
 * Keywords: help, support, links, sidebar, install problems
 * Viewport Width: 400
 * Description: Sidebar card with arrow links to install help, permissions and the version history on the landing page. Source: design/Download.dc.html "Need help?".
 *
 * @package AppCave
 */

appcave_pattern_help_card(
	array(
		'links' => array(
			array( home_url( '/#help' ), __( 'Install problems', 'appcave' ) ),
			array( home_url( '/#safety' ), __( 'Permissions explained', 'appcave' ) ),
			array( home_url( '/#versions' ), __( 'Full version history', 'appcave' ) ),
		),
	)
);
