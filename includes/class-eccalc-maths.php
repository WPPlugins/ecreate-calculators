<?php
/**
 * The formulas.
 *
 * Every formula here is mirrored in the MATHS map in
 * assets/js/eccalc-frontend.js, so a calculator shows real numbers before any
 * script runs and keeps working if the script is blocked. **The two copies
 * must always be changed together.**
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Works out what each calculator shows.
 */
class Eccalc_Maths {

	/**
	 * Centimetres in an inch, and kilograms in a pound. Measurements are
	 * converted to metric before any formula runs.
	 */
	const CM_PER_INCH = 2.54;
	const KG_PER_LB   = 0.45359237;

	/**
	 * Results for one calculator.
	 *
	 * @param string $id     Calculator id.
	 * @param array  $values Field values, in whichever units are in use.
	 * @param string $units  metric or imperial.
	 * @return array Result, rows and chart slices.
	 */
	public static function calculate( $id, $values, $units = 'metric' ) {

		$method = 'calc_' . $id;

		if ( ! method_exists( __CLASS__, $method ) ) {
			return array(
				'result' => 0,
				'rows'   => array(),
				'chart'  => array(),
			);
		}

		return self::$method( $values, $units );
	}

	/**
	 * A length in centimetres, whatever was typed.
	 *
	 * @param float  $value Value.
	 * @param string $units metric or imperial.
	 * @return float
	 */
	private static function to_cm( $value, $units ) {
		return 'imperial' === $units ? (float) $value * self::CM_PER_INCH : (float) $value;
	}

	/**
	 * A weight in kilograms, whatever was typed.
	 *
	 * @param float  $value Value.
	 * @param string $units metric or imperial.
	 * @return float
	 */
	private static function to_kg( $value, $units ) {
		return 'imperial' === $units ? (float) $value * self::KG_PER_LB : (float) $value;
	}

	/**
	 * The monthly payment on a loan, the standard amortisation formula.
	 *
	 * @param float $principal Amount borrowed.
	 * @param float $rate      Yearly rate as a percentage.
	 * @param int   $months    Number of payments.
	 * @return float
	 */
	private static function payment( $principal, $rate, $months ) {

		$months       = max( 1, (int) $months );
		$monthly_rate = (float) $rate / 100 / 12;

		if ( $monthly_rate <= 0 ) {
			return $principal / $months;
		}

		$growth = pow( 1 + $monthly_rate, $months );

		return ( $principal * $monthly_rate * $growth ) / ( $growth - 1 );
	}

	/**
	 * Loan payment.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_loan( $v, $units ) {

		$principal = max( 0, (float) $v['amount'] );
		$months    = max( 1, (int) round( (float) $v['years'] * 12 ) );
		$payment   = self::payment( $principal, $v['rate'], $months );
		$total     = $payment * $months;
		$interest  = max( 0, $total - $principal );

		return array(
			'result' => $payment,
			'rows'   => array(
				'principal' => $principal,
				'interest'  => $interest,
				'total'     => $total,
			),
			'chart'  => array(
				'principal' => $principal,
				'interest'  => $interest,
			),
		);
	}

	/**
	 * Mortgage, which is a loan plus the monthly share of tax and insurance.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_mortgage( $v, $units ) {

		$price   = max( 0, (float) $v['price'] );
		$deposit = $price * min( 100, max( 0, (float) $v['deposit'] ) ) / 100;
		$loan    = max( 0, $price - $deposit );
		$months  = max( 1, (int) round( (float) $v['years'] * 12 ) );

		$payment  = self::payment( $loan, $v['rate'], $months );
		$interest = max( 0, ( $payment * $months ) - $loan );
		$extras   = ( max( 0, (float) $v['tax'] ) + max( 0, (float) $v['insurance'] ) ) / 12;

		return array(
			'result' => $payment + $extras,
			'rows'   => array(
				'loan'     => $loan,
				'payment'  => $payment,
				'extras'   => $extras,
				'interest' => $interest,
			),
			'chart'  => array(
				'payment' => $payment,
				'extras'  => $extras,
			),
		);
	}

	/**
	 * Savings with compound interest and a monthly contribution.
	 *
	 * The rate is compounded as often as the visitor chose, then expressed as
	 * an equivalent monthly rate so monthly deposits can be added month by
	 * month.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_savings( $v, $units ) {

		$initial   = max( 0, (float) $v['initial'] );
		$monthly   = max( 0, (float) $v['monthly'] );
		$months    = max( 1, (int) round( (float) $v['years'] * 12 ) );
		$frequency = max( 1, (float) $v['frequency'] );
		$rate      = (float) $v['rate'] / 100;

		$monthly_rate = $rate > 0 ? pow( 1 + ( $rate / $frequency ), $frequency / 12 ) - 1 : 0;

		$balance = $initial;
		for ( $month = 0; $month < $months; $month++ ) {
			$balance = ( $balance * ( 1 + $monthly_rate ) ) + $monthly;
		}

		$paid     = $initial + ( $monthly * $months );
		$interest = max( 0, $balance - $paid );

		return array(
			'result' => $balance,
			'rows'   => array(
				'paid'     => $paid,
				'interest' => $interest,
				'total'    => $balance,
			),
			'chart'  => array(
				'paid'     => $paid,
				'interest' => $interest,
			),
		);
	}

	/**
	 * Retirement savings, and the income they would give.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_retirement( $v, $units ) {

		$years   = max( 0, (float) $v['retire_age'] - (float) $v['age'] );
		$months  = (int) round( $years * 12 );
		$savings = max( 0, (float) $v['savings'] );
		$monthly = max( 0, (float) $v['monthly'] );
		$rate    = (float) $v['rate'] / 100 / 12;

		$balance = $savings;
		for ( $month = 0; $month < $months; $month++ ) {
			$balance = ( $balance * ( 1 + $rate ) ) + $monthly;
		}

		$paid   = $savings + ( $monthly * $months );
		$growth = max( 0, $balance - $paid );
		$span   = max( 1, (float) $v['spending'] );

		return array(
			'result' => $balance,
			'rows'   => array(
				'paid'         => $paid,
				'growth'       => $growth,
				'income'       => $balance / $span,
				'saving_years' => $years,
			),
			'chart'  => array(
				'paid'   => $paid,
				'growth' => $growth,
			),
		);
	}

	/**
	 * Return on investment.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_roi( $v, $units ) {

		$invested = max( 0.01, (float) $v['invested'] );
		$returned = max( 0, (float) $v['returned'] );
		$years    = max( 1, (float) $v['years'] );
		$gain     = $returned - $invested;
		$roi      = ( $gain / $invested ) * 100;

		// The yearly rate that turns the investment into what it is worth now.
		$annualised = $returned > 0 ? ( pow( $returned / $invested, 1 / $years ) - 1 ) * 100 : -100;

		return array(
			'result' => $roi,
			'rows'   => array(
				'gain'       => $gain,
				'annualised' => $annualised,
				'multiple'   => $returned / $invested,
			),
			'chart'  => array(
				'invested' => $invested,
				'gain'     => max( 0, $gain ),
			),
		);
	}

	/**
	 * Profit margin and markup.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_margin( $v, $units ) {

		$cost   = max( 0, (float) $v['cost'] );
		$price  = max( 0, (float) $v['price'] );
		$profit = $price - $cost;

		return array(
			'result' => $price > 0 ? ( $profit / $price ) * 100 : 0,
			'rows'   => array(
				'profit' => $profit,
				'markup' => $cost > 0 ? ( $profit / $cost ) * 100 : 0,
				'cost'   => $cost,
			),
			'chart'  => array(
				'cost'   => $cost,
				'profit' => max( 0, $profit ),
			),
		);
	}

	/**
	 * The hourly rate a freelancer needs.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_freelance( $v, $units ) {

		$income   = max( 0, (float) $v['income'] );
		$expenses = max( 0, (float) $v['expenses'] );
		$billable = max( 1, (float) $v['hours'] * (float) $v['weeks'] );
		$needed   = $income + $expenses;
		$rate     = $needed / $billable;

		return array(
			'result' => $rate,
			'rows'   => array(
				'needed'   => $needed,
				'billable' => $billable,
				'day'      => $rate * 8,
			),
			'chart'  => array(
				'income'   => $income,
				'expenses' => $expenses,
			),
		);
	}

	/**
	 * Tip and bill split.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_tip( $v, $units ) {

		$bill   = max( 0, (float) $v['bill'] );
		$tip    = $bill * max( 0, (float) $v['tip'] ) / 100;
		$people = max( 1, (int) $v['people'] );
		$total  = $bill + $tip;

		return array(
			'result' => $total / $people,
			'rows'   => array(
				'tip'   => $tip,
				'total' => $total,
				'bill'  => $bill,
			),
			'chart'  => array(
				'bill' => $bill,
				'tip'  => $tip,
			),
		);
	}

	/**
	 * Body mass index, with the category and the healthy weight range.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_bmi( $v, $units ) {

		$cm     = max( 1, self::to_cm( $v['height'], $units ) );
		$kg     = max( 0, self::to_kg( $v['weight'], $units ) );
		$metres = $cm / 100;
		$bmi    = $kg / ( $metres * $metres );

		if ( $bmi < 18.5 ) {
			$category = __( 'Underweight', 'ecreate-calculators' );
		} elseif ( $bmi < 25 ) {
			$category = __( 'Healthy weight', 'ecreate-calculators' );
		} elseif ( $bmi < 30 ) {
			$category = __( 'Overweight', 'ecreate-calculators' );
		} else {
			$category = __( 'Obese', 'ecreate-calculators' );
		}

		// The weights that would put this height at a BMI of 18.5 and 25.
		$low  = 18.5 * $metres * $metres;
		$high = 24.9 * $metres * $metres;

		if ( 'imperial' === $units ) {
			$low  = $low / self::KG_PER_LB;
			$high = $high / self::KG_PER_LB;
			$unit = __( 'lb', 'ecreate-calculators' );
		} else {
			$unit = __( 'kg', 'ecreate-calculators' );
		}

		return array(
			'result' => $bmi,
			'rows'   => array(
				'category' => $category,
				/* translators: 1: lower weight, 2: upper weight, 3: unit such as kg. */
				'healthy'  => sprintf( __( '%1$s to %2$s %3$s', 'ecreate-calculators' ), round( $low, 1 ), round( $high, 1 ), $unit ),
			),
			'chart'  => array(),
		);
	}

	/**
	 * Daily calories, using the Mifflin St Jeor equation.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_calories( $v, $units ) {

		$cm       = max( 1, self::to_cm( $v['height'], $units ) );
		$kg       = max( 0, self::to_kg( $v['weight'], $units ) );
		$age      = max( 1, (float) $v['age'] );
		$activity = max( 1, (float) $v['activity'] );

		$bmr = ( 10 * $kg ) + ( 6.25 * $cm ) - ( 5 * $age );
		$bmr = 'male' === $v['sex'] ? $bmr + 5 : $bmr - 161;

		$maintain = $bmr * $activity;

		return array(
			'result' => $maintain,
			'rows'   => array(
				'bmr'  => $bmr,
				'lose' => max( 0, $maintain - 500 ),
				'gain' => $maintain + 500,
			),
			'chart'  => array(),
		);
	}

	/**
	 * Body fat, using the US Navy measurement method.
	 *
	 * @param array  $v     Values.
	 * @param string $units Unit system.
	 * @return array
	 */
	private static function calc_bodyfat( $v, $units ) {

		$height = max( 1, self::to_cm( $v['height'], $units ) );
		$neck   = max( 1, self::to_cm( $v['neck'], $units ) );
		$waist  = max( 1, self::to_cm( $v['waist'], $units ) );
		$hip    = max( 1, self::to_cm( isset( $v['hip'] ) ? $v['hip'] : 0, $units ) );
		$weight = max( 0, (float) $v['weight'] );
		$male   = 'male' === $v['sex'];

		if ( $male ) {
			$bottom  = 1.0324 - ( 0.19077 * log10( max( 1, $waist - $neck ) ) ) + ( 0.15456 * log10( $height ) );
			$percent = ( 495 / $bottom ) - 450;
		} else {
			$bottom  = 1.29579 - ( 0.35004 * log10( max( 1, $waist + $hip - $neck ) ) ) + ( 0.22100 * log10( $height ) );
			$percent = ( 495 / $bottom ) - 450;
		}

		$percent = min( 75, max( 2, $percent ) );

		if ( $male ) {
			$bands = array( 6 => __( 'Essential fat', 'ecreate-calculators' ), 14 => __( 'Athletic', 'ecreate-calculators' ), 18 => __( 'Fit', 'ecreate-calculators' ), 25 => __( 'Average', 'ecreate-calculators' ) );
		} else {
			$bands = array( 14 => __( 'Essential fat', 'ecreate-calculators' ), 21 => __( 'Athletic', 'ecreate-calculators' ), 25 => __( 'Fit', 'ecreate-calculators' ), 32 => __( 'Average', 'ecreate-calculators' ) );
		}

		$category = __( 'Above average', 'ecreate-calculators' );
		foreach ( $bands as $limit => $name ) {
			if ( $percent < $limit ) {
				$category = $name;
				break;
			}
		}

		$fat = $weight * $percent / 100;

		return array(
			'result' => $percent,
			'rows'   => array(
				'category' => $category,
				'fat'      => $fat,
				'lean'     => max( 0, $weight - $fat ),
			),
			'chart'  => array(
				'fat'  => $fat,
				'lean' => max( 0, $weight - $fat ),
			),
		);
	}
}
