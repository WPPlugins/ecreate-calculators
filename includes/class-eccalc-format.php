<?php
/**
 * Number and money formatting, matching assets/js/eccalc-frontend.js exactly so
 * the first render and every later update look the same.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Formats the numbers a calculator shows.
 */
class Eccalc_Format {

	/**
	 * Separators for each supported format.
	 *
	 * @return array
	 */
	private static function separators() {
		return array(
			'international' => array( ',', '.', 'thousand' ),
			'indian'        => array( ',', '.', 'indian' ),
			'european'      => array( '.', ',', 'thousand' ),
			'space'         => array( ' ', ',', 'thousand' ),
		);
	}

	/**
	 * Group the whole part of a number.
	 *
	 * @param string $digits    Digits without a sign or decimals.
	 * @param string $separator Group separator.
	 * @param string $style     thousand or indian.
	 * @return string
	 */
	private static function group( $digits, $separator, $style ) {

		if ( 'indian' === $style && strlen( $digits ) > 3 ) {
			$last = substr( $digits, -3 );
			$rest = substr( $digits, 0, -3 );
			$rest = strrev( trim( chunk_split( strrev( $rest ), 2, $separator ), $separator ) );
			return $rest . $separator . $last;
		}

		return strrev( trim( chunk_split( strrev( $digits ), 3, $separator ), $separator ) );
	}

	/**
	 * Format a plain number.
	 *
	 * @param float $value    Value.
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	public static function number( $value, $settings ) {

		$formats = self::separators();
		$key     = isset( $settings['number_format'], $formats[ $settings['number_format'] ] ) ? $settings['number_format'] : 'international';

		list( $group, $decimal, $style ) = $formats[ $key ];

		if ( ! is_finite( (float) $value ) ) {
			$value = 0;
		}

		$places   = max( 0, (int) $settings['decimals'] );
		$negative = $value < 0;
		$parts    = explode( '.', number_format( abs( (float) $value ), $places, '.', '' ) );

		$out = self::group( $parts[0], $group, $style );

		if ( isset( $parts[1] ) && '' !== $parts[1] ) {
			$out .= $decimal . $parts[1];
		}

		return ( $negative ? '-' : '' ) . $out;
	}

	/**
	 * Format a money amount.
	 *
	 * @param float $value    Value.
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	public static function money( $value, $settings ) {

		$number = self::number( $value, $settings );
		$symbol = isset( $settings['currency_symbol'] ) ? $settings['currency_symbol'] : '';

		if ( '' === $symbol ) {
			return $number;
		}

		if ( 'after' === $settings['currency_place'] ) {
			return $number . ' ' . $symbol;
		}

		// A word like EUR needs a space; a symbol like $ does not.
		return $symbol . ( mb_strlen( $symbol ) > 1 ? ' ' : '' ) . $number;
	}

	/**
	 * A short form of a number for the small labels under a slider, so a
	 * million does not need seven digits.
	 *
	 * @param float $value    Value.
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	public static function compact_number( $value, $settings ) {

		$value = (float) $value;
		$plain = array_merge( $settings, array( 'decimals' => 0 ) );

		foreach ( array(
			1000000000 => _x( 'B', 'billions, short', 'ecreate-calculators' ),
			1000000    => _x( 'M', 'millions, short', 'ecreate-calculators' ),
			1000       => _x( 'K', 'thousands, short', 'ecreate-calculators' ),
		) as $size => $suffix ) {

			if ( abs( $value ) >= $size ) {
				$short = $value / $size;
				// One decimal only when it says something, so 1.5M but not 5.0M.
				$places = ( abs( $short - round( $short ) ) > 0.05 ) ? 1 : 0;
				return self::number( $short, array_merge( $settings, array( 'decimals' => $places ) ) ) . $suffix;
			}
		}

		return self::number( $value, $plain );
	}

	/**
	 * Format a value the way its calculator asks for.
	 *
	 * @param mixed  $value    Value, or a ready-made string for the text format.
	 * @param string $format   money, number, percent, years, weight or text.
	 * @param array  $settings Resolved settings.
	 * @return string
	 */
	public static function value( $value, $format, $settings, $decimals = null ) {

		// A figure can ask for its own number of decimals, for example a BMI
		// that means nothing rounded to a whole number.
		if ( null !== $decimals ) {
			$settings = array_merge( $settings, array( 'decimals' => (int) $decimals ) );
		}

		switch ( $format ) {

			case 'money':
				return self::money( $value, $settings );

			case 'percent':
				$places = null !== $decimals ? (int) $decimals : max( 1, (int) $settings['decimals'] );
				return self::number( $value, array_merge( $settings, array( 'decimals' => $places ) ) ) . '%';

			case 'number':
				return self::number( $value, $settings );

			case 'weight':
				$unit = 'imperial' === $settings['units'] ? __( 'lb', 'ecreate-calculators' ) : __( 'kg', 'ecreate-calculators' );
				return self::number( $value, array_merge( $settings, array( 'decimals' => 1 ) ) ) . ' ' . $unit;

			case 'years':
				/* translators: %s: a number of years. */
				return sprintf( __( '%s years', 'ecreate-calculators' ), self::number( $value, $settings ) );

			case 'text':
			default:
				return (string) $value;
		}
	}
}
