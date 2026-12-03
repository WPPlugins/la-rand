<?php
/**
 * Removes the plugin settings when the plugin is deleted.
 *
 * @package La_Rand
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'la_rand_settings' );

if ( is_multisite() ) {
	$la_rand_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $la_rand_sites as $la_rand_site_id ) {
		switch_to_blog( $la_rand_site_id );
		delete_option( 'la_rand_settings' );
		restore_current_blog();
	}
}
