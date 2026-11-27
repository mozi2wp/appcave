/**
 * AppCave screenshot carousel (Gallery block, "Carousel" style).
 *
 * Progressive enhancement of a scroll-snapping row (see blocks/gallery.css):
 * adds play/pause, previous/next and dot buttons, a polite status line for
 * manual moves, and auto-advance every 4 seconds. Auto-advance pauses on
 * hover, focus and touch, and never starts with prefers-reduced-motion.
 * Behaviour follows design/Main.dc.html (section 04).
 */
( function () {
	'use strict';

	var S = window.appcaveCarousel || {};
	var DELAY = 4000;
	var reduceMotion = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };

	var SVG = '<svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="20" height="20" ';
	var ICONS = {
		pause: SVG + 'fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>',
		play: SVG + 'fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.9l10.5-6.5a1 1 0 0 0 0-1.8L9.5 4.6A1 1 0 0 0 8 5.5z"/></svg>',
		prev: SVG + 'fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>',
		next: SVG + 'fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>',
	};

	function text( key, fallback ) {
		return 'string' === typeof S[ key ] ? S[ key ] : fallback;
	}

	// sprintf-style %1$s, %2$s… replacement.
	function fmt( str ) {
		var args = arguments;
		return str.replace( /%(\d)\$s/g, function ( match, n ) {
			return undefined !== args[ n ] ? String( args[ n ] ) : match;
		} );
	}

	function makeButton( className, icon ) {
		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'appcave-icon-btn ' + className;
		btn.innerHTML = icon;
		return btn;
	}

	function setLabel( el, label ) {
		el.setAttribute( 'aria-label', label );
		el.setAttribute( 'title', label );
	}

	function init( region ) {
		var track = region.querySelector( '.appcave-carousel__track' );
		if ( ! track || track.classList.contains( 'is-enhanced' ) ) {
			return;
		}

		var slides = Array.prototype.filter.call( track.children, function ( el ) {
			return el.classList.contains( 'wp-block-image' );
		} );
		var total = slides.length;
		if ( total < 2 ) {
			return;
		}

		track.classList.add( 'is-enhanced' );

		var state = {
			idx: 0,
			perView: 1,
			playing: ! reduceMotion.matches,
			hover: false,
			focus: false,
		};
		var dotCount = -1;
		var scrollTimer = 0;

		// Slides: labelled "1 of 7: caption".
		slides.forEach( function ( slide, i ) {
			var caption = slide.querySelector( 'figcaption' );
			var label = fmt( text( 'slide', '%1$s of %2$s' ), i + 1, total );
			if ( caption && caption.textContent.trim() ) {
				label += ': ' + caption.textContent.trim();
			}
			// Each slide is a <figure>; axe does not allow role="group" on it, so it
			// keeps its figure role and gets the position in its accessible name.
			slide.setAttribute( 'aria-label', label );
		} );

		// Controls: in the section's header row when there is one (as designed).
		var ctrls = document.createElement( 'div' );
		ctrls.className = 'appcave-carousel__ctrls';
		var playBtn = makeButton( 'appcave-carousel__play', ICONS.pause );
		var prevBtn = makeButton( 'appcave-carousel__prev', ICONS.prev );
		var nextBtn = makeButton( 'appcave-carousel__next', ICONS.next );
		setLabel( prevBtn, text( 'prev', 'Previous screenshots' ) );
		setLabel( nextBtn, text( 'next', 'Next screenshots' ) );
		ctrls.appendChild( playBtn );
		ctrls.appendChild( prevBtn );
		ctrls.appendChild( nextBtn );

		var section = region.closest( 'section' ) || region.parentNode;
		var head = section ? section.querySelector( '.appcave-carousel-head' ) : null;
		if ( head ) {
			head.appendChild( ctrls );
		} else {
			region.insertBefore( ctrls, region.firstChild );
		}

		var dots = document.createElement( 'div' );
		dots.className = 'appcave-carousel__dots';
		dots.setAttribute( 'role', 'group' );
		dots.setAttribute( 'aria-label', text( 'dots', 'Choose screenshot position' ) );
		region.appendChild( dots );

		var live = document.createElement( 'p' );
		live.className = 'screen-reader-text';
		live.setAttribute( 'aria-live', 'off' );
		live.setAttribute( 'aria-atomic', 'true' );
		region.appendChild( live );

		function isRtl() {
			return 'rtl' === window.getComputedStyle( track ).direction;
		}

		function readPerView() {
			var n = parseInt( window.getComputedStyle( track ).getPropertyValue( '--appcave-car-n' ), 10 );
			return n > 0 ? n : 1;
		}

		function stepSize() {
			return Math.abs( slides[ 1 ].offsetLeft - slides[ 0 ].offsetLeft ) || track.clientWidth;
		}

		function maxIdx() {
			return Math.max( 0, total - state.perView );
		}

		function lastVisible( i ) {
			return Math.min( total, i + state.perView );
		}

		function showingText() {
			var first = state.idx + 1;
			var last = lastVisible( state.idx );
			return first === last
				? fmt( text( 'showingOne', 'Showing screenshot %1$s of %2$s' ), first, total )
				: fmt( text( 'showingMany', 'Showing screenshots %1$s to %2$s of %3$s' ), first, last, total );
		}

		function buildDots() {
			var count = maxIdx() + 1;
			if ( count === dotCount ) {
				return;
			}
			dotCount = count;
			dots.innerHTML = '';
			for ( var i = 0; i < count; i++ ) {
				var dot = document.createElement( 'button' );
				var first = i + 1;
				var last = lastVisible( i );
				dot.type = 'button';
				dot.className = 'appcave-carousel__dot';
				dot.setAttribute( 'data-index', String( i ) );
				dot.setAttribute(
					'aria-label',
					first === last
						? fmt( text( 'dotOne', 'Show screenshot %1$s of %2$s' ), first, total )
						: fmt( text( 'dot', 'Show screenshots %1$s to %2$s of %3$s' ), first, last, total )
				);
				dot.appendChild( document.createElement( 'span' ) ).setAttribute( 'aria-hidden', 'true' );
				dots.appendChild( dot );
			}
			dots.hidden = count < 2;
		}

		function render() {
			buildDots();
			Array.prototype.forEach.call( dots.children, function ( dot, i ) {
				dot.setAttribute( 'aria-current', i === state.idx ? 'true' : 'false' );
			} );
			slides.forEach( function ( slide, i ) {
				var visible = i >= state.idx && i < state.idx + state.perView;
				slide.setAttribute( 'aria-hidden', visible ? 'false' : 'true' );
			} );
			playBtn.innerHTML = state.playing ? ICONS.pause : ICONS.play;
			setLabel( playBtn, state.playing ? text( 'pause', 'Pause automatic sliding' ) : text( 'play', 'Start automatic sliding' ) );
			var single = maxIdx() < 1;
			prevBtn.disabled = single;
			nextBtn.disabled = single;
		}

		function scrollToIdx( smooth ) {
			var left = state.idx * stepSize() * ( isRtl() ? -1 : 1 );
			try {
				track.scrollTo( { left: left, behavior: smooth && ! reduceMotion.matches ? 'smooth' : 'auto' } );
			} catch ( e ) {
				track.scrollLeft = left;
			}
		}

		// Move to position i, wrapping at both ends. Only manual moves are announced.
		function goTo( i, manual ) {
			var max = maxIdx();
			if ( i > max ) {
				i = 0;
			} else if ( i < 0 ) {
				i = max;
			}
			state.idx = i;
			scrollToIdx( true );
			render();
			if ( manual ) {
				live.setAttribute( 'aria-live', 'polite' );
				live.textContent = showingText();
			} else {
				live.setAttribute( 'aria-live', 'off' );
			}
		}

		function syncFromScroll() {
			var i = Math.round( Math.abs( track.scrollLeft ) / stepSize() );
			i = Math.max( 0, Math.min( maxIdx(), i ) );
			if ( i !== state.idx ) {
				state.idx = i;
				render();
			}
		}

		function onResize() {
			var pv = readPerView();
			if ( pv !== state.perView ) {
				state.perView = pv;
				state.idx = Math.min( state.idx, maxIdx() );
				render();
			}
			scrollToIdx( false );
		}

		playBtn.addEventListener( 'click', function () {
			state.playing = ! state.playing;
			render();
		} );
		prevBtn.addEventListener( 'click', function () {
			goTo( state.idx - 1, true );
		} );
		nextBtn.addEventListener( 'click', function () {
			goTo( state.idx + 1, true );
		} );
		dots.addEventListener( 'click', function ( event ) {
			var dot = event.target.closest( '.appcave-carousel__dot' );
			if ( dot ) {
				goTo( parseInt( dot.getAttribute( 'data-index' ), 10 ) || 0, true );
			}
		} );

		track.addEventListener( 'keydown', function ( event ) {
			var forward = isRtl() ? 'ArrowLeft' : 'ArrowRight';
			var back = isRtl() ? 'ArrowRight' : 'ArrowLeft';
			if ( event.key === forward ) {
				event.preventDefault();
				goTo( state.idx + 1, true );
			} else if ( event.key === back ) {
				event.preventDefault();
				goTo( state.idx - 1, true );
			}
		} );

		track.addEventListener( 'scroll', function () {
			window.clearTimeout( scrollTimer );
			scrollTimer = window.setTimeout( syncFromScroll, 80 );
		}, { passive: true } );

		region.addEventListener( 'mouseenter', function () {
			state.hover = true;
		} );
		region.addEventListener( 'mouseleave', function () {
			state.hover = false;
		} );
		region.addEventListener( 'focusin', function () {
			state.focus = true;
		} );
		region.addEventListener( 'focusout', function ( event ) {
			if ( ! region.contains( event.relatedTarget ) ) {
				state.focus = false;
			}
		} );
		region.addEventListener( 'touchstart', function () {
			state.hover = true;
		}, { passive: true } );
		region.addEventListener( 'touchend', function () {
			window.setTimeout( function () {
				state.hover = false;
			}, 1500 );
		}, { passive: true } );

		var stopForReducedMotion = function () {
			if ( reduceMotion.matches ) {
				state.playing = false;
				render();
			}
		};
		if ( reduceMotion.addEventListener ) {
			reduceMotion.addEventListener( 'change', stopForReducedMotion );
		} else if ( reduceMotion.addListener ) {
			reduceMotion.addListener( stopForReducedMotion );
		}

		// Follow the track's own width (window resize, zoom, sidebar, emulation).
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( onResize ).observe( track );
		} else {
			window.addEventListener( 'resize', onResize );
		}

		window.setInterval( function () {
			if ( state.playing && ! state.hover && ! state.focus && ! document.hidden ) {
				goTo( state.idx + 1, false );
			}
		}, DELAY );

		state.perView = readPerView();
		render();
	}

	Array.prototype.forEach.call( document.querySelectorAll( '.appcave-carousel' ), init );
}() );
