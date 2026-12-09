<?php
/**
 * Guarded, non-destructive uninstall for Broken Shortcode Finder.
 *
 * WordPress only includes uninstall.php when an administrator clicks
 * "Delete" on the Plugins screen, and it defines WP_UNINSTALL_PLUGIN first.
 * We double-check that guard before touching anything.
 *
 * Scope: this plugin never writes options, custom tables, or files. It only
 * stores short-lived per-user transients (`bsf_results_{user_id}`) holding
 * the most recent scan results; they expire on their own after one hour.
 * On uninstall we clear any that remain so nothing lingers. No posts, user
 * content, or other plugins' data is ever touched.
 *
 * @package BrokenShortcodeFinder
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! function_exists( 'delete_transient' ) || ! function_exists( 'get_users' ) ) {
	return;
}

foreach ( get_users( array( 'fields' => 'ID' ) ) as $user_id ) {
	delete_transient( 'bsf_results_' . $user_id );
}
