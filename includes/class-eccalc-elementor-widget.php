<?php
/**
 * The Elementor widget.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A calculator as an Elementor widget, with the same settings as the block and
 * the shortcode.
 */
class Eccalc_Elementor_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'ecreate-calculator';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Calculator', 'ecreate-calculators' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-number-field';
	}

	/**
	 * Panel category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'ecreate' );
	}

	/**
	 * Search words.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'calculator', 'loan', 'finance', 'estimate', 'ecreate' );
	}

	/**
	 * Styles the widget needs.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'eccalc-frontend' );
	}

	/**
	 * Scripts the widget needs.
	 *
	 * @return array
	 */
	public function get_script_depends() {
		return array( 'eccalc-frontend' );
	}

	/**
	 * Options list helper.
	 *
	 * @param array  $items List keyed by id.
	 * @param string $first Optional first entry label.
	 * @return array
	 */
	private function options( $items, $first = '' ) {
		$options = '' !== $first ? array( '' => $first ) : array();
		foreach ( $items as $id => $item ) {
			$options[ $id ] = $item['label'];
		}
		return $options;
	}

	/**
	 * The controls in the Elementor panel.
	 */
	protected function register_controls() {

		$calculators = Eccalc_Calculators::all();
		$first       = key( $calculators );
		$site        = __( 'Use site setting', 'ecreate-calculators' );

		$this->start_controls_section(
			'eccalc_section_calculator',
			array( 'label' => __( 'Calculator', 'ecreate-calculators' ) )
		);

		$this->add_control(
			'type',
			array(
				'label'   => __( 'Type', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => $first,
				'options' => $this->options( $calculators ),
			)
		);

		foreach ( $calculators as $calculator_id => $calculator ) {

			if ( ! empty( $calculator['presets'] ) ) {
				$this->add_control(
					'preset_fields_' . $calculator_id,
					array(
						'label'     => __( 'Starting values', 'ecreate-calculators' ),
						'type'      => \Elementor\Controls_Manager::SELECT,
						'default'   => '',
						'options'   => $this->options( $calculator['presets'], __( 'Default', 'ecreate-calculators' ) ),
						'condition' => array( 'type' => $calculator_id ),
					)
				);
			}

			// A measurement is defined per unit system, so ask for the metric
			// form: the site's own unit setting decides what visitors see.
			foreach ( Eccalc_Calculators::fields( $calculator_id, 'metric' ) as $field_id => $field ) {

				if ( 'select' === $field['type'] ) {
					$this->add_control(
						$calculator_id . '_' . $field_id,
						array(
							/* translators: %s: field name, for example Sex. */
							'label'     => sprintf( __( '%s: starting value', 'ecreate-calculators' ), $field['label'] ),
							'type'      => \Elementor\Controls_Manager::SELECT,
							'default'   => '',
							'options'   => array( '' => __( 'Default', 'ecreate-calculators' ) ) + $field['options'],
							'condition' => array( 'type' => $calculator_id ),
						)
					);
				} else {
					$this->add_control(
						$calculator_id . '_' . $field_id,
						array(
							/* translators: %s: field name, for example Loan amount. */
							'label'       => sprintf( __( '%s: starting value', 'ecreate-calculators' ), $field['label'] ),
							'type'        => \Elementor\Controls_Manager::NUMBER,
							'min'         => $field['min'],
							'max'         => $field['max'],
							'step'        => $field['step'],
							'placeholder' => $field['default'],
							'condition'   => array( 'type' => $calculator_id ),
						)
					);
				}

				$this->add_control(
					$calculator_id . '_label_' . $field_id,
					array(
						/* translators: %s: field name, for example Loan amount. */
						'label'       => sprintf( __( '%s: wording', 'ecreate-calculators' ), $field['label'] ),
						'type'        => \Elementor\Controls_Manager::TEXT,
						'placeholder' => $field['label'],
						'condition'   => array( 'type' => $calculator_id ),
					)
				);
			}
		}

		$this->add_control(
			'label_result',
			array(
				'label'       => __( 'Result wording', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$this->end_controls_section();

		/* Currency and numbers. */

		$this->start_controls_section(
			'eccalc_section_currency',
			array( 'label' => __( 'Currency and numbers', 'ecreate-calculators' ) )
		);

		$this->add_control(
			'currency_symbol',
			array(
				'label'       => __( 'Currency symbol', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => $site,
			)
		);

		$this->add_control(
			'currency_place',
			array(
				'label'   => __( 'Symbol position', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''       => $site,
					'before' => __( 'Before the number', 'ecreate-calculators' ),
					'after'  => __( 'After the number', 'ecreate-calculators' ),
				),
			)
		);

		$this->add_control(
			'number_format',
			array(
				'label'   => __( 'Number format', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''              => $site,
					'international' => '1,234,567.89',
					'indian'        => '12,34,567.89',
					'european'      => '1.234.567,89',
					'space'         => '1 234 567,89',
				),
			)
		);

		$this->add_control(
			'decimals',
			array(
				'label'       => __( 'Decimal places', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 4,
				'placeholder' => $site,
			)
		);

		$this->add_control(
			'currency_picker',
			array(
				'label'   => __( 'Visitor can pick the currency', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''    => $site,
					'yes' => __( 'Show the dropdown', 'ecreate-calculators' ),
					'no'  => __( 'Hide it', 'ecreate-calculators' ),
				),
			)
		);

		$currencies = array( '' => $site );
		foreach ( array_keys( Eccalc_Currencies::all() ) as $currency_code ) {
			$currencies[ $currency_code ] = Eccalc_Currencies::label( $currency_code );
		}

		$this->add_control(
			'currency_code',
			array(
				'label'     => __( 'Start with', 'ecreate-calculators' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => $currencies,
				'condition' => array( 'currency_picker' => 'yes' ),
			)
		);

		$this->add_control(
			'units',
			array(
				'label'   => __( 'Units', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''         => $site,
					'metric'   => __( 'Metric', 'ecreate-calculators' ),
					'imperial' => __( 'Imperial', 'ecreate-calculators' ),
				),
			)
		);

		$this->end_controls_section();

		/* Design. */

		$this->start_controls_section(
			'eccalc_section_design',
			array(
				'label' => __( 'Design', 'ecreate-calculators' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'preset',
			array(
				'label'   => __( 'Style preset', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => $this->options( Eccalc_Settings::get_presets(), $site ),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'ecreate-calculators' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''        => $site,
					'split'   => __( 'Side by side', 'ecreate-calculators' ),
					'card'    => __( 'Card', 'ecreate-calculators' ),
					'stacked' => __( 'Stacked', 'ecreate-calculators' ),
					'minimal' => __( 'Minimal', 'ecreate-calculators' ),
				),
			)
		);

		$colors = array(
			'accent'     => __( 'Accent colour', 'ecreate-calculators' ),
			'background' => __( 'Background colour', 'ecreate-calculators' ),
			'text'       => __( 'Text colour', 'ecreate-calculators' ),
			'muted'      => __( 'Secondary text colour', 'ecreate-calculators' ),
			'border'     => __( 'Border colour', 'ecreate-calculators' ),
			'result_bg'  => __( 'Result panel colour', 'ecreate-calculators' ),
		);

		foreach ( $colors as $color_id => $color_label ) {
			$this->add_control(
				$color_id,
				array(
					'label' => $color_label,
					'type'  => \Elementor\Controls_Manager::COLOR,
				)
			);
		}

		$sizes = array(
			'radius'      => array( __( 'Corner radius', 'ecreate-calculators' ), 0, 40 ),
			'font_size'   => array( __( 'Text size', 'ecreate-calculators' ), 10, 30 ),
			'result_size' => array( __( 'Result size', 'ecreate-calculators' ), 14, 80 ),
			'spacing'     => array( __( 'Spacing', 'ecreate-calculators' ), 4, 60 ),
			'max_width'   => array( __( 'Maximum width', 'ecreate-calculators' ), 0, 2000 ),
		);

		foreach ( $sizes as $size_id => $size ) {
			$this->add_control(
				$size_id,
				array(
					'label'       => $size[0],
					'type'        => \Elementor\Controls_Manager::NUMBER,
					'min'         => $size[1],
					'max'         => $size[2],
					'placeholder' => $site,
				)
			);
		}

		$this->end_controls_section();

		/* Parts, small print and button. */

		$this->start_controls_section(
			'eccalc_section_parts',
			array( 'label' => __( 'Parts, small print and button', 'ecreate-calculators' ) )
		);

		$parts = array(
			'show_sliders'   => __( 'Sliders', 'ecreate-calculators' ),
			'show_chart'     => __( 'Chart', 'ecreate-calculators' ),
			'show_breakdown' => __( 'Breakdown table', 'ecreate-calculators' ),
		);

		foreach ( $parts as $part_id => $part_label ) {
			$this->add_control(
				$part_id,
				array(
					'label'   => $part_label,
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => '',
					'options' => array(
						''    => $site,
						'yes' => __( 'Show', 'ecreate-calculators' ),
						'no'  => __( 'Hide', 'ecreate-calculators' ),
					),
				)
			);
		}

		$this->add_control(
			'disclaimer',
			array(
				'label'       => __( 'Small print', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => $site,
			)
		);

		$this->add_control(
			'cta_text',
			array(
				'label'       => __( 'Button text', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
			)
		);

		$this->add_control(
			'cta_url',
			array(
				'label'       => __( 'Button link', 'ecreate-calculators' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Show the widget.
	 */
	protected function render() {

		$controls = $this->get_settings_for_display();
		$type     = isset( $controls['type'] ) ? sanitize_key( $controls['type'] ) : '';

		if ( ! Eccalc_Calculators::exists( $type ) ) {
			return;
		}

		$calculator = Eccalc_Calculators::get( $type );
		$overrides  = array();

		$simple = array(
			'preset',
			'layout',
			'accent',
			'background',
			'text',
			'muted',
			'border',
			'result_bg',
			'radius',
			'font_size',
			'result_size',
			'spacing',
			'max_width',
			'currency_symbol',
			'currency_place',
			'currency_picker',
			'currency_code',
			'number_format',
			'decimals',
			'units',
			'show_sliders',
			'show_chart',
			'show_breakdown',
			'disclaimer',
			'label_result',
			'cta_text',
		);

		foreach ( $simple as $key ) {
			if ( isset( $controls[ $key ] ) && '' !== trim( (string) $controls[ $key ] ) ) {
				$overrides[ $key ] = $controls[ $key ];
			}
		}

		// Per-calculator controls are prefixed so two calculators never clash.
		if ( ! empty( $controls[ 'preset_fields_' . $type ] ) ) {
			$overrides['preset_fields'] = $controls[ 'preset_fields_' . $type ];
		}

		foreach ( array_keys( $calculator['fields'] ) as $field_id ) {
			$value = isset( $controls[ $type . '_' . $field_id ] ) ? $controls[ $type . '_' . $field_id ] : '';
			if ( '' !== trim( (string) $value ) ) {
				$overrides[ $field_id ] = $value;
			}
			$label = isset( $controls[ $type . '_label_' . $field_id ] ) ? $controls[ $type . '_label_' . $field_id ] : '';
			if ( '' !== trim( (string) $label ) ) {
				$overrides[ 'label_' . $field_id ] = $label;
			}
		}

		if ( ! empty( $controls['cta_url']['url'] ) ) {
			$overrides['cta_url']     = $controls['cta_url']['url'];
			$overrides['cta_new_tab'] = ! empty( $controls['cta_url']['is_external'] ) ? 'yes' : 'no';
		}

		// The renderer escapes every value it prints.
		echo Eccalc_Render::render( $type, $overrides ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
