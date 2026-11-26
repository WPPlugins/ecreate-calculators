<?php
/**
 * The currency list behind the visitor currency picker.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Currencies a visitor can switch between, each with its symbol, where the
 * symbol sits and how its numbers are grouped.
 */
class Eccalc_Currencies {

	/**
	 * The list, keyed by ISO code.
	 *
	 * Grouping styles match Eccalc_Settings: international, indian, european or
	 * space. A site can add to or change this list with the eccalc_currencies
	 * filter.
	 *
	 * @return array
	 */
	public static function all() {

		$currencies = array(
			'USD' => array( '$', __( 'US Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'EUR' => array( '€', __( 'Euro', 'ecreate-calculators' ), 'after', 'european' ),
			'GBP' => array( '£', __( 'British Pound', 'ecreate-calculators' ), 'before', 'international' ),
			'CAD' => array( 'C$', __( 'Canadian Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'AUD' => array( 'A$', __( 'Australian Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'NZD' => array( 'NZ$', __( 'New Zealand Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'CHF' => array( 'CHF', __( 'Swiss Franc', 'ecreate-calculators' ), 'before', 'space' ),
			'SEK' => array( 'kr', __( 'Swedish Krona', 'ecreate-calculators' ), 'after', 'space' ),
			'NOK' => array( 'kr', __( 'Norwegian Krone', 'ecreate-calculators' ), 'after', 'space' ),
			'DKK' => array( 'kr', __( 'Danish Krone', 'ecreate-calculators' ), 'after', 'european' ),
			'PLN' => array( 'zł', __( 'Polish Zloty', 'ecreate-calculators' ), 'after', 'space' ),
			'CZK' => array( 'Kč', __( 'Czech Koruna', 'ecreate-calculators' ), 'after', 'space' ),
			'TRY' => array( '₺', __( 'Turkish Lira', 'ecreate-calculators' ), 'before', 'european' ),
			'ZAR' => array( 'R', __( 'South African Rand', 'ecreate-calculators' ), 'before', 'space' ),
			'NGN' => array( '₦', __( 'Nigerian Naira', 'ecreate-calculators' ), 'before', 'international' ),
			'KES' => array( 'KSh', __( 'Kenyan Shilling', 'ecreate-calculators' ), 'before', 'international' ),
			'AED' => array( 'AED', __( 'UAE Dirham', 'ecreate-calculators' ), 'before', 'international' ),
			'SAR' => array( 'SAR', __( 'Saudi Riyal', 'ecreate-calculators' ), 'before', 'international' ),
			'INR' => array( '₹', __( 'Indian Rupee', 'ecreate-calculators' ), 'before', 'indian' ),
			'PKR' => array( '₨', __( 'Pakistani Rupee', 'ecreate-calculators' ), 'before', 'indian' ),
			'BDT' => array( '৳', __( 'Bangladeshi Taka', 'ecreate-calculators' ), 'before', 'indian' ),
			'LKR' => array( 'Rs', __( 'Sri Lankan Rupee', 'ecreate-calculators' ), 'before', 'indian' ),
			'SGD' => array( 'S$', __( 'Singapore Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'MYR' => array( 'RM', __( 'Malaysian Ringgit', 'ecreate-calculators' ), 'before', 'international' ),
			'IDR' => array( 'Rp', __( 'Indonesian Rupiah', 'ecreate-calculators' ), 'before', 'european' ),
			'PHP' => array( '₱', __( 'Philippine Peso', 'ecreate-calculators' ), 'before', 'international' ),
			'THB' => array( '฿', __( 'Thai Baht', 'ecreate-calculators' ), 'before', 'international' ),
			'VND' => array( '₫', __( 'Vietnamese Dong', 'ecreate-calculators' ), 'after', 'european' ),
			'JPY' => array( '¥', __( 'Japanese Yen', 'ecreate-calculators' ), 'before', 'international' ),
			'CNY' => array( '¥', __( 'Chinese Yuan', 'ecreate-calculators' ), 'before', 'international' ),
			'HKD' => array( 'HK$', __( 'Hong Kong Dollar', 'ecreate-calculators' ), 'before', 'international' ),
			'KRW' => array( '₩', __( 'South Korean Won', 'ecreate-calculators' ), 'before', 'international' ),
			'BRL' => array( 'R$', __( 'Brazilian Real', 'ecreate-calculators' ), 'before', 'european' ),
			'MXN' => array( 'MX$', __( 'Mexican Peso', 'ecreate-calculators' ), 'before', 'international' ),
			'ARS' => array( 'AR$', __( 'Argentine Peso', 'ecreate-calculators' ), 'before', 'european' ),
			'CLP' => array( 'CLP$', __( 'Chilean Peso', 'ecreate-calculators' ), 'before', 'european' ),
			'COP' => array( 'COL$', __( 'Colombian Peso', 'ecreate-calculators' ), 'before', 'european' ),
			'EGP' => array( 'E£', __( 'Egyptian Pound', 'ecreate-calculators' ), 'before', 'international' ),
			'ILS' => array( '₪', __( 'Israeli Shekel', 'ecreate-calculators' ), 'before', 'international' ),
			'RUB' => array( '₽', __( 'Russian Ruble', 'ecreate-calculators' ), 'after', 'space' ),
		);

		$list = array();
		foreach ( $currencies as $code => $currency ) {
			$list[ $code ] = array(
				'symbol' => $currency[0],
				'name'   => $currency[1],
				'place'  => $currency[2],
				'format' => $currency[3],
			);
		}

		/**
		 * Filters the currencies a visitor can pick from.
		 *
		 * @since 1.0.0
		 * @param array $list Currencies keyed by ISO code.
		 */
		return apply_filters( 'eccalc_currencies', $list );
	}

	/**
	 * Whether a code is in the list.
	 *
	 * @param string $code ISO code.
	 * @return bool
	 */
	public static function exists( $code ) {
		$all = self::all();
		return isset( $all[ $code ] );
	}

	/**
	 * One currency, or null.
	 *
	 * @param string $code ISO code.
	 * @return array|null
	 */
	public static function get( $code ) {
		$all = self::all();
		return isset( $all[ $code ] ) ? $all[ $code ] : null;
	}

	/**
	 * How a currency reads in the picker, for example "USD - $ US Dollar".
	 *
	 * @param string $code ISO code.
	 * @return string
	 */
	public static function label( $code ) {

		$currency = self::get( $code );

		if ( ! $currency ) {
			return $code;
		}

		return $code . ' - ' . $currency['symbol'] . ' ' . $currency['name'];
	}

	/**
	 * The code whose settings match what is saved, so the picker opens on the
	 * currency the site already uses. Falls back to the first match by symbol,
	 * then to US dollars.
	 *
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	public static function code_for( $settings ) {

		if ( ! empty( $settings['currency_code'] ) && self::exists( $settings['currency_code'] ) ) {
			return $settings['currency_code'];
		}

		foreach ( self::all() as $code => $currency ) {
			if ( $currency['symbol'] === $settings['currency_symbol'] ) {
				return $code;
			}
		}

		return 'USD';
	}
}
