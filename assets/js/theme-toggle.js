/**
 * AppCave light/dark toggle.
 *
 * Works with any button carrying data-appcave-toggle (the "Light/dark toggle"
 * Button block style renders one). The saved choice is applied before first
 * paint by the inline head script; this file only handles clicks and labels.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var KEY = 'appcave-color-mode';
	var labels = window.appcaveToggle || {
		toDark: 'Switch to dark theme',
		toLight: 'Switch to light theme',
	};
	var mq = window.matchMedia ? window.matchMedia( '(prefers-color-scheme: dark)' ) : null;

	function isDark() {
		var mode = root.getAttribute( 'data-theme' );
		return 'dark' === mode || ( 'light' !== mode && !! mq && mq.matches );
	}

	function buttons() {
		return document.querySelectorAll( '[data-appcave-toggle]' );
	}

	function sync() {
		var label = isDark() ? labels.toLight : labels.toDark;
		Array.prototype.forEach.call( buttons(), function ( btn ) {
			btn.setAttribute( 'aria-label', label );
			btn.setAttribute( 'title', label );
		} );
	}

	function toggle() {
		var next = isDark() ? 'light' : 'dark';
		root.setAttribute( 'data-theme', next );
		try {
			window.localStorage.setItem( KEY, next );
		} catch ( e ) {}
		sync();
	}

	document.addEventListener( 'click', function ( event ) {
		var target = event.target.closest ? event.target.closest( '[data-appcave-toggle]' ) : null;
		if ( target ) {
			event.preventDefault();
			toggle();
		}
	} );

	if ( mq ) {
		if ( mq.addEventListener ) {
			mq.addEventListener( 'change', sync );
		} else if ( mq.addListener ) {
			mq.addListener( sync );
		}
	}

	sync();

	// Hub header: tell the CSS how tall the notice bar is, so the notice
	// scrolls away and the header bar below it stays at the top.
	var notice = document.querySelector( '.appcave-header > .appcave-hub-notice' );
	if ( notice && window.ResizeObserver ) {
		var header = notice.parentNode;
		new window.ResizeObserver( function () {
			header.style.setProperty( '--appcave-notice-h', notice.offsetHeight + 'px' );
		} ).observe( notice );
	}
}() );
