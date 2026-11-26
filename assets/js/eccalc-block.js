/**
 * The Ecreate Calculator block for the normal WordPress editor.
 *
 * Plain JavaScript on purpose: no build step, so the plugin ships exactly what
 * runs. The preview is rendered by PHP, so it matches the front end.
 */
( function ( blocks, element, components, blockEditor, serverSideRender, i18n, data ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var RangeControl = components.RangeControl;
	var ServerSideRender = serverSideRender;

	data = data || { calculators: [], presets: [] };

	var USE_SITE = { label: __( 'Use site setting', 'ecreate-calculators' ), value: '' };

	function options( list, first ) {
		var out = first ? [ first ] : [];
		( list || [] ).forEach( function ( item ) {
			out.push( { label: item.label, value: item.id } );
		} );
		return out;
	}

	function choice( list ) {
		return [ USE_SITE ].concat( list );
	}

	function calculatorById( id ) {
		var found = null;
		( data.calculators || [] ).forEach( function ( item ) {
			if ( item.id === id ) {
				found = item;
			}
		} );
		return found;
	}

	blocks.registerBlockType( 'ecreate/calculator', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var calculator = calculatorById( attributes.type ) || ( data.calculators || [] )[ 0 ];

			function set( key ) {
				return function ( value ) {
					var update = {};
					update[ key ] = 'undefined' === typeof value || null === value ? '' : String( value );
					setAttributes( update );
				};
			}

			function text( key, label, help ) {
				return el( TextControl, {
					key: key,
					label: label,
					help: help,
					value: attributes[ key ] || '',
					onChange: set( key )
				} );
			}

			function select( key, label, list ) {
				return el( SelectControl, {
					key: key,
					label: label,
					value: attributes[ key ] || '',
					options: choice( list ),
					onChange: set( key )
				} );
			}

			function size( key, label, max ) {
				return el( RangeControl, {
					key: key,
					label: label,
					value: attributes[ key ] ? parseInt( attributes[ key ], 10 ) : undefined,
					min: 0,
					max: max,
					allowReset: true,
					onChange: set( key )
				} );
			}

			var fieldControls = [];
			if ( calculator ) {
				( calculator.fields || [] ).forEach( function ( field ) {
					if ( 'select' === field.type ) {
						fieldControls.push( select( field.id, field.label, options( field.options ) ) );
					} else {
						fieldControls.push(
							text( field.id, field.label, __( 'Starting value. Leave empty for the default.', 'ecreate-calculators' ) )
						);
					}
					fieldControls.push(
						text( 'label_' + field.id, field.label + ' ' + __( '(wording)', 'ecreate-calculators' ) )
					);
				} );
			}

			var inspector = el(
				InspectorControls,
				{},

				el(
					PanelBody,
					{ title: __( 'Calculator', 'ecreate-calculators' ), initialOpen: true },
					el( SelectControl, {
						label: __( 'Type', 'ecreate-calculators' ),
						value: attributes.type,
						options: options( data.calculators ),
						onChange: function ( value ) {
							setAttributes( { type: value, preset_fields: '' } );
						}
					} ),
					calculator && calculator.presets && calculator.presets.length
						? el( SelectControl, {
								label: __( 'Starting values', 'ecreate-calculators' ),
								value: attributes.preset_fields || '',
								options: options( calculator.presets, {
									label: __( 'Default', 'ecreate-calculators' ),
									value: ''
								} ),
								onChange: set( 'preset_fields' )
						  } )
						: null
				),

				el(
					PanelBody,
					{ title: __( 'Currency and numbers', 'ecreate-calculators' ), initialOpen: false },
					text( 'currency_symbol', __( 'Currency symbol', 'ecreate-calculators' ), __( 'For example $, EUR or a local symbol.', 'ecreate-calculators' ) ),
					select( 'currency_place', __( 'Symbol position', 'ecreate-calculators' ), [
						{ label: __( 'Before the number', 'ecreate-calculators' ), value: 'before' },
						{ label: __( 'After the number', 'ecreate-calculators' ), value: 'after' }
					] ),
					select( 'number_format', __( 'Number format', 'ecreate-calculators' ), [
						{ label: '1,234,567.89', value: 'international' },
						{ label: '12,34,567.89', value: 'indian' },
						{ label: '1.234.567,89', value: 'european' },
						{ label: '1 234 567,89', value: 'space' }
					] ),
					text( 'decimals', __( 'Decimal places', 'ecreate-calculators' ) ),
					select( 'currency_picker', __( 'Visitor can pick the currency', 'ecreate-calculators' ), [
						{ label: __( 'Show the dropdown', 'ecreate-calculators' ), value: 'yes' },
						{ label: __( 'Hide it', 'ecreate-calculators' ), value: 'no' }
					] ),
					select( 'currency_code', __( 'Start with', 'ecreate-calculators' ), options( data.currencies ) ),
					select( 'units', __( 'Units', 'ecreate-calculators' ), [
						{ label: __( 'Metric', 'ecreate-calculators' ), value: 'metric' },
						{ label: __( 'Imperial', 'ecreate-calculators' ), value: 'imperial' }
					] )
				),

				el(
					PanelBody,
					{ title: __( 'Design', 'ecreate-calculators' ), initialOpen: false },
					select( 'preset', __( 'Style preset', 'ecreate-calculators' ), options( data.presets ) ),
					select( 'layout', __( 'Layout', 'ecreate-calculators' ), [
						{ label: __( 'Side by side', 'ecreate-calculators' ), value: 'split' },
						{ label: __( 'Card', 'ecreate-calculators' ), value: 'card' },
						{ label: __( 'Stacked', 'ecreate-calculators' ), value: 'stacked' },
						{ label: __( 'Minimal', 'ecreate-calculators' ), value: 'minimal' }
					] ),
					text( 'accent', __( 'Accent colour', 'ecreate-calculators' ), __( 'Hex code, for example #0a7bcb.', 'ecreate-calculators' ) ),
					text( 'background', __( 'Background colour', 'ecreate-calculators' ) ),
					text( 'text', __( 'Text colour', 'ecreate-calculators' ) ),
					text( 'result_bg', __( 'Result background', 'ecreate-calculators' ) ),
					size( 'radius', __( 'Corner radius', 'ecreate-calculators' ), 40 ),
					size( 'font_size', __( 'Text size', 'ecreate-calculators' ), 30 ),
					size( 'result_size', __( 'Result size', 'ecreate-calculators' ), 80 ),
					size( 'spacing', __( 'Spacing', 'ecreate-calculators' ), 60 ),
					size( 'max_width', __( 'Maximum width', 'ecreate-calculators' ), 200 )
				),

				el(
					PanelBody,
					{ title: __( 'Parts to show', 'ecreate-calculators' ), initialOpen: false },
					select( 'show_sliders', __( 'Sliders', 'ecreate-calculators' ), [
						{ label: __( 'Show', 'ecreate-calculators' ), value: 'yes' },
						{ label: __( 'Hide', 'ecreate-calculators' ), value: 'no' }
					] ),
					select( 'show_chart', __( 'Chart', 'ecreate-calculators' ), [
						{ label: __( 'Show', 'ecreate-calculators' ), value: 'yes' },
						{ label: __( 'Hide', 'ecreate-calculators' ), value: 'no' }
					] ),
					select( 'show_breakdown', __( 'Breakdown table', 'ecreate-calculators' ), [
						{ label: __( 'Show', 'ecreate-calculators' ), value: 'yes' },
						{ label: __( 'Hide', 'ecreate-calculators' ), value: 'no' }
					] )
				),

				el(
					PanelBody,
					{ title: __( 'Wording and button', 'ecreate-calculators' ), initialOpen: false },
					text( 'label_result', __( 'Result wording', 'ecreate-calculators' ) ),
					el( Fragment, {}, fieldControls ),
					text( 'disclaimer', __( 'Small print', 'ecreate-calculators' ) ),
					text( 'cta_text', __( 'Button text', 'ecreate-calculators' ) ),
					text( 'cta_url', __( 'Button link', 'ecreate-calculators' ) )
				)
			);

			return el(
				Fragment,
				{},
				inspector,
				el(
					'div',
					blockEditor.useBlockProps ? blockEditor.useBlockProps() : {},
					el( ServerSideRender, {
						block: 'ecreate/calculator',
						attributes: attributes
					} )
				)
			);
		},

		save: function () {
			return null;
		}
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.components,
	window.wp.blockEditor,
	window.wp.serverSideRender,
	window.wp.i18n,
	window.eccalcBlockData
);
