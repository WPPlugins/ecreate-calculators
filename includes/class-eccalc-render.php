<?php
/**
 * Turns a calculator into HTML.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared renderer used by the shortcode, the block and the Elementor widget,
 * so a calculator looks and behaves the same everywhere.
 */
class Eccalc_Render {

	/**
	 * Counts instances so each one gets a unique id.
	 *
	 * @var int
	 */
	private static $instance = 0;

	/**
	 * Register the front-end assets.
	 */
	public static function register_hooks() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'elementor/frontend/after_register_scripts', array( __CLASS__, 'register_assets' ) );
	}

	/**
	 * Version string for an asset: the plugin version plus the file's own
	 * timestamp, so a changed file is never served from an old cache.
	 *
	 * @param string $path Path inside the plugin, for example assets/css/eccalc-frontend.css.
	 * @return string
	 */
	public static function asset_version( $path ) {

		$file = ECCALC_DIR . $path;
		$time = file_exists( $file ) ? filemtime( $file ) : false;

		return $time ? ECCALC_VERSION . '.' . $time : ECCALC_VERSION;
	}

	/**
	 * Register (but do not enqueue) the styles and script. They are enqueued
	 * only on pages that actually contain a calculator.
	 */
	public static function register_assets() {
		if ( ! wp_style_is( 'eccalc-frontend', 'registered' ) ) {
			wp_register_style( 'eccalc-frontend', ECCALC_URL . 'assets/css/eccalc-frontend.css', array(), self::asset_version( 'assets/css/eccalc-frontend.css' ) );
		}
		if ( ! wp_script_is( 'eccalc-frontend', 'registered' ) ) {
			wp_register_script( 'eccalc-frontend', ECCALC_URL . 'assets/js/eccalc-frontend.js', array(), self::asset_version( 'assets/js/eccalc-frontend.js' ), true );
		}
	}

	/**
	 * Load the assets for a page that has a calculator on it.
	 */
	public static function enqueue_assets() {
		self::register_assets();
		wp_enqueue_style( 'eccalc-frontend' );
		wp_enqueue_script( 'eccalc-frontend' );
	}

	/**
	 * The CSS custom properties that carry the design settings.
	 *
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	public static function style_attribute( $settings ) {

		$shadow = 'soft' === $settings['shadow'] ? '0 1px 3px rgba(0,0,0,.08)' : 'none';

		$vars = array(
			'--eccalc-accent'      => $settings['accent'],
			'--eccalc-bg'          => $settings['background'],
			'--eccalc-text'        => $settings['text'],
			'--eccalc-muted'       => $settings['muted'],
			'--eccalc-border'      => $settings['border'],
			'--eccalc-result-bg'   => $settings['result_bg'],
			'--eccalc-radius'      => (int) $settings['radius'] . 'px',
			'--eccalc-shadow'      => $shadow,
			'--eccalc-font-size'   => (int) $settings['font_size'] . 'px',
			'--eccalc-result-size' => (int) $settings['result_size'] . 'px',
			'--eccalc-gap'         => (int) $settings['spacing'] . 'px',
		);

		if ( (int) $settings['max_width'] > 0 ) {
			$vars['--eccalc-max-width'] = (int) $settings['max_width'] . 'px';
		}

		$style = '';
		foreach ( $vars as $name => $value ) {
			$style .= $name . ':' . $value . ';';
		}

		return $style;
	}

	/**
	 * Settings the front-end script needs.
	 *
	 * @param array $settings Resolved settings.
	 * @return array
	 */
	private static function js_settings( $settings ) {

		$js = array(
			'currencySymbol' => $settings['currency_symbol'],
			'currencyPlace'  => $settings['currency_place'],
			'numberFormat'   => $settings['number_format'],
			'decimals'       => (int) $settings['decimals'],
			'units'          => $settings['units'],
			'weightUnit'     => 'imperial' === $settings['units'] ? __( 'lb', 'ecreate-calculators' ) : __( 'kg', 'ecreate-calculators' ),
			'weightUnits'    => array(
				'metric'   => __( 'kg', 'ecreate-calculators' ),
				'imperial' => __( 'lb', 'ecreate-calculators' ),
			),
			'yearsShort'     => __( 'Yr', 'ecreate-calculators' ),
			/* translators: %s: a number of years. */
			'yearsLong'      => __( '%s years', 'ecreate-calculators' ),
			// Words the health calculators put in their rows.
			'words'          => array(
				'under'     => __( 'Underweight', 'ecreate-calculators' ),
				'healthy'   => __( 'Healthy weight', 'ecreate-calculators' ),
				'over'      => __( 'Overweight', 'ecreate-calculators' ),
				'obese'     => __( 'Obese', 'ecreate-calculators' ),
				/* translators: 1: lower weight, 2: upper weight, 3: unit such as kg. */
				'range'     => __( '%1$s to %2$s %3$s', 'ecreate-calculators' ),
				'essential' => __( 'Essential fat', 'ecreate-calculators' ),
				'athletic'  => __( 'Athletic', 'ecreate-calculators' ),
				'fit'       => __( 'Fit', 'ecreate-calculators' ),
				'average'   => __( 'Average', 'ecreate-calculators' ),
				'high'      => __( 'Above average', 'ecreate-calculators' ),
			),
		);

		// With the picker on, the script needs every currency it can switch to.
		if ( 'yes' === $settings['currency_picker'] ) {
			$js['currencies'] = array();
			foreach ( Eccalc_Currencies::all() as $code => $currency ) {
				$js['currencies'][ $code ] = array(
					'symbol' => $currency['symbol'],
					'place'  => $currency['place'],
					'format' => $currency['format'],
				);
			}
		}

		return $js;
	}

	/**
	 * The small unit hint shown beside a field label, for example "$" or
	 * "% per year".
	 *
	 * @param array $field    Field definition, already resolved for the units in use.
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	private static function field_unit( $field, $settings ) {

		if ( isset( $field['unit'] ) && '' !== $field['unit'] ) {
			return $field['unit'];
		}

		return 'money' === $field['type'] ? $settings['currency_symbol'] : '';
	}

	/**
	 * The small label at each end of a slider.
	 *
	 * @param array $field    Field definition.
	 * @param float $value    Value to label.
	 * @param array $settings Resolved settings.
	 * @return string
	 */
	private static function scale_label( $field, $value, $settings ) {

		if ( 'percent' === $field['type'] ) {
			return Eccalc_Format::compact_number( $value, $settings ) . '%';
		}

		if ( 'years' === $field['type'] ) {
			/* translators: %s: a number of years. */
			return sprintf( __( '%s Yr', 'ecreate-calculators' ), Eccalc_Format::compact_number( $value, $settings ) );
		}

		return Eccalc_Format::compact_number( $value, $settings );
	}

	/**
	 * The suffix shown inside a field's box, after the number.
	 *
	 * @param array $field Field definition.
	 * @return string
	 */
	private static function field_suffix( $field ) {

		switch ( $field['type'] ) {
			case 'percent':
				return '%';
			case 'years':
				return __( 'Yr', 'ecreate-calculators' );
			case 'length':
			case 'mass':
				return isset( $field['unit'] ) ? $field['unit'] : '';
			default:
				return '';
		}
	}

	/**
	 * Render a calculator.
	 *
	 * @param string $id        Calculator id.
	 * @param array  $overrides Settings and field values for this instance.
	 * @return string HTML, or an empty string for an unknown calculator.
	 */
	public static function render( $id, $overrides = array() ) {

		$calculator = Eccalc_Calculators::get( $id );
		if ( ! $calculator ) {
			return '';
		}

		self::enqueue_assets();

		$settings = Eccalc_Settings::resolve( $overrides );
		$units    = $settings['units'];
		$fields   = Eccalc_Calculators::fields( $id, $units );
		$values   = Eccalc_Calculators::field_values( $id, $overrides, $units );
		$output   = Eccalc_Calculators::calculate( $id, $values, $units );
		$uid      = 'eccalc-' . $id . '-' . ( ++self::$instance );

		$uses_units  = ! empty( $calculator['uses_units'] );
		$show_switch = $uses_units && 'yes' === $settings['unit_switch'];
		$has_chart   = ! empty( $calculator['chart'] ) && 'yes' === $settings['show_chart'];
		$has_sliders = 'yes' === $settings['show_sliders'];

		$labels = array();
		foreach ( $fields as $field_id => $field ) {
			$key                 = 'label_' . $field_id;
			$labels[ $field_id ] = isset( $overrides[ $key ] ) && '' !== $overrides[ $key ]
				? sanitize_text_field( $overrides[ $key ] )
				: $field['label'];
		}

		$result_label = isset( $overrides['label_result'] ) && '' !== $overrides['label_result']
			? sanitize_text_field( $overrides['label_result'] )
			: $calculator['result']['label'];

		// Everything the script needs to redo this on its own.
		$config = array(
			'id'       => $id,
			'values'   => $values,
			'settings' => self::js_settings( $settings ),
			'fields'   => array(),
			'result'   => array(
				'format'   => $calculator['result']['format'],
				'decimals' => isset( $calculator['result']['decimals'] ) ? (int) $calculator['result']['decimals'] : null,
			),
			'rows'     => array(),
			'chart'    => array_keys( $calculator['chart'] ),
			'units'    => $units,
		);

		foreach ( $calculator['rows'] as $row_id => $row ) {
			$config['rows'][ $row_id ] = array(
				'format'   => $row['format'],
				'decimals' => isset( $row['decimals'] ) ? (int) $row['decimals'] : null,
			);
		}

		foreach ( $calculator['fields'] as $field_id => $raw_field ) {

			$field = $fields[ $field_id ];
			$entry = array( 'type' => $field['type'] );

			if ( 'select' === $field['type'] ) {
				$entry['options'] = array_map( 'strval', array_keys( $field['options'] ) );
			} else {
				$entry['min']  = $field['min'];
				$entry['max']  = $field['max'];
				$entry['step'] = $field['step'];
			}

			if ( ! empty( $raw_field['units'] ) ) {
				$entry['units'] = $raw_field['units'];
			}

			if ( ! empty( $raw_field['show_if'] ) ) {
				$entry['showIf'] = $raw_field['show_if'];
			}

			$config['fields'][ $field_id ] = $entry;
		}

		ob_start();
		?>
		<div class="eccalc-outer" style="<?php echo esc_attr( self::style_attribute( $settings ) ); ?>">
			<div class="eccalc eccalc-layout-<?php echo esc_attr( $settings['layout'] ); ?>" id="<?php echo esc_attr( $uid ); ?>"
				data-eccalc="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">

				<div class="eccalc-inputs">

					<?php if ( 'yes' === $settings['currency_picker'] ) : ?>
						<div class="eccalc-field eccalc-field-choice">
							<div class="eccalc-field-head">
								<label for="<?php echo esc_attr( $uid . '-currency' ); ?>"><?php esc_html_e( 'Currency', 'ecreate-calculators' ); ?></label>
							</div>
							<div class="eccalc-field-input">
								<select id="<?php echo esc_attr( $uid . '-currency' ); ?>" class="eccalc-choice" data-currency>
									<?php foreach ( Eccalc_Currencies::all() as $eccalc_code => $eccalc_currency ) : ?>
										<option value="<?php echo esc_attr( $eccalc_code ); ?>" <?php selected( $eccalc_code, Eccalc_Currencies::code_for( $settings ) ); ?>><?php echo esc_html( Eccalc_Currencies::label( $eccalc_code ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					<?php endif; ?>

					<?php if ( $show_switch ) : ?>
						<div class="eccalc-units" role="group" aria-label="<?php esc_attr_e( 'Units', 'ecreate-calculators' ); ?>">
							<button type="button" class="eccalc-unit<?php echo 'metric' === $units ? ' is-on' : ''; ?>" data-units="metric"><?php esc_html_e( 'Metric', 'ecreate-calculators' ); ?></button>
							<button type="button" class="eccalc-unit<?php echo 'imperial' === $units ? ' is-on' : ''; ?>" data-units="imperial"><?php esc_html_e( 'Imperial', 'ecreate-calculators' ); ?></button>
						</div>
					<?php endif; ?>

					<?php foreach ( $fields as $field_id => $field ) : ?>
						<?php
						$unit   = self::field_unit( $field, $settings );
						$suffix = self::field_suffix( $field );
						$money  = 'money' === $field['type'];
						$choice = 'select' === $field['type'];
						$picker = 'yes' === $settings['currency_picker'];
						$shown  = Eccalc_Calculators::field_is_shown( $field, $values );
						?>
						<div class="eccalc-field<?php echo $choice ? ' eccalc-field-choice' : ''; ?>" data-field="<?php echo esc_attr( $field_id ); ?>" <?php echo $shown ? '' : 'hidden'; ?>>

							<div class="eccalc-field-head">
								<label for="<?php echo esc_attr( $uid . '-' . $field_id ); ?>"><?php echo esc_html( $labels[ $field_id ] ); ?></label>
								<?php if ( '' !== $unit && ! $choice ) : ?>
									<span class="eccalc-field-unit"<?php echo $money ? ' data-symbol' : ''; ?> data-unit-hint><?php echo esc_html( $unit ); ?></span>
								<?php endif; ?>
							</div>

							<div class="eccalc-field-input">
								<?php if ( $choice ) : ?>
									<select id="<?php echo esc_attr( $uid . '-' . $field_id ); ?>" class="eccalc-choice" data-input="<?php echo esc_attr( $field_id ); ?>">
										<?php foreach ( $field['options'] as $option_value => $option_label ) : ?>
											<option value="<?php echo esc_attr( $option_value ); ?>" <?php selected( (string) $option_value, (string) $values[ $field_id ] ); ?>><?php echo esc_html( $option_label ); ?></option>
										<?php endforeach; ?>
									</select>
								<?php else : ?>
									<?php if ( $money && ( $picker || 'before' === $settings['currency_place'] ) ) : ?>
										<span class="eccalc-affix" data-symbol data-affix="before"
											<?php echo 'before' === $settings['currency_place'] ? '' : 'hidden'; ?>><?php echo esc_html( $settings['currency_symbol'] ); ?></span>
									<?php endif; ?>
									<input type="number" id="<?php echo esc_attr( $uid . '-' . $field_id ); ?>"
										class="eccalc-number" data-input="<?php echo esc_attr( $field_id ); ?>"
										value="<?php echo esc_attr( $values[ $field_id ] ); ?>"
										min="<?php echo esc_attr( $field['min'] ); ?>"
										max="<?php echo esc_attr( $field['max'] ); ?>"
										step="<?php echo esc_attr( $field['step'] ); ?>"/>
									<?php if ( '' !== $suffix ) : ?>
										<span class="eccalc-affix" data-suffix><?php echo esc_html( $suffix ); ?></span>
									<?php elseif ( $money && ( $picker || 'after' === $settings['currency_place'] ) ) : ?>
										<span class="eccalc-affix" data-symbol data-affix="after"
											<?php echo 'after' === $settings['currency_place'] ? '' : 'hidden'; ?>><?php echo esc_html( $settings['currency_symbol'] ); ?></span>
									<?php endif; ?>
								<?php endif; ?>
							</div>

							<?php if ( $has_sliders && ! $choice ) : ?>
								<input type="range" class="eccalc-range" data-range="<?php echo esc_attr( $field_id ); ?>"
									value="<?php echo esc_attr( $values[ $field_id ] ); ?>"
									min="<?php echo esc_attr( $field['min'] ); ?>"
									max="<?php echo esc_attr( $field['max'] ); ?>"
									step="<?php echo esc_attr( $field['step'] ); ?>"
									aria-label="<?php echo esc_attr( $labels[ $field_id ] ); ?>"/>
								<div class="eccalc-scale">
									<span data-scale="min" data-scale-value="<?php echo esc_attr( $field['min'] ); ?>" data-scale-type="<?php echo esc_attr( $field['type'] ); ?>"><?php echo esc_html( self::scale_label( $field, $field['min'], $settings ) ); ?></span>
									<span data-scale="max" data-scale-value="<?php echo esc_attr( $field['max'] ); ?>" data-scale-type="<?php echo esc_attr( $field['type'] ); ?>"><?php echo esc_html( self::scale_label( $field, $field['max'], $settings ) ); ?></span>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="eccalc-results">

					<div class="eccalc-result">
						<span class="eccalc-result-label"><?php echo esc_html( $result_label ); ?></span>
						<strong class="eccalc-result-value" data-result><?php echo esc_html( Eccalc_Format::value( $output['result'], $calculator['result']['format'], $settings, isset( $calculator['result']['decimals'] ) ? $calculator['result']['decimals'] : null ) ); ?></strong>
					</div>

					<?php if ( $has_chart ) : ?>
						<?php $slices = self::chart_slices( $calculator, $output ); ?>
						<div class="eccalc-chart">
							<svg class="eccalc-donut" viewBox="0 0 42 42" role="img" aria-label="<?php echo esc_attr( $result_label ); ?>">
								<?php $eccalc_index = 0; ?>
								<?php foreach ( $slices as $eccalc_slice ) : ?>
									<circle class="eccalc-slice eccalc-slice-<?php echo (int) $eccalc_index; ?>" data-slice="<?php echo (int) $eccalc_index; ?>"
										cx="21" cy="21" r="15.9155" fill="none" stroke-width="6"
										stroke-dasharray="<?php echo esc_attr( $eccalc_slice['length'] . ' ' . ( 100 - $eccalc_slice['length'] ) ); ?>"
										stroke-dashoffset="<?php echo esc_attr( $eccalc_slice['offset'] ); ?>"></circle>
									<?php $eccalc_index++; ?>
								<?php endforeach; ?>
							</svg>
						</div>
					<?php endif; ?>

					<?php if ( 'yes' === $settings['show_breakdown'] ) : ?>
						<ul class="eccalc-breakdown">
							<?php $eccalc_chart_keys = array_keys( $calculator['chart'] ); ?>
							<?php foreach ( $calculator['rows'] as $row_id => $row ) : ?>
								<?php $eccalc_slice_index = array_search( $row_id, $eccalc_chart_keys, true ); ?>
								<li>
									<span class="eccalc-breakdown-label">
										<?php if ( $has_chart ) : ?>
											<span class="eccalc-dot<?php echo false !== $eccalc_slice_index ? ' eccalc-dot-' . (int) $eccalc_slice_index : ' eccalc-dot-total'; ?>"></span>
										<?php endif; ?>
										<?php echo esc_html( $row['label'] ); ?>
									</span>
									<span class="eccalc-breakdown-value" data-row="<?php echo esc_attr( $row_id ); ?>"><?php echo esc_html( Eccalc_Format::value( $output['rows'][ $row_id ], $row['format'], $settings, isset( $row['decimals'] ) ? $row['decimals'] : null ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( '' !== trim( (string) $settings['cta_text'] ) && '' !== trim( (string) $settings['cta_url'] ) ) : ?>
						<a class="eccalc-cta" href="<?php echo esc_url( $settings['cta_url'] ); ?>"
							<?php echo 'yes' === $settings['cta_new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo esc_html( $settings['cta_text'] ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== trim( (string) $settings['disclaimer'] ) ) : ?>
						<p class="eccalc-disclaimer"><?php echo esc_html( $settings['disclaimer'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Donut slices as percentages of the whole, ready for stroke-dasharray.
	 * The circle has a circumference of 100, so a percentage is a length.
	 *
	 * @param array $calculator Calculator definition.
	 * @param array $output     Calculated values.
	 * @return array
	 */
	public static function chart_slices( $calculator, $output ) {

		$values = array();
		foreach ( array_keys( $calculator['chart'] ) as $key ) {
			$values[] = isset( $output['chart'][ $key ] ) ? max( 0, (float) $output['chart'][ $key ] ) : 0;
		}

		$total  = array_sum( $values );
		$slices = array();
		$used   = 0;

		foreach ( $values as $value ) {
			$length   = $total > 0 ? round( ( $value / $total ) * 100, 2 ) : 0;
			$slices[] = array(
				'length' => $length,
				// A dash offset of 25 starts the first slice at the top.
				'offset' => round( 25 - $used, 2 ),
			);
			$used += $length;
		}

		return $slices;
	}
}
