( function() {
	'use strict';

	function initializeHamburgerMenu() {
		const root = document.body;
		const buttons = Array.from( document.querySelectorAll( '.hamburger' ) );
		let scrollPosition = 0;

		if ( ! root || ! buttons.length ) {
			return;
		}

		function setOpen( isOpen ) {
			if ( isOpen ) {
				scrollPosition = window.scrollY;
				root.classList.add( 'sidebar-on-display' );
				window.scrollTo( { top: 0, left: 0, behavior: 'auto' } );
			} else {
				root.classList.remove( 'sidebar-on-display' );
				window.requestAnimationFrame( function() {
					window.scrollTo( { top: scrollPosition, left: 0, behavior: 'auto' } );
				} );
			}

			buttons.forEach( function( button ) {
				const openMark = button.querySelector( '.open' );
				const closeMark = button.querySelector( '.close' );

				button.classList.toggle( 'is-open', isOpen );
				button.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
				button.setAttribute(
					'aria-label',
					isOpen ? button.dataset.closeLabel : button.dataset.openLabel
				);

				if ( openMark ) {
					openMark.hidden = isOpen;
					openMark.setAttribute( 'aria-hidden', isOpen ? 'true' : 'false' );
				}

				if ( closeMark ) {
					closeMark.hidden = ! isOpen;
					closeMark.setAttribute( 'aria-hidden', isOpen ? 'false' : 'true' );
				}
			} );
		}

		buttons.forEach( function( button ) {
			button.addEventListener( 'click', function() {
				setOpen( ! root.classList.contains( 'sidebar-on-display' ) );
			} );
		} );

		document.querySelectorAll(
			'.wp-block-sketchpad-modified-blocks-table-of-contents a'
		).forEach( function( link ) {
			link.addEventListener( 'click', function() {
				if ( root.classList.contains( 'sidebar-on-display' ) ) {
					setOpen( false );
				}
			} );
		} );

		document.addEventListener( 'keydown', function( event ) {
			if (
				event.key === 'Escape' &&
				root.classList.contains( 'sidebar-on-display' )
			) {
				setOpen( false );
				buttons.forEach( function( button ) {
					button.focus();
				} );
			}
		} );

		if ( window.matchMedia ) {
			const desktopMedia = window.matchMedia( '(min-width: 1024px)' );
			const closeOnDesktop = function( event ) {
				if ( event.matches ) {
					setOpen( false );
				}
			};

			if ( desktopMedia.addEventListener ) {
				desktopMedia.addEventListener( 'change', closeOnDesktop );
			} else {
				desktopMedia.addListener( closeOnDesktop );
			}
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initializeHamburgerMenu );
	} else {
		initializeHamburgerMenu();
	}
}() );
