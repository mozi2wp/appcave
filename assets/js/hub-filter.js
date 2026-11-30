/**
 * AppCave Hub: filters for the "games like" grid (pattern appcave/hub-games).
 *
 * Each filter button carries the class appcave-filter-{group}-{value}
 * (group "plat" or "set", value "all" or a slug); each game card carries
 * appcave-plat-{slug} and appcave-set-{slug}. A card is shown when it matches
 * the pressed button of every group. Without this script the filter rows are
 * hidden (hub.css) and every card is shown.
 */
( function () {
	'use strict';

	var text = window.appcaveHubFilter || {
		one: '%d game',
		many: '%d games',
	};

	function keyOf( el ) {
		var match = /(?:^|\s)appcave-filter-(plat|set)-([a-z0-9-]+)/.exec( el.className );
		return match ? { group: match[ 1 ], value: match[ 2 ] } : null;
	}

	function setup( section, index ) {
		var wrappers = section.querySelectorAll( '.appcave-hub-filter' );
		var cards = section.querySelectorAll( '.appcave-hub-game' );
		var count = section.querySelector( '.appcave-hub-games__count' );
		var empty = section.querySelector( '.appcave-hub-games__empty' );
		var state = { plat: 'all', set: 'all' };

		if ( ! wrappers.length || ! cards.length ) {
			return;
		}

		// Name each row of buttons after its label ("Platform", "Setting").
		Array.prototype.forEach.call( section.querySelectorAll( '.appcave-hub-filters__group' ), function ( group, i ) {
			var label = group.querySelector( '.appcave-hub-filters__label' );
			if ( label ) {
				label.id = label.id || 'appcave-filter-label-' + index + '-' + i;
				group.setAttribute( 'role', 'group' );
				group.setAttribute( 'aria-labelledby', label.id );
			}
		} );

		if ( count ) {
			count.setAttribute( 'aria-live', 'polite' );
		}

		function apply() {
			var shown = 0;
			Array.prototype.forEach.call( cards, function ( card ) {
				var list = card.classList;
				var ok = ( 'all' === state.plat || list.contains( 'appcave-plat-' + state.plat ) ) &&
					( 'all' === state.set || list.contains( 'appcave-set-' + state.set ) );
				card.hidden = ! ok;
				if ( ok ) {
					shown++;
				}
			} );
			Array.prototype.forEach.call( wrappers, function ( wrapper ) {
				var key = keyOf( wrapper );
				var button = wrapper.querySelector( 'button' );
				if ( key && button ) {
					button.setAttribute( 'aria-pressed', state[ key.group ] === key.value ? 'true' : 'false' );
				}
			} );
			if ( count ) {
				count.textContent = ( 1 === shown ? text.one : text.many ).replace( '%d', String( shown ) );
			}
			if ( empty ) {
				empty.classList.toggle( 'is-shown', 0 === shown );
			}
		}

		Array.prototype.forEach.call( wrappers, function ( wrapper ) {
			var key = keyOf( wrapper );
			var button = wrapper.querySelector( 'button' );
			if ( ! key || ! button ) {
				return;
			}
			button.addEventListener( 'click', function () {
				state[ key.group ] = key.value;
				apply();
			} );
		} );

		section.classList.add( 'is-filterable' );
		apply();
	}

	Array.prototype.forEach.call( document.querySelectorAll( '.appcave-hub-games--full' ), setup );
}() );
