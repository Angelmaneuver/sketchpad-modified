( function( $ ){
	'use strict';

	$( window ).on( 'load', function () {
		const mainHeight     = $( 'main' );
		const contentHeight  = $( '.wp-site-blocks > section > .wp-block-columns' );
		const mainBackground = $( '.wp-site-blocks > section > .wp-block-columns .wp-block-column.is-style-sketchpad-left' );

		const footerHeight     = $( '.wp-site-blocks > footer .wp-block-columns.is-style-sketchpad-footer .wp-block-column.is-style-sketchpad-center' );
		const footerBackground = $( '.wp-site-blocks > footer .wp-block-columns.is-style-sketchpad-footer .wp-block-column.is-style-sketchpad-left' );

		const updateMainHeight = function () {
			if (
				mainHeight.get( 0 ) instanceof Element &&
				contentHeight.get( 0 ) instanceof Element &&
				mainBackground.get( 0 ) instanceof Element
			) {
				height_adjustment(
					contentHeight,
					( mainHeight.height() > contentHeight.height() ? mainHeight : contentHeight ),
					mainBackground
				);
			}
		};

		const updateFooterHeight = function () {
			if (
				footerHeight.get( 0 ) instanceof Element &&
				footerBackground.get( 0 ) instanceof Element
			) {
				height_adjustment( footerHeight, footerHeight, footerBackground );
			}
		};

		updateMainHeight();
		updateFooterHeight();

		if ( typeof ResizeObserver === 'function' ) {
			if ( mainHeight.get( 0 ) instanceof Element ) {
				new ResizeObserver( updateMainHeight ).observe( mainHeight.get( 0 ) );
			}

			if ( footerBackground.get( 0 ) instanceof Element ) {
				new ResizeObserver( updateFooterHeight ).observe( footerBackground.get( 0 ) );
			}
		} else {
			$( window ).on( 'resize', function () {
				updateMainHeight();
				updateFooterHeight();
			} );
		}
	} );

	/** Auto height setting for left vertical background image. */
	function height_adjustment( adjustment, survey, background ) {
		const backgroundWidth = background.width();

		if ( backgroundWidth <= 0 ) {
			return;
		}

		const base = survey.height() > 74 ? round( ( backgroundWidth / 97 ) * 74 ) : 74;

		if ( base <= 0 ) {
			return;
		}

		adjustment.height( function( index, height ){
			return round( Math.ceil( survey.height() / base ) * base );
		} );
	}

	function round( number ) {
		return (
			Math.round(
				Number( ( Math.abs( number ) * 1 ).toPrecision( 15 ) )
			) / 1 * Math.sign( number )
		);
	}
})( jQuery );
