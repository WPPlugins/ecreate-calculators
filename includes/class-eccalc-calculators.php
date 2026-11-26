<?php
/**
 * The calculators themselves: their fields, their results and how each figure
 * is formatted. The maths lives in Eccalc_Maths (PHP) and in the MATHS map in
 * assets/js/eccalc-frontend.js, under the same ids.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registry of calculators.
 *
 * A field is one of:
 *  money, percent, years, number  a number, with min, max and step
 *  select                         a list, with options keyed by value
 *  length, mass                   a measurement, defined per unit system
 *
 * A result or row is formatted as money, number, percent, text or years.
 */
class Eccalc_Calculators {

	/**
	 * All calculators, keyed by id.
	 *
	 * @return array
	 */
	public static function all() {

		$calculators = array(

			/* Money. */

			'loan'       => array(
				'label'       => __( 'Loan payment', 'ecreate-calculators' ),
				'description' => __( 'Monthly payment, total interest and total cost of a loan.', 'ecreate-calculators' ),
				'presets'     => array(
					'loan'     => array(
						'label'  => __( 'General loan', 'ecreate-calculators' ),
						'fields' => array(
							'amount' => 25000,
							'rate'   => 8,
							'years'  => 5,
						),
					),
					'car'      => array(
						'label'  => __( 'Car loan', 'ecreate-calculators' ),
						'fields' => array(
							'amount' => 20000,
							'rate'   => 7,
							'years'  => 5,
						),
					),
					'personal' => array(
						'label'  => __( 'Personal loan', 'ecreate-calculators' ),
						'fields' => array(
							'amount' => 10000,
							'rate'   => 12,
							'years'  => 3,
						),
					),
					'home'     => array(
						'label'  => __( 'Home loan', 'ecreate-calculators' ),
						'fields' => array(
							'amount' => 250000,
							'rate'   => 6.5,
							'years'  => 25,
						),
					),
				),
				'fields'      => array(
					'amount' => array(
						'label'   => __( 'Loan amount', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 25000,
						'min'     => 1000,
						'max'     => 5000000,
						'step'    => 1000,
					),
					'rate'   => array(
						'label'   => __( 'Interest rate', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% per year', 'ecreate-calculators' ),
						'default' => 8,
						'min'     => 0.5,
						'max'     => 25,
						'step'    => 0.1,
					),
					'years'  => array(
						'label'   => __( 'Loan term', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 5,
						'min'     => 1,
						'max'     => 40,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Monthly payment', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'principal' => array(
						'label'  => __( 'Amount borrowed', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'interest'  => array(
						'label'  => __( 'Total interest', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'total'     => array(
						'label'  => __( 'Total to repay', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'principal' => __( 'Amount borrowed', 'ecreate-calculators' ),
					'interest'  => __( 'Total interest', 'ecreate-calculators' ),
				),
			),

			'mortgage'   => array(
				'label'       => __( 'Mortgage', 'ecreate-calculators' ),
				'description' => __( 'Monthly mortgage payment including property tax and insurance.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'price'     => array(
						'label'   => __( 'Home price', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 300000,
						'min'     => 10000,
						'max'     => 5000000,
						'step'    => 5000,
					),
					'deposit'   => array(
						'label'   => __( 'Deposit', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% of the price', 'ecreate-calculators' ),
						'default' => 20,
						'min'     => 0,
						'max'     => 90,
						'step'    => 1,
					),
					'rate'      => array(
						'label'   => __( 'Interest rate', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% per year', 'ecreate-calculators' ),
						'default' => 6,
						'min'     => 0.5,
						'max'     => 20,
						'step'    => 0.1,
					),
					'years'     => array(
						'label'   => __( 'Mortgage term', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 25,
						'min'     => 5,
						'max'     => 40,
						'step'    => 1,
					),
					'tax'       => array(
						'label'   => __( 'Property tax', 'ecreate-calculators' ),
						'type'    => 'money',
						'unit'    => __( 'per year', 'ecreate-calculators' ),
						'default' => 0,
						'min'     => 0,
						'max'     => 60000,
						'step'    => 100,
					),
					'insurance' => array(
						'label'   => __( 'Insurance', 'ecreate-calculators' ),
						'type'    => 'money',
						'unit'    => __( 'per year', 'ecreate-calculators' ),
						'default' => 0,
						'min'     => 0,
						'max'     => 30000,
						'step'    => 100,
					),
				),
				'result'      => array(
					'label'  => __( 'Monthly payment', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'loan'     => array(
						'label'  => __( 'Amount borrowed', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'payment'  => array(
						'label'  => __( 'Loan payment a month', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'extras'   => array(
						'label'  => __( 'Tax and insurance a month', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'interest' => array(
						'label'  => __( 'Total interest', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'payment' => __( 'Loan payment', 'ecreate-calculators' ),
					'extras'  => __( 'Tax and insurance', 'ecreate-calculators' ),
				),
			),

			'savings'    => array(
				'label'       => __( 'Savings and compound interest', 'ecreate-calculators' ),
				'description' => __( 'What regular saving grows into, with compound interest.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'initial'   => array(
						'label'   => __( 'Starting amount', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 5000,
						'min'     => 0,
						'max'     => 1000000,
						'step'    => 500,
					),
					'monthly'   => array(
						'label'   => __( 'Added every month', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 200,
						'min'     => 0,
						'max'     => 20000,
						'step'    => 50,
					),
					'rate'      => array(
						'label'   => __( 'Return rate', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% per year', 'ecreate-calculators' ),
						'default' => 6,
						'min'     => 0,
						'max'     => 30,
						'step'    => 0.1,
					),
					'years'     => array(
						'label'   => __( 'Saving for', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 10,
						'min'     => 1,
						'max'     => 50,
						'step'    => 1,
					),
					'frequency' => array(
						'label'   => __( 'Interest added', 'ecreate-calculators' ),
						'type'    => 'select',
						'default' => 12,
						'options' => array(
							1  => __( 'Once a year', 'ecreate-calculators' ),
							2  => __( 'Twice a year', 'ecreate-calculators' ),
							4  => __( 'Every quarter', 'ecreate-calculators' ),
							12 => __( 'Every month', 'ecreate-calculators' ),
							36 => __( 'Every ten days', 'ecreate-calculators' ),
						),
					),
				),
				'result'      => array(
					'label'  => __( 'Final balance', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'paid'     => array(
						'label'  => __( 'Money you put in', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'interest' => array(
						'label'  => __( 'Interest earned', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'total'    => array(
						'label'  => __( 'Final balance', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'paid'     => __( 'Money you put in', 'ecreate-calculators' ),
					'interest' => __( 'Interest earned', 'ecreate-calculators' ),
				),
			),

			'retirement' => array(
				'label'       => __( 'Retirement savings', 'ecreate-calculators' ),
				'description' => __( 'What your retirement savings could reach, and the income they would give.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'age'        => array(
						'label'   => __( 'Your age now', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 35,
						'min'     => 16,
						'max'     => 80,
						'step'    => 1,
					),
					'retire_age' => array(
						'label'   => __( 'Retiring at', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years old', 'ecreate-calculators' ),
						'default' => 65,
						'min'     => 40,
						'max'     => 85,
						'step'    => 1,
					),
					'savings'    => array(
						'label'   => __( 'Saved so far', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 25000,
						'min'     => 0,
						'max'     => 5000000,
						'step'    => 1000,
					),
					'monthly'    => array(
						'label'   => __( 'Saving every month', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 400,
						'min'     => 0,
						'max'     => 20000,
						'step'    => 50,
					),
					'rate'       => array(
						'label'   => __( 'Return rate', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% per year', 'ecreate-calculators' ),
						'default' => 6,
						'min'     => 0,
						'max'     => 20,
						'step'    => 0.1,
					),
					'spending'   => array(
						'label'   => __( 'Years of retirement to cover', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 25,
						'min'     => 5,
						'max'     => 45,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Savings at retirement', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'paid'     => array(
						'label'  => __( 'Money you put in', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'growth'   => array(
						'label'  => __( 'Growth', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'income'   => array(
						'label'  => __( 'Income a year in retirement', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'saving_years' => array(
						'label'  => __( 'Years of saving left', 'ecreate-calculators' ),
						'format' => 'number',
					),
				),
				'chart'       => array(
					'paid'   => __( 'Money you put in', 'ecreate-calculators' ),
					'growth' => __( 'Growth', 'ecreate-calculators' ),
				),
			),

			/* Business. */

			'roi'        => array(
				'label'       => __( 'Return on investment', 'ecreate-calculators' ),
				'description' => __( 'Gain, return and yearly return on an investment.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'invested' => array(
						'label'   => __( 'Amount invested', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 10000,
						'min'     => 1,
						'max'     => 5000000,
						'step'    => 500,
					),
					'returned' => array(
						'label'   => __( 'Amount it is worth now', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 13500,
						'min'     => 0,
						'max'     => 10000000,
						'step'    => 500,
					),
					'years'    => array(
						'label'   => __( 'Held for', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 3,
						'min'     => 1,
						'max'     => 50,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Return on investment', 'ecreate-calculators' ),
					'format' => 'percent',
				),
				'rows'        => array(
					'gain'       => array(
						'label'  => __( 'Gain', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'annualised' => array(
						'label'  => __( 'Return a year', 'ecreate-calculators' ),
						'format' => 'percent',
					),
					'multiple'   => array(
						'label'    => __( 'Times your money', 'ecreate-calculators' ),
						'format'   => 'number',
						'decimals' => 2,
					),
				),
				'chart'       => array(
					'invested' => __( 'Amount invested', 'ecreate-calculators' ),
					'gain'     => __( 'Gain', 'ecreate-calculators' ),
				),
			),

			'margin'     => array(
				'label'       => __( 'Profit margin and markup', 'ecreate-calculators' ),
				'description' => __( 'Profit, margin and markup from a cost and a selling price.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'cost'  => array(
						'label'   => __( 'Cost', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 40,
						'min'     => 0,
						'max'     => 1000000,
						'step'    => 1,
					),
					'price' => array(
						'label'   => __( 'Selling price', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 100,
						'min'     => 0,
						'max'     => 1000000,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Profit margin', 'ecreate-calculators' ),
					'format' => 'percent',
				),
				'rows'        => array(
					'profit' => array(
						'label'  => __( 'Profit', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'markup' => array(
						'label'  => __( 'Markup', 'ecreate-calculators' ),
						'format' => 'percent',
					),
					'cost'   => array(
						'label'  => __( 'Cost', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'cost'   => __( 'Cost', 'ecreate-calculators' ),
					'profit' => __( 'Profit', 'ecreate-calculators' ),
				),
			),

			'freelance'  => array(
				'label'       => __( 'Freelance hourly rate', 'ecreate-calculators' ),
				'description' => __( 'The hourly rate that pays the income you want.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'income'   => array(
						'label'   => __( 'Income you want a year', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 60000,
						'min'     => 1000,
						'max'     => 2000000,
						'step'    => 1000,
					),
					'expenses' => array(
						'label'   => __( 'Business costs a year', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 8000,
						'min'     => 0,
						'max'     => 500000,
						'step'    => 500,
					),
					'hours'    => array(
						'label'   => __( 'Billable hours a week', 'ecreate-calculators' ),
						'type'    => 'number',
						'unit'    => __( 'hours', 'ecreate-calculators' ),
						'default' => 25,
						'min'     => 1,
						'max'     => 80,
						'step'    => 1,
					),
					'weeks'    => array(
						'label'   => __( 'Weeks you work a year', 'ecreate-calculators' ),
						'type'    => 'number',
						'unit'    => __( 'weeks', 'ecreate-calculators' ),
						'default' => 46,
						'min'     => 1,
						'max'     => 52,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Hourly rate', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'needed'  => array(
						'label'  => __( 'To earn a year', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'billable' => array(
						'label'  => __( 'Billable hours a year', 'ecreate-calculators' ),
						'format' => 'number',
					),
					'day'     => array(
						'label'  => __( 'Day rate, eight hours', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'income'   => __( 'Your income', 'ecreate-calculators' ),
					'expenses' => __( 'Business costs', 'ecreate-calculators' ),
				),
			),

			'tip'        => array(
				'label'       => __( 'Tip and bill split', 'ecreate-calculators' ),
				'description' => __( 'The tip, the total and what each person pays.', 'ecreate-calculators' ),
				'presets'     => array(),
				'fields'      => array(
					'bill'   => array(
						'label'   => __( 'Bill', 'ecreate-calculators' ),
						'type'    => 'money',
						'default' => 80,
						'min'     => 0,
						'max'     => 100000,
						'step'    => 1,
					),
					'tip'    => array(
						'label'   => __( 'Tip', 'ecreate-calculators' ),
						'type'    => 'percent',
						'unit'    => __( '% of the bill', 'ecreate-calculators' ),
						'default' => 10,
						'min'     => 0,
						'max'     => 50,
						'step'    => 1,
					),
					'people' => array(
						'label'   => __( 'Sharing between', 'ecreate-calculators' ),
						'type'    => 'number',
						'unit'    => __( 'people', 'ecreate-calculators' ),
						'default' => 2,
						'min'     => 1,
						'max'     => 50,
						'step'    => 1,
					),
				),
				'result'      => array(
					'label'  => __( 'Each person pays', 'ecreate-calculators' ),
					'format' => 'money',
				),
				'rows'        => array(
					'tip'   => array(
						'label'  => __( 'Tip', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'total' => array(
						'label'  => __( 'Total to pay', 'ecreate-calculators' ),
						'format' => 'money',
					),
					'bill'  => array(
						'label'  => __( 'Bill', 'ecreate-calculators' ),
						'format' => 'money',
					),
				),
				'chart'       => array(
					'bill' => __( 'Bill', 'ecreate-calculators' ),
					'tip'  => __( 'Tip', 'ecreate-calculators' ),
				),
			),

			/* Health. These use the units setting. */

			'bmi'        => array(
				'label'       => __( 'Body mass index', 'ecreate-calculators' ),
				'description' => __( 'BMI from height and weight, with the healthy weight range.', 'ecreate-calculators' ),
				'uses_units'  => true,
				'presets'     => array(),
				'fields'      => array(
					'height' => array(
						'label' => __( 'Height', 'ecreate-calculators' ),
						'type'  => 'length',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 170,
								'min'     => 90,
								'max'     => 230,
								'step'    => 1,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 67,
								'min'     => 36,
								'max'     => 90,
								'step'    => 0.5,
							),
						),
					),
					'weight' => array(
						'label' => __( 'Weight', 'ecreate-calculators' ),
						'type'  => 'mass',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'kg', 'ecreate-calculators' ),
								'default' => 70,
								'min'     => 25,
								'max'     => 250,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'lb', 'ecreate-calculators' ),
								'default' => 154,
								'min'     => 55,
								'max'     => 550,
								'step'    => 1,
							),
						),
					),
				),
				'result'      => array(
					'label'    => __( 'Body mass index', 'ecreate-calculators' ),
					'format'   => 'number',
					'decimals' => 1,
				),
				'rows'        => array(
					'category' => array(
						'label'  => __( 'Category', 'ecreate-calculators' ),
						'format' => 'text',
					),
					'healthy'  => array(
						'label'  => __( 'Healthy weight for your height', 'ecreate-calculators' ),
						'format' => 'text',
					),
				),
				'chart'       => array(),
			),

			'calories'   => array(
				'label'       => __( 'Daily calories', 'ecreate-calculators' ),
				'description' => __( 'Calories a day to keep, lose or gain weight.', 'ecreate-calculators' ),
				'uses_units'  => true,
				'presets'     => array(),
				'fields'      => array(
					'sex'      => array(
						'label'   => __( 'Sex', 'ecreate-calculators' ),
						'type'    => 'select',
						'default' => 'female',
						'options' => array(
							'female' => __( 'Female', 'ecreate-calculators' ),
							'male'   => __( 'Male', 'ecreate-calculators' ),
						),
					),
					'age'      => array(
						'label'   => __( 'Age', 'ecreate-calculators' ),
						'type'    => 'years',
						'unit'    => __( 'years', 'ecreate-calculators' ),
						'default' => 35,
						'min'     => 15,
						'max'     => 90,
						'step'    => 1,
					),
					'height'   => array(
						'label' => __( 'Height', 'ecreate-calculators' ),
						'type'  => 'length',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 170,
								'min'     => 90,
								'max'     => 230,
								'step'    => 1,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 67,
								'min'     => 36,
								'max'     => 90,
								'step'    => 0.5,
							),
						),
					),
					'weight'   => array(
						'label' => __( 'Weight', 'ecreate-calculators' ),
						'type'  => 'mass',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'kg', 'ecreate-calculators' ),
								'default' => 70,
								'min'     => 25,
								'max'     => 250,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'lb', 'ecreate-calculators' ),
								'default' => 154,
								'min'     => 55,
								'max'     => 550,
								'step'    => 1,
							),
						),
					),
					'activity' => array(
						'label'   => __( 'How active you are', 'ecreate-calculators' ),
						'type'    => 'select',
						'default' => '1.375',
						'options' => array(
							'1.2'    => __( 'Sitting most of the day', 'ecreate-calculators' ),
							'1.375'  => __( 'Light exercise, one to three days a week', 'ecreate-calculators' ),
							'1.55'   => __( 'Exercise three to five days a week', 'ecreate-calculators' ),
							'1.725'  => __( 'Hard exercise six or seven days a week', 'ecreate-calculators' ),
							'1.9'    => __( 'Physical job or training twice a day', 'ecreate-calculators' ),
						),
					),
				),
				'result'      => array(
					'label'  => __( 'Calories a day to stay the same', 'ecreate-calculators' ),
					'format' => 'number',
				),
				'rows'        => array(
					'bmr'  => array(
						'label'  => __( 'Calories at complete rest', 'ecreate-calculators' ),
						'format' => 'number',
					),
					'lose' => array(
						'label'  => __( 'To lose about half a kilo a week', 'ecreate-calculators' ),
						'format' => 'number',
					),
					'gain' => array(
						'label'  => __( 'To gain about half a kilo a week', 'ecreate-calculators' ),
						'format' => 'number',
					),
				),
				'chart'       => array(),
			),

			'bodyfat'    => array(
				'label'       => __( 'Body fat', 'ecreate-calculators' ),
				'description' => __( 'Body fat percentage from a few measurements.', 'ecreate-calculators' ),
				'uses_units'  => true,
				'presets'     => array(),
				'fields'      => array(
					'sex'    => array(
						'label'   => __( 'Sex', 'ecreate-calculators' ),
						'type'    => 'select',
						'default' => 'female',
						'options' => array(
							'female' => __( 'Female', 'ecreate-calculators' ),
							'male'   => __( 'Male', 'ecreate-calculators' ),
						),
					),
					'height' => array(
						'label' => __( 'Height', 'ecreate-calculators' ),
						'type'  => 'length',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 170,
								'min'     => 90,
								'max'     => 230,
								'step'    => 1,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 67,
								'min'     => 36,
								'max'     => 90,
								'step'    => 0.5,
							),
						),
					),
					'weight' => array(
						'label' => __( 'Weight', 'ecreate-calculators' ),
						'type'  => 'mass',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'kg', 'ecreate-calculators' ),
								'default' => 70,
								'min'     => 25,
								'max'     => 250,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'lb', 'ecreate-calculators' ),
								'default' => 154,
								'min'     => 55,
								'max'     => 550,
								'step'    => 1,
							),
						),
					),
					'neck'   => array(
						'label' => __( 'Neck', 'ecreate-calculators' ),
						'type'  => 'length',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 34,
								'min'     => 20,
								'max'     => 70,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 13.5,
								'min'     => 8,
								'max'     => 28,
								'step'    => 0.25,
							),
						),
					),
					'waist'  => array(
						'label' => __( 'Waist', 'ecreate-calculators' ),
						'type'  => 'length',
						'units' => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 80,
								'min'     => 40,
								'max'     => 200,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 31.5,
								'min'     => 16,
								'max'     => 80,
								'step'    => 0.25,
							),
						),
					),
					'hip'    => array(
						'label'   => __( 'Hips', 'ecreate-calculators' ),
						'type'    => 'length',
						'show_if' => array( 'sex' => 'female' ),
						'units'   => array(
							'metric'   => array(
								'unit'    => __( 'cm', 'ecreate-calculators' ),
								'default' => 95,
								'min'     => 50,
								'max'     => 200,
								'step'    => 0.5,
							),
							'imperial' => array(
								'unit'    => __( 'inches', 'ecreate-calculators' ),
								'default' => 37.5,
								'min'     => 20,
								'max'     => 80,
								'step'    => 0.25,
							),
						),
					),
				),
				'result'      => array(
					'label'  => __( 'Body fat', 'ecreate-calculators' ),
					'format' => 'percent',
				),
				'rows'        => array(
					'category' => array(
						'label'  => __( 'Category', 'ecreate-calculators' ),
						'format' => 'text',
					),
					'fat'      => array(
						'label'  => __( 'Fat', 'ecreate-calculators' ),
						'format' => 'weight',
					),
					'lean'     => array(
						'label'  => __( 'Everything else', 'ecreate-calculators' ),
						'format' => 'weight',
					),
				),
				'chart'       => array(
					'fat'  => __( 'Fat', 'ecreate-calculators' ),
					'lean' => __( 'Everything else', 'ecreate-calculators' ),
				),
			),
		);

		/**
		 * Filters the available calculators.
		 *
		 * @since 1.0.0
		 * @param array $calculators Calculators keyed by id.
		 */
		return apply_filters( 'eccalc_calculators', $calculators );
	}

	/**
	 * One calculator, or null when the id is unknown.
	 *
	 * @param string $id Calculator id.
	 * @return array|null
	 */
	public static function get( $id ) {
		$all = self::all();
		return isset( $all[ $id ] ) ? $all[ $id ] : null;
	}

	/**
	 * Whether a calculator exists.
	 *
	 * @param string $id Calculator id.
	 * @return bool
	 */
	public static function exists( $id ) {
		return null !== self::get( $id );
	}

	/**
	 * A field as it applies under one unit system, so the rest of the plugin
	 * can treat a measurement like any other number.
	 *
	 * @param array  $field Field definition.
	 * @param string $units metric or imperial.
	 * @return array
	 */
	public static function field_for_units( $field, $units ) {

		if ( empty( $field['units'] ) ) {
			return $field;
		}

		$units = isset( $field['units'][ $units ] ) ? $units : 'metric';

		return array_merge( $field, $field['units'][ $units ] );
	}

	/**
	 * The fields of a calculator, each resolved for the unit system in use.
	 *
	 * @param string $id    Calculator id.
	 * @param string $units metric or imperial.
	 * @return array
	 */
	public static function fields( $id, $units = 'metric' ) {

		$calculator = self::get( $id );

		if ( ! $calculator ) {
			return array();
		}

		$fields = array();
		foreach ( $calculator['fields'] as $field_id => $field ) {
			$fields[ $field_id ] = self::field_for_units( $field, $units );
		}

		return $fields;
	}

	/**
	 * Field values for a calculator: its own defaults, then a preset, then
	 * anything passed in, each kept inside its own range.
	 *
	 * @param string $id        Calculator id.
	 * @param array  $overrides Values from a block, widget or shortcode.
	 * @param string $units     metric or imperial.
	 * @return array
	 */
	public static function field_values( $id, $overrides = array(), $units = 'metric' ) {

		$calculator = self::get( $id );
		if ( ! $calculator ) {
			return array();
		}

		$fields = self::fields( $id, $units );
		$values = array();

		foreach ( $fields as $field_id => $field ) {
			$values[ $field_id ] = $field['default'];
		}

		$preset = isset( $overrides['preset_fields'] ) ? $overrides['preset_fields'] : '';
		if ( $preset && isset( $calculator['presets'][ $preset ]['fields'] ) ) {
			$values = array_merge( $values, $calculator['presets'][ $preset ]['fields'] );
		}

		foreach ( $fields as $field_id => $field ) {

			$given = isset( $overrides[ $field_id ] ) ? $overrides[ $field_id ] : null;

			if ( 'select' === $field['type'] ) {
				if ( null !== $given && isset( $field['options'][ $given ] ) ) {
					$values[ $field_id ] = $given;
				}
				continue;
			}

			if ( null !== $given && '' !== $given && is_numeric( $given ) ) {
				$values[ $field_id ] = (float) $given;
			}

			// Keep every value inside the slider's range, so the number, the
			// slider and the result can never disagree.
			$values[ $field_id ] = min( (float) $field['max'], max( (float) $field['min'], (float) $values[ $field_id ] ) );
		}

		return $values;
	}

	/**
	 * Whether a field is shown for the values in use, for example the hip
	 * measurement only when the answer is female.
	 *
	 * @param array $field  Field definition.
	 * @param array $values Current values.
	 * @return bool
	 */
	public static function field_is_shown( $field, $values ) {

		if ( empty( $field['show_if'] ) ) {
			return true;
		}

		foreach ( $field['show_if'] as $other => $needed ) {
			if ( ! isset( $values[ $other ] ) || (string) $values[ $other ] !== (string) $needed ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Work out the results for a set of field values.
	 *
	 * @param string $id     Calculator id.
	 * @param array  $values Field values.
	 * @param string $units  metric or imperial.
	 * @return array
	 */
	public static function calculate( $id, $values, $units = 'metric' ) {
		return Eccalc_Maths::calculate( $id, $values, $units );
	}

	/**
	 * Whether any calculator uses metric or imperial units. The units setting
	 * is hidden until one does, so nobody changes a setting that does nothing.
	 *
	 * @return bool
	 */
	public static function any_uses_units() {

		foreach ( self::all() as $calculator ) {
			if ( ! empty( $calculator['uses_units'] ) ) {
				return true;
			}
		}

		return false;
	}
}
