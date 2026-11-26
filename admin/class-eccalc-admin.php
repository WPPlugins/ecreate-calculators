<?php
/**
 * The settings page.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menu, settings form and the live preview behind it.
 */
class Eccalc_Admin {

	/**
	 * Page slug.
	 */
	const PAGE = 'ecreate-calculators';

	/**
	 * Add the hooks.
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_post_eccalc_save_settings', array( $this, 'save_settings' ) );
		add_action( 'wp_ajax_eccalc_preview', array( $this, 'ajax_preview' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ECCALC_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * The admin page URL.
	 *
	 * @return string
	 */
	public static function page_url() {
		return admin_url( 'admin.php?page=' . self::PAGE );
	}

	/**
	 * Add the menu item.
	 */
	public function add_menu() {
		add_menu_page(
			__( 'Calculators', 'ecreate-calculators' ),
			__( 'Calculators', 'ecreate-calculators' ),
			'manage_options',
			self::PAGE,
			array( $this, 'render_page' ),
			'dashicons-calculator',
			58
		);
	}

	/**
	 * A settings link on the plugins list.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function action_links( $links ) {
		$settings = '<a href="' . esc_url( self::page_url() ) . '">' . esc_html__( 'Settings', 'ecreate-calculators' ) . '</a>';
		array_unshift( $links, $settings );
		return $links;
	}

	/**
	 * Page assets.
	 *
	 * @param string $hook Current admin page.
	 */
	public function assets( $hook ) {

		if ( 'toplevel_page_' . self::PAGE !== $hook ) {
			return;
		}

		Eccalc_Render::register_assets();
		wp_enqueue_style( 'eccalc-frontend' );
		wp_enqueue_script( 'eccalc-frontend' );

		wp_enqueue_style( 'eccalc-admin', ECCALC_URL . 'admin/css/eccalc-admin.css', array( 'wp-color-picker' ), Eccalc_Render::asset_version( 'admin/css/eccalc-admin.css' ) );
		wp_enqueue_script( 'eccalc-admin', ECCALC_URL . 'admin/js/eccalc-admin.js', array( 'jquery', 'wp-color-picker' ), Eccalc_Render::asset_version( 'admin/js/eccalc-admin.js' ), true );

		wp_localize_script(
			'eccalc-admin',
			'eccalcAdmin',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'eccalc_preview' ),
				'presets' => Eccalc_Settings::get_presets(),
			)
		);
	}

	/**
	 * Save the settings form.
	 */
	public function save_settings() {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to change these settings.', 'ecreate-calculators' ) );
		}

		check_admin_referer( 'eccalc_save_settings' );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked on the line above.
		$raw = isset( $_POST['eccalc'] ) ? wp_unslash( $_POST['eccalc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by Eccalc_Settings::sanitize().

		$settings = wp_parse_args( Eccalc_Settings::sanitize( (array) $raw ), Eccalc_Settings::get_defaults() );
		update_option( Eccalc_Settings::OPTION, $settings );

		wp_safe_redirect( add_query_arg( 'eccalc-saved', '1', self::page_url() ) );
		exit;
	}

	/**
	 * Render the preview for the values currently in the form.
	 */
	public function ajax_preview() {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		check_ajax_referer( 'eccalc_preview', 'nonce' );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked on the line above.
		$raw = isset( $_POST['eccalc'] ) ? wp_unslash( $_POST['eccalc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by Eccalc_Settings::sanitize().
		$raw = (array) $raw;

		$type = isset( $raw['preview_type'] ) ? sanitize_key( $raw['preview_type'] ) : 'loan';
		if ( ! Eccalc_Calculators::exists( $type ) ) {
			$type = 'loan';
		}

		wp_send_json_success( array( 'html' => Eccalc_Render::render( $type, $raw ) ) );
	}

	/**
	 * Show the page.
	 */
	public function render_page() {

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings    = Eccalc_Settings::get();
		$presets     = Eccalc_Settings::get_presets();
		$calculators = Eccalc_Calculators::all();
		$saved       = isset( $_GET['eccalc-saved'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only decides whether a notice is shown.

		require ECCALC_DIR . 'admin/templates/page.php';
	}
}
