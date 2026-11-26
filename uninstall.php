<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * Deactivating keeps everything; only a delete clears the option.
 *
 * @package Ecreate_Calculators
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {

	$eccalc_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $eccalc_sites as $eccalc_site_id ) {
		switch_to_blog( $eccalc_site_id );
		delete_option( 'eccalc_settings' );
		delete_transient( 'eccalc_more_plugins' );
		restore_current_blog();
	}
} else {
	delete_option( 'eccalc_settings' );
	delete_transient( 'eccalc_more_plugins' );
}
