( function() {
	'use strict';

	function initializeReturnToTop() {
		const buttons = document.querySelectorAll( '.return_to_top' );
		const reducedMotion = window.matchMedia &&
			window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		let animationFrame = null;

		if ( ! buttons.length ) {
			return;
		}

		function updateVisibility() {
			const buttonHasFocus = Array.from( buttons ).some( function( button ) {
				return button.contains( document.activeElement );
			} );
			const isVisible = window.scrollY > 100 || buttonHasFocus;

			buttons.forEach( function( button ) {
				button.classList.toggle( 'is-visible', isVisible );
			} );
		}

		window.addEventListener( 'scroll', function() {
			if ( null !== animationFrame ) {
				return;
			}

			animationFrame = window.requestAnimationFrame( function() {
				updateVisibility();
				animationFrame = null;
			} );
		}, { passive: true } );

		buttons.forEach( function( button ) {
			button.addEventListener( 'focusout', function() {
				window.requestAnimationFrame( updateVisibility );
			} );

			button.addEventListener( 'click', function() {
				window.scrollTo( {
					top: 0,
					behavior: reducedMotion ? 'auto' : 'smooth',
				} );
			} );
		} );

		updateVisibility();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', initializeReturnToTop );
	} else {
		initializeReturnToTop();
	}
}() );
