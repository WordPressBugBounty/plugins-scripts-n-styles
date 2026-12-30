<?php
/**
 * Removes the plugin's data on uninstall, but only if "delete_data_uninstall" is set to "yes".
 * On multisite, this is checked for each site.
 *
 * @package Scripts_n_Styles
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$sns_site_ids  = is_multisite() ? get_sites( array(
	'fields' => 'ids',
	'number' => 0, // All sites.
) ) : array( get_current_blog_id() );
$sns_keep_data = false;

foreach ( $sns_site_ids as $sns_site_id ) {
	if ( is_multisite() ) {
		switch_to_blog( $sns_site_id );
	}

	$sns_options = get_option( 'SnS_options' );
	if ( ! empty( $sns_options['delete_data_uninstall'] ) && 'yes' === $sns_options['delete_data_uninstall'] ) {
		// Every post, including trashed posts and post types that are excluded from search.
		delete_post_meta_by_key( '_SnS' );
		delete_metadata( 'user', 0, $GLOBALS['wpdb']->get_blog_prefix() . 'sns_open_theme_panels', '', true );
		delete_option( 'SnS_options' );
	} elseif ( false !== $sns_options ) {
		$sns_keep_data = true;
	}

	if ( is_multisite() ) {
		restore_current_blog();
	}
}

// User settings that all sites share. The "per page" key depends on where the plugin's menu was placed.
if ( ! $sns_keep_data ) {
	$sns_user_meta_keys = array(
		'current_sns_tab',
		'tools_page_sns_usage_per_page',
		'settings_page_sns_usage_per_page',
		'appearance_page_sns_usage_per_page',
		'scripts_n_styles_page_sns_usage_per_page',
	);
	foreach ( $sns_user_meta_keys as $sns_user_meta_key ) {
		delete_metadata( 'user', 0, $sns_user_meta_key, '', true );
	}
}
