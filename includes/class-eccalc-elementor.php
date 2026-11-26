<?php
/**
 * Optional Elementor widget. Loaded only when Elementor is active; the plugin
 * works exactly the same without it.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the widget and its category with Elementor.
 */
class Eccalc_Elementor {

	/**
	 * Add the hooks.
	 */
	public function register_hooks() {
		add_action( 'elementor/widgets/register', array( $this, 'register_widget' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
	}

	/**
	 * Register the widget.
	 *
	 * @param object $widgets_manager Elementor widget manager.
	 */
	public function register_widget( $widgets_manager ) {
		require_once ECCALC_DIR . 'includes/class-eccalc-elementor-widget.php';
		$widgets_manager->register( new Eccalc_Elementor_Widget() );
	}

	/**
	 * Add an "Ecreate" section to the widget panel.
	 *
	 * @param object $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'ecreate',
			array(
				'title' => __( 'Ecreate', 'ecreate-calculators' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}
}
