<?php
/**
 * The block for the normal WordPress editor. No page builder needed.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the ecreate/calculator block. It renders on the server through
 * the shared renderer, so the editor preview matches the front end.
 */
class Eccalc_Block {

	/**
	 * Add the hooks.
	 */
	public function register_hooks() {
		add_action( 'init', array( $this, 'register_block' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'editor_assets' ) );
	}

	/**
	 * The block attributes, all optional strings so an empty one falls back to
	 * the settings page.
	 *
	 * @return array
	 */
	private function attributes() {

		$attributes = array(
			'type' => array(
				'type'    => 'string',
				'default' => 'loan',
			),
		);

		foreach ( array_keys( Eccalc_Shortcode::defaults() ) as $key ) {
			if ( 'type' === $key ) {
				continue;
			}
			$attributes[ $key ] = array(
				'type'    => 'string',
				'default' => '',
			);
		}

		return $attributes;
	}

	/**
	 * Register the block type.
	 */
	public function register_block() {

		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}

		register_block_type(
			'ecreate/calculator',
			array(
				'api_version'     => 2,
				'title'           => __( 'Calculator', 'ecreate-calculators' ),
				'description'     => __( 'A ready-made calculator you can restyle and reword.', 'ecreate-calculators' ),
				'category'        => 'widgets',
				'icon'            => 'calculator',
				'keywords'        => array( 'calculator', 'loan', 'finance', 'estimate' ),
				'editor_script'   => 'eccalc-block',
				'style'           => 'eccalc-frontend',
				'editor_style'    => 'eccalc-frontend',
				'attributes'      => $this->attributes(),
				'render_callback' => array( $this, 'render' ),
			)
		);
	}

	/**
	 * Render the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render( $attributes ) {

		$attributes = is_array( $attributes ) ? $attributes : array();
		$type       = isset( $attributes['type'] ) ? sanitize_key( $attributes['type'] ) : 'loan';

		if ( ! Eccalc_Calculators::exists( $type ) ) {
			return '';
		}

		$overrides = array();
		foreach ( $attributes as $key => $value ) {
			if ( 'type' !== $key && '' !== trim( (string) $value ) ) {
				$overrides[ $key ] = $value;
			}
		}

		return Eccalc_Render::render( $type, $overrides );
	}

	/**
	 * The editor script and the data it needs to build its controls.
	 */
	public function editor_assets() {

		Eccalc_Render::register_assets();

		wp_enqueue_script(
			'eccalc-block',
			ECCALC_URL . 'assets/js/eccalc-block.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-i18n', 'wp-server-side-render' ),
			Eccalc_Render::asset_version( 'assets/js/eccalc-block.js' ),
			true
		);

		$calculators = array();
		foreach ( Eccalc_Calculators::all() as $id => $calculator ) {
			$fields = array();
			// A measurement is defined per unit system, so ask for the metric
			// form: the site's own unit setting decides what visitors see.
			foreach ( Eccalc_Calculators::fields( $id, 'metric' ) as $field_id => $field ) {

				$entry = array(
					'id'    => $field_id,
					'label' => $field['label'],
					'type'  => $field['type'],
				);

				if ( 'select' === $field['type'] ) {
					$entry['options'] = array();
					foreach ( $field['options'] as $option_value => $option_label ) {
						$entry['options'][] = array(
							'id'    => (string) $option_value,
							'label' => $option_label,
						);
					}
				}

				$fields[] = $entry;
			}
			$presets = array();
			foreach ( $calculator['presets'] as $preset_id => $preset ) {
				$presets[] = array(
					'id'    => $preset_id,
					'label' => $preset['label'],
				);
			}
			$calculators[] = array(
				'id'      => $id,
				'label'   => $calculator['label'],
				'fields'  => $fields,
				'presets' => $presets,
			);
		}

		$presets = array();
		foreach ( Eccalc_Settings::get_presets() as $preset_id => $preset ) {
			$presets[] = array(
				'id'    => $preset_id,
				'label' => $preset['label'],
			);
		}

		$currencies = array();
		foreach ( array_keys( Eccalc_Currencies::all() ) as $code ) {
			$currencies[] = array(
				'id'    => $code,
				'label' => Eccalc_Currencies::label( $code ),
			);
		}

		wp_localize_script(
			'eccalc-block',
			'eccalcBlockData',
			array(
				'calculators' => $calculators,
				'presets'     => $presets,
				'settingsUrl' => Eccalc_Admin::page_url(),
				'currencies'  => $currencies,
			)
		);

		wp_set_script_translations( 'eccalc-block', 'ecreate-calculators' );
	}
}
