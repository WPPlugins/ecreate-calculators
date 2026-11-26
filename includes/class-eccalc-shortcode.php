<?php
/**
 * The shortcode. Works in any theme, any page builder and any widget area.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers [ecreate_calculator].
 */
class Eccalc_Shortcode {

	/**
	 * Shortcode tag.
	 */
	const TAG = 'ecreate_calculator';

	/**
	 * Add the shortcode.
	 */
	public function register_hooks() {
		add_shortcode( self::TAG, array( $this, 'render' ) );
		add_filter( 'widget_text', 'do_shortcode' );
	}

	/**
	 * Attributes the shortcode accepts. Everything is optional: with no
	 * attributes at all the calculator uses the settings page values.
	 *
	 * @return array
	 */
	public static function defaults() {

		$attributes = array(
			'type'            => 'loan',
			'preset'          => '',
			'preset_fields'   => '',
			// Currency, numbers and units.
			'currency_symbol' => '',
			'currency_code'   => '',
			'currency_picker' => '',
			'currency_place'  => '',
			'number_format'   => '',
			'decimals'        => '',
			'units'           => '',
			// Design.
			'layout'          => '',
			'accent'          => '',
			'background'      => '',
			'text'            => '',
			'muted'           => '',
			'border'          => '',
			'result_bg'       => '',
			'radius'          => '',
			'shadow'          => '',
			'font_size'       => '',
			'result_size'     => '',
			'spacing'         => '',
			'max_width'       => '',
			// Parts to show.
			'show_chart'      => '',
			'show_sliders'    => '',
			'show_breakdown'  => '',
			// Wording and call to action.
			'label_result'    => '',
			'disclaimer'      => '',
			'cta_text'        => '',
			'cta_url'         => '',
			'cta_new_tab'     => '',
		);

		// Starting values, one attribute per field, for example amount="50000".
		foreach ( Eccalc_Calculators::all() as $calculator ) {
			foreach ( array_keys( $calculator['fields'] ) as $field_id ) {
				$attributes[ $field_id ]             = '';
				$attributes[ 'label_' . $field_id ] = '';
			}
		}

		return $attributes;
	}

	/**
	 * Render the shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {

		$atts = shortcode_atts( self::defaults(), $atts, self::TAG );

		$type = sanitize_key( $atts['type'] );
		if ( ! Eccalc_Calculators::exists( $type ) ) {
			return '';
		}

		// Drop the empty attributes so they do not override the site settings.
		$overrides = array();
		foreach ( $atts as $key => $value ) {
			if ( 'type' !== $key && '' !== trim( (string) $value ) ) {
				$overrides[ $key ] = $value;
			}
		}

		return Eccalc_Render::render( $type, $overrides );
	}
}

if ( ! function_exists( 'eccalc_calculator' ) ) {
	/**
	 * Template tag for theme files: eccalc_calculator( 'loan' );
	 *
	 * @param string $type      Calculator id.
	 * @param array  $overrides Optional settings for this one calculator.
	 * @param bool   $echo      Print it (default) or return it.
	 * @return string
	 */
	function eccalc_calculator( $type = 'loan', $overrides = array(), $echo = true ) {

		$html = Eccalc_Render::render( sanitize_key( $type ), (array) $overrides );

		if ( $echo ) {
			// The renderer escapes every value it prints.
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		return $html;
	}
}
