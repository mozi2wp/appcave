/**
 * AppCave copy button.
 *
 * Any Button block with the extra class "appcave-copy" copies the nearest
 * code (the <code> inside the same .appcave-sha group, or the closest group
 * around the button), without spaces. The label changes to "Copied" for two
 * seconds and a polite live region announces the result, as in
 * design/Main.dc.html. The button is hidden without JavaScript (button.css).
 */
( function () {
	'use strict';

	var S = window.appcaveCopy || {};
	var copiedLabel = S.copied || 'Copied';
	var statusText = S.status || 'Checksum copied to clipboard';
	var failedText = S.failed || 'Could not copy. Select the code and copy it by hand.';

	function scopeOf( wrap ) {
		return wrap.closest( '.appcave-sha' ) || wrap.closest( '.wp-block-group' ) || wrap.parentNode;
	}

	function liveRegion( wrap ) {
		var scope = scopeOf( wrap );
		var live = scope.querySelector( '.appcave-copy-status' );
		if ( ! live ) {
			live = document.createElement( 'span' );
			live.className = 'screen-reader-text appcave-copy-status';
			live.setAttribute( 'aria-live', 'polite' );
			scope.appendChild( live );
		}
		return live;
	}

	function fallbackCopy( value ) {
		var area = document.createElement( 'textarea' );
		area.value = value;
		area.setAttribute( 'readonly', '' );
		area.style.position = 'fixed';
		area.style.opacity = '0';
		document.body.appendChild( area );
		area.select();
		var ok = false;
		try {
			ok = document.execCommand( 'copy' );
		} catch ( e ) {}
		document.body.removeChild( area );
		return ok ? Promise.resolve() : Promise.reject( new Error( 'copy failed' ) );
	}

	function copyText( value ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( value ).catch( function () {
				return fallbackCopy( value );
			} );
		}
		return fallbackCopy( value );
	}

	// Live regions must exist before they change, so add them up front.
	Array.prototype.forEach.call( document.querySelectorAll( '.appcave-copy' ), liveRegion );

	document.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest ? event.target.closest( '.appcave-copy .wp-block-button__link' ) : null;
		if ( ! btn ) {
			return;
		}
		event.preventDefault();

		var wrap = btn.closest( '.appcave-copy' );
		var code = scopeOf( wrap ).querySelector( 'code' );
		if ( ! code ) {
			return;
		}

		var live = liveRegion( wrap );
		if ( ! btn.hasAttribute( 'data-label' ) ) {
			btn.setAttribute( 'data-label', btn.textContent );
		}

		copyText( code.textContent.replace( /\s+/g, '' ) ).then(
			function () {
				wrap.classList.add( 'is-copied' );
				btn.textContent = copiedLabel;
				live.textContent = statusText;
				window.clearTimeout( btn.appcaveTimer );
				btn.appcaveTimer = window.setTimeout( function () {
					wrap.classList.remove( 'is-copied' );
					btn.textContent = btn.getAttribute( 'data-label' );
					live.textContent = '';
				}, 2000 );
			},
			function () {
				live.textContent = failedText;
			}
		);
	} );
}() );
