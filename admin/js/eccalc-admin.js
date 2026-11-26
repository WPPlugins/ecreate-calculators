/**
 * Settings page behaviour: switch tabs, pick a preset, see the preview update.
 *
 * The preview is rendered by the same PHP renderer the front end uses, so what
 * you see here is what visitors get.
 */
( function () {
	'use strict';

	/**
	 * The tabs. Without this script every panel is simply shown one after
	 * another, so the page keeps working.
	 */
	function setUpTabs() {
		var wrapper = document.querySelector( '.eccalc-tabs' );
		var links = document.querySelectorAll( '.eccalc-tabs .nav-tab' );
		var main = document.querySelector( '.eccalc-main' );

		if ( ! wrapper || ! links.length || ! main ) {
			return;
		}

		main.classList.add( 'eccalc-tabs-ready' );

		function open( id ) {
			var found = false;

			Array.prototype.forEach.call( links, function ( link ) {
				var isTarget = link.getAttribute( 'data-tab' ) === id;
				var panel = document.getElementById( 'eccalc-tab-' + link.getAttribute( 'data-tab' ) );

				link.classList.toggle( 'nav-tab-active', isTarget );
				link.setAttribute( 'aria-selected', isTarget ? 'true' : 'false' );

				if ( panel ) {
					panel.classList.toggle( 'is-open', isTarget );
				}
				if ( isTarget ) {
					found = true;
				}
			} );

			if ( found ) {
				try {
					window.localStorage.setItem( 'eccTab', id );
				} catch ( error ) {
					// Storage can be blocked; the tabs still work.
				}
			}

			return found;
		}

		Array.prototype.forEach.call( links, function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				open( link.getAttribute( 'data-tab' ) );
			} );
		} );

		var remembered = null;
		try {
			remembered = window.localStorage.getItem( 'eccTab' );
		} catch ( error ) {
			remembered = null;
		}

		if ( ! remembered || ! open( remembered ) ) {
			open( links[ 0 ].getAttribute( 'data-tab' ) );
		}
	}

	setUpTabs();

	var form = document.getElementById( 'eccalc-settings-form' );
	var preview = document.getElementById( 'eccalc-preview' );
	var type = document.getElementById( 'eccalc-preview-type' );

	if ( ! form || ! preview || 'undefined' === typeof window.eccalcAdmin ) {
		return;
	}

	var settings = window.eccalcAdmin;
	var timer = null;
	var request = null;

	/**
	 * WordPress's own colour picker, so every colour can be typed as a hex
	 * code, picked from the palette or taken from the screen. Without jQuery
	 * the fields stay plain text boxes that still accept a hex code.
	 */
	function setUpColorPickers() {
		var $ = window.jQuery;

		if ( ! $ || ! $.fn || ! $.fn.wpColorPicker ) {
			return;
		}

		$( '.eccalc-color-field' ).wpColorPicker( {
			change: function () {
				// Iris writes the value through jQuery, which native listeners
				// do not hear, so the preview is asked to refresh by hand.
				var field = this;
				window.setTimeout( function () {
					field.dispatchEvent( new Event( 'input', { bubbles: true } ) );
				}, 0 );
			},
			clear: function () {
				this.dispatchEvent( new Event( 'input', { bubbles: true } ) );
			}
		} );
	}

	/**
	 * Apply a design preset to the colour and radius fields.
	 */
	function applyPreset( id ) {
		var preset = settings.presets && settings.presets[ id ] ? settings.presets[ id ].values : null;
		var $ = window.jQuery;

		if ( ! preset ) {
			return;
		}

		Object.keys( preset ).forEach( function ( key ) {
			var field = form.querySelector( '[name="eccalc[' + key + ']"]' );

			if ( ! field ) {
				return;
			}

			if ( 'checkbox' === field.type ) {
				field.checked = 'soft' === preset[ key ];
				return;
			}

			field.value = preset[ key ];

			// A colour picker keeps its own copy of the value, so tell it too.
			if ( $ && $.fn && $.fn.wpColorPicker && field.classList.contains( 'eccalc-color-field' ) ) {
				$( field ).wpColorPicker( 'color', preset[ key ] );
			}
		} );
	}

	/**
	 * Ask the server for the preview of the values in the form right now.
	 */
	function refresh() {
		var data = new FormData( form );

		data.append( 'action', 'eccalc_preview' );
		data.append( 'nonce', settings.nonce );

		preview.classList.add( 'is-loading' );

		if ( request && request.abort ) {
			request.abort();
		}

		request = new XMLHttpRequest();
		request.open( 'POST', settings.ajaxUrl, true );

		request.onload = function () {
			preview.classList.remove( 'is-loading' );

			var response;
			try {
				response = JSON.parse( request.responseText );
			} catch ( error ) {
				return;
			}

			if ( response && response.success && response.data && response.data.html ) {
				preview.innerHTML = response.data.html;
				if ( window.eccalcSetup ) {
					window.eccalcSetup( preview );
				}
			}
		};

		request.onerror = function () {
			preview.classList.remove( 'is-loading' );
		};

		request.send( data );
	}

	/**
	 * Wait until typing stops before asking the server.
	 */
	function queue() {
		window.clearTimeout( timer );
		timer = window.setTimeout( refresh, 250 );
	}

	/**
	 * The preview sits inside the form, so its own sliders and boxes send
	 * events up to it. Those must be ignored: they are the visitor trying the
	 * calculator, not a setting being changed, and re-rendering would throw
	 * away what they just did.
	 */
	function fromPreview( event ) {
		return event.target && preview.contains( event.target );
	}

	form.addEventListener( 'change', function ( event ) {
		if ( fromPreview( event ) ) {
			return;
		}
		if ( event.target && 'eccalc[preset]' === event.target.name ) {
			applyPreset( event.target.value );
		}
		queue();
	} );

	form.addEventListener( 'input', function ( event ) {
		if ( fromPreview( event ) ) {
			return;
		}
		queue();
	} );

	setUpColorPickers();

	/**
	 * The How to use tab shows the calculator chosen above the preview, so
	 * the snippets are never for a different one.
	 */
	function refreshSnippets() {
		if ( ! type ) {
			return;
		}

		var shortcode = document.querySelector( '[data-code="shortcode"]' );
		var tag = document.querySelector( '[data-code="tag"]' );

		if ( shortcode ) {
			shortcode.textContent = '[ecreate_calculator type="' + type.value + '"]';
		}
		if ( tag ) {
			tag.textContent = '<?php eccalc_calculator( \x27' + type.value + '\x27 ); ?>';
		}
	}

	if ( type ) {
		type.addEventListener( 'change', function () {
			refreshSnippets();
			queue();
		} );
		refreshSnippets();
	}
} )();
