<?php
/**
 * Site-wide settings: currency, units and design.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Holds the defaults every calculator starts from. A block, widget or
 * shortcode can override any of them.
 */
class Eccalc_Settings {

	/**
	 * Option name.
	 */
	const OPTION = 'eccalc_settings';

	/**
	 * Design presets, applied as a starting point.
	 *
	 * @return array
	 */
	public static function get_presets() {
		$presets = array(
			'clean' => array(
				'label'     => __( 'Clean', 'ecreate-calculators' ),
				'values'    => array(
					'accent'     => '#0a7bcb',
					'background' => '#ffffff',
					'text'       => '#1d2327',
					'muted'      => '#646970',
					'border'     => '#dcdcde',
					'result_bg'  => '#f0f6fc',
					'radius'     => 10,
					'shadow'     => 'soft',
				),
			),
			'bold'  => array(
				'label'  => __( 'Bold', 'ecreate-calculators' ),
				'values' => array(
					'accent'     => '#0b3d91',
					'background' => '#ffffff',
					'text'       => '#0b1324',
					'muted'      => '#5a6474',
					'border'     => '#0b3d91',
					'result_bg'  => '#eaf0fb',
					'radius'     => 4,
					'shadow'     => 'none',
				),
			),
			'soft'  => array(
				'label'  => __( 'Soft', 'ecreate-calculators' ),
				'values' => array(
					'accent'     => '#2f9e7e',
					'background' => '#f7faf9',
					'text'       => '#26302c',
					'muted'      => '#6b7a74',
					'border'     => '#dbe7e2',
					'result_bg'  => '#e8f5f0',
					'radius'     => 18,
					'shadow'     => 'soft',
				),
			),
			'dark'  => array(
				'label'  => __( 'Dark', 'ecreate-calculators' ),
				'values' => array(
					'accent'     => '#4da3ff',
					'background' => '#161b22',
					'text'       => '#e6edf3',
					'muted'      => '#9aa7b2',
					'border'     => '#30363d',
					'result_bg'  => '#21262d',
					'radius'     => 10,
					'shadow'     => 'none',
				),
			),
		);

		/**
		 * Filters the design presets.
		 *
		 * @since 1.0.0
		 * @param array $presets Presets keyed by id.
		 */
		return apply_filters( 'eccalc_presets', $presets );
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function get_defaults() {

		$preset = self::get_presets();
		$clean  = $preset['clean']['values'];

		return array_merge(
			$clean,
			array(
				'preset'          => 'clean',
				// Currency and numbers.
				'currency_symbol' => '$',
				'currency_code'   => 'USD',
				'currency_picker' => 'no',
				'currency_place'  => 'before',
				'number_format'   => 'international',
				'decimals'        => 0,
				// Units.
				'units'           => 'metric',
				'unit_switch'     => 'yes',
				// Layout and type.
				'layout'          => 'split',
				'font_size'       => 15,
				'result_size'     => 38,
				'spacing'         => 20,
				'max_width'       => 0,
				'show_chart'      => 'yes',
				'show_sliders'    => 'yes',
				'show_breakdown'  => 'yes',
				// Call to action.
				'cta_text'        => '',
				'cta_url'         => '',
				'cta_new_tab'     => 'yes',
				// Wording.
				'disclaimer'      => __( 'This calculator gives an estimate only.', 'ecreate-calculators' ),
			)
		);
	}

	/**
	 * Saved settings merged with the defaults.
	 *
	 * @return array
	 */
	public static function get() {

		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return wp_parse_args( $saved, self::get_defaults() );
	}

	/**
	 * Clean a set of values coming from a form, a block or a widget.
	 * Unknown keys are dropped and every value is checked.
	 *
	 * @param array $input Raw values.
	 * @return array
	 */
	public static function sanitize( $input ) {

		$defaults = self::get_defaults();
		$clean    = array();

		$colors  = array( 'accent', 'background', 'text', 'muted', 'border', 'result_bg' );
		$numbers = array( 'radius', 'font_size', 'result_size', 'spacing' );

		// Values with a range of their own.
		$ranges = array(
			'decimals'  => array( 0, 4 ),
			'max_width' => array( 0, 2000 ),
		);
		$choices = array(
			'preset'         => array_keys( self::get_presets() ),
			'currency_place'  => array( 'before', 'after' ),
			'currency_picker' => array( 'yes', 'no' ),
			'number_format'  => array( 'international', 'indian', 'european', 'space' ),
			'units'          => array( 'metric', 'imperial' ),
			'unit_switch'    => array( 'yes', 'no' ),
			'layout'         => array( 'split', 'card', 'stacked', 'minimal' ),
			'shadow'         => array( 'soft', 'none' ),
			'show_chart'     => array( 'yes', 'no' ),
			'show_sliders'   => array( 'yes', 'no' ),
			'show_breakdown' => array( 'yes', 'no' ),
			'cta_new_tab'    => array( 'yes', 'no' ),
		);

		foreach ( $defaults as $key => $default ) {

			if ( ! isset( $input[ $key ] ) ) {
				continue;
			}
			$value = $input[ $key ];

			if ( in_array( $key, $colors, true ) ) {
				$color = sanitize_hex_color( is_string( $value ) ? $value : '' );
				if ( $color ) {
					$clean[ $key ] = $color;
				}
				continue;
			}

			if ( isset( $ranges[ $key ] ) ) {
				$clean[ $key ] = max( $ranges[ $key ][0], min( $ranges[ $key ][1], (int) $value ) );
				continue;
			}

			if ( in_array( $key, $numbers, true ) ) {
				$clean[ $key ] = max( 0, min( 200, (int) $value ) );
				continue;
			}

			if ( isset( $choices[ $key ] ) ) {
				$value = sanitize_key( $value );
				if ( in_array( $value, $choices[ $key ], true ) ) {
					$clean[ $key ] = $value;
				}
				continue;
			}

			if ( 'cta_url' === $key ) {
				$clean[ $key ] = esc_url_raw( trim( (string) $value ) );
				continue;
			}

			if ( 'currency_code' === $key ) {
				$code = strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) $value ) );
				if ( Eccalc_Currencies::exists( $code ) ) {
					$clean[ $key ] = $code;
				}
				continue;
			}

			if ( 'currency_symbol' === $key ) {
				$clean[ $key ] = substr( sanitize_text_field( (string) $value ), 0, 8 );
				continue;
			}

			$clean[ $key ] = sanitize_text_field( (string) $value );
		}

		return $clean;
	}

	/**
	 * Values a calculator should use: site settings, then per-instance overrides.
	 *
	 * @param array $overrides Values from a block, widget or shortcode.
	 * @return array
	 */
	public static function resolve( $overrides = array() ) {

		$settings = self::get();

		if ( ! empty( $overrides['preset'] ) && isset( self::get_presets()[ $overrides['preset'] ] ) ) {
			$settings = array_merge( $settings, self::get_presets()[ $overrides['preset'] ]['values'] );
		}

		$settings = array_merge( $settings, self::sanitize( $overrides ) );

		// With the picker on, the chosen currency decides the symbol, its
		// position and the number format, so the first render matches what the
		// dropdown says.
		if ( 'yes' === $settings['currency_picker'] ) {

			$currency = Eccalc_Currencies::get( Eccalc_Currencies::code_for( $settings ) );

			if ( $currency ) {
				$settings['currency_symbol'] = $currency['symbol'];
				$settings['currency_place']  = $currency['place'];
				$settings['number_format']   = $currency['format'];
			}
		}

		return $settings;
	}
}
