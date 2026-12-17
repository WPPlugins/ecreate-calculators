<?php
/**
 * Plugin Name:       Ecreate Calculators
 * Plugin URI:        https://www.ecreateinfotech.com/plugins/ecreate-calculators
 * Description:       Eleven ready-made calculators for any page, added with a shortcode, a block or an Elementor widget, with your own currency, colours and wording.
 * Version:           1.1.0
 * Author:            Ecreate Infotech
 * Author URI:        http://ecreateinfotech.com/
 * Requires at least: 5.9
 * Requires PHP:      7.2
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ecreate-calculators
 * Domain Path:       /languages
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ECCALC_VERSION', '1.1.0' );
define( 'ECCALC_FILE', __FILE__ );
define( 'ECCALC_DIR', plugin_dir_path( __FILE__ ) );
define( 'ECCALC_URL', plugin_dir_url( __FILE__ ) );

require_once ECCALC_DIR . 'includes/class-eccalc-settings.php';
require_once ECCALC_DIR . 'includes/class-eccalc-calculators.php';
require_once ECCALC_DIR . 'includes/class-eccalc-currencies.php';
require_once ECCALC_DIR . 'includes/class-eccalc-format.php';
require_once ECCALC_DIR . 'includes/class-eccalc-maths.php';
require_once ECCALC_DIR . 'includes/class-eccalc-render.php';
require_once ECCALC_DIR . 'includes/class-eccalc-shortcode.php';
require_once ECCALC_DIR . 'includes/class-eccalc-block.php';
require_once ECCALC_DIR . 'includes/class-eccalc-more-plugins.php';
require_once ECCALC_DIR . 'admin/class-eccalc-admin.php';

/**
 * Save default settings on first activation. Existing settings are kept.
 */
function eccalc_activate() {
	add_option( Eccalc_Settings::OPTION, Eccalc_Settings::get_defaults() );
}
register_activation_hook( __FILE__, 'eccalc_activate' );

/**
 * Start the plugin.
 */
function eccalc_init() {

	Eccalc_Render::register_hooks();
	( new Eccalc_Shortcode() )->register_hooks();
	( new Eccalc_Block() )->register_hooks();

	if ( is_admin() ) {
		( new Eccalc_Admin() )->register_hooks();
	}

	if ( did_action( 'elementor/loaded' ) ) {
		require_once ECCALC_DIR . 'includes/class-eccalc-elementor.php';
		( new Eccalc_Elementor() )->register_hooks();
	}
}
add_action( 'plugins_loaded', 'eccalc_init' );
